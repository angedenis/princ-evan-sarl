<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompteSm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DistributeurSmsController extends Controller
{
    /**
     * Liste tous les distributeurs SMS avec leur statut
     */
    public function list()
    {
        try {
            // Récupérer les distributeurs actifs (depuis service_envoi_sms)
            $distributeursActifs = DB::table('service_envoi_sms')
                ->pluck('idcompte')
                ->toArray();

            // Récupérer tous les distributeurs SMS
            $distributeurs = CompteSm::all()->map(function($dist) use ($distributeursActifs) {
                $dist->is_active = in_array($dist->id, $distributeursActifs);
                return $dist;
            });

            return response()->json([
                'success' => true,
                'data' => $distributeurs
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des distributeurs SMS: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des distributeurs SMS'
            ], 500);
        }
    }

    /**
     * Basculer vers un distributeur SMS
     */
    public function switch(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:compte_sms,id'
        ]);

        try {
            $idDistributeur = $request->id;

            // Récupérer les informations du distributeur
            $distributeur = CompteSm::findOrFail($idDistributeur);

            // Mettre à jour tous les services pour utiliser ce distributeur
            DB::table('service_envoi_sms')->update([
                'idcompte' => $idDistributeur
            ]);

            Log::info("Distributeur SMS changé vers: {$distributeur->libelle} (ID: {$idDistributeur})");

            return response()->json([
                'success' => true,
                'message' => "Distributeur SMS basculé vers: {$distributeur->libelle}"
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du changement de distributeur SMS: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement de distributeur SMS'
            ], 500);
        }
    }

    /**
     * Récupérer le distributeur SMS actif
     */
    public function getActive()
    {
        try {
            // Récupérer l'ID du compte depuis le premier service (ils utilisent tous le même)
            $idCompteActif = DB::table('service_envoi_sms')
                ->value('idcompte');

            if (!$idCompteActif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun distributeur SMS configuré'
                ], 404);
            }

            $distributeurActif = CompteSm::find($idCompteActif);

            if (!$distributeurActif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Distributeur SMS introuvable'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $distributeurActif
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération du distributeur actif: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du distributeur actif'
            ], 500);
        }
    }
}
