
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-trash'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 2px;" class="col-md-2">
                            <label for="numbon" class="form-label" style="font-size: 12pt;">
                                <strong>Numéro du bon * :</strong>
                            </label>
                        </div>
                        <div class="col-md-3">
                            <input style="color: red; text-align: center; font-weight: bold; font-size: 12pt;" class="form-control" type="text" value="" id="numbon" placeholder="Saisir le numéro du bon" onkeypress="return activate_number(event);">
                        </div>
                        <div id="div_matricule" class="col-md-3">
                            <input class="form-control" type="text" value="" id="matriculeSaisi" placeholder="Saisir le matricule du malade">
                        </div>
                        <div id="boutons" class="col-md-2">
                            <center>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="suppression_bon_pharmacie_formulaire();" class="btn btn-danger waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-trash'></i> Supprimer
                                </button>
                            </center>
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
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#div_confort').hide();
    $('#boutons_2').hide();
</script>
