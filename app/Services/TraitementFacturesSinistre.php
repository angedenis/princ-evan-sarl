<?php

namespace App\Services;

use App\Models\All_model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Réception et validation (liquidation) au siège des factures du nouveau circuit
 * (recepsin.id_facture renseigné, bons listés dans facture_presta_bons).
 *
 * Différence avec l'ancien circuit : les bons recopiés dans decompt sont exactement ceux que le
 * prestataire a facturés, et non plus « tous les bons du prestataire sur la période et la société ».
 * Les bons détachés ou facturés sur une autre facture de la même période ne sont donc pas repris.
 *
 * Statuts (recepsin.statut et facture_presta.statut) :
 *   depose → pieces_manquantes (facultatif) → recu → valide
 *
 * Les factures de l'ancien circuit (id_facture vide) gardent le traitement historique du contrôleur.
 */
class TraitementFacturesSinistre
{
    private All_model $all_model;

    public function __construct(?All_model $all_model = null)
    {
        $this->all_model = $all_model ?? new All_model();
    }

    /* ------------------------------------------------------------------ */
    /*  Lecture                                                           */
    /* ------------------------------------------------------------------ */

    /** Vrai si les lignes de ce règlement viennent du nouveau circuit. */
    public function est_nouveau_circuit(string $numregle): bool
    {
        return DB::table('recepsin')->where('numregle', $numregle)->whereNotNull('id_facture')->exists();
    }

    /**
     * Factures (en-têtes) d'un règlement, avec le nombre de bons et le montant facturé par ligne société.
     * @return Collection  lignes recepsin enrichies : nomcli, nb_bons, montant_facture, facture (en-tête)
     */
    public function lignes_du_reglement(string $numregle): Collection
    {
        $lignes = collect(DB::select(
            "SELECT recepsin.*, client.nomcli,
                    (SELECT COUNT(*) FROM facture_presta_bons b WHERE b.numrecep = recepsin.numrecep) AS nb_bons,
                    (SELECT COALESCE(SUM(b.montant), 0) FROM facture_presta_bons b WHERE b.numrecep = recepsin.numrecep) AS montant_facture,
                    (SELECT COUNT(*) FROM decompt d WHERE d.numrecep = recepsin.numrecep) AS nb_bons_saisis
             FROM recepsin
             JOIN client ON client.numcli = recepsin.numcli
             WHERE recepsin.numregle = :numregle
               AND recepsin.id_facture IS NOT NULL
             ORDER BY recepsin.numcli",
            ['numregle' => $numregle]
        ));

        $factures = DB::table('facture_presta')->whereIn('id', $lignes->pluck('id_facture')->unique()->all())->get()->keyBy('id');

        return $lignes->map(function ($ligne) use ($factures) {
            $ligne->facture = $factures[$ligne->id_facture] ?? null;
            return $ligne;
        });
    }

    /**
     * Contrôle d'une ligne société avant validation : bons facturés absents du décompte,
     * ou enregistrés dans le décompte d'un autre sinistre.
     * @return array{manquants: string[], ailleurs: array<string,string>}
     */
    public function controle_decompte(string $numrecep): array
    {
        $bons = DB::table('facture_presta_bons')->where('numrecep', $numrecep)->get(['source', 'numbon']);
        $numeros = $bons->mapWithKeys(fn ($b) => [self::numbon_decompte($b->source, $b->numbon) => $b->numbon]);

        $presents = DB::table('decompt')->whereIn('numbon', $numeros->keys()->all())->pluck('numrecep', 'numbon');

        $manquants = [];
        $ailleurs = [];
        foreach ($numeros as $numbon_decompte => $numbon) {
            if (!$presents->has($numbon_decompte)) {
                $manquants[] = $numbon;
            } elseif ((string) $presents[$numbon_decompte] !== $numrecep) {
                $ailleurs[$numbon] = (string) $presents[$numbon_decompte];
            }
        }

        return ['manquants' => $manquants, 'ailleurs' => $ailleurs];
    }

    /* ------------------------------------------------------------------ */
    /*  Réception                                                         */
    /* ------------------------------------------------------------------ */

    /**
     * Réceptionne les lignes non traitées d'un règlement : recopie dans decompt les bons facturés,
     * puis passe les lignes et les factures au statut « recu ».
     * @return array{lignes: int, inseres: int, deja_presents: int, conflits: array<string,string>}
     */
    public function receptionner(string $numregle, string $datedep, int $codmed, ?string $observation, string $utilisateur): array
    {
        $lignes = DB::table('recepsin')->where('numregle', $numregle)->whereNotNull('id_facture')->get();
        
        if ($lignes->isEmpty()) {
            throw new ErreurFacturation('Aucune facture du portail sur ce numéro de règlement.', 404);
        }

        $a_traiter = $lignes->where('traite', '!=', 1);
        if ($a_traiter->isEmpty()) {
            throw new ErreurFacturation('Ces factures ont déjà été réceptionnées.', 409);
        }

        foreach ($a_traiter as $ligne) {
            if (!All_model::validateFactureDates($datedep, $ligne->datfact, date('Y-m-d'))) {
                throw new ErreurFacturation('La date de dépôt doit être postérieure ou égale à la date de facture ('.date_fr($ligne->datfact).') et ne pas dépasser la date du jour.', 422);
            }
        }

        $utilisateur = mb_substr($utilisateur, 0, 50);

        return DB::transaction(function () use ($a_traiter, $datedep, $codmed, $observation, $utilisateur) {
            $bilan = ['lignes' => 0, 'inseres' => 0, 'deja_presents' => 0, 'conflits' => []];
            $maintenant = now();

            foreach ($a_traiter as $ligne) {
                $resultat = $this->recopier_bons_dans_decompte($ligne);
                $bilan['inseres'] += $resultat['inseres'];
                $bilan['deja_presents'] += $resultat['deja_presents'];
                $bilan['conflits'] += $resultat['conflits'];

                DB::table('recepsin')->where('numrecep', $ligne->numrecep)->update([
                    'datdep'     => $datedep,
                    'codmed'     => $codmed,
                    'traite'     => 1,
                    'statut'     => 'recu',
                    'updated_at' => $maintenant,
                ]);
                $bilan['lignes']++;
            }

            // Un bon facturé déjà présent dans le décompte d'un autre sinistre : on n'enregistre rien,
            // le service sinistre doit d'abord régler ce doublon.
            if ($bilan['conflits']) {
                $exemples = collect($bilan['conflits'])->take(3)->map(fn ($numrecep, $numbon) => $numbon.' (sinistre '.$numrecep.')')->implode(', ');
                throw new ErreurFacturation(count($bilan['conflits']).' bon(s) facturé(s) figurent déjà sur un autre sinistre : '.$exemples.'. Réception annulée.', 409);
            }

            foreach ($a_traiter->pluck('id_facture')->unique() as $id_facture) {
                $this->mettre_a_jour_statut_facture((int) $id_facture, [
                    'recu_par'              => $utilisateur,
                    'observation_reception' => $observation ?: null,
                ]);
            }

            return $bilan;
        });
    }

    /** Dossier papier incomplet : rien n'est recopié, la facture attend les pièces. */
    public function signaler_pieces_manquantes(string $numregle, string $observation, string $utilisateur): int
    {
        $observation = trim($observation);
        if ($observation === '') {
            throw new ErreurFacturation('Précisez les pièces manquantes.', 422);
        }

        $lignes = DB::table('recepsin')->where('numregle', $numregle)->whereNotNull('id_facture')->where('traite', '!=', 1)->get();
        if ($lignes->isEmpty()) {
            throw new ErreurFacturation('Aucune facture en attente de réception sur ce numéro de règlement.', 404);
        }

        return DB::transaction(function () use ($lignes, $observation, $utilisateur) {
            DB::table('recepsin')->whereIn('numrecep', $lignes->pluck('numrecep')->all())
                ->update(['statut' => 'pieces_manquantes', 'updated_at' => now()]);

            DB::table('facture_presta')->whereIn('id', $lignes->pluck('id_facture')->unique()->all())->update([
                'statut'                => 'pieces_manquantes',
                'recu_par'              => mb_substr($utilisateur, 0, 50),
                'observation_reception' => $observation,
                'updated_at'            => now(),
            ]);

            return $lignes->count();
        });
    }

    /**
     * Recopie dans decompt les bons facturés sur une ligne recepsin (une ligne decompt par bon).
     * Même format que l'ancien circuit (préfixes de numbon, taux de couverture, affections des consultations).
     */
    private function recopier_bons_dans_decompte(object $ligne): array
    {
        $bilan = ['inseres' => 0, 'deja_presents' => 0, 'conflits' => []];
        $bons_factures = DB::table('facture_presta_bons')->where('numrecep', $ligne->numrecep)->get();

        foreach ($bons_factures->groupBy('source') as $source => $bons) {
            $details = $this->details_bons($source, $bons->pluck('numbon')->all());

            foreach ($bons as $bon_facture) {
                $detail = $details[(string) $bon_facture->numbon] ?? null;
                if ($detail === null) {
                    // Bon supprimé de sa table d'origine depuis la facturation : on garde la trace avec le montant facturé
                    $detail = (object) [
                        'datebon' => $bon_facture->date_bon, 'finsej' => null, 'montant' => $bon_facture->montant,
                        'partsog' => $bon_facture->montant, 'matricule' => $bon_facture->matricule, 'codgaran' => null,
                    ];
                }

                $numbon_decompte = self::numbon_decompte($source, $bon_facture->numbon);
                $existant = DB::table('decompt')->where('numbon', $numbon_decompte)->value('numrecep');

                if ($existant !== null) {
                    if ((string) $existant === (string) $ligne->numrecep) {
                        $bilan['deja_presents']++;
                    } else {
                        $bilan['conflits'][$bon_facture->numbon] = (string) $existant;
                    }
                    continue;
                }

                $date_soin = self::date_propre($detail->datebon);
                $codgaran = $detail->codgaran;

                DB::table('decompt')->insert([
                    'numbon'          => $numbon_decompte,
                    'datsoin'         => $date_soin,
                    'datfsoin'        => self::date_propre($detail->finsej ?? null) ?? $date_soin,
                    'montsoin'        => $detail->montant,
                    'montremb'        => $detail->partsog,
                    'montbase'        => 0,
                    'montexcl'        => 0,
                    'motif'           => ' ',
                    'datcrea'         => date('Y-m-d'),
                    'matricule'       => $detail->matricule,
                    'codgaran'        => $codgaran,
                    'numrecep'        => $ligne->numrecep,
                    'idbon'           => $ligne->refact,
                    'codpresta'       => $ligne->codpresta,
                    'numcli'          => $ligne->numcli,
                    'tauxpol'         => $codgaran ? $this->all_model->recuperation_du_taux_de_couverture($codgaran, $ligne->numcli, $detail->matricule) : 0,
                    'type_bon'        => $source,
                    'montant_reclame' => $bon_facture->montant,
                ]);
                $bilan['inseres']++;

                if ($source === 'bon') {
                    $this->recopier_affections($bon_facture->numbon, $numbon_decompte);
                }
            }
        }

        return $bilan;
    }

    /** Détails des bons dans leur table d'origine, indexés par numéro. */
    private function details_bons(string $source, array $numeros): Collection
    {
        $requete = match ($source) {
            'bon' => DB::table('bon')->whereIn('numbon', $numeros)->select([
                'numbon as numero', 'datebon', DB::raw('NULL as finsej'), 'montant', 'partsog', 'matricule', 'codgaran',
            ]),
            'bondanalyse' => DB::table('bondanalyse')->whereIn('numbonanal', $numeros)->select([
                'numbonanal as numero', 'datebon', DB::raw('NULL as finsej'), 'montant_brut as montant', 'part_sogemad as partsog', 'matricule', DB::raw("'FREXAM' as codgaran"),
            ]),
            'prischar' => DB::table('prischar')->whereIn('numpch', $numeros)->select([
                'numpch as numero', 'datepch as datebon', 'finsej', 'montsoin as montant', 'montremb as partsog', 'matricule', 'codgaran',
            ]),
            'medicservis' => DB::table('medicservis')->whereIn('numbon', $numeros)->select([
                'numbon as numero', 'Dateservi as datebon', DB::raw('NULL as finsej'), 'mtbon as montant', 'partsogemad as partsog', 'matricule',
                DB::raw("CASE WHEN complementaire = 1 THEN 'PHCOMP' ELSE 'PRODPHAR' END as codgaran"),
            ]),
            default => throw new ErreurFacturation('Type de bon inconnu : '.$source, 500),
        };

        return $requete->get()->keyBy(fn ($b) => (string) $b->numero);
    }

    private function recopier_affections(string $numbon, string $numbon_decompte): void
    {
        $affections = DB::table('soin')->where('numbon', $numbon)->pluck('codeaff');
        if ($affections->isEmpty()) {
            $affections = DB::table('soin_pharma')->where('numbon', $numbon)->pluck('codeaff');
        }

        foreach ($affections->unique() as $codpat) {
            $ligne = ['codpat' => $codpat, 'numbon' => $numbon_decompte];
            if (!DB::table('detailpath')->where($ligne)->exists()) {
                DB::table('detailpath')->insert($ligne);
            }
        }
    }

    /* ------------------------------------------------------------------ */
    /*  Validation (liquidation)                                          */
    /* ------------------------------------------------------------------ */

    /**
     * Valide une ligne société : montants liquidés à partir du décompte, décision par bon,
     * puis statut « valide » (et la facture entière quand toutes ses lignes le sont).
     */
    public function valider(string $numrecep, string $utilisateur): object
    {
        $ligne = DB::table('recepsin')->where('numrecep', $numrecep)->first();
        if (!$ligne) {
            throw new ErreurFacturation('Sinistre introuvable.', 404);
        }
        if ((int) $ligne->valide === 1) {
            throw new ErreurFacturation('Cette facture est déjà validée.', 409);
        }
        if ($ligne->id_facture === null) {
            throw new ErreurFacturation('Facture de l\'ancien circuit : à traiter par la validation habituelle.', 422);
        }
        if ((int) $ligne->traite !== 1) {
            throw new ErreurFacturation('Cette facture n\'a pas encore été réceptionnée'.($ligne->statut === 'pieces_manquantes' ? ' (pièces manquantes)' : '').'.', 409);
        }

        $controle = $this->controle_decompte($numrecep);
        if ($controle['manquants']) {
            throw new ErreurFacturation(
                count($controle['manquants']).' bon(s) facturé(s) absent(s) du décompte (ex. '.implode(', ', array_slice($controle['manquants'], 0, 3)).'). '
                .'Saisissez-les, avec un montant exclu si le bon est rejeté, avant de valider.',
                409
            );
        }

        $utilisateur = mb_substr($utilisateur, 0, 50);

        return DB::transaction(function () use ($ligne, $utilisateur) {
            $maintenant = now();

            // Décision par bon : rejeté (rien remboursé), partiel (moins que réclamé) ou accepté
            DB::update(
                "UPDATE decompt SET
                    montant_rejete   = GREATEST(COALESCE(montant_reclame, montremb, 0) - COALESCE(montremb, 0), 0),
                    montant_ticket   = GREATEST(COALESCE(montsoin, 0) - COALESCE(montexcl, 0) - COALESCE(montremb, 0), 0),
                    decision         = CASE
                                          WHEN COALESCE(montremb, 0) <= 0 THEN 'rejetee'
                                          WHEN COALESCE(montremb, 0) < COALESCE(montant_reclame, montremb) THEN 'partielle'
                                          ELSE 'acceptee'
                                       END,
                    liquide_par      = :utilisateur,
                    date_liquidation = :maintenant,
                    updated_at       = :maj
                 WHERE numrecep = :numrecep",
                ['utilisateur' => $utilisateur, 'maintenant' => $maintenant, 'maj' => $maintenant, 'numrecep' => $ligne->numrecep]
            );

            $totaux = DB::table('decompt')->where('numrecep', $ligne->numrecep)->selectRaw(
                'COALESCE(SUM(montsoin), 0) AS soins, COALESCE(SUM(montremb), 0) AS liquide, COALESCE(SUM(montexcl), 0) AS exclu,
                 COALESCE(SUM(montant_ticket), 0) AS ticket, COUNT(*) AS nb_bons'
            )->first();

            $reclame = (int) ($ligne->montant_reclame ?? $ligne->montdepot ?? 0);
            $liquide = (int) $totaux->liquide;

            DB::table('recepsin')->where('numrecep', $ligne->numrecep)->update([
                // Colonnes historiques, lues par les étapes suivantes (quittance, règlement)
                'montantsin'       => (int) $totaux->soins,
                'montpaye'         => $liquide,
                'montrejet'        => (int) $totaux->exclu,
                'valide'           => 1,
                'datevalide'       => $maintenant->format('Y-m-d'),
                'user_valide'      => $utilisateur,
                // Nouveau circuit : le réclamé ne change pas, le liquidé et le rejeté sont séparés
                'montant_soins'    => (int) $totaux->soins,
                'montant_liquide'  => $liquide,
                'montant_ticket'   => (int) $totaux->ticket,
                'montant_rejete'   => max($reclame - $liquide, 0),
                'statut'           => 'valide',
                'liquide_par'      => $utilisateur,
                'date_liquidation' => $maintenant,
                'updated_at'       => $maintenant,
            ]);

            $this->mettre_a_jour_statut_facture((int) $ligne->id_facture);

            return (object) [
                'numrecep' => $ligne->numrecep,
                'reclame'  => $reclame,
                'liquide'  => $liquide,
                'rejete'   => max($reclame - $liquide, 0),
                'nb_bons'  => (int) $totaux->nb_bons,
            ];
        });
    }

    /** Après annulation d'une validation au siège : la ligne revient « recu », la facture suit. */
    public function apres_annulation_validation(array $numreceps): void
    {
        $lignes = DB::table('recepsin')->whereIn('numrecep', $numreceps)->whereNotNull('id_facture')->get(['numrecep', 'id_facture', 'traite']);
        if ($lignes->isEmpty()) {
            return;
        }

        foreach ($lignes as $ligne) {
            DB::table('recepsin')->where('numrecep', $ligne->numrecep)->update([
                'statut'           => (int) $ligne->traite === 1 ? 'recu' : 'depose',
                'montant_liquide'  => null,
                'montant_rejete'   => null,
                'montant_ticket'   => null,
                'liquide_par'      => null,
                'date_liquidation' => null,
                'updated_at'       => now(),
            ]);
        }

        foreach ($lignes->pluck('id_facture')->unique() as $id_facture) {
            $this->mettre_a_jour_statut_facture((int) $id_facture);
        }
    }

    /**
     * Statut d'une facture déduit de ses lignes société : le moins avancé l'emporte
     * (une facture n'est « valide » que si toutes ses lignes le sont).
     */
    private function mettre_a_jour_statut_facture(int $id_facture, array $autres_colonnes = []): void
    {
        $ordre = ['depose' => 0, 'pieces_manquantes' => 1, 'recu' => 2, 'valide' => 3, 'paye' => 4];
        $statuts = DB::table('recepsin')->where('id_facture', $id_facture)->pluck('statut')
            ->map(fn ($s) => array_key_exists((string) $s, $ordre) ? (string) $s : 'depose');

        if ($statuts->isEmpty()) {
            return;
        }

        $statut = $statuts->sortBy(fn ($s) => $ordre[$s])->first();

        DB::table('facture_presta')->where('id', $id_facture)->update($autres_colonnes + [
            'statut'     => $statut,
            'updated_at' => now(),
        ]);
    }

    /* ------------------------------------------------------------------ */
    /*  Outils                                                            */
    /* ------------------------------------------------------------------ */

    /** Numéro du bon dans decompt (préfixes historiques : consultation « 0000…C », pharmacie « 0000… »). */
    public static function numbon_decompte(string $source, string $numbon): string
    {
        return match ($source) {
            'bon'         => '0000'.$numbon.'C',
            'medicservis' => '0000'.$numbon,
            default       => $numbon,
        };
    }

    private static function date_propre($date): ?string
    {
        $date = substr((string) $date, 0, 10);
        return ($date === '' || $date === '0000-00-00') ? null : $date;
    }
}
