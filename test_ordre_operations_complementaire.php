<?php
/**
 * Test de l'ordre des opérations pour la logique complementaire_confort
 *
 * Le problème était que la logique s'appliquait avant le switch,
 * mais le switch pouvait écraser la valeur de complementaire.
 */

echo "=== TEST DE L'ORDRE DES OPÉRATIONS ===\n\n";

// Test 1: codeTypeBon == 5, type_bon == 2 (cas problématique)
echo "Test 1: codeTypeBon == 5, type_bon == 2\n";
$codeTypeBon = 5;
$type_bon = 2;
$complementaire_confort = 0;
$complementaire = 0;

// Simulation de l'ancienne logique (AVANT correction)
echo "AVANT correction (logique avant le switch):\n";
if($codeTypeBon == 5){
    $complementaire_confort = 1;
}

// Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
if($complementaire_confort == 1){
    $complementaire = 1;
}

echo "- Après logique complementaire_confort: complementaire = $complementaire\n";

// Le switch écrase la valeur
switch ($type_bon) {
    case 2:
        $complementaire = 0; // Le switch écrase la valeur !
        break;
}

echo "- Après switch: complementaire = $complementaire\n";
echo "❌ ÉCHEC: Le switch a écrasé la valeur\n\n";

// Simulation de la nouvelle logique (APRÈS correction)
echo "APRÈS correction (logique après le switch):\n";
$codeTypeBon = 5;
$type_bon = 2;
$complementaire_confort = 0;
$complementaire = 0;

if($codeTypeBon == 5){
    $complementaire_confort = 1;
}

// Le switch s'exécute d'abord
switch ($type_bon) {
    case 2:
        $complementaire = 0;
        break;
}

echo "- Après switch: complementaire = $complementaire\n";

// Puis la logique complementaire_confort s'applique en dernier
if($complementaire_confort == 1){
    $complementaire = 1;
}

echo "- Après logique complementaire_confort: complementaire = $complementaire\n";
if($complementaire == 1) {
    echo "✅ SUCCÈS: La valeur finale est correcte\n";
} else {
    echo "❌ ÉCHEC: La valeur finale n'est pas correcte\n";
}
echo "\n";

// Test 2: codeTypeBon == 5, type_bon == 1 (cas normal)
echo "Test 2: codeTypeBon == 5, type_bon == 1\n";
$codeTypeBon = 5;
$type_bon = 1;
$complementaire_confort = 0;
$complementaire = 0;

if($codeTypeBon == 5){
    $complementaire_confort = 1;
}

switch ($type_bon) {
    case 1:
        $complementaire = 1; // Le switch met déjà à 1
        break;
}

if($complementaire_confort == 1){
    $complementaire = 1; // Confirme la valeur
}

echo "- complementaire_confort: $complementaire_confort\n";
echo "- complementaire: $complementaire\n";
if($complementaire == 1) {
    echo "✅ SUCCÈS: La valeur est correcte\n";
} else {
    echo "❌ ÉCHEC: La valeur n'est pas correcte\n";
}
echo "\n";

echo "=== FIN DU TEST ===\n";
?>
