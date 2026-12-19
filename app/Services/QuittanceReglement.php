<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Quittance de règlement : document que le prestataire (ou l'assuré, pour un remboursement individuel)
 * signe pour reconnaître avoir reçu le paiement d'un numéro de règlement.
 *
 * Une seule source pour l'écran et le PDF :
 *  - le montant de la quittance est celui qui est payé (recepsin.montpaye, comme le règlement) ;
 *  - le détail des bons (decompt) sert de contrôle : un écart avec le montant validé est signalé.
 */
class QuittanceReglement
{
    /** @throws ErreurFacturation */
    public function donnees(string $numregle): object
    {
        $numregle = strtoupper(trim($numregle));
        if ($numregle === '' || !preg_match('/^[A-Z0-9]{1,10}$/', $numregle)) {
            throw new ErreurFacturation('Saisissez un numéro de règlement valide.', 422);
        }

        $reglement = DB::table('reglement')->where('numregle', $numregle)->first();
        $toutes = DB::table('recepsin')->where('numregle', $numregle)->get(['numrecep', 'valide', 'traite']);
        if (!$reglement || $toutes->isEmpty()) {
            throw new ErreurFacturation('Numéro de règlement incorrect : aucune facture trouvée sur ce numéro.', 404);
        }
        $non_valides = $toutes->filter(fn ($l) => (int) $l->valide !== 1 || (int) $l->traite !== 1)->count();
        if ($non_valides > 0) {
            throw new ErreurFacturation("{$non_valides} ligne(s) de ce règlement ne sont pas encore validées : impossible d'éditer la quittance.", 409);
        }

        // Détail des bons par sinistre (bons retirés exclus, comme l'ancienne quittance)
        $bons = DB::table('decompt')
            ->whereIn('numrecep', $toutes->pluck('numrecep'))
            ->whereRaw('decompt.numbon NOT IN (SELECT numbon FROM bon_a_retires)')
            ->groupBy('numrecep')
            ->selectRaw('numrecep, COUNT(*) AS nb_bons, COALESCE(SUM(montremb),0) AS montremb, COALESCE(SUM(montexcl),0) AS montexcl, SUM(CASE WHEN montexcl > 0 THEN 1 ELSE 0 END) AS nb_exclus')
            ->get()->keyBy('numrecep');

        $lignes = DB::table('recepsin')
            ->join('client', 'client.numcli', '=', 'recepsin.numcli')
            ->where('recepsin.numregle', $numregle)
            ->orderBy('client.nomcli')
            ->get(['recepsin.numrecep', 'recepsin.refact', 'recepsin.datdep', 'recepsin.datfact', 'recepsin.periodconso',
                   'recepsin.montdepot', 'recepsin.montantsin', 'recepsin.montpaye', 'recepsin.montrejet', 'recepsin.codpresta', 'recepsin.imprime',
                   'recepsin.user_valide', 'recepsin.datevalide', 'recepsin.id_facture', 'client.nomcli'])
            ->map(function ($l) use ($bons) {
                $b = $bons->get($l->numrecep);
                $l->nb_bons = (int) ($b->nb_bons ?? 0);
                $l->nb_exclus = (int) ($b->nb_exclus ?? 0);
                $l->montexcl = (int) ($b->montexcl ?? $l->montrejet);
                $l->montremb_bons = (int) ($b->montremb ?? 0);
                $l->montpaye = (int) $l->montpaye;
                // Ancien circuit (remboursement individuel) : montdepot non renseigné, on prend le montant du sinistre
                $l->montdepot = (int) ($l->montdepot ?: $l->montantsin);
                $l->ecart = $b ? $l->montpaye - $l->montremb_bons : 0;
                return $l;
            });

        $premiere = $lignes->first();
        $codpresta = (string) $premiere->codpresta;
        $presta = DB::table('presta')->where('codpresta', $codpresta)->first(['nompresta', 'libelcheq', 'adresse']);

        $individuel = $codpresta === 'SINDIV';
        $beneficiaire = trim($individuel ? $this->assure_principal($lignes->pluck('numrecep')) : ($presta->nompresta ?? $codpresta));

        $validateur_login = $lignes->pluck('user_valide')->filter()->last();
        $validateur = $validateur_login
            ? (DB::table('user')->where('user_username', $validateur_login)->value('user_first_name') ?: $validateur_login)
            : '';

        return (object) [
            'numregle'      => $numregle,
            'codpresta'     => $codpresta,
            'individuel'    => $individuel,
            'beneficiaire'  => $beneficiaire,
            'libelcheq'     => trim((string) ($presta->libelcheq ?? '')),
            'adresse'       => trim((string) ($presta->adresse ?? '')),
            'societes'      => $lignes->pluck('nomcli')->map(fn ($n) => trim((string) $n))->unique()->values(),
            'periodes'      => $lignes->pluck('periodconso')->filter()->unique()->sort()->values(),
            'lignes'        => $lignes,
            'total_depose'  => (int) $lignes->sum('montdepot'),
            'total_exclu'   => (int) $lignes->sum('montexcl'),
            'total_paye'    => (int) $lignes->sum('montpaye'),
            'nb_bons'       => (int) $lignes->sum('nb_bons'),
            'nb_exclus'     => (int) $lignes->sum('nb_exclus'),
            'ecart'         => (int) $lignes->sum('ecart'),
            'deja_imprimee' => $lignes->contains(fn ($l) => (int) $l->imprime === 1),
            'validateur'    => $validateur,
            'date_validation' => $lignes->pluck('datevalide')->filter()->max(),
            'paiement'      => $this->paiement($numregle, $reglement),
        ];
    }

    /** Bons du règlement pour l'écran (bons retirés exclus). */
    public function bons(string $numregle): Collection
    {
        return DB::table('recepsin')
            ->join('decompt', 'decompt.numrecep', '=', 'recepsin.numrecep')
            ->join('client', 'client.numcli', '=', 'recepsin.numcli')
            ->where('recepsin.numregle', strtoupper(trim($numregle)))
            ->whereRaw('decompt.numbon NOT IN (SELECT numbon FROM bon_a_retires)')
            ->orderBy('client.nomcli')->orderBy('decompt.matricule')->orderBy('decompt.numbon')
            ->get(['decompt.numbon', 'decompt.matricule', 'decompt.datsoin', 'decompt.montsoin', 'decompt.montremb',
                   'decompt.montexcl', 'decompt.motif', 'recepsin.numrecep', 'client.nomcli']);
    }

    /** Marque la quittance imprimée (les impressions suivantes portent « DUPLICATA »). */
    public function marquer_imprimee(string $numregle): void
    {
        DB::table('recepsin')->where('numregle', $numregle)->update(['imprime' => 1]);
    }

    /** Comment le règlement a été payé, s'il l'a été (table paiements, sinon colonnes historiques du chèque). */
    private function paiement(string $numregle, object $reglement): ?object
    {
        $p = DB::table('paiements')->where('numregle', $numregle)->whereNotIn('statut', ['annule'])->orderByDesc('id')->first();
        if ($p) {
            $mode = ReglementFactures::MODES[$p->mode_paiement]
                ?? ($p->mode_paiement === 'caisse' ? ['libelle' => 'Espèces (caisse)', 'reference' => "N° d'opération de caisse"] : null);
            return (object) [
                'mode'      => $p->mode_paiement,
                'libelle'   => $mode['libelle'] ?? $p->mode_paiement,
                'reference_libelle' => $mode['reference'] ?? 'Référence',
                'reference' => $p->reference_paiement,
                'date'      => $p->date_emission,
                'precision' => $p->mode_paiement === 'mobile_money'
                    ? (ReglementFactures::OPERATEURS[$p->operateur] ?? $p->operateur).' · '.$p->telephone
                    : (string) DB::table('banque')->where('codbanq', $p->codbanq)->value('libbanq'),
                'montant'   => (int) $p->montant,
            ];
        }

        if ((int) $reglement->regler === 1) {
            return (object) [
                'mode'      => 'cheque',
                'libelle'   => 'Chèque',
                'reference_libelle' => 'N° du chèque',
                'reference' => $reglement->numcheq,
                'date'      => $reglement->datecheq,
                'precision' => (string) DB::table('banque')->where('codbanq', $reglement->codbanq)->value('libbanq'),
                'montant'   => (int) $reglement->montregle,
            ];
        }

        return null;
    }

    /** Remboursement individuel : nom de l'assuré principal de la famille. */
    private function assure_principal(Collection $numreceps): string
    {
        $famille = DB::table('decompt')->join('adherent', 'adherent.matricule', '=', 'decompt.matricule')
            ->whereIn('decompt.numrecep', $numreceps)->value('adherent.numfam');
        if (!$famille) {
            return '';
        }

        return (string) DB::table('adherent')->where('numfam', $famille)->where('numembr', 1)->value('nomassure');
    }
}
