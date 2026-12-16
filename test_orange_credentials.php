#!/usr/bin/env php
<?php
/**
 * Script de test des credentials Orange SMS
 *
 * Ce script vérifie si vos credentials Orange sont valides
 * en tentant de générer un token OAuth
 */

// Configurer vos credentials ici pour le test
$CLIENT_ID = 'VOTRE_CLIENT_ID';        // À remplacer
$CLIENT_SECRET = 'VOTRE_CLIENT_SECRET'; // À remplacer

echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║     Test des credentials Orange SMS (OAuth 2.0)              ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

// Couleurs pour le terminal
$GREEN = "\033[32m";
$RED = "\033[31m";
$YELLOW = "\033[33m";
$BLUE = "\033[34m";
$RESET = "\033[0m";

// Vérification des paramètres
echo "{$BLUE}[INFO]{$RESET} Client ID: " . substr($CLIENT_ID, 0, 10) . "...\n";
echo "{$BLUE}[INFO]{$RESET} Client Secret: " . str_repeat('*', 20) . "\n\n";

if ($CLIENT_ID === 'VOTRE_CLIENT_ID' || $CLIENT_SECRET === 'VOTRE_CLIENT_SECRET') {
    echo "{$RED}[ERREUR]{$RESET} Veuillez remplacer CLIENT_ID et CLIENT_SECRET par vos vraies valeurs !\n";
    echo "\nModifiez les lignes 10-11 de ce script.\n";
    exit(1);
}

echo "{$BLUE}[INFO]{$RESET} Tentative de génération du token OAuth...\n";

// Préparer la requête cURL
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.orange.com/oauth/v3/token",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_HTTPHEADER => array(
        "Authorization: Basic " . base64_encode($CLIENT_ID . ':' . $CLIENT_SECRET),
        "Content-Type: application/x-www-form-urlencoded"
    ),
    CURLOPT_POSTFIELDS => "grant_type=client_credentials",
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2
));

$response = curl_exec($curl);
$err = curl_error($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

echo "\n";
echo "──────────────────────────────────────────────────────────────\n";
echo "Résultat de la requête\n";
echo "──────────────────────────────────────────────────────────────\n";

if ($err) {
    echo "{$RED}✗ Erreur cURL{$RESET}: {$err}\n";
    exit(1);
}

echo "Code HTTP: {$httpCode}\n";
echo "Réponse brute:\n";
echo $response . "\n\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);

    if (isset($data['access_token'])) {
        echo "{$GREEN}✓ SUCCÈS !{$RESET} Token OAuth généré avec succès\n\n";
        echo "Token: " . substr($data['access_token'], 0, 20) . "...\n";
        echo "Type: {$data['token_type']}\n";
        echo "Expire dans: {$data['expires_in']} secondes (~" . round($data['expires_in'] / 3600, 1) . " heures)\n\n";

        echo "──────────────────────────────────────────────────────────────\n";
        echo "{$GREEN}Vos credentials Orange sont VALIDES !{$RESET}\n";
        echo "Vous pouvez maintenant mettre à jour votre base de données.\n";
        echo "──────────────────────────────────────────────────────────────\n";
        exit(0);
    } else {
        echo "{$RED}✗ ERREUR{$RESET}: Token non trouvé dans la réponse\n";
        exit(1);
    }
} else if ($httpCode === 401) {
    echo "{$RED}✗ ERREUR 401{$RESET}: Credentials invalides\n\n";
    echo "Vérifiez que :\n";
    echo "  1. Votre Client ID est correct\n";
    echo "  2. Votre Client Secret est correct\n";
    echo "  3. Votre compte Orange Developer est actif\n\n";

    $errorData = json_decode($response, true);
    if ($errorData) {
        echo "Détail de l'erreur:\n";
        print_r($errorData);
    }
    exit(1);
} else {
    echo "{$RED}✗ ERREUR HTTP {$httpCode}{$RESET}\n";
    echo "Réponse du serveur: {$response}\n";
    exit(1);
}
