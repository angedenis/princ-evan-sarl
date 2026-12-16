<?php use App\Models\All_model; $all_model = new All_model();?>
<style>
    .page-analyse-radio .section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        overflow: visible;
    }

    .page-analyse-radio .section-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        overflow: visible;
    }

    .page-analyse-radio .card-header {
        background: transparent;
        border-bottom: 0;
    }

    .page-analyse-radio .divider .divider-text {
        background: #f8fafc;
        border-radius: 10px;
        padding: 0.45rem 1rem;
        color: #334155;
        font-weight: 700;
        border: 1px solid #e2e8f0;
    }

    .page-analyse-radio .form-control,
    .page-analyse-radio .form-select {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .page-analyse-radio .form-control:focus,
    .page-analyse-radio .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    .page-analyse-radio .btn {
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(59, 130, 246, 0.25);
    }

    .page-analyse-radio .btn-icon-compact {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 8px;
    }

    .page-analyse-radio .select2-container--default .select2-dropdown {
        z-index: 1065;
    }

    .page-analyse-radio .select2-container {
        z-index: 1060;
    }

    .page-analyse-radio .info-container .row {
        margin-left: 0;
        margin-right: 0;
    }

    .page-analyse-radio .info-container .row > [class*="col-"] {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        word-break: break-word;
    }

    .page-analyse-radio .sidebar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }

    .page-analyse-radio .sidebar-card .card-body {
        padding: 1.5rem;
    }

    .page-analyse-radio .sidebar-avatar {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
    }

    .page-analyse-radio .sidebar-info-title {
        letter-spacing: 0.08em;
        font-weight: 700;
        color: #64748b;
    }

    .page-analyse-radio .sidebar-card--accent {
        border-top: 4px solid #2563eb;
        border-left: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }

    .page-analyse-radio .help-card {
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
        background: linear-gradient(135deg, #1d4ed8 0%, #0ea5e9 100%);
    }

    .page-analyse-radio .sidebar-name {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
    }

    .page-analyse-radio .sidebar-matricule {
        display: inline-block;
        padding: 0.15rem 0.6rem;
        border-radius: 999px;
        background: #eef2ff;
        color: #1d4ed8;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    .page-analyse-radio .sidebar-info-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.65rem 0.75rem;
    }

    .page-analyse-radio .sidebar-info-item .label {
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.72rem;
        letter-spacing: 0.05em;
    }

    .page-analyse-radio .sidebar-info-item .value {
        color: #0f172a;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .page-analyse-radio .main-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 16px 34px rgba(15, 23, 42, 0.14);
    }

    .page-analyse-radio .main-card .card-header {
        padding: 1.25rem 1.5rem;
    }

    .page-analyse-radio .main-badge {
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        color: #ffffff;
        padding: 0.55rem 1.25rem;
        font-size: 0.95rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.35);
    }

    .page-analyse-radio .section-box .card-header {
        padding: 1rem 1.25rem;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-analyse-radio">
    <div class="row">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="col-xl-12">
                <div class="card mb-4 section-card main-card" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%;">
                    <h5 class="card-header">
                        <center>
                            <span class="badge rounded-pill main-badge">
                                TARIF APPLIQUE : {{ strtoupper($tarificationA )}}
                            </span>
                        </center>
                    </h5>
                    <div class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header">
                            <label for="contact_patient" class="form-check col-md-4 col-form-label"><strong>Contact du patient * :</strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="contact_patient" placeholder="Saisir le contact du patient" maxlength="10" onkeypress="return activate_number(event);">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div class="divider divider-dashed">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Renseignement clinique
                            </strong>
                        </div>
                    </div>
                    <div class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header">
                            <label for="renseignement_clinique" class="form-check col-md-4 col-form-label"><strong>Renseignement clinique * :</strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="renseignement_clinique" placeholder="Saisir le renseignement clinique" autocomplete="off">
                            </div>
                            <label for="medecin" class="form-check col-md-4 col-form-label"><strong>Nom & Prénoms du médecin * : </strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="medecin" placeholder="Saisir le nom & Prénoms du médecin" autocomplete="off">
                            </div>
                            <label for="specialite_medecin" class="form-check col-md-4 col-form-label"><strong>Spécialité du médecin * : </strong></label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" value="" id="specialite_medecin" placeholder="Saisir la spécialité du médecin" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div class="divider divider-dashed">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Sélectionnez le type de l'examen *
                            </strong>
                        </div>
                    </div>
                    <div class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header">
                            <div class="fw-medium col-md-6">
                                <label for="defaultFormControlInput" class="form-label col-form-label"><strong>Type d'examen</strong></label>
                                <select id="typeExamen" onchange="SelectListExamen();" class="select2 form-select form-select-lg select2-hidden-accessible" >
                                    <option value=""></option>
                                    <option value="biologie">Analyse / Biologie</option>
                                    <option value="imagerie">Radio (A cotation) / Imagerie (Sans cotation)</option>
                                </select>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label for="defaultFormControlInput" class="form-label col-form-label"><strong>Valeur du B</strong></label>
                                <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" id="valeur_b" disabled>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label for="defaultFormControlInput" class="form-label col-form-label"><strong>Valeur du Z</strong></label>
                                <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" id="valeur_z" disabled>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label for="defaultFormControlInput" class="form-label col-form-label"><strong>Prélèvement</strong></label>
                                <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" id="valeur_psang" disabled>
                                <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="hidden" value="" id="difference_montant_psang" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div class="section-box" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%;">
                        <div class="row card-header" id="zone_facture">
                            <!-- <div class="col-md-12 mb-md-0 mb-3">
                                <hr class="my-3 mx-n4" />
                            </div> -->
                            <div class="divider divider-dashed">
                                <div class="divider-text" style="font-size: 14pt;">
                                    <strong>
                                        Sélectionnez et ajoutez les examens *
                                    </strong>
                                </div>
                            </div>
                            <table class="table" id="biologie_info_table">
                                <thead>
                                    <tr>
                                        <th style="width:60%"><strong>Dénomination<strong></th>
                                        <th style="width:10%"><strong>Cotation<strong></th>
                                        <th style="width:20%"><strong>Montant<strong></th>
                                        <th style="width:10%"><button type="button" id="add_row_biologie" class="btn btn-primary btn-icon-compact" title="Ajouter"><i class="ti ti-plus"></i></button></th>
                                    </tr>
                                </thead>

                                <tbody>

                                </tbody>
                            </table>
                            <div class="col-md-12 mb-md-0 mb-3">
                                <hr class="my-3 mx-n4" />
                            </div>
                            <div class="row p-0 p-sm-4">
                                <div class="col-md-6 mb-md-0 mb-3">
                                </div>
                                <div class="col-md-6 d-flex justify-content-end">
                                    <div class="invoice-calculations">
                                        <div class="mb-3 row zone_prelevement">
                                            <label for="html5-text-input" class="col-md-6 col-form-label"><strong>Montant prélèvement</strong></label>
                                            <div class="col-md-6">
                                            <input class="form-control" type="text" id="montant_prelevement" name="montant_prelevement" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-md-0 mb-3 zone_prelevement">
                                            <hr class="my-3 mx-n4" />
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="html5-text-input" class="col-md-6 col-form-label"><strong>Montant total</strong></label>
                                            <div class="col-md-6">
                                            <input class="form-control" id="montant_total" name="montant_total" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="html5-text-input" class="col-md-6 col-form-label"><strong>Ticket Modérateur</strong></label>
                                            <div class="col-md-6">
                                            <input class="form-control" type="text" id="ticket_moderateur" name="ticket_moderateur" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="html5-text-input" class="col-md-6 col-form-label"><strong>Part Assurance</strong></label>
                                            <div class="col-md-6">
                                            <input class="form-control" type="text" id="part_assurance" name="part_assurance" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="div_msg_payer_difference_montant"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <input type="hidden" id="matricule" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$infos_assure->matricule}}"/>
                <input type="hidden" id="taux_couverture" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$tauxApplique}}"/>
                <input type="hidden" id="choix" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="codePresta" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$codePrestataire}}"/>
                <input type="hidden" id="typeTarifAssure" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$typeTarif}}"/>
                <input type="hidden" id="codeProduit" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$codeProduit}}"/>
                <input type="hidden" id="payerDifference" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="prelevement" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{ $valeur_psang }}"/>
                <input type="hidden" id="differencePrelevement" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{ $differencePrelevement }}"/>
                <input type="hidden" id="familleExamen" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
            </div>
            <div class="card mb-4 section-card" id="zone_save">
                <div class="section-box" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%;">
                    <div class="card-body">
                        <div style="text-align: center;">
                            <button onclick="saveDemandeBiologieImagerie();" type="button" class="btn btn-primary waves-effect waves-light">Envoyer la demande <i class="ti ti-send me-1"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
            <!-- Customer-detail Card -->
            <div class="card mb-4 sidebar-card sidebar-card--accent" style="width:100%;">
                    <div class="card-body">
                        <div class="customer-avatar-section">
                            <div class="d-flex align-items-center flex-column">
                                <img class="img-fluid rounded my-3 sidebar-avatar" src="{{$image_link}}" height="130px" width="180px" alt="Photo assuré" />
                                <div class="customer-info text-center">
                                    <div class="sidebar-matricule">{{$infos_assure->matricule}}</div>
                                    <div class="sidebar-name mt-2">{{$infos_assure->nomassure}}</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-around flex-wrap my-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar">
                                    <div class="avatar-initial rounded bg-label-primary">
                                        SOIN
                                    </div>
                                </div>
                                <div class="gap-0 d-flex flex-column">
                                    <p class="mb-0 fw-medium">Biologie</p>
                                    <small><strong>Imagerie</strong></small>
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
                                <small><strong>{{ $tauxApplique }}%</strong></small>
                                </div>
                            </div>
                        </div>
                        <div class="info-container">
                            <small class="d-block pt-4 border-top text-uppercase my-3 sidebar-info-title">AUTRES INFORMATIONS</small>
                            <ul class="list-unstyled">
                                <li class="mb-3 sidebar-info-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 label">Date de naissance</div>
                                        <div class="col-md-6 value">{{date_fr($infosAssureHabilite->datenais)}}</div>
                                    </div>
                                </li>
                                <li class="mb-3 sidebar-info-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 label">Assuré(e) principale</div>
                                        <div class="col-md-6 value">{{$infos_adherent_principal->nomassure}}</div>
                                    </div>
                                </li>
                                <li class="mb-3 sidebar-info-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 label">Souscripteur</div>
                                        <div class="col-md-6 value">{{$infosAssureHabilite->nomcli}}</div>
                                    </div>
                                </li>
                                <li class="mb-3 sidebar-info-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 label">Nom du patient</div>
                                        <div class="col-md-6 value">{{$infosAssureHabilite->nomassure}}</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
            </div>
            <!-- /Customer-detail Card -->
            <!-- Plan Card -->

            <div class="card mb-4 help-card">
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
<div id="retour_verif"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/demande_examens.js"></script>

<script>
    $('#contact_patient').focus();
</script>
