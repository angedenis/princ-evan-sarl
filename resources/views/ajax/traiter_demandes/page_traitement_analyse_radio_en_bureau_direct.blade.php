<?php
    use App\Models\All_model; $all_model = new All_model();

    # SELECTION DES PATHOLOGIES
    $patho_chronique_declarees = $all_model->selectionne_les_pathologies_assure($infos_assure->matricule);
?>
<style>
    .radio-direct-page {
        --primary: #3b82f6;
        --primary-light: #e0e7ff;
        --primary-dark: #1e40af;
        --success: #16a34a;
        --danger: #dc2626;
        --warning: #d97706;
        --dark: #22223b;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-600: #64748b;
        --gray-700: #334155;
        --gray-900: #0f172a;
        --radius: 8px;
        --radius-lg: 12px;
        --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
        --shadow-sm: 0 1px 2px rgba(0,0,0,.04);
        --shadow-md: 0 4px 12px rgba(0,0,0,.08);
        --shadow-lg: 0 20px 25px -5px rgba(0,0,0,.12);
        animation: radioFadeIn .45s ease-out;
    }

    @keyframes radioFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .radio-direct-page .breadcrumb-section {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .75rem;
        padding: .5rem 0 1rem;
        color: var(--gray-700);
        font-size: .85rem;
    }

    .radio-direct-page .breadcrumb-section .separator {
        color: var(--gray-300);
    }

    .radio-direct-page .breadcrumb-section i {
        margin-right: .25rem;
        color: var(--primary);
    }

    .radio-direct-page .main-card,
    .radio-direct-page .sidebar-card,
    .radio-direct-page #zone_save {
        overflow: visible;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        background: #fff;
        box-shadow: var(--shadow-md);
        transition: box-shadow var(--transition);
    }

    .radio-direct-page .main-card:hover,
    .radio-direct-page .sidebar-card:hover {
        box-shadow: var(--shadow-lg);
    }

    .radio-direct-page .card-header-custom {
        margin: 0;
        padding: 1.15rem 1.35rem;
        border: 0;
        border-bottom: 2px solid var(--primary-dark);
        background: var(--primary);
    }

    .radio-direct-page .card-header-custom h2,
    .radio-direct-page .card-header-custom h3 {
        display: flex;
        align-items: center;
        gap: .7rem;
        margin: 0;
        color: #fff;
        font-size: .98rem;
        font-weight: 750;
    }

    .radio-direct-page .provider-heading {
        padding: 1.1rem 1.35rem;
        border-bottom: 1px solid var(--gray-200);
        color: var(--primary-dark);
        font-size: 1rem;
        font-weight: 750;
        text-align: center;
    }

    .radio-direct-page .section-divider {
        margin: 1.15rem 1.35rem .7rem;
        padding-top: 1rem;
        border-top: 2px dashed var(--gray-300);
    }

    .radio-direct-page .section-divider-title {
        display: flex;
        align-items: center;
        gap: .65rem;
        color: var(--gray-700);
        font-size: .82rem;
        font-weight: 750;
        letter-spacing: .035em;
        text-transform: uppercase;
    }

    .radio-direct-page .section-divider-title i {
        color: var(--primary);
        font-size: 1rem;
    }

    .radio-direct-page .section-content {
        margin: 0 1.35rem 1rem;
        padding: 1.1rem;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius);
        background: var(--gray-50);
    }

    .radio-direct-page .section-content > .row.card-header {
        padding: 0;
        border: 0;
        background: transparent;
    }

    .radio-direct-page #biologie_info_table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border: 1px solid var(--gray-200);
        border-radius: 10px;
        background: #fff;
    }

    .radio-direct-page #biologie_info_table thead th {
        padding: .8rem .65rem;
        border-bottom: 1px solid var(--gray-200);
        background: #eff6ff;
        color: var(--gray-700);
        font-size: .75rem;
        vertical-align: middle;
    }

    .radio-direct-page #biologie_info_table tbody td {
        padding: .65rem;
        border-color: var(--gray-200);
        vertical-align: middle;
    }

    .radio-direct-page .section-card {
        overflow: visible;
        border: 1px solid var(--gray-200) !important;
        border-radius: var(--radius-lg) !important;
        background: #fff !important;
        box-shadow: var(--shadow-md) !important;
    }

    .radio-direct-page .section-card--dropdown {
        overflow: visible;
    }

    .radio-direct-page .main-card > .row.card-header {
        margin: 0;
        padding: 1.15rem 1.35rem;
        border-bottom: 1px solid var(--gray-200);
        background: var(--gray-50);
    }

    .radio-direct-page .section-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid var(--gray-200);
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
    }

    .radio-direct-page .section-card .row.card-header {
        margin: 0;
        row-gap: .75rem;
    }

    .radio-direct-page .section-card .row.card-header > [class*="col-"] {
        padding-right: .75rem;
        padding-left: .75rem;
    }

    .radio-direct-page .form-label,
    .radio-direct-page .col-form-label {
        color: var(--gray-700);
        font-size: .82rem;
        font-weight: 700;
    }

    .radio-direct-page .divider .divider-text {
        padding: .55rem .85rem;
        border: 1px solid var(--gray-200);
        border-radius: 10px;
        background: var(--gray-50);
        color: var(--gray-700);
        font-size: .88rem !important;
        font-weight: 700;
    }

    .radio-direct-page .form-control,
    .radio-direct-page .form-select,
    .radio-direct-page .select2-container--default .select2-selection--single,
    .radio-direct-page .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        border: 1px solid var(--gray-200);
        border-radius: 10px;
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(15,23,42,.04);
        color: var(--gray-900);
    }

    .radio-direct-page .form-control:focus,
    .radio-direct-page .form-select:focus,
    .radio-direct-page .select2-container--focus .select2-selection--single,
    .radio-direct-page .select2-container--open .select2-selection--single {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(59,130,246,.15);
    }

    .select2-container--default .select2-dropdown {
        z-index: 1065;
    }

    .radio-direct-page .select2-container--default .select2-dropdown {
        z-index: 1065;
        border-color: var(--gray-200);
        border-radius: 10px;
        box-shadow: var(--shadow-md);
    }

    .radio-direct-page .btn-icon-compact {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 9px;
    }

    .radio-direct-page .info-container .badge {
        border-radius: 10px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .radio-direct-page .info-container .row {
        margin-right: 0;
        margin-left: 0;
    }

    .radio-direct-page .info-container .row > [class*="col-"] {
        padding-right: .5rem;
        padding-left: .5rem;
        overflow-wrap: anywhere;
    }

    .radio-direct-page .patient-photo {
        display: block;
        width: 150px;
        height: 170px;
        margin: 0 auto 1rem;
        border: 2px solid var(--primary-light);
        border-radius: var(--radius-lg);
        background: var(--gray-100);
        box-shadow: var(--shadow-sm);
        object-fit: cover;
        transition: transform var(--transition);
    }

    .radio-direct-page .patient-photo:hover {
        transform: scale(1.03);
    }

    .radio-direct-page .patient-name {
        margin-bottom: .35rem;
        color: var(--dark);
        font-size: 1.05rem;
        font-weight: 750;
    }

    .radio-direct-page .patient-matricule {
        margin-bottom: .35rem;
        color: var(--danger);
        font-size: .9rem;
        font-weight: 750;
    }

    .radio-direct-page .patient-birth {
        color: var(--gray-600);
        font-size: .8rem;
    }

    .radio-direct-page .info-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .radio-direct-page .info-list li {
        display: grid;
        grid-template-columns: minmax(100px,.8fr) minmax(0,1.2fr);
        gap: .75rem;
        margin-bottom: 0 !important;
        padding: .8rem 1rem;
        border-bottom: 1px solid var(--gray-200);
    }

    .radio-direct-page .info-list li:last-child {
        border-bottom: 0;
    }

    .radio-direct-page .info-label {
        color: var(--dark);
        font-size: .78rem;
        font-weight: 700;
    }

    .radio-direct-page .info-value {
        color: var(--gray-700);
        font-size: .8rem;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .radio-direct-page .btn-custom {
        display: inline-flex;
        min-width: 150px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .75rem 1rem;
        border: 0;
        border-radius: var(--radius);
        color: #fff;
        font-size: .88rem;
        font-weight: 700;
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition), box-shadow var(--transition);
    }

    .radio-direct-page .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: #fff;
    }

    .radio-direct-page .btn-success-custom {
        background: #16a34a;
    }

    .radio-direct-page .btn-success-custom:hover {
        background: #15803d;
    }

    .radio-direct-page .btn-primary,
    .radio-direct-page .btn-info {
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(59,130,246,.2);
    }

    .radio-direct-page .history-check-btn {
        display: flex;
        width: 100%;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
    }

    .radio-direct-page #zone_save {
        padding: 1.15rem;
        background: var(--gray-50);
        text-align: center;
    }

    .radio-direct-page #zone_save .btn-custom {
        min-height: 46px;
        padding: .7rem 1.25rem;
    }

    .radio-direct-page .radio-help-card {
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
    }

    @media (max-width: 1024px) {
        .radio-direct-page .section-card .row.card-header {
            row-gap: .6rem;
        }
    }

    @media (max-width: 768px) {
        .radio-direct-page .breadcrumb-section {
            align-items: flex-start;
            gap: .5rem;
            font-size: .78rem;
        }

        .radio-direct-page .section-divider {
            margin-right: 1rem;
            margin-left: 1rem;
        }

        .radio-direct-page .section-content {
            margin-right: 1rem;
            margin-left: 1rem;
            padding: .85rem;
        }

        .radio-direct-page .patient-photo {
            width: 76px;
            height: 76px;
            border-radius: 50%;
        }

        .radio-direct-page .info-list li {
            grid-template-columns: minmax(0,1fr);
            gap: .25rem;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y radio-direct-page">
    <nav class="breadcrumb-section" aria-label="Fil d’Ariane">
        <span><i class="ti ti-home" aria-hidden="true"></i> Traitement direct</span>
        <span class="separator" aria-hidden="true">/</span>
        <strong><i class="ti ti-microscope" aria-hidden="true"></i> Analyses et radiologie</strong>
    </nav>
    <div class="row">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="col-xl-12">
                <div class="card mb-4 section-card main-card">
                    <div class="card-header-custom">
                        <h2><i class="ti ti-stethoscope" aria-hidden="true"></i> Informations du prestataire</h2>
                    </div>
                    <div class="row card-header">
                        <div class="fw-medium col-md-6">
                            <label for="defaultFormControlInput" class="form-label col-form-label">Centre émetteur * :</label>
                            <select id="presta_demandeur" name="presta_demandeur" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="">Selectionnez le centre</option>
                                    @foreach ($prestataires as $prestataire)
                                <option value="{{ $prestataire->codpresta  }}">{{ $prestataire->nompresta }}</option>
                                    @endforeach
                            </select>
                        </div>
                        <div class="fw-medium col-md-6">
                            <label for="defaultFormControlInput" class="form-label col-form-label">Centre d'accueil * :</label>
                            <select id="prestataire_accueil" name="prestataire_accueil" onchange="recherche_reference_biologie();" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="">Selectionnez le centre</option>
                                    @foreach ($prestataires as $prestataire)
                                <option value="{{ $prestataire->codpresta  }}">{{ $prestataire->nompresta }}</option>
                                    @endforeach
                            </select>
                        </div>
                    </div>
                    @if(count($patho_chronique_declarees) > 0)
                    <div class="section-divider">
                        <div class="section-divider-title">
                            <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                            Les pathologies déclarées par l'assuré
                        </div>
                    </div>
                    <div class="section-card section-content">
                    <div class="row card-header">
                        @foreach($patho_chronique_declarees as $value)
                        <div class="col-md-6">
                            <span style="width: 100%; margin-bottom: 5px; font-size: 11pt; font-weight: bold;" class="badge bg-label-primary">{{$value->codpat ?? ""}} : {{$value->libelle ?? ""}}</span>
                        </div>
                        @endforeach
                    </div>
                    </div>
                    @endif
                    <div class="section-divider">
                        <div class="section-divider-title">
                            <i class="ti ti-search" aria-hidden="true"></i>
                            Vérification de l'historique du patient
                        </div>
                    </div>
                    <div class="section-card section-content">
                        <div class="row card-header">
                            <div class="fw-medium col-md-4">
                                <label for="date_debut" class="form-label col-form-label"><strong>Date de début * :</strong></label>
                                <input class="form-control form-control-sm" type="date" id="date_debut" max="{{date('Y-m-d')}}">
                            </div>
                            <div class="fw-medium col-md-4">
                                <label for="date_fin" class="form-label col-form-label"><strong>Date de fin * :</strong></label>
                                <input class="form-control form-control-sm" type="date" id="date_fin" value="{{date('Y-m-d')}}" max="{{date('Y-m-d')}}">
                            </div>
                            <div class="fw-medium col-md-4">
                                <label for="" class="form-label col-form-label">&nbsp;&nbsp;&nbsp;</label><br>
                                <button onclick="verifier_historique('analyse_radio', '{{$infos_assure->matricule}}');" type="button" class="btn-custom btn-success-custom history-check-btn" data-bs-toggle="modal" data-bs-target="#exLargeModal" aria-label="Vérifier l'historique du patient">
                                    <i class="ti ti-history" aria-hidden="true"></i> Vérifier l'historique
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="section-divider">
                        <div class="section-divider-title">
                            <i class="ti ti-user-md" aria-hidden="true"></i>
                            Renseignez le service d'accueil, le renseignement clinique et le nombre de jours
                        </div>
                    </div>
                    <div class="section-card section-content">
                    <div class="row card-header">
                        <label for="renseignement_clinique" class="form-check col-md-4 col-form-label">Renseignement clinique * :</label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" value="" id="renseignement_clinique" placeholder="Saisir le renseignement clinique" autocomplete="off">
                        </div>
                        <label for="medecin" class="form-check col-md-4 col-form-label">Nom & Prénoms du médecin * : </label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" value="" id="medecin" placeholder="Saisir le nom & Prénoms du médecin" autocomplete="off">
                        </div>
                        <label for="specialite_medecin" class="form-check col-md-4 col-form-label">Spécialité du médecin * : </label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" value="" id="specialite_medecin" placeholder="Saisir la spécialité du médecin" autocomplete="off">
                        </div>
                    </div>
                    </div>

                    <div class="section-divider">
                        <div class="section-divider-title">
                            <i class="ti ti-microscope" aria-hidden="true"></i>
                            Sélectionnez le type de l'examen *
                        </div>
                    </div>
                    <div class="section-card section-content">
                    <div class="row card-header">
                        <div class="fw-medium col-md-6">
                            <label for="defaultFormControlInput" class="form-label col-form-label">Type d'examen</label>
                            <select id="typeExamen" onchange="SelectListExamen();" class="select2 form-select form-select-lg select2-hidden-accessible" >
                                <option value=""></option>
                                <option value="biologie">Analyse / Biologie</option>
                                <option value="imagerie">Radio (A cotation) / Imagerie (Sans cotation)</option>
                            </select>
                        </div>
                        <div class="fw-medium col-md-2">
                            <label for="defaultFormControlInput" class="form-label col-form-label">Valeur du B</label>
                            <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" id="valeur_b" disabled>
                        </div>
                        <div class="fw-medium col-md-2">
                            <label for="defaultFormControlInput" class="form-label col-form-label">Valeur du Z</label>
                            <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" id="valeur_z" disabled>
                        </div>
                        <div class="fw-medium col-md-2">
                            <label for="defaultFormControlInput" class="form-label col-form-label">Prélèvement</label>
                            <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="text" value="" id="valeur_psang" disabled>
                            <input style="color: red; font-weight: bold; font-size: 16pt;" class="form-control" type="hidden" value="" id="difference_montant_psang" disabled>
                        </div>
                    </div>
                    </div>
                    <div class="section-card section-content section-content--table">
                    <div class="row card-header" id="zone_facture">
                        <div class="col-md-12 mb-md-0 mb-3">
                            <hr class="my-3 mx-n4" />
                        </div>
                        <table class="table" id="biologie_info_table">
                            <thead>
                                <tr>
                                    <th style="width:60%">Dénomination</th>
                                    <th style="width:10%">Cotation</th>
                                    <th style="width:20%">Montant</th>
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
                                        <label for="html5-text-input" class="col-md-6 col-form-label">Montant prélèvement</label>
                                        <div class="col-md-6">
                                          <input class="form-control" type="text" id="montant_prelevement" name="montant_prelevement" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-md-0 mb-3 zone_prelevement">
                                        <hr class="my-3 mx-n4" />
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="html5-text-input" class="col-md-6 col-form-label">Montant total</label>
                                        <div class="col-md-6">
                                          <input class="form-control" id="montant_total" name="montant_total" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off" />
                                        </div>
                                      </div>
                                      <div class="mb-3 row">
                                        <label for="html5-text-input" class="col-md-6 col-form-label">Ticket Modérateur</label>
                                        <div class="col-md-6">
                                          <input class="form-control" type="text" id="ticket_moderateur" name="ticket_moderateur" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off" />
                                        </div>
                                      </div>
                                      <div class="mb-3 row">
                                        <label for="html5-text-input" class="col-md-6 col-form-label">Part Assurance</label>
                                        <div class="col-md-6">
                                          <input class="form-control" type="text" id="part_assurance" name="part_assurance" style="color:red; font-weight:bold; font-size:25px; text-align:center" disabled autocomplete="off"/>
                                        </div>
                                      </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div id="div_msg_payer_difference_montant"></div>
                </div>
            </div>
            <div class="col-md-12">
                <input type="hidden" id="matricule" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$infos_assure->matricule}}"/>
                <input type="hidden" id="taux_couverture" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$tauxApplique}}"/>
                <input type="hidden" id="choix" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="codePresta" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="typeTarifAssure" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$typeTarif}}"/>
                <input type="hidden" id="codeProduit" style="font-weight: bold; font-size: 16pt;" class="form-control" value="{{$codeProduit}}"/>
                <input type="hidden" id="payerDifference" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="prelevement" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="differencePrelevement" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="familleExamen" style="font-weight: bold; font-size: 16pt;" class="form-control" value=""/>
                <input type="hidden" id="compagnie" style="font-weight: bold; font-size: 16pt;"  class="form-control" value="{{$infosAssureHabilite->codcomp}}">
            </div>
            <div class="card mb-4 section-card" id="zone_save">
                <div class="card-body">
                    <div style="text-align: center;">
                        <button onclick="saveDemandeBiologieImagerieBureauDirect();" type="button" class="btn-custom btn-success-custom">Enregistrer & Imprimer <i class="ti ti-printer" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
            <!-- Customer-detail Card -->
            <div class="card mb-4 section-card sidebar-card">
                <div class="card-header-custom">
                    <h3><i class="ti ti-user-check" aria-hidden="true"></i> Informations du patient</h3>
                </div>
                <div class="card-body">
                    <div class="customer-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            <img class="img-fluid rounded my-3 patient-photo" src="{{$image_link}}" alt="Photo assuré" />

                            <div class="customer-info text-center">
                            <h4 class="mb-1 patient-name">{{$infos_assure->nomassure}}</h4>
                            <!--<small><strong>Matricule : {{$infos_assure->matricule}}</strong></small>-->
                            <small class="patient-matricule" id="matricule_info_display" data-matricule="{{$infos_assure->matricule}}"><strong>Matricule : {{$infos_assure->matricule}}</strong></small>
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
                        <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">AUTRES INFORMATIONS</small>
                        <ul class="list-unstyled info-list">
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

            <div class="card mb-4 bg-gradient-primary radio-help-card">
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
<div id="div_recherche"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/demande_examens.js?v=20260208"></script>

<script>
    $('#contact_patient').focus();

    function updateRetirerButtons() {
        $('#biologie_info_table button').filter(function() {
            return $(this).text().trim() === 'Retire';
        }).each(function() {
            $(this).addClass('btn-icon-compact');
            $(this).attr('title', 'Retire');
            $(this).html('<i class="ti ti-trash"></i>');
        });
    }

    $(document).on('click', '#add_row_biologie', function() {
        setTimeout(updateRetirerButtons, 0);
    });

    $('#typeExamen').on('change', function() {
        setTimeout(updateRetirerButtons, 300);
    });
</script>
