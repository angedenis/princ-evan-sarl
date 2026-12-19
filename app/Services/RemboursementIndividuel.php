<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Remboursement individuel : l'assuré a payé ses soins et se fait rembourser.
 *
 * Règles :
 *  - un dossier = une famille + un mois de consommation (l'assuré dépose ses bons chaque mois) ;
 *    toutes les dates de soins du dossier sont dans ce mois ;
 *  - un dossier non validé est repris au lieu d'en créer un second ; après validation,
 *    un nouveau dépôt du même mois se fait en dossier complémentaire ;
 *  - la société et la référence sont déduites par le système ;
 *  - le montant remboursé est recalculé côté serveur : (soins - exclu) x taux / 100,
 *    taux de la garantie du produit de l'assuré (tauxpol), comme dans l'ancienne saisie ;
 *  - la validation reste l'écran « Valider facture » ; le paiement se fait uniquement à la caisse (écran « Caisse »).
 *
 * Données : un reglement + un recepsin (codpresta SINDIV, remboursement_individuel = 1) + les bons dans decompt.
 *
 * Nouvelle gestion (décembre 2026) : seuls les dossiers ouverts depuis cette page comptent. On les reconnaît à
 * recepsin.saisi_par, vide pour tous les dossiers antérieurs, qui restent en base mais ne sont ni suivis ni payables.
 */
class RemboursementIndividuel
{
    public const CODPRESTA = 'SINDIV';
    public const TYPFACT = 2;
    public const PROFIL_CAISSE = '6';
    /** Profils autorisés à payer : comptabilité (6), administrateur (1), siège (7, 3) et contentieux (4). */
    public const PROFILS_CAISSE = ['6', '1', '7', '3', '4'];

    public static function est_profil_caisse($profil): bool
    {
        return in_array((string) $profil, self::PROFILS_CAISSE, true);
    }

    public const STATUTS = [
        'en_saisie' => 'En saisie',
        'saisi'     => 'À valider',
        'valide'    => 'À payer',
        'paye'      => 'Payé',
    ];

    /* ------------------------------------------------------------------ */
    /*  Assuré                                                            */
    /* ------------------------------------------------------------------ */

    /** Recherche par matricule (exact ou début) ou par nom. */
    public function rechercher_assures(string $texte): Collection
    {
        $texte = trim($texte);
        if (mb_strlen($texte) < 3) {
            throw new ErreurFacturation('Saisissez au moins 3 caractères (matricule ou nom).', 422);
        }

        return DB::table('adherent')
            ->leftJoin('produit', 'produit.codprod', '=', 'adherent.codprod')
            ->leftJoin('client', 'client.numcli', '=', 'produit.numcli')
            ->where(fn ($q) => $q->where('adherent.matricule', 'like', strtoupper($texte).'%')
                ->orWhere('adherent.nomassure', 'like', '%'.$texte.'%'))
            ->orderByRaw('adherent.matricule = ? DESC, adherent.matricule LIKE ? DESC', [strtoupper($texte), strtoupper($texte).'%'])
            ->orderBy('adherent.nomassure')->orderBy('adherent.numembr')
            ->limit(25)
            ->get(['adherent.matricule', 'adherent.nomassure', 'adherent.numfam', 'adherent.numembr',
                   'adherent.suspendu', 'adherent.retire', 'client.nomcli']);
    }

    /** Famille de l'assuré, société et derniers dossiers. */
    public function famille(string $matricule): object
    {
        $assure = DB::table('adherent')->where('matricule', trim($matricule))->first();
        if (!$assure || !$assure->numfam) {
            throw new ErreurFacturation('Assuré introuvable.', 404);
        }

        $membres = DB::table('adherent')
            ->leftJoin('produit', 'produit.codprod', '=', 'adherent.codprod')
            ->where('adherent.numfam', $assure->numfam)
            ->orderBy('adherent.numembr')
            ->get(['adherent.matricule', 'adherent.nomassure', 'adherent.numembr', 'adherent.datenais', 'adherent.sexe',
                   'adherent.codprod', 'adherent.suspendu', 'adherent.retire', 'adherent.tel', 'produit.libprod', 'produit.numcli'])
            ->map(function ($m) {
                $m->bloque = (int) $m->suspendu === 1 || (int) $m->retire === 1;
                $m->motif_blocage = (int) $m->retire === 1 ? 'Retiré' : ((int) $m->suspendu === 1 ? 'Suspendu' : '');
                return $m;
            });

        $principal = $membres->firstWhere('numembr', 1) ?? $membres->first();
        $numcli = (int) ($principal->numcli ?? 0);
        $client = DB::table('client')->where('numcli', $numcli)->first(['numcli', 'nomcli']);

        return (object) [
            'numfam'    => (int) $assure->numfam,
            'principal' => $principal,
            'membres'   => $membres,
            'numcli'    => $numcli,
            'nomcli'    => $client->nomcli ?? '',
            'dossiers'  => $this->completer_montants($this->requete_dossiers()->where('r.numfam', $assure->numfam)
                ->orderByDesc('r.periodconso')->orderByDesc('r.datcrea')->limit(12)->get()
                ->map(fn ($d) => $this->completer_statut($d))),
        ];
    }

    /** Mois de consommation que l'on peut encore déposer : l'année en cours (et l'année passée en janvier), jusqu'au mois courant. */
    public function periodes_autorisees(?string $aujourdhui = null): array
    {
        $jour = $aujourdhui ? strtotime($aujourdhui) : time();
        $annee = (int) date('Y', $jour);
        $mois = (int) date('n', $jour);
        $debut = $mois === 1 ? ($annee - 1).'-01' : $annee.'-01';

        $periodes = [];
        for ($t = strtotime($debut.'-01'); $t <= strtotime(date('Y-m-01', $jour)); $t = strtotime('+1 month', $t)) {
            $periodes[] = date('Y-m', $t);
        }

        return array_reverse($periodes);
    }

    /* ------------------------------------------------------------------ */
    /*  Dossier                                                           */
    /* ------------------------------------------------------------------ */

    /**
     * Ouvre le dossier du mois pour la famille : reprend le dossier non validé s'il existe, sinon le crée.
     *
     * @return object numrecep, repris (bool)
     */
    public function ouvrir_dossier(string $matricule, string $periode, string $date_depot, int $codmed, bool $complementaire, string $utilisateur): object
    {
        $famille = $this->famille($matricule);
        if (!$famille->numcli || !$famille->nomcli) {
            throw new ErreurFacturation('La société de l\'assuré est introuvable (produit sans client) : impossible d\'ouvrir le dossier.', 422);
        }
        if ($famille->membres->every(fn ($m) => $m->bloque)) {
            throw new ErreurFacturation('Tous les membres de la famille sont suspendus ou retirés : remboursement impossible.', 422);
        }
        if (!in_array($periode, $this->periodes_autorisees(), true)) {
            throw new ErreurFacturation('Mois de consommation non autorisé : les dépôts se font chaque mois, pour l\'année en cours.', 422);
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_depot) || $date_depot > date('Y-m-d')) {
            throw new ErreurFacturation('La date de dépôt ne peut pas être dans le futur.', 422);
        }
        if ($date_depot < $periode.'-01') {
            throw new ErreurFacturation('La date de dépôt ne peut pas précéder le mois de consommation.', 422);
        }
        if (!DB::table('medecin')->where('codmed', $codmed)->where('codpresta', '1')->exists()) {
            throw new ErreurFacturation('Sélectionnez le médecin conseil.', 422);
        }

        return $this->verrouiller('rbi_famille_'.$famille->numfam, function () use ($famille, $periode, $date_depot, $codmed, $complementaire, $utilisateur) {
            $existants = DB::table('recepsin')->where('remboursement_individuel', 1)->whereNotNull('saisi_par')
                ->where('numfam', $famille->numfam)->where('periodconso', $periode)
                ->get(['numrecep', 'valide']);

            $ouvert = $existants->firstWhere('valide', '!=', 1);
            if ($ouvert) {
                return (object) ['numrecep' => $ouvert->numrecep, 'repris' => true];
            }
            if ($existants->isNotEmpty() && !$complementaire) {
                throw new ErreurFacturation('Un dossier de ce mois est déjà validé pour cette famille. Cochez « dossier complémentaire » pour un nouveau dépôt du même mois.', 409);
            }

            return DB::transaction(function () use ($famille, $periode, $date_depot, $codmed, $existants, $utilisateur) {
                $numregle = generer_code('reglement', 'numregle', 'CO');
                $numrecep = generer_code('recepsin', 'numrecep', 'SI');

                DB::table('reglement')->insert([
                    'numregle'          => $numregle,
                    'datecrea'          => date('Y-m-d'),
                    'type_beneficiaire' => 'assure',
                    'id_beneficiaire'   => $famille->principal->matricule,
                    'cree_par'          => $utilisateur,
                ]);

                DB::table('recepsin')->insert([
                    'numrecep'                 => $numrecep,
                    'numregle'                 => $numregle,
                    'codpresta'                => self::CODPRESTA,
                    'remboursement_individuel' => 1,
                    'numfam'                   => $famille->numfam,
                    'numcli'                   => $famille->numcli,
                    'typfact'                  => self::TYPFACT,
                    'refact'                   => $this->prochaine_reference(),
                    'periodconso'              => $periode,
                    'annee'                    => substr($periode, 0, 4),
                    'datdep'                   => $date_depot,
                    'datfact'                  => $date_depot,
                    'datcrea'                  => date('Y-m-d'),
                    'codmed'                   => $codmed,
                    'complement'               => $existants->isNotEmpty() ? 1 : 0,
                    'prefinance'               => 0,
                    'traite'                   => 0,
                    'valide'                   => 0,
                    'archive'                  => 0,
                    'montdepot'                => 0,
                    'saisi_par'                => $utilisateur,
                ]);

                return (object) ['numrecep' => $numrecep, 'repris' => false];
            });
        });
    }

    /** Dossier complet pour l'écran. */
    public function dossier(string $numrecep): object
    {
        $d = $this->requete_dossiers()->where('r.numrecep', $numrecep)->first();
        if (!$d) {
            throw new ErreurFacturation('Dossier de remboursement introuvable.', 404);
        }
        $d = $this->completer_statut($d);
        $this->completer_montants(collect([$d]));

        $d->bons = DB::table('decompt')
            ->leftJoin('adherent', 'adherent.matricule', '=', 'decompt.matricule')
            ->leftJoin('garantie', 'garantie.codgaran', '=', 'decompt.codgaran')
            ->where('decompt.numrecep', $numrecep)
            ->orderBy('decompt.datsoin')->orderBy('decompt.id')
            ->get(['decompt.id', 'decompt.numbon', 'decompt.matricule', 'adherent.nomassure', 'decompt.datsoin', 'decompt.datfsoin',
                   'decompt.codgaran', 'garantie.libgaran', 'decompt.tauxpol', 'decompt.montsoin', 'decompt.montexcl',
                   'decompt.montremb', 'decompt.motif']);

        $d->famille = $d->numfam ? $this->famille_par_numfam((int) $d->numfam) : null;
        $d->modifiable = $d->statut === 'en_saisie';

        return $d;
    }

    /** Garanties remboursables pour un membre : celles du produit, avec le taux. */
    public function garanties(string $matricule): Collection
    {
        $codprod = DB::table('adherent')->where('matricule', $matricule)->value('codprod');
        if (!$codprod) {
            return collect();
        }

        $usage = $this->usage_garanties();

        return DB::table('garantieproduit')
            ->join('garantie', 'garantie.codtypgar', '=', 'garantieproduit.codtypgar')
            ->leftJoin('typgarantie', 'typgarantie.codtypgar', '=', 'garantieproduit.codtypgar')
            ->where('garantieproduit.codprod', $codprod)
            ->get(['garantie.codgaran', 'garantie.libgaran', 'garantieproduit.codtypgar', 'typgarantie.libtypgar', 'garantieproduit.tauxpol'])
            ->map(function ($g) use ($usage) {
                $g->codgaran = trim($g->codgaran);
                $g->codtypgar = trim($g->codtypgar);
                $g->libgaran = trim($g->libgaran);
                $g->libtypgar = trim((string) $g->libtypgar) ?: $g->codtypgar;
                $g->usage = (int) ($usage[$g->codgaran] ?? 0);
                return $g;
            })
            ->unique('codgaran')
            // Par nature, les garanties les plus utilisées en remboursement individuel d'abord
            ->sort(fn ($a, $b) => [$a->libtypgar, -$a->usage, $a->libgaran] <=> [$b->libtypgar, -$b->usage, $b->libgaran])
            ->values();
    }

    /** Nombre d'utilisations de chaque garantie dans les remboursements individuels des 2 dernières années (cache 1 jour). */
    private function usage_garanties(): array
    {
        return Cache::remember('rbi_usage_garanties', 86400, fn () => DB::table('decompt')
            ->join('recepsin', 'recepsin.numrecep', '=', 'decompt.numrecep')
            ->where('recepsin.remboursement_individuel', 1)
            ->where('recepsin.datcrea', '>=', date('Y-m-d', strtotime('-2 years')))
            ->groupBy('decompt.codgaran')
            ->selectRaw('TRIM(decompt.codgaran) AS codgaran, COUNT(*) AS n')
            ->pluck('n', 'codgaran')->all());
    }

    /** Ajoute un acte (bon) au dossier. */
    public function ajouter_bon(string $numrecep, array $saisie, string $utilisateur): object
    {
        return $this->verrouiller('rbi_dossier_'.$numrecep, function () use ($numrecep, $saisie, $utilisateur) {
            $d = $this->dossier_modifiable($numrecep);

            $matricule = trim((string) ($saisie['matricule'] ?? ''));
            $membre = $d->famille ? $d->famille->membres->firstWhere('matricule', $matricule) : null;
            if (!$membre) {
                throw new ErreurFacturation('Choisissez le bénéficiaire des soins parmi les membres de la famille.', 422);
            }
            if ($membre->bloque) {
                throw new ErreurFacturation($membre->nomassure.' est '.mb_strtolower($membre->motif_blocage).' : soins non remboursables.', 422);
            }

            $datsoin = (string) ($saisie['datsoin'] ?? '');
            $datfsoin = (string) ($saisie['datfsoin'] ?? '') ?: $datsoin;
            foreach ([$datsoin, $datfsoin] as $date) {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    throw new ErreurFacturation('Saisissez la date des soins.', 422);
                }
                if (substr($date, 0, 7) !== $d->periodconso) {
                    throw new ErreurFacturation('Les soins doivent dater du mois du dossier ('.libelle_periode($d->periodconso).'). Les soins d\'un autre mois se déposent dans le dossier de ce mois-là.', 422);
                }
                if ($date > $d->datdep) {
                    throw new ErreurFacturation('La date des soins ne peut pas dépasser la date de dépôt du dossier.', 422);
                }
            }
            if ($datfsoin < $datsoin) {
                throw new ErreurFacturation('La date de fin des soins précède la date de début.', 422);
            }

            $garantie = $this->garanties($matricule)->firstWhere('codgaran', (string) ($saisie['codgaran'] ?? ''));
            if (!$garantie) {
                throw new ErreurFacturation('Choisissez une garantie couverte par le produit du bénéficiaire.', 422);
            }

            // N° du bon papier, mis au format de l'ancien circuit (fin conservée, « C » des consultations)
            $numbon = self::format_numbon((string) ($saisie['numbon'] ?? ''), (string) $garantie->codtypgar);
            $existant = DB::table('decompt')->where('numbon', $numbon)->value('numrecep');
            if ($existant) {
                throw new ErreurFacturation("Le bon {$numbon} est déjà saisi (dossier {$existant}).", 409);
            }

            $taux = isset($saisie['taux']) && $saisie['taux'] !== '' ? (int) $saisie['taux'] : (int) $garantie->tauxpol;
            if ($taux < 0 || $taux > 100) {
                throw new ErreurFacturation('Le taux doit être compris entre 0 et 100 %.', 422);
            }
            $montsoin = (int) ($saisie['montsoin'] ?? 0);
            $montexcl = (int) ($saisie['montexcl'] ?? 0);
            $motif = trim((string) ($saisie['motif'] ?? ''));
            if ($montsoin <= 0) {
                throw new ErreurFacturation('Saisissez le montant payé par l\'assuré.', 422);
            }
            if ($montexcl < 0 || $montexcl > $montsoin) {
                throw new ErreurFacturation('Le montant exclu doit être compris entre 0 et le montant des soins.', 422);
            }
            if ($montexcl > 0 && $motif === '') {
                throw new ErreurFacturation('Indiquez le motif de l\'exclusion.', 422);
            }
            if ($montexcl === 0) {
                $motif = '';
            }

            // Même soin déjà présenté (dans ce dossier ou un autre remboursement individuel)
            $doublon = DB::table('decompt')->join('recepsin', 'recepsin.numrecep', '=', 'decompt.numrecep')
                ->where('recepsin.remboursement_individuel', 1)
                ->where('decompt.matricule', $matricule)->where('decompt.datsoin', $datsoin)
                ->where('decompt.codgaran', $garantie->codgaran)->where('decompt.montsoin', $montsoin)
                ->value('decompt.numrecep');
            if ($doublon) {
                throw new ErreurFacturation("Ce soin (même bénéficiaire, date, garantie et montant) a déjà été présenté dans le dossier {$doublon}.", 409);
            }

            $montremb = (int) round(($montsoin - $montexcl) * $taux / 100);

            DB::transaction(function () use ($d, $matricule, $datsoin, $datfsoin, $garantie, $taux, $montsoin, $montexcl, $montremb, $motif, $utilisateur, $saisie, $numbon) {
                $code_motif = (int) ($saisie['code_motif'] ?? 0);

                DB::table('decompt')->insert([
                    'numbon'          => $numbon,
                    'numrecep'        => $d->numrecep,
                    'matricule'       => $matricule,
                    'numcli'          => $d->numcli,
                    'codpresta'       => self::CODPRESTA,
                    'idbon'           => $d->refact,
                    'datcrea'         => date('Y-m-d'),
                    'datsoin'         => $datsoin,
                    'datfsoin'        => $datfsoin,
                    'codgaran'        => $garantie->codgaran,
                    'tauxpol'         => $taux,
                    'montsoin'        => $montsoin,
                    'montexcl'        => $montexcl,
                    'montremb'        => $montremb,
                    'motif'           => $motif,
                    'code_motif'      => $montexcl > 0 && $code_motif > 0 ? min($code_motif, 127) : null,
                    'type_bon'        => 'remboursement_individuel',
                    'montant_reclame' => $montsoin,
                    'user'            => mb_substr($utilisateur, 0, 25),
                ]);

                foreach (array_unique(array_filter((array) ($saisie['affections'] ?? []))) as $codpat) {
                    DB::table('detailpath')->insert(['codpat' => $codpat, 'numbon' => $numbon]);
                }

                $this->recalculer($d->numrecep);
            });

            return $this->dossier($numrecep);
        });
    }

    public function supprimer_bon(string $numrecep, int $id): object
    {
        return $this->verrouiller('rbi_dossier_'.$numrecep, function () use ($numrecep, $id) {
            $this->dossier_modifiable($numrecep);
            $numbon = DB::table('decompt')->where('id', $id)->where('numrecep', $numrecep)->value('numbon');
            if (!$numbon) {
                throw new ErreurFacturation('Acte introuvable dans ce dossier.', 404);
            }

            DB::transaction(function () use ($numrecep, $id, $numbon) {
                DB::table('decompt')->where('id', $id)->delete();
                DB::table('detailpath')->where('numbon', $numbon)->delete();
                $this->recalculer($numrecep);
            });

            return $this->dossier($numrecep);
        });
    }

    /** Fin de saisie : le dossier part à la validation (écran « Valider facture »). */
    public function cloturer(string $numrecep): object
    {
        return $this->verrouiller('rbi_dossier_'.$numrecep, function () use ($numrecep) {
            $d = $this->dossier_modifiable($numrecep);
            if ($d->bons->isEmpty()) {
                throw new ErreurFacturation('Ajoutez au moins un acte avant de terminer la saisie.', 422);
            }

            $this->recalculer($numrecep);
            DB::table('recepsin')->where('numrecep', $numrecep)->update(['traite' => 1]);

            return $this->dossier($numrecep);
        });
    }

    /** Remet en saisie un dossier terminé mais pas encore validé. */
    public function rouvrir(string $numrecep): object
    {
        return $this->verrouiller('rbi_dossier_'.$numrecep, function () use ($numrecep) {
            $d = $this->dossier($numrecep);
            if ($d->statut !== 'saisi') {
                throw new ErreurFacturation('Seul un dossier terminé et pas encore validé peut être remis en saisie.', 409);
            }
            DB::table('recepsin')->where('numrecep', $numrecep)->update(['traite' => 0]);

            return $this->dossier($numrecep);
        });
    }

    /** Supprime un dossier encore vide (aucun acte). */
    public function supprimer_dossier(string $numrecep): void
    {
        $this->verrouiller('rbi_dossier_'.$numrecep, function () use ($numrecep) {
            $d = $this->dossier_modifiable($numrecep);
            if ($d->bons->isNotEmpty()) {
                throw new ErreurFacturation('Le dossier contient des actes : supprimez-les d\'abord.', 409);
            }
            DB::transaction(function () use ($d) {
                DB::table('recepsin')->where('numrecep', $d->numrecep)->delete();
                if (!DB::table('recepsin')->where('numregle', $d->numregle)->exists()) {
                    DB::table('reglement')->where('numregle', $d->numregle)->delete();
                }
            });
        });
    }

    /* ------------------------------------------------------------------ */
    /*  Suivi                                                             */
    /* ------------------------------------------------------------------ */

    /** Valeur du filtre « période » : mois que l'on peut encore déposer, par opposition à tout l'historique. */
    public const PERIODE_RECENTE = 'recents';

    public function liste(array $filtres, int $page = 1): LengthAwarePaginator
    {
        $q = $this->requete_suivi($filtres);
        switch ($filtres['statut'] ?? '') {
            case 'en_saisie': $q->where('r.traite', '!=', 1)->where('r.valide', '!=', 1)->whereRaw('IFNULL(g.regler,0) != 1'); break;
            case 'saisi':     $q->where('r.traite', 1)->where('r.valide', '!=', 1)->whereRaw('IFNULL(g.regler,0) != 1'); break;
            case 'valide':    $q->where('r.valide', 1)->whereRaw('IFNULL(g.regler,0) != 1'); break;
            case 'paye':      $q->where('g.regler', 1); break;
        }

        // Les numéros seuls d'abord (une seule lecture pour le total et la page), puis le détail de 30 dossiers
        $numeros = $q->orderByDesc('r.datcrea')->orderByDesc('r.numrecep')->pluck('r.numrecep');
        $page = max(1, min($page, (int) ceil($numeros->count() / 30)));
        $dossiers = $this->requete_dossiers()->whereIn('r.numrecep', $numeros->forPage($page, 30)->values()->all())
            ->orderByDesc('r.datcrea')->orderByDesc('r.numrecep')->get()->map(fn ($d) => $this->completer_statut($d));

        return new LengthAwarePaginator($this->completer_montants($dossiers), $numeros->count(), 30, $page);
    }

    /** Compteurs par statut, sur les mêmes période et recherche que la liste (par défaut : mois récents). */
    public function compteurs(array $filtres = ['periode' => self::PERIODE_RECENTE]): array
    {
        $l = $this->requete_suivi($filtres)
            ->selectRaw("SUM(IFNULL(g.regler,0) != 1 AND r.valide != 1 AND r.traite != 1) AS en_saisie,
                         SUM(IFNULL(g.regler,0) != 1 AND r.valide != 1 AND r.traite = 1) AS saisi,
                         SUM(IFNULL(g.regler,0) != 1 AND r.valide = 1) AS valide,
                         SUM(IFNULL(g.regler,0) = 1) AS paye")->first();

        return array_map('intval', (array) $l);
    }

    /** Dossiers du suivi filtrés par période et par texte (sans le statut). */
    private function requete_suivi(array $filtres)
    {
        $q = DB::table('recepsin as r')->forceIndex('idx_recepsin_rbi_periode')
            ->join('reglement as g', 'g.numregle', '=', 'r.numregle')
            ->where('r.remboursement_individuel', 1)
            ->whereNotNull('r.saisi_par'); // nouvelle gestion

        if (($filtres['periode'] ?? '') === self::PERIODE_RECENTE) {
            $q->where('r.periodconso', '>=', min($this->periodes_autorisees()));
        } elseif (!empty($filtres['periode'])) {
            $q->where('r.periodconso', $filtres['periode']);
        }
        if (!empty($filtres['texte'])) {
            $t = trim($filtres['texte']);
            // Familles dont un membre correspond (matricule ou nom) : calculées à part,
            // une sous-requête IN serait réévaluée pour chaque dossier (plusieurs minutes).
            $familles = DB::table('adherent')
                ->where(fn ($a) => $a->where('matricule', 'like', strtoupper($t).'%')->orWhere('nomassure', 'like', '%'.$t.'%'))
                ->whereNotNull('numfam')->distinct()->limit(500)->pluck('numfam')->all();
            $q->where(function ($w) use ($t, $familles) {
                $w->where('r.numrecep', strtoupper($t))->orWhere('r.numregle', strtoupper($t))->orWhere('r.refact', $t);
                if ($familles) {
                    $w->orWhereIn('r.numfam', $familles);
                }
            });
        }

        return $q;
    }

    /* ------------------------------------------------------------------ */
    /*  Paiement                                                          */
    /* ------------------------------------------------------------------ */

    /**
     * Règlements de l'assuré pour la caisse : ceux à payer d'abord, puis ceux qui attendent une étape
     * et les derniers payés (consultation seulement).
     */
    public function reglements_assure(string $matricule): object
    {
        $assure = DB::table('adherent')->where('matricule', trim($matricule))->first(['matricule', 'nomassure', 'numfam']);
        if (!$assure || !$assure->numfam) {
            throw new ErreurFacturation('Assuré introuvable.', 404);
        }

        $dossiers = $this->completer_montants($this->requete_dossiers()->where('r.numfam', $assure->numfam)
            ->orderByDesc('r.periodconso')->orderByDesc('r.datcrea')->get()->unique('numrecep')
            ->map(fn ($d) => $this->completer_statut($d)));

        $dossiers->each(function ($d) {
            $d->obstacle = match (true) {
                $d->statut === 'en_saisie' => 'Saisie non terminée',
                $d->statut === 'saisi' => 'À valider avant le paiement',
                $d->statut === 'paye' => 'Déjà payé',
                (int) $d->montpaye <= 0 => 'Aucun montant à rembourser',
                default => null,
            };
        });
        $principal = $dossiers->first();

        return (object) [
            'assure'    => $assure,
            'principal' => $principal->nom_principal ?? $assure->nomassure,
            'nomcli'    => $principal->nomcli ?? '',
            'a_payer'   => $dossiers->whereNull('obstacle')->values(),
            'autres'    => $dossiers->whereNotNull('obstacle')->where('statut', '!=', 'paye')
                ->concat($dossiers->where('statut', 'paye')->take(3))->values(),
        ];
    }

    /**
     * Paie un règlement validé, uniquement par la caisse (écran « Caisse », sortie « Remboursement individuel ») :
     * sortie d'espèces, puis règlement marqué payé.
     *
     * @return object montant, numenreg
     */
    public function payer(string $numregle, array $utilisateur): object
    {
        if (!self::est_profil_caisse($utilisateur['user_profil'] ?? '')) {
            throw new ErreurFacturation('Le paiement se fait avec un compte qui a le profil de la comptabilité.', 403);
        }

        $numrecep = DB::table('recepsin')->where('numregle', trim($numregle))->where('remboursement_individuel', 1)->whereNotNull('saisi_par')->value('numrecep');
        if (trim($numregle) === '' || !$numrecep) {
            throw new ErreurFacturation('Choisissez le règlement à payer.', 422);
        }
        $d = $this->dossier($numrecep);
        if ($d->statut === 'paye') {
            throw new ErreurFacturation('Ce règlement est déjà payé.', 409);
        }
        if ($d->statut !== 'valide'
            || DB::table('recepsin')->where('numregle', $d->numregle)->whereRaw('IFNULL(valide, 0) != 1')->exists()) {
            throw new ErreurFacturation('Le dossier doit d\'abord être validé (écran « Valider facture »).', 409);
        }

        $login = (string) ($utilisateur['user_name'] ?? '');
        $matricule_principal = $d->matricule_principal ?: ($d->famille->principal->matricule ?? null);

        // Plus d'ouverture ni de fermeture de caisse : le paiement est possible à tout moment.

        $codbanq = (int) (DB::table('banque')->where('libbanq', 'like', 'CAISSE SOGEMAD%')->value('codbanq') ?: 23);

        return $this->verrouiller('reglement_factures_paiement', function () use ($d, $codbanq, $login, $matricule_principal) {
            return DB::transaction(function () use ($d, $codbanq, $login, $matricule_principal) {
                $reglement = DB::table('reglement')->where('numregle', $d->numregle)->lockForUpdate()->first();
                if ((int) $reglement->regler === 1) {
                    throw new ErreurFacturation('Ce règlement vient d\'être payé.', 409);
                }
                $montant = (int) DB::table('recepsin')->where('numregle', $d->numregle)->sum('montpaye');
                if ($montant <= 0) {
                    throw new ErreurFacturation('Le dossier n\'a pas de montant à rembourser.', 422);
                }

                // Écritures de caisse identiques à l'ancien remboursement individuel
                $numencais = generer_code_encaissement('encaissement', 'numencais', 'RE', 6);
                $numenreg = generer_code_encaissement('encaissement', 'numenreg', 'E', 7);
                DB::table('encaissement')->insert([
                    'numencais'     => $numencais,
                    'typencais'     => '1',
                    'libel'         => 'REMBOUSEMENT INDIVIDUEL',
                    'mtpreleve'     => $montant,
                    'datenregistre' => date('Y-m-d'),
                    'datexe'        => date('Y-m-d'),
                    'etatanul'      => '0',
                    'numenreg'      => $numenreg,
                    'ndest'         => $d->nomcli,
                    'codoper'       => '32',
                    'numcli'        => $d->numcli,
                    'codbanq'       => $codbanq,
                    'codbranche'    => '1',
                    'typeprel'      => '2',
                ]);
                DB::table('ordre_recu_compta')->insert([
                    'numenreg'  => $numenreg,
                    'datetirage' => date('Y-m-d H:i:s'),
                    'action'    => 'sortie',
                    'login'     => $login,
                ]);

                $maintenant = now();
                DB::table('paiements')->insert([
                    'numregle'           => $d->numregle,
                    'lot'                => 'CAI-'.$numenreg,
                    'mode_paiement'      => 'caisse',
                    'reference_paiement' => $numenreg,
                    'codbanq'            => $codbanq,
                    'montant'            => $montant,
                    'date_emission'      => date('Y-m-d'),
                    'date_remise'        => date('Y-m-d'),
                    'statut'             => 'remis',
                    'cree_par'           => mb_substr($login, 0, 50),
                    'created_at'         => $maintenant,
                    'updated_at'         => $maintenant,
                ]);

                DB::table('reglement')->where('numregle', $d->numregle)->update([
                    'montregle'         => $montant,
                    'datecheq'          => date('Y-m-d'),
                    'numcheq'           => $numenreg,
                    'codbanq'           => $codbanq,
                    'cni'               => '',
                    'regler'            => 1,
                    'mode_paiement'     => 'caisse',
                    'statut'            => 'paye',
                    'type_beneficiaire' => 'assure',
                    'id_beneficiaire'   => $matricule_principal,
                    'valide_par'        => mb_substr($login, 0, 50),
                    'date_validation'   => $maintenant,
                ]);

                return (object) ['montant' => $montant, 'numenreg' => $numenreg];
            });
        });
    }

    /* ------------------------------------------------------------------ */
    /*  Outils                                                            */
    /* ------------------------------------------------------------------ */

    private function requete_dossiers()
    {
        return DB::table('recepsin as r')
            ->join('reglement as g', 'g.numregle', '=', 'r.numregle')
            ->leftJoin('client as c', 'c.numcli', '=', 'r.numcli')
            ->leftJoin('adherent as principal', fn ($j) => $j->on('principal.numfam', '=', 'r.numfam')->where('principal.numembr', '=', 1))
            ->where('r.remboursement_individuel', 1)
            ->whereNotNull('r.saisi_par') // nouvelle gestion
            ->select(['r.numrecep', 'r.numregle', 'r.refact', 'r.periodconso', 'r.datdep', 'r.datcrea', 'r.numfam', 'r.numcli',
                      'r.traite', 'r.valide', 'r.datevalide', 'r.user_valide', 'r.complement', 'r.codmed', 'r.saisi_par',
                      'r.montantsin', 'r.montpaye', 'r.montrejet', 'c.nomcli', 'g.regler', 'g.mode_paiement', 'g.numcheq', 'g.datecheq',
                      'principal.matricule as matricule_principal', 'principal.nomassure as nom_principal']);
    }

    private function completer_statut(object $d): object
    {
        $d->statut = (int) $d->regler === 1 ? 'paye'
            : ((int) $d->valide === 1 ? 'valide' : ((int) $d->traite === 1 ? 'saisi' : 'en_saisie'));
        $d->libelle_statut = self::STATUTS[$d->statut];

        return $d;
    }

    /** Dossiers de l'ancienne saisie : totaux vides dans recepsin, repris de la somme des actes (affichage seulement). */
    private function completer_montants(Collection $dossiers): Collection
    {
        $sans_total = $dossiers->whereNull('montpaye');
        if ($sans_total->isNotEmpty()) {
            $sommes = DB::table('decompt')->whereIn('numrecep', $sans_total->pluck('numrecep')->all())->groupBy('numrecep')
                ->selectRaw('numrecep, SUM(montsoin) AS soin, SUM(montexcl) AS excl, SUM(montremb) AS remb')->get()->keyBy('numrecep');
            foreach ($sans_total as $d) {
                $d->montantsin = (int) ($sommes[$d->numrecep]->soin ?? 0);
                $d->montrejet = (int) ($sommes[$d->numrecep]->excl ?? 0);
                $d->montpaye = (int) ($sommes[$d->numrecep]->remb ?? 0);
            }
        }

        return $dossiers;
    }

    private function famille_par_numfam(int $numfam): ?object
    {
        $matricule = DB::table('adherent')->where('numfam', $numfam)->orderBy('numembr')->value('matricule');

        return $matricule ? $this->famille($matricule) : null;
    }

    private function dossier_modifiable(string $numrecep): object
    {
        $d = $this->dossier($numrecep);
        if (!$d->modifiable) {
            throw new ErreurFacturation('Le dossier est '.mb_strtolower($d->libelle_statut).' : la saisie est fermée.'.($d->statut === 'saisi' ? ' Remettez-le en saisie pour le modifier.' : ''), 409);
        }

        return $d;
    }

    /** Totaux du sinistre à partir des actes (comme la fin de saisie historique). */
    private function recalculer(string $numrecep): void
    {
        $t = DB::table('decompt')->where('numrecep', $numrecep)
            ->selectRaw('COALESCE(SUM(montsoin),0) AS soins, COALESCE(SUM(montremb),0) AS remb, COALESCE(SUM(montexcl),0) AS excl')->first();

        DB::table('recepsin')->where('numrecep', $numrecep)->update([
            'montdepot'  => (int) $t->soins,
            'montantsin' => (int) $t->soins,
            'montpaye'   => (int) $t->remb,
            'montrejet'  => (int) $t->excl,
        ]);
    }

    /** Natures de garantie saisies sur le bon de consultation (numéro terminé par « C »). */
    public const TYPES_BON_CONSULTATION = ['CONS', 'NR', 'PHA'];

    /**
     * Numéro du bon dans decompt, comme l'ancienne saisie des bons (enregistre_bon_manuel, typfact 2) :
     *  - consultation (et pharmacie prescrite sur le bon de consultation) : numéro + « C »,
     *    complété de zéros à gauche, 12 derniers caractères (ex. 0527FARESSEC) ;
     *  - nouveau numéro de demande (HOS1234567…) : conservé tel quel ;
     *  - autres bons : complétés de zéros, 14 derniers caractères.
     */
    public static function format_numbon(string $saisi, string $codtypgar): string
    {
        $n = strtoupper(preg_replace('/\s+/', '', $saisi));
        if ($n === '') {
            throw new ErreurFacturation('Saisissez le numéro du bon.', 422);
        }
        if (!preg_match('#^[A-Z0-9/\-]{1,30}$#', $n)) {
            throw new ErreurFacturation('Le numéro du bon ne peut contenir que des lettres, des chiffres, « / » et « - ».', 422);
        }
        if (in_array(strtoupper(trim($codtypgar)), self::TYPES_BON_CONSULTATION, true)) {
            return substr(str_repeat('0', 12).$n.'C', -12);
        }
        if (\App\Support\RequestNumber::isNewRequestNumber($n)) {
            return $n;
        }
        return substr(str_repeat('0', 14).$n, -14);
    }

    /** Référence du dossier : suite numérique des remboursements individuels (comme les références saisies jusqu'ici). */
    private function prochaine_reference(): string
    {
        $max = DB::table('recepsin')->where('codpresta', self::CODPRESTA)->where('annee', date('Y'))
            ->whereRaw("refact REGEXP '^[0-9]+$'")->selectRaw('MAX(CAST(refact AS UNSIGNED)) AS m')->value('m');

        return (string) ((int) $max + 1);
    }

    private function verrouiller(string $cle, callable $traitement)
    {
        $verrou = Cache::lock($cle, 60);
        if (!$verrou->block(15)) {
            throw new ErreurFacturation('Une autre opération est en cours sur ce dossier. Réessayez dans quelques secondes.', 423);
        }
        try {
            return $traitement();
        } finally {
            $verrou->release();
        }
    }
}
