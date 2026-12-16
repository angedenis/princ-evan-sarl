<?php

namespace App\Services;

use App\Models\ServiceEnvoiSm;
use App\Models\CompteSm;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Service d'envoi de SMS intelligent
 *
 * Gère l'envoi de SMS en chargeant dynamiquement la configuration
 * du distributeur SMS selon le service concerné
 */
class SmsService
{
    /**
     * Envoyer un SMS via un service spécifique
     *
     * @param string $serviceNom Nom du service (ex: 'prise_en_charge', 'validation', etc.)
     * @param string $numeroDestinataire Numéro de téléphone
     * @param string $message Contenu du message
     * @return bool Succès de l'envoi
     */
    public function envoyerParService(string $serviceNom, string $numeroDestinataire, string $message): bool
    {
        try {
            // Récupérer le service et son distributeur associé
            $service = $this->getService($serviceNom);

            if (!$service) {
                Log::error("Service SMS introuvable: {$serviceNom}");
                return false;
            }

            // Récupérer le compte SMS configuré pour ce service
            $compte = $this->getCompteForService($service);

            if (!$compte) {
                Log::error("Aucun distributeur configuré pour le service: {$serviceNom}");
                return false;
            }

            // Envoyer le SMS via le distributeur configuré
            return $this->executerEnvoi($compte, $numeroDestinataire, $message, $serviceNom);

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'envoi SMS par service {$serviceNom}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoyer un SMS via l'ID du service
     *
     * @param int $serviceId ID du service
     * @param string $numeroDestinataire Numéro de téléphone
     * @param string $message Contenu du message
     * @return bool Succès de l'envoi
     */
    public function envoyerParServiceId(int $serviceId, string $numeroDestinataire, string $message): bool
    {
        try {
            // Récupérer le service par son ID
            $service = ServiceEnvoiSm::find($serviceId);

            if (!$service) {
                Log::error("Service SMS introuvable avec ID: {$serviceId}");
                return false;
            }

            // Récupérer le compte SMS configuré pour ce service
            $compte = $this->getCompteForService($service);

            if (!$compte) {
                Log::error("Aucun distributeur configuré pour le service ID: {$serviceId}");
                return false;
            }

            // Envoyer le SMS via le distributeur configuré
            return $this->executerEnvoi($compte, $numeroDestinataire, $message, $service->nom_service);

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'envoi SMS par service ID {$serviceId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoyer un SMS avec le distributeur actif configuré.
     *
     * Tous les services SMS sont basculés ensemble par la configuration du
     * distributeur actif; le contenu du message ne doit pas choisir le service.
     */
    public function envoyerViaDistributeurActif(string $numeroDestinataire, string $message): bool
    {
        try {
            $serviceActif = ServiceEnvoiSm::query()->orderBy('id')->first();
            if (!$serviceActif) {
                Log::error('Aucun service SMS configuré pour utiliser le distributeur actif.');
                return false;
            }

            Log::info("Envoi SMS via le distributeur actif configuré pour '{$serviceActif->nom_service}'.");
            return $this->envoyerParServiceId($serviceActif->id, $numeroDestinataire, $message);

        } catch (\Exception $e) {
            Log::error('Erreur lors de l’envoi SMS via le distributeur actif: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer un service par son nom (avec cache)
     *
     * @param string $nomService
     * @return ServiceEnvoiSm|null
     */
    protected function getService(string $nomService): ?ServiceEnvoiSm
    {
        // Cache pour 1 heure
        return Cache::remember("sms_service_{$nomService}", 3600, function() use ($nomService) {
            return ServiceEnvoiSm::where('nom_service', $nomService)->first();
        });
    }

    /**
     * Détecter le service à utiliser en fonction du contenu du message
     *
     * @param string $message
     * @return ServiceEnvoiSm|null
     */
    protected function detecterServiceDepuisMessage(string $message): ?ServiceEnvoiSm
    {
        $messageLower = strtolower($message);
        $services = ServiceEnvoiSm::select('id', 'nom_service', 'idcompte')->get();

        foreach ($services as $service) {
            $nom = strtolower($service->nom_service);

            // Variantes pour couvrir les noms avec underscore ou tirets
            $variants = array_filter([
                $nom,
                str_replace(['_', '-'], ' ', $nom),
                str_replace(['_', '-', ' '], '', $nom),
            ]);

            foreach ($variants as $variant) {
                if ($variant !== '' && str_contains($messageLower, $variant)) {
                    return $service;
                }
            }

            // Vérifier mot par mot (on ignore les mots très courts pour limiter les faux positifs)
            $words = array_filter(preg_split('/[^a-z0-9]+/i', $nom), function ($word) {
                return strlen($word) >= 3;
            });

            foreach ($words as $word) {
                if (preg_match('/\\b' . preg_quote($word, '/') . '\\b/i', $message)) {
                    return $service;
                }
            }
        }

        return null;
    }

    /**
     * Récupérer le compte SMS pour un service (avec cache)
     *
     * @param ServiceEnvoiSm $service
     * @return CompteSm|null
     */
    protected function getCompteForService(ServiceEnvoiSm $service): ?CompteSm
    {
        // Cache pour 1 heure
        return Cache::remember("sms_compte_{$service->idcompte}", 3600, function() use ($service) {
            return CompteSm::find($service->idcompte);
        });
    }

    /**
     * Exécuter l'envoi du SMS via le distributeur
     *
     * @param CompteSm $compte Configuration du distributeur
     * @param string $numeroDestinataire
     * @param string $message
     * @param string $serviceNom Pour les logs
     * @return bool
     */
    protected function executerEnvoi(CompteSm $compte, string $numeroDestinataire, string $message, string $serviceNom): bool
    {
        // Envoi SMS temporairement désactivé.
        // $resultat = executer_envoi(
        //     $compte->login,
        //     $compte->password,
        //     $compte->idsender,
        //     $message,
        //     $compte->base_url,
        //     $numeroDestinataire,
        //     $compte->methode
        // );
        return false;
    }

    /**
     * Changer le distributeur SMS pour un service
     *
     * @param string $serviceNom Nom du service
     * @param int $idCompte ID du nouveau distributeur
     * @return bool Succès de l'opération
     */
    public function changerDistributeurService(string $serviceNom, int $idCompte): bool
    {
        try {
            // Vérifier que le compte existe
            $compte = CompteSm::find($idCompte);
            if (!$compte) {
                Log::error("Compte SMS introuvable: {$idCompte}");
                return false;
            }

            // Récupérer le service
            $service = ServiceEnvoiSm::where('nom_service', $serviceNom)->first();
            if (!$service) {
                Log::error("Service introuvable: {$serviceNom}");
                return false;
            }

            // Mettre à jour le distributeur
            $ancienCompteId = $service->idcompte;
            $service->idcompte = $idCompte;
            $service->save();

            // Invalider le cache
            Cache::forget("sms_service_{$serviceNom}");
            Cache::forget("sms_compte_{$ancienCompteId}");
            Cache::forget("sms_compte_{$idCompte}");

            Log::info("Distributeur changé pour service '{$serviceNom}': {$compte->libelle} (ID: {$idCompte})");

            return true;

        } catch (\Exception $e) {
            Log::error("Erreur lors du changement de distributeur pour service {$serviceNom}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtenir les informations du distributeur pour un service
     *
     * @param string $serviceNom
     * @return array|null
     */
    public function getInfoDistributeurService(string $serviceNom): ?array
    {
        try {
            $service = $this->getService($serviceNom);
            if (!$service) {
                return null;
            }

            $compte = $this->getCompteForService($service);
            if (!$compte) {
                return null;
            }

            return [
                'service_id' => $service->id,
                'service_nom' => $service->nom_service,
                'compte_id' => $compte->id,
                'compte_libelle' => $compte->libelle,
                'idsender' => $compte->idsender,
                'base_url' => $compte->base_url,
                'methode' => $compte->methode,
            ];

        } catch (\Exception $e) {
            Log::error("Erreur lors de la récupération des infos distributeur pour service {$serviceNom}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Lister tous les services SMS et leurs distributeurs
     *
     * @return array
     */
    public function listerServicesEtDistributeurs(): array
    {
        try {
            $services = ServiceEnvoiSm::with('compte')->get();

            return $services->map(function($service) {
                $compte = $service->compte;
                return [
                    'service_id' => $service->id,
                    'service_nom' => $service->nom_service,
                    'compte_id' => $compte ? $compte->id : null,
                    'compte_libelle' => $compte ? $compte->libelle : 'Non configuré',
                    'compte_idsender' => $compte ? $compte->idsender : null,
                ];
            })->toArray();

        } catch (\Exception $e) {
            Log::error("Erreur lors du listage des services SMS: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Vider le cache des configurations SMS
     */
    public function viderCache(): void
    {
        // Récupérer tous les services et comptes pour vider leur cache
        $services = ServiceEnvoiSm::all();
        foreach ($services as $service) {
            Cache::forget("sms_service_{$service->nom_service}");
            Cache::forget("sms_compte_{$service->idcompte}");
        }

        Log::info("Cache des configurations SMS vidé");
    }
}
