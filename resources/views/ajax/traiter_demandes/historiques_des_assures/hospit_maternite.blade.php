

<style>
.history-page {
    --brand: #d71920;
    --brand-dark: #a90f16;
    --brand-deep: #702b33;
    --brand-soft: #fff1f1;
    --ink: #292323;
    --muted: #716666;
    --line: #eee5e5;
    --surface: #fff;
    --canvas: #fbf8f8;
    --radius: 12px;
    --radius-lg: 16px;
    --shadow-sm: 0 2px 6px rgba(48,34,36,.05);
    --shadow-md: 0 6px 18px rgba(48,34,36,.08);
    --shadow-lg: 0 14px 30px rgba(48,34,36,.12);
    color: var(--ink);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    animation: historyFadeIn .35s ease-out;
}

@keyframes historyFadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.history-page .main-card {
    margin-bottom: 1.25rem;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    background: var(--surface);
    box-shadow: var(--shadow-md);
}

.history-page .main-card:hover {
    box-shadow: var(--shadow-lg);
}

.history-page .card-header-custom {
    display: flex;
    align-items: center;
    min-height: 68px;
    margin: 0;
    padding: 1rem 1.35rem;
    border: 0;
    border-bottom: 3px solid var(--brand-dark);
    background: var(--brand);
}

.history-page .card-header-custom h3 {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin: 0;
    color: #fff;
    font-size: 1rem;
    font-weight: 750;
}

.history-page .card-header-custom h3 > i {
    display: inline-grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 11px;
    background: rgba(255,255,255,.14);
    font-size: 1.1rem;
}

.history-page .section-divider {
    margin-top: 1rem;
    padding: 1rem 1.35rem .25rem;
    border-top: 1px dashed #e2c6c7;
}

.history-page .section-divider-title {
    display: flex;
    align-items: center;
    gap: .65rem;
    color: var(--brand-dark);
    font-size: .82rem;
    font-weight: 750;
    letter-spacing: .045em;
    text-transform: uppercase;
}

.history-page .section-divider-title i {
    color: var(--brand);
    font-size: 1.05rem;
}

.history-page .section-content {
    margin: .7rem 1.35rem 0;
    padding: 1rem;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: var(--canvas);
}

.history-page .grid-2-cols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: .75rem;
}

.history-page .history-patient-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
}

.history-page .history-patient-item {
    min-width: 0;
    padding: .8rem;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
}

.history-page .form-label-custom {
    display: block;
    margin-bottom: .4rem;
    color: var(--muted);
    font-size: .68rem;
    font-weight: 750;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.history-page .badge-info {
    display: inline-flex;
    max-width: 100%;
    min-height: 34px;
    align-items: center;
    padding: .45rem .7rem;
    overflow-wrap: anywhere;
    border: 1px solid #f1d7d8;
    border-radius: 8px;
    background: var(--brand-soft);
    box-shadow: none;
    color: var(--brand-dark);
    font-size: .86rem;
    font-weight: 650;
}

.history-page .history-period {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin: 1rem 1.35rem 0;
    padding: .9rem 1rem;
    border: 1px solid #f1d7d8;
    border-radius: var(--radius);
    background: var(--brand-soft);
}

.history-page .history-period .section-divider-title {
    flex: 0 0 auto;
}

.history-page .history-period__range {
    display: flex;
    flex-wrap: wrap;
    gap: .6rem;
}

.history-page .history-period__range span {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .45rem .7rem;
    border: 1px solid #f1d7d8;
    border-radius: 8px;
    background: #fff;
}

.history-page .history-period__range small {
    color: var(--muted);
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
}

.history-page .history-period__range strong {
    color: var(--brand-dark);
    font-size: .82rem;
}

.history-page .history-table-scroll {
    margin: 1rem 1.35rem 1.35rem;
    overflow-x: auto;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: #fff;
    scrollbar-color: #d71920 #f6f1f1;
}

.history-page .table-modern {
    width: 100%;
    min-width: 1120px;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    color: var(--ink);
    font-size: .8rem;
}

.history-page .table-modern th,
.history-page .table-modern td {
    padding: .75rem .8rem;
    border-right: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    text-align: left;
    vertical-align: middle;
}

.history-page .table-modern th:last-child,
.history-page .table-modern td:last-child {
    border-right: 0;
}

.history-page .table-modern th {
    background: var(--brand);
    color: #fff;
    font-size: .72rem;
    font-weight: 750;
    letter-spacing: .035em;
    white-space: nowrap;
}

.history-page .table-modern tbody tr:nth-child(even) {
    background: #fcf9f9;
}

.history-page .table-modern tbody tr:hover {
    background: var(--brand-soft);
}

.history-page .table-modern tbody td {
    color: var(--muted);
    line-height: 1.45;
}

.history-page .table-modern tbody td strong,
.history-page .table-modern .history-reference {
    color: var(--ink);
    font-weight: 700;
}

.history-page .table-modern tfoot td {
    border-bottom: 0;
    background: #f6f1f1;
    color: var(--brand-dark);
    font-weight: 750;
}

.history-page .table-modern td > div[style*="flex-direction: column"] {
    gap: .35rem !important;
}

.history-page .table-modern td > div[style*="flex-direction: column"] > span {
    color: var(--ink) !important;
    font-size: .76rem !important;
}

.history-page .badge-total {
    display: inline-flex;
    align-items: center;
    margin: .1rem;
    padding: .38rem .55rem;
    border-radius: 8px;
    font-size: .72rem !important;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
}

.history-page .badge-total-danger {
    background: var(--brand);
    color: #fff;
}

.history-page .badge-total-success {
    border: 1px solid #edc9ca;
    background: #fff;
    color: var(--brand-dark);
}

.history-page .badge-total-warning {
    background: var(--brand-deep);
    color: #fff;
}

.history-page .btn-icon-print {
    display: inline-flex;
    width: 34px;
    height: 34px;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 9px;
    background: var(--brand);
    box-shadow: var(--shadow-sm);
    color: #fff;
    font-size: 1rem;
    text-decoration: none;
    transition: .2s ease;
}

.history-page .btn-icon-print:hover {
    transform: translateY(-1px);
    background: var(--brand-dark);
    color: #fff;
}

.history-page .history-card--refused .card-header-custom {
    background: var(--brand-deep);
    border-bottom-color: #4f1d24;
}

.history-page .history-card--refused .badge-total-danger {
    margin-left: .25rem;
    background: #fff;
    color: var(--brand-deep);
}

.history-page .dataTables_wrapper {
    padding: 1rem 1.35rem 1.35rem;
    color: var(--muted);
    font-size: .78rem;
}

.history-page .dataTables_wrapper .dataTables_filter input,
.history-page .dataTables_wrapper .dataTables_length select {
    margin-left: .35rem;
    padding: .4rem .6rem;
    border: 1px solid var(--line);
    border-radius: 8px;
    background: #fff;
    color: var(--ink);
}

.history-page .dataTables_wrapper .paginate_button {
    border-radius: 7px !important;
}

.history-page .dataTables_wrapper .paginate_button.current {
    border-color: var(--brand) !important;
    background: var(--brand) !important;
    color: #fff !important;
}

.history-page .section-content p {
    margin: 0;
    color: var(--muted);
}

.history-page .history-empty {
    padding: 2.5rem 1.5rem;
    border: 1px solid #f1d7d8;
    border-top: 4px solid var(--brand);
    border-radius: var(--radius-lg);
    background: #fff;
    box-shadow: var(--shadow-md);
    text-align: center;
}

.history-page .history-empty__icon {
    display: grid;
    width: 72px;
    height: 72px;
    margin: 0 auto 1rem;
    place-items: center;
    border-radius: 22px;
    background: var(--brand-soft);
    color: var(--brand);
    font-size: 2rem;
}

.history-page .history-empty h3 {
    margin: 0 0 .45rem;
    color: var(--brand-dark);
    font-size: 1.2rem;
    font-weight: 750;
}

.history-page .history-empty p {
    max-width: 680px;
    margin: 0 auto;
    color: var(--muted);
    line-height: 1.6;
}

.history-page .history-empty p strong {
    color: var(--brand-dark);
}

@media (max-width: 1024px) {
    .history-page .history-patient-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767.98px) {
    .history-page .card-header-custom {
        padding: .9rem 1rem;
    }

    .history-page .section-divider {
        padding-right: 1rem;
        padding-left: 1rem;
    }

    .history-page .section-content {
        margin-right: 1rem;
        margin-left: 1rem;
        padding: .8rem;
    }

    .history-page .history-period {
        align-items: flex-start;
        flex-direction: column;
        margin-right: 1rem;
        margin-left: 1rem;
    }

    .history-page .history-period__range {
        width: 100%;
    }

    .history-page .history-period__range span {
        flex: 1;
        justify-content: space-between;
    }

    .history-page .history-table-scroll {
        margin-right: 1rem;
        margin-left: 1rem;
    }

    .history-page .dataTables_wrapper {
        padding: .8rem 1rem 1rem;
    }

    .history-page .dataTables_wrapper .dataTables_filter,
    .history-page .dataTables_wrapper .dataTables_length {
        margin-bottom: .5rem;
        text-align: left;
    }
}

@media (max-width: 575.98px) {
    .history-page .history-patient-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .history-page .history-empty {
        padding: 2rem 1rem;
    }
}
</style>

@php
    use App\Models\All_model; $all_model = new All_model();
    $total_soins = 0;
    $total_montremb = 0;
    $total_tickmod = 0;
@endphp

@if(count($donnees_historique) > 0 || count($donnees_refusees) > 0)

<div class="container-xxl flex-grow-1 container-p-y history-page">
    <div class="main-card history-card">
        <div class="card-header-custom">
            <h3>
                <i class="ti ti-history"></i>
                Historique des Hospitalisations/Maternité
            </h3>
        </div>

        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-user-check"></i> Informations du Patient
            </div>
        </div>

        <div class="section-content">
            <div class="grid-2-cols history-patient-grid">
                <div class="history-patient-item">
                    <label class="form-label-custom">Matricule</label>
                    <span class="badge-info">{{$patient_historique->matricule}}</span>
                </div>
                <div class="history-patient-item">
                    <label class="form-label-custom">Nom & Prénoms</label>
                    <span class="badge-info">{{$patient_historique->nomassure}}</span>
                </div>
                <div class="history-patient-item">
                    <label class="form-label-custom">Famille</label>
                    <span class="badge-info">{{$patient_historique->numfam}}</span>
                </div>
                <div class="history-patient-item">
                    <label class="form-label-custom">Société/Client</label>
                    <span class="badge-info">{{$patient_historique->nomcli}}</span>
                </div>
            </div>
        </div>

        <div class="section-divider history-period">
            <div class="section-divider-title">
                <i class="ti ti-calendar"></i> Période de Recherche
            </div>
            <div class="history-period__range">
                <span><small>Du</small><strong>{{date_fr($date_debut)}}</strong></span>
                <span><small>Au</small><strong>{{date_fr($date_fin)}}</strong></span>
            </div>
        </div>

        @if(count($donnees_historique) > 0)
        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-bed"></i> Prises en charge accordées
            </div>
        </div>

        <div class="history-table-scroll" role="region" aria-label="Historique des prises en charge accordées" tabindex="0">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th style="width: 50px;"></th>
                        <th><i class="ti ti-calendar"></i> Date</th>
                        <th><i class="ti ti-file"></i> Numéro Demande</th>
                        <th><i class="ti ti-hospital-box"></i> Prestataire</th>
                        <th><i class="ti ti-shield"></i> Garantie</th>
                        <th><i class="ti ti-file-text"></i> Motif</th>
                        <th><i class="ti ti-bed"></i> Séjour</th>
                        <th><i class="ti ti-clock"></i> Entrée & Sortie</th>
                        <th><i class="ti ti-wallet"></i> Montants</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees_historique as $value)
                    <tr>
                        <td style="text-align: center;">
                            <a target="_blank" href="{{URL('imprimer/'.$value->numpch)}}" type="button" class="btn-icon-print" title="Imprimer">
                                <i class="ti ti-printer"></i>
                            </a>
                        </td>
                        <td>
                            <span>{{date_fr($value->datepch)}}</span>
                        </td>
                        <td>
                            <span class="history-reference">{{$value->numpch}}</span>
                        </td>
                        <td>
                            <strong>{{$value->nompresta}}</strong>
                        </td>
                        <td>
                            @php
                                $radicalDemande = preg_replace('/\/.*/', '', (string) ($value->numpch ?? ''));
                                $natureDemande = codgaran_natpch_prischar($radicalDemande);
                            @endphp
                            <span>{{ $natureDemande['libelle_nature'] ?? '—' }}</span>
                        </td>
                        <td>
                            <span>{{$value->motifhosp}}</span>
                        </td>
                        <td>
                            <span>{{$value->sejour}}</span>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                <span><strong>Entrée:</strong> {{date_fr($value->debsej)}}</span>
                                <span><strong>Sortie:</strong> {{date_fr($value->finsej)}}</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                <span class="badge-total badge-total-danger"><strong>Brut:</strong> {{number_format($value->montsoin, 0, ',', '.')}} F</span>
                                <span class="badge-total badge-total-success"><strong>Remb:</strong> {{number_format($value->montremb, 0, ',', '.')}} F</span>
                                <span class="badge-total badge-total-warning"><strong>Assuré:</strong> {{number_format($value->tickmod, 0, ',', '.')}} F</span>
                            </div>
                        </td>
                    </tr>
                    @php
                        $total_soins = $total_soins + $value->montsoin;
                        $total_montremb = $total_montremb + $value->montremb;
                        $total_tickmod = $total_tickmod + $value->tickmod;
                    @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" style="text-align: right;">
                            <strong>MONTANTS TOTAUX</strong>
                        </td>
                        <td></td>
                        <td></td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                <span class="badge-total badge-total-danger"><strong>{{number_format($total_soins, 0, ',', '.')}} F.CFA</strong></span>
                                <span class="badge-total badge-total-success"><strong>{{number_format($total_montremb, 0, ',', '.')}} F.CFA</strong></span>
                                <span class="badge-total badge-total-warning"><strong>{{number_format($total_tickmod, 0, ',', '.')}} F.CFA</strong></span>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif
    </div>

    <div class="main-card history-card history-card--refused">
        <div class="card-header-custom">
            <h3>
                <i class="ti ti-circle-x"></i>
                Demandes refusées
                <span class="badge-total badge-total-danger">{{count($donnees_refusees)}}</span>
            </h3>
        </div>
        @if(count($donnees_refusees) > 0)
        <div class="history-table-scroll" role="region" aria-label="Demandes refusées" tabindex="0">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Date de la demande</th>
                        <th>Numéro de demande</th>
                        <th>Prestataire</th>
                        <th>Motif de la demande</th>
                        <th>Motif du refus</th>
                        <th>Date du refus</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees_refusees as $refus)
                    <tr>
                        <td>{{date_fr($refus->date_demande)}}</td>
                        <td>{{$refus->numpch}}</td>
                        <td>{{$refus->nompresta}}</td>
                        <td>{{$refus->motifhospit}}</td>
                        <td>{{$refus->motifrefus}}</td>
                        <td>{{!empty($refus->daterefus) ? date_fr($refus->daterefus) : '—'}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="section-content">
            <p style="color: var(--gray-600); margin: 0;">Aucune demande refusée pour cette période.</p>
        </div>
        @endif
    </div>

    <div id="div_retour" class="col-12" style="margin-top: 2rem;"></div>
</div>

<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('table.table-modern').each(function() {
                var table = $(this);
                if ($.fn.DataTable.isDataTable(this)) {
                    return;
                }
                table.DataTable({
                    responsive: true,
                    pageLength: 10,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json'
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
                });
            });
        }
    });
</script>
@endif

@if(count($donnees_historique) === 0 && count($donnees_refusees) === 0)
<div class="container-xxl flex-grow-1 container-p-y history-page">
    <div class="history-empty">
        <div class="history-empty__icon">
            <i class="ti ti-inbox"></i>
        </div>
        <h3>Aucun historique trouvé</h3>
        <p>
            Aucune prise en charge accordée ou demande refusée n'a été trouvée pour cet assuré entre le <strong>{{date_fr($date_debut)}}</strong> et le <strong>{{date_fr($date_fin)}}</strong>.
        </p>
    </div>
</div>
@endif
