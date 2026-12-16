<?php use App\Models\All_model; $all_model = new All_model(); ?>

<style>
    .modern-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
        border: none;
        transition: all 0.3s ease;
        animation: fadeIn 0.6s ease-out;
        margin-bottom: 1.5rem;
    }

    .modern-card:hover {
        box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
        transform: translateY(-3px);
    }

    .badge-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-size: 1.15rem;
        font-weight: 700;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.35);
        border: none;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    .section-divider {
        font-size: 1.2rem;
        font-weight: 700;
        color: #334155;
        margin: 2rem 0 1.5rem 0;
        padding: 1rem;
        background: linear-gradient(to right, #f8fafc, white);
        border-left: 4px solid #667eea;
        border-radius: 8px;
    }

    .form-section {
        background: #f8fafc;
        border-radius: 14px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .form-section:hover {
        border-color: #667eea;
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.1);
    }

    .modern-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .modern-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .modern-select.is-loading {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none' viewBox='0 0 24 24'%3E%3Cpath stroke='%23667eea' stroke-width='3' stroke-linecap='round' d='M21 12a9 9 0 1 1-3.22-6.92'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        background-size: 18px 18px;
        padding-right: 2.5rem;
    }

    .select2-container.is-loading .select2-selection--single {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none' viewBox='0 0 24 24'%3E%3Cpath stroke='%23667eea' stroke-width='3' stroke-linecap='round' d='M21 12a9 9 0 1 1-3.22-6.92'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        background-size: 18px 18px;
        padding-right: 2.5rem;
    }

    .select2-container.is-loading .select2-selection--single,
    .select2-container.select2-container--disabled .select2-selection--single {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .modern-select:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .inline-spinner {
        width: 18px;
        height: 18px;
        border: 3px solid rgba(102, 126, 234, 0.2);
        border-top-color: #667eea;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: inline-block;
        vertical-align: middle;
        margin-left: 0.5rem;
    }

    .modern-input {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .modern-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
        transform: translateY(-2px);
    }

    .modern-input:disabled {
        background: #f1f5f9;
        color: #dc2626;
    }

    .btn-modern-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
    }

    .btn-modern-primary .btn-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.4);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
    }

    .btn-modern-primary.is-loading {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .btn-modern-primary.is-loading .btn-spinner {
        display: inline-block;
    }

    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.45);
        transform: translateY(-3px);
        color: white;
    }

    .btn-modern-primary:active {
        transform: translateY(-1px);
    }

    .patient-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
        border: none;
        position: sticky;
        top: 20px;
    }

    .patient-avatar {
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        border: 3px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .patient-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
    }

    .info-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.6rem 1rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-block;
    }

    .info-value {
        color: #1e293b;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .help-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        margin-top: 1.5rem;
        float: right;
    }

    .help-card h4 {
        color: white;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .help-card p {
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 1.5rem;
    }

    .help-card .btn {
        background: white;
        color: #667eea;
        font-weight: 700;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .help-card .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .radio-modern {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        margin-right: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .radio-modern:hover {
        border-color: #667eea;
        background: #f8fafc;
    }

    .radio-modern input[type="radio"]:checked + label,
    .radio-modern:has(input[type="radio"]:checked) {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .table-modern thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        padding: 1rem;
        border: none;
    }

    .table-modern thead th:first-child {
        border-top-left-radius: 10px;
    }

    .table-modern thead th:last-child {
        border-top-right-radius: 10px;
    }

    .table-modern tbody td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        background: white;
    }

    .table-modern tbody tr:hover {
        background: #f8fafc;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 768px) {
        .modern-card {
            padding: 1.5rem;
        }

        .patient-card {
            position: relative;
            top: 0;
        }

        .btn-modern-primary {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4 align-items-start">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7">
            <div class="col-xl-12">
                <div class="modern-card">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <span class="badge-modern" id="tarif_applique_badge">
                            <i class='ti ti-discount-check' style="margin-right: 0.5rem;"></i>
                            TARIF APPLIQUÉ : {{ strtoupper($tarificationA )}}
                        </span>
                    </div>
                    <!--<div id='section_type_consultation'>-->
                    <div id="type_consultation" style="display: none;">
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
                                    <strong>Type de consultation :</strong>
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
                        <div class="section-divider">
                            <i class='ti ti-stethoscope' style="margin-right: 0.5rem;"></i>
                            Sélectionnez la prestation
                        </div>
                        <div class="form-section">
                            <div class="row align-items-center">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <label class="form-label" style="font-weight: 700; color: #334155; margin: 0;">
                                        <i class='ti ti-list-check' style="margin-right: 0.3rem;"></i>
                                        Prestation :
                                    </label>
                                </div>
                                <div class="col-md-8">
                                    <select id="prestationSelect" onchange="SelectPrestation();" class="select2 form-select form-select-lg modern-select" data-allow-clear="true">
                                        <option value="Sélectionnez la consultation">Sélectionnez la consultation</option>
                                        @foreach ($prestations as $prestation)
                                        <option value="{{ $prestation->codgaran }}">{{ $prestation->libgaran }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id='section_montants'>
                        <div class="section-divider">
                            <i class='ti ti-coin' style="margin-right: 0.5rem;"></i>
                            Montants pour la tarification appliquée
                            <span id="montants_loader" class="inline-spinner" style="display:none;"></span>
                        </div>
                        <div class="form-section">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" style="font-weight: 700; color: #334155;">
                                        <i class='ti ti-coin' style="margin-right: 0.3rem;"></i>
                                        Prestation :
                                    </label>
                                    <input class="form-control modern-input" type="text" value="" name="montant" id="montant_prestation" disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" style="font-weight: 700; color: #334155;">
                                        <i class='ti ti-user' style="margin-right: 0.3rem;"></i>
                                        Adhérent :
                                    </label>
                                    <input class="form-control modern-input" type="text" value="" name="part_adher" id="part_adher" disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" style="font-weight: 700; color: #334155;">
                                        <i class='ti ti-building-bank' style="margin-right: 0.3rem;"></i>
                                        SOGEMAD :
                                    </label>
                                    <input class="form-control modern-input" type="text" value="" name="part_sogem" id="part_sogemad" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div id='section_presta_a_gestion_simple' class="mb-1 mt-1">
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
                                L'ordonnance est elle couplée à une autre assurance ? :
                            </div>
                            <div class="fw-medium col-md-6">
                                <label class="radio-inline mx-2">
                                    <input type="radio" class="form-check-input" value="0" id="complementaire" name="complementaire">
                                    OUI, MUGEFCI ou CMU
                                </label>
                                <label class="radio-inline mx-2">
                                    <input type="radio" class="form-check-input" value="1" id="noncomplementaire" name="complementaire">
                                    NON, simple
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
                                        <tr id="row_4">
                                            <td>4</td>
                                            <td>
                                                <select id="pr_code_4" onchange="verificationMedicament(4);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_4" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_4" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_5">
                                            <td>5</td>
                                            <td>
                                                <select id="pr_code_5" onchange="verificationMedicament(5);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_5" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_5" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                        <tr id="row_6">
                                            <td>6</td>
                                            <td>
                                                <select id="pr_code_6" onchange="verificationMedicament(6);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Selectionnez le medicament</option>
                                                        @foreach ($medicaments as $medicament)
                                                    <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                                @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select id="qte_6" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                                    <option value="0">0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                </select>
                                                <input type="hidden" id="qtecache_6" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> --}}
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
                <input class="form-control" type="hidden" value="" id="bon_complementaire">
                <input class="form-control" type="hidden" value="" id="medicament_prescrit">
                <input type="hidden" id="type_bon" class="form-control"  value="" disabled/><!-- 0 : Bon non complementaire 1 : Bon complémentaire 2 : Bon complementaire à confort 3 : Bon complementaire à CMU -->
                <input class="form-control" type="hidden" value="" id="numeroBon" >
            </div>
            <div class="modern-card" id="section_save" style="text-align: center;">
                <button onclick="saveBonDeConsultation();" type="button" class="btn-modern-primary" id="save_bon">
                    <i class="ti ti-device-floppy"></i>
                    <span>Enregistrer</span>
                    <span class="btn-spinner" id="save_bon_spinner" aria-hidden="true"></span>
                </button>
            </div>
            <div class="modern-card" id="section_print" style="text-align: center;">
                <button type="button" class="btn-modern-primary" id="print_bon">
                    <i class="ti ti-printer"></i>
                    <span>Imprimer le bon</span>
                </button>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- Customer-detail Card -->
            <div class="patient-card">
                <div class="customer-avatar-section">
                    <div class="d-flex align-items-center flex-column">
                        <img class="img-fluid patient-avatar my-3" src="{{$image_link}}" height="130px" width="180px" alt="Photo assuré" />
                        <div class="customer-info text-center">
                            <h4 class="mb-2" style="color: #1e293b; font-weight: 700;">
                                <div style="color: #dc2626; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                    {{$infos_assure->matricule}}
                                </div>
                                {{$infos_assure->nomassure}}
                            </h4>
                        </div>
                    </div>
                </div>
                    <div class="d-flex justify-content-around flex-wrap my-4" style="gap: 1rem;">
                        <div class="d-flex align-items-center gap-2" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1)); padding: 1rem; border-radius: 12px; flex: 1; min-width: 150px;">
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem;">
                                <i class='ti ti-stethoscope' style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="d-flex flex-column">
                                <p class="mb-0" style="font-weight: 600; color: #64748b; font-size: 0.85rem;">Consultation</p>
                                <strong style="color: #1e293b; font-size: 1rem;">Clinique</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1)); padding: 1rem; border-radius: 12px; flex: 1; min-width: 150px;">
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.2rem;">
                                %
                            </div>
                            <div class="d-flex flex-column">
                                <p class="mb-0" style="font-weight: 600; color: #64748b; font-size: 0.85rem;">Taux Appliqué</p>
                                <strong style="color: #1e293b; font-size: 1rem;">{{ $tauxApplique }} %</strong>
                            </div>
                        </div>
                    </div>
                    <div class="info-container">
                        <div style="padding-top: 1.5rem; border-top: 2px solid #e2e8f0; margin: 1.5rem 0;">
                            <div style="font-weight: 700; color: #667eea; font-size: 0.9rem; letter-spacing: 0.5px; margin-bottom: 1.5rem;">
                                <i class='ti ti-info-circle' style="margin-right: 0.3rem;"></i>
                                AUTRES INFORMATIONS
                            </div>
                        </div>
                        <ul class="list-unstyled" style="margin: 0;">
                            <li class="mb-3" style="padding: 0.8rem; background: #f8fafc; border-radius: 10px; border-left: 3px solid #667eea;">
                                <div class="row">
                                    <div class="col-md-6" style="color: #64748b; font-weight: 600; font-size: 0.9rem;">
                                        <i class='ti ti-calendar' style="margin-right: 0.3rem;"></i>
                                        Date de naissance :
                                    </div>
                                    <div class="col-md-6 info-value">{{date_fr($infosAssureHabilite->datenais)}}</div>
                                </div>
                            </li>
                            <li class="mb-3" style="padding: 0.8rem; background: #f8fafc; border-radius: 10px; border-left: 3px solid #667eea;">
                                <div class="row">
                                    <div class="col-md-6" style="color: #64748b; font-weight: 600; font-size: 0.9rem;">
                                        <i class='ti ti-user-check' style="margin-right: 0.3rem;"></i>
                                        Assuré(e) principale :
                                    </div>
                                    <div class="col-md-6 info-value">{{$infos_adherent_principal->nomassure}}</div>
                                </div>
                            </li>
                            <li class="mb-3" style="padding: 0.8rem; background: #f8fafc; border-radius: 10px; border-left: 3px solid #667eea;">
                                <div class="row">
                                    <div class="col-md-6" style="color: #64748b; font-weight: 600; font-size: 0.9rem;">
                                        <i class='ti ti-building' style="margin-right: 0.3rem;"></i>
                                        Souscripteur :
                                    </div>
                                    <div class="col-md-6 info-value">{{$infosAssureHabilite->nomcli}}</div>
                                </div>
                            </li>
                            <li class="mb-3" style="padding: 0.8rem; background: #f8fafc; border-radius: 10px; border-left: 3px solid #667eea;">
                                <div class="row">
                                    <div class="col-md-6" style="color: #64748b; font-weight: 600; font-size: 0.9rem;">
                                        <i class='ti ti-user' style="margin-right: 0.3rem;"></i>
                                        Nom du patient :
                                    </div>
                                    <div class="col-md-6 info-value">{{$infosAssureHabilite->nomassure}}</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Customer-detail Card -->
            <!-- Plan Card -->

            <div class="help-card" style="width:31%; margin-left:68%; margin-top:2rem; margin-bottom:2rem; padding:1rem; border-radius:12px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.1); background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="row justify-content-between align-items-center mb-3">
                    <div class="col-md-12 col-lg-7 col-xl-12 col-xxl-7 text-center text-lg-start text-xl-center text-xxl-start order-1 order-lg-0 order-xl-1 order-xxl-0">
                        <h4 class="text-nowrap">
                            <i class='ti ti-help-circle' style="margin-right: 0.5rem;"></i>
                            Besoin d'aide ?
                        </h4>
                        <p style="margin-bottom: 0;">Si vous avez besoin d'aide, veuillez nous contacter.</p>
                    </div>
                    <div class="col-md-12 col-lg-5 col-xl-12 col-xxl-5 text-center mx-auto mx-md-0 mb-3">
                        <img src="{{config('app.url')}}public/thm/img/img_telephone.png" style="width: 75px; filter: brightness(0) invert(1);" alt="Contact">
                    </div>
                </div>
                <button class="btn w-100" data-bs-target="#enableOTP" data-bs-toggle="modal">
                    <i class='ti ti-phone' style="margin-right: 0.5rem;"></i>
                    Nous contacter
                </button>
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

    // $('#section_prestations').hide();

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

<script>
(function() {
    var saveBonLoading = false;

    function setPrestationLoading(isLoading) {
        var $select = $("#prestationSelect");
        var $select2 = $select.next('.select2-container');
        var $montantsLoader = $("#montants_loader");
        
        if (isLoading && $("#prestationSelect").val() !=null) {
            $select.prop('disabled', true);
            $select2.addClass('is-loading');
            $montantsLoader.show();
            $("#retour_verif").html('');
        } else {
            $select.prop('disabled', false);
            $select2.removeClass('is-loading');
            $montantsLoader.hide();
        }
    }

    function wrapSelectPrestation() {
        if (window.SelectPrestation && !window.SelectPrestationWithLoader) {
            var original = window.SelectPrestation;
            window.SelectPrestationWithLoader = true;
            window.SelectPrestation = function() {
                setPrestationLoading(true);
                return original.apply(this, arguments);
            };
        }
    }

    function setSaveBonLoading(isLoading) {
        var $btn = $("#save_bon");
        if (isLoading) {
            $btn.addClass('is-loading').prop('disabled', true);
        } else {
            $btn.removeClass('is-loading').prop('disabled', false);
        }
    }

    function wrapSaveBon() {
        if (window.saveBonDeConsultation && !window.SaveBonWithLoader) {
            var original = window.saveBonDeConsultation;
            window.SaveBonWithLoader = true;
            window.saveBonDeConsultation = function() {
                saveBonLoading = true;
                setSaveBonLoading(true);
                return original.apply(this, arguments);
            };
        }
    }

    $(document).ready(function() {
        wrapSelectPrestation();
        wrapSaveBon();

        $(document).ajaxComplete(function(event, xhr, settings) {
            var url = $("#action_verification_prestation").val();
            if (settings && settings.url && url && settings.url.indexOf(url) !== -1) {
                setPrestationLoading(false);
                var $target = $('#section_montants');
                if ($target.length) {
                    $('html, body').animate({ scrollTop: $target.offset().top - 20 }, 300);
                }
            }

            if (saveBonLoading) {
                saveBonLoading = false;
                setSaveBonLoading(false);
            }
        });

        $(document).ajaxError(function(event, xhr, settings) {
            var url = $("#action_verification_prestation").val();
            if (settings && settings.url && url && settings.url.indexOf(url) !== -1) {
                setPrestationLoading(false);
            }

            if (saveBonLoading) {
                saveBonLoading = false;
                setSaveBonLoading(false);
            }
        });
    });
})();
</script>
