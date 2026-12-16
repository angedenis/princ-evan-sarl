
<style>
    .custom-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(91, 204, 246, 0.15);
        background: #fff;
        margin-top: 24px;
    }
    .custom-divider {
        border-top: 2px dashed #5bccf6;
        margin: 24px 0 16px 0;
    }
    .custom-label {
        font-size: 1rem;
        font-weight: 600;
        color: #222;
    }
    .custom-radio .switch-label {
        font-size: 1rem;
        color: #5bccf6;
        font-weight: 600;
    }
    .custom-radio input[type="radio"]:checked + .switch-toggle-slider .switch-on {
        background: #5bccf6;
    }
    .custom-btn-primary {
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 32px;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(53, 134, 255, 0.10);
        transition: background 0.2s;
    }
    .custom-btn-primary:hover {
        background: linear-gradient(90deg, #3586ff 0%, #5bccf6 100%);
    }
    .custom-form-control {
        border-radius: 8px;
        border: 1px solid #e0e7ef;
        font-size: 1rem;
        padding: 8px 14px;
        box-shadow: none;
        transition: border 0.2s;
    }
    .custom-form-control:focus {
        border: 1.5px solid #5bccf6;
        outline: none;
    }
    .custom-section-title {
        font-size: 1.1rem;
        color: #3586ff;
        font-weight: 700;
        margin-bottom: 12px;
    }
    .custom-copier-btn {
        background: #e6f7ff;
        color: #3586ff;
        border: none;
        border-radius: 6px;
        font-size: 0.95rem;
        padding: 4px 14px;
        font-weight: 500;
        transition: background 0.2s;
    }
    .custom-copier-btn:hover {
        background: #5bccf6;
        color: #fff;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-7">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #3586ff;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-shopping-cart'></i> <span style="font-weight:600; color:#3586ff;">{{@$bandeau}}</span>
        </div>
    </div>
    <div class="col-12">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="custom-section-title">
                            Veuillez choisir le critère d'affichage des cartes imprimées pour lesquelles vous voulez faire la remise <span style="color:red">*</span>
                        </div>
                        <div class="mb-3 row justify-content-center">
                            <div class="form-check col-md-2 col-form-label custom-radio">
                                <label for="par_matricule" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="par_matricule" value="par_matricule">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">Par matricule</span>
                                </label>
                            </div>
                            <div class="form-check col-md-2 col-form-label custom-radio">
                                <label for="par_police" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="par_police" value="par_police">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">Par Police</span>
                                </label>
                            </div>
                            <div class="form-check col-md-2 col-form-label custom-radio">
                                <label for="par_produit" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="par_produit" value="par_produit">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">Par Produit</span>
                                </label>
                            </div>
                            <div class="form-check col-md-2 col-form-label custom-radio">
                                <label for="par_famille" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="par_famille" value="par_famille">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">Par famille</span>
                                </label>
                            </div>
                            <div class="form-check col-md-2 col-form-label custom-radio">
                                <label for="par_carte" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="par_carte" value="par_carte">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">Par N°carte</span>
                                </label>
                            </div>
                        </div>
                        <div id="infos_criteres_1">
                            <hr class="custom-divider">
                            <div class="custom-section-title">Critères complémentaires liés aux matricules, numéros de police ou codes des produits</div>
                            <div class="mb-3 row align-items-end">
                                <div class="col-md-3 col-form-label">
                                    <label for="matricule_debut" class="custom-label">Matricule début <span style="color:red">*</span> :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="matricule_debut" placeholder="Matricule début">
                                </div>
                                <div class="col-md-1 col-form-label" id="div_copier_coller_matricule">
                                    <button class="custom-copier-btn" id="copier_coller_matricule">Copier & coller</button>
                                </div>
                                <div class="col-md-3 col-form-label">
                                    <label for="matricule_fin" class="custom-label">Matricule fin <span style="color:red">*</span> :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="matricule_fin" placeholder="Matricule fin">
                                </div>
                                <div class="col-md-1 col-form-label text-center">
                                    <span style="font-weight:600; color:#3586ff;">ou</span>
                                </div>
                                <div class="col-md-2 col-form-label">
                                    <label for="police" class="custom-label">N° Police :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="police" placeholder="N° De Police">
                                </div>
                                <div class="col-md-2 col-form-label">
                                    <label for="produit" class="custom-label">Code du Produit :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="produit" placeholder="Code Du Produit">
                                </div>
                            </div>
                        </div>
                        <div id="infos_criteres_2">
                            <hr class="custom-divider">
                            <div class="custom-section-title">Critères complémentaires liés aux numéros de famille ou aux numéros de cartes</div>
                            <div class="mb-3 row align-items-end">
                                <div class="col-md-2 col-form-label">
                                    <label for="famille_debut" class="custom-label">N° Début Famille :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="famille_debut" placeholder="" onkeypress="return activate_number(event);">
                                </div>
                                <div class="col-md-1 col-form-label" id="div_copier_coller_famille">
                                    <button class="custom-copier-btn" id="copier_coller_famille">Copier & coller</button>
                                </div>
                                <div class="col-md-2 col-form-label">
                                    <label for="famille_fin" class="custom-label">N° Fin Famille :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="famille_fin" placeholder="" onkeypress="return activate_number(event);">
                                </div>
                                <div class="col-md-1 col-form-label text-center">
                                    <span style="font-weight:600; color:#3586ff;">ou</span>
                                </div>
                                <div class="col-md-2 col-form-label">
                                    <label for="carte_debut" class="custom-label">N° Début Carte :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="carte_debut" placeholder="" onkeypress="return activate_number(event);">
                                </div>
                                <div class="col-md-1 col-form-label" id="div_copier_coller_carte">
                                    <button class="custom-copier-btn" id="copier_coller_carte">Copier & coller</button>
                                </div>
                                <div class="col-md-2 col-form-label">
                                    <label for="carte_fin" class="custom-label">N° Fin Carte :</label>
                                    <input autocomplete="off" class="form-control custom-form-control" type="text" id="carte_fin" placeholder="" onkeypress="return activate_number(event);">
                                </div>
                            </div>
                        </div>
                        <div id="bouton_affichage">
                            <hr class="custom-divider">
                            <div class="custom-section-title">Afficher les cartes en fonction des critères renseignés ci-dessus</div>
                            <div class="col-md-12 col-form-label btn_afficher text-center">
                                <button onclick="remise_de_cartes()" type="button" class="custom-btn-primary">Afficher <i class="ti ti-check me-1"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
$('#infos_criteres_1').hide();
$('#infos_criteres_2').hide();
$('#infos_date_contrat').hide();
$('#infos_type_affichage').hide();
$('#bouton_affichage').hide();
$('#infos_type_de_carte').hide();

$('#div_copier_coller_matricule').hide();
$('#div_copier_coller_carte').hide();
$('#div_copier_coller_famille').hide();

$("#par_matricule").click(function(event){
    $('#infos_criteres_1').show('slow');
    $('#infos_criteres_2').hide('slow');
    $('#infos_date_contrat').hide('slow');
    $('#infos_type_affichage').hide('slow');
    $('#infos_type_de_carte').hide('slow');
    $('#bouton_affichage').show('slow');

    $('#matricule_debut').prop('disabled', false);
    $('#matricule_fin').prop('disabled', false);
    $('#matricule_debut').focus();
    $('#produit').prop('disabled', true);
    $('#police').prop('disabled', true);

        $('.type_affichage').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_complementaire').each(function() {
           $(this).prop('checked', false)
        });

        $('.type_de_carte').each(function() {
           $(this).prop('checked', false)
        });

        $('#afficher_taux').prop('checked', false);

        $('#date_debut_contrat').val('');
        $('#date_fin_contrat').val('');
        $('#carte_fin').val('');
        $('#carte_debut').val('');
        $('#famille_fin').val('');
        $('#famille_debut').val('');
        $('#matricule_fin').val('');
        $('#matricule_debut').val('');
        $('#police').val('');
        $('#produit').val('');

        $('#div_copier_coller_matricule').hide();
        $('#div_copier_coller_carte').hide();
        $('#div_copier_coller_famille').hide();

});

$("#par_police").click(function(event){
    $('#infos_criteres_1').show('slow');
    $('#infos_criteres_2').hide('slow');
    $('#bouton_affichage').show('slow');

    $('#police').prop('disabled', false);
    $('#police').focus();
    $('#produit').prop('disabled', true);
    $('#matricule_debut').prop('disabled', true);
    $('#matricule_fin').prop('disabled', true);


        $('.type_affichage').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_complementaire').each(function() {
           $(this).prop('checked', false)
        });

        $('.type_de_carte').each(function() {
           $(this).prop('checked', false)
        });

        $('#afficher_taux').prop('checked', false);

        $('#date_debut_contrat').val('');
        $('#date_fin_contrat').val('');
        $('#carte_fin').val('');
        $('#carte_debut').val('');
        $('#famille_fin').val('');
        $('#famille_debut').val('');
        $('#matricule_fin').val('');
        $('#matricule_debut').val('');
        $('#police').val('');
        $('#produit').val('');

        $('#div_copier_coller_matricule').hide();
        $('#div_copier_coller_carte').hide();
        $('#div_copier_coller_famille').hide();

});

$("#par_produit").click(function(event){
    $('#infos_criteres_1').show('slow');
    $('#infos_criteres_2').hide('slow');
    $('#bouton_affichage').show('slow');

    $('#produit').prop('disabled', false);
    $('#produit').focus();
    $('#police').prop('disabled', true);
    $('#matricule_debut').prop('disabled', true);
    $('#matricule_fin').prop('disabled', true);

        $('.type_affichage').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_complementaire').each(function() {
           $(this).prop('checked', false)
        });

        $('.type_de_carte').each(function() {
           $(this).prop('checked', false)
        });

        $('#afficher_taux').prop('checked', false);

        $('#date_debut_contrat').val('');
        $('#date_fin_contrat').val('');
        $('#carte_fin').val('');
        $('#carte_debut').val('');
        $('#famille_fin').val('');
        $('#famille_debut').val('');
        $('#matricule_fin').val('');
        $('#matricule_debut').val('');
        $('#police').val('');
        $('#produit').val('');

        $('#div_copier_coller_matricule').hide();
        $('#div_copier_coller_carte').hide();
        $('#div_copier_coller_famille').hide();

});

$("#par_famille").click(function(event){
    $('#infos_criteres_1').hide('slow');
    $('#infos_criteres_2').show('slow');
    $('#bouton_affichage').show('slow');

    $('#famille_debut').prop('disabled', false);
    $('#famille_fin').prop('disabled', false);
    $('#famille_debut').focus();
    $('#carte_debut').prop('disabled', true);
    $('#carte_fin').prop('disabled', true);

        $('.type_affichage').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_complementaire').each(function() {
           $(this).prop('checked', false)
        });

        $('.type_de_carte').each(function() {
           $(this).prop('checked', false)
        });

        $('#afficher_taux').prop('checked', false);

        $('#date_debut_contrat').val('');
        $('#date_fin_contrat').val('');
        $('#carte_fin').val('');
        $('#carte_debut').val('');
        $('#famille_fin').val('');
        $('#famille_debut').val('');
        $('#matricule_fin').val('');
        $('#matricule_debut').val('');
        $('#police').val('');
        $('#produit').val('');

        $('#div_copier_coller_matricule').hide();
        $('#div_copier_coller_carte').hide();
        $('#div_copier_coller_famille').hide();

});

$("#par_carte").click(function(event){
    $('#infos_criteres_1').hide('slow');
    $('#infos_criteres_2').show('slow');
    $('#bouton_affichage').show('slow');

    $('#carte_debut').prop('disabled', false);
    $('#carte_fin').prop('disabled', false);
    $('#carte_debut').focus();
    $('#famille_debut').prop('disabled', true);
    $('#famille_fin').prop('disabled', true);

        $('.type_affichage').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_complementaire').each(function() {
           $(this).prop('checked', false)
        });

        $('.type_de_carte').each(function() {
           $(this).prop('checked', false)
        });

        $('#afficher_taux').prop('checked', false);

        $('#date_debut_contrat').val('');
        $('#date_fin_contrat').val('');
        $('#carte_fin').val('');
        $('#carte_debut').val('');
        $('#famille_fin').val('');
        $('#famille_debut').val('');
        $('#matricule_fin').val('');
        $('#matricule_debut').val('');
        $('#police').val('');
        $('#produit').val('');

        $('#div_copier_coller_matricule').hide();
        $('#div_copier_coller_carte').hide();
        $('#div_copier_coller_famille').hide();

});



$("#copier_coller_matricule").click(function(event){
    $('#matricule_fin').val($('#matricule_debut').val());
});

$("#copier_coller_famille").click(function(event){
    $('#famille_fin').val($('#famille_debut').val());
});

$("#copier_coller_carte").click(function(event){
    $('#carte_fin').val($('#carte_debut').val());
});

$("#matricule_debut").keyup(function(){
    if ($("#matricule_debut").val() != '') {
        $('#div_copier_coller_matricule').show('slow');
    }else{
        $('#div_copier_coller_matricule').hide('slow');
        $("#matricule_fin").val('')
    }
});

$("#famille_debut").keyup(function(){
    if ($("#famille_debut").val() != '') {
        $('#div_copier_coller_famille').show('slow');
    }else{
        $('#div_copier_coller_famille').hide('slow');
        $("#famille_fin").val('')
    }
});

$("#carte_debut").keyup(function(){
    if ($("#carte_debut").val() != '') {
        $('#div_copier_coller_carte').show('slow');
    }else{
        $('#div_copier_coller_carte').hide('slow');
        $("#carte_fin").val('')
    }
});


</script>
