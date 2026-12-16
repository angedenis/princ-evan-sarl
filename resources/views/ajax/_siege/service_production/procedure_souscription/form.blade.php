@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    .subscription-page {
        --subscription-ink: #171a20;
        --subscription-muted: #727985;
        --subscription-red: #df1010;
        --subscription-border: #e7e9ed;
        --subscription-surface: #f5f6f8;
        --bs-primary: #df1010;
        --bs-primary-rgb: 223, 16, 16;
        --bs-purple: #df1010;
        --bs-link-color: #df1010;
        --bs-link-hover-color: #bd0b0b;
        --bs-nav-link-hover-color: #df1010;
        --bs-nav-tabs-link-active-color: #df1010;
        --bs-focus-ring-color: rgba(223, 16, 16, 0.2);
        max-width: 1540px;
        padding-top: 30px;
        padding-bottom: 48px;
        color: var(--subscription-ink);
    }

    .subscription-page,
    .subscription-page * {
        box-sizing: border-box;
    }

    .subscription-header {
        margin-bottom: 28px;
    }

    .subscription-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        color: var(--subscription-muted);
        font-size: 0.82rem;
    }

    .subscription-breadcrumb a {
        color: var(--subscription-ink);
        font-weight: 650;
        text-decoration: none;
    }

    .subscription-breadcrumb a:hover {
        color: var(--subscription-red);
    }

    .subscription-breadcrumb-separator {
        color: #b6bbc3;
    }

    .subscription-title-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-eyebrow {
        display: block;
        margin-bottom: 8px;
        color: var(--subscription-red);
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .subscription-title {
        margin: 0;
        color: var(--subscription-ink);
        font-size: clamp(1.7rem, 3vw, 2.45rem);
        font-weight: 750;
        letter-spacing: -0.045em;
    }

    .subscription-description {
        max-width: 650px;
        margin: 8px 0 0;
        color: var(--subscription-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .subscription-header-mark {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 15px;
        border: 1px solid var(--subscription-border);
        border-radius: 12px;
        background: #fff;
        color: #454b55;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .subscription-header-mark i {
        color: var(--subscription-red);
        font-size: 1.15rem;
    }

    .modern-card {
        margin-bottom: 2rem;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .modern-badge {
        display: inline-flex;
        align-items: center;
        width: auto;
        margin: 0 0 12px;
        padding: 6px 10px;
        border: 1px solid #ffd1d1;
        border-radius: 6px;
        background: #fff3f3;
        box-shadow: none;
        color: #c00b0b;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.11em;
    }

    .modern-label {
        display: inline-block;
        margin-bottom: 7px;
        color: #373d46;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .modern-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        margin: 0;
        padding: 0.7rem 1.15rem;
        border: 1px solid transparent;
        border-radius: 9px;
        box-shadow: none;
        font-size: 0.85rem;
        font-weight: 700;
        transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
    }

    .modern-btn:hover {
        transform: translateY(-1px);
    }

    .modern-btn-success {
        background: var(--subscription-red);
        color: #fff;
        border: none;
    }

    .modern-btn-success:hover {
        background: #bd0b0b;
        color: #fff;
    }

    .modern-btn-warning {
        background: #fff;
        border-color: #e8c77d;
        color: #72500b;
    }

    .modern-btn-warning:hover {
        background: #fff8e9;
        color: #72500b;
    }

    .modern-btn-cancel {
        background: #fff;
        border-color: #e4b7b7;
        color: #b42323;
    }

    .modern-btn-cancel:hover {
        background: #fff4f4;
        color: #a51616;
    }

    .modern-btn-dark {
        background: var(--subscription-ink);
        color: #fff;
    }

    .modern-btn-dark:hover {
        background: #343942;
        color: #fff;
    }

    .modern-tabs {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        align-items: stretch;
        gap: 22px;
        margin-bottom: 2rem;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .modern-tabs > .nav-tabs {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 7px;
        padding: 17px 12px;
        border: 0;
        border-radius: 16px;
        background: #191c22;
    }

    .modern-tabs .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 64px;
        margin: 0;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: #c6c9cf;
        font-size: 0.82rem;
        font-weight: 650;
        text-align: left;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .modern-tabs .nav-link:hover {
        background: #282c34;
        color: #fff;
    }

    .subscription-page .modern-tabs .nav-link:not(.active):hover,
    .subscription-page .modern-tabs .nav-link:not(.active):focus-visible {
        border-color: #3e444d !important;
        background: #282c34 !important;
        color: #fff !important;
        box-shadow: none !important;
    }

    .modern-tabs .nav-link.active {
        border-color: #fff;
        border-radius: 10px;
        background: #fff;
        color: var(--subscription-ink) !important;
        font-weight: 750;
        box-shadow: 0 5px 16px rgba(0, 0, 0, 0.12);
    }

    .subscription-page .modern-tabs .nav-link.active:hover,
    .subscription-page .modern-tabs .nav-link.active:focus-visible {
        border-color: #fff !important;
        background: #fff !important;
        color: var(--subscription-ink) !important;
        box-shadow: 0 5px 16px rgba(0, 0, 0, 0.12) !important;
    }

    .modern-tabs .nav-link .badge {
        display: grid;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: 9px;
        background: #30343c !important;
        color: #fff;
    }

    .modern-tabs .nav-link.active .badge {
        background: var(--subscription-red) !important;
    }

    .subscription-step-copy {
        display: grid;
        gap: 3px;
    }

    .subscription-step-copy strong {
        font-size: 0.82rem;
    }

    .subscription-step-copy small {
        color: #9399a3;
        font-size: 0.69rem;
        font-weight: 500;
    }

    .modern-tabs .nav-link.active .subscription-step-copy small {
        color: #737984;
    }

    .modern-tabs > .tab-content {
        min-width: 0;
        padding: clamp(20px, 3vw, 38px);
        border: 1px solid var(--subscription-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(20, 25, 35, 0.055);
    }

    .subscription-section-intro {
        margin-bottom: 26px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--subscription-border);
    }

    .subscription-section-intro h2 {
        margin: 0;
        color: var(--subscription-ink);
        font-size: 1.3rem;
        font-weight: 750;
        letter-spacing: -0.025em;
    }

    .subscription-section-intro p {
        margin: 6px 0 0;
        color: var(--subscription-muted);
        font-size: 0.86rem;
    }

    .subscription-page .col-form-label {
        padding-top: 0;
        padding-bottom: 12px;
    }

    .subscription-page .form-control,
    .subscription-page .form-select {
        min-height: 46px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background-color: #fff;
        color: var(--subscription-ink);
        font-size: 0.88rem;
        box-shadow: none;
    }

    .subscription-page .form-control::placeholder {
        color: #a1a6af;
        font-weight: 400;
    }

    .subscription-page .form-control:focus,
    .subscription-page .form-select:focus {
        border-color: #ed7373;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09);
    }

    .subscription-page .bg-label-primary {
        border: 1px solid #ffd1d1;
        background: #fff3f3 !important;
        color: #b42323 !important;
    }

    .subscription-page .bg-primary,
    .subscription-page .btn-primary {
        border-color: var(--subscription-red) !important;
        background-color: var(--subscription-red) !important;
        color: #fff !important;
    }

    .subscription-page .bg-primary:hover,
    .subscription-page .btn-primary:hover,
    .subscription-page .btn-primary:focus {
        border-color: #bd0b0b !important;
        background-color: #bd0b0b !important;
        color: #fff !important;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.16) !important;
    }

    .subscription-page .switch-primary.switch .switch-input:checked ~ .switch-toggle-slider {
        border-color: var(--subscription-red) !important;
        background: var(--subscription-red);
        color: #fff;
    }

    .subscription-page .switch-primary.switch .switch-input:focus ~ .switch-toggle-slider {
        border-color: var(--subscription-red);
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.1);
    }

    .subscription-page .sk-primary .sk-wave-rect,
    .subscription-page .sk-primary .sk-chase-dot:before,
    .subscription-page .sk-primary .sk-bounce-dot {
        background-color: var(--subscription-red);
    }

    .subscription-page .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--subscription-red) !important;
        color: #fff !important;
    }

    .subscription-page .select2-container--default .select2-results__option:hover {
        background-color: #fff3f3 !important;
        color: #b42323 !important;
    }

    .subscription-page .table-modern tbody tr:hover {
        background-color: #fff4f4 !important;
    }

    .subscription-page .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #fff3f3;
        color: #b42323;
    }

    .subscription-page .select2-container--default .select2-selection--single {
        height: 46px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
    }

    .subscription-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--subscription-ink);
        font-size: 0.88rem;
        line-height: 44px;
    }

    .subscription-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
        right: 7px;
    }

    .subscription-page #div_boutons {
        margin-top: 10px;
        padding: 18px;
        border: 1px solid var(--subscription-border);
        border-radius: 12px;
        background: var(--subscription-surface);
    }

    .subscription-page #div_btn_enregistre_client,
    .subscription-page #div_btn_modifie_client {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
    }

    @media (max-width: 991px) {
        .subscription-page {
            padding-top: 20px;
        }

        .modern-tabs {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .modern-tabs > .nav-tabs {
            flex-direction: row;
            overflow-x: auto;
            padding: 8px;
            scrollbar-width: thin;
        }

        .modern-tabs > .nav-tabs .nav-item {
            flex: 0 0 190px;
        }

        .modern-tabs .nav-link {
            min-height: 58px;
        }
    }

    @media (max-width: 600px) {
        .subscription-page {
            padding-right: 14px;
            padding-left: 14px;
        }

        .subscription-header {
            margin-bottom: 18px;
        }

        .subscription-title-row {
            align-items: flex-start;
            flex-direction: column;
            gap: 14px;
        }

        .subscription-header-mark {
            align-self: flex-start;
        }

        .modern-tabs > .nav-tabs .nav-item {
            flex-basis: 165px;
        }

        .modern-tabs > .tab-content {
            padding: 20px 16px;
        }

        .subscription-page #div_boutons {
            padding: 14px;
        }

        .subscription-page #div_btn_enregistre_client,
        .subscription-page #div_btn_modifie_client {
            justify-content: stretch;
        }

        .subscription-page #div_boutons .modern-btn {
            flex: 1 1 100%;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y subscription-page">
    <header class="subscription-header">
        <nav class="subscription-breadcrumb" aria-label="Fil d’Ariane">
            <a onclick="appelle_page('accueil')" style="cursor: pointer;">Accueil</a>
            <span class="subscription-breadcrumb-separator">/</span>
            <span>Service production</span>
        </nav>
        <div class="subscription-title-row">
            <div>
                <span class="subscription-eyebrow">Espace de production · Souscription</span>
                <h1 class="subscription-title">{{ $bandeau }}</h1>
                <p class="subscription-description">Créez et gérez les clients, les polices et les produits depuis un parcours de souscription unique.</p>
            </div>
            <div class="subscription-header-mark">
                <i class="ti ti-shield-check" aria-hidden="true"></i>
                <span>Gestion des contrats</span>
            </div>
        </div>
    </header>
    <div class="col-xl-12">
        <div class="modern-card">
            <div class="modern-tabs nav-align-top mb-4">
                <ul class="nav nav-tabs nav-fill" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button id="tab_client" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#client" aria-controls="client" aria-selected="true">
                            <span class="badge badge-center"><i class="tf-icons ti ti-users ti-xs"></i></span>
                            <span class="subscription-step-copy"><strong>01 · Clients</strong><small>Informations client</small></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="tab_polices" onclick="tab_process_client('polices');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#polices" aria-controls="polices" aria-selected="false" tabindex="-1">
                            <span class="badge badge-center"><i class="tf-icons ti ti-braille ti-xs"></i></span>
                            <span class="subscription-step-copy"><strong>02 · Polices</strong><small>Couverture et garanties</small></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="tab_produits" onclick="tab_process_client('produits');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#produits" aria-controls="produits" aria-selected="false" tabindex="-1">
                            <span class="badge badge-center"><i class="tf-icons ti ti-plus ti-xs"></i></span>
                            <span class="subscription-step-copy"><strong>03 · Produits</strong><small>Offres et prestations</small></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="tab_parametrages_cartes" onclick="tab_process_client('parametrages_cartes');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#parametrages_cartes" aria-controls="parametrages_cartes" aria-selected="false" tabindex="-1">
                            <span class="badge badge-center"><i class="tf-icons ti ti-settings ti-xs"></i></span>
                            <span class="subscription-step-copy"><strong>04 · Cartes</strong><small>Paramétrages des cartes</small></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="tab_avenants" onclick="tab_process_client('avenants');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#avenants" aria-controls="avenants" aria-selected="false" tabindex="-1">
                            <span class="badge badge-center"><i class="tf-icons ti ti-file ti-xs"></i></span>
                            <span class="subscription-step-copy"><strong>05 · Avenants</strong><small>Modifications du contrat</small></span>
                        </button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="client" role="tabpanel">
                        <div class="mb-3 row">
                            <div class="col-md-12">
                                <div class="subscription-section-intro">
                                    <span class="modern-badge">ÉTAPE 01 / 05</span>
                                    <h2>Informations du client</h2>
                                    <p>Renseignez les informations principales pour créer ou modifier un client.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-6" role="alert">
                                <button id="btn_liste_client" onclick="liste_des_clients();" type="button" class="modern-btn modern-btn-success" data-bs-toggle="modal" data-bs-target="#modal_universel_historique">
                                    <i class="tf-icons ti ti-list ti-xs me-1"></i> Liste des clients
                                </button>
                            </div>
                            <div class="col-md-6 col-form-label text-end">
                                <button onclick="$('#tab_polices')[0].click();" type="button" class="modern-btn modern-btn-dark">
                                    Polices <i class="ti ti-arrow-right me-1"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-3 col-form-label">
                                <label for="compagnie" class="modern-label"><strong>Compagnie * :</strong></label>
                                <select id="compagnie" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la compagnie</option>
                                    @foreach($compagnie as $value)
                                    <option value="{{$value->codcomp}}|{{$value->libcomp}}">{{$value->libcomp}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="nomcli" class="modern-label"><strong>Nom client * :</strong></label>
                                <input autocomplete="off" class="form-control" style="font-weight: bold;" type="text" id="nomcli" placeholder="Saisir le nom du client">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="raison_sociale" class="modern-label"><strong>Raison sociale :</strong></label>
                                <input autocomplete="off" class="form-control" style="font-weight: bold;" type="text" id="raison_sociale" placeholder="Raison sociale du client">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="contact" class="modern-label"><strong>Contact * :</strong></label>
                                <input autocomplete="off" class="form-control" style="font-weight: bold;" type="text" id="contact" placeholder="Contact du client">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="commercial" class="modern-label"><strong>Commercial * :</strong></label>
                                <select id="commercial" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le commercial</option>
                                    @foreach($commerciaux as $value)
                                    <option value="{{$value->codcom}}">{{$value->nomcom}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="prime" class="modern-label"><strong>Prime globale * :</strong></label>
                                <input autocomplete="off" class="form-control" style="font-weight: bold;" type="number" id="prime" placeholder="Saisir la prime">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="taux_commission" class="modern-label"><strong>Taux de commission * :</strong></label>
                                <select id="taux_commission" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le taux</option>
                                    @for($i=1; $i<=100; $i++)
                                    <option value="{{$i}}">{{$i}} % de commission</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="taux_gestion" class="modern-label"><strong>Taux de gestion * :</strong></label>
                                <select id="taux_gestion" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le taux</option>
                                    @for($i=1; $i<=100; $i++)
                                    <option value="{{$i}}">{{$i}} % de gestion</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="adresse" class="modern-label"><strong>Adresse :</strong></label>
                                <input autocomplete="off" class="form-control" style="font-weight: bold;" type="text" id="adresse" placeholder="Adresse du client">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="email_client" class="modern-label"><strong>Email :</strong></label>
                                <input autocomplete="off" class="form-control" style="font-weight: bold;" type="text" id="email_client" placeholder="Email du client">
                            </div>
                        </div>
                        <div id="div_boutons">
                            <div id="div_btn_enregistre_client">
                                <button onclick="enregistrer_client();" type="button" class="modern-btn modern-btn-success">
                                    <i class='menu-icon tf-icons ti ti-check'></i> Enregistrer le client
                                </button>
                            </div>
                            <div id="div_btn_modifie_client">
                                <button onclick="modifie_client();" type="button" class="modern-btn modern-btn-warning">
                                    <i class='menu-icon tf-icons ti ti-edit'></i> Modifier le client
                                </button>
                                <button onclick="appelle_page('procedure_souscription');" type="button" class="modern-btn modern-btn-cancel">
                                    <i class='menu-icon tf-icons ti ti-x'></i> Annuler
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="polices" role="tabpanel"></div>
                    <div class="tab-pane fade" id="produits" role="tabpanel"></div>
                    <div class="tab-pane fade" id="parametrages_cartes" role="tabpanel"></div>
                    <div class="tab-pane fade" id="avenants" role="tabpanel"></div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
    <div id="div_tableau_affichage" class="col-12"></div>
    <input type="hidden" id="numcli_apres_parametrage" value="">
    <input type="hidden" id="numcli_modif" value="">
    <input type="hidden" id="action_modifier_client" value="{{('modifier_client')}}">
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    (function ($) {
        function initialiserSelectsAvecRecherche(conteneur) {
            $(conteneur).find('select.select2, select.select-percent').each(function () {
                var $select = $(this);
                if ($select.hasClass('select2-hidden-accessible')) {
                    return;
                }

                $select.select2({
                    width: '100%',
                    minimumResultsForSearch: 0,
                    placeholder: 'Rechercher...',
                    dropdownParent: $select.parent()
                });
            });
        }

        $(function () {
            initialiserSelectsAvecRecherche('.subscription-page');
        });

        $(document).ajaxComplete(function () {
            initialiserSelectsAvecRecherche('.subscription-page');
        });
    })(jQuery);
</script>
<script>$("#div_btn_modifie_client").hide();</script>

<script>

function enregistrer_client()
{
    var compagnie = $("#compagnie").val();
    var nomcli = $("#nomcli").val();
    var raison_sociale = $("#raison_sociale").val();
    var contact = $("#contact").val();
    var commercial = $("#commercial").val();
    var prime = $("#prime").val();
    var taux_commission = $("#taux_commission").val();
    var taux_gestion = $("#taux_gestion").val();
    var adresse = $("#adresse").val();
    var email_client = $("#email_client").val();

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

    if (compagnie.replace(/\s+/g, '') == '0') {
        $("#compagnie").focus();
        $('html, body').animate({ scrollTop: $('#compagnie').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la compagnie svp.</font>'
        })
        return;
    }

    if (nomcli.replace(/\s+/g, '') == '') {
        $("#nomcli").focus();
        $('html, body').animate({ scrollTop: $('#nomcli').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du client svp.</font>'
        })
        return;
    }

    if ((contact == '') || (isNaN(contact)) || (contact.length != 10)) {
        $("#contact").focus();
        $('html, body').animate({ scrollTop: $('#contact').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact du client svp. <br>Le contact est en numérique et doit comporter 10 chiffres.</font>'
        })
        return;
    }

    if (commercial.replace(/\s+/g, '') == '0') {
        $("#commercial").focus();
        $('html, body').animate({ scrollTop: $('#commercial').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial (apporteur) svp.</font>'
        })
        return;
    }

    if ((prime.replace(/\s+/g, '') == '')||(prime.replace(/\s+/g, '') <= 0)) {
        $("#prime").focus();
        $('html, body').animate({ scrollTop: $('#prime').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la prime svp.<br>La prime doit être saisie en chiffre et doit être supérieure à 0.</font>'
        })
        return;
    }

    if ((taux_commission.replace(/\s+/g, '') == '')||(taux_commission.replace(/\s+/g, '') <= 0)||(taux_commission.length > 3)||(taux_commission > 100)) {
        $("#taux_commission").focus();
        $('html, body').animate({ scrollTop: $('#taux_commission').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux de commission svp.<br>Le taux doit être saisi en chiffre, doit comporter au maximum 3 chiffres et doit être inférieur ou égal à 100.</font>'
        })
        return;
    }

    if ((taux_gestion.replace(/\s+/g, '') == '')||(taux_gestion.replace(/\s+/g, '') <= 0)||(taux_gestion.length > 3)||(taux_gestion.replace(/\s+/g, '') > 100)) {
        $("#taux_gestion").focus();
        $('html, body').animate({ scrollTop: $('#taux_gestion').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux de gestion svp.<br> Le taux doit être saisi en chiffre, doit comporter au maximum 3 chiffres et doit être inférieur ou égal à 100.</font>'
        })
        return;
    }

    var url = $("#action_enregistrer_client").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_boutons").hide(150);

    $.ajax({
        url: url,
        data: {
            'compagnie': compagnie,
            'nomcli': nomcli,
            'raison_sociale': raison_sociale,
            'contact': contact,
            'commercial': commercial,
            'prime': prime,
            'taux_commission': taux_commission,
            'taux_gestion': taux_gestion,
            'adresse': adresse,
            'email_client': email_client
        },
        type: 'post',
        success: function(response) {
            $('#div_retour').html(response);
            $("#div_boutons").hide(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le client a été créé avec succès. Vous pouvez créer sa police svp.</font>'
            })
            $(':text').val('');
            $('[type="number"]').val('');
            $("#tab_polices")[0].click();
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function modifie_client()
{
    var compagnie = $("#compagnie").val();
    var nomcli = $("#nomcli").val();
    var raison_sociale = $("#raison_sociale").val();
    var contact = $("#contact").val();
    var commercial = $("#commercial").val();
    var prime = $("#prime").val();
    var taux_commission = $("#taux_commission").val();
    var taux_gestion = $("#taux_gestion").val();
    var adresse = $("#adresse").val();
    var email_client = $("#email_client").val();
    var numcli_modif = $("#numcli_modif").val();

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

    if ((compagnie.replace(/\s+/g, '') == 'null')||(compagnie.replace(/\s+/g, '') == '0')) {
        $("#compagnie").focus();
        $('html, body').animate({ scrollTop: $('#compagnie').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la compagnie svp.</font>'
        })
        return;
    }

    if (nomcli.replace(/\s+/g, '') == '') {
        $("#nomcli").focus();
        $('html, body').animate({ scrollTop: $('#nomcli').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du client svp.</font>'
        })
        return;
    }

    if ((contact == '') || (isNaN(contact)) || (contact.length != 10)) {
        $("#contact").focus();
        $('html, body').animate({ scrollTop: $('#contact').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact du client svp. <br>Le contact est en numérique et doit comporter 10 chiffres.</font>'
        })
        return;
    }

    if (commercial.replace(/\s+/g, '') == '0') {
        $("#commercial").focus();
        $('html, body').animate({ scrollTop: $('#commercial').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial (apporteur) svp.</font>'
        })
        return;
    }

    if (prime.replace(/\s+/g, '') == '') {
        $("#prime").focus();
        $('html, body').animate({ scrollTop: $('#prime').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la prime svp.</font>'
        })
        return;
    }

    if (taux_commission.replace(/\s+/g, '') == '') {
        $("#taux_commission").focus();
        $('html, body').animate({ scrollTop: $('#taux_commission').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux de commission svp.</font>'
        })
        return;
    }

    if (taux_gestion.replace(/\s+/g, '') == '') {
        $("#taux_gestion").focus();
        $('html, body').animate({ scrollTop: $('#taux_gestion').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux de gestion svp.</font>'
        })
        return;
    }

    var url = $("#action_modifier_client").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_boutons").hide(150);

    $.ajax({
        url: url,
        data: {
            'compagnie': compagnie,
            'nomcli': nomcli,
            'raison_sociale': raison_sociale,
            'contact': contact,
            'commercial': commercial,
            'prime': prime,
            'taux_commission': taux_commission,
            'taux_gestion': taux_gestion,
            'adresse': adresse,
            'email_client': email_client,
            'numcli_modif': numcli_modif,
        },
        type: 'post',
        success: function(response) {
            $('#div_retour').html(response);
            $("#div_boutons").show(150);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le client a été modifié avec succès.</font>'
            })
            // appelle_page('procedure_souscription');
            // $(':text').val('');
            // $('[type="number"]').val('');
            // $("#tab_polices")[0].click();
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}
</script>
