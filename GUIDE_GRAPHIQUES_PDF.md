# Guide de Dépannage - Graphiques dans les PDF

## 🚨 Problème : Les graphiques ne s'affichent pas dans le PDF

### Symptômes
- Le PDF se génère mais sans graphiques
- Les graphiques SVG ne s'affichent pas
- Erreurs lors de la génération PDF

### 🔍 Diagnostic

#### 1. Vérifier la Génération des Graphiques
```bash
php test_graphiques_html.php
```

Ce test vérifie :
- La génération des graphiques HTML
- La compatibilité avec DomPDF
- La qualité des données

#### 2. Vérifier les Logs Laravel
```bash
tail -f storage/logs/laravel.log
```

Recherchez les erreurs liées à :
- ChartImageService
- Génération PDF
- Mémoire insuffisante

#### 3. Vérifier la Configuration DomPDF
```php
// config/dompdf.php
'default_font' => 'Arial',
'enable_remote' => true,
'isRemoteEnabled' => true,
```

### ✅ Solutions

#### Solution 1 : Graphiques HTML (Recommandée)
Les graphiques SVG ont été remplacés par des graphiques HTML compatibles DomPDF :

```php
// Ancien (ne fonctionne pas avec DomPDF)
$chartService->generateSimpleSVGChart($data, 'pie', 'Titre');

// Nouveau (compatible DomPDF)
$chartService->generateSimpleHTMLChart($data, 'pie', 'Titre');
```

#### Solution 2 : Vérifier la Mémoire
```php
// Dans le contrôleur
ini_set('memory_limit', '512M');
set_time_limit(300);
```

#### Solution 3 : Vérifier les Données
```php
// Debug des données
dd($donnees);
dd($chartImages);
```

### 🧪 Tests

#### Test 1 : Graphiques Individuels
```bash
# Test du graphique Pie
php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
\$service = new App\Services\ChartImageService();
\$data = [['label' => 'Test', 'value' => 100]];
echo \$service->generateSimpleHTMLChart(\$data, 'pie', 'Test');
"
```

#### Test 2 : Test Complet
```bash
php test_graphiques_html.php
```

#### Test 3 : Test PDF
1. Ouvrir `test_graphiques_html.html` dans le navigateur
2. Vérifier que les graphiques s'affichent
3. Tester la génération PDF

### 🔧 Configuration DomPDF

#### 1. Activer le Support HTML
```php
// config/dompdf.php
'enable_remote' => true,
'isRemoteEnabled' => true,
'default_font' => 'Arial',
'default_paper_size' => 'A4',
'default_font_size' => 12,
```

#### 2. Vérifier les Polices
```php
// Vérifier que les polices sont disponibles
$dompdf = new Dompdf();
$dompdf->setOptions([
    'defaultFont' => 'Arial',
    'isRemoteEnabled' => true,
]);
```

### 📊 Types de Graphiques Supportés

#### 1. Graphique en Secteurs (Pie)
- Tableau avec pourcentages
- Couleurs distinctes
- Légendes claires

#### 2. Graphique en Barres (Bar)
- Tableau avec barres visuelles
- Valeurs et pourcentages
- Échelle adaptative

### 🚀 Optimisations

#### 1. Limiter les Données
```php
// Limiter à 20 résultats pour la lisibilité
array_slice($donnees, 0, 20)
```

#### 2. Optimiser le HTML
```php
// HTML minimal et optimisé
'<div style="width: 800px; margin: 20px auto;">'
```

#### 3. Gestion des Erreurs
```php
try {
    $chartImages = $this->chartImageService->generateChartImages($donnees);
} catch (Exception $e) {
    Log::error('Erreur graphiques: ' . $e->getMessage());
    return $this->genererRapportStandard($request);
}
```

### 📝 Vérification Finale

#### Checklist
- [ ] Les graphiques HTML se génèrent (`test_graphiques_html.php`)
- [ ] Les données sont correctes
- [ ] DomPDF est configuré correctement
- [ ] La mémoire est suffisante
- [ ] Les logs ne montrent pas d'erreurs

#### Test de Production
1. Générer un rapport avec graphiques
2. Vérifier le PDF généré
3. Contrôler la qualité des graphiques
4. Vérifier la performance

### 🆘 Support

Si le problème persiste :
1. Vérifiez les logs Laravel
2. Testez avec des données minimales
3. Vérifiez la configuration DomPDF
4. Consultez la documentation DomPDF

### 📚 Ressources

- [Documentation DomPDF](https://github.com/dompdf/dompdf)
- [Laravel Logs](https://laravel.com/docs/logging)
- [ChartImageService](app/Services/ChartImageService.php)
- [Test des Graphiques](test_graphiques_html.php)
