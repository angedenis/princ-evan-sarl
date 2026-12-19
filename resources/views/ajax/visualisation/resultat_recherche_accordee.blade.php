
@php use App\Models\All_model; $all_model = new All_model(); @endphp

<style>
    .clinical-results {
        --primary: #1d78a9;
        --primary-dark: #155d87;
        --secondary: #104c70;
        --success: #16a34a;
        --success-dark: #15803d;
        --danger: #ef4444;
        --info: #3b82f6;
        --text-primary: #203d50;
        --text-secondary: #668093;
        --text-muted: #9ca3af;
        --bg-light: #f3f8fb;
        --border-color: #dce8ee;
        --shadow-sm: 0 1px 2px rgba(21,93,135,.05);
        --shadow-md: 0 4px 12px rgba(21,93,135,.08);
        --shadow-lg: 0 12px 30px rgba(21,93,135,.1);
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
        background: var(--primary);
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb:hover {
        background: var(--primary-dark);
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

    .btn-code {
        background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%);
        color: #ffffff;
        border-color: #ec4899;
    }

    .btn-send {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: #ffffff;
        border-color: var(--success);
    }

    .btn-send.disabled {
        background: linear-gradient(135deg, var(--text-muted) 0%, #9ca3af 100%);
        color: #ffffff;
        border-color: var(--text-muted);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .btn-cancel {
        background: linear-gradient(135deg, var(--danger) 0%, #b91c1c 100%);
        color: #ffffff;
        border-color: var(--danger);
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

    .assuré-info {
        font-size: 0.85rem;
        line-height: 1.6;
    }

    .assuré-info strong {
        color: var(--primary);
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
        border-left: 3px solid var(--primary);
        background: rgba(102, 126, 234, 0.08);
        color: var(--text-primary);
    }

    .badge-date.sent {
        border-left-color: var(--primary);
        background: rgba(102, 126, 234, 0.08);
    }

    .badge-date.treated {
        border-left-color: var(--success);
        background: rgba(34, 197, 94, 0.08);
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
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .paginate_button {
        background: var(--bg-light);
        color: var(--primary);
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        margin: 0 0.25rem;
        font-weight: 600;
        transition: var(--transition);
        border: 1px solid var(--border-color);
        cursor: pointer;
    }

    .paginate_button:hover {
        background: var(--primary);
        color: #ffffff;
    }

    .paginate_button.current {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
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
        --cr-accent: #16834a;
        --cr-accent-dark: #12633b;
        --cr-soft: #eff8f1;
        --cr-line: #dceade;
        overflow: hidden;
        border: 1px solid var(--cr-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 18px 48px rgba(24,62,38,.16);
    }
    .clinical-results:hover { box-shadow: 0 22px 56px rgba(24,62,38,.2); }

    .clinical-results--approved { --cr-accent: #1d78a9; --cr-accent-dark: #155d87; --cr-soft: #edf6fb; --cr-line: #d5e7f0; }
    .clinical-results--pending { --cr-accent: #c98212; --cr-accent-dark: #945b0b; --cr-soft: #fff8e9; --cr-line: #f0dfb8; }
    .clinical-results--analysis { --cr-accent: #1d78a9; --cr-accent-dark: #155d87; --cr-soft: #edf6fb; --cr-line: #d5e7f0; }
    .clinical-results--rejected { --cr-accent: #c62828; --cr-accent-dark: #9f1f1f; --cr-soft: #fff3f3; --cr-line: #f0d1d1; }

    .clinical-results .results-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 22px 26px;
        border-bottom: 0;
        background: linear-gradient(118deg,#193c29 0%,#1d5b39 60%,#16834a 100%);
    }

    .clinical-results .results-hero__copy {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .clinical-results .results-hero__icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 15px;
        background: rgba(255,255,255,.12);
        color: #e1f4e5;
        font-size: 1.4rem;
    }

    .clinical-results .results-hero__eyebrow {
        display: block;
        margin-bottom: 4px;
        color: #c5e8ce;
        font-size: .64rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .clinical-results .results-hero__title {
        margin: 0;
        color: #fff;
        font-size: 1.15rem;
        font-weight: 750;
        letter-spacing: -.015em;
    }

    .clinical-results .results-hero__subtitle {
        margin: 5px 0 0;
        color: rgba(255,255,255,.76);
        font-size: .79rem;
    }

    .clinical-results .results-hero__count {
        flex: 0 0 auto;
        padding: 8px 12px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 999px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: .76rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .clinical-results .table-wrapper {
        overflow-x: auto;
        padding: 14px 16px 16px;
        border-radius: 0;
        scrollbar-color: #9bc9aa #f1f7f2;
        scrollbar-width: thin;
    }

    .clinical-results #tableau {
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0;
        --bs-table-bg: transparent;
        --bs-table-striped-bg: #fbfdfb;
        --bs-table-hover-bg: #f0f8f2;
    }

    .clinical-results #tableau thead {
        position: static;
        background: #f0f7f1;
    }

    .clinical-results #tableau thead th {
        padding: 13px 12px;
        border: 0;
        border-bottom: 1px solid var(--cr-line);
        color: #496352;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .075em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .clinical-results #tableau tbody tr {
        border-bottom: 1px solid #e8eee9;
    }

    .clinical-results #tableau tbody tr:hover {
        background: #f1f8f2;
    }

    .clinical-results #tableau td {
        padding: 14px 12px;
        border-bottom: 1px solid #e8eee9;
        color: #35443a;
        font-size: .82rem;
        font-weight: 500;
        vertical-align: middle;
    }

    .clinical-results #tableau tfoot {
        background: #f3f8f4;
    }

    .clinical-results #tableau tfoot th {
        padding: 12px;
        color: #52675a;
        font-size: .72rem;
    }

    .clinical-results .badge-numero {
        margin-bottom: 8px;
        padding: 7px 10px;
        border: 1px solid rgba(22,131,74,.16);
        border-radius: 8px;
        background: var(--cr-soft);
        box-shadow: none;
        color: var(--cr-accent-dark);
        font-size: .73rem;
        letter-spacing: .025em;
    }

    .clinical-results .badge-matricule {
        padding: 4px 7px;
        border-radius: 6px;
        background: #eaf5ec;
        color: #23653c;
        font-size: .7rem;
    }

    .clinical-results .assuré-info,
    .clinical-results .assure-info {
        color: #647368;
        font-size: .76rem;
        line-height: 1.5;
    }

    .clinical-results .assuré-info strong,
    .clinical-results .assure-info strong {
        color: #263d2e;
        font-size: .82rem;
    }

    .clinical-results .actions-cell {
        min-width: 145px;
        align-items: flex-start;
        gap: 7px;
    }

    .clinical-results .actions-buttons {
        justify-content: flex-start;
        gap: 5px;
    }

    .clinical-results .btn-icon-custom {
        width: 34px;
        height: 34px;
        border: 1px solid #e0e9e2;
        border-radius: 9px;
        background: #fff;
        box-shadow: none;
        color: #42604c;
        font-size: .9rem;
    }

    .clinical-results .btn-icon-custom:hover {
        border-color: var(--cr-accent);
        background: var(--cr-soft);
        box-shadow: none;
        color: var(--cr-accent);
        transform: translateY(-1px);
    }

    .clinical-results .btn-icon-custom.btn-print { color: #16834a; }
    .clinical-results .btn-icon-custom.btn-details { color: #52665a; }
    .clinical-results .btn-icon-custom.btn-code { color: #a36a13; }
    .clinical-results .btn-icon-custom.btn-send { color: #32745f; }
    .clinical-results .btn-icon-custom.btn-cancel { color: #b45745; }
    .clinical-results .btn-icon-custom.btn-prelev { color: #32745f; }
    .clinical-results .btn-icon-custom.btn-edit { color: #a36a13; }
    .clinical-results .btn-icon-custom.btn-resend { width: auto; padding: 0 10px; }
    .clinical-results .btn-icon-custom.btn-prelev.inactive { color: #87918e; }
    .clinical-results .btn-icon-custom.btn-send.disabled {
        border-color: #e5e9e6;
        background: #f3f5f3;
        color: #87918a;
        cursor: not-allowed;
        opacity: .7;
    }

    .clinical-results .dates-badges {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .clinical-results .badge-date {
        padding: 5px 8px;
        border: 1px solid #e1ebe3;
        border-radius: 6px;
        background: #f8fbf8;
        color: #53665a;
        font-size: .7rem;
    }

    .clinical-results .badge-date.sent { background: #f2f5f2; color: #65756a; }
    .clinical-results .badge-date.treated { border-color: #cce4d1; background: #edf7ef; color: #2e7043; }
    .clinical-results .motif-refus-badge {
        padding: 9px 11px;
        border: 1px solid #f1e0cf;
        border-radius: 8px;
        background: #fff8f0;
        color: #805844;
        font-size: .78rem;
        line-height: 1.45;
    }

    .clinical-results .operator-badge {
        display: inline-flex;
        padding: 5px 8px;
        border-radius: 6px;
        background: #edf6ef;
        color: #42604c;
        font-size: .74rem;
        font-weight: 650;
    }

    .clinical-results .dataTables_wrapper,
    .clinical-results .dt-container {
        padding: 14px 16px;
        color: #68766d;
        font-size: .78rem;
    }

    .clinical-results .dataTables_filter input,
    .clinical-results .dt-search input,
    .clinical-results .dataTables_length select,
    .clinical-results .dt-length select {
        min-height: 35px;
        border: 1px solid #dfe8e1 !important;
        border-radius: 9px !important;
        background: #fff;
        box-shadow: none !important;
    }

    .clinical-results .dataTables_filter input:focus,
    .clinical-results .dt-search input:focus {
        border-color: var(--cr-accent) !important;
        box-shadow: 0 0 0 3px rgba(22,131,74,.1) !important;
        outline: none;
    }

    .clinical-results .dataTables_paginate .paginate_button,
    .clinical-results .dt-paging-button {
        border-radius: 6px !important;
    }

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
        background: rgba(19,40,28,.72);
        backdrop-filter: blur(7px);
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
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 9px;
        background: #fff;
        color: #255a37;
        font-size: .76rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .clinical-results .results-fullscreen-close:hover { background: #eff8f1; }
    .clinical-results .results-fullscreen-close:focus-visible {
        outline: 3px solid rgba(255,255,255,.45);
        outline-offset: 2px;
    }

    @media (max-width: 600px) {
        .clinical-results .results-hero { align-items: flex-start; flex-direction: column; padding: 17px; }
        .clinical-results .table-wrapper { padding-right: 8px; padding-left: 8px; }
        .clinical-results--fullscreen { padding: 0 !important; }
        .clinical-results--fullscreen .result-table-container { min-height: 100vh; min-height: 100dvh; border-radius: 0; }
    }
</style>
<style>
    body.details-modal-open.modal-blur::before {
        display: none !important;
    }

    .clinical-results--fullscreen.details-modal-background {
        filter: blur(2px);
        -webkit-filter: blur(2px);
        transition: filter 0.2s ease;
    }

    #modal_universel_historique.details-modal-compact .modal-historique-custom {
        width: calc(100% - 2rem) !important;
        max-width: 520px !important;
    }
</style>
<style>
    .clinical-results--fullscreen {
        padding: 14px !important;
        background: #edf3f6;
        backdrop-filter: none;
    }

    .clinical-results--fullscreen .result-table-container {
        max-width: 1600px;
        min-height: calc(100vh - 28px);
        min-height: calc(100dvh - 28px);
        border: 1px solid #dce8ee;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 12px 36px rgba(21, 64, 91, .08);
    }

    .clinical-results--fullscreen .result-table-container:hover {
        box-shadow: 0 12px 36px rgba(21, 64, 91, .08);
    }

    .clinical-results .results-hero {
        min-height: 82px;
        padding: 16px 22px;
        border-bottom: 1px solid #dce8ee;
        background: #f5f9fb;
    }

    .clinical-results .results-hero__copy {
        gap: 12px;
    }

    .clinical-results .results-hero__icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        border: 0;
        border-radius: 10px;
        background: #e3f0f7;
        color: #1d78a9;
        font-size: 1.15rem;
    }

    .clinical-results .results-hero__eyebrow {
        color: #155d87;
        font-size: .62rem;
        letter-spacing: .1em;
    }

    .clinical-results .results-hero__title {
        color: #203d50;
        font-size: 1.08rem;
    }

    .clinical-results .results-hero__subtitle {
        color: #668093;
        font-size: .75rem;
    }

    .clinical-results .results-hero__count {
        padding: 7px 10px;
        border: 1px solid #cfe2ed;
        border-radius: 7px;
        background: #edf6fb;
        color: #155d87;
        font-size: .72rem;
    }

    .clinical-results .results-fullscreen-close {
        border-color: #cbdde8;
        border-radius: 7px;
        background: #fff;
        color: #426277;
    }

    .clinical-results .results-fullscreen-close:hover {
        border-color: #b7d5e5;
        background: #edf6fb;
        color: #155d87;
    }

    .clinical-results .table-wrapper {
        padding: 14px 18px 18px;
        scrollbar-color: #9abed0 #f1f6f9;
    }

    .clinical-results #tableau {
        min-width: 1020px;
        --bs-table-striped-bg: #f8fbfd;
        --bs-table-hover-bg: #f0f7fa;
    }

    .clinical-results #tableau thead {
        background: #f3f8fb;
    }

    .clinical-results #tableau thead th {
        padding: 12px 14px;
        border-bottom: 1px solid #dce8ee;
        color: #526e80;
        font-size: .65rem;
        letter-spacing: .08em;
    }

    .clinical-results #tableau tbody tr {
        border-bottom: 1px solid #e8eff3;
    }

    .clinical-results #tableau tbody tr:hover {
        background: #f2f8fb;
    }

    .clinical-results #tableau td {
        padding: 14px;
        border-bottom: 1px solid #e8eff3;
        color: #405d70;
        font-size: .8rem;
    }

    .clinical-results #tableau tfoot {
        background: #f3f8fb;
    }

    .clinical-results #tableau tfoot th {
        color: #526e80;
    }

    .clinical-results .dossier-cell {
        min-width: 230px;
    }

    .clinical-results .badge-numero {
        display: inline-flex;
        margin: 0 0 7px;
        padding: 6px 9px;
        border: 1px solid #cfe2ed;
        border-radius: 6px;
        background: #edf6fb;
        box-shadow: none;
        color: #155d87;
        font-size: .7rem;
    }

    .clinical-results .badge-matricule {
        display: block;
        width: fit-content;
        margin: 0 0 6px;
        padding: 3px 6px;
        border-radius: 5px;
        background: #f0f4f6;
        color: #526e80;
        font-size: .65rem;
    }

    .clinical-results .assuré-info,
    .clinical-results .assure-info {
        color: #668093;
        font-size: .73rem;
        line-height: 1.45;
    }

    .clinical-results .assuré-info strong,
    .clinical-results .assure-info strong {
        color: #203d50;
        font-size: .79rem;
    }

    .clinical-results .provider-cell {
        display: flex;
        min-width: 180px;
        flex-direction: column;
        gap: 5px;
    }

    .clinical-results .provider-cell strong {
        color: #203d50;
        font-size: .8rem;
        font-weight: 750;
    }

    .clinical-results .provider-cell span {
        color: #668093;
        font-size: .72rem;
    }

    .clinical-results .dates-badges {
        gap: 5px;
    }

    .clinical-results .badge-date {
        padding: 5px 7px;
        border-color: #e1eaf0;
        border-radius: 5px;
        background: #f7fafc;
        color: #526e80;
        font-size: .67rem;
    }

    .clinical-results .badge-date.sent {
        background: #f1f6f9;
        color: #607989;
    }

    .clinical-results .badge-date.treated {
        border-color: #cfe2ed;
        background: #edf6fb;
        color: #155d87;
    }

    .clinical-results .actions-cell {
        display: table-cell;
        min-width: 178px;
        vertical-align: middle;
    }

    .clinical-results .actions-buttons {
        justify-content: flex-start;
        gap: 6px;
    }

    .clinical-results .btn-icon-custom {
        width: 32px;
        height: 32px;
        border: 1px solid #dce8ee;
        border-radius: 7px;
        background: #fff;
        box-shadow: none;
        color: #426277;
        font-size: .82rem;
    }

    .clinical-results .btn-icon-custom.btn-print,
    .clinical-results .btn-icon-custom.btn-details,
    .clinical-results .btn-icon-custom.btn-send,
    .clinical-results .btn-icon-custom.btn-prelev {
        color: #1d78a9;
    }

    .clinical-results .btn-icon-custom.btn-code,
    .clinical-results .btn-icon-custom.btn-edit {
        color: #a36a13;
    }

    .clinical-results .btn-icon-custom.btn-cancel {
        color: #b45745;
    }

    .clinical-results .dataTables_wrapper,
    .clinical-results .dt-container {
        padding: 12px 18px;
        color: #668093;
        font-size: .75rem;
    }

    .clinical-results .dataTables_filter input,
    .clinical-results .dt-search input,
    .clinical-results .dataTables_length select,
    .clinical-results .dt-length select {
        min-height: 34px;
        border: 1px solid #cbdde8 !important;
        border-radius: 7px !important;
    }

    .clinical-results .dataTables_filter input:focus,
    .clinical-results .dt-search input:focus {
        border-color: #1d78a9 !important;
        box-shadow: 0 0 0 3px rgba(29,120,169,.12) !important;
    }

    .clinical-results .dataTables_paginate .paginate_button.current,
    .clinical-results .dt-paging-button.current {
        border-color: #155d87 !important;
        background: #155d87 !important;
        color: #fff !important;
    }

    @media (max-width: 600px) {
        .clinical-results--fullscreen {
            padding: 0 !important;
            background: #fff;
        }

        .clinical-results--fullscreen .result-table-container {
            min-height: 100vh;
            min-height: 100dvh;
            border: 0;
            border-radius: 0;
        }

        .clinical-results .results-hero {
            gap: 12px;
        }

        .clinical-results .results-hero__copy {
            align-items: flex-start;
        }

        .clinical-results .results-hero__count {
            white-space: normal;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y clinical-results--fullscreen" role="dialog" aria-modal="true" aria-label="Résultats des prises en charge accordées">
<div class="result-table-container clinical-results clinical-results--approved">
    <header class="results-hero">
        <div class="results-hero__copy">
            <span class="results-hero__icon" aria-hidden="true"><i class="ti ti-circle-check"></i></span>
            <div>
                <span class="results-hero__eyebrow">Registre des prises en charge</span>
                <h2 class="results-hero__title">Dossiers validés</h2>
                <p class="results-hero__subtitle">Bénéficiaires, établissements, chronologie et actions associées</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="results-hero__count"><i class="ti ti-files" aria-hidden="true"></i> {{count($donnees)}} dossier(s)</span>
            <button type="button" class="results-fullscreen-close" onclick="$(this).closest('.clinical-results--fullscreen').remove();" aria-label="Fermer l’affichage plein écran">
                <i class="ti ti-x"></i> Fermer
            </button>
        </div>
    </header>
    <div class="table-wrapper">
        <table id="tableau" class="table table-striped" role="table">
            <thead>
                <tr role="row">
                    <th role="columnheader" scope="col"><i class="ti ti-folder"></i> Dossier</th>
                    <th role="columnheader" scope="col"><i class="ti ti-building-hospital"></i> Établissement</th>
                    <th role="columnheader" scope="col"><i class="ti ti-timeline"></i> Chronologie</th>
                    <th role="columnheader" scope="col"><i class="ti ti-adjustments"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees as $value)
                    @php
                        $infos_code_validation = [];
                        $radical = \App\Support\RequestNumber::radicalFromNumber($value->numbon);
                        if($radical == 'OP')
                        {
                            $contact_patient = $value->contact_patient;
                            $datedemande = "0000-00-00";
                            $heuredemande = "00:00:00";
                        }elseif($radical == 'SD')
                        {
                            $infos_demande_soumise = $all_model->informations_de_la_demande_soumise_soins_dentaires($value->numbon);
                            if(count($infos_demande_soumise) > 0)
                            {
                                $contact_patient = $infos_demande_soumise[0]->contact_patient;
                                $datedemande = $infos_demande_soumise[0]->datedemande;
                                $heuredemande = $infos_demande_soumise[0]->heuredemande;
                            }else
                            {
                                $contact_patient = "";
                                $datedemande = "0000-00-00";
                                $heuredemande = "00:00:00";exit;
                            }
                        }else
                        {
                            $infos_demande_soumise = $all_model->informations_de_la_demande_soumise($value->numbon);
                            if(count($infos_demande_soumise) > 0)
                            {
                                $contact_patient = $infos_demande_soumise[0]->contact_patient;
                                $datedemande = $infos_demande_soumise[0]->datedemande;
                                $heuredemande = $infos_demande_soumise[0]->heuredemande;
                            }else
                            {
                                $contact_patient = "";
                                $datedemande = "0000-00-00";
                                $heuredemande = "00:00:00";
                            }
                        }

                        $is_examen = in_array($radical, ['ANA', 'RAD'], true);
                        if($is_examen)
                        {
                            $controller_impression = 'impression_bon_biologie_imagerie';
                        }else{$controller_impression = 'imprimer';}

                        if(session()->get('userdata')['user_codpresta'] == 1){$infos_code_validation = $all_model->get_table_where('codevaldemande', 'numdemande', $value->numbon);}

                    @endphp
                    <tr role="row">
                        <td class="dossier-cell" role="cell">
                            <span class="badge-numero">{{$value->numbon}}</span>
                            <span class="badge-matricule">{{$value->matricule}}</span>
                            <div class="assuré-info">
                                <strong>{{$value->nomassure}}</strong><br>
                                {{$contact_patient}}
                            </div>
                        </td>
                        <td role="cell">
                            <div class="provider-cell">
                                <strong>{{$value->nompresta}}</strong>
                                <span>{{$value->nomcli}}</span>
                            </div>
                        </td>
                        <td role="cell">
                            <div class="dates-badges">
                                @if($type_affichage != 'optique')
                                <span class="badge-date sent">
                                    📤 {{date_fr($datedemande) ?? ""}} {{$heuredemande ?? ""}}
                                </span>
                                @endif
                                <span class="badge-date treated">
                                    ✓ {{date_fr($value->datetraite)}} {{$value->heuretraite}}
                                </span>
                            </div>
                        </td>
                        <td class="actions-cell" role="cell">
                            <div class="actions-buttons">
                                <a target="_blank" href="{{URL($controller_impression.'/'.$value->numbon)}}" title="Imprimer la demande">
                                    <button type="button" class="btn-icon-custom btn-print" aria-label="Imprimer la demande">
                                        <i class="ti ti-printer"></i>
                                    </button>
                                </a>
                                @if($type_affichage == 'soins_dentaires')
                                <button
                                    type="button"
                                    class="btn-icon-custom btn-details btn-open-details-modal"
                                    data-detail-parametre="details_dentaires"
                                    data-numbon="{{ $value->numbon }}"
                                    data-contact="{{ $contact_patient }}"
                                    data-matricule="{{ $value->matricule }}"
                                    data-nomassure="{{ $value->nomassure }}"
                                    title="Détails de la prise en charge"
                                    aria-label="Voir les détails">ⓘ</button>
                                @endif
                                @if($type_affichage == 'analyse_radio')
                                <button
                                    type="button"
                                    class="btn-icon-custom btn-details btn-open-details-modal"
                                    data-detail-parametre="details_analyses_radios_validees_refusees"
                                    data-numbon="{{ $value->numbon }}"
                                    data-contact="{{ $contact_patient }}"
                                    data-matricule="{{ $value->matricule }}"
                                    data-nomassure="{{ $value->nomassure }}"
                                    title="Détails de la prise en charge"
                                    aria-label="Voir les détails">ⓘ</button>
                                @endif
                                @if(($type_affichage == 'optique')&&(session()->get('userdata')['user_codpresta'] == 1))
                                <a target="_blank" href="{{URL('code/'.$value->numbon)}}" title="Imprimer le code de validation">
                                    <button type="button" class="btn-icon-custom btn-code" aria-label="Imprimer le code">
                                        <i class="ti ti-key"></i>
                                    </button>
                                </a>
                                @endif
                                @if(session()->get('userdata')['user_codpresta'] == 1)
                                    <button @if(count($infos_code_validation) > 0) onclick="offcanvas_universel('envoi_code_validation', 'codevaldemande', '{{$contact_patient}}', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" title="Envoyer le code de validation" class="btn-icon-custom btn-send" type="button" @else class="btn-icon-custom btn-send disabled" type="button" @endif>
                                        @if(count($infos_code_validation) > 0)
                                            <i class="ti ti-send"></i>
                                        @else
                                            <i class="ti ti-database-off"></i>
                                        @endif
                                    </button>

                                    <button onclick="offcanvas_universel('annuler_prise_en_charge', '{{$value->numbon}}', '{{$contact_patient}}', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" title="Annuler la demande" type="button" class="btn-icon-custom btn-cancel" aria-label="Annuler la demande">
                                        <i class="ti ti-x"></i>
                                    </button>
                                @endif
                                @php
                                    if (isset($value->prelevement)) {
                                        $prel_active = (int)$value->prelevement;
                                    } else {
                                        $prel_active = isset($value->prelevements_active) ? (int)$value->prelevements_active : 0;
                                    }
                                    $ident_a_envoyer = $value->numbonanal ?? $value->numbon ?? '';
                                @endphp
                                @if($is_examen && session()->has('userdata') && (session()->get('userdata')['user_profil'] == '3' || session()->get('userdata')['user_profil'] == '7'))
                                <button type="button"
                                    class="btn-icon-custom btn-prelev btn-prelev-toggle {{ $prel_active ? '' : 'inactive' }}"
                                    data-numbon="{{ $value->numbon ?? '' }}"
                                    data-numbonanal="{{ $value->numbonanal ?? '' }}"
                                    data-state="{{ $prel_active }}"
                                    title="{{ $prel_active ? 'Désactiver les prélèvements' : 'Activer les prélèvements' }}"
                                    aria-label="{{ $prel_active ? 'Désactiver les prélèvements' : 'Activer les prélèvements' }}">
                                    <i class="ti ti-{{ $prel_active ? 'check' : 'ban' }}"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr role="row">
                    <th role="columnheader" scope="col"><i class="ti ti-folder"></i> Dossier</th>
                    <th role="columnheader" scope="col"><i class="ti ti-building-hospital"></i> Établissement</th>
                    <th role="columnheader" scope="col"><i class="ti ti-timeline"></i> Chronologie</th>
                    <th role="columnheader" scope="col"><i class="ti ti-adjustments"></i> Actions</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</div>
<script>
    function ouvrirDetailsDansModal(parametre, numbon, contact, matricule, nomassure) {
        var action = document.getElementById('action_offcanvas_universel');
        var modalTrigger = document.getElementById('btn_declenche_modal_universel_historique');
        var modal = document.getElementById('modal_universel_historique');
        var title = document.getElementById('titre_modal_historique');
        var body = document.getElementById('body_modal_historique');

        if (!action || !modalTrigger || !modal || !title || !body) {
            console.error('Impossible d’ouvrir les détails : les éléments du modal ou la route sont introuvables.');
            return;
        }

        if (!modal.dataset.detailsCompactCleanupBound) {
            var clearDetailsModalState = function() {
                this.classList.remove('details-modal-compact');
                document.body.classList.remove('modal-blur');
                document.body.classList.remove('details-modal-open');
                document.querySelectorAll('.details-modal-background').forEach(function(layer) {
                    layer.classList.remove('details-modal-background');
                });
            };
            modal.addEventListener('hide.bs.modal', clearDetailsModalState);
            modal.addEventListener('hidden.bs.modal', clearDetailsModalState);
            modal.dataset.detailsCompactCleanupBound = 'true';
        }
        modal.classList.add('details-modal-compact');
        document.body.classList.add('details-modal-open');
        document.body.classList.add('modal-blur');
        var backgroundModal = document.querySelector('.clinical-results--fullscreen[role="dialog"]');
        if (backgroundModal) {
            backgroundModal.classList.add('details-modal-background');
        }
        title.textContent = 'Détails de la prise en charge — ' + numbon;
        body.innerHTML = '<div class="text-center p-4"><span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Chargement des détails…</div>';
        modalTrigger.click();

        $.ajax({
            url: action.value,
            type: 'post',
            data: {
                parametre: parametre,
                table: numbon,
                champ_bd: contact,
                numbon: numbon,
                matricule: matricule,
                nomassure: nomassure,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                body.innerHTML = response;
                body.querySelectorAll('.offcanvas-header').forEach(function(header) {
                    header.remove();
                });
            },
            error: function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Impossible de charger les détails de cette prise en charge.';
                var alert = document.createElement('div');
                alert.className = 'alert alert-danger mb-0';
                alert.setAttribute('role', 'alert');
                alert.textContent = message;
                body.innerHTML = '';
                body.appendChild(alert);
            }
        });
    }

    $(document).off('click.detailsModal', '.btn-open-details-modal').on('click.detailsModal', '.btn-open-details-modal', function() {
        var button = this;
        ouvrirDetailsDansModal(
            button.dataset.detailParametre,
            button.dataset.numbon,
            button.dataset.contact,
            button.dataset.matricule,
            button.dataset.nomassure
        );
    });

    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>

<script>
    // Gestion du toggle des prélèvements pour les examens
    $(document).on('click', '.btn-prelev-toggle', function(e){
        e.preventDefault();
        var btn = $(this);
                if(btn.prop('disabled')) return; // Empêche double clic
        btn.prop('disabled', true);
        var numbon = btn.data('numbon');
        var current = parseInt(btn.data('state')) || 0;
        var newState = current ? 0 : 1;

        // Affichage immédiat (optimiste)
        btn.data('state', newState);
        if(newState){
            btn.removeClass('btn-secondary').addClass('btn-success');
            btn.attr('title', 'Désactiver les prélèvements');
            btn.find('i').attr('class', 'tf-icons ti ti-check');
        }else{
            btn.removeClass('btn-success').addClass('btn-secondary');
            btn.attr('title', 'Activer les prélèvements');
            btn.find('i').attr('class', 'tf-icons ti ti-ban');
        }

        // Préparer payload
        var data = {
            prelevement: newState,
            _token: '{{ csrf_token() }}'
        };

        // construire payload : préférer numbonanal, sinon numbon
        var numbonanal = btn.data('numbonanal') || '';
        var numbon_simple = numbon || '';
        if(numbonanal && numbonanal !== ''){
            data.numbonanal = String(numbonanal);
        } else if(numbon_simple && numbon_simple !== ''){
            data.numbonanal = String(numbon_simple);
        }

        // forcer prelevement en chaîne '0' ou '1'
        data.prelevement = newState ? '1' : '0';

        console.log('Payload mise_a_jour_prelevement:', data);

        // Envoyer requête AJAX pour persister via l'endpoint existant
        $.ajax({
            url: 'mise_a_jour_prelevement',
            method: 'POST',
            data: data,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(resp){
                // La route `mise_a_jour_prelevement` renvoie { success: true/false, message: ... }
                if(resp && resp.success){
                    console.log('Prélevements mis à jour pour '+numbon);
                }else{
                    // rollback UI
                    var rollback = newState ? 0 : 1;
                    btn.data('state', rollback);
                    if(rollback){
                        btn.removeClass('btn-secondary').addClass('btn-success');
                        btn.attr('title', 'Désactiver les prélèvements');
                        btn.find('i').attr('class', 'tf-icons ti ti-check');
                    }else{
                        btn.removeClass('btn-success').addClass('btn-secondary');
                        btn.attr('title', 'Activer les prélèvements');
                        btn.find('i').attr('class', 'tf-icons ti ti-ban');
                    }
                    alert(resp.message || 'Impossible de mettre à jour l\'état des prélèvements');
                }
            },
            error: function(err){
                // rollback UI
                btn.data('state', current);
                if(current){
                    btn.removeClass('btn-secondary').addClass('btn-success');
                    btn.attr('title', 'Désactiver les prélèvements');
                    btn.find('i').attr('class', 'tf-icons ti ti-check');
                }else{
                    btn.removeClass('btn-success').addClass('btn-secondary');
                    btn.attr('title', 'Activer les prélèvements');
                    btn.find('i').attr('class', 'tf-icons ti ti-ban');
                }
                // Si le serveur a renvoyé un message JSON, l'afficher ; sinon afficher responseText
                try{
                    if(err && err.responseJSON && err.responseJSON.message){
                        alert('Erreur: ' + err.responseJSON.message);
                    } else if(err && err.responseText){
                        // montrer le body brut (utile pour debugging 400)
                        alert('Erreur serveur (raw): ' + err.responseText);
                    } else {
                        alert('Erreur serveur lors de la mise à jour des prélèvements');
                    }
                }catch(e){
                    console.error('Erreur affichage message serveur', e);
                    alert('Erreur serveur lors de la mise à jour des prélèvements');
                }
            }
        });
    });
</script>
