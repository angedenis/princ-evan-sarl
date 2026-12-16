<?php
/**
 * Fichier de diagnostic pour les graphiques des pathologies
 * Ce fichier permet d'identifier les problèmes d'affichage
 */

// Données de test
$pathologies_assures_principaux = [
    (object)[
        'libtypat' => 'Cardiovasculaire',
        'nombre_assures' => 15,
        'nombre_pathologies' => 23
    ],
    (object)[
        'libtypat' => 'Respiratoire',
        'nombre_assures' => 8,
        'nombre_pathologies' => 12
    ]
];

$pathologies_beneficiaires = [
    (object)[
        'libfiliation' => 'Conjoint',
        'nombre_beneficiaires' => 45,
        'nombre_pathologies' => 67
    ],
    (object)[
        'libfiliation' => 'Enfant',
        'nombre_beneficiaires' => 38,
        'nombre_pathologies' => 52
    ]
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic des Graphiques des Pathologies</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.3/chart.umd.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .debug-section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
            border: 2px dashed #ccc;
            padding: 10px;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .info {
            color: blue;
            font-weight: bold;
        }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 3px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; color: #2c3e50;">Diagnostic des Graphiques des Pathologies</h1>

        <!-- Section de diagnostic -->
        <div class="debug-section">
            <h3>🔍 Diagnostic des Données</h3>
            <div id="debug-data"></div>
        </div>

        <!-- Section de diagnostic Chart.js -->
        <div class="debug-section">
            <h3>📊 Diagnostic Chart.js</h3>
            <div id="debug-chartjs"></div>
        </div>

        <!-- Section de diagnostic DOM -->
        <div class="debug-section">
            <h3>🏗️ Diagnostic DOM</h3>
            <div id="debug-dom"></div>
        </div>

        <!-- Section des graphiques -->
        <div class="debug-section">
            <h3>📈 Test des Graphiques</h3>

            <h4>1. Graphique des Assurés Principaux (Doughnut)</h4>
            <div class="chart-container">
                <canvas id="chartPathologiesAssuresPrincipaux"></canvas>
            </div>

            <h4>2. Graphique des Bénéficiaires (Barres)</h4>
            <div class="chart-container">
                <canvas id="chartPathologiesBeneficiaires"></canvas>
            </div>
        </div>

        <!-- Section des erreurs -->
        <div class="debug-section">
            <h3>❌ Erreurs JavaScript</h3>
            <div id="debug-errors"></div>
        </div>
    </div>

    <script>
        // Variables globales pour le diagnostic
        window.debugInfo = {
            chartJsLoaded: false,
            domReady: false,
            dataAvailable: false,
            errors: []
        };

        // Fonction de diagnostic
        function logDebug(message, type = 'info') {
            const debugDiv = document.getElementById('debug-' + type);
            if (debugDiv) {
                const timestamp = new Date().toLocaleTimeString();
                debugDiv.innerHTML += `<div class="${type}">[${timestamp}] ${message}</div>`;
            }
            console.log(`[DEBUG] ${message}`);
        }

        // Vérification de Chart.js
        function checkChartJS() {
            if (typeof Chart !== 'undefined') {
                logDebug('✅ Chart.js est chargé avec succès', 'chartjs');
                window.debugInfo.chartJsLoaded = true;
                return true;
            } else {
                logDebug('❌ Chart.js n\'est pas chargé', 'chartjs');
                return false;
            }
        }

        // Vérification du DOM
        function checkDOM() {
            const canvas1 = document.getElementById('chartPathologiesAssuresPrincipaux');
            const canvas2 = document.getElementById('chartPathologiesBeneficiaires');

            if (canvas1 && canvas2) {
                logDebug('✅ Les éléments canvas sont présents dans le DOM', 'dom');
                window.debugInfo.domReady = true;
                return true;
            } else {
                logDebug('❌ Les éléments canvas sont manquants dans le DOM', 'dom');
                if (!canvas1) logDebug('❌ chartPathologiesAssuresPrincipaux manquant', 'dom');
                if (!canvas2) logDebug('❌ chartPathologiesBeneficiaires manquant', 'dom');
                return false;
            }
        }

        // Vérification des données
        function checkData() {
            const dataAssures = <?= json_encode($pathologies_assures_principaux) ?>;
            const dataBeneficiaires = <?= json_encode($pathologies_beneficiaires) ?>;

            logDebug(`📊 Données assurés principaux: ${dataAssures.length} éléments`, 'data');
            logDebug(`📊 Données bénéficiaires: ${dataBeneficiaires.length} éléments`, 'data');

            if (dataAssures.length > 0 && dataBeneficiaires.length > 0) {
                logDebug('✅ Données disponibles pour les graphiques', 'data');
                window.debugInfo.dataAvailable = true;
                return true;
            } else {
                logDebug('❌ Données insuffisantes pour les graphiques', 'data');
                return false;
            }
        }

        // Création des graphiques
        function createCharts() {
            try {
                // Vérifications préalables
                if (!checkChartJS()) {
                    logDebug('❌ Impossible de créer les graphiques: Chart.js manquant', 'errors');
                    return false;
                }

                if (!checkDOM()) {
                    logDebug('❌ Impossible de créer les graphiques: DOM non prêt', 'errors');
                    return false;
                }

                if (!checkData()) {
                    logDebug('❌ Impossible de créer les graphiques: données manquantes', 'errors');
                    return false;
                }

                logDebug('🚀 Création des graphiques...', 'info');

                // Données PHP
                var dataPathologiesAssures = <?= json_encode($pathologies_assures_principaux) ?>;
                var dataPathologiesBeneficiaires = <?= json_encode($pathologies_beneficiaires) ?>;

                // Graphique 1: Assurés principaux
                var labelsAssures = dataPathologiesAssures.map(function(it){
                    return it.libtypat || 'Non classé';
                });
                var valuesAssures = dataPathologiesAssures.map(function(it){
                    return Number(it.nombre_pathologies || 0);
                });

                logDebug(`📊 Création du graphique doughnut avec ${labelsAssures.length} labels`, 'info');

                new Chart(document.getElementById('chartPathologiesAssuresPrincipaux'), {
                    type: 'doughnut',
                    data: {
                        labels: labelsAssures,
                        datasets: [{
                            label: 'Nombre de pathologies',
                            data: valuesAssures,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.8)',
                                'rgba(54, 162, 235, 0.8)',
                                'rgba(255, 206, 86, 0.8)',
                                'rgba(75, 192, 192, 0.8)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right'
                            }
                        }
                    }
                });

                logDebug('✅ Graphique des assurés principaux créé avec succès', 'success');

                // Graphique 2: Bénéficiaires
                var labelsBeneficiaires = dataPathologiesBeneficiaires.map(function(it){
                    return it.libfiliation || 'Non classé';
                });
                var valuesBeneficiaires = dataPathologiesBeneficiaires.map(function(it){
                    return Number(it.nombre_pathologies || 0);
                });

                logDebug(`📊 Création du graphique barres avec ${labelsBeneficiaires.length} labels`, 'info');

                new Chart(document.getElementById('chartPathologiesBeneficiaires'), {
                    type: 'bar',
                    data: {
                        labels: labelsBeneficiaires,
                        datasets: [{
                            label: 'Nombre de pathologies',
                            data: valuesBeneficiaires,
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 2,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Nombre de pathologies'
                                }
                            }
                        }
                    }
                });

                logDebug('✅ Graphique des bénéficiaires créé avec succès', 'success');
                return true;

            } catch (error) {
                logDebug(`❌ Erreur lors de la création des graphiques: ${error.message}`, 'errors');
                console.error('Erreur complète:', error);
                return false;
            }
        }

        // Gestionnaire d'erreurs global
        window.addEventListener('error', function(e) {
            logDebug(`❌ Erreur JavaScript: ${e.message}`, 'errors');
            window.debugInfo.errors.push(e.message);
        });

        // Attendre que le DOM soit chargé
        document.addEventListener('DOMContentLoaded', function() {
            logDebug('🏗️ DOM chargé, début du diagnostic...', 'info');

            // Attendre un peu pour s'assurer que tout est prêt
            setTimeout(function() {
                createCharts();
            }, 100);
        });

        // Diagnostic au chargement de la page
        window.addEventListener('load', function() {
            logDebug('📄 Page complètement chargée', 'info');

            // Vérifications finales
            setTimeout(function() {
                logDebug('🔍 Diagnostic final...', 'info');

                if (window.debugInfo.chartJsLoaded && window.debugInfo.domReady && window.debugInfo.dataAvailable) {
                    logDebug('🎉 Tous les composants sont prêts !', 'success');
                } else {
                    logDebug('⚠️ Certains composants ne sont pas prêts', 'errors');
                }
            }, 500);
        });

        // Affichage des informations de debug
        document.addEventListener('DOMContentLoaded', function() {
            const debugData = document.getElementById('debug-data');
            if (debugData) {
                debugData.innerHTML = `
                    <h4>Données PHP:</h4>
                    <pre><?= json_encode($pathologies_assures_principaux, JSON_PRETTY_PRINT) ?></pre>
                    <h4>Données bénéficiaires:</h4>
                    <pre><?= json_encode($pathologies_beneficiaires, JSON_PRETTY_PRINT) ?></pre>
                `;
            }
        });
    </script>
</body>
</html>
