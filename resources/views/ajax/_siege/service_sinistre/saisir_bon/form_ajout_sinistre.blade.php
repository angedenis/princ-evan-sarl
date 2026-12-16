<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
<div class="offcanvas-header">
    <span style="width: 100%;" class="badge rounded-pill bg-youtube">{{$all_model->get_field_by_id('presta', 'nompresta', 'codpresta', $codpresta)}}</span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
    <div class="divider divider-dashed">
        <div class="divider-text">
            <strong>
                Informations du sinistre
            </strong>
        </div>
    </div>
    <div class="row">
        <div class="fw-medium col-md-12">
            <label for="numero_reglement" class="form-label" style="font-size: 12pt;"><strong>Numéro de règlement *</strong></label><br>
            <select onchange="recupere_periode_facture();" id="numero_reglement" class="select2 form-select form-select-sm">
                <option value="0">---</option>
                @foreach ($numeros_reglement as $value)
                @php
                    $part = explode('-', $value->periodconso);
                    $periode_conso = $part[1];
                    $annee = $part[0];
                    switch($periode_conso)
                    {
                        case '01': $mois = 'JANVIER' ; break;
                        case '02': $mois = 'FEVRIER' ; break;
                        case '03': $mois = 'MARS' ; break;
                        case '04': $mois = 'AVRIL' ; break;
                        case '05': $mois = 'MAI' ; break;
                        case '06': $mois = 'JUIN' ; break;
                        case '07': $mois = 'JUILLET' ; break;
                        case '08': $mois = 'AOUT' ; break;
                        case '09': $mois = 'SEPTEMBRE' ; break;
                        case '10': $mois = 'OCTOBRE' ; break;
                        case '11': $mois = 'NOVEMBRE' ; break;
                        case '12': $mois = 'DECEMBRE' ; break;
                    }
                    $periodconso = ' ['.$mois.' '.$annee.']';
                @endphp
                <option value="{{$value->numregle}}|{{$value->periodconso}}|{{$periodconso}}">{{$value->numregle}} {{$periodconso}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="fw-medium col-md-6">
            <label class="switch switch-info">
                <span class="switch-label"><strong>Complémentaire</strong></span>
                <input id="facture_complementaire" type="checkbox" class="switch-input">
                <span class="switch-toggle-slider">
                    <span class="switch-on">
                        <i class="ti ti-check"></i>
                    </span>
                    <span class="switch-off">
                        <i class="ti ti-x"></i>
                    </span>
                </span>
            </label>
        </div>
        <div class="fw-medium col-md-6">
            <label class="switch switch-info">
                <span class="switch-label"><strong>Préfinancée</strong></span>
                <input id="facture_prefinancee" type="checkbox" class="switch-input">
                <span class="switch-toggle-slider">
                    <span class="switch-on">
                        <i class="ti ti-check"></i>
                    </span>
                    <span class="switch-off">
                        <i class="ti ti-x"></i>
                    </span>
                </span>
            </label>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="fw-medium col-md-12">
            <label for="societe" class="form-label" style="font-size: 12pt;"><strong>Sélectionnez une société *</strong></label><br>
            <select id="societe" class="select2 form-select form-select-sm">
                <option value="0">---</option>
                @foreach ($clients as $value)
                <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <label for="montant" class="form-label" style="font-size: 12pt;"><strong>Montant du sinistre *</strong></label>
            <input style="color: red; font-weight: bold;" class="form-control" type="number" id="montant" placeholder="Saisir le montant">
            <span id="erreur_autre_obs"></span>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="fw-medium col-md-12">
            <label for="reference_facture" class="form-label" style="font-size: 12pt;"><strong>Référence *</strong></label>
            <input class="form-control" type="text" id="reference_facture" placeholder="Référence de la facture">
        </div>
    </div>
    <br>
    <div class="row">
        <div class="fw-medium col-md-12">
            <label for="type_facture" class="form-label" style="font-size: 12pt;"><strong>Sélectionnez le type de la facture *</strong></label><br>
            <select id="type_facture" class="select2 form-select form-select-sm">
                <option value="0">---</option>
                @foreach ($typefacture as $value)
                <option value="{{$value->typfact}}">{{$value->libfact}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <label for="date_depot" class="form-label" style="font-size: 12pt;"><strong>Date de dépôt *</strong></label>
            <input class="form-control" type="date" id="date_depot" placeholder="" value="{{date('Y-m-d')}}">
            <span id="erreur_autre_obs"></span>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <label for="date_facture" class="form-label" style="font-size: 12pt;"><strong>Date de facture *</strong></label>
            <input class="form-control" type="date" id="date_facture" placeholder="" value="{{date('Y-m-d')}}">
            <span id="erreur_autre_obs"></span>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="fw-medium col-md-12">
            <label for="medecin" class="form-label" style="font-size: 12pt;"><strong>Médecin *</strong></label><br>
            <select id="medecin" class="select2 form-select form-select-sm">
                <option value="0">---</option>
                @foreach ($medecins as $value)
                <option value="{{$value->codmed}}">{{$value->nomedecin}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <label for="libelle_periode_conso" class="form-label" style="font-size: 12pt;"><strong>Période de consommation *</strong></label>
            <input class="form-control" type="text" id="libelle_periode_conso" placeholder="" disabled>
            <span id="erreur_periode_cons"></span>
        </div>
    </div>
    <br>
    <div id="div_message_erreur" class="row">
        <div id="conteneur_erreur" class="alert alert-danger" role="alert">
            This is a danger alert — check it out!
        </div>
    </div>
    <div id="div_btn_ajoute_sinistre" class="divider divider-dashed">
        <div class="divider-text">
            <strong><center><button onclick="ajoute_sinistre('{{$codpresta ?? ''}}');" type="button" class="btn rounded-pill btn-primary waves-effect waves-light"><i class="tf-icons ti ti-plus ti-xs me-1"></i> Ajouter le sinistre</button></center></strong>
        </div>
    </div>
</div>
<div id="div_loader_offcanvas"></div>
<input class="form-control" type="hidden" id="num_regle">
<input class="form-control" type="hidden" id="periode_conso">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#div_message_erreur').hide();
    function recupere_periode_facture()
    {
        $('#num_regle').val($('#numero_reglement').val().split('|')[0]);
        $('#periode_conso').val($('#numero_reglement').val().split('|')[1]);
        $('#libelle_periode_conso').val($('#numero_reglement').val().split('|')[2]);
    }
</script>