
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
        <div class="card custom-card mb-4">
            <div class="card-body">
                    <div class="mb-3 row justify-content-center">
                        <div class="form-check col-md-3 col-form-label custom-radio">
                            <label for="distribution_prestataire" class="switch">
                                <input type="radio" class="switch-input choix" name="choix" id="distribution_prestataire" value="distribution_prestataire">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label">Par nom prestataire</span>
                            </label>
                        </div>
                        <div class="col-md-1 text-center">
                            <span style="font-weight:700; color:#3586ff;">ou</span>
                        </div>
                        <div class="form-check col-md-3 col-form-label custom-radio">
                            <label for="distribution_assure" class="switch">
                                <input type="radio" class="switch-input choix" name="choix" id="distribution_assure" value="distribution_assure">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label">Par matricule assuré</span>
                            </label>
                        </div>
                        <div class="col-md-1 text-center">
                            <span style="font-weight:700; color:#3586ff;">ou</span>
                        </div>
                        <div class="form-check col-md-4 col-form-label custom-radio">
                            <label for="visualisation_numero_bon" class="switch">
                                <input type="radio" class="switch-input choix" name="choix" id="visualisation_numero_bon" value="visualisation_numero_bon">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label">Par numéro de bon</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr class="custom-divider">
                    </div>
                    <div id="choix_destinataire" class="mb-3 row align-items-end">
                        <div class="col-md-5 col-form-label">
                            <label for="codePrestataire" class="custom-label">Prestataire <span style="color:red">*</span> :</label>
                            <select id="codePrestataire" class="select2 form-select custom-form-control" data-allow-clear="true">
                                <option value="">Cliquez ici pour rechercher un site</option>
                                    @foreach($donnees_presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                    @endforeach
                            </select>
                        </div>
                        <div class="col-md-1 col-form-label text-center">
                            <span style="font-weight:700; color:#3586ff;">ou</span>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="matricule" class="custom-label">Matricule :</label>
                            <input autocomplete="off" class="form-control custom-form-control" type="text" id="matricule" placeholder="Matricule">
                        </div>
                        <div class="col-md-1 col-form-label text-center">
                            <span style="font-weight:700; color:#3586ff;">ou</span>
                        </div>
                        <div class="col-md-2 col-form-label">
                            <label for="numeroBon" class="custom-label">Numéro du bon :</label>
                            <input autocomplete="off" class="form-control custom-form-control" type="text" id="numeroBon" placeholder="Numéro" onkeypress="return activate_number(event);">
                        </div>
                    </div>
                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="profilConnecte" value="{{ session()->get('userdata')['user_profil'] }}" >

            </div>
        </div>
        <div id="bouton_verification" class="card custom-card mb-4">
            <div class="col-md-12 col-form-label text-center">
                <button onclick="verifier_informations_sortie_bons()" type="button" class="custom-btn-primary">Vérifier <i class="ti ti-check me-1"></i></button>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>


<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
$('#choix_destinataire').hide();
$('#bouton_verification').hide();

$("#distribution_prestataire").click(function(event){
    $('#infos_distribution_bon').hide('slow');
    $('#save_distribution_bon').hide('slow');

    $('#choix_destinataire').show('slow');
    $('#bouton_verification').hide('slow');

    $('#matricule').prop('disabled', true);
    $('#codePrestataire').prop('disabled', false);
    $('#numeroBon').prop('disabled', true);
    $('#codePrestataire').focus();
    $("#matricule").val('');
    $("#numeroBon").val('');
});

$("#distribution_assure").click(function(event){
    $('#infos_distribution_bon').hide('slow');
    $('#save_distribution_bon').hide('slow');

    $('#choix_destinataire').show('slow');
    $('#bouton_verification').hide('slow');

    $('#codePrestataire').prop('disabled', true);
    $('#matricule').prop('disabled', false);
    $('#numeroBon').prop('disabled', true);
    $('#matricule').focus();

    $("#numeroBon").val('');
    $("#codePrestataire").val('').trigger('change');
});

$("#visualisation_numero_bon").click(function(event){
    $('#infos_distribution_bon').hide('slow');
    $('#save_distribution_bon').hide('slow');

    $('#choix_destinataire').show('slow');
    $('#bouton_verification').hide('slow');

    $('#matricule').prop('disabled', true);
    $('#codePrestataire').prop('disabled', true);
    $('#numeroBon').prop('disabled', false);
    $('#numeroBon').focus();
    $("#matricule").val('');
    $("#codePrestataire").val('').trigger('change');
});


$("#matricule").keyup(function(){
    $('#infos_distribution_bon').hide('slow');
    $('#save_distribution_bon').hide('slow');
    $('#div_retour').html('');

    if ($("#matricule").val() != '') {
        $('#bouton_verification').show('slow');
    }else{
        $('#bouton_verification').hide('slow');
        $("#matricule").val('');
    }
});

$("#codePrestataire").change(function(){
    $('#infos_distribution_bon').hide('slow');
    $('#save_distribution_bon').hide('slow');
    $('#div_retour').html('');

    if ($("#codePrestataire").val() != '') {
        $('#bouton_verification').show('slow');
    }else{
        $('#bouton_verification').hide('slow');
    }
});

$("#numeroBon").keyup(function(){
    $('#infos_distribution_bon').hide('slow');
    $('#save_distribution_bon').hide('slow');
    $('#div_retour').html('');

    if ($("#numeroBon").val() != '') {
        $('#bouton_verification').show('slow');
    }else{
        $('#bouton_verification').hide('slow');
        $("#numeroBon").val('');
    }
});

</script>
