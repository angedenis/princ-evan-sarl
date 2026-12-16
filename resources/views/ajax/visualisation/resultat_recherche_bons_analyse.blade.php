@php use App\Models\All_model; $all_model = new All_model(); @endphp

<style>
    :root {
        --primary: #667eea;
        --primary-dark: #5568d3;
        --secondary: #764ba2;
        --success: #22c55e;
        --success-dark: #16a34a;
        --danger: #ef4444;
        --info: #3b82f6;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-light: #f8fafc;
        --border-color: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(102, 126, 234, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(102, 126, 234, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(102, 126, 234, 0.13);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .result-table-container {
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        overflow: hidden;
        background: #ffffff;
        animation: slideInUp 0.4s ease-out;
        width: 100%;
        margin-left: 0;
        margin-right: 0;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table-wrapper {
        overflow: auto;
        border-radius: 16px;
    }

    #tableau {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    #tableau thead {
        background: linear-gradient(135deg, #e0eaff 0%, #f0e5ff 100%);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    #tableau thead th {
        color: var(--primary);
        font-weight: 700;
        padding: 1.25rem 1.5rem;
        border: none;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid var(--primary);
    }

    #tableau tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: var(--transition);
    }

    #tableau tbody tr:hover {
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.02) 100%);
    }

    #tableau td {
        padding: 1rem 1.5rem;
        font-size: 0.9rem;
        color: var(--text-primary);
        font-weight: 500;
        vertical-align: middle;
    }

    .actions-cell {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: center;
    }

    .badge-numero {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: #ffffff;
        font-weight: 700;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        box-shadow: var(--shadow-md);
        margin-bottom: 0.75rem;
        display: inline-block;
    }

    .actions-buttons {
        display: flex;
        gap: 0.35rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-icon-custom {
        border-radius: 10px;
        width: 38px;
        height: 38px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--transition);
        border: 1px solid transparent;
        box-shadow: var(--shadow-sm);
        cursor: pointer;
    }

    .btn-icon-custom:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .btn-print {
        background: linear-gradient(135deg, var(--info) 0%, #06b6d4 100%);
        color: #ffffff;
        border-color: var(--info);
    }

    .btn-details {
        background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
        color: #ffffff;
        border-color: #8b5cf6;
        font-weight: bold;
    }

    .btn-prelev {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: #ffffff;
        border-color: var(--success);
    }

    .btn-prelev.inactive {
        background: linear-gradient(135deg, var(--text-secondary) 0%, var(--text-muted) 100%);
        color: #ffffff;
        border-color: var(--text-secondary);
    }

    .badge-matricule {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: var(--primary);
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 0.35rem;
    }

    .assure-info {
        font-size: 0.85rem;
        line-height: 1.6;
    }
</style>
<style>
    .clinical-results {
        --cr-accent: #287c91;
        --cr-soft: #eaf3f5;
        overflow: hidden;
        border: 1px solid #dce7e2;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(32,58,52,.07);
    }
    .clinical-results:hover { box-shadow: 0 12px 30px rgba(32,58,52,.09); }
    .clinical-results--analysis { --cr-accent: #287c91; --cr-soft: #eaf3f5; }
    .clinical-results .results-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 21px 24px;
        border-bottom: 1px solid #e4ece8;
        background: var(--cr-soft);
    }
    .clinical-results .results-hero__title { margin: 0; color: #233a3b; font-size: 1.08rem; font-weight: 750; }
    .clinical-results .results-hero__subtitle { margin: 5px 0 0; color: #70817c; font-size: .79rem; }
    .clinical-results .results-hero__count {
        flex: 0 0 auto;
        padding: 8px 12px;
        border: 1px solid rgba(35,58,59,.12);
        border-radius: 8px;
        background: rgba(255,255,255,.72);
        color: var(--cr-accent);
        font-size: .76rem;
        font-weight: 800;
        white-space: nowrap;
    }
    .clinical-results .table-wrapper { overflow-x: auto; padding: 0 12px 12px; border-radius: 0; }
    .clinical-results #tableau { min-width: 820px; border-collapse: separate; border-spacing: 0; --bs-table-bg: transparent; --bs-table-striped-bg: #f8faf9; --bs-table-hover-bg: #f3f8f5; }
    .clinical-results #tableau thead { position: static; background: #f4f7f6; }
    .clinical-results #tableau thead th {
        padding: 13px 12px;
        border: 0;
        border-bottom: 1px solid #dce7e2;
        color: #627570;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .075em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .clinical-results #tableau tbody tr { border-bottom: 1px solid #edf1ef; }
    .clinical-results #tableau tbody tr:hover { background: #f8fbf9; }
    .clinical-results #tableau td { padding: 14px 12px; border-bottom: 1px solid #edf1ef; color: #394d49; font-size: .82rem; vertical-align: middle; }
    .clinical-results .badge-numero { margin-bottom: 8px; padding: 6px 9px; border-radius: 6px; background: var(--cr-accent); box-shadow: none; color: #fff; font-size: .73rem; }
    .clinical-results .badge-matricule { padding: 4px 7px; border-radius: 5px; background: #eaf2ee; color: #36705d; font-size: .7rem; }
    .clinical-results .assuré-info, .clinical-results .assure-info { color: #70807c; font-size: .76rem; line-height: 1.5; }
    .clinical-results .assuré-info strong, .clinical-results .assure-info strong { color: #2f4541; font-size: .82rem; }
    .clinical-results .actions-cell { min-width: 145px; align-items: flex-start; gap: 7px; }
    .clinical-results .actions-buttons { justify-content: flex-start; gap: 5px; }
    .clinical-results .btn-icon-custom {
        width: 34px;
        height: 34px;
        border: 1px solid #dbe5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: none;
        color: #49645b;
        font-size: .9rem;
    }
    .clinical-results .btn-icon-custom:hover { border-color: var(--cr-accent); background: var(--cr-soft); box-shadow: none; color: var(--cr-accent); transform: translateY(-1px); }
    .clinical-results .btn-icon-custom.btn-print { color: #287c91; }
    .clinical-results .btn-icon-custom.btn-details { color: #536d86; }
    .clinical-results .btn-icon-custom.btn-prelev { color: #32745f; }
    .clinical-results .btn-icon-custom.btn-prelev.inactive { color: #87918e; }
    .clinical-results .dataTables_wrapper, .clinical-results .dt-container { padding: 14px 16px; color: #71817c; font-size: .78rem; }
    .clinical-results .dataTables_filter input, .clinical-results .dt-search input,
    .clinical-results .dataTables_length select, .clinical-results .dt-length select {
        min-height: 35px;
        border: 1px solid #dce6e1 !important;
        border-radius: 7px !important;
        background: #fff;
        box-shadow: none !important;
    }
    @media (max-width: 600px) {
        .clinical-results .results-hero { align-items: flex-start; flex-direction: column; padding: 17px; }
        .clinical-results .table-wrapper { padding-right: 8px; padding-left: 8px; }
    }
</style>
<div class="result-table-container clinical-results clinical-results--analysis">
    <header class="results-hero">
        <div>
            <h2 class="results-hero__title">Bons d’analyse et de radiologie</h2>
            <p class="results-hero__subtitle">Examens validés, détails et gestion des prélèvements</p>
        </div>
        <span class="results-hero__count">{{count($donnees)}} bon(s)</span>
    </header>
    <div class="table-wrapper">
        <table class="table" id="tableau">
            <thead>
                <tr>
                    <th>Actions</th>
                    <th>Numero bon</th>
                    <th>Date</th>
                    <th>Assure</th>
                    <th>Prestataire</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donnees as $value)
                    @php
                        $numbon = $value->numbonanal ?? '';
                        $contact_patient = '';
                        $controller_impression = 'impression_bon_biologie_imagerie';
                        $prel_active = (int) ($value->prelevement ?? 0);
                    @endphp
                    <tr>
                        <td class="actions-cell">
                            <span class="badge-numero">{{$numbon}}</span>
                            <div class="actions-buttons">
                                <a target="_blank" href="{{URL($controller_impression.'/'.$numbon)}}" title="Imprimer le bon">
                                    <button type="button" class="btn-icon-custom btn-print" aria-label="Imprimer le bon">
                                        <i class="ti ti-printer"></i>
                                    </button>
                                </a>
                                <button onclick="offcanvas_universel('details_analyses_radios_validees_montants', '{{$numbon}}', '{{$contact_patient}}', '{{$numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure ?? '')}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" title="Details du bon" type="button" class="btn-icon-custom btn-details" aria-label="Voir les details">ⓘ</button>
                                @if(session()->has('userdata') && (session()->get('userdata')['user_profil'] == '3' || session()->get('userdata')['user_profil'] == '7'))
                                    <button type="button"
                                        class="btn-icon-custom btn-prelev btn-prelev-toggle {{ $prel_active ? '' : 'inactive' }}"
                                        data-numbonanal="{{ $numbon }}"
                                        data-state="{{ $prel_active }}"
                                        title="{{ $prel_active ? 'Desactiver les prelevements' : 'Activer les prelevements' }}"
                                        aria-label="{{ $prel_active ? 'Desactiver les prelevements' : 'Activer les prelevements' }}">
                                        <i class="ti ti-{{ $prel_active ? 'check' : 'ban' }}"></i> 
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td>{{$numbon}}</td>
                        <td>{{date_fr($value->datebon ?? '')}}</td>
                        <td>
                            <span class="badge-matricule">{{$value->matricule}}</span>
                            <div class="assure-info">
                                <strong>{{$value->nomassure ?? ''}}</strong>
                            </div>
                        </td>
                        <td>{{$value->nompresta ?? ''}}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 1.5rem;">Aucun bon trouve.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });

    $(document).on('click', '.btn-prelev-toggle', function(e){
        e.preventDefault();
        var btn = $(this);
        var numbonanal = btn.data('numbonanal');
        var current = parseInt(btn.data('state')) || 0;
        var newState = current ? 0 : 1;

        btn.data('state', newState);
        if(newState){
            btn.removeClass('inactive');
            btn.attr('title', 'Desactiver les prelevements');
            btn.find('i').attr('class', 'ti ti-check');
        }else{
            btn.addClass('inactive');
            btn.attr('title', 'Activer les prelevements');
            btn.find('i').attr('class', 'ti ti-ban');
        }

        var data = {
            prelevement: newState,
            numbonanal: String(numbonanal),
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: '{{ url('mise_a_jour_prelevement') }}',
            type: 'post',
            dataType: 'json',
            data: data,
            error: function(){
                btn.data('state', current);
                if(current){
                    btn.removeClass('inactive');
                    btn.find('i').attr('class', 'ti ti-check');
                }else{
                    btn.addClass('inactive');
                    btn.find('i').attr('class', 'ti ti-ban');
                }
                Swal.fire({ icon: 'error', title: 'Erreur serveur.' });
            }
        });
    });
</script>
