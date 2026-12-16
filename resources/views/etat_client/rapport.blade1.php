<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport + Facture - {{ $client->nomcli }}</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
        }

        /* === PAGE DE GARDE === */
        .cover-page {
            width: 800px;
            height: 1100px;
            background: #fff;
            margin: 40px auto;
            position: relative;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .cover-header {
            background: #0a2342;
            height: 250px;
            padding: 20px;
            color: #fff;
            position: relative;
        }

        .cover-header .logo {
            width: 60px;
            margin-bottom: 10px;
        }

        .cover-header .slogan {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .cover-photo {
            position: absolute;
            top: 150px;
            left: 50%;
            transform: translateX(-50%);
            width: 350px;
            height: 350px;
            border-radius: 50%;
            border: 10px solid #fff;
            overflow: hidden;
            z-index: 2;
        }

        .cover-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .shape {
            position: absolute;
            border-radius: 20px;
            transform: rotate(30deg);
        }

        .shape.blue {
            width: 70px;
            height: 20px;
            background: #2563eb;
            bottom: 420px;
            left: 200px;
        }

        .shape.orange {
            width: 90px;
            height: 30px;
            background: #f59e0b;
            top: 430px;
            right: 220px;
        }

        .shape.circle-blue {
            width: 25px;
            height: 25px;
            background: #2563eb;
            border-radius: 50%;
            bottom: 380px;
            right: 240px;
        }

        .shape.circle-orange {
            width: 25px;
            height: 25px;
            background: #f59e0b;
            border-radius: 50%;
            top: 470px;
            left: 230px;
        }

        .cover-content {
            position: absolute;
            bottom: 100px;
            width: 100%;
            text-align: center;
            padding: 0 40px;
        }

        .cover-content h1 {
            font-size: 2.5rem;
            color: #0a2342;
            margin: 0;
        }

        .cover-content h2 {
            font-size: 5rem;
            color: #0a2342;
            margin: 10px 0;
            font-weight: 800;
        }

        .cover-content p {
            font-size: 1rem;
            color: #444;
            margin: 5px 0;
            line-height: 1.5;
        }

        .dots {
            margin-top: 15px;
            letter-spacing: 8px;
            font-size: 1.5rem;
            color: #0a2342;
        }

        /* === FACTURE === */
        .invoice {
            width: 800px;
            background: #fff;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            min-height: 1100px;
        }

        .invoice-header {
            display: flex;
            background: transparent;
            color: black;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .invoice-header .logo {
            width: 120px;
        }

        .invoice-header .info {
            display: flex;
            gap: 40px;
            font-size: 0.9rem;
        }

        .invoice-header .info div {
            line-height: 1.4;
        }


        .invoice1 {
            width: 800px;
            background: #fff;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            min-height: 1100px;
        }

        .invoice1-header {
            display: flex;
            background: transparent;
            color: black;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .invoice1-header .logo {
            width: 120px;
        }

        .invoice1-header .info {
            display: flex;
            gap: 40px;
            font-size: 0.9rem;
        }

        .invoice1-header .info div {
            line-height: 1.4;
        }


        .invoice2 {
            width: 800px;
            background: #fff;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            min-height: 1100px;
        }

        .invoice2-header {
            display: flex;
            background: transparent;
            color: black;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .invoice2-header .logo {
            width: 120px;
        }

        .invoice2-header .info {
            display: flex;
            gap: 40px;
            font-size: 0.9rem;
        }

        .invoice2-header .info div {
            line-height: 1.4;
        }

        .invoice3 {
            width: 800px;
            background: #fff;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            min-height: 1100px;
        }

        .invoice3-header {
            display: flex;
            background: transparent;
            color: black;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .invoice3-header .logo {
            width: 120px;
        }

        .invoice3-header .info {
            display: flex;
            gap: 40px;
            font-size: 0.9rem;
        }

        .invoice3-header .info div {
            line-height: 1.4;
        }

        .invoice4 {
            width: 800px;
            background: #fff;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            min-height: 1100px;
        }

        .invoice4-header {
            display: flex;
            background: transparent;
            color: black;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .invoice4-header .logo {
            width: 120px;
        }

        .invoice4-header .info {
            display: flex;
            gap: 40px;
            font-size: 0.9rem;
        }

        .invoice4-header .info div {
            line-height: 1.4;
        }


        .invoice5 {
            width: 800px;
            background: #fff;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            min-height: 1100px;
        }

        .invoice5-header {
            display: flex;
            background: transparent;
            color: black;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .invoice5-header .logo {
            width: 120px;
        }

        .invoice5-header .info {
            display: flex;
            gap: 40px;
            font-size: 0.9rem;
        }

        .invoice5-header .info div {
            line-height: 1.4;
        }


        table {
            width: 90%;
            border-collapse: collapse;
            margin-left: 5.7%;
        }

        thead {
            background: #fbbf24;
            color: #fff;
        }

        thead th {
            padding: 10px;
            text-align: left;
            font-size: 0.9rem;
        }

        tbody td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.9rem;
        }

        .payment, .totals {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            font-size: 0.9rem;
        }

        .payment {
            background: #e0f2fe;
            border-top: 2px solid #1d4ed8;
            border-bottom: 2px solid #1d4ed8;
        }

        .payments {
            background: #e0f2fe;
            border-top: 2px solid #1d4ed8;
            border-bottom: 2px solid #1d4ed8;
            text-align:center;
            width: 80%;
            margin-left: 75px;
            padding: 10px;
            border-radius: 15px;
            border-left: 2px solid #1d4ed8;
            border-right: 2px solid #1d4ed8;
        }

        .totals strong {
            font-size: 1.2rem;
            color: #1d4ed8;
        }

        .terms {
            padding: 20px;
            background: #f9fafb;
            font-size: 0.85rem;
            border-top: 1px solid #e5e7eb;
        }

        .terms h4 {
            margin-bottom: 8px;
            color: #1d4ed8;
        }

        .footer {
            background: #0a2342;
            padding: 15px;
            display: flex;
            justify-content: center;
            gap: 30px;
            color: #fff;
            font-size: 0.9rem;
            margin-top: auto;
        }


        /* === STYLE IMPRESSION === */
        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }

            body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .cover-page,
            .invoice {
                width: 100%;
                min-height: 100%;
                margin: 0;
                box-shadow: none !important;
                page-break-after: always;
                display: flex;
                flex-direction: column;
            }

            .invoice, .invoice1{
                width: 100%;
                min-height: 100%;
                margin: 0;
                box-shadow: none !important;
                page-break-after: always;
                display: flex;
                flex-direction: column;
            }

            .invoice1, .invoice2{
                width: 100%;
                min-height: 100%;
                margin: 0;
                box-shadow: none !important;
                page-break-after: always;
                display: flex;
                flex-direction: column;
            }

            .invoice2, .invoice3{
                width: 100%;
                min-height: 100%;
                margin: 0;
                box-shadow: none !important;
                page-break-after: always;
                display: flex;
                flex-direction: column;
            }

            .invoice3, .invoice4{
                width: 100%;
                min-height: 100%;
                margin: 0;
                box-shadow: none !important;
                page-break-after: always;
                display: flex;
                flex-direction: column;
            }

            .invoice4, .invoice5{
                width: 100%;
                min-height: 100%;
                margin: 0;
                box-shadow: none !important;
                page-break-after: always;
                display: flex;
                flex-direction: column;
            }

            .invoice
            {
                min-height: calc(297mm - 40mm);
            }

            .invoice1
            {
                min-height: calc(297mm - 40mm);
            }


            .invoice2
            {
                min-height: calc(297mm - 40mm);
            }


            .invoice3
            {
                min-height: calc(297mm - 40mm);
            }


            .invoice4
            {
                min-height: calc(297mm - 40mm);
            }


            .invoice5
            {
                min-height: calc(297mm - 40mm);
            }

            .footer {
                display: flex;
                margin-bottom: -264px;
                left: 0;
                height: 20px;
                width: 100%;
                background: #0a2342;
                color: #fff;
                border-top: 1px solid #ccc;
                padding: 10px 0;
            }
        }

        /* helpers to match legacy */
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .text-bold { font-weight: bold; }
        .chart-container { text-align: center; margin: 20px 0; page-break-inside: avoid; }
        .chart-image { max-width: 100%; height: auto; border: 1px solid #dee2e6; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .chart-loading { text-align: center; color: #6c757d; font-style: italic; padding: 20px; }
        .hidden { display: none; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function canvasToImage(canvasId, imageId, loadingId) {
            const canvas = document.getElementById(canvasId);
            const image = document.getElementById(imageId);
            const loading = document.getElementById(loadingId);
            if (canvas && image && loading) {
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

        function createChartAndConvert(canvasId, imageId, loadingId, chartData, chartType, chartOptions) {
            const canvas = document.getElementById(canvasId);
            if (canvas && chartData && chartData.length > 0) {
                try {
                    const chart = new Chart(canvas, {
                        type: chartType,
                        data: chartData,
                        options: chartOptions
                    });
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

        document.addEventListener('DOMContentLoaded', function() {
            try {
                var benefData = @json($donnees['beneficiaires_par_filiation_produit'] ?? []);
                if (benefData && benefData.length > 0) {
                    var labels = benefData.map(function(item) { return (item.libfiliation || '') + ' - ' + (item.libprod || ''); });
                    var values = benefData.map(function(item) { return Number(item.nombre_beneficiaires || 0); });
                    createChartAndConvert('chartBeneficiaires', 'chartBeneficiairesImage', 'chartBeneficiairesLoading', {
                                labels: labels,
                        datasets: [{ data: values, backgroundColor: labels.map(function(_, i) { return 'hsl(' + ((i * 37) % 360) + ', 70%, 60%)'; }) }]
                    }, 'pie', { responsive: true, maintainAspectRatio: false });
                }

                 var benefConsommeData = @json($donnees['beneficiaires_ayant_consomme'] ?? []);
                 if (benefConsommeData && benefConsommeData.length > 0) {
                    var labels2 = benefConsommeData.slice(0, 20).map(function(item) { return (item.libfiliation || '') + ' - ' + (item.libprod || ''); });
                    var values2 = benefConsommeData.slice(0, 20).map(function(item) { return Number(item.nombre_beneficiaires || 0); });
                    createChartAndConvert('chartBeneficiairesAyantConsomme', 'chartBeneficiairesAyantConsommeImage', 'chartBeneficiairesAyantConsommeLoading', {
                                 labels: labels2,
                        datasets: [{ data: values2, backgroundColor: 'rgba(231, 76, 60, 0.5)' }]
                    }, 'bar', { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } });
                }

                 var consommationsData = @json($donnees['consommations_par_famille_produit'] ?? []);
                 if (consommationsData && consommationsData.length > 0) {
                    var labels3 = consommationsData.map(function(item) { return (item.libfiliation || '') + ' - ' + (item.libprod || ''); });
                    var values3 = consommationsData.map(function(item) { return Number(item.montant_total || 0); });
                    createChartAndConvert('chartConsommations', 'chartConsommationsImage', 'chartConsommationsLoading', {
                                 labels: labels3,
                        datasets: [{ data: values3, backgroundColor: 'rgba(54, 162, 235, 0.6)' }]
                    }, 'bar', { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } });
                }
            } catch(e) {
                console.warn('Erreur graphiques:', e);
            }
        });
    </script>
</head>
<body>
    <!-- === PAGE DE GARDE === -->
    <div class="cover-page">
        <div class="cover-header">
        </div>
        <div class="cover-photo">
            <img src="{{ asset('img/personne-travaillant-html-sur-ordinateur.jpg') }}" alt="Photo principale">
        </div>
        <div class="shape blue"></div>
        <div class="shape orange"></div>
        <div class="shape circle-blue"></div>
        <div class="shape circle-orange"></div>
        <div class="cover-content">
            <h1>ETATS STATISTIQUES</h1>
            <h2>PÉRIODE</h2>
            <p>CLIENT : {{ $client->nomcli }}</p>
            <p>Période : {{ $date_debut }} au {{ $date_fin }}</p>
            <p>Date de génération : {{ date('d/m/Y H:i') }}</p>
            <img src="{{ asset('img/images__1_-removebg-preview.png') }}" alt="Logo">
        </div>
    </div>

    <!-- === FACTURE 1 === -->
    <div class="invoice">
        <div class="invoice-header">
            <img src="images__1_-removebg-preview.png" alt="Logo" class="logo">
            <div class="info">
                <div>
                    <strong>CLIENT:</strong><br>
                    {{ $client->nomcli }}
                </div>
            </div>
        </div>
        <div class="payments">
            <div>
                <strong>NOMBRE DE BENEFICIAIRES ET DE CONSOMMATIONS PAR FILIATION</strong><br>
            </div>
        </div><br>
        @if(!empty($donnees['beneficiaires_par_filiation_produit']))
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>FILIATION</th>
                    <th>PRODUIT</th>
                    <th>NOMBRE DE BENEFICIAIRES</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees['beneficiaires_par_filiation_produit'] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->libfiliation }}</td>
                    <td>{{ $item->libprod }}</td>
                    <td>{{ $item->nombre_beneficiaires }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="chart-container mt-3">
            <div id="chartBeneficiairesLoading" class="chart-loading">Génération du graphique en cours...</div>
            <canvas id="chartBeneficiaires" height="220" class="hidden"></canvas>
            <img id="chartBeneficiairesImage" class="chart-image hidden" alt="Graphique des bénéficiaires">
        </div>
        @else
        <div class="payments">Aucune donnée disponible</div>
        @endif
        <div class="footer">
            <span>🌐 sogemadsante.com</span>
            <span>sogemadsante@hotmail.com</span>
            <span>+225 27 20 09 79</span>
        </div>
    </div>

    <!-- === FACTURE 2 === -->
    <div class="invoice1">
        <div class="invoice1-header">
            <img src="images__1_-removebg-preview.png" alt="Logo" class="logo">
            <div class="info">
                <div>
                    <strong>CLIENT:</strong><br>
                    {{ $client->nomcli }}
                </div>
            </div>
        </div>
        <div class="payments">
            <div>
                <strong>ETATS CUMULE DES FACTURES RECEPTIONNEES PAR PRESTATAIRES</strong><br>
            </div>
        </div><br>
        @if(!empty($donnees['cumul_factures_recues']))
        @php $cumul = $donnees['cumul_factures_recues'][0]; @endphp
        <div style="display:flex; gap:16px; width:90%; margin-left:5.7%;">
            <div style="flex:1; background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px; text-align:center;">
                <div style="color:#1d4ed8; font-size:24px; font-weight:700;">{{ $cumul->nombre_factures ?? 0 }}</div>
                <div>Nombre de factures</div>
            </div>
            <div style="flex:1; background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px; text-align:center;">
                <div style="color:#1d4ed8; font-size:24px; font-weight:700;">{{ number_format($cumul->montant_total ?? 0, 0, ',', ' ') }} FCFA</div>
                <div>Montant total</div>
            </div>
            <div style="flex:1; background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px; text-align:center;">
                <div style="color:#1d4ed8; font-size:24px; font-weight:700;">{{ number_format($cumul->montant_moyen ?? 0, 0, ',', ' ') }} FCFA</div>
                <div>Montant moyen</div>
            </div>
        </div>
        @else
        <div class="payments">Aucune facture reçue pour cette période</div>
        @endif

        <br>
        <div class="payments">
            <div>
                <strong>ETAT DES FACTURES RECUES MOIS/MOIS</strong><br>
            </div>
        </div><br>
        @if(!empty($donnees['etat_factures_mois_mois']))
        <table>
            <thead>
                <tr>
                    <th>MOIS</th>
                    <th class="text-center">NOMBRE DE FACTURES</th>
                    <th class="text-end">MONTANT TOTAL</th>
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
        <div class="payments">Aucune donnée disponible</div>
        @endif

        <div class="footer">
            <span>🌐 sogemadsante.com</span>
            <span>sogemadsante@hotmail.com</span>
            <span>+225 27 20 09 79</span>
        </div>
    </div>

    <!-- === FACTURE 3 === -->
    <div class="invoice2">
        <div class="invoice2-header">
            <img src="images__1_-removebg-preview.png" alt="Logo" class="logo">
            <div class="info">
                <div>
                    <strong>CLIENT:</strong><br>
                    {{ $client->nomcli }}
                </div>
            </div>
        </div>
        <div class="payments">
            <div>
                <strong>ETAT DES VENTILATIONS DES ACTES MEDICAUX</strong><br>
            </div>
        </div><br>
        @if(!empty($donnees['consommations_par_famille_produit']))
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>FILIATION</th>
                    <th>PRODUIT</th>
                    <th class="text-end">MONTANT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees['consommations_par_famille_produit'] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->libfiliation }}</td>
                    <td>{{ $item->libprod }}</td>
                    <td class="text-end">{{ number_format($item->montant_total, 0, ',', ' ') }} FCFA</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="chart-container mt-3">
            <div id="chartConsommationsLoading" class="chart-loading">Génération du graphique en cours...</div>
            <canvas id="chartConsommations" height="220" class="hidden"></canvas>
            <img id="chartConsommationsImage" class="chart-image hidden" alt="Graphique des consommations">
        </div>
        @else
        <div class="payments">Aucune donnée disponible</div>
        @endif

        <div class="footer">
            <span>🌐 sogemadsante.com</span>
            <span>sogemadsante@hotmail.com</span>
            <span>+225 27 20 09 79</span>
        </div>
    </div>

    <!-- === FACTURE 4 === -->
    <div class="invoice3">
        <div class="invoice3-header">
            <img src="images__1_-removebg-preview.png" alt="Logo" class="logo">
            <div class="info">
                <div>
                    <strong>CLIENT:</strong><br>
                    {{ $client->nomcli }}
                </div>
            </div>
        </div>
        <div class="payments">
            <div>
                <strong>ETATS GLOBAL DES CONSOMMATIONS PAR FAMILLE</strong><br>
            </div>
        </div><br>
        <div style="text-align: center;">
            <strong>PRODUIT :</strong><br>
        </div>
        <div class="payments">Aucune donnée disponible</div>
        <div class="footer">
            <span>🌐 sogemadsante.com</span>
            <span>sogemadsante@hotmail.com</span>
            <span>+225 27 20 09 79</span>
        </div>
    </div>

    <!-- === FACTURE 5 === -->
    <div class="invoice4">
        <div class="invoice4-header">
            <img src="images__1_-removebg-preview.png" alt="Logo" class="logo">
            <div class="info">
                <div>
                    <strong>CLIENT:</strong><br>
                    {{ $client->nomcli }}
                </div>
            </div>
        </div>
        <div class="payments">
            <div>
                <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES ASSURES PRINCIPAUX</strong><br>
            </div>
        </div><br>
        <div style="text-align: center;">
            <strong>PRODUIT :</strong><br>
        </div>
        <div class="payments">Aucune donnée disponible</div>
        <div class="footer">
            <span>🌐 sogemadsante.com</span>
            <span>sogemadsante@hotmail.com</span>
            <span>+225 27 20 09 79</span>
        </div>
    </div>

    <!-- === FACTURE 6 === -->
    <div class="invoice5">
        <div class="invoice5-header">
            <img src="images__1_-removebg-preview.png" alt="Logo" class="logo">
            <div class="info">
                <div>
                    <strong>CLIENT:</strong><br>
                    {{ $client->nomcli }}
                </div>
            </div>
        </div>
        <div class="payments">
            <div>
                <strong>ETAT DE CONSOMMATIONS PAR PATHOLOGIES DES BENEFICIAIRES</strong><br>
            </div>
        </div><br>
        <div style="text-align: center;">
            <strong>PRODUIT :</strong><br>
        </div>
        <div class="payments">Aucune donnée disponible</div>
        <div class="footer">
            <span>🌐 sogemadsante.com</span>
            <span>sogemadsante@hotmail.com</span>
            <span>+225 27 20 09 79</span>
        </div>
    </div>
</body>
</html>
