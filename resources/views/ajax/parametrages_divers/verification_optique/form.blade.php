
<style>
    .modern-breadcrumb-optique {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-optique a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-optique a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-optique {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-optique:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-optique .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-optique input.form-control, .modern-card-optique select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-optique input.form-control:focus, .modern-card-optique select.form-select:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 2px #58b8e533;
    }
    .modern-card-optique .modern-btn-optique-info {
        width: 100%;
        background: linear-gradient(90deg, #38bdf8 0%, #2563eb 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 0;
    }
    .modern-card-optique .modern-btn-optique-info:hover {
        background: linear-gradient(90deg, #2563eb 0%, #38bdf8 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-card-optique .modern-btn-optique-linkedin {
        width: 100%;
        background: linear-gradient(90deg, #0077b5 0%, #38bdf8 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 0;
    }
    .modern-card-optique .modern-btn-optique-linkedin:hover {
        background: linear-gradient(90deg, #38bdf8 0%, #0077b5 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-divider-optique {
        border: none;
        border-top: 2px dashed #58b8e5;
        margin: 1.5em 0 1.2em 0;
        position: relative;
        text-align: center;
    }
    .modern-divider-optique .modern-divider-text {
        position: relative;
        top: -1.2em;
        background: #f8fafc;
        display: inline-block;
        padding: 0 1.2em;
        font-size: 1.08em;
        font-weight: 700;
        color: #2563eb;
        letter-spacing: 0.01em;
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-optique {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-optique {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-divider-optique .modern-divider-text {
            font-size: 0.98em;
            padding: 0 0.5em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-optique">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-plus"></i> {{@$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-optique">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="modern-divider-optique"><span class="modern-divider-text">Vérifier si un prestataire est actif</span></div>
                    <div class="row align-items-end g-2 mb-2">
                        <div class="col-md-5 col-12 mb-2">
                            <select onchange="affiche_actif_inactif();" id="codpresta" class="select2 form-select form-select-lg">
                                <option value="0">Cliquez ici pour rechercher centre</option>
                                @foreach($presta as $value)
                                    <option value="{{$value->codpresta}}|{{$value->actif}}">{{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="status_activite" class="col-md-5 col-12 mb-2"></div>
                    </div>
                    <div class="modern-divider-optique"><span class="modern-divider-text">Rechercher la dernière prise de lunettes d'un assuré</span></div>
                    <div class="row align-items-end g-2 mb-2">
                        <div class="col-md-5 col-12 mb-2">
                            <input class="form-control" type="text" id="matricule_verification" placeholder="Matricule de l'assuré" autocomplete="off">
                        </div>
                        <div class="col-md-5 col-12 mb-2 boutons">
                            <button type="button" class="modern-btn-optique-info" onclick="verifier_prise_lunettes();">
                                <i class="menu-icon tf-icons ti ti-search"></i> Rechercher la dernière prise de lunettes
                            </button>
                        </div>
                    </div>
                    <div class="modern-divider-optique"><span class="modern-divider-text">Imprimer le dernier code de validation optique d'un assuré</span></div>
                    <div class="row align-items-end g-2 mb-2">
                        <div class="col-md-5 col-12 mb-2">
                            <input class="form-control" type="text" id="matricule_code_validation" placeholder="Matricule de l'assuré" autocomplete="off">
                        </div>
                        <div class="col-md-5 col-12 mb-2 boutons">
                            <button type="button" class="modern-btn-optique-linkedin" onclick="imprimer_code_validation_optique_par_matricule();">
                                <i class="menu-icon tf-icons ti ti-key"></i> Imprimer le code de validation
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function affiche_actif_inactif()
    {
        var codpresta = $('#codpresta').val();
        var decoup_codpresta = codpresta.split('|');
        var status = decoup_codpresta[1];
        if(status == 1){$('#status_activite').html('<div class="alert alert-info" role="alert"><strong>Ce prestataire actif.</strong></div>');}
        if(status == 0){$('#status_activite').html('<div class="alert alert-danger" role="alert"><strong>Ce prestataire inactif.</strong></div>');}
    }
</script>
