<?php
// Script de test simple pour identifier le problème de validation
echo "=== TEST LIVRAISON SIMPLE ===\n";

// Simuler une requête de test
$_POST = [
    'commandebon' => 'TEST001',
    'date_livraison' => date('Y-m-d'),
    'codeTypeBonEtQte' => [
        'FICHE D\'ADHESION|100|0|0'  // Quantité 100, reste à livrer probablement < 100
    ],
    'choix' => 'save'
];

echo "Données POST simulées:\n";
print_r($_POST);

// Inclure le contrôleur pour tester
require_once 'app/Http/Controllers/GestionStocksBonsController.php';

echo "\nContrôleur chargé avec succès\n";

// Tester la méthode save_livraison_bons
try {
    // Créer une instance du contrôleur
    $controller = new GestionStocksBonsController();

    // Créer une requête simulée
    $request = new \Illuminate\Http\Request();
    $request->merge($_POST);

    echo "\nAppel de la méthode save_livraison_bons...\n";

    // Appeler la méthode
    $response = $controller->save_livraison_bons($request);

    echo "Réponse reçue:\n";
    var_dump($response);

} catch (Exception $e) {
    echo "Erreur lors de l'appel:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n=== FIN TEST ===\n";
?>
