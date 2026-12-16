const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

/**
 * Script pour convertir un fichier HTML en image PNG
 * Usage: node convert-chart-to-png.js <fichier_html> <fichier_png>
 */

async function convertHTMLToPNG(htmlFile, pngFile) {
    let browser;

    try {
        // Vérifier les arguments
        if (process.argv.length < 4) {
            console.error('Usage: node convert-chart-to-png.js <fichier_html> <fichier_png>');
            process.exit(1);
        }

        const htmlFilePath = process.argv[2];
        const pngFilePath = process.argv[3];

        // Vérifier que le fichier HTML existe
        if (!fs.existsSync(htmlFilePath)) {
            console.error(`Fichier HTML introuvable: ${htmlFilePath}`);
            process.exit(1);
        }

        // Lancer le navigateur
        browser = await puppeteer.launch({
            headless: true,
            args: [
                '--no-sandbox',
                '--disable-setuid-sandbox',
                '--disable-dev-shm-usage',
                '--disable-accelerated-2d-canvas',
                '--no-first-run',
                '--no-zygote',
                '--disable-gpu'
            ]
        });

        const page = await browser.newPage();

        // Configuration de la page
        await page.setViewport({
            width: 1200,
            height: 800,
            deviceScaleFactor: 2 // Haute résolution
        });

        // Charger le fichier HTML
        const htmlContent = fs.readFileSync(htmlFilePath, 'utf8');
        await page.setContent(htmlContent, {
            waitUntil: 'networkidle0'
        });

        // Attendre que le contenu soit chargé
        await page.waitForTimeout(1000);

        // Capturer la page en PNG
        await page.screenshot({
            path: pngFilePath,
            type: 'png',
            fullPage: true,
            quality: 100
        });

        console.log(`Graphique converti avec succès: ${pngFilePath}`);

        // Vérifier que le fichier a été créé
        if (fs.existsSync(pngFilePath)) {
            const stats = fs.statSync(pngFilePath);
            console.log(`Taille du fichier PNG: ${(stats.size / 1024).toFixed(2)} KB`);
        }

    } catch (error) {
        console.error('Erreur lors de la conversion:', error.message);
        process.exit(1);
    } finally {
        if (browser) {
            await browser.close();
        }
    }
}

// Fonction principale
async function main() {
    try {
        await convertHTMLToPNG();
    } catch (error) {
        console.error('Erreur fatale:', error);
        process.exit(1);
    }
}

// Exécuter si appelé directement
if (require.main === module) {
    main();
}

module.exports = { convertHTMLToPNG };
