<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-3 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" class="text-decoration-none fw-semibold" style="cursor: pointer;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-shopping-cart"></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2">
                        <div>
                            <h4 class="mb-1">
                                <i class="ti ti-credit-card me-2"></i> Édition des cartes d'assurance
                            </h4>
                            <p class="text-muted mb-0">Gérez l'impression ou la visualisation des cartes avec les critères sélectionnés.</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" class="switch-input" id="mode_carte_moderne" />
                            <span class="switch-toggle-slider">
                                <span class="switch-on"></span>
                                <span class="switch-off"></span>
                            </span>
                            <span class="switch-label"><strong id="label_mode_carte">Mode classique</strong></span>
                        </label>
                    </div>
                </div>
                <div class="card-body">
                    <form id="form_edition_cartes" novalidate>
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="ti ti-filter text-primary"></i>
                                <h5 class="mb-0 text-primary">Critère d'affichage des cartes <span class="text-danger">*</span></h5>

                                <button id="btn_bordereaux_a_editer" type="button" class="btn btn-outline-info px-4">
                                    Bordereaux à éditer <i class="ti ti-file-text ms-1"></i>
                                </button>

                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="par_matricule" class="switch w-100">
                                        <input type="radio" class="switch-input choix" name="choix" id="par_matricule" value="par_matricule">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Par matricule</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="par_police" class="switch w-100">
                                        <input type="radio" class="switch-input choix" name="choix" id="par_police" value="par_police">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Par Police</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="par_produit" class="switch w-100">
                                        <input type="radio" class="switch-input choix" name="choix" id="par_produit" value="par_produit">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Par Produit</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="par_famille" class="switch w-100">
                                        <input type="radio" class="switch-input choix" name="choix" id="par_famille" value="par_famille">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Par famille</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="par_carte" class="switch w-100">
                                        <input type="radio" class="switch-input choix" name="choix" id="par_carte" value="par_carte">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Par N°carte</strong></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div id="infos_criteres_1" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Critères complémentaires</h6>
                                <p class="text-muted mb-0">Choisissez soit un intervalle de matricules, soit un numéro de police ou un code produit.</p>
                            </div>
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-lg-5">
                                    <label for="matricule_debut" class="form-label fw-semibold">Matricule début *</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control fw-semibold" type="text" id="matricule_debut" placeholder="Matricule début">
                                        <button type="button" class="btn btn-outline-primary d-none" id="copier_coller_matricule" title="Copier vers 'Matricule fin'"><i class="ti ti-copy"></i></button>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <label for="matricule_fin" class="form-label fw-semibold">Matricule fin *</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="text" id="matricule_fin" placeholder="Matricule fin">
                                </div>
                                <div class="col-12 col-lg-2 text-center text-lg-start">
                                    <span class="badge bg-secondary">ou</span>
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="police" class="form-label fw-semibold">N° Police</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="text" id="police" placeholder="N° Police" disabled>
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="produit" class="form-label fw-semibold">Code du produit</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="text" id="produit" placeholder="Code du produit" disabled>
                                </div>
                            </div>
                        </div>

                        <div id="infos_criteres_2" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Critères famille / carte</h6>
                                <p class="text-muted mb-0">Choisissez soit un intervalle de famille, soit un intervalle de carte.</p>
                            </div>
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-lg-3">
                                    <label for="famille_debut" class="form-label fw-semibold">N° Début Famille</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control fw-semibold" type="text" id="famille_debut" onkeypress="return activate_number(event);" placeholder="Début famille" disabled>
                                        <button type="button" class="btn btn-outline-primary d-none" id="copier_coller_famille" title="Copier vers 'N° Fin Famille'"><i class="ti ti-copy"></i></button>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label for="famille_fin" class="form-label fw-semibold">N° Fin Famille</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="text" id="famille_fin" onkeypress="return activate_number(event);" placeholder="Fin famille" disabled>
                                </div>
                                <div class="col-12 col-lg-1 d-flex align-items-center justify-content-center">
                                    <span class="badge bg-secondary">ou</span>
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label for="carte_debut" class="form-label fw-semibold">N° Début Carte</label>
                                    <div class="input-group">
                                        <input autocomplete="off" class="form-control fw-semibold" type="text" id="carte_debut" onkeypress="return activate_number(event);" placeholder="Début carte" disabled>
                                        <button type="button" class="btn btn-outline-primary d-none" id="copier_coller_carte" title="Copier vers 'N° Fin Carte'"><i class="ti ti-copy"></i></button>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-2">
                                    <label for="carte_fin" class="form-label fw-semibold">N° Fin Carte</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="text" id="carte_fin" onkeypress="return activate_number(event);" placeholder="Fin carte" disabled>
                                </div>
                            </div>
                        </div>

                        <div id="infos_criteres_3" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Critères complémentaires *</h6>
                                <p class="text-muted mb-0">Sélectionnez la validité ou la date, puis choisissez si vous souhaitez masquer les taux pharmacie.</p>
                            </div>
                            <div class="row g-3 align-items-center">
                                <div class="col-12 col-md-4">
                                    <label for="fin_contrat" class="switch w-100">
                                        <input type="radio" class="switch-input criteres_complementaire" name="criteres_complementaire" id="fin_contrat" value="fin_contrat" checked>
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Fin contrat</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="forcer_date" class="switch w-100">
                                        <input type="radio" class="switch-input criteres_complementaire" name="criteres_complementaire" id="forcer_date" value="forcer_date">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Forcer la date</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="switch w-100">
                                        <input type="checkbox" class="switch-input" id="afficher_taux" value="0" />
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Ne pas afficher les taux de pharmacie</strong></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div id="infos_date_contrat" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Dates du contrat *</h6>
                                <p class="text-muted mb-0">Renseignez la période personnalisée pour la carte.</p>
                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label for="date_debut_contrat" class="form-label fw-semibold">Début du contrat *</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="date" id="date_debut_contrat">
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label for="date_fin_contrat" class="form-label fw-semibold">Fin du contrat *</label>
                                    <input autocomplete="off" class="form-control fw-semibold" type="date" id="date_fin_contrat">
                                </div>
                            </div>
                        </div>

                        <div id="infos_type_de_carte" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Type de carte à imprimer *</h6>
                                <p class="text-muted mb-0">Sélectionnez le type de carte souhaité avant de choisir l'affichage.</p>
                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="carte_de_base" class="switch w-100">
                                        <input type="radio" class="switch-input type_de_carte" name="type_de_carte" id="carte_de_base" value="base">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Carte normale de base</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="carte_de_complementarite" class="switch w-100">
                                        <input type="radio" class="switch-input type_de_carte" name="type_de_carte" id="carte_de_complementarite" value="comp">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Carte de complémentarité</strong></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div id="infos_type_affichage" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Type d'affichage du PDF *</h6>
                                <p class="text-muted mb-0">Choisissez si vous souhaitez afficher, imprimer recto ou verso.</p>
                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <label for="impression_recto" class="switch w-100">
                                        <input type="radio" class="switch-input type_affichage" name="type_affichage" id="impression_recto" value="impression_recto">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Impression recto</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="impression_verso" class="switch w-100">
                                        <input type="radio" class="switch-input type_affichage" name="type_affichage" id="impression_verso" value="impression_verso">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Impression verso</strong></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="visualisation" class="switch w-100">
                                        <input type="radio" class="switch-input type_affichage" name="type_affichage" id="visualisation" value="visualisation">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Visualisation du recto</strong></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div id="bouton_affichage" class="border rounded-3 p-4 mb-4 d-none bg-white">
                            <div class="mb-4">
                                <h6 class="mb-1">Action finale</h6>
                                <p class="text-muted mb-0">Affichez ou imprimez le PDF en fonction des critères choisis.</p>
                            </div>
                            <div class="text-center">
                                <button id="btn_affiche_visualisation_cartes" type="button" class="btn btn-primary btn-lg px-5">
                                    Afficher <i class="ti ti-check ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<div class="modal fade" id="modalBordereauxAEditer" tabindex="-1" aria-labelledby="modalBordereauxAEditerLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-gradient-primary text-white border-0 py-3 px-4">
                <div>
                    <h5 class="modal-title fw-bold" id="modalBordereauxAEditerLabel">Bordereaux à éditer</h5>
                    <small class="d-block text-white-50">Liste des familles et membres à relire avant édition</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-3">
                    <div class="small text-muted">
                        <span id="bordereaux_selection_count">0 bordereau sélectionné</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="btn_select_all_bordereaux" class="btn btn-sm btn-outline-primary">Tout sélectionner</button>
                        <button type="button" id="btn_clear_selection_bordereaux" class="btn btn-sm btn-outline-secondary" disabled>Tout désélectionner</button>
                    </div>
                </div>
                <p class="text-muted mb-3">Les familles ci-dessous correspondent aux cartes décochées sur la semaine de la date sélectionnée, ainsi qu'aux nouveaux enregistrements sans date de décochage.</p>
                <div class="table-responsive rounded-3 border shadow-sm">
                    <table class="table table-hover table-striped align-middle mb-0" id="table_bordereaux_a_editer">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 1px;">
                                    <input type="checkbox" id="select_all_bordereaux" aria-label="Sélectionner tout">
                                </th>
                                <th>Famille</th>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Date et heure</th>
                                <th>Client</th>
                                <th>Statut</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Chargement...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 px-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
                <div>
                    <button type="button" id="btn_pre_remplir_selection" class="btn btn-primary" disabled>Pré-remplir la sélection</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #modalBordereauxAEditer .modal-dialog {
        max-width: min(96vw, 1600px);
    }

    #modalBordereauxAEditer .modal-content {
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: 0 1rem 1.8rem rgba(31, 41, 55, 0.12);
        border: none;
    }

    #modalBordereauxAEditer .modal-header {
        padding: 1.5rem 1.75rem;
        background: #2d9cdb;
        color: #ffffff;
    }

    #modalBordereauxAEditer .modal-header .modal-title {
        margin-bottom: 0.25rem;
        letter-spacing: 0.02em;
    }

    #modalBordereauxAEditer .modal-header small {
        color: rgba(255, 255, 255, 0.85);
    }

    #modalBordereauxAEditer .modal-body {
        padding: 1.75rem 1.75rem 1.5rem;
        background: #f4f6fb;
    }

    #modalBordereauxAEditer .table-responsive {
        border: 1px solid #e7ebf0;
        border-radius: 0.95rem;
        background: #ffffff;
        box-shadow: inset 0 0 0 1px rgba(227, 234, 245, 0.8);
    }

    #table_bordereaux_a_editer thead th {
        background: #f1f3f7;
        color: #344054;
        font-weight: 700;
        border-bottom: 2px solid #dee2e6;
        letter-spacing: 0.01em;
        text-transform: uppercase;
    }

    #table_bordereaux_a_editer tbody tr {
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    #table_bordereaux_a_editer tbody tr:hover {
        background: #eef4ff;
    }

    #table_bordereaux_a_editer tbody tr:nth-child(odd) {
        background: #fbfcfe;
    }

    #table_bordereaux_a_editer td,
    #table_bordereaux_a_editer th {
        vertical-align: middle;
        padding: 1rem 1rem;
        font-size: 0.95rem;
        border-top: 1px solid #edf2f7;
    }

    #table_bordereaux_a_editer td:first-child,
    #table_bordereaux_a_editer th:first-child {
        text-align: center;
        width: 1px;
    }

    #table_bordereaux_a_editer .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
    }

    #select_all_bordereaux {
        cursor: pointer;
    }

    #modalBordereauxAEditer .modal-footer {
        padding: 1.15rem 1.75rem;
        background: #ffffff;
        border-top: 1px solid #e7ebf0;
    }

    #modalBordereauxAEditer .modal-footer .btn-secondary {
        min-width: 120px;
    }

    #btn_pre_remplir_selection,
    .btn-pre-remplir-bordereau {
        min-width: 190px;
    }

    #btn_pre_remplir_selection {
        padding: 0.9rem 1.2rem;
    }

    .btn-pre-remplir-bordereau {
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        border-color: rgba(47, 128, 237, 0.2);
    }

    .btn-pre-remplir-bordereau:hover {
        transform: translateY(-1px);
        box-shadow: 0 0.6rem 1.1rem rgba(47, 128, 237, 0.18);
        background-color: #eff7ff;
    }

    .btn-pre-remplir-bordereau:focus-visible,
    #btn_pre_remplir_selection:focus-visible {
        outline: 2px solid rgba(47, 128, 237, 0.35);
        outline-offset: 2px;
    }

    #modalBordereauxAEditer .text-muted {
        font-size: 0.92rem;
    }
</style>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(function() {
        var bordereauxSelectionFiltree = null;

        var hideAllSections = function() {
            $('#infos_criteres_1, #infos_criteres_2, #infos_criteres_3, #infos_date_contrat, #infos_type_affichage, #bouton_affichage, #infos_type_de_carte').addClass('d-none');
        };

        var reinitialiserFiltreBordereaux = function() {
            bordereauxSelectionFiltree = null;
        };

        var resetSecondaryFields = function() {
            $('#matricule_debut, #matricule_fin, #police, #produit, #famille_debut, #famille_fin, #carte_debut, #carte_fin, #date_debut_contrat, #date_fin_contrat').val('');
            $('#police, #produit, #famille_debut, #famille_fin, #carte_debut, #carte_fin').prop('disabled', true);
            $('.type_affichage, .criteres_complementaire, .type_de_carte').prop('checked', false);
            $('#fin_contrat').prop('checked', true); // Cocher par défaut
            $('#afficher_taux').prop('checked', false).val(0);
            $('#copier_coller_matricule, #copier_coller_famille, #copier_coller_carte').addClass('d-none');
        };

        var showChoiceSection = function(choice) {
            hideAllSections();
            resetSecondaryFields();
            $('#infos_criteres_3').removeClass('d-none');
            $('#infos_type_de_carte').removeClass('d-none');

            if (choice === 'par_matricule' || choice === 'par_police' || choice === 'par_produit') {
                $('#infos_criteres_1').removeClass('d-none');
            }

            if (choice === 'par_famille' || choice === 'par_carte') {
                $('#infos_criteres_2').removeClass('d-none');
            }

            if (choice === 'par_matricule') {
                $('#matricule_debut, #matricule_fin').prop('disabled', false).first().focus();
            }
            if (choice === 'par_police') {
                $('#police').prop('disabled', false).focus();
            }
            if (choice === 'par_produit') {
                $('#produit').prop('disabled', false).focus();
            }
            if (choice === 'par_famille') {
                $('#famille_debut, #famille_fin').prop('disabled', false).first().focus();
            }
            if (choice === 'par_carte') {
                $('#carte_debut, #carte_fin').prop('disabled', false).first().focus();
            }
        };

        var updateAffichageButton = function() {
            var affichage = $('.type_affichage:checked').val();
            if (affichage) {
                $('#bouton_affichage').removeClass('d-none');
                var label = affichage === 'visualisation' ? 'Visualiser' : 'Afficher && Imprimer';
                $('#btn_affiche_visualisation_cartes').html(label + ' <i class="ti ti-check ms-1"></i>');
            }
        };

        $('.choix').on('change', function() {
            reinitialiserFiltreBordereaux();
            showChoiceSection($(this).val());
        });

        $('.criteres_complementaire').on('change', function() {
            if ($(this).val() === 'forcer_date') {
                $('#infos_date_contrat').removeClass('d-none');
            } else {
                $('#infos_date_contrat').addClass('d-none');
                $('#date_debut_contrat, #date_fin_contrat').val('');
            }
            $('#infos_type_affichage').addClass('d-none');
            $('#bouton_affichage').addClass('d-none');
            $('.type_de_carte').prop('checked', false);
        });

        $('.type_de_carte').on('change', function() {
            reinitialiserFiltreBordereaux();
            $('#infos_type_affichage').removeClass('d-none');
            $('#bouton_affichage').addClass('d-none');
            $('.type_affichage').prop('checked', false);
        });

        $('.type_affichage').on('change', function() {
            updateAffichageButton();
        });

        $('#copier_coller_matricule').on('click', function() {
            $('#matricule_fin').val($('#matricule_debut').val());
        });
        $('#copier_coller_famille').on('click', function() {
            $('#famille_fin').val($('#famille_debut').val());
        });
        $('#copier_coller_carte').on('click', function() {
            $('#carte_fin').val($('#carte_debut').val());
        });

        $('#matricule_debut').on('input', function() {
            $(this).val().trim() ? $('#copier_coller_matricule').removeClass('d-none') : ($('#copier_coller_matricule').addClass('d-none'), $('#matricule_fin').val(''));
        });
        $('#famille_debut').on('input', function() {
            $(this).val().trim() ? $('#copier_coller_famille').removeClass('d-none') : ($('#copier_coller_famille').addClass('d-none'), $('#famille_fin').val(''));
        });
        $('#carte_debut').on('input', function() {
            $(this).val().trim() ? $('#copier_coller_carte').removeClass('d-none') : ($('#copier_coller_carte').addClass('d-none'), $('#carte_fin').val(''));
        });

        $('#matricule_debut, #matricule_fin, #police, #produit, #famille_debut, #famille_fin, #carte_debut, #carte_fin').on('input', function() {
            reinitialiserFiltreBordereaux();
        });

        $('#afficher_taux').on('change', function() {
            $(this).val($(this).is(':checked') ? 1 : 0);
        });

        var obtenirDateSelectionneeBordereaux = function() {
            return $('#date_filter_bordereaux').val() || new Date().toISOString().split('T')[0];
        };

        var chargerBordereauxAEditer = function() {
            var dateSelectionnee = obtenirDateSelectionneeBordereaux();
$('#table_bordereaux_a_editer tbody').html('<tr><td colspan="8" class="text-center text-muted">Chargement...</td></tr>');

            $.ajax({
                url: '{{ url("bordereaux-a-editer") }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (!response.success || !response.data || !response.data.length) {
                        $('#table_bordereaux_a_editer tbody').html('<tr><td colspan="8" class="text-center text-muted">Aucun bordereau à éditer pour la date sélectionnée.</td></tr>');
                        mettreAJourCompteurBordereaux(dateSelectionnee);
                        return;
                    }

                    var groupedItems = {};
                    response.data.forEach(function(item) {
                        var key = String(item.numfam || '');
                        if (!groupedItems[key]) {
                            groupedItems[key] = [];
                        }
                        groupedItems[key].push(item);
                    });

                    var rows = Object.keys(groupedItems).map(function(key) {
                        var items = groupedItems[key];
                        var firstItem = items[0] || {};
                        var membersHtml = items.map(function(item) {
                            return '<div class="small text-muted">' + (item.matricule || '') + ' — ' + (item.nomassure || '') + '</div>';
                        }).join('');
                        var datesAEditionHtml = items.map(function(item) {
                            return '<div class="small text-nowrap">' + (item.dateheure_aediter || '—') + '</div>';
                        }).join('');
                        var isAEditer = items.some(function(item) {
                            return Number(item.est_a_editer) === 1;
                        });
                        var numCli = Number(firstItem.numcli || 0);
                        var statutHtml = isAEditer
                            ? '<span class="badge bg-danger text-white">Carte à éditer</span>'
                            : '<span class="badge bg-danger">Carte à éditer</span>';
                        var matricules = items.map(function(item) {
                            return (item.matricule || '').toString().trim();
                        }).filter(function(value) {
                            return value !== '';
                        }).sort(function(a, b) {
                            return a.localeCompare(b, undefined, {numeric: true, sensitivity: 'base'});
                        });
                        var matriculeDebut = matricules.length ? matricules[0] : '';
                        var matriculeFin = matricules.length ? matricules[matricules.length - 1] : '';

                        return '<tr>' +
                            '<td class="text-center align-middle"><input type="checkbox" class="form-check-input select-bordereau-item" data-numfam="' + (firstItem.numfam || '') + '" data-numcli="' + numCli + '" data-matricule-debut="' + matriculeDebut + '" data-matricule-fin="' + matriculeFin + '"></td>' +
                            '<td><strong>#' + (firstItem.numfam || '') + '</strong></td>' +
                            '<td><span class="fw-semibold">' + (items.length > 1 ? items.length + ' membres' : (firstItem.matricule || '')) + '</span></td>' +
                            '<td>' + (items.length > 1 ? membersHtml : (firstItem.nomassure || '')) + '</td>' +
                            '<td>' + datesAEditionHtml + '</td>' +
                            '<td>' + (firstItem.client || '') + '</td>' +
                            '<td>' + statutHtml + '</td>' +
                            '<td class="text-end">' +
                                '<button type="button" class="btn btn-sm btn-outline-primary btn-pre-remplir-bordereau" data-numfam="' + (firstItem.numfam || '') + '" data-numcli="' + numCli + '" data-matricule-debut="' + matriculeDebut + '" data-matricule-fin="' + matriculeFin + '">Pré-remplir</button>' +
                            '</td>' +
                        '</tr>';
                    }).join('');

                    $('#table_bordereaux_a_editer tbody').html(rows);
                    $('#select_all_bordereaux').prop('checked', false);
                    $('#btn_pre_remplir_selection').prop('disabled', true);
                    mettreAJourCompteurBordereaux(dateSelectionnee);
                },
                error: function() {
                    $('#table_bordereaux_a_editer tbody').html('<tr><td colspan="8" class="text-center text-danger">Impossible de charger les bordereaux.</td></tr>');
                    mettreAJourCompteurBordereaux(dateSelectionnee);
                }
            });
        };

        var mettreAJourCompteurBordereaux = function(dateSelectionnee) {
            var selectedDate = dateSelectionnee || obtenirDateSelectionneeBordereaux();
            $.ajax({
                url: '{{ url("bordereaux-a-editer") }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    var count = response && response.data ? response.data.length : 0;
                    var label = count > 0 ? count + ' à éditer' : 'Aucun à éditer';
                    $('#btn_bordereaux_a_editer').html('Bordereaux à éditer <i class="ti ti-file-text ms-2"></i><span class="badge bg-primary ms-2">' + label + '</span>');
                },
                error: function() {
                    $('#btn_bordereaux_a_editer').html('Bordereaux à éditer <i class="ti ti-file-text ms-2"></i><span class="badge bg-secondary ms-2">Erreur</span>');
                }
            });
        };

        $('#btn_bordereaux_a_editer').off('click.bordereaux').on('click.bordereaux', function(e) {
            e.preventDefault();
            $('#modalBordereauxAEditer').modal('show');
            $('#date_filter_bordereaux').val(obtenirDateSelectionneeBordereaux());
            chargerBordereauxAEditer();
        });

        $('#btn_filtrer_bordereaux').off('click.bordereaux').on('click.bordereaux', function(e) {
            e.preventDefault();
            chargerBordereauxAEditer();
        });

        $('#btn_reinitialiser_bordereaux').off('click.bordereaux').on('click.bordereaux', function(e) {
            e.preventDefault();
            $('#date_filter_bordereaux').val(new Date().toISOString().split('T')[0]);
            chargerBordereauxAEditer();
        });

        var miseAJourSelectionBordereaux = function() {
            var total = $('.select-bordereau-item').length;
            var checked = $('.select-bordereau-item:checked').length;
            $('#btn_pre_remplir_selection').prop('disabled', checked === 0);
            $('#select_all_bordereaux').prop('checked', total > 0 && checked === total);
            $('#btn_clear_selection_bordereaux').prop('disabled', checked === 0);
            $('#bordereaux_selection_count').text(checked + ' bordereau' + (checked > 1 ? 'x' : '') + ' sélectionné' + (checked > 1 ? 's' : ''));
        };

        $(document).on('change', '.select-bordereau-item', function() {
            miseAJourSelectionBordereaux();
        });

        $(document).on('change', '#select_all_bordereaux', function() {
            $('.select-bordereau-item').prop('checked', $(this).is(':checked'));
            miseAJourSelectionBordereaux();
        });

        $('#btn_select_all_bordereaux').on('click', function() {
            $('.select-bordereau-item').prop('checked', true);
            $('#select_all_bordereaux').prop('checked', true);
            miseAJourSelectionBordereaux();
        });

        $('#btn_clear_selection_bordereaux').on('click', function() {
            $('.select-bordereau-item').prop('checked', false);
            $('#select_all_bordereaux').prop('checked', false);
            miseAJourSelectionBordereaux();
        });

        $('#btn_pre_remplir_selection').off('click').on('click', function(e) {
            e.preventDefault();
            var selected = $('.select-bordereau-item:checked');
            if (!selected.length) {
                return;
            }

            var entries = [];
            selected.each(function() {
                entries.push({
                    numfam: $(this).data('numfam'),
                    numcli: Number($(this).data('numcli') || 0),
                    matriculeDebut: $(this).data('matricule-debut') || '',
                    matriculeFin: $(this).data('matricule-fin') || ''
                });
            });

            var all184 = entries.every(function(item) {
                return item.numcli === 184;
            });
            var allNon184 = entries.every(function(item) {
                return item.numcli !== 184;
            });

            if (!all184 && !allNon184) {
                alert('Sélection mixte non supportée : choisissez soit uniquement des cartes 184, soit uniquement des autres familles.');
                return;
            }

            if (all184) {
                var matricules = entries.reduce(function(acc, item) {
                    if (item.matriculeDebut) {
                        acc.push(item.matriculeDebut);
                    }
                    if (item.matriculeFin) {
                        acc.push(item.matriculeFin);
                    }
                    return acc;
                }, []).sort(function(a, b) {
                    return a.localeCompare(b, undefined, {numeric: true, sensitivity: 'base'});
                });
                $('#par_matricule').prop('checked', true).trigger('change');
                $('#matricule_debut').val(matricules[0] || '');
                $('#matricule_fin').val(matricules[matricules.length - 1] || '');
            } else {
                var familles = entries.map(function(item) {
                    return Number(item.numfam || 0);
                }).sort(function(a, b) {
                    return a - b;
                });
                $('#par_famille').prop('checked', true).trigger('change');
                $('#famille_debut').val(familles[0] || '');
                $('#famille_fin').val(familles[familles.length - 1] || '');
            }

            if (all184) {
                $('#carte_de_base').prop('checked', false).trigger('change');
                $('#carte_de_complementarite').prop('checked', true).trigger('change');
            } else {
                $('#carte_de_base').prop('checked', true).trigger('change');
                $('#carte_de_complementarite').prop('checked', false).trigger('change');
            }

            bordereauxSelectionFiltree = entries.map(function(item) {
                return String(item.numfam || '').trim();
            }).filter(function(value, index, array) {
                return value !== '' && array.indexOf(value) === index;
            });

            $('#impression_recto').prop('checked', true).trigger('change');
            $('#modalBordereauxAEditer').modal('hide');
            if (all184) {
                $('#matricule_debut').focus();
            } else {
                $('#famille_debut').focus();
            }
            ouvrirAffichageCartes();
        });

        $(document).off('click.bordereaux', '.btn-pre-remplir-bordereau').on('click.bordereaux', '.btn-pre-remplir-bordereau', function() {
            reinitialiserFiltreBordereaux();
            var numFamille = $(this).data('numfam');
            var numCli = Number($(this).data('numcli')) || 0;
            var matriculeDebut = $(this).data('matricule-debut') || '';
            var matriculeFin = $(this).data('matricule-fin') || '';

            if (numCli === 184 && matriculeDebut && matriculeFin) {
                $('#par_matricule').prop('checked', true).trigger('change');
                $('#matricule_debut').val(matriculeDebut);
                $('#matricule_fin').val(matriculeFin);
            } else {
                $('#par_famille').prop('checked', true).trigger('change');
                $('#famille_debut').val(numFamille);
                $('#famille_fin').val(numFamille);
            }

            if (numCli === 184) {
                $('#carte_de_base').prop('checked', false).trigger('change');
                $('#carte_de_complementarite').prop('checked', true).trigger('change');
            } else {
                $('#carte_de_base').prop('checked', true).trigger('change');
                $('#carte_de_complementarite').prop('checked', false).trigger('change');
            }

            bordereauxSelectionFiltree = [String(numFamille || '').trim()].filter(function(value) {
                return value !== '';
            });

            $('#impression_recto').prop('checked', true).trigger('change');

            $('#modalBordereauxAEditer').modal('hide');
            if (numCli === 184) {
                $('#matricule_debut').focus();
            } else {
                $('#famille_debut').focus();
            }
            ouvrirAffichageCartes();
        });

        $('#mode_carte_moderne').on('change', function() {
            var label = $(this).is(':checked') ? 'Mode moderne' : 'Mode classique';
            $('#label_mode_carte').text(label);
        });

        // Initialiser le libellé du switch selon l'état par défaut
        $('#label_mode_carte').text($('#mode_carte_moderne').is(':checked') ? 'Mode moderne' : 'Mode classique');

        mettreAJourCompteurBordereaux();

        var ouvrirAffichageCartes = function() {
            var isModernMode = $('#mode_carte_moderne').is(':checked');
            var choixAffichage = $('.type_affichage:checked').val();
            var critereAffichage = $('.choix:checked').val();
            var typeCarte = $('.type_de_carte:checked').val();
            var critereValidite = $('.criteres_complementaire:checked').val();

            var option = '';
            switch (critereAffichage) {
                case 'par_matricule': option = $('#matricule_debut').val() + '/' + $('#matricule_fin').val(); break;
                case 'par_police': option = $('#police').val() + '/vide'; break;
                case 'par_produit': option = $('#produit').val() + '/vide'; break;
                case 'par_famille': option = $('#famille_debut').val() + '/' + $('#famille_fin').val(); break;
                case 'par_carte': option = $('#carte_debut').val() + '/' + $('#carte_fin').val(); break;
            }

            var optionValidite = 'vide/vide';
            if (critereValidite === 'forcer_date') {
                optionValidite = $('#date_debut_contrat').val() + '/' + $('#date_fin_contrat').val();
            }

            if (!critereAffichage || !typeCarte || !critereValidite) {
                alert('Veuillez renseigner tous les critères obligatoires.');
                return;
            }

            if (isModernMode && choixAffichage !== 'impression_verso') {
                var affichageTaux = $('#afficher_taux').is(':checked') ? 1 : 0;
                var url = '{{ url("impression_cartes_moderne") }}/' + critereAffichage + '/' + typeCarte + '/' + choixAffichage + '/' + option + '/' + critereValidite + '/' + affichageTaux + '/' + optionValidite;
                if (bordereauxSelectionFiltree && bordereauxSelectionFiltree.length) {
                    url += '?selected_numfam=' + encodeURIComponent(bordereauxSelectionFiltree.join(','));
                }
                window.open(url, '_blank');
                return;
            }

            if (isModernMode) {
                var url = '{{ url("impression_cartes_moderne_verso") }}/' + critereAffichage + '/' + typeCarte + '/' + option + '/' + critereValidite + '/' + optionValidite;
                if (bordereauxSelectionFiltree && bordereauxSelectionFiltree.length) {
                    url += '?selected_numfam=' + encodeURIComponent(bordereauxSelectionFiltree.join(','));
                }
                window.open(url, '_blank');
                return;
            }

            var affichageTaux = $('#afficher_taux').is(':checked') ? 1 : 0;
                var url = '{{ url("impression_cartes") }}/' + critereAffichage + '/' + typeCarte + '/' + choixAffichage + '/' + option + '/' + critereValidite + '/' + affichageTaux + '/' + optionValidite;
                if (bordereauxSelectionFiltree && bordereauxSelectionFiltree.length) {
                    url += '?selected_numfam=' + encodeURIComponent(bordereauxSelectionFiltree.join(','));
                }
            window.open(url, '_blank');
        };

        $('#btn_affiche_visualisation_cartes').off('click').on('click', function(e) {
            e.preventDefault();
            ouvrirAffichageCartes();
        });

        hideAllSections();
        resetSecondaryFields();
        // Afficher la section critères complémentaires et cocher 'Fin contrat' dès le chargement
        $('#infos_criteres_3').removeClass('d-none');
        $('#fin_contrat').prop('checked', true);
    });
</script>
