<?php use App\Models\All_model; $all_model = new All_model(); ?>
<div class="modal fade" id="modalPrescription" tabindex="-1" aria-labelledby="modalPrescriptionLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content serving-prescription-modal">
            <div class="modal-header serving-prescription-modal-header">
                <div class="serving-prescription-modal-heading">
                    <span class="serving-prescription-modal-icon"><i class="ti ti-prescription" aria-hidden="true"></i></span>
                    <div>
                        <span class="serving-prescription-modal-eyebrow">Étape 2 · Délivrance</span>
                        <h5 class="modal-title" id="modalPrescriptionLabel">Prescription et délivrance</h5>
                        <p class="serving-prescription-modal-subtitle">Vérifiez les informations du bénéficiaire et les produits à servir.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body serving-prescription-modal-body">
<div class="container-xxl flex-grow-1 container-p-y">
    <a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" class="btn btn-primary mb-2 d-none">
        Ouvrir menu universel
    </a>
    <div class="row serving-prescription-layout">
        <!-- Customer Content -->
        <div class="col-12 serving-prescription-main">
            <div class="simple-bon-form-panel">
            <div class="card mb-4 simple-bon-summary">
                <div class="card-body">
                    <span class="simple-bon-summary-icon"><i class="ti ti-file-check" aria-hidden="true"></i></span>
                    <div class="simple-bon-summary-copy">
                        <span class="simple-bon-summary-eyebrow">Mode de délivrance</span>
                        <h3>Bon simple</h3>
                        <p>Les médicaments sont servis sur ce bon, sans complémentaire.</p>
                    </div>
                    <span class="simple-bon-rate">
                        <small>Taux PRINC'EVAN</small>
                        <strong>{{@$taux_preferentiel}} %</strong>
                    </span>
                </div>
            </div>
            @if(@$sans_affection == 'non')
            <div class="card mb-4 simple-bon-affection-card" id="infos_affections">
                <div class="card-body">
                    <div class="row">
                        <label class="col-md-4 col-form-label simple-bon-affection-label"><i class="ti ti-medical-cross" aria-hidden="true"></i><strong>Code(s) affection(s) du bon</strong></label>
                        <div class="col-md-8">
                            @if(@$code_affection)
                                @php $affection = ""; @endphp
                                @foreach($code_affection as $value)
                                @php $affection = '['.$value->codeaff.'] '.$affection; @endphp
                                @endforeach
                                <input type="text" class="form-control" value="{{$affection}}"  id='code_affection_bi' disabled>
                            @else
                                <div  class="select2-primary">
                                    <select placeholder="Selectionner les codes" id="code_affection_bm" class="select2 form-select" multiple>
                                        @foreach($affection as $value)
                                            <option value="{{@trim($value->codeaff)}}">{{@trim($value->codeaff)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <small class="simple-bon-affection-hint">Sélectionnez le ou les codes indiqués sur le bon avant de choisir les médicaments.</small>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <div class="card mb-4 simple-bon-products-card" id="section_products">
                <div class="row card-header">
                    <div class="col-12 simple-bon-products-heading">
                        <div>
                            <span class="simple-bon-summary-eyebrow">Délivrance</span>
                            <h3><i class="ti ti-pill" aria-hidden="true"></i> Médicaments du bon</h3>
                            <p>Choisissez les médicaments prescrits, puis renseignez leur prix et leur quantité.</p>
                        </div>
                        <span class="simple-bon-products-badge"><i class="ti ti-file-check" aria-hidden="true"></i> Bon simple</span>
                    </div>
                    <div class="col-12">
                        <div id="simpleBonAffectionRequired" class="simple-bon-required-code" role="status" style="display: none;">
                            <i class="ti ti-alert-circle" aria-hidden="true"></i>
                            <span>Sélectionnez d’abord le ou les codes affection indiqués sur le bon pour activer la saisie des médicaments.</span>
                        </div>
                    </div>
                    <div class="col-12 table-responsive simple-bon-table-wrap">
                    @if ($prescription_en_ligne == 'non')
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:38%; text-align: center; font-weight: bold;">Dénomination</th>
                                    <th style="width:17%; text-align: center; font-weight: bold;">PU</th>
                                    <th style="width:13%; text-align: center; font-weight: bold;">Qté</th>
                                    <th class="td_taux_mugefci" style="width:12%; text-align: center; font-weight: bold;">Taux</th>
                                    <th style="width:20%; text-align: center; font-weight: bold;">Montant</th>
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
                                        <input type="text" id="pu_1" class="form-control" maxlength="10" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                        <select id="qte_1" class="form-select">
                                            {{-- <option value="0">0</option> --}}
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <input type="hidden" id="qtecache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                        <select id="taux_1" class="form-select" onchange="calcule_montant_avec_taux();">
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_1" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                                <tr id="row_2">
                                    <td>
                                        <select id="pr_code_2" onchange="verificationMedicament(2);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_2" class="form-control" maxlength="7" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                        <select id="qte_2" class="form-select">
                                            {{-- <option value="0">0</option> --}}
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <input type="hidden" id="qtecache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                        <select id="taux_2" class="form-select" onchange="calcule_montant_avec_taux();">
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_2" class="form-control" maxlength="10" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                                <tr id="row_3">
                                    <td>
                                        <select id="pr_code_3" onchange="verificationMedicament(3);" class="select2 form-select form-select-lg" data-allow-clear="true">
                                            <option value="">Selectionnez le medicament</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" id="pu_3" class="form-control" maxlength="7" onkeypress="return activate_number(event);">
                                    </td>
                                    <td>
                                        <select id="qte_3" class="form-select">
                                            {{-- <option value="0">0</option> --}}
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <input type="hidden" id="qtecache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td class="td_taux_mugefci">
                                        <select id="taux_3" class="form-select" onchange="calcule_montant_avec_taux();">
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input type="hidden" id="tauxcache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_3" class="form-control" maxlength="7" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        @else
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:42%; text-align: center; font-weight: bold;">Dénomination</th>
                                    <th style="width:19%; text-align: center; font-weight: bold;">PU</th>
                                    <th style="width:15%; text-align: center; font-weight: bold;">Qté</th>
                                    <th style="width:24%; text-align: center; font-weight: bold;">Montant</th>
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
                                                @if($medicament->pr_code == $value->pr_code)
                                                    <option value="{{ $medicament->pr_code }}" selected>{{ $medicament->pr_nom }}</option>
                                                    @break
                                                @endif
                                            @endforeach
                                    </select>
                                    <input type="hidden" id="code_affection_medicament_{{$i}}" value="{{ isset($value->code_affection) ? $value->code_affection : '' }}">
                                  </td>
                                  <td>
                                      <input type="text" id="pu_{{$i}}" value="" autocomplete="off" maxlength="7" onkeypress="return activate_number(event);" class="form-control">
                                  </td>
                                  <td>
                                    <select id="qte_{{$i}}" class="form-select">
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
                                    <select id="taux_{{$i}}" class="form-select" onchange="calcule_montant_avec_taux();">
                                        {{-- <option value="0">0</option> --}}
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                    </select>
                                    <input type="hidden" id="qtecache_{{$i}}" value="{{$value->qte}}" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                  </td>
                                  <td>
                                    <input type="text" id="sous_total_{{$i}}" value="" maxlength="7" class="form-control"  autocomplete="off" disabled>
                                  </td>

                               </tr>
                               @php $i++ ; $j++; @endphp
                               @endforeach
                             </tbody>
                        </table>
                        @endif
                    </div>
                    <div class="row p-0 p-sm-4 simple-bon-totals">
                        <div class="col-md-7 mb-md-0 mb-3">
                            {{-- <span class="simple-bon-guarantee"><i class="ti ti-info-circle" aria-hidden="true"></i> Plafond de garantie par bon : <strong>30 000 F CFA</strong></span> --}}
                        </div>
                        <div class="col-md-5 d-flex justify-content-end">
                            <div class="invoice-calculations">
                                <div class="mb-3 row">
                                    <label for="html5-text-input" class="col-md-7 col-form-label">Montant total</label>
                                    <div class="col-md-5">
                                      <input class="form-control simple-bon-total-value" type="text" id="montant_total" name="montant_total" disabled autocomplete="off" />
                                    </div>
                                </div>
                                <div class="mb-3 row ticket_moderateur">
                                    <label for="html5-text-input" class="col-md-7 col-form-label" id="zone_montant_1" >Ticket Modérateur</label>
                                    <div class="col-md-5">
                                      <input class="form-control simple-bon-total-value" id="part_assure" name="part_assure" disabled autocomplete="off" />
                                    </div>
                                  </div>
                                  <div class="mb-3 row">
                                    <label for="html5-text-input" class="col-md-7 col-form-label" id="zone_montant_2">Part PRINC'EVAN</label>
                                    <div class="col-md-5">
                                      <input class="form-control simple-bon-total-value" type="text" id="part_sogemad" name="part_sogemad" disabled autocomplete="off" />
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
                <input type="hidden" id="bon_complementaire" class="form-control" value="0" disabled/>
                <input type="hidden" id="matriculeConfort" class="form-control" value="" disabled/>
                <input type="hidden" id="carte_confort" class="form-control" value="" disabled/>
                <input type="hidden" id="numeroBon" class="form-control"  value="" disabled/>
                <input type="hidden" id="taux_couverture" class="form-control" value="{{ $taux_preferentiel }}" disabled/>
                <input type="hidden" id="type_de_complementarite" class="form-control"  value="" disabled/>
                <input type="hidden" id="type_bon" class="form-control" value="0" disabled/>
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
            <div class="card mb-4 simple-bon-save" id="section_save">
                <div class="card-body">
                    <div style="text-align: center;">
                        <button onclick="saveVentePharmacie();" type="button" class="btn btn-primary btn-lg waves-effect waves-light simple-bon-save-button" id="save_bon">
                            <i class="ti ti-file me-2"></i> Valider la vente
                        </button>
                    </div>
                </div>
            </div>
            </div>
        </div>
    <!--/ Customer Content -->

    <!-- Customer-detail Sidebar -->
        <div class="col-12 serving-prescription-insured">
            <!-- Customer-detail Card -->
            <div class="card mb-4 insured-card">
                <div class="insured-card-hero">
                    <div class="insured-card-topline">
                        <span class="insured-card-kicker"><i class="ti ti-shield-check" aria-hidden="true"></i> Dossier assuré</span>
                        <span class="insured-card-tag">Bénéficiaire</span>
                    </div>
                    <div class="insured-card-identity">
                        <div class="insured-card-photo">
                            <img src="{{ $image_link }}" alt="Photo du bénéficiaire" />
                        </div>
                        <div class="insured-card-name">
                            <span>Patient</span>
                            <h4>{{ @$nomPat }}</h4>
                            <div class="insured-card-member"><i class="ti ti-id" aria-hidden="true"></i> {{ @$matricule }}</div>
                        </div>
                    </div>
                    <div class="insured-card-rate">
                        <div>
                            <span class="insured-card-rate-label">Taux de base</span>
                            <strong>{{ @$taux_preferentiel }}<small>%</small></strong>
                        </div>
                        <span class="insured-card-rate-icon"><i class="ti ti-percentage" aria-hidden="true"></i></span>
                    </div>
                </div>
                <div class="insured-card-details">
                    <div class="insured-detail-item">
                        <span class="insured-detail-icon"><i class="ti ti-building-hospital" aria-hidden="true"></i></span>
                        <div><small>Centre de santé</small><strong>{{ @$centre }}</strong></div>
                    </div>
                    <div class="insured-detail-item">
                        <span class="insured-detail-icon"><i class="ti ti-user-heart" aria-hidden="true"></i></span>
                        <div><small>Assuré(e) principal(e)</small><strong>{{ @$assuP }}</strong></div>
                    </div>
                    <div class="insured-detail-item">
                        <span class="insured-detail-icon"><i class="ti ti-user" aria-hidden="true"></i></span>
                        <div><small>Souscripteur</small><strong>{{ @$souscr }}</strong></div>
                    </div>
                    <div class="insured-detail-item">
                        <span class="insured-detail-icon"><i class="ti ti-package" aria-hidden="true"></i></span>
                        <div><small>Produit</small><strong>{{ @$produi }}</strong></div>
                    </div>
                </div>
            </div>
            <!-- /Customer-detail Card -->
            <!-- Plan Card -->

            <!-- /Plan Card -->
        </div>
        <!--/ Customer Sidebar -->
    </div>
</div>
</div>
        </div>
    </div>
</div>
<input type="hidden" id="bon_manuel" class="form-control" value="" disabled>

<script src="/thm/assets/js/forms-selects.js"></script>
<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>
<div id='div_retour_envoi'></div>
<div id='div_retour'></div>
<div id='div_loader_enregistrement'></div>

<style>
    .serving-prescription-layout > .serving-prescription-insured,
    .serving-prescription-layout > .serving-prescription-main {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .serving-prescription-layout > .serving-prescription-insured {
        order: 0;
    }

    .serving-prescription-layout > .serving-prescription-main {
        order: 1;
    }

    .insured-card {
        display: grid;
        grid-template-columns: minmax(240px, 0.9fr) minmax(0, 1.6fr);
        align-items: stretch;
        overflow: hidden;
        border: 1px solid #eddddd;
        border-top: 3px solid #a90f16;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 20px rgba(91, 24, 28, 0.07);
    }

    .insured-card-hero {
        padding: 17px 20px;
        border-right: 1px solid #f0e2e2;
        background: linear-gradient(140deg, #fff5f5 0%, #fff 78%);
        color: #24343c;
    }

    .insured-card-topline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .insured-card-kicker,
    .insured-card-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.68rem;
        font-weight: 750;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .insured-card-kicker {
        color: #8d171d;
    }

    .insured-card-kicker i {
        font-size: 16px;
    }

    .insured-card-tag {
        padding: 5px 8px;
        border: 1px solid #efd6d8;
        border-radius: 6px;
        background: #fff7f7;
        color: #8d171d;
        letter-spacing: 0;
        text-transform: none;
    }

    .insured-card-identity {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .insured-card-photo {
        display: grid;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        place-items: center;
        overflow: hidden;
        border: 2px solid #fff;
        border-radius: 50%;
        background: #e6eef0;
        box-shadow: 0 0 0 2px #e7c2c4, 0 5px 12px rgba(91, 24, 28, 0.1);
    }

    .insured-card-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .insured-card-name {
        min-width: 0;
    }

    .insured-card-name > span {
        color: #8c7375;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .insured-card-name h4 {
        overflow-wrap: anywhere;
        margin: 3px 0 6px;
        color: #23343c;
        font-size: 1rem;
        font-weight: 750;
    }

    .insured-card-member {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #52676f;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .insured-card-rate {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 13px;
        padding-top: 10px;
        border-top: 1px solid #f0dede;
    }

    .insured-card-rate > div {
        display: grid;
        gap: 1px;
    }

    .insured-card-rate-label {
        color: #8c7375;
        font-size: 0.64rem;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .insured-card-rate strong {
        color: #a90f16;
        font-size: 1.15rem;
        line-height: 1.2;
    }

    .insured-card-rate strong small {
        margin-left: 2px;
        font-size: 0.72rem;
    }

    .insured-card-rate-icon {
        display: grid;
        width: 31px;
        height: 31px;
        place-items: center;
        border-radius: 50%;
        background: #fbe9ea;
        color: #a90f16;
        font-size: 16px;
    }

    .insured-card-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-content: center;
        gap: 10px;
        padding: 14px 18px;
        background: #fff;
    }

    .insured-detail-item {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        padding: 9px 10px;
        border: 1px solid #f0e7e7;
        border-radius: 8px;
        background: #fffdfd;
    }

    .insured-detail-icon {
        display: grid;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        place-items: center;
        border-radius: 8px;
        background: #fbecee;
        color: #a90f16;
        font-size: 16px;
    }

    .insured-detail-item > div {
        display: grid;
        min-width: 0;
        gap: 2px;
    }

    .insured-detail-item small {
        color: #8a7779;
        font-size: 0.63rem;
        font-weight: 650;
    }

    .insured-detail-item strong {
        overflow-wrap: anywhere;
        color: #2b3c43;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .simple-bon-form-panel {
        overflow: hidden;
        border: 1px solid #ecdede;
        border-top: 4px solid #a90f16;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(91, 24, 28, 0.06);
    }

    .simple-bon-form-panel > .card {
        margin-bottom: 0 !important;
        border: 0;
        border-radius: 0;
        box-shadow: none;
    }

    .simple-bon-form-panel > .simple-bon-summary {
        border-bottom: 1px solid #f0dfdf;
    }

    .simple-bon-form-panel > .simple-bon-affection-card {
        border-bottom: 1px solid #f0e5e5 !important;
    }

    .simple-bon-form-panel > .simple-bon-save {
        border-top: 1px solid #f0dfdf;
        background: #fff8f8;
    }

    .simple-bon-summary {
        overflow: hidden;
        border-bottom: 1px solid #f0dfdf;
        background: linear-gradient(110deg, #fff8f8 0%, #fff 62%);
        color: #263b45;
    }

    .simple-bon-summary .card-body {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px 19px;
    }

    .simple-bon-summary-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 11px;
        background: linear-gradient(145deg, #a90f16 0%, #7b1016 100%);
        box-shadow: 0 5px 12px rgba(126, 16, 22, 0.2);
        color: #fff;
        font-size: 21px;
    }

    .simple-bon-summary-copy {
        min-width: 0;
        flex: 1;
    }

    .simple-bon-summary-eyebrow {
        color: #9a3036;
        font-size: 0.63rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .simple-bon-summary h3 {
        margin: 2px 0;
        color: #1e3944;
        font-size: 1.02rem;
        font-weight: 750;
    }

    .simple-bon-summary p {
        margin: 0;
        color: #71818a;
        font-size: 0.76rem;
    }

    .simple-bon-rate {
        display: grid;
        min-width: 126px;
        justify-items: center;
        gap: 3px;
        padding: 8px 13px;
        border-radius: 8px;
        background: linear-gradient(135deg, #a90f16 0%, #790d13 100%);
        box-shadow: 0 4px 11px rgba(126, 16, 22, 0.17);
    }

    .simple-bon-rate small {
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.64rem;
    }

    .simple-bon-rate strong {
        color: #fff;
        font-size: 1.02rem;
        text-align: center;
    }

    .simple-bon-affection-card {
        border-bottom: 1px solid #f0e5e5 !important;
        background: #fff;
    }

    .simple-bon-affection-card .card-body {
        padding: 15px 19px;
    }

    .simple-bon-affection-label {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #68242a;
        font-size: 0.86rem;
    }

    .simple-bon-affection-label i {
        display: grid;
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        place-items: center;
        border-radius: 9px;
        background: #fbe9ea;
        color: #a90f16;
        font-size: 17px;
    }

    .simple-bon-affection-hint {
        display: block;
        margin-top: 5px;
        color: #77868c;
        font-size: 0.72rem;
    }

    .simple-bon-affection-card .form-control,
    .simple-bon-affection-card .form-select {
        min-height: 41px;
        border-color: #e4d7d8;
        border-radius: 7px;
        color: #263b45;
        font-size: 0.84rem;
    }

    .simple-bon-affection-card .form-control:focus,
    .simple-bon-affection-card .form-select:focus {
        border-color: #a90f16;
        box-shadow: 0 0 0 3px rgba(169, 15, 22, 0.1);
    }

    .simple-bon-products-card {
        overflow: hidden;
        background: #fff;
    }

    .simple-bon-products-card > .row.card-header {
        margin: 0;
        padding: 17px 19px 0;
        border: 0;
        background: #fff;
    }

    .simple-bon-products-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px;
    }

    .simple-bon-products-heading h3 {
        margin: 3px 0;
        color: #243b45;
        font-size: 1rem;
        font-weight: 750;
    }

    .simple-bon-products-heading h3 i {
        margin-right: 5px;
        color: #a90f16;
    }

    .simple-bon-products-heading .simple-bon-summary-eyebrow {
        color: #a90f16;
    }

    .simple-bon-products-heading p {
        margin: 0;
        color: #74828a;
        font-size: 0.76rem;
    }

    .simple-bon-products-badge {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid #efd9da;
        border-radius: 7px;
        background: #fff6f6;
        color: #8d171d;
        font-size: 0.7rem;
        font-weight: 750;
    }

    .simple-bon-required-code {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 0 0 14px;
        padding: 12px 14px;
        border: 1px solid #e8dfbe;
        border-radius: 8px;
        background: #fbf8eb;
        color: #675a31;
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .simple-bon-required-code i {
        margin-top: 1px;
        color: #9c7b21;
        font-size: 18px;
    }

    .simple-bon-table-wrap {
        padding: 0;
    }

    .simple-bon-products-card .table {
        margin-bottom: 0;
        width: 100%;
        min-width: 0;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
    }

    .simple-bon-products-card .table thead th {
        padding: 9px 7px;
        border-top: 1px solid #8e1218;
        border-bottom: 1px solid #8e1218;
        background: #a90f16;
        color: #fff;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .simple-bon-products-card .table tbody td {
        padding: 8px 7px;
PR        border-bottom: 1px solid #f0e7e7;
        vertical-align: middle;
    }

    .simple-bon-products-card .table tbody tr:hover > td {
        background: #fff5f5;
    }

    .simple-bon-products-card .form-control,
    .simple-bon-products-card .form-select {
        min-height: 42px;
        border-color: #e4d7d8;
        border-radius: 7px;
        font-size: 0.82rem;
    }

    .simple-bon-products-card .form-control:focus,
    .simple-bon-products-card .form-select:focus {
        border-color: #a90f16;
        box-shadow: 0 0 0 3px rgba(169, 15, 22, 0.1);
    }

    .simple-bon-products-card .form-select:disabled {
        background-color: #f1f5f6;
        cursor: not-allowed;
    }

    .simple-bon-products-card input[id^="pu_"],
    .simple-bon-products-card input[id^="sous_total_"] {
        color: #46373a;
        font-weight: 650;
    }

    .simple-bon-products-card input[id^="sous_total_"] {
        text-align: right;
    }

    .simple-bon-totals {
        align-items: center;
        margin: 0;
        padding: 15px 19px !important;
        border-top: 1px solid #f0dfdf;
        background: #fff8f8;
    }

    .simple-bon-guarantee {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 11px;
        border: 1px solid #e4e9e9;
        border-radius: 7px;
        background: #fff;
        color: #66777e;
        font-size: 0.75rem;
    }

    .simple-bon-guarantee i {
        color: #a90f16;
        font-size: 16px;
    }

    .simple-bon-guarantee strong {
        color: #3c5962;
        white-space: nowrap;
    }

    .simple-bon-totals .invoice-calculations {
        width: 100%;
        max-width: 470px;
    }

    .simple-bon-totals .invoice-calculations .row {
        align-items: center;
        margin-bottom: 8px;
    }

    .simple-bon-totals .invoice-calculations .row:last-child {
        margin-bottom: 0;
    }

    .simple-bon-totals .col-form-label {
        color: #62757d;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .simple-bon-total-value {
        min-height: 38px;
        border-color: #eadcdd;
        background: #fff;
        color: #a90f16;
        font-size: 0.91rem;
        font-weight: 750;
        text-align: right;
    }

    .simple-bon-total-value:disabled {
        color: #a90f16;
        opacity: 1;
    }

    .simple-bon-save {
        border: 1px solid #ecdede;
        border-top: 3px solid #a90f16;
        border-radius: 10px;
        box-shadow: 0 5px 16px rgba(91, 24, 28, 0.045);
    }

    .simple-bon-save .card-body {
        padding: 15px;
    }

    .simple-bon-save-button {
        min-width: 230px;
        padding: 11px 24px;
        border: 0;
        border-radius: 7px;
        background: linear-gradient(135deg, #a90f16 0%, #760c12 100%);
        box-shadow: 0 6px 14px rgba(126, 16, 22, 0.19);
        font-size: 1rem;
        font-weight: 700;
    }

    .simple-bon-save-button:hover,
    .simple-bon-save-button:focus {
        background: #6f0b11;
    }

    #modalPrescription .td_taux_mugefci {
        display: none !important;
    }

    .serving-prescription-modal {
        overflow: hidden;
        border: 1px solid #e8dada;
        border-radius: 15px;
        box-shadow: 0 22px 60px rgba(75, 20, 24, 0.2);
    }

    .serving-prescription-modal-header {
        min-height: 84px;
        align-items: center;
        padding: 17px 24px;
        border-bottom: 3px solid #a90f16;
        background: linear-gradient(110deg, #fff 0%, #fffafa 100%);
        color: #203841;
    }

    .serving-prescription-modal-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .serving-prescription-modal-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: linear-gradient(145deg, #a90f16 0%, #760c12 100%);
        box-shadow: 0 5px 12px rgba(126, 16, 22, 0.18);
        color: #fff;
        font-size: 22px;
    }

    .serving-prescription-modal-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: #a90f16;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .serving-prescription-modal-header .modal-title {
        color: #203841;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .serving-prescription-modal-subtitle {
        margin: 4px 0 0;
        color: #71818a;
        font-size: 0.76rem;
    }

    .serving-prescription-modal-footer {
        gap: 10px;
        padding: 16px 26px 22px;
        border: 0;
    }

    .serving-prescription-modal-footer .btn {
        min-height: 44px;
        padding: 10px 16px;
        border-radius: 7px;
        font-weight: 700;
    }

    #modalPrescription .serving-prescription-modal-body {
        padding: 20px;
        background: #faf5f5;
    }

    #modalPrescription .container-p-y {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    @media (max-width: 575.98px) {
        .insured-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .insured-card-hero {
            padding: 15px;
            border-right: 0;
            border-bottom: 1px solid #e8edef;
        }

        .insured-card-topline {
            margin-bottom: 12px;
        }

        .insured-card-photo {
            width: 56px;
            height: 56px;
            flex-basis: 56px;
        }

        .insured-card-name h4 {
            font-size: 0.92rem;
        }

        .insured-card-details {
            gap: 8px;
            padding: 12px 15px;
        }

        .insured-detail-item {
            padding: 8px;
        }

        .insured-detail-item strong {
            font-size: 0.72rem;
        }

        .simple-bon-summary .card-body {
            flex-wrap: wrap;
            padding: 14px;
        }

        .simple-bon-rate {
            width: auto;
            justify-items: start;
            margin-left: 54px;
            padding: 7px 11px;
            border-top: 0;
            border-left: 0;
        }

        .simple-bon-affection-card .card-body {
            padding: 15px;
        }

        .simple-bon-products-card > .row.card-header {
            padding: 15px;
        }

        .simple-bon-products-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        #modalPrescription .modal-dialog {
            margin: 8px;
        }

        .serving-prescription-modal {
            border-radius: 16px;
        }

        .serving-prescription-modal-header {
            min-height: 0;
            padding: 17px;
        }

        .serving-prescription-modal-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
            border-radius: 12px;
        }

        .serving-prescription-modal-subtitle {
            font-size: 0.75rem;
        }

        .serving-prescription-modal-footer {
            display: grid;
            grid-template-columns: 1fr;
            padding: 0 17px 17px;
        }

        .serving-prescription-modal-footer .btn {
            width: 100%;
        }

        #modalPrescription .serving-prescription-modal-body {
            padding: 12px;
        }

        .simple-bon-save-button {
            width: 100%;
            min-width: 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .serving-prescription-modal *,
        .serving-prescription-modal *::before,
        .serving-prescription-modal *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }

    .serving-prescription-modal {
        --prescription-ink: #22364d;
        --prescription-accent: #c17a22;
        --prescription-paper: #f0f2f4;
        overflow: hidden;
        border: 1px solid #cbd3dc;
        border-radius: 8px;
        box-shadow: 0 24px 70px rgba(23, 39, 58, 0.24);
        font-family: 'Public Sans', 'Segoe UI', Arial, sans-serif;
    }

    .serving-prescription-modal-header {
        min-height: 90px;
        padding: 18px 26px;
        border-bottom: 4px solid var(--prescription-accent);
        background: var(--prescription-ink);
        color: #fff;
    }

    .serving-prescription-modal-icon {
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 8px;
        background: var(--prescription-accent);
        box-shadow: none;
        color: #17283b;
    }

    .serving-prescription-modal-eyebrow {
        color: #f1bd72;
        letter-spacing: 0.14em;
    }

    .serving-prescription-modal-header .modal-title {
        color: #fff;
        font-size: 1.1rem;
        letter-spacing: 0.01em;
    }

    .serving-prescription-modal-subtitle {
        color: #c7d0d9;
    }

    .serving-prescription-modal .btn-close {
        filter: invert(1) grayscale(1) brightness(2);
        opacity: 0.8;
    }

    #modalPrescription .serving-prescription-modal-body {
        padding: 24px;
        background: var(--prescription-paper);
    }

    #modalPrescription .serving-prescription-layout {
        display: grid;
        grid-template-columns: minmax(245px, 0.68fr) minmax(0, 2fr);
        align-items: stretch;
        gap: 20px;
        margin: 0;
    }

    #modalPrescription .serving-prescription-layout > .serving-prescription-insured,
    #modalPrescription .serving-prescription-layout > .serving-prescription-main {
        width: auto;
        max-width: none;
        min-width: 0;
        margin: 0;
        padding: 0;
    }

    #modalPrescription .serving-prescription-insured {
        order: 0;
    }

    #modalPrescription .serving-prescription-main {
        order: 1;
    }

    #modalPrescription .insured-card {
        display: flex;
        height: 100%;
        flex-direction: column;
        border: 1px solid #314963;
        border-left: 4px solid var(--prescription-accent);
        border-radius: 7px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(23, 39, 58, 0.08);
    }

    #modalPrescription .insured-card-hero {
        padding: 20px;
        border: 0;
        border-bottom: 1px solid #40556c;
        background: var(--prescription-ink);
        color: #fff;
    }

    #modalPrescription .insured-card-kicker,
    #modalPrescription .insured-card-name > span,
    #modalPrescription .insured-card-rate-label {
        color: #d3dce5;
    }

    #modalPrescription .insured-card-tag {
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.08);
        color: #f1bd72;
    }

    #modalPrescription .insured-card-photo {
        border-radius: 7px;
        box-shadow: 0 0 0 2px var(--prescription-accent);
    }

    #modalPrescription .insured-card-name h4 {
        color: #fff;
    }

    #modalPrescription .insured-card-member {
        color: #d3dce5;
    }

    #modalPrescription .insured-card-rate {
        border-color: #40556c;
    }

    #modalPrescription .insured-card-rate strong {
        color: #f1bd72;
    }

    #modalPrescription .insured-card-rate-icon {
        border-radius: 6px;
        background: rgba(241, 189, 114, 0.15);
        color: #f1bd72;
    }

    #modalPrescription .insured-card-details {
        flex: 1;
        grid-template-columns: minmax(0, 1fr);
        align-content: start;
        gap: 0;
        padding: 8px 18px;
        background: #f8f7f3;
    }

    #modalPrescription .insured-detail-item {
        padding: 12px 4px;
        border: 0;
        border-bottom: 1px solid #e1e3e3;
        border-radius: 0;
        background: transparent;
    }

    #modalPrescription .insured-detail-item:last-child {
        border-bottom: 0;
    }

    #modalPrescription .insured-detail-icon {
        border-radius: 5px;
        background: #f3e7d5;
        color: #9a5d19;
    }

    #modalPrescription .insured-detail-item small {
        color: #687581;
    }

    #modalPrescription .insured-detail-item strong {
        color: #22364d;
    }

    #modalPrescription .simple-bon-form-panel {
        overflow: visible;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    #modalPrescription .simple-bon-summary {
        border: 0;
        border-radius: 7px;
        background: var(--prescription-ink);
        color: #fff;
    }

    #modalPrescription .simple-bon-summary-icon {
        border-radius: 6px;
        background: var(--prescription-accent);
        box-shadow: none;
        color: #17283b;
    }

    #modalPrescription .simple-bon-summary-eyebrow,
    #modalPrescription .simple-bon-products-heading .simple-bon-summary-eyebrow {
        color: #c17a22;
    }

    #modalPrescription .simple-bon-summary h3,
    #modalPrescription .simple-bon-summary p {
        color: #fff;
    }

    #modalPrescription .simple-bon-summary p {
        color: #c7d0d9;
    }

    #modalPrescription .simple-bon-rate {
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }

    #modalPrescription .simple-bon-affection-card,
    #modalPrescription .simple-bon-products-card,
    #modalPrescription .simple-bon-save {
        border: 1px solid #d6dce1;
        border-radius: 7px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(23, 39, 58, 0.045);
    }

    #modalPrescription .simple-bon-affection-card {
        border-left: 4px solid var(--prescription-accent);
    }

    #modalPrescription .simple-bon-affection-label {
        color: var(--prescription-ink);
    }

    #modalPrescription .simple-bon-affection-label i {
        border-radius: 5px;
        background: #f3e7d5;
        color: #9a5d19;
    }

    #modalPrescription .simple-bon-affection-card .form-control,
    #modalPrescription .simple-bon-affection-card .form-select,
    #modalPrescription .simple-bon-products-card .form-control,
    #modalPrescription .simple-bon-products-card .form-select {
        border-color: #cbd3dc;
        border-radius: 5px;
    }

    #modalPrescription .simple-bon-affection-card .form-control:focus,
    #modalPrescription .simple-bon-affection-card .form-select:focus,
    #modalPrescription .simple-bon-products-card .form-control:focus,
    #modalPrescription .simple-bon-products-card .form-select:focus {
        border-color: var(--prescription-accent);
        box-shadow: 0 0 0 3px rgba(193, 122, 34, 0.14);
    }

    #modalPrescription .simple-bon-affection-card .form-select,
    #modalPrescription .simple-bon-products-card .form-select {
        background-color: #fff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='m5 7.5 5 5 5-5' stroke='%239a5d19' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        color: var(--prescription-ink);
    }

    #modalPrescription .simple-bon-affection-card .form-select option,
    #modalPrescription .simple-bon-products-card .form-select option {
        background: #fff;
        color: var(--prescription-ink);
    }

    #modalPrescription .simple-bon-affection-card .form-select option:checked,
    #modalPrescription .simple-bon-products-card .form-select option:checked {
        background: var(--prescription-ink);
        color: #fff;
    }

    #modalPrescription .select2-container--default .select2-selection {
        border: 1px solid #cbd3dc;
        border-radius: 5px;
        background: #fff;
        color: var(--prescription-ink);
    }

    #modalPrescription .select2-container--default .select2-selection--single {
        height: 42px;
    }

    #modalPrescription .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--prescription-ink);
        line-height: 40px;
    }

    #modalPrescription .select2-container--default .select2-selection__placeholder {
        color: #78838d;
    }

    #modalPrescription .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
        right: 6px;
    }

    #modalPrescription .select2-container--default .select2-selection--single .select2-selection__arrow b {
        top: 50%;
        left: 50%;
        width: 8px;
        height: 8px;
        border: solid #9a5d19;
        border-width: 0 1.5px 1.5px 0;
        background: none;
        transform: translate(-50%, -70%) rotate(45deg);
    }

    #modalPrescription .select2-container--default.select2-container--focus .select2-selection,
    #modalPrescription .select2-container--default.select2-container--open .select2-selection {
        border-color: var(--prescription-accent);
        box-shadow: 0 0 0 3px rgba(193, 122, 34, 0.14);
    }

    #modalPrescription .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        padding: 3px 6px;
    }

    #modalPrescription .select2-container--default .select2-selection--multiple .select2-selection__choice {
        border: 1px solid #e7d5ba;
        border-radius: 4px;
        background: #faf4e9;
        color: #81511e;
    }

    #modalPrescription .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #81511e;
    }

    #modalPrescription .select2-dropdown {
        overflow: hidden;
        border: 1px solid #cbd3dc;
        border-radius: 5px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(23, 39, 58, 0.16);
    }

    #modalPrescription .select2-search--dropdown .select2-search__field {
        border: 1px solid #cbd3dc;
        border-radius: 4px;
        color: var(--prescription-ink);
    }

    #modalPrescription .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--prescription-accent);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(193, 122, 34, 0.14);
    }

    #modalPrescription .select2-results__option[aria-selected="true"] {
        background: var(--prescription-ink);
        color: #fff;
    }

    #modalPrescription .select2-results__option--highlighted:not([aria-selected="true"]) {
        background: #f8f0e5 !important;
        color: var(--prescription-ink) !important;
    }

    #modalPrescription .simple-bon-products-card > .row.card-header {
        padding: 20px 20px 14px;
        border-bottom: 1px solid #e0e4e8;
        background: #fff;
    }

    #modalPrescription .simple-bon-products-heading h3 {
        color: var(--prescription-ink);
    }

    #modalPrescription .simple-bon-products-heading h3 i {
        color: var(--prescription-accent);
    }

    #modalPrescription .simple-bon-products-badge {
        border-color: #e7d5ba;
        border-radius: 5px;
        background: #faf4e9;
        color: #81511e;
    }

    #modalPrescription .simple-bon-products-card .table thead th {
        border-color: var(--prescription-ink);
        background: #2e4661;
        color: #fff;
    }

    #modalPrescription .simple-bon-products-card .table tbody td {
        border-bottom-color: #e5e8eb;
    }

    #modalPrescription .simple-bon-products-card .table tbody tr:nth-child(even) > td {
        background: #f7f8f8;
    }

    #modalPrescription .simple-bon-products-card .table tbody tr:hover > td {
        background: #f8f0e5;
    }

    #modalPrescription .simple-bon-total-value,
    #modalPrescription .simple-bon-total-value:disabled {
        border-color: #d5dce2;
        color: var(--prescription-ink);
    }

    #modalPrescription .simple-bon-totals {
        border-top-color: #d9dfe4;
        background: #f4f5f5;
    }

    #modalPrescription .simple-bon-guarantee {
        border-color: #e7d5ba;
        border-radius: 5px;
        background: #faf4e9;
        color: #665438;
    }

    #modalPrescription .simple-bon-guarantee i,
    #modalPrescription .simple-bon-guarantee strong {
        color: #81511e;
    }

    #modalPrescription .simple-bon-save {
        border-top: 3px solid var(--prescription-accent);
        border-radius: 7px;
    }

    #modalPrescription .simple-bon-save-button {
        border: 1px solid var(--prescription-ink);
        border-radius: 5px;
        background: var(--prescription-ink);
        box-shadow: none;
        color: #fff;
    }

    #modalPrescription .simple-bon-save-button:hover,
    #modalPrescription .simple-bon-save-button:focus {
        border-color: #9a5d19;
        background: var(--prescription-accent);
        color: #17283b;
    }

    .serving-prescription-modal-footer .btn {
        border-radius: 5px;
    }

    @media (min-width: 1200px) {
        #modalPrescription .modal-dialog.modal-xl {
            width: calc(100vw - 120px);
            max-width: 1120px;
        }
    }

    @media (max-width: 1199.98px) {
        #modalPrescription .serving-prescription-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        #modalPrescription .insured-card {
            height: auto;
        }
    }

    @media (max-width: 575.98px) {
        .serving-prescription-modal-header {
            padding: 16px;
        }

        #modalPrescription .serving-prescription-modal-body {
            padding: 14px;
        }

        #modalPrescription .insured-card-hero {
            padding: 16px;
        }

        #modalPrescription .insured-card-details {
            padding: 6px 14px;
        }

        #modalPrescription .simple-bon-products-card > .row.card-header {
            padding: 16px 14px 12px;
        }
    }

</style>

<script>
    if ($('#prescription_en_ligne').val() === 'oui') {
        $('.a_cacher_si_bon_informatise').hide();
    }

    (function() {
        new bootstrap.Modal(document.getElementById('modalPrescription')).show();
    })();
</script>



<script>
$(document).ready(function () {
    $('#div_codpresta').hide();
    $('#bon_complementaire').val(0);
    $('#numeroBon').val($('#numbon').val());
    $('#section_save').hide();

});


window.Toast = Swal.mixin({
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
            title: '<font style="font-size: 10pt; color: #073460">Afin d\'éviter les rejets des bons de base PRINC\'EVAN (les grands bons), veuillez vérifier si le présent bon comporte le cachet et la signature du médecin. Nous vous prions de ne pas servir le bon si ces deux informations n\'y figurent pas.</font>'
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

        $('#zone_montant_2').text("Part PRINC'EVAN (Bon de base) "+taux_base+'%');

        $('#zone_montant_3').text("Part PRINC'EVAN (Bon confort) "+taux_confort+'%');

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

        $('#zone_montant_2').text("Part PRINC'EVAN "+taux_sogemad+'%');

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

        $('#zone_montant_2').text("Part PRINC'EVAN "+taux_sogemad+'%');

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

function initialiserBonSimple() {
    var sansAffection = $('#sans_affection').val() === 'oui';
    var codeAffectionBM = $('#code_affection_bm').val();
    var codeAffectionBI = $('#code_affection_bi').val();
    var affectionRenseignee = sansAffection ||
        (Array.isArray(codeAffectionBM) && codeAffectionBM.length > 0) ||
        (!Array.isArray(codeAffectionBM) && Boolean(codeAffectionBM)) ||
        Boolean(codeAffectionBI);

    $('.td_taux_mugefci').hide();
    $('.infos_confort').hide();
    $('#bon_complementaire').val(0);
    $('#type_de_complementarite').val('');
    $('#type_bon').val(0);
    $('#taux_couverture').val($('#taux_preferentiel').val());
    $('#affection_bi').val(codeAffectionBI || '');
    $('#affection_bm').val(codeAffectionBM || '');

    var tauxPreferentiel = parseInt($('#taux_preferentiel').val(), 10) || 0;
    $('#zone_montant_1').text('Part Assuré ' + (100 - tauxPreferentiel) + '%');
    $('#zone_montant_2').text('Part PRINC\'EVAN ' + tauxPreferentiel + '%');
    $('#infos_affections').toggle(!sansAffection);
    $('.simple-bon-affection-hint').toggle(!affectionRenseignee);
    $('#simpleBonAffectionRequired').toggle(!sansAffection && !affectionRenseignee);
    $('#section_products select[id^="pr_code_"]').prop('disabled', !affectionRenseignee);
    $('#section_save').hide();

    $('#section_products').show();
    calculDesMontants();
    if (affectionRenseignee && $('#modalPrescription').hasClass('show')) {
        verifierTousLesMedicaments();
    }
}
</script>
<script>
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
        // Auto-détection du mode MUGEFCI : évite d'attendre un changement manuel du select taux
        // avant d'appliquer les taux par ligne lors de la saisie des montants.
        var modeMugefciActif = (param === 'mugefci') || ($('#type_de_complementarite').val() == 'MUGEFCI');
        if(!modeMugefciActif){
            modeMugefciActif = $('#produits_info_table td.td_taux_mugefci:visible').length > 0;
        }
        if(modeMugefciActif){
            param = 'mugefci';
        }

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
            $('#zone_montant_2').text("Part PRINC'EVAN ");

            if(typeDeComplementarite == 'CONFORT') {
                $("#part_confort").val(ticket_moderateur);
                $("#part_assure").val(0);

                var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                var taux_assure = 100;
                var taux_base = parseInt($('#taux_preferentiel').val());

                $('#taux_confort').val(taux_confort);
                $('#zone_montant_1').text("Part Assuré "+taux_assure+'%'+"");
                $('#zone_montant_2').text("Part PRINC'EVAN (Bon de base) "+taux_base+'%'+"");
                $('#zone_montant_3').text("Part PRINC'EVAN (Bon confort) "+taux_confort+'%'+"");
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
                                $('#zone_montant_2').text("Part PRINC'EVAN (Bon de base) plafond garanti");
                                $('#zone_montant_3').text("Part PRINC'EVAN (Bon confort) plafond garanti");
                            }else{
                                $("#part_confort").val(nouveau_ticket_moderateur*1);
                                $("#part_assure").val(0);

                                var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                                var taux_assure = 100;
                                var taux_base = parseInt($('#taux_preferentiel').val());

                                $('#taux_confort').val(taux_confort);
                                $('#zone_montant_1').text("Part Assuré "+taux_assure+'%'+"");
                                $('#zone_montant_2').text("Part PRINC'EVAN (Bon de base) plafond garanti");
                                $('#zone_montant_3').text("Part PRINC'EVAN (Bon confort + surplus du plafond garanti)");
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
                            $('#zone_montant_2').text("Part PRINC'EVAN (Plafond garanti)");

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
                        $('#zone_montant_2').text("Part PRINC'EVAN ");

                        if(typeDeComplementarite == 'CONFORT') {
                            $("#part_confort").val(ticket_moderateur);
                            $("#part_assure").val(0);

                            var taux_confort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                            var taux_assure = 100;
                            var taux_base = parseInt($('#taux_preferentiel').val());

                            $('#taux_confort').val(taux_confort);
                            $('#zone_montant_1').text("Part Assuré "+taux_assure+'%'+"");
                            $('#zone_montant_2').text("Part PRINC'EVAN (Bon de base) "+taux_base+'%'+"");
                            $('#zone_montant_3').text("Part PRINC'EVAN (Bon confort) "+taux_confort+'%'+"");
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

$('.td_taux_mugefci').hide();
$('#section_save').hide();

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
        dropdownParent: $('#modalPrescription'),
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
<script>
    if (!$('#modalPrescription').hasClass('show')) {
        $('#modalPrescription').one('shown.bs.modal', verifierTousLesMedicaments);
    }
    $('#code_affection_bm').on('change', initialiserBonSimple);
    initialiserBonSimple();
</script>
