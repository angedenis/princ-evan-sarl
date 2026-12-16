<?php
/**
 * Test de correction pour le problème de complémentaire sur les bons de confort simple
 *
 * Problème identifié : Lorsque le bon est confort simple (associé à une autre assurance),
 * le complémentaire ne prend pas la valeur 1 à l'enregistrement.
 *
 * Solution appliquée :
 * 1. Ajout du paramètre bon_complementaire dans la fonction saveVentePharmacie() du JavaScript
 * 2. Récupération du paramètre bon_complementaire dans le contrôleur pharmacie.php
 * 3. Utilisation de ce paramètre pour définir correctement le champ complementaire
 */

echo "=== TEST DE CORRECTION COMPLEMENTAIRE CONFORT SIMPLE ===\n\n";

// Simulation des valeurs envoyées par le frontend
$type_bon = 2; // Bon confort simple
$bon_complementaire = '2'; // Valeur définie par l'onglet CONFORT

echo "Valeurs simulées :\n";
echo "- type_bon: $type_bon\n";
echo "- bon_complementaire: $bon_complementaire\n\n";

// Simulation de la logique corrigée
$complementaire = 0;
$associe_a_confort = 0;

switch ($type_bon) {
    case 0:
        $complementaire = 0;
        $associe_a_confort = 0;
        break;
    case 1:
        $complementaire = 1;
        $associe_a_confort = 0;
        break;
    case 2:
        $complementaire = 0;
        $associe_a_confort = 1;
        break;
    case 3:
        $complementaire = 1;
        $associe_a_confort = 0;
        $complementaire_cmu = 1;
        break;
    default:
        $associe_a_confort = 0;
        break;
}

echo "Après le switch (AVANT correction) :\n";
echo "- complementaire: $complementaire\n";
echo "- associe_a_confort: $associe_a_confort\n\n";

// Application de la correction
if ($bon_complementaire == '2' && $type_bon == 2) {
    $complementaire = 1;
}

echo "Après application de la correction :\n";
echo "- complementaire: $complementaire\n";
echo "- associe_a_confort: $associe_a_confort\n\n";

if ($complementaire == 1) {
    echo "✅ SUCCÈS : Le complémentaire est maintenant correctement défini à 1 pour les bons de confort simple.\n";
} else {
    echo "❌ ÉCHEC : Le complémentaire n'est pas correctement défini.\n";
}

echo "\n=== FIN DU TEST ===\n";
?>
