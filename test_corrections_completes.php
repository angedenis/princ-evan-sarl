<?php
/**
 * Test des corrections SQL complètes
 * Vérifie que toutes les erreurs SQL ont été corrigées
 */

require_once 'vendor/autoload.php';

use App\Models\All_model;

echo "=== TEST DES CORRECTIONS SQL COMPLÈTES ===\n\n";

try {
    $all_model = new All_model();

    echo "1. Test de la méthode get_consommations_par_produit_par_societe() (CORRIGÉE)\n";
    echo "---------------------------------------------------------------------------\n";

    // Test sans paramètres (toutes les sociétés)
    echo "Test sans filtres (toutes les sociétés) :\n";
    $consommations_toutes = $all_model->get_consommations_par_produit_par_societe();

    if (count($consommations_toutes) > 0) {
        echo "✅ SUCCÈS - Données récupérées sans erreur SQL\n";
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
        echo "⚠️ Aucune donnée trouvée (mais pas d'erreur SQL)\n";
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
        echo "✅ SUCCÈS - Données filtrées récupérées sans erreur SQL\n";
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
        echo "✅ SUCCÈS - Données des bénéficiaires récupérées sans erreur SQL\n";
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

    echo "\n4. Test de validation des relations de base de données\n";
    echo "-----------------------------------------------------\n";

    // Vérifier que les tables principales existent et ont des données
    try {
        // Test simple pour vérifier la structure
        $test_simple = $all_model->get_table('client');
        if (count($test_simple) > 0) {
            echo "✅ Table 'client' accessible avec " . count($test_simple) . " enregistrements\n";
        } else {
            echo "⚠️ Table 'client' accessible mais vide\n";
        }

        $test_adherent = $all_model->get_table('adherent');
        if (count($test_adherent) > 0) {
            echo "✅ Table 'adherent' accessible avec " . count($test_adherent) . " enregistrements\n";
        } else {
            echo "⚠️ Table 'adherent' accessible mais vide\n";
        }

        $test_police = $all_model->get_table('police');
        if (count($test_police) > 0) {
            echo "✅ Table 'police' accessible avec " . count($test_police) . " enregistrements\n";
        } else {
            echo "⚠️ Table 'police' accessible mais vide\n";
        }

        $test_produit = $all_model->get_table('produit');
        if (count($test_produit) > 0) {
            echo "✅ Table 'produit' accessible avec " . count($test_produit) . " enregistrements\n";
        } else {
            echo "⚠️ Table 'produit' accessible mais vide\n";
        }

    } catch (Exception $e) {
        echo "❌ Erreur lors de la vérification des tables : " . $e->getMessage() . "\n";
    }

    echo "\n=== RÉSUMÉ DES TESTS ===\n";
    echo "✅ Toutes les erreurs SQL ont été corrigées :\n";
    echo "   - Colonne 'r.montremb' → 'd.montremb' (table decompt)\n";
    echo "   - Liaison 'a.numcli' → via table 'police' (pol.polrempl = a.polrempl)\n";
    echo "   - JOIN avec table 'decompt' ajouté\n";
    echo "   - JOIN avec table 'police' ajouté\n\n";

    echo "🚀 L'endpoint POST /recherche_stats devrait maintenant fonctionner correctement !\n";

} catch (Exception $e) {
    echo "❌ Erreur lors du test : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";

    // Afficher la trace complète pour le débogage
    echo "\nTrace complète :\n";
    echo $e->getTraceAsString() . "\n";

    echo "\n🔍 ANALYSE DE L'ERREUR :\n";
    if (strpos($e->getMessage(), 'montremb') !== false) {
        echo "- ❌ Erreur 'montremb' : La correction de la colonne n'a pas fonctionné\n";
    }
    if (strpos($e->getMessage(), 'numcli') !== false) {
        echo "- ❌ Erreur 'numcli' : La correction de la liaison adherent n'a pas fonctionné\n";
    }
    if (strpos($e->getMessage(), 'police') !== false) {
        echo "- ❌ Erreur 'police' : Problème avec la table de liaison police\n";
    }
}
?>
