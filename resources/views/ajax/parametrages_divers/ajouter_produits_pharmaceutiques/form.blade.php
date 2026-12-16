
<style>
    .modern-card-pharma {
        background: #f8fafc;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(60, 72, 88, 0.10);
        border: none;
        padding: 1.5rem 1.2rem 1.2rem 1.2rem;
        margin-bottom: 1.2rem;
        margin-top: 0.5rem;
        transition: box-shadow 0.3s;
        position: relative;
    }
    .modern-card-pharma label {
        font-size: 1.01rem;
        color: #2d2d44;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .modern-card-pharma .form-control {
        border-radius: 8px;
        border: 1px solid #d0d8ee;
        font-size: 1.01rem;
        box-shadow: 0 1px 3px rgba(60, 72, 88, 0.06);
        background: #fff;
        color: #22223b;
        transition: border 0.2s, box-shadow 0.2s;
    }
    .modern-card-pharma .form-control:focus {
        border: 1.5px solid #58b8e5;
        box-shadow: 0 2px 8px rgba(88, 184, 229, 0.13);
        background: #fff;
        color: #22223b;
    }
    .modern-card-pharma .modern-btn-verif {
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.05rem;
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        background: #2f1c9c;
        color: #fff;
        border: none;
        padding: 0.6rem 2rem;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
        width: 100%;
    }
    .modern-card-pharma .modern-btn-verif:hover {
        background: #2f1c9c;
        color: #fff;
        box-shadow: 0 4px 16px rgba(60, 72, 88, 0.13);
    }
    .modern-card-pharma .modern-btn-add {
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.05rem;
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        background: #56ab2f;
        color: #fff;
        border: none;
        padding: 0.6rem 2rem;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
        width: 100%;
    }
    .modern-card-pharma .modern-btn-add:hover {
        background: #56ab2f;
        color: #fff;
        box-shadow: 0 4px 16px rgba(60, 72, 88, 0.13);
    }

    /* ===== ANIMATIONS DE VALIDATION ===== */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes checkmark {
        0% {
            stroke-dashoffset: 66;
        }
        100% {
            stroke-dashoffset: 0;
        }
    }

    @keyframes pulse-ring {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }

    .loader-circular {
        display: inline-block;
        width: 45px;
        height: 45px;
        border: 4px solid #e0e0e0;
        border-top: 4px solid #58b8e5;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .checkmark-circle {
        display: inline-block;
        position: relative;
        width: 50px;
        height: 50px;
    }

    .checkmark-circle svg {
        width: 100%;
        height: 100%;
    }

    .checkmark {
        stroke: #56ab2f;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-dasharray: 66;
        animation: checkmark 0.6s ease-in-out forwards;
    }

    .checkmark-circle-bg {
        fill: #f0fff4;
    }

    .feedback-box {
        margin-top: 1.5rem;
        padding: 1.5rem;
        border-radius: 12px;
        animation: slideDown 0.4s ease-out;
        border-left: 5px solid;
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

    .feedback-box.success {
        background: linear-gradient(135deg, #f0fff4 0%, #e6ffed 100%);
        border-left-color: #56ab2f;
    }

    .feedback-box.info {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f7ff 100%);
        border-left-color: #58b8e5;
    }

    .feedback-box.warning {
        background: linear-gradient(135deg, #fffef3 0%, #fff9e6 100%);
        border-left-color: #f59e0b;
    }

    .feedback-header {
        display: flex;
        align-items: center;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.8rem;
        color: #2d2d44;
    }

    .feedback-icon {
        margin-right: 0.8rem;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .feedback-box.success .feedback-icon {
        background: #56ab2f;
        color: white;
    }

    .feedback-box.info .feedback-icon {
        background: #58b8e5;
        color: white;
    }

    .feedback-box.warning .feedback-icon {
        background: #f59e0b;
        color: white;
    }

    .feedback-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 1rem;
    }

    .feedback-detail-item {
        padding: 0.8rem;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 8px;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .feedback-detail-label {
        color: #666;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.3rem;
    }

    .feedback-detail-value {
        color: #2d2d44;
        font-weight: 700;
        font-size: 1rem;
    }

    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @media (max-width: 900px) {
        .modern-card-pharma {
            padding: 1.1rem 0.5rem 1.1rem 0.5rem;
        }
        .modern-card-pharma .modern-btn-verif,
        .modern-card-pharma .modern-btn-add {
            padding: 0.7rem 0;
        }
        .feedback-details {
            grid-template-columns: 1fr;
        }
    }

    .pharma-entry-page {
        max-width: 1120px;
        margin: 0 auto;
        padding: 12px 8px 28px;
        color: #25313d;
        container-type: inline-size;
    }

    .param-detail-pane:has(.pharma-entry-page) {
        height: auto !important;
        min-height: 390px;
        overflow: visible !important;
    }

    .pharma-page-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .pharma-page-heading__icon {
        display: grid;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        place-items: center;
        border: 1px solid #cce8df;
        border-radius: 16px;
        background: #eaf7f2;
        color: #16835d;
        font-size: 25px;
    }

    .pharma-page-heading h2 {
        margin: 0;
        color: #26364a;
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .pharma-page-heading p {
        margin: 5px 0 0;
        color: #7b8794;
        font-size: 0.9rem;
    }

    .pharma-page-heading__tag {
        margin-left: auto;
        padding: 8px 12px;
        border: 1px solid #e3eaf1;
        border-radius: 999px;
        background: #fff;
        color: #627185;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .modern-card-pharma {
        margin: 0;
        padding: 25px;
        border: 1px solid #e5eaf0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(35, 47, 58, 0.07);
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .modern-card-pharma:focus-within {
        border-color: #cbd9e8;
        box-shadow: 0 12px 30px rgba(35, 47, 58, 0.09);
    }

    .pharma-form-intro {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: -2px 0 22px;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f4;
    }

    .pharma-form-intro__icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 12px;
        background: #edf4ff;
        color: #176bc0;
        font-size: 19px;
    }

    .pharma-form-intro strong {
        display: block;
        color: #34465b;
        font-size: 0.9rem;
        font-weight: 800;
    }

    .pharma-form-intro span {
        display: block;
        margin-top: 3px;
        color: #8794a3;
        font-size: 0.78rem;
    }

    .pharma-entry-form .row {
        align-items: end;
        --bs-gutter-x: 14px;
        --bs-gutter-y: 12px;
    }

    .pharma-entry-form .form-label {
        display: block;
        margin-bottom: 8px;
        color: #34465b;
        font-size: 0.82rem;
        font-weight: 750;
        letter-spacing: 0.015em;
    }

    .pharma-entry-form .form-control {
        min-height: 48px;
        padding: 10px 14px;
        border: 1px solid #dce3eb;
        border-radius: 10px;
        background: #fbfcfe;
        color: #26364a;
        font-size: 0.91rem;
        box-shadow: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pharma-entry-form #medicament {
        text-transform: uppercase;
    }

    .pharma-entry-form .form-control:focus {
        border-color: #38a886;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(32, 164, 121, 0.12);
    }

    .pharma-entry-form .form-control::placeholder {
        color: #9aa5b1;
    }

    .pharma-entry-form .input-group-text {
        min-height: 48px;
        padding: 0 13px;
        border: 1px solid #dce3eb;
        border-right: 0;
        border-radius: 10px 0 0 10px;
        background: #fbfcfe;
        color: #7f8ea0;
    }

    .pharma-entry-form .input-group .form-control {
        border-radius: 0 10px 10px 0;
    }

    .pharma-entry-form .input-group:focus-within .input-group-text {
        border-color: #38a886;
        background: #fff;
        color: #16835d;
    }

    .pharma-entry-form .form-text {
        display: block;
        margin-top: 7px;
        color: #8794a3;
        font-size: 0.74rem;
    }

    .pharma-entry-form .modern-btn-verif,
    .pharma-entry-form .modern-btn-add {
        display: inline-flex;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #fff;
        font-size: 0.88rem;
        font-weight: 750;
        letter-spacing: 0;
        box-shadow: none;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pharma-entry-form .modern-btn-verif {
        background: #176bc0;
    }

    .pharma-entry-form .modern-btn-verif:hover {
        background: #125aa4;
        box-shadow: 0 7px 16px rgba(23, 107, 192, 0.2);
        transform: translateY(-1px);
    }

    .pharma-entry-form .modern-btn-add {
        background: #16835d;
    }

    .pharma-entry-form .modern-btn-add:hover {
        background: #116c4d;
        box-shadow: 0 7px 16px rgba(22, 131, 93, 0.2);
        transform: translateY(-1px);
    }

    .pharma-entry-form .modern-btn-verif:focus-visible,
    .pharma-entry-form .modern-btn-add:focus-visible {
        outline: 3px solid rgba(32, 164, 121, 0.2);
        outline-offset: 2px;
    }

    .pharma-entry-form #boutons,
    .pharma-entry-form #boutons_2 {
        margin-bottom: 0 !important;
    }

    .pharma-status-card {
        margin: 18px 0;
        padding: 26px;
        border: 1px solid #d9e8f4;
        border-radius: 15px;
        background: #f7fbff;
        box-shadow: 0 8px 22px rgba(35, 47, 58, 0.06);
        text-align: center;
    }

    .pharma-status-card--loading {
        border-color: #c9dff1;
        background: #f5faff;
    }

    .pharma-status-card--success {
        border-color: #c8e8d7;
        background: #f5fbf7;
    }

    .pharma-status-card h5 {
        margin: 8px 0;
        color: #26364a;
        font-weight: 800;
    }

    .pharma-status-card p {
        margin: 0;
        color: #71809a;
        font-size: 0.88rem;
    }

    .pharma-status-progress {
        max-width: 460px;
        margin: 18px auto 0;
    }

    .pharma-status-progress .progress {
        height: 6px;
        overflow: hidden;
        border-radius: 999px;
        background: #e6edf4;
    }

    .pharma-status-progress .progress-bar {
        border-radius: inherit;
        background: linear-gradient(90deg, #176bc0, #38a886);
        transition: width 0.3s ease;
    }

    .pharma-status-progress__value {
        display: block;
        margin-top: 7px;
        color: #71809a;
        font-size: 0.75rem;
    }

    .pharma-status-card .checkmark-circle {
        width: 58px;
        height: 58px;
    }

    .feedback-box {
        border: 1px solid #f1dfb3;
        border-left: 4px solid #e6a323;
        border-radius: 12px;
        background: #fffaf0;
        box-shadow: 0 6px 16px rgba(35, 47, 58, 0.05);
    }

    .feedback-header {
        color: #34465b;
    }

    .feedback-details {
        gap: 12px;
    }

    .feedback-detail-item {
        border: 1px solid rgba(220, 228, 236, 0.8);
        border-radius: 10px;
        background: #fff;
    }

    #div_retour:empty {
        display: none;
    }

    #modalVerificationMedicament .modal-content {
        overflow: hidden;
        border: 1px solid #e3eaf2;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 28px 80px rgba(20, 39, 67, 0.24);
    }

    #modalVerificationMedicament .modal-header {
        position: relative;
        padding: 22px 26px;
        border-bottom: 1px solid #e7edf4;
        background: linear-gradient(125deg, #fff 0%, #f3f9ff 66%, #f1fbf7 100%);
        color: #172b4d;
    }

    .pharma-verification-modal__heading {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .pharma-verification-modal__icon {
        display: inline-flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 17px;
        background: linear-gradient(145deg, #1874c8, #16835d);
        box-shadow: 0 8px 18px rgba(23, 107, 192, 0.2);
        color: #fff;
        font-size: 25px;
    }

    .pharma-verification-modal__eyebrow {
        margin-bottom: 4px;
        color: #16835d;
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    #modalVerificationMedicament .modal-title {
        margin: 0;
        color: #172b4d;
        font-size: 1.2rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .pharma-verification-modal__subtitle {
        margin: 4px 0 0;
        color: #69798f;
        font-size: 0.86rem;
    }

    #modalVerificationMedicament .btn-close {
        margin: 0 0 0 auto;
        padding: 12px;
        border-radius: 12px;
        background-color: #edf2f7;
        opacity: 0.72;
        transition: background-color 0.18s ease, opacity 0.18s ease, transform 0.18s ease;
    }

    #modalVerificationMedicament .btn-close:hover {
        background-color: #e2ebf4;
        opacity: 1;
        transform: rotate(90deg);
    }

    #modalVerificationMedicament .modal-body {
        max-height: min(72vh, 780px);
        overflow-y: auto;
        padding: 24px;
        background: #f4f7fb;
    }

    #modalVerificationMedicament .modern-card-verif-pharma table {
        min-width: 940px;
    }

    #modalVerificationMedicament .modal-footer {
        padding: 14px 24px;
        border-top: 1px solid #e8edf3;
        background: #fff;
    }

    #modalVerificationMedicament .modal-footer .btn {
        min-width: 112px;
        border-radius: 10px;
        font-weight: 650;
    }

    #modalVerificationMedicament .pharma-no-results {
        display: flex;
        min-height: 220px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 32px 20px;
        border: 1px dashed #cbd8e6;
        border-radius: 18px;
        background: #fff;
        text-align: center;
    }

    .pharma-no-results__icon {
        display: inline-flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        border-radius: 18px;
        background: #eaf3ff;
        color: #176bc0;
        font-size: 27px;
    }

    .pharma-no-results strong {
        color: #203653;
        font-size: 1.05rem;
    }

    .pharma-no-results p {
        max-width: 380px;
        margin: 6px 0 0;
        color: #71809a;
        font-size: 0.9rem;
    }

    @media (max-width: 575.98px) {
        #modalVerificationMedicament .modal-header {
            padding: 17px 15px;
        }

        #modalVerificationMedicament .modal-body {
            padding: 13px;
        }

        #modalVerificationMedicament .modal-footer {
            padding: 12px 15px;
        }

        .pharma-verification-modal__heading {
            gap: 11px;
        }

        .pharma-verification-modal__icon {
            width: 44px;
            height: 44px;
            flex-basis: 44px;
            border-radius: 14px;
            font-size: 21px;
        }

        #modalVerificationMedicament .modal-title {
            font-size: 1.02rem;
        }

        .pharma-verification-modal__subtitle {
            font-size: 0.76rem;
        }
    }

    .pharma-verification-loader {
        width: min(100%, 430px);
        margin: 0 auto;
        padding: 8px 4px 2px;
        text-align: center;
    }

    .pharma-verification-alert {
        width: min(460px, calc(100% - 32px)) !important;
        padding: 30px 28px 24px !important;
        border: 1px solid #e2eaf2 !important;
        border-radius: 24px !important;
        background:
            radial-gradient(circle at 50% 0, rgba(23, 107, 192, 0.08), transparent 46%),
            #fff !important;
        box-shadow: 0 24px 70px rgba(20, 39, 67, 0.24) !important;
    }

    .pharma-verification-alert .swal2-title {
        margin: 0;
        color: #172b4d;
        font-size: 1.3rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .pharma-verification-alert .swal2-html-container {
        margin: 12px 0 0;
        color: #66758a;
        font-size: 0.94rem;
        line-height: 1.55;
    }

    .pharma-verification-loader__icon {
        position: relative;
        display: inline-flex;
        width: 72px;
        height: 72px;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        border: 1px solid rgba(23, 107, 192, 0.1);
        border-radius: 22px;
        background: linear-gradient(145deg, #edf6ff, #e8f7f1);
        color: #176bc0;
        font-size: 30px;
        animation: pharma-verification-float 2s ease-in-out infinite;
    }

    .pharma-verification-loader__icon::after {
        position: absolute;
        inset: -7px;
        border: 1px solid rgba(23, 107, 192, 0.16);
        border-radius: 28px;
        content: "";
        animation: pharma-verification-pulse 1.8s ease-out infinite;
    }

    .pharma-verification-alert .swal2-loader {
        width: 28px;
        height: 28px;
        margin: 20px auto 0;
        border-width: 3px;
        border-color: #dceaf6;
        border-top-color: #176bc0;
        border-right-color: #16835d;
    }

    @keyframes pharma-verification-float {
        50% { transform: translateY(-3px); }
    }

    @keyframes pharma-verification-pulse {
        0% { transform: scale(0.94); opacity: 0.75; }
        100% { transform: scale(1.12); opacity: 0; }
    }

    .pharma-verification-loader p {
        margin: 0;
        color: #66758a;
        font-size: 0.92rem;
        font-weight: 500;
    }

    @media (prefers-reduced-motion: reduce) {
        .pharma-entry-page *,
        .pharma-entry-page *::before,
        .pharma-entry-page *::after,
        #div_retour *,
        #div_retour *::before,
        #div_retour *::after,
        #modalVerificationMedicament *,
        #modalVerificationMedicament *::before,
        #modalVerificationMedicament *::after,
        .pharma-verification-alert *,
        .pharma-verification-alert *::before,
        .pharma-verification-alert *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }

    @media (max-width: 767.98px) {
        .pharma-entry-page {
            padding: 8px 0 20px;
        }

        .pharma-page-heading {
            align-items: flex-start;
        }

        .pharma-page-heading__icon {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            font-size: 22px;
        }

        .pharma-page-heading h2 {
            font-size: 1.15rem;
        }

        .pharma-page-heading__tag {
            display: none;
        }

        .modern-card-pharma {
            padding: 18px 16px;
        }

        .pharma-entry-form .modern-btn-verif,
        .pharma-entry-form .modern-btn-add {
            width: 100%;
        }
    }

    @container (min-width: 421px) {
        .pharma-entry-form .row {
            align-items: flex-start;
        }

        .pharma-entry-form .row > #boutons,
        .pharma-entry-form .row > #boutons_2 {
            padding-top: 28px;
        }
    }

    @container (min-width: 421px) and (max-width: 680px) {
        .pharma-page-heading {
            align-items: flex-start;
        }

        .pharma-page-heading__tag {
            display: none;
        }

        .pharma-entry-form .row > .mb-3.col-md-6 {
            flex: 0 0 68%;
            width: 68%;
            max-width: 68%;
        }

        .pharma-entry-form .row > #boutons {
            flex: 0 0 32%;
            width: 32%;
            max-width: 32%;
        }

        .pharma-entry-form .row > #boutons_2 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
        }

        .pharma-entry-form .row.pharma-entry-form__row--verified > .mb-3.col-md-6 {
            flex: 0 0 50%;
            width: 50%;
            max-width: 50%;
        }

        .pharma-entry-form .row.pharma-entry-form__row--verified > #boutons,
        .pharma-entry-form .row.pharma-entry-form__row--verified > #boutons_2 {
            flex: 0 0 25%;
            width: 25%;
            max-width: 25%;
        }

        .pharma-entry-form .modern-btn-verif,
        .pharma-entry-form .modern-btn-add {
            width: 100%;
            white-space: normal;
        }
    }

    @container (max-width: 420px) {
        .pharma-page-heading {
            align-items: flex-start;
        }

        .pharma-page-heading__tag {
            display: none;
        }

        .pharma-entry-form .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
        }

        .pharma-entry-form .row {
            align-items: stretch;
        }

        .pharma-entry-form .modern-btn-verif,
        .pharma-entry-form .modern-btn-add {
            width: 100%;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    {{-- <div class="row">
        <div class="col-md-6 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Paramétrages divers</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}
        </div>
    </div> --}}
    <div class="col-12">
        @if((session()->get('userdata')['user_profil'] == '1')||((session()->get('userdata')['user_profil'] == '7')) ||((session()->get('userdata')['user_profil'] == '3')) || ((session()->get('userdata')['user_profil'] == '10')))
        <div class="pharma-entry-page">
            <header class="pharma-page-heading">
                <span class="pharma-page-heading__icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
                <div>
                    <h2>Ajouter un médicament</h2>
                    <p>Vérifiez d’abord son existence avant de l’ajouter au catalogue.</p>
                </div>
                <span class="pharma-page-heading__tag">Catalogue pharmaceutique</span>
            </header>

            <div class="modern-card-pharma">
                <form class="pharma-entry-form" onsubmit="event.preventDefault(); verification_existance_produit_pharmaceutique();">
                    <div class="pharma-form-intro">
                        <span class="pharma-form-intro__icon"><i class="ti ti-search" aria-hidden="true"></i></span>
                        <div>
                            <strong>Vérifier dans le catalogue</strong>
                            <span>Cette étape évite les doublons avant l’ajout.</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="medicament" class="form-label">Nom du médicament <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-pill" aria-hidden="true"></i></span>
                                <input class="form-control" type="text" id="medicament" placeholder="Ex. : nom commercial ou générique" autocomplete="off" autocapitalize="characters" spellcheck="false">
                            </div>
                            <small class="form-text">Saisissez le nom complet ou une partie du nom.</small>
                        </div>
                        <div class="mb-6 col-md-3" id="boutons">
                            <button type="submit" class="modern-btn-verif w-100">
                                <i class="ti ti-search" aria-hidden="true"></i> Vérifier
                            </button>
                        </div>
                        <div class="mb-3 col-md-3" id="boutons_2">
                            <button type="button" onclick="enregistrer_produit_pharmaceutique();" class="modern-btn-add w-100">
                                <i class="ti ti-device-floppy" aria-hidden="true"></i> Enregistrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

{{-- <div class="col-12">
    <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div class="card-body">
            <div class="row">
                <div class="mb-3 row">
                    <div class="col-12 text-center">
                        <button type="button" class="btn btn-primary waves-effect waves-light" onclick="ouvrir_modal_medicaments()" style="width: 200px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <i class='menu-icon tf-icons ti ti-list'></i> Voir les médicaments
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!-- Modal pour la liste des médicaments -->
{{-- <div class="modal fade" id="modalMedicaments" tabindex="-1" aria-labelledby="modalMedicamentsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #58b8e5 0%, #2f1c9c 100%); color: white;">
                <h5 class="modal-title" id="modalMedicamentsLabel">
                    <i class='menu-icon tf-icons ti ti-list'></i> Liste des médicaments
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div style="position: relative;">
                    <div id="preloader_overlay_modal" style="display:none; position:absolute; inset:0; background:rgba(255,255,255,0.7); z-index:5;">
                        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);">
                            <div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div>
                        </div>
                    </div>
                    <div style="overflow:auto; max-height:500px;">
                        <table id="tblMedicaments" class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Nom</th>
                                    <th>Remboursement</th>
                                    <th class="@if(!((session()->get('userdata')['user_profil'] == '1')||((session()->get('userdata')['user_profil'] == '7')))) d-none @endif">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyMedicaments">
                            @foreach(($medicaments ?? []) as $medicament)
                                <tr>
                                    <td>{{$medicament->pr_code}}</td>
                                    <td>{{$medicament->pr_nom}}</td>
                                    <td>
                                        @if(($medicament->rembourse_en_comp ?? 0) == 1)
                                            <span class="badge bg-label-danger" style="font-size: 10pt; border-radius: 35px;">Non remboursé</span>
                                        @else
                                            <span class="badge bg-label-success" style="font-size: 10pt; border-radius: 35px;">Remboursé</span>
                                        @endif
                                    </td>
                                    <td class="@if(!((session()->get('userdata')['user_profil'] == '1')||((session()->get('userdata')['user_profil'] == '7')))) d-none @endif">
                                        @php $next = ($medicament->rembourse_en_comp ?? 0) == 1 ? 0 : 1; @endphp
                                        <button type="button" class="btn btn-sm @if($next==1) btn-warning @else btn-success @endif" onclick="toggle_remboursement('{{$medicament->pr_code}}', {{$next}})" style="font-size: 10pt; border-radius: 15px;">
                                            @if($next==1) Bloquer @else Débloquer @endif
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div> --}}
<div class="modal fade" id="modalVerificationMedicament" tabindex="-1" aria-labelledby="modalVerificationMedicamentLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="pharma-verification-modal__heading">
                    <span class="pharma-verification-modal__icon"><i class="ti ti-clipboard-check" aria-hidden="true"></i></span>
                    <div>
                        <div class="pharma-verification-modal__eyebrow">Catalogue pharmaceutique</div>
                        <h5 class="modal-title" id="modalVerificationMedicamentLabel">Résultats de la vérification</h5>
                        <p class="pharma-verification-modal__subtitle">Comparez les correspondances avant de poursuivre.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="modalVerificationMedicamentBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12" aria-live="polite"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#boutons_2').hide();
    $('#modalVerificationMedicament').on('hidden.bs.modal', function() {
        $('#modalPathologies').remove();
        if ($('.modal.show').length === 0) {
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
            $('.modal-backdrop').remove();
        }
    });

    $('#medicament').on('input', function() {
        const input = this;
        const start = input.value.slice(0, input.selectionStart).toLocaleUpperCase('fr-FR').length;
        const end = input.value.slice(0, input.selectionEnd).toLocaleUpperCase('fr-FR').length;
        const uppercaseValue = input.value.toLocaleUpperCase('fr-FR');

        if (input.value !== uppercaseValue) {
            input.value = uppercaseValue;
            input.setSelectionRange(start, end);
        }
    });

    // Fonction de vérification d'existence de produit pharmaceutique
    function verification_existance_produit_pharmaceutique() {
        var medicament = $("#medicament").val();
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

        if (medicament.replace(/\s+/g, '') == '') {
            $("#medicament").focus();
            $('html, body').animate({ scrollTop: $('#medicament').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du médicament svp.</font>'
            })
            return;
        }
        $('.pharma-entry-form .row').removeClass('pharma-entry-form__row--verified');
        $("#boutons_2").hide(100);
        var path = $("#action_verification_existance_produit_pharmaceutique").val() || 'verification_existance_produit_pharmaceutique';
        var url = path;

        $('#div_retour').empty();
        $('#modalPathologies').remove();
        Swal.fire({
            title: 'Vérification en cours',
            customClass: {
                popup: 'pharma-verification-alert'
            },
            html: `
                <div class="pharma-verification-loader" role="status" aria-live="polite">
                    <span class="pharma-verification-loader__icon"><i class="ti ti-search" aria-hidden="true"></i></span>
                    <p>Recherche dans le catalogue pharmaceutique…</p>
                </div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: url,
            data: { 'medicament': medicament, _token: '{{ csrf_token() }}' },
            type: 'post',
            success: function(response) {
                Swal.close();
                const $resultBody = $('#modalVerificationMedicamentBody');
                const resultNodes = $.parseHTML(response, document, true);
                $resultBody.empty().append(resultNodes);
                $resultBody.find('script').remove();
                $resultBody.find('#modalPathologies').appendTo('body');
                $('.pharma-entry-form .row').addClass('pharma-entry-form__row--verified');
                $("#boutons_2").show(100);
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalVerificationMedicament')).show();
            },
            statusCode: {
                404: function() {
                    Swal.close();
                    const errorHtml = `
                        <div class="feedback-box warning fade-in" style="border-radius:12px;">
                            <div class="feedback-header">
                                <span class="feedback-icon">⚠</span>
                                Erreur serveur
                            </div>
                            <p style="margin: 0; color: #666;">Erreur 404 - Actualisez la page et réessayez.</p>
                        </div>
                    `;
                    $('#div_retour').html(errorHtml);
                    Swal.fire({ position: 'top-center', icon: 'error', title: 'Erreur serveur', text: 'Veuillez actualiser la page', showConfirmButton: true, timer: 15000 })
                    $("#boutons_2").hide(100);
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.close();
                const errorHtml = `
                    <div class="feedback-box warning fade-in" style="border-radius:12px;">
                        <div class="feedback-header">
                            <span class="feedback-icon">❌</span>
                            Erreur lors de la vérification
                        </div>
                        <p style="margin: 0; color: #666;">Une erreur s'est produite. Veuillez réessayer.</p>
                    </div>
                `;
                $('#div_retour').html(errorHtml);
                Swal.fire({ position: 'top-center', icon: 'error', title: 'Erreur', text: 'Veuillez réessayer', showConfirmButton: true, timer: 15000 })
                $("#boutons_2").hide(100);
                return;
            }
        });
    }

    // Fonction pour ouvrir le modal des médicaments
    function ouvrir_modal_medicaments() {
        $('#modalMedicaments').modal('show');
        charger_liste_medicaments();
    }

    function charger_liste_medicaments(){
        const path = $("#action_liste_medicaments_pharmaprod").val() || 'liste_medicaments_pharmaprod';
        const url = path;
        const $table = $('#tblMedicaments');
        const wasDt = $.fn.DataTable && $.fn.DataTable.isDataTable($table);
        if (wasDt) { $table.DataTable().destroy(); }
        $('#preloader_overlay_modal').show();
        $.post(url, {}, function(res){
            $('#tbodyMedicaments').html(res);

            // Masquer les colonnes d'action si l'utilisateur n'a pas les droits
            const userProfil = '{{session()->get("userdata")["user_profil"]}}';
            if (userProfil !== '1' && userProfil !== '7') {
                // Masquer l'en-tête de la colonne Action
                $('#tblMedicaments thead th:last-child').addClass('d-none');
                // Masquer toutes les cellules de la colonne Action
                $('#tblMedicaments tbody td:last-child').addClass('d-none');
            }

            // Restaurer les styles des badges après le chargement AJAX
            $('#tbodyMedicaments .badge').each(function() {
                $(this).css('border-radius', '35px');
                $(this).css('font-size', '10pt');
            });

            if ($.fn.DataTable) {
                $table.DataTable({
                    ordering: true,
                    pageLength: 10,
                    lengthChange: false,
                    searching: true,
                    language: { search: 'Rechercher:' }
                });
            }
        }).always(function(){
            $('#preloader_overlay_modal').hide();
        });
    }
    function toggle_remboursement(pr_code, etat){
        const path = $("#action_toggle_remboursement_medicament").val() || 'toggle_remboursement_medicament';
        const url = path;
        $('#preloader_overlay_modal').show();
        $.post(url, {pr_code: pr_code, etat: etat}, function(resp){
            try{
                if(resp && resp.success){
                    const msg = etat === 1 ? 'Médicament bloqué avec succès' : 'Médicament débloqué avec succès';
                    Swal.fire({ toast:true, position:'top-center', icon:'success', title: msg, showConfirmButton:false, timer:1500 });
                    charger_liste_medicaments();
                }else{
                    Swal.fire({ toast:true, position:'top-center', icon:'error', title:'Action non effectuée', showConfirmButton:false, timer:2000 });
                }
            }catch(e){
                Swal.fire({ toast:true, position:'top-center', icon:'success', title:'Action effectuée', showConfirmButton:false, timer:1500 });
                charger_liste_medicaments();
            }
        }).fail(function(){
            Swal.fire({ toast:true, position:'top-center', icon:'error', title:'Erreur serveur', showConfirmButton:false, timer:2000 });
            charger_liste_medicaments();
        }).always(function(){ $('#preloader_overlay_modal').hide(); });
    }

    // ===== FONCTION : Créer une boîte de feedback enrichie =====
    function creer_feedback_box(type, titre, message, details = {}) {
        let icon = '';
        let typeClass = '';

        if (type === 'success') {
            icon = '✓';
            typeClass = 'success';
        } else if (type === 'info') {
            icon = 'ℹ';
            typeClass = 'info';
        } else if (type === 'warning') {
            icon = '⚠';
            typeClass = 'warning';
        } else {
            icon = '❌';
            typeClass = 'warning';
        }

        let detailsHtml = '';
        if (Object.keys(details).length > 0) {
            detailsHtml = '<div class="feedback-details">';
            for (const [key, value] of Object.entries(details)) {
                detailsHtml += `
                    <div class="feedback-detail-item">
                        <div class="feedback-detail-label">${key}</div>
                        <div class="feedback-detail-value">${value}</div>
                    </div>
                `;
            }
            detailsHtml += '</div>';
        }

        return `
            <div class="feedback-box ${typeClass} fade-in">
                <div class="feedback-header">
                    <span class="feedback-icon">${icon}</span>
                    ${titre}
                </div>
                <p style="margin: 0.5rem 0 0 0; color: #666;">${message}</p>
                ${detailsHtml}
            </div>
        `;
    }

    // ===== FONCTION : Afficher feedback d'enregistrement =====
    function afficher_feedback_enregistrement(success, medicament, code = '') {
        if (success) {
            const feedbackHtml = creer_feedback_box(
                'success',
                'Enregistrement réussi',
                `Le médicament « ${medicament} » a été enregistré avec succès.`,
                {
                    'Nom du médicament': medicament,
                    'Code attribué': code || 'Auto-généré'
                }
            );
            $('#div_retour').prepend(feedbackHtml);
        }
    }

    $(document).ready(function(){
        // Supprimer l'initialisation automatique du DataTable et du chargement
        // car maintenant c'est géré par le modal
    });
</script>
