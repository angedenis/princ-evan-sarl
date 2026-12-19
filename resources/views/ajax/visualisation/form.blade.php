@if(($status ?? '') === 'toutes_demandes')
    @include('ajax.visualisation.form_centre')
@else
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
    .visualisation-form {
        --vf-ink: #14213d;
        --vf-muted: #65748b;
        --vf-line: #dfe7f3;
        --vf-paper: #fff;
        --vf-ground: #f5f8ff;
        --vf-accent: #1264e9;
        --vf-accent-dark: #0b2454;
        --vf-accent-hover: #083992;
        --vf-accent-soft: #eef4ff;
        --vf-accent-tint: #dbe8ff;
        --vf-accent-line: #c5d6f2;
        --vf-accent-shadow: rgba(11,36,84,.18);
        --vf-accent-ring: rgba(18,100,233,.14);
        --vf-accent-ring-strong: rgba(18,100,233,.25);
        color: var(--vf-ink);
    }

    .visualisation-form--approved {
        --vf-accent: #17a66a;
        --vf-accent-dark: #10794c;
        --vf-accent-hover: #0d603c;
        --vf-accent-soft: #edf9f3;
        --vf-accent-tint: #d8f2e5;
        --vf-accent-line: #b8e4cf;
        --vf-accent-shadow: rgba(16,121,76,.16);
        --vf-accent-ring: rgba(23,166,106,.14);
        --vf-accent-ring-strong: rgba(23,166,106,.24);
    }

    .visualisation-form--pending {
        --vf-accent: #17a66a;
        --vf-accent-dark: #10794c;
        --vf-accent-hover: #0d603c;
        --vf-accent-soft: #edf9f3;
        --vf-accent-tint: #d8f2e5;
        --vf-accent-line: #b8e4cf;
        --vf-accent-shadow: rgba(16,121,76,.16);
        --vf-accent-ring: rgba(23,166,106,.14);
        --vf-accent-ring-strong: rgba(23,166,106,.24);
    }

    .visualisation-form--rejected {
        --vf-accent: #e5485d;
        --vf-accent-dark: #a82d40;
        --vf-accent-hover: #862334;
        --vf-accent-soft: #fff1f3;
        --vf-accent-tint: #ffe0e5;
        --vf-accent-line: #f2c5cc;
        --vf-accent-shadow: rgba(168,45,64,.16);
        --vf-accent-ring: rgba(229,72,93,.14);
        --vf-accent-ring-strong: rgba(229,72,93,.24);
    }

    .visualisation-form--analysis {
        --vf-accent: #8146e8;
        --vf-accent-dark: #5729a8;
        --vf-accent-hover: #432080;
        --vf-accent-soft: #f4efff;
        --vf-accent-tint: #e8ddff;
        --vf-accent-line: #d5c4f6;
        --vf-accent-shadow: rgba(87,41,168,.16);
        --vf-accent-ring: rgba(129,70,232,.14);
        --vf-accent-ring-strong: rgba(129,70,232,.24);
    }

    .visualisation-result-alert {
        margin: 0 0 18px;
        padding: 13px 16px;
        border: 1px solid var(--vf-line);
        border-radius: 13px;
        box-shadow: 0 5px 16px rgba(19,43,82,.035);
        font-size: 0.88rem;
    }

    .visualisation-form--approved .visualisation-result-alert,
    .visualisation-form--pending .visualisation-result-alert,
    .visualisation-form--rejected .visualisation-result-alert,
    .visualisation-form--analysis .visualisation-result-alert {
        border-color: var(--vf-accent-line);
        background: var(--vf-accent-soft);
        color: var(--vf-accent-dark);
    }

    .visualisation-result-alert .alert-icon {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border-radius: 11px;
        background: rgba(255,255,255,.78);
    }

    .vf-screen-heading {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 24px 26px;
        border: 1px solid var(--vf-accent-line);
        border-left: 5px solid var(--vf-accent);
        border-radius: 5px 17px 17px 5px;
        background: linear-gradient(110deg,#0b2454,#1264e9);
        box-shadow: 0 8px 22px rgba(11,36,84,.12);
    }

    .vf-screen-heading__eyebrow {
        margin-bottom: 6px;
        color: #e1ebff;
        font-size: 0.67rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .vf-screen-heading h2 {
        margin: 0;
        color: #fff;
        font-size: 1.28rem;
        font-weight: 750;
    }

    .vf-screen-heading p {
        margin: 6px 0 0;
        color: rgba(255,255,255,.82);
        font-size: 0.82rem;
    }

    .vf-screen-heading__icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 15px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 1.45rem;
    }

    .vf-search-panel {
        overflow: hidden;
        border: 1px solid var(--vf-line);
        border-radius: 17px;
        background: var(--vf-paper);
        box-shadow: 0 10px 28px rgba(19,43,82,.055);
    }

    .vf-search-panel__heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 17px 21px;
        border-bottom: 1px solid var(--vf-line);
        background: linear-gradient(180deg,#fff,#f8faff);
    }

    .vf-search-panel__heading i {
        color: var(--vf-accent);
        font-size: 1.2rem;
    }

    .vf-search-panel__heading strong {
        color: var(--vf-ink);
        font-size: 0.9rem;
        font-weight: 750;
    }

    .vf-search-panel__heading span {
        display: block;
        margin-top: 3px;
        color: var(--vf-muted);
        font-size: 0.74rem;
    }

    .vf-search-body {
        padding: 23px;
    }

    .vf-method-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 44px minmax(230px, .75fr);
        gap: 18px;
        align-items: stretch;
    }

    .vf-method {
        padding: 18px;
        border: 1px solid var(--vf-line);
        border-radius: 14px;
        background: #f7f9fd;
    }

    .vf-method__title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        color: #20365e;
        font-size: 0.78rem;
        font-weight: 750;
    }

    .vf-method__title i {
        color: var(--vf-accent);
        font-size: 1.05rem;
    }

    .vf-date-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .vf-field label {
        display: block;
        margin-bottom: 7px;
        color: #20365e;
        font-size: 0.74rem;
        font-weight: 700;
    }

    .vf-field .form-control {
        min-height: 42px;
        border-color: #d5def0;
        border-radius: 9px;
        background: #fff;
        color: var(--vf-ink);
        font-size: 0.83rem;
        box-shadow: none;
    }

    .vf-field .form-control:focus {
        border-color: var(--vf-accent);
        box-shadow: 0 0 0 3px var(--vf-accent-ring);
    }

    .vf-or {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #71809a;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    .vf-or::before,
    .vf-or::after {
        left: 50%;
        width: 1px;
        height: calc(50% - 12px);
        background: var(--vf-line);
        content: "";
        position: absolute;
        transform: translateX(-50%);
    }

    .vf-or {
        position: relative;
    }

    .vf-or::before {
        top: 0;
    }

    .vf-or::after {
        bottom: 0;
    }

    .vf-or span {
        z-index: 1;
        padding: 5px 0;
        background: #fff;
    }

    .vf-search-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
    }

    .vf-submit {
        min-height: 43px;
        padding: 0 19px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(135deg,var(--vf-accent),var(--vf-accent-dark));
        color: #fff;
        font-size: 0.82rem;
        font-weight: 750;
        box-shadow: 0 7px 17px var(--vf-accent-shadow);
        transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .vf-submit:hover {
        background: linear-gradient(135deg,var(--vf-accent-dark),var(--vf-accent-hover));
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px var(--vf-accent-shadow);
    }

    .vf-submit:focus-visible {
        outline: 3px solid var(--vf-accent-ring-strong);
        outline-offset: 3px;
    }

    .vf-result {
        margin-top: 18px;
    }

    .vf-choices {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
        margin: 0;
    }

    .vf-choice {
        position: relative;
        display: flex;
        min-height: 104px;
        align-items: center;
        gap: 12px;
        margin: 0;
        padding: 16px 42px 16px 15px;
        border: 1px solid var(--vf-line);
        border-radius: 14px;
        background: var(--vf-paper);
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(19,43,82,.035);
        transition: border-color .16s ease, background .16s ease, box-shadow .16s ease, transform .16s ease;
    }

    .vf-choice:hover {
        transform: translateY(-1px);
        border-color: var(--vf-accent-line);
        background: var(--vf-accent-soft);
        box-shadow: 0 8px 18px rgba(19,43,82,.07);
    }

    .vf-choice:has(input:checked) {
        border-color: var(--vf-accent);
        background: var(--vf-accent-soft);
        box-shadow: inset 0 0 0 1px var(--vf-accent),0 8px 18px rgba(19,43,82,.06);
    }

    .vf-choice input[type="radio"] {
        position: absolute;
        top: 17px;
        right: 16px;
        width: 17px;
        height: 17px;
        margin: 0;
        accent-color: var(--vf-accent);
    }

    .vf-choice__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #eaf1ff;
        color: var(--vf-accent-dark);
        font-size: 1.2rem;
    }

    .vf-choice:has(input:checked) .vf-choice__icon {
        background: var(--vf-accent-tint);
        color: var(--vf-accent-dark);
    }

    .vf-choice__copy {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .vf-choice__title {
        color: var(--vf-ink);
        font-size: 0.82rem;
        font-weight: 750;
    }

    .vf-choice__hint {
        color: var(--vf-muted);
        font-size: 0.71rem;
        line-height: 1.35;
    }

    .vf-search-modal .vf-method-grid {
        grid-template-columns: minmax(0, 1fr) 44px minmax(220px, .8fr);
    }

    .vf-search-modal .modal-content {
        overflow: hidden;
        border: 1px solid var(--vf-line);
        border-radius: 17px;
        box-shadow: 0 18px 48px rgba(11,36,84,.2);
    }

    .vf-search-modal .modal-header {
        gap: 14px;
        padding: 19px 23px;
        border-bottom: 1px solid var(--vf-line);
        background: linear-gradient(180deg,#fff,#f8faff);
    }

    .vf-search-modal .modal-header > div {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .vf-search-modal__icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 12px;
        background: var(--vf-accent-soft);
        color: var(--vf-accent);
        font-size: 1.15rem;
    }

    .vf-search-modal .modal-title {
        color: var(--vf-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .vf-search-modal__subtitle {
        margin: 4px 0 0;
        color: var(--vf-muted);
        font-size: 0.77rem;
    }

    .vf-search-modal .modal-body {
        padding: 0;
    }

    @media (max-width: 760px) {
        .vf-method-grid,
        .vf-search-modal .vf-method-grid {
            grid-template-columns: 1fr;
        }

        .vf-or {
            min-height: 20px;
        }

        .vf-or::before,
        .vf-or::after {
            top: 50%;
            width: calc(50% - 25px);
            height: 1px;
            transform: none;
        }

        .vf-or::before {
            left: 0;
        }

        .vf-or::after {
            right: 0;
        }

        .vf-or span {
            padding: 0 8px;
        }
    }

    @media (max-width: 520px) {
        .vf-screen-heading {
            padding: 17px;
        }

        .vf-screen-heading__icon {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
            font-size: 1.2rem;
        }

        .vf-search-body,
        .vf-search-modal .modal-header {
            padding: 14px;
        }

        .vf-date-grid {
            grid-template-columns: 1fr;
        }

        .vf-search-actions,
        .vf-submit {
            width: 100%;
        }

        .vf-choice {
            min-height: 80px;
        }
    }

    /* Composition compacte de la maquette */
    .visualisation-form {
        padding: 0;
    }

    .visualisation-result-alert {
        min-height: 78px;
        margin: 0 0 20px;
        padding: 20px 22px;
        border: 1px solid #b8e4cf;
        border-radius: 12px;
        background: #effbf5;
        box-shadow: none;
        color: #177d5a;
        font-size: 15px;
    }

    .visualisation-result-alert .alert-icon {
        width: 22px;
        height: 22px;
        flex-basis: 22px;
        border-radius: 50%;
        background: transparent;
        color: #18b675;
        font-size: 21px;
    }

    .vf-search-panel {
        overflow: visible;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 9px 24px rgba(35,47,58,.055);
    }

    .vf-search-panel__heading {
        min-height: 91px;
        gap: 14px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f4;
        background: #fff;
    }

    .vf-search-panel__heading i {
        display: grid;
        width: 28px;
        height: 28px;
        flex-basis: 28px;
        place-items: center;
        color: #18b675;
        font-size: 22px;
    }

    .vf-search-panel__heading strong {
        color: #26364a;
        font-size: 17px;
        font-weight: 800;
    }

    .vf-search-panel__heading span {
        margin-top: 7px;
        color: #8794a3;
        font-size: 13.5px;
    }

    .vf-search-body {
        padding: 16px 22px 22px;
    }

    .vf-choices {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .vf-choice {
        min-height: 132px;
        align-items: center;
        gap: 14px;
        padding: 20px 38px 20px 22px;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 7px 16px rgba(35,47,58,.07);
    }

    .vf-choice:hover,
    .vf-choice:has(input:checked) {
        border-color: #dfe5eb;
        background: #fff;
        box-shadow: 0 9px 19px rgba(35,47,58,.09);
        transform: none;
    }

    .vf-choice input[type="radio"] {
        top: 29px;
        right: 20px;
        width: 18px;
        height: 18px;
        margin: 0;
        transform: none;
        accent-color: #18b675;
    }

    .vf-choice__icon {
        width: 50px;
        height: 50px;
        flex-basis: 50px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #12a66d;
        font-size: 26px;
    }

    .vf-choice:has(input:checked) .vf-choice__icon {
        background: transparent;
        color: #12a66d;
    }

    .vf-choice__copy {
        gap: 7px;
    }

    .vf-choice__title {
        max-width: 150px;
        color: #26364a;
        font-size: 15.5px;
        font-weight: 800;
        line-height: 1.18;
    }

    .vf-choice__hint {
        max-width: 170px;
        color: #8794a3;
        font-size: 12.5px;
        line-height: 1.28;
    }

    @media (max-width: 1100px) {
        .vf-choices {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .vf-choices {
            grid-template-columns: 1fr;
        }

        .vf-choice {
            min-height: 112px;
        }
    }

    .visualisation-form--analysis {
        --vf-accent: #1d78a9;
        --vf-accent-dark: #155d87;
        --vf-accent-hover: #104c70;
        --vf-accent-soft: #edf6fb;
        --vf-accent-tint: #dceef6;
        --vf-accent-line: #b7d5e5;
        --vf-accent-shadow: rgba(21,93,135,.14);
        --vf-accent-ring: rgba(29,120,169,.13);
        --vf-accent-ring-strong: rgba(29,120,169,.23);
    }

    .visualisation-form {
        max-width: 1120px;
        margin: 0 auto;
        padding: 4px 0 18px;
    }

    .vf-console-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 22px;
        margin: 0 0 19px;
        padding: 0 0 18px;
        border-bottom: 1px solid #e3ebf0;
    }

    .vf-console-heading {
        min-width: 0;
    }

    .vf-console-eyebrow {
        display: block;
        margin-bottom: 6px;
        color: #155d87;
        font-size: .66rem;
        font-weight: 800;
        letter-spacing: .13em;
    }

    .vf-console-heading h1 {
        margin: 0;
        color: #203d50;
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 780;
        letter-spacing: -.03em;
    }

    .vf-console-heading p {
        margin: 7px 0 0;
        color: #668093;
        font-size: .84rem;
    }

    .vf-console-flow {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 7px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .vf-console-flow li {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #7a8d9c;
        font-size: .7rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .vf-console-flow li + li::before {
        width: 14px;
        height: 1px;
        margin-right: 1px;
        background: #d7e3ea;
        content: "";
    }

    .vf-console-flow li > span {
        display: grid;
        width: 25px;
        height: 25px;
        place-items: center;
        border: 1px solid #dce8ee;
        border-radius: 50%;
        background: #fff;
        color: #668093;
        font-size: .61rem;
        font-weight: 800;
    }

    .vf-console-flow li.is-current {
        color: #155d87;
    }

    .vf-console-flow li.is-current > span {
        border-color: #1d78a9;
        background: #1d78a9;
        color: #fff;
    }

    .visualisation-form .visualisation-result-alert {
        min-height: 0;
        margin: 0 0 14px;
        padding: 11px 15px;
        border-color: var(--vf-accent-line);
        border-radius: 8px;
        background: var(--vf-accent-soft);
        box-shadow: none;
        color: var(--vf-accent-dark);
        font-size: .82rem;
    }

    .visualisation-form .visualisation-result-alert .alert-icon {
        width: 27px;
        height: 27px;
        flex-basis: 27px;
        border-radius: 8px;
        background: rgba(255,255,255,.82);
        color: var(--vf-accent);
        font-size: 1rem;
    }

    .vf-search-panel {
        overflow: hidden;
        border: 1px solid #dce8ee;
        border-left: 4px solid #1d78a9;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(29,57,78,.045);
    }

    .vf-search-panel__heading {
        min-height: 0;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid #e6eef3;
        background: #f7fafc;
    }

    .vf-search-panel__heading i {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        border-radius: 9px;
        background: #e8f3f8;
        color: #1d78a9;
        font-size: 1.12rem;
    }

    .vf-search-panel__heading strong {
        color: #203d50;
        font-size: .9rem;
        font-weight: 760;
    }

    .vf-search-panel__heading span {
        margin-top: 3px;
        color: #668093;
        font-size: .75rem;
    }

    .vf-search-body {
        padding: 18px 20px 20px;
    }

    .vf-method-grid,
    .vf-search-modal .vf-method-grid {
        grid-template-columns: minmax(0, 1.2fr) 38px minmax(220px, .8fr);
        gap: 13px;
    }

    .vf-method {
        padding: 16px;
        border-color: #e0eaf0;
        border-radius: 9px;
        background: #f8fbfd;
    }

    .vf-method__title {
        margin-bottom: 12px;
        color: #405d70;
        font-size: .76rem;
    }

    .vf-method__title i {
        color: #1d78a9;
    }

    .vf-field label {
        color: #405d70;
        font-size: .72rem;
    }

    .vf-field .form-control {
        min-height: 42px;
        border-color: #cbdde8;
        border-radius: 7px;
    }

    .vf-field .form-control:focus {
        border-color: #1d78a9;
        box-shadow: 0 0 0 3px rgba(29,120,169,.12);
    }

    .vf-or {
        color: #668093;
        font-size: .62rem;
    }

    .vf-or::before,
    .vf-or::after {
        background: #dce8ee;
    }

    .vf-submit {
        min-height: 42px;
        border-radius: 7px;
        background: #155d87;
        box-shadow: none;
        font-size: .78rem;
    }

    .vf-submit:hover {
        background: #104c70;
        box-shadow: none;
    }

    .vf-choices {
        display: flex;
        flex-direction: column;
        gap: 0;
        border-top: 1px solid #e6eef3;
    }

    .vf-choice {
        display: grid;
        grid-template-columns: 34px 46px minmax(0, 1fr);
        min-height: 82px;
        align-items: center;
        gap: 13px;
        margin: 0;
        padding: 12px 54px 12px 8px;
        border: 0;
        border-bottom: 1px solid #e6eef3;
        border-radius: 0;
        background: #fff;
        box-shadow: none;
    }

    .vf-choice:last-child {
        border-bottom: 0;
    }

    .vf-choice:hover,
    .vf-choice:has(input:checked) {
        border-color: #e6eef3;
        background: #f3f8fb;
        box-shadow: none;
        transform: none;
    }

    .vf-choice:has(input:checked) {
        box-shadow: inset 3px 0 0 var(--vf-accent);
    }

    .vf-choice-index {
        display: grid;
        width: 28px;
        height: 28px;
        place-items: center;
        border-radius: 7px;
        background: #f3f8fb;
        color: #668093;
        font-size: .65rem;
        font-weight: 800;
    }

    .vf-choice:has(input:checked) .vf-choice-index {
        background: var(--vf-accent-tint);
        color: var(--vf-accent-dark);
    }

    .vf-choice input[type="radio"] {
        top: 50%;
        right: 18px;
        width: 17px;
        height: 17px;
        transform: translateY(-50%);
        accent-color: var(--vf-accent);
    }

    .vf-choice__icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        border-radius: 10px;
        background: #e8f3f8;
        color: var(--vf-accent-dark);
        font-size: 1.15rem;
    }

    .vf-choice:has(input:checked) .vf-choice__icon {
        background: var(--vf-accent-tint);
        color: var(--vf-accent-dark);
    }

    .vf-choice__copy {
        gap: 4px;
    }

    .vf-choice__title {
        max-width: none;
        color: #203d50;
        font-size: .84rem;
        font-weight: 760;
    }

    .vf-choice__hint {
        max-width: none;
        color: #668093;
        font-size: .72rem;
    }

    .vf-search-modal .modal-content {
        border-radius: 12px;
        box-shadow: 0 18px 48px rgba(11,36,84,.16);
    }

    .vf-search-modal .modal-header {
        padding: 17px 20px;
        background: #f3f8fb;
    }

    .vf-search-modal .vf-search-body {
        padding: 17px 20px 20px;
    }

    .vf-search-modal__icon {
        background: #e8f3f8;
        color: #1d78a9;
    }

    @media (max-width: 760px) {
        .vf-console-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 13px;
        }

        .vf-console-flow {
            max-width: 100%;
        }

        .vf-console-flow li {
            font-size: .65rem;
        }

        .vf-search-body,
        .vf-search-modal .vf-search-body {
            padding: 14px;
        }

        .vf-method-grid,
        .vf-search-modal .vf-method-grid {
            grid-template-columns: 1fr;
        }

        .vf-or {
            min-height: 20px;
        }

        .vf-choice {
            min-height: 76px;
            padding-left: 4px;
        }
    }

    @media (max-width: 420px) {
        .vf-console-flow {
            gap: 4px;
        }

        .vf-console-flow li {
            gap: 5px;
            font-size: .6rem;
        }

        .vf-console-flow li + li::before {
            width: 8px;
        }

        .vf-console-flow li > span {
            width: 22px;
            height: 22px;
            font-size: .57rem;
        }
    }

</style>

<div class="visualisation-form @if($status == 'accordees') visualisation-form--approved @elseif($status == 'en_attente') visualisation-form--pending @elseif($status == 'refusees') visualisation-form--rejected @elseif($status == 'bons_analyse') visualisation-form--analysis @endif">
    <header class="vf-console-header">
        <div class="vf-console-heading">
            <span class="vf-console-eyebrow">ESPACE DE CONSULTATION</span>
            <h1>@if($status == 'bons_analyse') Explorer les demandes d’examens @else Consulter les prises en charge @endif</h1>
            <p>@if($status == 'bons_analyse') Retrouvez les demandes d’analyses et d’imagerie par période ou par référence. @else Choisissez une catégorie pour retrouver les dossiers concernés. @endif</p>
        </div>
        <ol class="vf-console-flow" aria-label="Parcours de consultation">
            @if($status == 'bons_analyse')
                <li class="is-current" aria-current="step"><span>01</span> Critères</li>
                <li><span>02</span> Résultats</li>
            @else
                <li class="is-current" aria-current="step"><span>01</span> Catégorie</li>
                <li><span>02</span> Critères</li>
                <li><span>03</span> Résultats</li>
            @endif
        </ol>
    </header>

    <div class="alert alert-{{$class}} d-flex align-items-center visualisation-result-alert" role="alert">
        <span class="alert-icon text-{{$class}} me-2">
            <i class="ti @if($status == 'accordees') ti-check @elseif($status == 'en_attente') ti-clock-hour-4 @elseif($status == 'refusees') ti-x @else ti-info-circle @endif ti-xs"></i>
        </span>
        <span class="fw-semibold">{{$bandeau}}</span>
    </div>

    @if($status == 'bons_analyse')
        <section class="vf-search-panel">
            <div class="vf-search-panel__heading">
                <i class="ti ti-adjustments-horizontal"></i>
                <div>
                    <strong>Définir les critères</strong>
                    <span>Une période complète ou un numéro de bon suffit.</span>
                </div>
            </div>
            <div class="vf-search-body">
                <div class="vf-method-grid">
                    <div class="vf-method">
                        <div class="vf-method__title"><i class="ti ti-calendar-range"></i> Rechercher par période</div>
                        <div class="vf-date-grid">
                            <div class="vf-field">
                                <label for="date_debut">Date de début *</label>
                                <input autocomplete="off" class="form-control" type="date" id="date_debut" max="{{dateheure(3)}}">
                            </div>
                            <div class="vf-field">
                                <label for="date_fin">Date de fin *</label>
                                <input autocomplete="off" class="form-control" type="date" id="date_fin" value="{{dateheure(3)}}" max="{{dateheure(3)}}">
                            </div>
                        </div>
                    </div>
                    <div class="vf-or"><span>ou</span></div>
                    <div class="vf-method">
                        <div class="vf-method__title"><i class="ti ti-file-search"></i> Rechercher par numéro</div>
                        <div class="vf-field">
                            <label for="num_demande">Numéro du bon *</label>
                            <input autocomplete="off" class="form-control" type="text" id="num_demande" placeholder="Saisir le numéro du bon">
                        </div>
                    </div>
                </div>
                <div class="vf-search-actions btn_afficher">
                    <button onclick="afficher_bons_analyse();" type="button" class="btn vf-submit">
                        <i class="ti ti-search me-1"></i> Lancer la recherche
                    </button>
                </div>
            </div>
        </section>
        <div id="div_retour" class="col-12 vf-result"></div>
        <script>
            function afficher_bons_analyse() {
                var date_debut = $("#date_debut").val();
                var date_fin = $("#date_fin").val();
                var num_demande = $("#num_demande").val();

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
                });

                if ((date_debut.replace(/\s+/g, '') == '') && (date_fin.replace(/\s+/g, '') == '') && (num_demande.replace(/\s+/g, '') == '')) {
                    $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de debut et la date de fin.<br> <center><strong>OU</strong></center> <br>Saisissez le numero du bon.</font>'
                    });
                    return;
                }

                if ((((date_debut.replace(/\s+/g, '') != '') && (date_fin.replace(/\s+/g, '') == '')) || ((date_debut.replace(/\s+/g, '') == '') && (date_fin.replace(/\s+/g, '') != ''))) && (num_demande.replace(/\s+/g, '') == '')) {
                    $('html, body').animate({ scrollTop: $('#num_demande').position().top }, 500);
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Si vous voulez rechercher par date alors saisissez la date de debut et la date de fin.</font>'
                    });
                    return;
                }

                var affichage_par = num_demande.replace(/\s+/g, '') == '' ? 'date' : 'num_demande';
                var url = $("#action_affiche_donnees_visualisation").val();
                $(".btn_afficher").hide(250);
                $("#div_retour").html('<div class="app-loading-overlay" role="status" aria-live="polite" aria-busy="true"><div class="app-loading-card"><span class="app-loading-spinner" aria-hidden="true"><i class="ti ti-search"></i></span><strong class="app-loading-title">Recherche en cours</strong><p class="app-loading-message">Veuillez patienter pendant le chargement des demandes.</p></div></div>');

                $.ajax({
                    url: url,
                    data: { 'date_debut': date_debut, 'date_fin': date_fin, 'type_selectionnee': 'bons_analyse|bondanalyse', 'status': 'bons_analyse', 'num_demande': num_demande, 'affichage_par': affichage_par },
                    type: 'post',
                    success: function(response) {
                        $("#div_retour").html(response);
                        $(".btn_afficher").show(250);
                        $('html, body').animate({ scrollTop: $('#div_retour').position().top }, 500);
                    },
                    statusCode: {
                        404: function() {
                            Swal.fire({
                                position: 'top-center',
                                icon: 'error',
                                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                                showConfirmButton: true,
                                timer: 15000,
                            });
                        }
                    },
                    error: function() {
                        $("#div_retour").empty();
                        $(".btn_afficher").show(250);
                        Swal.fire({
                            position: 'top-center',
                            icon: 'error',
                            title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                            showConfirmButton: true,
                            timer: 15000,
                        });
                    }
                });
            }
        </script>
    @else
        <section class="vf-search-panel">
            <div class="vf-search-panel__heading">
                <i class="ti ti-category-2"></i>
                <div>
                    <strong>Choisir une catégorie</strong>
                    <span>Sélectionnez une seule catégorie pour continuer.</span>
                </div>
            </div>
            <div class="vf-search-body">
                <div class="vf-choices">
                    @if(session()->has('userdata') && session()->get('userdata') && session()->get('userdata')['user_profil'] < 16)
                        <label for="hospit_maternite" class="vf-choice">
                            <input onclick="affiche_validation();" type="radio" class="demande" name="demande" id="hospit_maternite" value="hospit_maternite|prischar">
                            <span class="vf-choice-index" aria-hidden="true">01</span>
                            <span class="vf-choice__icon"><i class="ti ti-building-hospital"></i></span>
                            <span class="vf-choice__copy">
                                <span class="vf-choice__title">Hospitalisations</span>
                                <span class="vf-choice__hint">Séjours et prises en charge maternité</span>
                            </span>
                        </label>
                        <label for="analyse_radio" class="vf-choice">
                            <input onclick="affiche_validation();" type="radio" class="demande" name="demande" id="analyse_radio" value="analyse_radio|bondanalyse">
                            <span class="vf-choice-index" aria-hidden="true">02</span>
                            <span class="vf-choice__icon"><i class="ti ti-microscope"></i></span>
                            <span class="vf-choice__copy">
                                <span class="vf-choice__title">Analyses et radiologie</span>
                                <span class="vf-choice__hint">Examens et imagerie médicale</span>
                            </span>
                        </label>
                    @endif
                    @if(session()->has('userdata') && session()->get('userdata') && ((session()->get('userdata')['user_profil'] == 17)||(session()->get('userdata')['user_profil'] < 16)))
                        <label for="soins_dentaires" class="vf-choice">
                            <input onclick="affiche_validation();" type="radio" class="demande" name="demande" id="soins_dentaires" value="soins_dentaires|prischar" @if(session()->has('userdata') && session()->get('userdata') && session()->get('userdata')['user_profil'] == 17) checked @endif>
                            <span class="vf-choice-index" aria-hidden="true">03</span>
                            <span class="vf-choice__icon"><i class="ti ti-dental"></i></span>
                            <span class="vf-choice__copy">
                                <span class="vf-choice__title">Soins dentaires</span>
                                <span class="vf-choice__hint">Consultations et soins bucco-dentaires</span>
                            </span>
                        </label>
                    @endif
                    @if(session()->has('userdata') && session()->get('userdata') && ((session()->get('userdata')['user_profil'] == 16)||(session()->get('userdata')['user_codpresta'] == 1)))
                        <label for="optique" class="vf-choice">
                            <input onclick="affiche_validation();" type="radio" class="demande" name="demande" id="optique" value="optique|prischar" @if(session()->has('userdata') && session()->get('userdata') && session()->get('userdata')['user_codpresta'] == 16) checked @endif>
                            <span class="vf-choice-index" aria-hidden="true">04</span>
                            <span class="vf-choice__icon"><i class="ti ti-eyeglass"></i></span>
                            <span class="vf-choice__copy">
                                <span class="vf-choice__title">Optique</span>
                                <span class="vf-choice__hint">Équipements et prestations optiques</span>
                            </span>
                        </label>
                    @endif
                </div>
                @endif
            </div>
        </section>

        <div class="modal fade vf-search-modal" id="visualisationSearchModal" tabindex="-1" aria-labelledby="visualisationSearchModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <span class="vf-search-modal__icon"><i class="ti ti-filter-search" aria-hidden="true"></i></span>
                            <div>
                                <h5 class="modal-title" id="visualisationSearchModalLabel">Période ou numéro de demande</h5>
                                <p class="vf-search-modal__subtitle">Renseignez une période complète ou un numéro précis.</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="vf-search-body">
                            <div class="vf-method-grid">
                                <div class="vf-method">
                                    <div class="vf-method__title"><i class="ti ti-calendar-range"></i> Filtrer par période</div>
                                    <div class="vf-date-grid">
                                        <div class="vf-field">
                                            <label for="date_debut">Du *</label>
                                            <input autocomplete="off" class="form-control" type="date" id="date_debut" placeholder="Date de début" max="{{dateheure(3)}}">
                                        </div>
                                        <div class="vf-field">
                                            <label for="date_fin">Au *</label>
                                            <input autocomplete="off" class="form-control" type="date" id="date_fin" placeholder="Date de fin" value="{{dateheure(3)}}" max="{{dateheure(3)}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="vf-or"><span>ou</span></div>
                                <div class="vf-method">
                                    <div class="vf-method__title"><i class="ti ti-file-search"></i> Filtrer par numéro</div>
                                    <div class="vf-field">
                                        <label for="num_demande">Numéro de la demande *</label>
                                        <input autocomplete="off" class="form-control" type="text" id="num_demande" placeholder="Saisir le numéro">
                                    </div>
                                </div>
                            </div>
                            <div class="vf-search-actions">
                                <button onclick="afficher_demande_a_visualiser('{{$status}}');" type="button" class="btn vf-submit">
                                    <i class="ti ti-search me-1"></i> Afficher les demandes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function affiche_validation() {
                var modalElement = document.getElementById('visualisationSearchModal');
                var searchModal = bootstrap.Modal.getInstance(modalElement);
                if (!searchModal) {
                    searchModal = new bootstrap.Modal(modalElement);
                }
                searchModal.show();
            }
        </script>
    @endif
</div>
