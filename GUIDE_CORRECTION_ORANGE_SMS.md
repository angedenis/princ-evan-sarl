# 🎯 Guide Rapide : Correction Erreur 401 Orange SMS

## ⏱️ Temps estimé : 5 minutes

---

## ✅ Étape 1 : Récupérer vos credentials Orange

1. Connectez-vous sur **https://developer.orange.com/**
2. Allez dans **"My Apps"** ou **"Mes Applications"**
3. Sélectionnez votre application SMS
4. Notez :
   - ✏️ **Client ID** (aussi appelé "Consumer Key")
   - ✏️ **Client Secret** (aussi appelé "Consumer Secret")
   - ✏️ **Sender Address** (votre numéro ou nom d'expéditeur)

**Format attendu du Sender :**
- Numéro : `tel:+2250707696592`
- Nom : `SOGEMAD` (max 11 caractères alphanumériques)

---

## ✅ Étape 2 : Tester vos credentials (optionnel mais recommandé)

```bash
# Ouvrir le terminal dans le dossier du projet
cd "c:\Users\HP OMEN 15\Downloads\sogemad\sogemad"

# Éditer le fichier de test
notepad test_orange_credentials.php

# Remplacer VOTRE_CLIENT_ID et VOTRE_CLIENT_SECRET
# puis lancer le test
php test_orange_credentials.php
```

**Résultat attendu :** ✓ SUCCÈS ! Token OAuth généré avec succès

---

## ✅ Étape 3 : Mettre à jour la base de données

### Option A : Via l'interface de gestion SMS (RECOMMANDÉ)

1. Ouvrir dans le navigateur : `http://votre-site/admin/services-sms`
2. Cliquer sur **"Changer de distributeur"** pour le service COMPTABILITE
3. ❌ **Problème** : Cette interface ne permet pas de modifier les credentials

### Option B : Via SQL (À FAIRE)

```sql
-- Remplacer par VOS vraies valeurs !
UPDATE compte_sms
SET
    login = 'VOTRE_CLIENT_ID_RÉEL',
    password = 'VOTRE_CLIENT_SECRET_RÉEL',
    idsender = 'tel:+2250707696592',
    base_url = 'https://api.orange.com/smsmessaging/v1/outbound/'
WHERE methode = 6;
```

**Pour exécuter :**

```bash
# Via MySQL CLI
mysql -u root -p nom_base_de_donnees < fix_orange_credentials.sql

# Ou via phpMyAdmin
# Copier-coller la requête UPDATE dans l'onglet SQL
```

---

## ✅ Étape 4 : Vider le cache Laravel

```bash
cd "c:\Users\HP OMEN 15\Downloads\sogemad\sogemad"

php artisan cache:clear
php artisan config:clear
```

---

## ✅ Étape 5 : Tester l'envoi SMS

### Via l'interface web :

1. Aller sur : `http://votre-site/admin/services-sms`
2. Cliquer sur **"Tester l'envoi"** pour le service COMPTABILITE
3. Entrer votre numéro : `0707696592`
4. Entrer un message : `Test Orange SMS - Correction OK`
5. Cliquer sur **Envoyer**

**Résultat attendu :** ✓ SMS de test envoyé avec succès !

### Via Artisan Tinker :

```bash
php artisan tinker
```

```php
// Tester l'envoi
$sms = app(\App\Services\SmsService::class);
$sms->envoyerParService('COMPTABILITE', '0707696592', 'Test correction Orange SMS');
```

**Sortie attendue :** `true`

---

## ✅ Étape 6 : Vérifier les logs

```bash
# Afficher les dernières lignes du log
Get-Content "storage/logs/laravel.log" -Tail 50
```

**Messages attendus dans les logs :**
```
[ORANGE] Génération du token OAuth...
[ORANGE] Token OAuth généré avec succès (expire dans 7200s)
[ORANGE] Requête SMS: TO=+2250707696592, URL=..., HTTP=201
[ORANGE] SMS envoyé avec succès !
```

---

## 🚨 Dépannage

### Erreur persiste : HTTP 401

**Causes possibles :**
1. ❌ Client ID incorrect → Vérifiez sur le portail Orange
2. ❌ Client Secret incorrect → Vérifiez sur le portail Orange
3. ❌ Cache Laravel → Exécutez `php artisan cache:clear`
4. ❌ Application Orange désactivée → Vérifiez le statut sur le portail

### Erreur : HTTP 403 (Forbidden)

**Causes :**
- API SMS non activée sur votre compte Orange
- Abonnement expiré
- Pays non autorisé pour l'envoi

### Erreur : HTTP 400 (Bad Request)

**Causes :**
- Format du `idsender` incorrect
- Numéro destinataire invalide
- Message trop long (max 160 caractères)

---

## 📊 Vérification finale

```sql
-- Afficher la configuration actuelle
SELECT
    s.nom_service,
    c.libelle,
    c.methode,
    c.idsender,
    LEFT(c.login, 10) as 'Client_ID_début'
FROM service_envoi_sms s
JOIN compte_sms c ON s.idcompte = c.id
WHERE c.methode = 6;
```

**Résultat attendu :**
| nom_service | libelle | methode | idsender | Client_ID_début |
|------------|---------|---------|----------|-----------------|
| COMPTABILITE | ORANGE CI | 6 | tel:+225... | xW8jK4mP2n |

---

## 🎉 Succès !

Une fois tous ces tests réussis, votre système d'envoi SMS Orange fonctionnera correctement avec génération automatique du token OAuth 2.0 à chaque envoi.

**Avantages de la nouvelle méthode :**
- ✅ Token généré automatiquement
- ✅ Pas de token expiré
- ✅ Sécurité renforcée
- ✅ Conformité OAuth 2.0

---

## 📞 Besoin d'aide ?

**Logs Laravel :**
```bash
tail -f storage/logs/laravel.log
```

**Support Orange :**
- Documentation : https://developer.orange.com/apis/sms-ci/
- Support : Via le portail Orange Developer
