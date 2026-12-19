<?php use App\Models\All_model; $all_model = new All_model(); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ==================== DESIGN MODERNE ====================*/

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideUp {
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
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

/* Cards modernes */
.modern-card {
    background: #ffffff;
    border: none;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
    transition: all 0.3s ease;
    animation: fadeIn 0.6s ease-out;
}

.modern-card:hover {
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
}

/* Section dividers modernes */
.section-divider-modern {
    background: #667eea;
    height: 2px;
    margin: 1.5rem 0;
    border-radius: 10px;
}

.divider-text-modern {
    font-size: 13pt;
    font-weight: 600;
    color: #334155;
    text-align: left;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.divider-text-modern::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 20px;
    background: #667eea;
    border-radius: 2px;
}

/* Form groups modernes */
.form-group-modern {
    margin-bottom: 1.5rem;
}

.form-group-modern label {
    font-size: 11pt;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.6rem;
    display: block;
    transition: color 0.3s ease;
}

.form-group-modern label:hover {
    color: #667eea;
}

/* Inputs modernes */
.input-modern,
.form-select-modern {
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.95rem 1.25rem;
    font-size: 11pt;
    transition: all 0.3s ease;
    background-color: #ffffff;
    width: 100%;
    min-height: 46px;
    box-shadow: 0 2px 6px rgba(102, 126, 234, 0.07);
}

.select2-container {
    width: 100% !important;
    min-width: 220px;
}

.select2-container .select2-selection--single,
.select2-container .select2-selection--multiple {
    min-height: 46px;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 10px !important;
    box-shadow: 0 2px 6px rgba(102, 126, 234, 0.07);
    transition: all 0.3s ease;
}

.select2-container .select2-selection--single .select2-selection__rendered {
    line-height: 44px;
    padding-left: 1.25rem;
    color: #334155;
    font-size: 11pt;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: #667eea;
    border: none;
    color: #ffffff;
    border-radius: 8px;
    padding: 0.35rem 0.85rem;
    font-size: 10pt;
    margin: 0.25rem;
    box-shadow: 0 2px 6px rgba(102, 126, 234, 0.15);
}

/* Radio-toggle switch */
.radio-toggle {
    display: flex;
    align-items: center;
    gap: 1.2rem;
    margin: 1.1rem 0;
}
.radio-toggle input[type="radio"] {
    display: none;
}
.radio-toggle label {
    position: relative;
    display: flex;
    align-items: center;
    cursor: pointer;
    font-weight: 600;
    color: #334155;
    font-size: 12pt;
    padding-left: 48px;
    transition: color 0.2s;
}
.radio-toggle label:before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 24px;
    background: #e2e8f0;
    border-radius: 12px;
    transition: background 0.2s;
}
.radio-toggle input[type="radio"]:checked + label:before {
    background: #667eea;
}
.radio-toggle label:after {
    content: '';
    position: absolute;
    left: 4px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(102,126,234,0.10);
    transition: left 0.2s;
}
.radio-toggle input[type="radio"]:checked + label:after {
    left: 20px;
}
.radio-toggle input[type="radio"]:checked + label {
    color: #764ba2;
}

.input-modern:focus,
.form-select-modern:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
}

.input-modern::placeholder {
    color: #94a3b8;
}

/* Badges modernes */
.badge-modern {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    background:  #667eea;
    color: #ffffff;
    font-size: 10pt;
    font-weight: 600;
    animation: pulse 2s infinite;
}

/* Boutons modernes */
.btn-modern-primary {
    background: #667eea;
    border: none;
    color: #ffffff;
    padding: 0.75rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 11pt;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    cursor: pointer;
}

.btn-modern-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    color: #ffffff;
}

.btn-modern-primary:active {
    transform: translateY(0);
}

/* Tables modernes */
.table-modern {
    border-collapse: collapse;
    width: 100%;
    color: white;
}

.table-modern thead {
    background: #667eea;
    color: #fff;
}

.table-modern thead th {
    padding: 1rem;
    font-weight: 600;
    font-size: 11pt;
    text-align: left;
    border: none;

}

.table-modern tbody tr {
    border-bottom: 1px solid #e2e8f0;
    transition: background-color 0.3s ease;
}

.table-modern tbody tr:hover {
    background-color: #f1f5fe;
}

.table-modern tbody td {
    padding: 1rem;
    color: #334155;
    font-size: 11pt;
}

/* Infos sections */
.info-section-modern {
    background: #f8fafc;
    border-left: 4px solid #667eea;
    padding: 1.25rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
}

.info-section-modern strong {
    color: #334155;
    display: block;
    margin-bottom: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-group-modern {
        margin-bottom: 1.25rem;
    }

    .divider-text-modern {
        font-size: 12pt;
    }

    .btn-modern-primary {
        width: 100%;
        padding: 0.85rem 1.5rem;
    }

    .table-modern thead th,
    .table-modern tbody td {
        padding: 0.75rem 0.5rem;
        font-size: 10pt;
    }
}

.prescription-update-shell {
    --prescription-ink: #17324d;
    --prescription-muted: #64788a;
    --prescription-blue: #d71920;
    --prescription-teal: #d71920;
    --prescription-accent-dark: #a90f16;
    --prescription-line: #e4edf1;
    max-width: 1400px;
    margin: 0 auto;
    padding-top: 24px;
    color: var(--prescription-ink);
}

.prescription-update-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    min-height: 150px;
    padding: 30px 34px;
    overflow: hidden;
    color: #fff;
    border-radius: 24px;
    background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
    box-shadow: 0 18px 42px rgba(106, 20, 26, 0.16);
}

.prescription-update-hero::after {
    position: absolute;
    right: 190px;
    bottom: -180px;
    width: 360px;
    height: 360px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 50%;
    box-shadow: 0 0 0 32px rgba(255, 255, 255, 0.035), 0 0 0 68px rgba(255, 255, 255, 0.025);
    content: "";
    pointer-events: none;
}

.prescription-update-hero-copy,
.prescription-update-bon {
    position: relative;
    z-index: 1;
}

.prescription-update-eyebrow,
.prescription-update-bon-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #ffd5d7;
    font-size: 0.72rem;
    font-weight: 750;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.prescription-update-hero h1 {
    margin: 10px 0 6px;
    color: #fff;
    font-size: clamp(1.7rem, 3vw, 2.35rem);
    font-weight: 760;
    letter-spacing: -0.035em;
}

.prescription-update-hero p {
    max-width: 610px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 0.98rem;
}

.prescription-update-bon {
    display: flex;
    min-width: 205px;
    flex-direction: column;
    gap: 7px;
    padding: 18px 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 17px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(8px);
}

.prescription-update-bon strong {
    color: #fff;
    font-size: 1.25rem;
    font-weight: 750;
    letter-spacing: 0.02em;
}

.prescription-update-shell > .row {
    margin-top: 22px;
}

.prescription-update-shell > .prescription-update-workspace {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
    margin: 20px 0 0;
    --bs-gutter-x: 0;
    --bs-gutter-y: 0;
}

.prescription-update-workspace > .col-xl-9,
.prescription-update-workspace > .col-xl-3 {
    width: 100%;
    max-width: none;
    padding: 0;
}

.prescription-update-workspace > .col-xl-3 { order: 1; }
.prescription-update-workspace > .col-xl-9 { order: 2; }

.prescription-update-shell .prescription-guarantee-card {
    position: static;
    margin-bottom: 0 !important;
    border: 1px solid #f0c5c7;
    border-radius: 15px;
    background: linear-gradient(105deg, #fff5f5, #fffafa);
    color: var(--prescription-ink);
    box-shadow: none;
}

.prescription-update-shell .prescription-guarantee-card .card-body {
    display: grid;
    grid-template-columns: 48px minmax(150px, 0.5fr) minmax(0, 1.5fr);
    align-items: center;
    gap: 10px 15px;
    padding: 15px 20px;
    text-align: left !important;
}

.prescription-update-shell .prescription-guarantee-card .card-body > .mb-3 {
    margin: 0 !important;
}

.prescription-update-shell .prescription-guarantee-card .guarantee-icon {
    width: 44px;
    height: 44px;
    margin: 0;
    border: 0;
    border-radius: 12px;
    background: #ffe8e9;
    color: var(--prescription-accent-dark) !important;
    font-size: 1.3rem !important;
}

.prescription-update-shell .prescription-guarantee-card .card-title {
    margin: 0 !important;
    color: #303844 !important;
    font-size: 0.83rem;
}

.prescription-update-shell .prescription-guarantee-card .badge-modern {
    justify-self: stretch;
    padding: 10px 13px;
    border: 1px solid #f0d7d8;
    border-radius: 10px;
    background: #ffffff !important;
    color: #a90f16;
    font-size: 0.82rem;
    animation: none;
}

.prescription-update-shell .modern-card {
    overflow: hidden;
    border: 1px solid var(--prescription-line);
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 10px 28px rgba(23, 50, 77, 0.055);
    animation: none;
}

.prescription-update-shell .modern-card:hover {
    box-shadow: 0 12px 32px rgba(23, 50, 77, 0.08);
    transform: none;
}

.prescription-update-shell #section_presta_a_gestion_simple {
    padding: 26px;
}

.prescription-update-shell #bloc {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-items: start;
    gap: 0 20px;
}

.prescription-update-shell #bloc > .divider-text-modern:first-child,
.prescription-update-shell #bloc > .info-section-modern:nth-child(2) {
    grid-column: 1;
}

.prescription-update-shell #bloc > .divider-text-modern:nth-child(3),
.prescription-update-shell #bloc > .info-section-modern:nth-child(4) {
    grid-column: 2;
}

.prescription-update-shell #bloc > #infos_recu,
.prescription-update-shell #bloc > #infos_complementarite,
.prescription-update-shell #bloc > #prescription_medecin {
    grid-column: 1 / -1;
}

.prescription-update-shell .divider-text-modern {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 6px 0 16px;
    padding: 13px 15px;
    border: 0;
    border-radius: 13px;
    background: #fff5f5;
    color: var(--prescription-ink);
    font-size: 1rem;
    font-weight: 730;
    letter-spacing: -0.01em;
}

.prescription-update-shell .divider-text-modern::before {
    display: none;
}

.prescription-update-shell .divider-text-modern > i {
    display: inline-grid;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    place-items: center;
    border-radius: 11px;
    background: #ffe8e9;
    color: var(--prescription-blue);
    font-size: 1.15rem;
}

.prescription-update-shell .info-section-modern {
    margin-bottom: 20px;
    padding: 20px;
    border: 1px solid var(--prescription-line);
    border-left: 3px solid #d71920;
    border-radius: 15px;
    background: #fff;
}

.prescription-update-shell .form-group-modern {
    margin-bottom: 8px;
}

.prescription-update-shell .form-group-modern label,
.prescription-update-shell .info-section-modern > .form-label {
    margin-bottom: 9px;
    color: #41586c;
    font-size: 0.88rem;
    font-weight: 700;
}

.prescription-update-shell .input-modern,
.prescription-update-shell .form-select-modern,
.prescription-update-shell .select2-container .select2-selection--single,
.prescription-update-shell .select2-container .select2-selection--multiple {
    min-height: 46px;
    border: 1px solid #dce6eb !important;
    border-radius: 11px !important;
    background-color: #fff;
    box-shadow: none;
}

.prescription-update-shell .select2-container {
    width: 100% !important;
    min-width: 0;
}

.select2-dropdown.prescription-select-dropdown {
    z-index: 1090;
    overflow: hidden;
    border: 1px solid #dce6eb;
    border-radius: 11px;
    box-shadow: 0 12px 28px rgba(23, 50, 77, 0.14);
}

.select2-dropdown.prescription-select-dropdown .select2-results__option--highlighted:not([aria-selected="true"]) {
    background-color: #fff1f1 !important;
    color: #a90f16 !important;
}

.select2-dropdown.prescription-select-dropdown .select2-results__option[aria-selected="true"] {
    background-color: #fff1f1 !important;
    color: #a90f16 !important;
}

.select2-dropdown.prescription-select-dropdown .select2-results__option--highlighted[aria-selected="true"] {
    background-color: #d71920 !important;
    color: #fff !important;
}

.select2-dropdown.prescription-select-dropdown .affection-select-option {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 28px;
}

.select2-dropdown.prescription-select-dropdown .affection-select-checkbox {
    display: inline-flex;
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
    align-items: center;
    justify-content: center;
    border: 1.5px solid #b8c8d1;
    border-radius: 5px;
    background: #fff;
}

.select2-dropdown.prescription-select-dropdown .select2-results__option[aria-selected="true"] .affection-select-checkbox {
    border-color: #d71920;
    background: #d71920;
}

.select2-dropdown.prescription-select-dropdown .select2-results__option[aria-selected="true"] .affection-select-checkbox::after {
    width: 8px;
    height: 4px;
    border-bottom: 2px solid #fff;
    border-left: 2px solid #fff;
    content: "";
    transform: translateY(-1px) rotate(-45deg);
}

.swal2-popup.swal2-toast.prescription-toast {
    display: flex !important;
    width: 390px;
    max-width: calc(100vw - 24px);
    align-items: center;
    gap: 12px;
    padding: 15px 18px !important;
    overflow: hidden;
    border: 1px solid #dce9ed !important;
    border-left: 5px solid #0e938f !important;
    border-radius: 16px !important;
    background: #fff !important;
    box-shadow: 0 16px 40px rgba(23, 50, 77, 0.18) !important;
    font-family: inherit;
}

.swal2-popup.swal2-toast.prescription-toast.swal2-icon-error {
    border-left-color: #d94f5c !important;
}

.swal2-popup.swal2-toast.prescription-toast.swal2-icon-warning {
    border-left-color: #d8952d !important;
}

.swal2-popup.swal2-toast.prescription-toast.swal2-icon-info {
    border-left-color: #176b8d !important;
}

.swal2-popup.swal2-toast.prescription-toast .swal2-icon {
    width: 38px !important;
    min-width: 38px;
    height: 38px !important;
    margin: 0 !important;
}

.swal2-popup.swal2-toast.prescription-toast .swal2-title {
    margin: 0 !important;
    padding: 0 !important;
    color: #17324d;
    font-size: 0.92rem !important;
    font-weight: 650;
    line-height: 1.45;
    text-align: left;
}

.swal2-popup.swal2-toast.prescription-toast .swal2-title font {
    color: #17324d !important;
    font-family: inherit;
    font-size: 0.9rem !important;
}

.swal2-popup.swal2-toast.prescription-toast .swal2-confirm {
    padding: 8px 12px !important;
    border-radius: 9px !important;
    background: linear-gradient(110deg, #146b8d, #0e938f) !important;
    font-size: 0.8rem !important;
    font-weight: 700;
}

.swal2-popup.swal2-toast.prescription-toast .swal2-timer-progress-bar {
    background: linear-gradient(90deg, #176b8d, #0e938f) !important;
}

@media (max-width: 575.98px) {
    .swal2-popup.swal2-toast.prescription-toast {
        width: calc(100vw - 24px);
    }
}

.prescription-update-shell .input-modern:focus,
.prescription-update-shell .form-select-modern:focus,
.prescription-update-shell .select2-container--focus .select2-selection {
    border-color: var(--prescription-teal) !important;
    box-shadow: 0 0 0 3px rgba(14, 147, 143, 0.12) !important;
    outline: none;
}

.prescription-update-shell .select2-container .select2-selection--single .select2-selection__rendered {
    line-height: 44px;
    color: var(--prescription-ink);
    font-size: 0.92rem;
}

.prescription-update-shell .select2-container--default .select2-selection--multiple .select2-selection__choice {
    border: 0;
    border-radius: 7px;
    background: #fff1f1 !important;
    color: #a90f16 !important;
    box-shadow: none;
}

.prescription-update-shell .radio-toggle {
    flex-wrap: wrap;
    gap: 10px;
    margin: 12px 0 0;
}

.prescription-update-shell .radio-toggle label {
    min-width: 128px;
    justify-content: center;
    padding: 12px 18px;
    border: 1px solid #dce6eb;
    border-radius: 11px;
    background: #fff;
    color: #536a7d;
    font-size: 0.9rem;
    font-weight: 700;
}

.prescription-update-shell .radio-toggle label::before,
.prescription-update-shell .radio-toggle label::after {
    display: none;
}

.prescription-update-shell .radio-toggle input[type="radio"]:checked + label {
    border-color: var(--prescription-teal);
    background: #fff1f1;
    color: #a90f16;
    box-shadow: inset 0 0 0 1px var(--prescription-teal);
}

.prescription-update-shell #produits_info_table {
    border-collapse: separate;
    border-spacing: 0 8px;
    margin: 0;
}

.prescription-update-shell #produits_info_table thead {
    background: transparent;
}

.prescription-update-shell #produits_info_table thead th {
    padding: 13px 15px;
    border: 0;
    background: #282d36;
    color: #fff !important;
    font-size: 0.82rem;
    font-weight: 700;
}

.prescription-update-shell #produits_info_table thead th:first-child {
    border-radius: 10px 0 0 10px;
}

.prescription-update-shell #produits_info_table thead th:last-child {
    border-radius: 0 10px 10px 0;
}

.prescription-update-shell #produits_info_table tbody tr {
    background: #f8fbfc;
}

.prescription-update-shell #produits_info_table tbody tr:hover {
    background: #f0f7f8;
}

.prescription-update-shell #produits_info_table tbody td {
    padding: 12px 14px;
    border-top: 1px solid #e8eff2;
    border-bottom: 1px solid #e8eff2;
    color: #3e5669;
    vertical-align: middle;
}

.prescription-update-shell #produits_info_table tbody td:first-child {
    border-left: 1px solid #e8eff2;
    border-radius: 10px 0 0 10px;
}

.prescription-update-shell #produits_info_table tbody td:last-child {
    border-right: 1px solid #e8eff2;
    border-radius: 0 10px 10px 0;
}

.prescription-update-shell #section_save {
    padding: 10px;
    border-color: #f0d7d8;
    background: #fff8f8;
}

.prescription-update-shell #section_save .card-body {
    padding: 14px;
}

.prescription-update-shell .btn-modern-primary {
    min-height: 48px;
    padding: 12px 24px;
    border-radius: 12px;
    background: linear-gradient(110deg, #d71920, #a90f16);
    box-shadow: 0 8px 18px rgba(169, 15, 22, 0.18);
    color: #fff;
    font-size: 0.94rem;
    font-weight: 730;
}

.prescription-update-shell .btn-modern-primary:hover {
    background: linear-gradient(110deg, #bd111a, #8f0d13);
    box-shadow: 0 10px 22px rgba(169, 15, 22, 0.24);
    transform: translateY(-1px);
}

.prescription-update-shell .prescription-guarantee-card {
    position: sticky;
    top: 18px;
    overflow: hidden;
    border: 0;
    background: linear-gradient(105deg, #fff5f5, #fffafa);
    color: #fff;
}

.prescription-update-shell .prescription-guarantee-card .card-body {
    padding: 24px 20px;
}

.prescription-update-shell .prescription-guarantee-card .guarantee-icon {
    display: inline-grid;
    width: 54px;
    height: 54px;
    place-items: center;
    margin-bottom: 14px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.1);
    color: #a90f16 !important;
    font-size: 1.65rem !important;
}

.prescription-update-shell .prescription-guarantee-card .card-title {
    margin-bottom: 12px !important;
    color: #303844 !important;
    font-size: 0.95rem;
    font-weight: 700;
}

.prescription-update-shell .prescription-guarantee-card .badge-modern {
    display: inline-flex;
    max-width: 100%;
    align-items: center;
    padding: 9px 13px;
    border: 1px solid #f0d7d8;
    border-radius: 10px;
    background: #ffffff !important;
    color: #a90f16;
    font-size: 0.83rem;
    line-height: 1.4;
    overflow-wrap: anywhere;
    animation: none;
}

.prescription-update-shell .prescription-guarantee-card {
    position: static;
    margin-bottom: 0 !important;
    border: 1px solid #f0c5c7;
    background: linear-gradient(105deg, #fff5f5, #fffafa);
    color: var(--prescription-ink);
    box-shadow: none;
}

.prescription-update-shell .prescription-guarantee-card .card-body {
    padding: 15px 20px;
}

.prescription-update-shell .prescription-guarantee-card .guarantee-icon {
    width: 44px;
    height: 44px;
    margin: 0;
    border: 0;
    border-radius: 12px;
    background: #ffe8e9;
    color: var(--prescription-accent-dark) !important;
    font-size: 1.3rem !important;
}

.prescription-update-shell .prescription-guarantee-card .card-title {
    margin: 0 !important;
}

.prescription-update-shell .prescription-guarantee-card .badge-modern {
    justify-self: stretch;
    background: #fff !important;
    color: var(--prescription-accent-dark);
}

@media (max-width: 991.98px) {
    .prescription-update-hero {
        align-items: flex-start;
        flex-direction: column;
        padding: 26px;
    }

    .prescription-update-bon {
        min-width: 0;
        width: 100%;
    }

    .prescription-update-shell .prescription-guarantee-card {
        position: static;
    }

    .prescription-update-shell #bloc { gap: 0 14px; }
}

@media (max-width: 575.98px) {
    .prescription-update-shell {
        padding: 14px 10px 24px;
    }

    .prescription-update-hero {
        gap: 18px;
        padding: 22px 20px;
        border-radius: 18px;
    }

    .prescription-update-shell #section_presta_a_gestion_simple {
        padding: 16px;
    }

    .prescription-update-shell #bloc { grid-template-columns: 1fr; }

    .prescription-update-shell #bloc > .divider-text-modern,
    .prescription-update-shell #bloc > .info-section-modern {
        grid-column: 1;
    }

    .prescription-update-shell .prescription-guarantee-card .card-body {
        grid-template-columns: 42px minmax(0, 1fr);
        padding: 14px;
    }

    .prescription-update-shell .prescription-guarantee-card .card-body > .mb-3 {
        grid-row: span 2;
    }

    .prescription-update-shell .prescription-guarantee-card .badge-modern {
        grid-column: 2;
    }

    .prescription-update-shell .info-section-modern {
        padding: 14px;
    }

    .prescription-update-shell #produits_info_table {
        min-width: 530px;
    }
}
</style>

<div class="container-xxl flex-grow-1 container-p-y prescription-update-shell">
    <header class="prescription-update-hero">
        <div class="prescription-update-hero-copy">
            <span class="prescription-update-eyebrow"><i class="ti ti-clipboard-check" aria-hidden="true"></i> Espace prescription · Mise à jour</span>
            <h1>Modifier la prescription</h1>
            <p>Vérifiez les informations médicales et ajustez les médicaments du bon avant validation.</p>
        </div>
        <div class="prescription-update-bon">
            <span class="prescription-update-bon-label"><i class="ti ti-receipt" aria-hidden="true"></i> Bon de consultation</span>
            <strong>{{ $infosDuBon->numbon ?? '—' }}</strong>
        </div>
    </header>
    <div class="row g-4 prescription-update-workspace">
        <!-- Customer Content -->
        <div class="col-xl-9 col-lg-8 col-md-7">
            <div class="col-xl-12">
                <div class="card mb-4 modern-card">
                    <div id='section_presta_a_gestion_simple' class="card-body">
                        <div id="bloc">
                            <div class="divider-text-modern" id="section_medecin_affection">
                                <i class="ti ti-stethoscope"></i>
                                <span>Informations sur le médecin et l'affection</span>
                            </div>
                            <div class="info-section-modern">
                                <div class="row g-3">
                                    <div class="col-md-6 form-group-modern">
                                        <label for="medecin"><i class="ti ti-user-md me-2"></i>Nom du médecin</label>
                                        <select id="medecin" class="form-select form-select-lg form-select-modern" data-style="btn-default">
                                            <option value="">Sélectionnez le médecin</option>
                                            @foreach ($medecins as $medecin)
                                            <option value="{{ $medecin->codmed }}" @if($infosDuBon->codmed == $medecin->codmed) {{ 'selected' }} @endif>{{ $medecin->nomedecin }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group-modern">
                                        <label for="code_affection_bm"><i class="ti ti-clipboard-list me-2"></i>Code Affection</label>
                                        <select id="code_affection_bm" class="form-select form-select-modern" multiple>
                                            @foreach ($affections as $affection)
                                                <option value="{{ $affection->codeaff  }}" @if(in_array($affection->codeaff, $infosAffection)) {{ 'selected' }} @endif>{{ $affection->codeaff }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="divider-text-modern" id="prescriptionMedicationHeading">
                                <i class="ti ti-pill"></i>
                                <span>Informations sur la prescription des médicaments</span>
                            </div>
                            <div class="info-section-modern" id="prescriptionChoiceStep">
                                <label class="form-label" style="margin-bottom: 1rem;"><i class="ti ti-help-circle me-2"></i>Le médecin a t-il fait une prescription sur le bon ?</label>
                                <div class="radio-toggle">
                                    <input type="radio" value="0" id="avec_prescription" name="medicament_prescrit" @if($medicament_prescrit == 0) {{ 'checked' }} @endif>
                                    <label for="avec_prescription">OUI</label>
                                    <input type="radio" value="1" id="sans_prescription" name="medicament_prescrit" @if($medicament_prescrit == 1) {{ 'checked' }} @endif>
                                    <label for="sans_prescription">NON</label>
                                </div>
                            </div>

                            <div class="info-section-modern" id="infos_recu" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-6 form-group-modern">
                                        <label for="ticketmoderateur"><i class="ti ti-cash me-2"></i>Part payée par l'adhérent</label>
                                        <input class="form-control input-modern" type="text" value="{{ $ticket_moderateur }}" id="ticketmoderateur" readonly aria-describedby="ticketmoderateur-aide">
                                        <small id="ticketmoderateur-aide" class="form-text text-muted">Montant calculé lors de la consultation.</small>
                                    </div>
                                    <div class="col-md-6 form-group-modern">
                                        <label for="numrecu"><i class="ti ti-receipt me-2"></i>Numéro du reçu de caisse</label>
                                        <input class="form-control input-modern" type="text" value="{{ $infosDuBon->recu_caisse }}" id="numrecu" placeholder="Entrez le numéro" onkeypress="return activate_no_space(event);">
                                    </div>
                                </div>
                            </div>

                            <div class="info-section-modern" id="prescription_medecin" style="display: none;">
                                <div class="mb-3">
                                    <div class="prescription-medication-actions">
                                        <span class="prescription-medication-limit"><i class="ti ti-info-circle" aria-hidden="true"></i>Jusqu'à 3 médicaments</span>
                                        <button type="button" class="btn-add-medicament" onclick="ajouterLigneMedicament()">
                                            <i class="ti ti-plus me-1" aria-hidden="true"></i>Ajouter un médicament
                                        </button>
                                    </div>
                                    <div id="message_limite_medicaments" class="alert alert-warning py-2 mb-3" role="alert" hidden>
                                        Une prescription ne peut pas contenir plus de 3 médicaments.
                                    </div>
                                    <table class="table table-modern" id="produits_info_table">
                                        <thead>
                                            <tr>
                                                <th style="width:5%; color:#fff;">#</th>
                                                <th style="width:80%; color:#fff;"><i class="ti ti-pill me-2"></i>Dénomination</th>
                                                <th style="width:15%; color:#fff;"><i class="ti ti-package me-2"></i>Qté</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $i = 1; @endphp
                                            @php $nbLignes = 3; @endphp
                                            @if(empty($infosPrescription) || count($infosPrescription) == 0)
                                                @for ($i = 1; $i <= $nbLignes; $i++)
                                                <tr id="row_{{$i}}" @if($i > 1) style="display: none;" @endif>
                                                    <td><strong>{{$i}}</strong></td>
                                                    <td>
                                                        <select id="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="form-select form-select-modern" data-allow-clear="true">
                                                            <option value="">Sélectionnez le médicament</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select id="qte_{{$i}}" class="form-select form-select-modern">
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                        </select>
                                                        <input type="hidden" id="qtecache_{{$i}}" value="3" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                                    </td>
                                                </tr>
                                                @endfor
                                            @else
                                                @php $i = 1; @endphp
                                                @foreach(@$infosPrescription as $value)
                                                <tr id="row_{{$i}}" @if($i > 1 && !$value->pr_code) style="display: none;" @endif>
                                                    <td><strong>{{$i}}</strong></td>
                                                    <td>
                                                        <select id="pr_code_{{$i}}" name="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="form-select form-select-modern" data-allow-clear="true">
                                                            <option value="">Sélectionnez le médicament</option>
                                                            @if($value->pr_code)
                                                                @php
                                                                    $medicamentSelectionne = collect($medicaments)->firstWhere('pr_code', $value->pr_code);
                                                                @endphp
                                                                @if($medicamentSelectionne)
                                                                    <option value="{{ $medicamentSelectionne->pr_code }}" selected>{{ $medicamentSelectionne->pr_nom }}</option>
                                                                @endif
                                                            @endif
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select id="qte_{{$i}}" class="form-select form-select-modern">
                                                            <option value="0" @if($value->qte == 0) {{ 'selected' }} @endif>0</option>
                                                            <option value="1" @if($value->qte == 1) {{ 'selected' }} @endif>1</option>
                                                            <option value="2" @if($value->qte == 2) {{ 'selected' }} @endif>2</option>
                                                            <option value="3" @if($value->qte == 3) {{ 'selected' }} @endif>3</option>
                                                        </select>
                                                        <input type="hidden" id="qtecache_{{$i}}" value="3" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                                    </td>
                                                </tr>
                                                @php $i++ ; @endphp
                                                @endforeach
                                                @for (; $i <= $nbLignes; $i++)
                                                <tr id="row_{{$i}}" style="display: none;">
                                                    <td><strong>{{$i}}</strong></td>
                                                    <td>
                                                        <select id="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="form-select form-select-modern" data-allow-clear="true">
                                                            <option value="">Sélectionnez le médicament</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select id="qte_{{$i}}" class="form-select form-select-modern">
                                                            <option value="0">0</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                        </select>
                                                        <input type="hidden" id="qtecache_{{$i}}" value="3" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                                    </td>
                                                </tr>
                                                @endfor
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="col-xl-12">
                <input class="form-control" type="hidden" value="" id="bon_complementaire">
                <input class="form-control" type="hidden" value="oui" id="medicament_prescrit">
                <input class="form-control" type="hidden" value="{{ $matricule }}" id="matricule">
                <input class="form-control" type="hidden" value="{{ $codgaran }}" id="codgaran">
                <input class="form-control" type="hidden" value="{{ $taux_couverture }}"  id="taux_couverture"/>
                <input class="form-control" type="hidden" value="update"  id="choix"/>
                <input type="hidden" id="type_bon" class="form-control"  value="0" disabled/><!-- 0 : Bon non complementaire 1 : Bon complémentaire 2 : Bon complementaire à confort 3 : Bon complementaire à CMU -->
                <input type="hidden" id="numeroBon" class="form-control" value="{{ $infosDuBon->numbon ?? '' }}" />
            </div>
            <div class="card mb-4 modern-card" id="section_save">
                <div class="card-body text-center">
                    <div id="id_btn_maj_code_affection">
                        <button onclick="saveCodeAffection();" type="button" class="btn btn-modern-primary">
                            <i class="ti ti-check me-2"></i>Valider les modifications
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Customer Content -->


    </div>
    <!-- Garantie Card -->
    <div class="col-xl-3 col-lg-4 col-md-5">
        <div class="card mb-4 modern-card prescription-guarantee-card">
                <div class="card-body text-center">
                    <div class="mb-3">
                    <i class="ti ti-shield-check guarantee-icon" aria-hidden="true"></i>
                    </div>
                    <h5 class="card-title" style="color: #334155; margin-bottom: 0.75rem;">Garantie active</h5>
                <p class="badge-modern d-inline-block">
                        {{ $infosGarantie[0]->libgaran }}
                    </p>
                </div>
            </div>
            <!--/ Garantie Card -->

            <!-- Help Card Section -->
            {{-- <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; box-shadow: 0 10px 40px rgba(102, 126, 234, 0.25);">
                <div class="card-body text-white">
                    <div class="mb-3">
                        <i class="ti ti-phone" style="font-size: 2.5rem; opacity: 0.8;"></i>
                    </div>
                    <h5 class="card-title text-white" style="margin-bottom: 0.5rem;">Besoin d'aide ?</h5>
                    <p class="card-text" style="font-size: 11pt; margin-bottom: 1.25rem; opacity: 0.9;">Si vous avez besoin d'assistance, contactez-nous.</p>
                    <button class="btn btn-light w-100 fw-600" data-bs-target="#enableOTP" data-bs-toggle="modal" style="color: #667eea;">
                        <i class="ti ti-phone me-2"></i>Nous contacter
                    </button>
                </div>
            </div> --}}
            <!--/ Help Card Section -->
        </div>
        <!--/ Garantie Card Column -->
    </div>
</div>

<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>
<input type="hidden" id="action_verification_medicament" value="{{ route('verification_medicament') }}">
<input type="hidden" id="sans_bon" value="{{session()->get('userdata')['sans_bon']}}">
<input type="hidden" id="medicaments_data" value='@json($medicaments)'>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">

<script>
// Configuration Select2 avec chargement dynamique AJAX
$(document).ready(function() {
    var $modal = $('#modalPrescriptionBon');
    var dropdownParent = $modal.length ? $modal : $(document.body);

    function initializePrescriptionSelect($select, options) {
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2($.extend({
            width: '100%',
            dropdownParent: dropdownParent,
            dropdownCssClass: 'prescription-select-dropdown'
        }, options));
    }

    initializePrescriptionSelect($('#medecin'), {
        placeholder: 'Rechercher un médecin...',
        allowClear: true,
        minimumResultsForSearch: 0
    });

    function renderAffectionOption(option) {
        if (!option.id) {
            return option.text;
        }

        var $option = $('<span class="affection-select-option"><span class="affection-select-checkbox" aria-hidden="true"></span><span class="affection-select-label"></span></span>');
        $option.find('.affection-select-label').text(option.text);
        return $option;
    }

    initializePrescriptionSelect($('#code_affection_bm'), {
        placeholder: 'Rechercher une ou plusieurs affections...',
        allowClear: true,
        closeOnSelect: false,
        minimumResultsForSearch: 0,
        templateResult: renderAffectionOption
    });

    // Récupération des données des médicaments
    var medicamentsData = JSON.parse($('#medicaments_data').val() || '[]');

    // Configuration pour tous les select de médicaments
    $('select[id^="pr_code_"]').each(function() {
        var $select = $(this);
        var selectedValue = $select.find('option:selected').val();

        initializePrescriptionSelect($select, {
            dropdownParent: $('#modalPrescriptionMedicaments').length ? $('#modalPrescriptionMedicaments') : dropdownParent,
            placeholder: 'Cliquez pour voir les médicaments ou tapez pour rechercher...',
            allowClear: true,
            minimumInputLength: 0,
            minimumResultsForSearch: 0,
            language: {
                inputTooShort: function() {
                    return 'Saisissez au moins 1 caractère';
                },
                searching: function() {
                    return 'Recherche en cours...';
                },
                noResults: function() {
                    return 'Aucun médicament trouvé';
                }
            },
            ajax: {
                delay: 300,
                transport: function(params, success, failure) {
                    // Recherche locale dans les données
                    var searchTerm = (params.data.term || '').toLowerCase().trim();

                    // Si aucun terme de recherche, afficher tous les médicaments (limité à 30)
                    if (searchTerm.length === 0) {
                        var allResults = medicamentsData
                            .slice(0, 30)
                            .map(function(med) {
                                return {
                                    id: med.pr_code,
                                    text: med.pr_nom
                                };
                            });
                        success({ results: allResults });
                        return;
                    }

                    // Filtrage des médicaments selon la recherche
                    var filteredResults = medicamentsData
                        .filter(function(med) {
                            return String(med.pr_nom || '').toLowerCase().indexOf(searchTerm) !== -1 ||
                                   String(med.pr_code || '').toLowerCase().indexOf(searchTerm) !== -1;
                        })
                        .slice(0, 30) // Limite à 30 résultats
                        .map(function(med) {
                            return {
                                id: med.pr_code,
                                text: med.pr_nom
                            };
                        });

                    success({ results: filteredResults });
                },
                processResults: function(data) {
                    return {
                        results: data.results
                    };
                }
            }
        });

        // Recharger la valeur sélectionnée si elle existe
        if (selectedValue && selectedValue !== '') {
            var selectedMed = medicamentsData.find(function(med) {
                return med.pr_code == selectedValue;
            });
            if (selectedMed) {
                var existingOption = $select.find('option').filter(function() {
                    return this.value == selectedValue;
                });
                if (!existingOption.length) {
                    $select.append(new Option(selectedMed.pr_nom, selectedMed.pr_code, true, true));
                }
                $select.val(selectedValue).trigger('change');
            }
        }
    });

    // Chargement dynamique du script
    window.dashboardScriptsLoaded = true;
    var script = document.createElement('script');
    script.src = "{{config('app.url')}}public/thm/assets/js/dashboard_scripts_du_dashboard_3.min.js?v={{ filemtime(public_path('thm/assets/js/dashboard_scripts_du_dashboard_3.min.js')) }}";
    script.onload = function() {
        console.log("=== FICHIER dashboard_scripts_du_dashboard_3.js CHARGÉ DYNAMIQUEMENT ===");
    };
    document.head.appendChild(script);
});

// Fonction verificationMedicament complète
function verificationMedicament(ligne) {
    console.log("=== FONCTION verificationMedicament APPELÉE ===", ligne);
    var matricule = $("#matricule").val();
    var numero_bon = $("#numeroBon").val() * 1;
    var code_affection_bm = $("#code_affection_bm").val();
    var code_affection_bi = $("#code_affection_bi").val();
    var bon_complementaire = $("#bon_complementaire").val();
    var pr_code = $("#pr_code_" + ligne).val();
    var taux_couverture = $("#taux_couverture").val();
    var type_bon = $("#type_bon").val();

    // Vérifier si SweetAlert2 est disponible
    if (typeof Swal === 'undefined') {
        console.log("=== ERREUR: SWEETALERT2 NON DISPONIBLE DANS LA FONCTION ===");
        alert("Erreur: SweetAlert2 n'est pas chargé");
        return;
    }

    // Toast de confirmation de sélection
    if (pr_code && pr_code !== '') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            customClass: { popup: 'prescription-toast' },
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: 'success',
            title: '<font style="font-size: 10pt; color: #073460">Médicament sélectionné avec succès !</font>'
        });
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: true,
        customClass: { popup: 'prescription-toast' },
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    $("#retour_verif_medicament").show();
    $("#id_btn_maj_code_affection").hide(80);
    $("#retour_verif_medicament").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_verification_medicament").val();
    console.log("URL de vérification médicament:", url);
    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'bon_complementaire': bon_complementaire,
            'numero_bon': numero_bon,
            'code_affection_bm': code_affection_bm,
            'code_affection_bi': code_affection_bi,
            'pr_code': pr_code,
            'taux_couverture': taux_couverture,
            'type_bon': type_bon
        },
        type: 'post',
        success: function(response) {
            console.log("Réponse AJAX reçue:", response);
            $("#retour_verif_medicament").html(response);
            $("#retour_verif_medicament").hide();
            $("#id_btn_maj_code_affection").show(80);

            // Correction : gestion du cas d'erreur renvoyé par le backend
            var status = $("#status").val();
            console.log("Status trouvé:", status);
            if (status === 'error') {
                var msg = $("#message_retourne").val() || "Erreur inconnue";
                console.log("Message d'erreur:", msg);
                console.log("SweetAlert2 disponible:", typeof Swal !== 'undefined');
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
                });
                $("#qte_" + ligne).val(0);
                $("#pu_" + ligne).val(0);
                $("#pr_code_" + ligne).val('').trigger('change');
                $("#retour_verif_medicament").html('');
                return; // On arrête tout ici !
            } else if (status === 'success') {
                // Médicament vérifié avec succès
                console.log("Médicament vérifié avec succès");
            }

            if ($("#medicament_pathologie").val() == 'oui') {
                var btn = $("#declenche_offcanvas_universel")[0];
                if (btn) btn.click();
                else console.log("Bouton #declenche_offcanvas_universel non trouvé");
                offcanvas_universel('renouvellement_medicament', matricule, pr_code);
            }
            return;
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}
</script>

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
        position: 'top-end',
        showConfirmButton: false,
        customClass: { popup: 'prescription-toast' },
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    var utiliseModalesPrescription = $('#modalPrescriptionBon').length > 0
        && $('#modalPrescriptionMedicaments').length > 0;
    if (!utiliseModalesPrescription) {
    $('#numeroBon').focus();

    $('#section_save').hide();

    $('#infos_recu').hide();
    $('#infos_complementarite').hide();
    $('#prescription_medecin').hide();

    $('#avec_prescription').click(function() {
        var medecin = $('#medecin').val();
        var code_affection = $('#code_affection_bm').val();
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

            return ;
        }
        $('#infos_recu').show('slow');
        $('#infos_complementarite').show('slow');
        $('#prescription_medecin').hide('slow');
        $('#section_save').hide('slow');
        $('#medicament_prescrit').val('oui');
    });

    $('#sans_prescription').click(function() {
        var medecin = $('#medecin').val();
        var code_affection = $('#code_affection_bm').val();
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

            return ;
        }
        $('#infos_recu').hide('slow');
        $('#infos_complementarite').hide('slow');
        $('#prescription_medecin').hide('slow');
        $('#section_save').show('slow');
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
    }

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

    if (!utiliseModalesPrescription) {
        if($('#type_bon').val() == 0){
            $('#noncomplementaire').prop('checked',true);
            $('#prescription_medecin').show('slow');
            $('#section_save').show('slow');
        }else{
            $('#complementaire').prop('checked',true);
            $('#prescription_medecin').show('slow');
            $('#section_save').show('slow');
        }

        if($('#avec_prescription').is(':checked')){
            $('#infos_recu').show('slow');
            $('#prescription_medecin').show('slow');
            $('#section_save').show('slow');
            $('#medicament_prescrit').val('oui');
        }

        if($('#sans_prescription').is(':checked')){
            $('#infos_recu').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').show('slow');
            $('#medicament_prescrit').val('non');
            $('#complementaire').prop('checked',false);
            $('#noncomplementaire').prop('checked',false);
        }
    }



});

</script>

