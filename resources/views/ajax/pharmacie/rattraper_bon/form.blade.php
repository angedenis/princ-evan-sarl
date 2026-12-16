<div class="container-xxl flex-grow-1 container-p-y rattrapage-bon-page">
    {{-- <nav class="rattrapage-breadcrumb" aria-label="Fil d'Ariane">
        <a onclick="appelle_page('accueil')" role="button">
            <i class="tf-icons ti ti-home" aria-hidden="true"></i> Accueil
        </a>
        <span aria-hidden="true">/</span>
        <span class="rattrapage-breadcrumb-current">
            <i class="menu-icon tf-icons ti ti-reload" aria-hidden="true"></i> {{ @$bandeau }}
        </span>
    </nav> --}}

    <header class="rattrapage-hero">
        <span class="rattrapage-hero-icon" aria-hidden="true"><i class="ti ti-receipt-refund"></i></span>
        <div class="rattrapage-hero-copy">
            <span class="rattrapage-hero-eyebrow">Pharmacie · Régularisation</span>
            <h1>Rattrapage de bon</h1>
            <p>Saisissez les informations du bon et du ticket de caisse pour lancer la vérification.</p>
        </div>
        <div class="rattrapage-hero-step">
            <span>01</span>
            <small>Vérification</small>
        </div>
    </header>

    <div class="rattrapage-workspace">
        <section class="card rattrapage-form-card" aria-labelledby="rattrapageFormTitle">
            <div class="rattrapage-form-heading">
                <span class="rattrapage-form-step" aria-hidden="true">1</span>
                <div>
                    <span class="rattrapage-form-eyebrow">Informations requises</span>
                    <h2 id="rattrapageFormTitle">Détails du bon</h2>
                    <p>Les champs marqués d’un astérisque sont obligatoires.</p>
                </div>
            </div>

            <div class="card-body rattrapage-form-body">
                <form id="formRattrapeageBon" class="row g-4">
                    <div class="col-12 col-md-6 rattrapage-field">
                        <label for="numbon" class="rattrapage-label">
                            <span class="rattrapage-label-icon"><i class="ti ti-barcode" aria-hidden="true"></i></span>
                            Numéro du bon <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="numbon" placeholder="Ex. : 123456789" onkeypress="return activate_number(event);">
                        <small>Le numéro sera automatiquement converti en majuscules.</small>
                    </div>

                    <div class="col-12 col-md-6 rattrapage-field">
                        <label for="date_caisse" class="rattrapage-label">
                            <span class="rattrapage-label-icon"><i class="ti ti-calendar-event" aria-hidden="true"></i></span>
                            Date du ticket de caisse <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control form-control-lg" id="date_caisse">
                        <small>Indiquez la date figurant sur le ticket.</small>
                    </div>

                    <div class="col-12 col-md-6 rattrapage-field" id="div_matricule" style="display: none;">
                        <label for="matriculeSaisi" class="rattrapage-label">
                            <span class="rattrapage-label-icon"><i class="ti ti-id" aria-hidden="true"></i></span>
                            Matricule du patient
                        </label>
                        <input type="text" class="form-control form-control-lg" id="matriculeSaisi" placeholder="Saisir le matricule">
                    </div>

                    <div class="col-12 col-md-6 rattrapage-field" id="div_codpresta" style="display: none;">
                        <label for="codePrestaSaisi" class="rattrapage-label">
                            <span class="rattrapage-label-icon"><i class="ti ti-building-hospital" aria-hidden="true"></i></span>
                            Centre prestataire
                        </label>
                        <select id="codePrestaSaisi" class="select2 form-select form-select-lg" data-allow-clear="true">
                            <option value="">Rechercher un centre...</option>
                            @foreach($donnees_presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 rattrapage-actions">
                        <div id="boutons" class="rattrapage-action">
                            <button type="button" onclick="verification_bon_pharmacie();" class="btn btn-lg rattrapage-primary-button">
                                <i class="ti ti-search" aria-hidden="true"></i> Vérifier le bon
                            </button>
                        </div>
                        <div id="boutons_2" class="rattrapage-action" style="display: none;">
                            <button type="button" onclick="verification_bon_manuel();" class="btn btn-lg rattrapage-manual-button">
                                <i class="ti ti-edit" aria-hidden="true"></i> Vérification manuelle
                            </button>
                        </div>
                    </div>

                    <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                    <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                </form>
            </div>
        </section>

        <aside class="rattrapage-guide" aria-labelledby="rattrapageGuideTitle">
            <div class="rattrapage-guide-heading">
                <span class="rattrapage-guide-icon" aria-hidden="true"><i class="ti ti-list-check"></i></span>
                <div>
                    <span class="rattrapage-guide-eyebrow">Mode opératoire</span>
                    <h2 id="rattrapageGuideTitle">Guide du rattrapage</h2>
                </div>
            </div>
            <p class="rattrapage-guide-intro">Suivez ces étapes pour soumettre le bon à vérification.</p>
            <ol class="rattrapage-guide-steps">
                <li>
                    <span class="rattrapage-guide-number">01</span>
                    <div>
                        <h3>Renseigner les informations</h3>
                        <p>Saisissez le numéro du bon et la date indiquée sur le ticket de caisse.</p>
                    </div>
                </li>
                <li>
                    <span class="rattrapage-guide-number">02</span>
                    <div>
                        <h3>Lancer la vérification</h3>
                        <p>Cliquez sur « Vérifier le bon » pour contrôler les informations saisies.</p>
                    </div>
                </li>
                <li>
                    <span class="rattrapage-guide-number">03</span>
                    <div>
                        <h3>Compléter si nécessaire</h3>
                        <p>Si des champs supplémentaires apparaissent, renseignez-les puis lancez la vérification manuelle.</p>
                    </div>
                </li>
            </ol>
        </aside>
    </div>

    <div id="div_retour" class="rattrapage-result"></div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<style>
    .rattrapage-bon-page {
        --rattrapage-brand: #8f1d2c;
        --rattrapage-brand-dark: #61141e;
        --rattrapage-brand-soft: #fff0f1;
        --rattrapage-ink: #31292a;
        --rattrapage-muted: #817577;
        --rattrapage-border: #efdfdf;
    }

    .rattrapage-breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 18px;
        color: #a89b9c;
        font-size: 0.8rem;
    }

    .rattrapage-breadcrumb a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--rattrapage-brand);
        cursor: pointer;
        font-weight: 650;
        text-decoration: none;
    }

    .rattrapage-breadcrumb-current {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #635658;
        font-weight: 650;
    }

    .rattrapage-hero {
        position: relative;
        display: flex;
        align-items: center;
        gap: 18px;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 23px 26px;
        border-radius: 17px;
        background: linear-gradient(112deg, #302529 0%, #64151f 58%, #9a2938 100%);
        box-shadow: 0 12px 25px rgba(80, 19, 28, 0.16);
        color: #fff;
    }

    .rattrapage-hero::after {
        position: absolute;
        top: -105px;
        right: 110px;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255, 255, 255, 0.04), 0 0 0 52px rgba(255, 255, 255, 0.025);
        content: "";
        pointer-events: none;
    }

    .rattrapage-hero-icon,
    .rattrapage-hero-copy,
    .rattrapage-hero-step {
        position: relative;
        z-index: 1;
    }

    .rattrapage-hero-icon {
        display: grid;
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.13);
        font-size: 29px;
    }

    .rattrapage-hero-copy {
        min-width: 0;
        flex: 1;
    }

    .rattrapage-hero-eyebrow {
        color: #ffd5d9;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .rattrapage-hero h1 {
        margin: 3px 0 4px;
        color: #fff;
        font-size: 1.45rem;
        font-weight: 750;
    }

    .rattrapage-hero p {
        margin: 0;
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.84rem;
    }

    .rattrapage-hero-step {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 8px 11px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
    }

    .rattrapage-hero-step span {
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border-radius: 8px;
        background: #fff;
        color: var(--rattrapage-brand);
        font-size: 0.75rem;
        font-weight: 800;
    }

    .rattrapage-hero-step small {
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .rattrapage-workspace {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(260px, 0.78fr);
        align-items: stretch;
        gap: 18px;
    }

    .rattrapage-form-card {
        overflow: hidden;
        border: 1px solid var(--rattrapage-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(64, 34, 36, 0.06);
    }

    .rattrapage-form-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px 24px;
        border-bottom: 1px solid #f1e7e7;
        background: linear-gradient(100deg, #fff8f8 0%, #fff 75%);
    }

    .rattrapage-form-step {
        display: grid;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        place-items: center;
        border-radius: 12px;
        background: var(--rattrapage-brand-soft);
        color: var(--rattrapage-brand);
        font-size: 1rem;
        font-weight: 800;
    }

    .rattrapage-form-eyebrow {
        color: var(--rattrapage-brand);
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .rattrapage-form-heading h2 {
        margin: 2px 0;
        color: var(--rattrapage-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .rattrapage-form-heading p {
        margin: 0;
        color: var(--rattrapage-muted);
        font-size: 0.75rem;
    }

    .rattrapage-form-body {
        padding: 23px 24px 24px;
    }

    .rattrapage-field {
        min-width: 0;
    }

    .rattrapage-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: #4a3c3e;
        font-size: 0.84rem;
        font-weight: 700;
    }

    .rattrapage-label-icon {
        display: grid;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        place-items: center;
        border-radius: 8px;
        background: var(--rattrapage-brand-soft);
        color: var(--rattrapage-brand);
        font-size: 16px;
    }

    .rattrapage-field .form-control,
    .rattrapage-field .form-select {
        min-height: 48px;
        border: 1px solid #e6dada;
        border-radius: 9px;
        background-color: #fff;
        color: var(--rattrapage-ink);
        font-size: 0.9rem;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .rattrapage-field .form-control::placeholder {
        color: #ab9fa0;
    }

    .rattrapage-field .form-control:focus,
    .rattrapage-field .form-select:focus {
        border-color: var(--rattrapage-brand);
        box-shadow: 0 0 0 3px rgba(143, 29, 44, 0.1);
    }

    .rattrapage-field > small {
        display: block;
        margin-top: 6px;
        color: #928587;
        font-size: 0.7rem;
    }

    .rattrapage-actions {
        display: flex;
        gap: 12px;
        margin-top: 4px;
        padding-top: 17px;
        border-top: 1px solid #f1e7e7;
    }

    .rattrapage-action {
        flex: 1 1 0;
        min-width: 0;
    }

    .rattrapage-action .btn {
        display: inline-flex;
        width: 100%;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 9px;
        font-size: 0.87rem;
        font-weight: 750;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .rattrapage-primary-button {
        border: 1px solid var(--rattrapage-brand);
        background: linear-gradient(135deg, #8f1d2c 0%, #61141e 100%);
        box-shadow: 0 5px 13px rgba(143, 29, 44, 0.18);
        color: #fff;
    }

    .rattrapage-primary-button:hover,
    .rattrapage-primary-button:focus {
        background: #53131c;
        color: #fff;
        transform: translateY(-1px);
    }

    .rattrapage-manual-button {
        border: 1px solid var(--rattrapage-brand);
        background: #fff;
        color: var(--rattrapage-brand);
    }

    .rattrapage-manual-button:hover,
    .rattrapage-manual-button:focus {
        background: var(--rattrapage-brand-soft);
        color: var(--rattrapage-brand-dark);
    }

    .rattrapage-guide {
        height: 100%;
        padding: 20px;
        border: 1px solid var(--rattrapage-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(64, 34, 36, 0.06);
    }

    .rattrapage-guide-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .rattrapage-guide-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 11px;
        background: var(--rattrapage-brand-soft);
        color: var(--rattrapage-brand);
        font-size: 19px;
    }

    .rattrapage-guide-eyebrow {
        display: block;
        margin-bottom: 3px;
        color: var(--rattrapage-brand);
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .rattrapage-guide h2 {
        margin: 0;
        color: var(--rattrapage-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .rattrapage-guide-intro {
        margin: 12px 0 16px;
        color: var(--rattrapage-muted);
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .rattrapage-guide-steps {
        display: grid;
        gap: 13px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .rattrapage-guide-steps li {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        align-items: start;
        gap: 10px;
        padding: 10px;
        border: 1px solid #f0e9e9;
        border-radius: 11px;
        background: #fffafa;
    }

    .rattrapage-guide-number {
        display: grid;
        width: 29px;
        height: 29px;
        place-items: center;
        border-radius: 9px;
        background: var(--rattrapage-brand);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 800;
    }

    .rattrapage-guide-steps h3 {
        margin: 2px 0 4px;
        color: var(--rattrapage-ink);
        font-size: 0.8rem;
        font-weight: 750;
    }

    .rattrapage-guide-steps p {
        margin: 0;
        color: var(--rattrapage-muted);
        font-size: 0.73rem;
        line-height: 1.5;
    }

    .rattrapage-result {
        margin-top: 18px;
    }

    .rattrapage-bon-page .serving-bon-loading {
        position: fixed;
        z-index: 1090;
        display: grid;
        inset: 0;
        place-items: center;
        padding: 20px;
        background: rgba(25, 34, 43, 0.34);
        backdrop-filter: blur(3px);
    }

    .rattrapage-bon-page .serving-bon-loading-card {
        display: grid;
        min-width: 230px;
        justify-items: center;
        gap: 8px;
        padding: 26px 32px;
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(24, 38, 50, 0.2);
        color: var(--rattrapage-ink);
        text-align: center;
    }

    .rattrapage-bon-page .serving-bon-loading-spinner {
        width: 42px;
        height: 42px;
        margin-bottom: 5px;
        border: 4px solid #f3dfe0;
        border-top-color: var(--rattrapage-brand);
        border-radius: 50%;
        animation: rattrapage-bon-spin 0.8s linear infinite;
    }

    .rattrapage-bon-page .serving-bon-loading-card strong {
        font-size: 0.96rem;
    }

    .rattrapage-bon-page .serving-bon-loading-card span:last-child {
        color: var(--rattrapage-muted);
        font-size: 0.8rem;
    }

    @keyframes rattrapage-bon-spin {
        to { transform: rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .rattrapage-bon-page .serving-bon-loading-spinner {
            animation: none;
        }
    }

    @media (max-width: 900px) {
        .rattrapage-workspace {
            grid-template-columns: 1fr;
        }
    }

    .rattrapage-result .card {
        overflow: hidden;
        border: 1px solid var(--rattrapage-border);
        border-radius: 12px;
        box-shadow: 0 5px 16px rgba(64, 34, 36, 0.05);
    }

    @media (max-width: 575.98px) {
        .rattrapage-bon-page {
            padding-right: 14px;
            padding-left: 14px;
        }

        .rattrapage-hero {
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 13px;
            padding: 18px;
            border-radius: 14px;
        }

        .rattrapage-hero-icon {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            border-radius: 13px;
            font-size: 24px;
        }

        .rattrapage-hero-copy {
            flex-basis: calc(100% - 60px);
        }

        .rattrapage-hero h1 {
            font-size: 1.17rem;
        }

        .rattrapage-hero p {
            font-size: 0.76rem;
        }

        .rattrapage-hero-step {
            margin-left: 59px;
        }

        .rattrapage-form-heading,
        .rattrapage-form-body {
            padding-right: 16px;
            padding-left: 16px;
        }

        .rattrapage-actions {
            flex-direction: column;
        }
    }
</style>

<script>
    $(document).ready(function(){
        $('#numbon').focus();

        $('#div_matricule').hide();
        $('#div_codpresta').hide();
        $('#boutons_2').hide();

        $('#matriculeSaisi').on('input', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        $('#numbon').on('input', function() {
            var texte = $(this).val();
            var texteFiltre = texte.replace(/[^a-zA-Z0-9]/g, '');
            $(this).val(texteFiltre.toUpperCase());
        });

        $('#numbon').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                verification_bon_pharmacie();
            }
        });

        $('#codePrestaSaisi').select2({
            placeholder: 'Rechercher un centre...',
            allowClear: true,
            width: '100%'
        });
    });
</script>
