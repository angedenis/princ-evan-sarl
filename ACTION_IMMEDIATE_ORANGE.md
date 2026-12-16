# 🚨 ACTIONS IMMÉDIATES - Erreur 401 Orange SMS

## ⚡ CE QU'IL FAUT FAIRE MAINTENANT

---

## 🔴 Action 1 : Récupérer vos credentials Orange (2 min)

### Où les trouver ?
👉 https://developer.orange.com/

### Que récupérer ?
1. **Client ID** (aussi appelé "Consumer Key")
   - Format : `xW8jK4mP2nL9qR7v` (exemple)
   - C'est une chaîne alphananumérique
   
2. **Client Secret** (aussi appelé "Consumer Secret")
   - Format : `aB3cD4eF5gH6iJ7k` (exemple)
   - C'est une chaîne alphananumérique
   
3. **Sender Address** (votre numéro ou nom d'expéditeur)
   - Format numéro : `tel:+2250707696592`
   - Format nom : `SOGEMAD` (max 11 caractères)

### Où dans le portail Orange ?
```
Orange Developer → My Apps → [Votre App SMS] → Keys / Clés
```

---

## 🔴 Action 2 : Mettre à jour dans la base de données (1 min)

### Via phpMyAdmin ou MySQL CLI :

```sql
-- REMPLACER LES VALEURS CI-DESSOUS PAR VOS VRAIES CREDENTIALS !

UPDATE compte_sms 
SET 
    login = 'METTEZ_ICI_VOTRE_CLIENT_ID',
    password = 'METTEZ_ICI_VOTRE_CLIENT_SECRET',
    idsender = 'tel:+2250707696592',
    base_url = 'https://api.orange.com/smsmessaging/v1/outbound/'
WHERE methode = 6;
```

### ⚠️ IMPORTANT :
- Ne laissez AUCUN espace avant/après les valeurs
- Utilisez vos VRAIES credentials (pas les exemples ci-dessus)
- Le `idsender` doit commencer par `tel:+225` pour un numéro

---

## 🔴 Action 3 : Vider le cache (30 sec)

```bash
cd "c:\Users\HP OMEN 15\Downloads\sogemad\sogemad"
php artisan cache:clear
php artisan config:clear
```

**Résultat attendu :**
```
Application cache cleared!
Configuration cache cleared!
```

---

## 🔴 Action 4 : Tester l'envoi (1 min)

### Via l'interface web :
1. Ouvrir : `http://votre-site/admin/services-sms`
2. Cliquer sur **"Tester l'envoi"** pour COMPTABILITE
3. Numéro : `0707696592`
4. Message : `Test correction Orange`

### Ou via terminal :
```bash
php artisan tinker
```
```php
$sms = app(\App\Services\SmsService::class);
$result = $sms->envoyerParService('COMPTABILITE', '0707696592', 'Test OK');
echo $result ? 'SMS envoyé !' : 'Échec';
exit;
```

---

## ✅ Comment savoir si ça marche ?

### Dans les logs (`storage/logs/laravel.log`) :

**✅ SUCCÈS - Vous devriez voir :**
```
[ORANGE] Génération du token OAuth...
[ORANGE] Token OAuth généré avec succès (expire dans 7200s)
[ORANGE] Requête SMS: TO=+2250707696592, URL=..., HTTP=201
[ORANGE] SMS envoyé avec succès !
```

**❌ ÉCHEC - Si vous voyez encore :**
```
[ORANGE] Erreur API (HTTP 401): Invalid credentials
```
→ Vos credentials sont incorrects, revérifiez sur le portail Orange

---

## 🔥 DÉPANNAGE RAPIDE

### Erreur : "HTTP 401" persiste
**Cause :** Credentials incorrects  
**Solution :** 
1. Revérifiez Client ID et Client Secret sur Orange Developer
2. Copiez-collez (pas de saisie manuelle)
3. Vérifiez qu'il n'y a pas d'espaces

### Erreur : "HTTP 403"
**Cause :** API SMS non activée ou quota dépassé  
**Solution :** 
1. Vérifiez votre abonnement Orange SMS
2. Vérifiez le solde de votre compte

### Erreur : "HTTP 400"
**Cause :** Format de données incorrect  
**Solution :** 
1. Vérifiez le format du `idsender` : doit être `tel:+225XXXXXXXXXX`
2. Vérifiez le numéro destinataire : 10 chiffres

---

## 📞 TEST RAPIDE DES CREDENTIALS (Optionnel)

Avant de mettre à jour la BDD, testez vos credentials :

```bash
# Éditer le fichier
notepad test_orange_credentials.php

# Modifier les lignes 10-11 avec vos vraies valeurs
# Puis exécuter
php test_orange_credentials.php
```

**Résultat attendu :** `✓ SUCCÈS ! Token OAuth généré avec succès`

---

## 📋 CHECKLIST FINALE

- [ ] Credentials récupérés depuis Orange Developer
- [ ] Base de données mise à jour avec les credentials
- [ ] Cache Laravel vidé (`php artisan cache:clear`)
- [ ] Test d'envoi SMS réussi
- [ ] Logs vérifiés (HTTP 201 ou 200)
- [ ] SMS reçu sur le téléphone

---

## 🎯 TEMPS TOTAL ESTIMÉ : 5 MINUTES

---

## 💡 AIDE-MÉMOIRE

**Structure de la table `compte_sms` pour Orange :**
| Champ | Valeur attendue | Exemple |
|-------|----------------|---------|
| login | Client ID | xW8jK4mP2nL9qR7v |
| password | Client Secret | aB3cD4eF5gH6iJ7k |
| idsender | Sender Address | tel:+2250707696592 |
| base_url | URL API Orange | https://api.orange.com/smsmessaging/v1/outbound/ |
| methode | Type de méthode | 6 |

---

## 📚 DOCUMENTS CRÉÉS POUR VOUS

1. **GUIDE_CORRECTION_ORANGE_SMS.md** - Guide détaillé étape par étape
2. **SOLUTION_ERREUR_401_ORANGE_SMS.md** - Explication technique complète
3. **fix_orange_credentials.sql** - Script SQL prêt à l'emploi
4. **test_orange_credentials.php** - Script de test des credentials
5. **RESUME_CORRECTION_ORANGE.md** - Résumé complet de la correction
6. **ACTION_IMMEDIATE_ORANGE.md** - Ce document (actions rapides)

---

**🚀 Une fois ces 4 actions effectuées, votre système d'envoi SMS Orange fonctionnera à nouveau !**
