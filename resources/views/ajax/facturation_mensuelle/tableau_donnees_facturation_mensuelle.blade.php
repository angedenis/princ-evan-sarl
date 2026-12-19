<style>
    .invoice-results-modal .modal-dialog {
        max-width: 1180px;
    }
    .invoice-results-modal .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 22px 60px rgba(18, 45, 68, 0.2);
    }
    .invoice-results-modal .modal-header {
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid #e1e9ef;
        background: #fff;
    }
    .invoice-results-heading {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }
    .invoice-results-icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border-radius: 12px;
        background: #e8f2f8;
        color: #176b9e;
        font-size: 1.35rem;
    }
    .invoice-results-eyebrow {
        margin: 0 0 0.2rem;
        color: #63788a;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }
    .invoice-results-title {
        margin: 0;
        color: #19364c;
        font-size: 1.22rem;
        font-weight: 750;
        line-height: 1.2;
    }
    .invoice-results-period {
        display: inline-flex;
        margin: 0.45rem 0 0;
        padding: 0.25rem 0.55rem;
        border-radius: 6px;
        background: #f0f5f8;
        color: #526a7c;
        font-size: 0.76rem;
        font-weight: 650;
    }
    .invoice-results-modal .modal-body {
        max-height: calc(100vh - 170px);
        overflow-y: auto;
        padding: 1.25rem;
        background: #f3f6f8;
    }
    .invoice-results-modal .modal-body > .modern-facture-card {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.9rem;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }
    .invoice-results-modal .invoice-table-panel,
    .invoice-results-modal .invoice-total-summary,
    .invoice-results-modal .invoice-notice,
    .invoice-results-modal .invoice-billing-card {
        width: 100%;
        min-width: 0;
        margin-top: 0;
    }
    .invoice-table-panel {
        overflow: hidden;
        border: 1px solid #dce5eb;
        border-radius: 12px;
        background: #fff;
    }
    .invoice-table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #e8eef2;
    }
    .invoice-table-heading {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
        min-width: 0;
    }
    .invoice-table-title {
        color: #233f54;
        font-size: 0.9rem;
        font-weight: 750;
    }
    .invoice-table-description {
        color: #7a8c99;
        font-size: 0.75rem;
    }
    .invoice-results-search {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        width: min(350px, 100%);
        min-height: 40px;
        flex: 0 1 350px;
        margin: 0;
        padding: 0.45rem 0.75rem;
        border: 1px solid #dce5eb;
        border-radius: 8px;
        background: #fbfcfd;
        color: #61798b;
    }
    .invoice-results-search .form-control {
        min-width: 0;
        padding: 0.2rem 0;
        border: 0;
        background: transparent;
        box-shadow: none;
        color: #233f54;
    }
    .invoice-results-search .form-control:focus {
        box-shadow: none;
    }
    .invoice-results-search .form-control::placeholder {
        color: #8a9ba8;
    }
    .invoice-results-table {
        overflow: hidden;
        background: #fff;
    }
    .invoice-results-table .table {
        min-width: 850px;
        margin: 0;
        color: #2b4355;
    }
    .invoice-results-table thead th {
        padding: 0.8rem 0.75rem;
        border: 0;
        background: #edf2f5;
        color: #526a7c;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .invoice-results-table tbody td,
    .invoice-results-table tfoot td {
        padding: 0.75rem !important;
        border-bottom: 1px solid #edf1f4 !important;
        vertical-align: middle;
    }
    .invoice-results-table tbody tr:not(.invoice-client-heading):not(.invoice-client-subtotal):hover {
        background: #f7fafc;
    }
    .invoice-results-table .invoice-client-heading td {
        padding: 0.7rem 0.8rem !important;
        border-top: 1px solid #e1e9ef !important;
        border-bottom: 1px solid #e1e9ef !important;
        background: #f5f8fa;
        color: #29485e;
        font-size: 0.78rem;
        font-weight: 750;
    }
    .invoice-client-heading-label {
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }
    .invoice-client-heading-label i {
        color: #176b9e;
        font-size: 1rem;
    }
    .invoice-results-table .invoice-client-subtotal td {
        padding: 0.6rem 0.8rem !important;
        background: #fbfcfd;
        color: #5e7383;
        font-size: 0.78rem;
    }
    .invoice-client-subtotal-content {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
    }
    .invoice-client-subtotal-content strong {
        color: #29485e;
    }
    .invoice-bon-number {
        color: #1d4058;
        font-weight: 750;
    }
    .invoice-assure-code {
        display: block;
        color: #29485e;
        font-weight: 700;
    }
    .invoice-assure-name {
        display: block;
        margin-top: 0.15rem;
        color: #6a7e8d;
        font-size: 0.78rem;
    }
    .invoice-amount {
        display: inline-flex;
        padding: 0.3rem 0.55rem;
        border-radius: 6px;
        background: #eef4f7;
        color: #25475e;
        font-size: 0.78rem;
        font-weight: 750;
        white-space: nowrap;
    }
    .invoice-bon-date {
        color: #5c7181;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .invoice-row-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        min-width: 190px;
    }
    .invoice-validation-success-state {
        gap: 0.75rem;
        margin: 0;
        padding: 0.85rem 1rem;
    }
    .invoice-bon-detache td {
        background: #f6f7f9;
    }
    .invoice-bon-detache .invoice-bon-number,
    .invoice-bon-detache .invoice-amount,
    .invoice-bon-detache .invoice-assure-name,
    .invoice-bon-detache .invoice-bon-date {
        opacity: .5;
        text-decoration: line-through;
    }
    .invoice-detache-badge {
        display: none;
        margin-top: 4px;
        font-size: 8.5pt;
        color: #8a5a00;
        background: #fff3d6;
        border-radius: 6px;
        padding: 2px 8px;
    }
    .invoice-bon-detache .invoice-detache-badge {
        display: inline-block;
    }
    .invoice-validated-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.35rem 0.55rem;
        border: 1px solid #d2e7dc;
        border-radius: 6px;
        background: #f2faf5;
        color: #315d47;
        font-size: 0.7rem;
        font-weight: 750;
        white-space: nowrap;
    }
    .invoice-results-modal .invoice-row-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        margin: 0;
        padding: 0.35rem 0.55rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .invoice-results-modal .invoice-row-actions .btn-youtube {
        border: 1px solid #efd6d6;
        background: #fff;
        color: #a63d3d;
    }
    .invoice-results-modal .invoice-row-actions .btn-outline-youtube {
        border: 1px solid #cfe0eb;
        background: #f4f9fc;
        color: #176b9e;
    }
    .invoice-results-modal .invoice-row-actions .btn-primary {
        border: 1px solid #d1e2ed;
        background: #eaf3f8;
        color: #245c7e;
    }
    /* Détacher / rattacher un bon : même gabarit que les autres actions de la ligne */
    .invoice-row-actions .bouton-detacher-bon {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.35rem 0.55rem;
        border: 1px solid #f1dfbf;
        border-radius: 6px;
        background: #fffaf0;
        color: #775a2c;
        font-size: 0.7rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .invoice-row-actions .bouton-detacher-bon:hover,
    .invoice-row-actions .bouton-detacher-bon:focus {
        border-color: #775a2c;
        background: #775a2c;
        color: #fff;
    }
    .invoice-bon-detache .invoice-row-actions .bouton-detacher-bon {
        border-color: #d2e7dc;
        background: #f2faf5;
        color: #315d47;
    }
    .invoice-bon-detache .invoice-row-actions .bouton-detacher-bon:hover,
    .invoice-bon-detache .invoice-row-actions .bouton-detacher-bon:focus {
        border-color: #315d47;
        background: #315d47;
        color: #fff;
    }
    .invoice-empty-row td {
        padding: 2rem 1rem !important;
        color: #667b8b;
        text-align: center;
    }
    .invoice-empty-row i {
        display: block;
        margin-bottom: 0.4rem;
        color: #8ca0af;
        font-size: 1.5rem;
    }
    .invoice-total-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 0.9rem;
        padding: 1rem 1.15rem;
        border: 1px solid #d4e0e8;
        border-radius: 11px;
        background: #fff;
    }
    .invoice-total-label {
        display: block;
        color: #607789;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .invoice-total-context {
        display: block;
        margin-top: 0.2rem;
        color: #7a8c99;
        font-size: 0.78rem;
    }
    .invoice-total-value {
        color: #176b9e;
        font-size: 1.18rem;
        font-weight: 800;
        white-space: nowrap;
    }
    .invoice-notice {
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
        margin-top: 1rem;
        padding: 0.9rem 1rem;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 0.84rem;
        line-height: 1.5;
    }
    .invoice-notice > i {
        margin-top: 0.05rem;
        font-size: 1.15rem;
    }
    .invoice-notice strong {
        display: block;
        margin-bottom: 0.15rem;
        font-size: 0.88rem;
    }
    .invoice-notice p {
        margin: 0;
    }
    .invoice-notice-warning {
        border-color: #f1dfbf;
        background: #fffaf0;
        color: #775a2c;
    }
    .invoice-notice-info {
        border-color: #d3e2ec;
        background: #f3f8fb;
        color: #31556e;
    }
    .invoice-notice-success {
        border-color: #d2e7dc;
        background: #f2faf5;
        color: #315d47;
    }
    .invoice-billing-card {
        margin-top: 1rem;
        padding: 1.15rem;
        border: 1px solid #dce5eb;
        border-radius: 12px;
        background: #fff;
    }
    .invoice-billing-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .invoice-billing-heading h3 {
        margin: 0;
        color: #233f54;
        font-size: 1rem;
        font-weight: 750;
    }
    .invoice-billing-heading span {
        color: #748795;
        font-size: 0.75rem;
    }
    .invoice-billing-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .invoice-billing-field label {
        display: block;
        margin-bottom: 0.4rem;
        color: #4a6274;
        font-size: 0.74rem;
        font-weight: 750;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    .invoice-billing-field .form-control {
        min-height: 44px;
        border-color: #d7e1e8;
        border-radius: 8px;
        color: #29485e;
        font-weight: 650;
    }
    .invoice-billing-field .form-control:focus {
        border-color: #7daac4;
        box-shadow: 0 0 0 0.2rem rgba(23, 107, 158, 0.12);
    }
    .invoice-billing-actions {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1.1rem;
        padding-top: 1rem;
        border-top: 1px solid #edf1f4;
    }
    .invoice-results-modal .modern-facture-btn,
    .invoice-results-modal .modern-facture-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        margin: 0;
        padding: 0.65rem 1rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 750;
        box-shadow: none;
        transition: background 0.2s, border-color 0.2s;
    }
    .invoice-results-modal .modern-facture-btn {
        border: 1px solid #176b9e;
        background: #176b9e;
        color: #fff;
    }
    .invoice-results-modal .modern-facture-btn:hover {
        border-color: #12577f;
        background: #12577f;
        color: #fff;
    }
    .invoice-results-modal .modern-facture-btn-cancel {
        border: 1px solid #d6e0e8;
        background: #fff;
        color: #526678;
    }
    .invoice-results-modal .modern-facture-btn-cancel:hover {
        background: #edf2f6;
        color: #263f54;
    }
    .invoice-results-modal .modal-footer {
        padding: 0.8rem 1.25rem;
        border-top: 1px solid #e1e9ef;
        background: #fff;
    }
    .invoice-results-close {
        padding: 0.5rem 0.9rem;
        border: 1px solid #d6e0e7;
        border-radius: 7px;
        background: #fff;
        color: #4d6576;
        font-size: 0.8rem;
        font-weight: 700;
    }
    @media (max-width: 767.98px) {
        .invoice-results-modal .modal-dialog {
            margin: 0.5rem;
        }
        .invoice-results-modal .modal-content {
            border-radius: 14px;
        }
        .invoice-results-modal .modal-header,
        .invoice-results-modal .modal-body {
            padding: 0.9rem;
        }
        .invoice-results-modal .modal-body {
            max-height: calc(100vh - 135px);
        }
        .invoice-results-icon {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
        }
        .invoice-results-title {
            font-size: 1rem;
        }
        .invoice-results-heading {
            gap: 0.65rem;
        }
        .invoice-table-toolbar {
            align-items: stretch;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.8rem;
        }
        .invoice-results-search {
            width: 100%;
            flex-basis: auto;
        }
        .invoice-billing-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .invoice-billing-actions {
            justify-content: stretch;
        }
        .invoice-billing-actions .modern-facture-btn,
        .invoice-billing-actions .modern-facture-btn-cancel {
            flex: 1 1 100%;
        }
        .invoice-total-summary {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@php
    use Illuminate\Support\Facades\Session;

    # MISE EN SESSION DES DETAILS DES BONS
    Session::put('donnees_details_bons', serialize($donnees));
@endphp
<input type="hidden" id="codpresta_facturation_selectionne" value="{{ $codpresta_facturation ?? '' }}">
<input type="hidden" id="type_facturation_selectionne" value="{{ $type_de_facturation ?? '' }}">
<div class="modal fade invoice-results-modal" id="modal_facturation_mensuelle_resultats" tabindex="-1" aria-labelledby="modal_facturation_mensuelle_resultats_titre" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="invoice-results-heading">
                    <span class="invoice-results-icon" aria-hidden="true"><i class="ti ti-report-money"></i></span>
                    <div>
                        <p class="invoice-results-eyebrow">FACTURATION MENSUELLE</p>
                        <h2 class="invoice-results-title" id="modal_facturation_mensuelle_resultats_titre">Détail de votre facturation</h2>
                        <p class="invoice-results-period">Période : {{ $periode_facture ?? '' }}{{ !empty($libelle_facture) ? ' · ' . trim($libelle_facture) : '' }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
<div class="modern-facture-card">
    @php
        // Valeurs par défaut quand le tableau est vide, afin d'éviter les variables non définies
        if (!isset($un_bon_sans_montant)) { $un_bon_sans_montant = 'non'; }
        if (!isset($total_cumul)) { $total_cumul = 0; }
        if (!isset($nomcli1)) { $nomcli1 = ''; }
        // Cliniques, hôpitaux et cabinets dentaires : un bon peut être détaché de la facture en cours pour une facturation ultérieure
        $detachement_possible = in_array((string) ($profil_facturation ?? ''), ['13', '14', '17'], true);
    @endphp
    @php
        $__hasRows = false;
        if (isset($donnees)) {
            if ($donnees instanceof \Illuminate\Support\Collection) {
                $__hasRows = $donnees->count() > 0;
            } elseif (is_array($donnees)) {
                $__hasRows = count($donnees) > 0;
            }
        }
    @endphp
    @if(isset($factures_deposees) && count($factures_deposees) > 0)
    <div class="invoice-notice invoice-notice-info" role="status">
        <i class="ti ti-file-invoice" aria-hidden="true"></i>
        <div>
            <strong>Facture{{ count($factures_deposees) > 1 ? 's' : '' }} déjà déposée{{ count($factures_deposees) > 1 ? 's' : '' }} pour cette période</strong>
            @foreach($factures_deposees as $facture_deposee)
            <p class="mb-1">
                N° {{ $facture_deposee->refact }} du {{ date_fr(substr((string) $facture_deposee->datfact, 0, 10)) }}
                · {{ $facture_deposee->nb_bons }} bon{{ $facture_deposee->nb_bons > 1 ? 's' : '' }}
                · {{ number_format($facture_deposee->montant_reclame ?? 0, 0, ',', '.') }} F.CFA
                <a href="{{ url('facturation/bordereau/pdf/facture/'.$facture_deposee->id) }}" target="_blank" rel="noopener" class="ms-2">
                    <i class="ti ti-printer" aria-hidden="true"></i> Bordereau
                </a>
            </p>
            @endforeach
            @if($__hasRows)
            <p class="mb-0">Les bons ci-dessous n'ont pas encore été facturés.</p>
            @endif
        </div>
    </div>
    @endif
    @if($__hasRows)
    <div class="invoice-table-panel">
        <div class="invoice-table-toolbar">
            <div class="invoice-table-heading">
                <span class="invoice-table-title">Liste des bons</span>
                <span class="invoice-table-description">{{count($donnees)}} bon{{count($donnees) > 1 ? 's' : ''}} pour cette période</span>
            </div>
            <label class="invoice-results-search" for="recherche_numbon">
                <i class="ti ti-search" aria-hidden="true"></i>
                <input type="search"
                       id="recherche_numbon"
                       class="form-control"
                       aria-label="Rechercher un numéro de bon"
                       placeholder="Rechercher un numéro de bon...">
            </label>
        </div>
        <div class="invoice-results-table">
            <div class="card-datatable table-responsive text-nowrap">
                <table id="tableau" class="table table-hover align-middle" style="width:100%;">
                <thead>
                    <tr>
                        <th>Actions</th>
                        <th><strong>Numéro de bon</strong></th>
                        <th><strong>Montant (F.CFA)</strong></th>
                        <th><strong>Assuré</strong></th>
                        <th><strong>Date</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- AFFICHAGE DES BONS DE CONSULTATION -->
                    @php
                        $numcli = "";
                        $nomcli1 = "";
                        $total = 0;
                        $total_cumul = 0;
                        $un_bon_sans_montant = 'non';
                    @endphp
                    @foreach($donnees as $value)
                        @php $decoup_datebon = explode(' ', $value->datebon); @endphp

                        @if(($numcli != $value->numcli)&&($numcli != ""))
                            <tr class="invoice-client-subtotal">
                                <td colspan="5">
                                    <div class="invoice-client-subtotal-content">
                                        <span>Sous-total · {{$nomcli1}}</span>
                                        <strong>{{number_format($total ?? "0", 0, ',', '.')}} F.CFA</strong>
                                    </div>
                                </td>
                            </tr>
                            @php
                                $numcli = "";
                                $nomcli1 = "";
                                $total_cumul = $total_cumul + $total;
                                $total = 0;
                            @endphp
                        @endif
                        @if($numcli != $value->numcli)
                            <tr class="invoice-client-heading">
                                <td colspan="5">
                                    <div class="invoice-client-heading-label">
                                        <i class="ti ti-building-community" aria-hidden="true"></i>
                                        <span>{{$value->nomcli}}</span>
                                    </div>
                                </td>
                            </tr>
                        @endif
                        @php
                            $date_jour = date('Y-m-d');
                            $source_bon = $value->source ?? '';
                            $radical = \App\Support\RequestNumber::radicalFromNumber($value->numbon);
                            $partie_numerique = \App\Support\RequestNumber::isRequestNumber($value->numbon);
                            if($source_bon === 'bondanalyse' || $source_bon === 'prischar')
                            {
                                $table_annule_reporte = $source_bon;
                                $champ_numbon = $source_bon === 'bondanalyse' ? 'numbonanal' : 'numpch';
                                $champ_daterattrapage = 'daterattrapage';
                                $champ_annule = 'annule';
                                $champ_date_annule = 'date_annule';
                                $champ_user_annule = 'user_annule';
                                $champ_motif_annule = 'motif_annule';
                            }elseif($source_bon === 'bon' || $source_bon === 'medicservis')
                            {
                                $table_annule_reporte = $source_bon;
                                $champ_numbon = 'numbon';
                                $champ_daterattrapage = '';
                                $champ_annule = 'annule';
                                $champ_date_annule = 'dateannule';
                                $champ_user_annule = 'userannule';
                                $champ_motif_annule = $source_bon === 'bon' ? 'motif_annulation' : '';
                            }elseif($partie_numerique)
                            {
                                if(($radical == 'ANA')||($radical == 'RAD'))
                                {
                                    $table_annule_reporte = 'bondanalyse';
                                    $champ_numbon = 'numbonanal';
                                    $champ_daterattrapage = 'daterattrapage';
                                    $champ_annule = 'annule';
                                    $champ_date_annule = 'date_annule';
                                    $champ_user_annule = 'user_annule';
                                    $champ_motif_annule = 'motif_annule';
                                }else
                                {
                                    $table_annule_reporte = 'prischar';
                                    $champ_numbon = 'numpch';
                                    $champ_daterattrapage = 'daterattrapage';
                                    $champ_annule = 'annule';
                                    $champ_date_annule = 'date_annule';
                                    $champ_user_annule = 'user_annule';
                                    $champ_motif_annule = 'motif_annule';
                                }
                            }else
                            {
                                if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '17'))
                                {
                                    $table_annule_reporte = 'bon';
                                    $champ_numbon = 'numbon';
                                    $champ_daterattrapage = '';
                                    $champ_annule = 'annule';
                                    $champ_date_annule = 'dateannule';
                                    $champ_user_annule = 'userannule';
                                    $champ_motif_annule = 'motif_annulation';
                                }else
                                {
                                    $table_annule_reporte = 'medicservis';
                                    $champ_numbon = 'numbon';
                                    $champ_daterattrapage = '';
                                    $champ_annule = 'annule';
                                    $champ_date_annule = 'dateannule';
                                    $champ_user_annule = 'userannule';
                                    $champ_motif_annule = '';
                                }
                            }
                        @endphp
                        <tr class="invoice-bon-row" data-bon-source="{{ $source_bon }}" data-bon-numbon="{{ $value->numbon }}" data-bon-montant="{{ (float) ($value->montant ?? 0) }}">
                            <td>
                                <div class="invoice-row-actions">
                                    @if($detachement_possible)
                                    <button onclick="basculer_detachement_bon(this);" title="Retirer le bon N° {{$value->numbon}} de cette facture : il restera disponible pour une facturation ultérieure" type="button" class="btn btn-sm btn-outline-secondary bouton-detacher-bon">
                                        <i class="ti ti-unlink" aria-hidden="true"></i> <span>Détacher</span>
                                    </button>
                                    @endif
                                    <button onclick="supprimer_bon_facturation_mensuelle('{{$table_annule_reporte}}', '{{$champ_numbon}}', '{{$champ_annule}}', '{{$champ_date_annule}}', '{{$champ_user_annule}}', '{{$champ_motif_annule}}', '{{$value->numbon}}');" title="Supprimer le bon N° {{$value->numbon}}" aria-label="Supprimer le bon {{$value->numbon}}" type="button" class="btn btn-sm btn-youtube">
                                        <i class="ti ti-trash" aria-hidden="true"></i> Supprimer
                                    </button>
                                    @if(($acte_interne == 'oui')&&($value->montant == 0))
                                    <button title="Faire la facturation interne de l'acte {{$value->numbon}}" onclick="ouvrir_facturation_interne_depuis_resultats('{{addslashes($value->numbon)}}', '{{addslashes($value->matricule)}}', '{{addslashes($value->nomassure)}}|{{addslashes($value->nomcli)}}|{{addslashes($decoup_datebon[0])}}|{{addslashes($value->montant)}}|facturation_mensuelle');" type="button" class="btn btn-sm btn-outline-youtube">
                                        <i class="tf-icons ti ti-barcode ti-xs me-1"></i> Facturer
                                    </button>
                                    @endif
                                    @if($champ_daterattrapage != '')
                                    <button onclick="reporter_bon_facturation_mensuelle('{{$table_annule_reporte}}', '{{$champ_numbon}}', '{{$champ_daterattrapage}}', '{{$value->numbon}}');" title="Transférer le bon dans la prochaine facturation mensuelle" type="button" class="btn btn-sm btn-primary">
                                        Reporter <i class="tf-icons ti ti-share"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="invoice-bon-number">{{$value->numbon}}</span>
                                <span class="invoice-detache-badge">Détaché · facturation ultérieure</span>
                            </td>
                            <td><span class="invoice-amount">{{number_format($value->montant ?? "0", 0, ',', '.')}} F.CFA</span></td>
                            <td>
                                <span class="invoice-assure-code">{{$value->matricule}}</span>
                                <span class="invoice-assure-name">{{$value->nomassure}}</span>
                            </td>
                            <td><span class="invoice-bon-date">{{date_fr($decoup_datebon[0] ?? '0000-00-00')}}</span></td>
                        </tr>
                        @php if($value->montant == 0){$un_bon_sans_montant = 'oui';} @endphp

                        @php
                            $numcli = $value->numcli;
                            $nomcli1 = $value->nomcli;
                            $total = $total + $value->montant;
                        @endphp
                    @endforeach
                    @php $total_cumul = $total_cumul + $total; @endphp
                    <tr class="invoice-client-subtotal">
                        <td colspan="5">
                            <div class="invoice-client-subtotal-content">
                                <span>Sous-total · {{$nomcli1}}</span>
                                <strong>{{number_format($total ?? "0", 0, ',', '.')}} F.CFA</strong>
                            </div>
                        </td>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="invoice-total-summary">
        <div>
            <span class="invoice-total-label">Montant total à facturer</span>
            <span class="invoice-total-context">{{trim($libelle_facture ?? '') ?: 'Facturation mensuelle'}}</span>
        </div>
        <strong class="invoice-total-value">{{number_format($total_cumul ?? "0", 0, ',', '.')}} F.CFA</strong>
    </div>
    @endif
    @if(isset($facture_validee) && $facture_validee == true && empty($id_facture))
        <div class="invoice-notice invoice-notice-info" role="status">
            <i class="ti ti-circle-check" aria-hidden="true"></i>
            <div>
                <strong>Tous les bons de cette période ont été facturés</strong>
                <p>Utilisez les liens « Bordereau » ci-dessus pour réimprimer.</p>
            </div>
        </div>
    @elseif(isset($facture_validee) && $facture_validee == true)
        <div class="invoice-notice invoice-notice-info" role="status">
            <i class="ti ti-circle-check" aria-hidden="true"></i>
            <div>
                <strong>Cette facture a déjà été validée</strong>
                <p>Vous pouvez réimprimer le bordereau si nécessaire.</p>
            </div>
        </div>
        @php
            // Tentative de récupération d'un numrecep associé (si présent dans $donnees)
            $premier_numrecep = '';
            if(isset($donnees) && (is_array($donnees) || $donnees instanceof \Illuminate\Support\Collection)) {
                foreach($donnees as $d) { if(isset($d->numrecep)) { $premier_numrecep = $d->numrecep; break; } }
            }
        @endphp
        <div class="invoice-billing-card">
            <input type="hidden" id="premier_numrecep_hidden" value="{{$premier_numrecep}}" />
            <input type="hidden" id="numrecep_reprint" class="form-control" />
            <div class="invoice-billing-heading">
                <h3>Réimpression du bordereau</h3>
                <span>Le document validé sera ouvert dans un nouvel onglet.</span>
            </div>
            <button onclick="reimprimer_bordereau_facture('{{ $id_facture ?? '' }}'); reimprimer_bordereau_par_numrecep();" type="button" class="modern-facture-btn">
                <i class="ti ti-printer" aria-hidden="true"></i>
                Réimprimer le bordereau
            </button>
        </div>
    @else
        {{-- Montants manquants : la validation est bloquée tant qu'un bon à 0 reste rattaché
             (en clinique/hôpital, détacher ces bons débloque la validation) --}}
        <div id="avertissement_montants_manquants" class="invoice-notice invoice-notice-warning" role="alert" @if($un_bon_sans_montant != 'oui') style="display:none" @endif>
            <i class="ti ti-alert-triangle" aria-hidden="true"></i>
            <div>
                <strong>Des montants sont manquants</strong>
                <p>Renseignez le montant des bons concernés{{ $detachement_possible ? ' ou détachez-les pour une facturation ultérieure' : '' }} avant de valider la facture.</p>
                <p>Besoin d’aide ? Contactez SOGEMAD au 27 20 22 09 71, 01 53 43 44 45 ou 07 57 35 95 19.</p>
            </div>
        </div>
        @if($un_bon_sans_montant != 'oui' || $detachement_possible)
        <div id="bloc_validation_facture" @if($un_bon_sans_montant == 'oui') style="display:none" @endif>
        <div class="invoice-notice invoice-notice-success" role="note">
            <i class="ti ti-info-circle" aria-hidden="true"></i>
            <div>
                <strong>Avant de valider</strong>
                <p>Le montant saisi doit être identique à celui du bordereau.</p>
            </div>
        </div>
        <div class="invoice-billing-card">
            <div class="invoice-billing-heading">
                <h3>Informations de la facture</h3>
                <span>Les champs marqués d’un * sont obligatoires.</span>
            </div>
            <div id="div_form_historique" class="invoice-billing-grid">
                <div class="invoice-billing-field">
                    <label for="numero_facture_presta">Numéro de votre facture *</label>
                    <input maxlength="30" class="form-control" type="text" id="numero_facture_presta" placeholder="Saisir le numéro de facture" value="">
                </div>
                <div class="invoice-billing-field">
                    <label for="montant_facture_presta">Montant de votre facture (F.CFA) *</label>
                    <input class="form-control champ_positif" type="text" id="montant_facture_presta" placeholder="Saisir le montant" value="{{ $total_cumul ?? '0' }}">
                </div>
                <div class="invoice-billing-actions">
                    {{-- <button onclick="appelle_page('facturation_mensuelle');" type="button" class="modern-facture-btn-cancel">
                        <i class="ti ti-x" aria-hidden="true"></i>
                        Annuler
                    </button> --}}
                    <button id="bouton_valider_facture" data-total="{{round($total_cumul, 0, PHP_ROUND_HALF_UP)}}" onclick="valider_imprimer_facture_mensuelle(this.getAttribute('data-total'));" type="button" class="modern-facture-btn">
                        <i class="ti ti-printer" aria-hidden="true"></i>
                        Valider et imprimer
                    </button>
                </div>
            </div>
        </div>
        </div>
        @endif
    @endif
</div>
</div>
            <div class="modal-footer">
                <button type="button" class="invoice-results-close" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="periode_facture" value="{{$periode_facture ?? ''}}">

<!-- Modal: Affichage du numrecep à copier -->
<div class="modal fade" id="modal_numrecep_reprint" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Réimprimer via N° de sinistre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p style="margin-bottom:10px;">Veuillez copier le N° de sinistre (numrecep) ci-dessous puis le coller dans le champ "N° de sinistre (numrecep)", puis cliquez sur "Réimprimer via numrecep".</p>
                <div class="input-group">
                    <input type="text" id="numrecep_modal_value" class="form-control" readonly>
                    <button type="button" class="btn btn-primary" onclick="copier_numrecep_depuis_modal()">
                        Copier
                    </button>
                </div>
                <small class="text-muted">Exemple d'URL: /facturation/bordereau/pdf/<span id="numrecep_modal_value_preview"></span></small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
    </div>

<script>
    function ouvrir_facturation_interne_depuis_resultats(numbon, matricule, details) {
        var resultatsModal = document.getElementById('modal_facturation_mensuelle_resultats');
        var offcanvasElement = document.getElementById('offcanvas_universel');

        if (!offcanvasElement || !window.bootstrap || !window.bootstrap.Modal || !window.bootstrap.Offcanvas) {
            alert('Impossible d’ouvrir la facturation interne. Actualisez la page et réessayez.');
            return;
        }

        var ouvrirOffcanvas = function() {
            offcanvasElement.addEventListener('hidden.bs.offcanvas', function() {
                if (resultatsModal && document.body.contains(resultatsModal)) {
                    window.bootstrap.Modal.getOrCreateInstance(resultatsModal).show();
                }
            }, { once: true });

            offcanvas_universel('facturation_interne', 'prischar', 'numpch', numbon, matricule, details);
            window.bootstrap.Offcanvas.getOrCreateInstance(offcanvasElement).show();
        };

        if (resultatsModal && resultatsModal.classList.contains('show')) {
            resultatsModal.addEventListener('hidden.bs.modal', ouvrirOffcanvas, { once: true });
            window.bootstrap.Modal.getOrCreateInstance(resultatsModal).hide();
            return;
        }

        ouvrirOffcanvas();
    }

    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });

        // Filtrage en temps réel des numéros de bon
        $('#recherche_numbon').on('input', function() {
            var valeur_recherche = $(this).val().toLowerCase().trim();
            var lignes_visibles = 0;

            $('#tableau tbody tr').each(function() {
                var ligne = $(this);
                var colonnes = ligne.find('td');

                if (ligne.hasClass('invoice-client-heading') || ligne.hasClass('invoice-client-subtotal')) {
                    ligne.toggle(valeur_recherche === '');
                    return;
                }

                // Récupérer le numéro de bon (2ème colonne)
                var numbon = colonnes.eq(1).text().toLowerCase().trim();

                if (valeur_recherche === '' || numbon.indexOf(valeur_recherche) > -1) {
                    ligne.show();
                    lignes_visibles++;
                } else {
                    ligne.hide();
                }
            });

            // Afficher un message si aucun résultat
            $('#message_aucun_resultat').remove();
            if (lignes_visibles === 0 && valeur_recherche !== '') {
                var message = $('<tr>', { id: 'message_aucun_resultat', class: 'invoice-empty-row' });
                var cellule = $('<td>', { colspan: 5 });
                cellule.append($('<i>', { class: 'ti ti-search-off', 'aria-hidden': 'true' }));
                cellule.append($('<span>').text('Aucun bon trouvé pour "' + valeur_recherche + '"'));
                message.append(cellule);
                $('#tableau tbody').append(message);
            }
        });
    });

    // Détacher / rattacher un bon : il n'est pas annulé, il est seulement exclu de la facture en cours
    function basculer_detachement_bon(bouton) {
        var $ligne = $(bouton).closest('tr.invoice-bon-row');
        var detache = !$ligne.hasClass('invoice-bon-detache');
        $ligne.toggleClass('invoice-bon-detache', detache);
        $(bouton).find('span').text(detache ? 'Rattacher' : 'Détacher');
        $(bouton).find('i').attr('class', detache ? 'ti ti-link' : 'ti ti-unlink');
        recalculer_totaux_facture();
    }

    function formater_montant_facture(montant) {
        return Math.round(montant).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' F.CFA';
    }

    function recalculer_totaux_facture() {
        var total = 0, sous_total = 0, nb_rattaches = 0, nb_detaches = 0, montant_manquant = false;

        $('#tableau tbody tr').each(function() {
            var $ligne = $(this);
            if ($ligne.hasClass('invoice-client-heading')) {
                sous_total = 0;
            } else if ($ligne.hasClass('invoice-bon-row')) {
                if ($ligne.hasClass('invoice-bon-detache')) {
                    nb_detaches++;
                    return;
                }
                var montant = parseFloat($ligne.attr('data-bon-montant')) || 0;
                sous_total += montant;
                total += montant;
                nb_rattaches++;
                if (montant <= 0) { montant_manquant = true; }
            } else if ($ligne.hasClass('invoice-client-subtotal')) {
                $ligne.find('.invoice-client-subtotal-content strong').text(formater_montant_facture(sous_total));
            }
        });

        total = Math.round(total);
        $('.invoice-total-value').text(formater_montant_facture(total));
        $('#montant_facture_presta').val(total);
        $('#bouton_valider_facture').attr('data-total', total);
        $('.invoice-table-description').text(
            nb_rattaches + ' bon' + (nb_rattaches > 1 ? 's' : '') + ' à facturer'
            + (nb_detaches > 0 ? ' · ' + nb_detaches + ' détaché' + (nb_detaches > 1 ? 's' : '') + ' pour plus tard' : '')
        );
        $('#avertissement_montants_manquants').toggle(montant_manquant);
        $('#bloc_validation_facture').toggle(!montant_manquant);
    }

    // Clic sur "Réimprimer le bordereau" => coller automatiquement le numrecep dans le champ
    function reimprimer_bordereau_facture(id_facture) {
        // Tente d'extraire le numrecep depuis la fin de l'URL '/facturation/bordereau/pdf/...'
        var n = '';
        var link = '/sogemadsante/facturation/bordereau/pdf/' + (id_facture || '');
        var last = link.split('/').pop();
        if (last && /^SI/i.test(last)) {
            n = last;
        }
        // Sinon, fallback sur la valeur détectée côté vue
        if (!n) {
            n = (document.getElementById('premier_numrecep_hidden')||{}).value || '';
        }
        // Coller automatiquement dans le champ prévu pour la réimpression
        var target = document.getElementById('numrecep_reprint');
        if (target) {
            target.value = n || '';
            // Focus + sélection pour visibilité
            try { target.focus(); target.select(); } catch (e) {}
            // Optionnel: copie au presse-papiers pour plus de confort
            if (n && navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(n).catch(function(){});
            }
            // Optionnel: scroll vers le champ
            try { target.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) {}
        } else {
            // Fallback si le champ est introuvable
            alert('Numéro de sinistre: ' + (n || 'non disponible'));
        }
    }

    // Fallback: réimpression via N° sinistre (numrecep)
    function reimprimer_bordereau_par_numrecep() {
        var num = (document.getElementById('numrecep_reprint')||{}).value || '';
        if(!num) {
            alert('Veuillez saisir un N° de sinistre (numrecep).');
            return;
        }
        // Adaptez l'URL ci-dessous à votre route backend de génération par numrecep
        var url = '/facturation/bordereau/pdf/numrecep/' + encodeURIComponent(num);
        window.open(url, '_blank');
    }

    // Copier le numrecep affiché dans le modal
    function copier_numrecep_depuis_modal() {
        var v = (document.getElementById('numrecep_modal_value')||{}).value || '';
        if (!v) {
            alert('Aucun numéro disponible à copier.');
            return;
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(v).then(function(){
                // Optionnel: notifier
            }).catch(function(){});
        } else {
            // Fallback: sélection + copie
            var inp = document.getElementById('numrecep_modal_value');
            if (inp && inp.select) { inp.select(); document.execCommand('copy'); }
        }
    }
</script>

@include('ajax.facturation_mensuelle._script_validation_facture')
