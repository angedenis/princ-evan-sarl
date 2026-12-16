
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0 pb-2">
                    <span class="badge rounded-pill bg-dark fs-6 px-4 py-2 shadow-sm">
                        <i class="ti ti-id-badge me-2"></i>Édition des badges
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <span class="fw-bold fs-6 text-primary">
                                    <i class="ti ti-filter me-2"></i>Veuillez choisir le critère d'affichage des badges <span class="text-danger">*</span>
                                </span>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="form-check col-md-4">
                                    <label for="sogemad" class="switch">
                                        <input type="radio" class="switch-input choix" name="choix" id="sogemad" value="sogemad">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Badges du personnel SOGEMAD</strong></span>
                                    </label>
                                </div>
                                <div class="form-check col-md-4">
                                    <label for="commerciaux" class="switch">
                                        <input type="radio" class="switch-input choix" name="choix" id="commerciaux" value="commerciaux">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Badges des Commerciaux</strong></span>
                                    </label>
                                </div>
                                <div class="form-check col-md-4">
                                    <label for="medecin" class="switch">
                                        <input type="radio" class="switch-input choix" name="choix" id="medecin" value="medecin">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Badges des Médecins</strong></span>
                                    </label>
                                </div>
                                <div class="form-check col-md-4">
                                    <label for="stagiaire" class="switch">
                                        <input type="radio" class="switch-input choix" name="choix" id="stagiaire" value="stagiaire">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Badges des Stagiaires</strong></span>
                                    </label>
                                </div>
                                <div class="form-check col-md-4">
                                    <label for="pyramide" class="switch">
                                        <input type="radio" class="switch-input choix" name="choix" id="pyramide" value="pyramide">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Badges du personnel de Pyramide</strong></span>
                                    </label>
                                </div>
                                <div class="form-check col-md-4">
                                    <label for="joboptique" class="switch">
                                        <input type="radio" class="switch-input choix" name="choix" id="joboptique" value="joboptique">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Badges du personnel de JobOptique</strong></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div id="">
                            <div class="divider divider-dashed">
                                <div class="divider-text">
                                    <strong>
                                        Critères complémentaires liés aux matricules ou aux numéros de police ou aux codes des produits.
                                    </strong>
                                </div>
                            </div>
                            <div class="row g-3 align-items-end mb-4">
                                <div class="col-md-3">
                                    <label for="matricule" class="form-label fw-semibold">Matricule <span class="text-danger">*</span></label>
                                    <input autocomplete="off" class="form-control fw-bold" type="text" id="matricule" placeholder="Matricule">
                                </div>
                                <div class="col-md-2">
                                    <label for="code_commercial" class="form-label fw-semibold">Code commercial <span class="text-danger">*</span></label>
                                    <input autocomplete="off" class="form-control fw-bold" type="text" id="code_commercial" placeholder="Code commercial">
                                </div>
                                <div class="col-md-2">
                                    <label for="numero_badge" class="form-label fw-semibold">N° du badge <span class="text-danger">*</span></label>
                                    <input autocomplete="off" class="form-control fw-bold" type="text" id="numero_badge" placeholder="N° du badge" onkeypress="return activate_number(event);">
                                </div>
                                <div class="col-md-5">
                                    <label for="nom_medecin" class="form-label fw-semibold">Nom & prénoms du médecin <span class="text-danger">*</span></label>
                                    <input autocomplete="off" class="form-control fw-bold" type="text" id="nom_medecin" placeholder="Nom & Prénoms du médecin">
                                </div>
                            </div>
                        </div>
                        <div id="bouton_affichages">
                            <div class="divider divider-dashed">
                                <div class="divider-text">
                                    <strong>
                                        Afficher le PDF lié aux critères renseignés plus haut.
                                    </strong>
                                </div>
                            </div>
                                <div class="col-12 text-center mt-3">
                                    <button id="btn_affiche_visualisation" onclick="imprimer_cartes('badge')" type="button" class="btn btn-primary btn-lg rounded-pill px-4 shadow">Afficher <i class="ti ti-check me-1"></i></button>
                                </div>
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
$('#matricule').prop('disabled', true);
$('#code_commercial').prop('disabled', true);
$('#numero_badge').prop('disabled', true);
$('#nom_medecin').prop('disabled', true);

$("#sogemad").click(function(event){
    $('#matricule').prop('disabled', false);
    $('#code_commercial').prop('disabled', true);
    $('#numero_badge').prop('disabled', true);
    $('#nom_medecin').prop('disabled', true);
    $('#matricule').focus();

    $('#matricule').val('');
    $('#code_commercial').val('');
    $('#numero_badge').val('');
    $('#nom_medecin').val('');
    $('#code_commercial').val('');

});

$("#commerciaux").click(function(event){
    $('#matricule').prop('disabled', true);
    $('#code_commercial').prop('disabled', false);
    $('#numero_badge').prop('disabled', true);
    $('#nom_medecin').prop('disabled', true);
    $('#code_commercial').focus();

    $('#matricule').val('');
    $('#code_commercial').val('');
    $('#numero_badge').val('');
    $('#nom_medecin').val('');
    $('#code_commercial').val('');

});

$("#medecin").click(function(event){
    $('#matricule').prop('disabled', true);
    $('#code_commercial').prop('disabled', true);
    $('#numero_badge').prop('disabled', true);
    $('#nom_medecin').prop('disabled', false);
    $('#nom_medecin').focus();

    $('#matricule').val('');
    $('#code_commercial').val('');
    $('#numero_badge').val('');
    $('#nom_medecin').val('');
    $('#code_commercial').val('');

});

$("#stagiaire").click(function(event){
    $('#matricule').prop('disabled', true);
    $('#code_commercial').prop('disabled', true);
    $('#numero_badge').prop('disabled', false);
    $('#nom_medecin').prop('disabled', true);
    $('#numero_badge').focus();

    $('#matricule').val('');
    $('#code_commercial').val('');
    $('#numero_badge').val('');
    $('#nom_medecin').val('');
    $('#code_commercial').val('');

});

$("#pyramide").click(function(event){
    $('#matricule').prop('disabled', false);
    $('#code_commercial').prop('disabled', true);
    $('#numero_badge').prop('disabled', true);
    $('#nom_medecin').prop('disabled', true);
    $('#matricule').focus();

    $('#matricule').val('');
    $('#code_commercial').val('');
    $('#numero_badge').val('');
    $('#nom_medecin').val('');
    $('#code_commercial').val('');

});

$("#joboptique").click(function(event){
    $('#matricule').prop('disabled', false);
    $('#code_commercial').prop('disabled', true);
    $('#numero_badge').prop('disabled', true);
    $('#nom_medecin').prop('disabled', true);
    $('#matricule').focus();

    $('#matricule').val('');
    $('#code_commercial').val('');
    $('#numero_badge').val('');
    $('#nom_medecin').val('');
    $('#code_commercial').val('');
});
</script>
