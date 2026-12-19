<?php use App\Models\All_model; $all_model = new All_model(); ?>

<style>
    .modern-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
        border: none;
        transition: all 0.3s ease;
        animation: fadeIn 0.6s ease-out;
        margin-bottom: 1.5rem;
    }

    .modern-card:hover {
        box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
        transform: translateY(-3px);
    }

    .badge-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-size: 1.15rem;
        font-weight: 700;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.35);
        border: none;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    .section-divider {
        font-size: 1.2rem;
        font-weight: 700;
        color: #334155;
        margin: 2rem 0 1.5rem 0;
        padding: 1rem;
        background: linear-gradient(to right, #f8fafc, white);
        border-left: 4px solid #667eea;
        border-radius: 8px;
    }

    .form-section {
        background: #f8fafc;
        border-radius: 14px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .form-section:hover {
        border-color: #667eea;
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.1);
    }

    .modern-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .modern-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .modern-select.is-loading {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none' viewBox='0 0 24 24'%3E%3Cpath stroke='%231d78a9' stroke-width='3' stroke-linecap='round' d='M21 12a9 9 0 1 1-3.22-6.92'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        background-size: 18px 18px;
        padding-right: 2.5rem;
    }

    .select2-container.is-loading .select2-selection--single {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none' viewBox='0 0 24 24'%3E%3Cpath stroke='%231d78a9' stroke-width='3' stroke-linecap='round' d='M21 12a9 9 0 1 1-3.22-6.92'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        background-size: 18px 18px;
        padding-right: 2.5rem;
    }

    .select2-container.is-loading .select2-selection--single,
    .select2-container.select2-container--disabled .select2-selection--single {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .modern-select:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .inline-spinner {
        width: 18px;
        height: 18px;
        border: 3px solid rgba(29, 120, 169, 0.2);
        border-top-color: #1d78a9;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: inline-block;
        vertical-align: middle;
        margin-left: 0.5rem;
    }

    .modern-input {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .modern-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
        transform: translateY(-2px);
    }

    .modern-input:disabled {
        background: #f1f5f9;
        color: #dc2626;
    }

    .btn-modern-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
    }

    .btn-modern-primary .btn-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.4);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
    }

    .btn-modern-primary.is-loading {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .btn-modern-primary.is-loading .btn-spinner {
        display: inline-block;
    }

    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.45);
        transform: translateY(-3px);
        color: white;
    }

    .btn-modern-primary:active {
        transform: translateY(-1px);
    }

    .patient-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
        border: none;
        position: sticky;
        top: 20px;
    }

    .patient-avatar {
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        border: 3px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .patient-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
    }

    .info-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.6rem 1rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-block;
    }

    .info-value {
        color: #1e293b;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .help-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        margin-top: 1.5rem;
        float: right;
    }

    .help-card h4 {
        color: white;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .help-card p {
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 1.5rem;
    }

    .help-card .btn {
        background: white;
        color: #667eea;
        font-weight: 700;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .help-card .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .radio-modern {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        margin-right: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .radio-modern:hover {
        border-color: #667eea;
        background: #f8fafc;
    }

    .radio-modern input[type="radio"]:checked + label,
    .radio-modern:has(input[type="radio"]:checked) {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .table-modern thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        padding: 1rem;
        border: none;
    }

    .table-modern thead th:first-child {
        border-top-left-radius: 10px;
    }

    .table-modern thead th:last-child {
        border-top-right-radius: 10px;
    }

    .table-modern tbody td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        background: white;
    }

    .table-modern tbody tr:hover {
        background: #f8fafc;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 768px) {
        .modern-card {
            padding: 1.5rem;
        }

        .patient-card {
            position: relative;
            top: 0;
        }

        .btn-modern-primary {
            width: 100%;
            justify-content: center;
        }
    }

    .consultation-result {
        --consultation-ink: #203d50;
        --consultation-muted: #668093;
        --consultation-accent: #d71920;
        --consultation-accent-dark: #a90f16;
        --consultation-line: #e6e8ec;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: clip;
        padding-top: 20px;
        padding-bottom: 36px;
        color: var(--consultation-ink);
    }

    .consultation-result .row,
    .consultation-result [class*="col-"],
    .consultation-result .form-section {
        min-width: 0;
    }

    .consultation-result-topbar {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        padding: 6px 0 22px;
        border-bottom: 1px solid var(--consultation-line);
        background: transparent;
    }

    .consultation-result-kicker {
        margin-bottom: 8px;
        color: var(--consultation-accent);
        font-size: 0.72rem;
        font-weight: 750;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .consultation-result-title {
        margin: 0;
        color: #172f43;
        font-size: clamp(1.55rem, 2.5vw, 2rem);
        font-weight: 730;
        letter-spacing: -0.035em;
    }

    .consultation-result-description {
        max-width: 760px;
        margin: 9px 0 0;
        color: var(--consultation-muted);
        font-size: 0.88rem;
        line-height: 1.65;
    }

    .consultation-result-back {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border: 1px solid #cbdde8;
        border-radius: 7px;
        background: #fff;
        color: var(--consultation-accent-dark);
        font-size: 0.82rem;
        font-weight: 650;
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .consultation-result-back:hover {
        border-color: #9dbdd0;
        background: #f2f7fa;
        color: #174e72;
    }

    .consultation-result > .row { --bs-gutter-x: 1.5rem; --bs-gutter-y: 1.5rem; }

    .consultation-result .modern-card,
    .consultation-result .patient-card {
        border: 1px solid var(--consultation-line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(29, 57, 78, 0.035);
        animation: none;
    }

    .consultation-result .modern-card {
        margin-bottom: 18px;
        padding: clamp(20px, 2.6vw, 32px);
        border-top: 0;
        box-shadow: none;
        transition: border-color 0.18s ease;
    }

    .consultation-result .modern-card:hover,
    .consultation-result .patient-card:hover {
        transform: none;
        border-color: var(--consultation-line);
        box-shadow: none;
    }

    .consultation-result #tarif_applique_badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid #d6e5ed;
        border-radius: 6px;
        background: #f3f8fb;
        box-shadow: none;
        color: #285d7c;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.025em;
        animation: none;
    }

    .consultation-result .section-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 27px 0 14px;
        padding: 0 0 10px;
        border: 0;
        border-bottom: 1px solid #e8edf0;
        background: transparent;
        color: #253f52;
        font-size: 0.94rem;
        font-weight: 700;
    }

    .consultation-result .section-divider > i {
        display: grid;
        width: 32px;
        height: 32px;
        margin: 0 !important;
        place-items: center;
        border-radius: 7px;
        background: #eaf3f8;
        color: var(--consultation-accent);
        font-size: 1rem;
    }

    .consultation-result .form-section {
        margin-bottom: 18px;
        padding: 18px;
        border: 0;
        border-left: 2px solid #d4e4ee;
        border-radius: 0 6px 6px 0;
        background: #f7fafc;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .consultation-result .form-section:hover {
        border-left-color: #4a8bad;
        background: #f4f8fa;
    }

    .consultation-result .form-label {
        margin-bottom: 8px;
        color: #3d5669 !important;
        font-size: 0.82rem;
        font-weight: 680 !important;
    }

    .consultation-result .modern-select,
    .consultation-result .modern-input,
    .consultation-result .select2-container--default .select2-selection--single,
    .consultation-result .select2-container--default .select2-selection--multiple {
        min-height: 52px;
        border: 1px solid #cbdce5;
        border-radius: 11px;
        background-color: #fff;
        box-shadow: 0 3px 10px rgba(26, 79, 106, 0.045);
        color: #243f54;
        font-size: 0.9rem;
    }

    .consultation-result #section_prestations .form-section {
        position: relative;
        overflow: visible;
    }

    .consultation-result .select2-container {
        display: block;
        width: 100% !important;
        max-width: 100%;
        min-width: 0;
    }

    .consultation-result .select2-dropdown {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        overflow: hidden;
        border: 1px solid #d2e1e9;
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(26, 65, 87, 0.14);
    }

    .consultation-result .select2-search--dropdown {
        padding: 10px;
        background: #f7fafc;
    }

    .consultation-result .select2-search--dropdown .select2-search__field {
        min-height: 40px;
        padding: 8px 11px;
        border: 1px solid #d4e1e8;
        border-radius: 8px;
        outline: 0;
        color: #243f54;
        font-size: 0.85rem;
    }

    .consultation-result .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--consultation-accent);
        box-shadow: 0 0 0 3px rgba(29, 120, 169, 0.12);
    }

    .consultation-result .select2-results__options {
        padding: 5px;
    }

    .consultation-result .select2-results__option {
        margin: 2px 0;
        padding: 10px 12px;
        border-radius: 7px;
        color: #365367;
        font-size: 0.86rem;
        line-height: 1.45;
        white-space: normal;
        overflow-wrap: anywhere;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .consultation-result .select2-container--default .select2-results__option[role="option"][aria-selected="true"] {
        background-color: #eaf4f9 !important;
        color: #1c5f82 !important;
        font-weight: 650;
    }

    .consultation-result .select2-container--default .select2-results__option--highlighted:not([aria-selected="true"]),
    .consultation-result .select2-container--default .select2-results__option--highlighted[role="option"][aria-selected="true"] {
        background-color: #1d78a9 !important;
        color: #fff !important;
    }

    .consultation-result .prestation-loading[hidden] {
        display: none !important;
    }

    .consultation-result .prestation-loading:not([hidden]) {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-top: 12px;
        padding: 12px 14px;
        border: 1px solid #c9e2ef;
        border-radius: 8px;
        background: #eaf5fb;
        color: #215e7d;
        font-size: 0.82rem;
        font-weight: 650;
    }

    .consultation-result .prestation-loading-spinner {
        width: 20px;
        height: 20px;
        flex: 0 0 20px;
        border: 2px solid #b8d9e8;
        border-top-color: var(--consultation-accent);
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }

    .consultation-result .select2-container--default .select2-selection--single .select2-selection__rendered {
        margin-left: 0;
        padding-left: 32px;
        padding-right: 10px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23708a9c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cpath d='m20 20-4-4'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left center;
        background-size: 18px;
        line-height: 50px;
        color: #243f54;
    }

    .consultation-result .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 0;
        right: 12px;
        width: 18px;
        height: 100%;
    }

    .consultation-result .select2-container--default .select2-selection--single .select2-selection__arrow b {
        top: calc(50% - 5px);
        left: 3px;
        width: 8px;
        height: 8px;
        margin: 0;
        border: 0;
        border-right: 2px solid #668093;
        border-bottom: 2px solid #668093;
        transform: rotate(45deg);
        transition: transform 0.15s ease, border-color 0.15s ease;
    }

    .consultation-result .select2-container--open .select2-selection--single .select2-selection__arrow b {
        top: calc(50% - 2px);
        border-color: var(--consultation-accent);
        transform: rotate(225deg);
    }

    .consultation-result .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #8193a0;
    }

    .consultation-result .modern-select:focus,
    .consultation-result .modern-input:focus,
    .consultation-result .select2-container--focus .select2-selection--single,
    .consultation-result .select2-container--open .select2-selection--single,
    .consultation-result .select2-container--focus .select2-selection--multiple {
        border-color: var(--consultation-accent);
        box-shadow: 0 0 0 3px rgba(29, 120, 169, 0.13);
        outline: 0;
        transform: none;
    }

    .consultation-result .modern-input:disabled {
        background: #f0f4f6;
        color: #657987;
        opacity: 1;
    }

    .consultation-result .btn-modern-primary {
        min-height: 45px;
        padding: 0.7rem 1.2rem;
        border: 1px solid var(--consultation-accent-dark);
        border-radius: 7px;
        background: var(--consultation-accent-dark);
        box-shadow: none;
        color: #fff;
        font-size: 0.86rem;
        font-weight: 650;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .consultation-result .btn-modern-primary:hover {
        transform: none;
        border-color: #174c6e;
        background: #174c6e;
        box-shadow: none;
        color: #fff;
    }

    .consultation-result #section_save,
    .consultation-result #section_print {
        display: inline-flex;
        width: auto;
        min-height: 0;
        margin: 0 10px 8px 0;
        padding: 0;
        align-items: center;
        justify-content: flex-start;
        vertical-align: top;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .consultation-result .consultation-actions {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .consultation-result #cancel_consultation {
        display: inline-flex;
        min-height: 45px;
        padding: 0.7rem 1.2rem;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #cbd9e1;
        border-radius: 7px;
        background: #fff;
        color: #3e586b;
        font-size: 0.86rem;
        font-weight: 650;
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .consultation-result #cancel_consultation:hover {
        border-color: #a9bfcc;
        background: #f4f8fa;
        color: #243f54;
    }

    .consultation-result #print_bon {
        border-color: #cbd9e1;
        background: #fff;
        color: #3e586b;
    }

    .consultation-result #print_bon:hover {
        border-color: #a9bfcc;
        background: #f4f8fa;
        color: #243f54;
    }

    .consultation-result .patient-card {
        position: sticky;
        top: 18px;
        overflow: hidden;
        padding: 0;
        background: #fff;
        box-shadow: none;
    }

    .consultation-result .patient-card-heading {
        padding: 21px 22px;
        background: linear-gradient(135deg, #f3f8fb 0%, #edf4f8 100%);
        border-bottom: 1px solid #e1eaf0;
    }

    .consultation-result .patient-card-eyebrow {
        display: block;
        margin-bottom: 15px;
        color: #58768b;
        font-size: 0.69rem;
        font-weight: 750;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .consultation-result .patient-identity {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 15px;
    }

    .consultation-result .patient-avatar,
    .consultation-result .patient-photo-fallback {
        flex: 0 0 76px;
        width: 76px;
        height: 76px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #dceaf2;
        box-shadow: 0 2px 8px rgba(37, 76, 99, 0.1);
        object-fit: cover;
    }

    .consultation-result .patient-photo-fallback {
        display: none;
        place-items: center;
        color: #3e7899;
        font-size: 1.8rem;
    }

    .consultation-result .patient-identity-copy {
        min-width: 0;
    }

    .consultation-result .patient-name {
        margin: 0 0 9px;
        color: #20394c;
        font-size: 1.08rem;
        font-weight: 740;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .consultation-result .patient-matricule {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
        padding: 5px 9px;
        border: 1px solid #d7e5ed;
        border-radius: 6px;
        background: #fff;
        color: #496d83;
        font-size: 0.74rem;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .consultation-result .patient-card-body {
        padding: 19px 22px 22px;
    }

    .consultation-result .patient-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .consultation-result .patient-summary-item {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
        padding: 12px;
        border: 1px solid #e5edf1;
        border-radius: 8px;
        background: #fbfcfd;
    }

    .consultation-result .patient-summary-icon {
        display: grid;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: 7px;
        background: #eaf3f8;
        color: var(--consultation-accent);
        font-size: 1rem;
    }

    .consultation-result .patient-summary-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
    }

    .consultation-result .patient-summary-label {
        color: #718496;
        font-size: 0.69rem;
        line-height: 1.3;
    }

    .consultation-result .patient-summary-value {
        color: #2b4659;
        font-size: 0.82rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .consultation-result .patient-details {
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid #e5edf1;
    }

    .consultation-result .patient-details-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 8px;
        color: #405d72;
        font-size: 0.76rem;
        font-weight: 750;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .consultation-result .patient-details-title i {
        color: var(--consultation-accent);
        font-size: 1rem;
    }

    .consultation-result .patient-detail-row {
        display: grid;
        grid-template-columns: minmax(105px, 0.85fr) minmax(0, 1.15fr);
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #edf1f3;
    }

    .consultation-result .patient-detail-label {
        color: #718496;
        font-size: 0.77rem;
    }

    .consultation-result .patient-detail-value {
        color: #2c4659;
        font-size: 0.81rem;
        font-weight: 620;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .consultation-result .help-card {
        float: none;
        width: 100% !important;
        margin: 14px 0 0 !important;
        padding: 16px !important;
        border: 1px solid #dce5eb;
        border-radius: 9px !important;
        background: #fff !important;
        box-shadow: none !important;
        color: #30475b !important;
    }

    .consultation-result .help-card h4 {
        color: #30475b;
        font-size: 0.98rem;
    }

    .consultation-result .help-card p { color: #718296; font-size: 0.82rem; }
    .consultation-result .help-card img { display: none; }
    .consultation-result .help-card .row { margin-bottom: 10px !important; }

    .consultation-result .help-card .btn {
        border: 1px solid #d6e1e7;
        background: #fff;
        color: var(--consultation-accent-dark);
        box-shadow: none;
    }

    .consultation-result .help-card .btn:hover {
        transform: translateY(-1px);
        border-color: #a9bfcc;
        box-shadow: none;
    }

    .consultation-result .pricing-summary {
        padding: 18px;
        border: 1px solid #cfe1eb;
        border-radius: 10px;
        background: #eff7fb;
    }

    .consultation-result .pricing-summary-title {
        margin: 0 0 14px;
        color: #205b7a;
        font-size: 0.94rem;
        font-weight: 700;
    }

    .consultation-result .pricing-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .consultation-result .pricing-summary-label {
        display: block;
        margin-bottom: 5px;
        color: #58798c;
        font-size: 0.82rem;
    }

    .consultation-result .pricing-summary-value {
        display: block;
        color: #155d87;
        font-size: clamp(1.05rem, 2vw, 1.28rem);
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .consultation-result .pricing-summary-note {
        margin: 14px 0 0;
        color: #668093;
        font-size: 0.78rem;
        line-height: 1.5;
    }

    @media (max-width: 991px) {
        .consultation-result .patient-card { position: static; }
    }

    @media (max-width: 768px) {
        .consultation-result-topbar { grid-template-columns: 1fr; align-items: flex-start; }
        .consultation-result-back { justify-self: start; }
        .consultation-result .modern-card { padding: 17px; }
        .consultation-result .patient-card-heading,
        .consultation-result .patient-card-body { padding: 17px; }
        .consultation-result .form-section { padding: 14px; }
        .consultation-result .pricing-summary-grid { grid-template-columns: 1fr; gap: 12px; }
        .consultation-result #section_save .btn-modern-primary,
        .consultation-result #section_print .btn-modern-primary { width: 100%; }
        .consultation-result .consultation-actions { flex-direction: column-reverse; }
        .consultation-result .consultation-actions > button { width: 100%; }
    }

    @media (max-width: 575px) {
        .consultation-result .modern-card { padding: 16px; }
        .consultation-result .patient-summary-grid { grid-template-columns: 1fr; }
        .consultation-result .patient-detail-row { grid-template-columns: 1fr; gap: 4px; }
        .consultation-result .patient-detail-value { text-align: left; }
        .consultation-result #section_save,
        .consultation-result #section_print {
            display: flex;
            width: 100%;
            margin-right: 0;
        }
    }

    .consultation-result {
        --consultation-ink: #242a33;
        --consultation-muted: #747d89;
        --consultation-accent: #d71920;
        --consultation-accent-dark: #a90f16;
        --consultation-line: #e6e8ec;
    }

    .consultation-result-topbar {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 24px;
        margin-bottom: 20px;
        padding: 25px 28px;
        border: 0;
        border-radius: 18px;
        background: linear-gradient(115deg, #252932 0%, #3b292d 62%, #751d23 100%);
        box-shadow: 0 14px 32px rgba(106, 20, 26, 0.16);
    }

    .consultation-result-topbar::after {
        position: absolute;
        z-index: -1;
        top: -105px;
        right: 20%;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 50%;
        box-shadow: 0 0 0 22px rgba(255, 255, 255, 0.035), 0 0 0 48px rgba(255, 255, 255, 0.025);
        content: "";
        pointer-events: none;
    }

    .consultation-result-topbar > * {
        position: relative;
        z-index: 1;
    }

    .consultation-result-kicker {
        color: #ffd5d7;
        letter-spacing: 0.12em;
    }

    .consultation-result-title {
        color: #ffffff;
        font-size: clamp(1.45rem, 2.5vw, 1.9rem);
    }

    .consultation-result-description {
        color: rgba(255, 255, 255, 0.76);
    }

    .consultation-result-back {
        min-height: 44px;
        padding: 0 16px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        backdrop-filter: blur(8px);
    }

    .consultation-result-back:hover,
    .consultation-result-back:focus-visible {
        border-color: rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        outline: none;
    }

    .consultation-result .consultation-workspace {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
        gap: 18px;
        margin: 0;
        --bs-gutter-x: 0;
        --bs-gutter-y: 0;
    }

    .consultation-result .consultation-workspace > .col-xl-8,
    .consultation-result .consultation-workspace > .col-xl-4 {
        width: 100%;
        max-width: none;
        padding: 0;
    }

    .consultation-result .consultation-workspace > .col-xl-8,
    .consultation-result .consultation-workspace > .col-xl-4 { order: 0; }

    .consultation-result .patient-card {
        position: static;
        display: grid;
        grid-template-columns: minmax(260px, 0.72fr) minmax(0, 1.28fr);
        overflow: hidden;
        border: 1px solid var(--consultation-line);
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(32, 38, 48, 0.045);
    }

    .consultation-result > .patient-card {
        margin-bottom: 18px;
    }

    .consultation-result .patient-card-heading {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 24px 26px;
        border-right: 1px solid #f0d7d8;
        border-bottom: 0;
        background: linear-gradient(145deg, #fff7f7, #ffeded);
    }

    .consultation-result .patient-card-eyebrow {
        margin-bottom: 13px;
        color: #a90f16;
    }

    .consultation-result .patient-avatar,
    .consultation-result .patient-photo-fallback {
        flex-basis: 68px;
        width: 68px;
        height: 68px;
        border-color: #ffffff;
        background: #ffe2e3;
        box-shadow: 0 4px 12px rgba(169, 15, 22, 0.12);
    }

    .consultation-result .patient-photo-fallback {
        color: var(--consultation-accent);
    }

    .consultation-result .patient-name {
        color: #292d35;
    }

    .consultation-result .patient-matricule {
        border-color: #f0c5c7;
        background: #ffffff;
        color: #a90f16;
    }

    .consultation-result .patient-card-body {
        display: grid;
        grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
        align-items: center;
        gap: 22px;
        padding: 22px 24px;
    }

    .consultation-result .patient-summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .consultation-result .patient-summary-item {
        border-color: #eceef1;
        border-radius: 11px;
        background: #fbfbfc;
    }

    .consultation-result .patient-summary-icon {
        border-radius: 9px;
        background: #fff0f0;
        color: var(--consultation-accent);
    }

    .consultation-result .patient-summary-value,
    .consultation-result .patient-detail-value {
        color: #303844;
    }

    .consultation-result .patient-details {
        margin: 0;
        padding: 0 0 0 20px;
        border-top: 0;
        border-left: 1px solid #eceef1;
    }

    .consultation-result .patient-details-title,
    .consultation-result .patient-details-title i {
        color: var(--consultation-accent-dark);
    }

    .consultation-result .patient-detail-row {
        grid-template-columns: minmax(100px, 0.9fr) minmax(0, 1.1fr);
        border-color: #f0f1f3;
    }

    .consultation-result .modern-card {
        padding: clamp(20px, 2.8vw, 34px);
        border: 1px solid var(--consultation-line);
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(32, 38, 48, 0.045);
    }

    .consultation-result .consultation-tariff {
        display: flex;
        justify-content: flex-start;
        margin-bottom: 24px;
    }

    .consultation-result #tarif_applique_badge {
        padding: 8px 12px;
        border-color: #f0c5c7;
        border-radius: 999px;
        background: #fff3f3;
        color: #a90f16;
        font-size: 0.72rem;
    }

    .consultation-result .section-divider {
        gap: 11px;
        margin: 25px 0 13px;
        padding: 12px 14px;
        border: 1px solid #f1d8d9;
        border-radius: 12px;
        background: #fff8f8;
        color: #303844;
        font-size: 0.88rem;
    }

    .consultation-result .section-divider > i {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ffe8e9;
        color: var(--consultation-accent);
    }

    .consultation-result .form-section {
        padding: 19px;
        border: 1px solid #eceef1;
        border-left: 3px solid #d71920;
        border-radius: 12px;
        background: #ffffff;
    }

    .consultation-result .form-section:hover {
        border-color: #f0c5c7;
        border-left-color: var(--consultation-accent);
        background: #fffdfd;
    }

    .consultation-result .form-label { color: #303844 !important; }

    .consultation-result .modern-select,
    .consultation-result .modern-input,
    .consultation-result .select2-container--default .select2-selection--single,
    .consultation-result .select2-container--default .select2-selection--multiple {
        border-color: #dfe3e9;
        border-radius: 11px;
        box-shadow: none;
    }

    .consultation-result .modern-select:focus,
    .consultation-result .modern-input:focus,
    .consultation-result .select2-container--focus .select2-selection--single,
    .consultation-result .select2-container--open .select2-selection--single,
    .consultation-result .select2-container--focus .select2-selection--multiple {
        border-color: #df777b;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .consultation-result .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--consultation-accent);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .consultation-result .select2-container--default .select2-results__option[role="option"][aria-selected="true"] {
        background-color: #fff0f0 !important;
        color: #a90f16 !important;
    }

    .consultation-result .select2-container--default .select2-results__option--highlighted:not([aria-selected="true"]),
    .consultation-result .select2-container--default .select2-results__option--highlighted[role="option"][aria-selected="true"] {
        background-color: var(--consultation-accent) !important;
        color: #ffffff !important;
    }

    .consultation-result #section_prestations .select2-container--default .select2-selection--single {
        height: 62px;
        border: 1px solid #edc8ca;
        border-left: 4px solid var(--consultation-accent);
        border-radius: 14px;
        background: linear-gradient(110deg, #fff8f8, #ffffff 60%);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .consultation-result #section_prestations .select2-container--default .select2-selection--single .select2-selection__rendered {
        display: flex;
        align-items: center;
        height: 60px;
        padding: 0 42px 0 13px;
        background: none;
        line-height: normal;
    }

    .consultation-result #section_prestations .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 60px;
    }

    .consultation-prestation-selection,
    .consultation-prestation-option {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
    }

    .consultation-prestation-selection { width: 100%; }

    .consultation-prestation-selection-icon,
    .consultation-prestation-option-icon {
        display: grid;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 1px solid #f4d6d7;
        border-radius: 10px;
        background: #fff0f0;
        color: #b8171e;
        font-size: 1rem;
    }

    .consultation-prestation-selection-text {
        overflow: hidden;
        color: #303844;
        font-size: 0.9rem;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .consultation-prestation-selection-text.is-placeholder {
        color: #7b8490;
        font-weight: 500;
    }

    .consultation-result #section_prestations .select2-dropdown {
        overflow: hidden;
        border: 1px solid #edc8ca;
        border-top: 3px solid var(--consultation-accent);
        border-radius: 13px;
        box-shadow: 0 16px 32px rgba(48, 30, 32, 0.16);
    }

    .consultation-result #section_prestations .select2-search--dropdown {
        padding: 11px;
        border-bottom: 1px solid #f3e5e5;
        background: #fffafa;
    }

    .consultation-result #section_prestations .select2-results__option {
        padding: 9px 12px;
    }

    .consultation-prestation-option-name {
        overflow: hidden;
        flex: 1 1 auto;
        color: inherit;
        font-size: 0.86rem;
        font-weight: 650;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .consultation-prestation-option-code {
        flex: 0 0 auto;
        padding: 4px 7px;
        border: 1px solid #f0d7d8;
        border-radius: 7px;
        background: #fff8f8;
        color: #a90f16;
        font-size: 0.68rem;
        font-weight: 700;
    }

    .consultation-result #section_prestations .select2-results__option--highlighted .consultation-prestation-option-icon,
    .consultation-result #section_prestations .select2-results__option--highlighted .consultation-prestation-option-code {
        border-color: rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
    }

    .consultation-result .prestation-loading:not([hidden]) {
        border-color: #f0c5c7;
        background: #fff5f5;
        color: #8d292e;
    }

    .consultation-result .prestation-loading-spinner {
        border-color: #f0c5c7;
        border-top-color: var(--consultation-accent);
    }

    .consultation-result .pricing-summary {
        padding: 20px;
        border-color: #f0d4d5;
        border-radius: 14px;
        background: linear-gradient(140deg, #fff8f8, #ffffff);
    }

    .consultation-result .pricing-summary-grid > div {
        padding: 13px;
        border: 1px solid #f0e2e3;
        border-radius: 11px;
        background: #ffffff;
    }

    .consultation-result .pricing-summary-title,
    .consultation-result .pricing-summary-value {
        color: #a90f16;
    }

    .consultation-result .pricing-summary-label { color: #6f7885; }

    .consultation-result .btn-modern-primary {
        min-height: 46px;
        border-color: var(--consultation-accent);
        border-radius: 10px;
        background: linear-gradient(135deg, #d71920, #a90f16);
        box-shadow: 0 6px 16px rgba(169, 15, 22, 0.15);
    }

    .consultation-result .btn-modern-primary:hover {
        border-color: #8f0d13;
        background: linear-gradient(135deg, #bd111a, #8f0d13);
        box-shadow: 0 8px 18px rgba(169, 15, 22, 0.2);
    }

    .consultation-result #cancel_consultation,
    .consultation-result #print_bon {
        min-height: 46px;
        border-radius: 10px;
    }

    .consultation-result #cancel_consultation:hover,
    .consultation-result #print_bon:hover {
        border-color: #eaa1a4;
        background: #fff4f4;
        color: #a90f16;
    }

    .consultation-result .consultation-sidebar {
        display: grid;
        gap: 16px;
    }

    .consultation-result .consultation-guide {
        padding: 21px 23px;
        border: 1px solid #f0d4d5;
        border-radius: 18px;
        background: linear-gradient(145deg, #fffafa, #ffffff 68%);
        box-shadow: 0 8px 24px rgba(32, 38, 48, 0.045);
    }

    .consultation-result .consultation-guide-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .consultation-result .consultation-guide-icon {
        display: grid;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        background: #ffe8e9;
        color: var(--consultation-accent);
        font-size: 1.2rem;
    }

    .consultation-result .consultation-guide-eyebrow {
        display: block;
        margin-bottom: 3px;
        color: #a90f16;
        font-size: 0.67rem;
        font-weight: 750;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .consultation-result .consultation-guide-title {
        margin: 0;
        color: #292d35;
        font-size: 1rem;
        font-weight: 740;
    }

    .consultation-result .consultation-guide-steps {
        display: grid;
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .consultation-result .consultation-guide-step {
        position: relative;
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        gap: 12px;
        padding-bottom: 17px;
    }

    .consultation-result .consultation-guide-step:last-child {
        padding-bottom: 0;
    }

    .consultation-result .consultation-guide-step:not(:last-child)::after {
        position: absolute;
        top: 31px;
        bottom: 3px;
        left: 14px;
        width: 1px;
        background: #f0d4d5;
        content: "";
    }

    .consultation-result .consultation-guide-number {
        position: relative;
        z-index: 1;
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border: 1px solid #f0c5c7;
        border-radius: 50%;
        background: #fff;
        color: #a90f16;
        font-size: 0.72rem;
        font-weight: 750;
    }

    .consultation-result .consultation-guide-step strong {
        display: block;
        margin: 1px 0 3px;
        color: #303844;
        font-size: 0.82rem;
    }

    .consultation-result .consultation-guide-step p {
        margin: 0;
        color: #747d89;
        font-size: 0.76rem;
        line-height: 1.5;
    }

    .consultation-result .consultation-guide-note {
        margin: 17px 0 0;
        padding: 11px 12px;
        border-radius: 10px;
        background: #fff0f0;
        color: #842d32;
        font-size: 0.75rem;
        line-height: 1.5;
    }

    .consultation-result .consultation-guide-note i {
        margin-right: 5px;
        color: var(--consultation-accent);
    }

    .consultation-result.consultation-modal-active > .consultation-result-topbar,
    .consultation-result.consultation-modal-active > .patient-card,
    .consultation-result.consultation-modal-active > .consultation-workspace {
        display: none !important;
    }

    .consultation-flow-modal .modal-dialog {
        width: calc(100% - 1.5rem);
        max-width: 580px;
    }

    .consultation-flow-modal .modal-content {
        overflow: hidden;
        border: 1px solid #f0d4d5;
        border-radius: 18px;
        box-shadow: 0 22px 60px rgba(48, 30, 32, 0.22);
    }

    .consultation-flow-modal .modal-header {
        padding: 18px 22px;
        border-bottom: 1px solid #f3e5e5;
        background: linear-gradient(120deg, #fff8f8, #ffffff);
    }

    .consultation-flow-modal .modal-title {
        margin: 0;
        color: #303844;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .consultation-flow-step {
        display: block;
        margin-bottom: 5px;
        color: #a90f16;
        font-size: 0.67rem;
        font-weight: 750;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .consultation-flow-modal .modal-body {
        padding: 20px 22px;
    }

    .consultation-flow-modal .modal-footer {
        gap: 10px;
        padding: 14px 22px;
        border-top: 1px solid #f3e5e5;
    }

    #consultationPrestationModal #section_prestations {
        margin: 0;
    }

    #consultationPrestationModal #section_prestations .section-divider {
        margin: 0 0 12px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #535c68;
        font-size: 0.9rem;
    }

    #consultationPrestationModal #section_prestations .form-section {
        margin: 0;
        padding: 14px;
    }

    .consultation-modal-patient,
    .consultation-modal-prestation {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        padding: 13px 15px;
        border: 1px solid #f0d4d5;
        border-radius: 12px;
        background: #fffafa;
    }

    .consultation-modal-patient-icon,
    .consultation-modal-prestation-icon {
        display: grid;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 11px;
        background: #ffe8e9;
        color: #a90f16;
        font-size: 1.1rem;
    }

    .consultation-modal-patient span,
    .consultation-modal-prestation span {
        display: block;
        margin-bottom: 3px;
        color: #747d89;
        font-size: 0.72rem;
    }

    .consultation-modal-patient strong,
    .consultation-modal-prestation strong {
        display: block;
        color: #303844;
        font-size: 0.91rem;
        font-weight: 750;
    }

    #consultationSummaryModal #section_montants {
        margin: 0;
    }

    #consultationSummaryModal #section_montants .section-divider {
        margin: 0 0 12px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #535c68;
        font-size: 0.9rem;
    }

    #consultationSummaryModal #section_save {
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
        transition: none;
    }

    #consultationSummaryModal #section_save:hover {
        transform: none;
        box-shadow: none;
    }

    #consultationSummaryModal #section_print {
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    #consultationSummaryModal .consultation-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
    }

    #consultationSummaryModal #cancel_consultation {
        min-height: 46px;
        padding: 10px 16px;
        border: 1px solid #e3e6eb;
        border-radius: 10px;
        background: #ffffff;
        color: #4b5563;
        font-weight: 700;
    }

    #consultationSummaryModal #cancel_consultation:hover {
        border-color: #eaa1a4;
        background: #fff4f4;
        color: #a90f16;
    }

    #consultationChangePrestation {
        min-height: 44px;
        padding: 9px 14px;
        border: 1px solid #edc8ca;
        border-radius: 10px;
        background: #ffffff;
        color: #a90f16;
        font-weight: 700;
    }

    #consultationChangePrestation:hover {
        background: #fff4f4;
    }

    @media (max-width: 900px) {
        .consultation-result .consultation-workspace {
            grid-template-columns: minmax(0, 1fr);
        }

        .consultation-result .patient-card {
            grid-template-columns: minmax(220px, 0.7fr) minmax(0, 1.3fr);
        }

        .consultation-result .patient-card-body {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .consultation-result .patient-details {
            padding: 15px 0 0;
            border-top: 1px solid #eceef1;
            border-left: 0;
        }
    }

    @media (max-width: 768px) {
        .consultation-result-topbar {
            grid-template-columns: 1fr;
            padding: 22px;
        }

        .consultation-result .patient-card {
            grid-template-columns: 1fr;
        }

        .consultation-result .patient-card-heading {
            border-right: 0;
            border-bottom: 1px solid #f0d7d8;
        }

        .consultation-result .patient-card-body {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .consultation-result .patient-card-heading,
        .consultation-result .patient-card-body { padding: 17px; }

        .consultation-result .patient-summary-grid { grid-template-columns: 1fr; }
        .consultation-result .patient-detail-row { grid-template-columns: 1fr; gap: 4px; }
        .consultation-result .patient-detail-value { text-align: left; }
    }

    .consultation-result {
        --consultation-ink: #1b3555;
        --consultation-muted: #61758f;
        --consultation-accent: #2563eb;
        --consultation-accent-dark: #1d4ed8;
        --consultation-accent-soft: #eff6ff;
        --consultation-line: #dce7f7;
    }

    .consultation-result-topbar {
        grid-template-columns: minmax(0, 1fr) auto;
        margin-bottom: 16px;
        padding: 25px 30px;
        border: 0;
        border-radius: 10px 24px 10px 24px;
        background: linear-gradient(112deg, #173b70 0%, #1e50a5 58%, #2563eb 100%);
        box-shadow: 0 12px 28px rgba(37, 99, 235, 0.16);
    }

    .consultation-result-topbar::after {
        top: -150px;
        right: 12%;
        border-color: rgba(255, 255, 255, 0.18);
        box-shadow: 0 0 0 25px rgba(255, 255, 255, 0.04), 0 0 0 55px rgba(255, 255, 255, 0.025);
    }

    .consultation-result-kicker { color: #bfdbfe; }
    .consultation-result-title { color: #fff; }
    .consultation-result-description { color: rgba(255, 255, 255, 0.82); }

    .consultation-result-back {
        border-color: rgba(255, 255, 255, 0.4);
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    .consultation-result-back:hover,
    .consultation-result-back:focus-visible {
        border-color: #fff;
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .consultation-progress {
        margin-bottom: 18px;
        padding: 14px 18px;
        border: 1px solid #dce7f7;
        border-radius: 11px;
        background: #f7faff;
    }

    .consultation-progress-list {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .consultation-progress-step {
        display: flex;
        min-width: 0;
        flex: 1 1 0;
        align-items: center;
        gap: 9px;
        color: #78889e;
    }

    .consultation-progress-number {
        display: grid;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        place-items: center;
        border: 1px solid #cbd9ed;
        border-radius: 8px;
        background: #fff;
        color: #72839a;
        font-size: 0.68rem;
        font-weight: 800;
    }

    .consultation-progress-step.is-complete,
    .consultation-progress-step.is-current { color: #214b8e; }

    .consultation-progress-step.is-complete .consultation-progress-number,
    .consultation-progress-step.is-current .consultation-progress-number {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .consultation-progress-step.is-current strong { color: #1d4ed8; }

    .consultation-progress-step strong,
    .consultation-progress-step small { display: block; }

    .consultation-progress-step strong {
        font-size: 0.73rem;
        font-weight: 750;
    }

    .consultation-progress-step small {
        margin-top: 2px;
        color: #8290a4;
        font-size: 0.64rem;
    }

    .consultation-progress-connector {
        height: 1px;
        flex: 0.45 1 24px;
        background: #d2deef;
    }

    .consultation-result .patient-card {
        grid-template-columns: minmax(260px, 0.8fr) minmax(0, 1.2fr);
        border-color: #dce7f7;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(30, 58, 95, 0.045);
    }

    .consultation-result .patient-card-heading {
        border-right-color: #dce7f7;
        background: linear-gradient(155deg, #edf4ff 0%, #f8fbff 100%);
    }

    .consultation-result .patient-card-eyebrow,
    .consultation-result .patient-details-title,
    .consultation-result .patient-details-title i {
        color: #2456a6;
    }

    .consultation-result .patient-avatar,
    .consultation-result .patient-photo-fallback {
        background: #dbeafe;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
    }

    .consultation-result .patient-photo-fallback { color: #2563eb; }

    .consultation-result .patient-matricule {
        border-color: #cbdcf5;
        background: #fff;
        color: #2456a6;
    }

    .consultation-result .patient-summary-icon {
        background: #eff6ff;
        color: #2563eb;
    }

    .consultation-result .patient-detail-row { border-color: #e7eef8; }

    .consultation-result .consultation-workspace {
        grid-template-columns: minmax(0, 1.8fr) minmax(270px, 0.8fr);
        gap: 16px;
    }

    .consultation-result .modern-card {
        border-color: #dce7f7;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(30, 58, 95, 0.04);
    }

    .consultation-result #tarif_applique_badge {
        border-color: #cfe0fb;
        background: #eff6ff;
        color: #2456a6;
    }

    .consultation-result .section-divider {
        border-color: #e0e9f6;
        background: #f7faff;
    }

    .consultation-result .section-divider > i {
        background: #e6f0ff;
        color: #2563eb;
    }

    .consultation-result .form-section {
        border-color: #dfe8f4;
        border-left-color: #2563eb;
        background: #fbfdff;
    }

    .consultation-result .form-section:hover {
        border-color: #bfd3f2;
        border-left-color: #1d4ed8;
        background: #f7faff;
    }

    .consultation-result .modern-select,
    .consultation-result .modern-input,
    .consultation-result .select2-container--default .select2-selection--single,
    .consultation-result .select2-container--default .select2-selection--multiple {
        border-color: #d2deef;
    }

    .consultation-result .modern-select:focus,
    .consultation-result .modern-input:focus,
    .consultation-result .select2-container--focus .select2-selection--single,
    .consultation-result .select2-container--open .select2-selection--single,
    .consultation-result .select2-container--focus .select2-selection--multiple,
    .consultation-result .select2-search--dropdown .select2-search__field:focus {
        border-color: #7aa7f4;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .consultation-result .select2-container--default .select2-results__option[role="option"][aria-selected="true"] {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }

    .consultation-result .select2-container--default .select2-results__option--highlighted:not([aria-selected="true"]),
    .consultation-result .select2-container--default .select2-results__option--highlighted[role="option"][aria-selected="true"] {
        background-color: #2563eb !important;
        color: #fff !important;
    }

    .consultation-result #section_prestations .select2-container--default .select2-selection--single {
        border-color: #cbdcf5;
        border-left-color: #2563eb;
        background: linear-gradient(110deg, #f3f7ff, #fff 62%);
    }

    .consultation-prestation-selection-icon,
    .consultation-prestation-option-icon {
        border-color: #d7e5fb;
        background: #eff6ff;
        color: #2563eb;
    }

    .consultation-prestation-option-code {
        border-color: #d7e5fb;
        background: #f4f8ff;
        color: #2456a6;
    }

    .consultation-result #section_prestations .select2-dropdown {
        border-color: #cbdcf5;
        border-top-color: #2563eb;
        box-shadow: 0 16px 32px rgba(30, 58, 95, 0.14);
    }

    .consultation-result #section_prestations .select2-search--dropdown {
        border-bottom-color: #e3ebf7;
        background: #f7faff;
    }

    .consultation-result .prestation-loading:not([hidden]) {
        border-color: #cfe0fb;
        background: #f3f8ff;
        color: #315a91;
    }

    .consultation-result .prestation-loading-spinner {
        border-color: #cfe0fb;
        border-top-color: #2563eb;
    }

    .consultation-result .pricing-summary {
        border-color: #cfe0fb;
        background: linear-gradient(140deg, #f3f8ff, #fff);
    }

    .consultation-result .pricing-summary-grid > div {
        border-color: #dce7f7;
        background: #fff;
    }

    .consultation-result .pricing-summary-title,
    .consultation-result .pricing-summary-value { color: #1f55a3; }
    .consultation-result .pricing-summary-label { color: #5e7594; }

    .consultation-result .btn-modern-primary {
        border-color: #2563eb;
        background: #2563eb;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.18);
    }

    .consultation-result .btn-modern-primary:hover {
        border-color: #1d4ed8;
        background: #1d4ed8;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24);
    }

    .consultation-result #cancel_consultation:hover,
    .consultation-result #print_bon:hover {
        border-color: #bfd3f2;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .consultation-result .consultation-guide {
        border-color: #dce7f7;
        border-radius: 14px;
        background: #f8fbff;
        box-shadow: 0 6px 20px rgba(30, 58, 95, 0.04);
    }

    .consultation-result .consultation-guide-icon {
        background: #e6f0ff;
        color: #2563eb;
    }

    .consultation-result .consultation-guide-eyebrow,
    .consultation-result .consultation-guide-note i { color: #2456a6; }

    .consultation-result .consultation-guide-step:not(:last-child)::after {
        background: #cbdcf5;
    }

    .consultation-result .consultation-guide-number {
        border-color: #bfd3f2;
        color: #2456a6;
    }

    .consultation-result .consultation-guide-note {
        background: #eff6ff;
        color: #315a91;
    }

    .consultation-flow-modal .modal-content { border-color: #dce7f7; }

    .consultation-flow-modal .modal-header {
        border-bottom-color: #e2ebf8;
        background: #f4f8ff;
    }

    .consultation-flow-modal .modal-footer { border-top-color: #e2ebf8; }

    .consultation-flow-step { color: #2563eb; }

    .consultation-modal-patient,
    .consultation-modal-prestation {
        border-color: #dce7f7;
        background: #f7faff;
    }

    .consultation-modal-patient-icon,
    .consultation-modal-prestation-icon {
        background: #e6f0ff;
        color: #2563eb;
    }

    #consultationSummaryModal #cancel_consultation:hover {
        border-color: #bfd3f2;
        background: #eff6ff;
        color: #1d4ed8;
    }

    #consultationChangePrestation {
        border-color: #bfd3f2;
        color: #2456a6;
    }

    #consultationChangePrestation:hover { background: #eff6ff; }

    @media (max-width: 768px) {
        .consultation-progress-list { gap: 8px; }
        .consultation-progress-step { gap: 6px; }
        .consultation-progress-step small { display: none; }
    }

    @media (max-width: 575px) {
        .consultation-progress { padding: 11px; }
        .consultation-progress-list { align-items: flex-start; }
        .consultation-progress-connector { margin-top: 14px; }
        .consultation-progress-step { flex-direction: column; align-items: flex-start; }
        .consultation-progress-step strong { font-size: 0.65rem; }
    }

</style>

<div class="container-xxl flex-grow-1 container-p-y consultation-result">
    <header class="consultation-result-topbar">
        <div>
            <div class="consultation-result-kicker">ESPACE CLINIQUE · CRÉATION DE BON</div>
            <h1 class="consultation-result-title">Nouvelle consultation</h1>
            <p class="consultation-result-description">Choisissez l’acte, contrôlez la couverture et préparez le bon de consultation.</p>
        </div>
        <button type="button" class="consultation-result-back" onclick="appelle_page('consultation_clinique_numerique');">
            <i class="ti ti-arrow-left" aria-hidden="true"></i>
            Changer d’assuré
        </button>
    </header>
    <nav class="consultation-progress" aria-label="Étapes de création du bon">
        <ol class="consultation-progress-list">
            <li class="consultation-progress-step is-complete">
                <span class="consultation-progress-number"><i class="ti ti-check" aria-hidden="true"></i></span>
                <span><strong>Patient</strong><small>Identifié</small></span>
            </li>
            <li class="consultation-progress-connector" aria-hidden="true"></li>
            <li class="consultation-progress-step is-current" aria-current="step">
                <span class="consultation-progress-number">02</span>
                <span><strong>Prestation</strong><small>À sélectionner</small></span>
            </li>
            <li class="consultation-progress-connector" aria-hidden="true"></li>
            <li class="consultation-progress-step">
                <span class="consultation-progress-number">03</span>
                <span><strong>Montants</strong><small>À contrôler</small></span>
            </li>
            <li class="consultation-progress-connector" aria-hidden="true"></li>
            <li class="consultation-progress-step">
                <span class="consultation-progress-number">04</span>
                <span><strong>Enregistrement</strong><small>Bon à créer</small></span>
            </li>
        </ol>
    </nav>
    <section class="patient-card" aria-labelledby="patient-card-title">
        <div class="patient-card-heading">
            <span class="patient-card-eyebrow">Fiche de l’assuré</span>
            <div class="patient-identity">
                <img class="patient-avatar" src="{{$image_link}}" alt="Photo de {{$infos_assure->nomassure}}" onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';" />
                <span class="patient-photo-fallback" aria-hidden="true"><i class="ti ti-user"></i></span>
                <div class="patient-identity-copy">
                    <h2 class="patient-name" id="patient-card-title">{{$infos_assure->nomassure}}</h2>
                    <span class="patient-matricule">
                        <i class="ti ti-id" aria-hidden="true"></i>
                        Matricule : {{$infos_assure->matricule}}
                    </span>
                </div>
            </div>
        </div>
        <div class="patient-card-body">
            <div class="patient-summary-grid">
                <div class="patient-summary-item">
                    <span class="patient-summary-icon"><i class="ti ti-stethoscope" aria-hidden="true"></i></span>
                    <span class="patient-summary-copy">
                        <span class="patient-summary-label">Type de demande</span>
                        <strong class="patient-summary-value">Consultation clinique</strong>
                    </span>
                </div>
                <div class="patient-summary-item">
                    <span class="patient-summary-icon"><i class="ti ti-percentage" aria-hidden="true"></i></span>
                    <span class="patient-summary-copy">
                        <span class="patient-summary-label">Taux appliqué</span>
                        <strong class="patient-summary-value">{{ $tauxApplique }} %</strong>
                    </span>
                </div>
            </div>
            <div class="patient-details">
                <h3 class="patient-details-title">
                    <i class="ti ti-list-details" aria-hidden="true"></i>
                    Informations complémentaires
                </h3>
                <div class="patient-detail-row">
                    <span class="patient-detail-label">Assuré(e) principal(e)</span>
                    <strong class="patient-detail-value">{{$infos_adherent_principal->nomassure}}</strong>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-label">Nom du patient</span>
                    <strong class="patient-detail-value">{{$infosAssureHabilite->nomassure}}</strong>
                </div>
            </div>
        </div>
    </section>
    <div class="row g-4 align-items-start consultation-workspace">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7">
            <div class="col-xl-12">
                <div class="modern-card">
                    <div class="consultation-tariff">
                        <span class="badge-modern" id="tarif_applique_badge">
                            <i class='ti ti-discount-check' style="margin-right: 0.5rem;"></i>
                            TYPE DE TARIFICATION APPLIQUÉ : {{ strtoupper($tarificationA )}}
                        </span>
                    </div>
                    <!--<div id='section_type_consultation'>-->
                    <div id="type_consultation" style="display: none;">
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Choisissez le type de consultation
                                </strong>
                            </div>
                        </div>
                        <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="row card-header">
                                <div class="col-md-3">
                                    <strong>Type de consultation :</strong>
                                </div>
                                <div class="fw-medium col-md-9">
                                    <label class="radio-inline mx-2">
                                        <input type="radio" class="form-check-input tarif" id="jour" name="tarif">
                                        <strong>Jour ouvrable</strong>
                                    </label>
                                    {{-- <label class="radio-inline mx-2">
                                        <input type="radio" class="form-check-input tarif" id="jnf" name="tarif">
                                        <strong>Jour ferié, jour non ouvrable & nuit</strong>
                                    </label>
                                    <label class="radio-inline mx-2">
                                        <input type="radio" class="form-check-input tarif" id="prof" name="tarif">
                                        <strong>Professeur</strong>
                                    </label> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id='section_prestations'>
                        <div class="section-divider">
                            <i class='ti ti-stethoscope' style="margin-right: 0.5rem;"></i>
                            Sélectionnez la prestation
                        </div>
                        <div class="form-section">
                            <div class="row align-items-center">
                                <div class="col-12 mb-2">
                                    <label class="form-label" style="font-weight: 700; color: #334155; margin: 0;">
                                        <i class='ti ti-list-check' style="margin-right: 0.3rem;"></i>
                                        Prestation :
                                    </label>
                                </div>
                                <div class="col-12">
                                    <select id="prestationSelect" onchange="SelectPrestation();" class="form-select form-select-lg modern-select" data-placeholder="Rechercher une prestation..." data-allow-clear="true">
                                        <option value=""></option>
                                        @foreach ($prestations as $prestation)
                                        <option value="{{ $prestation->codgaran }}">{{ $prestation->libgaran }}</option>
                                        @endforeach
                                    </select>
                                    <div id="prestation_loading" class="prestation-loading" role="status" aria-live="polite" aria-busy="false" hidden>
                                        <span class="prestation-loading-spinner" aria-hidden="true"></span>
                                        <span>Chargement de la prestation et de sa tarification…</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id='section_montants'>
                        <div class="section-divider">
                            <i class='ti ti-coin' style="margin-right: 0.5rem;"></i>
                            Montants pour la tarification appliquée
                            <span id="montants_loader" class="inline-spinner" style="display:none;"></span>
                        </div>
                        <div class="pricing-summary" aria-live="polite">
                            <h3 class="pricing-summary-title">Répartition des montants</h3>
                            <div class="pricing-summary-grid">
                                <div>
                                    <span class="pricing-summary-label">Montant total</span>
                                    <strong class="pricing-summary-value" id="montant_prestation_affiche">—</strong>
                                </div>
                                <div>
                                    <span class="pricing-summary-label">Part de l’assureur (PRINC'EVAN <span id="taux_couverture_affiche"></span>)</span>
                                    <strong class="pricing-summary-value" id="part_sogemad_affiche">—</strong>
                                </div>
                                <div>
                                    <span class="pricing-summary-label">Part de l’assuré</span>
                                    <strong class="pricing-summary-value" id="part_adher_affiche">—</strong>
                                </div>
                            </div>
                            <p class="pricing-summary-note">Répartition calculée selon le taux de couverture et les règles applicables à la prestation.</p>
                        </div>
                        <input type="hidden" name="montant" id="montant_prestation" value="" disabled>
                        <input type="hidden" name="part_adher" id="part_adher" value="" disabled>
                        <input type="hidden" name="part_sogem" id="part_sogemad" value="" disabled>
                    </div>
                    {{-- <div id='section_presta_a_gestion_simple' class="mb-1 mt-1">
                        <div id="bloc">
                            <div class="divider divider-dashed">
                                <div class="divider-text" style="font-size: 14pt;">
                                    <strong>
                                        Informations sur le médecin et l'affection
                                    </strong>
                                </div>
                            </div>
                            <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <div class="row card-header">
                                    <div class="col-md-6 mb-4">
                                        <label for="selectpickerGroups" class="form-label" style="font-size: 12pt;">Nom du medecin :</label>
                                        <select id="medecin"  class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default">
                                            <option value="">Selectionnez le médecin</option>
                                            @foreach ($medecins as $medecin)
                                            <option value="{{ $medecin->codmed }}">{{ $medecin->nomedecin }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="code_affection" class="form-label" style="font-size: 12pt;">Code Affection :</label>
                                        <div class="select2-primary">
                                        <select id="code_affection_bm" class="select2 form-select" multiple>
                                            @foreach ($affections as $affection)
                                            <option value="{{ $affection->codeaff  }}">{{ $affection->codeaff }}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divider divider-dashed">
                                <div class="divider-text" style="font-size: 14pt;">
                                    <strong>
                                        Informations sur la prescription des médicaments
                                    </strong>
                                </div>
                            </div>
                            <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <div class="row card-header">
                                    <div class="col-md-6">
                                        Le médecin a t-il fait une prescription sur le bon ? :
                                    </div>
                                    <div class="fw-medium col-md-6">
                                        <label class="radio-inline mx-2">
                                            <input type="radio" class="form-check-input" value="0" id="avec_prescription" name="medicament_prescrit">
                                            OUI
                                        </label>
                                        <label class="radio-inline mx-2">
                                            <input type="radio" class="form-check-input" value="1" id="sans_prescription" name="medicament_prescrit">
                                            NON
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row card-body mb-3" id="infos_recu">
                            <label for="num_bon" class="col-md-4 col-form-label">Montant payé par l'assuré :</label>
                            <div class="col-md-2">
                                <input class="form-control"  style="color: red; font-weight: bold; font-size: 12pt;" type="text" value="" id="ticketmoderateur" onkeypress="return activate_number(event);">
                            </div>
                            <label for="num_bon" class="col-md-4 col-form-label">Numéro du reçu de caisse :</label>
                            <div class="col-md-2">
                                <input class="form-control"  style="color: red; font-weight: bold; font-size: 12pt;" type="text" value="" id="numrecu" onkeypress="return activate_no_space(event);">
                            </div>
                        </div>
                        <div class="row card-header" id="infos_complementarite">
                            <div class="col-md-6">
                                L'ordonnance est elle couplée à une autre assurance ? :
                            </div>
                            <div class="fw-medium col-md-6">
                                <label class="radio-inline mx-2">
                                    <input type="radio" class="form-check-input" value="0" id="complementaire" name="complementaire">
                                    OUI, MUGEFCI ou CMU
                                </label>
                                <label class="radio-inline mx-2">
                                    <input type="radio" class="form-check-input" value="1" id="noncomplementaire" name="complementaire">
                                    NON, simple
                                </label>
                            </div>
                        </div>
                        <div class="row card-body" id="prescription_medecin">
                            <div class="mb-3">
                                <table class="table" id="produits_info_table">
                                    <thead>
                                        <tr>
                                            <th style="width:5%">#</th>
                                            <th style="width:80%">Dénomination</th>
                                            <th style="width:15%">Qté</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="row_1">
                                            <td>1</td>
                                            <td>
                                                <select id="pr_code_1" name="pr_code_1" onchange="verificationMedicament(1);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                        @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_1" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_2">
                                            <td>2</td>
                                            <td>
                                                <select id="pr_code_2" onchange="verificationMedicament(2);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_2" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_3">
                                            <td>3</td>
                                            <td>
                                                <select id="pr_code_3" onchange="verificationMedicament(3);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_3" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_4">
                                            <td>4</td>
                                            <td>
                                                <select id="pr_code_4" onchange="verificationMedicament(4);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_4" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_4" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_5">
                                            <td>5</td>
                                            <td>
                                                <select id="pr_code_5" onchange="verificationMedicament(5);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_5" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_5" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_6">
                                            <td>6</td>
                                            <td>
                                                <select id="pr_code_6" onchange="verificationMedicament(6);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_6" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_6" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
            <div class="col-xl-12">
                <input class="form-control" type="hidden" value="{{$infosAssureHabilite->matricule}}" id="matricule">
                <input class="form-control" type="hidden" value="{{$infos_presta->new_gestion}}" id="new_gestion">
                <input class="form-control" type="hidden" value="{{$infos_presta->sans_bon}}" id="bon_numerique">
                <input class="form-control" type="hidden" value="{{$infos_presta->codecateg}}" id="categoriePresta">
                <input class="form-control" type="hidden" value="{{$infosAssureHabilite->codcomp}}" id="compagnie">
                <input class="form-control" type="hidden" value="{{ $tauxApplique }}"  id="taux"/>
                <input class="form-control" type="hidden" value="{{ $tauxApplique }}"  id="taux_couverture"/>
                <input class="form-control" type="hidden" value="{{ $infos_presta->codpresta }}"  id="prestataire"/>
                <input class="form-control" type="hidden" value="{{ $infos_presta->tarifdouble }}"  id="tarifdouble"/>
                <input class="form-control" type="hidden" value="" id="montant_base_prestation">
                <input class="form-control" type="hidden" value="" id="bon_complementaire">
                <input class="form-control" type="hidden" value="" id="medicament_prescrit">
                <input type="hidden" id="type_bon" class="form-control"  value="" disabled/><!-- 0 : Bon non complementaire 1 : Bon complémentaire 2 : Bon complementaire à confort 3 : Bon complementaire à CMU -->
                <input class="form-control" type="hidden" value="" id="numeroBon" >
            </div>
            <div class="modern-card" id="section_save" style="text-align: center;">
                <div class="consultation-actions">

                    <button onclick="saveBonDeConsultation();" type="button" class="btn-modern-primary" id="save_bon">
                        <i class="ti ti-device-floppy"></i>
                        <span>Enregistrer la consultation</span>
                        <span class="btn-spinner" id="save_bon_spinner" aria-hidden="true"></span>
                    </button>
                    <button type="button" id="cancel_consultation" onclick="cancelConsultationFlow('summary');">
                        <i class="ti ti-x" aria-hidden="true"></i>
                        <span>Annuler</span>
                    </button>
                </div>
            </div>
            <div class="modern-card" id="section_print" style="text-align: center;">
                <button type="button" class="btn-modern-primary" id="print_bon">
                    <i class="ti ti-printer"></i>
                    <span>Imprimer le bon</span>
                </button>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5">
            <aside class="consultation-sidebar">
                <section class="consultation-guide" aria-labelledby="consultation-guide-title">
                    <div class="consultation-guide-heading">
                        <span class="consultation-guide-icon"><i class="ti ti-list-check" aria-hidden="true"></i></span>
                        <div>
                            <span class="consultation-guide-eyebrow">Guide rapide</span>
                            <h2 class="consultation-guide-title" id="consultation-guide-title">Créer le bon de consultation</h2>
                        </div>
                    </div>
                    <ol class="consultation-guide-steps">
                        <li class="consultation-guide-step">
                            <span class="consultation-guide-number">01</span>
                            <div>
                                <strong>Choisir la prestation</strong>
                                <p>Recherchez puis sélectionnez l’acte à réaliser.</p>
                            </div>
                        </li>
                        <li class="consultation-guide-step">
                            <span class="consultation-guide-number">02</span>
                            <div>
                                <strong>Vérifier les montants</strong>
                                <p>Contrôlez le montant total et la répartition des parts.</p>
                            </div>
                        </li>
                        <li class="consultation-guide-step">
                            <span class="consultation-guide-number">03</span>
                            <div>
                                <strong>Enregistrer puis imprimer</strong>
                                <p>Enregistrez le bon avant de lancer son impression.</p>
                            </div>
                        </li>
                    </ol>
                    <p class="consultation-guide-note"><i class="ti ti-info-circle" aria-hidden="true"></i>Les montants sont calculés automatiquement selon le taux appliqué.</p>
                </section>

            </aside>
        </div>
        <!--/ Customer Sidebar -->
    </div>
    <div class="modal fade consultation-flow-modal" id="consultationPrestationModal" tabindex="-1" aria-labelledby="consultationPrestationModalTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="consultation-flow-step">Étape 1 sur 2</span>
                        <h2 class="modal-title" id="consultationPrestationModalTitle">Choisir une prestation</h2>
                    </div>
                </div>
                <div class="modal-body">
                    <div id="consultationPrestationModalContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" onclick="cancelConsultationFlow('selection');">
                        <i class="ti ti-arrow-left" aria-hidden="true"></i>
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade consultation-flow-modal" id="consultationSummaryModal" tabindex="-1" aria-labelledby="consultationSummaryModalTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="consultation-flow-step">Étape 2 sur 2</span>
                        <h2 class="modal-title" id="consultationSummaryModalTitle">Vérifier la consultation</h2>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="consultation-modal-patient">
                        <span class="consultation-modal-patient-icon" aria-hidden="true"><i class="ti ti-user"></i></span>
                        <div>
                            <span>Assuré(e)</span>
                            <strong>{{ $infosAssureHabilite->nomassure }}</strong>
                        </div>
                    </div>
                    <div class="consultation-modal-prestation">
                        <span class="consultation-modal-prestation-icon" aria-hidden="true"><i class="ti ti-stethoscope"></i></span>
                        <div>
                            <span>Prestation choisie</span>
                            <strong id="consultationSelectedPrestation"></strong>
                        </div>
                    </div>
                    <div id="consultationSummaryPricing"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="consultationChangePrestation">
                        <i class="ti ti-arrow-left" aria-hidden="true"></i>
                        Modifier la prestation
                    </button>
                    <div id="consultationSummarySave"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
function activate_number(e){
    if( 47 < e.which && e.which< 58 || e.which ==8 || e.which ==0) {

    }else{
    e.preventDefault();
    return false;
    }
}

function activate_no_space(e){
    if(e.which != 32) {

    }else{
    e.preventDefault();
    return false;
    }
}

$(document).ready(function() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    $('#num_bon').focus();

    $('#section_type_consultation').hide();

    // $('#section_prestations').hide();

    $('#section_montants').hide();

    $('#section_save').hide();

    $('#section_print').hide();

    $('.tarif').click(function() {
        // Le code à exécuter lorsque l'utilisateur clique sur un bouton radio
        var valeurSelectionnee = $(this).val();
        //alert("Option sélectionnée : " + valeurSelectionnee);
        $('#section_prestations').hide('slow');
        $('#section_prestations').show('slow');
    });

    $('#bloc').hide();
    $('#infos_recu').hide();
    $('#infos_complementarite').hide();
    $('#prescription_medecin').hide();

    $('#avec_prescription').click(function() {
        var medecin = $('#medecin').val();
        var code_affection = $('#code_affection').val();
        if(medecin == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le médecin svp.</font>'
            });

            $('#avec_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        if(code_affection == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le(s) code(s) d\'affection(s) SVP.</font>'
            });
            $('#avec_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        $('#infos_recu').show('slow');
        $('#infos_complementarite').show('slow');
        $('#prescription_medecin').hide('slow');
        $('#section_save').hide('slow');
        $('#section_print').hide('slow');
        $('#medicament_prescrit').val('oui');
    });

    $('#sans_prescription').click(function() {
        var medecin = $('#medecin').val();
        var code_affection = $('#code_affection').val();
        if(medecin == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le médecin svp.</font>'
            });

            $('#sans_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        if(code_affection == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le(s) code(s) d\'affection(s) SVP.</font>'
            });

            $('#sans_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        $('#infos_recu').hide('slow');
        $('#infos_complementarite').hide('slow');
        $('#prescription_medecin').hide('slow');
        $('#section_save').show('slow');
        $('#section_print').hide('slow');
        $('#medicament_prescrit').val('non');
    });

    $('#complementaire').click(function() {
        var ticketmoderateur = $('#ticketmoderateur').val();
        var numrecu = $('#numrecu').val();
        if(ticketmoderateur == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le ticket modérateur svp.</font>'
            });

            $('#complementaire').prop('checked', false);
            return ;
        }

        if((numrecu == '') && (ticketmoderateur > 0)) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du reçu SVP.</font>'
            });
            $('#complementaire').prop('checked', false);
            return ;
        }

        if(ticketmoderateur > 10000) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez revoir le montant du ticket modérateur SVP, il semble être trop élévé.</font>'
            });
            $('#complementaire').prop('checked', false);
            return ;
        }
        $('#bon_complementaire').val(1);
        $('#type_bon').val(1);
        $('#prescription_medecin').hide('slow');
        $('#prescription_medecin').show('slow');
        $('#section_save').hide('slow');
        $('#section_save').show('slow');
    });

    $('#noncomplementaire').click(function() {
        var ticketmoderateur = $('#ticketmoderateur').val();
        var numrecu = $('#numrecu').val();
        if(ticketmoderateur == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le ticket modérateur svp.</font>'
            });

            $('#noncomplementaire').prop('checked', false);

            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');

            return ;
        }

        if((numrecu == '') && (ticketmoderateur > 0)) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du reçu SVP.</font>'
            });
            $('#noncomplementaire').prop('checked', false);

            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');

            return ;
        }

        if(ticketmoderateur > 10000) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez revoir le montant du ticket modérateur SVP, il semble être trop élévé.</font>'
            });
            $('#complementaire').prop('checked', false);
            return ;
        }

        $('#bon_complementaire').val(0);
        $('#type_bon').val(0);
        $('#prescription_medecin').hide('slow');
        $('#prescription_medecin').show('slow');
        $('#section_save').hide('slow');
        $('#section_save').show('slow');
    });

    $("#qte_1").change(function(){
        if($("#qte_1").val() > $("#qtecache_1").val()){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_1").val()+'.</font>'
                });
            $("#qte_1").val($("#qtecache_1").val()) ;
            return ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            return ;
        }
    });

    $("#qte_2").change(function(){
        if($("#qte_2").val() > $("#qtecache_2").val()){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_2").val()+'.</font>'
            });
            $("#qte_2").val($("#qtecache_2").val()) ;

            return ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            $("#qte_2").val(0) ;
            $("#pr_code_2").val('').trigger('change');

            return ;
        }

        if($("#qte_1").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#pr_code_2").val('').trigger('change');

            return ;
        }

        if($("#pr_code_2").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#pr_code_2").val('').trigger('change');
            return ;
        }

        if($("#qte_2").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#pr_code_2").val('').trigger('change');

            return ;
        }
    });

    $("#qte_3").change(function(){
        if($("#qte_3").val() > $("#qtecache_3").val()){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_3").val()+'.</font>'
            });
            $("#qte_3").val($("#qtecache_3").val()) ;
            return ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');
            return ;
        }

        if($("#qte_1").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');

            return ;
        }

        if($("#pr_code_2").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');
            return ;
        }

        if($("#qte_2").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');

            return ;
        }

        if($("#pr_code_3").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 3 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');
            return ;
        }

        if($("#qte_3").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 3 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');

            return ;
        }
    });
});
</script>

<script>
(function() {
    var saveBonLoading = false;
    var prestationLookupPending = false;
    var showSummaryAfterSelection = false;
    var returnToSelection = false;
    var consultationFlowPrepared = false;
    var selectionModal;
    var summaryModal;
    var selectionModalElement;
    var summaryModalElement;

    function formatPricingAmount(value) {
        var amountText = $.trim(String(value || ''));
        if (!amountText) {
            return '—';
        }

        var amount = Number(amountText.replace(/\s/g, '').replace(',', '.'));
        if (!Number.isFinite(amount)) {
            return amountText + ' FCFA';
        }

        return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 2 }).format(amount) + ' FCFA';
    }

    function syncPricingSummary() {
        $("#montant_prestation_affiche").text(formatPricingAmount($("#montant_prestation").val()));
        $("#part_sogemad_affiche").text(formatPricingAmount($("#part_sogemad").val()));
        $("#part_adher_affiche").text(formatPricingAmount($("#part_adher").val()));

        var taux = $.trim(String($("#taux").val() || ''));
        $("#taux_couverture_affiche").text(taux ? taux + ' %' : '');
    }

    function setPrestationLoading(isLoading) {
        var $select = $("#prestationSelect");
        var $select2 = $select.next('.select2-container');
        var $montantsLoader = $("#montants_loader");
        var $prestationLoader = $("#prestation_loading");
        var prestationCode = $select.val();
        var hasSelection = prestationCode !== null && prestationCode !== undefined && String(prestationCode).trim() !== '';
        var showLoader = isLoading && hasSelection;

        if (showLoader) {
            $select.prop('disabled', true);
            $select2.addClass('is-loading');
            $montantsLoader.show();
            $prestationLoader.prop('hidden', false).attr('aria-busy', 'true');
            $("#retour_verif").html('');
        } else {
            $select.prop('disabled', false);
            $select2.removeClass('is-loading');
            $montantsLoader.hide();
            $prestationLoader.prop('hidden', true).attr('aria-busy', 'false');
        }
    }

    function setSaveBonLoading(isLoading) {
        var $btn = $("#save_bon");
        if (isLoading) {
            $btn.addClass('is-loading').prop('disabled', true);
        } else {
            $btn.removeClass('is-loading').prop('disabled', false);
        }
    }

    function renderPrestationResult(option) {
        if (option.id === '' || option.id === null || typeof option.id === 'undefined') {
            return option.text;
        }

        var $result = $('<span class="consultation-prestation-option"><span class="consultation-prestation-option-icon"><i class="ti ti-stethoscope" aria-hidden="true"></i></span><span class="consultation-prestation-option-name"></span><span class="consultation-prestation-option-code"></span></span>');
        $result.find('.consultation-prestation-option-name').text(option.text || '');
        $result.find('.consultation-prestation-option-code').text(option.id);
        return $result;
    }

    function renderPrestationSelection(option) {
        var isPlaceholder = option.id === '' || option.id === null || typeof option.id === 'undefined';
        var $selection = $('<span class="consultation-prestation-selection"><span class="consultation-prestation-selection-icon"><i class="ti ti-stethoscope" aria-hidden="true"></i></span><span class="consultation-prestation-selection-text"></span></span>');
        $selection.find('.consultation-prestation-selection-text')
            .text(option.text || '')
            .toggleClass('is-placeholder', isPlaceholder);
        return $selection;
    }

    function wrapConsultationModalNavigation() {
        if (!window.appelle_page || window.ConsultationModalNavigationWrapped) {
            return;
        }

        var original = window.appelle_page;
        window.appelle_page = function() {
            var modalElement = document.getElementById('consultationSummaryModal');
            var modal = modalElement && bootstrap.Modal.getInstance(modalElement);
            if (modalElement && modalElement.classList.contains('show') && modal) {
                var navigationArguments = Array.prototype.slice.call(arguments);
                modalElement.addEventListener('hidden.bs.modal', function() {
                    $("#consultationPrestationModal, #consultationSummaryModal").remove();
                    original.apply(window, navigationArguments);
                }, { once: true });
                modal.hide();
                return;
            }

            return original.apply(this, arguments);
        };
        window.ConsultationModalNavigationWrapped = true;
    }

    $(document).ready(function() {
        var $prestationSelect = $("#prestationSelect");
        selectionModalElement = document.getElementById('consultationPrestationModal');
        summaryModalElement = document.getElementById('consultationSummaryModal');

        selectionModal = new bootstrap.Modal(selectionModalElement, {
            backdrop: 'static',
            keyboard: false
        });
        summaryModal = new bootstrap.Modal(summaryModalElement, {
            backdrop: 'static',
            keyboard: false
        });

        selectionModalElement.addEventListener('hidden.bs.modal', function() {
            if (showSummaryAfterSelection) {
                showSummaryAfterSelection = false;
                summaryModal.show();
            }
        });

        summaryModalElement.addEventListener('hidden.bs.modal', function() {
            if (returnToSelection) {
                returnToSelection = false;
                selectionModal.show();
            }
        });

        $("#consultationChangePrestation").on('click', function() {
            returnToSelection = true;
            summaryModal.hide();
        });

        window.cancelConsultationFlow = function(modalType) {
            returnToSelection = false;
            showSummaryAfterSelection = false;
            var modal = modalType === 'selection' ? selectionModal : summaryModal;
            var modalElement = modalType === 'selection' ? selectionModalElement : summaryModalElement;
            modalElement.addEventListener('hidden.bs.modal', function() {
                $("#consultationPrestationModal, #consultationSummaryModal").remove();
                appelle_page('consultation_clinique_numerique');
            }, { once: true });
            modal.hide();
        };

        $prestationSelect.on('change.consultationFlow', function() {
            var codeActe = $(this).val();
            prestationLookupPending = codeActe !== null && codeActe !== undefined && String(codeActe).trim() !== '';
            setPrestationLoading(prestationLookupPending);
        });

        wrapConsultationModalNavigation();
        syncPricingSummary();

        window.openConsultationPrestationModal = function() {
            window.consultationOpenOnToastShow = false;
            window.consultationSuccessToastShown = false;

            if (!consultationFlowPrepared) {
                $("#section_prestations").appendTo("#consultationPrestationModalContent");
                $("#section_montants").appendTo("#consultationSummaryPricing");
                $("#section_save").appendTo("#consultationSummarySave");
                $("#section_print").appendTo("#consultationSummarySave");
                $prestationSelect.prop('disabled', false);

                if ($prestationSelect.length && $.fn.select2 && !$prestationSelect.hasClass('select2-hidden-accessible')) {
                    $prestationSelect.select2({
                        allowClear: true,
                        dropdownParent: $("#consultationPrestationModal"),
                        minimumResultsForSearch: 0,
                        placeholder: $prestationSelect.data('placeholder'),
                        templateResult: renderPrestationResult,
                        templateSelection: renderPrestationSelection,
                        width: '100%'
                    });
                }

                consultationFlowPrepared = true;
            }

            $(".consultation-result").addClass('consultation-modal-active');
            selectionModal.show();
        };

        if (window.consultationOpenOnToastShow && !window.consultationSuccessToastShown) {
            $prestationSelect.prop('disabled', true);
        } else {
            window.openConsultationPrestationModal();
        }

        $(document).ajaxSend(function(event, xhr, settings) {
            var saveUrl = $("#action_save_consultation").val();
            if (settings && settings.url && saveUrl && settings.url.indexOf(saveUrl) !== -1) {
                saveBonLoading = true;
                setSaveBonLoading(true);
            }
        });

        $(document).ajaxComplete(function(event, xhr, settings) {
            var url = $("#action_verification_prestation").val();
            if (settings && settings.url && url && settings.url.indexOf(url) !== -1) {
                setPrestationLoading(false);
                syncPricingSummary();

                var amount = $.trim(String($("#montant_prestation").val() || ''));
                var pricingSectionDisplayed = $("#section_montants").css('display') !== 'none';
                if (prestationLookupPending && xhr.status >= 200 && xhr.status < 300 && pricingSectionDisplayed && amount !== '') {
                    $("#consultationSelectedPrestation").text($("#prestationSelect option:selected").text());
                    showSummaryAfterSelection = true;
                    selectionModal.hide();
                }

                prestationLookupPending = false;
            }

            if (saveBonLoading) {
                saveBonLoading = false;
                setSaveBonLoading(false);
            }
        });

        $(document).ajaxError(function(event, xhr, settings) {
            var url = $("#action_verification_prestation").val();
            if (settings && settings.url && url && settings.url.indexOf(url) !== -1) {
                setPrestationLoading(false);
                if (prestationLookupPending) {
                    prestationLookupPending = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Tarification indisponible',
                        text: 'Le calcul des montants a échoué. Vérifiez votre connexion puis réessayez.'
                    });
                }
            }

            if (saveBonLoading) {
                saveBonLoading = false;
                setSaveBonLoading(false);
            }
        });

    });
})();
</script>
