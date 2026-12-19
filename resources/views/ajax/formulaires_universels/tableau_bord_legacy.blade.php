@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    .dashboard-page {
        --dash-ink: #2d2528;
        --dash-muted: #7c6e71;
        --dash-line: #f0dfe0;
        --dash-panel: #fff;
        --dash-canvas: #fff8f8;
        --dash-accent: #d71920;
        --dash-accent-dark: #a90f16;
        --dash-accent-soft: #fff1f1;
        --dash-warm: #d1a353;
        max-width: 1540px;
        padding: 24px clamp(14px, 2.4vw, 36px) 48px !important;
        color: var(--dash-ink);
    }

    .dashboard-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
        padding: 24px 28px;
        overflow: hidden;
        border-radius: 18px;
        background: #174e70;
        color: #fff;
    }

    .dashboard-hero::after {
        position: absolute;
        top: -88px;
        right: 9%;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255,255,255,.035), 0 0 0 58px rgba(255,255,255,.025);
        content: "";
        pointer-events: none;
    }

    .dashboard-hero__main {
        position: relative;
        z-index: 1;
    }

    .dashboard-hero__eyebrow {
        margin-bottom: 6px;
        color: #b9dff1;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .dashboard-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.45rem, 2.5vw, 2.1rem);
        font-weight: 700;
        letter-spacing: -0.025em;
    }

    .dashboard-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 9px;
        color: #c7dce8;
        font-size: 0.86rem;
    }

    .dashboard-breadcrumb a {
        color: #dcecf4;
        font-weight: 650;
        text-decoration: none;
    }

    .dashboard-hero__tag {
        position: relative;
        z-index: 1;
        padding: 10px 14px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 10px;
        background: rgba(255,255,255,.07);
        color: #e6f2f7;
        font-size: 0.82rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .modern-tabs-container {
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        min-height: 430px;
        overflow: hidden;
        border: 1px solid var(--dash-line);
        border-radius: 18px;
        background: var(--dash-panel);
        box-shadow: 0 14px 40px rgba(23, 73, 102, 0.08);
    }

    .modern-tabs-container .nav-tabs {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
        padding: 20px 14px;
        border: 0;
        border-right: 1px solid var(--dash-line);
        background: #f5f9fb;
    }

    .modern-tabs-container .nav-item {
        width: 100%;
    }

    .modern-tabs-container .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 58px;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: transparent;
        color: #61798a;
        text-align: left;
        transition: background 160ms ease, color 160ms ease, border-color 160ms ease;
    }

    .modern-tabs-container .nav-link strong {
        font-size: 0.76rem;
        font-weight: 750;
        line-height: 1.3;
        letter-spacing: 0.025em;
    }

    .modern-tabs-container .nav-link:hover {
        border-color: #dce9f0;
        background: #fff;
        color: var(--dash-accent-dark);
    }

    .modern-tabs-container .nav-link.active {
        border-color: #cde2ed;
        background: #e6f2f8;
        color: var(--dash-accent-dark);
        box-shadow: inset 3px 0 0 var(--dash-accent);
    }

    .modern-tabs-container .nav-link .badge {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 10px;
        background: #e5f1f7;
        color: #39799a;
        font-size: 1rem;
    }

    .modern-tabs-container .nav-item:nth-child(3n + 2) .nav-link .badge {
        background: #e0f1f4;
        color: #378099;
    }

    .modern-tabs-container .nav-item:nth-child(3n) .nav-link .badge {
        background: #e8eff9;
        color: #4a739d;
    }

    .modern-tabs-container .nav-link.active .badge {
        background: var(--dash-accent);
        color: #fff;
    }

    .modern-tabs-container .tab-content {
        min-width: 0;
        padding: clamp(20px, 3vw, 36px);
        background: #fff;
    }

    .modern-tabs-container .tab-pane {
        min-height: 340px;
    }

    .modern-alert-info {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
        padding: 16px 18px !important;
        border: 1px solid #d8e7ef;
        border-left: 4px solid var(--dash-accent) !important;
        border-radius: 12px;
        background: #f0f7fb !important;
        color: #36576a;
        font-weight: 650;
    }

    .modern-alert-info i {
        color: var(--dash-accent);
        font-size: 1.5rem !important;
    }

    .modern-date-form {
        padding: clamp(18px, 3vw, 30px) !important;
        border: 1px solid var(--dash-line) !important;
        border-radius: 14px !important;
        background: #fbfcfb !important;
        box-shadow: none !important;
    }

    .modern-date-form > .d-flex {
        align-items: end;
        gap: 16px !important;
    }

    .modern-date-form > .d-flex > div {
        min-width: min(200px, 100%) !important;
    }

    .modern-label {
        display: block;
        margin-bottom: 8px;
        color: #3d5d70;
        font-size: 0.88rem !important;
        font-weight: 700;
    }

    .modern-label i {
        color: var(--dash-accent) !important;
    }

    .modern-date-input {
        min-height: 48px;
        padding: 10px 13px !important;
        border: 1px solid #d2e3ed !important;
        border-radius: 9px !important;
        background: #fff;
        color: var(--dash-ink);
        font-weight: 550;
    }

    .modern-date-input:focus {
        border-color: #62add1 !important;
        box-shadow: 0 0 0 3px rgba(37,135,185,.14) !important;
        outline: none;
    }

    .modern-btn-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 48px;
        padding: 10px 18px !important;
        border: 0;
        border-radius: 9px !important;
        background: var(--dash-accent) !important;
        color: #fff;
        font-weight: 700;
        box-shadow: 0 7px 16px rgba(37,135,185,.22);
        transition: background 160ms ease, transform 160ms ease;
    }

    .modern-btn-search:hover {
        transform: translateY(-1px);
        background: var(--dash-accent-dark) !important;
        color: #fff;
    }

    .alert-danger-modern {
        padding: 17px 19px;
        border: 1px solid #f0d7d4;
        border-left: 4px solid #bc625c;
        border-radius: 12px;
        background: #fcf3f1;
        color: #804943;
        font-weight: 600;
    }

    .dashboard-report-modal .modal-dialog {
        max-width: none;
        height: 100%;
        margin: 0;
    }

    .dashboard-report-modal .modal-content {
        height: 100vh;
        border: 0;
        border-radius: 0;
        background: #f2f8fc;
    }

    .dashboard-report-modal .modal-header {
        position: sticky;
        top: 0;
        z-index: 3;
        min-height: 76px;
        padding: 14px clamp(16px, 3vw, 36px);
        border-bottom: 1px solid var(--dash-line);
        background: #fff;
    }

    .dashboard-report-modal .modal-title {
        color: var(--dash-ink);
        font-size: 1.1rem;
        font-weight: 750;
    }

    .dashboard-report-period {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-left: 14px;
        padding: 7px 10px;
        border-radius: 8px;
        background: #e6f2f8;
        color: var(--dash-accent-dark);
        font-size: 0.8rem;
        font-weight: 650;
    }

    .dashboard-report-modal .modal-body {
        overflow: auto;
        padding: clamp(14px, 2.5vw, 32px);
    }

    .dashboard-report-content {
        min-height: 100%;
        padding: clamp(16px, 2.5vw, 30px);
        border: 1px solid var(--dash-line);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(31, 57, 55, 0.05);
    }

    .dashboard-page .dashboard-inline-pharmacy-results {
        min-width: 0;
        margin-top: 20px;
    }

    .dashboard-page .dashboard-inline-pharmacy-results .dashboard-report-loading {
        min-height: 180px;
        border: 1px solid var(--dash-line);
        border-radius: 14px;
        background: #fff;
    }

    .dashboard-report-loading {
        display: grid;
        min-height: 42vh;
        place-items: center;
        color: var(--dash-muted);
        font-weight: 650;
    }

    .dashboard-report-loading .sk-wave {
        margin: 0 auto 14px;
    }

    @media (max-width: 991.98px) {
        .modern-tabs-container {
            grid-template-columns: 220px minmax(0, 1fr);
        }

        .modern-tabs-container .nav-tabs {
            padding: 14px 10px;
        }

        .modern-tabs-container .tab-content {
            padding: 22px;
        }
    }

    @media (max-width: 767.98px) {
        .dashboard-page {
            padding: 14px 10px 30px !important;
        }

        .dashboard-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .dashboard-hero__tag {
            white-space: normal;
        }

        .modern-tabs-container {
            display: flex;
            flex-direction: column;
        }

        .modern-tabs-container .nav-tabs {
            flex-direction: row;
            flex-wrap: nowrap;
            gap: 8px;
            overflow-x: auto;
            border-right: 0;
            border-bottom: 1px solid var(--dash-line);
        }

        .modern-tabs-container .nav-item {
            width: auto;
            flex: 0 0 auto;
        }

        .modern-tabs-container .nav-link {
            width: auto;
            max-width: 235px;
        }

        .modern-tabs-container .nav-link.active {
            box-shadow: inset 0 -3px 0 var(--dash-accent);
        }

        .modern-tabs-container .tab-content {
            padding: 18px;
        }

        .modern-date-form > .d-flex {
            align-items: stretch;
            flex-direction: column;
        }

        .modern-date-form > .d-flex > div {
            width: 100%;
        }
    }
</style>
<style>
    .dashboard-page .modern-tabs-container {
        display: block;
        min-height: 0;
        border-color: #d3e4ed;
    }

    .dashboard-tab-selector-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 22px 14px;
        background: #fff;
    }

    .dashboard-tab-selector-heading__title {
        display: block;
        color: var(--dash-ink);
        font-size: .96rem;
        font-weight: 750;
    }

    .dashboard-tab-selector-heading__hint {
        display: block;
        margin-top: 4px;
        color: var(--dash-muted);
        font-size: .78rem;
    }

    .dashboard-page .modern-tabs-container .nav-tabs {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(205px, 1fr));
        align-items: stretch;
        gap: 10px;
        padding: 0 20px 19px;
        border: 0;
        border-bottom: 1px solid var(--dash-line);
        background: #fff;
    }

    .dashboard-page .modern-tabs-container .nav-item {
        width: auto;
        min-width: 0;
    }

    .dashboard-page .modern-tabs-container .nav-link {
        position: relative;
        min-height: 76px;
        border: 1px solid #dce8ee;
        border-radius: 12px;
        background: #f8fbfd;
        color: #536f80;
    }

    .dashboard-page .modern-tabs-container .nav-link:hover {
        border-color: #9dc6db;
        background: #f1f8fb;
        color: var(--dash-accent-dark);
    }

    .dashboard-page .modern-tabs-container .nav-link.active {
        border-color: #5da4c9;
        background: #e7f3f9;
        box-shadow: inset 0 3px 0 var(--dash-accent);
        color: #145f8b;
    }

    .dashboard-page .modern-tabs-container .nav-link .badge {
        width: 40px;
        height: 40px;
        flex-basis: 40px;
        border-radius: 11px;
        background: #e4f0f7;
        color: #287ca4;
    }

    .dashboard-page .modern-tabs-container .nav-link.active .badge {
        background: var(--dash-accent);
        color: #fff;
    }

    .dashboard-page .modern-tabs-container .tab-content {
        padding: clamp(18px, 2.5vw, 30px);
    }

    @media (max-width: 767.98px) {
        .dashboard-tab-selector-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 16px 16px 12px;
        }

        .dashboard-page .modern-tabs-container .nav-tabs {
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 8px;
            overflow: visible;
            padding: 0 14px 15px;
        }

        .dashboard-page .modern-tabs-container .nav-item {
            width: auto;
            flex: initial;
        }

        .dashboard-page .modern-tabs-container .nav-link {
            width: 100%;
            max-width: none;
            min-height: 68px;
        }
    }
</style>
<style>
    .dashboard-page {
        background: linear-gradient(180deg, #fff 0%, #fff8f8 100%);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    }

    .dashboard-page .dashboard-hero {
        position: relative;
        align-items: center;
        justify-content: space-between;
        flex-direction: row;
        gap: 24px;
        min-height: 176px;
        padding: 30px clamp(22px, 3vw, 36px);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 22px;
        background: linear-gradient(118deg, #282326 0%, #43272c 58%, #8f151d 100%);
        box-shadow: 0 18px 40px rgba(90,18,24,.16);
        color: #fff;
    }

    .dashboard-page .dashboard-hero::before,
    .dashboard-page .dashboard-hero::after {
        position: absolute;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        box-shadow: none;
        content: "";
        pointer-events: none;
        pointer-events: none;
    }

    .dashboard-page .dashboard-hero::before {
        top: -110px;
        right: 80px;
        width: 300px;
        height: 300px;
    }

    .dashboard-page .dashboard-hero::after {
        top: -68px;
        right: 122px;
        width: 216px;
        height: 216px;
    }

    .dashboard-page .dashboard-hero__main,
    .dashboard-page .dashboard-hero__mark {
        position: relative;
        z-index: 1;
    }

    .dashboard-page .dashboard-hero__main {
        min-width: 0;
        flex: 1 1 auto;
    }

    .dashboard-page .dashboard-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        color: #ffd5d7;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .dashboard-page .dashboard-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.55rem, 3vw, 2.2rem);
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .dashboard-page .dashboard-hero p {
        max-width: 600px;
        margin: 9px 0 0;
        color: rgba(255,255,255,.78);
        font-size: .9rem;
    }

    .dashboard-page .dashboard-breadcrumb {
        margin-top: 10px;
        color: rgba(255,255,255,.66);
        font-size: .78rem;
    }

    .dashboard-page .dashboard-breadcrumb a {
        color: #ffe4e5;
        font-weight: 700;
        text-decoration: none;
    }

    .dashboard-page .dashboard-hero__mark {
        display: grid;
        width: 86px;
        height: 86px;
        flex: 0 0 86px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 25px;
        background: rgba(255,255,255,.08);
        color: #ffe4e5;
        font-size: 2.5rem;
        transform: rotate(4deg);
    }

    .dashboard-page .modern-tabs-container {
        display: grid;
        grid-template-columns: 285px minmax(0, 1fr);
        min-height: 480px;
        overflow: hidden;
        border: 1px solid var(--dash-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 16px 42px rgba(62,25,29,.08);
    }

    .dashboard-page .dashboard-tab-sidebar {
        min-width: 0;
        padding: 20px 16px;
        border-right: 1px solid var(--dash-line);
        background: linear-gradient(180deg, #fffafa 0%, #fff 100%);
    }

    .dashboard-page .dashboard-tab-selector-heading {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
        margin-bottom: 16px;
        padding: 2px 3px 17px;
        border-bottom: 1px solid var(--dash-line);
        background: transparent;
    }

    .dashboard-page .dashboard-tab-selector-heading__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 13px;
        background: var(--dash-accent-soft);
        color: var(--dash-accent);
        font-size: 1.2rem;
    }

    .dashboard-page .dashboard-tab-selector-heading__title {
        color: var(--dash-ink);
        font-size: .88rem;
    }

    .dashboard-page .dashboard-tab-selector-heading__hint {
        max-width: 185px;
        line-height: 1.45;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-tabs {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-item {
        width: 100%;
        min-width: 0;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link {
        display: flex;
        width: 100%;
        min-height: 62px;
        max-width: none;
        padding: 10px 11px;
        border: 1px solid transparent;
        border-radius: 12px;
        background: transparent;
        color: #63565a;
        text-align: left;
        white-space: normal;
        transition: border-color .18s ease, background .18s ease, color .18s ease, transform .18s ease;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link strong {
        font-size: .72rem;
        line-height: 1.35;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link:hover {
        transform: translateX(2px);
        border-color: #f1d7d9;
        background: #fff;
        color: var(--dash-accent-dark);
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link.active {
        border-color: #efc8ca;
        background: linear-gradient(100deg, #fff0f0 0%, #fffafa 100%);
        box-shadow: inset 3px 0 0 var(--dash-accent), 0 5px 14px rgba(169,15,22,.06);
        color: var(--dash-accent-dark);
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link .badge {
        display: grid;
        width: 38px;
        height: 38px;
        flex-basis: 38px;
        place-items: center;
        padding: 0 !important;
        border-radius: 11px;
        background: #fff0f0;
        color: var(--dash-accent-dark);
        line-height: 1;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link.active .badge {
        background: var(--dash-accent);
        color: #fff;
    }

    .dashboard-page .modern-tabs-container .tab-content {
        min-width: 0;
        padding: clamp(20px, 3vw, 38px);
        background: #fff;
    }

    .dashboard-page .modern-alert-info {
        border-color: #f2dadd;
        border-left-color: var(--dash-accent) !important;
        border-radius: 14px;
        background: linear-gradient(110deg, #fff1f1, #fffafa) !important;
        color: #4a3033;
    }

    .dashboard-page .modern-alert-info i {
        color: var(--dash-accent) !important;
    }

    .dashboard-page .modern-alert-info > i {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border: 1px solid #f0d2d4;
        border-radius: 14px;
        background: #fff;
        font-size: 1.3rem !important;
        line-height: 1;
        margin: 0;
    }

    .dashboard-page .dashboard-hero__mark > i,
    .dashboard-page .dashboard-tab-selector-heading__icon > i {
        display: inline-flex;
        width: 1em;
        height: 1em;
        flex: 0 0 1em;
        align-items: center;
        justify-content: center;
        margin: 0;
        line-height: 1;
        vertical-align: middle;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link .badge > i {
        position: relative;
        display: block;
        width: 1em;
        height: 1em;
        margin: 0;
        line-height: 1;
    }

    .dashboard-page .dashboard-tab-sidebar .nav-link .badge > i::before {
        position: absolute;
        top: 50%;
        left: 50%;
        line-height: 1;
        transform: translate(-50%, -50%);
    }

    .dashboard-page .modern-alert-info__copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 4px;
    }

    .dashboard-page .modern-alert-info__copy strong {
        color: var(--dash-ink);
        font-size: .9rem;
        font-weight: 750;
    }

    .dashboard-page .modern-alert-info__copy span {
        color: var(--dash-muted);
        font-size: .8rem;
        font-weight: 500;
    }

    .dashboard-page .modern-date-form {
        border-color: var(--dash-line) !important;
        border-radius: 16px !important;
        background: #fffafa !important;
        box-shadow: 0 10px 26px rgba(62,25,29,.055) !important;
    }

    .dashboard-page .dashboard-date-fields {
        gap: 16px !important;
    }

    .dashboard-page .dashboard-date-field {
        flex: 1 1 220px;
    }

    .dashboard-page .dashboard-date-action {
        display: flex;
        min-width: 200px;
        flex: 1 1 200px;
        align-items: flex-end;
    }

    .dashboard-page .modern-label {
        color: #433538;
    }

    .dashboard-page .modern-date-input {
        border-color: #ead7d9 !important;
        border-radius: 10px !important;
    }

    .dashboard-page .modern-date-input:focus {
        border-color: var(--dash-accent) !important;
        box-shadow: 0 0 0 3px rgba(215,25,32,.12) !important;
    }

    .dashboard-page .modern-btn-search {
        border-radius: 10px !important;
        background: linear-gradient(135deg, var(--dash-accent), var(--dash-accent-dark)) !important;
        box-shadow: 0 8px 18px rgba(169,15,22,.2);
    }

    .dashboard-page .modern-btn-search:hover {
        background: linear-gradient(135deg, var(--dash-accent-dark), #7d0d13) !important;
    }

    .dashboard-page .alert-danger-modern {
        border-color: #f0cdd0;
        border-left-color: var(--dash-accent);
        border-radius: 14px;
        background: #fff3f3;
        color: #79252b;
    }

    .dashboard-page .dashboard-report-modal .modal-content {
        background: #fff8f8;
    }

    .dashboard-page .dashboard-report-modal .modal-header {
        border-bottom-color: var(--dash-line);
        box-shadow: 0 4px 16px rgba(62,25,29,.04);
    }

    .dashboard-page .dashboard-report-period {
        border: 1px solid #f0d2d4;
        border-radius: 999px;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-dark);
    }

    .dashboard-page .dashboard-report-content {
        border-color: var(--dash-line);
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(62,25,29,.06);
    }

    @media (max-width: 991.98px) {
        .dashboard-page .modern-tabs-container {
            grid-template-columns: 250px minmax(0, 1fr);
        }

        .dashboard-page .dashboard-tab-sidebar {
            padding: 17px 12px;
        }
    }

    @media (max-width: 767.98px) {
        .dashboard-page .modern-tabs-container {
            display: flex;
            flex-direction: column;
        }

        .dashboard-page .dashboard-tab-sidebar {
            padding: 16px 14px 0;
            border-right: 0;
            border-bottom: 1px solid var(--dash-line);
        }

        .dashboard-page .dashboard-tab-selector-heading {
            flex-direction: row;
            margin-bottom: 12px;
            padding-bottom: 13px;
        }

        .dashboard-page .dashboard-tab-sidebar .nav-tabs {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 12px;
            scrollbar-color: #e3a9ad #fff1f1;
            scrollbar-width: thin;
        }

        .dashboard-page .dashboard-tab-sidebar .nav-item {
            flex: 0 0 225px;
        }

        .dashboard-page .dashboard-tab-sidebar .nav-link {
            min-height: 64px;
        }

        .dashboard-page .dashboard-tab-sidebar .nav-link.active {
            box-shadow: inset 0 -3px 0 var(--dash-accent), 0 5px 14px rgba(169,15,22,.06);
        }

        .dashboard-page .modern-tabs-container .tab-content {
            padding: 18px 14px;
        }

        .dashboard-page .dashboard-date-fields {
            align-items: stretch;
            flex-direction: column;
        }

        .dashboard-page .dashboard-date-field,
        .dashboard-page .dashboard-date-action {
            width: 100%;
        }
    }

    @media (max-width: 600px) {
        .dashboard-page .dashboard-hero {
            min-height: 0;
            padding: 24px 20px;
        }

        .dashboard-page .dashboard-hero__mark {
            display: none;
        }
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero {
        background: linear-gradient(115deg, #5e121c, #8f1d2c 68%, #a92a39);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero__eyebrow {
        color: #ffd9dd;
    }

    .dashboard-page .dashboard-pharmacy-tabs {
        grid-template-columns: minmax(0, 1fr);
        grid-template-rows: auto minmax(0, 1fr);
        min-height: 0;
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 20px;
        padding: 18px 24px;
        border-right: 0;
        border-bottom: 1px solid var(--dash-line);
        background: linear-gradient(110deg, #fff7f7, #fff 75%);
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-selector-heading {
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-selector-heading__icon {
        background: #fff0f1;
        color: var(--dash-accent);
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-selector-heading__title {
        font-size: 1rem;
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-selector-heading__hint {
        max-width: 430px;
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-tabs {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-item {
        width: auto;
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link {
        min-height: 48px;
        padding: 7px 14px;
        border: 1px solid #efcdd1;
        border-radius: 12px;
        background: #fff;
        color: var(--dash-accent-dark);
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link.active {
        border-color: var(--dash-accent);
        background: #fff1f2;
        box-shadow: inset 0 -3px 0 var(--dash-accent);
        color: var(--dash-accent-dark);
    }

    .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link .badge {
        width: 32px;
        height: 32px;
        flex-basis: 32px;
        border-radius: 9px;
        background: var(--dash-accent);
        color: #fff;
    }

    .dashboard-page .dashboard-pharmacy-tabs .tab-content {
        padding: clamp(18px, 2.5vw, 30px);
    }

    @media (max-width: 767.98px) {
        .dashboard-page .dashboard-pharmacy-tabs {
            display: flex;
            flex-direction: column;
        }

        .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar {
            display: flex;
            align-items: stretch;
            flex-direction: column;
            gap: 12px;
            padding: 16px 14px 12px;
        }

        .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-selector-heading {
            align-items: center;
        }

        .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-tabs {
            justify-content: flex-start;
            overflow: visible;
        }

        .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-item {
            flex: 1 1 auto;
        }

        .dashboard-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link {
            width: 100%;
        }

        .dashboard-page .dashboard-pharmacy-tabs .tab-content {
            padding: 16px 12px;
        }
    }

    .dashboard-page.dashboard-pharmacy-page {
        --dash-ink: #173c3f;
        --dash-muted: #687d79;
        --dash-line: #d9e7e0;
        --dash-panel: #fff;
        --dash-canvas: #fff;
        --dash-accent: #1b9a91;
        --dash-accent-dark: #105b64;
        --dash-accent-soft: #e1f1eb;
        --dash-warm: #d2aa5e;
        background: var(--dash-canvas);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero {
        min-height: 184px;
        border: 0;
        /* border-left: 6px solid #62d2bf; */
        border-radius: 7px 26px 7px 26px;
        /* background: linear-gradient(118deg, #123a42 0%, #105d65 62%, #168e83 100%); */
        box-shadow: 0 14px 32px rgba(15, 63, 67, 0.16);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero::before,
    .dashboard-page.dashboard-pharmacy-page .dashboard-hero::after {
        border: 0;
        background: rgba(144, 226, 204, 0.08);
        box-shadow: none;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero::before {
        top: -110px;
        right: 7%;
        width: 310px;
        height: 310px;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero::after {
        top: -55px;
        right: 11%;
        width: 205px;
        height: 205px;
        background: rgba(214, 242, 223, 0.07);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero__eyebrow {
        color: #a7e8d8;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-hero__mark {
        border-color: rgba(196, 241, 222, 0.26);
        border-radius: 20px 8px 20px 8px;
        background: rgba(225, 247, 235, 0.12);
        color: #b6efdc;
        transform: none;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs {
        grid-template-columns: minmax(0, 1fr);
        grid-template-rows: auto minmax(0, 1fr);
        border-color: var(--dash-line);
        border-radius: 8px 22px 8px 22px;
        background: #fff;
        box-shadow: 0 12px 34px rgba(19, 61, 63, 0.075);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar {
        background: linear-gradient(105deg, #eaf4ed 0%, #f5f7f0 100%);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-tab-selector-heading__icon {
        border-radius: 10px 4px 10px 4px;
        background: #d8eee4;
        color: var(--dash-accent-dark);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link {
        border-color: #c9dfd7;
        border-radius: 8px;
        color: var(--dash-accent-dark);
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link:hover {
        border-color: #84c9ba;
        background: #f5fbf7;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link.active {
        border-color: var(--dash-accent-dark);
        background: var(--dash-accent-dark);
        box-shadow: inset 0 -3px 0 #53c9b0;
        color: #fff;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link .badge,
    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar .nav-link.active .badge {
        background: #b9e8d9;
        color: #104e56;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .tab-content {
        background: #fff;
    }

    .dashboard-page.dashboard-pharmacy-page .modern-alert-info {
        border-color: #d2e8de;
        border-left-color: var(--dash-accent) !important;
        border-radius: 8px 15px 8px 15px;
        background: linear-gradient(105deg, #edf6ef, #f8faf5) !important;
        color: var(--dash-ink);
    }

    .dashboard-page.dashboard-pharmacy-page .modern-alert-info > i {
        border-color: #cce5db;
        border-radius: 10px 4px 10px 4px;
        background: #fff;
    }

    .dashboard-page.dashboard-pharmacy-page .modern-date-form {
        border-color: #d5e4dc !important;
        border-top: 3px solid var(--dash-accent) !important;
        border-radius: 7px 16px 7px 16px !important;
        background: #fbfcf8 !important;
        box-shadow: 0 8px 22px rgba(20, 70, 67, 0.06) !important;
    }

    .dashboard-page.dashboard-pharmacy-page .modern-label {
        color: var(--dash-ink);
    }

    .dashboard-page.dashboard-pharmacy-page .modern-date-input {
        border-color: #cfdfd7 !important;
        border-radius: 7px !important;
        background: #fff !important;
    }

    .dashboard-page.dashboard-pharmacy-page .modern-date-input:focus {
        border-color: var(--dash-accent) !important;
        box-shadow: 0 0 0 3px rgba(27, 154, 145, 0.14) !important;
    }

    .dashboard-page.dashboard-pharmacy-page .modern-btn-search {
        border-radius: 7px !important;
        background: linear-gradient(120deg, #105b64, #1b9a91) !important;
        box-shadow: 0 7px 16px rgba(16, 91, 100, 0.19);
    }

    .dashboard-page.dashboard-pharmacy-page .modern-btn-search:hover {
        background: linear-gradient(120deg, #0d4c55, #147e78) !important;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: start;
        gap: 16px;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search,
    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-results {
        min-width: 0;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .modern-alert-info {
        margin-bottom: 12px;
        align-items: flex-start;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .modern-date-form {
        padding: 14px 18px !important;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-fields {
        flex-direction: row;
        align-items: flex-end;
        gap: 12px !important;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-field {
        min-width: 180px;
        flex: 1 1 220px;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-action {
        min-width: 180px;
        flex: 0 0 180px;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-action {
        display: block;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card {
        display: grid;
        grid-template-columns: 230px minmax(0, 1fr);
        overflow: hidden;
        border: 1px solid #d7e0eb;
        border-top: 5px solid #12a59a;
        border-radius: 7px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(18, 38, 61, 0.08);
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__header {
        display: flex;
        flex-wrap: wrap;
        min-height: 94px;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-right: 1px solid #29415e;
        background: #192f4a;
        color: #fff;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 6px;
        background: #12a59a;
        color: #fff;
        font-size: 19px;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__copy {
        display: grid;
        gap: 2px;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__copy span {
        color: #76ded2;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__copy strong {
        color: #fff;
        font-size: 0.98rem;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__status {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        border: 1px solid #e2e9ef;
        border-radius: 999px;
        background: #edf2f6;
        color: #62758a;
        font-size: 0.68rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__status-wrap {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 10px;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__status.is-active {
        border-color: #acdcca;
        background: #dff4ea;
        color: #18745f;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card__form {
        border: 0 !important;
        border-radius: 0 !important;
        background: #f3f6fa !important;
        box-shadow: none !important;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card .modern-label {
        margin-bottom: 7px;
        color: #50647b;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card .modern-date-input {
        min-height: 44px;
        border: 1px solid #cbd6e2 !important;
        border-radius: 4px !important;
        background: #fff !important;
        color: #1d2e45;
        font-size: 0.86rem;
        font-weight: 650;
    }

    .dashboard-page.dashboard-pharmacy-page .period-search-card .modern-date-input:focus {
        border-color: #12a59a !important;
        box-shadow: 0 0 0 3px rgba(18, 165, 154, 0.13) !important;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-inline-pharmacy-results {
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-inline-pharmacy-results > .modern-pharma-container {
        width: 100%;
        margin: 0;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-empty {
        display: flex;
        min-height: 260px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 24px;
        border: 1px dashed #cbded3;
        border-radius: 12px;
        background: #f9fbf7;
        color: var(--dash-muted);
        text-align: center;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-empty i {
        color: var(--dash-accent);
        font-size: 1.6rem;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-empty strong {
        color: var(--dash-ink);
        font-size: 0.9rem;
    }

    .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-empty span {
        max-width: 250px;
        font-size: 0.78rem;
    }

    @media (max-width: 991.98px) {
        .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-layout {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .dashboard-page.dashboard-pharmacy-page .period-search-card {
            grid-template-columns: 210px minmax(0, 1fr);
        }
    }

    @media (max-width: 767.98px) {
        .dashboard-page.dashboard-pharmacy-page .dashboard-hero {
            min-height: 0;
            border-left-width: 4px;
            border-radius: 6px 18px 6px 18px;
        }

        .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-layout {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .dashboard-page.dashboard-pharmacy-page .period-search-card {
            display: block;
        }

        .dashboard-page.dashboard-pharmacy-page .period-search-card__header {
            min-height: 82px;
            border-right: 0;
            border-bottom: 1px solid #29415e;
        }

        .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-fields {
            flex-direction: column;
            align-items: stretch;
        }

        .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-field,
        .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-search .dashboard-date-action {
            width: 100%;
            min-width: 0;
            flex: 0 0 auto;
        }

        .dashboard-page.dashboard-pharmacy-page .dashboard-pharmacy-tabs .dashboard-tab-sidebar {
            background: #eaf4ed;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y dashboard-page {{ session()->get('userdata')['user_profil'] == '12' ? 'dashboard-pharmacy-page' : '' }}">


    <div class="col-xl-12">
    <div class="modern-tabs-container {{ session()->get('userdata')['user_profil'] == '12' ? 'dashboard-pharmacy-tabs' : '' }}">
      <nav class="dashboard-tab-sidebar" aria-label="Rubriques du tableau de bord">
        <div class="dashboard-tab-selector-heading">
            <span class="dashboard-tab-selector-heading__icon" aria-hidden="true">
                <i class="ti {{ session()->get('userdata')['user_profil'] == '12' ? 'ti-shopping-cart' : 'ti-layout-dashboard' }}"></i>
            </span>
            <div>
                <span class="dashboard-tab-selector-heading__title">
                    @if(session()->get('userdata')['user_profil'] == '12')
                        Activité de la pharmacie
                    @else
                        Espaces disponibles
                    @endif
                </span>
                <span class="dashboard-tab-selector-heading__hint">
                    @if(session()->get('userdata')['user_profil'] == '12')
                        Consultez les bons simples servis et leurs informations.
                    @else
                        Choisissez une rubrique pour afficher son activité.
                    @endif
                </span>
            </div>
        </div>
      <ul class="nav nav-tabs nav-fill" role="tablist">
        @if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
        <!-- CLINIQUE -->
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('consultations_clinique');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#consultations_clinique" aria-controls="consultations_clinique" aria-selected="true">
                <span class="badge"><i class="ti ti-user"></i></span>
                <strong>BONS DE CONSULTATIONS</strong>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('analyse_radio');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#analyse_radio" aria-controls="analyse_radio" aria-selected="false">
                <span class="badge"><i class="ti ti-flask"></i></span>
                <strong>BONS D'ANALYSES & RADIOS</strong>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('hospit_maternite');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#hospit_maternite" aria-controls="hospit_maternite" aria-selected="false">
                <span class="badge"><i class="ti ti-stethoscope"></i></span>
                <strong>HOSPITALISATIONS & MATERNITES</strong>
            </button>
        </li>
        @endif

        @if(session()->get('userdata')['user_profil'] == '12')
        <!-- PHARMACIE -->
        {{-- <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('bon_non_complementaires');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#bon_non_complementaires" aria-controls="bon_non_complementaires" aria-selected="true">
                <span class="badge"><i class="ti ti-shopping-cart"></i></span>
                <strong>BONS SIMPLES</strong>
            </button>
        </li> --}}
        {{-- <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('bon_complementaires');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#bon_complementaires" aria-controls="bon_complementaires" aria-selected="false">
                <span class="badge"><i class="ti ti-shopping-cart"></i></span>
                <strong>BONS COMPLEMENTAIRES</strong>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('tout_bons_confondus');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tout_bons_confondus" aria-controls="tout_bons_confondus" aria-selected="false">
                <span class="badge"><i class="ti ti-shopping-cart"></i></span>
                <strong>TOUS LES BONS</strong>
            </button>
        </li> --}}
        @endif

        @if(session()->get('userdata')['user_profil'] == '17')
        <!-- CABINETS DENTAIRES -->
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('consultation_dentaires');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#consultation_dentaires" aria-controls="consultation_dentaires" aria-selected="true">
                <span class="badge"><i class="ti ti-user"></i></span>
                <strong>CONSULTATIONS DENTAIRES</strong>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('soins_dentaires');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#soins_dentaires" aria-controls="soins_dentaires" aria-selected="false">
                <span class="badge"><i class="ti ti-plus"></i></span>
                <strong>SOINS DENTAIRES</strong>
            </button>
        </li>
        @endif

        @if(session()->get('userdata')['user_profil'] == '16')
        <!-- OPTIQUE -->
        <li class="nav-item" role="presentation">
            <button onclick="appelle_formulaire_tableau_de_bord('optique');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#optique" aria-controls="optique" aria-selected="true">
                <span class="badge"><i class="ti ti-eye"></i></span>
                <strong>PRISES EN CHARGE OPTIQUE</strong>
            </button>
        </li>
        @endif
      </ul>
      </nav>
      <div class="tab-content">
        @if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
        <!-- CLINIQUE -->
        <div class="tab-pane fade show active" id="consultations_clinique" role="tabpanel"></div>
        <div class="tab-pane fade" id="analyse_radio" role="tabpanel"></div>
        <div class="tab-pane fade" id="hospit_maternite" role="tabpanel"></div>
        @endif

        @if(session()->get('userdata')['user_profil'] == '12')
        <!-- PHARMACIE -->
        <div class="tab-pane fade show active" id="bon_non_complementaires" role="tabpanel"></div>
        <div class="tab-pane fade" id="bon_complementaires" role="tabpanel"></div>
        <div class="tab-pane fade" id="tout_bons_confondus" role="tabpanel"></div>
        @endif

        @if(session()->get('userdata')['user_profil'] == '17')
        <!-- CABINETS DENTAIRES -->
        <div class="tab-pane fade show active" id="consultation_dentaires" role="tabpanel"></div>
        <div class="tab-pane fade" id="soins_dentaires" role="tabpanel"></div>
        @endif

        @if(session()->get('userdata')['user_profil'] == '16')
        <!-- OPTIQUE -->
        <div class="tab-pane fade active show" id="optique" role="tabpanel">
            <div class="modern-alert-info">
                <i class="ti ti-eye"></i>
                <span>Saisir la période pour afficher les données</span>
            </div>

            <div class="modern-date-form">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                    <div style="min-width:220px; flex:1;">
                        <label for="date_debut" class="modern-label">
                            <i class="ti ti-calendar me-1"></i>
                            Du <span style="color:#ef4444;">*</span> :
                        </label>
                        <input autocomplete="off" class="form-control modern-date-input" type="date" id="date_debut" placeholder="Date de début">
                    </div>
                    <div style="min-width:220px; flex:1;">
                        <label for="date_fin" class="modern-label">
                            <i class="ti ti-calendar me-1"></i>
                            Au <span style="color:#ef4444;">*</span> :
                        </label>
                        <input autocomplete="off" class="form-control modern-date-input" type="date" id="date_fin" placeholder="Date de fin" value="{{dateheure(3)}}">
                    </div>
                    <div style="min-width:200px; flex:1; display:flex; align-items:end;">
                        <button id="btn_affiche_visualisation" onclick="recherche_affiche_donnees_tableau_bord();" type="button" class="modern-btn-search w-100">
                            <i class="ti ti-search"></i>
                            <span>Rechercher & afficher</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(session()->get('userdata')['user_profil'] <= '10')
          <div class="alert-danger-modern d-flex align-items-center">
              <span style="margin-right: 1em;">
                  <i class="ti ti-x" style="font-size: 1.5em;"></i>
              </span>
              <span>
                  Ce menu est réservé aux prestataires. Veuillez utiliser la rubrique <strong>Visualisation</strong> pour accéder aux données.
              </span>
          </div>
        @endif
      </div>
    </div>
  </div>
<div class="modal fade dashboard-report-modal" id="dashboard_results_modal" tabindex="-1" aria-labelledby="dashboard_results_title" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="dashboard_results_title">Rapport d’activité</h2>
                    <span class="dashboard-report-period" id="dashboard_report_period"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer le rapport"></button>
            </div>
            <div class="modal-body">
                <div class="dashboard-report-content" id="dashboard_report_content"></div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12 d-none"></div>
</div>
<script>
    $("#div_lien_imprime").hide();
    @if(in_array((string) session()->get('userdata')['user_profil'], ['13', '14'], true))
        appelle_formulaire_tableau_de_bord('consultations_clinique');
    @elseif((string) session()->get('userdata')['user_profil'] === '12')
        appelle_formulaire_tableau_de_bord('bon_non_complementaires');
    @elseif((string) session()->get('userdata')['user_profil'] === '17')
        appelle_formulaire_tableau_de_bord('consultation_dentaires');
    @endif
</script>
