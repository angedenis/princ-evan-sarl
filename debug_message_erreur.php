<?php
// Script de débogage pour identifier la source du message d'erreur
echo "=== DÉBOGAGE MESSAGE D'ERREUR ===\n";

// Fonction pour rechercher dans tous les fichiers
function searchInFiles($directory, $searchTerm) {
    $results = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

    foreach ($iterator as $file) {
        if ($file->isFile() && !$file->isDir()) {
            $ext = pathinfo($file->getPathname(), PATHINFO_EXTENSION);
            if (in_array($ext, ['php', 'js', 'blade.php'])) {
                $content = file_get_contents($file->getPathname());
                if (strpos($content, $searchTerm) !== false) {
                    $results[] = $file->getPathname();
                }
            }
        }
    }

    return $results;
}

// Rechercher le message d'erreur exact
$searchTerm = "Désolé ! La quantité de bons";
echo "Recherche du terme: '$searchTerm'\n\n";

$results = searchInFiles('.', $searchTerm);

if (empty($results)) {
    echo "❌ Aucun fichier trouvé avec ce message d'erreur\n";
} else {
    echo "✅ Fichiers trouvés:\n";
    foreach ($results as $file) {
        echo "- $file\n";

        // Afficher le contexte autour du message
        $content = file_get_contents($file);
        $pos = strpos($content, $searchTerm);
        if ($pos !== false) {
            $start = max(0, $pos - 100);
            $end = min(strlen($content), $pos + 200);
            $context = substr($content, $start, $end - $start);
            echo "  Contexte:\n";
            echo "  " . str_replace("\n", "\n  ", $context) . "\n\n";
        }
    }
}

// Rechercher des variantes du message
$variants = [
    "quantité.*supérieure.*livrée",
    "supérieure.*livrée",
    "quantité.*supérieure",
    "Désolé.*quantité"
];

echo "Recherche de variantes:\n";
foreach ($variants as $variant) {
    $results = searchInFiles('.', $variant);
    if (!empty($results)) {
        echo "✅ Variante '$variant' trouvée dans:\n";
        foreach ($results as $file) {
            echo "  - $file\n";
        }
    }
}

echo "\n=== FIN DÉBOGAGE ===\n";
?>
