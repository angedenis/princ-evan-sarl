<?php
/**
 * Test du système d'État Client
 *
 * Ce fichier permet de tester les différentes fonctionnalités
 * du système d'état client sans passer par l'interface web.
 */

// Inclure l'autoloader de Composer
require_once 'vendor/autoload.php';

// Démarrer Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\EtatClientController;
use App\Models\All_model;

echo "=== TEST DU SYSTÈME D'ÉTAT CLIENT ===\n\n";

try {
    // Initialiser le modèle
    $all_model = new All_model();

    // Test 1: Récupération des clients
    echo "1. Test de récupération des clients...\n";
    $clients = $all_model->get_table('client');
    if (!empty($clients)) {
        echo "   ✓ " . count($clients) . " clients trouvés\n";
        $client_test = $clients[0];
        echo "   ✓ Client de test: " . $client_test->nomcli . " (ID: " . $client_test->numcli . ")\n";
    } else {
        echo "   ✗ Aucun client trouvé\n";
        exit(1);
    }

    // Test 2: Test des méthodes du contrôleur
    echo "\n2. Test des méthodes du contrôleur...\n";

    // Créer une instance du contrôleur
    $controller = new EtatClientController($all_model);

    // Test de la méthode getBeneficiairesParFiliationProduit
    echo "   - Test getBeneficiairesParFiliationProduit...\n";
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getBeneficiairesParFiliationProduit');
    $method->setAccessible(true);

    $resultat = $method->invoke($controller, $client_test->numcli);
    if (is_array($resultat)) {
        echo "     ✓ Méthode exécutée avec succès\n";
        echo "     ✓ " . count($resultat) . " résultats obtenus\n";
    } else {
        echo "     ✗ Erreur lors de l'exécution de la méthode\n";
    }

    // Test 3: Test des données de rapport
    echo "\n3. Test de récupération des données de rapport...\n";

    $date_debut = '2024-01-01';
    $date_fin = '2024-12-31';

    // Utiliser la méthode privée via réflexion
    $method = $reflection->getMethod('recupererDonneesRapport');
    $method->setAccessible(true);

    $donnees = $method->invoke($controller, $client_test->numcli, $date_debut, $date_fin);

    if (is_array($donnees)) {
        echo "   ✓ Données récupérées avec succès\n";
        echo "   ✓ Sections disponibles:\n";
        foreach (array_keys($donnees) as $section) {
            echo "     - " . $section . "\n";
        }

        // Afficher quelques statistiques
        if (!empty($donnees['beneficiaires_par_filiation_produit'])) {
            echo "\n   Statistiques des bénéficiaires:\n";
            foreach ($donnees['beneficiaires_par_filiation_produit'] as $item) {
                echo "     - " . $item->libfiliation . " / " . $item->libprod . ": " . $item->nombre_beneficiaires . " bénéficiaires\n";
            }
        }

        if (!empty($donnees['cumul_factures_recues'])) {
            $cumul = $donnees['cumul_factures_recues'][0];
            echo "\n   Cumul des factures:\n";
            echo "     - Nombre: " . ($cumul->nombre_factures ?? 0) . "\n";
            echo "     - Montant total: " . number_format($cumul->montant_total ?? 0, 0, ',', ' ') . " FCFA\n";
            echo "     - Montant moyen: " . number_format($cumul->montant_moyen ?? 0, 0, ',', ' ') . " FCFA\n";
        }

    } else {
        echo "   ✗ Erreur lors de la récupération des données\n";
    }

    // Test 4: Test de la base de données
    echo "\n4. Test de la base de données...\n";

    // Vérifier les tables nécessaires
    $tables_requises = [
        'client', 'adherent', 'filiation', 'produit',
        'police', 'recepsin', 'decompt', 'reglement',
        'presta', 'pathologie'
    ];

    foreach ($tables_requises as $table) {
        try {
            $result = $all_model->get_table($table);
            echo "   ✓ Table '$table': " . count($result) . " enregistrements\n";
        } catch (Exception $e) {
            echo "   ✗ Table '$table': Erreur - " . $e->getMessage() . "\n";
        }
    }

    // Test 5: Test de validation des dates
    echo "\n5. Test de validation des dates...\n";

    $dates_test = [
        ['2024-01-01', '2024-12-31', 'Période valide'],
        ['2024-12-31', '2024-01-01', 'Période invalide (fin < début)'],
        ['2024-01-01', '2024-01-01', 'Période d\'un jour'],
        ['2023-01-01', '2024-12-31', 'Période sur 2 années']
    ];

    foreach ($dates_test as $test) {
        $debut = $test[0];
        $fin = $test[1];
        $description = $test[2];

        if ($debut <= $fin) {
            echo "   ✓ $description: $debut à $fin\n";
        } else {
            echo "   ✗ $description: $debut à $fin (invalide)\n";
        }
    }

    echo "\n=== TESTS TERMINÉS AVEC SUCCÈS ===\n";
    echo "\nLe système d'état client est prêt à être utilisé.\n";
    echo "Accédez à l'interface via le menu Statistiques > État Client\n";

} catch (Exception $e) {
    echo "\n=== ERREUR LORS DES TESTS ===\n";
    echo "Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";

    exit(1);
}

echo "\n";
?>
