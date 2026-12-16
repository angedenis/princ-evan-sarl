# Exemples de Requêtes cURL pour l'Endpoint POST /recherche_stats

## Configuration de Base
- **URL de base** : `http://127.0.0.1:2900`
- **Endpoint** : `/recherche_stats`
- **Méthode** : POST
- **Content-Type** : `application/x-www-form-urlencoded`

## 1. Test des Nouvelles Statistiques des Bénéficiaires et Consommations

```bash
curl -X POST "http://127.0.0.1:2900/recherche_stats" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "param=stats_beneficiaires&annee_stats=2024&client_stats=001"
```

**Paramètres** :
- `param` : `stats_beneficiaires` (nouveau paramètre)
- `annee_stats` : `2024` (année de référence)
- `client_stats` : `001` (code de la société - à adapter selon vos données)

**Réponse attendue** : HTML contenant les tables des bénéficiaires par filiation et des consommations par produit

## 2. Test des Consommations par Client (avec nouvelles données)

```bash
curl -X POST "http://127.0.0.1:2900/recherche_stats" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "param=client&annee_client=2024&client=001"
```

**Paramètres** :
- `param` : `client`
- `annee_client` : `2024`
- `client` : `001`

**Réponse attendue** : HTML contenant les consommations mensuelles ET les nouvelles tables des bénéficiaires et consommations

## 3. Test des Consommations par Assuré

```bash
curl -X POST "http://127.0.0.1:2900/recherche_stats" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "param=assure&annee_assure=2024&matricule=TEST001"
```

**Paramètres** :
- `param` : `assure`
- `annee_assure` : `2024`
- `matricule` : `TEST001` (à adapter selon vos données)

## 4. Test des Consommations par Famille

```bash
curl -X POST "http://127.0.0.1:2900/recherche_stats" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "param=famille&annee_famille=2024&matricule_famille=TEST001"
```

**Paramètres** :
- `param` : `famille`
- `annee_famille` : `2024`
- `matricule_famille` : `TEST001` (à adapter selon vos données)

## 5. Test avec PowerShell (Windows)

```powershell
$body = @{
    param = "stats_beneficiaires"
    annee_stats = "2024"
    client_stats = "001"
}

Invoke-RestMethod -Uri "http://127.0.0.1:2900/recherche_stats" -Method POST -Body $body
```

## 6. Test avec Python

```python
import requests

url = "http://127.0.0.1:2900/recherche_stats"
data = {
    "param": "stats_beneficiaires",
    "annee_stats": "2024",
    "client_stats": "001"
}

response = requests.post(url, data=data)
print(f"Status Code: {response.status_code}")
print(f"Response: {response.text[:500]}...")
```

## 7. Test avec JavaScript (Node.js)

```javascript
const axios = require('axios');

const testEndpoint = async () => {
    try {
        const response = await axios.post('http://127.0.0.1:2900/recherche_stats', {
            param: 'stats_beneficiaires',
            annee_stats: '2024',
            client_stats: '001'
        }, {
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            }
        });
        
        console.log('Status:', response.status);
        console.log('Response:', response.data.substring(0, 500) + '...');
    } catch (error) {
        console.error('Error:', error.response?.data || error.message);
    }
};

testEndpoint();
```

## Vérification des Réponses

### Réponse Succès (Code 200)
La réponse HTML doit contenir :

1. **Table des Bénéficiaires par Filiation** :
   ```html
   <strong>NOMBRE DE BÉNÉFICIAIRES PAR FILIATION ET PAR PRODUIT</strong>
   ```

2. **Table des Consommations par Produit** :
   ```html
   <strong>CONSOMMATIONS PAR PRODUIT SELON LA SOCIÉTÉ CHOISIE</strong>
   ```

### Codes d'Erreur Possibles
- **404** : Route non trouvée
- **500** : Erreur serveur (vérifier les logs Laravel)
- **422** : Erreur de validation (paramètres manquants)

## Dépannage

### Problème : Serveur non accessible
```bash
# Vérifier que le serveur fonctionne
curl -I "http://127.0.0.1:2900"
```

### Problème : Erreur de base de données
- Vérifier la configuration de la base de données
- Vérifier les logs Laravel dans `storage/logs/laravel.log`

### Problème : Paramètres manquants
- S'assurer que tous les paramètres requis sont présents
- Vérifier les noms des paramètres (attention aux underscores)

## Notes Importantes

1. **Adaptez les codes** `client_stats`, `client`, et `matricule` selon vos données réelles
2. **Vérifiez que votre serveur Laravel** fonctionne sur le port 2900
3. **Assurez-vous que la base de données** contient des données de test
4. **Les nouvelles fonctionnalités** sont disponibles dans tous les paramètres (`assure`, `famille`, `client`, `stats_beneficiaires`)
