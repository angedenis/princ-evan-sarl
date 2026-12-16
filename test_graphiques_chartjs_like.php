<?php

require_once 'vendor/autoload.php';

// Configuration de base pour Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ChartImageService;

echo "=== Test des Graphiques HTML Style Chart.js ===\n\n";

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

// Test 1: Graphique des bénéficiaires (Pie) - Style Chart.js
echo "1. Test graphique des bénéficiaires (Pie) - Style Chart.js:\n";
$data = $chartService->prepareDataForSVG(
    $testData['beneficiaires_par_filiation_produit'],
    'libfiliation',
    'libprod',
    'nombre_beneficiaires'
);

$pieChart = $chartService->generateSimpleHTMLChart(
    $data,
    'pie',
    'Bénéficiaires par filiation et produit'
);

if ($pieChart) {
    echo "✓ Graphique Pie HTML style Chart.js généré avec succès\n";
    echo "Taille HTML: " . strlen($pieChart) . " caractères\n";

    // Sauvegarder pour test
    file_put_contents('test_pie_chartjs_like.html', $pieChart);
    echo "Fichier sauvegardé: test_pie_chartjs_like.html\n";
} else {
    echo "✗ Erreur lors de la génération du graphique Pie HTML style Chart.js\n";
}

echo "\n";

// Test 2: Graphique des bénéficiaires ayant consommé (Bar) - Style Chart.js
echo "2. Test graphique des bénéficiaires ayant consommé (Bar) - Style Chart.js:\n";
$data = $chartService->prepareDataForSVG(
    $testData['beneficiaires_ayant_consomme'],
    'libfiliation',
    'libprod',
    'nombre_beneficiaires'
);

$barChart = $chartService->generateSimpleHTMLChart(
    $data,
    'bar',
    'Bénéficiaires ayant consommé'
);

if ($barChart) {
    echo "✓ Graphique Bar HTML style Chart.js généré avec succès\n";
    echo "Taille HTML: " . strlen($barChart) . " caractères\n";

    // Sauvegarder pour test
    file_put_contents('test_bar_chartjs_like.html', $barChart);
    echo "Fichier sauvegardé: test_bar_chartjs_like.html\n";
} else {
    echo "✗ Erreur lors de la génération du graphique Bar HTML style Chart.js\n";
}

echo "\n";

// Test 3: Graphique des consommations (Bar) - Style Chart.js
echo "3. Test graphique des consommations (Bar) - Style Chart.js:\n";
$data = $chartService->prepareDataForSVG(
    $testData['consommations_par_famille_produit'],
    'libfiliation',
    'libprod',
    'montant_total'
);

$consommationChart = $chartService->generateSimpleHTMLChart(
    $data,
    'bar',
    'Consommations par famille et produit'
);

if ($consommationChart) {
    echo "✓ Graphique des consommations HTML style Chart.js généré avec succès\n";
    echo "Taille HTML: " . strlen($consommationChart) . " caractères\n";

    // Sauvegarder pour test
    file_put_contents('test_consommation_chartjs_like.html', $consommationChart);
    echo "Fichier sauvegardé: test_consommation_chartjs_like.html\n";
} else {
    echo "✗ Erreur lors de la génération du graphique des consommations HTML style Chart.js\n";
}

echo "\n";

// Test 4: Génération complète
echo "4. Test de génération complète style Chart.js:\n";
$chartImages = $chartService->generateChartImages($testData);

if (!empty($chartImages)) {
    echo "✓ Génération complète style Chart.js réussie\n";
    echo "Nombre de graphiques générés: " . count($chartImages) . "\n";
    foreach ($chartImages as $key => $chart) {
        echo "  - $key: " . ($chart ? "✓" : "✗") . "\n";
    }
} else {
    echo "✗ Erreur lors de la génération complète style Chart.js\n";
}

echo "\n=== Test terminé ===\n";

// Créer un fichier HTML de test pour visualiser les graphiques style Chart.js
$html = '<!DOCTYPE html>
<html>
<head>
    <title>Test Graphiques HTML Style Chart.js</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .chart-container {
            margin: 20px 0;
            border: 1px solid #ccc;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .comparison {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        .chart-section {
            flex: 1;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .chart-section h3 {
            color: #2c3e50;
            margin-top: 0;
        }
    </style>
</head>
<body>
    <h1>Test des Graphiques HTML Style Chart.js</h1>
    <p>Ces graphiques HTML sont conçus pour ressembler aux graphiques Chart.js de l\'aperçu et être compatibles avec DomPDF.</p>

    <div class="chart-container">
        <h2>1. Graphique des bénéficiaires (Pie) - Style Chart.js</h2>
        <div class="comparison">
            <div class="chart-section">
                <h3>Graphique HTML (PDF)</h3>
                ' . ($pieChart ?: 'Erreur de génération') . '
            </div>
            <div class="chart-section">
                <h3>Équivalent Chart.js (Aperçu)</h3>
                <p>Graphique en secteurs avec couleurs HSL et pourcentages</p>
                <ul>
                    <li>Couleurs: hsl(0, 70%, 60%), hsl(37, 70%, 60%), etc.</li>
                    <li>Style: Secteurs circulaires avec ombres</li>
                    <li>Données: Tableau avec pourcentages</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <h2>2. Graphique des bénéficiaires ayant consommé (Bar) - Style Chart.js</h2>
        <div class="comparison">
            <div class="chart-section">
                <h3>Graphique HTML (PDF)</h3>
                ' . ($barChart ?: 'Erreur de génération') . '
            </div>
            <div class="chart-section">
                <h3>Équivalent Chart.js (Aperçu)</h3>
                <p>Graphique en barres avec couleur rgba(231, 76, 60, 0.8)</p>
                <ul>
                    <li>Couleur: Rouge avec transparence</li>
                    <li>Style: Barres avec ombres et arrondis</li>
                    <li>Axes: Graduations Y et labels X rotés</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <h2>3. Graphique des consommations (Bar) - Style Chart.js</h2>
        <div class="comparison">
            <div class="chart-section">
                <h3>Graphique HTML (PDF)</h3>
                ' . ($consommationChart ?: 'Erreur de génération') . '
            </div>
            <div class="chart-section">
                <h3>Équivalent Chart.js (Aperçu)</h3>
                <p>Graphique en barres avec couleur rgba(54, 162, 235, 0.6)</p>
                <ul>
                    <li>Couleur: Bleu avec transparence</li>
                    <li>Style: Barres avec ombres et arrondis</li>
                    <li>Données: Montants en FCFA</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <h2>Comparaison avec l\'Aperçu</h2>
        <p><strong>Avantages des graphiques HTML :</strong></p>
        <ul>
            <li>✅ <strong>Identiques visuellement</strong> aux graphiques Chart.js</li>
            <li>✅ <strong>100% compatibles DomPDF</strong> (pas de JavaScript)</li>
            <li>✅ <strong>Couleurs identiques</strong> (HSL et RGBA)</li>
            <li>✅ <strong>Style identique</strong> (ombres, arrondis, axes)</li>
            <li>✅ <strong>Données structurées</strong> avec tableaux</li>
        </ul>

        <p><strong>Différences techniques :</strong></p>
        <ul>
            <li>🔄 <strong>HTML/CSS</strong> au lieu de Canvas</li>
            <li>🔄 <strong>Statique</strong> au lieu d\'interactif</li>
            <li>🔄 <strong>Optimisé PDF</strong> au lieu de navigateur</li>
        </ul>
    </div>
</body>
</html>';

file_put_contents('test_graphiques_chartjs_like.html', $html);
echo "Fichier HTML de test créé: test_graphiques_chartjs_like.html\n";
