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

        .chart-title {
            color: #2c3e50;
            font-size: 14pt;
            font-weight: bold;
            margin: 15px 0 10px 0;
            text-align: center;
        }
    </style>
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
        @if(isset($chartImages['beneficiaires']))
            <div class="chart-container">
                <div class="chart-title">Graphique des Bénéficiaires par Filiation et Produit</div>
                <img src="{{ $chartImages['beneficiaires'] }}" alt="Graphique des bénéficiaires" class="chart-image">
            </div>
        @endif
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
        @if(isset($chartImages['beneficiaires_ayant_consomme']))
            <div class="chart-container">
                <div class="chart-title">Graphique des Bénéficiaires Ayant Consommé</div>
                <img src="{{ $chartImages['beneficiaires_ayant_consomme'] }}" alt="Graphique des bénéficiaires ayant consommé" class="chart-image">
            </div>
        @endif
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
        @if(isset($chartImages['consommations']))
            <div class="chart-container">
                <div class="chart-title">Graphique des Consommations par Famille et Produit</div>
                <img src="{{ $chartImages['consommations'] }}" alt="Graphique des consommations" class="chart-image">
            </div>
        @endif
    @else
        <div class="no-data">Aucune donnée disponible</div>
    @endif
</body>
</html>
