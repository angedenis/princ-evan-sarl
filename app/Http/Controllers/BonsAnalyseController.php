<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BonsAnalyseController extends Controller
{
    /**
     * Afficher la liste des bons d'analyse avec pagination et filtres
     */
    public function index(Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'prelevement' => 'nullable|in:0,1',
            'page' => 'nullable|integer|min:1',
            'items_per_page' => 'nullable|integer|min:1|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $dateDebut = $request->input('date_debut');
            $dateFin = $request->input('date_fin');
            $prelevement = $request->input('prelevement');
            $page = $request->input('page', 1);
            $itemsPerPage = $request->input('items_per_page', 20);
            $offset = ($page - 1) * $itemsPerPage;

            // Construction de la requête de base
            $query = DB::table('bondanalyse')
                ->leftJoin('adherent', 'bondanalyse.matricule', '=', 'adherent.matricule')
                ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
                ->select([
                    'bondanalyse.numbonanal',
                    'bondanalyse.datebon',
                    'bondanalyse.matricule',
                    'bondanalyse.libaffection',
                    'bondanalyse.prelevement',
                    'bondanalyse.montant_brut',
                    'adherent.nomassure',
                    'presta.nompresta'
                ])
                ->where('bondanalyse.annule', 0)
                ->whereBetween('bondanalyse.datebon', [$dateDebut, $dateFin]);

            // Filtre par statut de prélèvement si spécifié
            if ($prelevement !== null && $prelevement !== '') {
                $query->where('bondanalyse.prelevement', $prelevement);
            }

            // Compter le total
            $total = $query->count();

            // Récupérer les bons avec pagination
            $bons = $query->orderBy('bondanalyse.datebon', 'desc')
                ->orderBy('bondanalyse.numbonanal', 'desc')
                ->offset($offset)
                ->limit($itemsPerPage)
                ->get();

            return response()->json([
                'success' => true,
                'bons' => $bons,
                'total' => $total,
                'page' => $page,
                'items_per_page' => $itemsPerPage,
                'total_pages' => ceil($total / $itemsPerPage)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des bons: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour le statut de prélèvement d'un bon
     */
    public function miseAJourPrelevement(Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'numbonanal' => 'required|string',
            'prelevement' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $numbonanal = $request->input('numbonanal');
            $prelevement = $request->input('prelevement');

            // Vérifier que le bon existe
            $bon = DB::table('bondanalyse')
                ->where('numbonanal', $numbonanal)
                ->where('annule', 0)
                ->first();

            if (!$bon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bon d\'analyse non trouvé'
                ], 404);
            }

            // Mettre à jour le prélèvement
            $updated = DB::table('bondanalyse')
                ->where('numbonanal', $numbonanal)
                ->update([
                    'prelevement' => $prelevement
                ]);

            if ($updated) {
                $action = $prelevement == 1 ? 'activé' : 'désactivé';
                return response()->json([
                    'success' => true,
                    'message' => "Le prélèvement a été {$action} avec succès pour le bon {$numbonanal}",
                    'numbonanal' => $numbonanal,
                    'prelevement' => $prelevement
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune modification effectuée'
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }
}
