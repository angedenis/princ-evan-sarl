<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Montant conventionnel d'une garantie chez un prestataire (table tarifpresta).
 *
 * Le tarif dépend du produit de l'assuré : on cherche d'abord prestataire + garantie + produit du
 * bénéficiaire, puis, à défaut, le tarif le plus fréquent du prestataire pour cette garantie
 * (même repli que la saisie des bons historique, qui ne filtrait pas sur le produit).
 * Trois montants : jour (mtjour), nuit / jour férié (mtnjnf), professeur (mtprof).
 */
class TarifConventionnel
{
    /**
     * @return object|null mtjour, mtnjnf, mtprof, codprod, source (texte), par_produit (bool)
     */
    public static function pour(string $codpresta, string $codgaran, ?string $matricule = null): ?object
    {
        $codpresta = trim($codpresta);
        $codgaran = trim($codgaran);
        if ($codpresta === '' || $codgaran === '') {
            return null;
        }
        $codprod = $matricule ? trim((string) DB::table('adherent')->where('matricule', trim($matricule))->value('codprod')) : '';

        $base = DB::table('tarifpresta')->where('codpresta', $codpresta)->where('codgaran', $codgaran);

        if ($codprod !== '') {
            $t = (clone $base)->where('codprod', $codprod)->orderByDesc('idtarif')->first(['mtjour', 'mtnjnf', 'mtprof']);
            if ($t) {
                return self::resultat($t, $codprod, 'tarif du prestataire pour le produit '.$codprod, true);
            }
        }

        // Sans tarif pour ce produit : le tarif le plus répandu chez ce prestataire
        $t = $base->selectRaw('COALESCE(mtjour, 0) AS mtjour, COALESCE(mtnjnf, 0) AS mtnjnf, COALESCE(mtprof, 0) AS mtprof, COUNT(*) AS n, MAX(idtarif) AS dernier')
            ->groupByRaw('COALESCE(mtjour, 0), COALESCE(mtnjnf, 0), COALESCE(mtprof, 0)')
            ->orderByDesc('n')->orderByDesc('dernier')->first();

        return $t ? self::resultat($t, $codprod, 'tarif du prestataire'.($codprod !== '' ? ' (aucun tarif propre au produit '.$codprod.')' : ''), false) : null;
    }

    private static function resultat(object $t, string $codprod, string $source, bool $par_produit): object
    {
        return (object) [
            'mtjour'      => (int) $t->mtjour,
            'mtnjnf'      => (int) $t->mtnjnf,
            'mtprof'      => (int) $t->mtprof,
            'codprod'     => $codprod,
            'source'      => $source,
            'par_produit' => $par_produit,
        ];
    }
}
