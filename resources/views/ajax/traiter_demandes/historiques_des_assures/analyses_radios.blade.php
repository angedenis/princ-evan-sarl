<style>

/* Palette modernisée et badges harmonieux */
:root {
    --primary: #1c3a69;
    --primary-light: #1c3a69;
    --primary-dark: #1e40af;
    --success: #a0fec3;
    --danger: #fba5a5;
    --warning: #f9e1a3;
    --info: #38bdf8;
    --dark: #22223b;
    --gray-50: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-300: #cbd5e1;
    --gray-600: #64748b;
    --gray-700: #334155;
    --radius: 8px;
    --radius-lg: 12px;
    --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
    --shadow-md: 0 4px 12px 0 rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.12);
}

.main-card {
    background: #fff;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    border: none;
    overflow: hidden;
    animation: fadeIn 0.4s ease-out;
    margin-bottom: 1.5rem;
    transition: var(--transition);
}
.main-card:hover {
    box-shadow: var(--shadow-lg);
}
.card-header-custom {
    background: var(--primary);
    border-bottom: 2px solid var(--primary);
    padding: 1.5rem;
    margin: 0;
}
.card-header-custom h3 {
    color: #fff;
    margin: 0;
    font-weight: 700;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.section-divider {
    padding: 1.5rem;
    border-top: 2px dashed var(--gray-300);
    margin-top: 1.5rem;
}
.section-divider-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--primary-dark);
    font-weight: 700;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.section-content {
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: var(--radius);
    margin-top: 1rem;
}
.badge-info {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #d8ddff;
    color: black;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 18px;
    box-shadow: var(--shadow-sm);
    min-height: 32px;
    min-width: 120px;
    text-align: center;
}
.badge-period {
    background: none;
    color: #000000;
    border-radius: var(--radius);
    padding: 0.3rem 0.8rem;
    font-weight: 600;
    font-size: 13px;
}
.badge-total {
    border-radius: var(--radius);
    padding: 0.3rem 0.8rem;
    font-weight: 700;
    font-size: 13px;
    margin-bottom: 2px;
    display: inline-block;
}
.badge-total-danger {
    background: var(--danger);
    color: #000000;
}
.badge-total-success {
    background: var(--success);
    color: #000000;
}
.badge-total-warning {
    background: var(--warning);
    color: #000000;
}
.table-modern {
    border-collapse: collapse;
    width: 100%;
    background: #f8fafc;
    font-size: 14px;
}
.table-modern th, .table-modern td {
    border: 1px solid var(--gray-200);
    padding: 8px 10px;
    text-align: left;
}
.table-modern th {
    background: var(--primary);
    color: #fff;
    font-weight: 700;
    font-size: 15px;
}
.table-modern tr:nth-child(even) {
    background: var(--gray-100);
}
.table-modern tr:hover {
    background: var(--gray-50);
}
.btn-icon-print {
    background: var(--success);
    color: #fff;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: var(--transition);
    border: none;
    cursor: pointer;
}
.btn-icon-print:hover {
    background: var(--primary);
    color: #fff;
}
.grid-4-cols {
    display: grid;
    grid-template-columns: repeat(4, minmax(250px, 1fr));

}
.grid-2-cols {
    display: grid;
    grid-template-columns: repeat(2, minmax(250px, 1fr));
    gap: 1rem;
}
@media (max-width: 1024px) {
    .grid-4-cols {
        grid-template-columns: repeat(2, 1fr);
    }
    .grid-2-cols {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 768px) {
    .main-card {
        margin-bottom: 0.5rem;
    }
    .grid-4-cols {
        grid-template-columns: 1fr;
    }
    .grid-2-cols {
        grid-template-columns: 1fr;
    }
    .badge-info {
        min-width: 100px;
        font-size: 12px;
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
@php $patient = $patient_historique; @endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="main-card">
        <div class="card-header-custom">
            <h3>
                <i class="ti ti-microscope"></i>
                Historique des Analyses & Radios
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
                    <span class="badge-info">{{$patient->matricule}}</span>
                </div>
                <div>
                    <label class="form-label-custom">Nom & Prénoms</label>
                    <span class="badge-info">{{$patient->nomassure}}</span>
                </div>
                <div>
                    <label class="form-label-custom">Famille</label>
                    <span class="badge-info">{{$patient->numfam}}</span>
                </div>
                <div>
                    <label class="form-label-custom">Société/Client</label>
                    <span class="badge-info">{{$patient->nomcli}}</span>
                </div>
            </div>
        </div>

        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-calendar"></i> Période de Recherche
            </div>
            <strong style="color: #000000">De:</strong>
                    <span class="badge-period">{{date_fr($date_debut)}}</span>
                    <strong style="color: #000000">Au:</strong>
                    <span class="badge-period">{{date_fr($date_fin)}}</span>
        </div>
        @if(count($donnees_historique) > 0)
        <div class="section-divider">
            <div class="section-divider-title">
                <i class="ti ti-microscope"></i> Détails des Analyses & Radios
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
                        <th><i class="ti ti-clipboard-text"></i> Renseignement Clinique</th>
                        <th><i class="ti ti-activity"></i> Actes Pratiqués</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees_historique as $value)
                    @php $soins = $all_model->get_table_where('detailanal', 'numbonanal', $value->numbonanal); @endphp
                    <tr>
                        <td style="text-align: center;">
                            <a target="_blank" href="{{URL('impression_bon_biologie_imagerie/'.$value->numbonanal)}}" type="button" class="btn-icon-print" title="Imprimer">
                                <i class="ti ti-printer"></i>
                            </a>
                        </td>
                        <td>
                            <span style="color: #000000" style="font-size: 14px;">{{date_fr($value->datebon)}}</span>
                        </td>
                        <td>
                            <span style="color: #000000" style="font-size: 18px;">{{$value->numbonanal}}</span>
                        </td>
                        <td>
                            <strong style="color: #000000">{{$value->nompresta}}</strong>
                        </td>
                        <td>
                            <span style="color: #000000; font-weight: 600;">{{$value->libaffection}}</span>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                @foreach($soins as $value1)
                                <span style="color: #000000; background:rgba(227, 198, 243, 0.375); padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 14px;"><strong>{{$value1->denomination}}:</strong> {{$value1->valeur_b_z_montant_applique}}</span>
                                @endforeach
                                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--gray-300);">
                                    <span class="badge-total badge-total-danger" style="color: #fff; font-size: 18px;"><strong>Brut:</strong> {{$value->montant_brut}} F</span>
                                    <span class="badge-total badge-total-success" style="color: #fff; font-size: 18px;"><strong>Remb:</strong> {{$value->part_sogemad}} F</span>
                                    <span class="badge-total badge-total-warning" style="color: #fff; font-size: 18px;"><strong>Assuré:</strong> {{$value->ticket_moderateur}} F</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @php
                        $total_soins = $total_soins + $value->montant_brut ?? 0;
                        $total_montremb = $total_montremb + $value->part_sogemad ?? 0;
                        $total_tickmod = $total_tickmod + $value->ticket_moderateur ?? 0;
                    @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align: right;">
                            <strong style="font-size: 14px;">MONTANTS TOTAUX</strong>
                        </td>
                        <td></td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                <span class="badge-total badge-total-danger" style="color: #fff; font-size: 18px;"><strong>{{$total_soins}} F.CFA</strong></span>
                                <span class="badge-total badge-total-success" style="color: #fff; font-size: 18px;"><strong>{{$total_montremb}} F.CFA</strong></span>
                                <span class="badge-total badge-total-warning" style="color: #fff; font-size: 18px;"><strong>{{$total_tickmod}} F.CFA</strong></span>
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
                Examens refusés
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
                        <th>Renseignement clinique</th>
                        <th>Motif du refus</th>
                        <th>Date du refus</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees_refusees as $refus)
                    <tr>
                        <td>{{date_fr($refus->datebon)}}</td>
                        <td>{{$refus->numbonanal}}</td>
                        <td>{{$refus->nompresta}}</td>
                        <td>{{$refus->libaffection}}</td>
                        <td>{{$refus->motifrefus}}</td>
                        <td>{{!empty($refus->daterefus) ? date_fr($refus->daterefus) : '—'}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="section-content">
            <p style="color: var(--gray-600); margin: 0;">Aucun examen refusé pour cette période.</p>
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
        <h3 style="color: var(--primary); margin-bottom: 0.5rem; font-weight: 700;">Aucun examen trouvé</h3>
        <p style="color: var(--gray-600); margin: 0; font-weight: 600;">
            Aucun examen accordé ou refusé n'a été trouvé pour cet assuré entre le <strong style="color: var(--primary);">{{date_fr($date_debut)}}</strong> et le <strong style="color: var(--primary);">{{date_fr($date_fin)}}</strong>.
        </p>
    </div>
</div>
@endif
