<?php
/**
 * Générateur d'arrière-plan moderne pour cartes SOGEMAD
 * Crée une image PNG avec des vagues bleues élégantes
 * Taille: 88mm x 57mm à 300 DPI = 1039 x 673 pixels
 */

// Dimensions en pixels (88mm x 57mm à 300 DPI)
$width = 1039;
$height = 673;

// Créer l'image
$image = imagecreatetruecolor($width, $height);

// Définir les couleurs
$blanc = imagecolorallocate($image, 255, 255, 255);
$bleuClair = imagecolorallocate($image, 245, 248, 252);
$bleuMoyen = imagecolorallocate($image, 219, 234, 245);
$bleuProfond = imagecolorallocate($image, 41, 128, 185);
$bleuFonce = imagecolorallocate($image, 33, 102, 148);
$dore = imagecolorallocate($image, 243, 156, 18);

// Remplir le fond avec un dégradé bleu clair
imagefill($image, 0, 0, $blanc);

// Créer un dégradé vertical subtil
for ($y = 0; $y < $height; $y++) {
    $ratio = $y / $height;
    $r = 255 - (int)(10 * $ratio);
    $g = 255 - (int)(7 * $ratio);
    $b = 255 - (int)(3 * $ratio);
    $color = imagecolorallocate($image, $r, $g, $b);
    imageline($image, 0, $y, $width, $y, $color);
}

// Fonction pour dessiner une courbe de Bézier
function drawBezierCurve($image, $points, $color, $filled = false) {
    $numPoints = 100;
    $curve = [];

    for ($i = 0; $i <= $numPoints; $i++) {
        $t = $i / $numPoints;
        $t2 = $t * $t;
        $t3 = $t2 * $t;
        $mt = 1 - $t;
        $mt2 = $mt * $mt;
        $mt3 = $mt2 * $mt;

        $x = $mt3 * $points[0]['x'] +
             3 * $mt2 * $t * $points[1]['x'] +
             3 * $mt * $t2 * $points[2]['x'] +
             $t3 * $points[3]['x'];

        $y = $mt3 * $points[0]['y'] +
             3 * $mt2 * $t * $points[1]['y'] +
             3 * $mt * $t2 * $points[2]['y'] +
             $t3 * $points[3]['y'];

        $curve[] = ['x' => (int)$x, 'y' => (int)$y];
    }

    if ($filled) {
        // Créer un polygone pour remplir
        $polygon = [];
        foreach ($curve as $point) {
            $polygon[] = $point['x'];
            $polygon[] = $point['y'];
        }
        // Ajouter les coins pour fermer le polygone
        $polygon[] = $width;
        $polygon[] = $height;
        $polygon[] = 0;
        $polygon[] = $height;

        imagefilledpolygon($image, $polygon, count($polygon) / 2, $color);
    } else {
        // Dessiner la ligne
        for ($i = 0; $i < count($curve) - 1; $i++) {
            imageline($image,
                $curve[$i]['x'], $curve[$i]['y'],
                $curve[$i + 1]['x'], $curve[$i + 1]['y'],
                $color
            );
        }
    }
}

// Vague 1 - Grande vague bleue en haut à droite
$wavePoints1 = [
    ['x' => $width * 0.6, 'y' => -50],
    ['x' => $width * 0.8, 'y' => $height * 0.1],
    ['x' => $width * 0.9, 'y' => $height * 0.3],
    ['x' => $width + 50, 'y' => $height * 0.4]
];

// Créer une zone remplie pour la vague
$wavePolygon1 = [
    $width * 0.6, -50,
    $width * 0.7, $height * 0.05,
    $width * 0.85, $height * 0.25,
    $width + 50, $height * 0.4,
    $width + 50, -50
];
imagefilledpolygon($image, $wavePolygon1, 5, $bleuProfond);

// Vague 2 - Vague moyenne bleue
$wavePolygon2 = [
    $width * 0.65, -50,
    $width * 0.75, $height * 0.08,
    $width * 0.9, $height * 0.28,
    $width + 50, $height * 0.45,
    $width + 50, -50
];
// Utiliser une couleur avec transparence (plus clair)
$bleuTransparent = imagecolorallocatealpha($image, 52, 152, 219, 60);
imagefilledpolygon($image, $wavePolygon2, 5, $bleuTransparent);

// Vague 3 - Petite vague en bas
$wavePolygon3 = [
    -50, $height * 0.7,
    $width * 0.2, $height * 0.75,
    $width * 0.4, $height * 0.85,
    $width * 0.5, $height + 50,
    -50, $height + 50
];
$bleuClair2 = imagecolorallocatealpha($image, 174, 214, 241, 40);
imagefilledpolygon($image, $wavePolygon3, 5, $bleuClair2);

// Ajouter des cercles décoratifs subtils
$cercleColor = imagecolorallocatealpha($image, 255, 255, 255, 100);
imagefilledellipse($image, $width * 0.15, $height * 0.2, 80, 80, $cercleColor);
imagefilledellipse($image, $width * 0.85, $height * 0.7, 60, 60, $cercleColor);

// Ajouter une ligne dorée décorative en bas
imagesetthickness($image, 3);
imageline($image, 0, $height - 10, $width, $height - 10, $dore);

// Ajouter des motifs subtils (points)
$pointColor = imagecolorallocatealpha($image, 41, 128, 185, 120);
for ($i = 0; $i < 15; $i++) {
    $x = rand(0, $width);
    $y = rand(0, $height);
    $size = rand(2, 6);
    imagefilledellipse($image, $x, $y, $size, $size, $pointColor);
}

// Activer l'antialiasing pour un meilleur rendu
imageantialias($image, true);

// Sauvegarder l'image
$outputPath = __DIR__ . '/carte-background-moderne.png';
imagepng($image, $outputPath, 9);

// Libérer la mémoire
imagedestroy($image);

echo "✅ Arrière-plan moderne créé avec succès !\n";
echo "📁 Fichier : $outputPath\n";
echo "📐 Dimensions : {$width}x{$height} pixels (88mm x 57mm @ 300 DPI)\n";
echo "💾 Taille : " . round(filesize($outputPath) / 1024, 2) . " KB\n";
