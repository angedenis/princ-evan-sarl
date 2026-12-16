@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    /* Modern UI & Impression */
    @media print {
        #modalListeFamille .modal-footer, #modalListeFamille .btn-close, .btn, .modal-backdrop, .modal-header button { display: none !important; }
        #modalListeFamille .modal-content { box-shadow: none !important; border: none !important; }
        #etat-imprimable { font-size: 12pt; }
        #etat-imprimable table { width: 100%; border-collapse: collapse; }
        #etat-imprimable th, #etat-imprimable td { border: 1px solid #333; padding: 6px; }
        body { background: #fff !important; }
    }
    #etat-imprimable th { background: #58b8e5; color: #fff; }

    /* Modern Card & Table */
    .modern-card {
        background: linear-gradient(120deg, #e3f2fd 0%, #f8fafc 100%);
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(88,184,229,0.10), 0 1.5px 6px rgba(0,0,0,0.07);
        padding: 24px 18px 18px 18px;
        margin-bottom: 32px;
        border: 1.5px solid #58b8e5;
    }
    .modern-badge {
        background: #58b8e5;
        color: #fff;
        border-radius: 8px;
        font-size: 12pt;
        padding: 6px 14px;
        margin-right: 6px;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(88,184,229,0.10);
    }
    .modern-btn {
        border-radius: 20px;
        font-weight: 600;
        font-size: 11pt;
        padding: 7px 18px;
        margin: 2px 4px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.13);
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn-success {
        background: #2f8a4f;
        color: #fff;
        border: none;
    }
    .modern-btn-info {
        background: #58b8e5;
        color: #fff;
        border: none;
    }
    .modern-btn-success:hover, .modern-btn-info:hover {
        filter: brightness(0.95);
        color: #fff;
    }
    .modern-table thead th {
        background: #58b8e5;
        color: #fff;
        font-size: 12pt;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
    }
    .modern-table tbody td, .modern-table tbody th {
        background: #f8fafc;
        font-size: 11pt;
        vertical-align: middle;
    }
    .modern-table tr {
        border-bottom: 1px solid #e3f2fd;
    }
    .modern-divider {
        border-left: 2px dashed #58b8e5;
        height: 100%;
        margin: 0 10px;
    }
    .modern-search-box {
        background: #f1f8fb;
        border-radius: 10px;
        padding: 18px 12px 8px 12px;
        margin-bottom: 10px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.07);
    }
    .modern-search-box .row {
        --bs-gutter-x: 1rem;
    }
    .modern-search-box .form-control {
        background: #fff;
        border: 1px solid #cfe8f9;
        border-radius: 10px;
        min-height: 42px;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .modern-search-box .form-control:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 0.2rem rgba(88, 184, 229, 0.15);
    }
    .modern-search-box .search-operator {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        font-size: 0.85rem;
        font-weight: 800;
        color: #475569;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }
    .modern-search-box .search-operator::before,
    .modern-search-box .search-operator::after {
        content: "";
        display: block;
        height: 1px;
        background: linear-gradient(90deg, rgba(88,184,229,0), rgba(88,184,229,0.8), rgba(88,184,229,0));
        flex: 1;
    }
    .modern-search-box .search-operator::before { margin-right: 0.75rem; }
    .modern-search-box .search-operator::after { margin-left: 0.75rem; }
    .modern-label {
        font-size: 13px;
        font-weight: 600;
        color: #58b8e5;
    }
    .modern-section-title {
        font-size: 18pt;
        font-weight: 700;
        color: #58b8e5;
        margin-bottom: 18px;
    }

    .famille-assure-autocomplete-menu {
        z-index: 1090;
        min-width: 280px;
        max-height: 260px;
        overflow-x: hidden;
        overflow-y: auto;
        padding: 6px;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.18);
    }

    .famille-assure-autocomplete-menu .ui-menu-item {
        padding: 2px;
    }

    .famille-assure-autocomplete-menu .ui-menu-item-wrapper {
        display: block;
        padding: 9px 12px;
        border: 0;
        border-radius: 8px;
        color: #24364b;
        cursor: pointer;
        line-height: 1.4;
        white-space: normal;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .famille-assure-autocomplete-menu .ui-menu-item-wrapper:hover,
    .famille-assure-autocomplete-menu .ui-menu-item-wrapper.ui-state-active,
    .famille-assure-autocomplete-menu .ui-menu-item-wrapper.ui-state-focus {
        margin: 0;
        border: 0;
        background: #eaf4ff !important;
        color: #174ea6 !important;
    }

    .page-familles .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.4rem;
        border-radius: 16px;
        background: linear-gradient(115deg, #0879b8 0%, #0ea5e9 58%, #38bdf8 100%);
        color: #fff;
        box-shadow: 0 12px 26px rgba(2, 132, 199, 0.2);
        margin-bottom: 1.5rem;
    }

    .page-familles .page-header .title {
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .page-familles .modern-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        border: 1px solid #e2e8f0;
        padding: 1.25rem;
    }

    .page-familles .nav-tabs .nav-link {
        font-weight: 700;
        border-radius: 10px;
        color: #475569;
        background: transparent;
        border: 1px solid transparent;
        margin: 0 4px;
        padding: 0.75rem 1rem;
        transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    }

    .page-familles .nav-tabs .nav-link:hover {
        color: #1d4ed8;
        background: #f1f7ff;
    }

    .page-familles .nav-tabs .nav-link.active {
        color: #1d4ed8;
        background: #eff6ff;
        border-color: #bfdbfe;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
    }

    .page-familles .nav-tabs .modern-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 10px;
        background: #e0f2fe;
        color: #0369a1;
        box-shadow: none;
    }

    .page-familles .modern-section-title {
        color: #0f3557;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }

    .page-familles .modern-section-title .tf-icons {
        color: #0284c7;
        margin-right: 0.4rem;
    }

    .page-familles .famille-client-table-search {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 0.75rem;
    }

    .page-familles .famille-client-table-search .dataTables_filter {
        float: none;
        width: min(100%, 420px);
        text-align: left;
    }

    .page-familles .famille-client-table-search .dataTables_filter label {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin: 0;
        color: #334e68;
        font-size: 0.85rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .page-familles .famille-client-table-search .dataTables_filter input {
        flex: 1;
        width: 100%;
        min-width: 0;
        min-height: 40px;
        margin: 0;
        padding: 0.55rem 0.8rem;
        border: 1px solid #cbd9e6 !important;
        border-radius: 9px;
        background: #fff !important;
        color: #183b5b !important;
        box-shadow: none !important;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .page-familles .famille-client-table-search .dataTables_filter input:hover {
        border-color: #94b9d1 !important;
        background: #fff !important;
        color: #183b5b !important;
    }

    .page-familles .famille-client-table-search .dataTables_filter input:focus {
        border-color: #38a3d8 !important;
        background: #fff !important;
        color: #183b5b !important;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.13) !important;
        outline: 0;
    }

    .page-familles .famille-client-table-search .dataTables_filter input::placeholder {
        color: #94a3b8 !important;
        opacity: 1;
    }

    .page-familles .dataTables_wrapper .dataTables_length,
    .page-familles .dataTables_wrapper .dataTables_info,
    .page-familles .dataTables_wrapper .dataTables_paginate {
        color: #52677b;
    }

    .page-familles .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        border: 1px solid #bfdbfe !important;
        border-radius: 7px;
        background: #eff6ff !important;
        color: #1d4ed8 !important;
    }

    @media (max-width: 575.98px) {
        .page-familles .famille-client-table-search {
            justify-content: stretch;
        }

        .page-familles .famille-client-table-search .dataTables_filter {
            width: 100%;
        }

        .page-familles .famille-client-table-search .dataTables_filter label {
            align-items: stretch;
            flex-direction: column;
            gap: 0.4rem;
        }
    }

    .page-familles .modern-search-box {
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: linear-gradient(145deg, #f8fbff 0%, #f1f7fc 100%);
        box-shadow: none;
    }

    .famille-search-intro {
        margin-bottom: 1.15rem;
    }

    .famille-search-intro strong {
        display: block;
        color: #183b5b;
        font-size: 1rem;
        font-weight: 700;
    }

    .famille-search-intro span {
        color: #64748b;
        font-size: 0.875rem;
    }

    .famille-search-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: end;
        gap: 0.75rem;
    }

    .famille-search-field {
        min-width: 0;
    }

    .famille-search-field .modern-label {
        display: block;
        margin-bottom: 0.45rem;
        color: #334e68;
        font-size: 0.82rem;
        letter-spacing: 0.01em;
    }

    .famille-search-field .form-control {
        min-height: 46px;
        padding: 0.65rem 0.85rem;
        border-color: #cbd9e6;
        border-radius: 9px;
        color: #183b5b;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .famille-search-field .form-control::placeholder {
        color: #94a3b8;
    }

    .famille-search-field .form-control:focus {
        border-color: #38a3d8;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.13);
    }

    .famille-search-grid .search-operator {
        align-self: center;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
        padding-top: 1.6rem;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    .famille-search-grid .search-operator::before,
    .famille-search-grid .search-operator::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #cbd9e6;
    }

    .famille-search-grid .search-operator::before { margin-right: 0.35rem; }
    .famille-search-grid .search-operator::after { margin-left: 0.35rem; }

    .famille-search-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1rem;
    }

    .page-familles .modern-btn {
        min-height: 40px;
        padding: 0.55rem 1rem;
        border-radius: 9px;
        box-shadow: none;
        font-size: 0.9rem;
        transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }

    .page-familles .modern-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(15, 23, 42, 0.14);
    }

    .page-familles .modern-btn-success {
        background: #16834a;
    }

    .page-familles .modern-btn-info {
        background: #087eaf;
    }

    .page-familles .modern-table thead th {
        padding: 0.85rem 1rem;
        background: #eff6fb;
        color: #34516b !important;
        border-bottom: 1px solid #dbe7f0;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .page-familles .modern-table tbody td {
        padding: 0.8rem 1rem;
        background: #fff;
        border-color: #edf2f7;
    }

    .page-familles .modern-table tbody tr:hover td {
        background: #f8fbff;
    }

    .page-familles .modern-table .modern-badge {
        display: inline-flex;
        align-items: center;
        min-height: 30px;
        margin: 2px 4px 2px 0;
        padding: 5px 10px;
        border-radius: 7px;
        background: #eef6fb;
        color: #24536f;
        box-shadow: none;
        font-size: 0.85rem;
    }

    @media (max-width: 1199.98px) {
        .famille-search-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 0.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .page-familles .modern-card {
            padding: 0.85rem;
        }

        .page-familles .page-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 1rem;
        }

        .page-familles .nav-tabs .nav-link {
            margin: 0 2px;
            padding: 0.65rem 0.5rem;
            font-size: 0.85rem;
        }

        .page-familles .nav-tabs .modern-badge {
            width: 27px;
            height: 27px;
            margin-right: 3px;
        }

        .page-familles .modern-search-box {
            padding: 1rem;
        }

        .famille-search-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 0.65rem;
        }

        .famille-search-grid .search-operator {
            justify-self: center;
            padding-top: 0;
            width: min(100%, 160px);
        }

        .famille-search-grid .search-operator::before,
        .famille-search-grid .search-operator::after {
            background: #d7e3ed;
        }

        .famille-search-actions,
        .famille-search-actions .modern-btn {
            width: 100%;
        }
    }

    .vue-modal .modal-content {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #dbeafe;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
    }

    .vue-modal .modal-header {
        background: #0ea5e9;
        color: #fff;
        border-bottom: none;
    }

    .vue-modal .modal-title {
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .vue-modal .modal-body {
        background: #f8fafc;
    }

    .vue-pill {
        background: #e0f2fe;
        color: #1e3a8a;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .vue-filter-card {
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
    }

    .vue-filter-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #1e3a8a;
        font-weight: 700;
        margin-bottom: 4px;
        display: inline-block;
    }

    .vue-table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .vue-table thead th {
        background: #1d4ed8;
        color: #fff;
        font-size: 12pt;
    }

    .vue-table tbody td,
    .vue-table tbody th {
        background: #fff;
        font-size: 11pt;
    }

    .vue-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 10px 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 12px 12px;
    }

    .vue-btn {
        border-radius: 999px;
        font-weight: 600;
        padding: 6px 14px;
    }

    .vue-btn-primary {
        background: #2563eb;
        color: #fff;
        border: none;
    }

    .vue-btn-muted {
        background: #e2e8f0;
        color: #0f172a;
        border: none;
    }

    :root {
        --famille-ink: #171a20;
        --famille-muted: #727985;
        --famille-red: #df1010;
        --famille-border: #e7e9ed;
    }

    .page-familles {
        color: var(--famille-ink);
    }

    .page-familles .page-header {
        position: relative;
        overflow: hidden;
        min-height: 118px;
        padding: 1.4rem 1.6rem 1.4rem 1.9rem;
        border: 1px solid #282c33;
        border-radius: 12px;
        background: var(--famille-ink);
        box-shadow: none;
    }

    .page-familles .page-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: var(--famille-red);
        content: "";
    }

    .page-familles .page-header .title {
        color: #fff;
        font-size: clamp(1.2rem, 2vw, 1.65rem);
        letter-spacing: -0.02em;
        text-transform: none;
    }

    .page-familles .page-kicker {
        display: block;
        margin-bottom: 5px;
        color: #ffb6b6;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .page-familles .page-header .title .tf-icons {
        margin-right: 0.55rem;
        color: #ff7777;
    }

    .page-familles .page-header .text-white-50 {
        color: #c3c7ce !important;
    }

    .page-familles .page-header a {
        color: #ffb6b6 !important;
    }

    .page-familles .modern-card {
        padding: 1.25rem;
        border: 1px solid var(--famille-border);
        border-radius: 12px;
        background: #fff;
        box-shadow: none;
    }

    .page-familles #familleTabs {
        display: flex;
        gap: 8px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--famille-border) !important;
    }

    .page-familles .nav-tabs .nav-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 48px;
        margin: 0;
        padding: 0.7rem 1rem;
        border: 1px solid transparent;
        border-radius: 8px;
        background: #f7f8fa;
        color: #555d68;
        font-size: 0.84rem;
        font-weight: 750;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .page-familles .nav-tabs .nav-link:hover {
        border-color: #f0caca;
        background: #fff4f4;
        color: #a51616;
    }

    .page-familles .nav-tabs .nav-link.active {
        border-color: #f0caca;
        background: #fff1f1;
        color: #a51616;
        box-shadow: none;
    }

    .page-familles .nav-tabs .modern-badge {
        width: 30px;
        height: 30px;
        margin: 0;
        border-radius: 8px;
        background: #fff;
        color: var(--famille-red);
    }

    .page-familles .modern-section-title {
        color: var(--famille-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .page-familles .modern-section-title .tf-icons {
        color: var(--famille-red);
    }

    .page-familles .modern-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .page-familles .modern-table thead th {
        padding: 0.8rem 1rem;
        border: 0;
        background: var(--famille-ink);
        color: #fff !important;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .page-familles .modern-table tbody td {
        padding: 0.8rem 1rem;
        border-color: #eef0f3;
        background: #fff;
        color: #454b55;
        vertical-align: middle;
    }

    .page-familles .modern-table tbody tr:hover td {
        background: #fff5f5;
    }

    .page-familles .modern-table .modern-badge {
        min-height: 28px;
        margin: 2px 4px 2px 0;
        padding: 5px 9px;
        border: 1px solid #e7e9ed;
        border-radius: 7px;
        background: #f7f8fa;
        color: #353b45;
        box-shadow: none;
        font-size: 0.78rem;
    }

    .page-familles .modern-badge {
        border: 1px solid #e7e9ed;
        background: #f7f8fa;
        color: #353b45;
        box-shadow: none;
    }

    .page-familles .modern-divider {
        border-left-color: #e7e9ed;
    }

    .page-familles .modern-btn {
        min-height: 38px;
        margin: 2px 4px 2px 0;
        padding: 0.5rem 0.8rem;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
        color: #353b45;
        box-shadow: none;
        font-size: 0.78rem;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .page-familles .modern-btn:hover {
        transform: none;
        border-color: #f0aaaa;
        background: #fff1f1;
        color: #a51616;
        box-shadow: none;
        filter: none;
    }

    .page-familles .modern-btn-success,
    .page-familles .modern-btn-info {
        border-color: var(--famille-red);
        background: var(--famille-red);
        color: #fff;
    }

    .page-familles .modern-btn-success:hover,
    .page-familles .modern-btn-info:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    .page-familles .modern-search-box {
        padding: 1.2rem;
        border: 1px solid var(--famille-border);
        border-radius: 10px;
        background: #f8f9fb;
        box-shadow: none;
    }

    .famille-search-intro strong {
        color: var(--famille-ink);
    }

    .famille-search-intro span,
    .famille-search-grid .search-operator {
        color: var(--famille-muted);
    }

    .famille-search-field .modern-label {
        color: #373d46;
    }

    .famille-search-field .form-control,
    .page-familles .modern-search-box .form-control {
        min-height: 43px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
        color: var(--famille-ink);
        box-shadow: none;
    }

    .famille-search-field .form-control:focus,
    .page-familles .modern-search-box .form-control:focus {
        border-color: #ed7373;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09);
    }

    .page-familles .nav-tabs .nav-link:focus-visible,
    .page-familles .modern-btn:focus-visible {
        outline: 0;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.15);
    }

    .famille-search-grid .search-operator::before,
    .famille-search-grid .search-operator::after {
        background: #dfe2e7;
    }

    .page-familles .modern-search-box .search-operator::before,
    .page-familles .modern-search-box .search-operator::after {
        background: #dfe2e7;
    }

    .page-familles .famille-client-table-search .dataTables_filter label {
        color: #454b55;
    }

    .page-familles .famille-client-table-search .dataTables_filter input {
        border-color: #dfe2e7 !important;
        color: var(--famille-ink) !important;
    }

    .page-familles .famille-client-table-search .dataTables_filter input:hover,
    .page-familles .famille-client-table-search .dataTables_filter input:focus {
        border-color: #ed7373 !important;
        background: #fff !important;
        color: var(--famille-ink) !important;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09) !important;
    }

    .page-familles .dataTables_wrapper .dataTables_length,
    .page-familles .dataTables_wrapper .dataTables_info,
    .page-familles .dataTables_wrapper .dataTables_paginate {
        color: var(--famille-muted);
    }

    .page-familles .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .page-familles .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        border: 1px solid #f0caca !important;
        border-radius: 7px;
        background: #fff1f1 !important;
        color: #a51616 !important;
    }

    .page-familles .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border: 1px solid #f0caca !important;
        background: #fff1f1 !important;
        color: #a51616 !important;
    }

    .famille-assure-autocomplete-menu {
        border-color: var(--famille-border);
        border-radius: 9px;
    }

    .famille-assure-autocomplete-menu .ui-menu-item-wrapper:hover,
    .famille-assure-autocomplete-menu .ui-menu-item-wrapper.ui-state-active,
    .famille-assure-autocomplete-menu .ui-menu-item-wrapper.ui-state-focus {
        background: #fff1f1 !important;
        color: #a51616 !important;
    }

    .vue-modal .modal-content {
        border-color: var(--famille-border);
        border-radius: 12px;
        box-shadow: 0 20px 45px rgba(23, 26, 32, 0.18);
    }

    .vue-modal .modal-header {
        position: relative;
        background: var(--famille-ink);
        color: #fff;
    }

    .vue-modal .modal-header .btn-close,
    #modalConsosQuotidiennes .modal-header .btn-close,
    #modalConsosPeriode .modal-header .btn-close,
    #modalConsommations .modal-header .btn-close {
        filter: invert(1);
        opacity: 0.85;
    }

    .vue-modal .modal-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--famille-red);
        content: "";
    }

    .vue-modal .modal-body {
        background: #f8f9fb;
    }

    .vue-pill {
        background: #fff1f1;
        color: #a51616;
        font-size: 0.78rem;
    }

    .vue-filter-card {
        border-color: var(--famille-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .vue-filter-label {
        color: #454b55;
    }

    .vue-table {
        border-color: var(--famille-border);
        border-radius: 9px;
    }

    .vue-table thead th {
        background: var(--famille-ink);
        color: #fff;
        font-size: 0.78rem;
    }

    .vue-table tbody td,
    .vue-table tbody th {
        background: #fff;
        font-size: 0.78rem;
    }

    .vue-table-footer {
        border-color: var(--famille-border);
    }

    .vue-btn {
        border-radius: 8px;
    }

    .vue-btn-primary {
        background: var(--famille-red);
        color: #fff;
    }

    .vue-btn-primary:hover {
        background: #bd0b0b;
        color: #fff;
    }

    .vue-btn-muted {
        background: #f1f2f4;
        color: #353b45;
    }

    .vue-btn-muted:hover {
        background: #e7e9ed;
        color: #171a20;
    }

    #etat-imprimable th {
        background: var(--famille-ink);
        color: #fff;
    }

    #modalConsosQuotidiennes .modal-header,
    #modalConsosPeriode .modal-header,
    #modalConsommations .modal-header {
        background: var(--famille-ink);
        color: #fff;
    }

    #modalConsosQuotidiennes .bg-label-primary,
    #modalConsosPeriode .bg-label-primary,
    #modalConsommations .bg-label-primary {
        background: #fff1f1 !important;
        color: #a51616 !important;
    }

    #modalConsosQuotidiennes .btn-primary,
    #modalConsosPeriode .btn-primary,
    #modalConsommations .btn-primary,
    #btn-imprimer-famille {
        border-color: var(--famille-red);
        background: var(--famille-red);
        color: #fff;
    }

    #modalConsosQuotidiennes .btn-primary:hover,
    #modalConsosPeriode .btn-primary:hover,
    #modalConsommations .btn-primary:hover,
    #btn-imprimer-famille:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    @media (max-width: 767.98px) {
        .page-familles .modern-card {
            padding: 0.9rem;
        }

        .page-familles .nav-tabs {
            flex-direction: column;
        }

        .page-familles .nav-tabs .nav-link {
            justify-content: flex-start;
        }
    }

    .page-familles .family-workspace {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: start;
        gap: 0;
        padding: 24px;
        border-radius: 14px;
    }

    .family-nav-column {
        position: sticky;
        top: 16px;
        padding: 18px 14px;
        border: 1px solid #e7e9ed;
        border-radius: 11px;
        background: #f7f8fa;
    }

    .family-nav-label {
        margin: 0 0 12px 8px;
        color: #858b95;
        font-size: 0.64rem;
        font-weight: 850;
        letter-spacing: 0.14em;
    }

    .family-workspace #familleTabs {
        display: grid;
        grid-template-columns: 1fr;
        gap: 7px;
        margin: 0 !important;
        padding: 0;
        border: 0 !important;
    }

    .family-workspace #familleTabs .nav-link {
        display: grid;
        grid-template-columns: 38px minmax(0, 1fr) 14px;
        align-items: center;
        width: 100%;
        min-height: 62px;
        padding: 9px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        text-align: left;
    }

    .family-workspace #familleTabs .nav-link.active {
        border-color: #f0caca;
        background: #fff;
        box-shadow: 0 4px 12px rgba(23, 26, 32, 0.05);
    }

    .family-workspace #familleTabs .modern-badge {
        width: 34px;
        height: 34px;
        background: #fff1f1;
    }

    .family-tab-copy {
        display: grid;
        gap: 3px;
        min-width: 0;
    }

    .family-tab-copy strong {
        color: #353b45;
        font-size: 0.78rem;
        font-weight: 750;
    }

    .family-tab-copy small {
        color: #858b95;
        font-size: 0.68rem;
        font-weight: 500;
    }

    .family-workspace #familleTabs .nav-link.active .family-tab-copy strong {
        color: #a51616;
    }

    .family-tab-arrow {
        color: #a5aab2;
        font-size: 0.9rem;
    }

    .family-workspace #familleTabs .nav-link.active .family-tab-arrow {
        color: var(--famille-red);
    }

    .family-nav-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 20px;
        padding: 12px 9px 0;
        border-top: 1px solid #e2e4e8;
        color: #858b95;
        font-size: 0.72rem;
    }

    .family-nav-note .ti {
        flex: 0 0 auto;
        color: var(--famille-red);
        font-size: 1rem;
    }

    .family-nav-note p {
        margin: 0;
        line-height: 1.5;
    }

    .family-content {
        min-width: 0;
        padding: 4px 0;
    }

    .family-pane-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        padding: 4px 2px 16px;
        border-bottom: 1px solid #e7e9ed;
    }

    .family-pane-kicker {
        display: block;
        margin-bottom: 5px;
        color: #a51616;
        font-size: 0.64rem;
        font-weight: 850;
        letter-spacing: 0.12em;
    }

    .family-pane-heading h2 {
        margin: 0;
        color: #171a20;
        font-size: clamp(1.15rem, 2vw, 1.45rem);
        font-weight: 750;
        letter-spacing: -0.025em;
    }

    .family-pane-heading p {
        max-width: 650px;
        margin: 5px 0 0;
        color: #727985;
        font-size: 0.8rem;
        line-height: 1.5;
    }

    .family-pane-icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid #f0caca;
        border-radius: 10px;
        background: #fff1f1;
        color: var(--famille-red);
        font-size: 1.35rem;
    }

    .page-familles .modern-table tbody td {
        padding: 14px 12px;
    }

    .family-client-code {
        display: block;
        margin-bottom: 3px;
        color: #a51616;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.06em;
    }

    .family-client-name {
        display: block;
        color: #171a20;
        font-size: 0.86rem;
        font-weight: 750;
    }

    .family-client-phone {
        color: #555d68;
        font-size: 0.8rem;
    }

    .family-client-modal .family-client-phone-mobile {
        display: none;
    }

    .family-client-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .family-client-actions .modern-btn {
        margin: 0;
    }

    .family-client-modal .modal-content {
        overflow: hidden;
        border: 1px solid var(--famille-border);
        border-radius: 16px;
        box-shadow: 0 24px 64px rgba(23, 26, 32, 0.24);
    }

    .family-client-modal .modal-dialog {
        width: calc(100% - 1.5rem);
        max-width: 1100px;
    }

    .family-client-modal .modal-header {
        position: relative;
        align-items: flex-start;
        gap: 18px;
        padding: 24px 28px;
        border: 0;
        background: linear-gradient(120deg, var(--famille-ink), #303640);
        color: #fff;
    }

    .family-client-modal .modal-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--famille-red);
        content: "";
    }

    .family-client-modal-heading {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .family-client-modal-icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.08);
        color: #ffb6b6;
        font-size: 1.5rem;
    }

    .family-client-modal .family-pane-kicker {
        margin-bottom: 4px;
        color: #ffb6b6;
    }

    .family-client-modal .modal-title {
        color: #fff;
        font-size: 1.3rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .family-client-modal-description {
        margin-top: 5px;
        color: rgba(255, 255, 255, 0.72);
        font-size: 0.82rem;
        line-height: 1.5;
    }

    .family-client-modal-close {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
        color: rgba(255, 255, 255, 0.78);
        font-size: 1.15rem;
        transition: background-color 0.18s ease, color 0.18s ease;
    }

    .family-client-modal-close:hover,
    .family-client-modal-close:focus-visible {
        border-color: rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.16);
        color: #fff;
    }

    .family-client-modal-close:focus-visible {
        outline: 2px solid #ffb6b6;
        outline-offset: 2px;
    }

    .family-client-modal .modal-body {
        padding: 24px 28px 28px;
        background: #f7f8fa;
    }

    .family-client-modal-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .family-client-modal-toolbar strong {
        display: block;
        color: var(--famille-ink);
        font-size: 0.95rem;
        font-weight: 750;
    }

    .family-client-modal-toolbar p {
        margin: 3px 0 0;
        color: var(--famille-muted);
        font-size: 0.78rem;
    }

    .family-client-modal-search-hint {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
        padding: 7px 10px;
        border: 1px solid var(--famille-border);
        border-radius: 999px;
        background: #fff;
        color: var(--famille-muted);
        font-size: 0.72rem;
        font-weight: 650;
    }

    .family-client-modal-search-hint .ti {
        color: var(--famille-red);
        font-size: 0.9rem;
    }

    .family-client-modal-table-wrap {
        padding: 14px;
        border: 1px solid var(--famille-border);
        border-radius: 12px;
        background: #fff;
    }

    .family-client-modal .modern-table {
        width: 100% !important;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
    }

    .family-client-modal #table_liste_clients_famille th:first-child,
    .family-client-modal #table_liste_clients_famille td:first-child {
        width: 40% !important;
    }

    .family-client-modal #table_liste_clients_famille th:nth-child(2),
    .family-client-modal #table_liste_clients_famille td:nth-child(2) {
        width: 25% !important;
    }

    .family-client-modal #table_liste_clients_famille th:last-child,
    .family-client-modal #table_liste_clients_famille td:last-child {
        width: 35% !important;
    }

    .family-client-modal .modern-table thead th {
        padding: 0.8rem 1rem;
        border: 0;
        background: var(--famille-ink);
        color: #fff !important;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .family-client-modal .modern-table tbody td {
        padding: 14px 12px;
        border-color: #eef0f3;
        background: #fff;
        color: #454b55;
        vertical-align: middle;
    }

    .family-client-modal .modern-table tbody tr:hover td {
        background: #fff5f5;
    }

    .family-client-modal .modern-btn {
        min-height: 36px;
        margin: 0;
        padding: 0.45rem 0.65rem;
        border-radius: 8px;
        box-shadow: none;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .family-client-modal .btn-creer-famille {
        border-color: var(--famille-red);
        background: var(--famille-red);
        color: #fff;
    }

    .family-client-modal .btn-creer-famille:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    .family-client-modal .famille-client-table-search .dataTables_filter {
        float: none;
        margin-bottom: 12px;
        text-align: left;
    }

    .family-client-modal .famille-client-table-search .dataTables_filter label {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #454b55;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .family-client-modal .famille-client-table-search .dataTables_filter input {
        width: min(340px, 100%);
        height: 40px;
        margin-left: 0 !important;
        padding: 0 12px;
        border: 1px solid #dfe2e7 !important;
        border-radius: 8px;
        background: #fff !important;
        color: var(--famille-ink) !important;
        box-shadow: none !important;
    }

    .family-client-modal .famille-client-table-search .dataTables_filter input:focus {
        border-color: #ed7373 !important;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09) !important;
    }

    .family-client-modal .modern-table thead th:first-child {
        border-top-left-radius: 8px;
    }

    .family-client-modal .modern-table thead th:last-child {
        border-top-right-radius: 8px;
    }

    .family-client-modal .btn-voir-familles {
        border: 1px solid #dfe2e7;
        background: #f7f8fa;
        color: var(--famille-ink);
    }

    .family-client-modal .btn-voir-familles:hover {
        border-color: #f0caca;
        background: #fff1f1;
        color: #a51616;
    }

    #modalFicheFamille .modal-content {
        max-height: 92vh;
        overflow: hidden;
        border: 1px solid #e7e9ed;
        border-radius: 12px;
    }

    #modalFicheFamille .modal-header {
        position: relative;
        background: #171a20;
        color: #fff;
    }

    #modalFicheFamille .modal-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--famille-red);
        content: "";
    }

    #modalFicheFamille .modal-title {
        color: #fff;
        font-weight: 750;
    }

    #modalFicheFamille .btn-close {
        filter: invert(1);
        opacity: 0.85;
    }

    #ficheFamilleModalContent {
        overflow: auto;
        min-height: 220px;
        padding: 18px;
        background: #f8f9fb;
    }

    #ficheFamilleModalContent > .container,
    #ficheFamilleModalContent > .container-fluid,
    #ficheFamilleModalContent > .container-xxl {
        width: 100%;
        max-width: 100%;
        padding: 0;
    }

    .page-familles .modern-search-box {
        padding: 18px;
    }

    .famille-search-grid {
        grid-template-columns: minmax(0, 1fr);
        align-items: stretch;
        gap: 12px;
    }

    .famille-search-grid .search-operator {
        display: none;
    }

    .famille-search-field {
        position: relative;
        padding: 14px;
        border: 1px solid #e7e9ed;
        border-radius: 9px;
        background: #fff;
    }

    .family-search-index {
        display: inline-flex;
        margin-bottom: 12px;
        color: #a51616;
        font-size: 0.66rem;
        font-weight: 850;
        letter-spacing: 0.12em;
    }

    .family-search-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 14px;
        padding: 13px 15px;
        border: 1px solid #e1e4e9;
        border-left: 4px solid #8b929c;
        border-radius: 12px;
        background: linear-gradient(120deg, #fff, #f7f8fa);
        box-shadow: 0 6px 18px rgba(23, 26, 32, 0.06);
        color: #353b45;
        font-size: 0.84rem;
        font-weight: 600;
        line-height: 1.45;
        animation: family-search-alert-in 0.2s ease-out;
    }

    .family-search-alert[hidden] {
        display: none;
    }

    #modalFicheFamille .family-beneficiary-overlay {
        position: absolute;
        z-index: 20;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(12px, 3vw, 32px);
        background: rgba(18, 20, 25, 0.68);
        backdrop-filter: blur(5px);
    }

    #modalFicheFamille .family-beneficiary-overlay[hidden] {
        display: none;
    }

    #modalFicheFamille .family-beneficiary-dialog {
        display: flex;
        width: min(1180px, 100%);
        max-height: calc(100vh - 48px);
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 20px;
        background: #f7f8fa;
        box-shadow: 0 28px 80px rgba(0, 0, 0, 0.35);
        animation: family-beneficiary-dialog-in 0.2s ease-out;
    }

    #modalFicheFamille .family-beneficiary-dialog-header {
        display: flex;
        min-height: 72px;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 20px;
        background: #191b20;
        color: #fff;
    }

    #modalFicheFamille .family-beneficiary-dialog-header span {
        display: block;
        margin-bottom: 3px;
        color: #ff9a9d;
        font-size: 0.64rem;
        font-weight: 750;
        letter-spacing: 0.12em;
    }

    #modalFicheFamille .family-beneficiary-dialog-header h3 {
        margin: 0;
        color: #fff;
        font-size: 1.05rem;
        font-weight: 700;
    }

    #modalFicheFamille .family-beneficiary-dialog-close {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        font-size: 1.2rem;
    }

    #modalFicheFamille .family-beneficiary-dialog-close:hover {
        background: #d71920;
    }

    #familyBeneficiaryModalContent {
        min-height: 180px;
        overflow: auto;
        padding: clamp(10px, 2vw, 20px);
    }

    @keyframes family-beneficiary-dialog-in {
        from {
            opacity: 0;
            transform: translateY(8px) scale(0.99);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 575.98px) {
        #modalFicheFamille .family-beneficiary-dialog {
            max-height: calc(100vh - 24px);
            border-radius: 14px;
        }

        #modalFicheFamille .family-beneficiary-dialog-header {
            min-height: 62px;
            padding: 11px 14px;
        }
    }

    .family-search-alert::before {
        display: grid;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        place-items: center;
        border-radius: 50%;
        background: #eceef1;
        color: #535a65;
        content: "i";
        font-size: 0.8rem;
        font-weight: 850;
    }

    .family-search-alert.is-success {
        border-color: #c9e8d4;
        border-left-color: #21834a;
        background: linear-gradient(120deg, #fff, #f1fbf4);
        color: #185b34;
    }

    .family-search-alert.is-success::before {
        background: #21834a;
        color: #fff;
        content: "OK";
        font-size: 0.62rem;
    }

    .family-search-alert.is-error {
        border-color: #efcaca;
        border-left-color: #c62828;
        background: linear-gradient(120deg, #fff, #fff1f1);
        color: #811b1b;
    }

    .family-search-alert.is-error::before {
        background: #c62828;
        color: #fff;
        content: "!";
    }

    .family-search-alert.is-loading {
        border-color: #f0d1d1;
        border-left-color: var(--famille-red);
        background: linear-gradient(120deg, #fff, #fff8f8);
        color: #6b2929;
    }

    .family-search-alert.is-loading::before {
        border: 2px solid #f0d1d1;
        border-top-color: var(--famille-red);
        background: transparent;
        content: "";
        animation: family-search-alert-spin 0.75s linear infinite;
    }

    .family-search-swal-popup {
        position: relative;
        width: min(420px, calc(100vw - 32px)) !important;
        overflow: hidden;
        padding: 32px 28px 26px !important;
        border: 1px solid #f0dede;
        border-radius: 22px !important;
        background: #fff;
        box-shadow: 0 24px 70px rgba(23, 26, 32, 0.2);
    }

    .family-search-swal-popup::before {
        position: absolute;
        inset: 0 0 auto;
        height: 5px;
        background: linear-gradient(90deg, #c9151d, #ff555b);
        content: "";
    }

    .family-search-swal-success-popup::before {
        background: linear-gradient(90deg, #187a42, #42b66c);
    }

    .family-search-swal-html {
        margin: 0 !important;
        overflow: visible !important;
    }

    .family-search-dialog {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .family-search-dialog-icon {
        position: relative;
        display: grid;
        width: 70px;
        height: 70px;
        margin-bottom: 19px;
        place-items: center;
        border-radius: 50%;
    }

    .family-search-dialog-spinner {
        border: 4px solid #f8e6e6;
        border-top-color: var(--famille-red);
        animation: family-search-alert-spin 0.8s linear infinite;
    }

    .family-search-dialog-spinner::after {
        position: absolute;
        inset: 11px;
        border: 1px solid #f4e6e6;
        border-radius: 50%;
        content: "";
    }

    .family-search-dialog-success {
        background: #eaf7ee;
        color: #21834a;
    }

    .family-search-dialog-success::before {
        width: 26px;
        height: 14px;
        border-bottom: 3px solid currentColor;
        border-left: 3px solid currentColor;
        content: "";
        transform: translateY(-2px) rotate(-45deg);
    }

    .family-search-dialog-kicker {
        margin-bottom: 7px;
        color: #b51c22;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.14em;
    }

    .family-search-dialog-kicker-success {
        color: #21834a;
    }

    .family-search-dialog-title {
        margin: 0;
        color: #20232a;
        font-size: 1.35rem;
        font-weight: 750;
        line-height: 1.25;
    }

    .family-search-dialog-description {
        margin: 9px 0 0;
        color: #69717d;
        font-size: 0.9rem;
        line-height: 1.55;
    }

    .family-search-dialog-progress {
        width: min(230px, 100%);
        height: 5px;
        margin-top: 21px;
        overflow: hidden;
        border-radius: 999px;
        background: #f5e7e7;
    }

    .family-search-dialog-progress span {
        display: block;
        width: 38%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #c9151d, #ff555b);
        animation: family-search-progress 1.2s ease-in-out infinite;
    }

    .family-search-dialog-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 19px;
        padding: 9px 13px;
        border: 1px solid #cfe8d7;
        border-radius: 999px;
        background: #f2faf4;
        color: #286341;
        font-size: 0.76rem;
        font-weight: 650;
    }

    .family-search-dialog-note::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #21834a;
        content: "";
        box-shadow: 0 0 0 4px rgba(33, 131, 74, 0.12);
    }

    .family-search-swal-timer {
        background: #21834a !important;
    }

    @keyframes family-search-progress {
        0% {
            transform: translateX(-110%);
        }

        100% {
            transform: translateX(270%);
        }
    }

    @keyframes family-search-alert-in {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes family-search-alert-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 575.98px) {
        .family-search-alert {
            gap: 10px;
            padding: 11px 12px;
            font-size: 0.78rem;
        }

        .family-search-swal-popup {
            padding: 30px 21px 23px !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .family-search-alert,
        .family-search-alert.is-loading::before,
        .family-search-dialog-spinner,
        .family-search-dialog-progress span {
            animation: none !important;
        }

        .family-search-dialog-progress span {
            width: 100%;
        }
    }

    .famille-search-field .modern-label {
        margin-bottom: 7px;
    }

    .famille-search-field .form-control {
        min-height: 42px;
        padding: 0.55rem 0.7rem;
    }

    @media (max-width: 991.98px) {
        .page-familles .family-workspace {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .family-nav-column {
            position: static;
        }

        .family-workspace #familleTabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .page-familles .family-workspace {
            padding: 14px;
        }

        .family-workspace #familleTabs {
            grid-template-columns: 1fr;
        }

        .famille-search-grid {
            grid-template-columns: 1fr;
        }

        .family-pane-heading {
            align-items: flex-start;
        }

        .family-pane-icon {
            width: 40px;
            height: 40px;
        }

        .family-client-actions,
        .family-client-actions .modern-btn {
            width: 100%;
        }

        .family-client-modal .modal-header {
            padding: 20px 18px;
        }

        .family-client-modal .modal-body {
            padding: 18px 14px;
        }

        .family-client-modal-heading {
            align-items: flex-start;
            gap: 12px;
        }

        .family-client-modal-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            font-size: 1.25rem;
        }

        .family-client-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            font-size: 1rem;
        }

        .family-client-modal .modal-title {
            font-size: 1.1rem;
        }

        .family-client-modal-toolbar {
            align-items: flex-start;
            flex-direction: column;
            gap: 9px;
        }

        .family-client-modal-table-wrap {
            padding: 10px;
        }

        .family-client-modal .family-client-phone-mobile {
            display: block;
            margin-top: 4px;
            font-size: 0.74rem;
        }

        .family-client-modal .modern-table th:nth-child(2),
        .family-client-modal .modern-table td:nth-child(2) {
            display: none;
        }

        .family-client-modal .modern-table th:last-child,
        .family-client-modal .modern-table td:last-child {
            min-width: 0;
        }

        .family-client-modal #table_liste_clients_famille {
            width: 100% !important;
            table-layout: fixed !important;
        }

        .family-client-modal #table_liste_clients_famille th:first-child,
        .family-client-modal #table_liste_clients_famille td:first-child {
            width: 42% !important;
        }

        .family-client-modal #table_liste_clients_famille th:last-child,
        .family-client-modal #table_liste_clients_famille td:last-child {
            width: 58% !important;
            padding-right: 8px;
            padding-left: 8px;
        }

        .family-client-modal .famille-client-table-search .dataTables_filter label {
            align-items: flex-start;
            flex-direction: column;
        }

        .family-client-modal .famille-client-table-search .dataTables_filter input {
            width: 100%;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-familles">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="page-header-copy">
                    <span class="page-kicker">Espace familles</span>
                    <div class="title">
                        <i class='menu-icon tf-icons ti ti-users'></i> {{$bandeau}}
                    </div>
                </div>
                <div class="text-white-50">
                    <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a> /
                    <span>Gestion des familles</span>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-12">
        <div class="modern-card family-workspace">
            <div class="d-flex justify-content-end mb-4">
                <button class="modern-btn modern-btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalNouvelleFamille">
                    <i class="tf-icons ti ti-user-plus" aria-hidden="true"></i> Nouvelle famille
                </button>
            </div>

            <section class="family-content" id="familles_existantes">
                <div class="family-pane-heading">
                    <div>
                        <span class="family-pane-kicker">DOSSIERS ENREGISTRÉS</span>
                        <h2>Retrouver une famille</h2>
                        <p>Recherchez avec un nom, un matricule ou un numéro de famille dans le même champ.</p>
                    </div>
                    <span class="family-pane-icon ti ti-folder-search" aria-hidden="true"></span>
                </div>

                <div class="modern-search-box mb-3">
                    <div class="famille-search-grid">
                        <div class="famille-search-field">
                            <span class="family-search-index">01</span>
                            <label for="recherche_famille_terme" class="modern-label">Nom, matricule ou numéro de famille</label>
                            <input autocomplete="off" class="form-control" type="text" id="recherche_famille_terme" placeholder="Saisir un nom, un matricule ou un numéro de famille">
                        </div>
                    </div>
                    <div class="famille-search-actions">
                        <button class="modern-btn modern-btn-success" onclick="recherche_assure('{{$page}}', 'recherche_famille')">
                            <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                        </button>
                    </div>
                    <div id="familySearchAlert" class="family-search-alert" role="status" aria-live="polite" hidden></div>
                </div>
                <span id="slide_famille"></span>
            </section>
        </div>
    </div>


<div id="div_retour" class="col-12"></div>
</div>

<div class="modal fade family-client-modal" id="modalNouvelleFamille" tabindex="-1" aria-labelledby="modalNouvelleFamilleTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="family-client-modal-heading">
                    <span class="family-client-modal-icon" aria-hidden="true">
                        <i class="tf-icons ti ti-users"></i>
                    </span>
                    <div>
                        <span class="family-pane-kicker">NOUVELLE FAMILLE</span>
                        <h5 class="modal-title mb-0" id="modalNouvelleFamilleTitle">Choisir un client</h5>
                        <p class="family-client-modal-description mb-0">Choisissez un client pour créer une famille ou retrouver ses dossiers.</p>
                    </div>
                </div>
                <button type="button" class="family-client-modal-close" data-bs-dismiss="modal" aria-label="Fermer">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="family-client-modal-toolbar">
                    <div>
                        <strong>Liste des clients</strong>
                        <p>Recherchez par nom, numéro de client ou contact.</p>
                    </div>
                    <span class="family-client-modal-search-hint">
                        <i class="ti ti-search" aria-hidden="true"></i> Recherche rapide
                    </span>
                </div>
                <div class="family-client-modal-table-wrap">
                    <div class="table-responsive">
                        <table id="table_liste_clients_famille" class="table modern-table" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client_portefeuille as $value)
                                <tr>
                                    <td>
                                        <span class="family-client-code">{{$value->numcli}}</span>
                                        <strong class="family-client-name">{{$value->nomcli}}</strong>
                                        <span class="family-client-phone family-client-phone-mobile">{{$value->telcli}}</span>
                                    </td>
                                    <td><span class="family-client-phone">{{$value->telcli}}</span></td>
                                    <td>
                                        <div class="family-client-actions">
                                            <button class="modern-btn modern-btn-success btn-creer-famille" type="button" data-numcli="{{$value->numcli}}" title="Créer une nouvelle famille pour le client {{$value->nomcli}}">
                                                <i class="tf-icons ti ti-user-plus" aria-hidden="true"></i> Créer
                                            </button>
                                            <button class="modern-btn modern-btn-info btn-voir-familles" type="button" data-numcli="{{$value->numcli}}" title="Voir la liste des adhérents et bénéficiaires pour le client {{$value->nomcli}}">
                                                <i class="tf-icons ti ti-list" aria-hidden="true"></i> Voir les familles
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFicheFamille" tabindex="-1" aria-labelledby="modalFicheFamilleTitle" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="modalFicheFamilleTitle">Fiche famille</h5>
                    <div id="modalFicheFamilleSubtitle" class="small text-white-50"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="ficheFamilleModalContent">
                <div class="text-center text-muted">La fiche famille s’affichera ici.</div>
            </div>
        </div>
    </div>
    <div id="familyBeneficiaryOverlay" class="family-beneficiary-overlay" hidden onclick="if (event.target === this) fermer_fiche_beneficiaire_modal();">
        <section class="family-beneficiary-dialog" role="dialog" aria-modal="true" aria-labelledby="familyBeneficiaryModalTitle">
            <header class="family-beneficiary-dialog-header">
                <div>
                    <span>FICHE BÉNÉFICIAIRE</span>
                    <h3 id="familyBeneficiaryModalTitle">Informations du bénéficiaire</h3>
                </div>
                <button type="button" class="family-beneficiary-dialog-close" aria-label="Fermer la fiche bénéficiaire" onclick="fermer_fiche_beneficiaire_modal();">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </header>
            <div id="familyBeneficiaryModalContent">
                <div class="text-center text-muted py-5">Les informations s’afficheront ici.</div>
            </div>
        </section>
    </div>
</div>

<!-- Modal Liste Famille -->
<div class="modal fade vue-modal" id="modalListeFamille" tabindex="-1" aria-labelledby="modalListeFamilleLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="modalListeFamilleLabel">Liste des adhérents et bénéficiaires</h5>
                    <div id="etat-nom-client" class="small opacity-75"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="etat-imprimable">
                    <div id="etat-entete" style="text-align:center; margin-bottom:20px;">
                        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo" style="height:60px; float:left; margin-right:20px;">
                        <div style="display:inline-block;">
                            <h2 style="margin-bottom:0;">État des adhérents et bénéficiaires</h2>
                            <div id="etat-nom-client-print" style="font-size:14pt; font-weight:bold;"></div>
                            <div style="font-size:12pt;">
                                <span id="etat-nb-polices"></span>
                                <span id="etat-nb-familles"></span>
                            </div>
                        </div>
                        <div style="clear:both;"></div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                        <span class="vue-pill" id="liste-famille-polices-pill"></span>
                        <span class="vue-pill" id="liste-famille-familles-pill"></span>
                        <span class="vue-pill" id="liste-famille-periode-pill">Période datret: Toutes</span>
                        <span class="vue-pill">Lignes: <span id="liste-famille-count">0</span></span>
                    </div>
                    <div class="vue-filter-card">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label for="liste-famille-date-debut" class="vue-filter-label">Date datret début</label>
                                <input id="liste-famille-date-debut" type="text" class="form-control" autocomplete="off" placeholder="JJ-MM-AAAA ou AAAA-MM-JJ">
                            </div>
                            <div class="col-md-3">
                                <label for="liste-famille-date-fin" class="vue-filter-label">Date datret fin</label>
                                <input id="liste-famille-date-fin" type="text" class="form-control" autocomplete="off" placeholder="JJ-MM-AAAA ou AAAA-MM-JJ">
                            </div>
                            <div class="col-md-6">
                                <label for="liste-famille-search" class="vue-filter-label">Recherche rapide</label>
                                <input id="liste-famille-search" type="text" class="form-control" placeholder="Rechercher (matricule, nom, filiation, produit...)" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered table-striped vue-table" id="tableListeFamille">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Numéro famille</th>
                                <th>Nom assuré</th>
                                <th>Date naissance</th>
                                <th>Date datret</th>
                                <th>Filiation</th>
                                <th>Produit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Contenu dynamique JS -->
                        </tbody>
                    </table>
                    <div class="vue-table-footer">
                        <div class="text-muted">Page <span id="liste-famille-page-info">1 / 1</span></div>
                        <div class="d-flex gap-2">
                            <button id="liste-famille-prev" type="button" class="btn vue-btn vue-btn-muted" onclick="renderListeFamillePage(listeFamilleCurrentPage - 1)">Précédent</button>
                            <button id="liste-famille-next" type="button" class="btn vue-btn vue-btn-primary" onclick="renderListeFamillePage(listeFamilleCurrentPage + 1)">Suivant</button>
                        </div>
                    </div>
                    <div id="etat-periode-print" class="mt-2 text-center text-muted small"></div>
                </div>
            </div>
            <div class="modal-footer">
                <span id="liste-famille-print-status" class="text-muted small me-auto" style="display:none;">Impression en cours...</span>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button id="btn-imprimer-famille" type="button" class="btn btn-primary" onclick="imprimerEtatFamille()">Imprimer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Consommations Quotidiennes (temps réel) -->
<div class="modal fade" id="modalConsosQuotidiennes" tabindex="-1" aria-labelledby="modalConsosQuotidiennesLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xxl" style="max-width:95%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConsosQuotidiennesLabel">Consommations journalières par famille et acte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4"></div>
                        <label class="form-label"><strong>Client</strong></label>
                        <div><span id="quot-client" class="badge bg-label-primary"></span></div>
                    </div>
                    <div class="col-md-4">
                        <label for="quot-date" class="form-label"><strong>Date</strong></label>
                        <input type="date" id="quot-date" class="form-control" />
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="button" class="btn btn-primary" onclick="chargerConsosQuotidiennes()"><i class="tf-icons ti ti-refresh me-1"></i> Rafraîchir</button>
                        <button type="button" class="btn btn-secondary" onclick="imprimerEtatConsosQuotidiennes()">Imprimer</button>
                    </div>
                </div>
                <div id="etat-quot-imprimable">
                    <div style="text-align:center; margin-bottom:20px;">
                        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo" style="height:60px; float:left; margin-right:20px;">
                        <div style="display:inline-block;">
                            <h2 style="margin-bottom:0;">État des consommations journalières</h2>
                            <div id="etat-quot-soustitle" style="font-size:12pt;"></div>
                        </div>
                        <div style="clear:both;"></div>
                    </div>
                    <table class="table table-bordered table-striped" id="tableConsosQuotidiennes">
                        <thead>
                            <tr>
                                <th>Famille</th>
                                <th>Matricule</th>
                                <th>Nom & Prénoms</th>
                                <th>Filiation</th>
                                <th>Produit</th>
                                <th>Acte</th>
                                <th>Nombre</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="8">Sélectionnez une date puis cliquez sur Rafraîchir.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 1: Sélection période consommations -->
<div class="modal fade" id="modalConsosPeriode" tabindex="-1" aria-labelledby="modalConsosPeriodeLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConsosPeriodeLabel">Sélection de la période</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><strong>Client</strong></label>
                    <div><span id="periode-client" class="badge bg-label-primary"></span></div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="periode-date-debut" class="form-label"><strong>Date début</strong></label>
                        <input type="date" id="periode-date-debut" class="form-control" />
                    </div>
                    <div class="col-md-6">
                        <label for="periode-date-fin" class="form-label"><strong>Date fin</strong></label>
                        <input type="date" id="periode-date-fin" class="form-control" />
                    </div>
                </div>
                <div id="loader-consos" class="text-center mt-3" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <div class="mt-2">Traitement en cours, veuillez patienter…</div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btn-periode-annuler" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button id="btn-periode-valider" type="button" class="btn btn-primary" onclick="validerPeriodeConsos()">Valider</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Consommations par actes -->
<div class="modal fade" id="modalConsommations" tabindex="-1" aria-labelledby="modalConsommationsLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xxl" style="max-width:95%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConsommationsLabel">Consommations par actes des familles</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label"><strong>Client</strong></label>
                        <div><span id="consos-client" class="badge bg-label-primary"></span></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><strong>Période</strong></label>
                        <div id="consos-periode" class="text-muted"></div>
                    </div>
                </div>
                <div id="etat-consos-imprimable">
                    <div style="margin-bottom:20px;">
                        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo" style="height:60px; float:left; margin-right:20px;">
                        <div style="display:inline-block;">
                            <h2 style="margin:0;">État des consommations par famille</h2>
                            <div id="etat-consos-soustitle" style="font-size:12pt; color:#555;"></div>
                        </div>
                        <div style="float:right; text-align:right; font-size:12pt;">
                            <div><strong>Client:</strong> <span id="etat-consos-client"></span></div>
                            <div><strong>Période:</strong> <span id="etat-consos-periode"></span></div>
                        </div>
                        <div style="clear:both;"></div>
                        <hr style="margin-top:10px;"/>
                    </div>
                    <table class="table table-bordered table-striped" id="tableConsommations">
                        <thead>
                            <tr>
                                <th>Famille</th>
                                {{-- <th>Matricule (Adhérent)</th> --}}
                                <th>Nom & Prénoms (Adhérent)</th>
                                <th>Montant total famille</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="4">Sélectionnez une période puis cliquez sur Rechercher.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="imprimerEtatConsommations()">Imprimer</button>
            </div>
        </div>
    </div>
</div>

<a id="ouvre_canvas_recherche" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="action_autocomplete_assure" value="{{('autocomplete_famille_assure')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function formatDateFR(isoDate){
    if(!isoDate) return '';
    const parts = isoDate.split('-');
    if(parts.length !== 3) return isoDate;
    return parts[2] + '-' + parts[1] + '-' + parts[0];
}

function escapeHtml(value){
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function dateToIsoString(dateObj){
    if (!dateObj || isNaN(dateObj.getTime())) return '';
    return dateObj.getFullYear() + '-' + String(dateObj.getMonth() + 1).padStart(2, '0') + '-' + String(dateObj.getDate()).padStart(2, '0');
}

function getDatretRaw(item){
    if (!item) return '';
    return item.datret ||
        item.date_ret ||
        item.date_retrait ||
        item.datretrait ||
        item.date_retret ||
        item.datretour ||
        '';
}

function formatDateDisplay(value){
    const d = parseDateSafe(value);
    if (!d) return String(value || '');
    return formatDateFR(dateToIsoString(d));
}

function printHtml(elementId, titre, overrideHtml){
    var content = document.getElementById(elementId);
    if(!content){ return; }
    // Impression via iframe pour éviter le blocage des popups
    var iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    document.body.appendChild(iframe);
    var doc = iframe.contentWindow || iframe.contentDocument;
    if (doc.document) doc = doc.document;
    doc.open();
    doc.write('<html><head><title>' + (titre || '') + '</title>');
    doc.write('<style>');
    doc.write('body{font-family:Segoe UI,Arial,sans-serif;color:#0f172a;margin:24px;}');
    doc.write('.print-header{border-bottom:2px solid #df1010;padding-bottom:10px;margin-bottom:14px;}');
    doc.write('.print-meta{font-size:12px;color:#334155;margin-top:6px;}');
    doc.write('table{width:100%;border-collapse:collapse;font-size:12px;}');
    doc.write('th,td{border:1px solid #94a3b8;padding:6px;vertical-align:top;}');
    doc.write('th{background:#171a20;color:#fff;text-transform:uppercase;font-size:11px;letter-spacing:.02em;}');
    doc.write('tr:nth-child(even) td{background:#f8fafc;}');
    doc.write('.print-break{page-break-after:always;height:0;}');
    doc.write('@media print { body { background:#fff; } }');
    doc.write('</style>');
    doc.write('</head><body>');
    doc.write(overrideHtml || content.innerHTML);
    doc.write('</body></html>');
    doc.close();
    setTimeout(function(){
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
        setTimeout(function(){ document.body.removeChild(iframe); }, 250);
    }, 100);
}

function openPdfPreviewFromHtml(overrideHtml, fileName, previewWindow){
    const mount = document.createElement('div');
    mount.style.position = 'fixed';
    mount.style.left = '-20000px';
    mount.style.top = '0';
    mount.style.width = '210mm';
    mount.style.background = '#ffffff';
    mount.innerHTML = '' +
        '<style>' +
        '.pdf-page{font-family:Segoe UI,Arial,sans-serif;color:#0f172a;padding:8mm;}' +
        '.pdf-page table{width:100%;border-collapse:collapse;font-size:10px;}' +
        '.pdf-page th,.pdf-page td{border:1px solid #94a3b8;padding:4px 5px;vertical-align:top;line-height:1.25;}' +
        '.pdf-page th{background:#171a20;color:#fff;text-transform:uppercase;font-size:9.5px;letter-spacing:.02em;}' +
        '.pdf-page tr:nth-child(even) td{background:#f8fafc;}' +
        '.pdf-page .vue-pill{border:1px solid #f0caca;background:#fff1f1;color:#a51616;font-size:10px;}' +
        '.pdf-page .print-break{page-break-after:always;height:0;}' +
        '</style>' +
        '<div class="pdf-page">' + (overrideHtml || '') + '</div>';

    document.body.appendChild(mount);

    const options = {
        margin: [5, 5, 5, 5],
        filename: fileName || 'etat-adherents-beneficiaires.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['css', 'legacy'] }
    };

    return html2pdf()
        .set(options)
        .from(mount)
        .outputPdf('blob')
        .then(function(blob){
            const url = URL.createObjectURL(blob);
            if (previewWindow && !previewWindow.closed) {
                previewWindow.location.href = url;
            } else {
                const fallbackWindow = window.open(url, '_blank');
                if (!fallbackWindow) {
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = fileName || 'etat-adherents-beneficiaires.pdf';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                }
            }
            setTimeout(function(){ URL.revokeObjectURL(url); }, 60000);
        })
        .finally(function(){
            document.body.removeChild(mount);
        });
}

let listeFamilleGroups = [];
let listeFamilleFilteredGroups = [];
let listeFamillePages = [];
let listeFamilleCurrentPage = 1;
let listeFamilleFilter = '';
let listeFamilleDateDebut = '';
let listeFamilleDateFin = '';
const listeFamillePageSize = 10;

function parseDateSafe(value){
    if (!value) return null;
    const raw = String(value).trim();
    if (!raw) return null;

    // Nettoyage des formats usuels: timestamps, espaces, slash, point
    const firstToken = raw.split(' ')[0].split('T')[0].replace(/\./g, '-').replace(/\//g, '-');

    if (/^\d{4}-\d{1,2}-\d{1,2}$/.test(firstToken)) {
        const parts = firstToken.split('-');
        return new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    }

    if (/^\d{1,2}-\d{1,2}-\d{4}$/.test(firstToken)) {
        const parts = firstToken.split('-');
        return new Date(Number(parts[2]), Number(parts[1]) - 1, Number(parts[0]));
    }

    if (/^\d{8}$/.test(firstToken)) {
        const y = Number(firstToken.slice(0, 4));
        const m = Number(firstToken.slice(4, 6));
        const d = Number(firstToken.slice(6, 8));
        return new Date(y, m - 1, d);
    }

    const fallback = new Date(raw);
    if (!isNaN(fallback.getTime())) {
        return new Date(fallback.getFullYear(), fallback.getMonth(), fallback.getDate());
    }

    return null;
}

function updateListeFamillePeriodeLabels(){
    let periode = 'Période datret: Toutes';
    if (listeFamilleDateDebut || listeFamilleDateFin) {
        const debut = listeFamilleDateDebut ? formatDateFR(listeFamilleDateDebut) : 'Début';
        const fin = listeFamilleDateFin ? formatDateFR(listeFamilleDateFin) : 'Fin';
        periode = 'Période datret: ' + debut + ' au ' + fin;
    }
    $('#liste-famille-periode-pill').text(periode);
    $('#etat-periode-print').text(periode);
}

function ligneFamilleCorrespondFiltres(member){
    const needle = listeFamilleFilter;
    const matchSearch = !needle || String(member.text || '').indexOf(needle) !== -1;
    return matchSearch;
}

function resetListeFamillePagination(){
    listeFamilleGroups = [];
    listeFamilleFilteredGroups = [];
    listeFamillePages = [];
    listeFamilleCurrentPage = 1;
    listeFamilleDateDebut = '';
    listeFamilleDateFin = '';
    $('#liste-famille-page-info').text('1 / 1');
    $('#liste-famille-count').text('0');
    $('#liste-famille-prev').prop('disabled', true);
    $('#liste-famille-next').prop('disabled', true);
    $('#liste-famille-polices-pill').text('Polices: 0');
    $('#liste-famille-familles-pill').text('Familles: 0');
    $('#liste-famille-date-debut').val('');
    $('#liste-famille-date-fin').val('');
    $('#liste-famille-search').val('');
    listeFamilleFilter = '';
    updateListeFamillePeriodeLabels();
}

function buildListeFamillePages(groups){
    const pages = [];
    let current = [];
    let count = 0;
    groups.forEach(function(group){
        const rows = [group.headerHtml].concat(group.members.map(function(member){ return member.html; }));
        const size = rows.length;
        if (count > 0 && (count + size) > listeFamillePageSize) {
            pages.push(current);
            current = [];
            count = 0;
        }
        current = current.concat(rows);
        count += size;
        if (count >= listeFamillePageSize) {
            pages.push(current);
            current = [];
            count = 0;
        }
    });
    if (current.length > 0) pages.push(current);
    return pages;
}

function buildListeFamilleAllRowsHtml(withBreaks){
    const sourceGroups = (listeFamilleFilteredGroups && listeFamilleFilteredGroups.length > 0) ? listeFamilleFilteredGroups : [];
    if (!sourceGroups || sourceGroups.length === 0) return '';
    const rows = [];
    sourceGroups.forEach(function(group, index){
        rows.push(group.headerHtml);
        group.members.forEach(function(member){ rows.push(member.html); });
        if (withBreaks && index < (sourceGroups.length - 1)) {
            rows.push('<tr class="print-break"><td colspan="7"></td></tr>');
        }
    });
    return rows.join('');
}

function buildPdfListeFamilleHtml(){
    const totalRows = listeFamilleFilteredGroups.reduce(function(acc, group){ return acc + group.members.length; }, 0);
    const totalFamilles = listeFamilleFilteredGroups.length;
    const periode = $('#etat-periode-print').text() || 'Période datret: Toutes';
    const client = $('#etat-nom-client-print').text() || '';
    const polices = $('#liste-famille-polices-pill').text() || '';

    let index = 1;
    let rows = '';
    listeFamilleFilteredGroups.forEach(function(group){
        group.members.forEach(function(member){
            rows += '<tr>' +
                '<td style="text-align:center;">' + index++ + '</td>' +
                '<td>' + escapeHtml(member.numfam) + '</td>' +
                '<td>' + escapeHtml(member.matricule) + '</td>' +
                '<td>' + escapeHtml(member.nomassure) + '</td>' +
                '<td>' + escapeHtml(member.qualite) + '</td>' +
                '<td>' + escapeHtml(member.datretDisplay || member.dateRetDisplay || member.datret || member.dateRet) + '</td>' +
                '<td>' + escapeHtml(member.codprod) + '</td>' +
            '</tr>';
        });
    });

    if (!rows) {
        rows = '<tr><td colspan="7" style="text-align:center;">Aucun adhérent trouvé pour la période sélectionnée.</td></tr>';
    }

    return '' +
        '<div class="print-header">' +
            '<h2 style="margin:0 0 6px 0; font-size:18px;">État des adhérents et bénéficiaires</h2>' +
            '<div class="print-meta" style="font-size:12px;">' + escapeHtml(client) + '</div>' +
            '<div class="print-meta" style="font-size:12px;">' + escapeHtml(periode) + '</div>' +
            '<div class="print-meta" style="font-size:12px;">' + escapeHtml(polices) + ' | Familles: ' + totalFamilles + ' | Lignes: ' + totalRows + '</div>' +
        '</div>' +
        '<table>' +
            '<thead>' +
                '<tr>' +
                    '<th style="width:6%;">#</th>' +
                    '<th style="width:14%;">Famille</th>' +
                    '<th style="width:14%;">Matricule</th>' +
                    '<th style="width:24%;">Nom assuré</th>' +
                    '<th style="width:14%;">Qualité</th>' +
                    '<th style="width:14%;">Date datret</th>' +
                    '<th style="width:14%;">Produit</th>' +
                '</tr>' +
            '</thead>' +
            '<tbody>' + rows + '</tbody>' +
        '</table>';
}

function applyListeFamilleFilter(){
    updateListeFamillePeriodeLabels();
    let debut = parseDateSafe(listeFamilleDateDebut);
    let fin = parseDateSafe(listeFamilleDateFin);
    if (debut && fin && debut > fin) {
        const temp = debut;
        debut = fin;
        fin = temp;
    }

    listeFamilleFilteredGroups = listeFamilleGroups
        .map(function(group){
            const members = group.members.filter(function(member){
                if (!ligneFamilleCorrespondFiltres(member)) return false;
                if (!debut && !fin) return true;
                if (member.datret === null || member.datret === undefined || String(member.datret).trim() === '') {
                    return true;
                }
                const d = parseDateSafe(member.datret || member.dateRetIso || member.dateRet);
                if (!d) return false;
                if (debut && d < debut) return false;
                if (fin && d > fin) return false;
                return true;
            });
            if (members.length === 0) return null;
            return {
                numfam: group.numfam,
                headerHtml: group.headerHtml,
                members: members
            };
        })
        .filter(function(group){ return group !== null; });

    listeFamillePages = buildListeFamillePages(listeFamilleFilteredGroups);
    renderListeFamillePage(1);
}

function renderListeFamillePage(page){
    const totalPages = Math.max(1, listeFamillePages.length || 0);
    listeFamilleCurrentPage = Math.min(Math.max(1, page), totalPages);
    const pageRows = (listeFamillePages[listeFamilleCurrentPage - 1] || []).join('');
    const totalRows = listeFamilleFilteredGroups.reduce(function(acc, group){ return acc + group.members.length; }, 0);
    $('#tableListeFamille tbody').html(pageRows || '<tr><td colspan="7">Aucun adhérent trouvé.</td></tr>');
    $('#liste-famille-page-info').text(listeFamilleCurrentPage + ' / ' + totalPages);
    $('#liste-famille-count').text(String(totalRows));
    $('#liste-famille-prev').prop('disabled', listeFamilleCurrentPage <= 1);
    $('#liste-famille-next').prop('disabled', listeFamilleCurrentPage >= totalPages);
}
    window.initialiserTableFamillesClients = function () {
        var tableauClients = $('#table_liste_clients_famille');
        if (!tableauClients.length || !$.fn.DataTable) {
            return;
        }

        var tableClientsApi;
        if ($.fn.DataTable.isDataTable(tableauClients[0])) {
            tableClientsApi = tableauClients.DataTable();
        } else {
            tableClientsApi = tableauClients.DataTable({
                dom: '<"famille-client-table-search"f>rtip',
                searching: true,
                paging: true,
                language: {
                    search: 'Rechercher :',
                    searchPlaceholder: 'Nom, numéro ou contact…'
                }
            });
        }

        tableClientsApi.columns.adjust().draw(false);
    };

    window.initialiserTableFamillesClients();

    $(document)
        .off('shown.bs.modal', '#modalNouvelleFamille')
        .on('shown.bs.modal', '#modalNouvelleFamille', function () {
            window.initialiserTableFamillesClients();
        });

    function apresFermetureModalNouvelleFamille(action) {
        var modal = $('#modalNouvelleFamille');
        if (!modal.hasClass('show')) {
            action();
            return;
        }

        modal.one('hidden.bs.modal', action);
        modal.modal('hide');
    }

    $(document)
        .off('click.familleClients', '#table_liste_clients_famille .btn-creer-famille')
        .on('click.familleClients', '#table_liste_clients_famille .btn-creer-famille', function () {
            var numcli = $(this).attr('data-numcli');
            var bouton = $(this);
            bouton.prop('disabled', true);
            apresFermetureModalNouvelleFamille(function () {
                appelle_page('form_creation_nouvelle_famille', numcli, '');
            });
        })
        .off('click.familleClients', '#table_liste_clients_famille .btn-voir-familles')
        .on('click.familleClients', '#table_liste_clients_famille .btn-voir-familles', function () {
            var numcli = $(this).attr('data-numcli');
            var bouton = $(this);
            bouton.prop('disabled', true);
            apresFermetureModalNouvelleFamille(function () {
                bouton.prop('disabled', false);
                ouvrirModalListeFamille(numcli);
            });
        });

    if (window.MutationObserver && document.body) {
        if (window.familleClientsTableObserver) {
            window.familleClientsTableObserver.disconnect();
        }

        window.familleClientsTableObserver = new MutationObserver(function (mutations) {
            var tableAjoute = mutations.some(function (mutation) {
                return Array.prototype.some.call(mutation.addedNodes, function (node) {
                    return node.nodeType === 1 && (
                        node.id === 'table_liste_clients_famille' ||
                        (node.querySelector && node.querySelector('#table_liste_clients_famille'))
                    );
                });
            });

            if (tableAjoute) {
                window.initialiserTableFamillesClients();
            }
        });
        window.familleClientsTableObserver.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    $(document).ready(function() {
        $('#liste-famille-search').on('input', function(){
            listeFamilleFilter = String($(this).val() || '').trim().toLowerCase();
            applyListeFamilleFilter();
        });
        $('#liste-famille-date-debut').on('change input', function(){
            listeFamilleDateDebut = String($(this).val() || '').trim();
            applyListeFamilleFilter();
        });
        $('#liste-famille-date-fin').on('change input', function(){
            listeFamilleDateFin = String($(this).val() || '').trim();
            applyListeFamilleFilter();
        });
    });

</script>

<script>
    window.initialiserAutocompleteFamilleAssure = function () {
        var champRecherche = $('#recherche_famille_terme');
        if (!champRecherche.length) {
            return;
        }

        if (window.sogemadFamilleAutocompleteRequest) {
            window.sogemadFamilleAutocompleteRequest.abort();
            window.sogemadFamilleAutocompleteRequest = null;
        }

        if (!$.ui || !$.ui.autocomplete) {
            if (!window.sogemadFamilleAutocompleteLoad) {
                window.sogemadFamilleAutocompleteLoad = $.getScript('https://code.jquery.com/ui/1.12.1/jquery-ui.js')
                    .fail(function (jqxhr, settings, exception) {
                        console.error('Impossible de charger jQuery UI pour la recherche de familles.', exception);
                        window.sogemadFamilleAutocompleteLoad = null;
                    });
            }

            window.sogemadFamilleAutocompleteLoad.done(function () {
                window.initialiserAutocompleteFamilleAssure();
            });
            return;
        }

        var ancienneInstance = window.sogemadFamilleAutocompleteInstance;
        if (ancienneInstance && ancienneInstance.element && ancienneInstance.element[0] !== champRecherche[0]) {
            ancienneInstance.destroy();
            window.sogemadFamilleAutocompleteInstance = null;
        } else if (ancienneInstance && ancienneInstance.element && ancienneInstance.element[0] === champRecherche[0]) {
            return;
        }

        if (champRecherche.autocomplete('instance')) {
            champRecherche.autocomplete('destroy');
        }

        $('.famille-assure-autocomplete-menu').remove();

        champRecherche.autocomplete({
            minLength: 2,
            delay: 250,
            appendTo: 'body',
            open: function () {
                $(this).autocomplete('widget').addClass('famille-assure-autocomplete-menu');
            },
            source: function (request, response) {
                if (window.sogemadFamilleAutocompleteRequest) {
                    window.sogemadFamilleAutocompleteRequest.abort();
                }

                var requete = $.ajax({
                    url: $('#action_autocomplete_assure').val(),
                    dataType: 'json',
                    data: { term: request.term, format: 'identite' }
                });
                window.sogemadFamilleAutocompleteRequest = requete;

                requete.done(function (resultats) {
                    response(resultats);
                });

                requete.fail(function (xhr, statut, erreur) {
                    if (statut !== 'abort') {
                        console.error('Échec de la recherche des propositions de famille.', erreur || statut);
                    }
                    response([]);
                });

                requete.always(function () {
                    if (window.sogemadFamilleAutocompleteRequest === requete) {
                        window.sogemadFamilleAutocompleteRequest = null;
                    }
                });
            },
            select: function (event, ui) {
                $(this).val(ui.item.value);
                $(this).trigger('change');
                return false;
            }
        });
        window.sogemadFamilleAutocompleteInstance = champRecherche.autocomplete('instance');

        $(document)
            .off('show.bs.modal', '#modalNouvelleFamille')
            .on('show.bs.modal', '#modalNouvelleFamille', function () {
                var instance = window.sogemadFamilleAutocompleteInstance;
                if (instance && instance.element && instance.element[0] === champRecherche[0]) {
                    instance.close();
                }
                if (window.sogemadFamilleAutocompleteRequest) {
                    window.sogemadFamilleAutocompleteRequest.abort();
                    window.sogemadFamilleAutocompleteRequest = null;
                }
            });
    };

    $(function () {
        window.initialiserAutocompleteFamilleAssure();
    });
</script>

<script>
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
    });
</script>
<script>
function ouvrirModalListeFamille(numcli) {
    // Ouvre le modal
    $('#modalListeFamille').modal('show');
    // Vide le tableau
    $('#tableListeFamille tbody').html('<tr><td colspan="7">Chargement...</td></tr>');
    resetListeFamillePagination();
    // Récupérer le nom du client depuis le tableau (pour l'affichage)
    let nomClient = '';
    $("#table_liste_clients_famille tbody tr").each(function() {
        if (String($(this).find('[data-numcli]').first().attr('data-numcli')) === String(numcli)) {
            nomClient = $(this).find('.family-client-name').text();
        }
    });
    // Appel AJAX pour récupérer la liste
    $.ajax({
        url: 'famille-adherents/' + numcli,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (!data || Object.keys(data).length === 0) {
                $('#tableListeFamille tbody').html('<tr><td colspan="7">Aucun adhérent trouvé.</td></tr>');
                $("#etat-nom-client").text('');
                $("#etat-nb-polices").text('');
                $("#etat-nb-familles").text('');
                $("#etat-nom-client-print").text('');
                resetListeFamillePagination();
                return;
            }
            let groups = [];
            let nbPolices = new Set();
            let nbFamilles = Object.keys(data).length;
            Object.keys(data).forEach(function(numfam) {
                let groupe = data[numfam];
                const headerHtml = '<tr style="background:#fff1f1;"><td colspan="7"><b>Famille n° ' + numfam + '</b></td></tr>';
                const members = [];
                // Adhérents principaux
                if (groupe.adherents && groupe.adherents.length > 0) {
                    groupe.adherents.forEach(function(item) {
                        nbPolices.add(item.codprod);
                        const dateRetRaw = getDatretRaw(item);
                        const dateRetDate = parseDateSafe(dateRetRaw);
                        const dateRetIso = dateToIsoString(dateRetDate);
                        const dateNais = formatDateFR(String(item.datenais || ''));
                        const dateRetDisplay = formatDateDisplay(dateRetRaw);
                        members.push({
                            datret: dateRetRaw,
                            datretDisplay: dateRetDisplay,
                            dateRet: dateRetRaw,
                            dateRetIso: dateRetIso,
                            matricule: item.matricule ?? '',
                            numfam: item.numfam ?? numfam,
                            nomassure: item.nomassure ?? '',
                            qualite: (item.filiation_libelle ?? item.codefiliation ?? '') + ' (Adhérent)',
                            dateRetDisplay: dateRetDisplay,
                            codprod: item.codprod ?? '',
                            text: [
                                item.matricule || '',
                                item.numfam || '',
                                item.nomassure || '',
                                item.datenais || '',
                                dateRetRaw || '',
                                item.filiation_libelle || item.codefiliation || '',
                                item.codprod || ''
                            ].join(' ').toLowerCase(),
                            html: '<tr>' +
                            '<td>' + (item.matricule ?? '') + '</td>' +
                            '<td>' + (item.numfam ?? '') + '</td>' +
                            '<td>' + (item.nomassure ?? '') + '</td>' +
                            '<td>' + dateNais + '</td>' +
                            '<td>' + (dateRetDisplay || dateRetRaw || '') + '</td>' +
                            '<td>' + (item.filiation_libelle ?? item.codefiliation ?? '') + ' <span class="badge bg-primary">Adhérent</span></td>' +
                            '<td>' + (item.codprod ?? '') + '</td>' +
                            '</tr>'
                        });
                    });
                }
                // Bénéficiaires
                if (groupe.beneficiaires && groupe.beneficiaires.length > 0) {
                    groupe.beneficiaires.forEach(function(item) {
                        nbPolices.add(item.codprod);
                        const dateRetRaw = getDatretRaw(item);
                        const dateRetDate = parseDateSafe(dateRetRaw);
                        const dateRetIso = dateToIsoString(dateRetDate);
                        const dateNais = formatDateFR(String(item.datenais || ''));
                        const dateRetDisplay = formatDateDisplay(dateRetRaw);
                        members.push({
                            datret: dateRetRaw,
                            datretDisplay: dateRetDisplay,
                            dateRet: dateRetRaw,
                            dateRetIso: dateRetIso,
                            matricule: item.matricule ?? '',
                            numfam: item.numfam ?? numfam,
                            nomassure: item.nomassure ?? '',
                            qualite: (item.filiation_libelle ?? item.codefiliation ?? ''),
                            dateRetDisplay: dateRetDisplay,
                            codprod: item.codprod ?? '',
                            text: [
                                item.matricule || '',
                                item.numfam || '',
                                item.nomassure || '',
                                item.datenais || '',
                                dateRetRaw || '',
                                item.filiation_libelle || item.codefiliation || '',
                                item.codprod || ''
                            ].join(' ').toLowerCase(),
                            html: '<tr>' +
                            '<td>' + (item.matricule ?? '') + '</td>' +
                            '<td>' + (item.numfam ?? '') + '</td>' +
                            '<td>' + (item.nomassure ?? '') + '</td>' +
                            '<td>' + dateNais + '</td>' +
                            '<td>' + (dateRetDisplay || dateRetRaw || '') + '</td>' +
                            '<td>' + (item.filiation_libelle ?? item.codefiliation ?? '') + '</td>' +
                            '<td>' + (item.codprod ?? '') + '</td>' +
                            '</tr>'
                        });
                    });
                }
                groups.push({
                    numfam: numfam,
                    headerHtml: headerHtml,
                    members: members
                });
            });
            listeFamilleGroups = groups;
            applyListeFamilleFilter();
            // Affichage de l'entête état
            $("#etat-nom-client").text(nomClient ? 'Client : ' + nomClient : '');
            $("#etat-nom-client-print").text(nomClient ? 'Client : ' + nomClient : '');
            $("#etat-nb-polices").text('Nombre de polices : ' + nbPolices.size + ' | ');
            $("#etat-nb-familles").text('Nombre de familles : ' + nbFamilles);
            $('#liste-famille-polices-pill').text('Polices: ' + nbPolices.size);
            $('#liste-famille-familles-pill').text('Familles: ' + nbFamilles);
        },
        error: function() {
            $('#tableListeFamille tbody').html('<tr><td colspan="7">Erreur lors du chargement.</td></tr>');
            $("#etat-nom-client").text('');
            $("#etat-nom-client-print").text('');
            $("#etat-nb-polices").text('');
            $("#etat-nb-familles").text('');
            resetListeFamillePagination();
        }
    });
}

function ouvrirModalConsommationsPeriode(numcli, nomcli) {
    $('#modalConsosPeriode').data('numcli', numcli);
    $('#modalConsosPeriode').data('nomcli', nomcli);
    $('#periode-client').text(numcli + ' - ' + (nomcli || ''));
    const now = new Date();
    const first = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().slice(0,10);
    const last = new Date(now.getFullYear(), now.getMonth()+1, 0).toISOString().slice(0,10);
    $('#periode-date-debut').val(first);
    $('#periode-date-fin').val(last);
    $('#modalConsosPeriode').modal('show');
}

function validerPeriodeConsos(){
    const numcli = $('#modalConsosPeriode').data('numcli');
    const nomcli = $('#modalConsosPeriode').data('nomcli');
    const dateDebut = $('#periode-date-debut').val();
    const dateFin = $('#periode-date-fin').val();
    if (!dateDebut || !dateFin) {
        alert('Veuillez renseigner la période.');
        return;
    }
    // Activer le loader et verrouiller le modal (désactiver boutons & fermeture)
    $('#loader-consos').show();
    $('#btn-periode-valider').prop('disabled', true);
    $('#btn-periode-annuler').prop('disabled', true);
    $('#modalConsosPeriode .btn-close').prop('disabled', true).hide();
    // Préparer l'affichage du 2e modal
    $('#modalConsommations').data('numcli', numcli);
    $('#consos-client').text(numcli + ' - ' + (nomcli || ''));
    $('#etat-consos-client').text(nomcli || numcli);
    $('#consos-periode').text(formatDateFR(dateDebut) + ' au ' + formatDateFR(dateFin));
    $('#tableConsommations tbody').html('<tr><td colspan="8">Chargement...</td></tr>');
    $('#etat-consos-soustitle').text('Rapport détaillé des actes et montants');
    $('#etat-consos-periode').text(formatDateFR(dateDebut) + ' au ' + formatDateFR(dateFin));
    // Charger, puis fermer le modal période et ouvrir l'état
    chargerConsommations(dateDebut, dateFin, function(){
        $('#modalConsosPeriode').modal('hide');
        // Réinitialiser controls
        $('#loader-consos').hide();
        $('#btn-periode-valider').prop('disabled', false);
        $('#btn-periode-annuler').prop('disabled', false);
        $('#modalConsosPeriode .btn-close').prop('disabled', false).show();
    }, function(){
        // En cas d'erreur, réactiver pour permettre une nouvelle tentative
        $('#loader-consos').hide();
        $('#btn-periode-valider').prop('disabled', false);
        $('#btn-periode-annuler').prop('disabled', false);
        $('#modalConsosPeriode .btn-close').prop('disabled', false).show();
    });
}

function chargerConsommations(dateDebut, dateFin, cbDone, cbFail) {
    const numcli = $('#modalConsommations').data('numcli');
    $('#tableConsommations tbody').html('<tr><td colspan="4">Chargement...</td></tr>');
    $.ajax({
        url: 'etat-client/consommations-famille-adherent-acte',
        type: 'POST',
        dataType: 'json',
        data: {
            client_id: numcli,
            date_debut: dateDebut,
            date_fin: dateFin,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(resp){
            if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                $('#tableConsommations tbody').html('<tr><td colspan="4">Aucune consommation sur la période.</td></tr>');
                $('#modalConsommations').modal('show');
                if (typeof cbDone === 'function') cbDone();
                return;
            }
            let rows = '';
            let grandTotal = 0;
            resp.data.forEach(function(it){
                const montant = Number(it.montant_total_famille || 0);
                grandTotal += montant;
                rows += '<tr>'+
                    '<td>'+ (it.numfam ?? '') +'</td>'+
                    // '<td>'+ (it.matricule ?? '') +'</td>'+
                    '<td>'+ (it.nomassure ?? '') + '</td>'+
                    '<td class="text-end">'+ montant.toLocaleString() +'</td>'+
                '</tr>';
            });
            rows += '<tr style="background:#f1f2f4;"><td colspan="2" class="text-end"><b>Total général</b></td><td class="text-end"><b>'+ grandTotal.toLocaleString() +'</b></td></tr>';
            $('#tableConsommations tbody').html(rows);
            $('#modalConsommations').modal('show');
            if (typeof cbDone === 'function') cbDone();
        },
        error: function(){
            $('#tableConsommations tbody').html('<tr><td colspan="9">Erreur lors du chargement.</td></tr>');
            $('#modalConsommations').modal('show');
            if (typeof cbFail === 'function') cbFail();
        }
    });
}

function imprimerEtatConsommations(){
    printHtml('etat-consos-imprimable', 'État des consommations');
}
function ouvrirModalConsosQuotidiennes(numcli, nomcli){
    $('#modalConsosQuotidiennes').data('numcli', numcli);
    $('#quot-client').text(numcli + ' - ' + (nomcli || ''));
    $('#etat-quot-client').text(nomcli || numcli);
    const today = new Date().toISOString().slice(0,10);
    $('#quot-date').val(today);
    $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Sélectionnez une date puis cliquez sur Rafraîchir.</td></tr>');
    $('#etat-quot-soustitle').text('Synthèse quotidienne');
    $('#etat-quot-date').text(today);
    $('#modalConsosQuotidiennes').modal('show');
}

function chargerConsosQuotidiennes(){
    const numcli = $('#modalConsosQuotidiennes').data('numcli');
    const dateJour = $('#quot-date').val();
    if(!dateJour){
        alert('Veuillez sélectionner une date.');
        return;
    }
    $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Chargement...</td></tr>');
    $('#etat-quot-soustitle').text('Synthèse quotidienne');
    $('#etat-quot-date').text(dateJour);
    $.ajax({
        url: 'etat-client/consommations-quotidiennes',
        type: 'GET',
        dataType: 'json',
        data: { client_id: numcli, date_jour: dateJour },
        success: function(resp){
            if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Aucune consommation pour cette date.</td></tr>');
                return;
            }
            const byFamille = {};
            resp.data.forEach(function(it){
                const fam = it.numfam || 'Inconnu';
                if(!byFamille[fam]) byFamille[fam] = [];
                byFamille[fam].push(it);
            });
            let rows = '';
            Object.keys(byFamille).sort().forEach(function(fam){
                const group = byFamille[fam];
                rows += '<tr style="background:#fff1f1;"><td colspan="8"><b>Famille n° '+ fam +'</b></td></tr>';
                // adhérent d'abord
                const adherents = group.filter(x => String(x.libfiliation||'').toUpperCase() === 'TITULAIRE' || String(x.codefiliation_membre||'') === '1');
                const beneficiaires = group.filter(x => adherents.indexOf(x) === -1);
                const ordered = adherents.concat(beneficiaires);
                ordered.forEach(function(it){
                    rows += '<tr>'+
                        '<td>'+ (it.numfam ?? '') +'</td>'+
                        '<td>'+ (it.matricule ?? '') +'</td>'+
                        '<td>'+ ((it.nomassure ?? '') + ' ' + (it.prenoms ?? '')) +'</td>'+
                        '<td>'+ (it.libfiliation ?? '') +'</td>'+
                        '<td>'+ (it.libprod ?? '') +'</td>'+
                        '<td>'+ ((it.codgaran ?? '') + ' - ' + (it.libgaran ?? '')) +'</td>'+
                        '<td class="text-end">'+ (it.nombre_consommations ?? 0) +'</td>'+
                        '<td class="text-end">'+ Number(it.montant_total ?? 0).toLocaleString() +'</td>'+
                    '</tr>';
                });
                const totalFam = group.reduce((acc, it) => acc + Number(it.montant_total || 0), 0);
                rows += '<tr style="background:#f1f1f1;"><td colspan="6" class="text-end"><b>Total famille</b></td><td colspan="2" class="text-end"><b>'+ totalFam.toLocaleString() +'</b></td></tr>';
            });
            $('#tableConsosQuotidiennes tbody').html(rows);
        },
        error: function(){
            $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Erreur lors du chargement.</td></tr>');
        }
    });
}

function imprimerEtatConsosQuotidiennes(){
    printHtml('etat-quot-imprimable', 'État des consommations journalières');
}
function imprimerEtatFamille() {
    $('#liste-famille-print-status').text('Génération du PDF en cours...').show();
    $('#btn-imprimer-famille').prop('disabled', true);
    const printable = document.getElementById('etat-imprimable');
    if (!printable) {
        $('#liste-famille-print-status').hide();
        $('#btn-imprimer-famille').prop('disabled', false);
        return;
    }
    const pdfHtml = buildPdfListeFamilleHtml();

    const nowFile = new Date();
    const fileName = 'etat-adherents-beneficiaires-' + nowFile.getFullYear() + String(nowFile.getMonth() + 1).padStart(2, '0') + String(nowFile.getDate()).padStart(2, '0') + '.pdf';

    if (window.html2pdf) {
        // Ouvre un onglet immédiatement (geste utilisateur) pour éviter le blocage popup.
        const previewWindow = window.open('', '_blank');
        openPdfPreviewFromHtml(pdfHtml, fileName, previewWindow)
            .catch(function(){
                if (previewWindow && !previewWindow.closed) {
                    previewWindow.close();
                }
                printHtml('etat-imprimable', 'État des adhérents et bénéficiaires', pdfHtml);
            })
            .finally(function(){
                $('#liste-famille-print-status').hide();
                $('#btn-imprimer-famille').prop('disabled', false);
            });
        return;
    }

    printHtml('etat-imprimable', 'État des adhérents et bénéficiaires', pdfHtml);
    setTimeout(function(){
        $('#liste-famille-print-status').hide();
        $('#btn-imprimer-famille').prop('disabled', false);
    }, 800);
}
</script>
