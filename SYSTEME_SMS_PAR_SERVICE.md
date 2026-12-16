# Système de Gestion SMS par Service

## 📋 Vue d'ensemble

Ce système permet de gérer dynamiquement les distributeurs SMS pour chaque service de l'application. Chaque service peut utiliser un distributeur différent, et vous pouvez changer le distributeur simplement en modifiant l'`idcompte` en base de données, **sans toucher au code**.

## 🎯 Avantages

✅ **Flexibilité totale** : Changez de distributeur par service sans modifier le code
✅ **Isolation** : Un problème avec un distributeur n'affecte qu'un service
✅ **Performance** : Système de cache automatique pour optimiser les requêtes
✅ **Traçabilité** : Logs détaillés pour chaque envoi SMS
✅ **Scalabilité** : Ajoutez facilement de nouveaux services sans code

## 🏗️ Architecture

### Base de données

#### Table `service_envoi_sms`
```sql
id              INT PRIMARY KEY
nom_service     VARCHAR(255)    -- Ex: 'prise_en_charge', 'validation'
idcompte        INT             -- Référence à compte_sms.id
```

#### Table `compte_sms`
```sql
id              INT PRIMARY KEY
libelle         VARCHAR(255)    -- Nom du distributeur (ex: 'INFOBIP')
idsender        VARCHAR(50)     -- ID Sender pour l'API
login           VARCHAR(100)    -- Login API
password        VARCHAR(100)    -- Password API
base_url        VARCHAR(255)    -- URL de base de l'API
methode         INT             -- Type de méthode (1-5)
```

### Relations Eloquent

```php
// ServiceEnvoiSm appartient à un CompteSm
ServiceEnvoiSm::compte()

// CompteSm a plusieurs ServiceEnvoiSm
CompteSm::services()
```

## 🚀 Utilisation

### 1. Envoyer un SMS via un service spécifique

#### Via la fonction helper (recommandé)
```php
// Dans n'importe quel contrôleur ou helper
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Votre prise en charge est validée');
```

#### Via la classe SmsService
```php
use App\Services\SmsService;

$smsService = app(SmsService::class);
$success = $smsService->envoyerParService(
    'prise_en_charge',      // Nom du service
    '0707696592',           // Numéro de téléphone
    'Votre prise en charge est validée'  // Message
);

if ($success) {
    // SMS envoyé avec succès
} else {
    // Échec de l'envoi
}
```

### 2. Exemple concret : Envoi lors d'une prise en charge

```php
// Dans votre contrôleur de prise en charge
public function envoyerNotificationPriseEnCharge($numDossier, $numeroTelephone)
{
    $message = "Votre prise en charge N°{$numDossier} a été validée. SOGEMAD";

    // Le système charge automatiquement le distributeur configuré pour 'prise_en_charge'
    $success = envoyer_sms_par_service('prise_en_charge', $numeroTelephone, $message);

    if ($success) {
        Log::info("Notification envoyée pour dossier {$numDossier}");
    }

    return $success;
}
```

### 3. Changer le distributeur d'un service

#### Via l'interface web
1. Accédez à `/admin/services-sms` (ou intégrez la vue dans votre dashboard)
2. Cliquez sur "Changer de distributeur" pour le service concerné
3. Sélectionnez le nouveau distributeur
4. Confirmez

#### Via l'API
```javascript
// JavaScript
fetch('/service-sms/changer-distributeur', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
        service_nom: 'prise_en_charge',
        id_compte: 2  // ID du nouveau distributeur
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Distributeur changé avec succès');
    }
});
```

#### Via la base de données directement
```sql
-- Changer le distributeur du service 'prise_en_charge' vers le compte #2
UPDATE service_envoi_sms
SET idcompte = 2
WHERE nom_service = 'prise_en_charge';
```

#### Via la classe SmsService
```php
$smsService = app(SmsService::class);
$success = $smsService->changerDistributeurService('prise_en_charge', 2);
```

### 4. Créer un nouveau service SMS

#### Via l'API
```php
use App\Models\ServiceEnvoiSm;

ServiceEnvoiSm::create([
    'nom_service' => 'notification_urgence',
    'idcompte' => 1  // ID du distributeur à utiliser
]);
```

#### Via l'interface web
1. Cliquez sur "Nouveau Service"
2. Entrez le nom du service (ex: `notification_urgence`)
3. Sélectionnez le distributeur
4. Confirmez

## 📡 API Endpoints

### Lister tous les services
```http
GET /service-sms/list
```
**Réponse:**
```json
{
    "success": true,
    "data": [
        {
            "service_id": 1,
            "service_nom": "prise_en_charge",
            "compte_id": 2,
            "compte_libelle": "INFOBIP",
            "compte_idsender": "SOGEMAD-CA"
        }
    ]
}
```

### Obtenir les infos d'un service
```http
GET /service-sms/{serviceNom}
```

### Changer le distributeur d'un service
```http
POST /service-sms/changer-distributeur
Content-Type: application/json

{
    "service_nom": "prise_en_charge",
    "id_compte": 2
}
```

### Créer un nouveau service
```http
POST /service-sms/creer
Content-Type: application/json

{
    "nom_service": "notification_urgence",
    "idcompte": 1
}
```

### Lister tous les distributeurs disponibles
```http
GET /service-sms/distributeurs/list
```

### Tester un envoi SMS
```http
POST /service-sms/test
Content-Type: application/json

{
    "service_nom": "prise_en_charge",
    "numero": "0707696592",
    "message": "Test SMS"
}
```

### Vider le cache
```http
POST /service-sms/vider-cache
```

## 🎨 Exemples d'usage par contexte

### Notification de validation
```php
// Service: 'validation'
envoyer_sms_par_service('validation', $telephone,
    "Votre demande a été validée. SOGEMAD"
);
```

### Code de vérification
```php
// Service: 'code_verification'
$code = rand(1000, 9999);
envoyer_sms_par_service('code_verification', $telephone,
    "Votre code de vérification: {$code}. SOGEMAD"
);
```

### Alerte système
```php
// Service: 'alerte_systeme'
envoyer_sms_par_service('alerte_systeme', $telephone,
    "Alerte: Votre compte nécessite une action. SOGEMAD"
);
```

### Rappel de rendez-vous
```php
// Service: 'rappel_rdv'
envoyer_sms_par_service('rappel_rdv', $telephone,
    "Rappel: RDV le {$date} à {$heure}. SOGEMAD"
);
```

## 🔧 Configuration

### Cache
Le système utilise le cache Laravel pour optimiser les performances :
- **Durée du cache** : 1 heure par défaut
- **Clés de cache** :
  - `sms_service_{nom_service}` : Configuration du service
  - `sms_compte_{id_compte}` : Configuration du distributeur

Pour vider le cache :
```php
$smsService = app(SmsService::class);
$smsService->viderCache();
```

### Logs
Tous les envois sont tracés dans les logs Laravel :
```
[2026-01-20 10:30:45] local.INFO: Envoi SMS via INFOBIP pour service 'prise_en_charge' à 0707696592
[2026-01-20 10:30:46] local.INFO: SMS envoyé avec succès via INFOBIP pour service 'prise_en_charge'
```

## 🎯 Cas d'usage avancés

### Basculement automatique en cas d'échec
```php
public function envoyerAvecFallback($service, $telephone, $message)
{
    // Essayer avec le distributeur principal
    $success = envoyer_sms_par_service($service, $telephone, $message);

    if (!$success) {
        // Basculer temporairement vers un distributeur de secours
        $smsService = app(SmsService::class);
        $smsService->changerDistributeurService($service, 3); // ID distributeur de secours

        // Réessayer
        $success = envoyer_sms_par_service($service, $telephone, $message);

        // Revenir au distributeur principal
        $smsService->changerDistributeurService($service, 1);
    }

    return $success;
}
```

### Envoi groupé avec gestion d'erreurs
```php
public function envoyerEnMasse($service, $destinataires, $message)
{
    $resultats = [
        'succes' => 0,
        'echecs' => 0,
        'erreurs' => []
    ];

    foreach ($destinataires as $telephone) {
        $success = envoyer_sms_par_service($service, $telephone, $message);

        if ($success) {
            $resultats['succes']++;
        } else {
            $resultats['echecs']++;
            $resultats['erreurs'][] = $telephone;
        }
    }

    return $resultats;
}
```

### Statistiques par service
```php
use App\Models\ServiceEnvoiSm;

public function getStatistiquesServices()
{
    $services = ServiceEnvoiSm::with('compte')->get();

    return $services->map(function($service) {
        return [
            'service' => $service->nom_service,
            'distributeur' => $service->compte->libelle,
            'sender_id' => $service->compte->idsender,
            // Vous pouvez ajouter des stats d'envoi ici
        ];
    });
}
```

## 🛠️ Maintenance

### Vérifier la configuration d'un service
```php
$smsService = app(SmsService::class);
$info = $smsService->getInfoDistributeurService('prise_en_charge');

print_r($info);
// Affiche:
// [
//     'service_id' => 1,
//     'service_nom' => 'prise_en_charge',
//     'compte_id' => 2,
//     'compte_libelle' => 'INFOBIP',
//     'idsender' => 'SOGEMAD-CA',
//     'base_url' => 'https://api.infobip.com',
//     'methode' => 1
// ]
```

### Lister tous les services et leurs distributeurs
```php
$smsService = app(SmsService::class);
$liste = $smsService->listerServicesEtDistributeurs();

foreach ($liste as $item) {
    echo "{$item['service_nom']} => {$item['compte_libelle']}\n";
}
```

## 🔐 Sécurité

- Les credentials des distributeurs sont stockés en base de données
- Utilisez des variables d'environnement pour les données sensibles si nécessaire
- Les logs ne contiennent jamais les mots de passe
- Le système utilise les transactions Laravel pour garantir la cohérence

## 📝 Migration depuis l'ancien système

Si vous utilisez actuellement `envoyer_sms()` ou `envoyer_sms_indice()`, pas de problème :
- Ces fonctions continuent de fonctionner
- Pour migrer, remplacez simplement les appels par `envoyer_sms_par_service()`
- Exemple :

**Avant :**
```php
envoyer_sms_indice($telephone, $message, 1);
```

**Après :**
```php
envoyer_sms_par_service('prise_en_charge', $telephone, $message);
```

## ❓ FAQ

**Q: Puis-je utiliser le même distributeur pour plusieurs services ?**
R: Oui, plusieurs services peuvent utiliser le même `idcompte`.

**Q: Le changement de distributeur est-il instantané ?**
R: Oui, mais le cache peut prendre jusqu'à 1 heure pour se rafraîchir. Utilisez `viderCache()` pour un effet immédiat.

**Q: Puis-je avoir un service sans distributeur ?**
R: Non, chaque service doit avoir un `idcompte` valide.

**Q: Comment surveiller les échecs d'envoi ?**
R: Consultez les logs Laravel dans `storage/logs/laravel.log`.

## 📞 Support

Pour toute question ou problème :
- Consultez les logs : `storage/logs/laravel.log`
- Vérifiez la configuration en base : `SELECT * FROM service_envoi_sms`
- Testez un envoi via l'interface ou l'API

---

**Dernière mise à jour** : 20 janvier 2026
**Version** : 1.0.0
