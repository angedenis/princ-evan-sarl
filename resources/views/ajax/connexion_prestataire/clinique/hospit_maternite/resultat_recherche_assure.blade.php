<?php use App\Models\All_model; $all_model = new All_model(); $i = 0;?>
<style>
    .page-hospit .section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .page-hospit .section-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .page-hospit .card-header {
        background: transparent;
        border-bottom: 0;
    }

    .page-hospit .divider .divider-text {
        background: #f8fafc;
        border-radius: 10px;
        padding: 0.45rem 1rem;
        color: #334155;
        font-weight: 700;
        border: 1px solid #e2e8f0;
    }

    .page-hospit .form-control,
    .page-hospit .form-select {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .page-hospit .form-control:focus,
    .page-hospit .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    .page-hospit .btn {
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(59, 130, 246, 0.25);
    }

    .page-hospit .info-container .row {
        margin-left: 0;
        margin-right: 0;
    }

    .page-hospit .info-container .row > [class*="col-"] {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        word-break: break-word;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-hospit">
    <div id="div_retour_demande_envoyee" class="row">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="col-xl-12">
                <div class="card mb-4 section-card" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%;">
                    <h5 class="card-header">
                        <center>
                            <span class="badge rounded-pill bg-youtube" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 13pt;">
                                {{$infos_presta->nompresta}}
                            </span>
                        </center>
                    </h5>
                    <div class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header">
                            <label for="contact_patient" class="form-check col-md-4 col-form-label"><strong>Contact du patient * :</strong></label>
                            <div class="col-md-8">
                                <input oninput="glisse_vers_nature_pch();" autocomplete="off" class="form-control" type="text" id="contact_patient" placeholder="Saisir le contact du patient" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div id="badge_nom_presta" class="mb-3"></div>
                    <div class="divider divider-dashed">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Cochez la nature de la demande *
                            </strong>
                        </div>
                    </div>
                    <div class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header class_slide_nature">
                            @foreach($nature_prise_charge as $value)
                            <div class="form-check col-md-4 col-form-label">
                                <label for="{{$value->id}}" class="switch">
                                    <input onclick="verifie_droit_type_prise_en_charge('{{$infos_assure->matricule}}', '{{$value->radical}}', '{{$value->id}}');" type="radio" class="switch-input nature_prise_en_charge" name="nature_prise_en_charge" id="{{$value->id}}" value="{{$value->id}}|{{$value->radical}}|{{$value->natpch}}">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>{{$value->libelle}}</strong></span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3 class_slide_type"></div>
                    <div class="divider divider-dashed class_slide_type">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Cochez le type de prise en charge *
                            </strong>
                        </div>
                    </div>
                    <div id="div_type_pch" class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header">
                            @foreach($type_prise_charge as $value)
                            <div class="form-check col-md-4 col-form-label">
                                <label for="{{$value->id}}" class="switch">
                                    <input type="radio" class="switch-input type_prise_en_charge" name="type_prise_en_charge" id="{{$value->id}}" value="{{$value->id}}">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>{{$value->libelle}}</strong></span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div class="divider divider-dashed">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Service d'accueil, le renseignement clinique et le nombre de jours
                            </strong>
                        </div>
                    </div>
                    <div id="div_rensignement_clinique" class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header">
                            <label for="service_accueil" class="form-check col-md-4 col-form-label"><strong>Service d'accueil * :</strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="service_accueil" placeholder="Saisir le service d'accueil">
                            </div>
                            <label for="renseignement_clinique" class="form-check col-md-4 col-form-label"><strong>Renseignement clinique * :</strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="renseignement_clinique" placeholder="Saisir le renseignement clinique">
                            </div>
                            <label for="duree" class="form-check col-md-4 col-form-label"><strong>Durée probable (en jour) * :</strong></label>
                            <div class="col-md-8">
                                <select id="duree" class="select2 form-select form-select-lg select2-hidden-accessible" data-select2-id="duree" tabindex="-1" aria-hidden="true">
                                    @for($i=1; $i<=10; $i++)
                                        <option value="{{$i}}">{{$i}} @if($i>1) jours @else jour @endif</option>
                                    @endfor
                                </select>
                            </div>
                            <label for="medecin" class="form-check col-md-4 col-form-label"><strong>Nom & Prénoms du médecin * : </strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="medecin" placeholder="Saisir le nom & Prénoms du médecin">
                            </div>
                            <label for="specialite_medecin" class="form-check col-md-4 col-form-label"><strong>Spécialité du médecin * : </strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="specialite_medecin" placeholder="Saisir la spécialité du médecin">
                            </div>
                        </div>
                    </div>
                    <br>
                    <div id="div_btn_recherche" class="section-box" style="background: #eef2f7; width: 100%;">
                        <br>
                        <center>
                            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="envoyer_demande_hospit_maternite();" type="button" class="btn btn-success waves-effect waves-light">
                                Envoyer la demande
                                <i class="ti ti-send me-1"></i>
                            </button>
                        </center>
                        <br>
                    </div>
                    <br>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
            <!-- Customer-detail Card -->
            <div class="card mb-4 section-card" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%;">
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
                    <div class="info-container">
                        <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">AUTRES INFORMATIONS</small>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Date de naissance :</div>
                                    <div class="col-md-6"><strong>{{date_fr($infos_assure->datenais)}}</strong></div>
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
                                    <div class="col-md-6"><strong>{{$infos_adherent_principal->nomcli}}</strong></div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Produit :</div>
                                    <div class="col-md-6"><strong>{{$infos_assure->codprod}}</strong></div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Customer-detail Card -->
            <!-- Plan Card -->
            <div class="card mb-4 bg-gradient-primary order-0 order-md-1">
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

<div id="div_retour_envoi"></div>

<input type="hidden" id="matricule" value="{{$infos_assure->matricule}}">
<input type="hidden" id="sexe" value="{{$infos_assure->sexe}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('html, body').animate({ scrollTop: $('#badge_nom_presta').position().top }, 500);
    $("#div_type_pch").hide();
    $(".class_slide_type").hide();
    $('#contact_patient').focus();
    $('#div_retour_envoi').hide();

    $('.type_prise_en_charge').click (function(){
        if(($('.type_prise_en_charge').is(':checked'))&&($('#hospitalisation').is(':checked')))
        {
           verification_droit_hospitalisation();
        }
    });
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    function glisse_vers_nature_pch()
    {
        var contact_patient = $('#contact_patient').val();
        if(contact_patient.length == 10)
        {
            $('html, body').animate({ scrollTop: $('.class_slide_nature').position().top }, 500);
        }
    }

    function glisse_vers_type_pch()
    {
        var contact_patient = $('#contact_patient').val();
        if(contact_patient.length == 10)
        {
            $('html, body').animate({ scrollTop: $('.class_slide_nature').position().top }, 500);
        }
    }

    function calcul_ticket_moderateur()
    {
        var montant_soin = $('#montant_soin').val();
        var montant_rembourse = $('#montant_rembourse').val();
        var ticket_moderateur = montant_soin - montant_rembourse;
        if(ticket_moderateur < 0){ticket_moderateur = 0;}
        $('#ticket_moderateur').val(ticket_moderateur);
    }

    function calcul_date_sortie()
    {
        var nombre_jour = $('#nombre_jour').val();
        var debut_sejour = $('#debut_sejour').val();

        var fin_sejour = debut_sejour.setDate(debut_sejour.getDate() + nombre_jour);
        $('#fin_sejour').val(fin_sejour);
    }
</script>
