# 🚨 Solution : Erreur 401 Orange SMS - Invalid Credentials

## 📋 Diagnostic du problème

**Erreur rencontrée :**
```
[ORANGE] Erreur API (HTTP 401): {"code":41,"message":"Invalid credentials","description":"The requested service needs credentials, but the ones provided were invalid"}
```

### Cause principale
L'API Orange SMS utilise **OAuth 2.0** qui nécessite :
1. **Client ID** et **Client Secret** pour obtenir un token d'accès
2. Un **Access Token** temporaire (validité limitée) pour envoyer les SMS
3. Le token doit être **régénéré avant chaque envoi** ou lorsqu'il expire

**Actuellement :** Le système utilise un token statique stocké dans le champ `password` de la table `compte_sms`, qui est **expiré**.

---

## 🔧 Solution recommandée

### Option 1 : Correction avec génération automatique du token (RECOMMANDÉ)

Modifier la fonction `methode_orange()` pour qu'elle génère automatiquement un nouveau token OAuth avant chaque envoi.

#### Étape 1 : Mettre à jour la table `compte_sms`

Dans la base de données, pour le compte Orange (méthode = 6) :
- `login` → Doit contenir le **Client ID** Orange
- `password` → Doit contenir le **Client Secret** Orange
- `idsender` → Votre sender ID Orange
- `base_url` → `https://api.orange.com/smsmessaging/v1/outbound/`

```sql
-- Vérifier la configuration actuelle
SELECT id, libelle, login, idsender, methode, base_url 
FROM compte_sms 
WHERE methode = 6;

-- Mise à jour si nécessaire (REMPLACER par vos vraies valeurs)
UPDATE compte_sms 
SET 
    login = 'VOTRE_CLIENT_ID_ORANGE',
    password = 'VOTRE_CLIENT_SECRET_ORANGE',
    idsender = 'tel:+2250XXXXXXXXX'
WHERE methode = 6;
```

#### Étape 2 : Modifier la fonction `methode_orange()`

La fonction doit maintenant :
1. Utiliser `$username` comme Client ID
2. Utiliser `$password` comme Client Secret
3. Générer un token OAuth avant chaque envoi
4. Utiliser ce token pour envoyer le SMS

**Fichier :** `app/Services/Helpers.php` (lignes 1034-1088)

Voici la version corrigée complète à appliquer.

---

### Option 2 : Utiliser les variables d'environnement (Alternative)

Si vous préférez utiliser le fichier `.env` :

**Fichier `.env` :**
```env
ORANGE_CLIENT_ID=votre_client_id
ORANGE_CLIENT_SECRET=votre_client_secret
ORANGE_SENDER_ADDRESS=tel:+2250XXXXXXXXX
```

---

## 📝 Vérifications à effectuer

### 1. Vérifier vos credentials Orange

Connectez-vous à votre portail Orange Developer :
- URL : https://developer.orange.com/
- Récupérez votre **Client ID** et **Client Secret**
- Vérifiez que votre **Sender Address** est bien au format : `tel:+225XXXXXXXXXX`

### 2. Tester la génération du token

Vous pouvez tester manuellement avec cURL :

```bash
curl -X POST "https://api.orange.com/oauth/v3/token" \
  -u "CLIENT_ID:CLIENT_SECRET" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=client_credentials"
```

Réponse attendue :
```json
{
  "token_type": "Bearer",
  "access_token": "XXXXXXXXXXXXX",
  "expires_in": 7200
}
```

### 3. Vérifier dans les logs

Après correction, les logs devraient afficher :
```
[ORANGE] Token OAuth généré avec succès
[ORANGE] Requête SMS: TO=+225XXXXXXXXXX, URL=..., HTTP=201
```

---

## ⚡ Application rapide de la correction

Je vais maintenant appliquer automatiquement la correction à votre code.

---

## 🎯 Services concernés

Le service `COMPTABILITE` utilise actuellement le distributeur Orange. Après correction, tous les services utilisant Orange fonctionneront à nouveau.

Pour vérifier quel service utilise Orange :
```sql
SELECT s.nom_service, c.libelle, c.methode 
FROM service_envoi_sms s 
JOIN compte_sms c ON s.idcompte = c.id 
WHERE c.methode = 6;
```

---

## 📞 Support

Si l'erreur persiste après correction :
1. Vérifiez que vos credentials Orange sont valides sur le portail Orange Developer
2. Vérifiez que votre compte Orange SMS a du crédit
3. Consultez les logs Laravel : `storage/logs/laravel.log`
