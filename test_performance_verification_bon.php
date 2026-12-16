<?php
/**
 * Script de test de performance pour la fonction verification_bon_pharmacie
 * Compare l'ancienne version avec la version optimisée
 */

// Charger l'autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Charger l'application Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Configuration des limites
set_time_limit(300);
ini_set('max_execution_time', 300);
ini_set('memory_limit', '512M');
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);

echo "=== Test de performance verification_bon_pharmacie ===\n";

// Numéros de bon de test
$test_bons = [
    '1234567',
    '2345678',
    '3456789',
    '4567890',
    '5678901'
];

// Simuler une session utilisateur
session(['userdata' => [
    'user_codpresta' => 'TEST001',
    'nompresta' => 'Pharmacie Test'
]]);

// Instancier le contrôleur
$controller = new \App\Http\Controllers\pharmacie();

// Test de l'ancienne version
echo "\n--- Test de l'ancienne version ---\n";
$total_time_old = 0;
$success_count_old = 0;

foreach ($test_bons as $bon) {
    $request = new \Illuminate\Http\Request();
    $request->merge([
        'numbon' => $bon,
        'rattrapageDeBon' => 'non'
    ]);

    $start_time = microtime(true);

    try {
        $response = $controller->verifier_bon($request);
        $end_time = microtime(true);
        $execution_time = ($end_time - $start_time) * 1000; // en millisecondes

        $total_time_old += $execution_time;
        $success_count_old++;

        echo "Bon $bon: " . number_format($execution_time, 2) . " ms\n";
    } catch (\Exception $e) {
        echo "Bon $bon: Erreur - " . $e->getMessage() . "\n";
    }
}

echo "Temps total ancienne version: " . number_format($total_time_old, 2) . " ms\n";
echo "Moyenne par requête: " . number_format($total_time_old / $success_count_old, 2) . " ms\n";

// Test de la nouvelle version optimisée
echo "\n--- Test de la version optimisée ---\n";
$total_time_new = 0;
$success_count_new = 0;

foreach ($test_bons as $bon) {
    $request = new \Illuminate\Http\Request();
    $request->merge([
        'numbon' => $bon,
        'rattrapageDeBon' => 'non'
    ]);

    $start_time = microtime(true);

    try {
        $response = $controller->verifier_bon_optimise($request);
        $end_time = microtime(true);
        $execution_time = ($end_time - $start_time) * 1000; // en millisecondes

        $total_time_new += $execution_time;
        $success_count_new++;

        echo "Bon $bon: " . number_format($execution_time, 2) . " ms\n";
    } catch (\Exception $e) {
        echo "Bon $bon: Erreur - " . $e->getMessage() . "\n";
    }
}

echo "Temps total version optimisée: " . number_format($total_time_new, 2) . " ms\n";
echo "Moyenne par requête: " . number_format($total_time_new / $success_count_new, 2) . " ms\n";

// Calcul de l'amélioration
if ($total_time_old > 0 && $total_time_new > 0) {
    $improvement = (($total_time_old - $total_time_new) / $total_time_old) * 100;
    echo "\n--- Résultats ---\n";
    echo "Amélioration de performance: " . number_format($improvement, 2) . "%\n";
    echo "Gain de temps: " . number_format($total_time_old - $total_time_new, 2) . " ms\n";
}

echo "\n=== Fin du test ===\n";
