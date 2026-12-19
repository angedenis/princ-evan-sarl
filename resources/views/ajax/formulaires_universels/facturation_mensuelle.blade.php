<style>
    .facturation-mensuelle {
        --fm-ink: #30272a;
        --fm-muted: #7c6e71;
        --fm-line: #eee1e2;
        --fm-primary: #d71920;
        --fm-primary-dark: #a90f16;
        --fm-soft: #fff3f3;
        --fm-accent: #f09a9e;
        --fm-ring: rgba(215, 25, 32, .14);
        --fm-focus: rgba(215, 25, 32, .22);
        color: var(--fm-ink);
    }

    .facturation-mensuelle.facturation-clinique {
        --fm-primary: #c01820;
        --fm-primary-dark: #871018;
        --fm-soft: #fff1f1;
        --fm-accent: #d71920;
        --fm-ring: rgba(192, 24, 32, .14);
        --fm-focus: rgba(192, 24, 32, .22);
    }

    .facturation-breadcrumb {
        display: flex;
        align-items: center;
        gap: .55rem;
        margin-bottom: 1.1rem;
        color: var(--fm-muted);
        font-size: .86rem;
    }

    .facturation-breadcrumb a {
        color: var(--fm-primary-dark);
        font-weight: 700;
        text-decoration: none;
    }

    .facturation-breadcrumb a:hover {
        text-decoration: underline;
    }

    .facturation-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 1.4rem;
        padding: 1.5rem 1.75rem;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 20px;
        background: linear-gradient(118deg, #282326 0%, #43272c 58%, #8f151d 100%);
        box-shadow: 0 16px 36px rgba(90,18,24,.15);
        color: #fff;
    }

    .facturation-header::after {
        position: absolute;
        top: -95px;
        right: 12%;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025);
        content: "";
        pointer-events: none;
    }

    .facturation-title-group {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
    }

    .facturation-title-icon {
        display: grid;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 16px;
        background: rgba(255,255,255,.1);
        color: #ffe0e1;
        font-size: 1.5rem;
        box-shadow: 0 8px 20px rgba(65,0,5,.12);
    }

    .facturation-title-icon > i,
    .facturation-tabs-heading-icon > i,
    .facturation-tab-icon > i,
    .facturation-period-intro-icon > i {
        display: block;
        width: 1em;
        height: 1em;
        margin: 0;
        line-height: 1;
    }

    .facturation-eyebrow {
        display: block;
        margin-bottom: .2rem;
        color: #ffd5d7;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .facturation-title-group h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.45rem, 3vw, 1.9rem);
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .facturation-title-group p {
        margin: .4rem 0 0;
        color: rgba(255,255,255,.78);
        line-height: 1.5;
    }

    .facturation-email-note {
        position: relative;
        z-index: 1;
        display: flex;
        max-width: 390px;
        align-items: center;
        gap: .6rem;
        padding: .9rem 1rem;
        border: 1px solid rgba(255,255,255,.38);
        border-left: 4px solid #e05259;
        border-radius: 12px;
        background: rgba(255,255,255,.95);
        color: #49363a;
        font-size: .82rem;
        font-weight: 650;
        line-height: 1.45;
        box-shadow: 0 8px 22px rgba(65,0,5,.12);
        backdrop-filter: blur(8px);
    }

    .facturation-email-note > i {
        flex: 0 0 auto;
        color: var(--fm-primary);
        font-size: 1.1rem;
    }

    .facturation-clinique .facturation-email-note {
        border-color: rgba(255,255,255,.38);
        border-left-color: #e05259;
        background: rgba(255,255,255,.95);
        color: #49363a;
    }

    .modern-facture-card {
        display: grid;
        grid-template-columns: minmax(220px, .65fr) minmax(0, 1.8fr);
        gap: 0 1.15rem;
        overflow: visible;
        max-width: 100%;
        margin: 0 auto 1.5rem;
        padding: 1.25rem;
        border: 1px solid var(--fm-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 16px 38px rgba(62,25,29,.07);
    }

    .facturation-tabs-heading {
        display: flex;
        align-items: center;
        gap: .8rem;
        grid-column: 1 / -1;
        padding: 0 0 1.1rem;
        border-bottom: 1px solid var(--fm-line);
    }

    .facturation-tabs-heading-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid #f0d2d4;
        border-radius: 13px;
        background: linear-gradient(135deg, #fff1f1, #fffafa);
        color: var(--fm-primary);
        font-size: 1.2rem;
    }

    .facturation-tabs-heading h2 {
        margin: 0;
        color: var(--fm-ink);
        font-size: 1.05rem;
        font-weight: 750;
    }

    .facturation-tabs-heading p {
        margin: .2rem 0 0;
        color: var(--fm-muted);
        font-size: .82rem;
    }

    .modern-facture-tabs .nav-tabs {
        display: flex;
        grid-column: 1;
        grid-row: 2;
        flex-direction: column;
        align-items: stretch;
        gap: .35rem;
        align-self: start;
        margin: 0;
        padding: .55rem;
        overflow: visible;
        border: 1px solid var(--fm-line);
        border-radius: 14px;
        background: #fff;
    }

    .modern-facture-tabs .nav-item {
        min-width: 0;
        flex: 0 0 auto;
    }

    .modern-facture-tabs .nav-link {
        display: flex;
        width: 100%;
        min-height: 58px;
        align-items: center;
        gap: .7rem;
        padding: .7rem .75rem;
        border: 0;
        border-left: 3px solid transparent;
        border-radius: 9px;
        background: transparent;
        color: #62565a;
        font-size: .81rem;
        text-align: left;
        transition: border-color .2s, background .2s, box-shadow .2s, color .2s;
    }

    .modern-facture-tabs .nav-link strong {
        font-size: inherit;
        line-height: 1.4;
    }

    .modern-facture-tabs .nav-link:not(.active):hover {
        border-color: #f0d2d4;
        border-left-color: var(--fm-primary);
        background: var(--fm-soft);
        color: var(--fm-primary-dark);
    }

    .modern-facture-tabs .nav-link.active {
        border-left-color: var(--fm-primary);
        border-radius: 9px;
        background: linear-gradient(100deg, #fff0f0, #fffafa);
        color: var(--fm-primary-dark) !important;
        box-shadow: 0 5px 14px rgba(169,15,22,.07);
    }

    .facturation-mensuelle .modern-facture-tabs .nav-tabs .nav-link.active,
    .facturation-mensuelle .modern-facture-tabs .nav-tabs .nav-link.active:hover,
    .facturation-mensuelle .modern-facture-tabs .nav-tabs .nav-link.active:focus {
        background: var(--fm-soft) !important;
        color: var(--fm-primary-dark) !important;
        box-shadow: 0 5px 14px rgba(169,15,22,.07) !important;
    }

    .modern-facture-tabs .nav-link:focus-visible {
        outline: 3px solid var(--fm-focus);
        outline-offset: 2px;
    }

    .modern-facture-tabs .facturation-tab-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: #fff1f1 !important;
        color: var(--fm-primary) !important;
    }

    .modern-facture-tabs .nav-link.active .facturation-tab-icon {
        background: var(--fm-primary) !important;
        color: #fff !important;
    }

    .modern-facture-tabs .tab-content {
        grid-column: 2;
        grid-row: 2;
        min-height: 100px;
        padding: 1.5rem;
        border: 1px solid var(--fm-line);
        border-top: 3px solid var(--fm-primary);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 10px 26px rgba(62,25,29,.045);
    }

    .facturation-period-intro {
        display: flex;
        align-items: center;
        gap: .8rem;
        margin-bottom: 1.2rem;
        padding: .9rem 1rem;
        border: 1px solid #f0d7d9;
        border-left: 4px solid var(--fm-primary);
        border-radius: 13px;
        background: linear-gradient(110deg, #fff1f1, #fffafa);
    }

    .facturation-period-intro-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border: 1px solid #f0d2d4;
        border-radius: 12px;
        background: #fff;
        color: var(--fm-primary);
        font-size: 1.15rem;
    }

    .facturation-period-intro h3 {
        margin: 0;
        color: var(--fm-ink);
        font-size: .94rem;
        font-weight: 750;
    }

    .facturation-period-intro p {
        margin: .2rem 0 0;
        color: var(--fm-muted);
        font-size: .82rem;
    }

    .facturation-period-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(220px, .9fr);
        align-items: end;
        gap: 1rem;
        margin: 0;
        padding: 1.1rem;
        border: 1px solid var(--fm-line);
        border-radius: 15px;
        background: #fffafa;
    }

    .facturation-period-grid > .col-md-4 {
        width: auto;
        max-width: none;
        padding: 0;
    }

    .facturation-period-grid > .col-md-4 > .col-md-12 {
        margin: 0 !important;
        padding: 0;
    }

    .facturation-period-grid label {
        display: block;
        margin-bottom: .5rem;
        color: #433538;
        font-size: .86rem !important;
        font-weight: 700;
    }

    .facturation-mensuelle .form-select,
    .facturation-mensuelle .select2-container--default .select2-selection--single {
        min-height: 49px;
        border: 1px solid var(--fm-line) !important;
        border-radius: 10px;
        background-color: #fff !important;
        color: var(--fm-ink);
        font-size: .94rem;
        box-shadow: 0 2px 6px rgba(62,25,29,.025);
    }

    .facturation-mensuelle .form-select:focus {
        border-color: var(--fm-primary) !important;
        box-shadow: 0 0 0 3px var(--fm-ring) !important;
    }

    .facturation-mensuelle .position-relative,
    .facturation-mensuelle .select2-container {
        width: 100% !important;
    }

    .facturation-mensuelle .select2-container--default .select2-selection--single {
        height: 49px;
    }

    .facturation-mensuelle .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: .9rem;
        color: var(--fm-ink) !important;
        line-height: 47px;
    }

    .facturation-mensuelle .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 11px;
        right: 8px;
    }

    .facturation-mensuelle .select2-container--default.select2-container--focus .select2-selection--single,
    .facturation-mensuelle .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--fm-primary) !important;
        box-shadow: 0 0 0 3px var(--fm-ring) !important;
    }

    .facturation-mensuelle .select2-dropdown {
        overflow: hidden;
        border-color: var(--fm-line) !important;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(62,25,29,.14);
    }

    .facturation-mensuelle .select2-results__options {
        max-height: 240px;
        overflow-y: auto;
        overscroll-behavior-y: contain;
    }

    .facturation-mensuelle .select2-search__field:focus {
        border-color: var(--fm-accent) !important;
        box-shadow: 0 0 0 3px var(--fm-ring) !important;
        outline: 0;
    }

    .facturation-mensuelle .select2-results__option--highlighted[aria-selected] {
        background: var(--fm-primary) !important;
        color: #fff !important;
    }

    .facturation-mensuelle .select2-results__option[aria-selected="true"] {
        background: var(--fm-soft) !important;
        color: var(--fm-primary-dark) !important;
    }

    .facturation-period-grid .btn_afficher {
        display: block;
        align-self: end;
    }

    .modern-facture-btn {
        display: inline-flex;
        width: 100%;
        min-height: 49px;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        padding: .75rem 1.1rem;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(135deg, var(--fm-primary), var(--fm-primary-dark));
        box-shadow: 0 8px 18px rgba(169,15,22,.18);
        border-bottom: 3px solid #780c12;
        color: #fff;
        font-size: .88rem;
        font-weight: 750;
        transition: transform .18s, box-shadow .18s, background .18s;
    }

    .modern-facture-btn:hover {
        transform: translateY(-1px);
        background: linear-gradient(135deg, var(--fm-primary-dark), #7d0d13);
        box-shadow: 0 11px 22px rgba(169,15,22,.24);
        color: #fff;
    }

    .modern-facture-btn:focus-visible {
        outline: 3px solid var(--fm-focus);
        outline-offset: 3px;
    }

    .facturation-mensuelle .alert-danger {
        border: 1px solid #f0cdd0;
        border-radius: 13px;
        background: #fff3f3;
        color: #79252b;
    }

    .facturation-mensuelle #div_retour {
        margin-top: 1rem;
    }

    @media (max-width: 991.98px) {
        .facturation-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .modern-facture-card {
            grid-template-columns: minmax(190px, .65fr) minmax(0, 1.8fr);
        }

        .facturation-email-note {
            max-width: none;
        }

        .facturation-period-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .facturation-period-grid > .col-md-4.btn_afficher {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 767.98px) {
        .modern-facture-card {
            grid-template-columns: minmax(0, 1fr);
            gap: 0;
        }

        .facturation-tabs-heading {
            grid-column: 1;
            grid-row: 1;
        }

        .modern-facture-tabs .nav-tabs {
            grid-column: 1;
            grid-row: 2;
            flex-direction: row;
            gap: .5rem;
            padding: .2rem .1rem .75rem;
            overflow-x: auto;
            border: 0;
            border-radius: 0;
            background: transparent;
        }

        .modern-facture-tabs .nav-item {
            flex: 0 0 225px;
        }

        .modern-facture-tabs .nav-link {
            min-height: 62px;
            border: 1px solid var(--fm-line);
            border-bottom: 3px solid transparent;
            background: #fff;
        }

        .modern-facture-tabs .nav-link.active {
            border-left-color: transparent;
            border-bottom-color: var(--fm-accent);
        }

        .modern-facture-tabs .tab-content {
            grid-column: 1;
            grid-row: 3;
            padding: 1rem;
            border-radius: 12px;
        }

        .facturation-title-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            border-radius: 14px;
        }

        .facturation-period-grid {
            grid-template-columns: 1fr;
        }

        .facturation-period-grid > .col-md-4.btn_afficher {
            grid-column: auto;
        }

        .facturation-email-note {
            align-items: flex-start;
        }
    }

    .facturation-mensuelle.facturation-pharmacie .facturation-header {
        background: linear-gradient(118deg, #252124 0%, #4b2027 52%, #8f151d 100%);
    }

    .facturation-pharmacie-card {
        grid-template-columns: minmax(0, 1fr) auto;
        grid-template-rows: auto auto;
        gap: 0;
        padding: clamp(1rem, 2.2vw, 1.6rem);
    }

    .facturation-pharmacie .facturation-tabs-heading {
        grid-column: 1;
        grid-row: 1;
        align-self: center;
        padding: 0;
        border: 0;
    }

    .facturation-pharmacie .facturation-tabs-heading-icon {
        width: 48px;
        height: 48px;
        flex-basis: 48px;
        border-radius: 15px;
        background: #fff0f1;
    }

    .facturation-pharmacie .facturation-tabs-heading h2 {
        font-size: 1.12rem;
    }

    .facturation-pharmacie .facturation-tabs-heading p {
        font-size: 0.86rem;
    }

    .facturation-pharmacie .modern-facture-tabs .nav-tabs {
        grid-column: 2;
        grid-row: 1;
        flex-direction: row;
        align-items: center;
        justify-content: flex-end;
        gap: 0.6rem;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
    }

    .facturation-pharmacie .modern-facture-tabs .nav-item {
        flex: 0 1 auto;
    }

    .facturation-pharmacie .modern-facture-tabs .nav-link {
        width: auto;
        min-height: 52px;
        padding: 0.55rem 1rem;
        border: 1px solid #f0d7d9;
        border-bottom: 3px solid transparent;
        border-left: 1px solid #f0d7d9;
        border-radius: 11px 11px 0 0;
        background: #fff;
        color: #6a5559;
        font-size: 0.82rem;
    }

    .facturation-pharmacie .modern-facture-tabs .nav-link.active {
        border-color: #efcdd1;
        border-bottom-color: var(--fm-primary);
        background: #fff4f5 !important;
        color: var(--fm-primary-dark) !important;
        box-shadow: none !important;
    }

    .facturation-pharmacie .modern-facture-tabs .facturation-tab-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        border-radius: 10px;
    }

    .facturation-pharmacie .modern-facture-tabs .tab-content {
        grid-column: 1 / -1;
        grid-row: 2;
        min-height: 180px;
        padding: clamp(1rem, 2.5vw, 1.75rem);
        border-top: 3px solid var(--fm-primary);
        border-radius: 0 12px 14px 14px;
        background: linear-gradient(180deg, #fff 0%, #fffdfd 100%);
    }

    @media (max-width: 767.98px) {
        .facturation-pharmacie-card {
            grid-template-columns: minmax(0, 1fr);
            grid-template-rows: auto auto auto;
            padding: 1rem;
        }

        .facturation-pharmacie .facturation-tabs-heading {
            grid-column: 1;
            grid-row: 1;
        }

        .facturation-pharmacie .modern-facture-tabs .nav-tabs {
            grid-column: 1;
            grid-row: 2;
            justify-content: flex-start;
            overflow-x: auto;
            padding-top: 0.75rem;
        }

        .facturation-pharmacie .modern-facture-tabs .nav-item {
            flex: 0 0 auto;
        }

        .facturation-pharmacie .modern-facture-tabs .nav-link {
            max-width: min(88vw, 420px);
            white-space: normal;
        }

        .facturation-pharmacie .modern-facture-tabs .tab-content {
            grid-column: 1;
            grid-row: 3;
            min-height: 150px;
            padding: 1rem;
        }
    }

    .facturation-mensuelle {
        --fm-ink: #2d2923;
        --fm-muted: #766d61;
        --fm-line: #ddd4c6;
        --fm-primary: #b66a2c;
        --fm-primary-dark: #8d4b1b;
        --fm-soft: #f7efe3;
        --fm-accent: #d29a55;
        --fm-ring: rgba(182, 106, 44, .18);
        --fm-focus: rgba(182, 106, 44, .24);
    }

    .facturation-mensuelle .modern-facture-card {
        display: block;
        margin-bottom: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .facturation-mensuelle .facturation-tabs-heading {
        gap: 1rem;
        margin: 0 0 1.2rem;
        padding: 1rem 0;
        border: 0;
        border-bottom: 1px solid var(--fm-line);
    }

    .facturation-mensuelle .facturation-tabs-heading-icon {
        width: 44px;
        height: 44px;
        flex-basis: 44px;
        border: 0;
        border-radius: 3px;
        background: var(--fm-primary);
        color: #fff;
    }

    .facturation-mensuelle .facturation-tabs-heading h2 {
        font-size: 1.2rem;
        letter-spacing: -.02em;
    }

    .facturation-mensuelle .facturation-tabs-heading p {
        font-size: .88rem;
    }

    .facturation-mensuelle .modern-facture-tabs .nav-tabs {
        grid-column: 1;
        grid-row: 2;
        flex-direction: row;
        justify-content: flex-start;
        gap: 1.4rem;
        margin: 0 0 1rem;
        padding: 0;
        overflow-x: auto;
        border: 0;
        border-bottom: 1px solid var(--fm-line);
        border-radius: 0;
        background: transparent;
    }

    .facturation-mensuelle .modern-facture-tabs .nav-link {
        width: auto;
        min-height: 48px;
        gap: .55rem;
        padding: .55rem .1rem;
        border: 0;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        background: transparent;
        color: var(--fm-muted);
        font-size: .78rem;
        white-space: nowrap;
    }

    .facturation-mensuelle .modern-facture-tabs .nav-link.active {
        border: 0;
        border-bottom: 3px solid var(--fm-primary);
        border-radius: 0;
        background: transparent !important;
        color: var(--fm-primary-dark) !important;
        box-shadow: none !important;
    }

    .facturation-mensuelle .modern-facture-tabs .facturation-tab-icon {
        width: 30px;
        height: 30px;
        flex-basis: 30px;
        border-radius: 2px;
        background: var(--fm-soft) !important;
        color: var(--fm-primary-dark) !important;
    }

    .facturation-mensuelle .modern-facture-tabs .nav-link.active .facturation-tab-icon {
        background: var(--fm-primary) !important;
        color: #fff !important;
    }

    .facturation-mensuelle .modern-facture-tabs .tab-content {
        min-height: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .facturation-mensuelle .facturation-period-intro {
        gap: 1rem;
        margin-bottom: 0;
        padding: 1.2rem 1.35rem;
        border: 0;
        border-left: 4px solid var(--fm-primary);
        border-radius: 0;
        background: #f3eadc;
    }

    .facturation-mensuelle .facturation-period-intro-icon {
        width: 36px;
        height: 36px;
        flex-basis: 36px;
        border: 0;
        border-radius: 2px;
        background: #fff;
    }

    .facturation-mensuelle .facturation-period-intro h3 {
        font-size: 1rem;
    }

    .facturation-mensuelle .facturation-period-grid {
        grid-template-columns: minmax(0, 1fr) minmax(0, .75fr) minmax(220px, .8fr);
        gap: 1rem;
        margin-top: 1rem;
        padding: 1.35rem;
        border: 1px solid var(--fm-line);
        border-radius: 0;
        background: #fff;
        box-shadow: 0 5px 16px rgba(61, 47, 31, .035);
    }

    .facturation-mensuelle .modern-facture-label {
        color: var(--fm-muted);
        font-size: .75rem;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .facturation-mensuelle .form-select,
    .facturation-mensuelle .select2-container--default .select2-selection--single {
        min-height: 48px;
        border-color: var(--fm-line) !important;
        border-radius: 3px;
        background-color: #fff !important;
        box-shadow: none;
    }

    .facturation-mensuelle .select2-container--default .select2-selection--single {
        height: 48px;
    }

    .facturation-mensuelle .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 46px;
    }

    .facturation-mensuelle .modern-facture-btn {
        min-height: 48px;
        border: 0;
        border-radius: 3px;
        background: var(--fm-primary);
        box-shadow: none;
        color: #fff;
    }

    .facturation-mensuelle .modern-facture-btn:hover {
        transform: none;
        background: var(--fm-primary-dark);
        box-shadow: none;
    }

    @media (max-width: 767.98px) {
        .facturation-mensuelle .modern-facture-card {
            padding: 0;
        }

        .facturation-mensuelle .facturation-tabs-heading {
            grid-column: 1;
        }

        .facturation-mensuelle .modern-facture-tabs .nav-tabs {
            grid-row: 2;
            flex-direction: row;
            gap: 1rem;
            padding: 0;
            border-bottom: 1px solid var(--fm-line);
        }

        .facturation-mensuelle .modern-facture-tabs .nav-item {
            flex: 0 0 auto;
        }

        .facturation-mensuelle .modern-facture-tabs .nav-link {
            min-height: 48px;
            border: 0;
            border-bottom: 3px solid transparent;
            background: transparent;
        }

        .facturation-mensuelle .modern-facture-tabs .nav-link.active {
            border: 0;
            border-bottom: 3px solid var(--fm-primary);
        }

        .facturation-mensuelle .modern-facture-tabs .tab-content {
            grid-row: 3;
        }

        .facturation-mensuelle .facturation-period-grid {
            grid-template-columns: 1fr;
            padding: 1rem;
        }
    }
</style>
@php
    use App\Models\All_model; $all_model = new All_model();
    $mois_actuel = date('m');
    $annee_actuel = date('Y');
    $profil_facturation = (string) session()->get('userdata')['user_profil'];
    $theme_clinique = in_array($profil_facturation, ['13', '14'], true);
    $theme_pharmacie = $profil_facturation === '12';
    $theme_dentaire_optique = in_array($profil_facturation, ['16', '17'], true);
@endphp

<div class="container-xxl flex-grow-1 container-p-y facturation-mensuelle{{ $theme_clinique ? ' facturation-clinique' : '' }}{{ $theme_pharmacie ? ' facturation-pharmacie' : '' }}">
    {{-- <nav class="facturation-breadcrumb" aria-label="Fil d'Ariane">
        <a href="{{ url('/') }}">Accueil</a>
        <span aria-hidden="true">/</span>
        <span>{{$bandeau}}</span>
    </nav> --}}



    <div class="col-xl-12 facturation-content">
    <div class="modern-facture-card modern-facture-tabs nav-align-top nav-tabs-shadow mb-4{{ $theme_pharmacie ? ' facturation-pharmacie-card' : '' }}">
    <div class="facturation-tabs-heading">
        <div class="facturation-tabs-heading-icon" aria-hidden="true">
            <i class="ti {{ $theme_pharmacie ? 'ti-shopping-cart' : 'ti-layout-grid' }}"></i>
        </div>
        <div>
            <h2>{{ $theme_pharmacie ? 'Facturation pharmacie' : 'Choisissez une activité' }}</h2>
            <p>
                @if($theme_pharmacie)
                    Consultez et préparez la facturation des bons simples.
                @else
                    Sélectionnez la catégorie de facturation à consulter.
                @endif
            </p>
        </div>
    </div>
    <ul class="nav nav-tabs nav-fill" role="tablist">
        @if($theme_clinique)
        <!-- CLINIQUE -->
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_facturation_mensuelle('facturation_externe');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#facturation_externe" aria-controls="facturation_externe" aria-selected="true">
                <span class="facturation-tab-icon" aria-hidden="true">
                    <i class="tf-icons ti ti-flask ti-xs"></i>
                </span>
                <strong>ACTES EXTERNES</strong>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_facturation_mensuelle('facturation_interne');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#facturation_interne" aria-controls="facturation_interne" aria-selected="false">
                <span class="facturation-tab-icon" aria-hidden="true">
                    <i class="tf-icons ti ti-stethoscope ti-xs"></i>
                </span>
                <strong>ACTES INTERNES</strong>
            </button>
        </li>
        @endif


        @if($theme_dentaire_optique)
        <!-- CABINETS DENTAIRES & OPTIQUES -->
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_facturation_mensuelle('dentaire_optique');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#dentaire_optique" aria-controls="dentaire_optique" aria-selected="true">
                <span class="facturation-tab-icon" aria-hidden="true">
                    <i class="tf-icons ti ti-barcode ti-xs"></i>
                </span>
                <strong>FACTURATION MENSUELLE</strong>
            </button>
        </li>
        @endif
      </ul>
      <div class="tab-content">
        @if($theme_clinique)
        <!-- CLINIQUE -->
        <div class="tab-pane fade active show" id="facturation_externe" role="tabpanel"></div>
        <div class="tab-pane fade" id="facturation_interne" role="tabpanel"></div>
        @endif

        @if($theme_pharmacie)
        <!-- PHARMACIE -->
        <div class="tab-pane fade active show" id="bon_non_complementaires" role="tabpanel"></div>
        @endif

        @if($theme_dentaire_optique)
        <!-- CABINETS DENTAIRES & OPTIQUES -->
        <div class="tab-pane fade active show" id="dentaire_optique" role="tabpanel">
            <div class="facturation-period-intro" role="status">
                <span class="facturation-period-intro-icon" aria-hidden="true">
                    <i class="ti ti-printer"></i>
                </span>
                <div>
                    <h3>Sélectionnez une période</h3>
                    <p>Choisissez le mois et l'année pour afficher et imprimer votre facture.</p>
                </div>
            </div>
            <div id="retour_form_facturation_mensuelle" class="facturation-period-grid">
                <div class="col-md-4 col-form-label">
                    <div class="col-md-12 mb-4">
                        <label for="mois" class="modern-facture-label">
                            <strong>Sélectionnez le mois</strong>
                        </label>
                        @if(session()->get('userdata')['user_profil'] == '16')
                        <select id="mois" class="select2 form-select form-select-lg modern-facture-select">
                            <option @if($mois_actuel == '02') selected @endif value="01">JANVIER</option>
                            <option @if($mois_actuel == '03') selected @endif value="02">FEVRIER</option>
                            <option @if($mois_actuel == '04') selected @endif value="03">MARS</option>
                            <option @if($mois_actuel == '05') selected @endif value="04">AVRIL</option>
                            <option @if($mois_actuel == '06') selected @endif value="05">MAI</option>
                            <option @if($mois_actuel == '07') selected @endif value="06">JUIN</option>
                            <option @if($mois_actuel == '08') selected @endif value="07">JUILLET</option>
                            <option @if($mois_actuel == '09') selected @endif value="08">AOÛT</option>
                            <option @if($mois_actuel == '10') selected @endif value="09">SEPTEMBRE</option>
                            <option @if($mois_actuel == '11') selected @endif value="10">OCTOBRE</option>
                            <option @if($mois_actuel == '12') selected @endif value="11">NOVEMBRE</option>
                            <option @if($mois_actuel == '01') selected @endif value="12">DECEMBRE</option>
                        </select>
                        @else
                        <select id="mois" class="select2 form-select form-select-lg">
                            @if($mois_actuel == '02')<option selected value="01">JANVIER</option>@endif
                            @if($mois_actuel == '03')<option selected value="02">FEVRIER</option>@endif
                            @if($mois_actuel == '04')<option selected value="03">MARS</option>@endif
                            @if($mois_actuel == '05')<option selected value="04">AVRIL</option>@endif
                            @if($mois_actuel == '06')<option selected value="05">MAI</option>@endif
                            @if($mois_actuel == '07')<option selected value="06">JUIN</option>@endif
                            @if($mois_actuel == '08')<option selected value="07">JUILLET</option>@endif
                            @if($mois_actuel == '09')<option selected value="08">AOÛT</option>@endif
                            @if($mois_actuel == '10')<option selected value="09">SEPTEMBRE</option>@endif
                            @if($mois_actuel == '11')<option selected value="10">OCTOBRE</option>@endif
                            @if($mois_actuel == '12')<option selected value="11">NOVEMBRE</option>@endif
                            @if($mois_actuel == '01')<option selected value="12">DECEMBRE</option>@endif
                        </select>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 col-form-label">
                    <div class="col-md-12 mb-4">
                        <label for="annee" class="modern-facture-label">
                            <strong>Sélectionnez l'année</strong>
                        </label>
                        <select id="annee" class="select2 form-select form-select-lg modern-facture-select">
                            @if($mois_actuel == '01')
                                @if(session()->get('userdata')['user_profil'] == '16')
                                    <option value="{{$annee_actuel}}">{{$annee_actuel}}</option>
                                    <option value="{{$annee_actuel-1}}">{{$annee_actuel-1}}</option>
                                @else
                                    <option value="{{$annee_actuel-1}}">{{$annee_actuel-1}}</option>
                                @endif
                            @else
                            <option value="{{$annee_actuel}}">{{$annee_actuel}}</option>
                            @if(session()->get('userdata')['user_profil'] == '16')
                                <option value="{{$annee_actuel-1}}">{{$annee_actuel-1}}</option>
                            @endif
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-form-label btn_afficher">
                    <button id="btn_affiche_visualisation" onclick="recherche_affiche_donnees_facturation_mensuelle();" type="button" class="modern-facture-btn">
                        <i class="ti ti-search me-1" aria-hidden="true"></i>
                        Rechercher et afficher
                    </button>
                </div>
            </div>
        </div>
        @endif

        @if(session()->get('userdata')['user_profil'] <= '10')
          <div class="alert alert-danger d-flex align-items-center" role="alert">
            <span class="alert-icon text-danger me-2">
            <i class="ti ti-x ti-xs"></i>
            </span>
            Ce menu est réservé qu'aux prestataires. Vous pouvez néanmoins l'afficher en vous connectant en tant que le prestataire en question.
          </div>
        @endif
      </div>
    </div>
  </div>
  <div id="div_retour" class="col-12" aria-live="polite"></div>
</div>
<input type="hidden" id="input_facture_email" value="{{session()->get('userdata')['facture_email']}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
@if($theme_clinique)
<script>
    $(function() {
        appelle_formulaire_facturation_mensuelle('facturation_externe');
    });
</script>
@elseif($theme_pharmacie)
<script>
    $(function() {
        appelle_formulaire_facturation_mensuelle('bon_non_complementaires');
    });
</script>
@endif
