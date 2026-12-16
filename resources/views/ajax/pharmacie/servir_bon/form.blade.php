
<div class="container-xxl flex-grow-1 container-p-y serving-bon-page">
    <!-- Fil d'Ariane -->
    {{-- <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="serving-bon-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')">
                            <i class='tf-icons ti ti-home'></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active">
                        <i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div> --}}

    <header class="serving-bon-page-heading">
        <div>
            <span class="serving-bon-page-eyebrow">
                <i class="ti ti-clipboard-list" aria-hidden="true"></i> {{@$bandeau}}
            </span>
            <h1 class="serving-bon-page-title">Servir un bon en pharmacie</h1>
            <p class="serving-bon-page-copy">Vérifiez le bon de remboursement et les informations associées avant la délivrance.</p>
        </div>
        <button type="button" class="serving-bon-home-button" onclick="appelle_page('accueil')">
            <i class="ti ti-arrow-left" aria-hidden="true"></i>
            Retour à l’accueil
        </button>
    </header>

    <!-- Notification d'Information Important -->
    {{-- <div class="row mb-4">
        <div class="col-12">
            <div class="alert serving-bon-note alert-dismissible fade show" role="alert">
                <div class="serving-bon-note-icon">
                    <i class="tf-icons ti ti-info-circle" aria-hidden="true"></i>
                </div>
                <div>
                    <h5 class="serving-bon-note-title">
                        Note sur les codes d’affection
                    </h5>
                    <p class="mb-0">
                        <strong>Le code d’affection suffit pour servir le bon.</strong> N’exigez pas la mention « à préciser » lorsqu’elle est présente.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        </div>
    </div> --}}
    <!-- Formulaire Principal -->
    <div class="serving-bon-workspace">
        <div class="serving-bon-workflow-main">
            <div class="card serving-bon-card">
                <div class="card-body">
                    <div class="serving-bon-heading">
                        <span class="serving-bon-heading-icon"><i class="tf-icons ti ti-search" aria-hidden="true"></i></span>
                        <div>
                            <span class="serving-bon-eyebrow">Pharmacie · Vérification</span>
                            <h2 class="card-title mb-0">
                                Vérification du bon de remboursement
                            </h2>
                        </div>
                    </div>

                    <form id="formVerificationBon" class="row g-3 align-items-end serving-bon-form">
                        <!-- Numéro du bon -->
                        <div class="col-12 col-md-3">
                            <label for="numbon" class="form-label">
                                <i class="tf-icons ti ti-barcode" aria-hidden="true"></i> Numéro du bon <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg" id="numbon" placeholder="Saisir le numéro du bon" autocomplete="off">
                        </div>

                        <!-- Matricule du malade -->
                        <div class="col-12 col-md-2" id="div_matricule" style="display: none;">
                            <label for="matriculeSaisi" class="form-label">
                                <i class="tf-icons ti ti-id" aria-hidden="true"></i> Matricule
                            </label>
                            <input type="text" class="form-control form-control-lg" id="matriculeSaisi" placeholder="Matricule" autocomplete="off">
                        </div>

                        <!-- Centre Prestataire -->
                        <div class="col-12 col-md-3" id="div_codpresta" style="display: none;">
                            <label for="codePrestaSaisi" class="form-label">
                                <i class="tf-icons ti ti-hospital-box" aria-hidden="true"></i> Centre
                            </label>
                            <select id="codePrestaSaisi" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="">Rechercher...</option>
                                @foreach($donnees_presta as $value)
                                    <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Premier Bouton -->
                        <div id="boutons" class="col-12 col-md-2">
                            <div class="serving-bon-action">
                                <button type="button" onclick="verification_bon_pharmacie();" class="btn btn-lg serving-bon-button">
                                    <i class='tf-icons ti ti-search'></i> Vérifier
                                </button>
                            </div>
                        </div>

                        <!-- Deuxième Bouton -->
                        <div id="boutons_2" class="col-12 col-md-2" style="display: none;">
                            <div class="serving-bon-action">
                                <button type="button" onclick="verification_bon_manuel();" class="btn btn-lg serving-bon-button serving-bon-button-secondary">
                                    <i class='tf-icons ti ti-edit'></i> Vérifier
                                </button>
                            </div>
                        </div>

                        <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                        <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                    </form>

                    <div class="serving-bon-form-hint" role="note">
                        <span class="serving-bon-form-hint-icon"><i class="ti ti-shield-check" aria-hidden="true"></i></span>
                        <div>
                            <strong>Avant de servir le bon</strong>
                            <p>Vérifiez que le numéro et les informations du bénéficiaire correspondent. Le code d’affection suffit pour la délivrance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <aside class="serving-bon-guide" aria-labelledby="serving-bon-guide-title">
            <span class="serving-bon-guide-icon"><i class="ti ti-list-check" aria-hidden="true"></i></span>
            <span class="serving-bon-guide-eyebrow">Mode opératoire</span>
            <h2 id="serving-bon-guide-title">Servir un bon</h2>
            <p class="serving-bon-guide-copy">Préparez les informations nécessaires, puis vérifiez le bon avant la délivrance.</p>
            <ol class="serving-bon-guide-steps">
                <li>
                    <div>
                        <h3>Saisissez le numéro</h3>
                        <p>Entrez le numéro du bon dans le champ prévu ou appuyez sur Entrée.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h3>Complétez les informations</h3>
                        <p>Renseignez le matricule, la carte Confort ou le centre prestataire lorsqu’il est demandé.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h3>Vérifiez avant délivrance</h3>
                        <p>Lancez la vérification et contrôlez les informations affichées avant de servir le bon.</p>
                    </div>
                </li>
            </ol>
            <p class="serving-bon-guide-tip"><i class="ti ti-info-circle" aria-hidden="true"></i> Le code d’affection suffit pour la délivrance.</p>
        </aside>
    </div>
</div>
<!-- Champs cachés -->
<input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
<input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>

<!-- Résultat de la vérification -->
<div id="div_retour" class="col-12 mt-4"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<style>
    .serving-bon-page {
        --serving-bon-accent: #8f1d2c;
        --serving-bon-accent-dark: #61141e;
        --serving-bon-accent-soft: #fff0f1;
        --serving-bon-ink: #31292a;
        --serving-bon-muted: #817577;
        --serving-bon-border: #efdfdf;
        max-width: 1480px;
        padding-top: 20px;
        color: var(--serving-bon-ink);
    }

    .serving-bon-page-heading {
        position: relative;
        display: flex;
        min-height: 170px;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px clamp(22px, 4vw, 42px);
        border-radius: 20px;
        background: linear-gradient(118deg, #302529 0%, #64151f 58%, #9a2938 100%);
        box-shadow: 0 16px 34px rgba(80, 19, 28, 0.15);
    }

    .serving-bon-page-heading::after {
        position: absolute;
        top: -105px;
        right: 12%;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255, 255, 255, 0.035), 0 0 0 62px rgba(255, 255, 255, 0.025);
        content: "";
        pointer-events: none;
    }

    .serving-bon-page-heading > div,
    .serving-bon-page-heading > button {
        position: relative;
        z-index: 1;
    }

    .serving-bon-page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: #ffd5d7;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .serving-bon-page-title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.8rem, 3.8vw, 2.7rem);
        font-weight: 760;
        letter-spacing: -0.04em;
    }

    .serving-bon-page-copy {
        max-width: 620px;
        margin: 7px 0 0;
        color: rgba(255, 255, 255, 0.77);
        font-size: 0.94rem;
        line-height: 1.6;
    }

    .serving-bon-home-button {
        display: inline-flex;
        min-height: 42px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 14px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 0.86rem;
        font-weight: 650;
        backdrop-filter: blur(8px);
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .serving-bon-home-button:hover {
        border-color: rgba(255, 255, 255, 0.52);
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .serving-bon-workspace {
        display: grid;
        grid-template-columns: minmax(0, 1.75fr) minmax(250px, 0.75fr);
        align-items: stretch;
        gap: 20px;
    }

    .serving-bon-workflow-main {
        display: flex;
        min-width: 0;
    }

    .serving-bon-guide {
        position: relative;
        overflow: hidden;
        padding: 20px;
        border: 1px solid var(--serving-bon-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(48, 16, 20, 0.06);
        color: var(--serving-bon-ink);
    }

    .serving-bon-guide-icon {
        display: grid;
        width: 42px;
        height: 42px;
        margin-bottom: 16px;
        place-items: center;
        border: 1px solid #f0d7d9;
        border-radius: 12px;
        background: var(--serving-bon-accent-soft);
        color: var(--serving-bon-accent);
        font-size: 1.15rem;
    }

    .serving-bon-guide-eyebrow {
        display: block;
        margin-bottom: 7px;
        color: var(--serving-bon-accent);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .serving-bon-guide h2 {
        margin: 0;
        color: var(--serving-bon-ink);
        font-size: 1.05rem;
        font-weight: 750;
    }

    .serving-bon-guide-copy {
        margin: 8px 0 20px;
        color: var(--serving-bon-muted);
        font-size: 0.78rem;
        line-height: 1.6;
    }

    .serving-bon-guide-steps {
        display: grid;
        gap: 13px;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: serving-bon-step;
    }

    .serving-bon-guide-steps li {
        display: grid;
        grid-template-columns: 27px minmax(0, 1fr);
        align-items: start;
        gap: 10px;
        counter-increment: serving-bon-step;
    }

    .serving-bon-guide-steps li::before {
        display: grid;
        width: 27px;
        height: 27px;
        place-items: center;
        border: 1px solid #f0d7d9;
        border-radius: 9px;
        background: var(--serving-bon-accent-soft);
        color: var(--serving-bon-accent);
        content: counter(serving-bon-step);
        font-size: 0.72rem;
        font-weight: 750;
    }

    .serving-bon-guide-steps h3 {
        margin: 1px 0 4px;
        color: var(--serving-bon-ink);
        font-size: 0.82rem;
        font-weight: 750;
    }

    .serving-bon-guide-steps p {
        margin: 0;
        color: var(--serving-bon-muted);
        font-size: 0.76rem;
        line-height: 1.55;
    }

    .serving-bon-guide-tip {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin: 20px 0 0;
        padding: 12px;
        border: 1px solid #f0d7d9;
        border-radius: 12px;
        background: var(--serving-bon-accent-soft);
        color: #72545a;
        font-size: 0.74rem;
        line-height: 1.55;
    }

    .serving-bon-guide-tip i {
        flex: 0 0 auto;
        color: var(--serving-bon-accent);
    }

    .serving-bon-form-hint {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
        margin-top: auto;
        padding: 15px;
        border: 1px solid #f0d7d9;
        border-radius: 12px;
        background: var(--serving-bon-accent-soft);
        color: #72545a;
    }

    .serving-bon-form-hint-icon {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 10px;
        background: #fff;
        color: var(--serving-bon-accent);
        font-size: 1.1rem;
    }

    .serving-bon-form-hint strong {
        display: block;
        margin: 1px 0 4px;
        color: var(--serving-bon-accent-dark);
        font-size: 0.84rem;
    }

    .serving-bon-form-hint p {
        margin: 0;
        font-size: 0.76rem;
        line-height: 1.5;
    }

    .serving-bon-breadcrumb .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        color: var(--serving-bon-muted);
        font-size: 0.88rem;
    }

    .serving-bon-breadcrumb a {
        color: var(--serving-bon-accent);
        cursor: pointer;
        font-weight: 650;
        text-decoration: none;
    }

    .serving-bon-breadcrumb a:hover {
        color: var(--serving-bon-accent-dark);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .serving-bon-note {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin: 0;
        padding: 18px 54px 18px 18px;
        border: 1px solid #eee3e3;
        border-left: 4px solid var(--serving-bon-accent);
        border-radius: 14px;
        background: #fff8f8;
        color: #72545a;
    }

    .serving-bon-note-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: var(--serving-bon-accent-soft);
        color: var(--serving-bon-accent);
        font-size: 1.15rem;
    }

    .serving-bon-note-title {
        margin: 0 0 5px;
        color: var(--serving-bon-ink);
        font-size: 0.95rem;
        font-weight: 750;
    }

    .serving-bon-note p {
        font-size: 0.9rem;
        line-height: 1.55;
    }

    .serving-bon-note strong {
        color: var(--serving-bon-accent-dark);
    }

    .serving-bon-card {
        display: flex;
        width: 100%;
        flex: 1;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--serving-bon-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(48, 16, 20, 0.06);
    }

    .serving-bon-card .card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: clamp(22px, 3.2vw, 38px);
    }

    .serving-bon-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 28px;
        padding-bottom: 22px;
        border-bottom: 1px solid #f1e7e7;
    }

    .serving-bon-heading-icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border-radius: 14px;
        background: var(--serving-bon-accent-soft);
        color: var(--serving-bon-accent);
        font-size: 1.25rem;
    }

    .serving-bon-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: var(--serving-bon-accent);
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .serving-bon-heading .card-title {
        color: var(--serving-bon-ink);
        font-size: clamp(1.15rem, 2vw, 1.42rem);
        font-weight: 750;
        letter-spacing: -0.025em;
    }

    .serving-bon-form {
        --bs-gutter-y: 1.25rem;
    }

    .serving-bon-form .form-label {
        display: block;
        margin-bottom: 8px;
        color: #4a3c3e;
        font-size: 0.88rem;
        font-weight: 700;
    }

    .serving-bon-form .form-label i {
        margin-right: 5px;
        color: var(--serving-bon-accent);
    }

    .serving-bon-form .form-control,
    .serving-bon-form .form-select {
        min-height: 52px;
        border: 1px solid #e6dada;
        border-radius: 10px;
        background-color: #fff;
        color: var(--serving-bon-ink);
        font-size: 0.95rem;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .serving-bon-form #numbon {
        font-weight: 650;
        letter-spacing: 0.035em;
    }

    .serving-bon-form .form-control::placeholder {
        color: #ab9fa0;
        font-weight: 400;
        letter-spacing: normal;
    }

    .serving-bon-form .form-control:focus,
    .serving-bon-form .form-select:focus {
        border-color: var(--serving-bon-accent);
        box-shadow: 0 0 0 3px rgba(143, 29, 44, 0.1);
    }

    .serving-bon-action {
        display: flex;
        width: 100%;
    }

    .serving-bon-button {
        width: 100%;
        min-height: 52px;
        border: 1px solid var(--serving-bon-accent);
        border-radius: 10px;
        background: var(--serving-bon-accent);
        color: #fff;
        font-size: 0.92rem;
        font-weight: 700;
        transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
    }

    .serving-bon-button:hover,
    .serving-bon-button:focus-visible {
        transform: translateY(-1px);
        border-color: var(--serving-bon-accent-dark);
        background: var(--serving-bon-accent-dark);
        color: #fff;
    }

    .serving-bon-button-secondary {
        border-color: #e6dcdd;
        background: #faf7f7;
        color: #4a3c3e;
    }

    .serving-bon-button-secondary:hover,
    .serving-bon-button-secondary:focus-visible {
        border-color: #d8c8ca;
        background: #fff0f1;
        color: var(--serving-bon-accent-dark);
    }

    #div_retour {
        min-width: 0;
    }

    .serving-bon-loading {
        position: fixed;
        z-index: 1090;
        display: grid;
        inset: 0;
        place-items: center;
        padding: 20px;
        background: rgba(25, 34, 43, 0.34);
        backdrop-filter: blur(3px);
    }

    .serving-bon-loading-card {
        display: grid;
        min-width: 230px;
        justify-items: center;
        gap: 8px;
        padding: 26px 32px;
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(48, 16, 20, 0.16);
        color: var(--serving-bon-ink);
        text-align: center;
    }

    .serving-bon-loading-spinner {
        width: 42px;
        height: 42px;
        margin-bottom: 5px;
        border: 4px solid #f3dfe0;
        border-top-color: var(--serving-bon-accent);
        border-radius: 50%;
        animation: serving-bon-spin 0.8s linear infinite;
    }

    .serving-bon-loading-card strong {
        font-size: 0.96rem;
    }

    .serving-bon-loading-card span:last-child {
        color: var(--serving-bon-muted);
        font-size: 0.8rem;
    }

    @keyframes serving-bon-spin {
        to { transform: rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .serving-bon-loading-spinner {
            animation: none;
        }
    }

    @media (max-width: 1199.98px) {
        .serving-bon-workspace {
            grid-template-columns: minmax(0, 1fr) 270px;
            gap: 15px;
        }
    }

    @media (max-width: 850px) {
        .serving-bon-workspace {
            grid-template-columns: 1fr;
        }

        .serving-bon-guide {
            position: static;
        }
    }

    @media (max-width: 767.98px) {
        .serving-bon-page {
            padding-right: 14px;
            padding-left: 14px;
        }

        .serving-bon-page-heading {
            min-height: 0;
            align-items: flex-start;
            flex-direction: column;
            padding: 24px 20px;
        }

        .serving-bon-page-heading::after {
            top: -145px;
            right: -100px;
        }

        .serving-bon-note {
            gap: 11px;
            padding: 16px 46px 16px 14px;
        }

        .serving-bon-guide {
            padding: 18px 15px;
        }

        .serving-bon-guide-steps {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .serving-bon-card .card-body {
            padding: 22px 18px;
        }

        .serving-bon-heading {
            align-items: flex-start;
            margin-bottom: 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .serving-bon-page *,
        .serving-bon-page *::before,
        .serving-bon-page *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<script>
    $(document).ready(function(){
        // Focus sur le champ numéro de bon au chargement
        $('#numbon').focus();

        // Masquer les champs supplémentaires au démarrage
        $('#div_matricule').hide();
        $('#div_codpresta').hide();
        $('#boutons_2').hide();

        // Convertir le matricule en majuscules
        $('#matriculeSaisi').on('input', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Filtrer le numéro de bon (lettres et chiffres uniquement)
        $('#numbon').on('input', function() {
            var texte = $(this).val();
            var texteFiltre = texte.replace(/[^a-zA-Z0-9]/g, '');
            $(this).val(texteFiltre);
        });

        // Convertir en majuscules avant la vérification
        $('#numbon').on('blur', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Convertir en majuscules au changement
        $('#numbon').on('change', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Permettre la recherche avec Tab ou Entrée
        $('#numbon').on('keypress', function(e) {
            if (e.which == 13) { // Entrée
                e.preventDefault();
                verification_bon_pharmacie();
            }
        });

        // Select2 - amélioration du select
        $('#codePrestaSaisi').select2({
            placeholder: 'Rechercher un centre...',
            allowClear: true,
            width: '100%'
        });
    });
</script>
