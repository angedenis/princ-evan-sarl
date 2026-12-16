<?php

require_once 'vendor/autoload.php';

use App\Services\ChartImageService;

// Test des données
$testData = [
    'beneficiaires_par_filiation_produit' => [
        (object)['libfiliation' => 'Famille A', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 10],
        (object)['libfiliation' => 'Famille B', 'libprod' => 'Produit 2', 'nombre_beneficiaires' => 15],
        (object)['libfiliation' => 'Famille C', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 8],
        (object)['libfiliation' => 'Famille D', 'libprod' => 'Produit 3', 'nombre_beneficiaires' => 12]
    ],
    'beneficiaires_ayant_consomme' => [
        (object)['libfiliation' => 'Famille A', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 7],
        (object)['libfiliation' => 'Famille B', 'libprod' => 'Produit 2', 'nombre_beneficiaires' => 12],
        (object)['libfiliation' => 'Famille C', 'libprod' => 'Produit 1', 'nombre_beneficiaires' => 5],
        (object)['libfiliation' => 'Famille D', 'libprod' => 'Produit 3', 'nombre_beneficiaires' => 9]
    ],
    'consommations_par_famille_produit' => [
        (object)['libfiliation' => 'Famille A', 'libprod' => 'Produit 1', 'montant_total' => 150000],
        (object)['libfiliation' => 'Famille B', 'libprod' => 'Produit 2', 'montant_total' => 250000],
        (object)['libfiliation' => 'Famille C', 'libprod' => 'Produit 1', 'montant_total' => 100000],
        (object)['libfiliation' => 'Famille D', 'libprod' => 'Produit 3', 'montant_total' => 180000]
    ]
];

echo "=== Test de génération des graphiques SVG ===\n\n";

$chartService = new ChartImageService();

// Test 1: Graphique des bénéficiaires (Pie)
echo "1. Test graphique des bénéficiaires (Pie):\n";
$data = $chartService->prepareDataForSVG(
    $testData['beneficiaires_par_filiation_produit'],
    'libfiliation',
    'libprod',
    'nombre_beneficiaires'
);

$pieChart = $chartService->generateSimpleSVGChart(
    $data,
    'pie',
    'Bénéficiaires par filiation et produit'
);

if ($pieChart) {
    echo "✓ Graphique Pie généré avec succès\n";
    echo "Taille SVG: " . strlen($pieChart) . " caractères\n";

    // Sauvegarder pour test
    file_put_contents('test_pie_chart.svg', $pieChart);
    echo "Fichier sauvegardé: test_pie_chart.svg\n";
} else {
    echo "✗ Erreur lors de la génération du graphique Pie\n";
}

echo "\n";

// Test 2: Graphique des bénéficiaires ayant consommé (Bar)
echo "2. Test graphique des bénéficiaires ayant consommé (Bar):\n";
$data = $chartService->prepareDataForSVG(
    $testData['beneficiaires_ayant_consomme'],
    'libfiliation',
    'libprod',
    'nombre_beneficiaires'
);

$barChart = $chartService->generateSimpleSVGChart(
    $data,
    'bar',
    'Bénéficiaires ayant consommé'
);

if ($barChart) {
    echo "✓ Graphique Bar généré avec succès\n";
    echo "Taille SVG: " . strlen($barChart) . " caractères\n";

    // Sauvegarder pour test
    file_put_contents('test_bar_chart.svg', $barChart);
    echo "Fichier sauvegardé: test_bar_chart.svg\n";
} else {
    echo "✗ Erreur lors de la génération du graphique Bar\n";
}

echo "\n";

// Test 3: Graphique des consommations (Bar)
echo "3. Test graphique des consommations (Bar):\n";
$data = $chartService->prepareDataForSVG(
    $testData['consommations_par_famille_produit'],
    'libfiliation',
    'libprod',
    'montant_total'
);

$consommationChart = $chartService->generateSimpleSVGChart(
    $data,
    'bar',
    'Consommations par famille et produit'
);

if ($consommationChart) {
    echo "✓ Graphique des consommations généré avec succès\n";
    echo "Taille SVG: " . strlen($consommationChart) . " caractères\n";

    // Sauvegarder pour test
    file_put_contents('test_consommation_chart.svg', $consommationChart);
    echo "Fichier sauvegardé: test_consommation_chart.svg\n";
} else {
    echo "✗ Erreur lors de la génération du graphique des consommations\n";
}

echo "\n";

// Test 4: Génération complète
echo "4. Test de génération complète:\n";
$chartImages = $chartService->generateChartImages($testData);

if (!empty($chartImages)) {
    echo "✓ Génération complète réussie\n";
    echo "Nombre de graphiques générés: " . count($chartImages) . "\n";
    foreach ($chartImages as $key => $chart) {
        echo "  - $key: " . ($chart ? "✓" : "✗") . "\n";
    }
} else {
    echo "✗ Erreur lors de la génération complète\n";
}

echo "\n=== Test terminé ===\n";

// Créer un fichier HTML de test pour visualiser les graphiques
$html = '<!DOCTYPE html>
<html>
<head>
    <title>Test Graphiques SVG</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .chart-container { margin: 20px 0; border: 1px solid #ccc; padding: 20px; }
        h2 { color: #333; }
    </style>
</head>
<body>
    <h1>Test des Graphiques SVG</h1>

    <div class="chart-container">
        <h2>1. Graphique des bénéficiaires (Pie)</h2>
        ' . ($pieChart ?: 'Erreur de génération') . '
    </div>

    <div class="chart-container">
        <h2>2. Graphique des bénéficiaires ayant consommé (Bar)</h2>
        ' . ($barChart ?: 'Erreur de génération') . '
    </div>

    <div class="chart-container">
        <h2>3. Graphique des consommations (Bar)</h2>
        ' . ($consommationChart ?: 'Erreur de génération') . '
    </div>
</body>
</html>';

file_put_contents('test_graphiques.html', $html);
echo "Fichier HTML de test créé: test_graphiques.html\n";
