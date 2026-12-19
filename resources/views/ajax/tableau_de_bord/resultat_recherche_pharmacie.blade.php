@php
    use Carbon\Carbon;
    use App\Models\All_model; $all_model = new All_model();
    $total_brut = 0;
    $total_part_sog = 0;
@endphp

<style>
    .modern-pharma-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .modern-pharma-container .card {
        border: none;
        box-shadow: none;
    }

    .modern-pharma-container table.dataTable thead th {
        background: #667eea;
        color: white !important;
        font-weight: 600;
        font-size: 0.85em;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1.2em 1em;
        border: none;
    }

    .modern-pharma-container table.dataTable tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f3f4f6;
    }

    .modern-pharma-container table.dataTable tbody tr:hover {
        background: #f9fafb;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .modern-pharma-container table.dataTable tbody td {
        padding: 1.2em 1em;
        vertical-align: top;
    }

    .bon-number {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 1.1em;
        padding: 0.5em 1em;
        border-radius: 8px;
        display: inline-block;
        margin-bottom: 0.8em;
        border-left: 4px solid #dc2626;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.15);
    }


    .service-type-badge {
        display: inline-block;
        padding: 0.45em 0.9em;
        border-radius: 999px;
        font-size: 0.8em;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        border: 1px solid transparent;
    }

    .service-type-mugefci {
        background: #dbeafe;
        color: #1d4ed8;
        border-color: #93c5fd;
    }

    .service-type-cmu {
        background: #fce7f3;
        color: #be185d;
        border-color: #f9a8d4;
    }

    .service-type-confort {
        background: #dcfce7;
        color: #166534;
        border-color: #86efac;
    }

    .service-type-simple {
        background: #f3f4f6;
        color: #374151;
        border-color: #d1d5db;
    }


    .medicament-badge {
        background: #f3f4f6;
        color: #374151;
        padding: 0.6em 1em;
        border-radius: 8px;
        font-size: 0.9em;
        display: block;
        margin-bottom: 0.5em;
        border-left: 3px solid #667eea;
        transition: all 0.2s ease;
    }

    .medicament-badge:hover {
        background: #e5e7eb;
        border-left-color: #764ba2;
        transform: translateX(5px);
    }

    .medicament-name {
        font-weight: 600;
        color: #1f2937;
    }

    .medicament-qty {
        color: #6b7280;
        font-size: 0.95em;
    }

    .taux-inline {
        color: #3b82f6;
        font-weight: 600;
        margin-left: 0.5em;
    }

    .date-badge {
        background: #f0f9ff;
        color: #0369a1;
        padding: 0.5em 1em;
        border-radius: 6px;
        font-size: 0.9em;
        display: block;
        margin-bottom: 0.5em;
        border-left: 3px solid #0ea5e9;
    }

    .montant-badge {
        background: #fef3c7;
        color: #92400e;
        padding: 0.6em 1em;
        border-radius: 6px;
        font-size: 0.95em;
        font-weight: 600;
        display: block;
        margin-bottom: 0.5em;
        border-left: 3px solid #f59e0b;
    }

    .sogemad-badge {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        padding: 0.6em 1em;
        border-radius: 6px;
        font-size: 0.95em;
        font-weight: 700;
        display: block;
        border-left: 3px solid #10b981;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.15);
    }

    .matricule-badge {
        background: #ede9fe;
        color: #6b21a8;
        padding: 0.4em 0.9em;
        border-radius: 6px;
        font-size: 0.85em;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 0.5em;
    }

    .assure-name {
        color: #374151;
        font-weight: 600;
        font-size: 0.95em;
    }

    .societe-name {
        color: #1f2937;
        font-weight: 600;
        font-size: 0.95em;
    }

    .btn-delete-active {
        background: white;
        border: 2px solid #fca5a5;
        color: #dc2626;
        padding: 0.5em 0.8em;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-delete-active:hover {
        background: #fee2e2;
        border-color: #dc2626;
        transform: scale(1.05);
    }

    .btn-delete-disabled {
        background: #f3f4f6;
        border: 2px solid #e5e7eb;
        color: #9ca3af;
        padding: 0.5em 0.8em;
        border-radius: 8px;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .total-footer {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        padding: 1.5em;
        border-top: 2px solid #e5e7eb;
    }

    .total-badge-brut {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        padding: 0.8em 1.5em;
        border-radius: 10px;
        font-size: 1.1em;
        font-weight: 700;
        display: inline-block;
        margin: 0 0.5em;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.15);
        border: 2px solid #93c5fd;
    }

    .total-badge-sogemad {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        padding: 0.8em 1.5em;
        border-radius: 10px;
        font-size: 1.1em;
        font-weight: 700;
        display: inline-block;
        margin: 0 0.5em;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15);
        border: 2px solid #6ee7b7;
    }

    /* Styles DataTables */
    .modern-pharma-container .dataTables_wrapper .dataTables_length select,
    .modern-pharma-container .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.5em 1em;
        transition: all 0.3s ease;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px;
        padding: 0.4em 0.8em;
        margin: 0 0.2em;
        border: 1px solid #e5e7eb;
        background: white;
        transition: all 0.3s ease;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #667eea;
        color: white !important;
        border-color: #667eea;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white !important;
        border-color: #667eea;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_info {
        color: #6b7280;
        font-size: 0.9em;
        padding: 1em;
    }

    @media (max-width: 768px) {
        .bon-number {
            font-size: 1em;
        }

        .medicament-badge {
            font-size: 0.85em;
        }

        .total-badge-brut,
        .total-badge-sogemad {
            font-size: 0.95em;
            padding: 0.6em 1em;
            margin: 0.3em;
            display: block;
        }
    }

    .modern-pharma-container {
        --pharma-brand: #8f1d2c;
        --pharma-brand-dark: #61141e;
        --pharma-text: #242326;
        --pharma-muted: #707078;
        --pharma-border: #eee5e6;
        border: 1px solid var(--pharma-border);
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(48, 16, 20, 0.08);
    }

    .modern-pharma-container .pharma-results-heading {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--pharma-border);
        background: linear-gradient(110deg, #fff 0%, #fff7f7 100%);
    }

    .modern-pharma-container .pharma-results-icon {
        display: grid;
        place-items: center;
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: var(--pharma-brand);
        color: #fff;
        font-size: 1.45rem;
        box-shadow: 0 6px 14px rgba(143, 29, 44, 0.2);
    }

    .modern-pharma-container .pharma-results-heading p,
    .modern-pharma-container .pharma-results-heading h3 {
        margin: 0;
    }

    .modern-pharma-container .pharma-results-kicker {
        display: block;
        margin-bottom: 0.2rem;
        color: var(--pharma-brand);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .modern-pharma-container .pharma-results-heading h3 {
        color: var(--pharma-text);
        font-size: 1.15rem;
        font-weight: 750;
    }

    .modern-pharma-container .pharma-results-heading p {
        margin-top: 0.2rem;
        color: var(--pharma-muted);
        font-size: 0.88rem;
    }

    .pharma-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .modern-pharma-container .card-datatable {
        padding: 0.25rem 1rem 1rem;
    }

    .modern-pharma-container table.dataTable {
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-pharma-container table.dataTable thead th {
        padding: 0.9rem 0.8rem;
        background: linear-gradient(100deg, var(--pharma-brand-dark), var(--pharma-brand));
        color: #fff !important;
        font-size: 0.72rem;
        letter-spacing: 0.07em;
        white-space: nowrap;
    }

    .modern-pharma-container table.dataTable thead th:first-child {
        border-top-left-radius: 9px;
    }

    .modern-pharma-container table.dataTable thead th:last-child {
        border-top-right-radius: 9px;
    }

    .modern-pharma-container table.dataTable tbody tr {
        border-bottom: 1px solid #f1eeee;
        transition: background-color 0.18s ease;
    }

    .modern-pharma-container table.dataTable tbody tr:hover {
        background: #fff8f8;
        box-shadow: none;
        transform: none;
    }

    .modern-pharma-container table.dataTable tbody td {
        padding: 0.85rem 0.75rem;
        color: var(--pharma-text);
        vertical-align: middle;
    }

    .modern-pharma-container .pharma-bon-details,
    .modern-pharma-container .pharma-amount-list,
    .modern-pharma-container .pharma-person-details {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-wrap: wrap;
    }

    .modern-pharma-container .pharma-medicament-list {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        flex: 1 1 220px;
        min-width: 190px;
    }

    .modern-pharma-container .bon-number {
        margin: 0;
        padding: 0.45rem 0.7rem;
        border: 1px solid #f1cbd0;
        border-left: 3px solid var(--pharma-brand);
        border-radius: 9px;
        background: #fff4f5;
        box-shadow: none;
        color: var(--pharma-brand-dark);
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .modern-pharma-container .medicament-badge {
        margin: 0;
        padding: 0.55rem 0.7rem;
        border: 1px solid #f0e8e8;
        border-left: 3px solid #b94a57;
        border-radius: 9px;
        background: #fff;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .modern-pharma-container .medicament-badge:hover {
        transform: none;
        border-left-color: var(--pharma-brand-dark);
        background: #fffafa;
    }

    .modern-pharma-container .medicament-name,
    .modern-pharma-container .medicament-qty {
        display: block;
    }

    .modern-pharma-container .medicament-name {
        color: var(--pharma-text);
    }

    .modern-pharma-container .medicament-qty {
        margin-top: 0.15rem;
        color: var(--pharma-muted);
        font-size: 0.82rem;
    }

    .modern-pharma-container .taux-inline {
        color: var(--pharma-brand);
    }

    .modern-pharma-container .date-badge,
    .modern-pharma-container .montant-badge,
    .modern-pharma-container .sogemad-badge {
        margin: 0;
        padding: 0.5rem 0.65rem;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 0.84rem;
        white-space: nowrap;
        box-shadow: none;
    }

    .modern-pharma-container .date-badge {
        border-color: #e7e8eb;
        border-left: 3px solid #858995;
        background: #f7f7f8;
        color: #4b4d55;
    }

    .modern-pharma-container .montant-badge {
        border-color: #f3e4c3;
        border-left: 3px solid #c38a22;
        background: #fff9ec;
        color: #76500d;
    }

    .modern-pharma-container .sogemad-badge {
        border-color: #cfe9da;
        border-left: 3px solid #31845c;
        background: #effaf3;
        color: #216743;
    }

    .modern-pharma-container .matricule-badge {
        margin: 0;
        padding: 0.4rem 0.6rem;
        border: 1px solid #f1d4d7;
        border-radius: 8px;
        background: #fff5f5;
        color: var(--pharma-brand-dark);
        white-space: nowrap;
    }

    .modern-pharma-container .assure-name,
    .modern-pharma-container .societe-name {
        color: var(--pharma-text);
        font-size: 0.9rem;
    }

    .modern-pharma-container .pharma-actions {
        text-align: center;
        white-space: nowrap;
    }

    .modern-pharma-container .pharma-actions .btn {
        display: inline-grid;
        place-items: center;
        width: 36px;
        height: 36px;
        margin: 0 0.12rem;
        padding: 0;
        border-radius: 10px;
        font-size: 1rem;
    }

    .modern-pharma-container .btn-delete-active {
        border: 1px solid #efc5ca;
        background: #fff5f5;
        color: var(--pharma-brand);
    }

    .modern-pharma-container .btn-delete-active:hover {
        border-color: var(--pharma-brand);
        background: var(--pharma-brand);
        color: #fff;
        transform: translateY(-1px);
    }

    .modern-pharma-container .btn-delete-disabled {
        border: 1px solid #e8e7e7;
    }

    .modern-pharma-container .btn-print-active {
        border: 1px solid #d5d9e0 !important;
        background: #fff !important;
        color: #49515d !important;
        transition: all 0.18s ease;
    }

    .modern-pharma-container .btn-print-active:hover {
        border-color: #49515d !important;
        background: #49515d !important;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .modern-pharma-container .total-footer {
        padding: 1rem;
        border-top: 1px solid var(--pharma-border);
        background: #fffafa;
    }

    .modern-pharma-container .pharma-total-list {
        display: flex;
        justify-content: flex-end;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .modern-pharma-container .total-badge-brut,
    .modern-pharma-container .total-badge-sogemad {
        margin: 0;
        padding: 0.65rem 0.9rem;
        border-radius: 10px;
        font-size: 0.92rem;
        box-shadow: none;
    }

    .modern-pharma-container .total-badge-brut {
        border: 1px solid #f1d1d5;
        background: #fff1f2;
        color: var(--pharma-brand-dark);
    }

    .modern-pharma-container .total-badge-sogemad {
        border: 1px solid #cfe9da;
        background: #effaf3;
        color: #216743;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_length,
    .modern-pharma-container .dataTables_wrapper .dataTables_filter {
        padding: 0.75rem 0;
        color: var(--pharma-muted);
        font-size: 0.88rem;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_length select,
    .modern-pharma-container .dataTables_wrapper .dataTables_filter input {
        min-height: 38px;
        border: 1px solid #e4dcdc;
        border-radius: 9px;
        background: #fff;
        color: var(--pharma-text);
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--pharma-brand);
        box-shadow: 0 0 0 3px rgba(143, 29, 44, 0.1);
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        border: 1px solid var(--pharma-brand) !important;
        background: var(--pharma-brand) !important;
        color: #fff !important;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: var(--pharma-brand) !important;
        background: #fff1f2 !important;
        color: var(--pharma-brand-dark) !important;
    }

    @media (max-width: 768px) {
        .modern-pharma-container .pharma-results-heading {
            padding: 1rem;
        }

        .modern-pharma-container .pharma-results-icon {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
        }

        .modern-pharma-container .pharma-results-heading h3 {
            font-size: 1rem;
        }

        .modern-pharma-container .pharma-results-heading p {
            font-size: 0.8rem;
        }

        .modern-pharma-container .card-datatable {
            padding: 0.25rem 0.65rem 0.75rem;
        }

        .modern-pharma-container table.dataTable {
            min-width: 850px;
        }

        .modern-pharma-container .pharma-total-list {
            justify-content: stretch;
        }

        .modern-pharma-container .total-badge-brut,
        .modern-pharma-container .total-badge-sogemad {
            flex: 1 1 100%;
            font-size: 0.85rem;
        }
    }

    .modern-pharma-container .pharma-results-table {
        border: 0;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0 !important;
    }

    .modern-pharma-container .pharma-results-table thead th {
        padding: 0.4rem 0.7rem 0.2rem;
        border: 0;
        background: transparent;
        color: #77727a !important;
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        text-transform: none;
    }

    .pharma-sort-hint {
        float: right;
        color: #9a939a;
        font-size: 0.68rem;
        font-weight: 500;
        letter-spacing: 0;
        text-transform: none;
    }

    .modern-pharma-container .pharma-results-table tbody tr,
    .modern-pharma-container .pharma-results-table tbody tr:hover {
        display: block;
        margin-bottom: 0.8rem;
        border: 0;
        background: transparent;
        box-shadow: none;
        transform: none;
    }

    .modern-pharma-container .pharma-results-table tbody td {
        display: block;
        padding: 0 !important;
        border: 0;
    }

    .pharma-bon-card {
        overflow: hidden;
        border: 1px solid #ece5e6;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(48, 16, 20, 0.055);
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .pharma-bon-card:hover {
        transform: translateY(-2px);
        border-color: #dfc5c8;
        box-shadow: 0 10px 24px rgba(48, 16, 20, 0.1);
    }

    .pharma-bon-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.9rem 1.1rem;
        border-bottom: 1px solid #f0e9e9;
        background: linear-gradient(100deg, #fffafa, #fff);
    }

    .pharma-bon-heading,
    .pharma-bon-tools,
    .pharma-bon-title {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .pharma-bon-title {
        gap: 0.45rem;
    }

    .pharma-bon-number {
        color: #64151f;
        font-size: 1.08rem;
        font-weight: 800;
        letter-spacing: 0.015em;
    }

    .pharma-bon-date {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #77727a;
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .pharma-bon-actions {
        display: flex;
        gap: 0.4rem;
    }

    .pharma-bon-actions .btn {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        padding: 0;
        border-radius: 10px;
    }

    .modern-pharma-container .pharma-results-table .service-type-badge {
        padding: 0.35rem 0.65rem;
        font-size: 0.68rem;
        letter-spacing: 0.06em;
    }

    .pharma-bon-content {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(230px, 280px);
        gap: 1rem;
        padding: 1rem 1.1rem;
    }

    .pharma-products-heading,
    .pharma-financial-heading {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.65rem;
        color: #454149;
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .pharma-products-heading i,
    .pharma-financial-heading i {
        color: #8f1d2c;
        font-size: 1rem;
    }

    .pharma-product-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.65rem 0.75rem;
        border: 1px solid #f0ebeb;
        border-radius: 10px;
        background: #fff;
    }

    .pharma-product-name {
        color: #28262b;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .pharma-product-meta {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        margin-top: 0.2rem;
        color: #77727a;
        font-size: 0.78rem;
    }

    .pharma-product-meta i {
        color: #a13a47;
    }

    .pharma-product-total {
        color: #64151f;
        font-size: 0.88rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .pharma-empty-products {
        padding: 1rem;
        border: 1px dashed #e6d9db;
        border-radius: 10px;
        color: #77727a;
        font-size: 0.85rem;
        text-align: center;
    }

    .pharma-financial-panel {
        align-self: stretch;
        padding: 0.85rem;
        border: 1px solid #f0e2e4;
        border-radius: 12px;
        background: #fff8f8;
    }

    .pharma-financial-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.65rem 0;
        border-top: 1px solid #f1e7e8;
        color: #716b72;
        font-size: 0.82rem;
    }

    .pharma-financial-item strong {
        color: #29262b;
        font-size: 0.93rem;
        white-space: nowrap;
    }

    .pharma-financial-item.is-sogemad strong {
        color: #216743;
    }

    .pharma-bon-footer {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-top: 1px solid #f0e9e9;
        background: #fcfbfb;
    }

    .pharma-bon-meta {
        min-width: 0;
        padding: 0.75rem 1.1rem;
    }

    .pharma-bon-meta + .pharma-bon-meta {
        border-left: 1px solid #f0e9e9;
    }

    .pharma-meta-label {
        display: block;
        margin-bottom: 0.2rem;
        color: #89838a;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .pharma-meta-value {
        overflow-wrap: anywhere;
        color: #343137;
        font-size: 0.88rem;
        font-weight: 700;
    }

    .pharma-meta-detail {
        margin-left: 0.35rem;
        color: #77727a;
        font-size: 0.78rem;
        font-weight: 500;
    }

    .modern-pharma-container .pharma-results-table tfoot td {
        border: 0;
    }

    @media (max-width: 768px) {
        .pharma-bon-card-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 0.55rem;
            padding: 0.8rem;
        }

        .pharma-bon-tools {
            width: 100%;
            justify-content: space-between;
        }

        .pharma-bon-content {
            grid-template-columns: 1fr;
            padding: 0.8rem;
        }

        .pharma-bon-footer {
            grid-template-columns: 1fr;
        }

        .pharma-bon-meta + .pharma-bon-meta {
            border-top: 1px solid #f0e9e9;
            border-left: 0;
        }

        .pharma-bon-meta {
            padding: 0.65rem 0.8rem;
        }

        .pharma-product-item {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    .modern-pharma-container {
        --pharma-brand: #1b9a91;
        --pharma-brand-dark: #105b64;
        --pharma-text: #173c3f;
        --pharma-muted: #687d79;
        --pharma-border: #d9e7e0;
        overflow: hidden;
        border-radius: 8px 20px 8px 20px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(19, 61, 63, 0.08);
    }

    .modern-pharma-container .pharma-results-heading {
        border-bottom: 3px solid #58c8b0;
        background: linear-gradient(112deg, #123a42 0%, #105d65 68%, #167f78 100%);
        color: #fff;
    }

    .modern-pharma-container .pharma-results-icon {
        border-radius: 10px 4px 10px 4px;
        background: #d5f1e4;
        box-shadow: none;
        color: #105b64;
    }

    .modern-pharma-container .pharma-results-kicker {
        color: #93e2ce;
    }

    .modern-pharma-container .pharma-results-heading h3 {
        color: #fff;
    }

    .modern-pharma-container .pharma-results-heading p {
        color: rgba(240, 249, 242, 0.78);
    }

    .modern-pharma-container .pharma-results-heading {
        min-height: 0;
        gap: 0.7rem;
        padding: 0.7rem 0.9rem;
        border-bottom: 1px solid #dfeae3;
        background: #fff;
    }

    .modern-pharma-container .pharma-results-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        border-radius: 7px;
        font-size: 1rem;
    }

    .modern-pharma-container .pharma-results-kicker {
        margin-bottom: 0.1rem;
        color: #63827a;
        font-size: 0.58rem;
    }

    .modern-pharma-container .pharma-results-heading h3 {
        color: #173c3f;
        font-size: 0.95rem;
    }

    .modern-pharma-container .pharma-results-heading p {
        margin-top: 0.1rem;
        color: #71837d;
        font-size: 0.7rem;
    }

    .modern-pharma-container .pharma-results-table thead th {
        color: #53716c !important;
    }

    .modern-pharma-container .pharma-sort-hint {
        color: #8aa19b;
    }

    .modern-pharma-container .pharma-bon-card {
        border-left: 4px solid #1b9a91;
        border-radius: 8px 15px 8px 15px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(19, 61, 63, 0.055);
    }

    .modern-pharma-container .pharma-bon-card:hover {
        border-color: #69c5b0;
        border-left-color: #105b64;
        box-shadow: 0 8px 20px rgba(19, 61, 63, 0.1);
    }

    .modern-pharma-container .pharma-bon-card-header {
        border-bottom-color: #dfeae3;
        background: #f0f6f0;
    }

    .modern-pharma-container .pharma-bon-number {
        color: #105b64;
    }

    .modern-pharma-container .pharma-bon-date {
        color: #71837d;
    }

    .modern-pharma-container .pharma-bon-actions .btn {
        border-radius: 8px 4px 8px 4px;
    }

    .modern-pharma-container .btn-print-active {
        border-color: #b8dcd1 !important;
        background: #f3faf5 !important;
        color: #105b64 !important;
    }

    .modern-pharma-container .btn-print-active:hover {
        border-color: #105b64 !important;
        background: #105b64 !important;
        color: #fff !important;
    }

    .modern-pharma-container .pharma-products-heading,
    .modern-pharma-container .pharma-financial-heading {
        color: #355b58;
    }

    .modern-pharma-container .pharma-products-heading i,
    .modern-pharma-container .pharma-financial-heading i {
        color: #1b9a91;
    }

    .modern-pharma-container .pharma-product-item {
        border-color: #e0ebe3;
        border-radius: 7px 12px 7px 12px;
        background: #fbfcf8;
    }

    .modern-pharma-container .pharma-product-name {
        color: #173c3f;
    }

    .modern-pharma-container .pharma-product-meta {
        color: #71837d;
    }

    .modern-pharma-container .pharma-product-meta i,
    .modern-pharma-container .pharma-product-meta .taux-inline {
        color: #17867f;
    }

    .modern-pharma-container .pharma-product-total {
        color: #105b64;
    }

    .modern-pharma-container .pharma-financial-panel {
        border-color: #174f55;
        border-radius: 8px 14px 8px 14px;
        background: linear-gradient(145deg, #123a42, #105b64);
        color: #f4fbf5;
    }

    .modern-pharma-container .pharma-financial-heading {
        color: #d2f0e2;
    }

    .modern-pharma-container .pharma-financial-heading i {
        color: #78d7be;
    }

    .modern-pharma-container .pharma-financial-item {
        border-top-color: rgba(218, 243, 230, 0.2);
        color: #c4ddd4;
    }

    .modern-pharma-container .pharma-financial-item strong {
        color: #fff;
    }

    .modern-pharma-container .pharma-financial-item.is-sogemad strong {
        color: #85e0c2;
    }

    .modern-pharma-container .pharma-bon-footer {
        border-top-color: #dfeae3;
        background: #f5f7f1;
    }

    .modern-pharma-container .pharma-bon-meta + .pharma-bon-meta {
        border-left-color: #dfeae3;
    }

    .modern-pharma-container .pharma-meta-label {
        color: #63827a;
    }

    .modern-pharma-container .pharma-meta-value {
        color: #173c3f;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_length select,
    .modern-pharma-container .dataTables_wrapper .dataTables_filter input {
        border-color: #cfdfd7;
        border-radius: 7px;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #1b9a91;
        box-shadow: 0 0 0 3px rgba(27, 154, 145, 0.13);
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        border-color: #105b64 !important;
        background: #105b64 !important;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: #b8ded2 !important;
        background: #e6f4ec !important;
        color: #105b64 !important;
    }

    .modern-pharma-container .total-badge-brut {
        border-color: #c6e0d6;
        background: #e8f3ec;
        color: #105b64;
    }

    .modern-pharma-container .total-badge-sogemad {
        border-color: #bedfd2;
        background: #dff2e7;
        color: #105b64;
    }

    @media (max-width: 768px) {
        .modern-pharma-container {
            border-radius: 7px 16px 7px 16px;
        }

        .modern-pharma-container table.dataTable {
            width: 100% !important;
            min-width: 0;
        }

        .modern-pharma-container .pharma-bon-card {
            width: 100%;
            min-width: 0;
            border-radius: 7px 12px 7px 12px;
        }

        .modern-pharma-container .pharma-bon-content {
            grid-template-columns: minmax(0, 1fr);
        }

        .modern-pharma-container .pharma-product-item > div {
            min-width: 0;
        }

        .modern-pharma-container .pharma-product-name {
            overflow-wrap: anywhere;
        }

        .modern-pharma-container .pharma-bon-meta + .pharma-bon-meta {
            border-top-color: #dfeae3;
            border-left: 0;
        }
    }

    .modern-pharma-container .pharma-results-table {
        width: 100% !important;
        min-width: 0;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-pharma-container .pharma-results-table thead th {
        padding: 0.5rem 0.35rem;
        border-bottom: 1px solid #d6e5dc;
        background: #eaf3ed !important;
        background-image: none !important;
        color: #46655f !important;
        font-size: 0.62rem;
        font-weight: 750;
        letter-spacing: 0.025em;
        line-height: 1.2;
        text-align: left;
        text-transform: uppercase;
        white-space: normal;
    }

    .modern-pharma-container table.dataTable.pharma-results-table thead th {
        background: #eaf3ed !important;
        background-image: none !important;
        color: #46655f !important;
        white-space: normal !important;
    }

    .modern-pharma-container .pharma-results-table thead th:first-child {
        border-radius: 0;
    }

    .modern-pharma-container .pharma-results-table thead th:last-child {
        border-radius: 0;
        text-align: center;
    }

    .modern-pharma-container .pharma-results-table tbody tr,
    .modern-pharma-container .pharma-results-table tbody tr:hover {
        display: table-row;
        margin: 0;
        border: 0;
        border-bottom: 1px solid #e8eee8;
        background: #fff;
        box-shadow: none;
        transform: none;
        transition: background-color 0.15s ease;
    }

    .modern-pharma-container .pharma-results-table tbody tr:hover {
        background: #f5faf6;
    }

    .modern-pharma-container .pharma-results-table tbody td {
        display: table-cell;
        padding: 0.45rem 0.35rem !important;
        border-bottom: 1px solid #e8eee8;
        color: #35534f;
        font-size: 0.68rem;
        line-height: 1.35;
        vertical-align: middle;
    }

    .pharma-table-bon,
    .pharma-table-person,
    .pharma-table-products {
        min-width: 0;
    }

    .pharma-table-bon-number {
        display: block;
        color: #105b64;
        font-size: 0.7rem;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .pharma-table-date,
    .pharma-table-person-detail,
    .pharma-table-company {
        display: block;
        margin-top: 0.15rem;
        color: #71837d;
        font-size: 0.61rem;
        overflow-wrap: anywhere;
    }

    .modern-pharma-container .pharma-results-table .service-type-badge {
        margin-top: 0.15rem;
        padding: 0.15rem 0.3rem;
        border-radius: 999px;
        font-size: 0.52rem;
        font-weight: 750;
        letter-spacing: 0.025em;
        vertical-align: middle;
    }

    .modern-pharma-container .service-type-simple {
        border-color: #bfdfd1;
        background: #e4f3e9;
        color: #28714f;
    }

    .modern-pharma-container .service-type-cmu {
        border-color: #b7dfd8;
        background: #e1f3ee;
        color: #176f70;
    }

    .modern-pharma-container .service-type-confort {
        border-color: #d3e6ba;
        background: #f0f5e5;
        color: #55773e;
    }

    .modern-pharma-container .service-type-mugefci {
        border-color: #c7dce0;
        background: #e8f1f2;
        color: #3a6870;
    }

    .pharma-table-product {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.35rem 0.65rem;
        padding: 0.18rem 0;
    }

    .pharma-table-product > div {
        min-width: 0;
    }

    .pharma-table-product + .pharma-table-product {
        border-top: 1px solid #edf1ed;
    }

    .pharma-table-product-name {
        min-width: 0;
        color: #2e4d49;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .pharma-table-product-meta {
        display: block;
        margin-top: 0.1rem;
        color: #778982;
        font-size: 0.6rem;
    }

    .pharma-table-product-amount {
        flex: 0 0 auto;
        color: #496861;
        font-size: 0.61rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .pharma-table-money {
        color: #204e4b;
        font-size: 0.62rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .pharma-table-coverage {
        display: inline-block;
        padding: 0.18rem 0.25rem;
        border-radius: 4px;
        background: #e4f3e9;
        color: #28714f;
        font-size: 0.62rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .pharma-table-person-name {
        display: block;
        color: #35534f;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .modern-pharma-container .pharma-results-table .pharma-bon-actions {
        justify-content: center;
        gap: 0.25rem;
    }

    .modern-pharma-container .pharma-results-table .pharma-bon-actions .btn {
        width: 21px;
        height: 21px;
        margin: 0;
        border-radius: 4px;
        font-size: 0.68rem;
    }

    .modern-pharma-container .pharma-results-table tfoot td {
        padding: 0.65rem 0.55rem !important;
        border: 0;
        background: #f5f8f3;
    }

    .modern-pharma-container .pharma-total-list {
        justify-content: flex-end;
        gap: 0.4rem;
    }

    .modern-pharma-container .pharma-total-list > span {
        padding: 0.35rem 0.5rem;
        border-radius: 5px;
        font-size: 0.66rem;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button {
        margin: 0.1rem;
        padding: 0.25rem 0.45rem !important;
        border-radius: 4px;
        font-size: 0.7rem;
    }

    @media (max-width: 768px) {
        .modern-pharma-container .pharma-results-table {
            min-width: 700px;
        }

        .modern-pharma-container table.dataTable.pharma-results-table {
            width: 700px !important;
            min-width: 700px !important;
        }
    }

    .modern-pharma-container .pharma-results-table thead th {
        font-size: 0.67rem;
    }

    .modern-pharma-container .pharma-results-table tbody td {
        padding: 0.55rem 0.35rem !important;
        font-size: 0.74rem;
    }

    .pharma-table-bon-number {
        font-size: 0.76rem;
    }

    .pharma-table-date,
    .pharma-table-person-detail,
    .pharma-table-company {
        font-size: 0.66rem;
    }

    .modern-pharma-container .pharma-results-table .service-type-badge {
        font-size: 0.57rem;
    }

    .pharma-table-product-name {
        font-size: 0.74rem;
    }

    .pharma-table-product-meta {
        font-size: 0.64rem;
    }

    .pharma-table-product-amount {
        font-size: 0.67rem;
    }

    .pharma-table-money {
        font-size: 0.7rem;
    }

    .pharma-table-coverage {
        font-size: 0.68rem;
    }

    .modern-pharma-container .pharma-results-table .pharma-bon-actions {
        display: flex;
        justify-content: center;
        gap: 0.15rem;
        flex-wrap: nowrap;
    }

    .modern-pharma-container .pharma-results-table .pharma-bon-actions .btn {
        width: 26px;
        height: 26px;
        flex: 0 0 26px;
        margin: 0;
        border-radius: 6px;
        font-size: 0.78rem;
    }

    .modern-pharma-container .btn-edit-active {
        border: 1px solid #b8dcd1;
        background: #f3faf5;
        color: #105b64;
        transition: all 0.18s ease;
    }

    .modern-pharma-container .btn-edit-active:hover,
    .modern-pharma-container .btn-edit-active:focus-visible {
        border-color: #105b64;
        background: #105b64;
        color: #fff;
    }

    .modern-pharma-container .pharma-results-table .pharma-bon-actions .btn:focus-visible {
        outline: 2px solid #105b64;
        outline-offset: 2px;
    }

    /* Présentation finale alignée sur le formulaire de période */
    .modern-pharma-container {
        --pharma-brand: #294d70;
        --pharma-brand-dark: #192f4a;
        --pharma-accent: #12a59a;
        --pharma-border: #d7e0eb;
        --pharma-ink: #1d2e45;
        overflow: hidden;
        border: 1px solid var(--pharma-border);
        border-top: 5px solid var(--pharma-accent);
        border-radius: 7px;
        background: #fff;
        box-shadow: 0 12px 32px rgba(18, 38, 61, 0.12);
    }

    .modern-pharma-container .pharma-results-heading {
        min-height: 82px;
        gap: 13px;
        padding: 14px 18px;
        border-bottom: 1px solid #29415e;
        background: #192f4a;
        color: #fff;
    }

    .modern-pharma-container .pharma-results-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 6px;
        background: var(--pharma-accent);
        box-shadow: none;
        color: #fff;
        font-size: 20px;
    }

    .modern-pharma-container .pharma-results-kicker {
        color: #76ded2;
        font-size: 0.62rem;
    }

    .modern-pharma-container .pharma-results-heading h3 {
        color: #fff;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .modern-pharma-container .pharma-results-heading p {
        color: #c1cfde;
        font-size: 0.76rem;
    }

    .modern-pharma-container .pharma-table-scroll.card {
        border: 0;
        border-radius: 0;
        background: #fff;
    }

    .modern-pharma-container .card-datatable {
        padding: 14px 14px 10px;
        background: #f3f6fa;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_length,
    .modern-pharma-container .dataTables_wrapper .dataTables_filter,
    .modern-pharma-container .dataTables_wrapper .dataTables_info {
        color: #60738a;
        font-size: 0.72rem;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_length select,
    .modern-pharma-container .dataTables_wrapper .dataTables_filter input {
        min-height: 36px;
        border: 1px solid #cbd6e2;
        border-radius: 4px;
        background: #fff;
        color: var(--pharma-ink);
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_filter input:focus,
    .modern-pharma-container .dataTables_wrapper .dataTables_length select:focus {
        border-color: var(--pharma-accent);
        box-shadow: 0 0 0 3px rgba(18, 165, 154, 0.13);
        outline: none;
    }

    .modern-pharma-container .pharma-results-table {
        border: 1px solid #dce5ee;
        border-radius: 4px;
        background: #fff;
    }

    .modern-pharma-container .pharma-results-table thead th,
    .modern-pharma-container table.dataTable.pharma-results-table thead th {
        height: 42px;
        padding: 8px 10px;
        border-top: 0;
        border-bottom: 2px solid var(--pharma-accent);
        background: #eaf0f6 !important;
        background-image: none !important;
        color: #314a66 !important;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.07em;
    }

    .modern-pharma-container .pharma-results-table tbody tr,
    .modern-pharma-container .pharma-results-table tbody tr:hover {
        background: #fff;
    }

    .modern-pharma-container .pharma-results-table tbody tr:hover {
        background: #f5fafb;
    }

    .modern-pharma-container .pharma-results-table tbody td {
        padding: 10px 10px !important;
        border-bottom: 1px solid #e7edf3;
        color: var(--pharma-ink);
        font-size: 0.73rem;
    }

    .modern-pharma-container .pharma-table-bon-number {
        color: #294d70;
        font-size: 0.76rem;
        font-weight: 800;
    }

    .modern-pharma-container .pharma-table-date,
    .modern-pharma-container .pharma-table-person-detail,
    .modern-pharma-container .pharma-table-company,
    .modern-pharma-container .pharma-table-product-meta {
        color: #65768a;
    }

    .modern-pharma-container .pharma-table-product {
        padding: 4px 0;
    }

    .modern-pharma-container .pharma-table-product-name,
    .modern-pharma-container .pharma-table-person-name {
        color: var(--pharma-ink);
    }

    .modern-pharma-container .pharma-table-money {
        color: #294d70;
        font-size: 0.72rem;
        font-weight: 800;
    }

    .modern-pharma-container .pharma-table-coverage {
        display: inline-block;
        padding: 5px 7px;
        border: 1px solid #b9e5df;
        border-radius: 4px;
        background: #e9f8f5;
        color: #176f6b;
        font-size: 0.7rem;
        font-weight: 800;
    }

    .modern-pharma-container .pharma-results-table tfoot td {
        padding: 10px !important;
        border: 0;
        border-top: 1px solid #d7e0eb;
        background: #f3f6fa;
    }

    .modern-pharma-container .pharma-total-list {
        gap: 8px;
    }

    .modern-pharma-container .pharma-total-list > span {
        border: 1px solid #d5dfe9;
        border-radius: 4px;
        background: #fff;
        color: #50647b;
        box-shadow: none;
    }

    .modern-pharma-container .pharma-total-list strong {
        color: #294d70;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #d5dfe9;
        border-radius: 4px;
        background: #fff;
        color: #50647b !important;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        border-color: #107c75 !important;
        background: #107c75 !important;
        color: #fff !important;
    }

    .modern-pharma-container .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: #b9e5df !important;
        background: #e9f8f5 !important;
        color: #176f6b !important;
    }

    .swal2-container.swal-pharmacy-delete-container {
        padding-top: clamp(72px, 14vh, 96px) !important;
    }

    .swal-pharmacy-delete-popup {
        padding: 1.75rem !important;
        border: 1px solid #f1d5d3 !important;
        border-radius: 16px !important;
        box-shadow: 0 18px 55px rgba(27, 38, 48, 0.2) !important;
    }

    .swal-pharmacy-delete-title {
        color: #263746 !important;
        font-size: 1.35rem !important;
        font-weight: 750 !important;
    }

    .swal-pharmacy-delete-message {
        color: #536372 !important;
        line-height: 1.65 !important;
    }

    .swal-pharmacy-delete-confirm,
    .swal-pharmacy-delete-cancel {
        margin: 0 0.35rem !important;
        padding: 0.7rem 1rem !important;
        border: 0 !important;
        border-radius: 8px !important;
        font-weight: 700 !important;
    }

    .swal-pharmacy-delete-confirm {
        background: #b42318 !important;
        color: #fff !important;
    }

    .swal-pharmacy-delete-confirm:hover {
        background: #8f1d16 !important;
    }

    .swal-pharmacy-delete-cancel {
        background: #edf1f4 !important;
        color: #465563 !important;
    }

    .swal-pharmacy-delete-cancel:hover {
        background: #dfe5e9 !important;
    }

    .modern-pharma-container .pharma-results-table tbody tr.pharma-row-deleted,
    .modern-pharma-container .pharma-results-table tbody tr.pharma-row-deleted:hover,
    .modern-pharma-container .pharma-results-table tbody tr.pharma-row-deleted > td {
        background: #f0f2f4 !important;
        color: #78838d !important;
        box-shadow: none !important;
        transform: none !important;
    }

    .modern-pharma-container .pharma-row-deleted .pharma-table-bon-number,
    .modern-pharma-container .pharma-row-deleted .pharma-table-product-name,
    .modern-pharma-container .pharma-row-deleted .pharma-table-money,
    .modern-pharma-container .pharma-row-deleted .pharma-table-coverage,
    .modern-pharma-container .pharma-row-deleted .pharma-table-person-name {
        color: #69747e !important;
    }

    .pharma-deleted-badge {
        display: inline-flex;
        align-items: center;
        margin: 0.3rem 0;
        padding: 0.2rem 0.5rem;
        border: 1px solid #d5d9de;
        border-radius: 999px;
        background: #e4e7ea;
        color: #59636d;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .pharma-btn-restore {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        min-height: 36px;
        padding: 0.45rem 0.65rem;
        border: 1px solid #aeb8c2;
        border-radius: 7px;
        background: #fff;
        color: #465563;
        font-size: 0.76rem;
        font-weight: 750;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .pharma-btn-restore:hover {
        border-color: #347b69;
        background: #e8f4ef;
        color: #236653;
    }

    @media (max-width: 575.98px) {
        .swal2-container.swal-pharmacy-delete-container {
            padding-top: clamp(60px, 12vh, 80px) !important;
        }
    }

    @media (max-width: 767.98px) {
        .modern-pharma-container .pharma-results-heading {
            min-height: 0;
            padding: 13px 14px;
        }

        .modern-pharma-container .card-datatable {
            padding: 10px 8px 8px;
        }
    }
</style>

<div class="modern-pharma-container">
    <div class="pharma-results-heading">
        <div class="pharma-results-icon" aria-hidden="true">
            <i class="ti ti-file-text"></i>
        </div>
        <div>
            <span class="pharma-results-kicker">Nouvelle vue pharmacie</span>
            <h3>Résultats de recherche</h3>
            <p>
                Du {{ date_fr($date_debut) }} au {{ date_fr($date_fin) }}
                · {{ count($donnees) }} bon{{ count($donnees) > 1 ? 's' : '' }}
            </p>
        </div>
    </div>
    <div class="pharma-table-scroll card">
        <div class="card-datatable">
            <table id="tableau" class="table pharma-results-table" style="width:100%;" aria-label="Résultats de recherche pharmacie">
                <colgroup>
                    <col style="width: 12%;">
                    <col style="width: 28%;">
                    <col style="width: 12.5%;">
                    <col style="width: 15%;">
                    <col style="width: 18%;">
                    <col style="width: 14%;">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Bon /<br>date</th>
                        <th scope="col">Médicaments servis</th>
                        <th scope="col">Montant</th>
                        <th scope="col">Prise en<br>charge</th>
                        <th scope="col">Bénéficiaire<br>/ société</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees as $value)
                        @php
                            $is_bon_supprime = ((int) ($value->is_deleted ?? 0)) === 1;
                            $table_details = $is_bon_supprime ? 'detailmedics_supprime' : 'detailmedics';
                            $medicaments = $all_model->get_table_where($table_details, 'numbon', $value->numbon);
                        @endphp
                        @php $numbon_affiche = preg_replace('/A$/i', '', (string) $value->numbon); @endphp
                        {{-- @php
                            $service_type_label = '';
                            $service_type_class = 'service-type-simple';

                            if(((int) ($value->complementaire_cmu ?? 0)) === 1) {
                                $service_type_label = 'CMU';
                                $service_type_class = 'service-type-cmu';
                            } elseif(((int) ($value->complementaire_confort ?? 0)) === 1 || ((int) ($value->associe_a_confort ?? 0)) === 1) {
                                $service_type_label = 'CONFORT';
                                $service_type_class = 'service-type-confort';
                            } elseif(((int) ($value->complementaire ?? 0)) === 1) {
                                $service_type_label = 'MUGEFCI';
                                $service_type_class = 'service-type-mugefci';
                            }
                        @endphp --}}
                        <tr class="{{$is_bon_supprime ? 'pharma-row-deleted' : ''}}">
                            <td data-order="{{ Carbon::parse($value->datebon)->timestamp }}">
                                <span class="pharma-table-bon-number">{{$numbon_affiche}}</span>
                                @if($is_bon_supprime)
                                    <span class="pharma-deleted-badge">Supprimé</span>
                                @endif
                                {{-- <span class="service-type-badge {{$service_type_class}}" title="Type de service du bon">{{$service_type_label}}</span> --}}
                                <span class="pharma-table-date">{{date_fr($value->datebon)}}</span>
                            </td>
                            <td class="pharma-table-products">
                                @forelse($medicaments as $medicament)
                                    <div class="pharma-table-product">
                                        <div>
                                            <span class="pharma-table-product-name">{{$all_model->get_field_by_id('pharmaprod', 'pr_nom', 'pr_code', $medicament->pr_code)}}</span>
                                            <span class="pharma-table-product-meta">
                                                Qté : <strong>{{$medicament->qteserv}}</strong>
                                                @if(!$is_bon_supprime && !empty($medicament->taux))
                                                    · Taux : <strong>{{number_format($medicament->taux, 0, ',', '.')}} %</strong>
                                                @endif
                                            </span>
                                        </div>
                                        <span class="pharma-table-product-amount">{{number_format($medicament->qteserv * $medicament->prixuni, 0, ',', '.')}}</span>
                                    </div>
                                @empty
                                    <span class="pharma-table-person-detail">Aucun médicament enregistré</span>
                                @endforelse
                            </td>
                            <td><span class="pharma-table-money">{{number_format($value->montant, 0, ',', '.')}} F.CFA</span></td>
                            <td><span class="pharma-table-coverage">{{number_format($value->partsog, 0, ',', '.')}} F.CFA</span></td>
                            <td class="pharma-table-person">
                                <span class="pharma-table-person-name">{{$value->nomassure}}</span>
                                <span class="pharma-table-person-detail">Matricule {{$value->matricule}}</span>
                                <span class="pharma-table-company">{{$value->nomcli}}</span>
                            </td>
                            <td>
                                @if($is_bon_supprime)
                                    <div class="pharma-bon-actions">
                                        <button title="Restaurer le bon {{$numbon_affiche}}"
                                                aria-label="Restaurer le bon {{$numbon_affiche}}"
                                                data-numbon="{{$value->numbon}}"
                                                onclick="restauration_bon_pharmacie(this.dataset.numbon);"
                                                type="button"
                                                class="pharma-btn-restore">
                                            <i class="ti ti-refresh" aria-hidden="true"></i>
                                            <span>Restaurer</span>
                                        </button>
                                    </div>
                                @elseif(session()->get('userdata')['user_profil'] == '12')
                                    @php
                                        $date_actuelle = Carbon::parse(date('Y-m-d'));
                                        $mois_actuel = $date_actuelle->format('m');
                                        $date_du_bon = Carbon::parse($value->datebon);
                                        $mois_du_bon = $date_du_bon->format('m');
                                    @endphp
                                    <div class="pharma-bon-actions">
                                        <button title="Modifier la prescription du bon {{$numbon_affiche}}"
                                                aria-label="Modifier la prescription du bon {{$numbon_affiche}}"
                                                data-numbon="{{$value->numbon}}"
                                                onclick="verification_bon_modification(this.dataset.numbon.replace(/A$/i, ''));"
                                                type="button"
                                                class="btn btn-edit-active">
                                            <i class="ti ti-edit" aria-hidden="true"></i>
                                        </button>
                                        @if($mois_du_bon == $mois_actuel)
                                            <button title="Voulez-vous vraiment supprimer le bon {{$numbon_affiche}} ?"
                                                    aria-label="Supprimer le bon {{$numbon_affiche}}"
                                                    onclick="supprime_bon_pharmacie('{{$value->numbon}}');"
                                                    type="button"
                                                    class="btn btn-delete-active">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                            <button title="Imprimer l'état du bon {{$numbon_affiche}}"
                                                    aria-label="Imprimer le bon {{$numbon_affiche}}"
                                                    onclick="imprimer_etat_bon('{{$value->numbon}}');"
                                                    type="button"
                                                    class="btn btn-print-active">
                                                <i class="ti ti-printer" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <button title="Impossible de supprimer le bon car il s'agit d'un bon d'un mois passé"
                                                    aria-label="Suppression impossible pour le bon {{$numbon_affiche}}"
                                                    type="button"
                                                    class="btn btn-delete-disabled"
                                                    disabled>
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @php
                            if(!$is_bon_supprime) {
                                $total_brut += $value->montant;
                                $total_part_sog += $value->partsog;
                            }
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="total-footer">
                            <div class="pharma-total-list">
                                <span class="total-badge-brut">
                                    <i class="ti ti-receipt"></i> Total brut : <strong>{{number_format($total_brut, 0, ',', '.')}}</strong> F.CFA
                                </span>
                                <span class="total-badge-sogemad">
                                    <i class="ti ti-coin"></i> Total part prise en charge : <strong>{{number_format($total_part_sog, 0, ',', '.')}}</strong> F.CFA
                                </span>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable({
            language: {
                processing: 'Traitement en cours...',
                search: 'Rechercher :',
                lengthMenu: 'Afficher _MENU_ éléments',
                info: 'Affichage de _START_ à _END_ sur _TOTAL_ éléments',
                infoEmpty: 'Affichage de 0 à 0 sur 0 élément',
                infoFiltered: '(filtré de _MAX_ éléments au total)',
                loadingRecords: 'Chargement en cours...',
                zeroRecords: 'Aucun élément à afficher',
                emptyTable: 'Aucune donnée disponible dans le tableau',
                paginate: {
                    first: 'Premier',
                    previous: 'Précédent',
                    next: 'Suivant',
                    last: 'Dernier'
                },
                aria: {
                    sortAscending: ': activer pour trier la colonne par ordre croissant',
                    sortDescending: ': activer pour trier la colonne par ordre décroissant'
                }
            },
            pageLength: 20,
            lengthMenu: [[10, 20, 50, 100], [10, 20, 50, 100]],
            order: [[0, 'desc']],
            columnDefs: [
                { targets: [1, 5], orderable: false }
            ],
            responsive: false,
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });
    });

    function imprimer_etat_bon(numbon) {
        const numbonNettoye = numbon.trim();
        const lastChar = numbonNettoye.slice(-1).toUpperCase();
        const hasLetterSuffix = /[A-Z]$/.test(numbonNettoye);
        const isSansP = hasLetterSuffix && lastChar !== 'P';

        const url = isSansP
            ? `/sogemadsante/etat_bon_numerique_sans_p/${numbonNettoye}`
            : `/sogemadsante/etat_bon_numerique/${numbonNettoye.replace(/[A-Za-z]$/, '')}`;
        const newWindow = window.open(url, '_blank');
        if (newWindow) {
            newWindow.focus();
        } else {
            alert('Veuillez autoriser les pop-ups pour imprimer le bon.');
        }
    }
</script>
