<?php
/**
 * Test des nouvelles fonctionnalités de statistiques
 * - Nombre de bénéficiaires par filiation et par produit
 * - Consommations par produit selon la société choisie
 */

require_once 'vendor/autoload.php';

use App\Models\All_model;

echo "=== TEST DES NOUVELLES FONCTIONNALITÉS DE STATISTIQUES ===\n\n";

try {
    $all_model = new All_model();

    echo "1. Test de la méthode get_nombre_beneficiaires_par_filiation_par_produit()\n";
    echo "------------------------------------------------------------\n";
    $resultats = $all_model->get_nombre_beneficiaires_par_filiation_par_produit();

    if (count($resultats) > 0) {
        echo "✓ Données récupérées avec succès\n";
        echo "Nombre de résultats : " . count($resultats) . "\n\n";

        // Afficher les 5 premiers résultats
        echo "Aperçu des données :\n";
        for ($i = 0; $i < min(5, count($resultats)); $i++) {
            $r = $resultats[$i];
            echo "- Filiation: {$r->libfiliation}, Produit: {$r->libprod}, Bénéficiaires: {$r->nombre_beneficiaires}\n";
        }
    } else {
        echo "⚠ Aucune donnée trouvée\n";
    }

    echo "\n2. Test de la méthode get_consommations_par_produit_par_societe()\n";
    echo "----------------------------------------------------------------\n";

    // Test avec une société spécifique (remplacer par un numcli valide)
    $societe_test = "001"; // À adapter selon vos données
    $date_debut = "2024-01-01";
    $date_fin = "2024-12-31";

    echo "Test avec société: {$societe_test}, période: {$date_debut} à {$date_fin}\n";

    $consommations = $all_model->get_consommations_par_produit_par_societe($societe_test, $date_debut, $date_fin);

    if (count($consommations) > 0) {
        echo "✓ Données de consommations récupérées avec succès\n";
        echo "Nombre de résultats : " . count($consommations) . "\n\n";

        // Afficher les 5 premiers résultats
        echo "Aperçu des consommations :\n";
        for ($i = 0; $i < min(5, count($consommations)); $i++) {
            $c = $consommations[$i];
            echo "- Produit: {$c->libprod}, Consommations: {$c->nombre_consommations}, Bénéficiaires: {$c->nombre_beneficiaires}, Montant: {$c->montant_total} F.CFA\n";
        }
    } else {
        echo "⚠ Aucune donnée de consommation trouvée pour cette société\n";
        echo "Note: Vérifiez que le numcli '{$societe_test}' existe dans votre base de données\n";
    }

    echo "\n3. Test sans paramètres (toutes les sociétés)\n";
    echo "--------------------------------------------\n";

    $consommations_toutes = $all_model->get_consommations_par_produit_par_societe();

    if (count($consommations_toutes) > 0) {
        echo "✓ Données globales récupérées avec succès\n";
        echo "Nombre de résultats : " . count($consommations_toutes) . "\n\n";

        // Afficher les 5 premiers résultats
        echo "Aperçu des consommations globales :\n";
        for ($i = 0; $i < min(5, count($consommations_toutes)); $i++) {
            $c = $consommations_toutes[$i];
            echo "- Produit: {$c->libprod}, Consommations: {$c->nombre_consommations}, Bénéficiaires: {$c->nombre_beneficiaires}, Montant: {$c->montant_total} F.CFA\n";
        }
    } else {
        echo "⚠ Aucune donnée de consommation trouvée\n";
    }

    echo "\n=== TEST TERMINÉ ===\n";

} catch (Exception $e) {
    echo "❌ Erreur lors du test : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
}
?>
