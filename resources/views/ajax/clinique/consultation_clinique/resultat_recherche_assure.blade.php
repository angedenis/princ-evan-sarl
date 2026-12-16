<?php use App\Models\All_model; $all_model = new All_model(); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="col-xl-12">
                <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <h5 class="card-header">
                        <center>
                            <span class="badge rounded-pill bg-youtube" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 13pt;">
                                TARIF APPLIQUE : {{ strtoupper($tarificationA )}}
                            </span>
                        </center>
                    </h5>
                    <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row card-header" id='section_bon'>
                            <label for="num_bon" class="col-md-3 col-form-label"><strong>Numéro du bon :</strong></label>
                            <div class="col-md-4">
                                <input class="form-control"  style="color: red; font-weight: bold; font-size: 12pt; text-align: center;" type="text" value="{{ $numbon }}" id="numeroBon" maxlength="7" placeholder="Saisir le numéro du bon" {{$disabled}} onkeypress="return activate_number(event);">
                            </div>
                            <div class="col-md-3">
                                <button onclick="verifierBon();" type="button" style="width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="btn btn-success waves-effect">Vérifier le bon</button>
                            </div>
                        </div>
                    </div>
                    <div id='section_type_consultation'>
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Choisissez le type de consultation
                                </strong>
                            </div>
                        </div>
                        <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="row card-header">
                                <div class="col-md-3">
                                    Type de consultation :
                                </div>
                                <div class="fw-medium col-md-9">
                                    <label class="radio-inline mx-2">
                                        <input type="radio" class="form-check-input tarif" id="jour" name="tarif">
                                        <strong>Jour ouvrable</strong>
                                    </label>
                                    {{-- <label class="radio-inline mx-2">
                                        <input type="radio" class="form-check-input tarif" id="jnf" name="tarif">
                                        <strong>Jour ferié, jour non ouvrable & nuit</strong>
                                    </label>
                                    <label class="radio-inline mx-2">
                                        <input type="radio" class="form-check-input tarif" id="prof" name="tarif">
                                        <strong>Professeur</strong>
                                    </label> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id='section_prestations'>
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Sélectionnez la prestation svp
                                </strong>
                            </div>
                        </div>
                        <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="row card-header">
                                <div class="col-md-4">
                                    <strong>Sélectionner une prestation :</strong>
                                </div>
                                <div class="fw-medium col-md-8">
                                    <select id="prestationSelect" onchange="SelectPrestation();" class="select2 form-select form-select-lg select2-hidden-accessible" data-allow-clear="true" data-select2-id="select2Basic" tabindex="-1" aria-hidden="true">
                                        <option value="">Sélectionnez la consultation</option>
                                        @foreach ($prestations as $prestation)
                                        <option value="{{ $prestation->codgaran }}">{{ $prestation->libgaran }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id='section_montants'>
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Montants pour la tarification appliquée
                                </strong>
                            </div>
                        </div>
                        <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="row card-header">
                                <!-- <div class="fw-medium col-md-2">
                                    Prestation :
                                </div> -->
                                <label for="renseignement_clinique" class="form-check col-md-2 col-form-label">Prestation :</label>
                                <div class="col-md-2">
                                    <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" name="montant" id="montant_prestation"  disabled>
                                </div>
                                <label for="renseignement_clinique" class="form-check col-md-2 col-form-label">Adhérent :</label>
                                <div class="col-md-2">
                                    <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" name="part_adher" id="part_adher"  disabled>
                                </div>
                                <label for="renseignement_clinique" class="form-check col-md-2 col-form-label">SOGEMAD :</label>
                                <div class="col-md-2">
                                    <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" name="part_sogem" id="part_sogemad" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    if($infos_presta->new_gestion == 0){
                    ?>
                    <div id='section_presta_a_gestion_simple' class="mb-1 mt-1">
                        <div id="bloc">
                            <div class="divider divider-dashed">
                                <div class="divider-text" style="font-size: 14pt;">
                                    <strong>
                                        Informations sur le médecin et l'affection
                                    </strong>
                                </div>
                            </div>
                            <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <div class="row card-header">
                                    <div class="col-md-6 mb-4">
                                        <label for="selectpickerGroups" class="form-label" style="font-size: 12pt;">Nom du medecin :</label>
                                        <select id="medecin"  class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default">
                                            <option value="">Selectionnez le médecin</option>
                                            @foreach ($medecins as $medecin)
                                            <option value="{{ $medecin->codmed }}">{{ $medecin->nomedecin }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="code_affection" class="form-label" style="font-size: 12pt;">Code Affection :</label>
                                        <div class="select2-primary">
                                        <select id="code_affection_bm" class="select2 form-select" multiple>
                                            @foreach ($affections as $affection)
                                            <option value="{{ $affection->codeaff  }}">{{ $affection->codeaff }}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divider divider-dashed">
                                <div class="divider-text" style="font-size: 14pt;">
                                    <strong>
                                        Informations sur la prescription des médicaments
                                    </strong>
                                </div>
                            </div>
                            <div style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <div class="row card-header">
                                    <div class="col-md-6">
                                        Le médecin a t-il fait une prescription sur le bon ? :
                                    </div>
                                    <div class="fw-medium col-md-6">
                                        <label class="radio-inline mx-2">
                                            <input type="radio" class="form-check-input" value="0" id="avec_prescription" name="medicament_prescrit">
                                            OUI
                                        </label>
                                        <label class="radio-inline mx-2">
                                            <input type="radio" class="form-check-input" value="1" id="sans_prescription" name="medicament_prescrit">
                                            NON
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row card-body mb-3" id="infos_recu">
                            <label for="num_bon" class="col-md-4 col-form-label">Montant payé par l'assuré :</label>
                            <div class="col-md-2">
                                <input class="form-control"  style="color: red; font-weight: bold; font-size: 12pt;" type="text" value="" id="ticketmoderateur" onkeypress="return activate_number(event);">
                            </div>
                            <label for="num_bon" class="col-md-4 col-form-label">Numéro du reçu de caisse :</label>
                            <div class="col-md-2">
                                <input class="form-control"  style="color: red; font-weight: bold; font-size: 12pt;" type="text" value="" id="numrecu" onkeypress="return activate_no_space(event);">
                            </div>
                        </div>
                        <div class="row card-header" id="infos_complementarite">
                            <div class="col-md-6">
                                Le bon est-il accompagné d'un bon complémentaire ? :
                            </div>
                            <div class="fw-medium col-md-6">
                                {{-- <label class="radio-inline mx-2">
                                    <input type="radio" class="form-check-input" value="0" id="complementaire" name="complementaire">
                                    OUI, MUGEFCI ou CMU
                                </label> --}}
                                <label class="radio-inline mx-2">
                                    <input type="radio" class="form-check-input" value="1" id="noncomplementaire" name="complementaire">
                                    Bon simple
                                </label>
                            </div>
                        </div>
                        <div class="row card-body" id="prescription_medecin">
                            <div class="mb-3">
                                <table class="table" id="produits_info_table">
                                    <thead>
                                        <tr>
                                            <th style="width:5%">#</th>
                                            <th style="width:80%">Dénomination</th>
                                            <th style="width:15%">Qté</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="row_1">
                                            <td>1</td>
                                            <td>
                                                <select id="pr_code_1" name="pr_code_1" onchange="verificationMedicament(1);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                        @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_1" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_2">
                                            <td>2</td>
                                            <td>
                                                <select id="pr_code_2" onchange="verificationMedicament(2);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_2" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_3">
                                            <td>3</td>
                                            <td>
                                                <select id="pr_code_3" onchange="verificationMedicament(3);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_3" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="col-xl-12">
                <input class="form-control" type="hidden" value="{{$infosAssureHabilite->matricule}}" id="matricule">
                <input class="form-control" type="hidden" value="{{$infos_presta->new_gestion}}" id="new_gestion">
                <input class="form-control" type="hidden" value="{{$infos_presta->sans_bon}}" id="bon_numerique">
                <input class="form-control" type="hidden" value="{{$infos_presta->codecateg}}" id="categoriePresta">
                <input class="form-control" type="hidden" value="{{$infosAssureHabilite->codcomp}}" id="compagnie">
                <input class="form-control" type="hidden" value="{{ $tauxApplique }}"  id="taux"/>
                <input class="form-control" type="hidden" value="{{ $tauxApplique }}"  id="taux_couverture"/>
                <input class="form-control" type="hidden" value="{{ $infos_presta->codpresta }}"  id="prestataire"/>
                <input class="form-control" type="hidden" value="{{ $infos_presta->tarifdouble }}"  id="tarifdouble"/>
                <input class="form-control" type="hidden" value="" id="montant_base_prestation">
                <input class="form-control" type="hidden" value="0" id="bon_complementaire">
                <input class="form-control" type="hidden" value="" id="medicament_prescrit">
                <input type="hidden" id="type_bon" class="form-control"  value="" disabled/><!-- 0 : Bon non complementaire 1 : Bon complémentaire 2 : Bon complementaire à confort 3 : Bon complementaire à CMU -->
            </div>
            <div class="card mb-4" id="section_save">
                <div class="card-body" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div style="text-align: center;">
                        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="saveBonDeConsultation();" type="button" class="btn btn-primary waves-effect waves-light" id="save_bon">Enregistrer le bon <i class="ti ti-file me-1"></i></button>
                    </div>
                </div>
            </div>
            <div class="card mb-4" id="section_print">
                <div class="card-body" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div style="text-align: center;">
                        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-primary waves-effect waves-light" id="print_bon">Imprimer le bon <i class="ti ti-file me-1"></i></button>
                    </div>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
            <!-- Customer-detail Card -->
            <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="card-body">
                    <div class="customer-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            <img class="img-fluid rounded my-3" src="{{$image_link}}" height="130px" width="180px" alt="Photo assuré" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5;" />
                            <div class="customer-info text-center">
                                <h4 class="mb-1">
                                    <strong>
                                        <span style="color: red;">
                                            {{$infos_assure->matricule}}
                                        </span><br>
                                        {{$infos_assure->nomassure}}
                                    </strong>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around flex-wrap my-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar">
                                <div class="avatar-initial rounded bg-label-primary">
                                    Acte
                                </div>
                            </div>
                            <div class="gap-0 d-flex flex-column">
                                <p class="mb-0 fw-medium">Consultation</p>
                                <small><strong>Clinique</strong></small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar">
                            <div class="avatar-initial rounded bg-label-primary">
                                %
                            </div>
                            </div>
                            <div class="gap-0 d-flex flex-column">
                            <p class="mb-0 fw-medium">Taux Appliqué</p>
                            <small><strong>{{ $tauxApplique }} %</strong></small>
                            </div>
                        </div>
                    </div>
                    <div class="info-container">
                        <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">AUTRES INFORMATIONS</small>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Date de naissance :</div>
                                    <div class="col-md-6"><strong>{{date_fr($infosAssureHabilite->datenais)}}</strong></div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Assuré(e) principale :</div>
                                    <div class="col-md-6"><strong>{{$infos_adherent_principal->nomassure}}</strong></div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Souscripteur :</div>
                                    <div class="col-md-6"><strong>{{$infosAssureHabilite->nomcli}}</strong></div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Nom du patient :</div>
                                    <div class="col-md-6"><strong>{{$infosAssureHabilite->nomassure}}</strong></div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Customer-detail Card -->
            <!-- Plan Card -->

            <div class="card mb-4 bg-gradient-primary">
                <div class="card-body">
                    <div class="row justify-content-between mb-3">
                    <div class="col-md-12 col-lg-7 col-xl-12 col-xxl-7 text-center text-lg-start text-xl-center text-xxl-start order-1  order-lg-0 order-xl-1 order-xxl-0">
                        <h4 class="card-title text-white text-nowrap">Besoin d'aide ?</h4>
                        <p class="card-text text-white">Si vous avez besoin d'aide, veuillez nous contacter.</p>
                    </div>
                    <span class="col-md-12 col-lg-5 col-xl-12 col-xxl-5 text-center mx-auto mx-md-0 mb-2"><img src="{{config('app.url')}}public/thm/img/img_telephone.png" class="w-px-75 m-2" alt="3dRocket"></span>
                    </div>
                    <button class="btn btn-white text-primary w-100 fw-medium shadow-md" data-bs-target="#enableOTP" data-bs-toggle="modal">Nous contacter</button>
                </div>
            </div>

            <!-- /Plan Card -->
        </div>
        <!--/ Customer Sidebar -->
    </div>
</div>
<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
function activate_number(e){
    if( 47 < e.which && e.which< 58 || e.which ==8 || e.which ==0) {

    }else{
    e.preventDefault();
    return false;
    }
}

function activate_no_space(e){
    if(e.which != 32) {

    }else{
    e.preventDefault();
    return false;
    }
}

$(document).ready(function() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    $('#num_bon').focus();

    $('#section_type_consultation').hide();

    $('#section_prestations').hide();

    $('#section_montants').hide();

    $('#section_save').hide();

    $('#section_print').hide();

    $('.tarif').click(function() {
        // Le code à exécuter lorsque l'utilisateur clique sur un bouton radio
        var valeurSelectionnee = $(this).val();
        //alert("Option sélectionnée : " + valeurSelectionnee);
        $('#section_prestations').hide('slow');
        $('#section_prestations').show('slow');
    });

    $('#bloc').hide();

    $('#infos_recu').hide();
    $('#infos_complementarite').hide();
    $('#prescription_medecin').hide();

    $('#avec_prescription').click(function() {
        var medecin = $('#medecin').val();
        var code_affection = $('#code_affection').val();
        if(medecin == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le médecin svp.</font>'
            });

            $('#avec_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        if(code_affection == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le(s) code(s) d\'affection(s) SVP.</font>'
            });
            $('#avec_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        $('#infos_recu').show('slow');
        $('#infos_complementarite').show('slow');
        $('#prescription_medecin').hide('slow');
        $('#section_save').hide('slow');
        $('#section_print').hide('slow');
        $('#medicament_prescrit').val('oui');
    });

    $('#sans_prescription').click(function() {
        var medecin = $('#medecin').val();
        var code_affection = $('#code_affection').val();
        if(medecin == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le médecin svp.</font>'
            });

            $('#sans_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        if(code_affection == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le(s) code(s) d\'affection(s) SVP.</font>'
            });

            $('#sans_prescription').prop('checked', false);

            $('#infos_recu').hide('slow');
            $('#infos_complementarite').hide('slow');
            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            return ;
        }
        $('#infos_recu').hide('slow');
        $('#infos_complementarite').hide('slow');
        $('#prescription_medecin').hide('slow');
        $('#section_save').show('slow');
        $('#section_print').hide('slow');
        $('#medicament_prescrit').val('non');
    });

    $('#complementaire').click(function() {
        var ticketmoderateur = $('#ticketmoderateur').val();
        var numrecu = $('#numrecu').val();
        if(ticketmoderateur == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le ticket modérateur svp.</font>'
            });

            $('#complementaire').prop('checked', false);
            return ;
        }

        if((numrecu == '') && (ticketmoderateur > 0)) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du reçu SVP.</font>'
            });
            $('#complementaire').prop('checked', false);
            return ;
        }

        if(ticketmoderateur > 10000) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez revoir le montant du ticket modérateur SVP, il semble être trop élévé.</font>'
            });
            $('#complementaire').prop('checked', false);
            return ;
        }
        $('#bon_complementaire').val(1);
        $('#type_bon').val(1);
        $('#prescription_medecin').hide('slow');
        $('#prescription_medecin').show('slow');
        $('#section_save').hide('slow');
        $('#section_save').show('slow');
    });

    $('#noncomplementaire').click(function() {
        var ticketmoderateur = $('#ticketmoderateur').val();
        var numrecu = $('#numrecu').val();
        if(ticketmoderateur == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le ticket modérateur svp.</font>'
            });

            $('#noncomplementaire').prop('checked', false);

            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');

            return ;
        }

        if((numrecu == '') && (ticketmoderateur > 0)) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du reçu SVP.</font>'
            });
            $('#noncomplementaire').prop('checked', false);

            $('#prescription_medecin').hide('slow');
            $('#section_save').hide('slow');

            return ;
        }

        if(ticketmoderateur > 10000) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez revoir le montant du ticket modérateur SVP, il semble être trop élévé.</font>'
            });
            $('#complementaire').prop('checked', false);
            return ;
        }

        $('#bon_complementaire').val(0);
        $('#type_bon').val(0);
        $('#prescription_medecin').hide('slow');
        $('#prescription_medecin').show('slow');
        $('#section_save').hide('slow');
        $('#section_save').show('slow');
    });

    $("#qte_1").change(function(){
        if($("#qte_1").val() > $("#qtecache_1").val()){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_1").val()+'.</font>'
                });
            $("#qte_1").val($("#qtecache_1").val()) ;
            return ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            return ;
        }
    });

    $("#qte_2").change(function(){
        if($("#qte_2").val() > $("#qtecache_2").val()){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_2").val()+'.</font>'
            });
            $("#qte_2").val($("#qtecache_2").val()) ;

            return ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            $("#qte_2").val(0) ;
            $("#pr_code_2").val('').trigger('change');

            return ;
        }

        if($("#qte_1").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#pr_code_2").val('').trigger('change');

            return ;
        }

        if($("#pr_code_2").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#pr_code_2").val('').trigger('change');
            return ;
        }

        if($("#qte_2").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#pr_code_2").val('').trigger('change');

            return ;
        }
    });

    $("#qte_3").change(function(){
        if($("#qte_3").val() > $("#qtecache_3").val()){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_3").val()+'.</font>'
            });
            $("#qte_3").val($("#qtecache_3").val()) ;
            return ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');
            return ;
        }

        if($("#qte_1").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');

            return ;
        }

        if($("#pr_code_2").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');
            return ;
        }

        if($("#qte_2").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');

            return ;
        }

        if($("#pr_code_3").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 3 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');
            return ;
        }

        if($("#qte_3").val() == 0){
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la quantité du produit de la ligne 3 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
            $("#pr_code_3").val('').trigger('change');

            return ;
        }
    });
});
</script>
