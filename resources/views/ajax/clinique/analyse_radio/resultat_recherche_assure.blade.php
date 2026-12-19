<?php use App\Models\All_model; $all_model = new All_model();?>
<style>
    .page-analyse-radio {
        --care-primary: #2563eb;
        --care-primary-dark: #1d4ed8;
        --care-mint: #eff6ff;
        --care-line: #d7e5f6;
        --care-ink: #303844;
        --care-muted: #727d89;
        --care-bg: #fbf8f8;
        --care-gold: #93c5fd;
        max-width: 1540px;
        padding: 24px clamp(14px, 2.4vw, 36px) 48px !important;
        color: var(--care-ink);
    }

    .page-analyse-radio-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin: 0 0 18px;
        padding: 24px 28px;
        border: 0;
        border-radius: 20px;
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
        box-shadow: 0 18px 42px rgba(106, 20, 26, 0.16);
    }

    .page-analyse-radio-heading__title {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0;
        color: #fff;
        font-size: clamp(1.2rem, 2vw, 1.65rem);
        font-weight: 750;
    }

    .page-analyse-radio-heading__icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 1.4rem;
    }

    .page-analyse-radio-heading__note {
        margin: 4px 0 0 62px;
        color: rgba(255, 255, 255, 0.76);
        font-size: 0.9rem;
    }

    .page-analyse-radio-heading__step {
        padding: 9px 13px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffe4e5;
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .page-analyse-radio-heading__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .page-analyse-radio-heading__change-insured {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 15px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .page-analyse-radio-heading__change-insured:hover,
    .page-analyse-radio-heading__change-insured:focus-visible {
        border-color: rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
    }

    .page-analyse-radio .patient-summary {
        display: grid;
        grid-template-columns: minmax(250px, 1.65fr) repeat(2, minmax(120px, 1fr)) minmax(130px, 0.85fr);
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
        padding: 18px 20px;
        border: 1px solid var(--care-line);
        border-left: 5px solid var(--care-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(48, 56, 68, 0.05);
    }

    .page-analyse-radio .patient-summary__identity {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 13px;
    }

    .page-analyse-radio .patient-summary__avatar {
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        border: 3px solid #fff0f0;
        border-radius: 17px;
        object-fit: cover;
    }

    .page-analyse-radio .patient-summary__label,
    .page-analyse-radio .patient-summary__detail span,
    .page-analyse-radio .patient-summary__rate span {
        display: block;
        margin-bottom: 4px;
        color: var(--care-muted);
        font-size: 0.67rem;
        font-weight: 750;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .page-analyse-radio .patient-summary__name {
        margin: 0 0 7px;
        color: var(--care-ink);
        font-size: 0.98rem;
        font-weight: 760;
        line-height: 1.35;
    }

    .page-analyse-radio .patient-summary__matricule {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid #d7e5f6;
        border-radius: 999px;
        background: #fff5f5;
        color: var(--care-primary-dark);
        font-size: 0.7rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .page-analyse-radio .patient-summary__detail {
        min-height: 46px;
        padding-left: 13px;
        border-left: 1px solid var(--care-line);
    }

    .page-analyse-radio .patient-summary__detail strong {
        display: block;
        color: var(--care-ink);
        font-size: 0.77rem;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .page-analyse-radio .patient-summary__rate {
        padding: 11px 12px;
        border: 1px solid #d7e5f6;
        border-radius: 12px;
        background: #fff5f5;
    }

    .page-analyse-radio .patient-summary__rate strong {
        display: block;
        color: var(--care-primary-dark);
        font-size: 1.15rem;
        font-weight: 800;
        line-height: 1.25;
    }

    .page-analyse-radio .patient-summary__rate small {
        display: block;
        margin-top: 3px;
        color: var(--care-muted);
        font-size: 0.67rem;
    }

    .page-analyse-radio > .row {
        align-items: flex-start;
        row-gap: 18px;
    }

    .page-analyse-radio .section-card {
        width: 100%;
        max-width: 100%;
        border: 1px solid var(--care-line) !important;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 14px 40px rgba(37, 75, 67, 0.07);
        overflow: visible;
    }

    .page-analyse-radio .main-card {
        padding: clamp(16px, 2.4vw, 30px);
        border: 1px solid var(--care-line) !important;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 14px 40px rgba(48, 56, 68, 0.06);
    }

    .page-analyse-radio .main-card > .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        padding: 0 0 16px;
        border: 0;
        border-bottom: 1px solid var(--care-line);
        background: transparent;
    }

    .page-analyse-radio .care-form-heading__eyebrow {
        display: block;
        margin-bottom: 4px;
        color: var(--care-primary);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .page-analyse-radio .care-form-heading__title {
        margin: 0;
        color: var(--care-ink);
        font-size: 1.12rem;
        font-weight: 760;
    }

    .page-analyse-radio .main-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid var(--care-line);
        border-radius: 999px;
        background: var(--care-mint) !important;
        color: var(--care-primary-dark) !important;
        box-shadow: none !important;
        font-size: 0.88rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .page-analyse-radio .care-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
        gap: 16px;
        margin-bottom: 6px;
    }

    .page-analyse-radio .care-form-panel {
        min-width: 0;
        padding: 17px;
        border: 1px solid var(--care-line);
        border-radius: 15px;
        background: #fff;
    }

    .page-analyse-radio .care-form-panel__title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 14px;
        color: var(--care-primary-dark);
        font-size: 0.9rem;
        font-weight: 750;
    }

    .page-analyse-radio .care-form-panel__title i {
        display: grid;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        place-items: center;
        border-radius: 9px;
        background: var(--care-mint);
        color: var(--care-primary);
    }

    .page-analyse-radio .care-form-panel .section-box {
        margin: 0;
        padding: 0;
        border: 0 !important;
        background: transparent !important;
        box-shadow: none;
    }

    .page-analyse-radio .section-box {
        width: auto !important;
        margin: 0 0 14px;
        padding: 18px;
        border: 1px solid var(--care-line) !important;
        border-radius: 16px;
        background: #fff !important;
        box-shadow: 0 6px 18px rgba(38, 67, 59, 0.045);
        overflow: visible;
    }

    .page-analyse-radio .section-box .card-header {
        padding: 0;
        background: transparent;
    }

    .page-analyse-radio .patient-contact-box .row.card-header,
    .page-analyse-radio .clinical-details-box .row.card-header {
        display: grid;
        grid-template-columns: minmax(170px, 0.7fr) minmax(0, 1.6fr);
        gap: 12px 18px;
        margin: 0;
        align-items: center;
    }

    .page-analyse-radio .patient-contact-box .row.card-header > *,
    .page-analyse-radio .clinical-details-box .row.card-header > * {
        width: auto;
        max-width: none;
        flex: initial;
        padding: 0;
    }

    .page-analyse-radio .form-check strong,
    .page-analyse-radio .section-box label strong {
        color: #46525f;
        font-size: 0.88rem;
        font-weight: 650;
    }

    .page-analyse-radio .form-control,
    .page-analyse-radio .form-select,
    .page-analyse-radio .select2-container--default .select2-selection--single {
        min-height: 46px;
        border: 1px solid #dce1e6;
        border-radius: 10px;
        background-color: #fff;
        color: var(--care-ink);
        box-shadow: none;
        font-size: 0.94rem;
    }

    .page-analyse-radio .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
    }

    .page-analyse-radio .exam-summary-box .select2-container {
        width: 100% !important;
    }

    .page-analyse-radio .exam-summary-box .select2-selection--single {
        min-height: 52px;
        border-color: #efc9cb;
        border-radius: 12px;
        box-shadow: 0 5px 16px rgba(37, 99, 235, 0.06);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .page-analyse-radio .exam-summary-box .select2-selection__rendered {
        padding-left: 14px;
        color: var(--care-ink);
        line-height: 50px !important;
    }

    .page-analyse-radio .exam-summary-box .select2-selection__arrow {
        top: 3px !important;
        right: 7px !important;
        height: 46px !important;
    }

    .page-analyse-radio .form-control::placeholder {
        color: #9aa8a3;
    }

    .page-analyse-radio .form-control:focus,
    .page-analyse-radio .form-select:focus,
    .page-analyse-radio .select2-container--default.select2-container--focus .select2-selection--single,
    .page-analyse-radio .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .page-analyse-radio .divider {
        margin: 22px 0 10px;
        text-align: left;
    }

    .page-analyse-radio .divider .divider-text {
        display: inline-flex;
        align-items: center;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--care-primary-dark);
        font-size: 0.98rem !important;
        font-weight: 750;
    }

    .page-analyse-radio .divider .divider-text::before {
        display: grid;
        width: 25px;
        height: 25px;
        margin-right: 9px;
        place-items: center;
        border-radius: 8px;
        background: #eff6ff;
        color: var(--care-primary);
        content: counter(care-section);
        font-size: 0.76rem;
        font-weight: 800;
    }

    .page-analyse-radio .main-card {
        counter-reset: care-section;
    }

    .page-analyse-radio .divider {
        counter-increment: care-section;
    }

    .page-analyse-radio .divider-dashed::before {
        display: none;
    }

    .page-analyse-radio .divider .divider-text::after {
        width: 34px;
        height: 2px;
        margin-left: 12px;
        background: var(--care-gold);
        content: "";
    }

    .page-analyse-radio .exam-summary-grid {
        display: grid;
        grid-template-columns: minmax(220px, 2fr) repeat(3, minmax(100px, 0.8fr));
        gap: 12px;
        margin: 0;
        align-items: end;
    }

    .page-analyse-radio .exam-summary-grid > [class*="col-"] {
        width: auto;
        max-width: none;
        padding: 0;
    }

    .page-analyse-radio .exam-summary-grid .form-label {
        margin-bottom: 7px;
        color: #46525f;
        font-size: 0.83rem;
    }

    .page-analyse-radio #valeur_b,
    .page-analyse-radio #valeur_z,
    .page-analyse-radio #valeur_psang,
    .page-analyse-radio #montant_prelevement,
    .page-analyse-radio #montant_total,
    .page-analyse-radio #ticket_moderateur,
    .page-analyse-radio #part_assurance {
        color: var(--care-primary-dark) !important;
        font-size: 1.05rem !important;
        font-weight: 750 !important;
        text-align: center;
    }

    .page-analyse-radio .exam-items-box {
        overflow-x: auto;
    }

    .page-analyse-radio #biologie_info_table {
        min-width: 600px;
        margin-bottom: 16px;
        vertical-align: middle;
    }

    .page-analyse-radio #biologie_info_table thead th {
        padding: 12px;
        border-bottom: 1px solid #d7e5f6;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .page-analyse-radio #biologie_info_table tbody td {
        padding: 10px 12px;
        border-color: #e8ebee;
        vertical-align: middle;
    }

    .page-analyse-radio .btn {
        border-radius: 10px;
        font-weight: 700;
        box-shadow: none;
    }

    .page-analyse-radio .btn-icon-compact {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        border-radius: 9px;
        background: var(--care-primary);
    }

    .page-analyse-radio .invoice-calculations {
        width: min(100%, 440px);
        padding: 16px;
        border: 1px solid var(--care-line);
        border-radius: 14px;
        background: #fff8f8;
    }

    .page-analyse-radio .invoice-calculations > .row {
        align-items: center;
        margin-bottom: 8px !important;
    }

    .page-analyse-radio .invoice-calculations label {
        color: #5c6670;
        font-size: 0.84rem;
    }

    .page-analyse-radio #zone_save {
        border: 0 !important;
        background: transparent;
        box-shadow: none;
    }

    .page-analyse-radio #zone_save .section-box {
        display: flex;
        justify-content: flex-end;
        margin: 0;
        padding: 14px 0 0;
        border: 0 !important;
        border-radius: 0;
        background: transparent !important;
        box-shadow: none;
    }

    .page-analyse-radio #zone_save .card-body {
        padding: 0;
    }

    .page-analyse-radio #zone_save button {
        min-height: 48px;
        padding: 0 24px;
        border: 0;
        background: linear-gradient(110deg, #2563eb, #1d4ed8);
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.18);
    }

    .page-analyse-radio .select2-container {
        z-index: 1060;
    }

    .select2-dropdown {
        overflow: hidden;
        border: 1px solid #cbdcf5 !important;
        border-radius: 12px !important;
        box-shadow: 0 14px 32px rgba(48, 56, 68, 0.16);
    }

    .select2-search--dropdown {
        padding: 10px 12px;
        background: #f8fbff;
    }

    .select2-search--dropdown .select2-search__field {
        min-height: 40px;
        padding: 8px 11px;
        border: 1px solid #d5e0ed !important;
        border-radius: 9px;
        outline: none;
    }

    .select2-search--dropdown .select2-search__field:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .select2-results__option {
        padding: 10px 13px;
    }

    .analyse-radio-loader {
        position: fixed;
        z-index: 2000;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 20px;
        background: rgba(36, 40, 49, 0.3);
        backdrop-filter: blur(3px);
    }

    .analyse-radio-loader__card {
        display: flex;
        min-width: min(100%, 310px);
        align-items: center;
        gap: 14px;
        padding: 18px 22px;
        border: 1px solid #d7e5f6;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 18px 44px rgba(48, 56, 68, 0.2);
        color: #303844;
        font-size: 0.92rem;
        font-weight: 700;
    }

    .analyse-radio-loader__spinner {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border: 3px solid #f7dfe0;
        border-top-color: #2563eb;
        border-right-color: #1d4ed8;
        border-radius: 50%;
        animation: analyse-radio-spin 0.75s linear infinite;
    }

    @keyframes analyse-radio-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .analyse-radio-loader__spinner {
            animation-duration: 1.8s;
        }
    }

    #select2-typeExamen-results .select2-results__option--highlighted[aria-selected],
    [id^="select2-biologie_"][id$="-results"] .select2-results__option--highlighted[aria-selected] {
        background-color: #2563eb !important;
        color: #fff !important;
    }

    #select2-typeExamen-results .select2-results__option[aria-selected="true"],
    [id^="select2-biologie_"][id$="-results"] .select2-results__option[aria-selected="true"] {
        background-color: #eff6ff;
        color: #1d4ed8;
    }

    .page-analyse-radio.clinic-profile {
        --care-primary: #2563eb;
        --care-primary-dark: #1d4ed8;
        --care-mint: #eff6ff;
        --care-line: #d7e5f6;
        --care-ink: #303844;
        --care-muted: #727d89;
        --care-bg: #fbf8f8;
        --care-gold: #93c5fd;
    }

    .page-analyse-radio.clinic-profile .page-analyse-radio-heading {
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
    }

    .page-analyse-radio.clinic-profile .page-analyse-radio-heading__step {
        border-color: rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.1);
        color: #ffe4e5;
    }

    .page-analyse-radio.clinic-profile .section-card {
        border-color: var(--care-line);
        box-shadow: 0 12px 28px rgba(37, 83, 112, 0.08);
    }

    .page-analyse-radio.clinic-profile .section-box {
        border-color: var(--care-line) !important;
    }

    .page-analyse-radio.clinic-profile .form-control:focus,
    .page-analyse-radio.clinic-profile .form-select:focus,
    .page-analyse-radio.clinic-profile .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .page-analyse-radio.clinic-profile .invoice-calculations,
    .page-analyse-radio.clinic-profile #biologie_info_table thead th {
        border-color: #d7e5f6;
        background: #eff6ff;
    }

    @media (max-width: 1199.98px) {
        .page-analyse-radio .patient-summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .page-analyse-radio .patient-summary__identity {
            grid-column: span 2;
        }
    }

    @media (max-width: 767.98px) {
        .page-analyse-radio {
            padding: 14px 10px 30px !important;
        }

        .page-analyse-radio-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .page-analyse-radio-heading__actions {
            width: 100%;
            justify-content: space-between;
        }

        .page-analyse-radio-heading__note {
            margin-left: 0;
        }

        .page-analyse-radio .section-box {
            padding: 12px;
        }

        .page-analyse-radio .patient-contact-box .row.card-header,
        .page-analyse-radio .clinical-details-box .row.card-header {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .page-analyse-radio .exam-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .page-analyse-radio .exam-summary-grid > :first-child {
            grid-column: 1 / -1;
        }

        .page-analyse-radio .page-analyse-radio-heading__step {
            white-space: normal;
        }

        .page-analyse-radio .main-card > .card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-analyse-radio .main-badge {
            max-width: 100%;
            white-space: normal;
        }

        .page-analyse-radio .patient-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .page-analyse-radio .patient-summary__identity {
            grid-column: 1 / -1;
        }

        .page-analyse-radio .patient-summary__detail {
            min-height: 0;
            padding: 8px 0 0;
            border-top: 1px solid var(--care-line);
            border-left: 0;
        }

        .page-analyse-radio .care-form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 420px) {
        .page-analyse-radio .exam-summary-grid {
            grid-template-columns: 1fr;
        }

        .page-analyse-radio .patient-summary {
            grid-template-columns: 1fr;
        }

        .page-analyse-radio .patient-summary__identity,
        .page-analyse-radio .patient-summary__rate {
            grid-column: 1;
        }
    }

    .page-analyse-radio-heading {
        min-height: 94px;
        margin-bottom: 14px;
        padding: 18px 22px;
        border: 1px solid #dce8f8;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 65, 114, 0.06);
    }

    .page-analyse-radio-heading__title {
        color: #17243b;
        font-size: clamp(1.15rem, 1.8vw, 1.45rem);
    }

    .page-analyse-radio-heading__icon {
        border: 0;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
    }

    .page-analyse-radio-heading__note {
        margin: 3px 0 0 62px;
        color: #64748b;
        font-size: 0.82rem;
    }

    .page-analyse-radio-heading__step {
        border-color: #d7e5f6;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .page-analyse-radio-heading__change-insured,
    .page-analyse-radio-heading__change-insured:hover,
    .page-analyse-radio-heading__change-insured:focus-visible {
        border-color: #d7e5f6;
        background: #fff;
        color: #1d4ed8;
    }

    .analysis-workflow {
        margin-bottom: 16px;
    }

    .analysis-workflow__steps {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .analysis-workflow__step {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
        padding: 10px 13px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #f8fafc;
        color: #738095;
        font-size: 0.76rem;
        font-weight: 650;
    }

    .analysis-workflow__number {
        display: grid;
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        place-items: center;
        border-radius: 8px;
        background: #e8edf4;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 800;
    }

    .analysis-workflow__step.is-complete {
        border-color: #cdebd8;
        background: #f3fbf6;
        color: #26734d;
    }

    .analysis-workflow__step.is-complete .analysis-workflow__number {
        background: #dff4e7;
        color: #16834a;
    }

    .analysis-workflow__step.is-current {
        border-color: #b9d1fb;
        background: #eff6ff;
        color: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.07);
    }

    .analysis-workflow__step.is-current .analysis-workflow__number {
        background: #2563eb;
        color: #fff;
    }

    .analysis-workbench {
        display: grid;
        grid-template-columns: minmax(275px, 0.34fr) minmax(0, 0.66fr);
        align-items: start;
        gap: 18px;
    }

    .analysis-sidebar,
    .analysis-main {
        display: grid;
        min-width: 0;
        gap: 16px;
    }

    .page-analyse-radio .patient-summary {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin: 0;
        padding: 18px;
        border: 1px solid #d7e5f6;
        border-top: 3px solid #2563eb;
        border-left: 1px solid #d7e5f6;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 65, 114, 0.05);
    }

    .page-analyse-radio .patient-summary__identity {
        align-items: flex-start;
        gap: 12px;
    }

    .page-analyse-radio .patient-summary__avatar {
        width: 54px;
        height: 54px;
        flex-basis: 54px;
        border: 2px solid #d7e5f6;
        border-radius: 14px;
    }

    .page-analyse-radio .patient-summary__label,
    .page-analyse-radio .patient-summary__detail span,
    .page-analyse-radio .patient-summary__rate span {
        color: #64748b;
        font-size: 0.62rem;
    }

    .page-analyse-radio .patient-summary__name {
        margin-bottom: 6px;
        font-size: 0.88rem;
    }

    .page-analyse-radio .patient-summary__matricule {
        border-color: #d7e5f6;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .page-analyse-radio .patient-summary__detail {
        min-height: 0;
        padding: 11px 0 0;
        border-top: 1px solid #e6edf5;
        border-left: 0;
    }

    .page-analyse-radio .patient-summary__detail strong {
        font-size: 0.75rem;
    }

    .page-analyse-radio .patient-summary__rate {
        padding: 12px 14px;
        border-color: #cbdcf5;
        background: #eff6ff;
    }

    .page-analyse-radio .patient-summary__rate strong {
        color: #1d4ed8;
        font-size: 1.25rem;
    }

    .analysis-sidebar__heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
        color: #17243b;
        font-size: 0.91rem;
        font-weight: 750;
    }

    .analysis-sidebar__heading i {
        color: #2563eb;
        font-size: 1.1rem;
    }

    .analysis-clinical-card {
        padding: 17px;
        border: 1px solid #dce8f8;
        border-radius: 15px;
        background: #f8fbff;
    }

    .page-analyse-radio .care-form-grid {
        grid-template-columns: 1fr;
        gap: 12px;
        margin: 0;
    }

    .page-analyse-radio .care-form-panel {
        padding: 13px;
        border-color: #e3ebf5;
        border-radius: 12px;
        background: #fff;
    }

    .page-analyse-radio .care-form-panel__title {
        margin-bottom: 10px;
        color: #334155;
        font-size: 0.8rem;
    }

    .page-analyse-radio .care-form-panel__title i {
        width: 27px;
        height: 27px;
        flex-basis: 27px;
        background: #eff6ff;
        color: #2563eb;
    }

    .page-analyse-radio .patient-contact-box .row.card-header,
    .page-analyse-radio .clinical-details-box .row.card-header {
        grid-template-columns: 1fr;
        gap: 7px;
    }

    .page-analyse-radio .form-check strong,
    .page-analyse-radio .section-box label strong {
        font-size: 0.76rem;
    }

    .page-analyse-radio .form-control,
    .page-analyse-radio .form-select,
    .page-analyse-radio .select2-container--default .select2-selection--single {
        min-height: 42px;
        border-color: #d5e0ed;
        border-radius: 8px;
        font-size: 0.85rem;
    }

    .page-analyse-radio .form-control:focus,
    .page-analyse-radio .form-select:focus,
    .page-analyse-radio .select2-container--default.select2-container--focus .select2-selection--single,
    .page-analyse-radio .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .page-analyse-radio .main-card {
        padding: 0;
        border: 1px solid #dce8f8 !important;
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(31, 65, 114, 0.06);
    }

    .page-analyse-radio .main-card > .card-header {
        margin: 0;
        padding: 18px 20px;
        border-bottom: 1px solid #e6edf5;
        border-radius: 16px 16px 0 0;
        background: #f8fbff;
    }

    .page-analyse-radio .care-form-heading__eyebrow {
        color: #2563eb;
        font-size: 0.62rem;
    }

    .page-analyse-radio .care-form-heading__title {
        font-size: 1rem;
    }

    .page-analyse-radio .main-badge {
        padding: 7px 10px;
        border-color: #d7e5f6;
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        font-size: 0.73rem;
    }

    .page-analyse-radio .main-card > .divider,
    .page-analyse-radio .exam-summary-box,
    .page-analyse-radio .exam-items-box {
        margin-right: 20px;
        margin-left: 20px;
    }

    .page-analyse-radio .main-card > .divider {
        margin-top: 20px;
    }

    .page-analyse-radio .divider .divider-text {
        color: #1e3a8a;
        font-size: 0.88rem !important;
    }

    .page-analyse-radio .divider .divider-text::before {
        background: #eff6ff;
        color: #2563eb;
    }

    .page-analyse-radio .divider .divider-text::after {
        background: #bfdbfe;
    }

    .page-analyse-radio .exam-summary-box,
    .page-analyse-radio .exam-items-box {
        margin-bottom: 16px;
        padding: 16px;
        border-color: #dce8f8 !important;
        border-radius: 12px;
        background: #fff !important;
        box-shadow: none;
    }

    .page-analyse-radio .exam-summary-box .select2-selection--single {
        border-color: #cbdcf5;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.06);
    }

    .page-analyse-radio .exam-summary-grid .form-label {
        color: #475569;
        font-size: 0.75rem;
    }

    .page-analyse-radio .exam-items-box {
        background: #f8fbff !important;
    }

    .page-analyse-radio #biologie_info_table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .page-analyse-radio #biologie_info_table thead th {
        border-bottom-color: #d7e5f6;
        background: #eff6ff;
        color: #1e3a8a;
    }

    .page-analyse-radio #biologie_info_table tbody tr {
        background: #fff;
    }

    .page-analyse-radio .invoice-calculations {
        border-color: #cbdcf5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(31, 65, 114, 0.05);
    }

    .page-analyse-radio #valeur_b,
    .page-analyse-radio #valeur_z,
    .page-analyse-radio #valeur_psang,
    .page-analyse-radio #montant_prelevement,
    .page-analyse-radio #montant_total,
    .page-analyse-radio #ticket_moderateur,
    .page-analyse-radio #part_assurance {
        color: #1d4ed8 !important;
    }

    .page-analyse-radio #zone_save {
        margin: 0;
        padding: 14px 0 0;
        border: 0 !important;
        background: transparent;
        box-shadow: none;
    }

    .page-analyse-radio #zone_save .section-box {
        justify-content: flex-end;
        margin: 0;
        padding: 0;
    }

    .page-analyse-radio #zone_save .card-body {
        padding: 0;
    }

    .page-analyse-radio #zone_save button {
        min-height: 46px;
        padding: 0 20px;
        border: 0;
        border-radius: 9px;
        background: linear-gradient(110deg, #2563eb, #1d4ed8);
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.18);
    }

    .page-analyse-radio #zone_facture {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .page-analyse-radio #zone_facture > #biologie_info_table {
        width: 100%;
    }

    .analysis-exam-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        padding-bottom: 13px;
        border-bottom: 1px solid #e6edf5;
    }

    .analysis-exam-intro__eyebrow {
        color: #2563eb;
        font-size: 0.61rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .analysis-exam-intro h3 {
        margin: 3px 0 0;
        color: #17243b;
        font-size: 0.98rem;
        font-weight: 750;
    }

    .analysis-exam-intro p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 0.75rem;
    }

    .analysis-exam-intro__icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 1.1rem;
    }

    .page-analyse-radio .analysis-cost-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(280px, 0.9fr);
        align-items: start;
        gap: 16px;
        margin: 0;
    }

    .analysis-cost-hint {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        max-width: 390px;
        padding: 12px;
        border: 1px solid #d7e5f6;
        border-radius: 10px;
        background: #eff6ff;
        color: #49617e;
        font-size: 0.74rem;
        line-height: 1.5;
    }

    .analysis-cost-hint i {
        flex: 0 0 auto;
        color: #2563eb;
        font-size: 1rem;
    }

    .page-analyse-radio .invoice-calculations {
        justify-self: end;
        width: 100%;
        max-width: 440px;
    }

    .invoice-calculations__heading {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e6edf5;
        color: #17243b;
        font-size: 0.8rem;
    }

    .invoice-calculations__heading small {
        color: #64748b;
        font-size: 0.65rem;
        font-weight: 500;
    }

    .analysis-hidden-data {
        display: none !important;
    }

    .page-analyse-radio .select2-dropdown {
        border-color: #cbdcf5 !important;
    }

    .page-analyse-radio .select2-search--dropdown {
        background: #f8fbff;
    }

    .page-analyse-radio .select2-search--dropdown .select2-search__field:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .page-analyse-radio .analyse-radio-loader {
        background: rgba(23, 36, 59, 0.24);
    }

    .page-analyse-radio .analyse-radio-loader__card {
        border-color: #d7e5f6;
    }

    .page-analyse-radio .analyse-radio-loader__spinner {
        border-color: #dbeafe;
        border-top-color: #2563eb;
        border-right-color: #1d4ed8;
    }

    .page-analyse-radio .page-analyse-radio-heading,
    .page-analyse-radio.clinic-profile .page-analyse-radio-heading {
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 65, 114, 0.06);
    }

    .page-analyse-radio.clinic-profile .page-analyse-radio-heading__step {
        border-color: #d7e5f6;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .page-analyse-radio.clinic-profile .form-control:focus,
    .page-analyse-radio.clinic-profile .form-select:focus,
    .page-analyse-radio.clinic-profile .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .page-analyse-radio.clinic-profile .invoice-calculations,
    .page-analyse-radio.clinic-profile #biologie_info_table thead th {
        border-color: #d7e5f6;
        background: #eff6ff;
    }

    #select2-typeExamen-results .select2-results__option--highlighted[aria-selected],
    [id^="select2-biologie_"][id$="-results"] .select2-results__option--highlighted[aria-selected] {
        background-color: #2563eb !important;
        color: #fff !important;
    }

    #select2-typeExamen-results .select2-results__option[aria-selected="true"],
    [id^="select2-biologie_"][id$="-results"] .select2-results__option[aria-selected="true"] {
        background-color: #eff6ff;
        color: #1d4ed8;
    }

    @media (max-width: 991.98px) {
        .analysis-workbench {
            grid-template-columns: minmax(230px, 0.38fr) minmax(0, 0.62fr);
            gap: 12px;
        }

        .page-analyse-radio .analysis-cost-layout {
            grid-template-columns: 1fr;
        }

        .page-analyse-radio .invoice-calculations {
            justify-self: stretch;
            max-width: none;
        }

        .page-analyse-radio .main-card > .divider,
        .page-analyse-radio .exam-summary-box,
        .page-analyse-radio .exam-items-box {
            margin-right: 14px;
            margin-left: 14px;
        }
    }

    @media (max-width: 767.98px) {
        .page-analyse-radio-heading {
            padding: 16px;
            border-radius: 13px;
        }

        .page-analyse-radio-heading__title {
            font-size: 1.12rem;
        }

        .page-analyse-radio-heading__note {
            margin-left: 0;
        }

        .analysis-workflow__steps {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .analysis-workbench {
            grid-template-columns: 1fr;
        }

        .analysis-sidebar {
            grid-template-columns: 1fr 1fr;
            align-items: start;
        }

        .analysis-sidebar__heading {
            grid-column: 1 / -1;
            margin-bottom: 0;
        }

        .page-analyse-radio .patient-summary,
        .analysis-clinical-card {
            height: 100%;
        }

        .page-analyse-radio .main-card > .card-header {
            padding: 14px;
        }

        .page-analyse-radio .main-card > .divider,
        .page-analyse-radio .exam-summary-box,
        .page-analyse-radio .exam-items-box {
            margin-right: 10px;
            margin-left: 10px;
        }
    }

    @media (max-width: 575.98px) {
        .analysis-sidebar {
            grid-template-columns: 1fr;
        }

        .page-analyse-radio .main-card > .card-header {
            align-items: flex-start;
        }

        .page-analyse-radio .exam-summary-grid {
            grid-template-columns: 1fr 1fr;
        }

        .page-analyse-radio .exam-summary-grid > :first-child {
            grid-column: 1 / -1;
        }

        .analysis-cost-hint {
            max-width: none;
        }

        .page-analyse-radio #zone_save .section-box {
            justify-content: stretch;
        }

        .page-analyse-radio #zone_save button {
            width: 100%;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-analyse-radio @if(session()->get('userdata')['user_profil'] == '13') clinic-profile @endif">


    <nav class="analysis-workflow" aria-label="Étapes de la demande">
        <ol class="analysis-workflow__steps">
            <li class="analysis-workflow__step is-complete"><span class="analysis-workflow__number"><i class="ti ti-check" aria-hidden="true"></i></span><span>Dossier assuré</span></li>
            <li class="analysis-workflow__step is-current" aria-current="step"><span class="analysis-workflow__number">02</span><span>Prescription des examens</span></li>
            <li class="analysis-workflow__step"><span class="analysis-workflow__number">03</span><span>Vérification et envoi</span></li>
        </ol>
    </nav>

    <div class="analysis-workbench">
        <aside class="analysis-sidebar">
            <section class="patient-summary" aria-label="Résumé du dossier assuré">
                <div class="patient-summary__identity">
                    <img class="patient-summary__avatar" src="{{$image_link}}" alt="Photo de {{$infos_assure->nomassure}}">
                    <div>
                        <span class="patient-summary__label">Dossier patient</span>
                        <h2 class="patient-summary__name">{{$infos_assure->nomassure}}</h2>
                        <span id="matricule_info_display" class="patient-summary__matricule" data-matricule="{{$infos_assure->matricule}}">
                            {{ $infos_assure->matricule }}
                        </span>
                    </div>
                </div>
                <div class="patient-summary__detail">
                    <span>Assuré(e) principal(e)</span>
                    <strong>{{$infos_adherent_principal->nomassure}}</strong>
                </div>
                <div class="patient-summary__detail">
                    <span>Nom du patient</span>
                    <strong>{{$infosAssureHabilite->nomassure}}</strong>
                </div>
                <div class="patient-summary__rate">
                    <span>Taux appliqué</span>
                    <strong>{{ $tauxApplique }}%</strong>
                    <small>Biologie &amp; imagerie</small>
                </div>
            </section>

            <section class="analysis-clinical-card" aria-labelledby="analysis-clinical-title">
                <h2 id="analysis-clinical-title" class="analysis-sidebar__heading"><i class="ti ti-notes" aria-hidden="true"></i> Informations cliniques</h2>
                <div class="care-form-grid">
                    <section class="care-form-panel">
                        <h3 class="care-form-panel__title"><i class="ti ti-phone" aria-hidden="true"></i> Contact patient</h3>
                        <div class="section-box patient-contact-box">
                            <div class="row card-header">
                                <label for="contact_patient" class="form-check col-md-4 col-form-label"><strong>Contact du patient * :</strong></label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" value="" id="contact_patient" placeholder="Saisir le contact du patient" maxlength="10" onkeypress="return activate_number(event);">
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="care-form-panel">
                        <h3 class="care-form-panel__title"><i class="ti ti-stethoscope" aria-hidden="true"></i> Prescription médicale</h3>
                        <div class="section-box clinical-details-box">
                            <div class="row card-header">
                                <label for="renseignement_clinique" class="form-check col-md-4 col-form-label"><strong>Renseignement clinique * :</strong></label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" value="" id="renseignement_clinique" placeholder="Saisir le renseignement clinique" autocomplete="off">
                                </div>
                                <label for="medecin" class="form-check col-md-4 col-form-label"><strong>Nom &amp; Prénoms du médecin * :</strong></label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" value="" id="medecin" placeholder="Saisir le nom &amp; Prénoms du médecin" autocomplete="off">
                                </div>
                                <label for="specialite_medecin" class="form-check col-md-4 col-form-label"><strong>Spécialité du médecin * :</strong></label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" value="" id="specialite_medecin" placeholder="Saisir la spécialité du médecin" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </section>
        </aside>

        <div class="analysis-main">
            <div class="card section-card main-card">
                <div class="card-header care-form-heading">
                    <div>
                        <span class="care-form-heading__eyebrow">Étape 02 · Prescription</span>
                        <h2 class="care-form-heading__title">Composer les examens</h2>
                    </div>
                    <span class="badge rounded-pill main-badge">Tarif appliqué : {{ strtoupper($tarificationA) }}</span>
                </div>
                <div class="divider divider-dashed">
                    <div class="divider-text"><strong>Définir la cotation</strong></div>
                </div>
                <div class="section-box exam-summary-box">
                    <div class="row card-header exam-summary-grid">
                        <div class="fw-medium col-md-6">
                            <label for="typeExamen" class="form-label col-form-label"><strong>Type d'examen</strong></label>
                            <select id="typeExamen" onchange="SelectListExamen();" class="select2 form-select form-select-lg">
                                <option value=""></option>
                                <option value="biologie">Analyse / Biologie</option>
                                <option value="imagerie">Radio (A cotation) / Imagerie (Sans cotation)</option>
                            </select>
                        </div>
                        <div class="fw-medium col-md-2">
                            <label for="valeur_b" class="form-label col-form-label"><strong>Valeur du B</strong></label>
                            <input class="form-control" type="text" value="" id="valeur_b" disabled>
                        </div>
                        <div class="fw-medium col-md-2">
                            <label for="valeur_z" class="form-label col-form-label"><strong>Valeur du Z</strong></label>
                            <input class="form-control" type="text" value="" id="valeur_z" disabled>
                        </div>
                        <div class="fw-medium col-md-2">
                            <label for="valeur_psang" class="form-label col-form-label"><strong>Prélèvement</strong></label>
                            <input class="form-control" type="text" value="" id="valeur_psang" disabled>
                            <input class="form-control" type="hidden" value="" id="difference_montant_psang" disabled>
                        </div>
                    </div>
                </div>

                <section class="section-box exam-items-box" aria-label="Examens sélectionnés">
                    <div class="analysis-exam-intro">
                        <div>
                            <span class="analysis-exam-intro__eyebrow">Votre prescription</span>
                            <h3>Examens à réaliser</h3>
                            <p>Ajoutez les actes prescrits et contrôlez leur coût avant l’envoi.</p>
                        </div>
                        <span class="analysis-exam-intro__icon"><i class="ti ti-flask-2" aria-hidden="true"></i></span>
                    </div>
                    <div class="row card-header" id="zone_facture">
                        <table class="table" id="biologie_info_table">
                            <thead>
                                <tr>
                                    <th style="width:60%"><strong>Dénomination</strong></th>
                                    <th style="width:10%"><strong>Cotation</strong></th>
                                    <th style="width:20%"><strong>Montant</strong></th>
                                    <th style="width:10%"><button type="button" id="add_row_biologie" class="btn btn-primary btn-icon-compact" title="Ajouter"><i class="ti ti-plus"></i></button></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        <div class="row analysis-cost-layout">
                            <div class="analysis-cost-hint">
                                <i class="ti ti-info-circle" aria-hidden="true"></i>
                                <span>La répartition est recalculée à chaque ajout ou retrait d’examen.</span>
                            </div>
                            <div class="invoice-calculations">
                                <div class="invoice-calculations__heading">
                                    <strong>Répartition financière</strong>
                                    <small>Calculée automatiquement</small>
                                </div>
                                <div class="mb-3 row zone_prelevement">
                                    <label for="montant_prelevement" class="col-md-6 col-form-label"><strong>Montant prélèvement</strong></label>
                                    <div class="col-md-6">
                                        <input class="form-control" type="text" id="montant_prelevement" name="montant_prelevement" disabled autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-12 mb-md-0 mb-3 zone_prelevement"><hr class="my-3 mx-n4"></div>
                                <div class="mb-3 row">
                                    <label for="montant_total" class="col-md-6 col-form-label"><strong>Montant total</strong></label>
                                    <div class="col-md-6">
                                        <input class="form-control" id="montant_total" name="montant_total" disabled autocomplete="off">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="ticket_moderateur" class="col-md-6 col-form-label"><strong>Ticket Modérateur</strong></label>
                                    <div class="col-md-6">
                                        <input class="form-control" type="text" id="ticket_moderateur" name="ticket_moderateur" disabled autocomplete="off">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="part_assurance" class="col-md-6 col-form-label"><strong>Part Assurance</strong></label>
                                    <div class="col-md-6">
                                        <input class="form-control" type="text" id="part_assurance" name="part_assurance" disabled autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="div_msg_payer_difference_montant"></div>
                </section>
            </div>

            <div class="card section-card" id="zone_save">
                <div class="section-box">
                    <div class="card-body">
                        <div style="text-align: center;">
                            <button onclick="saveDemandeBiologieImagerie();" type="button" class="btn btn-primary waves-effect waves-light">Envoyer la demande <i class="ti ti-send me-1"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="analysis-hidden-data" aria-hidden="true">
        <input type="hidden" id="matricule" value="{{$infos_assure->matricule}}">
        <input type="hidden" id="taux_couverture" value="{{$tauxApplique}}">
        <input type="hidden" id="choix" value="">
        <input type="hidden" id="codePresta" value="{{$codePrestataire}}">
        <input type="hidden" id="typeTarifAssure" value="{{$typeTarif}}">
        <input type="hidden" id="codeProduit" value="{{$codeProduit}}">
        <input type="hidden" id="payerDifference" value="">
        <input type="hidden" id="prelevement" value="{{ $valeur_psang }}">
        <input type="hidden" id="differencePrelevement" value="{{ $differencePrelevement }}">
        <input type="hidden" id="familleExamen" value="">
    </div>
</div>
<div id="div_retour_envoi"></div>
<div id="retour_verif"></div>

<!-- Page JS -->
<script src="/thm/assets/js/forms-selects.js?v={{ time() }}"></script>
<script src="/thm/assets/js/demande_examens.js?v={{ time() }}"></script>

<script>
    $('#contact_patient').focus();
</script>
