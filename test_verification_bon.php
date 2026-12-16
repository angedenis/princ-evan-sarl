<?php
/**
 * Script de test pour la fonction verification_bon_pharmacie
 * Usage: php test_verification_bon.php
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

echo "=== Test de la fonction verification_bon_pharmacie ===\n";

try {
    // Créer une requête de test
    $request = new \Illuminate\Http\Request();
    $request->merge([
        'numbon' => '1234567', // Numéro de bon de test
        'rattrapageDeBon' => 'non'
    ]);

    // Simuler une session utilisateur
    session(['userdata' => [
        'user_codpresta' => 'TEST001',
        'nompresta' => 'Pharmacie Test'
    ]]);

    // Instancier le contrôleur
    $controller = new \App\Http\Controllers\pharmacie();

    echo "Test en cours...\n";

    // Appeler la méthode
    $response = $controller->verifier_bon($request);

    echo "Réponse reçue avec succès!\n";
    echo "Type de réponse: " . get_class($response) . "\n";

    if ($response instanceof \Illuminate\Http\JsonResponse) {
        $data = $response->getData();
        echo "Statut: " . ($data->status ?? 'N/A') . "\n";
        echo "Message: " . ($data->message ?? 'N/A') . "\n";
    }

} catch (\Exception $e) {
    echo "Erreur détectée: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}

echo "=== Fin du test ===\n";
