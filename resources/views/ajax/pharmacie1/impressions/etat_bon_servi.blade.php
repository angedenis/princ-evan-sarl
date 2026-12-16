@php
    $dateServi = $bon->Dateservi ?? $bon->dateservi ?? null;
    $heureServi = $bon->Heureservi ?? $bon->heureservi ?? $bon->timeServBon ?? null;
    $part_assure = isset($bon->mtbon, $bon->partsogemad) ? ($bon->mtbon - $bon->partsogemad) : null;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bon servi pharmacie</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #111827;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .container {
            padding: 16px 20px;
        }
        .header {
            display: flex;
            /*align-items: center;*/
            /*justify-content: space-between;*/
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .header img {
            width: 110px;
            height: 40px;
        }
        .title {
            text-align: center;
            font-weight: 700;
            font-size: 1.05rem;
            color: #0a3d62;
            margin: 10px 0 12px 0;
            background: #dfe6f3;
            padding: 6px 10px;
            border-radius: 6px;
            letter-spacing: 0.3px;
        }
        .grid {
            display: grid;
            /*grid-template-columns: 1fr 1fr;*/
            /*gap: 8px 16px;*/
            font-size: 0.92rem;
            margin-bottom: 10px;
        }
        .grid > div {
            display: flex;
            /*gap: 6px;*/
            /*align-items: baseline;*/
        }
        .label {
            color: #6b7280;
            font-weight: 600;
            min-width: 90px;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        th, td {
            border: 1px solid #9ca3af;
            padding: 6px 8px;
            font-size: 0.9rem;
        }
        th {
            background: #eef2ff;
            text-align: left;
            text-transform: uppercase;
            font-size: 0.82rem;
            letter-spacing: 0.3px;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .totals {
            margin-top: 10px;
            display: grid;
            /*grid-template-columns: 1fr 1fr 1fr;*/
            /*gap: 8px;*/
            font-size: 0.95rem;
        }
        .total-box {
            border: 1px solid #9ca3af;
            padding: 8px;
            border-radius: 6px;
            background: #f9fafb;
            text-align: center;
        }
        .total-box strong {
            display: block;
            margin-top: 4px;
        }
        @media print {
            @page { size: A4 portrait; margin: 8mm; }
            body { background: #fff; }
            .container { padding: 0; }
            th, td { font-size: 8.5pt; padding: 3px 5px; }
            .title { font-size: 0.85rem; margin: 6px 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ config('app.url') }}public/thm/img/logoweb.png" alt="Logo">
            <div></div>
        </div>

        <div class="title">BON PHARMACIE SERVI</div>

        <div class="grid">
            <div><span class="label">N° Bon :</span> {{ $numbon }}</div>
            <div><span class="label">Date :</span> {{ $dateServi ? date_fr($dateServi) : '' }}</div>
            <div><span class="label">Heure :</span> {{ $heureServi ?? '' }}</div>
            <div><span class="label">Pharmacie :</span> {{ $presta->nompresta ?? '' }}</div>
            <div><span class="label">Matricule :</span> {{ $bon->matricule ?? '' }}</div>
            <div><span class="label">Assuré :</span> {{ $assure->nomassure ?? '' }}</div>
            <div><span class="label">Société :</span> {{ $assure->nomcli ?? '' }}</div>
            <div><span class="label">Taux :</span> {{ $bon->taux ?? '' }} %</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Dénomination</th>
                    <th style="width: 12%">PU</th>
                    <th style="width: 10%">Qté</th>
                    <th style="width: 10%">Taux</th>
                    <th style="width: 16%">Montant</th>
                </tr>
            </thead>
            <tbody>
                @forelse($details as $detail)
                    <tr>
                        <td>{{ $detail->pr_nom ?? $detail->pr_code }}</td>
                        <td style="text-align: right;">{{ number_format($detail->prixuni ?? 0, 0, ',', ' ') }}</td>
                        <td style="text-align: center;">{{ $detail->qteserv ?? 0 }}</td>
                        <td style="text-align: center;">{{ $detail->taux ?? '' }}</td>
                        @php
                            $prixUni = $detail->prixuni ?? 0;
                            $qteServ = $detail->qteserv ?? 0;
                            $tauxDetail = $detail->taux ?? null;
                            $sousTotal = $detail->sous_total ?? null;
                            if ($sousTotal === null || $sousTotal <= 0) {
                                $base = $prixUni * $qteServ;
                                $sousTotal = (is_numeric($tauxDetail) && $tauxDetail > 0)
                                    ? ($base * $tauxDetail / 100)
                                    : $base;
                            }
                        @endphp
                        <td style="text-align: right;">{{ number_format($sousTotal, 0, ',', ' ') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">Aucun médicament trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="totals">
            <div class="total-box">
                Total bon
                <strong>{{ number_format($bon->mtbon ?? 0, 0, ',', ' ') }} FCFA</strong>
            </div>
            <div class="total-box">
                Part SOGEMAD
                <strong>{{ number_format($bon->partsogemad ?? 0, 0, ',', ' ') }} FCFA</strong>
            </div>
            <div class="total-box">
                Part Assuré
                <strong>{{ number_format($part_assure ?? 0, 0, ',', ' ') }} FCFA</strong>
            </div>
        </div>
    </div>
</body>
</html>
