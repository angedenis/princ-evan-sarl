<x-head />
<style>
    html,
    body {
        min-height: 100%;
    }

    body.login-page {
        min-height: 100vh;
        margin: 0;
        overflow-x: hidden;
        background: #f4f6fb;
        color: #17243b;
        font-family: 'Public Sans', 'Segoe UI', Arial, sans-serif;
    }

    .login-page,
    .login-page * {
        box-sizing: border-box;
    }

    .login-container {
        display: grid;
        grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
        min-height: 100vh;
        width: 100%;
    }

    .login-image {
        position: relative;
        min-width: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        isolation: isolate;
        background:
            radial-gradient(ellipse at 12% 18%, rgba(84, 146, 255, 0.4), transparent 34%),
            radial-gradient(ellipse at 88% 86%, rgba(39, 193, 173, 0.19), transparent 34%),
            linear-gradient(145deg, #102c59 0%, #0c3970 52%, #087b91 100%);
    }

    .login-image::before,
    .login-image::after {
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        content: '';
        pointer-events: none;
    }

    .login-image::before {
        width: min(62vw, 700px);
        aspect-ratio: 1;
        top: -25%;
        left: -28%;
        box-shadow:
            0 0 0 44px rgba(255, 255, 255, 0.025),
            0 0 0 100px rgba(255, 255, 255, 0.02);
    }

    .login-image::after {
        width: min(42vw, 480px);
        aspect-ratio: 1;
        right: -25%;
        bottom: -28%;
        background: rgba(255, 255, 255, 0.035);
    }

    .brand-content {
        width: min(100%, 600px);
        padding: clamp(36px, 6vw, 84px);
        color: #fff;
    }

    .brand-logo-frame {
        display: grid;
        width: 146px;
        height: 146px;
        margin-bottom: 42px;
        place-items: center;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.62);
        border-radius: 34px;
        background: #fff;
        box-shadow: 0 22px 55px rgba(4, 17, 43, 0.24);
        transform: rotate(-3deg);
    }

    .brand-logo-frame img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transform: rotate(3deg) scale(0.9);
    }

    .brand-kicker {
        margin: 0 0 16px;
        color: #a9d8ec;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.19em;
        text-transform: uppercase;
    }

    .brand-title {
        max-width: 480px;
        margin: 0;
        font-size: clamp(2.35rem, 4vw, 4rem);
        font-weight: 700;
        letter-spacing: -0.055em;
        line-height: 1.1;
    }

    .brand-description {
        max-width: 410px;
        margin: 22px 0 0;
        color: rgba(240, 248, 255, 0.78);
        font-size: 1.02rem;
        line-height: 1.8;
    }

    .brand-status {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 42px;
        color: rgba(240, 248, 255, 0.82);
        font-size: 0.84rem;
    }

    .brand-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #6ee7bd;
        box-shadow: 0 0 0 5px rgba(110, 231, 189, 0.13);
    }

    .login-form-section {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
        padding: clamp(28px, 6vw, 88px);
        background:
            radial-gradient(ellipse at 100% 0%, rgba(221, 234, 255, 0.55), transparent 34%),
            #f7f9fc;
    }

    .auth-card {
        width: min(100%, 440px);
        padding: clamp(30px, 4vw, 52px);
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 24px;
        box-shadow: 0 28px 75px rgba(23, 43, 77, 0.1);
        animation: growIn 0.55s cubic-bezier(0.2, 0.75, 0.25, 1) both;
    }

    @keyframes growIn {
        from { transform: translateY(14px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .mobile-brand {
        display: none;
        align-items: center;
        gap: 12px;
        margin-bottom: 32px;
        color: #15325d;
        font-size: 0.92rem;
        font-weight: 700;
        letter-spacing: 0.06em;
    }

    .mobile-brand img {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        object-fit: contain;
    }

    .auth-title {
        margin: 0;
        color: #17243b;
        font-size: clamp(1.75rem, 3vw, 2.15rem);
        font-weight: 700;
        letter-spacing: -0.045em;
        line-height: 1.2;
        text-align: left;
    }

    .auth-subtitle {
        margin: 11px 0 32px;
        color: #718096;
        font-size: 0.94rem;
        line-height: 1.65;
        text-align: left;
    }

    .form-label {
        display: block;
        margin: 0 0 9px;
        color: #29364b;
        font-size: 0.86rem;
        font-weight: 600;
    }

    .login-page .form-field {
        margin-bottom: 22px;
    }

    .input-wrap {
        position: relative;
    }

    .input-icon {
        position: absolute;
        top: 50%;
        left: 16px;
        color: #8795a9;
        font-size: 1rem;
        pointer-events: none;
        transform: translateY(-50%);
    }

    .login-page .form-control {
        width: 100%;
        height: 54px;
        padding: 0 46px;
        border: 1px solid #dfe6ef;
        border-radius: 12px;
        outline: 0;
        background: #fbfcfe;
        color: #1c2b43;
        font-family: inherit;
        font-size: 0.93rem;
        box-shadow: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .login-page .form-control::placeholder {
        color: #9aa6b6;
        opacity: 1;
    }

    .login-page .form-control:focus {
        border-color: #2471ce;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(36, 113, 206, 0.12);
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 14px;
        display: grid;
        width: 34px;
        height: 34px;
        padding: 0;
        place-items: center;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #8795a9;
        cursor: pointer;
        font-size: 1rem;
        transform: translateY(-50%);
        transition: background 0.2s ease, color 0.2s ease;
    }

    .toggle-password:hover,
    .toggle-password:focus-visible {
        background: #eef4fc;
        color: #1e65b6;
    }

    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 2px 0 26px;
    }

    .login-page .form-check {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 0;
        margin: 0;
        padding: 0;
    }

    .login-page .form-check-input {
        position: static;
        flex: 0 0 17px;
        width: 17px;
        height: 17px;
        margin: 0;
        border: 1px solid #c9d3e0;
        border-radius: 5px;
        accent-color: #176bc0;
        cursor: pointer;
    }

    .login-page .form-check-input:checked {
        border-color: #176bc0;
        background-color: #176bc0;
    }

    .form-check-label {
        color: #65748a;
        cursor: pointer;
        font-size: 0.82rem;
        line-height: 1.4;
    }

    .auth-footer {
        text-align: center;
        margin-top: 28px;
        color: #8a97a9;
        font-size: 0.75rem;
        line-height: 1.6;
    }

    .btn {
        display: inline-flex;
        min-height: 54px;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 12px;
        padding: 0.8rem 1.25rem;
        font-family: inherit;
        font-size: 0.92rem;
        font-weight: 600;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .login-page .btn-danger {
        width: 100%;
        border-color: #176bc0;
        background: linear-gradient(110deg, #176bc0 0%, #2482d5 100%);
        box-shadow: 0 10px 22px rgba(23, 107, 192, 0.2);
        color: #fff;
    }

    .login-page .btn-danger:hover {
        transform: translateY(-1px);
        background: linear-gradient(110deg, #115eaa 0%, #1975c6 100%);
        box-shadow: 0 13px 25px rgba(23, 107, 192, 0.27);
    }

    .login-page .btn-danger:disabled {
        background: #8795a9;
        box-shadow: none;
        transform: none;
        cursor: not-allowed;
    }

    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
        border-width: 0.15em;
    }

    .login-page .btn-outline-info {
        width: 100%;
        border-color: #dce5ef;
        background: #fff;
        color: #40516a;
    }

    .login-page .btn-outline-info:hover {
        transform: translateY(-1px);
        border-color: #b7cde5;
        background: #f8fbff;
        color: #174f87;
        box-shadow: 0 8px 18px rgba(23, 43, 77, 0.08);
    }

    .login-page .d-grid {
        display: grid;
        gap: 10px;
    }

    .login-page .d-grid .mb-2,
    .login-page .d-grid .mb-3 {
        margin-bottom: 0 !important;
    }

    @media (max-width: 920px) {
        .login-container {
            grid-template-columns: minmax(0, 0.8fr) minmax(0, 1.2fr);
        }

        .brand-content {
            padding: 42px;
        }

        .login-form-section {
            padding: 36px;
        }
    }

    @media (max-width: 720px) {
        .login-container {
            display: block;
        }

        .login-image {
            display: none;
        }

        .login-form-section {
            min-height: 100vh;
            min-height: 100svh;
            padding: 24px 18px;
        }

        .auth-card {
            width: min(100%, 460px);
            padding: 30px 26px;
            border-radius: 20px;
            box-shadow: 0 20px 55px rgba(23, 43, 77, 0.1);
        }

        .mobile-brand {
            display: flex;
        }
    }

    @media (max-width: 380px) {
        .auth-card {
            padding: 26px 20px;
        }

        .login-options {
            align-items: flex-start;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .auth-card {
            animation: none;
        }

        .login-page *,
        .login-page *::before,
        .login-page *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }

    body.login-page {
        background: #f8f9fb;
        color: #20232a;
    }

    .login-container {
        display: block;
        min-height: 100vh;
        padding: 26px clamp(22px, 3vw, 48px);
    }

    .login-image {
        display: none;
    }

    .login-brand {
        position: absolute;
        top: 24px;
        left: clamp(22px, 3vw, 48px);
        display: flex;
        align-items: center;
        gap: 12px;
        color: #242a33;
        font-size: 1.15rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .login-brand img {
        width: 42px;
        height: 42px;
        object-fit: contain;
    }

    .login-form-section {
        min-height: calc(100vh - 52px);
        min-height: calc(100svh - 52px);
        padding: 90px 20px 28px;
        background: transparent;
    }

    .auth-card {
        width: min(100%, 584px);
        padding: clamp(34px, 4vw, 52px);
        border: 1px solid #eceef2;
        border-radius: 7px;
        box-shadow: 0 2px 9px rgba(28, 39, 58, 0.06);
        animation: none;
    }

    .auth-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 38px;
    }

    .auth-title {
        font-size: 1.65rem;
        letter-spacing: -0.035em;
    }

    .auth-subtitle {
        margin: 8px 0 0;
        font-size: 0.9rem;
    }

    .login-page .form-field {
        margin-bottom: 26px;
    }

    .login-page .form-control {
        height: 51px;
        padding-left: 18px;
        border-color: #dedfe3;
        border-radius: 5px;
        background: #fff;
    }

    .input-icon {
        display: none;
    }

    .toggle-password {
        right: 8px;
    }

    .login-page .form-check-input {
        border-radius: 3px;
    }

    .login-options {
        margin: 30px 0 28px;
    }

    .login-page .btn {
        min-height: 52px;
        border-radius: 5px;
    }

    .login-page .btn-danger {
        background: #2679f8;
        border-color: #2679f8;
        box-shadow: none;
        font-size: 1rem;
        font-weight: 500;
    }

    .login-page .btn-danger:hover {
        background: #1769e8;
        border-color: #1769e8;
        box-shadow: 0 5px 14px rgba(38, 121, 248, 0.2);
    }

    .login-page .btn-outline-info {
        min-height: 0;
        width: auto;
        padding: 0;
        border: 0;
        background: transparent;
        color: #2679f8;
        font-size: 0.85rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .login-page .btn-outline-info:hover {
        transform: none;
        border: 0;
        background: transparent;
        color: #125fc8;
        box-shadow: none;
        text-decoration: underline;
    }

    .login-page .d-grid {
        display: block;
    }

    .login-page .d-grid .mb-2 {
        margin-bottom: 0 !important;
    }

    .login-page .d-grid .mb-3 {
        margin-bottom: 0 !important;
    }

    .auth-footer {
        margin-top: 30px;
        color: #9298a2;
        font-size: 0.76rem;
        font-weight: 400;
    }

    @media (max-width: 720px) {
        .login-container {
            padding: 18px 14px;
        }

        .login-brand {
            position: static;
            margin: 0 0 18px 4px;
            font-size: 1rem;
        }

        .login-brand img {
            width: 38px;
            height: 38px;
        }

        .login-form-section {
            min-height: calc(100vh - 82px);
            min-height: calc(100svh - 82px);
            padding: 12px 0;
        }

        .auth-card {
            padding: 30px 24px;
        }

        .auth-heading {
            margin-bottom: 30px;
        }
    }

    /* Nouvelle présentation éditoriale */
    body.login-page {
        background:
            radial-gradient(circle at 92% 8%, rgba(215, 25, 32, 0.08), transparent 24rem),
            #f7f4f4;
    }

    .login-container {
        display: grid;
        grid-template-columns: minmax(340px, 0.82fr) minmax(460px, 1.18fr);
        min-height: 100vh;
        padding: 0;
        background: #fff;
    }

    .login-visual {
        position: relative;
        display: flex;
        min-height: 100vh;
        align-items: center;
        overflow: hidden;
        padding: clamp(44px, 6vw, 84px);
        background:
            linear-gradient(160deg, rgba(36, 40, 49, 0.12), rgba(117, 29, 35, 0.82)),
            linear-gradient(118deg, #242831 0%, #3b292d 58%, #751d23 100%);
        color: #fff;
    }

    .login-visual::before {
        position: absolute;
        width: 360px;
        height: 360px;
        right: -210px;
        top: -130px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 50%;
        box-shadow:
            0 0 0 70px rgba(255, 255, 255, 0.035),
            0 0 0 140px rgba(255, 255, 255, 0.018);
        content: "";
    }

    .visual-content {
        position: relative;
        z-index: 1;
        max-width: 560px;
    }

    .visual-logo {
        display: grid;
        width: 82px;
        height: 82px;
        margin-bottom: 52px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 20px 45px rgba(2, 26, 52, 0.24);
    }

    .visual-logo img {
        width: 68px;
        height: 68px;
        object-fit: contain;
    }

    .visual-kicker {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 18px;
        color: #ffd5d7;
        font-size: 0.76rem;
        font-weight: 750;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .visual-kicker::before {
        width: 34px;
        height: 2px;
        background: #d71920;
        content: "";
    }

    .visual-title {
        max-width: 510px;
        margin: 0;
        color: #fff;
        font-size: clamp(2.4rem, 4vw, 4.7rem);
        font-weight: 720;
        letter-spacing: -0.055em;
        line-height: 0.99;
    }

    .visual-description {
        max-width: 460px;
        margin: 24px 0 38px;
        color: rgba(238, 247, 255, 0.78);
        font-size: clamp(0.96rem, 1.2vw, 1.08rem);
        line-height: 1.75;
    }

    .visual-status {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        color: rgba(238, 247, 255, 0.86);
        font-size: 0.82rem;
    }

    .visual-status::before {
        width: 9px;
        height: 9px;
        border: 2px solid rgba(166, 236, 212, 0.35);
        border-radius: 50%;
        background: #79ddb8;
        box-shadow: 0 0 0 5px rgba(121, 221, 184, 0.1);
        content: "";
    }

    .login-form-section {
        min-height: 100vh;
        align-items: center;
        padding: 48px clamp(36px, 6vw, 96px);
        background: #fff;
    }

    .login-brand {
        display: none;
    }

    .auth-card {
        width: min(100%, 520px);
        padding: 0;
        border: 0;
        border-radius: 0;
        box-shadow: none;
    }

    .auth-heading {
        align-items: flex-end;
        margin-bottom: 42px;
        padding-bottom: 24px;
        border-bottom: 1px solid #edf0f4;
    }

    .auth-title {
        color: #203d50;
        font-size: clamp(2rem, 3vw, 2.55rem);
    }

    .auth-subtitle {
        color: #668093;
    }

    .login-page .form-label {
        color: #34465e;
    }

    .login-page .form-field {
        margin-bottom: 20px;
    }

    .login-page .form-control {
        height: 56px;
        border-color: #dfe5ec;
        border-radius: 10px;
        background: #fbfcfd;
    }

    .login-page .form-control:focus {
        border-color: #d71920;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(215, 25, 32, 0.11);
    }

    .login-options {
        margin: 4px 0 28px;
    }

    .login-page .form-check-input {
        accent-color: #d71920;
    }

    .login-page .form-check-input:checked {
        border-color: #d71920;
        background-color: #d71920;
    }

    .login-page .btn-outline-info {
        color: #d71920;
    }

    .login-page .btn-outline-info:hover {
        border-color: #f0c5c7;
        background: #fff1f1;
        color: #a90f16;
    }

    .login-page .btn {
        min-height: 56px;
        border-radius: 10px;
    }

    .login-page .btn-danger {
        background: #d71920;
        border-color: #d71920;
        font-weight: 650;
        letter-spacing: 0.01em;
    }

    .login-page .btn-danger:hover {
        background: #a90f16;
        border-color: #a90f16;
        box-shadow: 0 10px 24px rgba(215, 25, 32, 0.18);
    }

    .auth-footer {
        margin-top: 34px;
    }

    @media (max-width: 960px) {
        .login-container {
            grid-template-columns: minmax(300px, 0.72fr) minmax(420px, 1.28fr);
        }

        .login-visual {
            padding: 48px 40px;
        }

        .visual-title {
            font-size: clamp(2.2rem, 5vw, 3.6rem);
        }
    }

    @media (max-width: 760px) {
        .login-container {
            display: block;
            min-height: 100vh;
            background:
                linear-gradient(180deg, #f5eeee 0, #f5eeee 172px, #fff 172px);
        }

        .login-visual {
            display: none;
        }

        .login-form-section {
            min-height: 100vh;
            align-items: flex-start;
            padding: 22px 18px 28px;
            background: transparent;
        }

        .login-brand {
            display: flex;
            position: static;
            width: 100%;
            margin: 0 0 28px;
            color: #153657;
        }

        .auth-card {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            padding: 28px 24px 24px;
            border: 1px solid #edf0f4;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 48px rgba(29, 58, 88, 0.11);
        }

        .auth-heading {
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }

        .auth-title {
            font-size: 1.75rem;
        }

        .auth-subtitle {
            margin-top: 7px;
        }
    }

    #contactBackdrop {
        position: fixed;
        inset: 0;
        z-index: 3000;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 23, 42, 0.38);
        backdrop-filter: blur(3px);
    }
    #contactBackdrop[hidden] {
        display: none;
    }
    #contactBackdrop:not([hidden]) {
        display: flex;
    }
    #contactBackdrop .vue-modal {
        width: min(410px, 96vw);
        overflow: hidden;
        background: #fff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 18px;
        box-shadow: 0 12px 48px rgba(44, 62, 80, 0.22);
        animation: growIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    #contactBackdrop .vue-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        color: #0f172a;
        font-size: 1.1rem;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }
    #contactBackdrop .vue-modal-close {
        width: 32px;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        color: #475569;
        cursor: pointer;
    }
    #contactBackdrop .vue-modal-close:hover {
        background: #f1f5f9;
    }
    #contactBackdrop .vue-modal-body {
        padding: 1rem 1.25rem;
    }
    #contactBackdrop .vue-modal-list {
        margin: 0;
        padding-left: 1.25rem;
        color: #334155;
        line-height: 1.8;
    }
</style>


<body class="login-page">
    <div class="login-container">
        <aside class="login-visual" aria-label="Présentation Princ'Evan SARL">
            <div class="visual-content">
                <div class="visual-logo">
                    <img src="{{ asset('logope.png') }}" alt="Logo Princ'Evan SARL">
                </div>
                <p class="visual-kicker">Princ'Evan SARL</p>
                <h2 class="visual-title">Votre espace professionnel</h2>
                <p class="visual-description">
                    Gérez vos activités, accédez à vos informations et suivez vos opérations depuis une interface claire et sécurisée.
                </p>
                <div class="visual-status">Plateforme disponible</div>
            </div>
        </aside>
        <main class="login-form-section">
            <header class="login-brand">
                <img src="{{ asset('logope.png') }}" alt="Logo Princ'Evan SARL" width="42" height="42">
                <span>Princ'Evan SARL</span>
            </header>
            <div class="auth-card">
                <div class="auth-heading">
                    <div>
                        <h1 class="auth-title">Connexion</h1>
                        <p class="auth-subtitle">Accédez à votre espace professionnel.</p>
                    </div>
                    <button type="button" class="btn btn-outline-info" id="openContactModal">
                        Besoin d'aide ?
                    </button>
                </div>

                @if(session()->has('erreur'))
                <!-- Toast affiché en JS -->
                @endif

                @if(session()->has('success'))
                <!-- Toast affiché en JS -->
                @endif

                <form id="formulaire_de_connexion" action="{{ route('se_connecter') }}" method="post" autocomplete="off">
                    @csrf
                    <div class="form-field">
                        <label for="login" class="form-label">Identifiant</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-user input-icon" aria-hidden="true"></i>
                            <input type="text" class="form-control" id="login" name="login" required placeholder="Votre e-mail ou identifiant" autocomplete="username">
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="mdp" class="form-label">Mot de passe</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock input-icon" aria-hidden="true"></i>
                            <input type="password" class="form-control" id="mdp" name="mdp" required placeholder="Votre mot de passe" autocomplete="current-password">
                            <button type="button" class="toggle-password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <i class="fa-solid fa-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="login-options">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="se_souvenir_de_moi" name="se_souvenir_de_moi">
                            <label class="form-check-label" for="se_souvenir_de_moi">
                                Se souvenir de moi pour 24h
                            </label>
                        </div>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-danger mb-2" id="btnConnexion">
                            <span class="btn-text">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                            </span>
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" style="display: none;"></span>
                            <span class="loading-text" style="display: none;">Connexion en cours...</span>
                        </button>
                    </div>
                </form>

                <div class="auth-footer">
                    Copyright © <script>document.write(new Date().getFullYear())</script> Princ'Evan SARL. Tous droits réservés.
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Contact (style Vue) -->
    <div class="vue-modal-backdrop" id="contactBackdrop" hidden>
        <div class="vue-modal" role="dialog" aria-modal="true" aria-labelledby="contactModalLabel">
            <div class="vue-modal-header">
                <span id="contactModalLabel">Numéros de contact</span>
                <button type="button" class="vue-modal-close" id="closeContactModal" aria-label="Fermer">✕</button>
            </div>
            <div class="vue-modal-body">
                <ul class="vue-modal-list">
                    <li><strong>Direction Technique :</strong> 01 72 59 53 18</li>
                    <li><strong>Médecin Conseil :</strong> 01 70 66 49 21</li>
                    <li><strong>Validation de bons :</strong> 01 52 10 81 12</li>
                    <li><strong>Informatique :</strong> 07 57 35 95 19</li>
                    <li><strong>Factures :</strong> 01 41 25 31 32</li>
                    <li><strong>Chèques :</strong> 01 41 25 31 32</li>
                </ul>
            </div>
        </div>
    </div>
    @if(session()->has('mdp_expire'))
    <style>
        #mdpExpireModal {
            z-index: 3000;
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.38);
            backdrop-filter: blur(3px);
            animation: fadeInModal 0.3s;
        }
        @keyframes fadeInModal {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        #mdpExpireModal .vue-modal {
            max-width: 410px;
            width: 96vw;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 12px 48px rgba(44,62,80,0.22), 0 1.5px 8px rgba(192,57,43,0.10);
            overflow: hidden;
            border: 1.5px solid #fbeee0;
            animation: growInModal 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        @keyframes growInModal {
            0% { transform: scale(0.92) translateY(30px); opacity: 0; }
            100% { transform: scale(1) translateY(0); opacity: 1; }
        }
        #mdpExpireModal .vue-modal-header {
            background: #fff6f4;
            color: #c0392b;
            font-weight: 700;
            font-size: 1.13rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 1.5rem 1.1rem 1.3rem;
            border-bottom: 1px solid #fbeee0;
        }
        #mdpExpireModal .vue-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #fbeee0;
            background: #fff;
            color: #c0392b;
            font-size: 1.15rem;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, border 0.2s;
        }
        #mdpExpireModal .vue-modal-close:hover {
            background: #ffeae6;
            color: #a93226;
            border: 1.5px solid #f5c6cb;
        }
        #mdpExpireModal .vue-modal-body {
            background: #fff;
            padding: 1.5rem 1.7rem 1.7rem 1.7rem;
            text-align: center;
        }
        #mdpExpireModal .vue-modal-body .expire-main-msg {
            font-size: 1.09rem;
            color: #c0392b;
            font-weight: 700;
            margin-bottom: 0.7rem;
        }
        #mdpExpireModal .vue-modal-body .expire-sub-msg {
            font-size: 1.01rem;
            color: #2d2d44;
        }
    </style>
    <div class="vue-modal-backdrop" id="mdpExpireModal">
        <div class="vue-modal" role="dialog" aria-modal="true" aria-labelledby="mdpExpireLabel">
            <div class="vue-modal-header">
                <span id="mdpExpireLabel">Mot de passe expiré</span>
                <button type="button" class="vue-modal-close" id="closeMdpExpireModal" aria-label="Fermer">✕</button>
            </div>
            <div class="vue-modal-body">
                <div class="expire-main-msg">{!! session('mdp_expire') !!}</div>
                <div class="expire-sub-msg">Merci de saisir <b>0000</b> comme mot de passe, puis changez-le après connexion.</div>
            </div>
        </div>
    </div>
    <script>
        document.body.style.overflow = 'hidden';
        const mdpExpireModal = document.getElementById('mdpExpireModal');
        const closeMdpExpireModal = document.getElementById('closeMdpExpireModal');
        closeMdpExpireModal.addEventListener('click', function() {
            mdpExpireModal.style.display = 'none';
            document.body.style.overflow = '';
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && mdpExpireModal.style.display !== 'none') {
                mdpExpireModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        });
        mdpExpireModal.addEventListener('click', function(event) {
            if (event.target === mdpExpireModal) {
                mdpExpireModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        });
    </script>
    @endif

    <x-js />
    <script src="thm/assets/js/pages-auth.js"></script>

    @if(session()->has('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.createElement('div');
            toast.innerHTML = `<div style="
                position: fixed;
                top: 30px;
                left: 30px;
                z-index: 9999;
                min-width: 250px;
                background: #e3f7fc;
                color: #073460;
                border-left: 6px solid #17a2b8;
                border-radius: 6px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                padding: 16px 24px 16px 16px;
                font-size: 1rem;
                display: flex;
                align-items: center;
                gap: 10px;
                ">
                <span style=\"font-size:1.3em;\"><i class=\"ti ti-info-circle\"></i></span>
                <span>{!! addslashes(session()->get('success')) !!}</span>
            </div>`;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 5000);
        });
    </script>
    @endif

    @if(session()->has('erreur'))
    <style>
        .modal-erreur-backdrop {
            position: fixed;
            inset: 0;
            z-index: 3000;
            display: grid;
            place-items: center;
            padding: 20px;
            background: rgba(9, 30, 66, 0.46);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .modal-erreur {
            width: min(420px, calc(100vw - 40px));
            overflow: hidden;
            border: 1px solid rgba(220, 38, 38, 0.12);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.28);
            animation: growInModal 0.28s cubic-bezier(0.2, 0.75, 0.25, 1);
        }
        .modal-erreur-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 22px 12px 28px;
            color: #17243b;
        }
        .modal-erreur-close {
            flex: 0 0 auto;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: #f1f5f9;
            color: #64748b;
            font-size: 1rem;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.2s;
        }
        .modal-erreur-close:hover {
            background: #fee2e2;
            color: #dc2626;
            transform: rotate(6deg);
        }
        .modal-erreur-title-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .modal-erreur-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: #fee2e2;
            color: #dc2626;
            font-size: 1.25rem;
        }
        .modal-erreur-title {
            margin: 0;
            color: #1e293b;
            font-size: 1.12rem;
            font-weight: 750;
            line-height: 46px;
        }
        .modal-erreur-body {
            padding: 8px 28px 28px 88px;
        }
        .modal-erreur-message {
            margin: 0;
            color: #475569;
            font-size: 0.97rem;
            font-weight: 600;
            line-height: 1.65;
        }
        .modal-erreur-action {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }
        .modal-erreur-confirm {
            min-width: 118px;
            height: 44px;
            border: 0;
            border-radius: 10px;
            background: #dc2626;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(220, 38, 38, 0.20);
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .modal-erreur-confirm:hover {
            background: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(220, 38, 38, 0.26);
        }
        .modal-erreur-confirm:focus-visible,
        .modal-erreur-close:focus-visible {
            outline: 3px solid rgba(220, 38, 38, 0.22);
            outline-offset: 2px;
        }
        @keyframes growInModal {
            0% { transform: translateY(18px) scale(0.96); opacity: 0; }
            100% { transform: translateY(0) scale(1); opacity: 1; }
        }
        @media (max-width: 480px) {
            .modal-erreur-header { padding: 18px 18px 8px 20px; }
            .modal-erreur-body { padding: 8px 20px 22px 20px; }
        }
    </style>
    <div class="modal-erreur-backdrop" id="modalErreur">
        <div class="modal-erreur" role="alertdialog" aria-modal="true" aria-labelledby="modalErreurLabel" aria-describedby="modalErreurMessage">
            <div class="modal-erreur-header">
                <div class="modal-erreur-title-wrap">
                    <div class="modal-erreur-icon" aria-hidden="true">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <h2 class="modal-erreur-title" id="modalErreurLabel">Erreur de connexion</h2>
                </div>
                <button type="button" class="modal-erreur-close" id="closeModalErreur" aria-label="Fermer">✕</button>
            </div>
            <div class="modal-erreur-body">
                <p class="modal-erreur-message" id="modalErreurMessage">{!! session('erreur') !!}</p>
                <div class="modal-erreur-action">
                    <button type="button" class="modal-erreur-confirm" id="confirmModalErreur">J’ai compris</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.body.style.overflow = 'hidden';
        const modalErreur = document.getElementById('modalErreur');
        const closeModalErreur = document.getElementById('closeModalErreur');
        const confirmModalErreur = document.getElementById('confirmModalErreur');
        const fermerModalErreur = function() {
            modalErreur.style.display = 'none';
            document.body.style.overflow = '';
            document.getElementById('login')?.focus();
        };
        closeModalErreur.addEventListener('click', fermerModalErreur);
        confirmModalErreur.addEventListener('click', fermerModalErreur);
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && modalErreur.style.display !== 'none') {
                fermerModalErreur();
            }
        });
        modalErreur.addEventListener('click', function(event) {
            if (event.target === modalErreur) {
                fermerModalErreur();
            }
        });
    </script>
    @endif

    <script>
        document.title = "Princ'Evan - Connexion";
        const prefetchCsrf = () => {
            const tokenInput = document.querySelector('input[name="_token"]');
            if (!tokenInput) {
                return;
            }
            fetch("{{ url('/refresh-csrf') }}", {
                method: 'GET',
                credentials: 'same-origin'
            })
                .then((response) => (response.ok ? response.json() : null))
                .then((data) => {
                    if (data && data.csrf) {
                        tokenInput.value = data.csrf;
                    }
                })
                .catch(() => {
                    // Keep existing token if refresh fails.
                });
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', prefetchCsrf, { once: true });
        } else {
            prefetchCsrf();
        }
        document.querySelector('.toggle-password').addEventListener('click', function () {
            const passwordField = document.getElementById('mdp');
            const isPasswordHidden = passwordField.getAttribute('type') === 'password';
            const icon = this.querySelector('i');
            passwordField.setAttribute('type', isPasswordHidden ? 'text' : 'password');
            icon.classList.toggle('fa-eye', isPasswordHidden);
            icon.classList.toggle('fa-eye-slash', !isPasswordHidden);
            this.setAttribute('aria-label', isPasswordHidden ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            this.setAttribute('aria-pressed', isPasswordHidden ? 'true' : 'false');
        });
        // Laisser Laravel gérer les redirections et les messages flash.
        const loginForm = document.getElementById('formulaire_de_connexion');
        loginForm.addEventListener('submit', function() {
            const btn = document.getElementById('btnConnexion');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');
            const loadingText = btn.querySelector('.loading-text');
            btn.disabled = true;
            btnText.style.display = 'none';
            spinner.style.display = 'inline-block';
            loadingText.style.display = 'inline';
        });
        // Modal Contact (style Vue)
        const contactBackdrop = document.getElementById('contactBackdrop');
        const openContactModal = document.getElementById('openContactModal');
        const closeContactModal = document.getElementById('closeContactModal');
        const openModal = () => {
            contactBackdrop.hidden = false;
            document.body.style.overflow = 'hidden';
        };
        const closeModal = () => {
            contactBackdrop.hidden = true;
            document.body.style.overflow = '';
        };
        openContactModal.addEventListener('click', openModal);
        closeContactModal.addEventListener('click', closeModal);
        contactBackdrop.addEventListener('click', (event) => {
            if (event.target === contactBackdrop) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !contactBackdrop.hidden) {
                closeModal();
            }
        });
    </script>
</body>
</html>
