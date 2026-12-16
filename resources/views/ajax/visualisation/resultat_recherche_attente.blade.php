<style>
    /* Variables CSS pour cohérence */
    :root {
        --primary: #667eea;
        --primary-dark: #5568d3;
        --secondary: #764ba2;
        --success: #22c55e;
        --success-dark: #16a34a;
        --warning: #facc15;
        --warning-dark: #d97706;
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

    .result-table-container:hover {
        box-shadow: 0 16px 25px -5px rgba(102, 126, 234, 0.2);
    }

    .table-wrapper {
        overflow: auto;
        border-radius: 16px;
    }

    .table-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .table-wrapper::-webkit-scrollbar-track {
        background: var(--bg-light);
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb {
        background: #f59e0b;
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb:hover {
        background: var(--warning-dark);
    }

    #tableau {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    #tableau thead {
        background: linear-gradient(135deg, #fef9e7 0%, #fef3c7 100%);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    #tableau thead th {
        color: var(--warning-dark);
        font-weight: 700;
        padding: 1.25rem 1.5rem;
        border: none;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #f59e0b;
    }

    #tableau tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: var(--transition);
    }

    #tableau tbody tr:hover {
        background: linear-gradient(90deg, rgba(245, 158, 11, 0.05) 0%, rgba(217, 119, 6, 0.02) 100%);
    }

    #tableau tbody tr:last-child {
        border-bottom: none;
    }

    #tableau td {
        padding: 1rem 1.5rem;
        font-size: 0.9rem;
        color: var(--text-primary);
        font-weight: 500;
        vertical-align: middle;
    }

    #tableau tfoot {
        background: var(--bg-light);
        border-top: 2px solid var(--border-color);
    }

    #tableau tfoot th {
        color: var(--text-secondary);
        font-weight: 600;
        padding: 1rem 1.5rem;
        border: none;
        font-size: 0.85rem;
    }

    .actions-cell {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: center;
    }

    .badge-numero {
        background: linear-gradient(135deg, #f59e0b 0%, var(--warning-dark) 100%);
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
        position: relative;
        overflow: hidden;
    }

    .btn-icon-custom:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .btn-icon-custom:active {
        transform: translateY(0);
    }

    .btn-icon-custom i {
        font-size: 1rem;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, var(--warning-dark) 100%);
        color: #ffffff;
        border-color: #f59e0b;
    }

    .badge-matricule {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.1) 100%);
        color: var(--warning-dark);
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 0.35rem;
    }

    .assuré-info {
        font-size: 0.85rem;
        line-height: 1.6;
    }

    .assuré-info strong {
        color: var(--warning-dark);
        font-weight: 600;
    }

    .dates-badges {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .badge-date {
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        border-left: 3px solid #f59e0b;
        background: rgba(245, 158, 11, 0.08);
        color: var(--text-primary);
    }

    .dataTables_wrapper {
        padding: 0;
    }

    .dataTables_filter,
    .dataTables_info,
    .dataTables_paginate {
        padding: 1rem 1.5rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .dataTables_filter input {
        border-radius: 8px;
        border: 2px solid var(--border-color);
        padding: 0.6rem 1rem;
        font-weight: 500;
        transition: var(--transition);
        margin-left: 0.5rem;
    }

    .dataTables_filter input:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        outline: none;
    }

    .paginate_button {
        background: var(--bg-light);
        color: var(--warning-dark);
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        margin: 0 0.25rem;
        font-weight: 600;
        transition: var(--transition);
        border: 1px solid var(--border-color);
        cursor: pointer;
    }

    .paginate_button:hover {
        background: #f59e0b;
        color: #ffffff;
    }

    .paginate_button.current {
        background: linear-gradient(135deg, #f59e0b 0%, var(--warning-dark) 100%);
        color: #ffffff;
        box-shadow: var(--shadow-md);
    }

    .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    @media (max-width: 1024px) {
        #tableau thead th {
            padding: 1rem 1rem;
            font-size: 0.8rem;
        }

        #tableau td {
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
        }

        .actions-buttons {
            gap: 0.25rem;
        }

        .btn-icon-custom {
            width: 34px;
            height: 34px;
        }
    }

    @media (max-width: 768px) {
        .result-table-container {
            border-radius: 12px;
        }

        #tableau thead th {
            padding: 0.8rem 0.75rem;
            font-size: 0.75rem;
            letter-spacing: 0;
        }

        #tableau td {
            padding: 0.75rem 0.75rem;
            font-size: 0.8rem;
        }

        .badge-numero {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }

        .btn-icon-custom {
            width: 32px;
            height: 32px;
        }

        .btn-icon-custom i {
            font-size: 0.9rem;
        }

        .assuré-info {
            font-size: 0.8rem;
        }

        .badge-date {
            font-size: 0.8rem;
            padding: 0.4rem 0.6rem;
        }

        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        #tableau thead {
            font-size: 0.7rem;
        }

        #tableau thead th {
            padding: 0.6rem 0.5rem;
        }

        #tableau td {
            padding: 0.6rem 0.5rem;
            font-size: 0.75rem;
        }

        .btn-icon-custom {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }

        .badge-numero {
            padding: 0.3rem 0.6rem;
            font-size: 0.75rem;
        }

        .actions-buttons {
            gap: 0.2rem;
        }
    }
</style>
<style>
    .clinical-results {
        --cr-accent: #a85f00;
        --cr-soft: #fff0c2;
        overflow: hidden;
        border: 1px solid #f0d89d;
        border-radius: 15px;
        background: #fffdf8;
        box-shadow: 0 10px 30px rgba(119,78,15,.12);
    }
    .clinical-results:hover { box-shadow: 0 14px 34px rgba(119,78,15,.16); }
    .clinical-results--approved { --cr-accent: #32745f; --cr-soft: #eaf3ef; }
    .clinical-results--pending { --cr-accent: #a85f00; --cr-soft: #fff0c2; }
    .clinical-results--analysis { --cr-accent: #287c91; --cr-soft: #eaf3f5; }
    .clinical-results--rejected { --cr-accent: #9b5555; --cr-soft: #f6eded; }
    .clinical-results .results-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 21px 24px;
        border-bottom: 1px solid #f0dfb8;
        background: var(--cr-soft);
    }
    .clinical-results .results-hero__title {
        margin: 0;
        color: #5c3c0d;
        font-size: 1.08rem;
        font-weight: 750;
    }
    .clinical-results .results-hero__subtitle {
        margin: 5px 0 0;
        color: #8b6a2f;
        font-size: .79rem;
    }
    .clinical-results .results-hero__count {
        flex: 0 0 auto;
        padding: 8px 12px;
        border: 1px solid rgba(168,95,0,.2);
        border-radius: 8px;
        background: #fffaf0;
        color: var(--cr-accent);
        font-size: .76rem;
        font-weight: 800;
        white-space: nowrap;
    }
    .clinical-results .table-wrapper { overflow-x: auto; padding: 0 12px 12px; border-radius: 0; }
    .clinical-results #tableau { min-width: 820px; border-collapse: separate; border-spacing: 0; --bs-table-bg: transparent; --bs-table-striped-bg: #fffdf8; --bs-table-hover-bg: #fff6dc; }
    .clinical-results #tableau thead { position: static; background: #fff8e6; }
    .clinical-results #tableau thead th {
        padding: 13px 12px;
        border: 0;
        border-bottom: 1px solid #f0dfb8;
        color: #795722;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .075em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .clinical-results #tableau tbody tr { border-bottom: 1px solid #f5ebd4; }
    .clinical-results #tableau tbody tr:hover { background: #fff6dc; }
    .clinical-results #tableau td {
        padding: 14px 12px;
        border-bottom: 1px solid #f5ebd4;
        color: #51452f;
        font-size: .82rem;
        vertical-align: middle;
    }
    .clinical-results .badge-numero {
        margin-bottom: 8px;
        padding: 6px 9px;
        border-radius: 6px;
        background: #ffd166;
        box-shadow: none;
        color: #684300;
        font-size: .73rem;
    }
    .clinical-results .badge-matricule { padding: 4px 7px; border-radius: 5px; background: #fff0c2; color: #895300; font-size: .7rem; }
    .clinical-results .assuré-info, .clinical-results .assure-info { color: #806b48; font-size: .76rem; line-height: 1.5; }
    .clinical-results .assuré-info strong, .clinical-results .assure-info strong { color: #503c1e; font-size: .82rem; }
    .clinical-results .actions-cell { min-width: 145px; align-items: flex-start; gap: 7px; }
    .clinical-results .btn-icon-custom {
        width: 34px;
        height: 34px;
        border: 1px solid #f0d79d;
        border-radius: 8px;
        background: #fffaf0;
        box-shadow: none;
        color: #995600;
        font-size: .9rem;
    }
    .clinical-results .btn-icon-custom:hover { border-color: var(--cr-accent); background: var(--cr-soft); box-shadow: none; color: var(--cr-accent); transform: translateY(-1px); }
    .clinical-results .btn-icon-custom.btn-print { color: #b65b32; }
    .clinical-results .btn-icon-custom.btn-details { color: #986a32; }
    .clinical-results .btn-icon-custom.btn-edit { color: #a85f00; }
    .clinical-results .dates-badges { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; }
    .clinical-results .badge-date { padding: 5px 8px; border: 1px solid #f1dfb8; border-radius: 6px; background: #fff8e7; color: #806029; font-size: .7rem; }
    .clinical-results .dataTables_wrapper, .clinical-results .dt-container { padding: 14px 16px; color: #71817c; font-size: .78rem; }
    .clinical-results .dataTables_filter input, .clinical-results .dt-search input,
    .clinical-results .dataTables_length select, .clinical-results .dt-length select {
        min-height: 35px;
        border: 1px solid #ead8b5 !important;
        border-radius: 7px !important;
        background: #fff;
        box-shadow: none !important;
    }
    .clinical-results .dataTables_paginate .paginate_button, .clinical-results .dt-paging-button { border-radius: 6px !important; }
    .clinical-results--fullscreen {
        position: fixed !important;
        z-index: 1090;
        inset: 0;
        width: 100vw;
        max-width: none !important;
        height: 100vh;
        height: 100dvh;
        overflow: auto;
        margin: 0;
        padding: 16px !important;
        background: rgba(88, 57, 13, .68);
    }
    .clinical-results--fullscreen .result-table-container {
        display: flex;
        width: 100%;
        max-width: 1800px;
        min-height: calc(100vh - 32px);
        min-height: calc(100dvh - 32px);
        flex-direction: column;
        margin: 0 auto;
    }
    .clinical-results--fullscreen .table-wrapper { flex: 1; min-height: 0; }
    .clinical-results .results-fullscreen-close {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid #efcf83;
        border-radius: 8px;
        background: #fff;
        color: #8a5200;
        font-size: .76rem;
        font-weight: 750;
        white-space: nowrap;
    }
    .clinical-results .results-fullscreen-close:hover { background: #fff0c2; }
    @media (max-width: 600px) {
        .clinical-results .results-hero { align-items: flex-start; flex-direction: column; padding: 17px; }
        .clinical-results .table-wrapper { padding-right: 8px; padding-left: 8px; }
        .clinical-results--fullscreen { padding: 0 !important; }
        .clinical-results--fullscreen .result-table-container { min-height: 100vh; min-height: 100dvh; border-radius: 0; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y clinical-results--fullscreen" role="dialog" aria-modal="true" aria-label="Résultats des demandes en attente">
<div class="result-table-container clinical-results clinical-results--pending">
    <header class="results-hero">
        <div>
            <h2 class="results-hero__title">Demandes en attente</h2>
            <p class="results-hero__subtitle">Dossiers à examiner et à traiter</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="results-hero__count">{{count($donnees)}} dossier(s)</span>
            <button type="button" class="results-fullscreen-close" onclick="$(this).closest('.clinical-results--fullscreen').remove();" aria-label="Fermer l’affichage plein écran">
                <i class="ti ti-x"></i> Fermer
            </button>
        </div>
    </header>
    <div class="table-wrapper">
        <table id="tableau" class="table table-striped" role="table">
            <thead>
                <tr role="row">
                    <th role="columnheader" scope="col"><i class="ti ti-clock"></i> Actions</th>
                    <th role="columnheader" scope="col"><i class="ti ti-home-heart"></i> Prestataire</th>
                    <th role="columnheader" scope="col"><i class="ti ti-user-check"></i> Assuré</th>
                    <th role="columnheader" scope="col"><i class="ti ti-building"></i> Société</th>
                    <th role="columnheader" scope="col"><i class="ti ti-calendar-clock"></i> Dates</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees as $value)
                    <tr role="row">
                        <td class="actions-cell" role="cell">
                            <span class="badge-numero">{{$value->numbon}}</span>
                            @if(session()->get('userdata')['user_codpresta'] == 1)
                                @if(($type_affichage == 'hospit_maternite')||($type_affichage == 'soins_dentaires'))
                                <button onclick="traiter_demande('hospit_maternite', '{{$value->numbon}}');" title="Traiter la demande" type="button" class="btn-icon-custom btn-edit" aria-label="Traiter la demande">
                                    <i class="ti ti-edit"></i>
                                </button>
                                @endif

                                @if($type_affichage == 'analyse_radio')
                                <button onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" title="Traiter la demande" type="button" class="btn-icon-custom btn-edit" aria-label="Traiter la demande">
                                    <i class="ti ti-edit"></i>
                                </button>
                                @endif
                            @endif
                        </td>
                        <td role="cell">{{$value->nompresta}}</td>
                        <td role="cell">
                            <span class="badge-matricule">{{$value->matricule}}</span>
                            <div class="assuré-info">
                                <strong>{{$value->nomassure}}</strong><br>
                                {{$value->contact_patient}}
                            </div>
                        </td>
                        <td role="cell">{{$value->nomcli}}</td>
                        <td role="cell">
                            <div class="dates-badges">
                                <span class="badge-date">
                                    ⏳ {{date_fr($value->datedemande)}} {{$value->heuredemande}}
                                </span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr role="row">
                    <th role="columnheader" scope="col"><i class="ti ti-clock"></i> Actions</th>
                    <th role="columnheader" scope="col"><i class="ti ti-home-heart"></i> Prestataire</th>
                    <th role="columnheader" scope="col"><i class="ti ti-user-check"></i> Assuré</th>
                    <th role="columnheader" scope="col"><i class="ti ti-building"></i> Société</th>
                    <th role="columnheader" scope="col"><i class="ti ti-calendar-clock"></i> Dates</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</div>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
