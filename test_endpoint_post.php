<?php
/**
 * Test de l'endpoint POST /recherche_stats
 * Teste les différentes fonctionnalités avec les nouveaux paramètres
 */

// Configuration
$base_url = 'http://127.0.0.1:2900';
$endpoint = '/recherche_stats';

// Fonction pour tester l'endpoint
function testEndpoint($url, $data, $description) {
    echo "\n=== TEST: {$description} ===\n";
    echo "URL: {$url}\n";
    echo "Données: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";

    // Initialiser cURL
    $ch = curl_init();

    // Configuration cURL
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded',
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
    ]);

    // Exécuter la requête
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    // Fermer cURL
    curl_close($ch);

    // Afficher les résultats
    echo "Code HTTP: {$http_code}\n";

    if ($error) {
        echo "❌ Erreur cURL: {$error}\n";
        return false;
    }

    if ($http_code === 200) {
        echo "✅ Succès - Réponse reçue\n";

        // Vérifier si la réponse contient les nouvelles tables
        if (strpos($response, 'NOMBRE DE BÉNÉFICIAIRES PAR FILIATION') !== false) {
            echo "✅ Table des bénéficiaires par filiation détectée\n";
        } else {
            echo "⚠️ Table des bénéficiaires par filiation non trouvée\n";
        }

        if (strpos($response, 'CONSOMMATIONS PAR PRODUIT SELON LA SOCIÉTÉ') !== false) {
            echo "✅ Table des consommations par produit détectée\n";
        } else {
            echo "⚠️ Table des consommations par produit non trouvée\n";
        }

        // Vérifier également la présence des données dans la réponse
        if (strpos($response, 'nombre_beneficiaires') !== false || strpos($response, 'nombre_consommations') !== false) {
            echo "✅ Données des nouvelles statistiques détectées dans la réponse\n";
        } else {
            echo "⚠️ Données des nouvelles statistiques non trouvées dans la réponse\n";
        }

        // Afficher un extrait de la réponse
        $extrait = substr($response, 0, 500);
        echo "Extrait de la réponse:\n{$extrait}...\n";

        return true;
    } else {
        echo "❌ Échec - Code HTTP: {$http_code}\n";
        echo "Réponse: {$response}\n";
        return false;
    }
}

echo "=== TEST DE L'ENDPOINT POST /recherche_stats ===\n";
echo "Base URL: {$base_url}\n";
echo "Endpoint: {$endpoint}\n\n";

// Test 1: Statistiques des bénéficiaires par filiation et consommations par produit
echo "Test 1: Statistiques des bénéficiaires et consommations par produit\n";
$data1 = [
    'param' => 'stats_beneficiaires',
    'annee_stats' => '2024',
    'client_stats' => '001' // Remplacer par un numcli valide
];

$result1 = testEndpoint($base_url . $endpoint, $data1, "Statistiques des bénéficiaires et consommations");

// Test 2: Consommations par client
echo "\nTest 2: Consommations par client\n";
$data2 = [
    'param' => 'client',
    'annee_client' => '2024',
    'client' => '001' // Remplacer par un numcli valide
];

$result2 = testEndpoint($base_url . $endpoint, $data2, "Consommations par client");

// Test 3: Consommations par assure
echo "\nTest 3: Consommations par assure\n";
$data3 = [
    'param' => 'assure',
    'annee_assure' => '2024',
    'matricule' => 'TEST001' // Remplacer par un matricule valide
];

$result3 = testEndpoint($base_url . $endpoint, $data3, "Consommations par assure");

// Test 4: Consommations par famille
echo "\nTest 4: Consommations par famille\n";
$data4 = [
    'param' => 'famille',
    'annee_famille' => '2024',
    'matricule_famille' => 'TEST001' // Remplacer par un matricule valide
];

$result4 = testEndpoint($base_url . $endpoint, $data4, "Consommations par famille");

// Résumé des tests
echo "\n=== RÉSUMÉ DES TESTS ===\n";
echo "Test 1 (stats_beneficiaires): " . ($result1 ? "✅ SUCCÈS" : "❌ ÉCHEC") . "\n";
echo "Test 2 (client): " . ($result2 ? "✅ SUCCÈS" : "❌ ÉCHEC") . "\n";
echo "Test 3 (assure): " . ($result3 ? "✅ SUCCÈS" : "❌ ÉCHEC") . "\n";
echo "Test 4 (famille): " . ($result4 ? "✅ SUCCÈS" : "❌ ÉCHEC") . "\n";

echo "\n=== NOTES IMPORTANTES ===\n";
echo "1. Assurez-vous que votre serveur Laravel fonctionne sur {$base_url}\n";
echo "2. Vérifiez que les numcli et matricules utilisés existent dans votre base de données\n";
echo "3. Les tests vérifient la présence des nouvelles tables dans la réponse HTML\n";
echo "4. En cas d'erreur, vérifiez les logs Laravel et la configuration de la base de données\n";

echo "\n=== FIN DES TESTS ===\n";
?>
