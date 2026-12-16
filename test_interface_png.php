<?php

require_once 'vendor/autoload.php';

// Configuration de base pour Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Test de l'Interface Images PNG ===\n\n";

// Test 1: Vérifier que la route existe
echo "1. Test de la route:\n";
try {
    $route = app('router')->getRoutes()->getByName('etat_client.generer_avec_images_png');
    if ($route) {
        echo "✓ Route 'etat_client.generer_avec_images_png' trouvée\n";
        echo "  - URI: " . $route->uri() . "\n";
        echo "  - Méthode: " . implode('|', $route->methods()) . "\n";
        echo "  - Contrôleur: " . $route->getActionName() . "\n";
    } else {
        echo "✗ Route 'etat_client.generer_avec_images_png' non trouvée\n";
    }
} catch (Exception $e) {
    echo "✗ Erreur lors de la vérification de la route: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 2: Vérifier que le contrôleur existe
echo "2. Test du contrôleur:\n";
try {
    // Utiliser la réflexion pour vérifier la classe sans l'instancier
    $reflection = new ReflectionClass(\App\Http\Controllers\EtatClientController::class);
    echo "✓ Classe EtatClientController trouvée\n";

    // Vérifier que la méthode existe
    if ($reflection->hasMethod('genererRapportAvecImagesPNG')) {
        echo "✓ Méthode 'genererRapportAvecImagesPNG' trouvée\n";
    } else {
        echo "✗ Méthode 'genererRapportAvecImagesPNG' non trouvée\n";
    }
} catch (Exception $e) {
    echo "✗ Erreur lors de la vérification du contrôleur: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Vérifier que le service existe
echo "3. Test du service:\n";
try {
    $service = new \App\Services\ChartImageService();
    echo "✓ Service ChartImageService instancié avec succès\n";

    // Vérifier que la méthode existe
    $reflection = new ReflectionClass($service);
    if ($reflection->hasMethod('generateChartImagesPNG')) {
        echo "✓ Méthode 'generateChartImagesPNG' trouvée\n";
    } else {
        echo "✗ Méthode 'generateChartImagesPNG' non trouvée\n";
    }
} catch (Exception $e) {
    echo "✗ Erreur lors de la vérification du service: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 4: Vérifier que le template existe
echo "4. Test du template:\n";
$templatePath = resource_path('views/etat_client/rapport_avec_images_png.blade.php');
if (file_exists($templatePath)) {
    echo "✓ Template 'rapport_avec_images_png.blade.php' trouvé\n";
    echo "  - Chemin: " . $templatePath . "\n";
    echo "  - Taille: " . number_format(filesize($templatePath)) . " octets\n";
} else {
    echo "✗ Template 'rapport_avec_images_png.blade.php' non trouvé\n";
}

echo "\n";

// Test 5: Vérifier que le script Puppeteer existe
echo "5. Test du script Puppeteer:\n";
$scriptPath = base_path('puppeteer/convert-chart-to-png.js');
if (file_exists($scriptPath)) {
    echo "✓ Script Puppeteer 'convert-chart-to-png.js' trouvé\n";
    echo "  - Chemin: " . $scriptPath . "\n";
    echo "  - Taille: " . number_format(filesize($scriptPath)) . " octets\n";
} else {
    echo "✗ Script Puppeteer 'convert-chart-to-png.js' non trouvé\n";
}

echo "\n";

// Test 6: Vérifier les outils de conversion
echo "6. Test des outils de conversion:\n";

// Vérifier wkhtmltopdf
$wkhtmltopdf = shell_exec('which wkhtmltopdf 2>/dev/null');
if ($wkhtmltopdf) {
    echo "✓ wkhtmltopdf disponible: " . trim($wkhtmltopdf) . "\n";
} else {
    echo "✗ wkhtmltopdf non disponible\n";
}

// Vérifier Puppeteer
if (file_exists(base_path('node_modules/puppeteer'))) {
    echo "✓ Puppeteer disponible\n";
} else {
    echo "✗ Puppeteer non disponible\n";
}

// Vérifier GD
if (extension_loaded('gd')) {
    echo "✓ Extension GD disponible\n";
} else {
    echo "✗ Extension GD non disponible\n";
}

echo "\n";

// Test 7: Test de génération simple
echo "7. Test de génération simple:\n";
try {
    $service = new \App\Services\ChartImageService();

    // Données de test minimales
    $testData = [
        'beneficiaires_par_filiation_produit' => [
            (object)['libfiliation' => 'Test', 'libprod' => 'Test', 'nombre_beneficiaires' => 1]
        ]
    ];

    $result = $service->generateChartImagesPNG($testData);

    if (!empty($result)) {
        echo "✓ Génération des images PNG réussie\n";
        echo "  - Nombre d'images: " . count($result) . "\n";
        foreach ($result as $key => $value) {
            echo "    - $key: " . ($value ? "✓" : "✗") . "\n";
        }
    } else {
        echo "✗ Aucune image PNG générée\n";
    }

} catch (Exception $e) {
    echo "✗ Erreur lors du test de génération: " . $e->getMessage() . "\n";
}

echo "\n=== Test terminé ===\n";
echo "\nRésumé:\n";
echo "- Route: " . (isset($route) ? "✓" : "✗") . "\n";
echo "- Contrôleur: " . (isset($controller) ? "✓" : "✗") . "\n";
echo "- Service: " . (isset($service) ? "✓" : "✗") . "\n";
echo "- Template: " . (file_exists($templatePath) ? "✓" : "✗") . "\n";
echo "- Script Puppeteer: " . (file_exists($scriptPath) ? "✓" : "✗") . "\n";
echo "\nSi tous les tests sont ✓, l'interface devrait fonctionner correctement !\n";
