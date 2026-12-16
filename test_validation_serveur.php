<?php
// Script de test pour identifier la validation bloquante côté serveur
echo "=== TEST VALIDATION SERVEUR ===\n";

// Simuler les données de test
$testData = [
    'commandebon' => 'TEST001',
    'date_livraison' => date('Y-m-d'),
    'codeTypeBonEtQte' => [
        'FICHE D\'ADHESION|100|0|0'  // Quantité 100, reste à livrer probablement < 100
    ],
    'choix' => 'save'
];

echo "Données de test:\n";
print_r($testData);

// Inclure le contrôleur pour tester
require_once 'app/Http/Controllers/GestionStocksBonsController.php';

echo "\n=== FIN TEST ===\n";
?>
