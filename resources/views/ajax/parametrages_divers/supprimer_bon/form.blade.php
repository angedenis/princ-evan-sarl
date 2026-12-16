
<style>
    .suppr-bon-page {
        max-width: 1120px;
        margin: 0 auto;
        color: #203653;
    }

    .modern-breadcrumb-supprbon {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin: 0 0 18px;
        color: #71809a;
        font-size: 0.82rem;
    }

    .modern-breadcrumb-supprbon a {
        color: #64758b;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .modern-breadcrumb-supprbon a:hover {
        color: #176bc0;
    }

    .suppr-bon-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .suppr-bon-heading__icon {
        display: inline-flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
        border: 1px solid #f1d8d6;
        border-radius: 16px;
        background: #fff1f0;
        color: #bd3b36;
        font-size: 23px;
    }

    .suppr-bon-heading h1 {
        margin: 0;
        color: #203653;
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .suppr-bon-heading p {
        margin: 4px 0 0;
        color: #71809a;
        font-size: 0.88rem;
    }

    .suppr-bon-heading__badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-left: auto;
        padding: 7px 11px;
        border: 1px solid #f1d8d6;
        border-radius: 999px;
        background: #fff;
        color: #9e3b37;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .modern-card-supprbon {
        margin-bottom: 0;
        padding: 24px;
        border: 1px solid #e3eaf2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(32, 54, 83, 0.06);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .modern-card-supprbon:hover {
        border-color: #d7e3ee;
        box-shadow: 0 13px 32px rgba(32, 54, 83, 0.09);
    }

    .modern-card-supprbon .card-body {
        padding: 0;
    }

    .supprbon-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 16px;
        border-bottom: 1px solid #edf1f5;
    }

    .supprbon-section-heading__icon {
        display: inline-flex;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf3ff;
        color: #176bc0;
        font-size: 19px;
    }

    .supprbon-section-heading h2 {
        margin: 0;
        color: #203653;
        font-size: 0.98rem;
        font-weight: 750;
    }

    .supprbon-section-heading p {
        margin: 3px 0 0;
        color: #71809a;
        font-size: 0.82rem;
    }

    .modern-card-supprbon .form-label {
        margin-bottom: 8px;
        color: #34465d;
        font-size: 0.86rem;
        font-weight: 700;
    }

    .modern-card-supprbon input.form-control {
        min-height: 48px;
        border: 1px solid #dce3eb;
        border-radius: 10px;
        background: #fbfcfe;
        color: #203653;
        font-size: 0.95rem;
        box-shadow: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .modern-card-supprbon input.form-control:focus {
        border-color: #74aee0;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(23, 107, 192, 0.12);
    }

    .supprbon-form-help {
        display: block;
        margin-top: 7px;
        color: #7a899d;
        font-size: 0.78rem;
    }

    .modern-card-supprbon .modern-btn-suppr {
        width: 100%;
        min-height: 48px;
        padding: 0 18px;
        border: 0;
        border-radius: 10px;
        background: #176bc0;
        color: #fff;
        font-size: 0.88rem;
        font-weight: 700;
        box-shadow: none;
        transition: background 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .modern-card-supprbon .modern-btn-suppr:hover {
        background: #125aa4;
        color: #fff;
        box-shadow: 0 5px 12px rgba(23, 107, 192, 0.16);
        transform: translateY(-1px);
    }

    .modern-card-supprbon .modern-btn-suppr:focus-visible {
        outline: 3px solid rgba(23, 107, 192, 0.2);
        outline-offset: 3px;
    }

    .modern-toggle-supprbon {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 22px;
    }

    .modern-toggle-supprbon .form-check {
        min-width: 0;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .modern-toggle-supprbon .switch {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 76px;
        align-items: center;
        gap: 11px;
        padding: 12px 13px 12px 62px;
        border: 1px solid #e3eaf2;
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .modern-toggle-supprbon .switch:hover {
        border-color: #b8cde0;
        box-shadow: 0 4px 12px rgba(32, 54, 83, 0.06);
    }

    .modern-toggle-supprbon .switch:focus-within {
        outline: 3px solid rgba(23, 107, 192, 0.14);
        outline-offset: 2px;
    }

    .modern-toggle-supprbon .switch:has(.switch-input:checked) {
        border-color: #8db9e1;
        background: #f5f9ff;
        box-shadow: 0 4px 12px rgba(23, 107, 192, 0.08);
    }

    .modern-toggle-supprbon .switch .switch-toggle-slider {
        top: 50%;
        left: 13px;
        width: 38px;
        height: 21px;
        border: 1px solid #aeb9c6 !important;
        background: #eef2f6;
        transform: translateY(-50%);
    }

    .modern-toggle-supprbon .switch .switch-input:checked ~ .switch-toggle-slider {
        border-color: #176bc0 !important;
        background: #176bc0;
        color: #fff;
    }

    .suppr-option-icon {
        display: inline-flex;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #f1f6fc;
        color: #60758d;
        font-size: 17px;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .modern-toggle-supprbon .switch:has(.switch-input:checked) .suppr-option-icon {
        background: #e5f0fc;
        color: #176bc0;
    }

    .suppr-option-copy {
        display: block;
        min-width: 0;
    }

    .modern-toggle-supprbon .form-check:hover {
        border-color: transparent;
        box-shadow: none;
    }

    .modern-toggle-supprbon .switch-label {
        display: block;
        padding: 0 !important;
        margin: 0;
        color: #2e4058;
        font-size: 0.86rem;
        font-weight: 700;
        line-height: 1.3;
        cursor: pointer;
    }

    .suppr-option-description {
        display: block;
        margin-top: 4px;
        color: #7a899d;
        font-size: 0.74rem;
        line-height: 1.3;
    }

    .supprbon-form-row {
        align-items: flex-start;
        row-gap: 12px;
    }

    .supprbon-action-col {
        display: flex;
        align-items: flex-start;
        padding-top: 28px;
    }

    @media (max-width: 991.98px) {
        .modern-toggle-supprbon {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .suppr-bon-heading {
            align-items: flex-start;
            gap: 12px;
        }

        .suppr-bon-heading__icon {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            border-radius: 14px;
            font-size: 21px;
        }

        .suppr-bon-heading h1 {
            font-size: 1.12rem;
        }

        .suppr-bon-heading p {
            font-size: 0.8rem;
        }

        .suppr-bon-heading__badge {
            display: none;
        }

        .modern-breadcrumb-supprbon {
            font-size: 0.78rem;
        }

        .modern-card-supprbon {
            padding: 17px;
        }

        .modern-toggle-supprbon {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .modern-toggle-supprbon .switch {
            min-height: 68px;
        }

        .supprbon-section-heading {
            align-items: flex-start;
        }

        .supprbon-form-row > div {
            margin-bottom: 0 !important;
        }
    }

    @media (max-width: 767.98px) {
        .supprbon-action-col {
            padding-top: 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .suppr-bon-page *,
        .suppr-bon-page *::before,
        .suppr-bon-page *::after {
            transition-duration: 0.01ms !important;
        }
    }

    .param-detail-pane:has(.suppr-bon-page) {
        height: auto;
        min-height: 390px;
        overflow: visible;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="suppr-bon-page">


        <header class="suppr-bon-heading">
            <span class="suppr-bon-heading__icon"><i class="ti ti-trash" aria-hidden="true"></i></span>
            <div>
                <h1>{{ @$bandeau }}</h1>
                <p>Choisissez l’action à effectuer, puis renseignez le numéro du bon.</p>
            </div>
            <span class="suppr-bon-heading__badge"><i class="ti ti-alert-triangle" aria-hidden="true"></i> Action sensible</span>
        </header>

        <section class="modern-card-supprbon">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); executer_suppression_bon(); return false;">
                    <div class="supprbon-section-heading">
                        <span class="supprbon-section-heading__icon"><i class="ti ti-adjustments-horizontal" aria-hidden="true"></i></span>
                        <div>
                            <h2>Choisir une action</h2>
                            <p>Sélectionnez une seule opération pour le bon concerné.</p>
                        </div>
                    </div>
                    <div class="modern-toggle-supprbon">
                        {{-- <div class="form-check">
                            <label for="annuler_consultation" class="switch">
                                <input onclick="donne_focus();" type="radio" class="switch-input supprimer_bon" name="supprimer_bon" id="annuler_consultation" value="annuler_consultation">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="suppr-option-icon"><i class="ti ti-calendar-x" aria-hidden="true"></i></span>
                                <span class="suppr-option-copy">
                                    <span class="switch-label">Annuler un bon de consultation</span>
                                    <small class="suppr-option-description">Annulation d’une consultation</small>
                                </span>
                            </label>
                        </div> --}}
                        <div class="form-check">
                            <label for="supprimer_consultation" class="switch">
                                <input onclick="donne_focus();" type="radio" class="switch-input supprimer_bon" name="supprimer_bon" id="supprimer_consultation" value="supprimer_consultation">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="suppr-option-icon"><i class="ti ti-trash" aria-hidden="true"></i></span>
                                <span class="suppr-option-copy">
                                    <span class="switch-label">Supprimer un bon de consultation</span>
                                    <small class="suppr-option-description">Bon de consultation</small>
                                </span>
                            </label>
                        </div>
                        <div class="form-check">
                            <label for="supprimer_pharmacie" class="switch">
                                <input onclick="donne_focus();" type="radio" class="switch-input supprimer_bon" name="supprimer_bon" id="supprimer_pharmacie" value="supprimer_pharmacie">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="suppr-option-icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
                                <span class="suppr-option-copy">
                                    <span class="switch-label">Supprimer un bon en pharmacie</span>
                                    <small class="suppr-option-description">Bon de pharmacie</small>
                                </span>
                            </label>
                        </div>
                        <div class="form-check">
                            <label for="supprimer_analyse_radio" class="switch">
                                <input onclick="donne_focus();" type="radio" class="switch-input supprimer_bon" name="supprimer_bon" id="supprimer_analyse_radio" value="supprimer_analyse_radio">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="suppr-option-icon"><i class="ti ti-microscope" aria-hidden="true"></i></span>
                                <span class="suppr-option-copy">
                                    <span class="switch-label">Supprimer un bon d’analyse &amp; radio</span>
                                    <small class="suppr-option-description">Analyses et radiologie</small>
                                </span>
                            </label>
                        </div>
                        <div class="form-check">
                            <label for="autres_prischar" class="switch">
                                <input onclick="donne_focus();" type="radio" class="switch-input supprimer_bon" name="supprimer_bon" id="autres_prischar" value="autres_prischar">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="suppr-option-icon"><i class="ti ti-files" aria-hidden="true"></i></span>
                                <span class="suppr-option-copy">
                                    <span class="switch-label">Supprimer HO, MA, SD, OP, MO, RE, CH</span>
                                    <small class="suppr-option-description">Autres types de prises en charge</small>
                                </span>
                            </label>
                        </div>
                        {{-- <div class="form-check">
                            <label for="renvoyer_attente" class="switch">
                                <input onclick="donne_focus();" type="radio" class="switch-input supprimer_bon" name="supprimer_bon" id="renvoyer_attente" value="renvoyer_attente">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="suppr-option-icon"><i class="ti ti-rotate-clockwise" aria-hidden="true"></i></span>
                                <span class="suppr-option-copy">
                                    <span class="switch-label">Renvoyer en attente</span>
                                    <small class="suppr-option-description">Remettre le bon dans la file d’attente</small>
                                </span>
                            </label>
                        </div> --}}
                    </div>
                    <div class="row g-3 supprbon-form-row">
                        <div class="col-md-7 col-12">
                            <label for="numbon" class="form-label">Numéro du bon <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="numbon" placeholder="Saisir le numéro du bon" autocomplete="off">
                            <small class="supprbon-form-help">Saisissez la référence inscrite sur le bon.</small>
                        </div>
                        <div class="col-md-5 col-12 supprbon-action-col" id="boutons">
                            <button type="submit" class="modern-btn-suppr">
                                <i class="ti ti-check" aria-hidden="true"></i> Exécuter l’action sélectionnée
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <div id="div_retour" class="col-12 mt-3" aria-live="polite"></div>
    </div>
</div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function donne_focus() {
        $('#numbon').focus();
    }
</script>
