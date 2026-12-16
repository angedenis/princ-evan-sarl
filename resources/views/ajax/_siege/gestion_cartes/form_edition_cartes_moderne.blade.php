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
                        <span class="badge rounded-pill bg-dark fs-6 px-4 py-2 shadow-sm">Mode moderne</span>
                    </div>
                </div>
                <div class="card-body">
                    <form id="form_edition_cartes" novalidate>
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="ti ti-filter text-primary"></i>
                                <h5 class="mb-0 text-primary">Critère d'affichage des cartes <span class="text-danger">*</span></h5>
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
                                        <input type="radio" class="switch-input criteres_complementaire" name="criteres_complementaire" id="fin_contrat" value="fin_contrat">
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
                                <button id="btn_affiche_visualisation" type="button" class="btn btn-primary btn-lg px-5">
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

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(function() {
        var hideAllSections = function() {
            $('#infos_criteres_1, #infos_criteres_2, #infos_criteres_3, #infos_date_contrat, #infos_type_affichage, #bouton_affichage, #infos_type_de_carte').addClass('d-none');
        };

        var resetSecondaryFields = function() {
            $('#matricule_debut, #matricule_fin, #police, #produit, #famille_debut, #famille_fin, #carte_debut, #carte_fin, #date_debut_contrat, #date_fin_contrat').val('');
            $('#police, #produit, #famille_debut, #famille_fin, #carte_debut, #carte_fin').prop('disabled', true);
            $('.type_affichage, .criteres_complementaire, .type_de_carte').prop('checked', false);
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
                $('#btn_affiche_visualisation').html(label + ' <i class="ti ti-check ms-1"></i>');
            }
        };

        $('.choix').on('change', function() {
            showChoiceSection($(this).val());
        });

        $('.criteres_complementaire').on('change', function() {
            if ($(this).val() === 'forcer_date') {
                $('#infos_date_contrat').removeClass('d-none');
            } else {
                $('#infos_date_contrat').addClass('d-none');
            }
            $('#infos_type_affichage').addClass('d-none');
            $('#bouton_affichage').addClass('d-none');
            $('.type_de_carte').prop('checked', false);
        });

        $('.type_de_carte').on('change', function() {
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

        $('#afficher_taux').on('change', function() {
            $(this).val($(this).is(':checked') ? 1 : 0);
        });

        $('#btn_affiche_visualisation').on('click', function(e) {
            var choixAffichage = $('.type_affichage:checked').val();
            if (choixAffichage !== 'impression_verso') {
                imprimer_cartes_moderne('carte_assurance');
                return;
            }

            e.stopImmediatePropagation();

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

            var url = '{{ url("impression_cartes_moderne_verso") }}/' + critereAffichage + '/' + typeCarte + '/' + option + '/' + critereValidite + '/' + optionValidite;
            window.open(url, '_blank');
        });

        hideAllSections();
        resetSecondaryFields();
    });
</script>
