<?php
// Script de débogage pour identifier le problème de validation
echo "=== DÉBOGAGE LIVRAISON BONS ===\n";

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

// Inclure le modèle pour tester
require_once 'app/Models/All_model.php';
$all_model = new All_model();

echo "\nModèle chargé avec succès\n";

// Tester la récupération des détails de commande
$details_commande = $all_model->get_table_where('detail_commande_bon', 'codecmde', 'TEST001');
echo "\nDétails commande pour TEST001:\n";
print_r($details_commande);

// Tester la récupération des types de bons
$infos_typebon = $all_model->get_table_where('typebon', 'codtypbon', 'FICHE D\'ADHESION');
echo "\nInfos type bon FICHE D'ADHESION:\n";
print_r($infos_typebon);

echo "\n=== FIN DÉBOGAGE ===\n";
?>
