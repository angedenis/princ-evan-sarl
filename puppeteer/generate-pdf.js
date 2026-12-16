const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

class ChartImageGenerator {
    constructor() {
        this.browser = null;
        this.page = null;
    }

    async init() {
        this.browser = await puppeteer.launch({
            headless: true,
            args: ['--no-sandbox', '--disable-setuid-sandbox']
        });
        this.page = await this.browser.newPage();

        // Définir la taille de la fenêtre
        await this.page.setViewport({ width: 1200, height: 800 });
    }

    async generateChartImage(chartData, chartType, outputPath, options = {}) {
        try {
            // Créer une page HTML temporaire pour le graphique
            const htmlContent = this.createChartHTML(chartData, chartType, options);

            await this.page.setContent(htmlContent);

            // Attendre que Chart.js soit chargé et le graphique rendu
            await this.page.waitForFunction(() => {
                return typeof Chart !== 'undefined';
            }, { timeout: 10000 });

            // Attendre que le canvas soit rendu
            await this.page.waitForSelector('#chartCanvas', { timeout: 10000 });

            // Attendre un peu pour que le graphique soit complètement rendu
            await this.page.waitForTimeout(2000);

            // Capturer le canvas en image
            const canvas = await this.page.$('#chartCanvas');
            if (canvas) {
                await canvas.screenshot({
                    path: outputPath,
                    type: 'png'
                });
                console.log(`Graphique généré: ${outputPath}`);
                return true;
            }

            return false;
        } catch (error) {
            console.error(`Erreur lors de la génération du graphique: ${error.message}`);
            return false;
        }
    }

    createChartHTML(chartData, chartType, options = {}) {
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                }
            }
        };

        const mergedOptions = { ...defaultOptions, ...options };

        return `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Graphique</title>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <style>
                    body {
                        margin: 0;
                        padding: 20px;
                        font-family: Arial, sans-serif;
                    }
                    .chart-container {
                        width: 800px;
                        height: 400px;
                        margin: 0 auto;
                    }
                </style>
            </head>
            <body>
                <div class="chart-container">
                    <canvas id="chartCanvas"></canvas>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('chartCanvas').getContext('2d');
                        new Chart(ctx, {
                            type: '${chartType}',
                            data: ${JSON.stringify(chartData)},
                            options: ${JSON.stringify(mergedOptions)}
                        });
                    });
                </script>
            </body>
            </html>
        `;
    }

    async close() {
        if (this.browser) {
            await this.browser.close();
        }
    }
}

// Fonction pour générer tous les graphiques d'un rapport
async function generateReportCharts(reportData, outputDir) {
    const generator = new ChartImageGenerator();

    try {
        await generator.init();

        // Créer le dossier de sortie s'il n'existe pas
        if (!fs.existsSync(outputDir)) {
            fs.mkdirSync(outputDir, { recursive: true });
        }

        const charts = [];

        // 1. Graphique des bénéficiaires (Pie)
        if (reportData.beneficiaires_par_filiation_produit && reportData.beneficiaires_par_filiation_produit.length > 0) {
            const labels = reportData.beneficiaires_par_filiation_produit.map(item =>
                (item.libfiliation || '') + ' - ' + (item.libprod || '')
            );
            const values = reportData.beneficiaires_par_filiation_produit.map(item =>
                Number(item.nombre_beneficiaires || 0)
            );

            const chartData = {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: labels.map((_, i) => `hsl(${(i * 37) % 360}, 70%, 60%)`)
                }]
            };

            const success = await generator.generateChartImage(
                chartData,
                'pie',
                path.join(outputDir, 'chart_beneficiaires.png'),
                {
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                font: { size: 12 }
                            }
                        }
                    }
                }
            );

            if (success) {
                charts.push({
                    name: 'chart_beneficiaires.png',
                    type: 'pie',
                    title: 'Bénéficiaires par filiation et produit'
                });
            }
        }

        // 2. Graphique des bénéficiaires ayant consommé (Bar)
        if (reportData.beneficiaires_ayant_consomme && reportData.beneficiaires_ayant_consomme.length > 0) {
            const data = reportData.beneficiaires_ayant_consomme.slice(0, 20);
            const labels = data.map(item =>
                (item.libfiliation || '') + ' - ' + (item.libprod || '')
            );
            const values = data.map(item =>
                Number(item.nombre_beneficiaires || 0)
            );

            const chartData = {
                labels: labels,
                datasets: [{
                    label: 'Bénéficiaires ayant consommé',
                    data: values,
                    backgroundColor: 'rgba(231, 76, 60, 0.5)',
                    borderColor: 'rgba(231, 76, 60, 1)',
                    borderWidth: 1
                }]
            };

            const success = await generator.generateChartImage(
                chartData,
                'bar',
                path.join(outputDir, 'chart_beneficiaires_ayant_consomme.png'),
                {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: { size: 12 }
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 10 },
                                maxRotation: 45
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            );

            if (success) {
                charts.push({
                    name: 'chart_beneficiaires_ayant_consomme.png',
                    type: 'bar',
                    title: 'Bénéficiaires ayant consommé'
                });
            }
        }

        // 3. Graphique des consommations (Bar)
        if (reportData.consommations_par_famille_produit && reportData.consommations_par_famille_produit.length > 0) {
            const labels = reportData.consommations_par_famille_produit.map(item =>
                (item.libfiliation || '') + ' - ' + (item.libprod || '')
            );
            const values = reportData.consommations_par_famille_produit.map(item =>
                Number(item.montant_total || 0)
            );

            const chartData = {
                labels: labels,
                datasets: [{
                    label: 'Montant total (FCFA)',
                    data: values,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            };

            const success = await generator.generateChartImage(
                chartData,
                'bar',
                path.join(outputDir, 'chart_consommations.png'),
                {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: { size: 12 },
                                callback: function(value) {
                                    return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                                }
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 10 },
                                maxRotation: 45
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            );

            if (success) {
                charts.push({
                    name: 'chart_consommations.png',
                    type: 'bar',
                    title: 'Consommations par famille et produit'
                });
            }
        }

        return charts;

    } catch (error) {
        console.error('Erreur lors de la génération des graphiques:', error);
        return [];
    } finally {
        await generator.close();
    }
}

// Fonction pour intégrer les images dans le HTML du rapport
function integrateChartImages(htmlContent, charts, outputDir) {
    let modifiedHtml = htmlContent;

    charts.forEach(chart => {
        const imagePath = path.join(outputDir, chart.name);
        if (fs.existsSync(imagePath)) {
            // Lire l'image et la convertir en base64
            const imageBuffer = fs.readFileSync(imagePath);
            const base64Image = imageBuffer.toString('base64');
            const dataUrl = `data:image/png;base64,${base64Image}`;

            // Remplacer le canvas par l'image
            const canvasSelector = `chart${chart.name.replace('.png', '').replace(/_/g, '').replace('chart', '')}`;
            const imageSelector = `${canvasSelector}Image`;
            const loadingSelector = `${canvasSelector}Loading`;

            // Masquer le loading et le canvas, afficher l'image
            modifiedHtml = modifiedHtml.replace(
                new RegExp(`<div id="${loadingSelector}" class="chart-loading">[^<]*</div>`, 'g'),
                ''
            );
            modifiedHtml = modifiedHtml.replace(
                new RegExp(`<canvas id="${canvasSelector}"[^>]*class="[^"]*hidden[^"]*"[^>]*></canvas>`, 'g'),
                ''
            );
            modifiedHtml = modifiedHtml.replace(
                new RegExp(`<img id="${imageSelector}" class="chart-image hidden"`, 'g'),
                `<img id="${imageSelector}" class="chart-image" src="${dataUrl}"`
            );
        }
    });

    return modifiedHtml;
}

// Export des fonctions
module.exports = {
    ChartImageGenerator,
    generateReportCharts,
    integrateChartImages
};

// Exemple d'utilisation
if (require.main === module) {
    // Test avec des données d'exemple
    const testData = {
        beneficiaires_par_filiation_produit: [
            { libfiliation: 'Famille A', libprod: 'Produit 1', nombre_beneficiaires: 10 },
            { libfiliation: 'Famille B', libprod: 'Produit 2', nombre_beneficiaires: 15 },
            { libfiliation: 'Famille C', libprod: 'Produit 1', nombre_beneficiaires: 8 }
        ],
        beneficiaires_ayant_consomme: [
            { libfiliation: 'Famille A', libprod: 'Produit 1', nombre_beneficiaires: 7 },
            { libfiliation: 'Famille B', libprod: 'Produit 2', nombre_beneficiaires: 12 },
            { libfiliation: 'Famille C', libprod: 'Produit 1', nombre_beneficiaires: 5 }
        ],
        consommations_par_famille_produit: [
            { libfiliation: 'Famille A', libprod: 'Produit 1', montant_total: 150000 },
            { libfiliation: 'Famille B', libprod: 'Produit 2', montant_total: 250000 },
            { libfiliation: 'Famille C', libprod: 'Produit 1', montant_total: 100000 }
        ]
    };

    generateReportCharts(testData, './chart_images')
        .then(charts => {
            console.log('Graphiques générés:', charts);
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
}
