@php
    use App\Models\All_model; $all_model = new All_model();
    $premier_reglement = is_array($numeros_reglement ?? null) && count($numeros_reglement) > 0 ? $numeros_reglement[0] : null;
    if (!$premier_reglement) {
        abort(404, 'Aucun règlement fourni');
    }

    $numfacture = $all_model->infos_num_reglement($premier_reglement);
    if(count($numfacture) > 0)
    {
        $periode_facture = libelle_periode($periode_facture);
    } else {
        abort(404, 'Les informations fournies sont incorrectes');
    }

    // Récupérer les infos prestataire pour éviter la dépendance à la session
    $infos_bordereau = $all_model->infos_num_reglement_bordereau($premier_reglement);
    $user_codpresta_safe = $infos_bordereau[0]->codpresta ?? (session()->get('userdata')['user_codpresta'] ?? '');
    $nompresta_safe = $infos_bordereau[0]->nompresta ?? (session()->get('userdata')['nompresta'] ?? '');
@endphp

<title>Bordereau récapitulatif</title>
<style>
    :root {
        --bordereau-primary: #FE0000;
        --bordereau-primary-dark: #C80000;
        --bordereau-primary-soft: #FFF0F0;
    }

    @page {
        margin: 12mm;
    }

    body {
        font-family: "DejaVu Sans", Arial, sans-serif;
        background: #fff;
        color: #243746;
        margin: 0;
        font-size: 9px;
    }

    .bordereau-container {
        background: #fff;
        width: 100%;
        margin: 0 auto;
    }

    .bordereau-header {
        width: 100%;
        border-collapse: collapse;
        border-bottom: 3px solid var(--bordereau-primary);
        margin-bottom: 14px;
    }

    .bordereau-header td {
        padding: 0 0 10px;
        vertical-align: middle;
    }

    .bordereau-logo-cell {
        width: 20%;
    }

    .bordereau-header img {
        width: 125px;
        height: auto;
    }

    .bordereau-title-cell {
        width: 60%;
        padding-left: 12px !important;
    }

    .bordereau-eyebrow {
        margin-bottom: 4px;
        color: var(--bordereau-primary);
        font-size: 8px;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .bordereau-title {
        margin: 0;
        color: var(--bordereau-primary-dark);
        font-size: 20px;
        font-weight: bold;
    }

    .bordereau-subtitle {
        margin-top: 4px;
        color: #607786;
        font-size: 9px;
    }

    .bordereau-date-cell {
        width: 20%;
        color: #607786;
        font-size: 8px;
        text-align: right;
    }

    .bordereau-meta {
        width: 100%;
        margin-bottom: 14px;
        border-collapse: collapse;
    }

    .bordereau-meta td {
        width: 50%;
        padding: 8px 10px;
        border: 1px solid #d9e4ea;
        background: #f5f9fb;
        vertical-align: top;
    }

    .bordereau-meta-label {
        display: block;
        margin-bottom: 4px;
        color: #607786;
        font-size: 7px;
        font-weight: bold;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }

    .bordereau-meta-value {
        color: var(--bordereau-primary-dark);
        font-size: 10px;
        font-weight: bold;
    }

    .bordereau-section {
        margin-top: 14px;
    }

    .bordereau-section-heading {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
        background: var(--bordereau-primary-soft);
    }

    .bordereau-section-heading td {
        padding: 8px 10px;
        border-left: 3px solid var(--bordereau-primary);
        color: var(--bordereau-primary-dark);
        font-size: 9px;
    }

    .bordereau-section-heading .reglement-number {
        font-weight: bold;
    }

    .bordereau-section-heading .company-name {
        color: #526a79;
        text-align: right;
    }

    .bordereau-table {
        width: 100%;
        margin-bottom: 2px;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .bordereau-table th {
        padding: 7px 5px;
        border: 1px solid var(--bordereau-primary-dark);
        background: var(--bordereau-primary);
        color: #fff;
        font-size: 7px;
        font-weight: bold;
        text-align: left;
        text-transform: uppercase;
    }

    .bordereau-table td {
        padding: 6px 5px;
        border: 1px solid #d9e4ea;
        color: #344b5a;
        font-size: 8px;
        vertical-align: middle;
        word-wrap: break-word;
    }

    .bordereau-table .row-even td {
        background: #f5f9fb;
    }

    .bordereau-table .amount-cell,
    .bordereau-table th.amount-cell {
        text-align: right;
        white-space: nowrap;
    }

    .bordereau-total td {
        background: var(--bordereau-primary-soft);
        color: var(--bordereau-primary-dark);
        font-weight: bold;
    }

    .bordereau-summary {
        width: 100%;
        margin-top: 16px;
        border-collapse: collapse;
        page-break-inside: avoid;
    }

    .bordereau-summary td {
        padding: 10px 12px;
        border: 1px solid #d9e4ea;
        background: #f5f9fb;
    }

    .bordereau-summary .summary-count {
        color: #526a79;
        font-size: 9px;
    }

    .bordereau-summary .summary-total-label {
        color: var(--bordereau-primary-dark);
        font-size: 9px;
        font-weight: bold;
        text-align: right;
    }

    .bordereau-summary .summary-total-value {
        width: 22%;
        background: var(--bordereau-primary);
        color: #000000;
        font-size: 14px;
        font-weight: bold;
        text-align: right;
    }

    .bordereau-footer {
        margin-top: 12px;
        padding-top: 8px;
        border-top: 1px solid #d9e4ea;
        color: #607786;
        font-size: 8px;
        text-align: center;
    }
</style>

<div class="bordereau-container">
    <table class="bordereau-header">
        <tr>
            <td class="bordereau-logo-cell">
                <img src="{{public_path('thm/img/logope.png')}}" alt="Logo">
            </td>
            <td class="bordereau-title-cell">
                <div class="bordereau-eyebrow">Document de facturation</div>
                <h1 class="bordereau-title">Bordereau récapitulatif</h1>
                <div class="bordereau-subtitle">Synthèse des règlements transmis</div>
            </td>
            <td class="bordereau-date-cell">
                Émis le<br><strong>{{date('d/m/Y')}}</strong>
            </td>
        </tr>
    </table>

    <table class="bordereau-meta">
        <tr>
            <td colspan="2">
                <span class="bordereau-meta-label">Prestataire</span>
                <span class="bordereau-meta-value">{{$user_codpresta_safe}} - {{$nompresta_safe}}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="bordereau-meta-label">N° de facture</span>
                <span class="bordereau-meta-value">{{$refact}}</span>
            </td>
            <td>
                <span class="bordereau-meta-label">Période concernée</span>
                <span class="bordereau-meta-value">{{$periode_facture}}</span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="bordereau-meta-label">Nature de la facturation</span>
                <span class="bordereau-meta-value">{{$libelle_type}}</span>
            </td>
        </tr>
    </table>

    @php
        $nombre_lignes = 0;
        $total_general = 0;
    @endphp

    @foreach($numeros_reglement as $numero_reglement)
        @php
            $donnee_reglement = $all_model->details_du_reglement($numero_reglement);
            if (empty($donnee_reglement)) {
                abort(404, 'Aucun détail trouvé pour ce règlement');
            }
            $total_reglement = 0;
        @endphp
        <div class="bordereau-section">
            <table class="bordereau-section-heading">
                <tr>
                    <td class="reglement-number">Règlement N° {{$numero_reglement}}</td>
                    <td class="company-name">Compagnie : {{$donnee_reglement[0]->libcomp}}</td>
                </tr>
            </table>
            <table class="bordereau-table">
                <colgroup>
                    <col style="width: 13%;">
                    <col style="width: 15%;">
                    <col style="width: 17%;">
                    <col style="width: 13%;">
                    <col style="width: 26%;">
                    <col style="width: 16%;">
                </colgroup>
                <thead>
                    <tr>
                        <th>N° sinistre</th>
                        <th>Type</th>
                        <th>Référence facture</th>
                        <th>Date facture</th>
                        <th>Client</th>
                        <th class="amount-cell">Montant (F.CFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnee_reglement as $value)
                        @php
                            $montant_ligne = (float) ($value->montantsin ?? 0);
                            $total_reglement += $montant_ligne;
                            $total_general += $montant_ligne;
                            $nombre_lignes++;
                        @endphp
                        <tr class="{{$loop->even ? 'row-even' : ''}}">
                            <td>{{$value->numrecep}}</td>
                            <td>@if($value->type == 2) Actes internes @else Actes externes @endif</td>
                            <td>{{$value->refact}}</td>
                            <td>{{date_fr($value->datfact)}}</td>
                            <td>{{$value->nomcli}}</td>
                            <td class="amount-cell">{{number_format($montant_ligne, 0, ',', '.')}}</td>
                        </tr>
                    @endforeach
                    <tr class="bordereau-total">
                        <td colspan="5">Total du règlement</td>
                        <td class="amount-cell">{{number_format($total_reglement, 0, ',', '.')}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach

    <table class="bordereau-summary">
        <tr>
            <td class="summary-count">Nombre total de lignes : <strong>{{$nombre_lignes}}</strong></td>
            <td class="summary-total-label">Montant total du bordereau</td>
            <td class="summary-total-value">{{number_format($total_general, 0, ',', '.')}} F.CFA</td>
        </tr>
    </table>

    <div class="bordereau-footer">
        En cas de réclamation, veuillez conserver le numéro de facture <strong>{{$refact}}</strong>.
    </div>
</div>
