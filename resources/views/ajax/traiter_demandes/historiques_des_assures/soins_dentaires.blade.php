<style>
:root {
    --primary: #664fea;
    --primary-light: rgba(102, 79, 234, 0.1);
    --primary-dark: #5a3fd8;
    --secondary: #00d4ff;
    --success: #107a37;
    --danger: #bb1f1f;
    --warning: #f3b927;
    --info: #4fcfe6;
    --dark: #2d3436;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --radius: 8px;
    --radius-lg: 12px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 12px 0 rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
    --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

@keyframes slideInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

body {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
}

.container-xxl { animation: fadeIn 0.5s ease-out; }

.main-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    border: none;
    overflow: hidden;
    animation: slideInUp 0.4s ease-out;
    margin-bottom: 1.5rem;
    transition: var(--transition);
}

.main-card:hover { box-shadow: var(--shadow-lg); }

.card-header-custom {
    background:  rgba(118, 75, 162, 0.08);
    border-bottom: 2px solid var(--primary);
    padding: 1.5rem;
    margin: 0;
}

.card-header-custom h3 {
    color: var(--primary);
    margin: 0;
    font-weight: 700;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.section-divider {
    padding: 1.5rem;
    border-bottom: 1px solid var(--gray-200);
}

.section-divider-title {
    font-weight: 700;
    color: #000000;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;

    margin: 0;
}

.section-content {
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: var(--radius);
}

.badge-info {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #052847;
    color: white;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 18px;

}

.grid-2-cols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

}

.grid-4-cols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));

}

.form-label-custom {
    display: block;
    font-weight: 700;
    color: #052847;
    margin-bottom: 0.5rem;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table-modern {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    animation: slideInUp 0.4s ease-out 0.1s both;
}

.table-modern thead {
    background: var(--primary-light);
    border-bottom: 2px solid var(--primary);
}

.table-modern thead th {
    color: var(--primary);
    font-weight: 700;
    padding: 1rem;
    text-align: left;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table-modern tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: var(--transition);
}

.table-modern tbody tr:hover { background: var(--gray-50); }

.table-modern tbody td {
    padding: 1rem;
    font-size: 14px;
    color: var(--gray-700);
}

.table-modern tfoot {
    background: var(--gray-50);
    border-top: 2px solid var(--primary);
}

.table-modern tfoot td {
    padding: 1rem;
    font-weight: 700;
    color: var(--primary);
}

.badge-period {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;

    color: #000000;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 14px;
}

.badge-total {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 12px;
    box-shadow: var(--shadow-sm);
}

.badge-total-danger {
    background: rgb(255, 182, 182);
    color: #052847;
}
.badge-total-success {
    background: rgb(202, 255, 202);
    color: #052847;
}
.badge-total-warning {
    background: rgb(255, 227, 174);
    color: #052847;
}

.btn-icon-print {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #0891b2;
    color: white;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
}

.btn-icon-print:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

@media (max-width: 768px) {
    .grid-2-cols, .grid-4-cols { grid-template-columns: 1fr; }
    .table-modern { font-size: 12px; }
    .table-modern thead th,
    .table-modern tbody td,
    .table-modern tfoot td { padding: 0.75rem; }
}
</style>

@php
    use App\Models\All_model; $all_model = new All_model();
    $total_soins = 0;
    $total_montremb = 0;
    $total_tickmod = 0;
@endphp
@if(count($donnees_historique) > 0 || count($donnees_refusees) > 0)

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="main-card">
        <div class="card-header-custom">
            <h3>
                <i class="ti ti-tooth"></i>
                Historique des Soins Dentaires
            </h3>
        </div>

        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-user-check"></i> Informations du Patient
            </div>
        </div>

        <div class="section-content">
            <div class="grid-4-cols">
                <div>
                    <label class="form-label-custom">Matricule</label>
                    <span class="form-label-custom" style="font-size: 18px;">{{$patient_historique->matricule}}</span>
                </div>
                <div>
                    <label class="form-label-custom">Nom & Prénoms</label>
                    <span class="form-label-custom" style="font-size: 18px;">{{$patient_historique->nomassure}}</span>
                </div>
                <div>
                    <label class="form-label-custom">Famille</label>
                    <span class="form-label-custom" style="font-size: 18px;">{{$patient_historique->numfam}}</span>
                </div>
                <div>
                    <label class="form-label-custom">Société/Client</label>
                    <span class="form-label-custom" style="font-size: 18px;">{{$patient_historique->nomcli}}</span>
                </div>
            </div>
        </div>

        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-calendar"></i> Période de Recherche
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <strong style="color: var(--primary);">De:</strong>
                    <span class="badge-period">{{date_fr($date_debut)}}</span>
                    <strong style="color: var(--primary);">Au:</strong>
                    <span class="badge-period">{{date_fr($date_fin)}}</span>
            </div>
        </div>
        @if(count($donnees_historique) > 0)
        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-tooth"></i> Détails des Soins
            </div>
        </div>

        <div style="padding: 1.5rem; overflow-x: auto;">
            <table class="table-modern" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="width: 50px;"></th>
                        <th><i class="ti ti-calendar"></i> Date</th>
                        <th><i class="ti ti-file"></i> Numéro Demande</th>
                        <th><i class="ti ti-hospital-box"></i> Prestataire</th>
                        <th><i class="ti ti-activity"></i> Soins</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees_historique as $value)
                        @php $traitements = $all_model->get_table_where('detaildentaire', 'numdemandedent', $value->numpch); @endphp
                        <tr>
                            <td style="text-align: center;">
                                <a target="_blank" href="{{URL('imprimer/'.$value->numpch)}}" type="button" class="btn-icon-print" title="Imprimer">
                                    <i class="ti ti-printer"></i>
                                </a>
                            </td>
                            <td>
                                <span class="" style="font-size: 14px;">{{date_fr($value->datepch) ?? ""}}</span>
                            </td>
                            <td>
                                <span class="" style="font-size: 14px;">{{$value->numpch ?? ""}}</span>
                            </td>
                            <td>
                                <strong style="color: #000000;">{{$value->nompresta ?? ""}}</strong>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    @foreach($traitements as $value1)
                                    <span class="" style="font-size: 13px; display: inline-flex;align-items: center;gap: 0.5rem;padding: 0.5rem 1rem;background: #f2d8f4;color: #052847;border-radius: var(--radius);font-weight: 600;"><strong>{{$value1->nomdent}}:</strong> {{$all_model->get_field_by_id('liste_soins_dentaire', 'traitement', 'id', $value1->traitementdent)}}</span>
                                    @endforeach
                                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--gray-300);">
                                        <span class="badge-total badge-total-danger"><strong>Brut:</strong> {{number_format($value->montsoin ?? 0, 0, ',', '.')}} F</span>
                                        <span class="badge-total badge-total-success"><strong>Remb:</strong> {{number_format($value->montremb ?? 0, 0, ',', '.')}} F</span>
                                        <span class="badge-total badge-total-warning"><strong>Assuré:</strong> {{number_format($value->tickmod ?? 0, 0, ',', '.')}} F</span>
                                    </div>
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
                        <td colspan="3" style="text-align: right;">
                            <strong style="font-size: 14px;">MONTANTS TOTAUX</strong>
                        </td>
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

    <div class="main-card">
        <div class="card-header-custom">
            <h3>
                <i class="ti ti-circle-x"></i>
                Soins dentaires refusés
                <span class="badge-total badge-total-danger">{{count($donnees_refusees)}}</span>
            </h3>
        </div>
        @if(count($donnees_refusees) > 0)
        <div style="padding: 1.5rem; overflow-x: auto;">
            <table class="table-modern" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Date de la demande</th>
                        <th>Numéro de demande</th>
                        <th>Prestataire</th>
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
                        <td>{{$refus->motifrefus}}</td>
                        <td>{{!empty($refus->daterefus) ? date_fr($refus->daterefus) : '—'}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="section-content">
            <p style="color: var(--gray-600); margin: 0;">Aucun soin dentaire refusé pour cette période.</p>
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
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="padding: 2rem; background: linear-gradient(135deg, rgba(79, 207, 230, 0.1) 0%, rgba(4, 141, 178, 0.05) 100%); border: 2px solid var(--info); border-radius: var(--radius-lg); text-align: center; animation: fadeIn 0.4s ease-out;">
        <div style="font-size: 48px; color: var(--info); margin-bottom: 1rem;">
            <i class="ti ti-inbox"></i>
        </div>
        <h3 style="color: var(--primary); margin-bottom: 0.5rem; font-weight: 700;">Aucun soin dentaire trouvé</h3>
        <p style="color: var(--gray-600); margin: 0; font-weight: 600;">
            Aucun soin dentaire accordé ou refusé n'a été trouvé pour cet assuré entre le <strong style="color: var(--primary);">{{date_fr($date_debut)}}</strong> et le <strong style="color: var(--primary);">{{date_fr($date_fin)}}</strong>.
        </p>
    </div>
</div>
@endif
