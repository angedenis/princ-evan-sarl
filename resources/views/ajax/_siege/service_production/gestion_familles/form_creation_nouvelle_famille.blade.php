<?php use App\Models\All_model; $all_model = new All_model(); $i = 0;?>
<style>
    .famille-creation {
        --creation-red: #d71920;
        --creation-red-dark: #a90f16;
        --creation-ink: #20232a;
        --creation-muted: #707783;
        --creation-line: #e5e7eb;
        --creation-surface: #ffffff;
        --creation-canvas: #f3f4f6;
        color: var(--creation-ink);
    }

    .famille-creation > .row:first-child {
        margin-bottom: 18px;
    }

    .famille-creation > .row:first-child .col-md-12 {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem !important;
    }

    .famille-creation > .row:first-child a {
        color: #69717d;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .famille-creation > .row:first-child a:hover {
        color: var(--creation-red);
    }

    .famille-creation > .row:first-child .badge {
        padding: 8px 12px;
        border: 1px solid #f0c5c7;
        background: #fff2f2 !important;
        color: var(--creation-red-dark) !important;
        box-shadow: none !important;
        font-size: 0.72rem !important;
    }

    .famille-creation .family-creation-intro {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin: 0 0 20px;
        padding: 0 2px;
    }

    .famille-creation .family-creation-intro-kicker {
        color: #a7acb5;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.14em;
    }

    .famille-creation .family-creation-intro h1 {
        margin: 4px 0;
        color: var(--creation-ink);
        font-size: clamp(1.35rem, 2.4vw, 1.9rem);
        font-weight: 800;
        letter-spacing: -0.035em;
    }

    .famille-creation .family-creation-intro p {
        display: block;
        max-width: 620px;
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
        margin: 0;
        color: var(--creation-muted);
        font-size: 0.82rem;
        line-height: 1.5;
        text-decoration: none;
        text-shadow: none;
        white-space: normal;
    }

    .famille-creation .family-creation-intro-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        border: 1px solid #f0c5c7;
        border-radius: 10px;
        background: #fff2f2;
        color: var(--creation-red-dark);
        font-size: 0.72rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .famille-creation .card {
        overflow: hidden;
        border: 1px solid var(--creation-line) !important;
        border-radius: 18px !important;
        background: var(--creation-surface);
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.08) !important;
    }

    .famille-creation .client-card {
        border: 0 !important;
        background: var(--creation-ink);
        box-shadow: 0 18px 38px rgba(25, 28, 34, 0.16) !important;
    }

    .famille-creation .client-card > .card-header {
        display: grid;
        grid-template-areas: "details photo";
        grid-template-columns: minmax(0, 1fr) 230px;
        gap: 20px;
        margin: 0;
        padding: 22px;
        border: 0;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.22), transparent 38%),
            #20232a;
    }

    .famille-creation .client-card > .card-header > .col-md-9 {
        grid-area: details;
        width: auto;
        max-width: none;
        padding: 0;
    }

    .famille-creation .client-card > .card-header > .col-md-3 {
        grid-area: photo;
        width: auto;
        max-width: none;
        padding: 16px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.055);
        text-align: center;
    }

    .famille-creation .client-card > .card-header > .col-md-9 > .row {
        display: grid;
        grid-template-columns: minmax(130px, 0.72fr) minmax(0, 1.28fr);
        gap: 8px 10px;
        margin: 0;
    }

    .famille-creation .client-card > .card-header > .col-md-9 > .row > [class*="col-"] {
        display: flex;
        min-width: 0;
        width: auto;
        max-width: none;
        flex: none;
        align-items: center;
        padding: 9px 11px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.045);
        color: #c2c6ce;
        font-size: 0.72rem;
    }

    .famille-creation .client-card .badge.bg-label-primary,
    .famille-creation .client-card .badge.bg-label-youtube {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent !important;
        color: #ffffff !important;
        font-size: 0.76rem !important;
        font-weight: 750 !important;
        text-align: left;
        overflow-wrap: anywhere;
        box-shadow: none;
    }

    .famille-creation .client-card .badge.bg-label-youtube {
        color: #ff9a9d !important;
    }

    .famille-creation .client-card .photo-placeholder {
        width: 132px !important;
        height: 154px !important;
        max-width: 100%;
        padding: 5px;
        border: 2px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px !important;
        background: #ffffff;
        object-fit: cover;
        box-shadow: 0 12px 22px rgba(0, 0, 0, 0.25) !important;
    }

    .famille-creation .client-card .retour_creation_adherent {
        display: none;
        width: 100%;
        margin-top: 7px;
        padding: 7px 9px;
        border-radius: 8px;
        font-size: 0.74rem !important;
        text-align: left;
    }

    .famille-creation .client-card #div_btn_creer_beneficiaire {
        margin-top: 12px !important;
        padding: 0;
    }

    .famille-creation .creation-results {
        display: grid;
        width: 100%;
        gap: 7px;
        margin-top: 12px;
    }

    .famille-creation .creation-results:empty {
        display: none;
    }

    .famille-creation .creation-results .retour_creation_adherent {
        display: none;
        width: 100%;
        min-height: 34px;
        margin: 0 !important;
        padding: 8px 9px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 8px;
        color: #ffffff;
        font-size: 0.72rem !important;
        line-height: 1.35;
        text-align: left;
        white-space: normal;
        overflow-wrap: anywhere;
        box-shadow: none;
    }

    .famille-creation .creation-results #retour_numfam,
    .famille-creation .creation-results #retour_matricule {
        background: rgba(215, 25, 32, 0.18);
    }

    .famille-creation .creation-results #retour_numfam_confort,
    .famille-creation .creation-results #retour_matricule_confort {
        background: rgba(37, 135, 185, 0.18);
    }

    .famille-creation .client-card #btn_creer_beneficiaire {
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: #ffffff;
        color: var(--creation-ink);
        box-shadow: none !important;
        font-size: 0.75rem !important;
        font-weight: 750;
    }

    .famille-creation .client-card #btn_creer_beneficiaire:hover,
    .famille-creation .client-card #btn_creer_beneficiaire:focus {
        border-color: var(--creation-red);
        background: var(--creation-red);
        color: #ffffff;
    }

    .famille-creation #div_infos_adherent_principal > .card {
        overflow: visible;
        border: 1px solid var(--creation-line) !important;
        border-radius: 18px !important;
    }

    .famille-creation #div_infos_adherent_principal > .card > .card-header {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin: 0;
        padding: 22px;
        border: 0;
        background: var(--creation-canvas);
    }

    .famille-creation .section-title {
        display: flex;
        width: 100%;
        min-height: 48px;
        align-items: center;
        gap: 11px;
        margin: 0 !important;
        padding: 12px 16px;
        border: 0;
        border-left: 4px solid var(--creation-red);
        border-radius: 10px !important;
        background: var(--creation-ink) !important;
        color: #ffffff !important;
        font-size: 0.79rem !important;
        font-weight: 800;
        letter-spacing: 0.07em;
        line-height: 1.4;
        white-space: normal;
        box-shadow: none !important;
    }

    .famille-creation .section-title::before {
        display: grid;
        width: 24px;
        height: 24px;
        flex: 0 0 24px;
        place-items: center;
        border-radius: 7px;
        background: rgba(215, 25, 32, 0.22);
        color: #ff8e93;
        content: "•";
        font-size: 1.15rem;
        line-height: 1;
    }

    .famille-creation .card-header > .mb-3 {
        display: none;
    }

    .famille-creation .info-panel {
        width: 100% !important;
        padding: 16px !important;
        border: 1px solid var(--creation-line) !important;
        border-top: 0 !important;
        border-radius: 13px !important;
        background: #ffffff !important;
        box-shadow: 0 5px 16px rgba(25, 28, 34, 0.045) !important;
        color: var(--creation-ink);
        font-size: 0.86rem;
        font-weight: 500;
    }

    .famille-creation .info-panel--danger {
        border-color: #f0d7d8 !important;
        background: #fffafa !important;
    }

    .famille-creation .info-panel > .row {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 13px 12px;
        margin: 0;
    }

    .famille-creation .info-panel > .row > [class*="col-md-"] {
        width: auto;
        max-width: none;
        flex: none;
        min-width: 0;
        padding: 0;
    }

    .famille-creation .info-panel > .row > .col-md-3 {
        grid-column: span 3;
    }

    .famille-creation .info-panel > .row > .col-md-4 {
        grid-column: span 4;
    }

    .famille-creation .info-panel > .row > .col-md-5 {
        grid-column: span 5;
    }

    .famille-creation .info-panel > .row > .col-md-6 {
        grid-column: span 6;
    }

    .famille-creation .info-panel > .row > .col-md-9 {
        grid-column: span 9;
    }

    .famille-creation .info-panel > .row > .col-md-12 {
        grid-column: span 12;
    }

    .famille-creation .form-label {
        display: block;
        margin-bottom: 6px;
        color: #666d78;
        font-size: 0.72rem !important;
        font-weight: 700;
        line-height: 1.35;
    }

    .famille-creation .form-label strong {
        color: inherit;
        font-weight: 700;
    }

    .famille-creation .form-control,
    .famille-creation .form-select,
    .famille-creation .select2-container--default .select2-selection--single,
    .famille-creation .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        border: 1px solid #dfe1e5;
        border-radius: 9px;
        background-color: #ffffff;
        color: var(--creation-ink);
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .famille-creation .form-control:focus,
    .famille-creation .form-select:focus,
    .famille-creation .select2-container--default.select2-container--focus .select2-selection--single,
    .famille-creation .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: var(--creation-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.11);
    }

    .famille-creation .select2-container {
        width: 100% !important;
    }

    .famille-creation .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
    }

    .famille-creation .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--creation-ink);
        line-height: normal;
    }

    .famille-creation .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #858b95;
    }

    .famille-creation .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
        right: 6px;
    }

    .famille-creation .select2-container--default .select2-selection--multiple {
        padding: 3px 6px;
    }

    .famille-creation .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 0;
    }

    .famille-creation .select2-container--default .select2-selection--multiple .select2-selection__choice {
        margin: 3px 0;
        padding: 3px 7px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: var(--creation-red-dark);
        font-size: 0.7rem;
    }

    .famille-creation .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        margin-right: 5px;
        color: var(--creation-red);
    }

    .famille-creation .select2-container--default .select2-search--inline .select2-search__field {
        min-width: 100px;
        height: 28px;
        margin-top: 4px;
        color: var(--creation-ink);
        font-size: 0.75rem;
    }

    .famille-creation .select2-container--open {
        z-index: 20;
    }

    .famille-creation .select2-dropdown {
        overflow: hidden;
        border: 1px solid #dfe1e5;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(25, 28, 34, 0.15);
    }

    .famille-creation .select2-search--dropdown {
        padding: 8px;
        border-bottom: 1px solid #ececef;
        background: #fafafb;
    }

    .famille-creation .select2-search--dropdown .select2-search__field {
        min-height: 36px;
        padding: 7px 10px;
        border: 1px solid #dfe1e5;
        border-radius: 7px;
        background: #ffffff;
        color: var(--creation-ink);
        font-size: 0.76rem;
        outline: none;
    }

    .famille-creation .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--creation-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .famille-creation .select2-container--default .select2-results__option {
        padding: 8px 11px;
        color: #3a4049;
        font-size: 0.76rem;
    }

    .famille-creation .select2-results__options {
        max-height: 200px;
        overflow-y: auto;
    }

    .famille-creation .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: var(--creation-red) !important;
        color: #ffffff !important;
    }

    .famille-creation .select2-container--default .select2-results__option[aria-selected="true"] {
        background: #fff0f0;
        color: var(--creation-red-dark);
    }

    .famille-creation .badge.bg-label-primary {
        border: 1px solid #f0c5c7;
        background: #fff2f2 !important;
        color: var(--creation-red-dark) !important;
    }

    .famille-creation .badge.bg-label-youtube {
        border: 1px solid #f0c5c7;
        background: #fff2f2 !important;
        color: var(--creation-red-dark) !important;
    }

    .famille-creation .switch-label {
        color: #4e5560;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .famille-creation .switch-primary .switch-toggle-slider {
        background: #c9cdd3;
    }

    .famille-creation .switch-primary .switch-input:checked ~ .switch-toggle-slider {
        background: var(--creation-red);
        border-color: var(--creation-red) !important;
    }

    .famille-creation .info-panel .form-check {
        display: flex;
        min-width: 0;
        align-items: stretch;
        margin: 0;
        padding: 0;
    }

    .famille-creation .info-panel .form-check > .mb-4 {
        display: none;
    }

    .famille-creation .info-panel .switch {
        position: relative;
        display: inline-flex;
        width: fit-content;
        max-width: 100%;
        min-height: 58px;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        align-self: flex-start;
        margin: 0;
        padding: 11px 12px;
        border: 1px solid #e6e7ea;
        border-radius: 10px;
        background: #f8f8f9;
        cursor: pointer;
    }

    .famille-creation .info-panel .switch .switch-label:first-child {
        position: static;
        display: block;
        min-width: 0;
        flex: 1 1 auto;
        margin: 0;
        padding: 0 !important;
        color: #414750;
        font-size: 0.73rem;
        font-weight: 700;
        line-height: 1.4;
        white-space: normal;
    }

    .famille-creation .info-panel .switch .switch-toggle-slider {
        position: relative;
        top: auto;
        right: auto;
        left: auto;
        width: 40px;
        height: 22px;
        flex: 0 0 40px;
        margin: 0;
        transform: none;
        border-color: #c9cdd3 !important;
        background: #c9cdd3;
    }

    .famille-creation .info-panel .switch .switch-input:checked ~ .switch-toggle-slider {
        border-color: var(--creation-red) !important;
        background: var(--creation-red);
    }

    .famille-creation .info-panel .switch .switch-input:focus ~ .switch-toggle-slider {
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.15);
    }

    .famille-creation #div_affiche_prime_de_base {
        padding: 10px 0;
        border-top: 1px solid #ececef;
    }

    .famille-creation #div_affiche_prime_de_base .badge {
        display: block;
        padding: 12px;
        border: 1px solid #f0c5c7;
        border-radius: 10px;
        background: #fff2f2 !important;
        color: var(--creation-red-dark) !important;
        font-size: 0.88rem !important;
    }

    .famille-creation .form-actions-bar {
        display: flex;
        justify-content: flex-end;
        margin: 0;
        padding: 14px 18px;
        border: 1px solid #e7e8eb;
        border-radius: 12px;
        background: #ffffff !important;
        box-shadow: 0 6px 18px rgba(25, 28, 34, 0.06);
    }

    .famille-creation .form-actions-bar br {
        display: none;
    }

    .famille-creation .form-actions-bar #boutons {
        width: auto;
    }

    .famille-creation .form-actions-bar .btn {
        min-height: 44px;
        padding: 10px 19px;
        border: 1px solid #18794e;
        border-radius: 10px;
        background: #16834f;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 750;
        box-shadow: none !important;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .famille-creation .form-actions-bar .btn:hover,
    .famille-creation .form-actions-bar .btn:focus {
        border-color: #12663f;
        background: #12663f;
        color: #ffffff;
        transform: translateY(-1px);
    }

    @media (max-width: 991.98px) {
        .famille-creation .client-card > .card-header {
            grid-template-columns: minmax(0, 1fr) 190px;
            gap: 14px;
            padding: 17px;
        }

        .famille-creation .info-panel > .row {
            gap: 11px 9px;
        }
    }

    @media (max-width: 767.98px) {
        .famille-creation .family-creation-intro {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }

        .famille-creation .client-card > .card-header {
            grid-template-areas:
                "photo"
                "details";
            grid-template-columns: minmax(0, 1fr);
            padding: 14px;
        }

        .famille-creation .client-card > .card-header > .col-md-3 {
            display: grid;
            grid-template-columns: 105px minmax(0, 1fr);
            align-items: center;
            gap: 7px 12px;
            text-align: left;
        }

        .famille-creation .client-card > .card-header > .col-md-3 > center {
            grid-row: span 3;
        }

        .famille-creation .client-card .photo-placeholder {
            width: 94px !important;
            height: 112px !important;
        }

        .famille-creation .client-card #div_btn_creer_beneficiaire {
            grid-column: 2;
            width: 100% !important;
            margin: 3px 0 0 !important;
        }

        .famille-creation .client-card #btn_creer_beneficiaire {
            width: 100%;
            white-space: normal;
        }

        .famille-creation .client-card > .card-header > .col-md-9 > .row {
            grid-template-columns: minmax(112px, 0.8fr) minmax(0, 1.2fr);
        }

        .famille-creation #div_infos_adherent_principal > .card > .card-header {
            gap: 11px;
            padding: 14px;
        }

        .famille-creation .info-panel {
            padding: 12px !important;
        }

        .famille-creation .info-panel > .row {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }

        .famille-creation .info-panel > .row > .col-md-3,
        .famille-creation .info-panel > .row > .col-md-4,
        .famille-creation .info-panel > .row > .col-md-5 {
            grid-column: span 3;
        }

        .famille-creation .info-panel > .row > .col-md-6 {
            grid-column: span 6;
        }

        .famille-creation .info-panel > .row > .col-md-9,
        .famille-creation .info-panel > .row > .col-md-12 {
            grid-column: span 6;
        }

        .famille-creation .info-panel--danger > .row > .col-md-3,
        .famille-creation .info-panel--danger > .row > .col-md-4,
        .famille-creation .info-panel--danger > .row > .col-md-5 {
            grid-column: span 6;
        }
    }

    @media (max-width: 575.98px) {
        .famille-creation .client-card > .card-header > .col-md-9 > .row {
            grid-template-columns: minmax(0, 1fr);
        }

        .famille-creation .info-panel > .row {
            grid-template-columns: minmax(0, 1fr);
        }

        .famille-creation .info-panel > .row > [class*="col-md-"] {
            grid-column: 1 / -1 !important;
        }

        .famille-creation .form-actions-bar {
            justify-content: stretch;
            padding: 12px;
        }

        .famille-creation .form-actions-bar #boutons,
        .famille-creation .form-actions-bar .btn {
            width: 100%;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y famille-creation">
<div class="row">
        <div class="col-md-12 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a style="cursor: pointer; font-weight: bold;" onclick="appelle_page('gestion_familles')">
                    Gestion des familles
                </a> <i class='menu-icon tf-icons ti ti-chevron-right'></i>
            </span>
            <span onclick="appelle_page('form_creation_nouvelle_famille', '{{$infos_du_client[0]->numcli}}', '')" title="Créer une nouvelle famille pour le client {{$infos_du_client[0]->nomcli}}" style="cursor: pointer; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 11pt;" class="badge rounded-pill bg-success"><i class='menu-icon tf-icons ti ti-user'></i> {{$bandeau}} <strong>{{$infos_du_client[0]->nomcli}}</strong></span>
        </div>
    </div>
    <div class="family-creation-intro">
        <div>
            <span class="family-creation-intro-kicker">GESTION DES ADHÉSIONS</span>
            <h1>Créer une nouvelle famille</h1>
            <p>Renseignez les informations du titulaire et configurez sa couverture.</p>
        </div>
        <span class="family-creation-intro-badge">
            <i class="ti ti-file-plus" aria-hidden="true"></i> Nouveau dossier
        </span>
    </div>
    <div class="row">
        <!-- Customer-detail Sidebar -->
        <div class="col-xl-12 col-lg-12 col-md-12">
            <!-- Customer-detail Card -->
            <div class="card mb-4 client-card" style="width:100%;">
                <!-- <div id="retour_enregistrement_adherent"></div> -->
                <div class="row card-header">
                    <div class="col-md-9 col-form-label" style="font-size: 12pt;">
                        <div class="row">
                            <div class="fw-medium col-md-3">Numéro compagnie :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-primary">
                                    {{$infos_du_client[0]->codcomp}}
                                </span>
                            </div>
                            <div class="fw-medium col-md-3">Compagnie :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-primary">
                                    {{$infos_du_client[0]->libcomp}}
                                </span>
                            </div>
                            <div class="fw-medium col-md-3">Police :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-primary">
                                    {{$infos_du_client[0]->polrempl}}
                                </span>
                            </div>
                            <div class="fw-medium col-md-3">Date d'effet :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-primary">
                                    {{date_fr($infos_du_client[0]->dateff ?? '')}}
                                </span>
                            </div>
                            <div class="fw-medium col-md-3">Date d'échéance :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-primary">
                                    {{date_fr($infos_du_client[0]->datech ?? '')}}
                                </span>
                            </div>
                            <div class="fw-medium col-md-3">Numéro du client :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-primary">
                                    {{$infos_du_client[0]->numcli}}
                                </span>
                            </div>
                            <div class="fw-medium col-md-3">Nom du client :</div>
                            <div class="col-md-9">
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge bg-label-youtube">
                                    {{$infos_du_client[0]->nomcli}}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-form-label">
                        <center>
                            <img onclick="selectionne_img('photo_1');" id="div_photo_1" class="photo-placeholder" style="border-radius: 10px; cursor: pointer;  width: 200px; height: 300px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" src="{{config('app.url')}}public/thm/img/icone_ajouter_photo.png">
                        </center>
                        <input style="display: none;" onchange="loadFile(event)" accept="image/png" name="photo_1" id="photo_1" type="file" />
                        <div class="creation-results">
                            <span id="retour_numfam" class="badge retour_creation_adherent"></span>
                            <span id="retour_matricule" class="badge retour_creation_adherent"></span>
                            <span id="retour_numfam_confort" class="badge retour_creation_adherent"></span>
                            <span id="retour_matricule_confort" class="badge retour_creation_adherent"></span>
                        </div>
                        <div class="col-md-12" style="width: 100%;" id="div_btn_creer_beneficiaire">
                            <center><button id="btn_creer_beneficiaire" type="button" class="btn rounded-pill btn-instagram waves-effect waves-light">Créer des bénéficiaires <i class="menu-icon tf-icons ti ti-arrow-right"></i></button></center>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Customer-detail Card -->
        </div>
        <!--/ Customer Sidebar -->
        <!-- Customer Content -->
        <div class="col-xl-12 col-lg-12 col-md-12 order-1 order-md-0">
            <div id="div_infos_adherent_principal" class="col-xl-12">
                <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <!-- <h5 class="card-header">
                        <center>
                            <span class="badge rounded-pill bg-primary" style="font-size: 12pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8)">
                                INFORMATIONS DE L'ADHERENT PRINCIPAL
                            </span>
                        </center>
                    </h5> -->
                    <div class="row card-header">
                        <span class="badge rounded-pill bg-primary section-title" style="font-size: 12pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            INFORMATIONS DE L'ADHERENT PRINCIPAL
                        </span>
                        <div class="mb-3"></div>
                        <div class="info-panel" style="border-bottom: 1px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                            <div class="row">
                                <div class="col-md-3 col-form-label">
                                    <label for="nom" class="form-label" style="font-size: 12pt;"><strong>Nom * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="nom" placeholder="Nom de l'assuré">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="prenoms" class="form-label" style="font-size: 12pt;"><strong>Prénoms * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="prenoms" placeholder="Prénoms de l'assuré">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="status_adherent" class="form-label" style="font-size: 12pt;"><strong>Status adhérent * :</strong></label>
                                    <select id="status_adherent" class="select2 form-select form-select-lg select2-hidden-accessible" data-select2-id="status_adherent" tabindex="-1" aria-hidden="true">
                                        <option value="0">En service</option>
                                        <option value="1">Retraité</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="apporteur" class="form-label" style="font-size: 12pt;"><strong>Apporteur (Commercial) * :</strong></label>
                                    <select id="apporteur" class="select2 form-select form-select-lg">
                                        <option value="0">Sélectionnez le commercial</option>
                                        @foreach($commerciaux as $value)
                                        <option value="{{$value->codcom}}">{{$value->nomcom}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="profession" class="form-label" style="font-size: 12pt;"><strong>Profession * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="profession" placeholder="Profession de l'assuré">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="residence" class="form-label" style="font-size: 12pt;"><strong>Résidence * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="residence" placeholder="Résidence de l'assuré">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="idville" class="form-label" style="font-size: 12pt;"><strong>Ville :</strong></label>
                                    <select id="idville" name="idville" class="select2 form-select form-select-lg">
                                        <option value="">Sélectionnez la ville</option>
                                        @foreach($villes as $ville)
                                        <option value="{{ $ville->idville }}">{{ $ville->nomville }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="tel" class="form-label" style="font-size: 12pt;"><strong>Téléphone * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="tel" placeholder="Téléphone de l'assuré">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="email" class="form-label" style="font-size: 12pt;"><strong>Email :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="email" placeholder="Email de l'assuré">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="date_adhesion" class="form-label" style="font-size: 12pt;"><strong>Date adhésion * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_adhesion">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="date_incorporation" class="form-label" style="font-size: 12pt;"><strong>Date d'incorporation :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_incorporation">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="produit_souscrit" class="form-label" style="font-size: 12pt;"><strong>Produit souscrit * :</strong></label>
                                    <select onchange="affiche_prime_de_base();" id="produit_souscrit" class="select2 form-select form-select-lg">
                                        <option value="0">Sélectionnez le produit souscrit</option>
                                        @foreach($produits as $value)
                                        <option value="{{$value->codprod}}|{{$value->mtprod}}">{{$value->codprod}} | {{$value->libprod}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="sexe" class="form-label" style="font-size: 12pt;"><strong>Sexe * :</strong></label>
                                    <select id="sexe" class="select2 form-select form-select-lg">
                                        <option value="0">Sélectionnez le sexe</option>
                                        <option value="1">Masculin</option>
                                        <option value="2">Féminin</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="datenais" class="form-label" style="font-size: 12pt;"><strong>Date de naissance * :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="datenais" max="{{date('Y-m-d')}}">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="lieunaiss" class="form-label" style="font-size: 12pt;"><strong>Lieu de naissance :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="lieunaiss" placeholder="Lieu de naissance">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="filiation" class="form-label" style="font-size: 12pt;"><strong>Filiation * :</strong></label>
                                    <select id="filiation" class="select2 form-select form-select-lg">
                                        <option value="1">Adhérent</option>
                                    </select>
                                </div>
                                <div class="form-check col-md-3 col-form-label">
                                    <div class="mb-4"></div>
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>Adhérent déjà assuré ?</strong></span>
                                        <input type="checkbox" class="switch-input" id="adherent_deja_assure">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"></div>
                        <span class="badge rounded-pill bg-primary section-title" style="font-size: 12pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            PRELEVEMENTS ET MAJORATIONS
                        </span>
                        <div class="mb-3"></div>
                        <div class="info-panel" style="border-bottom: 1px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                            <div class="row">
                                <div class="form-check col-md-6 col-form-label">
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>Prélevé à la SOLDE</strong></span>
                                        <input onclick="affiche_champs_solde();" type="checkbox" class="switch-input" id="preleve_solde">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="form-check col-md-6 col-form-label">
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>Prélevé à la banque</strong></span>
                                        <input onclick="affiche_champs_banque();" type="checkbox" class="switch-input" id="preleve_banque">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-3 col-form-label champs_solde">
                                    <label for="matricule_solde" class="form-label" style="font-size: 12pt;"><strong>Matricule solde :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="matricule_solde" placeholder="Matricule de la solde">
                                </div>
                                <div class="col-md-3 col-form-label champs_banque">
                                    <label for="code_guichet" class="form-label" style="font-size: 12pt;"><strong>Guichet :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="code_guichet" placeholder="Code de guichet">
                                </div>
                                <div class="col-md-3 col-form-label champs_banque">
                                    <label for="num_compte" class="form-label" style="font-size: 12pt;"><strong>Numéro de compte :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="num_compte" placeholder="Numéro de compte">
                                </div>
                                <div class="col-md-3 col-form-label champs_banque">
                                    <label for="cle_rib" class="form-label" style="font-size: 12pt;"><strong>Clé RIB :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="cle_rib" placeholder="Clé RIB">
                                </div>
                                <div class="col-md-3 col-form-label champs_banque">
                                    <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque :</strong></label>
                                    <select id="banque" class="select2 form-select form-select-lg">
                                        <option value="0">Sélectionnez la banque</option>
                                        @foreach($banques as $value)
                                        <option value="{{$value->codbanq}}">{{$value->libbanq}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-check col-md-12 col-form-label">
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>Majorer la prime</strong></span>
                                        <input onclick="affiche_champs_majoration_prime();" type="checkbox" class="switch-input" id="majore_prime">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="form-check col-md-12 col-form-label champs_majoration">
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>Pathologie chronique</strong></span>
                                        <input onclick="affiche_champs_pathologie_chronique();" type="checkbox" class="switch-input" id="checkbox_pathologie_chronique">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-3 col-form-label champs_majoration">
                                    <label for="montant_pathologie" class="form-label" style="font-size: 12pt;"><strong>Montant pathologie :</strong></label>
                                    <input oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 12pt;" class="form-control champ_positif" type="number" id="montant_pathologie" placeholder="Montant pathologie">
                                </div>
                                <div class="col-md-3 col-form-label champs_majoration">
                                    <label for="montant_autre" class="form-label" style="font-size: 12pt;"><strong>Montant autre :</strong></label>
                                    <input oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 12pt;" class="form-control champ_positif" type="number" id="montant_autre" placeholder="Montant autre">
                                </div>
                                <div class="col-md-3 col-form-label pathologie_chronique">
                                    <label for="taux_majoration" class="form-label" style="font-size: 12pt;"><strong>Taux Majoration :</strong></label>
                                    <select id="taux_majoration" class="select2 form-select form-select-lg">
                                        <option value="0">Pas de pathologie</option>
                                        <option value="10">10% de taux</option>
                                        <option value="20">20% de taux</option>
                                        <option value="30">30% de taux</option>
                                        <option value="65">65% de taux</option>
                                        <option value="70">70% de taux</option>
                                        <option value="80">80% de taux</option>
                                        <option value="90">90% de taux</option>
                                        <option value="100">100% de taux</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label select2-primary pathologie_chronique">
                                    <label for="pathologie_chronique" class="form-label" style="font-size: 12pt;"><strong>Pathologies chroniques :</strong></label>
                                    <select id="pathologie_chronique" class="select2 form-select-primary select2-hidden-accessible" multiple="">
                                        @foreach($pathologie as $value)
                                        <option value="{{$value->codpat}}">{{$value->libelle}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label pathologie_chronique">
                                    <label for="accord_majoration" class="form-label" style="font-size: 12pt;"><strong>Accord de majoration :</strong></label>
                                    <select id="accord_majoration" class="select2 form-select form-select-lg">
                                        <option value="0">Choisir l'accord</option>
                                        <option value="1">Majoration acceptée</option>
                                        <option value="2">Majoration refusée</option>
                                        <option value="3">Majoration annulée</option>
                                        <option value="4">Accord de 24H</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label pathologie_chronique">
                                    <label for="date_declaration" class="form-label" style="font-size: 12pt;"><strong>Date déclaration :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_declaration">
                                </div>
                                <div class="col-md-3 col-form-label pathologie_chronique">
                                    <label for="date_annulation" class="form-label" style="font-size: 12pt;"><strong>Date annulation :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_annulation">
                                </div>
                                <div class="col-md-3 champs_majoration">
                                    <label for="motif_majoration" class="form-label" style="font-size: 12pt;"><strong>Motif majoration :</strong></label>
                                    <textarea autocomplete="off" class="form-control" id="motif_majoration" rows="4" placeholder="Motif de la majoration"></textarea>
                                </div>
                                <div id="div_affiche_prime_de_base" class="col-md-12"></div>
                                <div class="col-md-3 col-form-label">
                                    <label for="mode_prelevement" class="form-label" style="font-size: 12pt;"><strong>Mode de prélèvement :</strong></label>
                                    <select id="mode_prelevement" class="select2 form-select form-select-lg">
                                        <option value="0">Choisir</option>
                                        <option value="1">Espèce</option>
                                        <option value="2">Prélèvement</option>
                                        <option value="3">Chèque</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="type_tarification" class="form-label" style="font-size: 12pt;"><strong>Type de tarification :</strong></label>
                                    <select id="type_tarification" class="select2 form-select form-select-lg">
                                        <option value="0">Choisir</option>
                                        <option value="AM">Régime auto financé</option>
                                        <option value="AP">Régime assurance</option>
                                        <option value="N">Régime normal</option>
                                        <option value="PB">Régime prime basse</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="prime_acpci" class="form-label" style="font-size: 12pt;"><strong>Prime ACPCI :</strong></label>
                                    <input oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 12pt;" class="form-control champ_positif" type="number" id="prime_acpci" placeholder="Prime acpci">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="plafond_pharmacie" class="form-label" style="font-size: 12pt;"><strong>Plafond en pharmacie :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control champ_positif" type="number" id="plafond_pharmacie" placeholder="Plafond en pharmacie">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="prime_individuel_accident" class="form-label" style="font-size: 12pt;"><strong>Prime individuel accident :</strong></label>
                                    <input oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 12pt;" class="form-control champ_positif" type="number" id="prime_individuel_accident" placeholder="Prime individuel accident">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="date_individuel_accident" class="form-label" style="font-size: 12pt;"><strong>Date individuel accident :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_individuel_accident" placeholder="Date individuel accident">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="matricule_cnam" class="form-label" style="font-size: 12pt;"><strong>Matricule CNAM :</strong></label>
                                    <input autocomplete="off" class="form-control" type="text" id="matricule_cnam" placeholder="Matricule CNAM">
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="prime_a_prelever" class="form-label" style="font-size: 12pt;"><strong>Prime à prélever * :</strong></label>
                                    <input autocomplete="off" style="color: red; font-weight: bold; font-size: 12pt;" class="form-control champ_positif" type="number" id="prime_a_prelever" placeholder="Prime à prélever">
                                </div>
                            </div>
                        </div>
                        @if($infos_du_client[0]->polrempl != '1262')
                        <div class="mb-3"></div>
                        {{-- <span class="badge rounded-pill bg-primary section-title" style="font-size: 12pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            GENERATION ADHERENT FAMILLE DE BASE & FAMILLE CONFORT EN UNE FOIS
                        </span>
                        <div class="mb-3"></div>
                        <div class="info-panel info-panel--danger" style="border-bottom: 1px solid #ff0000; border-top: 3px solid #ff0000; border-left: 1px solid #ff0000; border-right: 1px solid #ff0000; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                            <div class="row">
                                <div class="col-md-4 col-form-label">
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>Générer également la famille confort</strong></span>
                                        <input onclick="affiche_select_confort();" type="checkbox" class="switch-input" id="generer_famille_confort">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-3 col-form-label div_select_confort_adherent_famille">
                                    <label for="produit_souscrit_confort_genere" class="form-label" style="font-size: 12pt;"><strong>Sélectionnez le produit confort * :</strong></label>
                                </div>
                                <div class="col-md-5 col-form-label div_select_confort_adherent_famille">
                                    <select id="produit_souscrit_confort_genere" class="select2 form-select form-select-sm">
                                        <option value="0">Sélectionnez le produit</option>
                                        @foreach($produits_confort as $value)
                                        <option value="{{$value->codprod}}|{{$value->mtprod}}">{{$value->libprod}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div> --}}
                        @endif
                    </div>

                    <div class="form-actions-bar" style="background: #d9d9d9; border-radius: 10px; width: 100%; margin-bottom: 5px;">
                        <br>
                            <div id="boutons" style="text-align: center;">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_adherent();" type="button" class="btn btn-success waves-effect waves-light">Enregistrer l'adhérent <i class="ti ti-user me-1"></i></button>
                            </div>
                        <br>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Customer Content -->
    </div>
</div>

<div id="div_retour"></div>
<input type="hidden" id="prime_de_base" value="0">
<input type="hidden" id="codprod" value="">
<input type="hidden" id="polrempl" value="{{$infos_du_client[0]->polrempl}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    if (typeof window.initializeFormSelects === 'function') {
        window.initializeFormSelects($('.famille-creation'));
    } else {
        console.error('Select2 initializer is unavailable for the family creation form.');
    }

    function reserveFamilySelectDropdownSpace(selectElement) {
        var $select = $(selectElement);
        var $field = $select.closest('.info-panel > .row > [class*="col-md-"]');
        var $dropdown = $('.select2-container--open .select2-dropdown').last();

        if (!$field.length || !$dropdown.length) {
            return;
        }

        window.requestAnimationFrame(function() {
            if (!$dropdown.is(':visible')) {
                return;
            }

            var $selection = $select.next('.select2-container').find('.select2-selection').first();
            if (!$selection.length) {
                return;
            }

            var fieldTop = $field.offset().top;
            var dropdownBottom = $dropdown.offset().top + $dropdown.outerHeight(true);
            var selectionBottom = $selection.offset().top + $selection.outerHeight();
            var requiredHeight = Math.max($field.outerHeight(), Math.max(dropdownBottom, selectionBottom) - fieldTop + 8);

            $field.css('min-height', requiredHeight + 'px');
        });
    }

    $('.famille-creation').on('select2:open', '.select2', function() {
        $('.select2-container--open .select2-search__field').first().attr('placeholder', 'Rechercher...');
        reserveFamilySelectDropdownSpace(this);
    });

    $('.famille-creation').on('select2:close', '.select2', function() {
        $(this).closest('.info-panel > .row > [class*="col-md-"]').css('min-height', '');
    });
</script>

<script>
    $('#nom').focus();
    $('#div_btn_creer_beneficiaire').hide();
    $('.div_select_confort_adherent_famille').hide();

    if (!window.sogemadVilleAdherentPrefilterInstalled && $.ajaxPrefilter) {
        $.ajaxPrefilter(function(options) {
            var action = $('#action_enregistrer_adherent').val() || 'enregistrer_adherent';
            if (!options.url || options.url.indexOf(action) === -1) {
                return;
            }

            var idville = $('#idville').val() || '';
            if (typeof options.data === 'string') {
                options.data += (options.data ? '&' : '') + 'idville=' + encodeURIComponent(idville);
            } else if (window.FormData && options.data instanceof FormData) {
                options.data.set('idville', idville);
            } else {
                options.data = $.extend({}, options.data || {}, { idville: idville });
            }
        });
        window.sogemadVilleAdherentPrefilterInstalled = true;
    }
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
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    $(".champs_solde").hide();
    $(".champs_banque").hide();
    $(".champs_majoration").hide();
    $(".pathologie_chronique").hide();
    $(".retour_creation_adherent").hide();

    function affiche_champs_solde()
    {
        if($('#preleve_solde').is(':checked'))
        {
            $(".champs_banque").hide(100);
            $(".champs_solde").show(100);
            $("#preleve_banque").prop("checked", false);
        }else
        {
            $(".champs_solde").hide(100);
        }
    }

    function affiche_champs_banque()
    {
        if($('#preleve_banque').is(':checked'))
        {
            $(".champs_banque").show(100);
            $(".champs_solde").hide(100);
            $("#preleve_solde").prop("checked", false);
        }else
        {
            $(".champs_banque").hide(100);
        }
    }

    function affiche_champs_majoration_prime()
    {
        if($('#majore_prime').is(':checked'))
        {
            $(".champs_majoration").show(100);
        }else
        {
            $(".champs_majoration").hide(100);
            $(".pathologie_chronique").hide(100);
        }
    }

    function affiche_champs_pathologie_chronique()
    {
        if($('#checkbox_pathologie_chronique').is(':checked'))
        {
            $(".pathologie_chronique").show(100);
        }else
        {
            $(".pathologie_chronique").hide(100);
        }
    }

    function calcul_prime_a_prelever()
    {
        var montant_pathologie = $('#montant_pathologie').val()*1;
        var montant_autre = $('#montant_autre').val()*1;
        var prime_acpci = $('#prime_acpci').val()*1;
        var prime_individuel_accident = $('#prime_individuel_accident').val()*1;
        var prime_de_base = $('#prime_de_base').val()*1;

        var prime_a_prelever = prime_de_base + montant_pathologie + montant_autre + prime_acpci + prime_individuel_accident;
        if(prime_a_prelever < 0){prime_a_prelever = 0;}
        $('#prime_a_prelever').val(prime_a_prelever);
    }

    function affiche_prime_de_base()
    {
        var produit_select = $("#produit_souscrit").val();
        if(produit_select == '0')
        {
            $("#prime_de_base").val("0");
            $("#codprod").val("");
            $("#div_affiche_prime_de_base").hide(100);
            calcul_prime_a_prelever();
            return;
        }else
        {
            $("#div_affiche_prime_de_base").show(100);
        }
        var decoup = produit_select.split('|');
        $("#codprod").val(decoup[0]);
        $("#prime_de_base").val(decoup[1]);
        $("#div_affiche_prime_de_base").html('<span style="width: 100%; margin-bottom: 5px; margin-top: 5px;" class="badge bg-label-primary"><center><span style="color: red; font-weight: bold; font-size: 16pt;">Prime de base : '+decoup[1]+' F.CFA</span></center></span></div>');
        calcul_prime_a_prelever();
    }

    function affiche_select_confort()
    {
        if($('#generer_famille_confort').is(':checked'))
        {
            $('.div_select_confort_adherent_famille').show(80);
        }else
        {
            $('.div_select_confort_adherent_famille').hide(80);
        }
    }
</script>
