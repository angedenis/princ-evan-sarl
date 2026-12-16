<?php
/**
 * Test de la logique : Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
 */

echo "=== TEST DE LA LOGIQUE COMPLEMENTAIRE_CONFORT ===\n\n";

// Test 1: codeTypeBon == 5
echo "Test 1: codeTypeBon == 5\n";
$codeTypeBon = 5;
$complementaire_confort = 0;
$complementaire = 0;

if($codeTypeBon == 5){
    $complementaire_confort = 1;
}

// Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
if($complementaire_confort == 1){
    $complementaire = 1;
}

echo "- complementaire_confort: $complementaire_confort\n";
echo "- complementaire: $complementaire\n";
if($complementaire_confort == 1 && $complementaire == 1) {
    echo "✅ SUCCÈS: Les deux sont à 1\n";
} else {
    echo "❌ ÉCHEC: Les deux ne sont pas à 1\n";
}
echo "\n";

// Test 2: type_bon == 2
echo "Test 2: type_bon == 2\n";
$type_bon = 2;
$complementaire_confort = 0;
$complementaire = 0;

if($type_bon == 2){
    $complementaire_confort = 1;
}

// Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
if($complementaire_confort == 1){
    $complementaire = 1;
}

echo "- complementaire_confort: $complementaire_confort\n";
echo "- complementaire: $complementaire\n";
if($complementaire_confort == 1 && $complementaire == 1) {
    echo "✅ SUCCÈS: Les deux sont à 1\n";
} else {
    echo "❌ ÉCHEC: Les deux ne sont pas à 1\n";
}
echo "\n";

// Test 3: codeTypeBon == 5 ET type_bon == 2
echo "Test 3: codeTypeBon == 5 ET type_bon == 2\n";
$codeTypeBon = 5;
$type_bon = 2;
$complementaire_confort = 0;
$complementaire = 0;

if($codeTypeBon == 5){
    $complementaire_confort = 1;
}

if($type_bon == 2){
    $complementaire_confort = 1;
}

// Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
if($complementaire_confort == 1){
    $complementaire = 1;
}

echo "- complementaire_confort: $complementaire_confort\n";
echo "- complementaire: $complementaire\n";
if($complementaire_confort == 1 && $complementaire == 1) {
    echo "✅ SUCCÈS: Les deux sont à 1\n";
} else {
    echo "❌ ÉCHEC: Les deux ne sont pas à 1\n";
}
echo "\n";

// Test 4: codeTypeBon != 5 ET type_bon != 2
echo "Test 4: codeTypeBon != 5 ET type_bon != 2\n";
$codeTypeBon = 1;
$type_bon = 1;
$complementaire_confort = 0;
$complementaire = 0;

if($codeTypeBon == 5){
    $complementaire_confort = 1;
}

if($type_bon == 2){
    $complementaire_confort = 1;
}

// Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
if($complementaire_confort == 1){
    $complementaire = 1;
}

echo "- complementaire_confort: $complementaire_confort\n";
echo "- complementaire: $complementaire\n";
if($complementaire_confort == 0 && $complementaire == 0) {
    echo "✅ SUCCÈS: Les deux restent à 0\n";
} else {
    echo "❌ ÉCHEC: Les deux ne restent pas à 0\n";
}
echo "\n";

echo "=== FIN DU TEST ===\n";
?>
