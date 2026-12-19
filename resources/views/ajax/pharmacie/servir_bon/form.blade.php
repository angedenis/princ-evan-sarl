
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
        <div class="serving-bon-heading-main">
            <span class="serving-bon-heading-mark"><i class="ti ti-building-store" aria-hidden="true"></i></span>
            <div>
                <span class="serving-bon-page-eyebrow">{{@$bandeau}}</span>
                <h1 class="serving-bon-page-title">Délivrer une ordonnance</h1>
            </div>
        </div>
        <div class="serving-bon-counter-status" aria-label="Statut du guichet">
            <span class="serving-bon-counter-dot"></span>
            <span>Guichet actif</span>
        </div>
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
    <div class="serving-bon-progress" aria-label="Étapes de délivrance">
        <div class="serving-bon-progress-step is-active" id="serving-bon-step-identify">
            <span>1</span>
            <div><strong>Lire le bon</strong><small>Référence du dossier</small></div>
        </div>
        <div class="serving-bon-progress-line"></div>
        <div class="serving-bon-progress-step" id="serving-bon-step-check">
            <span>2</span>
            <div><strong>Contrôler</strong><small>Bénéficiaire et produits</small></div>
        </div>
        <div class="serving-bon-progress-line"></div>
        <div class="serving-bon-progress-step" id="serving-bon-step-deliver">
            <span>3</span>
            <div><strong>Remettre</strong><small>Confirmer la délivrance</small></div>
        </div>
    </div>

    <div class="serving-bon-workspace">
        <div class="serving-bon-workflow-main">
            <div class="card serving-bon-card">
                <div class="card-body">
                    <div class="serving-bon-search-panel">
                        <div class="serving-bon-search-topline">
                            <div>
                                <span class="serving-bon-eyebrow">Démarrer une délivrance</span>
                                <h2>Quel bon devez-vous traiter ?</h2>
                            </div>
                            <span class="serving-bon-key-hint"><kbd>Entrée</kbd> pour vérifier</span>
                        </div>

                        <form id="formVerificationBon" class="row g-3 align-items-end serving-bon-form">
                        <!-- Numéro du bon -->
                        <div class="col-12">
                            <label for="numbon" class="form-label">
                                <i class="tf-icons ti ti-barcode" aria-hidden="true"></i> Numéro du bon <span class="text-danger">*</span>
                            </label>
                            <div class="serving-bon-input-wrap">
                                <i class="ti ti-qrcode" aria-hidden="true"></i>
                                <input type="text" class="form-control form-control-lg" id="numbon" placeholder="Ex. 2026ABC123" autocomplete="off">
                                <button type="button" id="clearNumbon" class="serving-bon-clear" aria-label="Effacer le numéro">
                                    <i class="ti ti-x" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Matricule du malade -->
                        <div class="col-12 col-md-6" id="div_matricule" style="display: none;">
                            <label for="matriculeSaisi" class="form-label">
                                <i class="tf-icons ti ti-id" aria-hidden="true"></i> Matricule
                            </label>
                            <input type="text" class="form-control form-control-lg" id="matriculeSaisi" placeholder="Matricule" autocomplete="off">
                        </div>

                        <!-- Centre Prestataire -->
                        <div class="col-12 col-md-6" id="div_codpresta" style="display: none;">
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
                        <div id="boutons" class="col-12">
                            <div class="serving-bon-action">
                                <button type="button" onclick="verification_bon_pharmacie();" class="btn btn-lg serving-bon-button">
                                    <i class='tf-icons ti ti-search'></i> Vérifier
                                </button>
                            </div>
                        </div>

                        <!-- Deuxième Bouton -->
                        <div id="boutons_2" class="col-12" style="display: none;">
                            <div class="serving-bon-action">
                                <button type="button" onclick="verification_bon_manuel();" class="btn btn-lg serving-bon-button serving-bon-button-secondary">
                                    <i class='tf-icons ti ti-edit'></i> Vérifier
                                </button>
                            </div>
                        </div>

                        <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                        <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                        </form>
                    </div>

                    {{-- <div class="serving-bon-form-hint" role="note">
                        <span class="serving-bon-form-hint-icon"><i class="ti ti-shield-check" aria-hidden="true"></i></span>
                        <div>
                            <strong>Avant de servir le bon</strong>
                            <p>Vérifiez que le numéro et les informations du bénéficiaire correspondent. Le code d’affection suffit pour la délivrance.</p>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Champs cachés -->
<input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
<input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>

<!-- Résultat de la vérification -->
<div id="div_retour" class="col-12 mt-4"></div>

<style>
    .serving-bon-page {
        --serving-bon-accent: #135d67;
        --serving-bon-accent-dark: #0b4249;
        --serving-bon-accent-soft: #edf5f5;
        --serving-bon-ink: #18343a;
        --serving-bon-muted: #697d80;
        --serving-bon-border: #dce7e8;
        max-width: 1280px;
        padding-top: 26px;
        color: var(--serving-bon-ink);
    }

    .serving-bon-heading-main,
    .serving-bon-search-topline,
    .serving-bon-progress,
    .serving-bon-progress-step {
        display: flex;
        align-items: center;
    }

    .serving-bon-heading-main {
        gap: 12px;
    }

    .serving-bon-heading-mark {
        display: grid;
        width: 44px;
        height: 44px;
        place-items: center;
        border-radius: 12px;
        background: var(--serving-bon-accent);
        color: #fff;
        font-size: 1.15rem;
        box-shadow: 0 8px 18px rgba(19, 93, 103, 0.16);
    }

    .serving-bon-counter-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 34px;
        padding: 0 11px;
        border: 1px solid #cfe1dd;
        border-radius: 999px;
        background: #f8fbfa;
        color: #45615e;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .serving-bon-counter-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #30a36a;
        box-shadow: 0 0 0 4px #dcf1e6;
    }

    .serving-bon-progress {
        margin: 0 0 18px;
        padding: 11px 14px;
        border: 1px solid var(--serving-bon-border);
        border-radius: 12px;
        background: #fff;
    }

    .serving-bon-progress-step {
        min-width: 145px;
        gap: 9px;
        color: #829092;
    }

    .serving-bon-progress-step > span {
        display: grid;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        place-items: center;
        border: 1px solid #d7e2e3;
        border-radius: 50%;
        background: #fff;
        font-size: 0.72rem;
        font-weight: 800;
    }

    .serving-bon-progress-step strong,
    .serving-bon-progress-step small {
        display: block;
    }

    .serving-bon-progress-step strong {
        font-size: 0.76rem;
    }

    .serving-bon-progress-step small {
        margin-top: 1px;
        font-size: 0.66rem;
    }

    .serving-bon-progress-step.is-active {
        color: var(--serving-bon-accent-dark);
    }

    .serving-bon-progress-step.is-active > span {
        border-color: var(--serving-bon-accent);
        background: var(--serving-bon-accent);
        color: #fff;
    }

    .serving-bon-progress-line {
        height: 1px;
        flex: 1;
        margin: 0 12px;
        background: #dfe7e8;
    }

    .serving-bon-search-panel {
        width: 100%;
        max-width: 680px;
        padding: 26px;
        border: 1px solid #dde7e8;
        border-radius: 14px;
        background:
            linear-gradient(135deg, rgba(19, 93, 103, 0.04), transparent 48%),
            #fff;
    }

    .serving-bon-search-topline {
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 19px;
    }

    .serving-bon-search-topline h2 {
        margin: 3px 0 0;
        color: var(--serving-bon-ink);
        font-size: clamp(1.18rem, 2vw, 1.48rem);
        font-weight: 760;
        letter-spacing: -0.025em;
    }

    .serving-bon-key-hint {
        flex: 0 0 auto;
        color: var(--serving-bon-muted);
        font-size: 0.68rem;
    }

    .serving-bon-key-hint kbd {
        margin-right: 4px;
        padding: 5px 7px;
        border: 1px solid #ccd9da;
        border-bottom-width: 2px;
        border-radius: 6px;
        background: #f8faf9;
        color: #466064;
        box-shadow: none;
        font-size: 0.68rem;
    }

    .serving-bon-input-wrap {
        position: relative;
    }

    .serving-bon-input-wrap > i {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: var(--serving-bon-accent);
        font-size: 1.12rem;
    }

    .serving-bon-input-wrap #numbon {
        height: 58px;
        padding-right: 52px;
        padding-left: 46px;
        border-width: 1.5px;
        border-radius: 10px;
        font-size: 1.05rem;
        text-transform: uppercase;
    }

    .serving-bon-clear {
        position: absolute;
        z-index: 3;
        top: 50%;
        right: 12px;
        display: grid;
        width: 32px;
        height: 32px;
        transform: translateY(-50%);
        place-items: center;
        border: 0;
        border-radius: 8px;
        background: #edf3f2;
        color: #71817f;
    }

    .serving-bon-page-heading {
        display: flex;
        min-height: 0;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 18px;
        padding: 0 0 18px;
        border-bottom: 1px solid var(--serving-bon-border);
        background: transparent;
    }

    .serving-bon-page-heading::after {
        display: none;
    }

    .serving-bon-page-heading > div {
        min-width: 0;
    }

    .serving-bon-page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 5px;
        color: var(--serving-bon-accent);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .serving-bon-page-title {
        margin: 0;
        color: var(--serving-bon-ink);
        font-size: clamp(1.55rem, 3vw, 2.15rem);
        font-weight: 730;
        letter-spacing: -0.035em;
    }

    .serving-bon-page-copy {
        max-width: 700px;
        margin: 5px 0 0;
        color: var(--serving-bon-muted);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .serving-bon-home-button {
        display: inline-flex;
        min-height: 40px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 13px;
        border: 1px solid #d5e5e1;
        border-radius: 8px;
        background: #fff;
        color: #345b57;
        font-size: 0.82rem;
        font-weight: 650;
        transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
    }

    .serving-bon-home-button:hover {
        border-color: var(--serving-bon-accent);
        background: var(--serving-bon-accent-soft);
        color: var(--serving-bon-accent-dark);
    }

    .serving-bon-workspace {
        display: grid;
        grid-template-columns: 1fr;
        align-items: stretch;
        gap: 20px;
    }

    .serving-bon-workflow-main {
        display: flex;
        align-items: stretch;
        min-width: 0;
    }

    .serving-bon-guide {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 20px;
        padding: 20px;
        border: 1px solid #dcebe6;
        border-left: 4px solid var(--serving-bon-accent);
        border-radius: 12px;
        background: #f0f7f4;
        color: var(--serving-bon-ink);
    }

    .serving-bon-guide-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .serving-bon-guide-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        margin: 0;
        place-items: center;
        border: 1px solid #cfe4dc;
        border-radius: 10px;
        background: #fff;
        color: var(--serving-bon-accent);
        font-size: 1.05rem;
    }

    .serving-bon-guide-eyebrow {
        display: block;
        margin-bottom: 3px;
        color: var(--serving-bon-accent);
        font-size: 0.63rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .serving-bon-guide h2 {
        margin: 0;
        color: var(--serving-bon-ink);
        font-size: 0.9rem;
        font-weight: 720;
    }

    .serving-bon-guide-copy {
        margin: 3px 0 0;
        color: var(--serving-bon-muted);
        font-size: 0.72rem;
        line-height: 1.4;
    }

    .serving-bon-guide-steps {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: serving-bon-step;
    }

    .serving-bon-guide-steps li {
        display: grid;
        grid-template-columns: 25px minmax(0, 1fr);
        align-items: start;
        gap: 9px;
        min-width: 0;
        padding: 0 0 12px;
        border-bottom: 1px solid #d6e5e0;
        counter-increment: serving-bon-step;
    }

    .serving-bon-guide-steps li:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .serving-bon-guide-steps li::before {
        display: grid;
        width: 25px;
        height: 25px;
        place-items: center;
        border: 1px solid #147d72;
        border-radius: 50%;
        background: #147d72;
        color: #fff;
        content: counter(serving-bon-step);
        font-size: 0.68rem;
        font-weight: 700;
    }

    .serving-bon-guide-steps h3 {
        margin: 1px 0 2px;
        color: var(--serving-bon-ink);
        font-size: 0.77rem;
        font-weight: 720;
    }

    .serving-bon-guide-steps p {
        margin: 0;
        color: var(--serving-bon-muted);
        font-size: 0.7rem;
        line-height: 1.4;
    }

    .serving-bon-form-hint {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
        margin-top: 24px;
        padding: 13px 15px;
        border: 1px solid #dcebe6;
        border-radius: 9px;
        background: var(--serving-bon-accent-soft);
        color: #45635f;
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

    .serving-bon-card {
        display: flex;
        width: 100%;
        height: 100%;
        flex: 1;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--serving-bon-border);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(25, 68, 61, 0.06);
    }

    .serving-bon-card .card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 330px;
        padding: clamp(24px, 4vw, 42px);
        background: linear-gradient(180deg, #fff 0%, #fbfdfc 100%);
    }

    .serving-bon-heading {
        display: flex;
        width: 100%;
        max-width: 560px;
        align-items: center;
        justify-content: center;
        gap: 13px;
        margin-bottom: 24px;
        padding: 0 0 0 14px;
        border-bottom: 0;
        border-left: 3px solid var(--serving-bon-accent);
    }

    .serving-bon-heading-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 10px;
        background: var(--serving-bon-accent-soft);
        color: var(--serving-bon-accent);
        font-size: 1.1rem;
    }

    .serving-bon-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: var(--serving-bon-accent);
        font-size: 0.66rem;
        font-weight: 750;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .serving-bon-heading .card-title {
        color: var(--serving-bon-ink);
        font-size: clamp(1.1rem, 1.8vw, 1.3rem);
        font-weight: 720;
        letter-spacing: -0.02em;
    }

    .serving-bon-form {
        width: 100%;
        max-width: 560px;
        margin: 0 auto;
        --bs-gutter-y: 1rem;
    }

    .serving-bon-form .form-label {
        display: block;
        margin-bottom: 7px;
        color: #375552;
        font-size: 0.84rem;
        font-weight: 700;
    }

    .serving-bon-form .form-label i {
        margin-right: 5px;
        color: var(--serving-bon-accent);
    }

    .serving-bon-form .form-control,
    .serving-bon-form .form-select {
        min-height: 48px;
        border: 1px solid #d4e2de;
        border-radius: 8px;
        background-color: #fff;
        color: var(--serving-bon-ink);
        font-size: 0.9rem;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .serving-bon-form #numbon {
        font-weight: 650;
        letter-spacing: 0.035em;
    }

    .serving-bon-form .form-control::placeholder {
        color: #899a97;
        font-weight: 400;
        letter-spacing: normal;
    }

    .serving-bon-form .form-control:focus,
    .serving-bon-form .form-select:focus {
        border-color: var(--serving-bon-accent);
        box-shadow: 0 0 0 3px rgba(20, 125, 114, 0.12);
    }

    .serving-bon-action {
        display: flex;
        width: 100%;
        justify-content: center;
    }

    .serving-bon-button {
        width: 100%;
        max-width: 220px;
        min-height: 48px;
        border: 1px solid var(--serving-bon-accent);
        border-radius: 8px;
        background: var(--serving-bon-accent);
        color: #fff;
        font-size: 0.88rem;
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
        border-color: #d4e2de;
        background: #f4f8f6;
        color: #345b57;
    }

    .serving-bon-button-secondary:hover,
    .serving-bon-button-secondary:focus-visible {
        border-color: #a9cec3;
        background: #e8f4f1;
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
        box-shadow: 0 18px 50px rgba(25, 68, 61, 0.16);
        color: var(--serving-bon-ink);
        text-align: center;
    }

    .serving-bon-loading-spinner {
        width: 42px;
        height: 42px;
        margin-bottom: 5px;
        border: 4px solid #d8ebe5;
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
            grid-template-columns: 1fr;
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
            gap: 12px;
            padding: 0 0 16px;
        }

        .serving-bon-counter-status {
            display: none;
        }

        .serving-bon-progress {
            justify-content: space-between;
        }

        .serving-bon-progress-step {
            min-width: 0;
        }

        .serving-bon-progress-step div {
            display: none;
        }

        .serving-bon-progress-line {
            margin: 0 8px;
        }

        .serving-bon-search-panel {
            padding: 18px;
        }

        .serving-bon-search-topline {
            align-items: flex-start;
            flex-direction: column;
        }

        .serving-bon-key-hint {
            display: none;
        }

        .serving-bon-guide {
            align-items: flex-start;
            flex-direction: column;
            gap: 14px;
            padding: 14px;
        }

        .serving-bon-card .card-body {
            padding: 20px 16px;
        }

        .serving-bon-heading {
            align-items: flex-start;
            margin-bottom: 19px;
            padding-left: 11px;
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

        $('#formVerificationBon').on('submit', function(e) {
            e.preventDefault();
            verification_bon_pharmacie();
        });

        $('#clearNumbon').on('click', function() {
            $('#numbon').val('').prop('disabled', false).focus();
            $('#boutons').show();
            $('#boutons_2').hide();
            $('#div_matricule').hide();
            $('#div_codpresta').hide();
            $('#div_retour').empty();
            $('#serving-bon-step-identify').addClass('is-active');
            $('#serving-bon-step-check, #serving-bon-step-deliver').removeClass('is-active');
        });

        $('#boutons button, #boutons_2 button').on('click', function() {
            $('#serving-bon-step-check').addClass('is-active');
        });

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
