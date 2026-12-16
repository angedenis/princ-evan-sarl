<?php
/**
 * Test des graphiques des pathologies
 * Ce fichier permet de tester l'affichage des graphiques pour :
 * - getPathologiesAssuresPrincipaux
 * - getPathologiesBeneficiaires
 */

// Données de test pour les pathologies des assurés principaux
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
    ],
    (object)[
        'libtypat' => 'Diabète',
        'nombre_assures' => 12,
        'nombre_pathologies' => 18
    ],
    (object)[
        'libtypat' => 'Hypertension',
        'nombre_assures' => 20,
        'nombre_pathologies' => 25
    ]
];

// Données de test pour les pathologies des bénéficiaires
$pathologies_beneficiaires = [
    (object)[
        'libfiliation' => 'Conjoint',
        'nombre_beneficiaires' => 45,
        'nombre_pathologies' => 67
    ],
    (object)[
        'libfiliation' => 'Enfant 1',
        'nombre_beneficiaires' => 38,
        'nombre_pathologies' => 52
    ],
    (object)[
        'libfiliation' => 'Enfant 2',
        'nombre_beneficiaires' => 42,
        'nombre_pathologies' => 58
    ],
    (object)[
        'libfiliation' => 'Enfant 3',
        'nombre_beneficiaires' => 35,
        'nombre_pathologies' => 48
    ]
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test des Graphiques des Pathologies</title>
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
        .chart-section {
            margin: 30px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .chart-title {
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 15px;
            text-align: center;
        }
        .chart-container {
            position: relative;
            height: 400px;
            margin: 20px 0;
        }
        .data-info {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .data-info h4 {
            margin: 0 0 10px 0;
            color: #34495e;
        }
        .data-info p {
            margin: 5px 0;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; color: #2c3e50;">Test des Graphiques des Pathologies</h1>

        <!-- Section Pathologies des Assurés Principaux -->
        <div class="chart-section">
            <h2 class="chart-title">Pathologies des Assurés Principaux</h2>

            <div class="data-info">
                <h4>Données de test :</h4>
                <?php foreach($pathologies_assures_principaux as $item): ?>
                    <p><strong><?= $item->libtypat ?>:</strong> <?= $item->nombre_assures ?> assurés, <?= $item->nombre_pathologies ?> pathologies</p>
                <?php endforeach; ?>
            </div>

            <div class="chart-container">
                <canvas id="chartPathologiesAssuresPrincipaux"></canvas>
            </div>
        </div>

        <!-- Section Pathologies des Bénéficiaires -->
        <div class="chart-section">
            <h2 class="chart-title">Pathologies des Bénéficiaires</h2>

            <div class="data-info">
                <h4>Données de test :</h4>
                <?php foreach($pathologies_beneficiaires as $item): ?>
                    <p><strong><?= $item->libfiliation ?>:</strong> <?= $item->nombre_beneficiaires ?> bénéficiaires, <?= $item->nombre_pathologies ?> pathologies</p>
                <?php endforeach; ?>
            </div>

            <div class="chart-container">
                <canvas id="chartPathologiesBeneficiaires"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Données PHP converties en JavaScript
        var dataPathologiesAssures = <?= json_encode($pathologies_assures_principaux) ?>;
        var dataPathologiesBeneficiaires = <?= json_encode($pathologies_beneficiaires) ?>;

        // Graphique des pathologies des assurés principaux (Doughnut)
        if (dataPathologiesAssures.length > 0) {
            var labelsAssures = dataPathologiesAssures.map(function(it){
                return it.libtypat || 'Non classé';
            });
            var valuesAssures = dataPathologiesAssures.map(function(it){
                return Number(it.nombre_pathologies || 0);
            });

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
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                            'rgba(255, 159, 64, 0.8)',
                            'rgba(199, 199, 199, 0.8)',
                            'rgba(83, 102, 255, 0.8)',
                            'rgba(78, 252, 3, 0.8)',
                            'rgba(252, 3, 244, 0.8)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(199, 199, 199, 1)',
                            'rgba(83, 102, 255, 1)',
                            'rgba(78, 252, 3, 1)',
                            'rgba(252, 3, 244, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    var percentage = ((context.raw / total) * 100).toFixed(1);
                                    return context.label + ': ' + context.raw + ' pathologies (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Graphique des pathologies des bénéficiaires (Bar)
        if (dataPathologiesBeneficiaires.length > 0) {
            var labelsBeneficiaires = dataPathologiesBeneficiaires.map(function(it){
                return it.libfiliation || 'Non classé';
            });
            var valuesBeneficiaires = dataPathologiesBeneficiaires.map(function(it){
                return Number(it.nombre_pathologies || 0);
            });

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
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Filiation'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.raw + ' pathologies';
                                }
                            }
                        }
                    }
                }
            });
        }

        console.log('Graphiques des pathologies chargés avec succès !');
    </script>
</body>
</html>
