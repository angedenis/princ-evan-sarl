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
</style>

<div class="modern-pharma-container">
    <div class="pharma-results-heading">
        <div class="pharma-results-icon" aria-hidden="true">
            <i class="ti ti-file-text"></i>
        </div>
        <div>
            <span class="pharma-results-kicker">Pharmacie</span>
            <h3>Résultats de recherche</h3>
            <p>Bons servis, médicaments et montants associés</p>
        </div>
    </div>
    <div class="pharma-table-scroll card">
        <div class="card-datatable">
            <table id="tableau" class="table pharma-results-table" style="width:100%;" aria-label="Résultats de recherche pharmacie">
                <thead>
                    <tr>
                        <th scope="col">Bons servis <span class="pharma-sort-hint">— classés par date</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees as $value)
                        @php $medicaments = $all_model->get_table_where('detailmedics', 'numbon', $value->numbon); @endphp
                        @php
                            $service_type_label = 'BON SIMPLE';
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
                        @endphp
                        <tr>
                            <td data-order="{{ Carbon::parse($value->datebon)->timestamp }}">
                                <article class="pharma-bon-card">
                                    <header class="pharma-bon-card-header">
                                        <div class="pharma-bon-heading">
                                            <div class="pharma-bon-title">
                                                <span class="pharma-bon-number">{{$value->numbon}}</span>
                                                <span class="service-type-badge {{$service_type_class}}" title="Type de service du bon">
                                                    {{$service_type_label}}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="pharma-bon-tools">
                                            <span class="pharma-bon-date">
                                                <i class="ti ti-calendar"></i> {{date_fr($value->datebon)}}
                                            </span>
                                            @if(session()->get('userdata')['user_profil'] == '12')
                                                @php
                                                    $date_actuelle = Carbon::parse(date('Y-m-d'));
                                                    $mois_actuel = $date_actuelle->format('m');
                                                    $date_du_bon = Carbon::parse($value->datebon);
                                                    $mois_du_bon = $date_du_bon->format('m');
                                                @endphp
                                                <div class="pharma-bon-actions">
                                                    @if($mois_du_bon == $mois_actuel)
                                                        <button title="Voulez-vous vraiment supprimer le bon {{$value->numbon}} ?"
                                                                aria-label="Supprimer le bon {{$value->numbon}}"
                                                                onclick="supprime_bon_pharmacie('{{$value->numbon}}');"
                                                                type="button"
                                                                class="btn btn-delete-active">
                                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                                        </button>
                                                        <button title="Imprimer l'état du bon {{$value->numbon}}"
                                                                aria-label="Imprimer le bon {{$value->numbon}}"
                                                                onclick="imprimer_etat_bon('{{$value->numbon}}');"
                                                                type="button"
                                                                class="btn btn-print-active">
                                                            <i class="ti ti-printer" aria-hidden="true"></i>
                                                        </button>
                                                    @else
                                                        <button title="Impossible de supprimer le bon car il s'agit d'un bon d'un mois passé"
                                                                aria-label="Suppression impossible pour le bon {{$value->numbon}}"
                                                                type="button"
                                                                class="btn btn-delete-disabled"
                                                                disabled>
                                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </header>

                                    <div class="pharma-bon-content">
                                        <section class="pharma-products">
                                            <div class="pharma-products-heading">
                                                <i class="ti ti-package" aria-hidden="true"></i>
                                                <span>Détail des produits</span>
                                            </div>
                                            @forelse($medicaments as $medicament)
                                                <div class="pharma-product-item">
                                                    <div>
                                                        <div class="pharma-product-name">
                                                            {{$all_model->get_field_by_id('pharmaprod', 'pr_nom', 'pr_code', $medicament->pr_code)}}
                                                        </div>
                                                        <div class="pharma-product-meta">
                                                            <span><i class="ti ti-box" aria-hidden="true"></i> Quantité : <strong>{{$medicament->qteserv}}</strong></span>
                                                            @if(!empty($medicament->taux))
                                                                <span class="taux-inline">Taux : <strong>{{number_format($medicament->taux, 0, ',', '.')}} %</strong></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <span class="pharma-product-total">
                                                        {{number_format($medicament->qteserv * $medicament->prixuni, 0, ',', '.')}} F.CFA
                                                    </span>
                                                </div>
                                            @empty
                                                <div class="pharma-empty-products">Aucun médicament enregistré pour ce bon.</div>
                                            @endforelse
                                        </section>

                                        <aside class="pharma-financial-panel">
                                            <div class="pharma-financial-heading">
                                                <i class="ti ti-chart-donut" aria-hidden="true"></i>
                                                <span>Résumé financier</span>
                                            </div>
                                            <div class="pharma-financial-item">
                                                <span>Montant du bon</span>
                                                <strong>{{number_format($value->montant, 0, ',', '.')}} F.CFA</strong>
                                            </div>
                                            <div class="pharma-financial-item is-sogemad">
                                                <span>Part PRINC'EVAN</span>
                                                <strong>{{number_format($value->partsog, 0, ',', '.')}} F.CFA</strong>
                                            </div>
                                        </aside>
                                    </div>

                                    <footer class="pharma-bon-footer">
                                        <div class="pharma-bon-meta">
                                            <span class="pharma-meta-label"><i class="ti ti-user" aria-hidden="true"></i> Assuré</span>
                                            <div class="pharma-meta-value">
                                                {{$value->nomassure}}
                                                <span class="pharma-meta-detail">Matricule {{$value->matricule}}</span>
                                            </div>
                                        </div>
                                        <div class="pharma-bon-meta">
                                            <span class="pharma-meta-label"><i class="ti ti-building" aria-hidden="true"></i> Société</span>
                                            <div class="pharma-meta-value">{{$value->nomcli}}</div>
                                        </div>
                                    </footer>
                                </article>
                            </td>
                        </tr>
                        @php
                            $total_brut += $value->montant;
                            $total_part_sog += $value->partsog;
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="1" class="total-footer">
                            <div class="pharma-total-list">
                                <span class="total-badge-brut">
                                    <i class="ti ti-receipt"></i> Total brut : <strong>{{number_format($total_brut, 0, ',', '.')}}</strong> F.CFA
                                </span>
                                <span class="total-badge-sogemad">
                                    <i class="ti ti-coin"></i> Total part PRINC'EVAN : <strong>{{number_format($total_part_sog, 0, ',', '.')}}</strong> F.CFA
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
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
            },
            pageLength: 20,
            lengthMenu: [[10, 20, 50, 100], [10, 20, 50, 100]],
            order: [[0, 'desc']],
            responsive: true,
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
