<?php
use App\Models\All_model;
$all_model = new All_model();
?>
<style>
    .fm-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .fm-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .fm-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .fm-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .fm-btn {
        width: 100%;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .fm-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
    .fm-print {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.10);
    }
    .fm-print:hover {
        background: #bae6fd;
        color: #0c4a6e;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row fm-page">
        <div class="col-md-6 mb-4 fm-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 fm-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-5" style="margin-bottom: 6px;">
                            <label for="numregle" class="form-label fm-title">
                                <strong>VEUILLEZ SELECTIONNER LE PRESTATAIRE :</strong>
                            </label>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 8px;">
                            <select onchange="vide_ancien_resultat();" id="prestataire" class="select2 form-select form-select-lg">
                                <option value="0">Prestataire</option>
                                @foreach($presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 boutons" style="margin-bottom: 8px;">
                            <center>
                                <button type="button" onclick="commencer_saisie_manuelle_facture();" class="btn btn-success waves-effect waves-light fm-btn">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Saisie des factures
                                </button>
                            </center>
                        </div>
                    </div>
                    <div id="div_lien_imprime" class="col-md-12 col-form-label">
                        Si le bordereau n'est pas affiché, cliquez ici
                        <a id="lien_imprime" onclick="rwt(this)" target="_blank" href="{{URL('imprimer_bordereau_reception')}}" data-wpurl="{{URL('imprimer_bordereau_reception')}}" type="button" class="btn btn-icon rounded-pill waves-effect fm-print">
                            <i class="tf-icons ti ti-printer"></i>
                        </a>
                        pour l'afficher.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<div id="div_retour_verif" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $("#div_lien_imprime").hide();
    $('#div_matricule').hide();
    $('#div_codpresta').hide();

    function vide_ancien_resultat()
    {
        $("#div_retour").html('');
    }
</script>
