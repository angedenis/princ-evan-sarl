<?php use App\Models\All_model; $all_model = new All_model(); ?>
@php if (!isset($membres)) $membres = []; @endphp
@php if (!isset($centre)) $centre = []; @endphp

<style>
        /* Forcer la dropdown select2 à s'afficher devant tout */
        .select2-container {
            position: relative;
            z-index: 9999 !important;
        }
        .select2-dropdown {
            position: absolute !important;
            z-index: 99999 !important;
            background: white;
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.15);
        }
    .modern-card-prescription {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        border: 2px solid rgba(102, 126, 234, 0.15);
        overflow: hidden;
        margin-bottom: 1.5em;
        transition: all 0.3s ease;
    }
    .modern-card-prescription:hover {
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }
    .modern-card-header-prescription {
        background: #667eea;
        padding: 1.2em 1.8em;
        border-bottom: none;
    }
    .modern-card-header-prescription-info {
        background: #f093fb;
        padding: 1.2em 1.8em;
        border-bottom: none;
    }
    .modern-card-header-prescription-warning {
        background: #fff;
        padding: 1.2em 1.8em;
        border-bottom: none;
    }
    .modern-card-title-prescription {
        color: white;
        font-size: 1.1em;
        font-weight: 700;
        margin: 0;
    }
    .modern-badge {
        padding: 0.6em 1.2em;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9em;
        display: inline-flex;
        align-items: center;
        gap: 0.5em;
    }
    .badge-primary-modern {
        background: #667eea;
        color: white;
    }
    .badge-success-modern {
        background: #10b981;
        color: white;
    }
    .badge-danger-modern {
        background: #ef4444;
        color: white;
    }
    .badge-warning-modern {
        background: #f59e0b;
        color: white;
    }
    .label-modern {
        font-weight: 600;
        color: #374151;
        font-size: 0.95em;
        margin-bottom: 0.5em;
    }
    .nav-tabs-modern {
        border-bottom: 2px solid #e5e7eb;
        margin-bottom: 1.5em;
    }
    .nav-tabs-modern .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6b7280;
        font-weight: 600;
        padding: 1em 1.5em;
        transition: all 0.3s ease;
    }
    .nav-tabs-modern .nav-link:hover {
        color: #667eea;
        border-bottom-color: #667eea;
        background: rgba(102, 126, 234, 0.05);
    }
    .nav-tabs-modern .nav-link.active {
        color: #667eea;
        border-bottom-color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }
    .btn-modern-primary {
        background: #667eea;
        color: white;
        border: none;
        padding: 0.85em 2em;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    .btn-modern-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        background: #5568d3;
        color: white;
    }
    .btn-modern-success {
        background: #10b981;
        color: white;
        border: none;
        padding: 0.85em 2em;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }
    .btn-modern-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        background: #059669;
        color: white;
    }
    .customer-avatar-section-modern {
        text-align: center;
        padding: 2em;
        background: #f8fafc;
        border-radius: 16px;
    }
    .customer-avatar-section-modern img {
        border-radius: 16px;
        border: 4px solid white;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }
    .info-item-modern {
        display: flex;
        align-items: center;
        padding: 0.8em 0;
        border-bottom: 1px solid #e5e7eb;
    }
    .info-item-modern:last-child {
        border-bottom: none;
    }
    .info-label-modern {
        font-weight: 600;
        color: #6b7280;
        min-width: 150px;
    }
    .info-value-modern {
        color: #1f2937;
        font-weight: 500;
    }
    .help-card-modern {
        background: #667eea;
        border-radius: 16px;
        padding: 2em;
        color: white;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
    }
    .table-modern {
        border-radius: 12px;
        overflow: hidden;
    }
    .table-modern thead {
        background: #667eea;
        color: white;
    }
    .table-modern thead th {
        border: none;
        padding: 1em;
        font-weight: 600;
    }
    .table-modern tbody td {
        padding: 1em;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
    }
    .select2-modern {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .select2-modern:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" class="btn btn-primary mb-2 d-none">
        Ouvrir menu universel
    </a>
    <div class="row align-items-start">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-0">
            <div class="card modern-card-prescription" id="special_confort">
                <div class="card-header modern-card-header-prescription">
                    <div class="row">
                        <label class="col-md-4 col-form-label"><strong>Nom & Prénom(s) du malade :</strong></label>
                        <div class="col-md-8">
                            <select id="matriculeConfort" onchange="rechercheInfosAssureConfort();" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="">Sélectionnez la personne concernée</option>
                                @foreach($membres as $membre)
                                <option value="{{ is_array($membre->matricule) ? '' : (is_object($membre->matricule) ? '' : $membre->matricule) }}" @if($matriculeConfort == $membre->matricule){ selected } @endif>{{ is_array($membre->nomassure) ? '' : (is_object($membre->nomassure) ? '' : $membre->nomassure) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            @if ($prescription_en_ligne == 'oui')
            <div class="card modern-card-prescription confort_interne" id="infos_affections">
                <div class="card-header" style="background: #fff8e1; padding: 1.8em; border-left: 5px solid #fbbf24; border-radius: 16px 16px 0 0;">
                    <div class="d-flex align-items-center mb-4">
                        <div style="background: #fff8e1; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);">
                            <i class="ti ti-alert-triangle" style="font-size: 1.8em; color: white;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #92400e; font-weight: 700; font-size: 1.2em;">Vérification obligatoire</h5>
                            <small style="color: #b45309; font-weight: 500;">Validation des informations de l'ordonnance</small>
                        </div>
                    </div>

                    <div style="background: white; padding: 1.5em; border-radius: 12px; margin-bottom: 1.2em; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div style="display: flex; align-items: center; gap: 0.8em;">
                                    <i class="ti ti-building-hospital" style="color: #667eea; font-size: 1.3em;"></i>
                                    <span style="font-weight: 600; color: #374151; font-size: 0.95em;">Provenance</span>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <span class="badge badge-primary-modern" style="font-size: 0.95em; padding: 0.6em 1.2em;">
                                     <i class="ti ti-map-pin me-1"></i>{{ is_array($centre) ? '' : (is_object($centre) ? '' : $centre) }}
                                </span>
                            </div>
                            <div class="col-md-3 text-end">
                                <span class="badge badge-danger-modern" style="font-size: 0.85em; padding: 0.5em 1em;">
                                    <i class="ti ti-alert-circle me-1"></i>À vérifier
                                </span>
                            </div>
                        </div>
                    </div>

                    <div style="background: white; padding: 1.5em; border-radius: 12px; margin-bottom: 1.5em; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div style="display: flex; align-items: center; gap: 0.8em;">
                                    <i class="ti ti-stethoscope" style="color: #667eea; font-size: 1.3em;"></i>
                                    <span style="font-weight: 600; color: #374151; font-size: 0.95em;">Médecin prescripteur</span>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <span class="badge badge-primary-modern" style="font-size: 0.95em; padding: 0.6em 1.2em;">
                                    <i class="ti ti-user-check me-1"></i>{{ is_array($nomedecin) ? '' : (is_object($nomedecin) ? '' : $nomedecin) }}
                                </span>
                            </div>
                            <div class="col-md-3 text-end">
                                @if($codtypets == '2')
                                    <span class="badge badge-success-modern" style="font-size: 0.85em; padding: 0.5em 1em;">
                                        <i class="ti ti-check me-1"></i>Ne pas vérifier
                                    </span>
                                @else
                                    <span class="badge badge-danger-modern" style="font-size: 0.85em; padding: 0.5em 1em;">
                                        <i class="ti ti-alert-circle me-1"></i>À vérifier
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div style="background: #fef3c7; border: 2px solid #fbbf24; border-radius: 12px; padding: 1.2em 1.5em; margin-bottom: 1.5em;">
                        <div style="display: flex; align-items: start; gap: 1em;">
                            <i class="ti ti-info-circle" style="font-size: 1.5em; color: #f59e0b; margin-top: 2px; flex-shrink: 0;"></i>
                            <p style="margin: 0; color: #92400e; font-weight: 600; line-height: 1.7; font-size: 0.95em;">
                                Prière vérifier la conformité des informations de l'ordonnance avant de servir :
                                <strong>la provenance, le nom du médecin et le cachet.</strong>
                            </p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <button onclick="autoriser_suivant('oui');" type="button" class="btn btn-modern-success" style="width: 100%; padding: 1.1em; display: flex; align-items: center; justify-content: center; gap: 0.6em; font-size: 0.95em; font-weight: 600; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25);">
                                <i class="ti ti-circle-check" style="font-size: 1.3em;"></i>
                                <span>Informations conformes : Accepter</span>
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button onclick="autoriser_suivant('non');" type="button" class="btn" style="width: 100%; padding: 1.1em; display: flex; align-items: center; justify-content: center; gap: 0.6em; background: #ef4444; color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 0.95em; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.25);">
                                <i class="ti ti-circle-x" style="font-size: 1.3em;"></i>
                                <span>Informations non conformes : Rejeter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
           @if(@$sans_affection == 'non')
            <style>
                /* Amélioration du style pour la carte Code(s) Affections */
                #infos_affections.affection-modern {
                    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
                    border-left: 4px solid #5bccf6;
                    border-radius: 14px;
                    box-shadow: 0 4px 18px rgba(91, 204, 246, 0.13), 0 1.5px 6px rgba(0,0,0,0.08);
                    margin-bottom: 2em;
                    width: 100%;
                    padding: 0;
                    transition: box-shadow 0.2s;
                }
                #infos_affections.affection-modern .card-header {
                    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
                    border-radius: 14px 14px 0 0;
                    padding: 1.5em 2em 1.2em 2em;
                    box-shadow: 0 2px 8px rgba(91, 204, 246, 0.07);
                }
                #infos_affections.affection-modern label.col-form-label {
                    color: #000000;
                    font-weight: 700;
                    font-size: 1.08em;
                    letter-spacing: 0.5px;
                    margin-bottom: 0.5em;
                }
                #infos_affections.affection-modern input[disabled],
                #infos_affections.affection-modern input[readonly] {
                    background: #f0f9ff;
                    color: #000000;
                    font-weight: 700;
                    font-size: 1.08em;
                    border: 2px solid #bae6fd;
                    border-radius: 8px;
                    box-shadow: none;
                }
                #infos_affections.affection-modern .select2-container--default .select2-selection--multiple {
                    background: #f0f9ff;

                    border-radius: 8px;
                    min-height: 44px;
                    font-size: 1.08em;
                    color: #000000;
                    box-shadow: none;
                }
                #infos_affections.affection-modern .select2-container--default .select2-selection--multiple .select2-selection__choice {
                    background: #bae6fd;
                    color: #000000;
                    border: none;
                    border-radius: 8px;
                    font-weight: 600;
                    margin-top: 6px;
                }
                #infos_affections.affection-modern .select2-dropdown {
                    z-index: 9999 !important;
                }
                @media (max-width: 600px) {
                    #infos_affections.affection-modern .card-header {
                        padding: 1em 0.7em 1em 0.7em;
                    }
                    #infos_affections.affection-modern label.col-form-label {
                        font-size: 1em;
                    }
                }
            </style>
            <div class="card mb-4 confort_interne affection-modern" id="infos_affections">
                    <div class="card-header a_cacher_si_bon_informatise">
                            <div class="row align-items-center">
                                    <label class="col-md-4 col-form-label"><strong>Code(s) Affections :</strong></label>
                                    <div class="col-md-8">
                                            @if(@$code_affection)
                                                    @php $affection = ""; @endphp
                                                    @foreach($code_affection as $value)
                                                        @if(is_object($value) && isset($value->codeaff))
                                                            @php $affection = '['.$value->codeaff.'] '.$affection; @endphp
                                                        @elseif(is_array($value) && isset($value['codeaff']))
                                                            @php $affection = '['.$value['codeaff'].'] '.$affection; @endphp
                                                        @else
                                                            @php $affection = '['.$value.'] '.$affection; @endphp
                                                        @endif
                                                    @endforeach
                                                    <input type="text" class="form-control" value="{{$affection}}"  id='code_affection_bi' disabled>
                                            @else
                                                    <div class="select2-primary">
                                                            <select placeholder="Selectionner les codes" id="code_affection_bm" class="select2 form-select" multiple>
                                                                    @foreach($affection as $value)
                                                                        @if(is_object($value) && isset($value->codeaff))
                                                                            <option value="{{@trim($value->codeaff)}}">{{@trim($value->codeaff)}}</option>
                                                                        @elseif(is_array($value) && isset($value['codeaff']))
                                                                            <option value="{{@trim($value['codeaff'])}}">{{@trim($value['codeaff'])}}</option>
                                                                        @else
                                                                            <option value="{{@trim($value)}}">{{@trim($value)}}</option>
                                                                        @endif
                                                                    @endforeach
                                                            </select>
                                                    </div>
                                            @endif
                                    </div>
                            </div>
                    </div>
            </div>
            @endif
            <div class="confort_interne">
                <div class="a_cacher_si_bon_informatise" style="margin-bottom: 1.5em;">
                    <div style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); padding: 1em 1.5em; border-radius: 12px; border-left: 4px solid #667eea; display: flex; align-items: center; gap: 1em; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                        <i class="ti ti-help-circle" style="font-size: 1.8em; color: #667eea;"></i>
                        <h5 style="margin: 0; color: #1e293b; font-weight: 700; font-size: 1.05em;">Le bon SOGEMAD est-il couplé à un autre bon ?</h5>
                    </div>
                </div>
                <div class="modern-card-prescription nav-align-top a_cacher_si_bon_informatise" style="overflow: hidden;">
                    <ul class="nav nav-tabs nav-fill" role="tablist" style="border-bottom: 3px solid #e5e7eb; background: #f8fafc; padding: 0.5em 0;">
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_mugefci" aria-controls="tab_mugefci" aria-selected="false" tabindex="-1" id="complementaire_mugefci" style="border: none; border-bottom: 3px solid transparent; color: #6b7280; font-weight: 600; padding: 1em 1.2em; transition: all 0.3s ease; background: transparent; display: flex; align-items: center; justify-content: center; gap: 0.5em;">
                                <i class="ti ti-building-bank" style="font-size: 1.2em;"></i>
                                <span>Oui MUGEFCI</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_confort" aria-controls="tab_confort" aria-selected="false" id="complementaire_confort" style="border: none; border-bottom: 3px solid transparent; color: #6b7280; font-weight: 600; padding: 1em 1.2em; transition: all 0.3s ease; background: transparent; display: flex; align-items: center; justify-content: center; gap: 0.5em;">
                                <i class="ti ti-shield-check" style="font-size: 1.2em;"></i>
                                <span>Oui CONFORT</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_cmu" aria-controls="tab_cmu" aria-selected="false" tabindex="-1" id="complementaire_cmu" style="border: none; border-bottom: 3px solid transparent; color: #6b7280; font-weight: 600; padding: 1em 1.2em; transition: all 0.3s ease; background: transparent; display: flex; align-items: center; justify-content: center; gap: 0.5em;">
                                <i class="ti ti-heart-handshake" style="font-size: 1.2em;"></i>
                                <span>Oui CMU</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_bon_simple" aria-controls="tab_bon_simple" aria-selected="false" tabindex="-1" id="non_complementaire" style="border: none; border-bottom: 3px solid transparent; color: #6b7280; font-weight: 600; padding: 1em 1.2em; transition: all 0.3s ease; background: transparent; display: flex; align-items: center; justify-content: center; gap: 0.5em;">
                                <i class="ti ti-file-text" style="font-size: 1.2em;"></i>
                                <span>Non bon simple</span>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" style="padding: 2em;">
                        <div class="tab-pane fade" id="tab_mugefci" role="tabpanel">
                            <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); padding: 1.5em 2em; border-radius: 12px; border-left: 5px solid #10b981; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.15);">
                                <div style="display: flex; align-items: center; gap: 1.2em;">
                                    <div style="background: #10b981; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                                        <i class="ti ti-percentage" style="font-size: 1.8em; color: white;"></i>
                                    </div>
                                    <div>
                                        <h6 style="margin: 0 0 0.3em 0; color: #065f46; font-weight: 700; font-size: 1em;">Taux variable par médicament</h6>
                                        <p style="margin: 0; color: #047857; font-weight: 600; line-height: 1.5; font-size: 0.95em;">Le taux garanti par SOGEMAD est à sélectionner pour chaque médicament dans le tableau ci-dessous.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab_confort" role="tabpanel">
                            <div style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); padding: 1.5em 2em; border-radius: 12px; border-left: 5px solid #ec4899; box-shadow: 0 4px 15px rgba(236, 72, 153, 0.15);">
                                <div style="display: flex; align-items: start; gap: 1.2em;">
                                    <div style="background: #ec4899; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(236, 72, 153, 0.3);">
                                        <i class="ti ti-calculator" style="font-size: 1.8em; color: white;"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <h6 style="margin: 0 0 0.5em 0; color: #9f1239; font-weight: 700; font-size: 1em;">Bon couplé à SOGEMAD CONFORT</h6>
                                        <div style="display: flex; flex-wrap: wrap; gap: 1em; margin-top: 0.8em;">
                                            <div style="background: white; padding: 0.8em 1.2em; border-radius: 8px; flex: 1; min-width: 200px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                                <div style="color: #9f1239; font-size: 0.8em; font-weight: 600; margin-bottom: 0.3em;">Taux SOGEMAD</div>
                                                <div style="color: #be123c; font-size: 1.4em; font-weight: 800;">{{@$taux_preferentiel}} %</div>
                                            </div>
                                            <div style="background: white; padding: 0.8em 1.2em; border-radius: 8px; flex: 1; min-width: 200px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                                <div style="color: #9f1239; font-size: 0.8em; font-weight: 600; margin-bottom: 0.3em;">Taux CONFORT</div>
                                                <div style="color: #be123c; font-size: 1.4em; font-weight: 800;">{{100 - @$taux_preferentiel}} %</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab_cmu" role="tabpanel">
                            <div style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); padding: 1.5em 2em; border-radius: 12px; border-left: 5px solid #3b82f6; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.15);">
                                <div style="display: flex; align-items: center; gap: 1.2em;">
                                    <div style="background: #3b82f6; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                                        <i class="ti ti-heart-handshake" style="font-size: 1.8em; color: white;"></i>
                                    </div>
                                    <div>
                                        <h6 style="margin: 0 0 0.3em 0; color: #1e3a8a; font-weight: 700; font-size: 1em;">Bon couplé à CMU</h6>
                                        <div style="background: white; display: inline-block; padding: 0.6em 1.5em; border-radius: 8px; margin-top: 0.5em; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                            <span style="color: #1e40af; font-size: 0.85em; font-weight: 600; margin-right: 0.5em;">Taux appliqué :</span>
                                            <span style="color: #1e3a8a; font-size: 1.3em; font-weight: 800;">30 %</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab_bon_simple" role="tabpanel">
                            <div style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); padding: 1.5em 2em; border-radius: 12px; border-left: 5px solid #667eea; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);">
                                <div style="display: flex; align-items: center; gap: 1.2em;">
                                    <div style="background: #667eea; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                                        <i class="ti ti-file-check" style="font-size: 1.8em; color: white;"></i>
                                    </div>
                                    <div>
                                        <h6 style="margin: 0 0 0.3em 0; color: #3730a3; font-weight: 700; font-size: 1em;">Bon non couplé (BON SIMPLE)</h6>
                                        <div style="background: white; display: inline-block; padding: 0.6em 1.5em; border-radius: 8px; margin-top: 0.5em; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                            <span style="color: #4338ca; font-size: 0.85em; font-weight: 600; margin-right: 0.5em;">Taux SOGEMAD :</span>
                                            <span style="color: #3730a3; font-size: 1.3em; font-weight: 800;">{{@$taux_preferentiel}} %</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card modern-card-prescription infos_confort" style="overflow: hidden;">
                    <div class="card-header" style="background-color:#667eea ; padding: 1.8em 2em; border-bottom: 3px solid #667eea;">
                        <div style="display: flex; align-items: center; gap: 1em; margin-bottom: 1.5em;">
                            <div style="background: white; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                                <i class="ti ti-credit-card" style="font-size: 1.8em; color: #f093fb;"></i>
                            </div>
                            <div>
                                <h5 style="color: white; margin: 0; font-weight: 700; font-size: 1.15em;">Informations SOGEMAD CONFORT</h5>
                                <small style="color: rgba(255,255,255,0.95); font-size: 0.9em;">Veuillez renseigner les informations du bon confort</small>
                            </div>
                        </div>

                        <div style="background: white; padding: 2em; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div style="position: relative;">
                                        <label style="display: flex; align-items: center; gap: 0.5em; color: #374151; font-weight: 600; font-size: 0.95em; margin-bottom: 0.8em;">
                                            <i class="ti ti-receipt" style="color: #f093fb; font-size: 1.2em;"></i>
                                            <span>Numéro bon confort <span style="color: #ef4444;">*</span></span>
                                        </label>
                                        <div style="position: relative;">
                                            <input type="text" class="form-control" value="" id='numbon_confort' maxlength="8" onkeypress="return activate_number(event);" style="border: 2px solid #e5e7eb; border-radius: 10px; padding: 0.9em 1em 0.9em 3em; font-weight: 600; font-size: 1em; color: #1e293b; transition: all 0.3s ease;" placeholder="7 chiffres">
                                            <i class="ti ti-hash" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1.2em;"></i>
                                        </div>
                                        <small style="color: #6b7280; font-size: 0.85em; margin-top: 0.4em; display: block;">
                                            <i class="ti ti-info-circle" style="font-size: 1em;"></i> Saisissez exactement 7 ou 8 chiffres
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div style="position: relative;">
                                        <label style="display: flex; align-items: center; gap: 0.5em; color: #374151; font-weight: 600; font-size: 0.95em; margin-bottom: 0.8em;">
                                            <i class="ti ti-id-badge-2" style="color: #f093fb; font-size: 1.2em;"></i>
                                            <span>Numéro carte confort</span>
                                        </label>
                                        <div style="position: relative;">
                                            <input type="text" class="form-control" value="" id='carte_confort' maxlength="7" onkeypress="return activate_number(event);" style="border: 2px solid #e5e7eb; border-radius: 10px; padding: 0.9em 1em 0.9em 3em; font-weight: 600; font-size: 1em; color: #1e293b; transition: all 0.3s ease;" placeholder="7 chiffres">
                                            <i class="ti ti-credit-card" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1.2em;"></i>
                                        </div>
                                        <small style="color: #6b7280; font-size: 0.85em; margin-top: 0.4em; display: block;">
                                            <i class="ti ti-info-circle" style="font-size: 1em;"></i> Numéro figurant sur la carte
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="verifier_bon_confort" style="margin-top: 1.5em; text-align: center;">
                            <button type="button" onclick="verifierBonConfort();" class="btn" style="background: white; color: #f093fb; border: 2px solid white; padding: 1em 2.5em; border-radius: 12px; font-weight: 700; font-size: 1em; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); display: inline-flex; align-items: center; gap: 0.8em;">
                                <i class="ti ti-search" style="font-size: 1.3em;"></i>
                                <span>Vérifier les informations confort</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card modern-card-prescription" id='section_products' style="overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.5em 2em;">
                    <div style="display: flex; align-items: center; gap: 1em;">
                        <i class="ti ti-pill" style="font-size: 1.8em; color: white;"></i>
                        <div>
                            <h5 style="color: white; margin: 0; font-weight: 700; font-size: 1.15em;">Sélection des médicaments</h5>
                            <small style="color: rgba(255,255,255,0.9); font-size: 0.9em;">Veuillez renseigner les détails de chaque produit</small>
                        </div>
                    </div>
                </div>
                <div class="card-body" style="padding: 0;">
                     @if(!empty($infos_detailmedics[0]))
                        <table class="table table-modern" id="produits_info_table" style="margin: 0;">
                            <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <tr>
                                    <th style="width:12%; min-width:90px; text-align: center; font-weight: 600; color: white; padding: 1.2em 0.5em; border: none; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.5px;">Dénomination</th>
                                    <th style="width:7%; min-width:60px; text-align: center; font-weight: 600; color: white; padding: 1.2em 0.5em; border: none; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.5px;">Prix Unit.</th>
                                    <th style="width:6%; min-width:50px; text-align: center; font-weight: 600; color: white; padding: 1.2em 0.5em; border: none; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.5px;">Qté</th>
                                    <th class="td_taux_mugefci" style="width:6%; min-width:50px; text-align: center; font-weight: 600; color: white; padding: 1.2em 0.5em; border: none; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.5px;">Taux %</th>
                                    <th style="width:69%; text-align: center; font-weight: 600; color: white; padding: 1.2em 1em; border: none; text-transform: uppercase; font-size: 0.95em; letter-spacing: 0.5px;">Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php $i = 1; $j = 0 ; @endphp
                            @foreach(@$infos_detailmedics as $value)
                                <tr id="row_{{$i}}" style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="width:22%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select style="width:12%;" id="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="select2 form-select form-select-lg" data-allow-clear="true" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 500;"><option value="">Selectionnez le medicament</option>
                                        @if($value->pr_code)
                                            @php
                                                $medicamentSelectionne = collect($medicaments)->firstWhere('pr_code', $value->pr_code);
                                            @endphp
                                            @if($medicamentSelectionne)
                                                <option value="{{ $medicamentSelectionne->pr_code }}" selected>{{ $medicamentSelectionne->pr_nom }}</option>
                                            @endif
                                        @endif
                                        </select>
                                    </td>
                                    <td  padding: 1.2em 1em; vertical-align: middle;">
                                        <input style="width:10%; type="text" id="pu_{{$i}}" value="{{ $value->prixuni ?? '' }}" class="form-control" maxlength="10" onkeypress="return activate_number(event);" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;" placeholder="0">
                                    </td>
                                    <td  padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="qte_{{$i}}" class="form-select" style="width:10%; border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;">
                                        @if($value->qteserv == 1)
                                        <option value="1" selected>1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                    @elseif($value->qteserv == 2)
                                        <option value="1">1</option>
                                        <option value="2" selected>2</option>
                                        <option value="3">3</option>
                                    @elseif($value->qteserv == 3)
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3" selected>3</option>
                                    @endif
                                        </select>
                                        <input type="hidden" id="qtecache_{{$i}}" value="{{$value->qteserv}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci" style="width:10%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="taux_{{$i}}" class="form-select" onchange="calcule_montant_avec_taux();" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;">
                                            <option value="20" @if($value->taux == 20) selected @endif>20</option>
                                        <option value="30" @if($value->taux == 30) selected @endif>30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_{{$i}}" value="{{$value->taux}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td style="width:15%; padding: 1.2em 1em; vertical-align: middle;">
                                        <input type="text" id="sous_total_{{$i}}" value="{{ $value->sous_total ?? '' }}" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled style="background: #f3f4f6; border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 700; font-size: 1.1em; text-align: right; color: #667eea;">
                                    </td>
                                </tr>
                                 @php $i++ ; $j++; @endphp
                               @endforeach
                               @if (($i-1 == 1) && ($prescription_en_ligne == 'non'))
                               @php $i = 2; @endphp
                                    @for ($i = 2; $i < 4; $i++)
                                <tr id="row_{{$i}}" style="border-bottom: 1px solid #e5e7eb; background: #fafbfc;">
                                    <td style="width:22%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="select2 form-select form-select-lg" data-allow-clear="true" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 500;">
                                            <option value="">Sélectionnez le médicament</option>
                                        </select>
                                    </td>
                                    <td style="width:15%; padding: 1.2em 1em; vertical-align: middle;">
                                        <input type="text" id="pu_{{$i}}" value="" class="form-control" maxlength="7" onkeypress="return activate_number(event);" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;" placeholder="0">
                                    </td>
                                    <td style="width:10%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="qte_{{$i}}" class="form-select" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;">
                                            @if($value->qteserv == 1)
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 2)
        <option value="1">1</option>
        <option value="2" selected>2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 3)
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3" selected>3</option>
    @endif
                                        </select>
                                        <input type="hidden" id="qtecache_{{$i}}" value="{{$value->qteserv}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci" style="width:10%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="taux_{{$i}}" class="form-select" onchange="calcule_montant_avec_taux();" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;">
                                            <option value="20" @if($value->taux == 20) selected @endif>20</option>
                                        <option value="30" @if($value->taux == 30) selected @endif>30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_{{$i}}" value="{{$value->taux}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                    <td style="padding: 1.2em 1em; vertical-align: middle;">
                                        <input type="text" id="sous_total_{{$i}}" value="" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled style="background: #f3f4f6; border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 700; font-size: 1.1em; text-align: right; color: #667eea;">
                                    </td>
                                </tr>
                                @endfor
                               @elseif (($i-1 == 2 ) && ($prescription_en_ligne == 'non'))
                                <tr id="row_3" style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="width:40%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="pr_code_3" onchange="verificationMedicament(3);" class="select2 form-select form-select-lg" data-allow-clear="true" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 500;">
                                            <option value="">Sélectionnez le médicament</option>
                                        </select>
                                    </td>
                                    <td style="width:15%; padding: 1.2em 1em; vertical-align: middle;">
                                        <input type="text" id="pu_3" class="form-control" maxlength="7" onkeypress="return activate_number(event);" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;" placeholder="0">
                                    </td>
                                    <td style="width:10%; padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="qte_{{$i}}" class="form-select" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;">
                                           @if($value->qteserv == 1)
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 2)
        <option value="1">1</option>
        <option value="2" selected>2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 3)
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3" selected>3</option>
    @endif
                                        </select>
                                        <input type="hidden" id="qtecache_{{$i}}" value="{{$value->qteserv}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci" style="padding: 1.2em 1em; vertical-align: middle;">
                                        <select id="taux_{{$i}}" class="form-select" onchange="calcule_montant_avec_taux();" style="border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 600; font-size: 1em; text-align: center; color: #374151;">
                                            <option value="20" @if($value->taux == 20) selected @endif>20</option>
                                        <option value="30" @if($value->taux == 30) selected @endif>30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_{{$i}}" value="{{$value->taux}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                    <td style="padding: 1.2em 1em; vertical-align: middle;">
                                        <input type="text" id="sous_total_3" class="form-control" maxlength="7" onkeypress="return activate_number(event);" disabled style="background: #f3f4f6; border: 2px solid #e5e7eb; border-radius: 10px; font-weight: 700; font-size: 1.1em; text-align: right; color: #667eea;">
                                    </td>
                                </tr>
                                 @endif
                            </tbody>
                        </table>
                        @else
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:12%; min-width:90px; text-align: center; font-weight: bold;">Dénomination</th>
                                    <th style="width:7%; min-width:60px; text-align: center; font-weight: bold;">PU</th>
                                    <th style="width:6%; min-width:50px; text-align: center; font-weight: bold;">Qté</th>
                                    <th class="td_taux_mugefci" style="width:6%; min-width:50px; text-align: center; font-weight: bold;">Taux</th>
                                    <th style="width:69%; text-align: center; font-weight: bold;">Montant</th>
                                </tr>
                            </thead>
                            <tbody>

                               <tr id="row_1">
                                    <td>
                                        <select id="pr_code_1" name="pr_code_1" onchange="verificationMedicament(1);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_1" style="color:black; font-weight:bold; font-size:12;" class="form-control" maxlength="10" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                    <select id="qte_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;">
    @if($value->qteserv == 1)
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 2)
        <option value="1">1</option>
        <option value="2" selected>2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 3)
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3" selected>3</option>
    @endif
</select>
<input type="hidden" id="qtecache_{{$i}}" value="{{$value->qteserv}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                    <select id="taux_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                        <option value="20" @if($value->taux == 20) selected @endif>20</option>
                                        <option value="30" @if($value->taux == 30) selected @endif>30</option>

                                    </select>
                                    <input type="hidden" id="tauxcache_{{$i}}" value="{{$value->taux}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                    <td>
                                        <input type="text" id="sous_total_1" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                                <tr id="row_2">
                                    <td>
                                        <select id="pr_code_2" onchange="verificationMedicament(2);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_2" style="color:black; font-weight:bold; font-size:12;" class="form-control" maxlength="7" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                    <select id="qte_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;">
    @if($value->qteserv == 1)
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 2)
        <option value="1">1</option>
        <option value="2" selected>2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 3)
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3" selected>3</option>
    @endif
</select>
<input type="hidden" id="qtecache_{{$i}}" value="{{$value->qteserv}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                    <select id="taux_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                        <option value="20" @if($value->taux == 20) selected @endif>20</option>
                                        <option value="30" @if($value->taux == 30) selected @endif>30</option>

                                    </select>
                                    <input type="hidden" id="tauxcache_{{$i}}" value="{{$value->taux}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                    <td>
                                        <input type="text" id="sous_total_2" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                                <tr id="row_3">
                                    <td>
                                        <select id="pr_code_3" onchange="verificationMedicament(3);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_3" style="color:black; font-weight:bold; font-size:20;" class="form-control" maxlength="7" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                    <select id="qte_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;">
    @if($value->qteserv == 1)
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 2)
        <option value="1">1</option>
        <option value="2" selected>2</option>
        <option value="3">3</option>
    @elseif($value->qteserv == 3)
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3" selected>3</option>
    @endif
</select>
<input type="hidden" id="qtecache_{{$i}}" value="{{$value->qteserv}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                    <select id="taux_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                        <option value="20" @if($value->taux == 20) selected @endif>20</option>
                                        <option value="30" @if($value->taux == 30) selected @endif>30</option>

                                    </select>
                                    <input type="hidden" id="tauxcache_{{$i}}" value="{{$value->taux}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                    <td>
                                        <input type="text" id="sous_total_3" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="7" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    @endif
                    <div class="row" style="padding: 2em; background: linear-gradient(to right, #f8fafc 0%, #e5e7eb 100%); border-top: 3px solid #667eea;">
                        <div class="col-md-7 mb-md-0 mb-3 d-flex align-items-center">
                            <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 1em 1.5em; border-radius: 12px; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.25); display: flex; align-items: center; gap: 1em;">
                                <i class="ti ti-alert-circle" style="font-size: 1.8em; color: white;"></i>
                                <div>
                                    <div style="color: white; font-weight: 700; font-size: 1.05em; margin-bottom: 0.2em;">Plafond de garantie</div>
                                    <div style="color: rgba(255,255,255,0.95); font-size: 1.2em; font-weight: 800;">30 000 FCFA</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div style="background: white; padding: 1.5em; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                                <div class="mb-3 d-flex align-items-center justify-content-between" style="padding-bottom: 0.8em; border-bottom: 2px solid #e5e7eb;">
                                    <label style="font-weight: 600; color: #374151; font-size: 0.95em; margin: 0;">Montant total</label>
                                    <input class="form-control" type="text" id="montant_total" name="montant_total" disabled autocomplete="off" style="width: 45%; background: #f3f4f6; border: 2px solid #e5e7eb; border-radius: 8px; color: #667eea; font-weight: 700; font-size: 1.1em; text-align: right; padding: 0.5em 0.8em;" />
                                </div>
                                <div class="mb-3 d-flex align-items-center justify-content-between ticket_moderateur" style="padding-bottom: 0.8em; border-bottom: 2px solid #e5e7eb;">
                                    <label id="zone_montant_1" style="font-weight: 600; color: #374151; font-size: 0.95em; margin: 0;">Part Assuré</label>
                                    <input class="form-control" id="part_assure" name="part_assure" disabled autocomplete="off" style="width: 45%; background: #fef3c7; border: 2px solid #fbbf24; border-radius: 8px; color: #f59e0b; font-weight: 700; font-size: 1.1em; text-align: right; padding: 0.5em 0.8em;" />
                                </div>
                                <div class="mb-3 d-flex align-items-center justify-content-between" style="padding-bottom: 0.8em; border-bottom: 2px solid #e5e7eb;">
                                    <label id="zone_montant_2" style="font-weight: 600; color: #374151; font-size: 0.95em; margin: 0;">Part SOGEMAD</label>
                                    <input class="form-control" type="text" id="part_sogemad" name="part_sogemad" disabled autocomplete="off" style="width: 45%; background: #dcfce7; border: 2px solid #10b981; border-radius: 8px; color: #059669; font-weight: 700; font-size: 1.1em; text-align: right; padding: 0.5em 0.8em;" />
                                </div>
                                <div class="d-flex align-items-center justify-content-between infos_confort">
                                    <label id="zone_montant_3" style="font-weight: 600; color: #374151; font-size: 0.95em; margin: 0;">Part Confort</label>
                                    <input class="form-control" type="text" id="part_confort" name="part_confort" disabled autocomplete="off" style="width: 45%; background: #ede9fe; border: 2px solid #a78bfa; border-radius: 8px; color: #7c3aed; font-weight: 700; font-size: 1.1em; text-align: right; padding: 0.5em 0.8em;"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<div class="col-xl-12 presc-margin">
                <input type="hidden" id="taux_complementaire" class="form-control" value="{{ $taux_complementaire }}" disabled/>
                <input type="hidden" id="taux_preferentiel" class="form-control"  value="{{ $taux_preferentiel }}" disabled/>
                <input type="hidden" id="matricule" class="form-control"  value="{{ $matricule }}" disabled/>
                <input type="hidden" id="bon_autorise" class="form-control" value="{{ $bon_autorise }}" disabled/>
                <input type="hidden" id="codePresta" class="form-control" value="{{ $codePresta }}" disabled/>
                <input type="hidden" id="codeCompagine" class="form-control" value="{{ $codcomp }}" disabled/>
                <input type="hidden" id="police" class="form-control" value="{{ $polrempl }}" disabled/>
                <input type="hidden" id="bon_complementaire" class="form-control"  value="{{ $complementaire }}" disabled/>
                <input type="hidden" id="numeroBon" class="form-control"  value="" disabled/>
                <input type="hidden" id="taux_couverture" class="form-control"  value="{{ $taux }}" disabled/>
                <input type="hidden" id="type_de_complementarite" class="form-control"  value="" disabled/>
                <input type="hidden" id="type_bon" class="form-control"  value="{{ $type_bon }}" disabled/><!-- 0 : Bon non complementaire 1 : Bon complémentaire 2 : Bon complementaire à confort 3 : Bon complementaire à CMU -->
                <input type="hidden" id="choix" class="form-control"  value="update_vente" disabled/>
                <input type="hidden" id="numfamille" class="form-control" value="{{ $numfamille }}" disabled>
                <input type="hidden" id="bonManuel" class="form-control" value="{{ $bonManuel }}" disabled>
                <input type="hidden" id="affection_bi" class="form-control" value="" disabled>
                <input type="hidden" id="affection_bm" class="form-control" value="" disabled>
                <input type="hidden" id="sans_affection" class="form-control" value="{{ $sans_affection }}" disabled>
                <input type="hidden" id="prescription_en_ligne" class="form-control" value="{{ $prescription_en_ligne }}" disabled>
                <input type="hidden" id="taux_confort" class="form-control" value="" disabled>
                <input type="hidden" id="codeTypeBon" class="form-control" value="{{ $codeTypeBon }}" disabled>
                <input type="hidden" id="confort_externe" class="form-control" value="{{ $confort_externe }}" disabled>
            </div>
            <div class="card modern-card-prescription" id="section_save">
                <div class="card-body">
                    <div style="text-align: center;">
                <button onclick="saveVentePharmacie();" type="button" class="btn btn-modern-success" id="update_bon"><i class="ti ti-file me-1"></i> Mettre à jour le bon</button>

                    </div>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-1">
            <!-- Customer-detail Card -->
            <div class="card modern-card-prescription">
            <div class="card-body" style="padding: 0;">
                <div class="customer-avatar-section" style="text-align: center; padding: 2em; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 16px 16px 0 0; border-bottom: 3px solid #0ea5e9;">
                <div class="d-flex align-items-center flex-column">
                    <div style="position: relative; margin-bottom: 1em;">
                        <img class="img-fluid rounded" src="{{$image_link}}" height="130px" width="180px" alt="Photo assuré" style="border-radius: 16px; border: 4px solid white; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);" />
                        <div style="position: absolute; bottom: -10px; right: -10px; background: #0ea5e9; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid white; box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);">
                            <i class="ti ti-user-check" style="color: white; font-size: 1.2em;"></i>
                        </div>
                    </div>
                    <div class="customer-info text-center">
                        <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); display: inline-block; padding: 0.4em 1.2em; border-radius: 20px; margin-bottom: 0.5em; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                            <span style="color: white; font-weight: 700; font-size: 1em; letter-spacing: 0.5px;">{{@$matricule}}</span>
                        </div>
                        <h5 style="margin: 0.5em 0 0 0; font-weight: 700; color: #1e293b; font-size: 1.15em; line-height: 1.4;">{{@$nomPat}}</h5>
                    </div>
                </div>
                </div>

                <div style="background: white; padding: 1.5em 2em;">
                    <div style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); padding: 1.2em; border-radius: 12px; margin-bottom: 1.5em; display: flex; align-items: center; gap: 1em; border: 2px solid #a78bfa;">
                        <div style="background: #7c3aed; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3); flex-shrink: 0;">
                            <span style="color: white; font-size: 1.5em; font-weight: 800;">%</span>
                        </div>
                        <div>
                            <p style="margin: 0; color: #6b7280; font-size: 0.9em; font-weight: 500;">Taux de base</p>
                            <p style="margin: 0; color: #1e293b; font-size: 1.5em; font-weight: 800;">{{@$taux_preferentiel}} %</p>
                        </div>
                    </div>

                    <div style="border-top: 2px solid #e5e7eb; padding-top: 1.5em;">
                        <div style="display: flex; align-items: center; gap: 0.5em; margin-bottom: 1.2em;">
                            <i class="ti ti-info-circle" style="color: #667eea; font-size: 1.2em;"></i>
                            <h6 style="margin: 0; color: #6b7280; font-size: 0.85em; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Autres informations</h6>
                        </div>
                        <ul class="list-unstyled" style="margin: 0;">
                            <li style="padding: 0.8em 0; border-bottom: 1px solid #f1f5f9; display: flex; align-items: start; gap: 0.8em;">
                                <i class="ti ti-building-hospital" style="color: #667eea; font-size: 1.1em; margin-top: 2px;"></i>
                                <div style="flex: 1;">
                                    <div style="color: #6b7280; font-size: 0.85em; font-weight: 500; margin-bottom: 0.2em;">Centre de santé</div>
                                    <div style="color: #1e293b; font-weight: 600; font-size: 0.95em;">{{@$centre}}</div>
                                </div>
                            </li>
                            <li style="padding: 0.8em 0; border-bottom: 1px solid #f1f5f9; display: flex; align-items: start; gap: 0.8em;">
                                <i class="ti ti-user-star" style="color: #667eea; font-size: 1.1em; margin-top: 2px;"></i>
                                <div style="flex: 1;">
                                    <div style="color: #6b7280; font-size: 0.85em; font-weight: 500; margin-bottom: 0.2em;">Assuré(e) principale</div>
                                    <div style="color: #1e293b; font-weight: 600; font-size: 0.95em;">{{@$assuP}}</div>
                                </div>
                            </li>
                            <li style="padding: 0.8em 0; border-bottom: 1px solid #f1f5f9; display: flex; align-items: start; gap: 0.8em;">
                                <i class="ti ti-briefcase" style="color: #667eea; font-size: 1.1em; margin-top: 2px;"></i>
                                <div style="flex: 1;">
                                    <div style="color: #6b7280; font-size: 0.85em; font-weight: 500; margin-bottom: 0.2em;">Souscripteur</div>
                                    <div style="color: #1e293b; font-weight: 600; font-size: 0.95em;">{{@$souscr}}</div>
                                </div>
                            </li>
                            <li style="padding: 0.8em 0; border-bottom: 1px solid #f1f5f9; display: flex; align-items: start; gap: 0.8em;">
                                <i class="ti ti-package" style="color: #667eea; font-size: 1.1em; margin-top: 2px;"></i>
                                <div style="flex: 1;">
                                    <div style="color: #6b7280; font-size: 0.85em; font-weight: 500; margin-bottom: 0.2em;">Produit</div>
                                    <div style="color: #1e293b; font-weight: 600; font-size: 0.95em;">{{@$produi}}</div>
                                </div>
                            </li>
                            <li style="padding: 0.8em 0; display: flex; align-items: start; gap: 0.8em;">
                                <i class="ti ti-user" style="color: #667eea; font-size: 1.1em; margin-top: 2px;"></i>
                                <div style="flex: 1;">
                                    <div style="color: #6b7280; font-size: 0.85em; font-weight: 500; margin-bottom: 0.2em;">Nom du patient</div>
                                    <div style="color: #1e293b; font-weight: 600; font-size: 0.95em;">{{@$nomPat}}</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            </div>
            <!-- /Customer-detail Card -->
            <!-- Plan Card -->

            <div class="card help-card-modern">
            <div class="card-body">
                <div class="row justify-content-between mb-3">
                <div class="col-md-12 col-lg-7 col-xl-12 col-xxl-7 text-center text-lg-start text-xl-center text-xxl-start order-1  order-lg-0 order-xl-1 order-xxl-0">
                    <h4 class="card-title text-white text-nowrap">Besoin d'aide ?</h4>
                    <p class="card-text text-white">Si vous avez besoin d'aide, veuillez nous contacter.</p>
                </div>
                <span class="col-md-12 col-lg-5 col-xl-12 col-xxl-5 text-center mx-auto mx-md-0 mb-2"><img src="thm/img/img_telephone.png" class="w-px-75 m-2" alt="3dRocket"></span>
                </div>
                <button class="btn btn-light text-primary w-100 fw-medium shadow-md" data-bs-target="#enableOTP" data-bs-toggle="modal" style="border-radius: 12px; font-weight: 600;"><i class="ti ti-phone me-2"></i> Nous contacter</button>
            </div>
            </div>

            <!-- /Plan Card -->
        </div>
        <!--/ Customer Sidebar -->
    </div>
</div>
<input type="hidden" id="bon_manuel" class="form-control" value="{{ $bonManuel }}" disabled>

<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>
<div id='div_retour_envoi'></div>
<div id='div_loader_enregistrement'></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
// Configuration Select2 avec chargement dynamique pour optimisation des performances
$(document).ready(function() {
    // Récupération des données des médicaments
    var medicamentsData = JSON.parse($('#medicaments_data').val() || '[]');

    // Configuration pour tous les select de médicaments
    $('select[id^="pr_code_"]').each(function() {
        var $select = $(this);
        var selectedValue = $select.find('option:selected').val();

        $select.select2({
            placeholder: 'Tapez pour rechercher un médicament...',
            allowClear: true,
            minimumInputLength: 2,
            language: {
                inputTooShort: function() {
                    return 'Saisissez au moins 2 caractères';
                },
                searching: function() {
                    return 'Recherche en cours...';
                },
                noResults: function() {
                    return 'Aucun médicament trouvé';
                }
            },
            ajax: {
                delay: 300,
                transport: function(params, success, failure) {
                    // Recherche locale dans les données
                    var searchTerm = (params.data.term || '').toLowerCase();

                    if (searchTerm.length < 2) {
                        success({ results: [] });
                        return;
                    }

                    // Filtrage des médicaments
                    var filteredResults = medicamentsData
                        .filter(function(med) {
                            return med.pr_nom.toLowerCase().indexOf(searchTerm) !== -1;
                        })
                        .slice(0, 20) // Limite à 20 résultats
                        .map(function(med) {
                            return {
                                id: med.pr_code,
                                text: med.pr_nom
                            };
                        });

                    success({ results: filteredResults });
                },
                processResults: function(data) {
                    return {
                        results: data.results
                    };
                }
            }
        });

        // Recharger la valeur sélectionnée si elle existe
        if (selectedValue && selectedValue !== '') {
            var selectedMed = medicamentsData.find(function(med) {
                return med.pr_code == selectedValue;
            });
            if (selectedMed) {
                var option = new Option(selectedMed.pr_nom, selectedMed.pr_code, true, true);
                $select.append(option).trigger('change');
            }
        }
    });
});
</script>

<script>
$(document).ready(function () {
    // Correction : activer la première tab et la première tab-pane au chargement
    $('.nav-tabs .nav-link').first().addClass('active');
    $('.tab-content .tab-pane').first().addClass('show active');
    $('#div_codpresta').hide();
    $('#bon_complementaire').val(0);
    $('#numeroBon').val($('#numbon').val());
    $('#section_save').hide();

    // Détection du bon manuel
    if ($('#bonManuel').val() == 'oui' || $('#bon_manuel').val() == 'oui') {
        // Adapter l'affichage pour un bon manuel
        // Par exemple, masquer les sections inutiles ou afficher un message spécifique
        $('.confort_interne').hide();
        $('#special_confort').hide();
        $('#infos_affections').hide();
        // Afficher directement la section produits
        $('#section_products').show('80');
        // Afficher le bouton de sauvegarde
        $('#section_save').show('80');
        // Vous pouvez aussi afficher un message d'information
        Toast.fire({
            icon: 'info',
            title: '<font style="font-size: 10pt; color: #073460">Vous traitez un bon manuel. Veuillez saisir les informations du bon papier.</font>'
        });
        // Adapter la logique de calcul si besoin
        // Par exemple, forcer le taux à 100% ou désactiver certains contrôles
        $('#taux_couverture').val(100);
        $('#type_de_complementarite').val('');
        $('#type_bon').val(0);
        // Désactiver les sélections complémentaires
        $('.nav-tabs').hide();
    }
});


const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
</script>
<script>
// function applique_taux_mugefci()
// {
//     var taux_applique_mugefci = $('#taux_applique_mugefci').val();
//     if(taux_applique_mugefci == '0')
//     {
//         Toast.fire({
//                     icon: 'error',
//                     title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le taux appliqué par la MUGEFCI svp.</font>'
//                 });
//         $('#taux_applique_mugefci').focus();
//         $('#libelle_taux_sogemad').html('');
//         $('#section_products').hide('80');
//         $('#section_save').hide('80');
//         return;
//     }else
//     {
//         $('#section_products').hide('80');
//         // $('#libelle_taux_sogemad').html('<span style="width: 100%; font-size: 16pt;" class="badge bg-success">Le taux garanti par SOGEMAD est donc ' + taux_applique_mugefci + '%.</span>');

//         $('#taux_couverture').val(taux_applique_mugefci);
//         $('#type_de_complementarite').val('MUGEFCI');

//         $('#bon_complementaire').val(1);

//         var taux_mugefci = parseInt(100) - parseInt(taux_applique_mugefci);
//         var taux_sogemad = parseInt(taux_applique_mugefci);

//         $('#zone_montant_1').text("Part MUGEFCI "+taux_mugefci+'%');

//         $('#zone_montant_2').text("Part SOGEMAD "+taux_sogemad+'%');

//         $('#type_bon').val(1);

//         $('.infos_confort').hide();

//         $('#infos_affections').hide('80'); // Ajouté pour masquer le code affection

//         $('#section_products').show('80');

//         calculDesMontants();
//     }
// }

$(document).ready(function () {
    $("#complementaire_mugefci").click(function(event){
        $('.td_taux_mugefci').show('80');
        $('#section_products').hide('80');
        $('#type_de_complementarite').val('MUGEFCI');

        $('#bon_complementaire').val(1);

        $('#type_bon').val(1);

        $('.infos_confort').hide();

        $('#infos_affections').hide('80'); // Ajouté pour masquer le code affection

        $('#section_products').show('80');

        calculDesMontants('mugefci');
    });

    $("#complementaire_confort").click(function(event){
        $('.td_taux_mugefci').hide('80');

        if($('#police').val() == '1122'){

            $('#complementaire_confort').prop('aria-selected', false).removeClass("active");
            $('#tab_confort').removeClass("show active");

            $('#section_products').hide('80');

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Impossible de choisir cette option. Ce bon ne peut être couplé qu\'à un bon de la MUGEFCI ou de la CMU.</font>'
            });

            return false;
        }

        $('#infos_affections').show('80');

        $('#bon_complementaire').val(2);

        $('#type_de_complementarite').val('CONFORT');

        var code_affection_bm = $('#code_affection_bm').val();

        var code_affection_bi = $('#code_affection_bi').val();

        $('#affection_bi').val(code_affection_bi);

        $('#affection_bm').val(code_affection_bm);

        if(($('#affection_bm').val() == '') && ($('#affection_bi').val() == '')){

            $('#complementaire_confort').prop('aria-selected', false).removeClass("active");
            $('#tab_confort').removeClass("show active");
            $('#section_save').hide();

            $('#code_affection_bm').focus();

                Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) code(s) qui se trouve(nt) sur le bon avant de poursuivre.</font>'
            });
            $('#section_products').hide('80'); // Ajouté pour masquer la div après l'alerte

            return false;
        }

        Toast.fire({
            icon: 'info',
            title: '<font style="font-size: 10pt; color: #073460">Afin d\'éviter les rejets des bons de base SOGEMAD (les grands bons), veuillez vérifier si le présent bon comporte le cachet et la signature du médecin. Nous vous prions de ne pas servir le bon si ces deux informations n\'y figurent pas.</font>'
        });

        $('#etape_valide_vente').hide('80');

        $('#etape_saisie_prod').hide('80');

        $('.infos_confort').show('80');

        $('#taux_couverture').val($('#taux_preferentiel').val());

        var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
        var taux_assure = 100;
        var taux_base = parseInt($('#taux_preferentiel').val());

        $('#taux_confort').val(taux_confort);

        $('#zone_montant_1').text("Part Assuré "+taux_assure+'%');

        $('#zone_montant_2').text("Part SOGEMAD "+taux_base+'%');

        $('#zone_montant_3').text("Part SOGEMAD (Bon confort) "+taux_confort+'%');

        $('#type_bon').val(2);

        $('#etape_info_assure').hide('80');

        $('#section_products').hide('80');

        calculDesMontants();
    });

    $("#complementaire_cmu").click(function(event){

        $('.td_taux_mugefci').hide('80');
        $('#section_products').hide('80');

        $('#bon_complementaire').val(3);

        $('#type_de_complementarite').val('CMU');

        $('#taux_couverture').val(30);

        var taux_cmu = parseInt(100) - parseInt(30);
        var taux_sogemad = parseInt(30);

        $('#zone_montant_1').text("Part CMU "+taux_cmu+'%');

        $('#zone_montant_2').text("Part SOGEMAD "+taux_sogemad+'%');

        $('#type_bon').val(3);

        $('#etape_valide_vente').hide('80');

        $('#etape_saisie_prod').hide('80');

        $('#etape_info_assure').hide('80');

        $('#etape_valide_vente').show('80');

        $('#etape_saisie_prod').show('80');

        $('.infos_confort').hide();

        $('#infos_affections').hide();

        $('#section_products').show('80');

        calculDesMontants();

    });

    $("#non_complementaire").click(function(event){
        $('.td_taux_mugefci').hide('80');
        if($('#police').val() == '1122'){

            $('#non_complementaire').prop('aria-selected', false).removeClass("active");
            $('#tab_bon_simple').removeClass("show active");
            $('#section_products').hide('80');
            $('#section_save').hide();

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Impossible de choisir cette option. Ce bon ne peut être couplé qu\'à un bon de la MUGEFCI ou de la CMU.</font>'
            });

            return false;
        }

        $('#infos_affections').show('80');

        $('#section_products').hide('80');

        $('#bon_complementaire').val(0);

        $('#type_de_complementarite').val('');

        var code_affection_bm = $('#code_affection_bm').val();

        var code_affection_bi = $('#code_affection_bi').val();

        $('#affection_bi').val(code_affection_bi);

        $('#affection_bm').val(code_affection_bm);


        // Empêche le toast d'erreur en boucle
        if(($('#affection_bm').val() == '') && ($('#affection_bi').val() == '')){
            // Désactive le bouton, affiche le toast une seule fois
            $("#btn_valider_bon, #btn_valider_bon2").prop('disabled', true);
            if (!window.toastAffectionShown) {
                window.toastAffectionShown = true;
                $('#non_complementaire').prop('aria-selected', false).removeClass("active");
                $('#tab_bon_simple').removeClass("show active");
                $('#section_products').hide('80');
                $('#section_save').hide();
                $('#code_affection_bm').focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) code(s) qui se trouve(nt) sur le bon avant de poursuivre.</font>'
                });
            }
            return false;
        } else {
            window.toastAffectionShown = false;
            $("#btn_valider_bon, #btn_valider_bon2").prop('disabled', false);
        }

        Toast.fire({
            icon: 'info',
            title: '<font style="font-size: 10pt; color: #073460">Afin d\'éviter les rejets des bons non complémentaires à la MUGEFCI ou la CMU, veuillez vérifier si le présent bon comporte le cachet et la signature du médecin. Nous vous prions de ne pas servir le bon si ces deux informations n\'y figurent pas.</font>'
        });


        $('#type_bon').val(0);

        $('#taux_couverture').val($('#taux_preferentiel').val());

        var taux_assure= parseInt(100) - parseInt($('#taux_preferentiel').val());
        var taux_sogemad = parseInt($('#taux_preferentiel').val());

        $('#zone_montant_1').text("Part Assuré "+taux_assure+'%');

        $('#zone_montant_2').text("Part SOGEMAD "+taux_sogemad+'%');

        $('#etape_valide_vente').hide('80');

        $('#etape_saisie_prod').hide('80');

        $('#etape_info_assure').hide('80');

        $('#etape_valide_vente').show('80');

        $('#etape_saisie_prod').show('80');

        $('.infos_confort').hide();

        $('#section_products').show('80');

        calculDesMontants();
    });
});
</script>
<script>

    function autoriser_suivant(autorise)
    {
        if(autorise == 'oui')
        {
            $('.a_cacher_si_bon_informatise').show(80);
            $('#a_cacher_apres_choix').hide(80);
            $('#div_suivant_oui').hide(80);
            $('#div_suivant_non').show(80);
        }
        else
        {
            $('.a_cacher_si_bon_informatise').hide(80);
            $('#a_cacher_apres_choix').show(80);
            $('#div_suivant_oui').show(80);
            $('#div_suivant_non').hide(80);
            Toast.fire({
                icon: 'error',
                title: 'Les informations affichées doivent être les mêmes que celles sur l\'ordonnance physique.'
            });
        }
    }

    function calcule_montant_avec_taux()
    {
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    }

    $("#qte_1").change(function(){

        if($("#qte_1").val() > $("#qtecache_1").val()){
            if($("#prescription_en_ligne").val() == 'non'){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder 3.</font>'
                });
            }else{
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_1").val()+'.</font>'
                });
            }
            $("#qte_1").val($("#qtecache_1").val()) ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
        }

        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#qte_2").change(function(){
        if($("#qte_2").val() > $("#qtecache_2").val()){
            if($("#prescription_en_ligne").val() == 'non'){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder 3.</font>'
                });
            }else{
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_2").val()+'.</font>'
                });
            }

            $("#qte_2").val($("#qtecache_2").val()) ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            $("#qte_2").val(0) ;
        }

        if($("#pr_code_2").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
        }

        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#qte_3").change(function(){
        if($("#qte_3").val() > $("#qtecache_3").val()){
            if($("#prescription_en_ligne").val() == 'non'){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder 3.</font>'
                });
            }else{
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La quantité ne peut pas excéder '+$("#qtecache_3").val()+'.</font>'
                });
            }
            $("#qte_3").val($("#qtecache_3").val()) ;
        }

        if($("#pr_code_1").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 1 avant de poursuivre.</font>'
            });
            $("#qte_1").val(0) ;
            $("#qte_3").val(0) ;
        }

        if($("#pr_code_2").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 2 avant de poursuivre.</font>'
            });
            $("#qte_2").val(0) ;
            $("#qte_3").val(0) ;
        }

        if($("#pr_code_3").val() == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le produit de la ligne 3 avant de poursuivre.</font>'
            });
            $("#qte_3").val(0) ;
        }

        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#pu_1").change(function(){
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#pu_1").keyup(function(){
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#pu_2").change(function(){
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#pu_2").keyup(function(){
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#pu_3").change(function(){
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    $("#pu_3").keyup(function(){
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    });

    if(($("#qte_1").val() == 0) || ($("#qte_1").val() == "") || ($("#qte_2").val() == 0) || ($("#qte_2").val() == "") || ($("#qte_3").val() == 0) || ($("#qte_3").val() == "")) {
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    }

    if(($("#pu_1").val() == 0) || ($("#pu_1").val() == "") || ($("#pu_2").val() == 0) || ($("#pu_2").val() == "") || ($("#pu_3").val() == 0) || ($("#pu_3").val() == "")) {
        if($('#type_de_complementarite').val() == 'MUGEFCI')
        {
            calculDesMontants('mugefci');
        }else
        {
            calculDesMontants();
        }
    }


    function calculDesMontants(param)
    {
        if ($('#bonManuel').val() == 'oui' || $('#bon_manuel').val() == 'oui') {
            // Logique spécifique au bon manuel
            $('#taux_couverture').val(100);
            $('#type_de_complementarite').val('');
            $('#type_bon').val(0);
            // ... puis le reste du calcul classique
        }
        var bonComplementaireValue = $('#bon_complementaire').val();
            if (bonComplementaireValue > 0) {
        $('#bon_complementaire').val(1);
            } else {
        $('#bon_complementaire').val(0);
            }
        var plafondParBon = 30000 ;
        // Récuperer le taux de couverture de l'assuré
        var taux_couverture = $('#taux_couverture').val();

        if(taux_couverture == ''){
            var taux_couverture = $('#taux_preferentiel').val();

            $('#taux_couverture').val(taux_couverture);
        }
        // Récuperer le nombre de ligne que comporte le tableau
        var tableProduitsLength = $("#produits_info_table tbody tr").length;
        // Déclarer et initialiser les variables
        var montantTotalGeneral = 0;
        var sousTotalDeLigne = 0 ;
        var total_brut = 0 ;
        // Faire une boucle pour récupérer le prix unitaire, la quantité et calculer le montant de chaque ligne du tableau
        for(x = 0; x < tableProduitsLength; x++)
        {
            var tr = $("#produits_info_table tbody tr")[x];
            var count = $(tr).attr('id');
            count = count.substring(4);
            var pu = Number($("#pu_"+count).val()) || 0;
            var qte = Number($("#qte_"+count).val()) || 0;
            var taux = Number($("#taux_"+count).val()) || 0;
            if(param == 'mugefci')
            {
                total_brut += Number(pu*qte);
                sousTotalDeLigne = Number(pu*qte*taux/100);
                $("#sous_total_"+count).val(sousTotalDeLigne) ;
                montantTotalGeneral = Number(montantTotalGeneral) + Number(sousTotalDeLigne);
            }else
            {
                sousTotalDeLigne = Number(pu*qte);
                $("#sous_total_"+count).val(sousTotalDeLigne) ;
                total_brut = montantTotalGeneral = Number(montantTotalGeneral) + Number(sousTotalDeLigne);
            }

        }

        $("#montant_total").val(total_brut) ;

        var valeur_taux = (100 - taux_couverture)/100 ;

        var typeDeComplementarite = $('#type_de_complementarite').val();

        if(param == 'mugefci')
        {
            sousTotalDeLigne = Number(pu*qte*taux/100);
            $("#sous_total_"+count).val(sousTotalDeLigne) ;
            // montantTotalGeneral = Number(montantTotalGeneral) + Number(sousTotalDeLigne);

            // Calcul du ticket modérarteur
            var ticket_moderateur = Number(total_brut) - Number(montantTotalGeneral);
            // Calcul de la part de l'assurance
            var part_assurance = Number(montantTotalGeneral)  ;
        }else
        {
            // Calcul du ticket modérarteur
            var ticket_moderateur = ((Number($("#montant_total").val())) * valeur_taux) ;
            // Calcul de la part de l'assurance
            var part_assurance = (Number(montantTotalGeneral) - ticket_moderateur)  ;
        }


        if(part_assurance <= plafondParBon){
            // Affecter le montant du ticket moderateur à l'input prevu pour afficher la part de l'assuré (Ticket Modérateur)
            $("#part_assure").val(ticket_moderateur);
            // Affecter le montant de la part de l'assurance à l'input prevu pour afficher la part de l'assurance (Part Assurance)
            $("#part_sogemad").val(Number(part_assurance));

            var taux_assure = parseInt(100) - parseInt($('#taux_preferentiel').val());
            var taux_base = parseInt($('#taux_preferentiel').val());
            $('#zone_montant_1').text("Part Assuré ");
            $('#zone_montant_2').text("Part SOGEMAD ");

            if(typeDeComplementarite == 'CONFORT') {
                $("#part_confort").val(ticket_moderateur);
                $("#part_assure").val(0);

                var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                var taux_assure = 100;
                var taux_base = parseInt($('#taux_preferentiel').val());

                $('#taux_confort').val(taux_confort);
                $('#zone_montant_1').text("Part Assuré "+taux_assure+'%'+"");
                $('#zone_montant_2').text("Part SOGEMAD (Bon de base) "+taux_base+'%'+"");
                $('#zone_montant_3').text("Part SOGEMAD (Bon confort) "+taux_confort+'%'+"");
            }


        }else{
            // Récuperer l'information selon laquelle une autorisation a été donnée ou pas concernant le plafond du bon
            var bon_autorise = $('#bon_autorise').val()*1;

            switch (bon_autorise) {
                    case 0:

                        var nouveau_ticket_moderateur = (part_assurance - plafondParBon) + ticket_moderateur;

                        if(typeDeComplementarite == 'CONFORT') {

                            // Affecter le montant du plafond garanti (part de l'assurance) à l'input prevu pour afficher la part de l'assurance (Part Assurance)
                            $("#part_sogemad").val(Number(plafondParBon));

                            if(nouveau_ticket_moderateur > plafondParBon){
                                var montant_bon_confort = plafondParBon ;
                                $("#part_confort").val(montant_bon_confort*1);
                                var montant_assure = (nouveau_ticket_moderateur - montant_bon_confort) ;
                                $("#part_assure").val(montant_assure*1);

                                var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                                var taux_assure = 100;
                                var taux_base = parseInt($('#taux_preferentiel').val());

                                $('#taux_confort').val(taux_confort);
                                $('#zone_montant_1').text("Part Assuré (Surplus du plafond)");
                                $('#zone_montant_2').text("Part SOGEMAD (Bon de base) plafond garanti");
                                $('#zone_montant_3').text("Part SOGEMAD (Bon confort) plafond garanti");
                            }else{
                                $("#part_confort").val(nouveau_ticket_moderateur*1);
                                $("#part_assure").val(0);

                                var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                                var taux_assure = 100;
                                var taux_base = parseInt($('#taux_preferentiel').val());

                                $('#taux_confort').val(taux_confort);
                                $('#zone_montant_1').text("Part Assuré "+taux_assure+'%'+"");
                                $('#zone_montant_2').text("Part SOGEMAD (Bon de base) plafond garanti");
                                $('#zone_montant_3').text("Part SOGEMAD (Bon confort + surplus du plafond garanti)");
                            }

                        }else{
                            var nouveau_ticket_moderateur = (part_assurance - plafondParBon) + ticket_moderateur;
                            $('#part_assure').val(nouveau_ticket_moderateur);

                            // Affecter le montant du plafond garanti (part de l'assurance) à l'input prevu pour afficher la part de l'assurance (Part Assurance)
                            $("#part_sogemad").val(Number(plafondParBon));
                            $('#taux_couverture').val($('#taux_preferentiel').val());

                            var taux_assure= parseInt(100) - parseInt($('#taux_preferentiel').val());
                            var taux_sogemad = parseInt($('#taux_preferentiel').val());
                            $('#zone_montant_1').text("Part Assuré ("+taux_assure+'%'+" du montant + le surplus)");
                            $('#zone_montant_2').text("Part SOGEMAD (Plafond garanti)");

                        }
                        break;
                    case 1:
                        // Calcul du ticket modérarteur
                        var ticket_moderateur = ((Number($("#montant_total").val())) * valeur_taux) ;
                        // Affecter le montant du ticket moderateur à l'input prevu pour afficher la part de l'assuré (Ticket Modérateur)
                        $("#part_assure").val(ticket_moderateur);
                        // Calcul de la part de l'assurance
                        var part_assurance = (Number(montantTotalGeneral) - ticket_moderateur)  ;
                        // Affecter le montant de la part de l'assurance à l'input prevu pour afficher la part de l'assurance (Part Assurance)
                        $("#part_sogemad").val(Number(part_assurance));

                        var taux_assure = parseInt(100) - parseInt($('#taux_preferentiel').val());
                        var taux_base = parseInt($('#taux_preferentiel').val());
                        $('#zone_montant_1').text("Part Assuré ");
                        $('#zone_montant_2').text("Part SOGEMAD ");

                        if(typeDeComplementarite == 'CONFORT') {
                            $("#part_confort").val(ticket_moderateur);
                            $("#part_assure").val(0);

                            var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                            var taux_assure = 100;
                            var taux_base = parseInt($('#taux_preferentiel').val());

                            $('#taux_confort').val(taux_confort);
                            $('#zone_montant_1').text("Part Assuré "+taux_assure+'%'+"");
                            $('#zone_montant_2').text("Part SOGEMAD (Bon de base) "+taux_base+'%'+"");
                            $('#zone_montant_3').text("Part SOGEMAD (Bon confort) "+taux_confort+'%'+"");
                        }
                        break;
                    default:

                    break;
                }
        }

        if(montantTotalGeneral > 0){
            $('#section_save').show('80');
        }else{
            $('#section_save').hide('80');
        }
    }

$('.infos_confort').hide('80');

$('#section_products').hide('80');
$('#verifier_bon_confort').hide('80');

$("#numbon_confort").keyup(function(){
    if ($("#numbon_confort").val() == '') {
        $('#verifier_bon_confort').hide('80');
    }else{
        $('#verifier_bon_confort').show('80');
    }

    $('#section_products').hide('80');
});

$("#carte_confort").keyup(function(){
    if ($("#carte_confort").val() == '') {
        $('#verifier_bon_confort').hide('80');
    }else{
        $('#verifier_bon_confort').show('80');
    }

    $('#section_products').hide('80');
});


if($('#confort_externe').val() == 'oui'){
    $('.confort_interne').hide();
    $('#special_confort').show();
    $('#infos_affections').hide();
}else{
    $('#special_confort').hide();
    $('.confort_interne').show();
    $('#infos_affections').show();
}

if($('#sans_affection').val() == 'oui'){
    $('#infos_affections').hide();
}else{
    $('#infos_affections').show();
}
// Désactivation du bouton de validation si code affection vide
$(document).ready(function () {
    function checkAffectionInputs() {
        var aff_bm = $('#affection_bm').val();
        var aff_bi = $('#affection_bi').val();
        if(aff_bm === '' && aff_bi === '') {
            $("#btn_valider_bon, #btn_valider_bon2").prop('disabled', true);
        } else {
            $("#btn_valider_bon, #btn_valider_bon2").prop('disabled', false);
        }
    }
    // Sur changement des inputs, on vérifie
    $('#affection_bm, #affection_bi').on('input change', checkAffectionInputs);
    // Vérification initiale
    checkAffectionInputs();
});
</script>

