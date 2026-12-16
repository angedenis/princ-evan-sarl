@php
    use App\Models\All_model;

    $all_model = new All_model();
    $bon = $infos_bon ?? null;
    $assure = $infos_assure_bon[0] ?? null;
    $montantBrut = (float) ($bon->montant ?? 0);
    $montantTiersPayeur = (float) ($bon->partsog ?? 0);
    $tauxConsultation = $tauxConsultation ?? ($assure->tauxpol ?? null);
    $tauxPharmacie = $tauxPharmacie ?? null;
    $dateNaissance = $assure->datenais ?? '';
    $agePatient = '';

    if ($dateNaissance && $dateNaissance !== '0000-00-00') {
        $dateNaissanceTimestamp = strtotime($dateNaissance);
        if ($dateNaissanceTimestamp !== false) {
            $dateNaissanceDate = new DateTimeImmutable(date('Y-m-d', $dateNaissanceTimestamp));
            $agePatient = $dateNaissanceDate->diff(new DateTimeImmutable('today'))->y;
        }
    }

    $sexePatient = $assure->sexe ?? '';
    if ($sexePatient === 1 || $sexePatient === '1') {
        $sexePatient = 'M';
    } elseif ($sexePatient === 0 || $sexePatient === '0' || $sexePatient === 2 || $sexePatient === '2') {
        $sexePatient = 'F';
    }

    $codeAffections = $code_affection ?? [];
    $detailsMedicaments = $infos_detailmedics ?? [];
    $remainingPrescriptionRows = max(0, 3 - count($detailsMedicaments));
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Feuille de prise en charge{{ !empty($bon) ? ' - '.$bon->numbon : '' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 6mm;
        }

        body {
            margin: 0;
            color: #34383e;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 8pt;
            line-height: 1.25;
        }

        .sheet {
            width: 100%;
        }

        .header,
        .identity-layout,
        .section-table,
        .amount-table,
        .prescription-table,
        .prescription-total,
        .signatures {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header {
            margin-bottom: 5px;
        }

        .header td {
            vertical-align: middle;
        }

        .brand-cell {
            width: 26%;
        }

        .brand-logo {
            width: 39mm;
            height: auto;
        }

        .title-cell {
            width: 50%;
            text-align: center;
        }

        .title-cell h1 {
            margin: 0;
            color: #a90f16;
            font-size: 16pt;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .title-cell p {
            margin: 3px 0 0;
            color: #74686a;
            font-size: 7pt;
        }

        .number-cell {
            width: 24%;
            text-align: right;
        }

        .number-label {
            display: block;
            color: #74686a;
            font-size: 6.5pt;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .number-value {
            display: inline-block;
            margin-top: 3px;
            padding: 4px 7px;
            border: 1px solid #d71920;
            border-radius: 3px;
            background: #fff1f1;
            color: #a90f16;
            font-size: 10pt;
            font-weight: 800;
        }

        .identity-layout {
            margin-bottom: 5px;
        }

        .identity-layout > tbody > tr > td {
            padding: 0;
            vertical-align: top;
        }

        .identity-left {
            width: 62%;
            padding-right: 2px !important;
        }

        .identity-right {
            width: 38%;
            padding-left: 2px !important;
        }

        .identity-left table,
        .identity-right table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .identity-left td,
        .identity-right td {
            height: 8mm;
            padding: 3px 4px;
            border: 1px solid #8e7779;
            vertical-align: middle;
        }

        .form-heading,
        .section-heading {
            height: 7mm !important;
            background: #fce8e9;
            color: #a90f16;
            font-weight: 800;
            text-align: center;
        }

        .group-label {
            width: 17%;
            color: #a90f16;
            font-weight: 700;
            text-align: center;
        }

        .field-label {
            width: 25%;
            color: #655b5d;
            font-weight: 700;
        }

        .field-value {
            color: #34383e;
            font-weight: 600;
        }

        .identity-right td {
            height: 14mm;
            text-align: center;
        }

        .right-label {
            display: block;
            margin-bottom: 4px;
            color: #74686a;
            font-size: 6.5pt;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .right-value {
            min-height: 10px;
            color: #34383e;
            font-size: 7.5pt;
            font-weight: 700;
        }

        .section-table {
            margin-bottom: 5px;
        }

        .section-table th,
        .section-table td,
        .amount-table th,
        .amount-table td,
        .prescription-table th,
        .prescription-table td,
        .prescription-total td,
        .signatures td {
            padding: 4px 5px;
            border: 1px solid #8e7779;
            vertical-align: middle;
        }

        .section-table th,
        .amount-table th,
        .prescription-table thead th {
            background: #fce8e9;
            color: #a90f16;
            font-weight: 800;
            text-align: center;
        }

        .section-table th:first-child {
            width: 62%;
            text-align: left;
        }

        .section-table th:last-child {
            width: 38%;
        }

        .act-fields {
            height: 17mm;
            vertical-align: top !important;
        }

        .field-caption {
            display: block;
            margin-bottom: 4px;
            color: #74686a;
            font-size: 6.5pt;
            font-weight: 700;
        }

        .act-value {
            font-size: 8pt;
            font-weight: 700;
        }

        .amount-table {
            margin-bottom: 5px;
        }

        .amount-table td {
            height: 9mm;
            text-align: center;
            font-size: 10pt;
            font-weight: 800;
        }

        .amount-table td:last-child {
            background: #fff1f1;
            color: #a90f16;
            font-size: 11pt;
        }

        .blank-section {
            margin-bottom: 5px;
            border: 1px solid #8e7779;
        }

        .blank-section-title {
            padding: 4px;
            border-bottom: 1px solid #8e7779;
            background: #fce8e9;
            color: #a90f16;
            font-weight: 800;
            text-align: center;
        }

        .blank-line {
            height: 6mm;
            border-bottom: 1px solid #c8babb;
        }

        .blank-line:last-child {
            border-bottom: 0;
        }

        .prescription-title {
            margin-bottom: 0;
            padding: 4px;
            border: 1px solid #8e7779;
            background: #fce8e9;
            color: #a90f16;
            font-weight: 800;
            text-align: center;
        }

        .prescription-subtitle {
            color: #655b5d;
            font-size: 6pt;
            font-weight: 500;
        }

        .prescription-table {
            margin-bottom: 0;
        }

        .prescription-table th,
        .prescription-table td {
            height: 7mm;
            text-align: center;
        }

        .prescription-table th:first-child,
        .prescription-table td:first-child {
            width: 30%;
            text-align: left;
        }

        .prescription-table th:nth-child(2),
        .prescription-table td:nth-child(2) {
            width: 32%;
        }

        .prescription-table th:nth-child(3),
        .prescription-table td:nth-child(3) {
            width: 18%;
        }

        .prescription-table th:last-child,
        .prescription-table td:last-child {
            width: 20%;
        }

        .prescription-total {
            margin-bottom: 5px;
        }

        .prescription-total td:first-child {
            width: 80%;
            border-right: 0;
            text-align: right;
        }

        .prescription-total td:last-child {
            width: 20%;
            text-align: center;
            font-weight: 800;
        }

        .signature-label {
            height: 8mm;
            color: #a90f16;
            font-size: 6.5pt;
            font-style: italic;
            font-weight: 700;
            text-align: center;
        }

        .signature-space {
            height: 18mm;
        }

        .footer {
            margin-top: 4px;
            padding-top: 4px;
            border-top: 2px solid #d71920;
            color: #74686a;
            font-size: 6.5pt;
            text-align: center;
        }

        .footer strong {
            display: block;
            margin-bottom: 2px;
            color: #a90f16;
            font-size: 7.5pt;
        }

        .not-found {
            margin: 35mm auto;
            padding: 15mm;
            border: 1px solid #f0c7c9;
            border-top: 3px solid #d71920;
            text-align: center;
        }

        .not-found h1 {
            color: #a90f16;
            font-size: 18px;
        }

        .not-found p {
            color: #74686a;
        }
    </style>
</head>
<body>
@if(!empty($bon))
    <main class="sheet">
        <table class="header">
            <tr>
                <td class="brand-cell">
                    <img class="brand-logo" src="{{ public_path('logope.png') }}" alt="PRINC'EVAN">
                </td>
                <td class="title-cell">
                    <h1>FEUILLE DE PRESCRIPTION</h1>
                    <p>Document de prise en charge médicale</p>
                </td>
                <td class="number-cell">
                    <span class="number-label">Feuille n°</span>
                    <span class="number-value">{{ $bon->numbon ?? '' }}</span>
                </td>
            </tr>
        </table>

        <table class="identity-layout">
            <tr>
                <td class="identity-left">
                    <table>
                        <tr>
                            <td class="form-heading" colspan="3">Droit d’accès du patient au « tiers payant »</td>
                        </tr>
                        <tr>
                            <td class="field-label" colspan="2">Souscripteur (entreprise)</td>
                            <td class="field-value">{{ $assure->nomcli ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="group-label" rowspan="2">Salarié</td>
                            <td class="field-label">Nom</td>
                            <td class="field-value">{{ $assuPrincipal ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="field-label">Matricule</td>
                            <td class="field-value">{{ $assuPrincipalMatricule ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="group-label" rowspan="3">Patient</td>
                            <td class="field-label">Nom</td>
                            <td class="field-value">{{ $assure->nomassure ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="field-label">Matricule</td>
                            <td class="field-value">{{ $bon->matricule ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="field-label">Âge / sexe</td>
                            <td class="field-value">{{ $agePatient !== '' ? $agePatient.' ans' : '' }}{{ $sexePatient !== '' ? ' / '.$sexePatient : '' }}</td>
                        </tr>
                    </table>
                </td>
                <td class="identity-right">
                    <table>
                        <tr>
                            <td><span class="right-label">Date</span><div class="right-value">{{ $datebon ?? '' }}</div></td>
                        </tr>
                        <tr>
                            <td><span class="right-label">Centre médical</span><div class="right-value">{{ $bon->nompresta ?? '' }}</div></td>
                        </tr>
                        <tr>
                            <td><span class="right-label">Médecin exécutant</span><div class="right-value"></div></td>
                        </tr>
                        <tr>
                            <td><span class="right-label">Médecin prescripteur</span><div class="right-value">{{ $nomMedecin ?? '' }}</div></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="section-table">
            <tr>
                <th>ACTE EXÉCUTÉ <span style="font-weight:500;">(une feuille de prise en charge par acte)</span></th>
                <th>Codes</th>
            </tr>
            <tr>
                <td class="act-fields">
                    <span class="field-caption">Nature de l’acte</span>
                    <span class="act-value">{{ $natureacte ?? '' }}</span>
                </td>
                <td class="act-fields">
                    @foreach($codeAffections as $affection)
                        <div class="act-value">{{ $affection->codeaff ?? '' }}</div>
                    @endforeach
                </td>
            </tr>
        </table>

        <table class="amount-table">
            <tr>
                <th>Montant brut négocié</th>
                <th>Ticket modérateur en %</th>
                <th>À régler par le tiers payeur</th>
            </tr>
            <tr>
                <td>{{ number_format($montantBrut, 0, ',', ' ') }}</td>
                <td>{{ is_numeric($tauxConsultation) ? number_format(max(0, 100 - (float) $tauxConsultation), 0).' %' : '' }}</td>
                <td>{{ number_format($montantTiersPayeur, 0, ',', ' ') }}</td>
            </tr>
        </table>

        <div class="blank-section">
            <div class="blank-section-title">VACCINS ET VITAMINES</div>
            <div class="blank-line"></div>
            <div class="blank-line"></div>
        </div>

        <div class="prescription-title">
            PRESCRIPTION MÉDICAMENTEUSE
            <span class="prescription-subtitle">(à servir dans les 72 heures qui suivent la date de prescription)</span>
        </div>
        <table class="prescription-table">
            <thead>
                <tr>
                    <th>Produits pharmaceutiques</th>
                    <th>Posologie</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                @foreach($detailsMedicaments as $medicament)
                    @php
                        $nomMedicament = $medicament->pr_nom ?? '';
                        if ($nomMedicament === '' && !empty($medicament->pr_code)) {
                            $produit = $all_model->get_fullrow('pharmaprod', 'pr_code', $medicament->pr_code);
                            $nomMedicament = $produit->pr_nom ?? $medicament->pr_code;
                        }
                    @endphp
                    <tr>
                        <td>{{ $nomMedicament }}</td>
                        <td></td>
                        <td>{{ $medicament->qte ?? '' }}</td>
                        <td></td>
                    </tr>
                @endforeach
                @for($row = 0; $row < $remainingPrescriptionRows; $row++)
                    <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
                @endfor
            </tbody>
        </table>
        <table class="prescription-total">
            <tr>
                <td><strong>Total</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>Ticket modérateur à la charge du patient</td>
                <td>{{ is_numeric($tauxPharmacie) ? number_format(max(0, 100 - (float) $tauxPharmacie), 0).' %' : '' }}</td>
            </tr>
            <tr>
                <td>Solde à la charge du « tiers payeur »</td>
                <td>{{ is_numeric($tauxPharmacie) ? number_format((float) $tauxPharmacie, 0).' %' : '' }}</td>
            </tr>
        </table>

        <table class="signatures">
            <tr>
                <td class="signature-label">Signature et cachet du médecin exécutant</td>
                <td class="signature-label">Signature et téléphone du patient</td>
                <td class="signature-label">Signature et cachet du pharmacien</td>
            </tr>
            <tr>
                <td class="signature-space"></td>
                <td class="signature-space"></td>
                <td class="signature-space"></td>
            </tr>
        </table>

        <footer class="footer">
            <strong>PRINC'EVAN — Document de prise en charge</strong>
            Bon n° {{ $bon->numbon ?? '' }} · Édité par {{ $user_connecte ?? '' }}
        </footer>
    </main>
@else
    <main class="not-found">
        <h1>Document indisponible</h1>
        <p>Le numéro de bon demandé ne correspond à aucun document imprimable.</p>
    </main>
@endif
</body>
</html>
