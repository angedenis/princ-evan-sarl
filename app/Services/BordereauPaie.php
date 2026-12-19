<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Bordereau de paie construit directement depuis les enregistrements :
 * les règlements payés (reglement.regler = 1) dont les factures (lignes société de recepsin) portent sur la période.
 * Remplace l'ancienne table de travail tmpbordereau (lignes ajoutées à la main, propres à chaque utilisateur).
 */
class BordereauPaie
{
    public const TYPES = [
        'tous'            => 'Tous les types',
        'pharmacie'       => 'Pharmacies',
        'clinique_privee' => 'Cliniques privées',
        'centre_public'   => 'Centres publics',
    ];

    public const MOIS = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

    /**
     * Règlements validés d'une période de consommation.
     *
     * @param string|null $mois '01'..'12', null = toute l'année
     * @param string[] $prestataires codes prestataires, vide = tous
     * @return Collection numregle, codpresta, nompresta, montpaye, nb_factures, date_validation, regler
     */
    public function reglements(string $annee, ?string $mois, array $prestataires, string $statut, string $type): Collection
    {
        $requete = DB::table('recepsin as r')
            ->join('reglement as g', 'g.numregle', '=', 'r.numregle')
            ->join('presta as p', 'p.codpresta', '=', 'r.codpresta')
            ->where('r.numregle', 'like', 'CO%')
            ->where('r.codpresta', '!=', RemboursementIndividuel::CODPRESTA)
            ->where(fn ($q) => $q->whereNull('r.archive')->orWhere('r.archive', '!=', 1))
            ->when($mois,
                fn ($q) => $q->where('r.periodconso', $annee.'-'.$mois),
                fn ($q) => $q->where('r.periodconso', 'like', $annee.'-%'))
            ->when($prestataires, fn ($q) => $q->whereIn('r.codpresta', $prestataires))
            ->when($statut === 'a_payer', fn ($q) => $q->where(fn ($w) => $w->whereNull('g.regler')->orWhere('g.regler', '!=', 1)))
            ->when($statut === 'payes', fn ($q) => $q->where('g.regler', 1))
            ->when($type === 'pharmacie', fn ($q) => $q->where('p.codpresta', 'like', '%P'))
            ->when($type === 'clinique_privee', fn ($q) => $q->where('p.codpresta', 'not like', '%P')->where('p.codtypets', 1))
            ->when($type === 'centre_public', fn ($q) => $q->where('p.codpresta', 'not like', '%P')
                ->where(fn ($w) => $w->whereNull('p.codtypets')->orWhere('p.codtypets', '!=', 1)))
            ->groupBy('r.numregle', 'r.codpresta', 'p.nompresta')
            // Toutes les factures de la période validées : sinon le règlement n'est pas encore payable
            ->havingRaw('SUM(CASE WHEN r.valide = 1 AND r.traite = 1 THEN 0 ELSE 1 END) = 0')
            ->orderBy('p.nompresta')->orderBy('r.numregle')
            ->selectRaw('r.numregle, r.codpresta, p.nompresta,
                COALESCE(SUM(r.montpaye), 0) AS montpaye,
                COUNT(*) AS nb_factures,
                MAX(r.datevalide) AS date_validation,
                MAX(IFNULL(g.regler, 0)) AS regler');

        return $requete->get();
    }

    /** Totaux par prestataire, pour le récapitulatif. */
    public function recapitulatif(Collection $reglements): Collection
    {
        return $reglements->groupBy('codpresta')->map(fn ($g, $codpresta) => (object) [
            'codpresta'      => $codpresta,
            'nompresta'      => $g->first()->nompresta,
            'montpaye'       => $g->sum('montpaye'),
            'nb_reglements'  => $g->count(),
        ])->values();
    }

    /** Libellé de la période et des filtres, pour les titres. */
    public function libelle_periode(string $annee, ?string $mois): string
    {
        return $mois ? mb_strtoupper(self::MOIS[(int) $mois - 1]).' '.$annee : 'ANNÉE '.$annee;
    }
}
