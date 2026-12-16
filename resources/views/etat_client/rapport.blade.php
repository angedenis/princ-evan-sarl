<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport d'État Client - {{ $client->nomcli }}</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333;
        }

        .page-break {
            page-break-before: always;
        }

        .page-garde {
            text-align: center;
            padding: 100px 20px;
            border: 3px solid #2c3e50;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .page-garde h1 {
            color: #2c3e50;
            font-size: 28pt;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .page-garde h2 {
            color: #34495e;
            font-size: 20pt;
            margin-bottom: 40px;
        }

        .page-garde .info {
            font-size: 14pt;
            margin: 10px 0;
        }

        .section-title {
            color: #2c3e50;
            font-size: 16pt;
            font-weight: bold;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            margin: 25px 0 15px 0;
            page-break-after: avoid;
        }

        .section-number {
            background-color: #3498db;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            margin-right: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10pt;
        }

        th {
            background-color: #3498db;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #34495e;
        }

        td {
            padding: 6px 8px;
            border: 1px solid #3498db;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .text-bold {
            font-weight: bold;
        }

        .summary-card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 10px 0;
        }

        .summary-card h4 {
            color: #2c3e50;
            font-size: 24pt;
            margin: 0 0 10px 0;
            font-weight: bold;
        }

        .summary-card p {
            color: #6c757d;
            font-size: 12pt;
            margin: 0;
        }

        .no-data {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 20px;
            background-color: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 5px;
        }

        .chart-container {
            text-align: center;
            margin: 20px 0;
            page-break-inside: avoid;
        }

        .chart-image {
            max-width: 100%;
            height: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .chart-loading {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 20px;
        }

        .hidden {
            display: none;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
        <!-- Page de garde -->
        <div class="page-garde">
        <h1>Rapport d'État Client</h1>
            <h2>{{ $client->nomcli }}</h2>
            <div class="info">
            <p><strong>Période :</strong> {{ $date_debut }} au {{ $date_fin }}</p>
            <p><strong>Date de génération :</strong> {{ date('d/m/Y H:i') }}</p>
            </div>
        </div>

    <div class="page-break"></div>

        <!-- 1. Nombre de bénéficiaires par filiation par produit -->
        <div class="section-title">
            <span class="section-number">1</span>
            Nombre de bénéficiaires par filiation par produit
        </div>

        @if(!empty($donnees['beneficiaires_par_filiation_produit']))
            <table>
                <thead>
                    <tr>
                    <th>N°</th>
                        <th>Filiation</th>
                        <th>Produit</th>
                        <th class="text-center">Nombre de bénéficiaires</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees['beneficiaires_par_filiation_produit'] as $item)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->libfiliation }}</td>
                            <td>{{ $item->libprod }}</td>
                            <td class="text-center text-bold">{{ $item->nombre_beneficiaires }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Graphique des bénéficiaires par filiation par produit -->
            <div class="chart-container mt-3">
            <div id="chartBeneficiairesLoading" class="chart-loading">
                Génération du graphique en cours...
            </div>
            <canvas id="chartBeneficiaires" height="220" class="hidden"></canvas>
            <img id="chartBeneficiairesImage" class="chart-image hidden" alt="Graphique des bénéficiaires">
            </div>
        @else
            <div class="no-data">Aucune donnée disponible</div>
        @endif

        <div class="page-break"></div>

        <!-- 2. Nombre de bénéficiaires par filiation par produit ayant consommé -->
        <div class="section-title">
            <span class="section-number">2</span>
            Nombre de bénéficiaires par filiation par produit ayant consommé
        </div>

        @if(!empty($donnees['beneficiaires_ayant_consomme']))
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Filiation</th>
                        <th>Nom du bénéficiaire</th>
                        <th>Produit</th>
                        <th class="text-center">Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees['beneficiaires_ayant_consomme'] as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->libfiliation }}</td>
                            <td>{{ $item->nomassure }}</td>
                            <td>{{ $item->libprod }}</td>
                            <td class="text-center text-bold">{{ $item->nombre_beneficiaires }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Graphique des bénéficiaires ayant consommé -->
            <div class="chart-container mt-3">
            <div id="chartBeneficiairesAyantConsommeLoading" class="chart-loading">
                Génération du graphique en cours...
            </div>
            <canvas id="chartBeneficiairesAyantConsomme" height="220" class="hidden"></canvas>
            <img id="chartBeneficiairesAyantConsommeImage" class="chart-image hidden" alt="Graphique des bénéficiaires ayant consommé">
            </div>
        @else
            <div class="no-data">Aucune donnée disponible</div>
        @endif

        <!-- 3. Cumul des factures reçues -->
        <div class="section-title">
            <span class="section-number">3</span>
            Cumul des factures reçues
        </div>

        @if(!empty($donnees['cumul_factures_recues']))
            @php $cumul = $donnees['cumul_factures_recues'][0]; @endphp
            <div class="row" style="display: flex; justify-content: space-between;">
                <div class="summary-card" style="flex: 1; margin: 0 10px;">
                    <h4>{{ $cumul->nombre_factures ?? 0 }}</h4>
                    <p>Nombre de factures</p>
                </div>
                <div class="summary-card" style="flex: 1; margin: 0 10px;">
                    <h4>{{ number_format($cumul->montant_total ?? 0, 0, ',', ' ') }} FCFA</h4>
                    <p>Montant total</p>
                </div>
                <div class="summary-card" style="flex: 1; margin: 0 10px;">
                    <h4>{{ number_format($cumul->montant_moyen ?? 0, 0, ',', ' ') }} FCFA</h4>
                    <p>Montant moyen</p>
                </div>
            </div>
        @else
            <div class="no-data">Aucune facture reçue pour cette période</div>
        @endif

        <div class="page-break"></div>

        <!-- 4. État des factures reçues mois/mois -->
        <div class="section-title">
            <span class="section-number">4</span>
            État des factures reçues mois/mois
        </div>

        @if(!empty($donnees['etat_factures_mois_mois']))
            <table>
                <thead>
                    <tr>
                        <th>Mois</th>
                        <th class="text-center">Nombre de factures</th>
                        <th class="text-end">Montant total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees['etat_factures_mois_mois'] as $item)
                        <tr>
                        <td>{{ $item->mois }}</td>
                            <td class="text-center">{{ $item->nombre_factures }}</td>
                        <td class="text-end">{{ number_format($item->montant_total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">Aucune donnée disponible</div>
        @endif

    <div class="page-break"></div>

    <!-- 5. Consommations par famille par produit -->
        <div class="section-title">
            <span class="section-number">5</span>
        Consommations par famille par produit
        </div>

        @if(!empty($donnees['consommations_par_famille_produit']))
            <table>
                <thead>
                    <tr>
                    <th>N°</th>
                        <th>Filiation</th>
                        <th>Produit</th>
                        <th class="text-end">Montant total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees['consommations_par_famille_produit'] as $item)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->libfiliation }}</td>
                            <td>{{ $item->libprod }}</td>
                        <td class="text-end text-bold">{{ number_format($item->montant_total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Graphique des consommations par famille par produit -->
            <div class="chart-container mt-3">
            <div id="chartConsommationsLoading" class="chart-loading">
                Génération du graphique en cours...
            </div>
            <canvas id="chartConsommations" height="220" class="hidden"></canvas>
            <img id="chartConsommationsImage" class="chart-image hidden" alt="Graphique des consommations">
            </div>
        @else
            <div class="no-data">Aucune donnée disponible</div>
        @endif

    <script>
        // Fonction pour convertir un canvas en image base64
        function canvasToImage(canvasId, imageId, loadingId) {
            const canvas = document.getElementById(canvasId);
            const image = document.getElementById(imageId);
            const loading = document.getElementById(loadingId);

            if (canvas && image && loading) {
                // Attendre un peu pour que le graphique soit rendu
                setTimeout(() => {
                    try {
                        const dataURL = canvas.toDataURL('image/png');
                        image.src = dataURL;
                        image.classList.remove('hidden');
                        canvas.classList.add('hidden');
                        loading.classList.add('hidden');
                    } catch (e) {
                        console.error('Erreur conversion canvas:', e);
                        loading.textContent = 'Erreur lors de la génération du graphique';
                    }
                }, 1000);
            }
        }

        // Fonction pour créer un graphique et le convertir en image
        function createChartAndConvert(canvasId, imageId, loadingId, chartData, chartType, chartOptions) {
            const canvas = document.getElementById(canvasId);
            if (canvas && chartData && chartData.length > 0) {
                try {
                    const chart = new Chart(canvas, {
                        type: chartType,
                        data: chartData,
                        options: chartOptions
                    });

                    // Convertir en image après création
                    canvasToImage(canvasId, imageId, loadingId);
                } catch (e) {
                    console.error('Erreur création graphique:', e);
                    const loading = document.getElementById(loadingId);
                    if (loading) {
                        loading.textContent = 'Erreur lors de la création du graphique';
                    }
                }
            }
        }

        // Initialisation des graphiques quand la page est chargée
        document.addEventListener('DOMContentLoaded', function() {
            try {
                // Graphique des bénéficiaires
                var benefData = @json($donnees['beneficiaires_par_filiation_produit'] ?? []);
                if (benefData && benefData.length > 0) {
                        var labels = benefData.map(function(item) {
                            return (item.libfiliation || '') + ' - ' + (item.libprod || '');
                        });
                        var values = benefData.map(function(item) {
                            return Number(item.nombre_beneficiaires || 0);
                        });

                    createChartAndConvert(
                        'chartBeneficiaires',
                        'chartBeneficiairesImage',
                        'chartBeneficiairesLoading',
                        {
                                labels: labels,
                                datasets: [{
                                    data: values,
                                    backgroundColor: labels.map(function(_, i) {
                                        return 'hsl(' + ((i * 37) % 360) + ', 70%, 60%)';
                                    })
                                }]
                            },
                        'pie',
                        {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                    );
                                 }

                 // Graphique des bénéficiaires ayant consommé
                 var benefConsommeData = @json($donnees['beneficiaires_ayant_consomme'] ?? []);
                 if (benefConsommeData && benefConsommeData.length > 0) {
                         var labels2 = benefConsommeData.slice(0, 20).map(function(item) {
                             return (item.libfiliation || '') + ' - ' + (item.libprod || '');
                         });
                         var values2 = benefConsommeData.slice(0, 20).map(function(item) {
                             return Number(item.nombre_beneficiaires || 0);
                         });

                    createChartAndConvert(
                        'chartBeneficiairesAyantConsomme',
                        'chartBeneficiairesAyantConsommeImage',
                        'chartBeneficiairesAyantConsommeLoading',
                        {
                                 labels: labels2,
                                 datasets: [{
                                     data: values2,
                                     backgroundColor: 'rgba(231, 76, 60, 0.5)'
                                 }]
                             },
                        'bar',
                        {
                                 responsive: true,
                                 maintainAspectRatio: false,
                                 scales: { y: { beginAtZero: true } }
                             }
                    );
                 }

                 // Graphique des consommations par famille par produit
                 var consommationsData = @json($donnees['consommations_par_famille_produit'] ?? []);
                 if (consommationsData && consommationsData.length > 0) {
                         var labels3 = consommationsData.map(function(item) {
                             return (item.libfiliation || '') + ' - ' + (item.libprod || '');
                         });
                         var values3 = consommationsData.map(function(item) {
                             return Number(item.montant_total || 0);
                         });

                    createChartAndConvert(
                        'chartConsommations',
                        'chartConsommationsImage',
                        'chartConsommationsLoading',
                        {
                                 labels: labels3,
                                 datasets: [{
                                     data: values3,
                                     backgroundColor: 'rgba(54, 162, 235, 0.6)'
                                 }]
                             },
                        'bar',
                        {
                                 responsive: true,
                                 maintainAspectRatio: false,
                                 scales: { y: { beginAtZero: true } }
                             }
                    );
                 }

            } catch(e) {
                console.warn('Erreur graphiques:', e);
            }
        });
    </script>
</body>
</html>
