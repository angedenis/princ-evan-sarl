<?php use App\Models\All_model; $all_model = new All_model(); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" class="btn btn-primary mb-2 d-none">
        Ouvrir menu universel
    </a>
    <div class="row">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-0">
            <div class="modern-medical-card mb-4" id="special_confort">
                <div class="modern-medical-header">
                    <div class="modern-medical-row">
                        <label class="modern-medical-label" for="matriculeConfort"><strong>Nom & Prénom(s) du malade :</strong></label>
                        <select id="matriculeConfort" onchange="rechercheInfosAssureConfort();" class="modern-medical-select select2 form-select form-select-lg" data-allow-clear="true">
                            <option value="">Sélectionnez la personne concernée</option>
                            @foreach($membres as $membre)
                            <option value="{{$membre->matricule}}" @if($matriculeConfort == $membre->matricule) selected @endif>{{$membre->nomassure}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <style>
                #special_confort.modern-medical-card {
                    border-radius: 16px;
                    box-shadow: 0 2px 16px 0 rgba(60,72,88,0.08);
                    background: #f8fafc;
                    border: none;
                    padding: 22px 28px 14px 28px;
                    margin-bottom: 22px;
                    transition: box-shadow 0.2s;
                }
                #special_confort.modern-medical-card:hover {
                    box-shadow: 0 4px 24px 0 rgba(60,72,88,0.13);
                }
                #special_confort .modern-medical-header {
                    border-bottom: none;
                    margin-bottom: 0;
                    padding-bottom: 0;
                }
                #special_confort .modern-medical-row {
                    display: flex;
                    align-items: center;
                    gap: 22px;
                    flex-wrap: wrap;
                    margin-bottom: 0;
                }
                #special_confort .modern-medical-label {
                    color: #2d3a4a;
                    font-weight: 600;
                    font-size: 1.12rem;
                    min-width: 190px;
                    margin-bottom: 0;
                    letter-spacing: 0.5px;
                }
                #special_confort .modern-medical-select {
                    border-radius: 8px;
                    border: 1.5px solid #b7e0f7;
                    background: #fff;
                    font-size: 1.12rem;
                    font-weight: 500;
                    color: #2d3a4a;
                    padding: 12px 18px;
                    box-shadow: 0 1px 4px 0 rgba(110,193,228,0.07);
                    min-width: 260px;
                    max-width: 370px;
                    transition: border 0.2s, box-shadow 0.2s;
                }
                #special_confort .modern-medical-select:focus {
                    border: 2px solid #6ec1e4;
                    outline: none;
                    box-shadow: 0 2px 8px 0 rgba(110,193,228,0.15);
                }
                #special_confort .modern-medical-select option {
                    font-size: 1.08rem;
                    color: #2d3a4a;
                    padding: 6px 0;
                }
                @media (max-width: 700px) {
                    #special_confort.modern-medical-card { padding: 10px 2vw 6px 2vw !important; }
                    #special_confort .modern-medical-label { font-size: 1rem; min-width: 120px; }
                    #special_confort .modern-medical-select { font-size: 1rem; min-width: 120px; max-width: 100%; }
                }
            </style>
            @if ($prescription_en_ligne == 'oui')
            <div class="card mb-4 confort_interne" id="infos_affections" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="card-header">
                    <div class="row">
                        <label class="col-md-4 col-form-label"><strong>Provenance de l'ordonnance :</strong></label>
                        <div class="col-md-5">
                            <span style="width: 100%;" class="badge bg-label-primary">
                                {{$centre}}
                            </span>
                        </div>
                        <div class="col-md-3">
                            <span class="badge badge-dot bg-danger me-1"></span> A vérifier
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-md-4 col-form-label"><strong>Médecin prescripteur :</strong></label>
                        <div class="col-md-5">
                            <span style="width: 100%;" class="badge bg-label-primary">
                                {{$nomedecin}}
                            </span>
                        </div>
                        <div class="col-md-3">
                            @if($codtypets == '2')
                                <span class="badge badge-dot bg-success me-1"></span> A ne pas vérifier
                            @else
                                <span class="badge badge-dot bg-danger me-1"></span> A vérifier
                            @endif
                        </div>
                    </div>
                    <div class="row mb-2" id="">
                        <div class="col-md-12">
                            <strong>
                                Prière vérifier la conformité des informations de l'ordonnance avant de servir : la provenance, le nom du médecin et le cachet.
                            </strong>
                        </div>
                    </div>
                    <div class="row" id="">
                        <div class="col-md-6">
                            <label class="col-md-12 col-form-label">
                                <strong>
                                    <button onclick="autoriser_suivant('oui');" style="width: 100%;" type="button" class="btn btn-success waves-effect">Informations conformes : Accepter</button>
                                </strong>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="col-md-12 col-form-label">
                                <strong>
	                                <button onclick="autoriser_suivant('non');" style="width: 100%;" type="button" class="btn btn-youtube waves-effect">Informations non conformes : Rejeter</button>
                                </strong>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @if(@$sans_affection == 'non')
            <div class="card mb-4 confort_interne" id="infos_affections" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="card-header a_cacher_si_bon_informatise">
                    <div class="row">
                        <label class="col-md-4 col-form-label"><strong>Code(s) Affections :</strong></label>
                        <div class="col-md-8">
                            @if(@$code_affection)
                                @php $affection = ""; @endphp
                                @foreach($code_affection as $value)
                                @php $affection = '['.$value->codeaff.'] '.$affection; @endphp
                                @endforeach
                                <input type="text" class="form-control" value="{{$affection}}"  id='code_affection_bi' style="color:black; font-weight:bold; font-size:12;" disabled>
                            @else
                                <div  class="select2-primary">
                                    <select placeholder="Selectionner les codes" id="code_affection_bm" class="select2 form-select" multiple>
                                        @foreach($affection as $value)
                                            <option value="{{@trim($value->codeaff)}}">{{@trim($value->codeaff)}}</option>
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
                <h4 class="text-muted"><span class="badge bg-label-primary a_cacher_si_bon_informatise">Le bon SOGEMAD est-il couplé à un autre bon ?</span></h4>
                <div class="nav-align-top nav-tabs-shadow mb-4 a_cacher_si_bon_informatise" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <ul class="nav nav-tabs nav-fill" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_mugefci" aria-controls="tab_mugefci" aria-selected="false" tabindex="-1" id="complementaire_mugefci">
                                <strong>Oui MUGEFCI</strong>
                                <i class="tf-icons ti ti-chevron-down ti-xs me-1"></i>
                                    <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1">3</span> -->
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_confort" aria-controls="tab_confort" aria-selected="false" id="complementaire_confort">
                                <strong>Oui SOGEMAD CONFORT</strong>
                                <i class="tf-icons ti ti-chevron-down ti-xs me-1"></i>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_cmu" aria-controls="tab_cmu" aria-selected="false" tabindex="-1" id="complementaire_cmu">
                                <strong>Oui CMU</strong>
                                <i class="tf-icons ti ti-chevron-down ti-xs me-1"></i>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_bon_simple" aria-controls="tab_bon_simple" aria-selected="false" tabindex="-1" id="non_complementaire">
                                <strong>Non bon simple</strong>
                                <i class="tf-icons ti ti-chevron-down ti-xs me-1"></i>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade" id="tab_mugefci" role="tabpanel">
                            <p>
                                <div class="row">
                                    <div class="col-md-12 col-form-label">
                                        <span style="width: 100%; font-size: 13pt;" class="badge bg-success">
                                            Le taux garanti par SOGEMAD est à sélectionner pour chaque médicament.
                                        </span>
                                    </div>
                                </div>
                            </p>
                        </div>
                        <div class="tab-pane fade" id="tab_confort" role="tabpanel">
                            <p>
                                <div class="row">
                                    <div class="col-md-12 col-form-label">
                                        <span style="width: 100%; font-size: 13pt;" class="badge bg-success">
                                            Bon couplé à CONFORT => Taux Appliqué au bon SOGEMAD : {{@$taux_preferentiel}} % | Taux Appliqué au bon CONFORT {{100 - @$taux_preferentiel}} %
                                        </span>
                                    </div>
                                </div>
                                {{-- <h5 class="card-header"><span class="badge rounded-pill bg-danger"></span></h5> --}}
                            </p>
                        </div>
                        <div class="tab-pane fade" id="tab_cmu" role="tabpanel">
                            <p>
                                <div class="row">
                                    <div class="col-md-12 col-form-label">
                                        <span style="width: 100%; font-size: 13pt;" class="badge bg-success">
                                            Bon couplé à CMU => Taux Appliqué au bon SOGEMAD : 30 %
                                        </span>
                                    </div>
                                </div>
                                {{-- <h5 class="card-header"><span class="badge rounded-pill bg-danger"></span></h5> --}}
                            </p>
                        </div>
                        <div class="tab-pane fade" id="tab_bon_simple" role="tabpanel">
                            <p>
                                <div class="row">
                                    <div class="col-md-12 col-form-label">
                                        <span style="width: 100%; font-size: 13pt;" class="badge bg-success">
                                            Bon non couplé (BON SIMPLE) => Taux Appliqué au bon SOGEMAD : {{@$taux_preferentiel}} %
                                        </span>
                                    </div>
                                </div>
                                {{-- <h5 class="card-header"><span class="badge rounded-pill bg-danger"></span></h5> --}}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card mb-4 infos_confort" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div class="card-header">
                        <div class="row">
                            <label class="col-md-4 col-form-label">Numéro bon confort (* 7 chiffres) :</label>
                            <div class="col-md-2">
                                <input type="text" class="form-control" value="" onfocusout=""  id='numbon_confort' style="color:black; font-weight:bold; font-size:12;" maxlength="8" onkeypress="return activate_number(event);">
                            </div>
                            <label class="col-md-4 col-form-label">Numéro de la carte confort :</label>
                            <div class="col-md-2">
                                <input type="text" class="form-control" value=""  id='carte_confort' style="color:black; font-weight:bold; font-size:12;" maxlength="7" onkeypress="return activate_number(event);">
                            </div>
                        </div>
                        <div class="row" id="verifier_bon_confort">
                            <p><hr/></p>
                                <center>
                                <button type="button" onclick="verifierBonConfort();" class="btn btn-sm btn-success waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Vérifier infos confort
                                </button>
                                </center>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4" id='section_products' style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="row card-header">
                    @if ($prescription_en_ligne == 'non')
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:42%; text-align: center; font-weight: bold;">Dénomination</th>
                                    <th style="width:17%; text-align: center; font-weight: bold;">PU</th>
                                    <th style="width:15%; text-align: center; font-weight: bold;">Qté</th>
                                    <th class="td_taux_mugefci" style="width:15%; text-align: center; font-weight: bold;">Taux</th>
                                    <th style="width:26%; text-align: center; font-weight: bold;">Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="row_1">
                                    <td>
                                        <select id="pr_code_1" name="pr_code_1" onchange="verificationMedicament(1);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                                @foreach ($medicaments as $medicament)
                                            <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_1" style="color:black; font-weight:bold; font-size:12;" class="form-control" maxlength="10" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                        <select id="qte_1" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                            {{-- <option value="0">0</option> --}}
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <input type="hidden" id="qtecache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                        <select id="taux_1" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_1" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                                <tr id="row_2">
                                    <td>
                                        <select id="pr_code_2" onchange="verificationMedicament(2);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                                @foreach ($medicaments as $medicament)
                                            <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                        @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_2" style="color:black; font-weight:bold; font-size:12;" class="form-control" maxlength="7" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                        <select id="qte_2" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                            {{-- <option value="0">0</option> --}}
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <input type="hidden" id="qtecache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                        <select id="taux_2" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_2" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                                <tr id="row_3">
                                    <td>
                                        <select id="pr_code_3" onchange="verificationMedicament(3);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                                @foreach ($medicaments as $medicament)
                                            <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                        @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_3" style="color:black; font-weight:bold; font-size:20;" class="form-control" maxlength="7" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                        <select id="qte_3" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                            {{-- <option value="0">0</option> --}}
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <input type="hidden" id="qtecache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                        <select id="taux_3" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_3" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="7" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        @else
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:42%; text-align: center; font-weight: bold;">Dénomination</th>
                                    <th style="width:17%; text-align: center; font-weight: bold;">PU</th>
                                    <th style="width:15%; text-align: center; font-weight: bold;">Qté</th>
                                    <th class="td_taux_mugefci" style="width:15%; text-align: center; font-weight: bold;">Taux</th>
                                    <th style="width:26%; text-align: center; font-weight: bold;">Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php $i = 1; $j = 0 ; @endphp
                            @foreach(@$infos_detailmedics as $value)
                               <tr id="row_{{$i}}">
                                 <td>
                                    <select id="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="select2 form-select form-select-lg" data-allow-clear="true">
                                        <option value="">Selectionnez le medicament</option>
                                            @foreach ($medicaments as $medicament)
                                        <option value="{{ $medicament->pr_code  }}" @if($medicament->pr_code == $value->pr_code) {{ 'selected' }} @endif>{{ $medicament->pr_nom }}</option>
                                            @endforeach
                                    </select>
                                    <input type="hidden" id="code_affection_medicament_{{$i}}" value="{{ isset($value->code_affection) ? $value->code_affection : '' }}">
                                  </td>
                                  <td>
                                      <input type="text" id="pu_{{$i}}" value="" style="color:black; font-weight:bold; font-size:12;" autocomplete="off" maxlength="7" onkeypress="return activate_number(event);" class="form-control">
                                  </td>
                                  <td>
                                    <select id="qte_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;">
                                        {{-- <option value="0">0</option> --}}
                                        @if($value->qte == 1)
                                            <option value="1" @if($value->qte == 1) {{ 'selected' }} @endif>1</option>
                                        @elseif($value->qte == 2)
                                            <option value="1">1</option>
                                            <option value="2" @if($value->qte == 2) {{ 'selected' }} @endif>2</option>
                                        @elseif($value->qte == 3)
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3" @if($value->qte == 3) {{ 'selected' }} @endif>3</option>
                                        @endif
                                    </select>
                                    <input type="hidden" id="qtecache_{{$i}}" value="{{$value->qte}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                  <td class="td_taux_mugefci">
                                    <select id="taux_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;" onchange="calcule_montant_avec_taux();">
                                        {{-- <option value="0">0</option> --}}
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                    </select>
                                    <input type="hidden" id="qtecache_{{$i}}" value="{{$value->qte}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                  <td>
                                    <input type="text" id="sous_total_{{$i}}" value="" style="color:black; font-weight:bold; font-size:12; text-align:right" maxlength="7" class="form-control"  autocomplete="off" disabled>
                                  </td>

                               </tr>
                               @php $i++ ; $j++; @endphp
                               @endforeach
                             </tbody>
                        </table>
                        @endif
                    <div class="row p-0 p-sm-4">
                        <div class="col-md-7 mb-md-0 mb-3">
                            <h5><span class="badge rounded-pill bg-danger">Le plafond de garantie par bon est de 30 000frs CFA</span></h5>
                        </div>
                        <div class="col-md-5 d-flex justify-content-end">
                            <div class="invoice-calculations">
                                <div class="mb-3 row">
                                    <label for="html5-text-input" class="col-md-7 col-form-label">Montant total</label>
                                    <div class="col-md-5">
                                      <input class="form-control" type="text" id="montant_total" name="montant_total" style="color:red; font-weight:bold; font-size:18px; text-align:right" disabled autocomplete="off" />
                                    </div>
                                </div>
                                <div class="mb-3 row ticket_moderateur">
                                    <label for="html5-text-input" class="col-md-7 col-form-label" id="zone_montant_1" >Ticket Modérateur</label>
                                    <div class="col-md-5">
                                      <input class="form-control" id="part_assure" name="part_assure" style="color:red; font-weight:bold; font-size:18px; text-align:right" disabled autocomplete="off" />
                                    </div>
                                  </div>
                                  <div class="mb-3 row">
                                    <label for="html5-text-input" class="col-md-7 col-form-label" id="zone_montant_2">Part SOGEMAD</label>
                                    <div class="col-md-5">
                                      <input class="form-control" type="text" id="part_sogemad" name="part_sogemad" style="color:red; font-weight:bold; font-size:18px; text-align:right" disabled autocomplete="off" />
                                    </div>
                                  </div>
                                  <div class="mb-3 row infos_confort">
                                    <label for="html5-text-input" class="col-md-7 col-form-label" id="zone_montant_3">Part SOGEMAD (Bon Confort) </label>
                                    <div class="col-md-5">
                                      <input class="form-control" type="text" id="part_confort" name="part_confort" style="color:red; font-weight:bold; font-size:18px; text-align:right" disabled autocomplete="off"/>
                                    </div>
                                  </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-xl-12">
                <input type="hidden" id="taux_complementaire" class="form-control" value="{{ $taux_complementaire }}" disabled/>
                <input type="hidden" id="taux_preferentiel" class="form-control"  value="{{ $taux_preferentiel }}" disabled/>
                <input type="hidden" id="matricule" class="form-control"  value="{{ $matricule }}" disabled/>
                <input type="hidden" id="bon_autorise" class="form-control" value="{{ $bon_autorise }}" disabled/>
                <input type="hidden" id="codePresta" class="form-control" value="{{ $codePresta }}" disabled/>
                <input type="hidden" id="codeCompagine" class="form-control" value="{{ $codcomp }}" disabled/>
                <input type="hidden" id="police" class="form-control" value="{{ $polrempl }}" disabled/>
                <input type="hidden" id="bon_complementaire" class="form-control"  value="" disabled/>
                <input type="hidden" id="numeroBon" class="form-control"  value="" disabled/>
                <input type="hidden" id="taux_couverture" class="form-control"  value="" disabled/>
                <input type="hidden" id="type_de_complementarite" class="form-control"  value="" disabled/>
                <input type="hidden" id="type_bon" class="form-control"  value="" disabled/><!-- 0 : Bon non complementaire 1 : Bon complémentaire 2 : Bon complementaire à confort 3 : Bon complementaire à CMU -->
                <input type="hidden" id="choix" class="form-control"  value="save_vente" disabled/>
                <input type="hidden" id="numfamille" class="form-control" value="{{ $numfamille }}" disabled>
                <input type="hidden" id="bonManuel" class="form-control" value="{{ $bonManuel }}" disabled>
                <input type="hidden" id="affection_bi" class="form-control" value="" disabled>
                <input type="hidden" id="affection_bm" class="form-control" value="" disabled>
                <input type="hidden" id="sans_affection" class="form-control" value="{{ $sans_affection }}" disabled>
                <input type="hidden" id="prescription_en_ligne" class="form-control" value="{{ $prescription_en_ligne }}" disabled>
                <input type="hidden" id="taux_confort" class="form-control" value="" disabled>
                <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                <input type="hidden" id="confort_externe" class="form-control" value="{{ $confort_externe }}" disabled>
                <input type="hidden" id="patho_chronique" value="{{ isset($patho_chronique) ? $patho_chronique : '' }}">
<input type="hidden" id="patho_declare" value="{{ isset($patho_declare) ? $patho_declare : '' }}">
<input type="hidden" id="codes_affection_assure" value="{{ isset($codes_affection_assure) ? $codes_affection_assure : '' }}">
<input type="hidden" id="code_affection_medicament_1" value="{{ isset($code_affection_medicament_1) ? $code_affection_medicament_1 : '' }}">

            </div>
            <div class="card mb-4" id="section_save" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="card-body">
                    <div style="text-align: center;">
                        <button onclick="saveVentePharmacie();" type="button" class="btn btn-primary waves-effect waves-light" id="save_bon">Valider la vente <i class="ti ti-file me-1"></i></button>
                    </div>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-1">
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
                                    {{@$matricule}}
                                </span><br>
                                {{@$nomPat}}
                            </strong>
                        </h4>
                    </div>
                </div>
                </div>
                <div class="d-flex justify-content-around flex-wrap my-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar">
                        <div class="avatar-initial rounded bg-label-primary">
                            %
                        </div>
                        </div>
                        <div class="gap-0 d-flex flex-column">
                        <p class="mb-0 fw-medium">Taux de base</p>
                        <small><strong>{{@$taux_preferentiel}} %</strong></small>
                        </div>
                    </div>
                </div>
                <div class="info-container">
                    <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">AUTRES INFORMATIONS</small>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <div class="row">
                                <div class="fw-medium col-md-5">Centre de santé :</div>
                                <div class="col-md-7"><strong>{{@$centre}}</strong></div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="row">
                                <div class="fw-medium col-md-5">Assuré(e) principale :</div>
                                <div class="col-md-7"><strong>{{@$assuP}}</strong></div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="row">
                                <div class="fw-medium col-md-5">Souscripteur :</div>
                                <div class="col-md-7"><strong>{{@$souscr}}</strong></div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="row">
                                <div class="fw-medium col-md-5">Produit :</div>
                                <div class="col-md-7"><strong>{{@$produi}}</strong></div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="row">
                                <div class="fw-medium col-md-5">Nom du patient :</div>
                                <div class="col-md-7"><strong>{{@$nomPat}}</strong></div>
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
                <span class="col-md-12 col-lg-5 col-xl-12 col-xxl-5 text-center mx-auto mx-md-0 mb-2"><img src="thm/img/img_telephone.png" class="w-px-75 m-2" alt="3dRocket"></span>
                </div>
                <button class="btn btn-white text-primary w-100 fw-medium shadow-md" data-bs-target="#enableOTP" data-bs-toggle="modal">Nous contacter</button>
            </div>
            </div>

            <!-- /Plan Card -->
        </div>
        <!--/ Customer Sidebar -->
    </div>
</div>
<input type="hidden" id="bon_manuel" class="form-control" value="" disabled>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>
<div id='div_retour_envoi'></div>
<div id='div_retour'></div>
<div id='div_loader_enregistrement'></div>

@if ($prescription_en_ligne == 'oui')
<script>
    $('.a_cacher_si_bon_informatise').hide();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 60000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 15pt; color: #073460">Vérifiez la conformité des informations sur l\'ordonnance svp avant de poursuivre.</font>'
    });
</script>
@endif



<script>
$(document).ready(function () {
    $('#div_codpresta').hide();
    $('#bon_complementaire').val(0);
    $('#numeroBon').val($('#numbon').val());
    $('#section_save').hide();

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
// Afficher un toast si des inputs cachés signalent une erreur
$(function() {
    var statutErreur = $('#status').val();
    var blocage = $('#blocage').val();
    var message = $('#message').val();

    if (statutErreur === 'erreur' && blocage === 'oui' && message) {
        if (typeof Toast !== 'undefined') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">' + message + '</font>'
            });
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: message
            });
        }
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

//         $('#infos_affections').hide();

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

        $('#infos_affections').hide();

        $('#section_products').show('80');

        calculDesMontants('mugefci');

        // Vérifier tous les médicaments sélectionnés lors du changement de tab
        verifierTousLesMedicaments();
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

        // Vérification que le matricule est lié au confort - SUPPRIMÉE
        // L'onglet CONFORT peut maintenant être activé sans vérification du matricule confort
        var matriculeConfort = $('#matriculeConfort').val();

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

        $('#zone_montant_2').text("Part SOGEMAD (Bon de base) "+taux_base+'%');

        $('#zone_montant_3').text("Part SOGEMAD (Bon confort) "+taux_confort+'%');

        $('#type_bon').val(2);

        $('#etape_info_assure').hide('80');

        $('#section_products').hide('80');

        // Vérification du matricule confort supprimée - l'onglet peut être activé librement

        calculDesMontants();

        // Vérifier tous les médicaments sélectionnés lors du changement de tab
        verifierTousLesMedicaments();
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

        // Vérifier tous les médicaments sélectionnés lors du changement de tab
        verifierTousLesMedicaments();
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

        if(($('#affection_bm').val() == '') && ($('#affection_bi').val() == '')){

            $('#non_complementaire').prop('aria-selected', false).removeClass("active");
            $('#tab_bon_simple').removeClass("show active");
            $('#section_products').hide('80');
            $('#section_save').hide();

            $('#code_affection_bm').focus();

            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) code(s) qui se trouve(nt) sur le bon avant de poursuivre.</font>'
                });

            return false;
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

        // Vérifier tous les médicaments sélectionnés lors du changement de tab
         verifierTousLesMedicaments();
    });
});

// Fonction pour vérifier tous les médicaments sélectionnés
function verifierTousLesMedicaments() {
    // Vérifier les 3 lignes de médicaments
    for (var i = 1; i <= 3; i++) {
        var pr_code = $('#pr_code_' + i).val();
        if (pr_code && pr_code !== '') {
            verificationMedicament(i);
        }
    }
}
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

    // function calcule_montant_avec_taux()
    // {
    //     if($('#type_de_complementarite').val() == 'MUGEFCI')
    //     {
    //         calculDesMontants('mugefci');
    //     }else
    //     {
    //         calculDesMontants();
    //     }
    // }
    function calcule_montant_avec_taux()
    {
        // Lorsqu'on change un taux par ligne, forcer le calcul en mode 'mugefci'
        // pour que les taux par ligne soient pris en compte automatiquement.
        calculDesMontants('mugefci');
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
        // Vérification spéciale pour l'onglet CONFORT - SUPPRIMÉE
        // L'utilisateur peut maintenant voir les montants même sans matricule confort
        // Les calculs CONFORT se feront normalement, mais la part confort sera 0 si pas de matricule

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
            if(param == 'mugefci')
            {
                var taux_couverture = $("#taux_"+count).val();
                total_brut += Number(($("#pu_"+count).val())*($("#qte_"+count).val()));
                sousTotalDeLigne = Number(($("#pu_"+count).val())*($("#qte_"+count).val())*taux_couverture/100);
                $("#sous_total_"+count).val(sousTotalDeLigne) ;
                montantTotalGeneral = Number(montantTotalGeneral) + Number(sousTotalDeLigne);
            }else
            {
                sousTotalDeLigne = Number(($("#pu_"+count).val())*($("#qte_"+count).val()));
                $("#sous_total_"+count).val(sousTotalDeLigne) ;
                total_brut = montantTotalGeneral = Number(montantTotalGeneral) + Number(($("#pu_"+count).val())*($("#qte_"+count).val()));
            }

        }

        $("#montant_total").val(total_brut) ;

        var valeur_taux = (100 - taux_couverture)/100 ;

        var typeDeComplementarite = $('#type_de_complementarite').val();

        if(param == 'mugefci')
        {
            var taux_couverture = $("#taux_"+count).val();
            sousTotalDeLigne = Number(($("#pu_"+count).val())*($("#qte_"+count).val())*taux_couverture/100);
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

// Fonction globale pour fermer le offcanvas et réinitialiser le select médicament
function fermerOffcanvasEtResetMedicament(selectId) {
    // Ferme le offcanvas Bootstrap
    var offcanvas = document.querySelector('.offcanvas.show');
    if (offcanvas) {
        var bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvas);
        if (bsOffcanvas) bsOffcanvas.hide();
    }
    // Réinitialise le select médicament concerné
    if(selectId){
        $('#' + selectId).val('').trigger('change');
    }
    // Affiche un toast de confirmation (SweetAlert)
    if(window.Toast){
            Toast.fire({
            icon: "info",
            title: 'L\'assuré n\'a pas déclaré de pathologie chronique. Il est donc impossible de servir ce médicament. Donc le médicament a été retiré de la sélectio.',
            showConfirmButton: true,
            position: "center-center",
            timer: 7000,
            timerProgressBar: true,
            didOpen: (toast) => {
            toast.addEventListener("mouseenter", Swal.stopTimer)
            toast.addEventListener("mouseleave", Swal.resumeTimer)
            }
        });
    }
}
// Lorsqu'on sélectionne un médicament, stocker l'id du select dans window.lastMedicamentSelectId
// (À placer dans la fonction qui ouvre le modal de renouvellement)
function ouvrirRenouvellementMedicament(selectId) {
    window.lastMedicamentSelectId = selectId;
    // ... code existant pour ouvrir le modal ...
}

// OPTIMISATION SELECT2 MÉDICAMENTS : déclenche à 2 caractères, limite à 20 résultats
$(function() {
    // Cibler tous les selects de médicaments (adapter le sélecteur si besoin)
    $("select[id^='pr_code_']").select2({
        minimumInputLength: 2,
        ajax: {
            url: 'recherche_medicament', // Adapter l'URL si besoin
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term, // terme recherché
                    page: params.page || 1,
                    limit: 20 // Limite à 20 résultats
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.items,
                    pagination: {
                        more: (data.items && data.items.length === 20)
                    }
                };
            },
            cache: true
        },
        placeholder: 'Rechercher un médicament...',
        allowClear: true,
        width: '100%'
    });
});

</script>

<!-- Inputs cachés pour la vérification JS des pathologies -->

<script>
function verificationMedicament(row) {
    console.log("verificationMedicament appelée", row); // Pour debug

    var pr_code = $('#pr_code_' + row).val();
    var matricule = $('#matricule').val();
    var numero_bon = $('#numeroBon').val();
    var codePresta = $('#codePresta').val();
    var type_bon = $('#type_bon').val();
    var affection_bm = $('#code_affection_bm').val() || [];
    var affection_bi = $('#code_affection_bi').val() || [];
    var taux_couverture = $('#taux_couverture').val();
    var bon_complementaire = $('#bon_complementaire').val();
    var matriculeConfort = $('#matriculeConfort').val();
    var carte_confort = $('#carte_confort').val();
    var verification_en_pharmacie = 'oui'; // Condition fixe pour la pharmacie

    // Vérification si un médicament est sélectionné
    if (!pr_code || pr_code === '') {
        return; // Pas de vérification si aucun médicament sélectionné
    }

    // Vérification spéciale pour l'onglet CONFORT - SUPPRIMÉE
    // L'utilisateur peut maintenant sélectionner des médicaments même si le matricule confort n'est pas défini

    // Afficher le loader de chargement
    var $select = $('#pr_code_' + row);
    var originalValue = $select.val();

    // Désactiver le select et afficher un loader
    $select.prop('disabled', true);
    $select.css('background-image', 'url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'20\' height=\'20\' viewBox=\'0 0 20 20\'%3E%3Cpath fill=\'%23000\' d=\'M10 3.5a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5H8a.5.5 0 0 1 0-1h1.5V4a.5.5 0 0 1 .5-.5z\'/%3E%3Cpath fill=\'%23000\' d=\'M10 16.5a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 1 .5-.5h1.5v1.5a.5.5 0 0 1-.5.5H8a.5.5 0 0 1 0 1h1.5v1.5a.5.5 0 0 1 .5.5z\'/%3E%3C/svg%3E")');
    $select.css('background-repeat', 'no-repeat');
    $select.css('background-position', 'right 8px center');
    $select.css('background-size', '20px');

    $.ajax({
        url: 'verifier_medicament',
        type: 'POST',
        data: {
            pr_code: pr_code,
            matricule: matricule,
            numero_bon: numero_bon,
            codePresta: codePresta,
            type_bon: type_bon,
            affection_bm: affection_bm,
            affection_bi: affection_bi,
            taux_couverture: taux_couverture,
            bon_complementaire: bon_complementaire,
            matriculeConfort: matriculeConfort,
            carte_confort: carte_confort,
            verification_en_pharmacie: verification_en_pharmacie, // Envoi de la condition
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log("Réponse AJAX", response);

            // Réactiver le select et retirer le loader
            $select.prop('disabled', false);
            $select.css('background-image', '');
            $select.css('background-repeat', '');
            $select.css('background-position', '');
            $select.css('background-size', '');

            if (response.status === 'error') {
                // Vider le champ médicament en cas d'erreur
                $select.val('').trigger('change');

                // Afficher le toast d'erreur
                Toast.fire({
                    icon: 'error',
                    title: response.message,
                    showConfirmButton: true,
                    timer: 5000,
                    timerProgressBar: true
                });
            } else if (response.status === 'success') {
                // Optionnel : afficher un message de succès
                console.log("Médicament vérifié avec succès");
            }
        },
        error: function(xhr, status, error) {
            console.log("Erreur AJAX", error);

            // Réactiver le select et retirer le loader
            $select.prop('disabled', false);
            $select.css('background-image', '');
            $select.css('background-repeat', '');
            $select.css('background-position', '');
            $select.css('background-size', '');

            // Vider le champ médicament en cas d'erreur
            $select.val('').trigger('change');

            // Afficher le toast d'erreur
            Toast.fire({
                icon: 'error',
                title: "Erreur lors de la vérification du médicament",
                showConfirmButton: true,
                timer: 5000,
                timerProgressBar: true
            });
        }
    });
}

// ... existing code ...
</script>

<!-- Script actif pour recalcul automatique et bouton de recalcul -->
<script>
    $(function(){
        function triggerCalcul(){
            if($('#type_de_complementarite').val() == 'MUGEFCI'){
                calculDesMontants('mugefci');
            } else {
                calculDesMontants();
            }
        }

        // Écouter changements sur taux globaux (exclut volontairement les selects par ligne `taux_*`)
        $(document).on('change keyup', '#taux_preferentiel, #taux_couverture, #taux_confort', function(){
            triggerCalcul();
        });

        // Écouter toute modification dans le tableau produits (PU, QTE, etc.) pour recalculer
        // Ignorer les éléments dont l'id commence par 'taux_' : ils appellent déjà
        // la fonction `calcule_montant_avec_taux()` via leur attribut `onchange`.
        $('#produits_info_table').on('change keyup', 'input, select', function(e){
            var $el = $(this);
            if($el.is('[id^="taux_"]')){
                return; // per-line taux handled by their own onchange
            }
            setTimeout(triggerCalcul, 10);
        });

        // Bouton manuel
        $(document).on('click', '#btn_recalculer', function(){
            triggerCalcul();
            if(typeof Toast !== 'undefined') Toast.fire({icon: 'info', title: 'Recalcul effectué.'});
        });
    });
</script>
