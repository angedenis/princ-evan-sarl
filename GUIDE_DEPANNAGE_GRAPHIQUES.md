# Guide de Dépannage - Graphiques des Pathologies

## 🚨 Problème : Les graphiques ne s'affichent pas

### Étape 1 : Test rapide avec le fichier de diagnostic

1. **Ouvrir le fichier de diagnostic** :
   ```
   debug_graphiques_pathologies.php
   ```
   
2. **Vérifier dans la console du navigateur** (F12 → Console) :
   - Les messages de diagnostic
   - Les erreurs JavaScript
   - L'état de Chart.js

3. **Vérifier les sections de diagnostic** :
   - ✅ Chart.js chargé
   - ✅ Éléments DOM présents
   - ✅ Données disponibles

### Étape 2 : Vérification des données dans le rapport

1. **Ouvrir le rapport d'état client** dans le navigateur
2. **Ouvrir la console** (F12 → Console)
3. **Rechercher les messages** :
   ```
   🚀 Initialisation des graphiques des pathologies...
   📊 Données assurés principaux: [...]
   📊 Données bénéficiaires: [...]
   ```

### Étape 3 : Vérification des données côté serveur

#### Dans le contrôleur `EtatClientController.php`

Vérifier que les méthodes sont bien appelées :

```php
// Dans recupererDonneesRapport()
'pathologies_assures_principaux' => $this->getPathologiesAssuresPrincipaux($client_id),
'pathologies_beneficiaires' => $this->getPathologiesBeneficiaires($client_id, $isPreview ? $limitRows : null)
```

#### Test des méthodes directement

Créer un fichier de test simple :

```php
<?php
// test_methodes_pathologies.php
require_once 'vendor/autoload.php';

use App\Http\Controllers\EtatClientController;

$controller = new EtatClientController();
$client_id = 1; // Remplacer par un ID client valide

echo "=== Test des méthodes de pathologies ===\n";

try {
    $pathologies_assures = $controller->getPathologiesAssuresPrincipaux($client_id);
    echo "✅ Pathologies assurés principaux: " . count($pathologies_assures) . " éléments\n";
    print_r($pathologies_assures);
} catch (Exception $e) {
    echo "❌ Erreur pathologies assurés: " . $e->getMessage() . "\n";
}

try {
    $pathologies_beneficiaires = $controller->getPathologiesBeneficiaires($client_id);
    echo "✅ Pathologies bénéficiaires: " . count($pathologies_beneficiaires) . " éléments\n";
    print_r($pathologies_beneficiaires);
} catch (Exception $e) {
    echo "❌ Erreur pathologies bénéficiaires: " . $e->getMessage() . "\n";
}
?>
```

### Étape 4 : Vérification du JavaScript

#### Problèmes courants

1. **Chart.js non chargé** :
   ```javascript
   // Dans la console du navigateur
   console.log(typeof Chart);
   // Doit retourner "function"
   ```

2. **Éléments canvas manquants** :
   ```javascript
   // Dans la console du navigateur
   console.log(document.getElementById('chartPathologiesAssuresPrincipaux'));
   console.log(document.getElementById('chartPathologiesBeneficiaires'));
   // Doit retourner des éléments canvas
   ```

3. **Données vides** :
   ```javascript
   // Dans la console du navigateur
   console.log(@json($donnees['pathologies_assures_principaux'] ?? []));
   console.log(@json($donnees['pathologies_beneficiaires'] ?? []));
   ```

### Étape 5 : Solutions par problème

#### Problème 1 : Chart.js non chargé

**Symptôme** : Erreur "Chart is not defined"

**Solution** :
```html
<!-- Vérifier que cette ligne est présente dans le head -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.3/chart.umd.min.js"></script>
```

**Alternative** : Utiliser un CDN différent
```html
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js"></script>
```

#### Problème 2 : Éléments canvas manquants

**Symptôme** : Erreur "Cannot read property 'getContext' of null"

**Solution** : Vérifier que les conteneurs sont bien présents dans le HTML

```html
<!-- Vérifier que ces éléments existent -->
<canvas id="chartPathologiesAssuresPrincipaux" height="220"></canvas>
<canvas id="chartPathologiesBeneficiaires" height="220"></canvas>
```

#### Problème 3 : Données vides

**Symptôme** : Graphiques vides ou erreur "Cannot read property 'length' of undefined"

**Solution** : Vérifier la transmission des données depuis le contrôleur

#### Problème 4 : Timing d'exécution

**Symptôme** : Erreurs de timing ou éléments non trouvés

**Solution** : Le JavaScript a été modifié pour attendre le DOM et ajouter un délai

### Étape 6 : Test de débogage avancé

#### Ajouter des logs temporaires

Dans le rapport, ajouter temporairement :

```javascript
// Au début du script
console.log('=== DEBUG GRAPHIQUES ===');
console.log('Chart.js disponible:', typeof Chart !== 'undefined');
console.log('Données assurés:', @json($donnees['pathologies_assures_principaux'] ?? []));
console.log('Données bénéficiaires:', @json($donnees['pathologies_beneficiaires'] ?? []));
console.log('Éléments canvas:', {
    assures: document.getElementById('chartPathologiesAssuresPrincipaux'),
    beneficiaires: document.getElementById('chartPathologiesBeneficiaires')
});
```

#### Vérifier la structure des données

```javascript
// Vérifier la structure des données
var dataAssures = @json($donnees['pathologies_assures_principaux'] ?? []);
console.log('Structure données assurés:', dataAssures);
if (dataAssures.length > 0) {
    console.log('Premier élément:', dataAssures[0]);
    console.log('Propriétés:', Object.keys(dataAssures[0]));
}
```

### Étape 7 : Solutions alternatives

#### Solution 1 : Chargement différé

```javascript
// Attendre que la page soit complètement chargée
window.addEventListener('load', function() {
    setTimeout(createCharts, 1000);
});
```

#### Solution 2 : Vérification en boucle

```javascript
function waitForElements() {
    var el1 = document.getElementById('chartPathologiesAssuresPrincipaux');
    var el2 = document.getElementById('chartPathologiesBeneficiaires');
    
    if (el1 && el2) {
        createCharts();
    } else {
        setTimeout(waitForElements, 100);
    }
}

document.addEventListener('DOMContentLoaded', waitForElements);
```

#### Solution 3 : Fallback avec message

```javascript
if (!elAssures) {
    document.getElementById('chartPathologiesAssuresPrincipaux').parentNode.innerHTML = 
        '<div style="text-align: center; padding: 20px; color: #666;">Graphique non disponible</div>';
}
```

### Étape 8 : Vérification finale

1. **Tous les composants sont-ils présents ?**
   - ✅ Chart.js chargé
   - ✅ Éléments canvas dans le DOM
   - ✅ Données transmises depuis le contrôleur

2. **Le JavaScript s'exécute-t-il ?**
   - ✅ Messages dans la console
   - ✅ Pas d'erreurs JavaScript
   - ✅ Timing correct

3. **Les données sont-elles valides ?**
   - ✅ Structure correcte
   - ✅ Valeurs numériques
   - ✅ Labels non vides

### Contact et support

Si le problème persiste après avoir suivi ce guide :

1. **Consulter la console du navigateur** pour les erreurs
2. **Vérifier les logs du serveur** pour les erreurs PHP
3. **Tester avec le fichier de diagnostic** pour isoler le problème
4. **Vérifier la version de Chart.js** et sa compatibilité

### Fichiers de référence

- `debug_graphiques_pathologies.php` - Diagnostic complet
- `test_graphiques_pathologies.php` - Test des graphiques
- `README_GRAPHIQUES_PATHOLOGIES.md` - Documentation complète
- `RESUME_MODIFICATIONS_GRAPHIQUES.md` - Résumé des changements
