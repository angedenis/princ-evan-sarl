<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Barryvdh\DomPDF\Facade\Pdf; // composer require barryvdh/laravel-dompdf

class FacturesDeposeesController extends Controller
{
    /**
     * Construit la partie commune (FROM ... WHERE ...) ainsi que les bindings,
     * partagée entre la recherche paginée et l'export PDF.
     *
     * @return array{0:string,1:array,2:?string,3:?string,4:?string}
     */
    private function buildBaseQuery(Request $request): array
    {
        $typresta   = $request->input('typresta');
        $date_debut = $request->input('date_debut');
        $date_fin   = $request->input('date_fin');

        // Normaliser les dates (YYYYMMDD) si fournies en yyyy-mm-dd
        $ddeb = str_replace('-', '', $date_debut);
        $dfin = str_replace('-', '', $date_fin);

        $whereCodecateg = $typresta === 'pharmacie'
            ? 'presta.codecateg = 6'
            : 'presta.codecateg != 6';

        $baseSql = "FROM presta
            INNER JOIN recepsin ON presta.codpresta = recepsin.codpresta
            WHERE {$whereCodecateg}
              AND recepsin.datdep BETWEEN ? AND ?";

        return [$baseSql, [$ddeb, $dfin], $typresta, $date_debut, $date_fin];
    }

    /**
     * Recherche paginée (côté serveur) des factures déposées, vue agrégée.
     */
    public function rechercherFacturesDeposees(Request $request)
    {
        $utilisateur = $request->input('utilisateur');
        [$baseSql, $bindings, $typresta, $date_debut, $date_fin] = $this->buildBaseQuery($request);

        // 1) Montant total général sur TOUTE la sélection (indépendant du groupement et de la pagination)
        $sqlTotalGeneral = "SELECT SUM(recepsin.montdepot) AS total {$baseSql}";
        $totalGeneral = (float) (DB::selectOne($sqlTotalGeneral, $bindings)->total ?? 0);

        // 2) Nombre total de groupes (prestataire / facture / règlement) pour la pagination
        $sqlCount = "SELECT COUNT(*) AS nb FROM (
                SELECT presta.nompresta, recepsin.refact, recepsin.numregle
                {$baseSql}
                GROUP BY presta.nompresta, recepsin.refact, recepsin.numregle
            ) AS sous_requete";
        $nbLignesTotal = (int) (DB::selectOne($sqlCount, $bindings)->nb ?? 0);

        // 3) Paramètres de pagination (avec garde-fous)
        $perPage = (int) $request->input('per_page', 20);
        $perPage = in_array($perPage, [10, 20, 50, 100], true) ? $perPage : 20;

        $lastPage = max(1, (int) ceil($nbLignesTotal / $perPage));
        $page     = (int) $request->input('page', 1);
        $page     = $page < 1 ? 1 : $page;
        $page     = $page > $lastPage ? $lastPage : $page;

        $offset = ($page - 1) * $perPage;

        // 4) Lignes de la page courante
        // NB : syntaxe LIMIT/OFFSET valable pour MySQL/PostgreSQL/SQLite.
        // Pour SQL Server, remplacer par : OFFSET {$offset} ROWS FETCH NEXT {$perPage} ROWS ONLY
        $sqlPage = "SELECT presta.nompresta, recepsin.refact, recepsin.numregle, SUM(recepsin.montdepot) AS MTOTAL
            {$baseSql}
            GROUP BY presta.nompresta, recepsin.refact, recepsin.numregle
            ORDER BY presta.nompresta ASC, recepsin.numregle ASC
            LIMIT {$perPage} OFFSET {$offset}";

        $lignesPage = DB::select($sqlPage, $bindings);

        $donnees = new LengthAwarePaginator(
            $lignesPage,
            $nbLignesTotal,
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('ajax.factures_deposes.resultat_recherche', [
            'donnees'       => $donnees,
            'date_debut'    => $date_debut,
            'date_fin'      => $date_fin,
            'typresta'      => $typresta,
            'nom_user'      => $utilisateur,
            'aggregated'    => true,
            'totalGeneral'  => $totalGeneral,
            'nbLignesTotal' => $nbLignesTotal,
        ]);
    }

    /**
     * Renvoie en JSON toutes les lignes filtrées (sans pagination), utilisé par le bouton
     * "Imprimer" côté client pour imprimer l'intégralité du résultat, pas seulement la page affichée.
     */
    public function listerToutesLesLignesFacturesDeposees(Request $request)
    {
        [$baseSql, $bindings, $typresta, $date_debut, $date_fin] = $this->buildBaseQuery($request);

        $sql = "SELECT presta.nompresta, recepsin.refact, recepsin.numregle, SUM(recepsin.montdepot) AS MTOTAL
            {$baseSql}
            GROUP BY presta.nompresta, recepsin.refact, recepsin.numregle
            ORDER BY presta.nompresta ASC, recepsin.numregle ASC";

        $donnees = DB::select($sql, $bindings);
        $totalGeneral = array_sum(array_map(static fn ($l) => (float) $l->MTOTAL, $donnees));

        return response()->json([
            'donnees'      => $donnees,
            'totalGeneral' => $totalGeneral,
            'nbLignes'     => count($donnees),
        ]);
    }

    /**
     * Génère et télécharge le PDF de l'état (toutes les lignes filtrées, sans pagination).
     */
    public function exporterPdfFacturesDeposees(Request $request)
    {
        $utilisateur = $request->input('utilisateur');
        [$baseSql, $bindings, $typresta, $date_debut, $date_fin] = $this->buildBaseQuery($request);

        $sql = "SELECT presta.nompresta, recepsin.refact, recepsin.numregle, SUM(recepsin.montdepot) AS MTOTAL
            {$baseSql}
            GROUP BY presta.nompresta, recepsin.refact, recepsin.numregle
            ORDER BY presta.nompresta ASC, recepsin.numregle ASC";

        $donnees = DB::select($sql, $bindings);
        $totalGeneral = array_sum(array_map(static fn ($l) => (float) $l->MTOTAL, $donnees));

        $pdf = Pdf::loadView('factures_deposes.pdf.etat_factures_deposees', [
            'donnees'      => $donnees,
            'date_debut'   => $date_debut,
            'date_fin'     => $date_fin,
            'typresta'     => $typresta,
            'nom_user'     => $utilisateur,
            'totalGeneral' => $totalGeneral,
        ])->setPaper('a4', 'portrait');

        $nomFichier = 'etat_factures_deposees_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($nomFichier);
    }
}