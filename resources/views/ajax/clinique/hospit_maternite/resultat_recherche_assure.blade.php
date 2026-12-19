<?php use App\Models\All_model; $all_model = new All_model(); $i = 0;?>
<style>
    .request-success-popup {
        padding: 28px 30px 24px;
        border-top: 5px solid #2563eb;
        border-radius: 22px;
        box-shadow: 0 24px 70px rgba(36, 40, 49, 0.2);
    }

    .request-success-popup .swal2-title {
        color: #242831;
        font-size: 1.4rem;
        font-weight: 750;
    }

    .request-success-popup .swal2-html-container {
        color: #64707d;
        font-size: 0.96rem;
        line-height: 1.7;
    }

    .request-success-button {
        padding: 11px 20px !important;
        border-radius: 10px !important;
        background: linear-gradient(110deg, #2563eb, #1d4ed8) !important;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.2) !important;
        font-weight: 700 !important;
    }

    .page-hospit {
        --care-primary: #d71920;
        --care-primary-dark: #a90f16;
        --care-mint: #fff1f1;
        --care-line: #f0d7d8;
        --care-ink: #303844;
        --care-muted: #727d89;
        --care-bg: #fbf8f8;
        --care-gold: #e7a5a8;
        max-width: 1540px;
        padding: 24px clamp(14px, 2.4vw, 36px) 48px !important;
        color: var(--care-ink);
    }

    .page-hospit #div_retour_demande_envoyee {
        min-width: 0;
    }

    .page-hospit .col-xl-8,
    .page-hospit .col-xl-4,
    .page-hospit .col-xl-8 > .col-xl-12 {
        min-width: 0;
    }

    .page-hospit .section-card {
        width: 100%;
        max-width: 100%;
    }

    .page-hospit-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin: 0 0 18px;
        padding: 20px 24px;
        border: 1px solid var(--care-line);
        border-radius: 18px;
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
    }

    .page-hospit-heading__title {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0;
        color: #fff;
        font-size: clamp(1.2rem, 2vw, 1.65rem);
        font-weight: 750;
    }

    .page-hospit-heading__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 1.4rem;
    }

    .page-hospit-heading__note {
        margin: 4px 0 0 62px;
        color: rgba(255, 255, 255, 0.76);
        font-size: 0.9rem;
    }

    .page-hospit-heading__step {
        padding: 9px 13px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .page-hospit .section-card {
        background: #fff;
        border: 1px solid var(--care-line) !important;
        border-radius: 20px;
        box-shadow: 0 14px 40px rgba(106, 20, 26, 0.08);
        overflow: hidden;
    }

    .page-hospit .col-xl-8 .section-card {
        overflow: visible;
        border: 0 !important;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
        counter-reset: care-section;
    }

    .page-hospit .col-xl-8 > .col-xl-12 {
        padding: 0;
    }

    .page-hospit .section-card > .card-header {
        padding: 0 0 14px;
        background: transparent;
        text-align: left !important;
    }

    .page-hospit .section-card > .card-header center {
        text-align: left;
    }

    .page-hospit .section-card > .card-header .badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid var(--care-line);
        border-radius: 999px;
        background: var(--care-mint) !important;
        color: var(--care-primary-dark) !important;
        box-shadow: none !important;
        font-size: 0.9rem !important;
        font-weight: 700;
    }

    .page-hospit #badge_nom_presta {
        height: 0;
        margin: 0 !important;
    }

    .page-hospit .section-box {
        width: auto !important;
        margin: 0 0 14px;
        padding: 18px;
        border: 1px solid #e6ece8 !important;
        border-radius: 16px;
        background: #fff !important;
        box-shadow: 0 6px 18px rgba(38, 67, 59, 0.045);
    }

    .page-hospit .section-box .row.card-header {
        align-items: center;
        row-gap: 10px;
        padding: 0;
    }

    .page-hospit .patient-contact-box .row.card-header,
    .page-hospit .clinical-details-box .row.card-header {
        display: grid;
        grid-template-columns: minmax(170px, 0.7fr) minmax(0, 1.6fr);
        gap: 12px 18px;
        margin: 0;
    }

    .page-hospit .patient-contact-box .row.card-header > *,
    .page-hospit .clinical-details-box .row.card-header > * {
        width: auto;
        max-width: none;
        flex: initial;
        padding: 0;
    }

    .page-hospit .patient-contact-box label,
    .page-hospit .clinical-details-box label {
        align-self: center;
    }

    .page-hospit .form-check.col-form-label {
        margin: 0;
        padding: 0;
    }

    .page-hospit .form-check strong,
    .page-hospit .section-box label strong {
        color: var(--care-ink);
        font-size: 0.88rem;
        font-weight: 650;
    }

    .page-hospit .form-control,
    .page-hospit .form-select {
        min-height: 46px;
        border: 1px solid var(--care-line);
        border-radius: 10px;
        background-color: #fff;
        color: var(--care-ink);
        box-shadow: none;
        font-size: 0.94rem;
    }

    .page-hospit .form-control::placeholder {
        color: #9a8d8e;
    }

    .page-hospit .form-control:focus,
    .page-hospit .form-select:focus {
        border-color: var(--care-primary);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.11);
    }

    .page-hospit .divider {
        margin: 22px 0 10px;
        text-align: left;
        counter-increment: care-section;
    }

    .page-hospit .divider .divider-text {
        display: inline-flex;
        align-items: center;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--care-primary-dark);
        font-size: 0.98rem !important;
        font-weight: 750;
        letter-spacing: 0;
    }

    .page-hospit .divider .divider-text::after {
        width: 34px;
        height: 2px;
        margin-left: 12px;
        background: var(--care-gold);
        content: "";
    }

    .page-hospit .divider .divider-text::before {
        display: grid;
        width: 25px;
        height: 25px;
        margin-right: 9px;
        place-items: center;
        border-radius: 8px;
        background: #fff1f1;
        color: var(--care-primary);
        content: counter(care-section);
        font-size: 0.76rem;
        font-weight: 800;
    }

    .page-hospit .divider-dashed::before {
        display: none;
    }

    .page-hospit .divider .divider-text strong {
        font-weight: 750;
    }

    .page-hospit .switch {
        position: relative;
        display: flex;
        align-items: stretch;
        min-height: 68px;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        cursor: pointer;
    }

    .page-hospit .switch-input {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        margin: 0 !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        opacity: 0 !important;
        pointer-events: none;
    }

    .page-hospit .switch:focus-within .switch-label {
        outline: 3px solid rgba(215, 25, 32, 0.2);
        outline-offset: 2px;
    }

    .page-hospit .switch-label {
        position: relative;
        display: flex;
        flex: 1;
        align-items: center;
        width: 100%;
        min-height: 68px;
        padding: 14px 46px 14px 16px;
        border: 1px solid var(--care-line);
        border-radius: 12px;
        background: #fff;
        color: var(--care-ink);
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.35;
        transition: border-color 160ms ease, background 160ms ease, box-shadow 160ms ease;
    }

    .page-hospit .switch-label::after {
        position: absolute;
        top: 50%;
        right: 15px;
        display: grid;
        width: 20px;
        height: 20px;
        place-items: center;
        transform: translateY(-50%);
        border: 1.5px solid #d8c8c9;
        border-radius: 50%;
        background: #fff;
        color: transparent;
        content: "";
        font-size: 12px;
        font-weight: 800;
        transition: background 160ms ease, border-color 160ms ease;
    }

    .page-hospit .switch-input:checked ~ .switch-label {
        border-color: #d71920;
        background: #fff1f1;
        box-shadow: 0 4px 12px rgba(215, 25, 32, 0.09);
        color: var(--care-primary-dark);
    }

    .page-hospit .switch-input:checked ~ .switch-label::after {
        border-color: var(--care-primary);
        background: var(--care-primary);
        color: #fff;
        content: "✓";
    }

    .page-hospit .switch-toggle-slider {
        display: none !important;
    }

    .page-hospit .class_slide_nature,
    .page-hospit #div_type_pch > .row.card-header {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin: 0;
    }

    .page-hospit .class_slide_nature > .form-check,
    .page-hospit #div_type_pch > .row.card-header > .form-check {
        width: auto;
        max-width: none;
        flex: initial;
    }

    .page-hospit #div_type_pch > .row.card-header {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }

    .page-hospit #div_btn_recherche {
        display: flex;
        justify-content: center;
        width: auto !important;
        margin: 18px 0 0;
        padding: 16px !important;
        border: 0 !important;
        border-radius: 14px;
        background: var(--care-bg) !important;
    }

    .page-hospit #div_btn_recherche br {
        display: none;
    }

    .page-hospit #div_btn_recherche button {
        min-height: 48px;
        padding: 0 24px;
        border: 0;
        border-radius: 10px;
        background: var(--care-primary) !important;
        box-shadow: 0 8px 18px rgba(169, 15, 22, 0.2) !important;
        color: #fff;
        font-weight: 700;
        transition: transform 160ms ease, background 160ms ease;
    }

    .page-hospit #div_btn_recherche button:hover {
        transform: translateY(-1px);
        background: var(--care-primary-dark) !important;
    }

    .page-hospit .col-xl-4 .section-card {
        position: sticky;
        top: 20px;
    }

    .page-hospit .customer-avatar-section {
        padding: 16px 12px 10px;
        border-radius: 15px;
        background: linear-gradient(180deg, #fff1f1, #fff);
    }

    .page-hospit .customer-avatar-section img {
        width: 150px;
        height: 150px;
        border: 4px solid #fff !important;
        border-radius: 22px !important;
        object-fit: cover;
        box-shadow: 0 8px 24px rgba(106, 20, 26, 0.13) !important;
    }

    @media (max-width: 1199.98px) {
        .page-hospit #div_retour_demande_envoyee > .col-xl-8,
        .page-hospit #div_retour_demande_envoyee > .col-xl-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .page-hospit .col-xl-4 .section-card {
            position: static;
        }
    }

    .page-hospit .customer-info h4 {
        color: var(--care-ink);
        font-size: 1.18rem;
        line-height: 1.5;
    }

    .page-hospit .customer-info h4 span {
        display: inline-block;
        margin-bottom: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        background: #f7f0e5;
        color: #906331 !important;
        font-size: 0.78rem;
        letter-spacing: 0.06em;
    }

    .page-hospit .info-container {
        margin-top: 20px;
    }

    .page-hospit .info-container small {
        color: var(--care-primary) !important;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.1em;
    }

    .page-hospit .info-container ul {
        margin: 0;
    }

    .page-hospit .info-container li {
        margin-bottom: 0 !important;
        padding: 12px 0;
        border-bottom: 1px solid #e8eeea;
    }

    .page-hospit .info-container li:last-child {
        border-bottom: 0;
    }

    .page-hospit .info-container .row {
        margin: 0;
        row-gap: 4px;
    }

    .page-hospit .info-container .row > [class*="col-"] {
        padding: 0 6px;
        word-break: break-word;
        color: var(--care-muted);
        font-size: 0.85rem;
    }

    .page-hospit .info-container .row strong {
        color: var(--care-ink);
        font-weight: 650;
    }

    .page-hospit .bg-gradient-primary {
        border: 0;
        border-radius: 18px;
        background: linear-gradient(110deg, #d71920, #a90f16) !important;
        box-shadow: 0 14px 32px rgba(169, 15, 22, 0.18);
        overflow: hidden;
    }

    .page-hospit .bg-gradient-primary .btn-white {
        border: 0;
        border-radius: 9px;
        color: var(--care-primary) !important;
        font-weight: 700;
    }

    .page-hospit.clinic-profile {
        --care-primary: #d71920;
        --care-primary-dark: #a90f16;
        --care-mint: #fff1f1;
        --care-line: #f0d7d8;
        --care-ink: #303844;
        --care-muted: #727d89;
        --care-bg: #fbf8f8;
        --care-gold: #e7a5a8;
    }

    .page-hospit.clinic-profile .page-hospit-heading {
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
    }

    .page-hospit.clinic-profile .page-hospit-heading__step {
        border-color: rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .page-hospit.clinic-profile .section-card {
        box-shadow: 0 14px 40px rgba(106, 20, 26, 0.08);
    }

    .page-hospit.clinic-profile .section-box {
        border-color: #f0d7d8 !important;
    }

    .page-hospit.clinic-profile .form-control:focus,
    .page-hospit.clinic-profile .form-select:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.12);
    }

    .page-hospit.clinic-profile .switch-input:checked ~ .switch-label {
        border-color: #d71920;
        background: #fff1f1;
        box-shadow: 0 4px 12px rgba(215, 25, 32, 0.09);
    }

    .page-hospit.clinic-profile .switch:focus-within .switch-label {
        outline-color: rgba(215, 25, 32, 0.22);
    }

    .page-hospit.clinic-profile .divider .divider-text::before {
        background: #fff1f1;
    }

    .page-hospit.clinic-profile .customer-avatar-section {
        background: linear-gradient(180deg, #fff1f1, #fff);
    }

    .page-hospit.clinic-profile .customer-avatar-section img {
        box-shadow: 0 8px 24px rgba(106, 20, 26, 0.13) !important;
    }

    .page-hospit.clinic-profile .bg-gradient-primary {
        background: linear-gradient(110deg, #d71920, #a90f16) !important;
        box-shadow: 0 14px 32px rgba(169, 15, 22, 0.18);
    }

    @media (max-width: 767.98px) {
        .page-hospit {
            padding: 14px 10px 30px !important;
        }

        .page-hospit .section-box {
            padding: 12px;
        }

        .page-hospit .form-check.col-form-label {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .page-hospit .col-xl-4 .section-card {
            position: static;
        }

        .page-hospit-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .page-hospit-heading__note {
            margin-left: 0;
        }

        .page-hospit .class_slide_nature,
        .page-hospit #div_type_pch > .row.card-header {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .page-hospit .patient-contact-box .row.card-header,
        .page-hospit .clinical-details-box .row.card-header {
            grid-template-columns: 1fr;
            gap: 8px;
        }
    }

    @media (max-width: 420px) {
        .page-hospit .class_slide_nature,
        .page-hospit #div_type_pch > .row.card-header {
            grid-template-columns: 1fr;
        }
    }

    .page-hospit .page-hospit-heading {
        position: relative;
        align-items: flex-start;
        overflow: hidden;
        padding: 26px clamp(18px, 3vw, 36px);
        border: 0;
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
        box-shadow: 0 16px 36px rgba(106, 20, 26, 0.16);
    }

    .page-hospit .page-hospit-heading::after {
        position: absolute;
        right: 18%;
        bottom: -96px;
        width: 240px;
        height: 240px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .page-hospit .page-hospit-heading__content,
    .page-hospit .page-hospit-heading__meta {
        position: relative;
        z-index: 1;
    }

    .page-hospit .page-hospit-heading__title {
        color: #fff;
    }

    .page-hospit .page-hospit-heading__icon {
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .page-hospit .page-hospit-heading__note {
        color: rgba(255, 255, 255, 0.75);
    }

    .page-hospit .page-hospit-heading__meta {
        display: flex;
        align-items: flex-end;
        flex-direction: column;
        gap: 10px;
    }

    .page-hospit .change-insured-button {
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
        text-decoration: none;
        white-space: nowrap;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .page-hospit .change-insured-button:hover,
    .page-hospit .change-insured-button:focus-visible {
        border-color: rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
    }

    .page-hospit .page-hospit-heading__step,
    .page-hospit .page-hospit-heading__provider {
        display: inline-flex;
        align-items: center;
        padding: 9px 13px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.09);
        color: #fff;
        font-size: 0.82rem;
        font-weight: 700;
        text-align: right;
    }

    .page-hospit .page-hospit-heading__provider {
        color: rgba(255, 255, 255, 0.78);
        font-weight: 600;
    }

    .page-hospit.clinic-profile .page-hospit-heading {
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
    }

    .page-hospit.clinic-profile .page-hospit-heading__step,
    .page-hospit.clinic-profile .page-hospit-heading__provider {
        border-color: rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.09);
        color: #fff;
    }

    .page-hospit .patient-summary {
        display: grid;
        grid-template-columns: minmax(230px, 1.55fr) repeat(4, minmax(110px, 1fr));
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
        padding: 18px 20px;
        border: 1px solid var(--care-line);
        border-left: 5px solid var(--care-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(106, 20, 26, 0.05);
    }

    .page-hospit .patient-summary__identity {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 13px;
    }

    .page-hospit .patient-summary__avatar {
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        border: 3px solid var(--care-mint);
        border-radius: 17px;
        object-fit: cover;
    }

    .page-hospit .patient-summary__person {
        min-width: 0;
    }

    .page-hospit .patient-summary__label,
    .page-hospit .patient-summary__detail span {
        display: block;
        margin-bottom: 4px;
        color: var(--care-muted);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .page-hospit .patient-summary__name {
        margin: 0 0 7px;
        color: var(--care-ink);
        font-size: 0.96rem;
        font-weight: 760;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .page-hospit .patient-summary__matricule {
        display: inline-flex;
        max-width: 100%;
        padding: 4px 9px;
        border: 1px solid var(--care-line);
        border-radius: 999px;
        background: var(--care-mint);
        color: var(--care-primary-dark);
        font-size: 0.7rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .page-hospit .patient-summary__detail {
        min-height: 44px;
        padding-left: 13px;
        border-left: 1px solid var(--care-line);
    }

    .page-hospit .patient-summary__detail strong {
        display: block;
        color: var(--care-ink);
        font-size: 0.77rem;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .page-hospit .request-card {
        padding: clamp(16px, 2.4vw, 30px);
        border: 1px solid var(--care-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 14px 40px rgba(106, 20, 26, 0.07);
    }

    .page-hospit .request-card__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--care-line);
    }

    .page-hospit .request-card__eyebrow {
        display: block;
        margin-bottom: 4px;
        color: var(--care-primary);
        font-size: 0.67rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .page-hospit .request-card__title {
        margin: 0;
        color: var(--care-ink);
        font-size: 1.15rem;
        font-weight: 760;
    }

    .page-hospit .request-card__note {
        margin: 5px 0 0;
        color: var(--care-muted);
        font-size: 0.84rem;
    }

    .page-hospit .request-card__required {
        padding: 8px 11px;
        border: 1px solid var(--care-line);
        border-radius: 999px;
        background: var(--care-bg);
        color: var(--care-muted);
        font-size: 0.74rem;
        white-space: nowrap;
    }

    .page-hospit .request-card__required span,
    .page-hospit .request-choice-box h3 span,
    .page-hospit .clinical-field label span,
    .page-hospit .patient-contact-box label span {
        color: var(--care-primary);
    }

    .page-hospit #badge_nom_presta {
        height: 0;
        margin: 0 !important;
    }

    .page-hospit .request-intro-grid {
        display: grid;
        grid-template-columns: minmax(230px, 0.8fr) minmax(0, 1.8fr);
        align-items: stretch;
        gap: 16px;
    }

    .page-hospit .patient-contact-box,
    .page-hospit .request-choice-box {
        margin: 0;
        padding: 18px;
    }

    .page-hospit .patient-contact-box label,
    .page-hospit .clinical-field label {
        display: block;
        margin: 0 0 7px;
        color: var(--care-ink);
        font-size: 0.86rem;
    }

    .page-hospit .patient-contact-box small,
    .page-hospit .clinical-field small {
        display: block;
        margin-top: 6px;
        color: var(--care-muted);
        font-size: 0.74rem;
    }

    .page-hospit .section-heading {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 14px;
    }

    .page-hospit .section-heading__step {
        display: inline-flex;
        min-width: 58px;
        justify-content: center;
        padding: 5px 8px;
        border-radius: 999px;
        background: var(--care-mint);
        color: var(--care-primary-dark);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .page-hospit .section-heading h3 {
        margin: 0;
        color: var(--care-ink);
        font-size: 0.98rem;
        font-weight: 750;
    }

    .page-hospit .section-heading p {
        margin: 4px 0 0;
        color: var(--care-muted);
        font-size: 0.8rem;
    }

    .page-hospit .request-choice-box .section-heading {
        margin-bottom: 12px;
    }

    .page-hospit .class_slide_nature {
        gap: 9px;
    }

    .page-hospit .class_slide_nature > .form-check {
        margin: 0;
    }

    .page-hospit .type-choice-section,
    .page-hospit .request-clinical-section {
        margin-top: 22px;
    }

    .page-hospit #div_type_pch {
        margin: 0;
    }

    .page-hospit #div_type_pch > .row.card-header {
        gap: 10px;
    }

    .page-hospit .clinical-details-box {
        margin: 0;
        padding: 20px;
    }

    .page-hospit .clinical-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px 20px;
    }

    .page-hospit .clinical-field {
        min-width: 0;
    }

    .page-hospit .clinical-field--wide {
        grid-column: 1 / -1;
    }

    .page-hospit #div_btn_recherche {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 20px 0 0;
        padding: 16px 0 0 !important;
        border-top: 1px solid var(--care-line) !important;
        background: transparent !important;
    }

    .page-hospit .submit-note {
        color: var(--care-muted);
        font-size: 0.78rem;
    }

    .page-hospit #div_btn_recherche button {
        min-height: 48px;
        padding: 0 22px;
        border: 0;
        border-radius: 10px;
        background: var(--care-primary) !important;
        box-shadow: 0 8px 18px rgba(169, 15, 22, 0.2) !important;
        color: #fff;
        font-weight: 700;
        transition: transform 160ms ease, background 160ms ease;
    }

    .page-hospit #div_btn_recherche button:hover {
        transform: translateY(-1px);
        background: var(--care-primary-dark) !important;
    }

    .page-hospit.clinic-profile #div_btn_recherche button {
        box-shadow: 0 8px 18px rgba(169, 15, 22, 0.2) !important;
    }

    @media (max-width: 1199.98px) {
        .page-hospit .patient-summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .page-hospit .patient-summary__identity {
            grid-column: 1 / -1;
        }

        .page-hospit .patient-summary__detail:nth-child(2) {
            padding-left: 0;
            border-left: 0;
        }
    }

    @media (max-width: 767.98px) {
        .page-hospit .page-hospit-heading {
            flex-direction: column;
            gap: 18px;
            padding: 20px;
        }

        .page-hospit .page-hospit-heading__note {
            margin-left: 0;
        }

        .page-hospit .page-hospit-heading__meta {
            align-items: flex-start;
        }

        .page-hospit .patient-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            padding: 15px;
        }

        .page-hospit .patient-summary__identity {
            grid-column: 1 / -1;
        }

        .page-hospit .patient-summary__detail:nth-child(2),
        .page-hospit .patient-summary__detail:nth-child(4) {
            padding-left: 0;
            border-left: 0;
        }

        .page-hospit .request-intro-grid {
            grid-template-columns: 1fr;
        }

        .page-hospit .clinical-details-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .page-hospit .clinical-field--wide {
            grid-column: auto;
        }

        .page-hospit #div_btn_recherche {
            align-items: stretch;
            flex-direction: column;
        }

        .page-hospit #div_btn_recherche button {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .page-hospit .patient-summary {
            grid-template-columns: 1fr;
        }

        .page-hospit .patient-summary__detail,
        .page-hospit .patient-summary__detail:nth-child(n) {
            min-height: 0;
            padding: 10px 0 0;
            border-top: 1px solid var(--care-line);
            border-left: 0;
        }

        .page-hospit .request-card__header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-hospit .page-hospit-heading__title {
            align-items: flex-start;
        }

        .page-hospit .page-hospit-heading__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
            font-size: 1.2rem;
        }
    }

    .page-hospit .request-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(280px, 350px);
        align-items: start;
        gap: 18px;
    }

    .page-hospit .request-layout__form {
        min-width: 0;
    }

    .page-hospit .request-guide {
        position: sticky;
        top: 20px;
        padding: 21px;
        border: 1px solid var(--care-line);
        border-radius: 18px;
        background: linear-gradient(145deg, #fffafa, #fff 70%);
        box-shadow: 0 10px 28px rgba(106, 20, 26, 0.06);
    }

    .page-hospit .request-guide__heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .page-hospit .request-guide__icon {
        display: grid;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        background: var(--care-mint);
        color: var(--care-primary);
        font-size: 1.2rem;
    }

    .page-hospit .request-guide__eyebrow {
        display: block;
        margin-bottom: 3px;
        color: var(--care-primary);
        font-size: 0.67rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .page-hospit .request-guide__title {
        margin: 0;
        color: var(--care-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .page-hospit .request-guide__steps {
        display: grid;
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .page-hospit .request-guide__step {
        position: relative;
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        gap: 11px;
        padding-bottom: 17px;
    }

    .page-hospit .request-guide__step:last-child {
        padding-bottom: 0;
    }

    .page-hospit .request-guide__step:not(:last-child)::after {
        position: absolute;
        top: 31px;
        bottom: 3px;
        left: 14px;
        width: 1px;
        background: var(--care-line);
        content: "";
    }

    .page-hospit .request-guide__number {
        position: relative;
        z-index: 1;
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border: 1px solid var(--care-line);
        border-radius: 50%;
        background: #fff;
        color: var(--care-primary-dark);
        font-size: 0.72rem;
        font-weight: 800;
    }

    .page-hospit .request-guide__step strong {
        display: block;
        margin: 1px 0 3px;
        color: var(--care-ink);
        font-size: 0.82rem;
    }

    .page-hospit .request-guide__step p {
        margin: 0;
        color: var(--care-muted);
        font-size: 0.76rem;
        line-height: 1.5;
    }

    .page-hospit .request-guide__note {
        margin: 18px 0 0;
        padding: 11px 12px;
        border-radius: 10px;
        background: var(--care-mint);
        color: var(--care-primary-dark);
        font-size: 0.76rem;
        line-height: 1.5;
    }

    .page-hospit .request-guide__note i {
        margin-right: 5px;
    }

    @media (max-width: 1199.98px) {
        .page-hospit .request-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .page-hospit .request-guide {
            position: static;
        }
    }

    .page-hospit.admission-workspace {
        --admission-blue: #2563eb;
        --admission-blue-dark: #1d4ed8;
        --admission-blue-soft: #eff6ff;
        --admission-line: #dbe6f5;
        --admission-ink: #172b4d;
        --admission-muted: #687b95;
        max-width: 1480px;
        padding: 28px clamp(14px, 2.5vw, 38px) 52px !important;
        color: var(--admission-ink);
    }

    .page-hospit.admission-workspace .admission-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 18px;
        padding: 0 0 20px;
        border-bottom: 1px solid var(--admission-line);
    }

    .page-hospit.admission-workspace .admission-header__identity {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .page-hospit.admission-workspace .admission-header__icon {
        display: grid;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        place-items: center;
        border-radius: 17px;
        background: var(--admission-blue-soft);
        color: var(--admission-blue);
        font-size: 1.55rem;
    }

    .page-hospit.admission-workspace .admission-header__eyebrow,
    .page-hospit.admission-workspace .patient-record__eyebrow,
    .page-hospit.admission-workspace .admission-form__eyebrow {
        display: block;
        margin: 0 0 5px;
        color: var(--admission-blue);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .page-hospit.admission-workspace .admission-header h1 {
        margin: 0;
        color: var(--admission-ink);
        font-size: clamp(1.35rem, 2.2vw, 1.85rem);
        font-weight: 780;
        letter-spacing: -0.035em;
    }

    .page-hospit.admission-workspace .admission-header__description {
        margin: 5px 0 0;
        color: var(--admission-muted);
        font-size: 0.88rem;
    }

    .page-hospit.admission-workspace .admission-header__actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 0 0 auto;
    }

    .page-hospit.admission-workspace .admission-provider {
        max-width: 260px;
        color: var(--admission-muted);
        font-size: 0.8rem;
        font-weight: 650;
        text-align: right;
    }

    .page-hospit.admission-workspace .admission-change-insured {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        gap: 8px;
        padding: 0 14px;
        border: 1px solid var(--admission-line);
        border-radius: 10px;
        background: #fff;
        color: var(--admission-blue-dark);
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .page-hospit.admission-workspace .admission-change-insured:hover {
        border-color: var(--admission-blue);
        background: var(--admission-blue-soft);
    }

    .page-hospit.admission-workspace .patient-record {
        display: grid;
        grid-template-columns: minmax(260px, 1.7fr) repeat(4, minmax(120px, 1fr));
        align-items: center;
        gap: 18px;
        margin-bottom: 20px;
        padding: 17px 20px;
        border: 1px solid #254f9c;
        border-radius: 16px;
        background: linear-gradient(112deg, #173b78, #2458a7 72%, #2f6bc0);
        color: #fff;
        box-shadow: 0 12px 28px rgba(30, 75, 145, 0.16);
    }

    .page-hospit.admission-workspace .patient-record__identity {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .page-hospit.admission-workspace .patient-record__portrait {
        position: relative;
        display: grid;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        place-items: center;
        overflow: hidden;
        border: 2px solid rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 1.5rem;
    }

    .page-hospit.admission-workspace .patient-record__photo {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .page-hospit.admission-workspace .patient-record__name {
        margin: 0 0 7px;
        color: #fff;
        font-size: 0.94rem;
        font-weight: 750;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .page-hospit.admission-workspace .patient-record__eyebrow {
        margin-bottom: 4px;
        color: #cfe0ff;
        font-size: 0.62rem;
    }

    .page-hospit.admission-workspace .patient-record__matricule {
        display: inline-block;
        padding: 4px 8px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 7px;
        background: rgba(8, 31, 72, 0.22);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .page-hospit.admission-workspace .patient-record__detail {
        min-width: 0;
        padding-left: 15px;
        border-left: 1px solid rgba(255, 255, 255, 0.25);
    }

    .page-hospit.admission-workspace .patient-record__detail span {
        display: block;
        margin-bottom: 5px;
        color: #cfe0ff;
        font-size: 0.62rem;
        font-weight: 750;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .page-hospit.admission-workspace .patient-record__detail strong {
        display: block;
        color: #fff;
        font-size: 0.77rem;
        font-weight: 650;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .page-hospit.admission-workspace .admission-form {
        padding: clamp(18px, 3vw, 34px);
        border: 1px solid var(--admission-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 12px 34px rgba(27, 55, 96, 0.06);
    }

    .page-hospit.admission-workspace .admission-form__heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 7px;
    }

    .page-hospit.admission-workspace .admission-form__heading h2 {
        margin: 0;
        color: var(--admission-ink);
        font-size: 1.2rem;
        font-weight: 760;
    }

    .page-hospit.admission-workspace .admission-form__heading p {
        margin: 5px 0 0;
        color: var(--admission-muted);
        font-size: 0.84rem;
    }

    .page-hospit.admission-workspace .admission-form__count {
        padding: 7px 10px;
        border: 1px solid var(--admission-line);
        border-radius: 8px;
        background: #f8faff;
        color: var(--admission-blue-dark);
        font-size: 0.72rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .page-hospit.admission-workspace #badge_nom_presta {
        height: 0;
        margin: 0 !important;
    }

    .page-hospit.admission-workspace .admission-step {
        position: relative;
        display: grid;
        grid-template-columns: 48px minmax(0, 1fr);
        gap: 17px;
        padding: 23px 0 20px;
    }

    .page-hospit.admission-workspace .admission-step:not(:last-of-type)::after {
        position: absolute;
        top: 67px;
        bottom: -2px;
        left: 23px;
        width: 2px;
        background: linear-gradient(var(--admission-blue), #dbeafe);
        content: "";
    }

    .page-hospit.admission-workspace .admission-step__number {
        position: relative;
        z-index: 1;
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border: 1px solid #c9dbf8;
        border-radius: 15px;
        background: var(--admission-blue-soft);
        color: var(--admission-blue-dark);
        font-size: 0.82rem;
        font-weight: 850;
    }

    .page-hospit.admission-workspace .admission-step__body {
        min-width: 0;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf1f7;
    }

    .page-hospit.admission-workspace .admission-step:last-of-type .admission-step__body {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .page-hospit.admission-workspace .admission-step__heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin: 1px 0 15px;
    }

    .page-hospit.admission-workspace .admission-step__heading h3 {
        margin: 0;
        color: var(--admission-ink);
        font-size: 0.97rem;
        font-weight: 760;
    }

    .page-hospit.admission-workspace .admission-step__heading p {
        margin: 4px 0 0;
        color: var(--admission-muted);
        font-size: 0.79rem;
    }

    .page-hospit.admission-workspace .admission-required {
        color: var(--admission-blue);
        font-size: 0.73rem;
        font-weight: 700;
    }

    .page-hospit.admission-workspace .admission-field {
        min-width: 0;
    }

    .page-hospit.admission-workspace .admission-field label {
        display: block;
        margin: 0 0 7px;
        color: #314563;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .page-hospit.admission-workspace .admission-field small {
        display: block;
        margin-top: 6px;
        color: var(--admission-muted);
        font-size: 0.74rem;
    }

    .page-hospit.admission-workspace .admission-contact-row {
        display: grid;
        grid-template-columns: minmax(250px, 0.85fr) minmax(0, 1.5fr);
        align-items: end;
        gap: 22px;
    }

    .page-hospit.admission-workspace .admission-contact-note {
        display: flex;
        min-height: 46px;
        align-items: center;
        gap: 10px;
        padding: 10px 13px;
        border-left: 3px solid var(--admission-blue);
        background: #f5f8fe;
        color: var(--admission-muted);
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .page-hospit.admission-workspace .admission-contact-note i {
        color: var(--admission-blue);
        font-size: 1rem;
    }

    .page-hospit.admission-workspace .form-control,
    .page-hospit.admission-workspace .form-select {
        min-height: 46px;
        border-color: #d7e1ef;
        border-radius: 9px;
        background-color: #fff;
        color: var(--admission-ink);
        box-shadow: none;
        font-size: 0.9rem;
    }

    .page-hospit.admission-workspace .form-control:focus,
    .page-hospit.admission-workspace .form-select:focus {
        border-color: var(--admission-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .page-hospit.admission-workspace .class_slide_nature,
    .page-hospit.admission-workspace #div_type_pch > .admission-choice-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin: 0;
    }

    .page-hospit.admission-workspace .admission-choice {
        min-width: 0;
        margin: 0;
        padding: 0;
    }

    .page-hospit.admission-workspace .switch {
        display: flex;
        min-height: 62px;
        margin: 0;
    }

    .page-hospit.admission-workspace .switch-label {
        min-height: 62px;
        padding: 12px 44px 12px 14px;
        border-color: #dbe5f2;
        border-radius: 10px;
        background: #fff;
        color: #314563;
        font-size: 0.82rem;
        font-weight: 650;
    }

    .page-hospit.admission-workspace .switch-label::after {
        border-color: #b9c9de;
    }

    .page-hospit.admission-workspace .switch-input:checked ~ .switch-label {
        border-color: var(--admission-blue);
        background: var(--admission-blue-soft);
        box-shadow: inset 3px 0 0 var(--admission-blue);
        color: var(--admission-blue-dark);
    }

    .page-hospit.admission-workspace .switch-input:checked ~ .switch-label::after {
        border-color: var(--admission-blue);
        background: var(--admission-blue);
    }

    .page-hospit.admission-workspace .switch:focus-within .switch-label {
        outline-color: rgba(37, 99, 235, 0.25);
    }

    .page-hospit.admission-workspace #div_type_pch {
        margin: 0;
        padding: 0;
        border: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .page-hospit.admission-workspace #div_type_pch > .admission-choice-grid {
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        padding: 0;
    }

    .page-hospit.admission-workspace .clinical-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 20px;
    }

    .page-hospit.admission-workspace .clinical-field {
        min-width: 0;
    }

    .page-hospit.admission-workspace .clinical-field--wide {
        grid-column: 1 / -1;
    }

    .page-hospit.admission-workspace #div_btn_recherche {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin: 22px 0 0;
        padding: 18px 0 0 !important;
        border-top: 1px solid var(--admission-line) !important;
        background: transparent !important;
    }

    .page-hospit.admission-workspace .submit-note {
        color: var(--admission-muted);
        font-size: 0.78rem;
    }

    .page-hospit.admission-workspace #div_btn_recherche button {
        min-height: 48px;
        padding: 0 22px;
        border: 0;
        border-radius: 10px;
        background: var(--admission-blue) !important;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.2) !important;
        color: #fff;
        font-weight: 750;
    }

    .page-hospit.admission-workspace #div_btn_recherche button:hover {
        background: var(--admission-blue-dark) !important;
    }

    .page-hospit.admission-workspace #div_btn_recherche button:focus-visible,
    .page-hospit.admission-workspace .admission-change-insured:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.28);
        outline-offset: 2px;
    }

    @media (max-width: 1100px) {
        .page-hospit.admission-workspace .patient-record {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .page-hospit.admission-workspace .patient-record__identity {
            grid-column: 1 / -1;
        }

        .page-hospit.admission-workspace .patient-record__detail:nth-child(2) {
            padding-left: 0;
            border-left: 0;
        }
    }

    @media (max-width: 767.98px) {
        .page-hospit.admission-workspace {
            padding: 18px 12px 32px !important;
        }

        .page-hospit.admission-workspace .admission-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .page-hospit.admission-workspace .admission-header__actions {
            width: 100%;
            justify-content: space-between;
        }

        .page-hospit.admission-workspace .admission-provider {
            text-align: left;
        }

        .page-hospit.admission-workspace .patient-record {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            padding: 15px;
        }

        .page-hospit.admission-workspace .patient-record__identity {
            grid-column: 1 / -1;
        }

        .page-hospit.admission-workspace .patient-record__detail,
        .page-hospit.admission-workspace .patient-record__detail:nth-child(n) {
            padding: 9px 0 0;
            border-top: 1px solid rgba(255, 255, 255, 0.23);
            border-left: 0;
        }

        .page-hospit.admission-workspace .admission-form {
            padding: 17px 14px;
        }

        .page-hospit.admission-workspace .admission-step {
            grid-template-columns: 38px minmax(0, 1fr);
            gap: 12px;
        }

        .page-hospit.admission-workspace .admission-step__number {
            width: 38px;
            height: 38px;
            border-radius: 12px;
        }

        .page-hospit.admission-workspace .admission-step:not(:last-of-type)::after {
            top: 60px;
            left: 18px;
        }

        .page-hospit.admission-workspace .admission-contact-row,
        .page-hospit.admission-workspace .clinical-details-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .page-hospit.admission-workspace .clinical-field--wide {
            grid-column: auto;
        }

        .page-hospit.admission-workspace .class_slide_nature,
        .page-hospit.admission-workspace #div_type_pch > .admission-choice-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .page-hospit.admission-workspace #div_btn_recherche {
            align-items: stretch;
            flex-direction: column;
        }

        .page-hospit.admission-workspace #div_btn_recherche button {
            width: 100%;
        }
    }

    @media (max-width: 440px) {
        .page-hospit.admission-workspace .patient-record {
            grid-template-columns: 1fr;
        }

        .page-hospit.admission-workspace .class_slide_nature,
        .page-hospit.admission-workspace #div_type_pch > .admission-choice-grid {
            grid-template-columns: 1fr;
        }

        .page-hospit.admission-workspace .admission-header__actions {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-hospit.admission-workspace .admission-form__heading {
            flex-direction: column;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-hospit admission-workspace @if(session()->get('userdata')['user_profil'] == '13') clinic-profile @endif">
    <header class="admission-header">
        <div class="admission-header__identity">
            <span class="admission-header__icon"><i class="ti ti-heart-plus" aria-hidden="true"></i></span>
            <div>
                <span class="admission-header__eyebrow">Parcours clinique · Admission</span>
                <h1>Organiser une hospitalisation</h1>
                <p class="admission-header__description">Préparez les éléments nécessaires à la prise en charge du patient.</p>
            </div>
        </div>
        <div class="admission-header__actions">
            <span class="admission-provider"><i class="ti ti-building-hospital me-1" aria-hidden="true"></i>{{$infos_presta->nompresta}}</span>
            <button type="button" class="admission-change-insured" onclick="appelle_page('hospit_maternite');">
                <i class="ti ti-user-search" aria-hidden="true"></i>
                Changer d’assuré
            </button>
        </div>
    </header>

    <section class="patient-record" aria-label="Dossier du patient">
        <div class="patient-record__identity">
            <div class="patient-record__portrait">
                <span aria-hidden="true"><i class="ti ti-user"></i></span>
                <img class="patient-record__photo" src="{{$image_link}}" alt="Photo de {{$infos_assure->nomassure}}" onerror="this.hidden = true;">
            </div>
            <div>
                <span class="patient-record__eyebrow">Dossier patient actif</span>
                <h2 class="patient-record__name">{{$infos_assure->nomassure}}</h2>
                <span class="patient-record__matricule">Matricule · {{$infos_assure->matricule}}</span>
            </div>
        </div>
        <div class="patient-record__detail">
            <span>Date de naissance</span>
            <strong>{{date_fr($infos_assure->datenais)}}</strong>
        </div>
        <div class="patient-record__detail">
            <span>Assuré principal</span>
            <strong>{{$infos_adherent_principal->nomassure}}</strong>
        </div>
        <div class="patient-record__detail">
            <span>Souscripteur</span>
            <strong>{{$infos_adherent_principal->nomcli}}</strong>
        </div>
        <div class="patient-record__detail">
            <span>Produit</span>
            <strong>{{$infos_assure->codprod}}</strong>
        </div>
    </section>

    <main id="div_retour_demande_envoyee" class="admission-form">
        <div class="admission-form__heading">
            <div>
                <span class="admission-form__eyebrow">Fiche de prise en charge</span>
                <h2>Informations d’admission</h2>
                <p>Suivez le parcours et renseignez chaque élément requis.</p>
            </div>
            <span class="admission-form__count">4 séquences</span>
        </div>

        <div id="badge_nom_presta"></div>

        <section class="admission-step" aria-labelledby="admission-contact-title">
            <div class="admission-step__number" aria-hidden="true">01</div>
            <div class="admission-step__body">
                <div class="admission-step__heading">
                    <div>
                        <h3 id="admission-contact-title">Coordonnées de suivi</h3>
                        <p>Ajoutez un numéro permettant de joindre le patient.</p>
                    </div>
                    <span class="admission-required">Obligatoire</span>
                </div>
                <div class="admission-contact-row">
                    <div class="admission-field">
                        <label for="contact_patient">Contact du patient <span aria-hidden="true">*</span></label>
                        <input oninput="glisse_vers_nature_pch();" autocomplete="off" class="form-control" type="text" id="contact_patient" placeholder="Ex. : 0700000000" maxlength="10" inputmode="numeric">
                        <small>Numéro de téléphone à 10 chiffres.</small>
                    </div>
                    <div class="admission-contact-note">
                        <i class="ti ti-info-circle" aria-hidden="true"></i>
                        <span>Ce contact sera associé à la demande de prise en charge.</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="admission-step" aria-labelledby="admission-nature-title">
            <div class="admission-step__number" aria-hidden="true">02</div>
            <div class="admission-step__body">
                <div class="admission-step__heading">
                    <div>
                        <h3 id="admission-nature-title">Motif de la prise en charge <span aria-hidden="true">*</span></h3>
                        <p>Choisissez la nature correspondant au besoin médical.</p>
                    </div>
                    <span class="admission-required">Obligatoire</span>
                </div>
                <div class="class_slide_nature admission-choice-grid">
                    @foreach($nature_prise_charge as $value)
                    <div class="form-check admission-choice">
                        <label for="{{$value->id}}" class="switch">
                            <input onclick="verifie_droit_type_prise_en_charge('{{$infos_assure->matricule}}', '{{$value->radical}}', '{{$value->id}}');" type="radio" class="switch-input nature_prise_en_charge" name="nature_prise_en_charge" id="{{$value->id}}" value="{{$value->id}}|{{$value->radical}}|{{$value->natpch}}">
                            <span class="switch-toggle-slider">
                                <span class="switch-on"></span>
                                <span class="switch-off"></span>
                            </span>
                            <span class="switch-label"><strong>{{$value->libelle}}</strong></span>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="class_slide_type"></div>
        <section class="admission-step class_slide_type" aria-labelledby="admission-type-title">
            <div class="admission-step__number" aria-hidden="true">03</div>
            <div class="admission-step__body">
                <div class="admission-step__heading">
                    <div>
                        <h3 id="admission-type-title">Modalité du séjour <span aria-hidden="true">*</span></h3>
                        <p>Précisez le type de prise en charge proposé.</p>
                    </div>
                    <span class="admission-required">Obligatoire</span>
                </div>
                <div id="div_type_pch">
                    <div class="admission-choice-grid">
                        @foreach($type_prise_charge as $value)
                        <div class="form-check admission-choice">
                            <label for="{{$value->id}}" class="switch">
                                <input type="radio" class="switch-input type_prise_en_charge" name="type_prise_en_charge" id="{{$value->id}}" value="{{$value->id}}">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label"><strong>{{$value->libelle}}</strong></span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="admission-step" aria-labelledby="admission-clinical-title">
            <div class="admission-step__number" aria-hidden="true">04</div>
            <div class="admission-step__body">
                <div class="admission-step__heading">
                    <div>
                        <h3 id="admission-clinical-title">Informations cliniques</h3>
                        <p>Renseignez l’orientation du patient et les détails du séjour.</p>
                    </div>
                    <span class="admission-required">Champs requis</span>
                </div>
                <div id="div_rensignement_clinique" class="clinical-details-grid">
                    <div class="admission-field clinical-field">
                        <label for="service_accueil">Service d’accueil <span aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" value="" id="service_accueil" placeholder="Saisir le service d’accueil">
                    </div>
                    <div class="admission-field clinical-field">
                        <label for="duree">Durée probable <span aria-hidden="true">*</span></label>
                        <select id="duree" class="select2 form-select form-select-lg">
                            @for($i=1; $i<=10; $i++)
                                <option value="{{$i}}">{{$i}} @if($i>1) jours @else jour @endif</option>
                            @endfor
                        </select>
                        <small>Durée estimée, en jours.</small>
                    </div>
                    <div class="admission-field clinical-field clinical-field--wide">
                        <label for="renseignement_clinique">Renseignement clinique <span aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" value="" id="renseignement_clinique" placeholder="Préciser le motif ou les informations cliniques">
                    </div>
                    <div class="admission-field clinical-field">
                        <label for="medecin">Nom et prénoms du médecin <span aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" value="" id="medecin" placeholder="Nom et prénoms du médecin">
                    </div>
                    <div class="admission-field clinical-field">
                        <label for="specialite_medecin">Spécialité du médecin <span aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" value="" id="specialite_medecin" placeholder="Saisir la spécialité">
                    </div>
                </div>
            </div>
        </section>

        <footer id="div_btn_recherche">
            <span class="submit-note"><i class="ti ti-shield-check me-1" aria-hidden="true"></i> Vérifiez les informations avant l’envoi.</span>
            <button onclick="envoyer_demande_hospit_maternite();" type="button" class="btn btn-success waves-effect waves-light">
                Envoyer la demande
                <i class="ti ti-send ms-2" aria-hidden="true"></i>
            </button>
        </footer>
    </main>
</div>

<div id="div_retour_envoi"></div>

<input type="hidden" id="matricule" value="{{$infos_assure->matricule}}">
<input type="hidden" id="sexe" value="{{$infos_assure->sexe}}">

<script src="/thm/assets/js/forms-selects.js?v={{ filemtime(public_path('thm/assets/js/forms-selects.js')) }}"></script>

<script>
    $("#div_type_pch").hide();
    $(".class_slide_type").hide();
    $('#contact_patient').focus();
    $('#div_retour_envoi').hide();

    window.scrollToHospitalCareStep = function(selector) {
        var $target = $(selector).first();
        if (!$target.length) {
            return;
        }

        var targetTop = Math.max(0, $target.offset().top - 140);
        $('html, body').stop(true).animate({ scrollTop: targetTop }, 400);
    };

    $('.type_prise_en_charge').click (function(){
        if(($('.type_prise_en_charge').is(':checked'))&&($('#hospitalisation').is(':checked')))
        {
           verification_droit_hospitalisation();
        }
    });
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    function glisse_vers_nature_pch()
    {
        var contact_patient = $('#contact_patient').val();
        if(contact_patient.length == 10)
        {
            window.scrollToHospitalCareStep('.class_slide_nature');
        }
    }

    function glisse_vers_type_pch()
    {
        var contact_patient = $('#contact_patient').val();
        if(contact_patient.length == 10)
        {
            window.scrollToHospitalCareStep('.class_slide_nature');
        }
    }

    function calcul_ticket_moderateur()
    {
        var montant_soin = $('#montant_soin').val();
        var montant_rembourse = $('#montant_rembourse').val();
        var ticket_moderateur = montant_soin - montant_rembourse;
        if(ticket_moderateur < 0){ticket_moderateur = 0;}
        $('#ticket_moderateur').val(ticket_moderateur);
    }

    function calcul_date_sortie()
    {
        var nombre_jour = $('#nombre_jour').val();
        var debut_sejour = $('#debut_sejour').val();

        var fin_sejour = debut_sejour.setDate(debut_sejour.getDate() + nombre_jour);
        $('#fin_sejour').val(fin_sejour);
    }
</script>
