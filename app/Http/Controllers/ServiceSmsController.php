<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SmsService;
use App\Models\ServiceEnvoiSm;
use App\Models\CompteSm;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ServiceSmsController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Lister tous les services SMS et leurs distributeurs
     */
    public function index()
    {
        try {
            $services = $this->smsService->listerServicesEtDistributeurs();

            return response()->json([
                'success' => true,
                'data' => $services
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du listage des services SMS: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des services SMS'
            ], 500);
        }
    }

    /**
     * Obtenir les informations d'un service spécifique
     */
    public function show($serviceNom)
    {
        try {
            $info = $this->smsService->getInfoDistributeurService($serviceNom);

            if (!$info) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service introuvable'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $info
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération du service SMS: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du service'
            ], 500);
        }
    }

    /**
     * Changer le distributeur d'un service
     */
    public function changerDistributeur(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_nom' => 'required|string',
            'id_compte' => 'required|integer|exists:compte_sms,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $serviceNom = $request->service_nom;
            $idCompte = $request->id_compte;

            $resultat = $this->smsService->changerDistributeurService($serviceNom, $idCompte);

            if (!$resultat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de changer le distributeur'
                ], 400);
            }

            // Récupérer les infos pour la réponse
            $compte = CompteSm::find($idCompte);

            return response()->json([
                'success' => true,
                'message' => "Distributeur changé avec succès pour le service '{$serviceNom}'",
                'data' => [
                    'service_nom' => $serviceNom,
                    'nouveau_distributeur' => $compte->libelle
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du changement de distributeur: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement de distributeur'
            ], 500);
        }
    }

    /**
     * Créer un nouveau service SMS
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom_service' => 'required|string|unique:service_envoi_sms,nom_service',
            'idcompte' => 'required|integer|exists:compte_sms,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $service = ServiceEnvoiSm::create([
                'nom_service' => $request->nom_service,
                'idcompte' => $request->idcompte
            ]);

            $compte = CompteSm::find($request->idcompte);

            return response()->json([
                'success' => true,
                'message' => 'Service SMS créé avec succès',
                'data' => [
                    'service_id' => $service->id,
                    'service_nom' => $service->nom_service,
                    'distributeur' => $compte->libelle
                ]
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création du service SMS: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du service'
            ], 500);
        }
    }

    /**
     * Lister tous les distributeurs disponibles
     */
    public function getDistributeurs()
    {
        try {
            $distributeurs = CompteSm::all()->map(function($compte) {
                return [
                    'id' => $compte->id,
                    'libelle' => $compte->libelle,
                    'idsender' => $compte->idsender,
                    'base_url' => $compte->base_url,
                    'methode' => $compte->methode,
                    'est_utilise' => $compte->estUtilise(),
                    'services' => $compte->getNomServices()
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $distributeurs
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du listage des distributeurs: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des distributeurs'
            ], 500);
        }
    }

    /**
     * Vider le cache des configurations SMS
     */
    public function viderCache()
    {
        try {
            $this->smsService->viderCache();

            return response()->json([
                'success' => true,
                'message' => 'Cache vidé avec succès'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du vidage du cache: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du vidage du cache'
            ], 500);
        }
    }

    /**
     * Envoyer un SMS de test via un service
     */
    public function testerEnvoi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_nom' => 'required|string',
            'numero' => 'required|string',
            'message' => 'required|string|max:160'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        // Envoi SMS de test temporairement désactivé.
        return response()->json([
            'success' => false,
            'message' => 'L’envoi des SMS est temporairement désactivé.',
        ], 503);
    }

    /**
     * Mettre à jour les credentials d'un distributeur
     */
    public function updateCredentials(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_compte' => 'required|integer|exists:compte_sms,id',
            'login' => 'nullable|string',
            'password' => 'nullable|string',
            'idsender' => 'nullable|string',
            'base_url' => 'nullable|url'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $compte = CompteSm::find($request->id_compte);
            
            // Mettre à jour uniquement les champs fournis
            if ($request->has('login') && !empty($request->login)) {
                $compte->login = $request->login;
            }
            
            if ($request->has('password') && !empty($request->password)) {
                $compte->password = $request->password;
            }
            
            if ($request->has('idsender') && !empty($request->idsender)) {
                $compte->idsender = $request->idsender;
            }
            
            if ($request->has('base_url') && !empty($request->base_url)) {
                $compte->base_url = $request->base_url;
            }
            
            $compte->save();

            // Vider le cache pour ce compte
            $this->smsService->viderCache();

            Log::info("Credentials mis à jour pour le distributeur {$compte->libelle} (ID: {$compte->id})");

            return response()->json([
                'success' => true,
                'message' => 'Credentials mis à jour avec succès',
                'data' => [
                    'compte_id' => $compte->id,
                    'libelle' => $compte->libelle,
                    'idsender' => $compte->idsender
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour des credentials: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des credentials'
            ], 500);
        }
    }
}

