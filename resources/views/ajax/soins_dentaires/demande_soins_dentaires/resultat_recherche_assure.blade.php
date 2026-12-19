@php
    use App\Models\All_model;
    $all_model = new All_model();
    $image_link = str_replace('/public/uploads/', '/uploads/', $image_link);
@endphp
<style>
    .page-dentaire {
        --dental-ink: #203d50;
        --dental-muted: #668093;
        --dental-line: #d7e5ed;
        --dental-accent: #2563eb;
        --dental-accent-dark: #1d4ed8;
        padding-top: 24px;
        color: var(--dental-ink);
    }

    .page-dentaire .dental-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 0;
        padding: 26px 30px;
        border: 0;
        border-radius: 20px;
        background: linear-gradient(118deg, #17243a 0%, #233d67 62%, #2563eb 100%);
        box-shadow: 0 18px 42px rgba(37, 99, 235, 0.16);
    }

    .page-dentaire .dental-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: #dbeafe;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .page-dentaire .dental-page-title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.55rem, 3vw, 2.15rem);
        font-weight: 760;
        letter-spacing: -0.045em;
    }

    .page-dentaire .dental-page-description {
        max-width: 640px;
        margin: 7px 0 0;
        color: rgba(255, 255, 255, 0.76);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .page-dentaire .dental-heading-mark {
        display: grid;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 1.55rem;
    }

    .page-dentaire .dental-heading-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 12px;
    }

    .page-dentaire #div_retour_demande_envoyee {
        --bs-gutter-y: 1.25rem;
    }

    .page-dentaire .dental-patient-summary {
        display: grid;
        grid-template-columns: 62px minmax(200px, 1.3fr) repeat(2, minmax(150px, 1fr));
        align-items: center;
        gap: 16px;
        padding: 17px 20px;
        border: 1px solid var(--dental-line);
        border-left: 5px solid var(--dental-accent);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(29, 57, 78, 0.05);
    }

    .page-dentaire .dental-patient-avatar {
        display: block;
        width: 62px;
        height: 62px;
        border: 3px solid #dbeafe;
        border-radius: 50%;
        object-fit: cover;
    }

    .page-dentaire .dental-patient-kicker,
    .page-dentaire .dental-patient-detail span {
        display: block;
        margin-bottom: 4px;
        color: var(--dental-muted);
        font-size: 0.68rem;
        font-weight: 750;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .page-dentaire .dental-patient-name {
        margin: 0 0 7px;
        color: var(--dental-ink);
        font-size: 1rem;
        font-weight: 760;
        line-height: 1.35;
    }

    .page-dentaire .dental-patient-matricule {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid #cbdcf5;
        border-radius: 999px;
        background: #eff6ff;
        color: var(--dental-accent-dark);
        font-size: 0.72rem;
        font-weight: 750;
    }

    .page-dentaire .dental-patient-detail {
        min-height: 52px;
        padding-left: 16px;
        border-left: 1px solid var(--dental-line);
    }

    .page-dentaire .dental-patient-detail strong {
        display: block;
        color: var(--dental-ink);
        font-size: 0.83rem;
        font-weight: 700;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .page-dentaire .dental-request-card {
        padding: 22px;
    }

    .page-dentaire .dental-request-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .page-dentaire .dental-request-heading-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #e8f0ff;
        color: var(--dental-accent);
        font-size: 1.2rem;
    }

    .page-dentaire .dental-request-heading h2 {
        margin: 0;
        color: var(--dental-ink);
        font-size: 0.98rem;
        font-weight: 760;
    }

    .page-dentaire .dental-request-heading p {
        margin: 3px 0 0;
        color: var(--dental-muted);
        font-size: 0.75rem;
    }

    .page-dentaire .dental-workflow-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 4px;
        padding: 12px 13px;
        border: 1px solid #cbdcf5;
        border-radius: 11px;
        background: #f7faff;
        color: #49617e;
        font-size: 0.77rem;
        line-height: 1.5;
    }

    .page-dentaire .dental-workflow-note i {
        flex: 0 0 auto;
        margin-top: 1px;
        color: var(--dental-accent);
        font-size: 1rem;
    }

    .page-dentaire .change-insured-button {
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

    .page-dentaire .change-insured-button:hover {
        border-color: rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
    }

    .page-dentaire .section-card {
        overflow: hidden;
        border: 1px solid var(--dental-line) !important;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(29, 57, 78, 0.055);
    }

    .page-dentaire .section-card {
        padding: clamp(18px, 2.4vw, 30px);
    }

    .page-dentaire .card-header {
        padding: 0;
        background: transparent;
        border: 0;
    }

    .page-dentaire .dental-provider-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 25px;
        padding: 17px 19px;
        border: 1px solid #cbdcf5;
        border-radius: 13px;
        background: #f7faff;
    }

    .page-dentaire .dental-provider-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #e8f0ff;
        color: var(--dental-accent);
        font-size: 1.25rem;
    }

    .page-dentaire .dental-provider-label {
        display: block;
        margin-bottom: 3px;
        color: var(--dental-muted);
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .page-dentaire .main-badge {
        display: block;
        padding: 0;
        background: transparent;
        color: var(--dental-ink);
        font-size: 1rem;
        font-weight: 750;
        text-align: left;
        box-shadow: none;
        white-space: normal;
    }

    .page-dentaire .dental-contact-panel {
        margin-bottom: 24px;
        padding: 18px;
        border: 1px solid var(--dental-line);
        border-radius: 13px;
        background: #fff;
    }

    .page-dentaire .dental-panel-heading {
        margin: 0 0 15px;
        color: var(--dental-ink);
        font-size: 0.88rem;
        font-weight: 750;
    }

    .page-dentaire .dental-contact-panel label {
        margin-bottom: 6px;
        color: #3c5a6d;
        font-size: 0.78rem;
        font-weight: 680;
    }

    .page-dentaire .form-control,
    .page-dentaire .form-select {
        min-height: 44px;
        border: 1px solid #d1e1ea;
        border-radius: 9px;
        background-color: #fff;
        box-shadow: none;
        color: var(--dental-ink);
        font-size: 0.86rem;
    }

    .page-dentaire .form-control:focus,
    .page-dentaire .form-select:focus {
        border-color: #7aa7f4;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .page-dentaire .dental-chart-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin: 0 0 13px;
    }

    .page-dentaire .dental-chart-heading h2 {
        margin: 0;
        color: var(--dental-ink);
        font-size: 1rem;
        font-weight: 760;
    }

    .page-dentaire .dental-chart-heading p {
        margin: 4px 0 0;
        color: var(--dental-muted);
        font-size: 0.8rem;
    }

    .page-dentaire .dental-chart-tag {
        flex: 0 0 auto;
        padding: 6px 10px;
        border: 1px solid #cbdcf5;
        border-radius: 999px;
        background: #eff6ff;
        color: var(--dental-accent-dark);
        font-size: 0.7rem;
        font-weight: 700;
    }

    .page-dentaire .section-box {
        overflow: hidden;
        border: 1px solid var(--dental-line) !important;
        border-radius: 14px;
        background: #fbfcfd;
        box-shadow: none;
    }

    .page-dentaire .image-container {
        position: relative;
        display: flex;
        justify-content: center;
        padding: 12px;
    }

    .page-dentaire .image-container img {
        max-width: 100%;
        height: auto;
        border: 1px solid #e3ebef;
        border-radius: 12px;
        background: #fff;
    }

    .page-dentaire .dental-treatment-panel {
        margin-top: 20px;
        padding: 18px;
        border: 1px solid #cbdcf5;
        border-radius: 14px;
        background: #f7faff;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.07);
    }

    .page-dentaire .dental-treatment-panel[hidden] { display: none !important; }

    .page-dentaire .dental-treatment-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 16px;
    }

    .page-dentaire .dental-treatment-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 11px;
        background: #e8f0ff;
        color: #2563eb;
        font-size: 1.15rem;
    }

    .page-dentaire .dental-treatment-eyebrow {
        display: block;
        margin-bottom: 3px;
        color: #6480a6;
        font-size: 0.64rem;
        font-weight: 750;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .page-dentaire .dental-treatment-title {
        margin: 0;
        color: #203d50;
        font-size: 0.98rem;
        font-weight: 760;
    }

    .page-dentaire .dental-selected-tooth {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
        padding: 10px 12px;
        border: 1px solid #d5e3f7;
        border-radius: 10px;
        background: #fff;
    }

    .page-dentaire .dental-selected-tooth-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #526e80;
        font-size: 0.75rem;
        font-weight: 650;
    }

    .page-dentaire .dental-selected-tooth-label i { color: #2563eb; }

    .page-dentaire .dental-selected-tooth #dent_selectionnee {
        display: inline-flex;
        max-width: 60%;
        margin: 0;
        padding: 6px 9px;
        border: 1px solid #cbdcf5;
        border-radius: 7px;
        background: #eff6ff !important;
        color: #1d4ed8;
        font-size: 0.75rem !important;
        font-weight: 750;
        box-shadow: none !important;
        white-space: normal;
        text-align: right;
    }

    .page-dentaire .dental-treatment-panel #div_traitement {
        width: 100%;
        margin-bottom: 0 !important;
        padding: 0;
    }

    .page-dentaire .dental-treatment-panel #div_traitement .form-label {
        display: block;
        margin-bottom: 8px;
        color: #203d50;
        font-size: 0.81rem !important;
        font-weight: 700;
    }

    .page-dentaire .dental-treatment-panel #traitement,
    .page-dentaire .dental-treatment-panel .select2-container--default .select2-selection--single {
        min-height: 46px;
        border: 1px solid #cbdce5;
        border-radius: 9px;
        background-color: #fff;
        box-shadow: none;
        color: #243f54;
        font-size: 0.84rem;
    }

    .page-dentaire .dental-treatment-panel .select2-container { width: 100% !important; }

    .page-dentaire .dental-treatment-panel .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: #243f54;
        line-height: 44px;
    }

    .page-dentaire .dental-treatment-panel .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
    }

    .page-dentaire .dental-treatment-panel .select2-dropdown {
        overflow: hidden;
        border: 1px solid #d2e1e9;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(26, 65, 87, 0.14);
    }

    .page-dentaire .dental-treatment-panel .select2-search--dropdown {
        padding: 9px;
        background: #f5f9fb;
    }

    .page-dentaire .dental-treatment-panel .select2-search--dropdown .select2-search__field {
        min-height: 38px;
        padding: 7px 10px;
        border: 1px solid #d4e1e8;
        border-radius: 8px;
        outline: 0;
        color: #243f54;
        font-size: 0.82rem;
    }

    .page-dentaire .dental-treatment-panel .select2-search--dropdown .select2-search__field:focus,
    .page-dentaire .dental-treatment-panel .select2-container--focus .select2-selection--single,
    .page-dentaire .dental-treatment-panel .select2-container--open .select2-selection--single {
        border-color: #7aa7f4;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .page-dentaire .dental-treatment-panel .select2-results__options { padding: 5px; }

    .page-dentaire .dental-treatment-panel .select2-container--default .select2-results__option {
        margin: 2px 0;
        padding: 9px 11px;
        border-radius: 7px;
        color: #365367;
        font-size: 0.82rem;
        line-height: 1.4;
    }

    .page-dentaire .dental-treatment-panel .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
        font-weight: 650;
    }

    .page-dentaire .dental-treatment-panel .select2-container--default .select2-results__option--highlighted:not([aria-selected="true"]),
    .page-dentaire .dental-treatment-panel .select2-container--default .select2-results__option--highlighted[aria-selected="true"] {
        background-color: #2563eb !important;
        color: #fff !important;
    }

    .page-dentaire .dental-treatment-panel #erreur_traitement {
        display: block;
        margin-top: 7px;
        color: #b42318;
        font-size: 0.78rem;
    }

    .page-dentaire .dental-treatment-submit {
        display: inline-flex;
        width: 100%;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 15px;
        padding: 9px 14px;
        border: 1px solid #1d4ed8;
        border-radius: 9px;
        background: #2563eb;
        color: #fff;
        font-size: 0.82rem;
        font-weight: 700;
        box-shadow: none !important;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .page-dentaire .dental-treatment-submit:hover {
        border-color: #1e40af;
        background: #1d4ed8;
        color: #fff;
    }

    .page-dentaire .dental-treatment-cancel {
        display: block;
        margin: 10px auto 0;
        padding: 5px 8px;
        border: 0;
        background: transparent;
        color: #5e7691;
        font-size: 0.76rem;
        font-weight: 650;
    }

    .page-dentaire .dental-treatment-cancel:hover { color: #1d4ed8; }

    .page-dentaire .dental-treatment-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 18px 8px;
        color: #49617e;
        font-size: 0.8rem;
    }

    @media (max-width: 575.98px) {
        .page-dentaire .dental-selected-tooth { align-items: flex-start; }
    }

    @media (max-width: 767.98px) {
        .page-dentaire { padding-top: 16px; }
        .page-dentaire .dental-page-heading { align-items: flex-start; flex-direction: column; padding: 22px; }
        .page-dentaire .dental-heading-actions { width: 100%; flex-direction: row; align-items: center; justify-content: space-between; }
        .page-dentaire .change-insured-button { padding: 0 11px; }
        .page-dentaire .dental-heading-mark { width: 44px; height: 44px; flex-basis: 44px; }
        .page-dentaire .section-card { padding: 16px; }
        .page-dentaire .dental-contact-panel { padding: 14px; }
        .page-dentaire .dental-contact-panel .row { row-gap: 8px; }
        .page-dentaire .dental-chart-heading { align-items: flex-start; }
        .page-dentaire .dental-chart-tag { white-space: nowrap; }
        .page-dentaire .dental-patient-summary { grid-template-columns: 52px minmax(0, 1fr); gap: 12px; padding: 15px; }
        .page-dentaire .dental-patient-avatar { width: 52px; height: 52px; }
        .page-dentaire .dental-patient-detail { grid-column: 1 / -1; min-height: 0; padding: 11px 0 0; border-top: 1px solid var(--dental-line); border-left: 0; }
        .page-dentaire .dental-request-card { padding: 16px; }
        .page-dentaire .dental-provider-heading { margin-bottom: 16px; padding: 14px; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-dentaire">
    <div id="div_retour_demande_envoyee" class="row g-4">
        {{-- <div class="col-12">
            <header class="dental-page-heading">
                <div>
                    <span class="dental-eyebrow"><i class="ti ti-medical-cross" aria-hidden="true"></i> Parcours de soins</span>
                    <h1 class="dental-page-title">Plan de traitement dentaire</h1>
                    <p class="dental-page-description">Renseignez le dossier, choisissez les dents concernées sur le schéma, puis associez un traitement à chacune.</p>
                </div>
                <div class="dental-heading-actions">
                    <button type="button" class="change-insured-button" onclick="appelle_page('soins_dentaire');">
                        <i class="ti ti-arrow-left" aria-hidden="true"></i>
                        Changer d’assuré
                    </button>
                    <span class="dental-heading-mark" aria-hidden="true"><i class="ti ti-dental"></i></span>
                </div>
            </header>
        </div> --}}
        <div class="col-12">
            <section class="dental-patient-summary" aria-label="Résumé de l’assuré">
                <img class="dental-patient-avatar" src="{{$image_link}}" alt="Photo de {{$infos_assure->nomassure}}">
                <div class="dental-patient-identity">
                    <span class="dental-patient-kicker">Patient pris en charge</span>
                    <h2 class="dental-patient-name">{{$infos_assure->nomassure}}</h2>
                    <span class="dental-patient-matricule"><i class="ti ti-id" aria-hidden="true"></i> Matricule : {{$infos_assure->matricule}}</span>
                </div>
                <div class="dental-patient-detail">
                    <span>Date de naissance</span>
                    <strong>{{date_fr($infos_assure->datenais)}}</strong>
                </div>
                <div class="dental-patient-detail">
                    <span>Assuré(e) principal(e)</span>
                    <strong>{{$infos_adherent_principal->nomassure}}</strong>
                </div>
            </section>
        </div>
        <!-- Sélection des soins -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0 dental-chart-column">
            <section class="section-card dental-chart-card">
                    <div class="dental-chart-heading">
                        <div>
                            <h2>Sélection des dents</h2>
                            <p>Choisissez une ou plusieurs dents sur le schéma interactif.</p>
                        </div>
                        <span class="dental-chart-tag">Schéma interactif</span>
                    </div>
                    <div class="section-box">
                        <div class="row">
                            <div class="col-md-12 image-container">
                                <!-- INTEGRATION DES ZONES CLIQUABLES -->
                                <!-- <img class="img-fluid rounded my-3" src="{{config('app.url')}}public/{{config('app.url')}}public/thm/img/dents.jpg" width="500px" alt="Image dents" usemap="#DentsAdultesEnfants" /> -->
                                <img src="/thm/img/dental-chart-clinique.svg" alt="Schéma dentaire adulte et enfant avec dents sélectionnables" width="625px" height="595px" usemap="#DentsAdultesEnfants" class="img-fluid rounded my-3" />
                                <map name="DentsAdultesEnfants">
                                    <!--DENTS ADULTES-->
                                    <area shape="circle" coords="188,306,29" style="cursor: pointer" title="Désélectionner" onclick="deselectionner_dent()" />
                                    <area shape="poly" coords="224,47,217,34,203,29,191,30,189,36,191,42,191,50,192,55,207,60,223,55" style="cursor: pointer" title="Incisive 21" onclick="selectionner_dent('Incisive 21')">
                                    <area shape="poly" coords="256,65,253,58,241,48,229,47,224,56,220,63,222,65,229,73,239,77,250,72" style="cursor: pointer" title="Incisive 22" onclick="selectionner_dent('Incisive 22')" />
                                    <area shape="poly" coords="285,87,287,76,282,68,266,61,256,66,251,77,249,90,257,96,265,95,278,91" style="cursor: pointer" title="Canine 23" onclick="selectionner_dent('Canine 23')" />
                                    <area shape="poly" coords="303,117,303,102,296,93,286,91,268,97,262,106,261,114,271,126,284,125,296,122" style="cursor: pointer" title="Pr&eacute;molaire 24" onclick="selectionner_dent('Prémolaire 24')" />
                                    <area shape="poly" coords="322,146,319,133,311,125,302,122,287,126,277,132,273,146,277,154,292,158,307,157" style="cursor: pointer" title="Pr&eacute;molaire 25" onclick="selectionner_dent('Prémolaire 25')" />
                                    <area shape="poly" coords="184,54,187,36,179,30,170,31,159,36,152,41,152,48,156,55,162,59,176,60" style="cursor: pointer" title="Incisive 11" onclick="selectionner_dent('Incisive 11')" />
                                    <area shape="poly" coords="154,66,154,57,149,48,141,47,128,52,122,58,122,64,124,71,134,76,146,76" style="cursor: pointer" title="Incisive 12" onclick="selectionner_dent('Incisive 12')" />
                                    <area shape="poly" coords="129,87,125,75,117,63,105,60,98,65,90,74,87,82,89,88,104,93,122,97" style="cursor: pointer" title="Canine 13" onclick="selectionner_dent('Canine 13')" />
                                    <area shape="poly" coords="109,120,114,107,108,97,97,91,82,92,73,104,71,109,73,117,82,123,100,126" style="cursor: pointer" title="Pr&eacute;molaire 14" onclick="selectionner_dent('Prémolaire 14')" />
                                    <area shape="poly" coords="100,148,100,136,94,129,75,123,63,126,55,132,54,144,56,151,74,157,92,158" style="cursor: pointer" title="Pr&eacute;molaire 15" onclick="selectionner_dent('Prémolaire 15')" />
                                    <area shape="poly" coords="92,198,95,187,95,168,67,156,52,154,42,170,38,186,44,194,64,201,85,206" style="cursor: pointer" title="Molaire 16" onclick="selectionner_dent('Molaire 16')" />
                                    <area shape="poly" coords="89,237,90,218,78,207,47,200,35,211,33,224,39,245,58,243,75,246" style="cursor: pointer" title="Molaire 17" onclick="selectionner_dent('Molaire 17')" />
                                    <area shape="poly" coords="82,281,87,268,83,255,59,245,42,249,33,264,34,282,51,292,72,288" style="cursor: pointer" title="Dent de sagesse 18" onclick="selectionner_dent('Dent de sagesse 18')" />
                                    <area shape="poly" coords="333,164,335,189,322,199,285,204,278,191,278,175,282,165,303,159,321,155" style="cursor: pointer" title="Molaire 26" onclick="selectionner_dent('Molaire 26')" />
                                    <area shape="poly" coords="339,237,331,244,317,243,296,245,283,237,284,214,302,205,324,200,339,210" style="cursor: pointer" title="Molaire 27" onclick="selectionner_dent('Molaire 27')" />
                                    <area shape="poly" coords="340,266,343,277,328,291,300,287,289,268,291,257,310,245,333,247,340,257" style="cursor: pointer" title="Dent de sagesse 28" onclick="selectionner_dent('Dent de sagesse 28')" />
                                    <area shape="poly" coords="266,517,272,527,263,541,248,545,242,535,233,529,232,518,245,511,255,513" style="cursor: pointer" title="Canine 33" onclick="selectionner_dent('Canine 33')" />
                                    <area shape="poly" coords="289,493,289,504,282,514,270,518,259,513,256,506,256,498,262,491,275,485" style="cursor: pointer" title="Pr&eacute;molaire 34" onclick="selectionner_dent('Prémolaire 34')" />
                                    <area shape="poly" coords="305,460,307,466,306,476,298,489,284,489,266,479,267,467,275,458,291,456" style="cursor: pointer" title="Pr&eacute;molaire 35" onclick="selectionner_dent('Prémolaire 35')" />
                                    <area shape="poly" coords="327,441,316,463,298,456,276,454,271,443,273,425,281,409,314,409,331,417" style="cursor: pointer" title="Molaire 36" onclick="selectionner_dent('Molaire 36')" />
                                    <area shape="poly" coords="336,398,327,409,298,407,281,402,282,393,281,377,291,365,323,365,338,375" style="cursor: pointer" title="Molaire 37" onclick="selectionner_dent('Molaire 37')" />
                                    <area shape="poly" coords="340,348,334,362,319,363,299,361,291,351,292,337,303,324,330,323,340,331" style="cursor: pointer" title="Dent de sagesse 38" onclick="selectionner_dent('Dent de sagesse 38')" />
                                    <area shape="poly" coords="240,537,242,544,238,553,229,556,219,554,215,545,215,537,226,529,235,531" style="cursor: pointer" title="Incisive 32" onclick="selectionner_dent('Incisive 32')" />
                                    <area shape="poly" coords="218,552,216,556,207,564,198,568,191,565,191,559,190,554,193,544,211,543" style="cursor: pointer" title="Incisive 31" onclick="selectionner_dent('Incisive 31')" />
                                    <area shape="poly" coords="186,548,187,554,186,560,180,566,165,566,159,556,161,551,166,544,175,543" style="cursor: pointer" title="Incisive 41" onclick="selectionner_dent('Incisive 41')" />
                                    <area shape="poly" coords="160,535,161,546,157,554,150,556,142,556,133,546,134,540,137,533,148,529" style="cursor: pointer" title="Incisive 42" onclick="selectionner_dent('Incisive 42')" />
                                    <area shape="poly" coords="135,511,143,518,135,533,130,542,111,544,104,536,103,527,110,518,123,512" style="cursor: pointer" title="Canine 43" onclick="selectionner_dent('Canine 43')" />
                                    <area shape="poly" coords="115,492,120,498,121,509,109,516,96,517,84,510,84,499,91,489,106,486" style="cursor: pointer" title="Pr&eacute;molaire 44" onclick="selectionner_dent('Prémolaire 44')" />
                                    <area shape="poly" coords="100,458,107,468,104,484,90,489,76,487,70,481,66,470,73,461,86,455" style="cursor: pointer" title="Pr&eacute;molaire 45" onclick="selectionner_dent('Prémolaire 45')" />
                                    <area shape="poly" coords="99,413,104,447,93,453,69,460,56,465,43,430,48,415,61,412,84,408" style="cursor: pointer" title="Molaire 46" onclick="selectionner_dent('Molaire 46')" />
                                    <area shape="poly" coords="84,351,82,334,70,325,54,321,38,328,32,338,33,355,41,365,67,364" style="cursor: pointer" title="Dent de sagesse 48" onclick="selectionner_dent('Dent de sagesse 48')" />
                                    <area shape="poly" coords="84,366,93,378,92,399,87,406,49,410,38,401,37,379,44,368,66,365" style="cursor: pointer" title="Molaire 47" onclick="selectionner_dent('Molaire 47')" />
                                    <!--DENTS ENFANTS-->
                                    <area shape="circle" coords="512,306,29" style="cursor: pointer" title="Désélectionner" onclick="deselectionner_dent()" />
                                    <area shape="poly" coords="546,405,548,412,542,421,533,423,532,420,527,412,526,409,529,402,537,399" style="cursor: pointer" title="Incisive lat&eacute;rale 72" onclick="selectionner_dent('Incisive latérale 72')"/>
                                    <area shape="poly" coords="561,388,565,396,565,404,555,409,543,403,537,395,542,386,545,385,548,383" style="cursor: pointer" title="Canine 73" onclick="selectionner_dent('Canine 73')"/>
                                    <area shape="poly" coords="576,371,578,380,572,389,559,387,551,381,551,376,552,372,558,362,570,366" style="cursor: pointer" title="Premi&egrave;re molaire 74"  onclick="selectionner_dent('Première molaire 74')"/>
                                    <area shape="poly" coords="527,414,529,419,530,425,521,430,514,429,513,421,514,418,514,413,522,410" style="cursor: pointer" title="Incisive centrale 71" onclick="selectionner_dent('Incisive centrale 71')"/>
                                    <area shape="poly" coords="508,411,510,416,511,427,505,431,496,426,497,424,495,422,498,414,505,409" style="cursor: pointer" title="Incisive centrale 81" onclick="selectionner_dent('Incisive centrale 81')"/>
                                    <area shape="poly" coords="491,399,496,403,497,408,494,420,482,422,479,418,477,412,480,406,484,400" style="cursor: pointer" title="Incisive lat&eacute;rale 82" onclick="selectionner_dent('Incisive latérale 82')"/>
                                    <area shape="poly" coords="481,385,485,392,482,400,477,405,466,410,458,405,457,399,460,393,472,385" style="cursor: pointer" title="Canine 83" onclick="selectionner_dent('Canine 83')"/>
                                    <area shape="poly" coords="452,365,461,359,460,348,453,340,444,339,437,343,432,350,431,357,434,365,442,368" style="cursor: pointer" title="Deuxi&egrave;me molaire 85"  onclick="selectionner_dent('Deuxième molaire 85')"/>
                                    <area shape="poly" coords="531,169,528,166,525,164,516,165,513,169,515,178,514,184,519,186,523,184,531,175" style="cursor: pointer" title="Incisive centrale 61" onclick="selectionner_dent('Incisive centrale 61')"/>
                                    <area shape="poly" coords="551,183,549,177,546,172,536,170,530,176,526,184,527,191,528,192,540,193,547,188" style="cursor: pointer" title="Incisive lat&eacute;rale 62" onclick="selectionner_dent('Incisive latérale 62')" />
                                    <area shape="poly" coords="569,204,568,196,563,190,559,185,549,188,539,198,536,210,541,214,551,211,564,206" style="cursor: pointer" title="Canine 63" onclick="selectionner_dent('Canine 63')" />
                                    <area shape="poly" coords="583,229,579,219,570,210,560,209,550,213,547,223,548,233,555,242,568,237,580,234" style="cursor: pointer" title="Premi&egrave;re molaire 64" onclick="selectionner_dent('Première molaire 64')" />
                                    <area shape="poly" coords="511,174,509,165,503,164,499,164,499,165,495,168,494,173,496,179,503,186,509,183" style="cursor: pointer" title="Incisive centrale 51" onclick="selectionner_dent('Incisive centrale 51')" />
                                    <area shape="poly" coords="497,185,491,173,487,172,486,170,479,174,476,177,474,178,473,184,480,191,496,192" style="cursor: pointer" title="Incisive lat&eacute;rale 52" onclick="selectionner_dent('Incisive latérale 52')" />
                                    <area shape="poly" coords="484,208,483,201,477,190,469,187,463,187,459,192,452,199,452,206,466,209,480,212" style="cursor: pointer" title="Canine 53" onclick="selectionner_dent('Canine 53')" />
                                    <area shape="poly" coords="474,229,474,213,463,210,450,211,446,219,441,226,442,230,445,236,456,237,466,238" style="cursor: pointer" title="Premi&egrave;re molaire 54" onclick="selectionner_dent('Première molaire 54')" />
                                    <area shape="poly" coords="467,265,468,251,466,243,450,237,437,240,432,247,425,262,430,272,445,274,460,273" style="cursor: pointer" title="Deuxi&egrave;me molaire 55" onclick="selectionner_dent('Deuxième molaire 55')" />
                                    <area shape="poly" coords="589,341,592,353,589,364,580,368,569,364,561,360,562,352,567,343,577,337" style="cursor: pointer" title="Deuxi&egrave;me molaire 75"  onclick="selectionner_dent('Deuxième molaire 75')"/>
                                    <area shape="poly" coords="591,244,595,253,592,264,589,270,576,274,560,274,553,260,554,247,564,240,584,238" style="cursor: pointer" title="Deuxi&egrave;me molaire 65" onclick="selectionner_dent('Deuxième molaire 65')" />
                                    <area shape="poly" coords="469,366,474,375,471,385,462,389,452,388,445,383,444,373,452,366,461,364" style="cursor: pointer" title="Premi&egrave;re molaire 84" onclick="selectionner_dent('Première molaire 84')" />
                                </map>
                            </div>
                        </div>
                    </div>
                    <div id="div_tableau_affichage"></div>
                    <div id="sous_div_tableau_traitement"></div>
            </section>
        </div>
            <!-- <div id="boutons_envoi_demande_dentaire" style="text-align: right;">
                <button onclick="envoyer_demande_dentaire();" style="" type="button" class="btn btn-primary waves-effect waves-light">Envoyer la demande <i class="ti ti-send me-1"></i></button>
            </div> -->
        <!-- Coordonnées et praticien -->
        <aside class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1 dental-request-column">
            <section class="section-card dental-request-card">
                <div class="dental-request-heading">
                    <span class="dental-request-heading-icon"><i class="ti ti-clipboard-check" aria-hidden="true"></i></span>
                    <div>
                        <h2>Informations de la demande</h2>
                        <p>Établissement, contact et praticien</p>
                    </div>
                </div>
                <div class="dental-provider-heading">
                    <span class="dental-provider-icon"><i class="ti ti-building-hospital" aria-hidden="true"></i></span>
                    <div>
                        <span class="dental-provider-label">Établissement de soins</span>
                        <span class="badge rounded-pill main-badge">{{$infos_presta->nompresta}}</span>
                    </div>
                </div>
                <div id="badge_nom_presta" class="mb-3"></div>
                <div class="dental-contact-panel">
                    <h3 class="dental-panel-heading">Coordonnées et praticien</h3>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="contact_assure" class="form-label">Contact du patient <span aria-hidden="true">*</span></label>
                            <input autocomplete="off" class="form-control" type="text" maxlength="10" id="contact_assure" placeholder="Saisir le contact du patient">
                        </div>
                        <div class="col-12">
                            <label for="nom_medecin" class="form-label">Nom et prénoms du médecin <span aria-hidden="true">*</span></label>
                            <input autocomplete="off" class="form-control" type="text" value="" id="nom_medecin" placeholder="Saisir le nom et les prénoms">
                        </div>
                    </div>
                </div>
                <section id="dental-treatment-panel" class="dental-treatment-panel" aria-live="polite" hidden>
                    <div class="dental-treatment-heading">
                        <span class="dental-treatment-icon"><i class="ti ti-dental" aria-hidden="true"></i></span>
                        <div>
                            <span class="dental-treatment-eyebrow">Étape suivante</span>
                            <h3 class="dental-treatment-title">Associer un soin</h3>
                        </div>
                    </div>
                    <div class="dental-selected-tooth">
                        <span class="dental-selected-tooth-label"><i class="ti ti-focus-2" aria-hidden="true"></i> Dent ciblée</span>
                        <span id="dent_selectionnee" class="badge rounded-pill"></span>
                    </div>
                    <div id="div_traitement">
                        <label for="traitement" class="form-label">Traitement à appliquer <span aria-hidden="true">*</span></label>
                        <select id="traitement" class="form-select form-select-lg">
                            <option id="defaut" value="defaut">Choisir un traitement</option>
                            @foreach($liste_soins_dentaire as $value)
                                <option value="{{$value->id}} | {{$value->cotation}}">{{$value->traitement}} | {{$value->cotation}}</option>
                            @endforeach
                        </select>
                        <span id="erreur_traitement"></span>
                        <button onclick="ajoute_dent_temp();" type="button" class="btn dental-treatment-submit">
                            <i class="ti ti-plus" aria-hidden="true"></i>
                            Ajouter au plan de soins
                        </button>
                        <button onclick="deselectionner_dent();" type="button" class="dental-treatment-cancel">Annuler la sélection</button>
                    </div>
                    <div id="div_loader"></div>
                </section>
                <div class="dental-workflow-note">
                    <i class="ti ti-info-circle" aria-hidden="true"></i>
                    <span>Les coordonnées et le praticien sont requis avant d’ajouter une dent au plan.</span>
                </div>
            </section>
        </aside>
    </div>
</div>
<input type="hidden" id="matricule_verif" value="{{$infos_assure->matricule}}">
<input type="hidden" id="table_de_tarification" value="{{$table_de_tarification}}">

<script src="/thm/assets/js/forms-selects.js?v={{ filemtime(public_path('thm/assets/js/forms-selects.js')) }}"></script>

<script>
    $(function() {
        var $traitementSelect = $('#traitement');
        if ($traitementSelect.length && $.fn.select2 && !$traitementSelect.hasClass('select2-hidden-accessible')) {
            $traitementSelect.select2({
                dropdownParent: $('#dental-treatment-panel'),
                minimumResultsForSearch: 0,
                width: '100%'
            });
        }

        $traitementSelect.on('select2:open', function() {
            $('.select2-container--open .select2-search__field').attr('placeholder', 'Rechercher un traitement...');
        });

        $('#contact_assure').focus();
    });
</script>
