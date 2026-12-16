<?php
/**
 * Générateur d'arrière-plans pour cartes SOGEMAD
 */

function createCardBackground($type = 'base') {
    $width = 1039;
    $height = 673;

    $image = imagecreatetruecolor($width, $height);
    imageantialias($image, true);

    // Couleurs selon le type
    switch($type) {
        case 'base':
            $couleurPrincipale = ['r' => 41, 'g' => 128, 'b' => 185];
            $couleurSecondaire = ['r' => 52, 'g' => 152, 'b' => 219];
            $accent = ['r' => 243, 'g' => 156, 'b' => 18];
            break;
        case 'comp':
            $couleurPrincipale = ['r' => 142, 'g' => 68, 'b' => 173];
            $couleurSecondaire = ['r' => 155, 'g' => 89, 'b' => 182];
            $accent = ['r' => 231, 'g' => 76, 'b' => 60];
            break;
        case 'premium':
            $couleurPrincipale = ['r' => 44, 'g' => 62, 'b' => 80];
            $couleurSecondaire = ['r' => 52, 'g' => 73, 'b' => 94];
            $accent = ['r' => 241, 'g' => 196, 'b' => 15];
            break;
        default:
            $couleurPrincipale = ['r' => 41, 'g' => 128, 'b' => 185];
            $couleurSecondaire = ['r' => 52, 'g' => 152, 'b' => 219];
            $accent = ['r' => 243, 'g' => 156, 'b' => 18];
    }

    $blanc = imagecolorallocate($image, 255, 255, 255);
    $principal = imagecolorallocate($image, $couleurPrincipale['r'], $couleurPrincipale['g'], $couleurPrincipale['b']);
    $dore = imagecolorallocate($image, $accent['r'], $accent['g'], $accent['b']);

    imagefill($image, 0, 0, $blanc);

    // Dégradé subtil
    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / $height;
        $r = 255 - (int)(10 * $ratio);
        $g = 255 - (int)(7 * $ratio);
        $b = 255 - (int)(3 * $ratio);
        $color = imagecolorallocate($image, $r, $g, $b);
        imageline($image, 0, $y, $width, $y, $color);
    }

    // Grande vague
    $wavePolygon1 = [
        $width * 0.6, -50,
        $width * 0.7, $height * 0.05,
        $width * 0.85, $height * 0.25,
        $width + 50, $height * 0.4,
        $width + 50, -50
    ];
    imagefilledpolygon($image, $wavePolygon1, $principal);

    // Vague semi-transparente
    $transparentColor = imagecolorallocatealpha($image,
        $couleurSecondaire['r'],
        $couleurSecondaire['g'],
        $couleurSecondaire['b'], 60);
    $wavePolygon2 = [
        $width * 0.65, -50,
        $width * 0.75, $height * 0.08,
        $width * 0.9, $height * 0.28,
        $width + 50, $height * 0.45,
        $width + 50, -50
    ];
    imagefilledpolygon($image, $wavePolygon2, $transparentColor);

    // Vague en bas
    $bleuClair2 = imagecolorallocatealpha($image, 174, 214, 241, 80);
    $wavePolygon3 = [
        -50, $height * 0.7,
        $width * 0.2, $height * 0.75,
        $width * 0.4, $height * 0.85,
        $width * 0.5, $height + 50,
        -50, $height + 50
    ];
    imagefilledpolygon($image, $wavePolygon3, $bleuClair2);

    // Cercles
    $cercleColor = imagecolorallocatealpha($image, 255, 255, 255, 110);
    imagefilledellipse($image, $width * 0.15, $height * 0.2, 80, 80, $cercleColor);
    imagefilledellipse($image, $width * 0.85, $height * 0.7, 60, 60, $cercleColor);

    // Ligne dorée
    imagesetthickness($image, 4);
    imageline($image, 0, $height - 12, $width, $height - 12, $dore);

    // Points décoratifs
    $pointColor = imagecolorallocatealpha($image, $couleurPrincipale['r'], $couleurPrincipale['g'], $couleurPrincipale['b'], 120);
    for ($i = 0; $i < 20; $i++) {
        $x = rand(0, $width);
        $y = rand(0, $height);
        $size = rand(3, 8);
        imagefilledellipse($image, $x, $y, $size, $size, $pointColor);
    }

    return $image;
}

// Générer les 3 versions
$types = ['base', 'comp', 'premium'];

foreach ($types as $type) {
    $image = createCardBackground($type);
    $outputPath = __DIR__ . "/carte-background-{$type}.png";
    imagepng($image, $outputPath, 9);
    imagedestroy($image);

    echo "✅ Arrière-plan '{$type}' créé : " . basename($outputPath) . " (" . round(filesize($outputPath) / 1024, 2) . " KB)\n";
}

echo "\n📐 Dimensions : 1039x673 pixels (88mm x 57mm @ 300 DPI)\n";
echo "📁 Dossier : " . __DIR__ . "\n";
