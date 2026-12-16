<style>
    .utilisateur-page {
        max-width: 1120px;
        margin: 0 auto;
        color: #203653;
    }

    .modern-breadcrumb-utilisateur {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin: 0 0 18px;
        color: #71809a;
        font-size: 0.82rem;
    }

    .modern-breadcrumb-utilisateur a {
        color: #64758b;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .modern-breadcrumb-utilisateur a:hover {
        color: #176bc0;
    }

    .utilisateur-page-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .utilisateur-page-heading__icon {
        display: inline-flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
        border: 1px solid #d8e6f4;
        border-radius: 16px;
        background: #edf5fd;
        color: #176bc0;
        font-size: 24px;
    }

    .utilisateur-page-heading h1 {
        margin: 0;
        color: #203653;
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .utilisateur-page-heading p {
        margin: 4px 0 0;
        color: #71809a;
        font-size: 0.88rem;
    }

    .utilisateur-reset-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-left: auto;
        padding: 0 14px;
        border: 1px solid #f1dfb8;
        border-radius: 10px;
        background: #fffaf0;
        color: #946200;
        font-size: 0.82rem;
        font-weight: 700;
        transition: background 0.18s ease, border-color 0.18s ease;
    }

    .utilisateur-reset-btn:hover {
        border-color: #e6cd91;
        background: #fff4d8;
        color: #795100;
    }

    .modern-card-utilisateur {
        margin-bottom: 0;
        padding: 24px;
        border: 1px solid #e3eaf2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(32, 54, 83, 0.06);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .modern-card-utilisateur:hover {
        border-color: #d7e3ee;
        box-shadow: 0 13px 32px rgba(32, 54, 83, 0.09);
    }

    .modern-card-utilisateur .card-body {
        padding: 0;
    }

    .utilisateur-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 15px;
        border-bottom: 1px solid #edf1f5;
    }

    .utilisateur-section-heading__icon {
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

    .utilisateur-section-heading h2 {
        margin: 0;
        color: #203653;
        font-size: 0.98rem;
        font-weight: 750;
    }

    .utilisateur-section-heading p {
        margin: 3px 0 0;
        color: #71809a;
        font-size: 0.82rem;
    }

    .modern-card-utilisateur .form-label {
        margin-bottom: 8px;
        color: #34465d;
        font-size: 0.86rem;
        font-weight: 700;
    }

    .modern-card-utilisateur input.form-control,
    .modern-card-utilisateur select.form-select {
        min-height: 48px;
        border: 1px solid #dce3eb;
        border-radius: 10px;
        background: #fbfcfe;
        color: #203653;
        font-size: 0.92rem;
        box-shadow: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .modern-card-utilisateur input.form-control:focus,
    .modern-card-utilisateur select.form-select:focus {
        border-color: #74aee0;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(23, 107, 192, 0.12);
    }

    .utilisateur-fields {
        row-gap: 16px;
        margin-bottom: 22px;
    }

    .modern-toggle-utilisateur {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: stretch;
        gap: 12px;
        margin: 0 0 22px;
    }

    .modern-toggle-utilisateur .switch {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 74px;
        align-items: center;
        gap: 11px;
        padding: 12px 14px 12px 60px;
        border: 1px solid #e3eaf2;
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .modern-toggle-utilisateur .switch:hover {
        border-color: #b8cde0;
        box-shadow: 0 4px 12px rgba(32, 54, 83, 0.06);
    }

    .modern-toggle-utilisateur .switch:focus-within {
        outline: 3px solid rgba(23, 107, 192, 0.14);
        outline-offset: 2px;
    }

    .modern-toggle-utilisateur .switch:has(.type_compte:checked) {
        border-color: #8db9e1;
        background: #f5f9ff;
        box-shadow: 0 4px 12px rgba(23, 107, 192, 0.08);
    }

    .modern-toggle-utilisateur .switch .switch-toggle-slider {
        top: 50%;
        left: 13px;
        width: 38px;
        height: 21px;
        border: 1px solid #aeb9c6 !important;
        background: #eef2f6;
        transform: translateY(-50%);
    }

    .modern-toggle-utilisateur .switch .type_compte:checked ~ .switch-toggle-slider {
        border-color: #176bc0 !important;
        background: #176bc0;
        color: #fff;
    }

    .utilisateur-type-icon {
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
    }

    .modern-toggle-utilisateur .switch:has(.type_compte:checked) .utilisateur-type-icon {
        background: #e5f0fc;
        color: #176bc0;
    }

    .utilisateur-type-copy {
        display: block;
        min-width: 0;
    }

    .modern-toggle-utilisateur .switch-label {
        display: block;
        padding: 0 !important;
        margin: 0;
        color: #2e4058;
        font-size: 0.86rem;
        font-weight: 700;
        line-height: 1.3;
        cursor: pointer;
    }

    .utilisateur-type-description {
        display: block;
        margin-top: 4px;
        color: #7a899d;
        font-size: 0.74rem;
        line-height: 1.3;
    }

    .modern-card-utilisateur .select2-container {
        width: 100% !important;
    }

    .modern-card-utilisateur .select2-container--default .select2-selection--single {
        height: 48px;
        border: 1px solid #dce3eb;
        border-radius: 10px;
        background: #fbfcfe;
    }

    .modern-card-utilisateur .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: #34465d;
        line-height: 46px;
    }

    .modern-card-utilisateur .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
    }

    .modern-card-utilisateur .modern-btn-utilisateur-success {
        min-height: 46px;
        padding: 0 18px;
        border: 1px solid #16835d;
        border-radius: 10px;
        background: #16835d;
        color: #fff;
        font-size: 0.88rem;
        font-weight: 700;
        box-shadow: none;
        transition: background 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .modern-card-utilisateur .modern-btn-utilisateur-success:hover {
        border-color: #116c4c;
        background: #116c4c;
        box-shadow: 0 5px 12px rgba(22, 131, 93, 0.16);
        transform: translateY(-1px);
    }

    .modern-card-utilisateur .modern-btn-utilisateur-cancel {
        min-height: 46px;
        padding: 0 18px;
        border: 1px solid #dce3eb;
        border-radius: 10px;
        background: #fff;
        color: #5f7085;
        font-size: 0.88rem;
        font-weight: 700;
        transition: border-color 0.18s ease, background 0.18s ease, color 0.18s ease;
    }

    .modern-card-utilisateur .modern-btn-utilisateur-cancel:hover {
        border-color: #cbd5df;
        background: #f7f9fc;
        color: #34465d;
    }

    .utilisateur-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #edf1f5;
    }

    .utilisateur-actions button {
        min-width: 180px;
    }

    .param-master-detail:has(.utilisateur-page) {
        margin-top: 8px;
        margin-bottom: 0;
    }

    .param-detail-pane:has(.utilisateur-page) {
        height: auto;
        min-height: 390px;
        max-height: none;
        overflow: visible;
    }

    @media (max-width: 760px) {
        .param-detail-pane:has(.utilisateur-page) {
            min-height: 420px;
        }
    }

    @media (min-width: 761px) and (max-height: 900px) {
        .param-detail-pane:has(.utilisateur-page) .container-p-y {
            padding-top: 8px !important;
            padding-bottom: 0 !important;
        }

        .utilisateur-page .modern-breadcrumb-utilisateur {
            margin-bottom: 10px;
        }

        .utilisateur-page-heading {
            margin-bottom: 14px;
        }

        .modern-card-utilisateur {
            padding: 16px;
        }

        .utilisateur-section-heading {
            gap: 10px;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }

        .utilisateur-section-heading__icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }

        .modern-card-utilisateur .form-label {
            margin-bottom: 4px;
        }

        .modern-card-utilisateur input.form-control,
        .modern-card-utilisateur select.form-select {
            min-height: 42px;
        }

        .modern-card-utilisateur .select2-container--default .select2-selection--single {
            height: 42px;
        }

        .modern-card-utilisateur .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
        }

        .modern-card-utilisateur .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }

        .modern-toggle-utilisateur {
            gap: 8px;
            margin-bottom: 12px;
        }

        .modern-toggle-utilisateur .switch {
            min-height: 62px;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .utilisateur-fields {
            row-gap: 8px;
            margin-bottom: 12px;
        }

        .utilisateur-actions {
            padding-top: 12px;
        }

        .utilisateur-actions button {
            min-height: 42px;
        }
    }

    @media (max-width: 991.98px) {
        .modern-toggle-utilisateur {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .utilisateur-page-heading {
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
        }

        .utilisateur-page-heading__icon {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            border-radius: 14px;
            font-size: 21px;
        }

        .utilisateur-page-heading h1 {
            font-size: 1.12rem;
        }

        .utilisateur-page-heading p {
            font-size: 0.8rem;
        }

        .utilisateur-reset-btn {
            width: 100%;
            margin-left: 0;
        }

        .modern-breadcrumb-utilisateur {
            font-size: 0.78rem;
        }

        .modern-card-utilisateur {
            padding: 17px;
        }

        .modern-toggle-utilisateur {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .utilisateur-actions {
            flex-direction: column-reverse;
        }

        .utilisateur-actions button {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .utilisateur-page *,
        .utilisateur-page *::before,
        .utilisateur-page *::after {
            transition-duration: 0.01ms !important;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="utilisateur-page">
        {{-- <nav class="modern-breadcrumb-utilisateur" aria-label="Fil d’Ariane">
            <a onclick="appelle_page('accueil')"><i class="ti ti-home" aria-hidden="true"></i> Accueil</a>
            <span aria-hidden="true">/</span>
            <a onclick="appelle_page('parametrages_divers')">Paramétrages divers</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ @$bandeau }}</span>
        </nav> --}}

        <header class="utilisateur-page-heading">
            <span class="utilisateur-page-heading__icon"><i class="ti ti-user-plus" aria-hidden="true"></i></span>
            <div>
                <h1>{{ @$bandeau }}</h1>
                <p>Configurez le compte, le profil et les coordonnées de l’utilisateur.</p>
            </div>
            <button type="button" onclick="appelle_page('reinitiliser_mdp');" class="utilisateur-reset-btn">
                <i class="ti ti-key" aria-hidden="true"></i> Réinitialiser les mots de passe
            </button>
        </header>

        <section class="modern-card-utilisateur">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); return false;">
                    <section aria-label="Paramètres du compte">
                        <div class="utilisateur-section-heading">
                            <span class="utilisateur-section-heading__icon"><i class="ti ti-user-shield" aria-hidden="true"></i></span>
                            <div>
                                <h2>Compte et accès</h2>
                                <p>Choisissez le type de compte à créer.</p>
                            </div>
                        </div>
                        <div class="modern-toggle-utilisateur">
                            <label for="compte_administrateur" class="switch">
                                <input type="radio" class="switch-input type_compte" name="type_compte" id="compte_administrateur" value="SuperAdmin">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="utilisateur-type-icon"><i class="ti ti-user-shield" aria-hidden="true"></i></span>
                                <span class="utilisateur-type-copy">
                                    <span class="switch-label">Créer un compte administrateur</span>
                                    <small class="utilisateur-type-description">Accès administrateur</small>
                                </span>
                            </label>
                            <label for="compte_simple" class="switch">
                                <input type="radio" class="switch-input type_compte" name="type_compte" id="compte_simple" value="SimpleUser">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="utilisateur-type-icon"><i class="ti ti-user" aria-hidden="true"></i></span>
                                <span class="utilisateur-type-copy">
                                    <span class="switch-label">Créer un compte simple</span>
                                    <small class="utilisateur-type-description">Accès utilisateur standard</small>
                                </span>
                            </label>
                        </div>
                    </section>

                    <section aria-label="Informations de l'utilisateur">
                        <div class="utilisateur-section-heading">
                            <span class="utilisateur-section-heading__icon"><i class="ti ti-id" aria-hidden="true"></i></span>
                            <div>
                                <h2>Informations de l’utilisateur</h2>
                                <p>Renseignez les informations nécessaires à la création du compte.</p>
                            </div>
                        </div>
                        <div class="row g-3 utilisateur-fields">
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="prestataire" class="form-label">Prestataire *</label>
                                <select id="prestataire" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez</option>
                                    @foreach($presta as $value)
                                        <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="login" class="form-label">Login *</label>
                                <input autocomplete="off" class="form-control" type="text" id="login" placeholder="Login de l'utilisateur">
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="nom" class="form-label">Nom de l'utilisateur *</label>
                                <input autocomplete="off" class="form-control" type="text" id="nom" placeholder="Nom de l'utilisateur">
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="prenoms" class="form-label">Prénoms de l'utilisateur *</label>
                                <input autocomplete="off" class="form-control" type="text" id="prenoms" placeholder="Prénoms de l'utilisateur">
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="contact" class="form-label">Contact de l'utilisateur *</label>
                                <input autocomplete="off" class="form-control" type="text" id="contact" placeholder="Contact de l'utilisateur">
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="profil" class="form-label">Profil *</label>
                                <select id="profil" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez</option>
                                    @foreach($profil as $value)
                                        <option value="{{$value->idprofile}}">{{$value->libprofile}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </section>

                    <div class="utilisateur-actions">
                        <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-utilisateur-cancel">
                            <i class="ti ti-x me-1" aria-hidden="true"></i> Annuler
                        </button>
                        <button onclick="enregistrer_utilisateur();" type="button" class="modern-btn-utilisateur-success">
                            <i class="ti ti-check me-1" aria-hidden="true"></i> Enregistrer l'utilisateur
                        </button>
                    </div>
                </form>
            </div>
        </section>
        <div id="div_retour" class="col-12 mt-3" aria-live="polite"></div>
    </div>
</div>

<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
