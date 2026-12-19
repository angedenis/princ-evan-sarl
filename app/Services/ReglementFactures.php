<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Règlement au prestataire des factures validées, par chèque, virement ou mobile money.
 *
 * Données écrites :
 *  - paiements : une ligne par numéro de règlement payé, toutes reliées par le même « lot » (une opération) ;
 *  - reglement : colonnes historiques (regler, montregle, numcheq, codbanq...) lues par la suite du circuit
 *                (remise de chèque, bordereau, archivage), plus mode_paiement et statut ;
 *  - recepsin / facture_presta (factures du portail) : montant effectivement versé et statut « paye ».
 *
 * Chèque : reste à remettre au prestataire (étape « remise de chèque » inchangée).
 * Virement et mobile money : l'argent est envoyé directement, le règlement est donc aussi marqué remis.
 *
 * Le remboursement individuel (SINDIV, passage par la caisse) garde son traitement historique.
 */
class ReglementFactures
{
    public const MODES = [
        'cheque'       => ['libelle' => 'Chèque',       'reference' => 'N° du chèque',          'longueur' => 20],
        'virement'     => ['libelle' => 'Virement',     'reference' => 'Référence du virement', 'longueur' => 50],
        'mobile_money' => ['libelle' => 'Mobile money', 'reference' => 'ID de la transaction',  'longueur' => 50],
    ];

    public const OPERATEURS = [
        'orange_money' => 'Orange Money',
        'mtn_momo'     => 'MTN MoMo',
        'moov_money'   => 'Moov Money',
        'wave'         => 'Wave',
    ];

    /* ------------------------------------------------------------------ */
    /*  Lecture                                                           */
    /* ------------------------------------------------------------------ */

    /**
     * Règlements d'un prestataire pas encore réglés ayant au moins une ligne validée.
     * nb_non_valides > 0 : des lignes attendent encore la validation, le règlement n'est pas encore payable
     * (le payer fermerait le règlement et ces lignes ne seraient jamais payées).
     */
    public function reglements_a_payer(string $codpresta, ?string $periode, ?string $codcomp): Collection
    {
        $requete = DB::table('reglement')
            ->join('recepsin', 'recepsin.numregle', '=', 'reglement.numregle')
            ->join('client', 'client.numcli', '=', 'recepsin.numcli')
            ->where('recepsin.codpresta', $codpresta)
            ->where('reglement.datecrea', '>=', '2000-01-01')
            ->where('reglement.numregle', 'like', 'CO%')
            ->where(fn ($q) => $q->whereNull('reglement.regler')->orWhere('reglement.regler', '!=', 1))
            ->where(fn ($q) => $q->whereNull('reglement.remise')->orWhere('reglement.remise', '!=', 1))
            ->where(fn ($q) => $q->whereNull('recepsin.archive')->orWhere('recepsin.archive', '!=', 1))
            ->when($periode, fn ($q) => $q->where('recepsin.periodconso', $periode))
            ->when($codcomp, fn ($q) => $q->where('client.codcomp', $codcomp))
            ->groupBy('reglement.numregle', 'reglement.datecrea')
            // Au moins une ligne validée avec un montant ; les règlements incomplets sont affichés mais pas payables
            ->havingRaw('SUM(CASE WHEN recepsin.valide = 1 AND recepsin.traite = 1 THEN recepsin.montpaye ELSE 0 END) > 0')
            ->orderBy('reglement.datecrea')
            ->selectRaw("reglement.numregle, reglement.datecrea,
                COUNT(*) AS nb_sinistres,
                COUNT(DISTINCT recepsin.numcli) AS nb_societes,
                GROUP_CONCAT(DISTINCT client.nomcli ORDER BY client.nomcli SEPARATOR ', ') AS societes,
                GROUP_CONCAT(DISTINCT recepsin.periodconso ORDER BY recepsin.periodconso SEPARATOR ', ') AS periodes,
                GROUP_CONCAT(DISTINCT recepsin.refact ORDER BY recepsin.refact SEPARATOR ', ') AS factures,
                MAX(recepsin.datevalide) AS date_validation,
                COALESCE(SUM(recepsin.montdepot), 0) AS montdepot,
                COALESCE(SUM(recepsin.montpaye), 0) AS montpaye,
                COALESCE(SUM(recepsin.montrejet), 0) AS montrejet,
                SUM(CASE WHEN recepsin.valide = 1 AND recepsin.traite = 1 THEN 0 ELSE 1 END) AS nb_non_valides,
                SUM(CASE WHEN recepsin.id_facture IS NOT NULL THEN 1 ELSE 0 END) AS nb_portail");

        return $requete->get();
    }

    /** Lignes société des règlements choisis, pour le récapitulatif avant paiement. */
    public function lignes_des_reglements(array $numeros): Collection
    {
        return DB::table('recepsin')
            ->join('client', 'client.numcli', '=', 'recepsin.numcli')
            ->whereIn('recepsin.numregle', $numeros)
            ->orderBy('recepsin.numregle')->orderBy('client.nomcli')
            ->get(['recepsin.*', 'client.nomcli']);
    }

    /* ------------------------------------------------------------------ */
    /*  Paiement                                                          */
    /* ------------------------------------------------------------------ */

    /**
     * Enregistre le paiement des règlements choisis.
     *
     * @param array $saisie mode, reference, codbanq, operateur, telephone, mandate, date_paiement
     * @param array|null $beneficiaire [type, id] : par défaut le prestataire (remboursement individuel : l'assuré)
     * @return object lot, mode, montant, numeros, codbanq, date
     */
    public function payer(string $codpresta, array $numeros, array $saisie, string $utilisateur, ?array $beneficiaire = null): object
    {
        $numeros = array_values(array_unique(array_filter(array_map('trim', $numeros))));
        if (!$numeros) {
            throw new ErreurFacturation('Sélectionnez au moins un règlement à payer.', 422);
        }

        $mode = (string) ($saisie['mode'] ?? '');
        if (!isset(self::MODES[$mode])) {
            throw new ErreurFacturation('Choisissez le mode de règlement : chèque, virement ou mobile money.', 422);
        }

        $reference = strtoupper(preg_replace('/\s+/', '', (string) ($saisie['reference'] ?? '')));
        if ($reference === '') {
            throw new ErreurFacturation('Saisissez : '.mb_strtolower(self::MODES[$mode]['reference']).'.', 422);
        }
        if (mb_strlen($reference) > self::MODES[$mode]['longueur']) {
            throw new ErreurFacturation(self::MODES[$mode]['reference'].' : '.self::MODES[$mode]['longueur'].' caractères au plus.', 422);
        }

        $codbanq = (int) ($saisie['codbanq'] ?? 0) ?: null;
        $operateur = (string) ($saisie['operateur'] ?? '');
        $telephone = preg_replace('/[^0-9+]/', '', (string) ($saisie['telephone'] ?? ''));

        if (in_array($mode, ['cheque', 'virement'], true) && $codbanq === null) {
            throw new ErreurFacturation('Sélectionnez la banque.', 422);
        }
        if ($mode === 'mobile_money') {
            if (!isset(self::OPERATEURS[$operateur])) {
                throw new ErreurFacturation('Sélectionnez l\'opérateur mobile money.', 422);
            }
            if (strlen(ltrim($telephone, '+')) < 8) {
                throw new ErreurFacturation('Saisissez le numéro de téléphone du bénéficiaire.', 422);
            }
            $codbanq = null;
        }

        $date = (string) ($saisie['date_paiement'] ?? '') ?: date('Y-m-d');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date > date('Y-m-d')) {
            throw new ErreurFacturation('La date du règlement ne peut pas être dans le futur.', 422);
        }

        $mandate = $mode === 'cheque' ? (trim((string) ($saisie['mandate'] ?? '')) ?: null) : null;
        if ($mandate === '0') {
            $mandate = null;
        }

        $utilisateur = mb_substr($utilisateur, 0, 50);

        // Un seul enregistrement à la fois : double clic, ou même chèque saisi par deux agents
        $verrou = Cache::lock('reglement_factures_paiement', 60);
        if (!$verrou->block(15)) {
            throw new ErreurFacturation('Un autre règlement est en cours d\'enregistrement. Réessayez dans quelques secondes.', 423);
        }

        try {
            $type_beneficiaire = $beneficiaire['type'] ?? 'prestataire';
            $id_beneficiaire = $beneficiaire['id'] ?? $codpresta;

            return DB::transaction(function () use ($codpresta, $numeros, $mode, $reference, $codbanq, $operateur, $telephone, $date, $mandate, $utilisateur, $type_beneficiaire, $id_beneficiaire) {
                $this->controler_reference($mode, $reference, $codbanq, $operateur);

                // Montants relus en base : on ne se fie pas au total affiché
                $montants = [];
                foreach ($numeros as $numregle) {
                    $montants[$numregle] = $this->montant_payable($codpresta, $numregle);
                }

                $lot = 'PAI-'.date('ymd').'-'.strtoupper(Str::random(6));
                $maintenant = now();
                $remis = $mode !== 'cheque';

                foreach ($montants as $numregle => $montant) {
                    DB::table('paiements')->insert([
                        'numregle'           => $numregle,
                        'lot'                => $lot,
                        'mode_paiement'      => $mode,
                        'reference_paiement' => $reference,
                        'codbanq'            => $codbanq,
                        'operateur'          => $mode === 'mobile_money' ? $operateur : null,
                        'telephone'          => $mode === 'mobile_money' ? $telephone : null,
                        'montant'            => $montant,
                        'date_emission'      => $date,
                        'date_remise'        => $remis ? $date : null,
                        'statut'             => $remis ? 'remis' : 'emis',
                        'cree_par'           => $utilisateur,
                        'created_at'         => $maintenant,
                        'updated_at'         => $maintenant,
                    ]);

                    DB::table('reglement')->where('numregle', $numregle)->update([
                        'montregle'         => $montant,
                        'datecheq'          => $date,
                        // Le n° de chèque reste la clé de la remise de chèque ; virement : référence si elle tient
                        'numcheq'           => $mode === 'mobile_money' ? null : mb_substr($reference, 0, 20),
                        'codbanq'           => $codbanq,
                        'cni'               => $mandate,
                        'regler'            => 1,
                        'remise'            => $remis ? 1 : 0,
                        'dateremise'        => $remis ? $date : null,
                        'mode_paiement'     => $mode,
                        'statut'            => $remis ? 'paye' : 'a_remettre',
                        'type_beneficiaire' => $type_beneficiaire,
                        'id_beneficiaire'   => $id_beneficiaire,
                        'valide_par'        => $utilisateur,
                        'date_validation'   => $maintenant,
                    ]);
                }

                $this->marquer_factures_payees($numeros);

                return (object) [
                    'lot'     => $lot,
                    'mode'    => $mode,
                    'montant' => array_sum($montants),
                    'numeros' => array_keys($montants),
                    'codbanq' => $codbanq,
                    'date'    => $date,
                ];
            });
        } finally {
            $verrou->release();
        }
    }

    /** Montant à payer d'un règlement, après contrôle qu'il appartient au prestataire et qu'il est payable. */
    private function montant_payable(string $codpresta, string $numregle): int
    {
        $reglement = DB::table('reglement')->where('numregle', $numregle)->lockForUpdate()->first();
        if (!$reglement) {
            throw new ErreurFacturation("Règlement {$numregle} introuvable.", 404);
        }
        if ((int) $reglement->regler === 1) {
            throw new ErreurFacturation("Le règlement {$numregle} a déjà été payé. Actualisez la liste.", 409);
        }

        $lignes = DB::table('recepsin')->where('numregle', $numregle)->get(['codpresta', 'valide', 'traite', 'archive', 'montpaye']);
        if ($lignes->isEmpty() || $lignes->contains(fn ($l) => (string) $l->codpresta !== $codpresta)) {
            throw new ErreurFacturation("Le règlement {$numregle} n'appartient pas à ce prestataire.", 422);
        }
        if ($lignes->contains(fn ($l) => (int) $l->valide !== 1 || (int) $l->traite !== 1)) {
            throw new ErreurFacturation("Le règlement {$numregle} contient des lignes pas encore validées : validez-les avant de le payer.", 409);
        }

        $montant = (int) $lignes->sum('montpaye');
        if ($montant <= 0) {
            throw new ErreurFacturation("Le règlement {$numregle} n'a pas de montant à payer.", 422);
        }

        return $montant;
    }

    /** Une même référence ne peut servir qu'une fois (chèque par banque, virement par banque, transaction par opérateur). */
    private function controler_reference(string $mode, string $reference, ?int $codbanq, string $operateur): void
    {
        $deja = DB::table('paiements')
            ->where('mode_paiement', $mode)
            ->where('reference_paiement', $reference)
            ->when($mode === 'mobile_money', fn ($q) => $q->where('operateur', $operateur), fn ($q) => $q->where('codbanq', $codbanq))
            ->exists();

        // Chèques émis avant la table paiements : seulement dans reglement
        if (!$deja && $mode === 'cheque') {
            $deja = DB::table('reglement')->where('numcheq', $reference)->where('codbanq', $codbanq)->exists();
        }

        if ($deja) {
            $message = [
                'cheque'       => 'Ce numéro de chèque existe déjà pour cette banque. Ajoutez un suffixe pour l\'enregistrer.',
                'virement'     => 'Cette référence de virement a déjà été utilisée pour cette banque.',
                'mobile_money' => 'Cet ID de transaction a déjà été enregistré pour cet opérateur.',
            ][$mode];
            throw new ErreurFacturation($message, 409);
        }
    }

    /** Factures du portail : montant versé et statut « paye » (la facture entière quand toutes ses lignes le sont). */
    private function marquer_factures_payees(array $numeros): void
    {
        $lignes = DB::table('recepsin')->whereIn('numregle', $numeros)->whereNotNull('id_facture')->get(['numrecep', 'id_facture', 'montpaye']);

        foreach ($lignes as $ligne) {
            DB::table('recepsin')->where('numrecep', $ligne->numrecep)->update([
                'montant_paye_reel' => (int) $ligne->montpaye,
                'statut'            => 'paye',
                'updated_at'        => now(),
            ]);
        }

        foreach ($lignes->pluck('id_facture')->unique() as $id_facture) {
            $statuts = DB::table('recepsin')->where('id_facture', $id_facture)->pluck('statut');
            if ($statuts->every(fn ($s) => $s === 'paye')) {
                DB::table('facture_presta')->where('id', $id_facture)->update(['statut' => 'paye', 'updated_at' => now()]);
            }
        }
    }

    /* ------------------------------------------------------------------ */
    /*  Bordereau                                                         */
    /* ------------------------------------------------------------------ */

    /** Données du bordereau de règlement d'une opération (lot), quel que soit le mode. */
    public function donnees_bordereau(string $lot): array
    {
        $paiements = DB::table('paiements')->where('lot', $lot)->orderBy('numregle')->get();
        if ($paiements->isEmpty()) {
            throw new ErreurFacturation('Paiement introuvable.', 404);
        }

        $premier = $paiements->first();
        $mode = self::MODES[$premier->mode_paiement] ?? self::MODES['cheque'];

        $precision = $premier->mode_paiement === 'mobile_money'
            ? (self::OPERATEURS[$premier->operateur] ?? $premier->operateur).' · '.$premier->telephone
            : (string) DB::table('banque')->where('codbanq', $premier->codbanq)->value('libbanq');

        $tableau = $paiements->map(fn ($p) => DB::table('recepsin')
            ->join('client', 'client.numcli', '=', 'recepsin.numcli')
            ->where('recepsin.numregle', $p->numregle)
            ->get(['recepsin.*', 'client.nomcli as nomcli'])
            ->all())->filter()->values()->all();

        $codpresta = DB::table('recepsin')->where('numregle', $premier->numregle)->value('codpresta');

        return [
            'num_cheque'                => $premier->reference_paiement,
            'libelle_reference'         => mb_strtoupper($mode['reference']),
            'libelle_mode'              => mb_strtoupper($mode['libelle']),
            'precision_mode'            => $precision,
            'nompresta'                 => (string) DB::table('presta')->where('codpresta', $codpresta)->value('nompresta'),
            'tableau_fusionne_des_donnees' => $tableau,
        ];
    }
}
