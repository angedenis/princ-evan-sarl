<?php
// Test direct de l'API Valorise Telecom
$url = "https://smpp1.valorisetelecom.com/api/api_balance.php?username=SOGEMAD&password=102030SO";

echo "URL: $url\n";
echo "---\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Connection: close"));
curl_setopt($ch, CURLOPT_VERBOSE, true); // Mode verbose

$result = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$info = curl_getinfo($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "cURL Error: " . ($curlError ?: "Aucune erreur") . "\n";
echo "---\n";
echo "Response:\n";
echo $result . "\n";
echo "---\n";
echo "Info:\n";
print_r($info);
?>
