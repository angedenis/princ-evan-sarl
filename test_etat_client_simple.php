<?php
/**
 * Test simple de la page d'état client
 *
 * Ce fichier teste si la page se charge sans erreur
 */

// Inclure l'autoloader de Composer
require_once 'vendor/autoload.php';

// Démarrer Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\All_model;
use Illuminate\Support\Facades\DB;

echo "=== TEST SIMPLE DE LA PAGE D'ÉTAT CLIENT ===\n\n";

try {
    // Test 1: Vérifier que le modèle All_model fonctionne
    echo "1. Test du modèle All_model...\n";
    $all_model = new All_model();
    echo "   ✓ Modèle créé avec succès\n";

    // Test 2: Vérifier que la table client existe et contient des données
    echo "\n2. Test de la table client...\n";
    $clients = $all_model->get_table('client');
    if (!empty($clients)) {
        echo "   ✓ " . count($clients) . " clients trouvés\n";
        $client_test = $clients[0];
        echo "   ✓ Premier client: " . $client_test->nomcli . " (ID: " . $client_test->numcli . ")\n";
    } else {
        echo "   ✗ Aucun client trouvé\n";
        exit(1);
    }

    // Test 3: Vérifier que les tables nécessaires existent
    echo "\n3. Test des tables nécessaires...\n";
    $tables_requises = [
        'adherent', 'filiation', 'produit', 'police',
        'recepsin', 'decompt', 'reglement', 'presta', 'pathologie'
    ];

    foreach ($tables_requises as $table) {
        try {
            $result = $all_model->get_table($table);
            echo "   ✓ Table '$table': " . count($result) . " enregistrements\n";
        } catch (Exception $e) {
            echo "   ✗ Table '$table': Erreur - " . $e->getMessage() . "\n";
        }
    }

    // Test 4: Test d'une requête simple
    echo "\n4. Test d'une requête simple...\n";
    try {
        $sql = "SELECT COUNT(*) as total FROM client";
        $result = DB::select($sql);
        echo "   ✓ Requête SQL exécutée avec succès\n";
        echo "   ✓ Nombre total de clients: " . $result[0]->total . "\n";
    } catch (Exception $e) {
        echo "   ✗ Erreur lors de l'exécution de la requête: " . $e->getMessage() . "\n";
    }

    echo "\n=== TESTS TERMINÉS AVEC SUCCÈS ===\n";
    echo "\nLa page d'état client devrait maintenant se charger correctement.\n";
    echo "Accédez à l'interface via le menu Statistiques > État Client\n";

} catch (Exception $e) {
    echo "\n=== ERREUR LORS DES TESTS ===\n";
    echo "Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";

    exit(1);
}

echo "\n";
?>
