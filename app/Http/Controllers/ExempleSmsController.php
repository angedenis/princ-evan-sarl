<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SmsService;

/**
 * Exemples d'utilisation du système SMS par service
 */
class ExempleSmsController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Exemple 1: Envoi de notification de prise en charge
     */
    public function notifierPriseEnCharge($numeroDossier, $telephone, $montant)
    {
        $message = "Votre prise en charge N°{$numeroDossier} d'un montant de {$montant} FCFA a été validée. SOGEMAD";
        
        // Le système charge automatiquement le distributeur configuré pour 'prise_en_charge'
        $success = envoyer_sms_par_service('prise_en_charge', $telephone, $message);
        
        return response()->json([
            'success' => $success,
            'message' => $success ? 'SMS envoyé' : 'Échec d\'envoi'
        ]);
    }

    /**
     * Exemple 2: Envoi d'un code de vérification
     */
    public function envoyerCodeVerification($telephone)
    {
        $code = rand(1000, 9999);
        $message = "Votre code de vérification: {$code}. Ne le partagez avec personne. SOGEMAD";
        
        // Utiliser le service 'code_verification'
        $success = envoyer_sms_par_service('code_verification', $telephone, $message);
        
        if ($success) {
            // Stocker le code en session ou en base
            session(['verification_code' => $code, 'verification_phone' => $telephone]);
        }
        
        return response()->json([
            'success' => $success,
            'message' => $success ? 'Code envoyé' : 'Échec d\'envoi'
        ]);
    }

    /**
     * Exemple 3: Alerte système pour un compte bloqué
     */
    public function alerteCompteBloque($telephone, $raisonBlocage)
    {
        $message = "Alerte: Votre compte a été temporairement bloqué ({$raisonBlocage}). Contactez le service client. SOGEMAD";
        
        // Utiliser le service 'alerte_systeme'
        $success = envoyer_sms_par_service('alerte_systeme', $telephone, $message);
        
        return $success;
    }

    /**
     * Exemple 4: Rappel de rendez-vous
     */
    public function rappelRendezVous($telephone, $dateRdv, $heureRdv, $lieu)
    {
        $message = "Rappel: RDV le {$dateRdv} à {$heureRdv} - {$lieu}. SOGEMAD";
        
        // Utiliser le service 'rappel'
        $success = envoyer_sms_par_service('rappel', $telephone, $message);
        
        return $success;
    }

    /**
     * Exemple 5: Notification d'expiration de carte
     */
    public function notifierExpirationCarte($telephone, $numeroCarte, $dateExpiration)
    {
        $message = "Attention: Votre carte N°{$numeroCarte} expire le {$dateExpiration}. Merci de la renouveler. SOGEMAD";
        
        // Utiliser le service 'notification'
        $success = envoyer_sms_par_service('notification', $telephone, $message);
        
        return $success;
    }

    /**
     * Exemple 6: Envoi groupé avec gestion d'erreurs
     */
    public function envoyerGroupeNotifications(Request $request)
    {
        $destinataires = $request->input('destinataires', []); // Array de téléphones
        $message = $request->input('message');
        $service = $request->input('service', 'notification');

        $resultats = [
            'total' => count($destinataires),
            'succes' => 0,
            'echecs' => 0,
            'details' => []
        ];

        foreach ($destinataires as $telephone) {
            $success = envoyer_sms_par_service($service, $telephone, $message);
            
            if ($success) {
                $resultats['succes']++;
                $resultats['details'][$telephone] = 'Envoyé';
            } else {
                $resultats['echecs']++;
                $resultats['details'][$telephone] = 'Échec';
            }
        }

        return response()->json($resultats);
    }

    /**
     * Exemple 7: Changer dynamiquement le distributeur d'un service
     */
    public function changerDistributeurService(Request $request)
    {
        $serviceNom = $request->input('service');
        $nouveauIdCompte = $request->input('id_compte');

        $success = $this->smsService->changerDistributeurService($serviceNom, $nouveauIdCompte);

        return response()->json([
            'success' => $success,
            'message' => $success 
                ? "Distributeur changé avec succès pour {$serviceNom}" 
                : "Échec du changement de distributeur"
        ]);
    }

    /**
     * Exemple 8: Obtenir les informations de configuration d'un service
     */
    public function getConfigurationService($serviceNom)
    {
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
    }

    /**
     * Exemple 9: Dashboard des services SMS
     */
    public function dashboardServices()
    {
        $services = $this->smsService->listerServicesEtDistributeurs();

        return view('admin.services_sms_dashboard', [
            'services' => $services,
            'stats' => [
                'total_services' => count($services),
                'services_configures' => count(array_filter($services, fn($s) => $s['compte_id'] !== null))
            ]
        ]);
    }

    /**
     * Exemple 10: Test d'envoi avec validation
     */
    public function testerEnvoiSms(Request $request)
    {
        $request->validate([
            'service' => 'required|string',
            'telephone' => 'required|string|regex:/^[0-9]{10}$/',
            'message' => 'required|string|max:160'
        ]);

        $success = $this->smsService->envoyerParService(
            $request->service,
            $request->telephone,
            $request->message
        );

        return response()->json([
            'success' => $success,
            'service_utilise' => $request->service,
            'timestamp' => now()->toDateTimeString()
        ]);
    }

    /**
     * Exemple 11: Basculement automatique en cas d'échec
     */
    public function envoyerAvecFallback($service, $telephone, $message, $idCompteFallback = null)
    {
        // Essayer avec le distributeur principal
        $success = envoyer_sms_par_service($service, $telephone, $message);
        
        if (!$success && $idCompteFallback) {
            \Log::warning("Échec d'envoi via distributeur principal pour service {$service}, basculement vers fallback");
            
            // Récupérer la config actuelle
            $configActuelle = $this->smsService->getInfoDistributeurService($service);
            $idCompteOriginal = $configActuelle['compte_id'];
            
            // Basculer vers le distributeur de secours
            $this->smsService->changerDistributeurService($service, $idCompteFallback);
            
            // Réessayer
            $success = envoyer_sms_par_service($service, $telephone, $message);
            
            // Revenir au distributeur original
            $this->smsService->changerDistributeurService($service, $idCompteOriginal);
            
            if ($success) {
                \Log::info("Envoi réussi via distributeur de secours pour service {$service}");
            }
        }
        
        return $success;
    }

    /**
     * Exemple 12: Statistiques d'utilisation par service
     */
    public function statistiquesServices()
    {
        $services = \App\Models\ServiceEnvoiSm::with('compte')->get();
        
        $stats = $services->map(function($service) {
            return [
                'service' => $service->nom_service,
                'distributeur' => $service->compte->libelle,
                'sender_id' => $service->compte->idsender,
                'methode' => $service->compte->methode,
                // Vous pouvez ajouter des compteurs d'envoi ici
                // 'total_envois' => $this->compterEnvois($service->nom_service),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Exemple 13: Vider le cache des configurations SMS
     */
    public function viderCacheConfigurations()
    {
        $this->smsService->viderCache();

        return response()->json([
            'success' => true,
            'message' => 'Cache vidé avec succès'
        ]);
    }

    /**
     * Exemple 14: Créer un nouveau service SMS programmatiquement
     */
    public function creerNouveauService(Request $request)
    {
        $request->validate([
            'nom_service' => 'required|string|unique:service_envoi_sms,nom_service',
            'idcompte' => 'required|integer|exists:compte_sms,id'
        ]);

        $service = \App\Models\ServiceEnvoiSm::create([
            'nom_service' => $request->nom_service,
            'idcompte' => $request->idcompte
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Service créé avec succès',
            'data' => [
                'id' => $service->id,
                'nom' => $service->nom_service
            ]
        ], 201);
    }

    /**
     * Exemple 15: Audit des changements de distributeur
     */
    public function auditChangementsDistributeur()
    {
        // Cette fonction nécessiterait une table d'audit
        // Voici un exemple de structure
        
        /*
        CREATE TABLE sms_audit (
            id INT AUTO_INCREMENT PRIMARY KEY,
            service_nom VARCHAR(255),
            ancien_idcompte INT,
            nouveau_idcompte INT,
            utilisateur_id INT,
            date_changement TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        */

        // Exemple d'utilisation
        $audits = \DB::table('sms_audit')
            ->orderBy('date_changement', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $audits
        ]);
    }
}
