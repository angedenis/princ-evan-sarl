<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Prestataires - {{ $matricule }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #0066cc;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .info-section {
            margin-bottom: 20px;
            background-color: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
        }
        .info-section p {
            margin: 5px 0;
            font-size: 11px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        .prestataires-list {
            margin-top: 20px;
        }
        .prestataires-list h2 {
            color: #0066cc;
            font-size: 16px;
            margin-bottom: 15px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        .prestataire-item {
            margin-bottom: 15px;
            padding: 10px;
            border-left: 3px solid #0066cc;
            background-color: #fafafa;
        }
        .prestataire-item p {
            margin: 3px 0;
            font-size: 11px;
        }
        .prestataire-nom {
            font-weight: bold;
            color: #0066cc;
            font-size: 12px;
        }
        .prestataire-spec {
            color: #666;
            font-style: italic;
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table thead {
            background-color: #0066cc;
            color: white;
        }
        table th {
            padding: 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
        }
        table td {
            padding: 6px 8px;
            font-size: 10px;
            border-bottom: 1px solid #ddd;
        }
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Liste des Prestataires</h1>
        <p>Réseau de soins - Imprimer le {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="info-section">
        <p>
            <span class="info-label">Matricule:</span>
            <strong>{{ $matricule }}</strong>
        </p>
        <p>
            <span class="info-label">Adhérent:</span>
            <strong>{{ $adherent->prenoms ?? '' }} {{ $adherent->nom ?? '' }}</strong>
        </p>
        <p>
            <span class="info-label">Produit:</span>
            <strong>{{ $produit->libprod ?? 'N/A' }}</strong>
        </p>
        <p>
            <span class="info-label">Nombre de prestataires:</span>
            <strong>{{ $prestataires->count() }}</strong>
        </p>
    </div>

    <div class="prestataires-list">
        <h2>Prestataires Disponibles</h2>

        @if($prestataires->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Nom du Prestataire</th>
                        <th>Ville</th>
                        <th>Commune</th>
                        <th>Téléphone</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prestataires as $presta)
                    <tr>
                        <td>
                            <strong> {{ $presta->nompresta ?? '' }}</strong>
                        </td>
                        <td>{{ $presta->ville ?? 'N/A' }}</td>
                        <td>{{ $presta->commune ?? 'N/A' }}</td>
                        <td>{{ $presta->tel ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #999; font-size: 11px;">Aucun prestataire disponible pour ce produit.</p>
        @endif
    </div>

    <div class="footer">
        <p>Document généré automatiquement par le système SOGEMAD</p>
        <p>Consulter votre réseau de prestataires avant de bénéficier de soins</p>
    </div>
</body>
</html>
