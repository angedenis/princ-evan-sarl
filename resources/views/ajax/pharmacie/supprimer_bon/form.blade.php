<style>
    .delete-bon-page {
        --delete-bon-brand: #8f1d2c;
        --delete-bon-brand-dark: #61141e;
        --delete-bon-ink: #28252a;
        --delete-bon-muted: #77727a;
        --delete-bon-line: #eee5e6;
        color: var(--delete-bon-ink);
    }

    .delete-bon-page .delete-bon-breadcrumb {
        margin-bottom: 1rem;
    }

    .delete-bon-page .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        color: var(--delete-bon-muted);
        font-size: .84rem;
    }

    .delete-bon-page .breadcrumb a {
        color: var(--delete-bon-brand);
        font-weight: 700;
        text-decoration: none;
    }

    .delete-bon-page .breadcrumb a:hover {
        text-decoration: underline;
    }

    .delete-bon-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1.4rem 1.5rem;
        border-radius: 17px;
        background: linear-gradient(115deg, #302529, #64151f 58%, #9a2938);
        box-shadow: 0 12px 28px rgba(80, 19, 28, .15);
        color: #fff;
    }

    .delete-bon-hero__main {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
    }

    .delete-bon-hero__icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 15px;
        background: rgba(255, 255, 255, .1);
        color: #ffe2e5;
        font-size: 1.45rem;
    }

    .delete-bon-hero__eyebrow {
        display: block;
        margin-bottom: .2rem;
        color: #ffd5d9;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .delete-bon-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 2.4vw, 1.8rem);
        font-weight: 750;
        letter-spacing: -.025em;
    }

    .delete-bon-hero p {
        margin: .25rem 0 0;
        color: rgba(255, 255, 255, .76);
        font-size: .9rem;
    }

    .delete-bon-hero__badge {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .6rem .8rem;
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 999px;
        background: rgba(255, 255, 255, .09);
        color: #fff;
        font-size: .8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .delete-bon-notice {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
        margin-bottom: 1.15rem;
        padding: .9rem 1rem;
        border: 1px solid #f0dfc0;
        border-left: 4px solid #c58a27;
        border-radius: 12px;
        background: #fffaf0;
        color: #72531d;
    }

    .delete-bon-notice > i {
        margin-top: .1rem;
        color: #b17a1d;
        font-size: 1.2rem;
    }

    .delete-bon-notice strong {
        display: block;
        margin-bottom: .15rem;
        color: #584116;
        font-size: .9rem;
    }

    .delete-bon-notice p {
        margin: 0;
        font-size: .84rem;
        line-height: 1.5;
    }

    .delete-bon-card,
    .delete-bon-guide {
        height: 100%;
        border: 1px solid var(--delete-bon-line);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(48, 16, 20, .06);
    }

    .delete-bon-card {
        overflow: hidden;
    }

    .delete-bon-card__heading {
        display: flex;
        align-items: center;
        gap: .7rem;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid var(--delete-bon-line);
        background: linear-gradient(100deg, #fff8f8, #fff);
    }

    .delete-bon-card__icon,
    .delete-bon-guide__icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 11px;
        background: #fff0f1;
        color: var(--delete-bon-brand);
        font-size: 1.1rem;
    }

    .delete-bon-card__heading h2,
    .delete-bon-guide h2 {
        margin: 0;
        color: var(--delete-bon-ink);
        font-size: .98rem;
        font-weight: 750;
    }

    .delete-bon-card__heading p,
    .delete-bon-guide__intro {
        margin: .15rem 0 0;
        color: var(--delete-bon-muted);
        font-size: .8rem;
    }

    .delete-bon-card__body {
        padding: 1.25rem 1.15rem;
    }

    .delete-bon-field {
        margin-bottom: 1rem;
    }

    .delete-bon-field label {
        display: block;
        margin-bottom: .45rem;
        color: #403b41;
        font-size: .86rem;
        font-weight: 750;
    }

    .delete-bon-field label i {
        margin-right: .25rem;
        color: var(--delete-bon-brand);
    }

    .delete-bon-input-wrap {
        position: relative;
    }

    .delete-bon-input-wrap > i {
        position: absolute;
        top: 50%;
        left: .9rem;
        z-index: 2;
        color: #9a8588;
        font-size: 1.1rem;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .delete-bon-page .delete-bon-input {
        min-height: 50px;
        padding: .7rem .85rem .7rem 2.7rem;
        border: 1px solid #e6dcdd;
        border-radius: 10px;
        background: #fff;
        color: var(--delete-bon-ink);
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: .035em;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .delete-bon-page .delete-bon-input:focus {
        border-color: var(--delete-bon-brand);
        box-shadow: 0 0 0 3px rgba(143, 29, 44, .1);
        outline: 0;
    }

    .delete-bon-field__hint {
        display: block;
        margin-top: .4rem;
        color: var(--delete-bon-muted);
        font-size: .76rem;
    }

    .delete-bon-actions {
        margin-top: 1.25rem;
    }

    .delete-bon-page .delete-bon-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        width: 100%;
        min-height: 48px;
        border: 0;
        border-radius: 10px;
        background: var(--delete-bon-brand);
        box-shadow: 0 6px 14px rgba(143, 29, 44, .18);
        font-weight: 750;
        transition: background .16s ease, box-shadow .16s ease, transform .16s ease;
    }

    .delete-bon-page .delete-bon-submit:hover {
        transform: translateY(-1px);
        background: var(--delete-bon-brand-dark);
        box-shadow: 0 8px 18px rgba(143, 29, 44, .24);
    }

    .delete-bon-guide {
        padding: 1.15rem;
    }

    .delete-bon-guide__heading {
        display: flex;
        align-items: center;
        gap: .7rem;
        margin-bottom: 1rem;
    }

    .delete-bon-guide__steps {
        display: grid;
        gap: .7rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .delete-bon-guide__step {
        display: flex;
        align-items: flex-start;
        gap: .7rem;
        padding: .75rem;
        border: 1px solid #f0e9e9;
        border-radius: 11px;
        background: #fffafa;
    }

    .delete-bon-guide__number {
        display: grid;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        place-items: center;
        border-radius: 9px;
        background: var(--delete-bon-brand);
        color: #fff;
        font-size: .7rem;
        font-weight: 800;
    }

    .delete-bon-guide__step h3 {
        margin: .05rem 0 .2rem;
        color: var(--delete-bon-ink);
        font-size: .82rem;
        font-weight: 750;
    }

    .delete-bon-guide__step p {
        margin: 0;
        color: var(--delete-bon-muted);
        font-size: .76rem;
        line-height: 1.45;
    }

    @media (max-width: 767.98px) {
        .delete-bon-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 1.1rem;
        }

        .delete-bon-hero__badge {
            margin-left: 3.25rem;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y delete-bon-page">
    {{-- <nav class="delete-bon-breadcrumb" aria-label="Fil d’Ariane">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a onclick="appelle_page('accueil')" style="cursor: pointer;">
                    <i class="tf-icons ti ti-home" aria-hidden="true"></i> Accueil
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <i class="menu-icon tf-icons ti ti-trash" aria-hidden="true"></i> {{ @$bandeau }}
            </li>
        </ol>
    </nav> --}}

    <header class="delete-bon-hero">
        <div class="delete-bon-hero__main">
            <div class="delete-bon-hero__icon" aria-hidden="true">
                <i class="ti ti-trash"></i>
            </div>
            <div>
                <span class="delete-bon-hero__eyebrow">Pharmacie · Gestion des bons</span>
                <h1>Supprimer un bon</h1>
                <p>Identifiez le bon à retirer de la liste active.</p>
            </div>
        </div>
        <span class="delete-bon-hero__badge">
            <i class="ti ti-shield-exclamation" aria-hidden="true"></i> Confirmation requise
        </span>
    </header>

    <aside class="delete-bon-notice" role="note">
        <i class="ti ti-info-circle" aria-hidden="true"></i>
        <div>
            <strong>Vérifiez le numéro avant de poursuivre.</strong>
            <p>Le bon supprimé sera déplacé vers la liste des bons supprimés, où il pourra être restauré.</p>
        </div>
    </aside>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <section class="delete-bon-card" aria-labelledby="delete-bon-form-title">
                <div class="delete-bon-card__heading">
                    <span class="delete-bon-card__icon" aria-hidden="true"><i class="ti ti-file-search"></i></span>
                    <div>
                        <h2 id="delete-bon-form-title">Identifier le bon</h2>
                        <p>La suppression ne sera lancée qu’après votre confirmation.</p>
                    </div>
                </div>
                <div class="delete-bon-card__body">
                    <form id="formSuppressionBon">
                        <div class="delete-bon-field">
                            <label for="numbon">
                                <i class="tf-icons ti ti-barcode" aria-hidden="true"></i>
                                Numéro du bon <span class="text-danger">*</span>
                            </label>
                            <div class="delete-bon-input-wrap">
                                <i class="ti ti-file-text" aria-hidden="true"></i>
                                <input
                                    type="text"
                                    class="form-control delete-bon-input"
                                    id="numbon"
                                    placeholder="Ex. BC0001"
                                    autocomplete="off"
                                    aria-describedby="numbon-hint"
                                    onkeypress="return activate_number(event);">
                            </div>
                            <small id="numbon-hint" class="delete-bon-field__hint">
                                Saisissez le numéro du bon à supprimer.
                            </small>
                        </div>

                        <div class="delete-bon-field" id="div_matricule" style="display: none;">
                            <label for="matriculeSaisi">
                                <i class="tf-icons ti ti-id" aria-hidden="true"></i> Matricule du malade
                            </label>
                            <div class="delete-bon-input-wrap">
                                <i class="ti ti-user" aria-hidden="true"></i>
                                <input
                                    type="text"
                                    class="form-control delete-bon-input"
                                    id="matriculeSaisi"
                                    placeholder="Saisir le matricule">
                            </div>
                        </div>

                        <div id="boutons" class="delete-bon-actions">
                            <button
                                type="button"
                                onclick="suppression_bon_pharmacie_formulaire();"
                                class="btn btn-danger waves-effect waves-light delete-bon-submit">
                                <i class="tf-icons ti ti-trash" aria-hidden="true"></i>
                                Supprimer le bon
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <aside class="delete-bon-guide" aria-labelledby="delete-bon-guide-title">
                <div class="delete-bon-guide__heading">
                    <span class="delete-bon-guide__icon" aria-hidden="true"><i class="ti ti-list-check"></i></span>
                    <div>
                        <h2 id="delete-bon-guide-title">Comment procéder ?</h2>
                        <p class="delete-bon-guide__intro">Un parcours simple en trois étapes.</p>
                    </div>
                </div>
                <ol class="delete-bon-guide__steps">
                    <li class="delete-bon-guide__step">
                        <span class="delete-bon-guide__number">01</span>
                        <div>
                            <h3>Saisir le numéro</h3>
                            <p>Entrez le numéro exact du bon concerné.</p>
                        </div>
                    </li>
                    <li class="delete-bon-guide__step">
                        <span class="delete-bon-guide__number">02</span>
                        <div>
                            <h3>Vérifier la demande</h3>
                            <p>Contrôlez le numéro avant de lancer l’opération.</p>
                        </div>
                    </li>
                    <li class="delete-bon-guide__step">
                        <span class="delete-bon-guide__number">03</span>
                        <div>
                            <h3>Confirmer la suppression</h3>
                            <p>Validez dans la fenêtre de confirmation pour déplacer le bon vers les archives.</p>
                        </div>
                    </li>
                </ol>
            </aside>
        </div>
    </div>

    <div id="div_retour" class="col-12 mt-4"></div>
</div>

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function() {
        $('#numbon').focus();
        $('#div_matricule').hide();

        $('#matriculeSaisi').on('input', function() {
            $(this).val($(this).val().toUpperCase());
        });

        $('#numbon').on('input', function() {
            var texteFiltre = $(this).val().replace(/[^a-zA-Z0-9]/g, '');
            $(this).val(texteFiltre.toUpperCase());
        });

        $('#numbon').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                suppression_bon_pharmacie_formulaire();
            }
        });
    });
</script>
