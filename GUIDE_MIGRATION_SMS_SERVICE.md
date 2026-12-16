# Guide de Migration vers le Système SMS par Service

## 📋 Vue d'ensemble

Ce guide vous aide à migrer de l'ancien système SMS vers le nouveau système dynamique par service.

## 🔍 Comparaison Ancien vs Nouveau

### ❌ Ancien Système

```php
// Hardcodé, pas de flexibilité
envoyer_sms($telephone, $message);

// Ou avec indice fixe
envoyer_sms_indice($telephone, $message, 1);
```

**Problèmes :**
- Distributeur hardcodé dans le code
- Changement nécessite modification du code
- Impossible de différencier par service
- Pas de gestion centralisée

### ✅ Nouveau Système

```php
// Dynamique, basé sur le service
envoyer_sms_par_service('prise_en_charge', $telephone, $message);
```

**Avantages :**
- Distributeur configurable en base
- Changement sans toucher au code
- Chaque service peut avoir son distributeur
- Gestion centralisée et traçable

## 🚀 Étapes de migration

### Étape 1: Installation (5 min)

#### Windows
```powershell
# Ouvrir PowerShell en tant qu'administrateur
cd C:\path\to\sogemad

# Exécuter le script de setup
.\setup_sms_service.ps1
```

#### Linux/Mac
```bash
cd /path/to/sogemad

# Rendre le script exécutable
chmod +x setup_sms_service.sh

# Exécuter le script
./setup_sms_service.sh
```

#### Ou manuellement
```bash
php artisan migrate
php artisan cache:clear
php artisan config:cache
```

### Étape 2: Vérification (2 min)

```bash
php artisan tinker
```

```php
// Vérifier les tables
DB::table('compte_sms')->count();        // Doit retourner > 0
DB::table('service_envoi_sms')->count(); // Services créés automatiquement

// Vérifier les services créés
DB::table('service_envoi_sms')->get();
```

### Étape 3: Configuration initiale (10 min)

#### 3.1 Lister vos distributeurs existants

```sql
SELECT id, libelle, idsender FROM compte_sms;
```

Résultat exemple :
```
+----+-------------+-------------+
| id | libelle     | idsender    |
+----+-------------+-------------+
|  1 | INFOBIP     | SOGEMAD-CA  |
|  2 | MONDIAL_SMS | SOGEMAD     |
|  3 | DIAWARA     | SOGEMAD-CI  |
+----+-------------+-------------+
```

#### 3.2 Assigner les distributeurs aux services

```sql
-- Service prise_en_charge utilise INFOBIP
UPDATE service_envoi_sms 
SET idcompte = 1 
WHERE nom_service = 'prise_en_charge';

-- Service validation utilise MONDIAL_SMS
UPDATE service_envoi_sms 
SET idcompte = 2 
WHERE nom_service = 'validation';

-- Service notification utilise INFOBIP
UPDATE service_envoi_sms 
SET idcompte = 1 
WHERE nom_service = 'notification';
```

### Étape 4: Migration du code (variable selon la taille)

#### 4.1 Identifier les appels existants

Recherchez dans votre codebase :
```bash
# Linux/Mac
grep -r "envoyer_sms(" app/
grep -r "envoyer_sms_indice(" app/

# Windows PowerShell
Select-String -Path "app\**\*.php" -Pattern "envoyer_sms\("
```

#### 4.2 Mapper les appels aux services

Créez un tableau de correspondance :

| Ancien code | Context | Nouveau service |
|-------------|---------|-----------------|
| `envoyer_sms($tel, $msg)` | Prise en charge | `prise_en_charge` |
| `envoyer_sms_indice($tel, $msg, 1)` | Validation | `validation` |
| `envoyer_sms($tel, $code)` | Code SMS | `code_verification` |

#### 4.3 Remplacer progressivement

##### Exemple 1: Notification de prise en charge

**Avant :**
```php
// Dans PriseEnChargeController.php
public function notifier($dossier)
{
    $message = "Votre prise en charge N°{$dossier->numero} est validée";
    envoyer_sms($dossier->telephone, $message);
}
```

**Après :**
```php
// Dans PriseEnChargeController.php
public function notifier($dossier)
{
    $message = "Votre prise en charge N°{$dossier->numero} est validée";
    envoyer_sms_par_service('prise_en_charge', $dossier->telephone, $message);
}
```

##### Exemple 2: Code de vérification

**Avant :**
```php
// Dans AuthController.php
public function envoyerCode($telephone)
{
    $code = rand(1000, 9999);
    $message = "Votre code: {$code}";
    envoyer_sms_indice($telephone, $message, 1);
    session(['code' => $code]);
}
```

**Après :**
```php
// Dans AuthController.php
public function envoyerCode($telephone)
{
    $code = rand(1000, 9999);
    $message = "Votre code: {$code}";
    envoyer_sms_par_service('code_verification', $telephone, $message);
    session(['code' => $code]);
}
```

##### Exemple 3: Notification système

**Avant :**
```php
// Dans SystemController.php
public function alerter($telephone, $raison)
{
    $message = "Alerte: {$raison}";
    envoyer_sms($telephone, $message);
}
```

**Après :**
```php
// Dans SystemController.php
public function alerter($telephone, $raison)
{
    $message = "Alerte: {$raison}";
    envoyer_sms_par_service('alerte_systeme', $telephone, $message);
}
```

### Étape 5: Tests (15 min)

#### 5.1 Test unitaire

```bash
php artisan test --filter SmsServiceTest
```

#### 5.2 Test manuel

```bash
php artisan tinker
```

```php
// Test 1: Envoi via service prise_en_charge
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Test migration');

// Test 2: Vérifier la configuration
$smsService = app(\App\Services\SmsService::class);
$info = $smsService->getInfoDistributeurService('prise_en_charge');
print_r($info);

// Test 3: Changer le distributeur
$smsService->changerDistributeurService('prise_en_charge', 2);

// Test 4: Renvoyer un SMS
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Test avec nouveau distributeur');
```

#### 5.3 Vérifier les logs

```bash
# Linux/Mac
tail -f storage/logs/laravel.log | grep "Envoi SMS"

# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 50 -Wait | Select-String "Envoi SMS"
```

Vous devriez voir :
```
[2026-01-20 10:30:45] local.INFO: Envoi SMS via INFOBIP pour service 'prise_en_charge' à 0707696592
```

### Étape 6: Déploiement progressif

#### Phase 1: Service pilote (1 jour)
```php
// Migrer un seul service d'abord (ex: code_verification)
// Surveiller les logs
// Valider le fonctionnement
```

#### Phase 2: Services critiques (3 jours)
```php
// Migrer prise_en_charge, validation
// Tests intensifs
// Rollback facile si problème
```

#### Phase 3: Tous les services (1 semaine)
```php
// Migrer notification, alerte_systeme, rappel
// Formation des utilisateurs
// Documentation mise à jour
```

## 🔧 Stratégie de coexistence

Pendant la migration, l'ancien et le nouveau système peuvent coexister :

### Option 1: Migration progressive par service

```php
// Prise en charge : Nouveau système
envoyer_sms_par_service('prise_en_charge', $tel, $msg);

// Validation : Ancien système (temporairement)
envoyer_sms($tel, $msg);

// Notification : Nouveau système
envoyer_sms_par_service('notification', $tel, $msg);
```

### Option 2: Wrapper de compatibilité

Créez un wrapper pour faciliter la transition :

```php
// app/Utils/Helpers.php

function envoyer_sms_smart($service, $telephone, $message)
{
    // Essayer le nouveau système
    if (function_exists('envoyer_sms_par_service')) {
        try {
            return envoyer_sms_par_service($service, $telephone, $message);
        } catch (\Exception $e) {
            Log::warning("Échec nouveau système, fallback ancien: " . $e->getMessage());
        }
    }
    
    // Fallback ancien système
    return envoyer_sms($telephone, $message);
}
```

Utilisation :
```php
// Fonctionnera avec les deux systèmes
envoyer_sms_smart('prise_en_charge', $telephone, $message);
```

## 📊 Checklist de migration

### Avant la migration
- [ ] Backup de la base de données
- [ ] Liste des tous les appels `envoyer_sms` existants
- [ ] Définition des services SMS nécessaires
- [ ] Plan de rollback si problème

### Pendant la migration
- [ ] Exécution du script setup
- [ ] Configuration des services en base
- [ ] Migration du code (par phase)
- [ ] Tests unitaires passent
- [ ] Tests manuels OK

### Après la migration
- [ ] Tous les services fonctionnent
- [ ] Logs vérifiés et propres
- [ ] Performance acceptable (cache actif)
- [ ] Documentation mise à jour
- [ ] Équipe formée au nouveau système

## 🆘 Résolution des problèmes

### Problème 1: Service introuvable

**Erreur :**
```
Service SMS introuvable: mon_service
```

**Solution :**
```sql
-- Créer le service manquant
INSERT INTO service_envoi_sms (nom_service, idcompte) 
VALUES ('mon_service', 1);
```

### Problème 2: Distributeur introuvable

**Erreur :**
```
Aucun distributeur configuré pour le service: prise_en_charge
```

**Solution :**
```sql
-- Vérifier l'idcompte
SELECT * FROM service_envoi_sms WHERE nom_service = 'prise_en_charge';

-- Corriger si nécessaire
UPDATE service_envoi_sms 
SET idcompte = 1 
WHERE nom_service = 'prise_en_charge';
```

### Problème 3: Cache non rafraîchi

**Symptôme :** Changement de distributeur ne prend pas effet

**Solution :**
```bash
# Vider le cache
php artisan cache:clear

# Ou via l'API
curl -X POST http://localhost/service-sms/vider-cache
```

### Problème 4: Erreur de clé étrangère

**Erreur :**
```
SQLSTATE[23000]: Integrity constraint violation
```

**Solution :**
```sql
-- Vérifier que le compte existe
SELECT id FROM compte_sms WHERE id = X;

-- Si non, créer d'abord le compte ou utiliser un ID existant
```

## 🎯 Plan de rollback

Si vous devez revenir à l'ancien système :

### Rollback immédiat (code)

Restaurez vos fichiers avant modification :
```bash
git checkout HEAD -- app/Http/Controllers/VotreController.php
```

### Rollback base de données

Les tables `service_envoi_sms` peuvent rester, l'ancien système fonctionne indépendamment.

Si vous voulez vraiment supprimer :
```bash
php artisan migrate:rollback --step=1
```

## 📈 Métriques de succès

Après migration, vérifiez :

1. **Taux de succès d'envoi** : Doit rester ≥ 95%
2. **Temps de réponse** : ≤ 2 secondes (grâce au cache)
3. **Logs propres** : Pas d'erreurs critiques
4. **Flexibilité** : Changement de distributeur sans code

## 📞 Support

En cas de problème :

1. Consultez les logs : `tail -f storage/logs/laravel.log`
2. Testez en tinker : `php artisan tinker`
3. Vérifiez la base : `SELECT * FROM service_envoi_sms`
4. Documentation : `SYSTEME_SMS_PAR_SERVICE.md`

---

**Version** : 1.0.0  
**Date** : 20 janvier 2026
