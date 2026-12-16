@php
    use App\Models\All_model;
    $all_model = new All_model();

    if((session()->get('userdata')['user_profil'] == '4')||(session()->get('userdata')['user_profil'] == '5')||(session()->get('userdata')['user_profil'] == '9'))
    {
        $champs_desactive = 'disabled';
    }else
    {
        $champs_desactive = '';
    }


    // VERIFIER SI LA FAMIILLE ETAIT ASSUREE AVANT DE SOUSCRIRE A SOGEMAD
    $nbre_replik = $all_model->check_replik($resultat[0]->numfam);
@endphp
<style>
    .beneficiaire-vue {
        --accent: #d71920;
        --accent-strong: #a90f16;
        --surface: #ffffff;
        --panel: #f7fbff;
        --shadow: 0 10px 25px rgba(16, 24, 40, 0.12);
        --shadow-soft: 0 6px 18px rgba(16, 24, 40, 0.08);
    }

    .beneficiaire-vue .info-panel {
        background: var(--panel);
        border: 1px solid rgba(88, 184, 229, 0.4) !important;
        border-top: 3px solid var(--accent) !important;
        border-radius: 12px;
        padding: 12px 10px;
        box-shadow: var(--shadow-soft) !important;
        font-size: 12pt;
        font-weight: bold;
    }

    .beneficiaire-vue .info-panel--header {
        border-top-width: 6px !important;
    }

    .beneficiaire-vue .form-label strong {
        color: #21485f;
    }

    .beneficiaire-vue .form-control,
    .beneficiaire-vue .form-control-sm,
    .beneficiaire-vue .form-select {
        border-radius: 10px;
        border-color: #c7d9e5;
        background: #ffffff;
        box-shadow: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .beneficiaire-vue .form-control:focus,
    .beneficiaire-vue .form-control-sm:focus,
    .beneficiaire-vue .form-select:focus {
        border-color: var(--accent-strong);
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.18);
    }

    .beneficiaire-vue .badge.bg-label-primary {
        background: rgba(88, 184, 229, 0.12) !important;
        color: #1f4a63 !important;
        border: 1px solid rgba(88, 184, 229, 0.35);
    }

    .beneficiaire-vue .photo-placeholder {
        border-radius: 14px !important;
        border: 1px dashed rgba(88, 184, 229, 0.8);
        box-shadow: var(--shadow) !important;
        background: #ffffff;
        padding: 6px;
    }

    .beneficiaire-vue .form-actions-bar {
        background: linear-gradient(90deg, rgba(88, 184, 229, 0.12), rgba(88, 184, 229, 0.04));
        border-radius: 12px;
        border: 1px solid rgba(88, 184, 229, 0.35);
        padding: 10px 0;
        box-shadow: var(--shadow-soft);
    }

    .beneficiaire-vue .btn {
        border-radius: 999px;
        font-weight: 600;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .beneficiaire-vue {
        --beneficiaire-ink: #17324d;
        --beneficiaire-muted: #64748b;
        --beneficiaire-line: #dce6f0;
        --beneficiaire-primary: #3156a3;
        color: var(--beneficiaire-ink);
        margin: 0;
        padding: clamp(12px, 2vw, 24px);
        border: 1px solid var(--beneficiaire-line);
        border-radius: 18px;
        background:
            radial-gradient(ellipse at top left, rgba(219, 234, 254, 0.55), transparent 42%),
            #f5f8fc;
        box-shadow: 0 14px 38px rgba(23, 50, 77, 0.08);
    }

    .beneficiaire-vue > .col-xl-12 {
        min-width: 0;
        padding: 0;
    }

    .beneficiaire-vue .nav-align-top,
    .beneficiaire-vue .tab-content,
    .beneficiaire-vue .tab-pane,
    .beneficiaire-vue .tab-pane > .card-body {
        min-width: 0;
    }

    .beneficiaire-vue .tab-pane > .card-body {
        padding: 0;
    }

    .beneficiaire-vue .info-panel {
        margin-bottom: 14px;
        padding: 16px;
        border-color: var(--beneficiaire-line) !important;
        border-top-color: var(--accent) !important;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(23, 50, 77, 0.055) !important;
    }

    .beneficiaire-vue .info-panel--header {
        padding: clamp(14px, 2vw, 22px);
        border-top-width: 5px !important;
        background: linear-gradient(145deg, #ffffff 0%, #f7fbff 100%);
    }

    .beneficiaire-vue .info-panel--header > .col-md-9 > .row {
        row-gap: 4px;
    }

    .beneficiaire-vue .form-label,
    .beneficiaire-vue .col-form-label {
        color: #344b63;
    }

    .beneficiaire-vue .form-label {
        margin-bottom: 6px;
        line-height: 1.4;
    }

    .beneficiaire-vue .form-control,
    .beneficiaire-vue .form-control-sm,
    .beneficiaire-vue .form-select {
        min-height: 42px;
        border-color: #cfdae6;
        border-radius: 9px;
        color: var(--beneficiaire-ink);
        box-shadow: none;
    }

    .beneficiaire-vue textarea.form-control {
        min-height: 42px;
    }

    .beneficiaire-vue .form-control:focus,
    .beneficiaire-vue .form-control-sm:focus,
    .beneficiaire-vue .form-select:focus {
        border-color: #6a91d2;
        box-shadow: 0 0 0 3px rgba(71, 119, 200, 0.14);
    }

    .beneficiaire-vue .form-control:disabled,
    .beneficiaire-vue .form-control-sm:disabled,
    .beneficiaire-vue .form-select:disabled {
        border-color: #e3e9f0;
        background-color: #f3f6f9;
        color: var(--beneficiaire-muted);
        opacity: 1;
    }

    .beneficiaire-vue .badge.bg-label-primary {
        display: inline-flex;
        align-items: center;
        min-height: 34px;
        padding: 7px 10px;
        overflow-wrap: anywhere;
        border: 1px solid #dce7f6;
        border-radius: 9px;
        background: #f1f6fd !important;
        color: #2d4d7b !important;
        text-align: left;
    }

    .beneficiaire-vue .photo-placeholder {
        max-width: 100%;
        object-fit: cover;
        border: 3px solid #ffffff !important;
        outline: 1px solid var(--beneficiaire-line);
        border-radius: 14px !important;
        box-shadow: 0 10px 24px rgba(23, 50, 77, 0.16) !important;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .beneficiaire-vue .photo-placeholder:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(23, 50, 77, 0.2) !important;
    }

    .beneficiaire-vue .form-actions-bar {
        margin: 0 0 14px;
        padding: 16px;
        border-color: var(--beneficiaire-line);
        border-radius: 14px;
        background: linear-gradient(120deg, #f1f6fd, #ffffff) !important;
        box-shadow: 0 6px 18px rgba(23, 50, 77, 0.06);
    }

    .beneficiaire-vue .form-actions-bar center {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }

    .beneficiaire-vue .form-actions-bar br {
        display: none;
    }

    .beneficiaire-vue .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(23, 50, 77, 0.14);
    }

    .beneficiaire-vue :focus-visible {
        outline: 3px solid rgba(71, 119, 200, 0.55);
        outline-offset: 2px;
    }

    @media (max-width: 768px) {
        .beneficiaire-vue {
            padding: 10px;
            border-radius: 14px;
        }

        .beneficiaire-vue .info-panel,
        .beneficiaire-vue .info-panel--header {
            padding: 10px;
        }

        .beneficiaire-vue .photo-placeholder {
            width: 100% !important;
            height: auto !important;
            max-width: 240px;
            aspect-ratio: 20 / 21;
        }

        .beneficiaire-vue .form-actions-bar .btn {
            width: 100%;
            max-width: 360px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .beneficiaire-vue *,
        .beneficiaire-vue *::before,
        .beneficiaire-vue *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }

    .beneficiaire-vue {
        --accent: #d71920;
        --accent-strong: #a90f16;
        --bs-primary: #d71920;
        --bs-primary-rgb: 215, 25, 32;
        --beneficiaire-ink: #20232a;
        --beneficiaire-muted: #777d87;
        --beneficiaire-line: #e5e6e9;
        display: block;
        margin: 0;
        padding: clamp(12px, 2vw, 22px);
        border: 0;
        border-radius: 22px;
        background:
            radial-gradient(ellipse at 100% 0%, rgba(215, 25, 32, 0.07), transparent 35%),
            #f2f3f5;
        color: var(--beneficiaire-ink);
        box-shadow: none;
    }

    .beneficiaire-vue > .col-xl-12,
    .beneficiaire-vue .card-body,
    .beneficiaire-vue .tab-content,
    .beneficiaire-vue .tab-pane {
        min-width: 0;
        padding: 0;
    }

    .beneficiaire-vue .beneficiary-hero {
        display: grid;
        grid-template-columns: 210px minmax(0, 1fr);
        gap: 22px;
        margin: 0 0 18px;
        padding: 22px;
        overflow: hidden;
        border: 1px solid #292c33;
        border-radius: 20px;
        background:
            linear-gradient(115deg, rgba(215, 25, 32, 0.24), transparent 42%),
            linear-gradient(145deg, #292c33, #17191e 72%);
        color: #ffffff;
        box-shadow: 0 16px 34px rgba(17, 19, 24, 0.17);
    }

    .beneficiaire-vue .beneficiary-portrait {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 6px 16px 6px 0;
        border-right: 1px solid rgba(255, 255, 255, 0.13);
    }

    .beneficiaire-vue .photo-placeholder {
        width: 164px !important;
        height: 164px !important;
        max-width: 100%;
        border: 4px solid rgba(255, 255, 255, 0.88) !important;
        border-radius: 50% !important;
        background: #e6e7ea;
        object-fit: cover;
        outline: 0;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.32) !important;
    }

    .beneficiaire-vue .beneficiary-portrait .btn {
        width: 100%;
        max-width: 190px;
        min-height: 36px;
        border-radius: 9px;
        font-size: 0.74rem;
        font-weight: 700;
    }

    .beneficiaire-vue .beneficiary-portrait .beneficiary-photo-delete {
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.09);
        color: #ffffff;
    }

    .beneficiaire-vue .beneficiary-portrait .beneficiary-photo-print {
        border: 1px solid #e6343b;
        background: #d71920;
        color: #ffffff;
    }

    .beneficiaire-vue .beneficiary-portrait .btn:hover,
    .beneficiaire-vue .beneficiary-portrait .btn:focus {
        border-color: #ff7479 !important;
        background: #a90f16 !important;
        color: #ffffff !important;
    }

    .beneficiaire-vue .beneficiary-overview {
        min-width: 0;
    }

    .beneficiaire-vue .beneficiary-eyebrow {
        color: #ff9a9e;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .beneficiaire-vue .beneficiary-title {
        margin: 4px 0 13px;
        color: #ffffff;
        font-size: clamp(1.35rem, 2.4vw, 1.9rem);
        font-weight: 800;
        line-height: 1.15;
        overflow-wrap: anywhere;
    }

    .beneficiaire-vue .beneficiary-identifiers {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 15px;
    }

    .beneficiaire-vue .beneficiary-identifier {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.07);
        color: #ffffff;
        font-size: 0.73rem;
        font-weight: 700;
    }

    .beneficiaire-vue .beneficiary-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .beneficiaire-vue .beneficiary-meta-item {
        min-width: 0;
        padding: 9px 11px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.055);
    }

    .beneficiaire-vue .beneficiary-meta-item small {
        display: block;
        margin-bottom: 4px;
        color: #a9adb5;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .beneficiaire-vue .beneficiary-meta-item strong {
        display: block;
        color: #ffffff;
        font-size: 0.81rem;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .beneficiaire-vue .beneficiary-card-controls {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        margin-top: 12px;
    }

    .beneficiaire-vue .beneficiary-card-control {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 8px;
        padding: 9px 11px;
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.13);
    }

    .beneficiaire-vue .beneficiary-card-control__label {
        color: #d5d7dc;
        font-size: 0.7rem;
        font-weight: 750;
        text-transform: uppercase;
    }

    .beneficiaire-vue .beneficiary-card-control .form-control-sm {
        min-height: 34px;
        max-width: 155px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.09);
        color: #ffffff;
        color-scheme: dark;
        font-size: 0.73rem;
    }

    .beneficiaire-vue .beneficiary-history {
        margin-top: 10px;
    }

    .beneficiaire-vue .beneficiary-history .btn {
        min-height: 34px;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 650;
    }

    .beneficiaire-vue .beneficiary-section {
        margin: 0 0 16px;
        padding: 18px;
        border: 1px solid #e5e6e9 !important;
        border-radius: 16px;
        background: #ffffff !important;
        box-shadow: 0 5px 16px rgba(25, 28, 34, 0.045) !important;
    }

    .beneficiaire-vue .beneficiary-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0 0 8px;
        padding: 0 8px 13px;
        border-bottom: 1px solid #ececef;
    }

    .beneficiaire-vue .beneficiary-section-heading > span {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 11px;
        background: #fff0f0;
        color: #c4161d;
        font-size: 1.1rem;
    }

    .beneficiaire-vue .beneficiary-section-heading strong {
        display: block;
        color: #292d35;
        font-size: 0.9rem;
        font-weight: 800;
    }

    .beneficiaire-vue .beneficiary-section-heading small {
        display: block;
        margin-top: 2px;
        color: #777d87;
        font-size: 0.73rem;
    }

    .beneficiaire-vue .beneficiary-section > .col-form-label {
        display: flex;
        min-width: 0;
        flex-direction: column;
        justify-content: flex-end;
        padding: 10px;
        border: 1px solid #ececef;
        border-radius: 11px;
        background: #fafafb;
        text-align: left;
    }

    .beneficiaire-vue .beneficiary-section .form-label {
        min-height: 2.2em;
        margin-bottom: 7px;
        color: #555b66;
        font-size: 0.76rem !important;
        line-height: 1.35;
    }

    .beneficiaire-vue .beneficiary-section .form-label strong {
        color: inherit;
        font-weight: 750;
    }

    .beneficiaire-vue .beneficiary-section .form-control,
    .beneficiaire-vue .beneficiary-section .form-control-sm,
    .beneficiaire-vue .beneficiary-section .form-select {
        min-height: 42px;
        border: 1px solid #dfe1e5;
        border-radius: 9px;
        background-color: #ffffff;
        color: #252932;
        font-size: 0.86rem;
        font-weight: 550;
    }

    .beneficiaire-vue .beneficiary-section textarea.form-control {
        min-height: 42px;
        resize: vertical;
    }

    .beneficiaire-vue .beneficiary-section .form-control:focus,
    .beneficiaire-vue .beneficiary-section .form-control-sm:focus,
    .beneficiaire-vue .beneficiary-section .form-select:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .beneficiaire-vue .beneficiary-section .form-control:disabled,
    .beneficiaire-vue .beneficiary-section .form-control-sm:disabled,
    .beneficiaire-vue .beneficiary-section .form-select:disabled {
        border-color: #e7e8eb;
        background-color: #f1f2f4;
        color: #777d87;
        opacity: 1;
    }

    .beneficiaire-vue .beneficiary-section .select2-container {
        width: 100% !important;
    }

    .beneficiaire-vue .beneficiary-section .select2-container--default .select2-selection {
        min-height: 42px;
        border: 1px solid #dfe1e5;
        border-radius: 9px;
    }

    .beneficiaire-vue .beneficiary-section .select2-container--default.select2-container--focus .select2-selection {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .modal .select2-container--default .select2-results__option--highlighted {
        background-color: #d71920 !important;
        color: #ffffff !important;
    }

    .modal .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #d71920 !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1) !important;
        outline: 0;
    }

    .beneficiaire-vue .beneficiary-section .switch {
        display: flex;
        min-height: 42px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 0;
        padding: 8px 10px;
        border: 1px solid #ececef;
        border-radius: 10px;
        background: #ffffff;
    }

    .beneficiaire-vue .beneficiary-section .switch-label {
        color: #414650;
        font-size: 0.76rem !important;
        font-weight: 700;
    }

    .beneficiaire-vue .switch .switch-input:checked ~ .switch-toggle-slider {
        border-color: #d71920 !important;
        background: #d71920 !important;
        color: #ffffff;
    }

    .beneficiaire-vue .switch .switch-input:focus ~ .switch-toggle-slider {
        border-color: #d71920 !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.18) !important;
    }

    .beneficiaire-vue .beneficiary-section .badge.bg-label-primary {
        display: inline-flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        padding: 7px 10px;
        border: 1px solid #e7e8eb;
        border-radius: 9px;
        background: #f5f5f6 !important;
        color: #343840 !important;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .beneficiaire-vue .beneficiary-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 8px;
        padding: 16px 18px;
        border: 1px solid #292c33;
        border-radius: 15px;
        background: #20232a;
        color: #ffffff;
    }

    .beneficiaire-vue .beneficiary-actions-copy strong {
        display: block;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 750;
    }

    .beneficiaire-vue .beneficiary-actions-copy small {
        display: block;
        margin-top: 3px;
        color: #b7bbc3;
        font-size: 0.73rem;
    }

    .beneficiaire-vue .beneficiary-actions-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;
    }

    .beneficiaire-vue .beneficiary-actions .btn {
        min-height: 40px;
        padding: 8px 14px;
        border-radius: 9px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .beneficiaire-vue .beneficiary-actions .beneficiary-save-button {
        border: 1px solid #e6343b;
        background: #d71920;
        color: #ffffff;
    }

    .beneficiaire-vue .beneficiary-actions .beneficiary-medicine-button {
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }

    .beneficiaire-vue .beneficiary-actions .beneficiary-comfort-button {
        border: 1px solid #ffffff;
        background: #ffffff;
        color: #252932;
    }

    .beneficiaire-vue .beneficiary-actions .btn:hover,
    .beneficiaire-vue .beneficiary-actions .btn:focus {
        border-color: #ff7479 !important;
        background: #b51219 !important;
        color: #ffffff !important;
    }

    .beneficiary-save-success-popup {
        width: min(440px, calc(100vw - 32px));
        padding: 30px 28px 24px;
        overflow: hidden;
        border: 1px solid #dcebe0;
        border-radius: 22px;
        background:
            radial-gradient(circle at 50% 0%, rgba(34, 197, 94, 0.1), transparent 42%),
            #ffffff;
        box-shadow: 0 24px 70px rgba(20, 45, 28, 0.2);
    }

    .beneficiary-save-success-popup .beneficiary-save-success-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto 16px;
        border-width: 0 !important;
        border-radius: 50%;
        background: #e9f8ee;
        color: #16834a;
    }

    .beneficiary-save-success-popup .beneficiary-save-success-title {
        margin: 0;
        color: #202b23;
        font-size: 1.28rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .beneficiary-save-success-popup .beneficiary-save-success-text {
        margin: 9px 0 0;
        color: #64736a;
        font-size: 0.91rem;
        line-height: 1.55;
    }

    .beneficiary-save-success-popup .beneficiary-save-success-button {
        min-width: 140px;
        margin-top: 5px;
        padding: 10px 20px;
        border: 0;
        border-radius: 10px;
        background: #16834a;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 750;
        box-shadow: 0 6px 14px rgba(22, 131, 74, 0.2);
    }

    .beneficiary-save-success-popup .beneficiary-save-success-button:hover {
        background: #116b3c;
        color: #ffffff;
    }

    .beneficiary-save-success-popup .beneficiary-save-success-footer {
        margin: 0;
        color: #7a8a7e;
        font-size: 0.73rem;
    }

    .beneficiaire-vue :focus-visible {
        outline: 3px solid rgba(215, 25, 32, 0.42);
        outline-offset: 2px;
    }

    @media (max-width: 767.98px) {
        .beneficiaire-vue .beneficiary-hero {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
            padding: 16px;
        }

        .beneficiaire-vue .beneficiary-portrait {
            display: grid;
            grid-template-columns: 104px minmax(0, 1fr);
            justify-items: start;
            padding: 0 0 15px;
            border-right: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.13);
        }

        .beneficiaire-vue .beneficiary-portrait .photo-placeholder {
            grid-row: span 2;
            width: 96px !important;
            height: 96px !important;
        }

        .beneficiaire-vue .beneficiary-portrait .btn {
            width: 100%;
            max-width: none;
        }

        .beneficiaire-vue .beneficiary-meta-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .beneficiaire-vue .beneficiary-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .beneficiaire-vue .beneficiary-actions-buttons {
            justify-content: stretch;
        }

        .beneficiaire-vue .beneficiary-actions .btn {
            flex: 1 1 180px;
        }
    }

    @media (max-width: 480px) {
        .beneficiaire-vue .beneficiary-meta-grid,
        .beneficiaire-vue .beneficiary-card-controls {
            grid-template-columns: minmax(0, 1fr);
        }

        .beneficiaire-vue .beneficiary-section {
            padding: 12px;
        }

        .beneficiaire-vue .beneficiary-actions-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="row card-body beneficiaire-vue">
    <div class="col-xl-12">
        <div class="nav-align-top mb-4">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                    <div class="card-body">
                        <section class="beneficiary-hero">
                            <div class="beneficiary-portrait">
                                <img @if($champs_desactive == '') onclick="selectionne_img_famille('photo_{{$resultat[0]->matricule}}');" id="div_photo_{{$resultat[0]->matricule}}" @endif class="photo-placeholder" alt="Photo de {{$resultat[0]->nom}} {{$resultat[0]->prenoms}}" src="{{photo_assure($resultat[0]->matricule)}}">
                                @if($champs_desactive == '')
                                    <button onclick="supprime_la_photo('{{$resultat[0]->matricule ?? ''}}', '{{$matricule_confort_adherent}}');" title="Supprimer la photo de l'assuré" type="button" class="btn beneficiary-photo-delete">
                                        <i class="ti ti-trash me-1" aria-hidden="true"></i> Supprimer la photo
                                    </button>
                                    <button id="btn_marquer_beneficiaire_a_editer" data-aediter="{{ (int) ($resultat[0]->aediter ?? 0) }}" onclick="marquer_beneficiaire_a_editer('{{$resultat[0]->matricule}}');" type="button" class="btn beneficiary-photo-print" @if($resultat[0]->carte == 1) disabled @endif>
                                        <i class="ti ti-printer me-1" aria-hidden="true"></i> Carte à éditer
                                    </button>
                                @endif
                                <input style="display: none;" onchange="upload_image_famille('{{$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{$resultat[0]->matricule}}" id="photo_{{$resultat[0]->matricule}}" type="file" />
                            </div>
                            <div class="beneficiary-overview">
                                <span class="beneficiary-eyebrow">Dossier individuel</span>
                                <h2 class="beneficiary-title">{{$resultat[0]->nom}} {{$resultat[0]->prenoms}}</h2>
                                <div class="beneficiary-identifiers">
                                    <span class="beneficiary-identifier"><i class="ti ti-id" aria-hidden="true"></i> Matricule {{$resultat[0]->matricule}}</span>
                                    <span class="beneficiary-identifier"><i class="ti ti-users" aria-hidden="true"></i> Famille {{$resultat[0]->numfam}}</span>
                                    <span class="beneficiary-identifier"><i class="ti ti-credit-card" aria-hidden="true"></i> Carte {{$resultat[0]->numcart ?? 'Aucun numéro'}}</span>
                                </div>
                                <div class="beneficiary-meta-grid">
                                    <div class="beneficiary-meta-item"><small>Police</small><strong>{{$resultat[0]->polrempl}}</strong></div>
                                    <div class="beneficiary-meta-item"><small>Compagnie</small><strong>{{$resultat[0]->libcomp}}</strong></div>
                                    <div class="beneficiary-meta-item"><small>Client</small><strong>{{$resultat[0]->nomcli}}</strong></div>
                                    <div class="beneficiary-meta-item"><small>Adhésion</small><strong>{{date_fr($resultat[0]->datadh)}}</strong></div>
                                    <div class="beneficiary-meta-item"><small>Incorporation</small><strong>{{date_fr($resultat[0]->dateincorp)}}</strong></div>
                                </div>
                                <div class="beneficiary-card-controls">
                                    <div class="beneficiary-card-control">
                                        <span class="beneficiary-card-control__label">Carte éditée</span>
                                        @if($resultat[0]->carte == 1)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Oui</strong></span>
                                                <input {{$champs_desactive}} onchange="decoche_carte_editee(this);" id="checkbox_carte_editee_beneficiaire" type="checkbox" class="switch-input" checked>
                                                <span class="switch-toggle-slider"><span class="switch-on"><i class="ti ti-check"></i></span><span class="switch-off"><i class="ti ti-x"></i></span></span>
                                            </label>
                                        @else
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Non</strong></span>
                                                <input id="checkbox_carte_editee_beneficiaire" type="checkbox" class="switch-input" disabled>
                                                <span class="switch-toggle-slider"><span class="switch-on"><i class="ti ti-check"></i></span><span class="switch-off"><i class="ti ti-x"></i></span></span>
                                            </label>
                                        @endif
                                        <input {{$champs_desactive}} @if((($resultat[0]->carte == 1)||($resultat[0]->dateditioncarte))&&(!$champs_desactive)) @else disabled @endif autocomplete="off" class="form-control-sm" max="{{date('Y-m-d')}}" type="date" id="date_edition_carte" aria-label="Date d'édition de la carte" value="{{$resultat[0]->dateditioncarte}}">
                                    </div>
                                    <div class="beneficiary-card-control">
                                        <span class="beneficiary-card-control__label">Carte remise</span>
                                        @if($resultat[0]->dateremisecarte)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Oui</strong></span>
                                                <input id="" type="checkbox" class="switch-input" disabled checked>
                                                <span class="switch-toggle-slider"><span class="switch-on"><i class="ti ti-check"></i></span><span class="switch-off"><i class="ti ti-x"></i></span></span>
                                            </label>
                                        @else
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Non</strong></span>
                                                <input id="" type="checkbox" class="switch-input" disabled>
                                                <span class="switch-toggle-slider"><span class="switch-on"><i class="ti ti-check"></i></span><span class="switch-off"><i class="ti ti-x"></i></span></span>
                                            </label>
                                        @endif
                                        <input {{$champs_desactive}} @if((!$resultat[0]->dateremisecarte)&&(!$champs_desactive)) disabled @endif autocomplete="off" class="form-control-sm" max="{{date('Y-m-d')}}" type="date" id="date_remise_carte" aria-label="Date de remise de la carte" value="{{$resultat[0]->dateremisecarte}}">
                                    </div>
                                </div>
                                <input type="hidden" id="date_decoche_carte" value="{{$resultat[0]->datedecochecarte ?? ''}}">
                                <div class="beneficiary-history">
                                    @if($nbre_replik > 0)
                                        <span class="btn btn-outline-success"><i class="ti ti-history me-1" aria-hidden="true"></i> Famille déjà assurée avant SOGEMAD</span>
                                    @else
                                        <span class="btn btn-outline-dark"><i class="ti ti-history me-1" aria-hidden="true"></i> Première souscription à SOGEMAD</span>
                                    @endif
                                </div>
                            </div>
                        </section>
                        <br>
                        <div class="row info-panel beneficiary-section beneficiary-section--identity">
                            <div class="col-12 beneficiary-section-heading">
                                <span><i class="ti ti-user" aria-hidden="true"></i></span>
                                <div><strong>Identité et renseignements personnels</strong><small>État civil, coordonnées et filiation du bénéficiaire.</small></div>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="nom_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Nom * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="nom_beneficiaire" placeholder="Saisir le nom du bénéficiaire" value="{{$resultat[0]->nom}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="prenoms_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Prénoms * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="prenoms_beneficiaire" placeholder="Prénoms du bénéficiaire" value="{{$resultat[0]->prenoms}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="datenais_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de naissance * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" max="{{date('Y-m-d')}}" type="date" id="datenais_beneficiaire" placeholder="Prénoms du bénéficiaire" value="{{$resultat[0]->datenais}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="lieu_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Lieu de naissance * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="lieu_beneficiaire" placeholder="Prénoms du bénéficiaire" value="{{$resultat[0]->lieunaiss}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="profession_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Profession * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="profession_beneficiaire" placeholder="Prénoms du bénéficiaire" value="{{$resultat[0]->profession}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="sexe_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Sexe *:</strong></label>
                                <select {{$champs_desactive}} id="sexe_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le sexe</option>
                                    <option value="1" @if($resultat[0]->sexe == '1') selected @endif>Masculin</option>
                                    <option value="2" @if($resultat[0]->sexe == '2') selected @endif>Féminin</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="filiation_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Filiation *:</strong></label>
                                <select {{$champs_desactive}} id="filiation_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la filiation</option>
                                    @foreach($filiations as $value)
                                    <option @if($value->codefiliation == $resultat[0]->codefiliation) selected @endif value="{{$value->codefiliation}}">{{$value->libfiliation}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_certificat_frequentataion_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de certif. fréquentation :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_certificat_frequentataion_beneficiaire" placeholder="Date de certificat" value="{{$resultat[0]->depotcertif}}">
                            </div>
                        </div>
                        <div class="row info-panel beneficiary-section beneficiary-section--status">
                            <div class="col-12 beneficiary-section-heading">
                                <span><i class="ti ti-heartbeat" aria-hidden="true"></i></span>
                                <div><strong>Statut et suivi du bénéficiaire</strong><small>Certificats, suspension, retrait et informations complémentaires.</small></div>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_certificat_tutelle_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de certification de tutelle :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_certificat_tutelle_beneficiaire" placeholder="Date de tutelle" value="{{$resultat[0]->depotutel}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_suspension_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de suspension :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_suspension_beneficiaire" placeholder="Date de suspension" value="{{$resultat[0]->datesuspend}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_retrait_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de retrait :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_retrait_beneficiaire" placeholder="Date de retrait" value="{{$resultat[0]->datret}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="motif_suspension_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif de suspension :</strong></label>
                                <textarea class="form-control" id="motif_suspension_beneficiaire" rows="1" placeholder="Motif de suspension" style="font-weight: bold;">{{$resultat[0]->motif_suspension}}</textarea>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="motif_retrait_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif de retrait :</strong></label>
                                <textarea {{$champs_desactive}} class="form-control" id="motif_retrait_beneficiaire" rows="1" placeholder="Motif de retrait" style="font-weight: bold;">{{$resultat[0]->motif_retrait}}</textarea>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="matricule_cnam_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Matricule CNAM :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="matricule_cnam_beneficiaire" placeholder="Saisir le matricule CNAM" value="{{$resultat[0]->matricule_cnam}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <br>
                                <label class="switch switch-primary">
                                    <span class="switch-label"style="font-size: 12pt;"><strong>Souscription confort</strong></span>
                                    <input {{$champs_desactive}} onclick="vide_confort();" id="checkbox_confort" type="checkbox" class="switch-input" @if($resultat[0]->matricule_confort) checked="" @endif>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                </label>
                                <!-- <label for="" class="form-label" style="font-size: 12pt;"><strong>&nbsp;</strong></label>
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 14pt;" class="badge bg-label-primary">Souscription confort : <span style="color: red; font-size: 14pt;">@if($resultat[0]->matricule_confort) Oui @else Non @endif </span></span> -->
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="matricule_confort_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Matricule CONFORT :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="matricule_confort_beneficiaire" placeholder="Saisir le matricule CONFORT" value="{{$resultat[0]->matricule_confort}}">
                            </div>
                        </div>
                        <div class="row info-panel beneficiary-section beneficiary-section--coverage">
                            <div class="col-12 beneficiary-section-heading">
                                <span><i class="ti ti-shield-check" aria-hidden="true"></i></span>
                                <div><strong>Couverture et suivi médical</strong><small>Produit, tarification, pathologies et traitements déclarés.</small></div>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_incorpor_modif_benef" class="form-label" style="font-size: 12pt;"><strong>Date d'incorporation * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" max="{{date('Y-m-d')}}" type="date" id="date_incorpor_modif_benef" value="{{$resultat[0]->dateincorp}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="produit_souscrit_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Produit souscrit * :</strong></label>
                                <select {{$champs_desactive}} onchange="" id="produit_souscrit_beneficiaire" class="select2 form-select form-select-lg">
                                    @foreach($produits as $value)
                                    <option @if($value->codprod == $resultat[0]->codprod) selected @php $mtprod = $value->mtprod; @endphp @endif value="{{$value->codprod}}">{{$value->codprod}} | {{$value->libprod}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="type_tarification_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Tarification bénéficiaire :</strong></label>
                                <select {{$champs_desactive}} id="type_tarification_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Choisir</option>
                                    <option value="AM" @if($resultat[0]->type_tarif == 'AM') selected @endif>Régime auto financé</option>
                                    <option value="AP" @if($resultat[0]->type_tarif == 'AP') selected @endif>Régime assurance</option>
                                    <option value="N" @if($resultat[0]->type_tarif == 'N') selected @endif>Régime normal</option>
                                    <option value="PB" @if($resultat[0]->type_tarif == 'PB') selected @endif>Régime prime basse</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="taux_majoration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Taux Majoration :</strong></label>
                                <select {{$champs_desactive}} id="taux_majoration_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Pas de pathologie</option>
                                    <option value="10" @if($resultat[0]->taux_majoration == '10') selected @endif>10% de taux</option>
                                    <option value="20" @if($resultat[0]->taux_majoration == '20') selected @endif>20% de taux</option>
                                    <option value="30" @if($resultat[0]->taux_majoration == '30') selected @endif>30% de taux</option>
                                    <option value="65" @if($resultat[0]->taux_majoration == '65') selected @endif>65% de taux</option>
                                    <option value="70" @if($resultat[0]->taux_majoration == '70') selected @endif>70% de taux</option>
                                    <option value="80" @if($resultat[0]->taux_majoration == '80') selected @endif>80% de taux</option>
                                    <option value="90" @if($resultat[0]->taux_majoration == '90') selected @endif>90% de taux</option>
                                    <option value="100" @if($resultat[0]->taux_majoration == '100') selected @endif>100% de taux</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="accord_majoration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Accord pathologie :</strong></label>
                                <select {{$champs_desactive}} id="accord_majoration_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Choisir l'accord</option>
                                    <option value="1" @if($resultat[0]->accord_patho == '1') selected @endif>Majoration acceptée</option>
                                    <option value="2" @if($resultat[0]->accord_patho == '2') selected @endif>Majoration refusée</option>
                                    <option value="3" @if($resultat[0]->accord_patho == '3') selected @endif>Majoration annulée</option>
                                    <option value="4" @if($resultat[0]->accord_patho == '4') selected @endif>Accord de 24H</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_declaration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date déclaration pathologies :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" max="{{date('Y-m-d')}}" type="date" id="date_declaration_beneficiaire" value="{{$resultat[0]->date_debut_patho}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_annulation_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date annulation majoration :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_annulation_beneficiaire" value="{{$resultat[0]->date_fin_patho}}">
                            </div>
                            <div class="col-md-3 col-form-label col-form-label">
                                <label for="motif_majoration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif de la majoration :</strong></label>
                                <textarea {{$champs_desactive}} class="form-control" id="motif_majoration_beneficiaire" rows="1" placeholder="Motif de la majoration" style="font-weight: bold;">{{$medicaments_interdits[0]->motifmajor ?? ''}}</textarea>
                            </div>
                            <div class="col-md-3 col-form-label col-form-label">
                                <label for="motif_interdiction_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif interdiction médic. :</strong></label>
                                <textarea {{$champs_desactive}} class="form-control" id="motif_interdiction_beneficiaire" rows="1" placeholder="Motif du refus" style="font-weight: bold;">{{$medicaments_interdits[0]->motif_interdiction ?? ''}}</textarea>
                            </div>
                            <div class="col-md-3 col-form-label select2-primary">
                                <label for="pathologie_chronique_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Pathologies chroniques :</strong></label>
                                <select {{$champs_desactive}} id="pathologie_chronique_beneficiaire" class="select2 form-select-primary select2-hidden-accessible" multiple="">
                                    @foreach($pathologie as $value)
                                    @php
                                        $code_declare = $all_model->verifie_si_code_pathologie_declare($resultat[0]->matricule, $value->codpat);
                                    @endphp
                                    <option value="{{$value->codpat}}" data-select2-id="{{$value->codpat}}" @if($code_declare != '') selected @endif>{{$value->libelle}} [ {{$value->codpat}} ] </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label select2-primary">
                                <label for="medicaments_delacres_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Médicaments déclarés :</strong></label>
                                <select {{$champs_desactive}} id="medicaments_delacres_beneficiaire" class="select2 form-select-primary select2-hidden-accessible" multiple="">
                                    @foreach($medicaments_declares as $value)
                                        <option value="{{$value->pr_code}}" data-select2-id="{{$value->pr_code}}" selected>{{$value->pr_nom}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label select2-primary">
                                <label for="medicaments_interdits_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Médicaments interdits :</strong></label>
                                <select {{$champs_desactive}} id="medicaments_interdits_beneficiaire" class="select2 form-select-primary select2-hidden-accessible" multiple="">
                                    @foreach($medicaments_interdits as $value)
                                        <option value="{{$value->pr_code}}" data-select2-id="{{$value->pr_code}}" selected>{{$value->pr_nom}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row info-panel beneficiary-section beneficiary-section--limits">
                            <div class="col-12 beneficiary-section-heading">
                                <span><i class="ti ti-chart-bar" aria-hidden="true"></i></span>
                                <div><strong>Plafonds de prise en charge</strong><small>Limites mensuelles et annuelles applicables au membre et à sa famille.</small></div>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_mensuel_individuel_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond mensuel individuel :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_mensuel_individuel_beneficiaire" placeholder="Plafond individuel mensuel" value="{{$resultat[0]->plafpharmacie}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_mensuel_famille_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond mensuel par famille :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_mensuel_famille_beneficiaire" placeholder="Plafond mensuel par famille" value="{{$resultat[0]->plafond_mensuel_fam}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_annuel_individuel_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond annuel individuel :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_annuel_individuel_beneficiaire" placeholder="Plafond individuel annuel" value="{{$resultat[0]->plafannuelpharm}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_annuel_famille_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond annuel par famille :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_annuel_famille_beneficiaire" placeholder="Saisir le matricule CONFORT" value="{{$resultat[0]->plafond_annuel_fam}}">
                            </div>
                        </div>
                    </div>
                    @if($champs_desactive == '')
                    <br>
                    <div id="div_msg_erreur"></div>
                    <div id="boutons_beneficiaire">
                        <div class="beneficiary-actions">
                            <div class="beneficiary-actions-copy">
                                <strong>Mettre à jour le dossier</strong>
                                <small>Enregistrez les modifications ou gérez les options du bénéficiaire.</small>
                            </div>
                            <div class="beneficiary-actions-buttons">
                                <button onclick="modifie_beneficiaire('{{$resultat[0]->matricule}}');" type="button" class="btn beneficiary-save-button">
                                    <i class="ti ti-device-floppy me-1" aria-hidden="true"></i> Enregistrer les modifications
                                </button>
                                <button onclick="ajout_medicaments_declares_et_interdits('{{$resultat[0]->numfam}}', '{{$resultat[0]->matricule}}');" type="button" class="btn beneficiary-medicine-button">
                                    <i class="ti ti-pill me-1" aria-hidden="true"></i> Gérer les médicaments
                                </button>
                                @if((!$resultat[0]->matricule_confort)&&($confort == 1))
                                <button onclick="genere_beneficiaire_confort('{{$resultat[0]->matricule}}', '{{$matricule_confort_adherent}}');" type="button" class="btn beneficiary-comfort-button">
                                    <i class="ti ti-umbrella me-1" aria-hidden="true"></i> Générer confort
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div id="div_retour_beneficiaire"></div>
<input type="hidden" id="numfam_beneficiaire" value="{{$resultat[0]->numfam}}">
<input type="hidden" id="matricule_confort_beneficiaire_selectionne" value="{{$resultat[0]->matricule_confort}}">
<input type="hidden" id="confort_famille_beneficiaire" value="{{$confort}}">
<input type="hidden" id="matricule_confort_adherent_beneficiaire" value="{{$matricule_confort_adherent}}">
<input type="hidden" id="action_genere_beneficiaire_confort" value="{{('genere_beneficiaire_confort')}}">
<input type="hidden" id="action_supprime_la_photo" value="{{('supprime_la_photo')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $("#div_msg_erreur").hide();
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

    if($("#matricule_confort_beneficiaire_selectionne").val() == "")
    {
        $("#matricule_confort_beneficiaire").attr('disabled', '');
    }

    function vide_confort()
    {
        if($("#checkbox_confort").is(':checked'))
        {
            $('#matricule_confort_beneficiaire').removeAttr('disabled');
            $("#matricule_confort_beneficiaire").focus();
        }else
        {
            $("#matricule_confort_beneficiaire").focus();
            $("#matricule_confort_beneficiaire").val('');
            $("#matricule_confort_beneficiaire").attr('disabled', '');
        }
    }

    function actualiser_etat_bouton_carte_a_editer()
        {
            var carteCochee = $('#checkbox_carte_editee_beneficiaire').is(':checked');
            $('#btn_marquer_beneficiaire_a_editer').prop('disabled', carteCochee);
        }

        $(document).on('change', '#checkbox_carte_editee_beneficiaire', actualiser_etat_bouton_carte_a_editer);
        actualiser_etat_bouton_carte_a_editer();



    function marquer_beneficiaire_a_editer(matricule)
    {
        var bouton = $('#btn_marquer_beneficiaire_a_editer');
        if (Number(bouton.attr('data-aediter')) === 1) {
            Swal.fire({
                icon: 'info',
                title: 'Information',
                text: 'Ce bénéficiaire est déjà marqué comme carte à éditer pour impression.',
                confirmButtonColor: '#073454',
            });
            return;
        }

        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous marquer ce bénéficiaire pour éditer sa carte ?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#073454',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler',
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: $('#action_marquer_beneficiaire_a_editer').val(),
                data: { matricule: matricule },
                type: 'post',
                success: function(response) {
                    if (response && response.success) {
                        bouton.attr('data-aediter', '1');
                        Swal.fire({
                            icon: 'success',
                            title: '<font style="font-size: 12pt;">' + (response.message || 'Mise à jour effectuée.') + '</font>',
                            showConfirmButton: true,
                            timer: 7000,
                        });
                        return;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">' + (response.message || 'Erreur lors de la mise à jour.') + '</font>',
                        showConfirmButton: true,
                        timer: 7000,
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">Erreur serveur lors du marquage.</font>',
                        showConfirmButton: true,
                        timer: 7000,
                    });
                }
            });
        });
    }

        function decoche_carte_editee(checkbox)
    {
        if($(checkbox).is(':checked'))
        {
            return;
        }

        $('#checkbox_carte_editee_beneficiaire').prop('checked', false);
        $('#date_edition_carte').val('');
        $('#date_decoche_carte').val(new Date().toISOString().slice(0, 10));
    }

    function genere_beneficiaire_confort(matricule_membre, matricule_confort_adherent)
    {
        $("#btn_ferme_modal_historique")[0].click();
        Swal.fire({
        title: 'Confirmation',
        text: "Vous allez générer le matricule confort de ce bénéficiaire, voulez-vous confirmer ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#073454',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui je confirme',
        cancelButtonText: 'Non',
        }).then((result) => {
            if (result.isConfirmed) {

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                $("#div_retour_affiche_famille").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
                var url = $('#action_genere_beneficiaire_confort').val();

                $.ajax({
                    url: url,
                    data: { 'matricule_confort_adherent': matricule_confort_adherent, 'matricule_membre': matricule_membre },
                    type: 'post',
                    success: function(response) {
                        $("#div_retour_affiche_famille").html(response);

                        if ($("#status").val() == 'erreur') {
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })
                            return;
                        }

                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                        })
                        affiche_informations_beneficiaire(matricule_membre, '1', matricule_confort_adherent);
                        return;
                    },
                    statusCode: {
                        404: function() {
                            Swal.fire({
                                position: 'top-center',
                                icon: 'error',
                                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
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
                            title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                            showConfirmButton: true,

                            timer: 15000,
                        })
                        return;
                    }
                });
            }else
            {
                affiche_informations_beneficiaire(matricule_membre, '1', matricule_confort_adherent);
            }
        })
    }




    function supprime_la_photo(matricule, matricule_confort_adherent)
    {
        $("#btn_ferme_modal_historique")[0].click();
        Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer la photo de ce membre ( " + matricule + " ) ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#073454',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui je veux supprimer',
        cancelButtonText: 'Non',
        }).then((result) => {
            if (result.isConfirmed) {

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                $("#div_retour_affiche_famille").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
                var url = $('#action_supprime_la_photo').val();

                $.ajax({
                    url: url,
                    data: { 'matricule': matricule },
                    type: 'post',
                    success: function(response) {
                        $("#div_retour_affiche_famille").html(response);

                        if ($("#status").val() == 'erreur') {
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })
                            return;
                        }

                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Photo supprimée avec succès.</font>'
                        })
                        affiche_informations_beneficiaire(matricule, '1', matricule_confort_adherent);
                    },
                    statusCode: {
                        404: function() {
                            Swal.fire({
                                position: 'top-center',
                                icon: 'error',
                                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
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
                            title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                            showConfirmButton: true,

                            timer: 15000,
                        })
                        return;
                    }
                });
            }else
            {
                affiche_informations_beneficiaire(matricule, '1', matricule_confort_adherent);
            }
        })
    }
</script>
