# 🚀 Quick Start - Système SMS par Service

## Installation rapide

### 1. Exécuter la migration
```bash
php artisan migrate
```

### 2. Vérifier les tables
```bash
php artisan tinker
>>> DB::table('compte_sms')->count();  // Doit retourner > 0
>>> DB::table('service_envoi_sms')->count();  // Services créés automatiquement
```

## Utilisation immédiate

### Envoi de SMS simple
```php
// Dans n'importe quel contrôleur
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Votre message');
```

### Changer le distributeur d'un service
```sql
-- Directement en base de données
UPDATE service_envoi_sms
SET idcompte = 2
WHERE nom_service = 'prise_en_charge';
```

### Via l'API
```bash
curl -X POST http://localhost/service-sms/changer-distributeur \
  -H "Content-Type: application/json" \
  -d '{
    "service_nom": "prise_en_charge",
    "id_compte": 2
  }'
```

## Services disponibles par défaut

Après migration, ces services sont créés automatiquement :
- `prise_en_charge` - Notifications de prise en charge
- `validation` - Confirmations de validation
- `notification` - Notifications générales
- `code_verification` - Codes de vérification
- `alerte_systeme` - Alertes système
- `rappel` - Rappels et rendez-vous

## Endpoints API

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/service-sms/list` | Liste tous les services |
| GET | `/service-sms/{nom}` | Détails d'un service |
| POST | `/service-sms/changer-distributeur` | Changer le distributeur |
| POST | `/service-sms/creer` | Créer un service |
| GET | `/service-sms/distributeurs/list` | Liste des distributeurs |
| POST | `/service-sms/test` | Tester un envoi |
| POST | `/service-sms/vider-cache` | Vider le cache |

## Exemples de code

### 1. Prise en charge
```php
public function validerPriseEnCharge($numDossier, $telephone)
{
    $message = "Prise en charge N°{$numDossier} validée. SOGEMAD";
    return envoyer_sms_par_service('prise_en_charge', $telephone, $message);
}
```

### 2. Code de vérification
```php
public function envoyerCode($telephone)
{
    $code = rand(1000, 9999);
    $message = "Votre code: {$code}. SOGEMAD";

    if (envoyer_sms_par_service('code_verification', $telephone, $message)) {
        session(['code' => $code]);
        return true;
    }
    return false;
}
```

### 3. Envoi groupé
```php
public function notifierGroupe($telephones, $message)
{
    $resultats = ['succes' => 0, 'echecs' => 0];

    foreach ($telephones as $tel) {
        if (envoyer_sms_par_service('notification', $tel, $message)) {
            $resultats['succes']++;
        } else {
            $resultats['echecs']++;
        }
    }

    return $resultats;
}
```

## Configuration

### Ajouter un nouveau distributeur
```sql
INSERT INTO compte_sms (libelle, idsender, login, password, base_url, methode)
VALUES ('MON_DISTRIBUTEUR', 'SENDER_ID', 'login', 'pass', 'https://api.url', 1);
```

### Créer un nouveau service
```sql
INSERT INTO service_envoi_sms (nom_service, idcompte)
VALUES ('mon_service', 1);
```

Ou via l'API :
```bash
curl -X POST http://localhost/service-sms/creer \
  -H "Content-Type: application/json" \
  -d '{
    "nom_service": "mon_service",
    "idcompte": 1
  }'
```

## Vérification

### Tester la configuration
```php
// Dans tinker
php artisan tinker

>>> $smsService = app(\App\Services\SmsService::class);
>>> $info = $smsService->getInfoDistributeurService('prise_en_charge');
>>> print_r($info);
```

### Consulter les logs
```bash
tail -f storage/logs/laravel.log | grep "Envoi SMS"
```

## Troubleshooting

### Le SMS ne part pas
1. Vérifier le service existe : `SELECT * FROM service_envoi_sms WHERE nom_service = 'xxx'`
2. Vérifier le compte existe : `SELECT * FROM compte_sms WHERE id = xxx`
3. Consulter les logs : `tail -f storage/logs/laravel.log`
4. Vider le cache : `curl -X POST http://localhost/service-sms/vider-cache`

### Cache non rafraîchi
```bash
# Vider le cache Laravel
php artisan cache:clear

# Ou via l'API
curl -X POST http://localhost/service-sms/vider-cache
```

### Erreur de relation
```bash
# Vérifier les clés étrangères
php artisan tinker
>>> \App\Models\ServiceEnvoiSm::with('compte')->get();
```

## Tests

```bash
# Exécuter les tests
php artisan test --filter SmsServiceTest

# Test spécifique
php artisan test --filter test_peut_changer_distributeur_service
```

## Interface web

Pour accéder à l'interface de gestion (si intégrée) :
```
http://localhost/admin/services-sms
```

## Performance

Le système utilise le cache Laravel (1 heure par défaut) :
- Config service : `sms_service_{nom}`
- Config compte : `sms_compte_{id}`

Pour optimiser davantage, configurez Redis dans `.env` :
```env
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## Support

Documentation complète : `SYSTEME_SMS_PAR_SERVICE.md`

Exemples avancés : `app/Http/Controllers/ExempleSmsController.php`

---

**Version** : 1.0.0
**Date** : 20 janvier 2026
