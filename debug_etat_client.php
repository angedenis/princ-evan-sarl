<?php
/**
 * Debug de la page d'état client
 *
 * Ce fichier teste étape par étape pour identifier le problème
 */

// Inclure l'autoloader de Composer
require_once 'vendor/autoload.php';

// Démarrer Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\All_model;
use Illuminate\Support\Facades\DB;

echo "=== DEBUG DE LA PAGE D'ÉTAT CLIENT ===\n\n";

try {
    echo "1. Test de connexion à la base de données...\n";

    // Test de connexion simple
    try {
        $result = DB::select('SELECT 1 as test');
        echo "   ✓ Connexion à la base de données réussie\n";
    } catch (Exception $e) {
        echo "   ✗ Erreur de connexion: " . $e->getMessage() . "\n";
        exit(1);
    }

    echo "\n2. Test du modèle All_model...\n";

    try {
        $all_model = new All_model();
        echo "   ✓ Modèle All_model créé avec succès\n";
    } catch (Exception $e) {
        echo "   ✗ Erreur lors de la création du modèle: " . $e->getMessage() . "\n";
        exit(1);
    }

    echo "\n3. Test de la table client...\n";

    try {
        $clients = $all_model->get_table('client');
        if (!empty($clients)) {
            echo "   ✓ " . count($clients) . " clients trouvés\n";
            $client_test = $clients[0];
            echo "   ✓ Premier client: " . $client_test->nomcli . " (ID: " . $client_test->numcli . ")\n";
        } else {
            echo "   ✗ Aucun client trouvé dans la table\n";
            exit(1);
        }
    } catch (Exception $e) {
        echo "   ✗ Erreur lors de la récupération des clients: " . $e->getMessage() . "\n";
        exit(1);
    }

    echo "\n4. Test de la méthode get_table...\n";

    try {
        $test_table = $all_model->get_table('client');
        echo "   ✓ Méthode get_table fonctionne\n";
    } catch (Exception $e) {
        echo "   ✗ Erreur avec get_table: " . $e->getMessage() . "\n";
        exit(1);
    }

    echo "\n5. Test de la méthode get_fullrow...\n";

    try {
        $test_client = $all_model->get_fullrow('client', 'numcli', $client_test->numcli);
        if ($test_client) {
            echo "   ✓ Méthode get_fullrow fonctionne\n";
            echo "   ✓ Client récupéré: " . $test_client->nomcli . "\n";
        } else {
            echo "   ✗ get_fullrow retourne null\n";
        }
    } catch (Exception $e) {
        echo "   ✗ Erreur avec get_fullrow: " . $e->getMessage() . "\n";
        exit(1);
    }

    echo "\n6. Test des tables nécessaires...\n";

    $tables_requises = [
        'adherent', 'filiation', 'produit', 'police',
        'recepsin', 'decompt', 'reglement', 'presta', 'pathologie'
    ];

    foreach ($tables_requises as $table) {
        try {
            $result = $all_model->get_table($table);
            echo "   ✓ Table '$table': " . count($result) . " enregistrements\n";
        } catch (Exception $e) {
            echo "   ✗ Table '$table': " . $e->getMessage() . "\n";
        }
    }

    echo "\n7. Test de la vue...\n";

    try {
        // Simuler les données de la page
        $page_data = [
            'bandeau' => 'Test Rapport d\'État Client',
            'clients' => $clients
        ];

        echo "   ✓ Données de page préparées\n";

        // Test si la vue peut être rendue
        $view = view('ajax.etat_client.form_simple', $page_data);
        $html = $view->render();

        if (!empty($html)) {
            echo "   ✓ Vue rendue avec succès (" . strlen($html) . " caractères)\n";
        } else {
            echo "   ✗ Vue rendue mais contenu vide\n";
        }

    } catch (Exception $e) {
        echo "   ✗ Erreur lors du rendu de la vue: " . $e->getMessage() . "\n";
        echo "   Fichier: " . $e->getFile() . "\n";
        echo "   Ligne: " . $e->getLine() . "\n";
        exit(1);
    }

    echo "\n8. Test de la fonction appelle_page...\n";

    // Vérifier si la fonction existe dans le système
    if (function_exists('appelle_page')) {
        echo "   ✓ Fonction appelle_page existe\n";
    } else {
        echo "   ⚠ Fonction appelle_page n'existe pas (peut être normale)\n";
    }

    echo "\n=== DEBUG TERMINÉ AVEC SUCCÈS ===\n";
    echo "\nTous les composants semblent fonctionner correctement.\n";
    echo "Le problème pourrait venir de :\n";
    echo "- Cache Laravel\n";
    echo "- Permissions de fichiers\n";
    echo "- Configuration du serveur web\n";
    echo "- JavaScript dans le navigateur\n";

} catch (Exception $e) {
    echo "\n=== ERREUR LORS DU DEBUG ===\n";
    echo "Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";

    exit(1);
}

echo "\n";
?>
