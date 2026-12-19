<style>
    .verification-page {
        --verify-ink: #263d56;
        --verify-muted: #748397;
        --verify-green: #3478b9;
        --verify-line: #e2eaf3;
        padding-top: 24px;
        padding-bottom: 48px;
        color: var(--verify-ink);
    }

    .verification-notice {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 22px;
        padding: 15px 18px;
        border: 1px solid #dce8f3;
        border-radius: 12px;
        background: #f1f6fb;
        color: #536e88;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .verification-notice-icon {
        display: grid;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        place-items: center;
        border-radius: 9px;
        background: #e2edf8;
        color: var(--verify-green);
        font-size: 1rem;
    }

    .verification-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 25px;
        color: #9aa8a3;
        font-size: 0.8rem;
    }

    .verification-breadcrumb a {
        color: #718297;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .verification-breadcrumb a:hover { color: var(--verify-green); }
    .verification-breadcrumb-current { color: var(--verify-ink); font-weight: 650; }

    .verification-layout {
        display: grid;
        grid-template-columns: minmax(230px, 0.78fr) minmax(0, 1.6fr);
        overflow: hidden;
        border: 1px solid var(--verify-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 40px rgba(48, 77, 67, 0.07);
    }

    .verification-intro {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 38px;
        background: #edf4fa;
    }

    .verification-intro-icon {
        display: grid;
        width: 52px;
        height: 52px;
        margin-bottom: 25px;
        place-items: center;
        border: 1px solid #d8e5f2;
        border-radius: 16px;
        background: #fff;
        color: var(--verify-green);
        font-size: 1.45rem;
    }

    .verification-intro h1 {
        margin: 0;
        color: var(--verify-ink);
        font-size: clamp(1.45rem, 2.4vw, 1.9rem);
        font-weight: 700;
        letter-spacing: -0.035em;
        line-height: 1.2;
    }

    .verification-intro p {
        margin: 13px 0 0;
        color: #718197;
        font-size: 0.9rem;
        line-height: 1.7;
    }

    .verification-intro-step {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 27px;
        color: #536f8b;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .verification-intro-step span {
        display: grid;
        width: 23px;
        height: 23px;
        place-items: center;
        border-radius: 50%;
        background: #dceaf7;
        color: #356da6;
        font-size: 0.72rem;
    }

    .verification-form-panel {
        display: flex;
        align-items: center;
        min-height: 290px;
        padding: 42px clamp(25px, 5vw, 62px);
    }

    .form-container {
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
    }

    .input-group-modern { display: flex; flex-direction: column; gap: 13px; }

    .input-label-modern {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #354b63;
        font-size: 0.9rem;
        font-weight: 650;
    }

    .input-label-modern > i { color: var(--verify-green); font-size: 1.05rem; }
    .input-label-modern .required { color: #c97b70; }
    .input-wrapper { position: relative; }

    .input-modern {
        width: 100%;
        min-height: 54px;
        padding: 0.85rem 1rem 0.85rem 3.1rem;
        border: 1px solid #dce5ef;
        border-radius: 11px;
        outline: none;
        background: #fbfcfe;
        color: #2e435d;
        font-size: 1rem;
        font-weight: 600;
        letter-spacing: 0.025em;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .input-modern:focus {
        border-color: #78a5d2;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(52, 120, 185, 0.11);
    }

    .input-modern::placeholder { color: #a2adbb; font-weight: 400; }

    .input-icon {
        position: absolute;
        top: 50%;
        left: 1rem;
        transform: translateY(-50%);
        color: #6f91b4;
        font-size: 1.15rem;
        pointer-events: none;
    }

    .verify-hint {
        margin: 1px 0 0;
        color: #8996a7;
        font-size: 0.77rem;
    }

    .btn-verify {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 54px;
        padding: 0 20px;
        border: 0;
        border-radius: 11px;
        background: #3478b9;
        box-shadow: 0 5px 12px rgba(52, 120, 185, 0.17);
        color: #fff;
        font-size: 0.9rem;
        font-weight: 650;
        transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        cursor: pointer;
    }

    .btn-verify:hover {
        transform: translateY(-1px);
        background: #28679f;
        box-shadow: 0 8px 17px rgba(52, 120, 185, 0.24);
    }

    .btn-verify:active { transform: translateY(0); }
    .btn-verify i { font-size: 1.1rem; }
    .btn-verify.is-loading { opacity: 0.75; cursor: not-allowed; pointer-events: none; }

    .btn-verify .btn-spinner {
        display: none;
        width: 17px;
        height: 17px;
        border: 2px solid rgba(255, 255, 255, 0.55);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    .btn-verify.is-loading .btn-spinner { display: inline-block; }
    .btn-verify.is-loading .btn-text { opacity: 0.8; }

    @keyframes spin { to { transform: rotate(360deg); } }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .verification-layout { animation: fadeIn 0.35s ease-out; }
    .result-container { margin-top: 1.75rem; animation: fadeIn 0.35s ease-out; }

    @media (max-width: 768px) {
        .verification-page { padding-top: 16px; }
        .verification-layout { grid-template-columns: 1fr; }
        .verification-intro { padding: 25px; }
        .verification-intro-icon { margin-bottom: 17px; }
        .verification-intro-step { margin-top: 18px; }
        .verification-form-panel { min-height: 0; padding: 27px 22px; }
        .verification-form-panel .row { row-gap: 12px; }
    }

    .verification-page {
        --verify-blue: #2874a6;
        --verify-dark: #193449;
        --verify-muted: #718597;
        --verify-border: #dce7ed;
        max-width: 1180px;
        padding-top: 34px;
        color: var(--verify-dark);
    }

    .verify-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .verify-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: var(--verify-blue);
        font-size: 0.72rem;
        font-weight: 750;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .verify-heading h1 {
        margin: 0;
        color: var(--verify-dark);
        font-size: clamp(1.5rem, 3vw, 2.15rem);
        font-weight: 720;
        letter-spacing: -0.045em;
    }

    .verify-heading p {
        max-width: 600px;
        margin: 8px 0 0;
        color: var(--verify-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .verify-secure-label {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid #d5e8e2;
        border-radius: 999px;
        background: #f1f8f5;
        color: #43836c;
        font-size: 0.76rem;
        font-weight: 650;
    }

    .verify-search-panel {
        padding: clamp(20px, 3vw, 32px);
        border: 1px solid var(--verify-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 34px rgba(37, 72, 92, 0.06);
    }

    .verification-notice {
        margin-bottom: 20px;
        padding: 12px 15px;
        border: 0;
        border-left: 3px solid #76a8c3;
        border-radius: 0 8px 8px 0;
        background: #f4f8fa;
        color: #627b8c;
        font-size: 0.82rem;
    }

    .verification-notice-icon {
        flex-basis: 24px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #e4eff4;
    }

    .verify-search-label {
        display: block;
        margin-bottom: 9px;
        color: #334e62;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .verify-search-row {
        display: flex;
        gap: 10px;
    }

    .verify-input-wrap { position: relative; flex: 1 1 auto; }

    .input-modern {
        min-height: 52px;
        padding-left: 44px;
        border-color: var(--verify-border);
        border-radius: 9px;
        background: #fbfcfd;
        font-size: 0.95rem;
    }

    .input-modern:focus {
        border-color: #78a5d2;
        box-shadow: 0 0 0 3px rgba(52, 120, 185, 0.1);
    }

    .input-icon { left: 15px; color: #7b98aa; }

    .btn-verify {
        width: auto;
        min-width: 190px;
        min-height: 52px;
        border-radius: 9px;
        background: var(--verify-blue);
        box-shadow: none;
    }

    .btn-verify:hover { background: #205f8b; box-shadow: none; }
    .verify-hint { margin: 8px 0 0; color: #8798a5; font-size: 0.75rem; }

    .verify-progress {
        margin: 0;
        color: #718597;
        font-size: 0.88rem;
    }

    .verify-progress-track {
        height: 6px;
        margin-top: 20px;
        overflow: hidden;
        border-radius: 999px;
        background: #eaf0f4;
    }

    .verify-progress-bar {
        width: 38%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #2874a6, #63a8c9);
        animation: verify-progress 1.2s ease-in-out infinite;
    }

    @keyframes verify-progress {
        from { transform: translateX(-110%); }
        to { transform: translateX(280%); }
    }

    @media (max-width: 640px) {
        .verification-page { padding-top: 18px; }
        .verify-heading { align-items: flex-start; flex-direction: column; }
        .verify-secure-label { align-self: flex-start; }
        .verify-search-row { flex-direction: column; }
        .btn-verify { width: 100%; }
    }

    .verification-page {
        --verify-accent: #d71920;
        --verify-accent-dark: #a90f16;
        --verify-accent-soft: #fff1f1;
        --verify-accent-rgb: 215, 25, 32;
        --verify-accent-dark-rgb: 169, 15, 22;
        --verify-accent-hover: #bd111a;
        --verify-accent-hover-dark: #8f0d13;
        --verify-accent-light: #ef7579;
        --verify-intro-start: #20242d;
        --verify-intro-mid: #38282b;
        --verify-intro-end: #6f1c21;
        --verify-intro-soft-text: #fff0f0;
        --verify-intro-eyebrow: #ffd5d7;
        --verify-notice-border: #f1d7d8;
        --verify-notice-bg: #fff8f8;
        --verify-notice-text: #68595a;
        --verify-notice-icon-bg: #ffe8e9;
        --verify-input-focus: #df777b;
        --verify-progress-track: #f3e8e9;
        --verify-alert-border: #f0d7d8;
        --verify-loader-bg: #f4d8da;
        max-width: 1200px;
        padding: 32px 16px 48px;
        color: #242b35;
    }

    .verification-page .verification-layout {
        display: grid;
        grid-template-columns: minmax(270px, 0.86fr) minmax(0, 1.14fr);
        min-height: 460px;
        overflow: hidden;
        border: 1px solid #e8e8ec;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 20px 55px rgba(34, 39, 48, 0.1);
    }

    .verify-intro-panel {
        position: relative;
        isolation: isolate;
        display: flex;
        flex-direction: column;
        padding: clamp(28px, 4vw, 46px);
        overflow: hidden;
        background:
            radial-gradient(circle at 8% 92%, rgba(var(--verify-accent-rgb), 0.62), transparent 34%),
            linear-gradient(145deg, var(--verify-intro-start) 0%, var(--verify-intro-mid) 58%, var(--verify-intro-end) 100%);
        color: #ffffff;
    }

    .verify-intro-panel::after {
        position: absolute;
        z-index: -1;
        top: 54%;
        right: -112px;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255, 255, 255, 0.035), 0 0 0 52px rgba(255, 255, 255, 0.025);
        content: "";
    }

    .verify-intro-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: auto;
    }

    .verify-intro-icon,
    .verify-panel-icon {
        display: grid;
        flex: 0 0 auto;
        width: 46px;
        height: 46px;
        place-items: center;
        border-radius: 13px;
        font-size: 1.25rem;
    }

    .verify-intro-icon {
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
    }

    .verification-page .verify-secure-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.09);
        color: var(--verify-intro-soft-text);
        font-size: 0.7rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .verify-intro-copy {
        position: relative;
        z-index: 1;
        margin-top: 48px;
    }

    .verification-page .verify-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: var(--verify-intro-eyebrow);
        font-size: 0.69rem;
        font-weight: 750;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .verify-intro-panel h1 {
        margin: 0;
        color: #ffffff;
        font-size: clamp(1.7rem, 3vw, 2.25rem);
        font-weight: 750;
        letter-spacing: -0.04em;
        line-height: 1.15;
        overflow-wrap: anywhere;
    }

    .verify-intro-panel p {
        max-width: 390px;
        margin: 14px 0 0;
        color: rgba(255, 255, 255, 0.76);
        font-size: 0.9rem;
        line-height: 1.7;
    }

    .verify-step-list {
        position: relative;
        z-index: 1;
        display: grid;
        gap: 11px;
        margin-top: auto;
        padding-top: 38px;
    }

    .verify-step {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.86);
        font-size: 0.76rem;
        line-height: 1.45;
    }

    .verify-step-number {
        display: grid;
        flex: 0 0 27px;
        width: 27px;
        height: 27px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        font-size: 0.66rem;
        font-weight: 750;
    }

    .verification-page .verify-search-panel {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        padding: clamp(25px, 4vw, 52px);
        border: 0;
        border-radius: 0;
        background: #ffffff;
        box-shadow: none;
    }

    .verify-panel-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 23px;
    }

    .verify-panel-icon {
        background: var(--verify-accent-soft);
        color: var(--verify-accent);
    }

    .verify-panel-heading h2 {
        margin: 0;
        color: #242b35;
        font-size: 1.08rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .verify-panel-heading p {
        margin: 4px 0 0;
        color: #7b8490;
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .verification-page .verification-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0 0 25px;
        padding: 12px 14px;
        border: 1px solid var(--verify-notice-border);
        border-left: 3px solid var(--verify-accent);
        border-radius: 10px;
        background: var(--verify-notice-bg);
        color: var(--verify-notice-text);
        font-size: 0.77rem;
        line-height: 1.55;
    }

    .verification-page .verification-notice-icon {
        display: grid;
        flex: 0 0 25px;
        width: 25px;
        height: 25px;
        place-items: center;
        border-radius: 8px;
        background: var(--verify-notice-icon-bg);
        color: var(--verify-accent-dark);
    }

    .verification-page .verify-search-label {
        display: block;
        margin-bottom: 9px;
        color: #303946;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .verify-search-row {
        display: flex;
        align-items: stretch;
        gap: 10px;
    }

    .verify-input-wrap {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
    }

    .verification-page .input-modern {
        width: 100%;
        min-height: 58px;
        padding: 0.85rem 1rem 0.85rem 2.9rem;
        border: 1px solid #dfe3e9;
        border-radius: 12px;
        background: #fbfcfe;
        color: #283342;
        font-size: 0.95rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .verification-page .input-modern:focus {
        border-color: var(--verify-input-focus);
        outline: none;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(var(--verify-accent-rgb), 0.1);
    }

    .verification-page .input-modern::placeholder {
        color: #9aa2ad;
        font-weight: 400;
    }

    .verification-page .input-icon {
        left: 15px;
        color: var(--verify-accent-dark);
    }

    .verification-page .input-label-modern .required,
    .verification-page .verify-search-label .required {
        color: var(--verify-accent);
    }

    .verification-page .verify-hint {
        margin: 9px 0 0;
        color: #89919d;
        font-size: 0.74rem;
    }

    .verification-page .btn-verify {
        display: inline-flex;
        flex: 0 0 205px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: auto;
        min-width: 0;
        min-height: 58px;
        padding: 0 16px;
        border: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--verify-accent), var(--verify-accent-dark));
        box-shadow: 0 8px 18px rgba(var(--verify-accent-dark-rgb), 0.18);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        transition: background 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        cursor: pointer;
    }

    .verification-page .btn-verify:hover {
        transform: translateY(-1px);
        background: linear-gradient(135deg, var(--verify-accent-hover), var(--verify-accent-hover-dark));
        box-shadow: 0 10px 20px rgba(var(--verify-accent-dark-rgb), 0.24);
    }

    .verification-page .btn-verify:focus-visible {
        outline: 3px solid rgba(var(--verify-accent-rgb), 0.24);
        outline-offset: 3px;
    }

    .verification-page .btn-verify:active { transform: translateY(0); }
    .verification-page .btn-verify i { font-size: 1.05rem; transition: transform 0.18s ease; }
    .verification-page .btn-verify.is-loading { opacity: 0.75; cursor: not-allowed; pointer-events: none; }

    .verify-progress {
        margin: 0;
        color: #6f7885;
        font-size: 0.88rem;
    }

    .verify-progress-track {
        height: 6px;
        margin-top: 20px;
        overflow: hidden;
        border-radius: 999px;
        background: var(--verify-progress-track);
    }

    .verify-progress-bar {
        width: 38%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, var(--verify-accent), var(--verify-accent-light));
        animation: verify-progress 1.2s ease-in-out infinite;
    }

    @media (max-width: 860px) {
        .verification-page .verification-layout { grid-template-columns: 1fr; }
        .verify-intro-panel { min-height: 330px; }
        .verify-intro-copy { margin-top: 38px; }
        .verify-step-list { padding-top: 28px; }
    }

    @media (max-width: 640px) {
        .verification-page { padding: 18px 12px 32px; }
        .verification-page .verification-layout { border-radius: 17px; }
        .verify-intro-panel { min-height: 0; padding: 24px; }
        .verify-intro-copy { margin-top: 30px; }
        .verify-intro-panel h1 { font-size: 1.65rem; }
        .verify-step-list { padding-top: 24px; }
        .verification-page .verify-search-panel { padding: 24px 20px; }
        .verification-page .verify-search-row { flex-direction: column; }
        .verification-page .btn-verify { flex-basis: auto; width: 100%; }
        .verification-page .verify-secure-label { font-size: 0.64rem; }
    }

    .verify-alert-popup {
        width: min(440px, calc(100vw - 32px)) !important;
        padding: 28px 26px 24px !important;
        border: 1px solid var(--verify-alert-border) !important;
        border-radius: 20px !important;
        box-shadow: 0 24px 70px rgba(36, 43, 53, 0.2) !important;
    }

    .verify-alert-title {
        color: #242b35 !important;
        font-size: 1.18rem !important;
        font-weight: 750 !important;
    }

    .verify-alert-content {
        color: #687281 !important;
        font-size: 0.88rem !important;
        line-height: 1.6 !important;
    }

    .verify-alert-popup .swal2-loader {
        border-color: var(--verify-loader-bg) !important;
        border-top-color: var(--verify-accent) !important;
    }

    .verify-loading-message {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0 auto;
        text-align: left;
    }

    .verify-loading-icon {
        display: grid;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 12px;
        background: var(--verify-accent-soft);
        color: var(--verify-accent-dark);
        font-size: 1.1rem;
    }

    .verify-loading-copy {
        color: #687281;
        font-size: 0.83rem;
        line-height: 1.5;
    }

    .verify-loading-copy strong {
        display: block;
        margin-bottom: 2px;
        color: #303844;
        font-weight: 700;
    }

    .verify-alert-confirm {
        min-height: 42px;
        padding: 0 20px !important;
        border: 0 !important;
        border-radius: 9px !important;
        background: linear-gradient(135deg, var(--verify-accent), var(--verify-accent-dark)) !important;
        box-shadow: 0 6px 15px rgba(var(--verify-accent-dark-rgb), 0.18) !important;
        color: #fff !important;
        font-size: 0.84rem !important;
        font-weight: 700 !important;
    }

    .verify-alert-confirm:focus {
        box-shadow: 0 0 0 3px rgba(var(--verify-accent-rgb), 0.2) !important;
    }

    .verify-success-toast {
        border: 1px solid #cfe8d8 !important;
        border-left: 4px solid #32865a !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 32px rgba(36, 43, 53, 0.14) !important;
    }

    .verify-success-title {
        color: #236a45 !important;
        font-size: 0.88rem !important;
        font-weight: 750 !important;
    }

    .verify-success-message {
        color: #5e6f65 !important;
        font-size: 0.78rem !important;
    }

    .verify-success-toast .swal2-timer-progress-bar {
        background: #32865a !important;
    }

    .verification-page--clinic,
    .verification-page--clinic-profile {
        --verify-accent: #2563eb;
        --verify-accent-dark: #1d4ed8;
        --verify-accent-soft: #eff6ff;
        --verify-accent-rgb: 37, 99, 235;
        --verify-accent-dark-rgb: 29, 78, 216;
        --verify-accent-hover: #1d4ed8;
        --verify-accent-hover-dark: #1e40af;
        --verify-accent-light: #0ea5e9;
        --verify-intro-start: #14213d;
        --verify-intro-mid: #1e3553;
        --verify-intro-end: #1e40af;
        --verify-intro-soft-text: #dbeafe;
        --verify-intro-eyebrow: #bfdbfe;
        --verify-notice-border: #cbdcf5;
        --verify-notice-bg: #f7faff;
        --verify-notice-text: #415675;
        --verify-notice-icon-bg: #eaf2ff;
        --verify-input-focus: #7aa7f4;
        --verify-progress-track: #e5efff;
        --verify-alert-border: #cbdcf5;
        --verify-loader-bg: #dbeafe;
    }

    .verification-page--clinic .verify-progress-track { background: #e5efff; }

    .verification-page--clinic .verify-progress-bar {
        background: linear-gradient(90deg, #2563eb, #0ea5e9);
    }

    .clinic-intake {
        display: grid;
        grid-template-columns: minmax(275px, 0.82fr) minmax(0, 1.18fr);
        width: min(100%, 1120px);
        min-height: 540px;
        margin: 0 auto;
        overflow: hidden;
        border: 1px solid #dce7f7;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 22px 55px rgba(28, 53, 86, 0.12);
        color: #1e3553;
    }

    .clinic-intake-rail {
        position: relative;
        isolation: isolate;
        display: flex;
        min-width: 0;
        flex-direction: column;
        overflow: hidden;
        padding: clamp(26px, 4vw, 46px);
        background:
            radial-gradient(circle at 8% 92%, rgba(96, 165, 250, 0.34), transparent 34%),
            linear-gradient(150deg, #14213d 0%, #1e3a8a 64%, #2563eb 100%);
        color: #fff;
    }

    .clinic-intake-rail::after {
        position: absolute;
        z-index: -1;
        right: -112px;
        bottom: -96px;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255, 255, 255, 0.035), 0 0 0 52px rgba(255, 255, 255, 0.025);
        content: "";
    }

    .clinic-rail-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .clinic-intake-mark {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        font-size: 1.2rem;
    }

    .clinic-intake-kicker {
        display: block;
        margin-bottom: 4px;
        color: #bfdbfe;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .clinic-rail-brand strong {
        color: #fff;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .clinic-intake-copy {
        margin: 50px 0 34px;
    }

    .clinic-intake-copy h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.55rem, 2.8vw, 2.15rem);
        font-weight: 760;
        letter-spacing: -0.04em;
        line-height: 1.16;
    }

    .clinic-intake-copy p {
        max-width: 330px;
        margin: 14px 0 0;
        color: rgba(239, 246, 255, 0.78);
        font-size: 0.86rem;
        line-height: 1.65;
    }

    .clinic-rail-steps {
        display: grid;
        gap: 4px;
        margin: auto 0 0;
        padding: 0;
        list-style: none;
    }

    .clinic-rail-step {
        position: relative;
        display: grid;
        grid-template-columns: 36px minmax(0, 1fr);
        gap: 12px;
        padding-bottom: 22px;
        color: rgba(239, 246, 255, 0.66);
    }

    .clinic-rail-step:not(:last-child)::after {
        position: absolute;
        top: 38px;
        bottom: 4px;
        left: 17px;
        width: 1px;
        background: rgba(219, 234, 254, 0.32);
        content: "";
    }

    .clinic-rail-step:last-child { padding-bottom: 0; }

    .clinic-rail-step-number {
        display: grid;
        width: 36px;
        height: 36px;
        place-items: center;
        border: 1px solid rgba(219, 234, 254, 0.35);
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.08);
        color: #dbeafe;
        font-size: 0.7rem;
        font-weight: 800;
    }

    .clinic-rail-step.is-active { color: #fff; }

    .clinic-rail-step.is-active .clinic-rail-step-number {
        border-color: #fff;
        background: #fff;
        color: #1d4ed8;
    }

    .clinic-rail-step strong,
    .clinic-rail-step small { display: block; }

    .clinic-rail-step strong {
        padding-top: 2px;
        font-size: 0.78rem;
        font-weight: 750;
    }

    .clinic-rail-step small {
        margin-top: 3px;
        color: rgba(219, 234, 254, 0.7);
        font-size: 0.68rem;
    }

    .clinic-rail-security {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 25px;
        padding-top: 17px;
        border-top: 1px solid rgba(219, 234, 254, 0.22);
        color: #dbeafe;
        font-size: 0.72rem;
        font-weight: 650;
    }

    .clinic-patient-search {
        display: flex;
        min-width: 0;
        flex-direction: column;
        justify-content: center;
        padding: clamp(24px, 4.2vw, 54px);
        border: 0;
        border-radius: 0;
        background: #fff;
        box-shadow: none;
    }

    .clinic-search-heading {
        display: grid;
        grid-template-columns: 48px minmax(0, 1fr);
        align-items: start;
        gap: 14px;
        margin-bottom: 25px;
    }

    .clinic-search-index {
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 14px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 0.82rem;
        font-weight: 850;
    }

    .clinic-search-eyebrow {
        margin: 2px 0 5px;
        color: #6480a6;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .clinic-search-heading h2 {
        margin: 0;
        color: #1c3556;
        font-size: 1.22rem;
        font-weight: 760;
    }

    .clinic-search-heading p {
        margin: 6px 0 0;
        color: #6f8096;
        font-size: 0.82rem;
        line-height: 1.5;
    }

    .clinic-search-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 24px;
        padding: 12px 14px;
        border: 1px solid #dce9fc;
        border-radius: 10px;
        background: #f7faff;
        color: #49617e;
        font-size: 0.77rem;
        line-height: 1.5;
    }

    .clinic-search-note i {
        margin-top: 1px;
        color: #2563eb;
        font-size: 1rem;
    }

    .clinic-search-control-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 210px;
        align-items: stretch;
        gap: 12px;
    }

    .clinic-search-fields .verify-search-label { margin-bottom: 8px; }

    .verification-page--clinic .input-modern:focus {
        border-color: #8bb4ff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .verification-page--clinic .input-icon { color: #2563eb; }

    .verification-page--clinic .btn-verify {
        min-height: 58px;
        border-radius: 10px;
        background: #2563eb;
        box-shadow: 0 5px 13px rgba(37, 99, 235, 0.17);
    }

    .verification-page--clinic .btn-verify:hover {
        background: #1d4ed8;
        box-shadow: 0 7px 16px rgba(37, 99, 235, 0.22);
    }

    .verification-page--clinic .btn-verify:focus-visible {
        outline-color: rgba(37, 99, 235, 0.3);
    }

    .clinic-intake-footnote {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 18px;
        color: #71839b;
        font-size: 0.71rem;
    }

    .clinic-intake-footnote i { color: #2563eb; }

    @media (max-width: 860px) {
        .clinic-intake { grid-template-columns: 1fr; }
        .clinic-intake-rail { min-height: 360px; }
        .clinic-intake-copy { margin: 34px 0 26px; }
        .clinic-rail-steps { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .clinic-rail-step {
            align-items: start;
            padding: 11px;
            border: 1px solid rgba(219, 234, 254, 0.2);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
        }
        .clinic-rail-step::after { display: none; }
        .clinic-rail-step:last-child { padding-bottom: 11px; }
    }

    @media (max-width: 640px) {
        .clinic-intake { border-radius: 16px; }
        .clinic-intake-rail { min-height: 0; padding: 24px; }
        .clinic-intake-copy { margin: 28px 0 22px; }
        .clinic-intake-copy h1 { font-size: 1.55rem; }
        .clinic-rail-steps { grid-template-columns: 1fr; gap: 8px; }
        .clinic-rail-step { grid-template-columns: 32px minmax(0, 1fr); gap: 10px; padding: 8px; }
        .clinic-rail-step-number { width: 32px; height: 32px; }
        .clinic-rail-step:last-child { padding-bottom: 8px; }
        .clinic-patient-search { padding: 24px 20px; }
        .clinic-search-heading { grid-template-columns: 40px minmax(0, 1fr); gap: 11px; }
        .clinic-search-index { width: 40px; height: 40px; border-radius: 12px; }
        .clinic-search-control-row { grid-template-columns: minmax(0, 1fr); }
        .verification-page--clinic .btn-verify { width: 100%; }
    }
</style>

@php
    $isClinicVerification = in_array($menu, ['consultation_clinique', 'consultation_clinique_numerique'], true);
    $isClinicProfile = (int) (session()->get('userdata.user_profil') ?? 0) === 13;
@endphp
@if ($isClinicVerification)
<main class="container-xxl flex-grow-1 container-p-y verification-page verification-page--clinic">
    <div class="clinic-intake">
        <aside class="clinic-intake-rail" aria-label="Parcours de consultation">
            <div class="clinic-rail-brand">
                <span class="clinic-intake-mark" aria-hidden="true"><i class="ti ti-building-hospital"></i></span>
                <div>
                    <span class="clinic-intake-kicker">Accueil clinique</span>
                    <strong>Prise en charge</strong>
                </div>
            </div>
            <div class="clinic-intake-copy">
                <span class="clinic-intake-kicker">Consultation · Étape 01</span>
                <h1><?=$bandeau;?></h1>
                <p>Identifiez l’assuré pour ouvrir son dossier et préparer la consultation.</p>
            </div>
            <ol class="clinic-rail-steps">
                <li class="clinic-rail-step is-active" aria-current="step">
                    <span class="clinic-rail-step-number">01</span>
                    <div><strong>Identifier l’assuré</strong><small>Recherche par matricule</small></div>
                </li>
                <li class="clinic-rail-step">
                    <span class="clinic-rail-step-number">02</span>
                    <div><strong>Choisir la prestation</strong><small>Acte et tarification</small></div>
                </li>
            </ol>
            <div class="clinic-rail-security"><i class="ti ti-shield-check" aria-hidden="true"></i> Espace clinique sécurisé</div>
        </aside>

        <section class="clinic-patient-search" aria-labelledby="verifySearchTitle">
            <div class="clinic-search-heading">
                <div>
                    <span class="clinic-search-index" aria-hidden="true">01</span>
                </div>
                <div>
                    <div class="clinic-search-eyebrow">Identification du dossier</div>
                    <h2 id="verifySearchTitle">Rechercher un patient</h2>
                    <p>Renseignez le matricule pour retrouver l’assuré à prendre en charge.</p>
                </div>
            </div>

            <div class="clinic-search-note" role="note">
                <i class="ti ti-info-circle" aria-hidden="true"></i>
                <span>Vérifiez les codes d’affection du bon avant d’orienter le patient vers la pharmacie.</span>
            </div>

            <div class="clinic-search-fields">
                <label for="matricule" class="verify-search-label">Matricule de l’assuré <span class="required">*</span></label>
                <div class="clinic-search-control-row">
                    <div class="verify-input-wrap">
                        <i class="ti ti-id input-icon" aria-hidden="true"></i>
                        <input
                            autocomplete="off"
                            class="input-modern"
                            type="text"
                            value=""
                            id="matricule"
                            placeholder="Saisir le matricule de l’assuré"
                            aria-describedby="matriculeHint">
                    </div>
                    <button type="button" onclick="verification_matricule('{{$menu}}');" class="btn-verify" id="btn_verifier_matricule">
                        <i class="ti ti-search" aria-hidden="true"></i>
                        <span class="btn-text">Rechercher le patient</span>
                        <span class="btn-spinner" aria-hidden="true"></span>
                    </button>
                </div>
                    <p id="matriculeHint" class="verify-hint">La saisie est automatiquement convertie en majuscules.</p>
            </div>
        </section>
    </div>
</main>
@else
<div class="container-xxl flex-grow-1 container-p-y verification-page{{ $isClinicProfile ? ' verification-page--clinic-profile' : '' }}">
    <div class="verification-layout">
        <aside class="verify-intro-panel" aria-labelledby="verificationTitle">
            <div class="verify-intro-top">
                <span class="verify-intro-icon" aria-hidden="true"><i class="ti ti-shield-check"></i></span>
                <span class="verify-secure-label"><i class="ti ti-lock" aria-hidden="true"></i> Recherche sécurisée</span>
            </div>
            <div class="verify-intro-copy">
                <span class="verify-eyebrow">Vérification du dossier</span>
                <h1 id="verificationTitle"><?=$bandeau;?></h1>
                <p>
                    Recherchez un assuré par son matricule.
                    Après vérification, son dossier s’ouvrira sur un écran dédié.
                </p>
            </div>
            <div class="verify-step-list" aria-label="Étapes de vérification">
                <div class="verify-step"><span class="verify-step-number">01</span><span>Renseignez le matricule de l’assuré</span></div>
                <div class="verify-step"><span class="verify-step-number">02</span><span>Vérifiez le dossier avant de poursuivre</span></div>
            </div>
        </aside>

        <section class="verify-search-panel" aria-labelledby="verifySearchTitle">
            <div class="verify-panel-heading">
                <span class="verify-panel-icon" aria-hidden="true"><i class="ti ti-id"></i></span>
                <div>
                    <h2 id="verifySearchTitle">Retrouver un assuré</h2>
                    <p>Saisissez son matricule pour consulter son dossier.</p>
                </div>
            </div>

            <div class="verification-notice" role="note">
                <span class="verification-notice-icon"><i class="ti ti-info-circle" aria-hidden="true"></i></span>
                <span>Veuillez renseigner correctement le ou les codes affections des bons de consultation avant d’orienter les patients vers la pharmacie.</span>
            </div>

            <label for="matricule" class="verify-search-label">Matricule de l’assuré <span class="required">*</span></label>
            <div class="verify-search-row">
                <div class="verify-input-wrap">
                    <i class="ti ti-id input-icon" aria-hidden="true"></i>
                    <input
                        autocomplete="off"
                        class="input-modern"
                        type="text"
                        value=""
                        id="matricule"
                        placeholder="Saisir le matricule de l’assuré"
                        aria-describedby="matriculeHint">
                </div>
                <button type="button" onclick="verification_matricule('{{$menu}}');" class="btn-verify" id="btn_verifier_matricule">
                    <i class="ti ti-search" aria-hidden="true"></i>
                    <span class="btn-text">Vérifier le dossier</span>
                    <span class="btn-spinner" aria-hidden="true"></span>
                </button>
            </div>
            <p id="matriculeHint" class="verify-hint">La saisie est automatiquement convertie en majuscules.</p>
        </section>
    </div>
</div>
@endif

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    function setVerifyButtonLoading(isLoading) {
        var $btn = $('#btn_verifier_matricule');
        if (!$btn.length) return;
        $btn.toggleClass('is-loading', isLoading);
        $btn.prop('disabled', isLoading);
    }

    function showVerificationError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Vérification impossible',
            text: message,
            confirmButtonText: 'Réessayer',
            buttonsStyling: false,
            customClass: {
                popup: 'verify-alert-popup',
                title: 'verify-alert-title',
                htmlContainer: 'verify-alert-content',
                confirmButton: 'verify-alert-confirm'
            },
            didClose: function() {
                window.setTimeout(function() {
                    var input = document.getElementById('matricule');
                    if (input) {
                        input.focus();
                        input.setSelectionRange(input.value.length, input.value.length);
                    }
                }, 0);
            }
        });
    }

    window.verification_matricule = function(menu) {
        var matricule = $('#matricule').val();

        if ((matricule || '').replace(/\s+/g, '') === '') {
            showVerificationError('Saisissez le matricule de l’assuré avant de poursuivre.');
            return;
        }

        var url = $('#action_verification_matricule').val();
        setVerifyButtonLoading(true);
        Swal.fire({
            title: 'Vérification en cours',
            html: '<div class="verify-loading-message"><span class="verify-loading-icon"><i class="ti ti-shield-check" aria-hidden="true"></i></span><span class="verify-loading-copy"><strong>Consultation sécurisée du dossier</strong>Nous vérifions les informations de l’assuré.</span></div><div class="verify-progress-track" role="progressbar" aria-label="Vérification en cours"><div class="verify-progress-bar"></div></div>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            customClass: {
                popup: 'verify-alert-popup',
                title: 'verify-alert-title',
                htmlContainer: 'verify-alert-content'
            },
            didOpen: function() {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: url,
            dataType: 'html',
            data: {
                'matricule': matricule,
                'menu': menu
            },
            type: 'post',
            success: function(response) {
                var responseNodes = $.parseHTML(response, document, false) || [];
                var $responseContent = $('<div>').append(responseNodes);
                var responseStatus = $responseContent.find('#status').val();
                if (responseStatus === 'erreur') {
                    Swal.close();
                    showVerificationError(
                        $responseContent.find('#message').val() ||
                        'Le matricule saisi ne permet pas de poursuivre cette opération.'
                    );
                    return;
                }

                var $pageContent = $('#affiche_les_pages');
                if (!$pageContent.length) {
                    Swal.close();
                    showVerificationError('Le conteneur de la page est introuvable.');
                    return;
                }

                if (menu === 'consultation_clinique_numerique') {
                    window.consultationOpenOnToastShow = true;
                    window.consultationSuccessToastShown = false;
                }

                Swal.close();
                $pageContent.html(response);
                $('#jour').attr('checked', 'checked');
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Dossier vérifié',
                    text: 'Les informations de l’assuré sont chargées.',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: function() {
                        if (menu === 'consultation_clinique_numerique') {
                            window.consultationSuccessToastShown = true;
                            if (typeof window.openConsultationPrestationModal === 'function') {
                                window.openConsultationPrestationModal();
                            }
                        }
                    },
                    customClass: {
                        popup: 'verify-success-toast',
                        title: 'verify-success-title',
                        htmlContainer: 'verify-success-message'
                    }
                });
            },
            error: function(xhr) {
                Swal.close();
                showVerificationError(xhr.status === 404
                    ? 'Dossier introuvable. Vérifiez le matricule puis réessayez.'
                    : 'La vérification n’a pas abouti. Vérifiez votre connexion puis réessayez.');
            },
            complete: function() {
                setVerifyButtonLoading(false);
            }
        });
    };

    $(document).ready(function(){
        if (!$('.modal.show').length) {
            $('body')
                .removeClass('modal-open')
                .css({
                    overflow: '',
                    paddingRight: ''
                });
            $('.modal-backdrop').remove();
        }

        // Focus automatique sur le champ
        $('#matricule').focus();

        // Conversion en majuscules avec animation
        $('#matricule').on('input', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Validation avec la touche Entrée
        $('#matricule').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                verification_matricule('{{$menu}}');
            }
        });

        // Animation du bouton au survol
        $('.btn-verify').hover(
            function() {
                $(this).find('i').css('transform', 'scale(1.2)');
            },
            function() {
                $(this).find('i').css('transform', 'scale(1)');
            }
        );
    });
</script>
