
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Paramétrages divers</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <input class="form-control" type="text" id="numbon" placeholder="Saisir le numéro du bon" autocomplete="off">
                        </div>
                        <div style="margin-bottom: 5px;" id="boutons" class="col-md-3">
                            <center>
                                <button style="width: 100%;" type="button" onclick="rechercher_radios_du_bon();" class="btn btn-sm btn-success waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Rechercher les radios du bon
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
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">


<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#boutons_2').hide();
</script>