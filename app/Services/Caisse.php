<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Caisse SOGEMAD : entrées, sorties et fonds maladie des sociétés clientes.
 *
 * Plus d'ouverture ni de fermeture : le solde part de la dernière fermeture enregistrée
 * (table caisse, action 2) et ajoute les mouvements suivants, hors « report à nouveau ».
 * Une entrée par chèque ou virement crée, comme avant, une sortie automatique (opération 7)
 * du même montant : l'argent ne reste pas dans la caisse.
 *
 * Fonds maladie : fonds de gestion que la société met à disposition pour la gestion maladie
 * de ses assurés. Dépôts = opération 4 sans facture ; consommation = sinistres validés de la
 * société (recepsin.numcli, montpaye, date de validation).
 */
class Caisse
{
    public const OP_PRIME          = 3;   // PAIEMENT PRIME ASSURANCES (adhérent)
    public const OP_SOCIETE        = 4;   // REGLEMENT PRIME SOCIETE PRIVEE : fonds maladie ou facture
    public const OP_REMBOURSEMENT  = 32;  // REMBOURSEMENT individuel : paiement d'un règlement validé (RemboursementIndividuel::payer)
    public const OP_APPRO          = 36;  // APPROVISIONNEMENT DE CAISSE
    public const OP_DIVERS_ENTREE  = 55;  // DIVERS (entrée)
    /** En entrée, seules ces opérations sont proposées et acceptées. */
    public const OPERATIONS_ENTREE = [self::OP_SOCIETE, self::OP_APPRO, self::OP_DIVERS_ENTREE];
    /** En sortie, seules ces opérations sont proposées et acceptées (code => libellé affiché ; 34 et 38 ont le même nom en base). */
    public const OPERATIONS_SORTIE = [
        34                     => 'Divers',
        self::OP_REMBOURSEMENT => 'Remboursement individuel',
        56                     => 'Gestion de bon',
        38                     => 'Frais de transport',
        53                     => 'Frais de mission',
    ];

    /**
     * Part de gestion retenue sur une prime société, arrondie au franc : taux figé à l'encaissement,
     * sinon taux actuel de la société (client.tauxgest, celui de la société mère pour une sous-société).
     * Le reste alimente le fonds maladie. Suppose les jointures de avec_taux_gestion().
     */
    private const SQL_FRAIS        = 'ROUND(e.mtpreleve * COALESCE(e.taux_gestion, cg.tauxgest, 0) / 100)';
    private const SQL_NET          = '(e.mtpreleve - '.self::SQL_FRAIS.')';

    /** Valeur de num_facture : créer la facture en même temps que l'encaissement. */
    public const NOUVELLE_FACTURE  = 'NOUVELLE';

    /** Seul le règlement prime société donne lieu à un reçu de caisse. */
    public static function a_un_recu($codoper): bool
    {
        return (int) $codoper === self::OP_SOCIETE;
    }
    public const OP_SORTIE_AUTO    = 7;   // sortie automatique d'un chèque ou d'un virement
    public const OP_REPORT         = 99;  // REPORT A NOUVEAU (ancienne ouverture de caisse)
    public const BANQUE_CAISSE     = 23;  // CAISSE SOGEMAD
    public const BRANCHE_MALADIE   = 1;
    public const PROFIL_CAISSE     = '6';
    /** Profils autorisés à faire les opérations de caisse : comptabilité (6), administrateur (1), siège (7, 3) et contentieux (4). */
    public const PROFILS_CAISSE    = ['6', '1', '7', '3', '4'];

    public static function est_profil_caisse($profil): bool
    {
        return in_array((string) $profil, self::PROFILS_CAISSE, true);
    }

    public const MODE_ESPECE       = 1;
    public const MODE_CHEQUE       = 3;
    public const MODE_VIREMENT     = 4;
    public const MODES_SORTIE_AUTO = [self::MODE_CHEQUE, self::MODE_VIREMENT];
    public const MODES_MOBILE      = [7, 8];
    /** Modes proposés à la caisse (prélèvement, escompte, effet : circuits bancaires à part). */
    public const MODES_CAISSE      = [1, 3, 4, 7, 8];

    /* ------------------------------------------------------------------ */
    /*  Référentiels                                                       */
    /* ------------------------------------------------------------------ */

    /** Opérations avec leur compte et leur sens (1 entrée, 2 sortie), sans le report à nouveau. */
    public function operations(): Collection
    {
        return DB::table('operations as o')
            ->join('comptes as c', 'c.numcpt', '=', 'o.numcpt')
            ->where('o.codoper', '!=', self::OP_REPORT)
            ->orderBy('o.liboper')
            ->get(['o.codoper', 'o.liboper', 'c.numcpt', 'c.libcpt', 'c.codemvt'])
            ->map(function ($o) {
                $o->liboper = trim($o->liboper);
                $o->libcpt = trim($o->libcpt);
                return $o;
            });
    }

    /**
     * Sociétés et sous-sociétés proposées pour un versement (même liste que l'ancien écran).
     * Une sous-société (numsouscli « S133/01 ») verse sur le fonds de sa société mère.
     */
    public function societes(): Collection
    {
        $clients = DB::table('client')->orderBy('nomcli')->get(['numcli', 'nomcli'])
            ->map(fn ($c) => (object) ['numcli' => (string) $c->numcli, 'nom' => trim($c->nomcli), 'mere' => null]);
        $noms = $clients->pluck('nom', 'numcli');
        $sous = DB::table('sousclients')->orderBy('nomsouscli')->get(['numsouscli', 'nomsouscli', 'numcli'])
            ->map(fn ($c) => (object) ['numcli' => trim($c->numsouscli), 'nom' => trim($c->nomsouscli), 'mere' => $noms[(string) $c->numcli] ?? null]);
        return $clients->concat($sous)->values();
    }

    /**
     * Société ou sous-société : code du versement, nom, société mère (fonds et sinistres) et
     * tous les codes dont les dépôts alimentent le fonds de la société mère.
     */
    public function societe(string $numcli): ?object
    {
        if ($numcli === '') {
            return null;
        }
        if (ctype_digit($numcli)) {
            $c = DB::table('client')->where('numcli', (int) $numcli)->first(['numcli', 'nomcli']);
            if (!$c) {
                return null;
            }
            $mere = (int) $c->numcli;
            $nom = trim($c->nomcli);
            $nom_mere = $nom;
        } else {
            $c = DB::table('sousclients')->where('numsouscli', $numcli)->first(['numsouscli', 'nomsouscli', 'numcli']);
            if (!$c) {
                return null;
            }
            $mere = (int) $c->numcli;
            $nom = trim($c->nomsouscli);
            $nom_mere = trim((string) DB::table('client')->where('numcli', $mere)->value('nomcli'));
        }
        $codes = DB::table('sousclients')->where('numcli', $mere)->pluck('numsouscli')->map(fn ($v) => trim($v))
            ->prepend((string) $mere)->values()->all();

        $taux = (float) DB::table('client')->where('numcli', $mere)->value('tauxgest');

        return (object) ['numcli' => $numcli, 'nom' => $nom, 'mere' => $mere, 'nom_mere' => $nom_mere, 'codes' => $codes, 'taux_gestion' => $taux];
    }

    public function modes(): Collection
    {
        return DB::table('typencais')->whereIn('typencais', self::MODES_CAISSE)->orderBy('typencais')->get();
    }

    /* ------------------------------------------------------------------ */
    /*  Solde et journal                                                   */
    /* ------------------------------------------------------------------ */

    /**
     * Solde théorique de la caisse (espèces) : dernière fermeture + mouvements postérieurs.
     */
    public function solde(): object
    {
        $reference = DB::table('caisse')->where('action', 2)
            ->orderByDesc('datecaisse')->orderByDesc('idcaisse')->first();
        $depuis = $reference->datecaisse ?? '1900-01-01';

        $m = $this->mouvements()
            ->where('e.datenregistre', '>', $depuis)
            ->selectRaw("COALESCE(SUM(CASE WHEN o.action = 'enc' THEN e.mtpreleve END), 0) AS entrees")
            ->selectRaw("COALESCE(SUM(CASE WHEN o.action = 'sortie' THEN e.mtpreleve END), 0) AS sorties")
            ->first();

        $base = (int) ($reference->mtcaisse ?? 0);
        return (object) [
            'reference_date'    => $reference->datecaisse ?? null,
            'reference_montant' => $base,
            'entrees'           => (int) $m->entrees,
            'sorties'           => (int) $m->sorties,
            'solde'             => $base + (int) $m->entrees - (int) $m->sorties,
        ];
    }

    /** Totaux d'une journée : entrées, sorties, part hors caisse (chèques, virements, mobile money). */
    public function totaux_jour(string $date): object
    {
        $t = $this->avec_taux_gestion($this->mouvements())
            ->where('e.datenregistre', $date)
            ->selectRaw("COALESCE(SUM(CASE WHEN o.action = 'enc' THEN e.mtpreleve END), 0) AS entrees")
            ->selectRaw("COALESCE(SUM(CASE WHEN o.action = 'sortie' AND e.numenreg_origine IS NULL AND NOT (e.codoper = ? AND e.typencais IN (3, 4)) THEN e.mtpreleve END), 0) AS sorties", [self::OP_SORTIE_AUTO])
            ->selectRaw("COALESCE(SUM(CASE WHEN o.action = 'enc' AND e.typencais IN (3, 4, 7, 8) THEN e.mtpreleve END), 0) AS hors_especes")
            ->selectRaw("COALESCE(SUM(CASE WHEN o.action = 'enc' AND e.codoper = ? THEN ".self::SQL_NET." END), 0) AS fonds", [self::OP_SOCIETE])
            ->selectRaw('COUNT(DISTINCT e.numenreg) AS nb')
            ->first();

        return (object) [
            'entrees'      => (int) $t->entrees,
            'sorties'      => (int) $t->sorties,       // sans les sorties automatiques
            'hors_especes' => (int) $t->hors_especes,
            'fonds'        => (int) $t->fonds,
            'nb'           => (int) $t->nb,
        ];
    }

    /**
     * Opérations d'une journée, annulées comprises, les plus récentes d'abord.
     * Les sorties automatiques sont rattachées à leur entrée (champ « auto »).
     */
    public function journal(string $date): Collection
    {
        return DB::table('encaissement as e')
            ->join('ordre_recu_compta as o', 'o.numenreg', '=', 'e.numenreg')
            ->leftJoin('operations as op', 'op.codoper', '=', 'e.codoper')
            ->leftJoin('typencais as t', 't.typencais', '=', 'e.typencais')
            ->leftJoin('banque as b', 'b.codbanq', '=', 'e.codbanq')
            ->where('e.datenregistre', $date)
            ->whereIn('o.action', ['enc', 'sortie'])
            ->where(fn ($q) => $q->whereNull('e.codoper')->orWhere('e.codoper', '!=', self::OP_REPORT))
            ->orderByDesc('o.datetirage')->orderByDesc('o.numrecu')
            ->get([
                'e.numenreg', 'e.codoper', 'e.typencais', 'e.libel', 'e.ndest', 'e.matricule', 'e.numcli',
                'e.mtpreleve', 'e.ncpte', 'e.nmois', 'e.nannee', 'e.etatanul', 'e.motif_annulation',
                'e.annule_par', 'e.date_annulation', 'e.numenreg_origine', 'e.num_facture_societe_privee',
                'o.action', 'o.datetirage', 'o.login', 'o.numrecu',
                'op.liboper', 't.libtypencais', 'b.libbanq',
            ])
            ->map(function ($l) {
                $l->auto = $l->action === 'sortie' && ($l->numenreg_origine !== null
                    || ((int) $l->codoper === self::OP_SORTIE_AUTO && in_array((int) $l->typencais, self::MODES_SORTIE_AUTO, true)));
                $l->annule = (int) $l->etatanul === 1;
                $l->liboper = trim((string) $l->liboper);
                return $l;
            });
    }

    /* ------------------------------------------------------------------ */
    /*  Enregistrement                                                     */
    /* ------------------------------------------------------------------ */

    /**
     * Enregistre une opération de caisse (entrée ou sortie), répartie sur les mois choisis.
     *
     * @param array $d sens (entree|sortie), codoper, typencais, montant, mois[], annee, libelle,
     *                 tiers (nom), matricule, numcli, nature (fonds|facture), num_facture,
     *                 codbanq, reference, codbranche
     * @return object numenreg (premier, pour le reçu), numenregs, montant
     */
    public function enregistrer(array $d, string $login): object
    {
        $op = $this->operations()->firstWhere('codoper', (int) ($d['codoper'] ?? 0));
        if (!$op) {
            throw new ErreurFacturation('Choisissez l\'opération.', 422);
        }
        $sens = ($d['sens'] ?? '') === 'sortie' ? 'sortie' : 'entree';
        if ((int) $op->codemvt !== ($sens === 'entree' ? 1 : 2)) {
            throw new ErreurFacturation('L\'opération « '.$op->liboper.' » est une '.((int) $op->codemvt === 1 ? 'entrée' : 'sortie').' de caisse.', 422);
        }
        if ($sens === 'entree' && !in_array((int) $op->codoper, self::OPERATIONS_ENTREE, true)) {
            throw new ErreurFacturation('En entrée de caisse, seules les opérations « Règlement prime société », « Approvisionnement de caisse » et « Divers » sont autorisées.', 422);
        }

        if ($sens === 'sortie' && !isset(self::OPERATIONS_SORTIE[(int) $op->codoper])) {
            throw new ErreurFacturation('En sortie de caisse, seules ces opérations sont autorisées : '.implode(', ', self::OPERATIONS_SORTIE).'.', 422);
        }

        // Jamais de montant libre : le remboursement solde un règlement validé
        if ((int) $op->codoper === self::OP_REMBOURSEMENT) {
            throw new ErreurFacturation('Choisissez le règlement de l\'assuré à payer.', 422);
        }

        $mode = (int) ($d['typencais'] ?? 0);
        if (!in_array($mode, self::MODES_CAISSE, true)) {
            throw new ErreurFacturation('Choisissez le mode de règlement.', 422);
        }

        $montant = (int) round((float) str_replace([' ', "\u{202F}", "\u{00A0}", '.'], '', (string) ($d['montant'] ?? '0')));
        if ($montant <= 0) {
            throw new ErreurFacturation('Saisissez un montant supérieur à zéro.', 422);
        }

        // Banque et référence selon le mode
        $codbanq = self::BANQUE_CAISSE;
        $reference = trim((string) ($d['reference'] ?? ''));
        if (in_array($mode, [self::MODE_CHEQUE, self::MODE_VIREMENT], true)) {
            $codbanq = (int) ($d['codbanq'] ?? 0);
            if (!$codbanq || !DB::table('banque')->where('codbanq', $codbanq)->exists()) {
                throw new ErreurFacturation('Choisissez la banque.', 422);
            }
            if ($reference === '') {
                throw new ErreurFacturation($mode === self::MODE_CHEQUE ? 'Saisissez le numéro du chèque.' : 'Saisissez la référence du virement.', 422);
            }
        } elseif (in_array($mode, self::MODES_MOBILE, true) && $reference === '') {
            throw new ErreurFacturation('Saisissez l\'identifiant de la transaction mobile money.', 422);
        }
        if (mb_strlen($reference) > 80) {
            throw new ErreurFacturation('La référence est trop longue (80 caractères au plus).', 422);
        }

        // Période : un ou plusieurs mois de la même année
        $mois = collect((array) ($d['mois'] ?? []))->map(fn ($m) => (int) $m)->filter(fn ($m) => $m >= 1 && $m <= 12)->unique()->sort()->values();
        $annee = (int) ($d['annee'] ?? 0);
        if ($mois->isEmpty() || $annee < 2000 || $annee > (int) date('Y') + 1) {
            throw new ErreurFacturation('Choisissez le ou les mois et l\'année concernés.', 422);
        }

        // Tiers : adhérent, société ou nom libre
        $matricule = '';
        $numcli = null;
        $ndest = trim((string) ($d['tiers'] ?? ''));
        $facture = null;
        $creer_facture = false;
        $taux_gestion = null;
        $codoper = (int) $op->codoper;

        if ($codoper === self::OP_PRIME) {
            $matricule = strtoupper(trim((string) ($d['matricule'] ?? '')));
            $adherent = $matricule !== '' ? DB::table('adherent')->where('matricule', $matricule)->first(['matricule', 'nomassure']) : null;
            if (!$adherent) {
                throw new ErreurFacturation('Recherchez et choisissez l\'adhérent.', 422);
            }
            $ndest = trim($adherent->nomassure);
        } elseif ($codoper === self::OP_SOCIETE) {
            $societe = $this->societe(trim((string) ($d['numcli'] ?? '')));
            if (!$societe) {
                throw new ErreurFacturation('Choisissez la société.', 422);
            }
            $numcli = $societe->numcli;
            $ndest = $societe->nom;
            $taux_gestion = $societe->taux_gestion;
            // Règlement prime société : une facture en attente, ou une nouvelle facture créée avec l'encaissement.
            // Sans facture en attente, la création est automatique.
            $num_facture = trim((string) ($d['num_facture'] ?? ''));
            $creer_facture = $num_facture === self::NOUVELLE_FACTURE
                || ($num_facture === '' && $this->factures_ouvertes((string) $numcli)->isEmpty());
            if (!$creer_facture) {
                $facture = DB::table('factureclient')->where('numfacture', $num_facture)
                    ->where('numcli', (string) $numcli)->first();
                if (!$facture) {
                    throw new ErreurFacturation('Choisissez la facture à régler, ou « Nouvelle facture ».', 422);
                }
                $reste = (int) $facture->montfacture - (int) $facture->montant_regle;
                if ((int) $facture->regle === 1 || $reste <= 0) {
                    throw new ErreurFacturation('Cette facture est déjà réglée.', 409);
                }
                if ($montant > $reste) {
                    throw new ErreurFacturation('Le montant dépasse le reste à payer de la facture ('.number_format($reste, 0, ',', '.').' F CFA).', 422);
                }
            }
        } elseif ($ndest === '') {
            throw new ErreurFacturation($sens === 'entree' ? 'Indiquez qui verse l\'argent.' : 'Indiquez le bénéficiaire de la sortie.', 422);
        }
        $ndest = mb_substr($ndest, 0, 80);

        // Règlement prime société : libellé imposé (non modifiable à l'écran) ; autres opérations : libellé saisi
        $libelle = $codoper === self::OP_SOCIETE
            ? 'REGLEMENT FACTURE'
            : (mb_strtoupper(trim((string) ($d['libelle'] ?? ''))) ?: $op->libcpt);
        // Libellé du reçu : rappelle toutes les périodes choisies (« REGLEMENT FACTURE POUR LES MOIS DE JANVIER, FEVRIER 2026 »)
        $libelle_recu = $codoper === self::OP_SOCIETE
            ? $libelle.' '.self::libelle_periodes($mois->all(), $annee)
            : $libelle;
        // Branche masquée à l'écran : maladie par défaut
        $codbranche = (int) ($d['codbranche'] ?? self::BRANCHE_MALADIE) ?: self::BRANCHE_MALADIE;

        // Répartition en francs entiers : le reste de la division va au dernier mois
        $part = intdiv($montant, $mois->count());
        $parts = $mois->mapWithKeys(fn ($m, $i) => [$m => $part + ($i === $mois->count() - 1 ? $montant - $part * $mois->count() : 0)]);

        $login = mb_substr($login, 0, 20);
        $lock = Cache::lock('caisse_operation', 15);
        if (!$lock->get()) {
            throw new ErreurFacturation('Une autre opération de caisse est en cours d\'enregistrement. Réessayez dans un instant.', 409);
        }
        try {
            return DB::transaction(function () use ($parts, $annee, $mode, $codbanq, $reference, $ndest, $matricule, $numcli, $facture, $creer_facture, $taux_gestion, $codoper, $libelle, $libelle_recu, $codbranche, $sens, $login, $montant) {
                if ($creer_facture) {
                    $facture = $this->creer_facture((string) $numcli, $montant, $parts->keys()->all());
                }
                $numenregs = [];
                $maintenant = date('Y-m-d H:i:s');
                $avec_periode = in_array($codoper, [self::OP_PRIME, self::OP_SOCIETE], true);

                foreach ($parts as $m => $valeur) {
                    $periode = sprintf('%04d-%02d', $annee, $m);
                    $libel = $avec_periode ? $libelle.' POUR LE MOIS DE '.libelle_periode($periode) : $libelle;
                    $ligne = [
                        'typencais'      => $mode,
                        'codguich'       => null,
                        'ncpte'          => $reference !== '' ? $reference : null,
                        'ndest'          => $ndest,
                        'typeprel'       => $codoper === self::OP_SOCIETE ? 2 : 0,
                        'libel'          => mb_substr($libel, 0, 150),
                        'mtpreleve'      => $valeur,
                        'codetraite'     => '00',
                        'datenregistre'  => date('Y-m-d'),
                        'taux'           => 0,
                        'datexe'         => $periode.'-01',
                        'nmois'          => $m,
                        'nannee'         => $annee,
                        'matricule'      => $matricule,
                        'codbranche'     => $codbranche,
                        'codbanq'        => $codbanq,
                        'numcli'         => $numcli,
                        'etatanul'       => 0,
                        'codoper'        => $codoper,
                        'num_facture_societe_privee' => $facture->numfacture ?? null,
                        'cree_par'       => $login,
                        'taux_gestion'   => $taux_gestion,
                    ];
                    $numenreg = $this->ecrire($ligne, $sens === 'entree' ? 'enc' : 'sortie', $login, $maintenant);
                    $numenregs[] = $numenreg;

                    // Chèque ou virement : l'argent ne reste pas en caisse (sortie automatique, comme avant)
                    if ($sens === 'entree' && in_array($mode, self::MODES_SORTIE_AUTO, true)) {
                        $this->ecrire(array_merge($ligne, [
                            'codoper'          => self::OP_SORTIE_AUTO,
                            'datexe'           => date('Y-m-d'),
                            'numenreg_origine' => $numenreg,
                            'taux_gestion'     => null,
                        ]), 'sortie', $login, $maintenant);
                    }
                }

                if ($facture) {
                    $regle = (int) $facture->montant_regle + $montant;
                    DB::table('factureclient')->where('numfacture', $facture->numfacture)->update([
                        'montant_regle' => $regle,
                        'regle'         => $regle >= (int) $facture->montfacture ? 1 : 0,
                    ]);
                }

                DB::table('recu_comptabilite')->insert([
                    'montant'  => $montant,
                    'libelle'  => mb_substr($libelle_recu.' / '.$ndest, 0, 500),
                    'numenreg' => implode('|', $numenregs).'|',
                ]);

                return (object) ['numenreg' => $numenregs[0], 'numenregs' => $numenregs, 'montant' => $montant, 'codoper' => $codoper,
                    'facture_creee' => $creer_facture ? $facture->numfacture : null];
            });
        } finally {
            $lock->release();
        }
    }

    /**
     * Facture société créée par la caisse, du montant encaissé, avec la numérotation habituelle (SO-0725/2026).
     * assurecouvert reste NULL : c'est ce qui distingue ces factures (ni assurés ni détail) à l'annulation.
     */
    private function creer_facture(string $numcli, int $montant, array $mois): object
    {
        $annee = date('Y');
        $id = (int) DB::table('factureclient')->whereBetween('datefact', [$annee.'-01-01', $annee.'-12-31'])->max('id');
        do {
            $numfacture = 'SO-'.str_pad((string) ++$id, 4, '0', STR_PAD_LEFT).'/'.$annee;
        } while (DB::table('factureclient')->where('numfacture', $numfacture)->exists());

        DB::table('factureclient')->insert([
            'numfacture'    => $numfacture,
            'numcli'        => $numcli,
            'datefact'      => date('Y-m-d'),
            'tmontbase'     => $montant,
            'tmontmaj'      => 0,
            'tadhesion'     => 0,
            'montfacture'   => $montant,
            'assurecouvert' => null,
            'periode'       => count($mois),
            'pmois'         => min($mois),
            'id'            => $id,
            'regle'         => 0,
            'montant_regle' => 0,
        ]);

        return DB::table('factureclient')->where('numfacture', $numfacture)->first();
    }

    /** « POUR LE MOIS DE JANVIER 2026 » ou « POUR LES MOIS DE JANVIER, FEVRIER 2026 ». */
    public static function libelle_periodes(array $mois, int $annee): string
    {
        $noms = collect($mois)->sort()->map(fn ($m) => trim(preg_replace('/\s*\d{4}$/', '', libelle_periode(sprintf('%04d-%02d', $annee, $m)))));

        return ($noms->count() > 1 ? 'POUR LES MOIS DE ' : 'POUR LE MOIS DE ').$noms->implode(', ').' '.$annee;
    }

    private function ecrire(array $ligne, string $action, string $login, string $maintenant): string
    {
        $ligne['numencais'] = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
        $ligne['numenreg'] = generer_code_encaissement('encaissement', 'numenreg', 'E', 7);
        DB::table('encaissement')->insert($ligne);
        DB::table('ordre_recu_compta')->insert([
            'numenreg'   => $ligne['numenreg'],
            'datetirage' => $maintenant,
            'action'     => $action,
            'login'      => $login,
        ]);
        return $ligne['numenreg'];
    }

    /* ------------------------------------------------------------------ */
    /*  Annulation                                                         */
    /* ------------------------------------------------------------------ */

    /**
     * Annule le reçu qui contient l'opération (toutes ses lignes et leurs sorties automatiques).
     * Le jour même seulement, par l'agent qui l'a saisi ou par la comptabilité caisse.
     */
    public function annuler(string $numenreg, string $motif, string $login, string $profil): object
    {
        $motif = trim($motif);
        if (mb_strlen($motif) < 5) {
            throw new ErreurFacturation('Indiquez le motif de l\'annulation (5 caractères au moins).', 422);
        }

        $ligne = DB::table('encaissement as e')->join('ordre_recu_compta as o', 'o.numenreg', '=', 'e.numenreg')
            ->where('e.numenreg', $numenreg)->first(['e.*', 'o.login', 'o.action']);
        if (!$ligne) {
            throw new ErreurFacturation('Opération introuvable.', 404);
        }
        if ($ligne->datenregistre !== date('Y-m-d')) {
            throw new ErreurFacturation('Seules les opérations du jour peuvent être annulées.', 409);
        }
        if ((int) $ligne->etatanul === 1) {
            throw new ErreurFacturation('Cette opération est déjà annulée.', 409);
        }
        if ($ligne->login !== $login && !self::est_profil_caisse($profil)) {
            throw new ErreurFacturation('Seul l\'agent qui a saisi l\'opération ou la comptabilité caisse peut l\'annuler.', 403);
        }
        // Une sortie automatique s'annule avec son entrée
        if ($ligne->numenreg_origine) {
            $numenreg = $ligne->numenreg_origine;
        }
        if (DB::table('paiements')->where('mode_paiement', 'caisse')->where('reference_paiement', $numenreg)->exists()) {
            throw new ErreurFacturation('Ce paiement de remboursement individuel ne s\'annule pas depuis la caisse.', 409);
        }

        $groupe = $this->groupe_du_recu($numenreg);

        return DB::transaction(function () use ($groupe, $motif, $login) {
            $lignes = DB::table('encaissement')
                ->where(fn ($q) => $q->whereIn('numenreg', $groupe)->orWhereIn('numenreg_origine', $groupe))
                ->where(fn ($q) => $q->whereNull('etatanul')->orWhere('etatanul', '!=', 1))
                ->lockForUpdate()->get();

            // Anciennes sorties automatiques (avant le lien numenreg_origine) : même jour, même référence, même montant
            $anciennes = collect();
            foreach ($lignes->whereIn('typencais', self::MODES_SORTIE_AUTO)->where('codoper', '!=', self::OP_SORTIE_AUTO) as $l) {
                $auto = DB::table('encaissement')->where('datenregistre', $l->datenregistre)
                    ->where('codoper', self::OP_SORTIE_AUTO)->whereNull('numenreg_origine')
                    ->where('mtpreleve', $l->mtpreleve)->where('ncpte', $l->ncpte)->where('ndest', $l->ndest)
                    ->where(fn ($q) => $q->whereNull('etatanul')->orWhere('etatanul', '!=', 1))
                    ->whereNotIn('numenreg', $lignes->pluck('numenreg')->merge($anciennes->pluck('numenreg')))
                    ->first();
                if ($auto) {
                    $anciennes->push($auto);
                }
            }
            $toutes = $lignes->merge($anciennes);

            // Facture de société : on retire le montant réglé
            foreach ($toutes->where('codoper', self::OP_SOCIETE)->whereNotNull('num_facture_societe_privee')->groupBy('num_facture_societe_privee') as $num => $ls) {
                if (in_array($num, ['', '0'], true)) {
                    continue;
                }
                $f = DB::table('factureclient')->where('numfacture', $num)->lockForUpdate()->first();
                if ($f) {
                    $regle = max(0, (int) $f->montant_regle - (int) $ls->sum('mtpreleve'));
                    DB::table('factureclient')->where('numfacture', $num)->update([
                        'montant_regle' => $regle,
                        'regle'         => $regle >= (int) $f->montfacture && $regle > 0 ? 1 : 0,
                    ]);
                    // Facture créée par la caisse : annulée avec son encaissement (mise à zéro, le numéro n'est pas réattribué)
                    if ($f->assurecouvert === null && $regle === 0) {
                        DB::table('factureclient')->where('numfacture', $num)
                            ->update(['tmontbase' => 0, 'montfacture' => 0, 'regle' => 1]);
                    }
                }
            }

            DB::table('encaissement')->whereIn('numenreg', $toutes->pluck('numenreg'))->update([
                'etatanul'         => 1,
                'motif_annulation' => mb_substr($motif, 0, 255),
                'annule_par'       => mb_substr($login, 0, 50),
                'date_annulation'  => date('Y-m-d H:i:s'),
            ]);

            return (object) [
                'nb'      => $toutes->count(),
                'montant' => (int) $lignes->whereNull('numenreg_origine')->sum('mtpreleve'),
            ];
        });
    }

    /** Numéros d'opération du reçu groupé qui contient $numenreg. */
    private function groupe_du_recu(string $numenreg): array
    {
        $recu = DB::table('recu_comptabilite')->where('numenreg', 'like', '%'.$numenreg.'|%')->orderByDesc('id')->value('numenreg');
        $groupe = $recu ? array_values(array_filter(explode('|', $recu))) : [];
        return in_array($numenreg, $groupe, true) ? $groupe : [$numenreg];
    }

    /* ------------------------------------------------------------------ */
    /*  Fonds maladie des sociétés                                         */
    /* ------------------------------------------------------------------ */

    /** Dépôts de fonds maladie : tous les règlements prime société (opération 4, avec ou sans facture), non annulés. */
    private function depots()
    {
        return $this->avec_taux_gestion(DB::table('encaissement as e'))
            ->where('e.codoper', self::OP_SOCIETE)
            ->whereNotNull('e.numcli')->where('e.numcli', '!=', '')
            ->where(fn ($q) => $q->whereNull('e.etatanul')->orWhere('e.etatanul', '!=', 1));
    }

    /** Ajoute la société mère (alias cg) d'un encaissement « e », pour son taux de gestion. */
    private function avec_taux_gestion($requete)
    {
        return $requete->leftJoin('sousclients as sg', 'sg.numsouscli', '=', 'e.numcli')
            ->leftJoin('client as cg', 'cg.numcli', '=', DB::raw('COALESCE(sg.numcli, e.numcli)'));
    }

    /** Sinistres validés d'une ou plusieurs sociétés (consommation du fonds). */
    private function consommation()
    {
        return DB::table('recepsin as r')->where('r.valide', 1)->whereNotNull('r.datevalide');
    }

    /**
     * Situation du fonds de chaque société sur la période :
     * déposé (primes moins frais de gestion), consommé (sinistres validés), solde, dernier dépôt.
     * Sociétés retenues : au moins un dépôt de fonds dans la période ou les 12 mois précédents.
     */
    public function fonds_societes(string $du, string $au): Collection
    {
        $debut_liste = date('Y-m-d', strtotime($du.' -12 months'));
        $meres = DB::table('sousclients')->pluck('numcli', 'numsouscli')->mapWithKeys(fn ($m, $s) => [trim($s) => (int) $m]);
        $depots = $this->depots()->whereBetween('e.datenregistre', [$debut_liste, $au])
            ->groupBy('e.numcli')
            ->selectRaw('e.numcli, SUM(CASE WHEN e.datenregistre >= ? THEN '.self::SQL_NET.' ELSE 0 END) AS depose', [$du])
            ->selectRaw('SUM(CASE WHEN e.datenregistre >= ? THEN e.mtpreleve ELSE 0 END) AS primes', [$du])
            ->selectRaw('SUM(CASE WHEN e.datenregistre >= ? THEN 1 ELSE 0 END) AS nb_depots', [$du])
            ->selectRaw('MAX(e.datenregistre) AS dernier_depot')
            ->get()
            // Une sous-société alimente le fonds de sa société mère
            ->groupBy(fn ($r) => ctype_digit(trim($r->numcli)) ? (int) $r->numcli : ($meres[trim($r->numcli)] ?? 0))
            ->forget(0)
            ->map(fn ($g) => (object) [
                'depose'        => $g->sum('depose'),
                'primes'        => $g->sum('primes'),
                'nb_depots'     => $g->sum('nb_depots'),
                'dernier_depot' => $g->max('dernier_depot'),
            ]);

        if ($depots->isEmpty()) {
            return collect();
        }

        $conso = $this->consommation()->whereIn('r.numcli', $depots->keys())
            ->whereBetween('r.datevalide', [$du.' 00:00:00', $au.' 23:59:59'])
            ->groupBy('r.numcli')
            ->selectRaw('r.numcli, COALESCE(SUM(r.montpaye), 0) AS consomme, COUNT(*) AS nb_sinistres')
            ->get()->keyBy(fn ($r) => (int) $r->numcli);

        $clients = DB::table('client')->whereIn('numcli', $depots->keys())->get(['numcli', 'nomcli', 'telcli', 'email', 'tauxgest'])->keyBy('numcli');

        return $depots->map(function ($d, $numcli) use ($conso, $clients) {
            $c = $conso->get($numcli);
            $depose = (int) $d->depose;
            $consomme = (int) ($c->consomme ?? 0);
            return (object) [
                'numcli'        => $numcli,
                'nomcli'        => trim($clients[$numcli]->nomcli ?? ('Client '.$numcli)),
                'primes'        => (int) $d->primes,
                'frais'         => (int) $d->primes - $depose,
                'taux_gestion'  => (float) ($clients[$numcli]->tauxgest ?? 0),
                'depose'        => $depose,        // net des frais de gestion
                'nb_depots'     => (int) $d->nb_depots,
                'consomme'      => $consomme,
                'nb_sinistres'  => (int) ($c->nb_sinistres ?? 0),
                'solde'         => $depose - $consomme,
                'taux'          => $depose > 0 ? round($consomme * 100 / $depose) : null,
                'dernier_depot' => $d->dernier_depot,
            ];
        })->sortBy(fn ($f) => [$f->solde < 0 ? 0 : 1, $f->nomcli])->values();
    }

    /** Situation du fonds d'une société (carte affichée pendant la saisie d'un dépôt). */
    public function fonds_societe(object $societe, ?string $du = null, ?string $au = null): object
    {
        $du = $du ?: date('Y').'-01-01';
        $au = $au ?: date('Y-m-d');
        $versements = $this->depots()->whereIn('e.numcli', $societe->codes)->whereBetween('e.datenregistre', [$du, $au])
            ->selectRaw('COALESCE(SUM(e.mtpreleve), 0) AS primes, COALESCE(SUM('.self::SQL_FRAIS.'), 0) AS frais')->first();
        $depose = (int) $versements->primes - (int) $versements->frais;
        $consomme = (int) $this->consommation()->where('r.numcli', $societe->mere)
            ->whereBetween('r.datevalide', [$du.' 00:00:00', $au.' 23:59:59'])->sum('r.montpaye');
        $dernier = $this->depots()->whereIn('e.numcli', $societe->codes)->orderByDesc('e.datenregistre')
            ->first(['e.datenregistre', DB::raw(self::SQL_NET.' AS net'), 'e.libel']);

        return (object) [
            'du' => $du, 'au' => $au,
            'societe' => $societe,
            'primes' => (int) $versements->primes, 'frais' => (int) $versements->frais,
            'depose' => $depose, 'consomme' => $consomme, 'solde' => $depose - $consomme,
            'taux' => $depose > 0 ? round($consomme * 100 / $depose) : null,
            'dernier_depot' => $dernier,
        ];
    }

    /**
     * Relevé mois par mois d'une société : dépôts, sinistres validés, solde cumulé ; et la liste des dépôts.
     */
    public function releve_fonds(int $numcli, string $du, string $au): object
    {
        $client = DB::table('client')->where('numcli', $numcli)->first(['numcli', 'nomcli', 'telcli', 'email', 'adresse']);
        if (!$client) {
            throw new ErreurFacturation('Société introuvable.', 404);
        }
        $codes = $this->societe((string) $numcli)->codes;

        $depots_mois = $this->depots()->whereIn('e.numcli', $codes)->whereBetween('e.datenregistre', [$du, $au])
            ->groupByRaw("DATE_FORMAT(e.datenregistre, '%Y-%m')")
            ->selectRaw("DATE_FORMAT(e.datenregistre, '%Y-%m') AS mois, SUM(".self::SQL_NET.") AS montant")
            ->pluck('montant', 'mois');
        $conso_mois = $this->consommation()->where('r.numcli', $numcli)
            ->whereBetween('r.datevalide', [$du.' 00:00:00', $au.' 23:59:59'])
            ->groupByRaw("DATE_FORMAT(r.datevalide, '%Y-%m')")
            ->selectRaw("DATE_FORMAT(r.datevalide, '%Y-%m') AS mois, SUM(r.montpaye) AS montant, COUNT(*) AS nb")
            ->get()->keyBy('mois');

        $mois = [];
        $cumul = 0;
        for ($m = substr($du, 0, 7); $m <= substr($au, 0, 7); $m = date('Y-m', strtotime($m.'-01 +1 month'))) {
            $dep = (int) ($depots_mois[$m] ?? 0);
            $con = (int) ($conso_mois[$m]->montant ?? 0);
            $cumul += $dep - $con;
            $mois[] = (object) ['mois' => $m, 'depose' => $dep, 'consomme' => $con, 'nb_sinistres' => (int) ($conso_mois[$m]->nb ?? 0), 'solde' => $cumul];
        }

        $depots = $this->depots()->whereIn('e.numcli', $codes)->whereBetween('e.datenregistre', [$du, $au])
            ->leftJoin('typencais as t', 't.typencais', '=', 'e.typencais')
            ->leftJoin('banque as b', 'b.codbanq', '=', 'e.codbanq')
            ->orderByDesc('e.datenregistre')->orderByDesc('e.numenreg')
            ->get(['e.numenreg', 'e.numcli', 'e.ndest', 'e.datenregistre', 'e.mtpreleve', 'e.libel', 'e.ncpte', 'e.nmois', 'e.nannee', 't.libtypencais', 'b.libbanq',
                   DB::raw('COALESCE(e.taux_gestion, cg.tauxgest, 0) AS taux'), DB::raw(self::SQL_FRAIS.' AS frais'), DB::raw(self::SQL_NET.' AS net')]);

        return (object) [
            'primes'   => (int) $depots->sum('mtpreleve'),
            'frais'    => (int) $depots->sum('frais'),
            'client'   => $client,
            'du'       => $du,
            'au'       => $au,
            'mois'     => $mois,
            'depots'   => $depots,
            'depose'   => (int) collect($mois)->sum('depose'),
            'consomme' => (int) collect($mois)->sum('consomme'),
            'solde'    => $cumul,
        ];
    }

    /** Factures non réglées d'une société. */
    public function factures_ouvertes(string $numcli): Collection
    {
        return DB::table('factureclient')->where('numcli', $numcli)
            ->where(fn ($q) => $q->whereNull('regle')->orWhere('regle', 0))
            ->where('datefact', '>', '2023-12-01')
            ->orderBy('datefact')
            ->get(['numfacture', 'datefact', 'pmois', 'montfacture', 'montant_regle'])
            ->map(function ($f) {
                $f->montant_regle = (int) $f->montant_regle;
                $f->reste = (int) $f->montfacture - $f->montant_regle;
                return $f;
            })
            ->filter(fn ($f) => $f->reste > 0)->values();
    }

    /* ------------------------------------------------------------------ */

    /** Mouvements de caisse pris en compte dans le solde (hors report, hors annulés). */
    private function mouvements()
    {
        return DB::table('encaissement as e')
            ->join('ordre_recu_compta as o', 'o.numenreg', '=', 'e.numenreg')
            ->whereIn('o.action', ['enc', 'sortie'])
            ->where(fn ($q) => $q->whereNull('e.codoper')->orWhere('e.codoper', '!=', self::OP_REPORT))
            ->where(fn ($q) => $q->whereNull('e.etatanul')->orWhere('e.etatanul', '!=', 1));
    }
}
