<?php

require_once 'vendor/autoload.php';

// Configuration de base pour Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ChartImageService;

echo "=== Test des Graphiques PNG ===\n\n";

$chartService = new ChartImageService();

// Données de test identiques à l'aperçu
$testData = [
    'beneficiaires_par_filiation_produit' => [
        (object)['libfiliation' => 'Famille A', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 10],
        (object)['libfiliation' => 'Famille B', 'libprod' => 'Produit 2', 'nombre_beneficiaires' => 15],
        (object)['libfiliation' => 'Famille C', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 8],
        (object)['libfiliation' => 'Famille D', 'libprod' => 'Produit 3', 'nombre_beneficiaires' => 12],
        (object)['libfiliation' => 'Famille E', 'libprod' => 'Produit 2', 'nombre_beneficiaires' => 6]
    ],
    'beneficiaires_ayant_consomme' => [
        (object)['libfiliation' => 'Famille A', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 7],
        (object)['libfiliation' => 'Famille B', 'libprod' => 'Produit 2', 'nombre_beneficiaires' => 12],
        (object)['libfiliation' => 'Famille C', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 5],
        (object)['libfiliation' => 'Famille D', 'libprod' => 'Produit 3', 'nombre_beneficiaires' => 9],
        (object)['libfiliation' => 'Famille E', 'libprod' => 'Produit 2', 'nombre_beneficiaires' => 4]
    ],
    'consommations_par_famille_produit' => [
        (object)['libfiliation' => 'Famille A', 'libprod' => 'Produit 1', 'montant_total' => 150000],
        (object)['libfiliation' => 'Famille B', 'libprod' => 'Produit 2', 'montant_total' => 250000],
        (object)['libfiliation' => 'Famille C', 'libprod' => 'Produit 1', 'montant_total' => 100000],
        (object)['libfiliation' => 'Famille D', 'libprod' => 'Produit 3', 'montant_total' => 180000],
        (object)['libfiliation' => 'Famille E', 'libprod' => 'Produit 2', 'montant_total' => 80000]
    ]
];

// Test 1: Vérifier les outils disponibles
echo "1. Vérification des outils de conversion:\n";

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

// Test 2: Génération des graphiques PNG
echo "2. Test de génération des graphiques PNG:\n";

try {
    $chartImages = $chartService->generateChartImagesPNG($testData);

    if (!empty($chartImages)) {
        echo "✓ Génération des graphiques PNG réussie\n";
        echo "Nombre de graphiques générés: " . count($chartImages) . "\n";

        foreach ($chartImages as $key => $chart) {
            if ($chart) {
                echo "  - $key: ✓ (taille: " . strlen($chart) . " caractères)\n";

                // Vérifier que c'est bien une image base64
                if (strpos($chart, 'data:image/png;base64,') === 0) {
                    echo "    Format: Base64 PNG valide\n";

                    // Sauvegarder l'image pour test
                    $imageData = base64_decode(substr($chart, 22)); // Enlever le préfixe data:image/png;base64,
                    $filename = "test_{$key}_chart.png";
                    file_put_contents($filename, $imageData);
                    echo "    Fichier sauvegardé: $filename\n";
                } else {
                    echo "    Format: Non reconnu\n";
                }
            } else {
                echo "  - $key: ✗ (erreur de génération)\n";
            }
        }
    } else {
        echo "✗ Aucun graphique PNG généré\n";
    }

} catch (Exception $e) {
    echo "✗ Erreur lors de la génération: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Test individuel des graphiques
echo "3. Test individuel des graphiques:\n";

// Test Pie Chart
echo "  - Test Pie Chart:\n";
try {
    $pieChart = $chartService->generateChartImagesPNG($testData)['beneficiaires'] ?? null;

    if ($pieChart) {
        echo "    ✓ Pie Chart PNG généré\n";
        echo "    Taille: " . strlen($pieChart) . " caractères\n";

        // Sauvegarder pour test
        $imageData = base64_decode(substr($pieChart, 22));
        file_put_contents('test_pie_chart.png', $imageData);
        echo "    Fichier: test_pie_chart.png\n";
    } else {
        echo "    ✗ Erreur génération Pie Chart PNG\n";
    }
} catch (Exception $e) {
    echo "    ✗ Exception: " . $e->getMessage() . "\n";
}

// Test Bar Chart
echo "  - Test Bar Chart:\n";
try {
    $barChart = $chartService->generateChartImagesPNG($testData)['beneficiaires_ayant_consomme'] ?? null;

    if ($barChart) {
        echo "    ✓ Bar Chart PNG généré\n";
        echo "    Taille: " . strlen($pieChart) . " caractères\n";

        // Sauvegarder pour test
        $imageData = base64_decode(substr($barChart, 22));
        file_put_contents('test_bar_chart.png', $imageData);
        echo "    Fichier: test_bar_chart.png\n";
    } else {
        echo "    ✗ Erreur génération Bar Chart PNG\n";
    }
} catch (Exception $e) {
    echo "    ✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 4: Création d'un rapport HTML de test
echo "4. Création du rapport HTML de test:\n";

$html = '<!DOCTYPE html>
<html>
<head>
    <title>Test Rapport avec Images PNG</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .chart-container { margin: 20px 0; border: 1px solid #ccc; padding: 20px; }
        h2 { color: #333; }
        .chart-image { max-width: 100%; height: auto; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>Test du Rapport avec Images PNG</h1>
    <p>Ce rapport simule le PDF avec images PNG intégrées.</p>

    <div class="chart-container">
        <h2>1. Graphique des bénéficiaires (Pie)</h2>
        ' . (isset($chartImages['beneficiaires']) ? '<img src="' . $chartImages['beneficiaires'] . '" alt="Pie Chart" class="chart-image">' : 'Erreur de génération') . '
    </div>

    <div class="chart-container">
        <h2>2. Graphique des bénéficiaires ayant consommé (Bar)</h2>
        ' . (isset($chartImages['beneficiaires_ayant_consomme']) ? '<img src="' . $chartImages['beneficiaires_ayant_consomme'] . '" alt="Bar Chart" class="chart-image">' : 'Erreur de génération') . '
    </div>

    <div class="chart-container">
        <h2>3. Graphique des consommations (Bar)</h2>
        ' . (isset($chartImages['consommations']) ? '<img src="' . $chartImages['consommations'] . '" alt="Consommations Chart" class="chart-image">' : 'Erreur de génération') . '
    </div>

    <div class="chart-container">
        <h2>Instructions de Test</h2>
        <p><strong>Pour tester le PDF :</strong></p>
        <ol>
            <li>Ouvrir ce fichier HTML dans le navigateur</li>
            <li>Vérifier que les images s\'affichent correctement</li>
            <li>Utiliser le bouton "PDF avec Images PNG" dans l\'interface</li>
            <li>Vérifier que le PDF contient les images</li>
        </ol>
    </div>
</body>
</html>';

file_put_contents('test_rapport_png.html', $html);
echo "✓ Rapport HTML de test créé: test_rapport_png.html\n";

echo "\n=== Test terminé ===\n";
echo "\nFichiers créés:\n";
echo "- test_pie_chart.png\n";
echo "- test_bar_chart.png\n";
echo "- test_rapport_png.html\n";
echo "\nProchaines étapes:\n";
echo "1. Vérifier que les images PNG sont valides\n";
echo "2. Tester le bouton 'PDF avec Images PNG' dans l'interface\n";
echo "3. Vérifier que le PDF contient les images\n";
