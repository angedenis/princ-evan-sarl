<div class="container-xxl flex-grow-1 container-p-y modifier-bon-page">
    <header class="modifier-bon-page-heading">
        <div>
            <span class="modifier-bon-page-eyebrow"><i class="ti ti-edit" aria-hidden="true"></i> {{@$bandeau}}</span>
            <h1 class="modifier-bon-page-title">Modifier un bon de remboursement</h1>
            <p class="modifier-bon-page-copy">Recherchez le bon à corriger, puis vérifiez ses informations avant de poursuivre.</p>
        </div>
        {{-- <button type="button" class="modifier-bon-home-button" onclick="appelle_page('accueil')">
            <i class="ti ti-arrow-left" aria-hidden="true"></i> Retour à l’accueil
        </button> --}}
    </header>

    <div class="modifier-bon-workspace">
        <aside class="modifier-bon-guide" aria-labelledby="modifierBonGuideTitle">
            <span class="modifier-bon-guide-icon"><i class="ti ti-list-check" aria-hidden="true"></i></span>
            <span class="modifier-bon-guide-eyebrow">Mode opératoire</span>
            <h2 id="modifierBonGuideTitle">Modifier un bon</h2>
            <p>Suivez ces étapes pour retrouver le bon à mettre à jour.</p>
            <ol>
                <li><div><h3>Saisissez le numéro</h3><p>Entrez le numéro sans la lettre « A » finale.</p></div></li>
                <li><div><h3>Lancez la vérification</h3><p>Le système contrôle le bon et affiche les informations associées.</p></div></li>
                <li><div><h3>Vérifiez les données</h3><p>Contrôlez les produits et les montants avant d’enregistrer la modification.</p></div></li>
            </ol>
        </aside>
        <section class="card modifier-bon-card">
            <div class="card-body">
                <div class="modifier-bon-section-heading">
                    <span class="modifier-bon-section-icon"><i class="ti ti-search" aria-hidden="true"></i></span>
                    <div>
                        <span>Pharmacie · Vérification</span>
                        <h2>Rechercher le bon à modifier</h2>
                    </div>
                </div>

                <form id="formModificationBon" class="row g-3 modifier-bon-form">
                    <div class="col-12">
                        <label for="numbon" class="form-label">
                            <i class="ti ti-barcode" aria-hidden="true"></i> Numéro du bon <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="numbon" value="{{ $numero_bon_modification ?? '' }}" placeholder="Sans le « A » à la fin" autocomplete="off" onkeypress="return activate_number(event);">
                    </div>

                    <div id="boutons" class="col-12">
                        <button type="button" onclick="verification_bon_modification();" class="btn btn-lg modifier-bon-verify-button">
                            <i class="ti ti-search" aria-hidden="true"></i> Vérifier le bon
                        </button>
                    </div>

                    <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                    <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                </form>

                {{-- <div class="alert modifier-bon-note modifier-bon-format-note" role="note">
                    <span class="modifier-bon-note-icon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></span>
                    <div>
                        <strong>Vérifiez le format du numéro</strong>
                        <p>Saisissez le numéro sans le « A » final. Exemples corrects : <b>BC0001</b>. N’ajoutez pas le « A » (ex. : BC0001A).</p>
                    </div>
                </div> --}}
            </div>
        </section>
    </div>

    <div id="div_retour" class="modifier-bon-result"></div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<style>
    .modifier-bon-page {
        --modifier-brand: #c17a22;
        --modifier-brand-dark: #9a5d19;
        --modifier-ink: #22364d;
        --modifier-muted: #6f7e8d;
        --modifier-border: #d7dde3;
        max-width: 1280px;
        padding-top: 26px;
    }

    .modifier-bon-page-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
        padding: 0 0 18px;
        border-bottom: 1px solid var(--modifier-border);
    }

    .modifier-bon-page-heading::after {
        display: none;
    }

    .modifier-bon-page-heading > div {
        min-width: 0;
    }

    .modifier-bon-page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: var(--modifier-brand-dark);
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .modifier-bon-page-title {
        margin: 0;
        color: var(--modifier-ink);
        font-size: clamp(1.7rem, 3.8vw, 2.5rem);
        font-weight: 750;
        letter-spacing: -0.04em;
    }

    .modifier-bon-page-copy {
        max-width: 620px;
        margin: 7px 0 0;
        color: var(--modifier-muted);
        font-size: 0.92rem;
        line-height: 1.5;
    }

    .modifier-bon-home-button {
        display: inline-flex;
        min-height: 42px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 14px;
        border: 1px solid var(--modifier-border);
        border-radius: 5px;
        background: #fff;
        color: var(--modifier-ink);
        font-size: 0.86rem;
        font-weight: 650;
        text-decoration: none;
    }

    .modifier-bon-home-button:hover {
        border-color: var(--modifier-brand);
        background: #faf4e9;
        color: var(--modifier-brand-dark);
    }

    .modifier-bon-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 18px;
        padding: 15px 17px;
        border: 1px solid #e7d5ba;
        /* border-left: 4px solid var(--modifier-brand); */
        border-radius: 5px;
        background: #faf4e9;
        color: var(--modifier-ink);
    }

    .modifier-bon-note-icon {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 5px;
        background: #f3e7d5;
        color: var(--modifier-brand-dark);
        font-size: 19px;
    }

    .modifier-bon-note strong {
        display: block;
        margin: 1px 0 4px;
        color: var(--modifier-ink);
        font-size: 0.88rem;
    }

    .modifier-bon-note p {
        margin: 0;
        color: #665438;
        font-size: 0.79rem;
        line-height: 1.55;
    }

    .modifier-bon-workspace {
        display: grid;
        grid-template-columns: minmax(280px, 0.85fr) minmax(0, 1.75fr);
        align-items: stretch;
        gap: 20px;
    }

    .modifier-bon-card {
        display: flex;
        min-width: 0;
        height: 100%;
        border: 1px solid var(--modifier-border);
        /* border-top: 4px solid var(--modifier-brand); */
        border-radius: 7px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(23, 39, 58, 0.06);
    }

    .modifier-bon-card .card-body {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: clamp(22px, 4vw, 38px);
    }

    .modifier-bon-format-note {
        width: 100%;
        max-width: 560px;
        margin: 22px auto 0;
    }

    .modifier-bon-section-heading {
        display: flex;
        width: 100%;
        max-width: 560px;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin: 0 auto 24px;
    }

    .modifier-bon-section-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 5px;
        background: #f3e7d5;
        color: var(--modifier-brand-dark);
        font-size: 20px;
    }

    .modifier-bon-section-heading span:not(.modifier-bon-section-icon) {
        color: var(--modifier-brand-dark);
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .modifier-bon-section-heading h2 {
        margin: 2px 0 0;
        color: var(--modifier-ink);
        font-size: 1.05rem;
        font-weight: 750;
    }

    .modifier-bon-form {
        width: 100%;
        max-width: 560px;
        margin: 0 auto;
    }

    .modifier-bon-form .form-label {
        margin-bottom: 8px;
        color: var(--modifier-ink);
        font-size: 0.85rem;
        font-weight: 700;
    }

    .modifier-bon-form .form-label i {
        margin-right: 5px;
        color: var(--modifier-brand-dark);
    }

    .modifier-bon-form .form-control {
        min-height: 48px;
        border-color: #cbd3dc;
        border-radius: 5px;
        color: var(--modifier-ink);
    }

    .modifier-bon-form .form-control:focus {
        border-color: var(--modifier-brand);
        box-shadow: 0 0 0 3px rgba(193, 122, 34, 0.14);
    }

    .modifier-bon-form #boutons {
        display: flex;
        justify-content: center;
    }

    .modifier-bon-verify-button {
        display: inline-flex;
        width: min(100%, 230px);
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--modifier-ink);
        border-radius: 5px;
        background: var(--modifier-ink);
        box-shadow: none;
        color: #fff;
        font-size: 0.88rem;
        font-weight: 750;
    }

    .modifier-bon-verify-button:hover,
    .modifier-bon-verify-button:focus {
        border-color: var(--modifier-brand);
        background: var(--modifier-brand);
        color: #17283b;
    }

    .modifier-bon-guide {
        align-self: stretch;
        padding: 24px;
        border: 1px solid var(--modifier-border);
        border-left: 4px solid var(--modifier-brand);
        border-radius: 7px;
        background: #f4f5f5;
        color: var(--modifier-ink);
    }

    .modifier-bon-guide-icon {
        display: grid;
        width: 42px;
        height: 42px;
        margin-bottom: 13px;
        place-items: center;
        border: 1px solid #e7d5ba;
        border-radius: 5px;
        background: #faf4e9;
        color: var(--modifier-brand-dark);
        font-size: 19px;
    }

    .modifier-bon-guide-eyebrow {
        display: block;
        margin-bottom: 6px;
        color: var(--modifier-brand-dark);
        font-size: 0.67rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .modifier-bon-guide h2 {
        margin: 0;
        color: var(--modifier-ink);
        font-size: 1.05rem;
        font-weight: 750;
    }

    .modifier-bon-guide > p {
        margin: 7px 0 18px;
        color: var(--modifier-muted);
        font-size: 0.77rem;
        line-height: 1.55;
    }

    .modifier-bon-guide ol {
        display: grid;
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: modifier-bon-step;
    }

    .modifier-bon-guide li {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        align-items: start;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #d7dde3;
        counter-increment: modifier-bon-step;
    }

    .modifier-bon-guide li:first-child {
        padding-top: 0;
    }

    .modifier-bon-guide li:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .modifier-bon-guide li::before {
        display: grid;
        width: 27px;
        height: 27px;
        place-items: center;
        border: 1px solid var(--modifier-ink);
        border-radius: 5px;
        background: var(--modifier-ink);
        color: #f1bd72;
        content: counter(modifier-bon-step);
        font-size: 0.72rem;
        font-weight: 750;
    }

    .modifier-bon-guide h3 {
        margin: 1px 0 4px;
        color: var(--modifier-ink);
        font-size: 0.81rem;
        font-weight: 750;
    }

    .modifier-bon-guide li p {
        margin: 0;
        color: var(--modifier-muted);
        font-size: 0.74rem;
        line-height: 1.5;
    }

    .modifier-bon-result {
        margin-top: 18px;
    }

    .modifier-bon-page .serving-bon-loading {
        position: fixed;
        z-index: 1090;
        display: grid;
        inset: 0;
        place-items: center;
        padding: 20px;
        background: rgba(25, 34, 43, 0.34);
        backdrop-filter: blur(3px);
    }

    .modifier-bon-page .serving-bon-loading-card {
        display: grid;
        min-width: 230px;
        justify-items: center;
        gap: 8px;
        padding: 26px 32px;
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(24, 38, 50, 0.2);
        color: var(--modifier-ink);
        text-align: center;
    }

    .modifier-bon-page .serving-bon-loading-spinner {
        width: 42px;
        height: 42px;
        margin-bottom: 5px;
        border: 4px solid #f3e7d5;
        border-top-color: var(--modifier-brand);
        border-radius: 50%;
        animation: modifier-bon-spin 0.8s linear infinite;
    }

    .modifier-bon-page .serving-bon-loading-card strong {
        font-size: 0.96rem;
    }

    .modifier-bon-page .serving-bon-loading-card span:last-child {
        color: var(--modifier-muted);
        font-size: 0.8rem;
    }

    @keyframes modifier-bon-spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 1199.98px) {
        .modifier-bon-workspace {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767.98px) {
        .modifier-bon-page {
            padding-right: 14px;
            padding-left: 14px;
        }

        .modifier-bon-page-heading {
            min-height: 0;
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            padding: 0 0 16px;
        }

        .modifier-bon-card .card-body {
            padding: 20px 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .modifier-bon-page .serving-bon-loading-spinner {
            animation: none;
        }
    }
</style>

<script>
    $(document).ready(function(){
        // Focus sur le champ numéro de bon au chargement
        $('#numbon').focus();

        // Convertir en majuscules
        $('#numbon').on('input', function() {
            var texte = $(this).val();
            var texteFiltre = texte.replace(/[^a-zA-Z0-9]/g, '');
            $(this).val(texteFiltre.toUpperCase());
        });

        // Permettre la recherche avec Entrée
        $('#numbon').on('keypress', function(e) {
            if (e.which == 13) { // Entrée
                e.preventDefault();
                verification_bon_modification();
            }
        });

        if ($('#numbon').val().trim() !== '') {
            verification_bon_modification();
        }
    });
</script>

