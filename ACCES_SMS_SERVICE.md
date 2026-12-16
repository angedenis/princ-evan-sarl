# 🎯 Guide d'Accès - Système SMS par Service

## Vue d'ensemble

Il existe **5 façons** d'accéder et d'utiliser le système de gestion SMS par service.

---

## 1️⃣ Interface Web (Recommandé pour les utilisateurs)

### Accès principal

**URL :** `http://votre-domaine.com/admin/services-sms`

### Depuis le tableau de bord

1. Allez dans **Paramètres Divers**
2. Cliquez sur la carte **"Services SMS - Par service"** (couleur violette)
3. L'interface de gestion s'ouvre

### Fonctionnalités disponibles

- ✅ Voir tous les services SMS et leurs distributeurs
- ✅ Changer le distributeur d'un service (par clic)
- ✅ Créer un nouveau service SMS
- ✅ Tester l'envoi d'un SMS
- ✅ Voir les détails de configuration

### Captures d'écran de l'interface

```
┌─────────────────────────────────────────────────────┐
│  🔵 Gestion des Services SMS                        │
│  Gérez les distributeurs SMS pour chaque service    │
│                                                      │
│  [Actualiser]  [Nouveau Service]                    │
└─────────────────────────────────────────────────────┘

┌────────────────────┐  ┌────────────────────┐
│ prise_en_charge    │  │ validation         │
│ ✓ Configuré        │  │ ✓ Configuré        │
│ INFOBIP            │  │ MONDIAL_SMS        │
│ [Changer] [Test]   │  │ [Changer] [Test]   │
└────────────────────┘  └────────────────────┘
```

---

## 2️⃣ API REST (Pour les développeurs)

### Endpoints disponibles

#### Lister tous les services
```http
GET /service-sms/list
```

**Réponse :**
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

#### Changer le distributeur d'un service
```http
POST /service-sms/changer-distributeur
Content-Type: application/json

{
  "service_nom": "prise_en_charge",
  "id_compte": 2
}
```

#### Tester un envoi
```http
POST /service-sms/test
Content-Type: application/json

{
  "service_nom": "prise_en_charge",
  "numero": "0707696592",
  "message": "Test SMS"
}
```

#### Créer un nouveau service
```http
POST /service-sms/creer
Content-Type: application/json

{
  "nom_service": "nouveau_service",
  "idcompte": 1
}
```

### Exemples avec cURL

```bash
# Lister les services
curl http://localhost/service-sms/list

# Changer le distributeur
curl -X POST http://localhost/service-sms/changer-distributeur \
  -H "Content-Type: application/json" \
  -d '{"service_nom": "prise_en_charge", "id_compte": 2}'

# Tester un envoi
curl -X POST http://localhost/service-sms/test \
  -H "Content-Type: application/json" \
  -d '{"service_nom": "prise_en_charge", "numero": "0707696592", "message": "Test"}'
```

### Exemples avec JavaScript/Fetch

```javascript
// Lister les services
fetch('/service-sms/list')
  .then(response => response.json())
  .then(data => console.log(data));

// Changer le distributeur
fetch('/service-sms/changer-distributeur', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
  },
  body: JSON.stringify({
    service_nom: 'prise_en_charge',
    id_compte: 2
  })
})
.then(response => response.json())
.then(data => console.log(data));
```

---

## 3️⃣ Code PHP (Pour les développeurs)

### Via la fonction helper (Simple)

```php
// Dans n'importe quel contrôleur
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Votre message');
```

### Via la classe SmsService (Avancé)

```php
use App\Services\SmsService;

$smsService = app(SmsService::class);

// Envoyer un SMS
$success = $smsService->envoyerParService(
    'prise_en_charge',
    '0707696592',
    'Votre message'
);

// Changer le distributeur
$smsService->changerDistributeurService('prise_en_charge', 2);

// Obtenir les infos d'un service
$info = $smsService->getInfoDistributeurService('prise_en_charge');
print_r($info);
```

### Exemples concrets

#### Dans un contrôleur de prise en charge
```php
// app/Http/Controllers/PriseEnChargeController.php

public function envoyerNotification($dossier)
{
    $message = "Votre prise en charge N°{$dossier->numero} est validée. SOGEMAD";
    
    $success = envoyer_sms_par_service(
        'prise_en_charge', 
        $dossier->telephone, 
        $message
    );
    
    if ($success) {
        Log::info("SMS envoyé pour dossier {$dossier->numero}");
    }
    
    return $success;
}
```

#### Dans un contrôleur d'authentification
```php
// app/Http/Controllers/AuthController.php

public function envoyerCodeVerification($telephone)
{
    $code = rand(1000, 9999);
    $message = "Votre code de vérification: {$code}. SOGEMAD";
    
    if (envoyer_sms_par_service('code_verification', $telephone, $message)) {
        session(['verification_code' => $code]);
        return response()->json(['success' => true]);
    }
    
    return response()->json(['success' => false], 500);
}
```

---

## 4️⃣ Base de données directe

### Voir la configuration

```sql
-- Voir tous les services et leurs distributeurs
SELECT 
    s.nom_service,
    c.libelle AS distributeur,
    c.idsender,
    c.base_url
FROM service_envoi_sms s
JOIN compte_sms c ON s.idcompte = c.id;
```

### Changer le distributeur (Sans toucher au code ✨)

```sql
-- Changer le distributeur du service 'prise_en_charge'
UPDATE service_envoi_sms 
SET idcompte = 2 
WHERE nom_service = 'prise_en_charge';
```

### Créer un nouveau service

```sql
-- Créer un service 'rappel_rdv' qui utilise INFOBIP (id=1)
INSERT INTO service_envoi_sms (nom_service, idcompte) 
VALUES ('rappel_rdv', 1);
```

### Vérifier la configuration

```sql
-- Voir quel distributeur utilise quel service
SELECT 
    c.libelle AS distributeur,
    GROUP_CONCAT(s.nom_service SEPARATOR ', ') AS services
FROM compte_sms c
LEFT JOIN service_envoi_sms s ON c.id = s.idcompte
GROUP BY c.id, c.libelle;
```

---

## 5️⃣ Laravel Tinker (Pour le débogage)

### Lancer Tinker

```bash
php artisan tinker
```

### Commandes utiles

```php
// Tester l'envoi d'un SMS
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Test');

// Voir tous les services
DB::table('service_envoi_sms')->get();

// Voir les distributeurs
DB::table('compte_sms')->get();

// Changer le distributeur via le service
$smsService = app(\App\Services\SmsService::class);
$smsService->changerDistributeurService('prise_en_charge', 2);

// Obtenir les infos d'un service
$info = $smsService->getInfoDistributeurService('prise_en_charge');
print_r($info);

// Lister tous les services et distributeurs
$liste = $smsService->listerServicesEtDistributeurs();
print_r($liste);

// Vider le cache
$smsService->viderCache();
```

---

## 🚀 Démarrage rapide

### Pour les utilisateurs non-techniques

1. **Accédez à** `http://votre-domaine.com/admin/services-sms`
2. **Cliquez** sur la carte du service à modifier
3. **Choisissez** le nouveau distributeur
4. **Confirmez** → C'est fait ! 🎉

### Pour les développeurs

```bash
# 1. Exécuter le setup (une seule fois)
php artisan migrate
php artisan cache:clear

# 2. Dans votre code
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Message');

# 3. Changer de distributeur (en base)
# Modifier idcompte dans service_envoi_sms
# Ou via l'interface web
```

---

## 📊 Tableau récapitulatif

| Méthode | Difficulté | Cas d'usage | Avantages |
|---------|------------|-------------|-----------|
| **Interface Web** | ⭐ Facile | Gestion quotidienne | Visual, intuitif, sûr |
| **API REST** | ⭐⭐ Moyen | Intégrations externes | Flexible, automatisable |
| **Code PHP** | ⭐⭐ Moyen | Développement app | Puissant, direct |
| **Base de données** | ⭐⭐⭐ Avancé | Modifications bulk | Rapide, sans code |
| **Tinker** | ⭐⭐⭐ Avancé | Tests, débogage | Interactif, exploratoire |

---

## 🎓 Formation recommandée

### Pour les administrateurs
1. Accéder à l'interface web
2. Comprendre les services disponibles
3. Changer un distributeur
4. Tester un envoi

**Durée :** 15 minutes

### Pour les développeurs
1. Lire `SYSTEME_SMS_PAR_SERVICE.md`
2. Tester avec `php artisan tinker`
3. Intégrer dans un contrôleur
4. Utiliser l'API REST

**Durée :** 30 minutes

---

## 📞 Support rapide

### Problème d'accès à l'interface

```bash
# Vérifier que la route existe
php artisan route:list | grep service-sms

# Vider le cache des routes
php artisan route:clear
php artisan route:cache
```

### Erreur "Service introuvable"

```sql
-- Vérifier que le service existe
SELECT * FROM service_envoi_sms WHERE nom_service = 'votre_service';

-- Si non, créer le service
INSERT INTO service_envoi_sms (nom_service, idcompte) VALUES ('votre_service', 1);
```

### Cache non rafraîchi

```bash
# Vider tout le cache
php artisan cache:clear

# Ou via l'API
curl -X POST http://localhost/service-sms/vider-cache
```

---

## 📚 Documentation complète

- **Guide complet :** [SYSTEME_SMS_PAR_SERVICE.md](SYSTEME_SMS_PAR_SERVICE.md)
- **Démarrage rapide :** [QUICKSTART_SMS_SERVICE.md](QUICKSTART_SMS_SERVICE.md)
- **Architecture :** [ARCHITECTURE_SMS_SERVICE.md](ARCHITECTURE_SMS_SERVICE.md)
- **Migration :** [GUIDE_MIGRATION_SMS_SERVICE.md](GUIDE_MIGRATION_SMS_SERVICE.md)

---

**Version :** 1.0.0  
**Mise à jour :** 20 janvier 2026  
**Auteur :** GitHub Copilot
