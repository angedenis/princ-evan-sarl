<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ChartImageService
{
    /**
     * Génère les images des graphiques pour un rapport
     */
    public function generateChartImages($donnees)
    {
        $chartImages = [];

        try {
            // 1. Graphique des bénéficiaires (Pie)
            if (!empty($donnees['beneficiaires_par_filiation_produit'])) {
                $chartImages['beneficiaires'] = $this->generatePieChartImage(
                    $donnees['beneficiaires_par_filiation_produit'],
                    'libfiliation',
                    'libprod',
                    'nombre_beneficiaires',
                    'Bénéficiaires par filiation et produit'
                );
            }

            // 2. Graphique des bénéficiaires ayant consommé (Bar)
            if (!empty($donnees['beneficiaires_ayant_consomme'])) {
                $chartImages['beneficiaires_ayant_consomme'] = $this->generateBarChartImage(
                    array_slice($donnees['beneficiaires_ayant_consomme'], 0, 20),
                    'libfiliation',
                    'libprod',
                    'nombre_beneficiaires',
                    'Bénéficiaires ayant consommé'
                );
            }

            // 3. Graphique des consommations (Bar)
            if (!empty($donnees['consommations_par_famille_produit'])) {
                $chartImages['consommations'] = $this->generateBarChartImage(
                    $donnees['consommations_par_famille_produit'],
                    'libfiliation',
                    'libprod',
                    'montant_total',
                    'Consommations par famille et produit',
                    'FCFA'
                );
            }

        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération des images de graphiques: ' . $e->getMessage());
        }

        return $chartImages;
    }

    /**
     * Génère une image de graphique en secteurs (Pie Chart)
     */
    private function generatePieChartImage($data, $labelField1, $labelField2, $valueField, $title)
    {
        $labels = [];
        $values = [];
        $colors = [];

        foreach ($data as $index => $item) {
            $label = ($item->$labelField1 ?? '') . ' - ' . ($item->$labelField2 ?? '');
            $labels[] = $label;
            $values[] = (int)($item->$valueField ?? 0);
            $colors[] = 'hsl(' . (($index * 37) % 360) . ', 70%, 60%)';
        }

        $chartConfig = [
            'type' => 'pie',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'data' => $values,
                    'backgroundColor' => $colors
                ]]
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => $title,
                        'font' => ['size' => 16]
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'bottom',
                        'labels' => ['font' => ['size' => 12]]
                    ]
                ]
            ]
        ];

        // Pour l'instant, retourner la configuration du graphique
        // L'image sera générée côté client avec JavaScript
        return [
            'config' => $chartConfig,
            'type' => 'pie',
            'title' => $title
        ];
    }

    /**
     * Génère une image de graphique en barres (Bar Chart)
     */
    private function generateBarChartImage($data, $labelField1, $labelField2, $valueField, $title, $unit = '')
    {
        $labels = [];
        $values = [];

        foreach ($data as $item) {
            $label = ($item->$labelField1 ?? '') . ' - ' . ($item->$labelField2 ?? '');
            $labels[] = $label;
            $values[] = (float)($item->$valueField ?? 0);
        }

        $options = [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'title' => [
                    'display' => true,
                    'text' => $title,
                    'font' => ['size' => 16]
                ],
                'legend' => [
                    'display' => false
                ]
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'font' => ['size' => 12]
                    ]
                ],
                'x' => [
                    'ticks' => [
                        'font' => ['size' => 10],
                        'maxRotation' => 45
                    ]
                ]
            ]
        ];

        // Ajouter le callback pour le formatage des valeurs si une unité est spécifiée
        if ($unit) {
            $options['scales']['y']['ticks']['callback'] = "function(value) { return new Intl.NumberFormat('fr-FR').format(value) + ' $unit'; }";
        }

        $chartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => $title,
                    'data' => $values,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1
                ]]
            ],
            'options' => $options
        ];

        return [
            'config' => $chartConfig,
            'type' => 'bar',
            'title' => $title
        ];
    }

    /**
     * Génère un graphique HTML simple pour les rapports PDF (compatible DomPDF)
     */
    public function generateSimpleHTMLChart($data, $type, $title, $width = 800, $height = 400)
    {
        if (empty($data)) {
            return null;
        }

        switch ($type) {
            case 'pie':
                return $this->generatePieHTML($data, $title, $width, $height);
            case 'bar':
                return $this->generateBarHTML($data, $title, $width, $height);
            default:
                return null;
        }
    }

            /**
     * Génère un graphique HTML en secteurs identique à Chart.js (compatible DomPDF)
     */
    private function generatePieHTML($data, $title, $width, $height)
    {
        $total = array_sum(array_column($data, 'value'));
        if ($total == 0) return null;

        $html = "<div style='width: {$width}px; height: {$height}px; margin: 20px auto; text-align: center;'>";
        $html .= "<h3 style='color: #2c3e50; margin-bottom: 20px; font-size: 16px;'>$title</h3>";

        // Graphique visuel en secteurs (simulation Chart.js)
        $html .= "<div style='position: relative; width: 300px; height: 300px; margin: 0 auto 30px;'>";

        $currentAngle = 0;
        $colors = ['hsl(0, 70%, 60%)', 'hsl(37, 70%, 60%)', 'hsl(74, 70%, 60%)', 'hsl(111, 70%, 60%)', 'hsl(148, 70%, 60%)', 'hsl(185, 70%, 60%)', 'hsl(222, 70%, 60%)', 'hsl(259, 70%, 60%)', 'hsl(296, 70%, 60%)', 'hsl(333, 70%, 60%)'];

        foreach ($data as $index => $item) {
            $percentage = $item['value'] / $total;
            $angle = $percentage * 360;
            $color = $colors[$index % count($colors)];

            // Calcul des coordonnées du secteur
            $startAngle = $currentAngle;
            $endAngle = $currentAngle + $angle;

            $html .= "<div style='position: absolute; width: 0; height: 0; border: 150px solid transparent; border-radius: 50%; transform: rotate({$startAngle}deg);'>";
            $html .= "<div style='position: absolute; top: -150px; left: -150px; width: 300px; height: 300px; border-radius: 50%; background: conic-gradient(from {$startAngle}deg, $color 0deg, $color {$angle}deg, transparent {$angle}deg);'></div>";
            $html .= "</div>";

            $currentAngle += $angle;
        }

        $html .= "</div>";

        // Tableau des données avec pourcentages et couleurs
        $html .= "<table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>";
        $html .= "<thead><tr style='background-color: #3498db; color: white;'>";
        $html .= "<th style='padding: 10px; border: 1px solid #ddd; text-align: left;'>Catégorie</th>";
        $html .= "<th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Valeur</th>";
        $html .= "<th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Pourcentage</th>";
        $html .= "</tr></thead><tbody>";

        foreach ($data as $index => $item) {
            $percentage = $item['value'] / $total * 100;
            $color = $colors[$index % count($colors)];

            $html .= "<tr>";
            $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: left;'>";
            $html .= "<span style='display: inline-block; width: 12px; height: 12px; background-color: $color; margin-right: 8px; border-radius: 2px;'></span>";
            $html .= htmlspecialchars($item['label']);
            $html .= "</td>";
            $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center; font-weight: bold;'>{$item['value']}</td>";
            $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center; font-weight: bold;'>" . number_format($percentage, 1) . "%</td>";
            $html .= "</tr>";
        }

        $html .= "<tr style='background-color: #ecf0f1; font-weight: bold;'>";
        $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: left;'>TOTAL</td>";
        $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>$total</td>";
        $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>100%</td>";
        $html .= "</tr>";

        $html .= "</tbody></table>";
        $html .= "</div>";

        return $html;
    }

            /**
     * Génère un graphique HTML en barres identique à Chart.js (compatible DomPDF)
     */
    private function generateBarHTML($data, $title, $width, $height)
    {
        if (empty($data)) return null;

        $maxValue = max(array_column($data, 'value'));
        if ($maxValue == 0) return null;

        $html = "<div style='width: {$width}px; height: {$height}px; margin: 20px auto; text-align: center;'>";
        $html .= "<h3 style='color: #2c3e50; margin-bottom: 20px; font-size: 16px;'>$title</h3>";

        // Graphique visuel en barres (simulation Chart.js)
        $chartHeight = 250;
        $chartWidth = 600;
        $barSpacing = 20;
        $maxBarHeight = 200;

        $html .= "<div style='position: relative; width: {$chartWidth}px; height: {$chartHeight}px; margin: 0 auto 30px; border-left: 2px solid #333; border-bottom: 2px solid #333;'>";

        // Graduations Y
        for ($i = 0; $i <= 5; $i++) {
            $y = $chartHeight - ($i * $maxBarHeight / 5);
            $value = $maxValue * $i / 5;
            $html .= "<div style='position: absolute; left: -30px; top: {$y}px; font-size: 10px; color: #666;'>" . number_format($value) . "</div>";
            $html .= "<div style='position: absolute; left: 0; top: {$y}px; width: {$chartWidth}px; height: 1px; background-color: #ddd;'></div>";
        }

        // Barres
        $barWidth = ($chartWidth - (count($data) - 1) * $barSpacing) / count($data);
        $currentX = 0;

        foreach ($data as $index => $item) {
            $barHeight = ($item['value'] / $maxValue) * $maxBarHeight;
            $y = $chartHeight - $barHeight;

            // Couleur selon le type de graphique
            $color = $title === 'Bénéficiaires ayant consommé' ? 'rgba(231, 76, 60, 0.8)' : 'rgba(54, 162, 235, 0.8)';

            $html .= "<div style='position: absolute; left: {$currentX}px; top: {$y}px; width: {$barWidth}px; height: {$barHeight}px; background-color: {$color}; border-radius: 3px 3px 0 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>";
            $html .= "<div style='position: absolute; top: -20px; left: 0; right: 0; text-align: center; font-size: 10px; font-weight: bold; color: #333;'>" . number_format($item['value']) . "</div>";
            $html .= "</div>";

            // Label de l'axe X
            $label = htmlspecialchars($item['label']);
            if (strlen($label) > 20) {
                $label = substr($label, 0, 17) . '...';
            }
            $html .= "<div style='position: absolute; left: {$currentX}px; top: " . ($chartHeight + 10) . "px; width: {$barWidth}px; text-align: center; font-size: 10px; color: #666; transform: rotate(-45deg); transform-origin: left top;'>{$label}</div>";

            $currentX += $barWidth + $barSpacing;
        }

        $html .= "</div>";

        // Tableau des données avec barres visuelles
        $html .= "<table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>";
        $html .= "<thead><tr style='background-color: #3498db; color: white;'>";
        $html .= "<th style='padding: 10px; border: 1px solid #ddd; text-align: left;'>Catégorie</th>";
        $html .= "<th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Valeur</th>";
        $html .= "<th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Pourcentage</th>";
        $html .= "</tr></thead><tbody>";

        foreach ($data as $index => $item) {
            $percentage = ($item['value'] / $maxValue) * 100;
            $color = $title === 'Bénéficiaires ayant consommé' ? 'rgba(231, 76, 60, 0.8)' : 'rgba(54, 162, 235, 0.8)';

            $html .= "<tr>";
            $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: left;'>" . htmlspecialchars($item['label']) . "</td>";
            $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center; font-weight: bold;'>" . number_format($item['value']) . "</td>";
            $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>";
            $html .= "<div style='background-color: {$color}; height: 20px; width: " . max(20, $percentage * 2) . "px; margin: 0 auto; border-radius: 3px;'></div>";
            $html .= "<small style='color: #666;'>" . number_format($percentage, 1) . "%</small>";
            $html .= "</td>";
            $html .= "</tr>";
        }

        $html .= "<tr style='background-color: #ecf0f1; font-weight: bold;'>";
        $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: left;'>MAXIMUM</td>";
        $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>" . number_format($maxValue) . "</td>";
        $html .= "<td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>100%</td>";
        $html .= "</tr>";

        $html .= "</tbody></table>";
        $html .= "</div>";

        return $html;
    }

    /**
     * Convertit les données en format compatible avec les graphiques SVG
     */
    public function prepareDataForSVG($data, $labelField1, $labelField2, $valueField)
    {
        $preparedData = [];

        foreach ($data as $item) {
            $label = ($item->$labelField1 ?? '') . ' - ' . ($item->$labelField2 ?? '');
            $preparedData[] = [
                'label' => $label,
                'value' => (float)($item->$valueField ?? 0)
            ];
        }

        return $preparedData;
    }

    /**
     * Génère des graphiques PNG identiques à Chart.js (pour PDF)
     */
    public function generateChartImagesPNG($donnees)
    {
        $chartImages = [];

        try {
            // 1. Graphique des bénéficiaires (Pie) - Style Chart.js
            if (!empty($donnees['beneficiaires_par_filiation_produit'])) {
                $chartImages['beneficiaires'] = $this->generatePieChartPNG(
                    $donnees['beneficiaires_par_filiation_produit'],
                    'libfiliation',
                    'libprod',
                    'nombre_beneficiaires',
                    'Bénéficiaires par filiation et produit'
                );
            }

            // 2. Graphique des bénéficiaires ayant consommé (Bar) - Style Chart.js
            if (!empty($donnees['beneficiaires_ayant_consomme'])) {
                $chartImages['beneficiaires_ayant_consomme'] = $this->generateBarChartPNG(
                    array_slice($donnees['beneficiaires_ayant_consomme'], 0, 20),
                    'libfiliation',
                    'libprod',
                    'nombre_beneficiaires',
                    'Bénéficiaires ayant consommé'
                );
            }

            // 3. Graphique des consommations (Bar) - Style Chart.js
            if (!empty($donnees['consommations_par_famille_produit'])) {
                $chartImages['consommations'] = $this->generateBarChartPNG(
                    $donnees['consommations_par_famille_produit'],
                    'libfiliation',
                    'libprod',
                    'montant_total',
                    'Consommations par famille et produit',
                    'FCFA'
                );
            }

        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération des images PNG: ' . $e->getMessage());
        }

        return $chartImages;
    }

    /**
     * Génère un graphique PNG en secteurs identique à Chart.js
     */
    private function generatePieChartPNG($data, $labelField1, $labelField2, $valueField, $title)
    {
        // Préparer les données
        $preparedData = $this->prepareDataForSVG($data, $labelField1, $labelField2, $valueField);

        // Créer le HTML du graphique
        $html = $this->generatePieHTML($preparedData, $title, 800, 600);

        // Convertir en image PNG
        return $this->convertHTMLToPNG($html, 'pie_chart');
    }

    /**
     * Génère un graphique PNG en barres identique à Chart.js
     */
    private function generateBarChartPNG($data, $labelField1, $labelField2, $valueField, $title, $unit = '')
    {
        // Préparer les données
        $preparedData = $this->prepareDataForSVG($data, $labelField1, $labelField2, $valueField);

        // Créer le HTML du graphique
        $html = $this->generateBarHTML($preparedData, $title, 800, 600);

        // Convertir en image PNG
        return $this->convertHTMLToPNG($html, 'bar_chart');
    }

    /**
     * Convertit le HTML d'un graphique en image PNG
     */
    private function convertHTMLToPNG($html, $chartType)
    {
        try {
            // Créer un fichier HTML temporaire
            $tempHtmlFile = storage_path('app/temp_' . $chartType . '_' . uniqid() . '.html');
            $tempImageFile = storage_path('app/temp_' . $chartType . '_' . uniqid() . '.png');

            // Créer le HTML complet avec styles
            $fullHtml = $this->createCompleteHTML($html);
            file_put_contents($tempHtmlFile, $fullHtml);

            // Utiliser wkhtmltopdf ou une alternative pour convertir en PNG
            $pngData = $this->convertHTMLToPNGWithTool($tempHtmlFile, $tempImageFile);

            // Nettoyer les fichiers temporaires
            if (file_exists($tempHtmlFile)) unlink($tempHtmlFile);
            if (file_exists($tempImageFile)) unlink($tempImageFile);

            return $pngData;

        } catch (\Exception $e) {
            Log::error('Erreur conversion HTML vers PNG: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Crée un HTML complet avec styles pour la conversion
     */
    private function createCompleteHTML($chartHtml)
    {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Graphique</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: white;
        }
        .chart-wrapper {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="chart-wrapper">
        ' . $chartHtml . '
    </div>
</body>
</html>';
    }

    /**
     * Convertit HTML en PNG en utilisant un outil externe
     */
    private function convertHTMLToPNGWithTool($htmlFile, $imageFile)
    {
        // Méthode 1: Utiliser wkhtmltopdf si disponible
        if ($this->isWkhtmltopdfAvailable()) {
            return $this->convertWithWkhtmltopdf($htmlFile, $imageFile);
        }

        // Méthode 2: Utiliser Puppeteer si disponible
        if ($this->isPuppeteerAvailable()) {
            return $this->convertWithPuppeteer($htmlFile, $imageFile);
        }

        // Méthode 3: Fallback vers HTML avec base64 (pour test)
        return $this->createFallbackImage($htmlFile);
    }

    /**
     * Vérifie si wkhtmltopdf est disponible
     */
    private function isWkhtmltopdfAvailable()
    {
        $output = shell_exec('which wkhtmltopdf 2>/dev/null');
        return !empty($output);
    }

    /**
     * Convertit avec wkhtmltopdf
     */
    private function convertWithWkhtmltopdf($htmlFile, $imageFile)
    {
        $command = "wkhtmltopdf --page-size A4 --image-quality 100 --image-format png --disable-smart-shrinking --zoom 1.0 '{$htmlFile}' '{$imageFile}' 2>/dev/null";
        exec($command);

        if (file_exists($imageFile)) {
            $imageData = file_get_contents($imageFile);
            return 'data:image/png;base64,' . base64_encode($imageData);
        }

        return null;
    }

    /**
     * Vérifie si Puppeteer est disponible
     */
    private function isPuppeteerAvailable()
    {
        return file_exists(base_path('node_modules/puppeteer'));
    }

    /**
     * Convertit avec Puppeteer
     */
    private function convertWithPuppeteer($htmlFile, $imageFile)
    {
        $script = base_path('puppeteer/convert-chart-to-png.js');

        if (file_exists($script)) {
            $command = "node {$script} '{$htmlFile}' '{$imageFile}' 2>/dev/null";
            exec($command);

            if (file_exists($imageFile)) {
                $imageData = file_get_contents($imageFile);
                return 'data:image/png;base64,' . base64_encode($imageData);
            }
        }

        return null;
    }

    /**
     * Crée une image de fallback (pour test)
     */
    private function createFallbackImage($htmlFile)
    {
        // Créer une image simple avec les données du graphique
        $html = file_get_contents($htmlFile);

        // Extraire les informations du graphique
        if (preg_match('/<h3[^>]*>(.*?)<\/h3>/', $html, $matches)) {
            $title = $matches[1];
        } else {
            $title = 'Graphique';
        }

        // Créer une image PNG simple avec GD
        if (extension_loaded('gd')) {
            return $this->createSimplePNGWithGD($title);
        }

        return null;
    }

    /**
     * Crée une image PNG simple avec GD
     */
    private function createSimplePNGWithGD($title)
    {
        $width = 800;
        $height = 400;

        $image = imagecreate($width, $height);

        // Couleurs
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $blue = imagecolorallocate($image, 52, 152, 219);

        // Fond blanc
        imagefill($image, 0, 0, $white);

        // Bordure
        imagerectangle($image, 0, 0, $width-1, $height-1, $blue);

        // Titre
        $fontSize = 5;
        $titleWidth = strlen($title) * imagefontwidth($fontSize);
        $titleX = ($width - $titleWidth) / 2;
        $titleY = 50;

        imagestring($image, $fontSize, $titleX, $titleY, $title, $black);

        // Message
        $message = "Graphique genere - Compatible PDF";
        $messageWidth = strlen($message) * imagefontwidth($fontSize);
        $messageX = ($width - $messageWidth) / 2;
        $messageY = 100;

        imagestring($image, $fontSize, $messageX, $messageY, $message, $blue);

        // Capturer l'image
        ob_start();
        imagepng($image);
        $imageData = ob_get_contents();
        ob_end_clean();

        imagedestroy($image);

        return 'data:image/png;base64,' . base64_encode($imageData);
    }
}
