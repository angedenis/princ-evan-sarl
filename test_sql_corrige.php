<?php
/**
 * Test de la requête SQL corrigée
 * Vérifie que la méthode get_consommations_par_produit_par_societe fonctionne
 */

require_once 'vendor/autoload.php';

use App\Models\All_model;

echo "=== TEST DE LA REQUÊTE SQL CORRIGÉE ===\n\n";

try {
    $all_model = new All_model();

    echo "1. Test de la méthode get_consommations_par_produit_par_societe()\n";
    echo "----------------------------------------------------------------\n";

    // Test sans paramètres (toutes les sociétés)
    echo "Test sans filtres (toutes les sociétés) :\n";
    $consommations_toutes = $all_model->get_consommations_par_produit_par_societe();

    if (count($consommations_toutes) > 0) {
        echo "✅ Succès - Données récupérées\n";
        echo "Nombre de résultats : " . count($consommations_toutes) . "\n\n";

        // Afficher les 3 premiers résultats
        echo "Aperçu des données :\n";
        for ($i = 0; $i < min(3, count($consommations_toutes)); $i++) {
            $c = $consommations_toutes[$i];
            echo "- Produit: {$c->libprod}\n";
            echo "  Consommations: {$c->nombre_consommations}\n";
            echo "  Bénéficiaires: {$c->nombre_beneficiaires}\n";
            echo "  Montant: " . number_format($c->montant_total, 0, ',', '.') . " F.CFA\n\n";
        }
    } else {
        echo "⚠️ Aucune donnée trouvée\n";
    }

    echo "\n2. Test avec filtres (société et dates)\n";
    echo "----------------------------------------\n";

    // Test avec une société spécifique (remplacer par un numcli valide)
    $societe_test = "001"; // À adapter selon vos données
    $date_debut = "2024-01-01";
    $date_fin = "2024-12-31";

    echo "Test avec société: {$societe_test}, période: {$date_debut} à {$date_fin}\n";

    $consommations_filtrees = $all_model->get_consommations_par_produit_par_societe($societe_test, $date_debut, $date_fin);

    if (count($consommations_filtrees) > 0) {
        echo "✅ Succès - Données filtrées récupérées\n";
        echo "Nombre de résultats : " . count($consommations_filtrees) . "\n\n";

        // Afficher les 3 premiers résultats
        echo "Aperçu des données filtrées :\n";
        for ($i = 0; $i < min(3, count($consommations_filtrees)); $i++) {
            $c = $consommations_filtrees[$i];
            echo "- Produit: {$c->libprod}\n";
            echo "  Consommations: {$c->nombre_consommations}\n";
            echo "  Bénéficiaires: {$c->nombre_beneficiaires}\n";
            echo "  Montant: " . number_format($c->montant_total, 0, ',', '.') . " F.CFA\n\n";
        }
    } else {
        echo "⚠️ Aucune donnée trouvée pour cette société et cette période\n";
        echo "Note: Vérifiez que le numcli '{$societe_test}' existe dans votre base de données\n";
    }

    echo "\n3. Test de la méthode get_nombre_beneficiaires_par_filiation_par_produit()\n";
    echo "----------------------------------------------------------------------\n";

    $beneficiaires = $all_model->get_nombre_beneficiaires_par_filiation_par_produit();

    if (count($beneficiaires) > 0) {
        echo "✅ Succès - Données des bénéficiaires récupérées\n";
        echo "Nombre de résultats : " . count($beneficiaires) . "\n\n";

        // Afficher les 3 premiers résultats
        echo "Aperçu des bénéficiaires par filiation :\n";
        for ($i = 0; $i < min(3, count($beneficiaires)); $i++) {
            $b = $beneficiaires[$i];
            echo "- Filiation: {$b->libfiliation}\n";
            echo "  Produit: {$b->libprod}\n";
            echo "  Nombre: {$b->nombre_beneficiaires}\n\n";
        }
    } else {
        echo "⚠️ Aucune donnée de bénéficiaires trouvée\n";
    }

    echo "\n=== TEST TERMINÉ ===\n";
    echo "✅ Si toutes les méthodes fonctionnent, l'endpoint POST devrait maintenant fonctionner correctement !\n";

} catch (Exception $e) {
    echo "❌ Erreur lors du test : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";

    // Afficher la trace complète pour le débogage
    echo "\nTrace complète :\n";
    echo $e->getTraceAsString() . "\n";
}
?>
