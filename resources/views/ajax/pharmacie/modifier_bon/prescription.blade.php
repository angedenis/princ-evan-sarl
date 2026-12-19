<?php use App\Models\All_model; $all_model = new All_model(); ?>
<div class="modal fade" id="modalPrescription" tabindex="-1" aria-labelledby="modalPrescriptionLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content serving-prescription-modal">
            <div class="modal-header serving-prescription-modal-header">
                <div class="serving-prescription-modal-heading">
                    <span class="serving-prescription-modal-icon"><i class="ti ti-edit" aria-hidden="true"></i></span>
                    <div>
                        <span class="serving-prescription-modal-eyebrow">Édition pharmacie</span>
                        <h5 class="modal-title" id="modalPrescriptionLabel">Modifier la prescription</h5>
                        <p class="serving-prescription-modal-subtitle">Ajustez les produits et quantités ; les montants sont recalculés avant l’enregistrement.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body modifier-prescription-modal-body">
<div class="container-xxl flex-grow-1 container-p-y modifier-bon-prescription">
    <div class="row modifier-bon-layout">
        <!-- Customer Content -->
        <div class="col-12 order-0 modifier-bon-products-column">
            <div class="card mb-4" id="special_confort">
                <div class="card-header">
                    <div class="row">
                        <label class="col-md-4 col-form-label"><strong>Nom & Prénom(s) du malade :</strong></label>
                        <div class="col-md-8">
                            <select id="matriculeConfort" onchange="rechercheInfosAssureConfort();" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="">Sélectionnez la personne concernée</option>
                                @foreach($membres as $membre)
                                <option value="{{$membre->matricule}}" @if($matriculeConfort == $membre->matricule) selected @endif>{{$membre->nomassure}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4 confort_interne" id="infos_affections">
                <div class="card-header">
                    <div class="row">
                        <label class="col-md-4 col-form-label"><strong>Code(s) Affections :</strong></label>
                        <div class="col-md-8">
                            @if(@$code_affection)
                                @php $affection = ""; @endphp
                                @foreach($code_affection as $value)
                                @php $affection = '['.$value.'] '.$affection; @endphp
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
            <div class="confort_interne">
                <div class="modifier-bon-type-summary">
                    <span class="modifier-bon-type-icon"><i class="ti ti-file-check" aria-hidden="true"></i></span>
                    <div>
                        <small>Mode de couverture enregistré</small>
                        <strong>
                            @if($type_bon == 1)
                                MUGEFCI
                            @elseif($type_bon == 2)
                                SOGEMAD Confort
                            @elseif($type_bon == 3)
                                CMU
                            @else
                                Bon simple
                            @endif
                        </strong>
                    </div>
                    <span class="modifier-bon-type-note">Conservé lors de la mise à jour</span>
                </div>
                <div class="card mb-4 infos_confort">
                    <div class="card-header">
                        <div class="row">
                            <label class="col-md-4 col-form-label">Numéro bon confort (* 7 chiffres) :</label>
                            <div class="col-md-2">
                                <input type="text" class="form-control" value="{{$infos_medicservis->numbon_confort}}" onfocusout=""  id='numbon_confort' style="color:black; font-weight:bold; font-size:12;" maxlength="8" onkeypress="return activate_number(event);">
                            </div>
                            <label class="col-md-4 col-form-label">Numéro de la carte confort :</label>
                            <div class="col-md-2">
                                <input type="text" class="form-control" value="{{$carte_confort}}"  id='carte_confort' style="color:black; font-weight:bold; font-size:12;" maxlength="7" onkeypress="return activate_number(event);">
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
            <div class="card mb-4" id='section_products'>
                <div class="row card-header">
                    <div class="col-12 modifier-bon-products-heading">
                        <div>
                            <span>Prescription · Édition</span>
                            <h3><i class="ti ti-pill" aria-hidden="true"></i> Médicaments prescrits</h3>
                            <p>Modifiez les produits, les prix et les quantités avant d’enregistrer.</p>
                        </div>
                        <span class="modifier-bon-products-badge"><i class="ti ti-edit" aria-hidden="true"></i> À modifier</span>
                    </div>
                    @if(!empty($infos_detailmedics[0]))
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:52%">Dénomination</th>
                                    <th style="width:16%">PU</th>
                                    <th style="width:14%">Qté</th>
                                    <th style="width:18%; text-align: center; font-weight: bold;">Montant</th>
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
                                        <option value="{{ $medicament->pr_code  }}" @if($medicament->pr_code == $value->pr_code) selected @endif>{{ $medicament->pr_nom }}</option>
                                            @endforeach
                                    </select>
                                  </td>
                                  <td>
                                      <input type="text" id="pu_{{$i}}" value="{{ $value->prixuni ?? '' }}" style="color:black; font-weight:bold; font-size:12;" autocomplete="off" maxlength="7" onkeypress="return activate_number(event);" class="form-control">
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
                                  <td>
                                    <input type="text" id="sous_total_{{$i}}" value="{{ $value->sous_total ?? '' }}" style="color:black; font-weight:bold; font-size:12; text-align:right" maxlength="7" class="form-control"  autocomplete="off" disabled>
                                  </td>
                               </tr>
                               @php $i++ ; $j++; @endphp
                               @endforeach
                               @if (($i-1 == 1) && ($prescription_en_ligne == 'non'))
                               @php $i = 2; @endphp
                                    @for ($i = 2; $i < 4; $i++)
                                    <tr id="row_{{$i}}">
                                        <td>
                                           <select id="pr_code_{{$i}}" onchange="verificationMedicament({{$i}});" class="select2 form-select form-select-lg" data-allow-clear="true">
                                               <option value="">Selectionnez le medicament</option>
                                                   @foreach ($medicaments as $medicament)
                                               <option value="{{ $medicament->pr_code  }}">{{ $medicament->pr_nom }}</option>
                                                   @endforeach
                                           </select>
                                         </td>
                                         <td>
                                             <input type="text" id="pu_{{$i}}" value="" style="color:black; font-weight:bold; font-size:12;" autocomplete="off" maxlength="7" onkeypress="return activate_number(event);" class="form-control">
                                         </td>
                                         <td>
                                         <select id="qte_{{$i}}" class="form-select" style="color:black; font-weight:bold; font-size:12;">
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
</select>
<input type="hidden" id="qtecache_{{$i}}" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                         </td>
                                         <td>
                                           <input type="text" id="sous_total_{{$i}}" value="" style="color:black; font-weight:bold; font-size:12; text-align:right" maxlength="7" class="form-control"  autocomplete="off" disabled>
                                         </td>
                                      </tr>
                                    @endfor
                               @elseif (($i-1 == 2 ) && ($prescription_en_ligne == 'non'))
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
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
</select>
<input type="hidden" id="qtecache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                </td>
                                <td>
                                    <input type="text" id="sous_total_3" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="7" onkeypress="return activate_number(event);" disabled>
                                </td>
                            </tr>

                               @endif
                             </tbody>
                        </table>
                    @else
                        <table class="table" id="produits_info_table">
                            <thead>
                                <tr>
                                    <th style="width:52%">Dénomination</th>
                                    <th style="width:16%">PU</th>
                                    <th style="width:14%">Qté</th>
                                    <th style="width:18%; text-align: center; font-weight: bold;">Montant</th>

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
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
</select>
<input type="hidden" id="qtecache_1" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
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
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
</select>
<input type="hidden" id="qtecache_2" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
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
        <option value="1" selected>1</option>
        <option value="2">2</option>
        <option value="3">3</option>
</select>
<input type="hidden" id="qtecache_3" value="3" style="color:black; font-weight:bold; font-size:12;" maxlength="7" autocomplete="off"  class="form-control" disabled>
                                    </td>
                                    <td>
                                        <input type="text" id="sous_total_3" style="color:black; font-weight:bold; font-size:12; text-align:right" class="form-control" maxlength="7" onkeypress="return activate_number(event);" disabled>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    @endif
                    <div class="row p-0 p-sm-4 modifier-bon-totals">
                        <div class="col-md-7 mb-md-0 mb-3">
                            <div class="modifier-bon-limit-note">
                                <i class="ti ti-shield-check" aria-hidden="true"></i>
                                <span>
                                    <strong>Plafond de garantie par bon</strong>
                                    <small>30 000 F CFA</small>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-5 d-flex justify-content-end">
                            <div class="invoice-calculations">
                                <div class="modifier-bon-totals-heading">Répartition financière</div>
                                <div class="mb-3 row">
                                    <label for="montant_total" class="col-md-7 col-form-label">Montant total</label>
                                    <div class="col-md-5">
                                      <input class="form-control modifier-bon-currency-value" type="text" id="montant_total" name="montant_total" disabled autocomplete="off" />
                                    </div>
                                </div>
                                <div class="mb-3 row ticket_moderateur">
                                    <label for="part_assure" class="col-md-7 col-form-label" id="zone_montant_1">Ticket Modérateur</label>
                                    <div class="col-md-5">
                                      <input class="form-control modifier-bon-currency-value" id="part_assure" name="part_assure" disabled autocomplete="off" />
                                    </div>
                                  </div>
                                  <div class="mb-3 row">
                                    <label for="part_sogemad" class="col-md-7 col-form-label" id="zone_montant_2">Part PRINC'EVAN</label>
                                    <div class="col-md-5">
                                      <input class="form-control modifier-bon-currency-value" type="text" id="part_sogemad" name="part_sogemad" disabled autocomplete="off" />
                                    </div>
                                  </div>
                                  {{-- <div class="mb-3 row infos_confort">
                                    <label for="html5-text-input" class="col-md-7 col-form-label" id="zone_montant_3">Part SOGEMAD (Bon Confort) </label>
                                    <div class="col-md-5">
                                      <input class="form-control" type="text" id="part_confort" name="part_confort" style="color:red; font-weight:bold; font-size:18px; text-align:right" disabled autocomplete="off"/>
                                    </div>
                                  </div> --}}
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
                <input type="hidden" id="numbon" class="form-control" value="{{ $numero_bon ?? '' }}" disabled>
            </div>
            <div class="card mb-4" id="section_save">
                <div class="card-body">
                    <div class="modifier-bon-save-actions">
                        <button onclick="saveVentePharmacie();" type="button" class="btn btn-warning btn-lg waves-effect waves-light" id="update_bon">
                            <i class="ti ti-edit me-2"></i> Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Customer Content -->

        <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-1 modifier-bon-context-column">
            <!-- Customer-detail Card -->
            <div class="card mb-4 modifier-bon-insured-card">
            <div class="card-body">
                <div class="customer-avatar-section">
                <div class="d-flex align-items-center flex-column">
                    <img class="img-fluid rounded my-3" src="{{$image_link}}" height="110" width="110" alt="Photo assuré" />
                    <div class="customer-info text-center">
                    <h4 class="mb-1">{{@$nomPat}}</h4>
                    <small><strong>Matricule : {{@$matricule}}</strong></small>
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
                <button class="btn btn-white text-primary w-100 fw-medium shadow-md" data-bs-target="#enableOTP" data-bs-toggle="modal" style="border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                    <i class="ti ti-phone me-2"></i> Nous contacter
                </button>
            </div>
            </div>

            <!-- /Plan Card -->
        </div>
        <!--/ Customer Sidebar -->
    </div>
</div>
</div>
</div>
</div>
</div>
<input type="hidden" id="bon_manuel" class="form-control" value="{{ $bonManuel }}" disabled>

<div id='retour_verif'></div>
<div id='retour_verif_medicament'></div>
<div id='div_retour_envoi'></div>
<div id='div_loader_enregistrement'></div>

<style>
    /* Breadcrumb moderne */
    .modifier-bon-prescription .breadcrumb-style1 {
        background: #f5f7fa;
        padding: 12px 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .modifier-bon-prescription .breadcrumb-style1 .breadcrumb-item + .breadcrumb-item::before {
        color: #5bccf6;
    }

    /* Cartes modernes */
    .modifier-bon-prescription .card {
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .modifier-bon-prescription .card:hover {
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.12) !important;
        transform: translateY(-2px);
    }

    .modifier-bon-prescription .card-header {
        background:  #f8f9fa;
        border-bottom: 1px solid rgba(91, 204, 246, 0.1);
        padding: 1.5rem;
    }

    /* Inputs et selects */
    .modifier-bon-prescription .form-control,
    .modifier-bon-prescription .form-select {
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }

    .modifier-bon-prescription .form-control:focus,
    .modifier-bon-prescription .form-select:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 0.2rem rgba(91, 204, 246, 0.15);
        transform: translateY(-1px);
    }

    /* Boutons */
    .modifier-bon-prescription .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
    }

    .modifier-bon-prescription .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
    }

    .modifier-bon-prescription .btn-primary {
        background: #5bccf6;
    }

    .modifier-bon-prescription .btn-success {
        background: #28a745;
    }

    .modifier-bon-prescription .btn-warning {
        background:#ff9800;
        color: white;
    }

    .modifier-bon-prescription .btn-lg {
        font-size: 14pt;
        padding: 12px 30px;
    }

    /* Badges */
    .modifier-bon-prescription .badge {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
    }

    .modifier-bon-prescription .bg-label-primary {
        background-color: rgba(91, 204, 246, 0.12) !important;
        color: #5bccf6 !important;
        border: 1px solid rgba(91, 204, 246, 0.2);
    }

    /* Tabs */
    .modifier-bon-prescription .nav-tabs {
        border-bottom: 2px solid #e9ecef;
    }

    .modifier-bon-prescription .nav-tabs .nav-link {
        border: none;
        color: #6c757d;
        padding: 12px 20px;
        transition: all 0.3s ease;
        border-radius: 8px 8px 0 0;
    }

    .modifier-bon-prescription .nav-tabs .nav-link:hover {
        background-color: rgba(91, 204, 246, 0.1);
        color: #5bccf6;
    }

    .modifier-bon-prescription .nav-tabs .nav-link.active {
        background: #5bccf6;
        color: white;
        font-weight: 600;
    }

    /* Tables */
    .modifier-bon-prescription .table {
        border-radius: 8px;
        overflow: hidden;
    }

    .modifier-bon-prescription .table thead th {
        background: #5bccf6;
        color: white;
        font-weight: 600;
        padding: 12px;
        border: none;
    }

    .modifier-bon-prescription .table tbody tr {
        transition: all 0.2s ease;
    }

    .modifier-bon-prescription .table tbody tr:hover {
        background-color: #f0f8ff;
        transform: scale(1.01);
    }

    .modifier-bon-prescription .table tbody td {
        padding: 12px;
        vertical-align: middle;
    }

    /* Avatar section */
    .modifier-bon-prescription .customer-avatar-section img {
        border: 4px solid #5bccf6;
        box-shadow: 0 4px 15px rgba(91, 204, 246, 0.3);
        transition: all 0.3s ease;
    }

    .modifier-bon-prescription .customer-avatar-section img:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(91, 204, 246, 0.4);
    }

    /* Info container */
    .modifier-bon-prescription .info-container ul li {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.2s ease;
    }

    .modifier-bon-prescription .info-container ul li:hover {
        background-color: #f8f9fa;
        padding-left: 10px;
    }

    .modifier-bon-prescription .info-container ul li:last-child {
        border-bottom: none;
    }

    /* Select2 customization */
    .modifier-bon-prescription .select2-container--default .select2-selection--single,
    .modifier-bon-prescription .select2-container--default .select2-selection--multiple {
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        padding: 6px;
        transition: all 0.3s ease;
    }

    .modifier-bon-prescription .select2-container--default.select2-container--focus .select2-selection--single,
    .modifier-bon-prescription .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #5bccf6;
        box-shadow: 0 0 0 0.2rem rgba(91, 204, 246, 0.15);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .modifier-bon-prescription .card-header {
            padding: 1rem;
        }

        .modifier-bon-prescription .btn-lg {
            font-size: 12pt;
            padding: 10px 20px;
        }

        .modifier-bon-prescription .breadcrumb-style1 {
            padding: 8px 12px;
        }
    }

    /* Animation entrée */
    @keyframes modifierBonFadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modifier-bon-prescription .card {
        animation: modifierBonFadeInUp 0.5s ease-out;
    }
</style>

<style>
    .modifier-bon-prescription {
        --modifier-brand: #a90f16;
        --modifier-brand-dark: #760c12;
        --modifier-ink: #243b45;
        --modifier-muted: #74828a;
        --modifier-border: #ecdede;
        max-width: 1480px;
        padding-top: 20px;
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

    #modalPrescription .modifier-prescription-modal-body {
        padding: 20px;
        background: #faf5f5;
    }

    #modalPrescription .modifier-bon-prescription {
        max-width: none;
        padding: 0;
    }

    .modifier-prescription-heading {
        position: relative;
        display: flex;
        min-height: 145px;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 24px clamp(22px, 4vw, 38px);
        border-radius: 18px;
        background: linear-gradient(118deg, #242831 0%, #3b292d 58%, #751d23 100%);
        box-shadow: 0 15px 32px rgba(106, 20, 26, 0.15);
    }

    .modifier-prescription-heading::after {
        position: absolute;
        top: -110px;
        right: 12%;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255, 255, 255, 0.035), 0 0 0 60px rgba(255, 255, 255, 0.025);
        content: "";
        pointer-events: none;
    }

    .modifier-prescription-heading > div,
    .modifier-prescription-heading-icon {
        position: relative;
        z-index: 1;
    }

    .modifier-prescription-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 7px;
        color: #ffd5d7;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .modifier-prescription-heading h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.6rem, 3.4vw, 2.25rem);
        font-weight: 760;
        letter-spacing: -0.035em;
    }

    .modifier-prescription-heading p {
        max-width: 620px;
        margin: 6px 0 0;
        color: rgba(255, 255, 255, 0.77);
        font-size: 0.86rem;
        line-height: 1.55;
    }

    .modifier-prescription-heading-icon {
        display: grid;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.11);
        color: #fff;
        font-size: 26px;
    }

    .modifier-bon-layout {
        align-items: start;
    }

    #modalPrescription .modifier-bon-context-column,
    #modalPrescription .modifier-bon-products-column > #special_confort,
    #modalPrescription .modifier-bon-products-column > #infos_affections,
    #modalPrescription .modifier-bon-products-column > .confort_interne {
        display: none !important;
    }

    .modifier-bon-type-summary {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0 0 16px;
        padding: 13px 15px;
        border: 1px solid #efd9da;
        border-left: 3px solid #a90f16;
        border-radius: 10px;
        background: linear-gradient(105deg, #fff7f7 0%, #fff 80%);
    }

    .modifier-bon-type-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 10px;
        background: #fbe9ea;
        color: #a90f16;
        font-size: 19px;
    }

    .modifier-bon-type-summary > div {
        display: grid;
        gap: 2px;
        min-width: 0;
    }

    .modifier-bon-type-summary small {
        color: #8c7375;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .modifier-bon-type-summary strong {
        color: #243b45;
        font-size: 0.88rem;
    }

    .modifier-bon-type-note {
        margin-left: auto;
        color: #8d171d;
        font-size: 0.7rem;
        font-weight: 650;
        text-align: right;
    }

    .modifier-bon-prescription .card {
        overflow: hidden;
        border: 1px solid var(--modifier-border);
        border-radius: 13px;
        box-shadow: 0 7px 19px rgba(91, 24, 28, 0.055);
        animation: none;
        transition: box-shadow 0.18s ease;
    }

    .modifier-bon-prescription .card:hover {
        box-shadow: 0 9px 23px rgba(91, 24, 28, 0.09) !important;
        transform: none;
    }

    .modifier-bon-prescription #special_confort,
    .modifier-bon-prescription #infos_affections,
    .modifier-bon-prescription .infos_confort,
    .modifier-bon-prescription #section_products,
    .modifier-bon-prescription #section_save,
    .modifier-bon-prescription .modifier-bon-insured-card {
        border-top: 3px solid var(--modifier-brand);
    }

    .modifier-bon-prescription .card-header {
        border-bottom: 1px solid #f0e2e2;
        background: linear-gradient(100deg, #fff8f8 0%, #fff 80%);
    }

    .modifier-bon-prescription .form-control,
    .modifier-bon-prescription .form-select {
        border-color: #e4d7d8;
        border-radius: 8px;
        color: var(--modifier-ink);
    }

    .modifier-bon-prescription .form-control:focus,
    .modifier-bon-prescription .form-select:focus {
        border-color: var(--modifier-brand);
        box-shadow: 0 0 0 3px rgba(169, 15, 22, 0.1);
        transform: none;
    }

    .modifier-bon-prescription .btn-primary,
    .modifier-bon-prescription .btn-success {
        border-color: var(--modifier-brand);
        background: linear-gradient(135deg, #a90f16 0%, #760c12 100%);
        color: #fff;
    }

    .modifier-bon-prescription .btn-primary:hover,
    .modifier-bon-prescription .btn-success:hover {
        background: #6f0b11;
        color: #fff;
    }

    .modifier-bon-prescription .btn-warning {
        background: linear-gradient(135deg, #a90f16 0%, #760c12 100%);
        color: #fff;
    }

    .modifier-bon-prescription .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 13px rgba(126, 16, 22, 0.16) !important;
    }

    .modifier-bon-prescription .bg-label-primary {
        border: 1px solid #efd6d8;
        background: #fff3f3 !important;
        color: #8d171d !important;
    }

    .modifier-bon-prescription .modifier-bon-tabs {
        overflow: hidden;
        border: 1px solid var(--modifier-border);
        border-top: 3px solid var(--modifier-brand);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 7px 19px rgba(91, 24, 28, 0.055);
    }

    .modifier-bon-prescription .nav-tabs {
        gap: 5px;
        padding: 8px 8px 0;
        border-bottom: 1px solid #efdfdf;
        background: #fff8f8;
    }

    .modifier-bon-prescription .nav-tabs .nav-link {
        min-height: 43px;
        border: 1px solid transparent;
        border-radius: 8px 8px 0 0;
        color: #6d6264;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .modifier-bon-prescription .nav-tabs .nav-link:hover {
        background: #fff0f1;
        color: var(--modifier-brand);
    }

    .modifier-bon-prescription .nav-tabs .nav-link.active {
        border-color: #efd6d8;
        border-bottom-color: #fff;
        background: #fff;
        color: var(--modifier-brand);
        box-shadow: inset 0 3px 0 var(--modifier-brand);
    }

    .modifier-bon-prescription .tab-content {
        padding: 17px;
        background: #fff;
    }

    .modifier-bon-prescription #section_products > .row.card-header {
        display: block;
        overflow-x: auto;
        margin: 0;
        padding: 0 0 14px;
        border: 0;
        background: #fff;
    }

    .modifier-bon-products-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 17px 19px 14px;
        border-bottom: 1px solid #f1e7e7;
    }

    .modifier-bon-products-heading > div > span {
        color: var(--modifier-brand);
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .modifier-bon-products-heading h3 {
        margin: 3px 0;
        color: var(--modifier-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .modifier-bon-products-heading h3 i {
        margin-right: 5px;
        color: var(--modifier-brand);
    }

    .modifier-bon-products-heading p {
        margin: 0;
        color: var(--modifier-muted);
        font-size: 0.75rem;
    }

    .modifier-bon-products-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
        padding: 6px 9px;
        border: 1px solid #efd9da;
        border-radius: 7px;
        background: #fff6f6;
        color: #8d171d;
        font-size: 0.7rem;
        font-weight: 750;
    }

    .modifier-bon-prescription #section_products .table {
        width: 100%;
        min-width: 760px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modifier-bon-prescription #section_products .table thead th {
        padding: 11px 12px;
        border: 0;
        border-top: 1px solid #8e1218;
        border-bottom: 1px solid #8e1218;
        background: var(--modifier-brand);
        color: #fff;
        font-size: 0.68rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .modifier-bon-prescription #section_products .table tbody td {
        padding: 10px 11px;
        border-bottom: 1px solid #f0e7e7;
        vertical-align: middle;
    }

    .modifier-bon-prescription #section_products .table tbody tr:hover {
        background: #fff5f5;
        transform: none;
    }

    .modifier-bon-prescription #section_products .form-control,
    .modifier-bon-prescription #section_products .form-select {
        min-height: 40px;
        border-color: #e4d7d8;
        border-radius: 7px;
        font-size: 0.81rem;
    }

    .modifier-bon-prescription #section_products input[id^="sous_total_"] {
        text-align: right;
    }

    .modifier-bon-prescription .modifier-bon-totals {
        align-items: center;
        margin: 0;
        padding: 14px 18px !important;
        border-top: 1px solid #f0dfdf;
        background: #fff8f8;
    }

    .modifier-bon-prescription .modifier-bon-totals .invoice-calculations {
        width: 100%;
        max-width: 470px;
    }

    .modifier-bon-prescription .modifier-bon-totals .col-form-label {
        color: #62757d;
        font-size: 0.78rem;
        font-weight: 650;
    }

    .modifier-bon-prescription .modifier-bon-totals .form-control {
        min-height: 38px;
        border-color: #eadcdd;
        color: var(--modifier-brand);
        font-size: 0.9rem;
        font-weight: 750;
        text-align: right;
    }

    .modifier-bon-prescription #section_save {
        border-top-width: 3px;
        background: #fff;
    }

    .modifier-bon-prescription #section_save .card-body {
        padding: 15px;
        background: #fff8f8;
    }

    .modifier-bon-save-actions {
        display: flex;
        justify-content: center;
    }

    .modifier-bon-prescription #update_bon {
        min-width: 240px;
        padding: 11px 24px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(135deg, #a90f16 0%, #760c12 100%);
        box-shadow: 0 6px 14px rgba(126, 16, 22, 0.19);
        color: #fff;
        font-size: 0.95rem;
        font-weight: 750;
    }

    .modifier-bon-prescription #update_bon:hover,
    .modifier-bon-prescription #update_bon:focus {
        background: #6f0b11;
        color: #fff;
    }

    .modifier-bon-insured-card .card-body {
        padding: 20px;
        background: linear-gradient(145deg, #fff7f7 0%, #fff 42%);
    }

    .modifier-bon-prescription .customer-avatar-section img {
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #e7c2c4, 0 5px 14px rgba(91, 24, 28, 0.12);
    }

    .modifier-bon-prescription .customer-avatar-section h4 {
        color: var(--modifier-ink);
        font-weight: 750;
    }

    .modifier-bon-prescription .customer-avatar-section small {
        color: #52676f;
    }

    .modifier-bon-prescription .info-container ul li {
        padding: 9px 0;
        border-bottom: 1px solid #f0e7e7;
    }

    .modifier-bon-prescription .info-container ul li:hover {
        padding-left: 5px;
        background: #fff8f8;
    }

    .modifier-bon-prescription .bg-gradient-primary {
        border: 0;
        background: linear-gradient(118deg, #242831 0%, #3b292d 58%, #751d23 100%) !important;
    }

    .modifier-bon-prescription .bg-gradient-primary .btn-white {
        color: var(--modifier-brand);
    }

    @media (max-width: 767.98px) {
        .modifier-bon-prescription {
            padding-right: 14px;
            padding-left: 14px;
        }

        .modifier-prescription-heading {
            min-height: 0;
            padding: 22px 18px;
        }

        .modifier-prescription-heading p {
            font-size: 0.78rem;
        }

        .modifier-bon-products-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .modifier-bon-prescription .nav-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
        }

        .modifier-bon-prescription .nav-tabs .nav-link {
            white-space: nowrap;
        }

        #modalPrescription .modifier-prescription-modal-body {
            padding: 12px;
        }

        .serving-prescription-modal-header {
            padding: 14px 16px;
        }

        .serving-prescription-modal-footer {
            padding: 14px 16px 18px;
        }
    }

    @media (max-width: 575.98px) {
        .modifier-prescription-heading-icon {
            display: none;
        }

        .modifier-bon-prescription .modifier-bon-totals {
            padding: 13px 10px !important;
        }

        .modifier-bon-type-summary {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .modifier-bon-type-note {
            width: 100%;
            margin-left: 49px;
            text-align: left;
        }
    }
</style>

<style>
    #modalPrescription .modal-dialog {
        width: calc(100vw - 32px);
        max-width: 1040px;
    }

    .serving-prescription-modal {
        --prescription-ink: #1d2e45;
        --prescription-muted: #65768a;
        --prescription-line: #d7e0eb;
        --prescription-canvas: #f3f6fa;
        --prescription-primary: #294d70;
        --prescription-accent: #12a59a;
        overflow: hidden;
        border: 0;
        border-top: 5px solid var(--prescription-accent);
        border-radius: 7px;
        box-shadow: 0 24px 70px rgba(18, 38, 61, 0.26);
    }

    .serving-prescription-modal-header {
        min-height: 92px;
        align-items: center;
        padding: 17px 24px;
        border: 0;
        border-bottom: 1px solid #29415e;
        background: #192f4a;
        color: #fff;
    }

    .serving-prescription-modal-heading {
        gap: 15px;
    }

    .serving-prescription-modal-icon {
        width: 46px;
        height: 46px;
        flex-basis: 46px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 6px;
        background: #12a59a;
        box-shadow: none;
        color: #fff;
        font-size: 21px;
    }

    .serving-prescription-modal-eyebrow {
        margin-bottom: 3px;
        color: #76ded2;
        font-size: 0.65rem;
        letter-spacing: 0.13em;
    }

    .serving-prescription-modal-header .modal-title {
        color: #fff;
        font-size: 1.12rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .serving-prescription-modal-subtitle {
        max-width: 680px;
        margin-top: 3px;
        color: #c1cfde;
        font-size: 0.78rem;
    }

    .serving-prescription-modal-header .btn-close {
        filter: invert(1);
        opacity: 0.78;
    }

    .serving-prescription-modal-header .btn-close:hover {
        opacity: 1;
    }

    #modalPrescription .modifier-prescription-modal-body {
        padding: 18px;
        background: var(--prescription-canvas);
    }

    #modalPrescription .modifier-bon-prescription {
        color: var(--prescription-ink);
    }

    .serving-prescription-modal .modifier-bon-prescription .card {
        border: 1px solid var(--prescription-line);
        border-radius: 6px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(27, 47, 70, 0.045);
    }

    .serving-prescription-modal .modifier-bon-prescription .card:hover {
        box-shadow: 0 3px 9px rgba(27, 47, 70, 0.07) !important;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products {
        border-top: 0;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products > .row.card-header {
        padding-bottom: 0;
    }

    .serving-prescription-modal .modifier-bon-products-heading {
        padding: 17px 20px 15px;
        border-bottom: 2px solid #e5ebf2;
    }

    .serving-prescription-modal .modifier-bon-products-heading > div > span {
        color: #25827f;
        font-size: 0.66rem;
        letter-spacing: 0.12em;
    }

    .serving-prescription-modal .modifier-bon-products-heading h3 {
        color: var(--prescription-ink);
        font-size: 1.08rem;
    }

    .serving-prescription-modal .modifier-bon-products-heading h3 i {
        color: var(--prescription-primary);
    }

    .serving-prescription-modal .modifier-bon-products-heading p {
        color: var(--prescription-muted);
        font-size: 0.78rem;
    }

    .serving-prescription-modal .modifier-bon-products-badge {
        padding: 7px 10px;
        border: 1px solid #b9e5df;
        border-radius: 4px;
        background: #e9f8f5;
        color: #176f6b;
        font-size: 0.72rem;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products .table {
        min-width: 760px;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products .table thead th {
        padding: 12px 13px;
        border-top: 0;
        border-bottom: 2px solid #12a59a;
        background: #eaf0f6;
        color: #314a66;
        font-size: 0.69rem;
        letter-spacing: 0.07em;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products .table tbody td {
        padding: 12px 13px;
        border-bottom: 1px solid #e7edf3;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products .table tbody tr:hover {
        background: #f5fafb;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products .form-control,
    .serving-prescription-modal .modifier-bon-prescription #section_products .form-select {
        min-height: 42px;
        border: 1px solid #cbd6e2;
        border-radius: 4px;
        background-color: #fff;
        color: var(--prescription-ink);
        font-size: 0.83rem;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_products .form-control:focus,
    .serving-prescription-modal .modifier-bon-prescription #section_products .form-select:focus {
        border-color: var(--prescription-accent);
        box-shadow: 0 0 0 3px rgba(18, 165, 154, 0.13);
    }

    .serving-prescription-modal .modifier-bon-prescription .select2-container--default .select2-selection--single,
    .serving-prescription-modal .modifier-bon-prescription .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        border: 1px solid #cbd6e2;
        border-radius: 4px;
        background: #fff;
    }

    .serving-prescription-modal .modifier-bon-prescription .select2-container--default.select2-container--focus .select2-selection--single,
    .serving-prescription-modal .modifier-bon-prescription .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: var(--prescription-accent);
        box-shadow: 0 0 0 3px rgba(18, 165, 154, 0.13);
    }

    .serving-prescription-modal .modifier-bon-totals {
        gap: 18px 0;
        padding: 18px 20px !important;
        border-top: 1px solid var(--prescription-line);
        background: #f3f6fa;
    }

    .serving-prescription-modal .modifier-bon-limit-note {
        display: flex;
        min-height: 74px;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid #c9e8e4;
        border-left: 4px solid var(--prescription-accent);
        border-radius: 4px;
        background: #fff;
        color: var(--prescription-primary);
    }

    .serving-prescription-modal .modifier-bon-limit-note > i {
        color: #168a83;
        font-size: 22px;
    }

    .serving-prescription-modal .modifier-bon-limit-note span {
        display: grid;
        gap: 3px;
    }

    .serving-prescription-modal .modifier-bon-limit-note strong {
        color: var(--prescription-muted);
        font-size: 0.72rem;
        font-weight: 650;
    }

    .serving-prescription-modal .modifier-bon-limit-note small {
        color: var(--prescription-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .serving-prescription-modal .modifier-bon-totals .invoice-calculations {
        max-width: 500px;
        padding: 12px 16px;
        border: 1px solid var(--prescription-line);
        border-radius: 4px;
        background: #fff;
    }

    .serving-prescription-modal .modifier-bon-totals-heading {
        margin-bottom: 5px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e7edf3;
        color: #60738a;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .serving-prescription-modal .modifier-bon-totals .invoice-calculations .mb-3.row {
        align-items: center;
        margin: 0 !important;
        padding: 7px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .serving-prescription-modal .modifier-bon-totals .invoice-calculations .mb-3.row:last-child {
        border-bottom: 0;
    }

    .serving-prescription-modal .modifier-bon-totals .col-form-label {
        color: #50647b;
        font-size: 0.78rem;
        font-weight: 650;
    }

    .serving-prescription-modal .modifier-bon-currency-value {
        min-height: 36px;
        padding: 5px 8px;
        border: 1px solid #d5dfe9;
        border-radius: 4px;
        background: #f5f8fb;
        color: var(--prescription-primary) !important;
        font-size: 0.86rem;
        font-weight: 750;
        text-align: right;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_save {
        margin-top: 12px;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .serving-prescription-modal .modifier-bon-prescription #section_save .card-body {
        display: flex;
        justify-content: flex-end;
        padding: 12px 0 0;
        background: transparent;
    }

    .serving-prescription-modal .modifier-bon-save-actions {
        justify-content: flex-end;
    }

    .serving-prescription-modal .modifier-bon-prescription #update_bon {
        min-width: 230px;
        min-height: 46px;
        padding: 11px 20px;
        border: 1px solid #107c75;
        border-radius: 4px;
        background: #107c75;
        box-shadow: none;
        color: #fff;
        font-size: 0.88rem;
        font-weight: 750;
        letter-spacing: 0.01em;
    }

    .serving-prescription-modal .modifier-bon-prescription #update_bon:hover,
    .serving-prescription-modal .modifier-bon-prescription #update_bon:focus-visible {
        border-color: #0c625d;
        background: #0c625d;
        box-shadow: 0 0 0 3px rgba(18, 165, 154, 0.18);
        color: #fff;
        transform: none;
    }

    .serving-prescription-modal .modifier-bon-prescription #update_bon:focus-visible,
    .serving-prescription-modal .modifier-bon-prescription .form-control:focus-visible,
    .serving-prescription-modal .modifier-bon-prescription .form-select:focus-visible {
        outline: 2px solid #12a59a;
        outline-offset: 2px;
    }

    @media (max-width: 767.98px) {
        .serving-prescription-modal-header {
            min-height: 0;
            padding: 15px 16px;
        }

        #modalPrescription .modifier-prescription-modal-body {
            padding: 11px;
        }

        .serving-prescription-modal .modifier-bon-products-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
            padding: 15px;
        }

        .serving-prescription-modal .modifier-bon-totals .invoice-calculations {
            max-width: none;
        }

        .serving-prescription-modal .modifier-bon-prescription #section_save .card-body {
            padding-top: 8px;
        }

        .serving-prescription-modal .modifier-bon-prescription #update_bon {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .serving-prescription-modal *,
        .serving-prescription-modal *::before,
        .serving-prescription-modal *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    new bootstrap.Modal(document.getElementById('modalPrescription')).show();
</script>

<script>
$(document).ready(function () {
    $('#div_codpresta').hide();
    $('#bon_complementaire').val(0);
    if (!$('#numeroBon').val()) {
        $('#numeroBon').val($('#numbon').val());
    }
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
    }
});


window.Toast = window.Toast || Swal.mixin({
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
var Toast = window.Toast;
</script>
<script>
var Toast = window.Toast || Swal.mixin({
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
window.Toast = Toast;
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
    if ($('.modifier-bon-prescription .nav-tabs').length) {
    $("#complementaire_mugefci").click(function(event){
        $('#section_products').hide('80');
        $('#type_de_complementarite').val('MUGEFCI');

        $('#bon_complementaire').val(1);

        $('#type_bon').val(1);

        $('.infos_confort').hide();

        $('#infos_affections').hide('80'); // Ajouté pour masquer le code affection

        $('#section_products').show('80');

        calculDesMontants();
    });

    $("#complementaire_confort").click(function(event){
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

        $('#zone_montant_2').text("Part PRINC'EVAN (Bon de base) "+taux_base+'%');

        $('#zone_montant_3').text("Part PRINC'EVAN (Bon confort) "+taux_confort+'%');

        $('#type_bon').val(2);

        $('#etape_info_assure').hide('80');

            $('#section_products').show('80');

        calculDesMontants();
    });

    $("#complementaire_cmu").click(function(event){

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

    });

    $("#non_complementaire").click(function(event){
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

        $('#zone_montant_2').text("Part PRINC'EVAN "+taux_sogemad+'%');

        $('#etape_valide_vente').hide('80');

        $('#etape_saisie_prod').hide('80');

        $('#etape_info_assure').hide('80');

        $('#etape_valide_vente').show('80');

        $('#etape_saisie_prod').show('80');

        $('.infos_confort').hide();

        $('#section_products').show('80');

        calculDesMontants();
    });

    }

    function initialiserModeBon() {
        var typeBonInitial = Number($('#type_bon').val() || 0);

        if ($('#bonManuel').val() == 'oui' || $('#bon_manuel').val() == 'oui') {
            return;
        }

        switch (typeBonInitial) {
            case 1:
                $('#type_de_complementarite').val('MUGEFCI');
                $('#bon_complementaire').val(1);
                $('#type_bon').val(1);
                $('.infos_confort').hide();
                $('#infos_affections').hide('80');
                $('#section_products').show('80');
                calculDesMontants();
                break;

            case 2:
                $('#infos_affections').show('80');
                $('#bon_complementaire').val(2);
                $('#type_de_complementarite').val('CONFORT');
                $('#affection_bi').val($('#code_affection_bi').val());
                $('#affection_bm').val($('#code_affection_bm').val());
                $('.infos_confort').show('80');
                $('#taux_couverture').val($('#taux_preferentiel').val());

                var tauxConfort = parseInt(100) - parseInt($('#taux_preferentiel').val());
                var tauxBase = parseInt($('#taux_preferentiel').val());

                $('#taux_confort').val(tauxConfort);
                $('#zone_montant_1').text('Part Assuré 100%');
                $('#zone_montant_2').text('Part PRINC\'EVAN (Bon de base) ' + tauxBase + '%');
                $('#zone_montant_3').text('Part PRINC\'EVAN (Bon confort) ' + tauxConfort + '%');
                $('#type_bon').val(2);
                $('#section_products').show('80');
                calculDesMontants();
                break;

            case 3:
                $('#bon_complementaire').val(3);
                $('#type_de_complementarite').val('CMU');
                $('#taux_couverture').val(30);
                $('#zone_montant_1').text('Part CMU 70%');
                $('#zone_montant_2').text('Part PRINC\'EVAN 30%');
                $('#type_bon').val(3);
                $('.infos_confort').hide();
                $('#infos_affections').hide();
                $('#section_products').show('80');
                calculDesMontants();
                break;

            default:
                $('#bon_complementaire').val(0);
                $('#type_de_complementarite').val('');
                $('#taux_couverture').val($('#taux_preferentiel').val());

                var tauxAssure = parseInt(100) - parseInt($('#taux_preferentiel').val());
                var tauxSogemad = parseInt($('#taux_preferentiel').val());

                $('#zone_montant_1').text('Part Assuré ' + tauxAssure + '%');
                $('#zone_montant_2').text('Part PRINC\'EVAN ' + tauxSogemad + '%');
                $('#type_bon').val(0);
                $('.infos_confort').hide();
                if ($('#sans_affection').val() == 'oui') {
                    $('#infos_affections').hide();
                } else {
                    $('#infos_affections').show('80');
                }
                $('#section_products').show('80');
                calculDesMontants();
                break;
        }
    }

    initialiserModeBon();
});
</script>
<script>
var Toast = window.Toast || Swal.mixin({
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
window.Toast = Toast;

    function calcule_montant_avec_taux()
    {
        calculDesMontants();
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

        calculDesMontants();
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

        calculDesMontants();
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

        calculDesMontants();
    });

    $('#modalPrescription')
        .off('input.modifierBonCalculs', '#produits_info_table input[id^="pu_"]')
        .on('input.modifierBonCalculs', '#produits_info_table input[id^="pu_"]', calcule_montant_avec_taux)
        .off('change.modifierBonCalculs', '#produits_info_table select[id^="pr_code_"]')
        .on('change.modifierBonCalculs', '#produits_info_table select[id^="pr_code_"]', calcule_montant_avec_taux);

    if(($("#qte_1").val() == 0) || ($("#qte_1").val() == "") || ($("#qte_2").val() == 0) || ($("#qte_2").val() == "") || ($("#qte_3").val() == 0) || ($("#qte_3").val() == "")) {
        calculDesMontants();
    }

    if(($("#pu_1").val() == 0) || ($("#pu_1").val() == "") || ($("#pu_2").val() == 0) || ($("#pu_2").val() == "") || ($("#pu_3").val() == 0) || ($("#pu_3").val() == "")) {
        calculDesMontants();
    }


    function calculDesMontants()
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
            $("#part_confort").val(0);
        // Récuperer le taux de couverture de l'assuré
        var tauxCouvertureValue = $('#taux_couverture').val();
        if (tauxCouvertureValue === '' || tauxCouvertureValue === null) {
            tauxCouvertureValue = $('#taux_preferentiel').val();
            $('#taux_couverture').val(tauxCouvertureValue);
        }
        var taux_couverture = Number(tauxCouvertureValue);
        if (!Number.isFinite(taux_couverture)) {
            taux_couverture = 0;
        }
        // Récuperer le nombre de ligne que comporte le tableau
        var tableProduitsLength = $("#produits_info_table tbody tr").length;
        // Déclarer et initialiser les variables
        var montantTotalGeneral = 0;
        var total_brut = 0 ;
        // Faire une boucle pour récupérer le prix unitaire, la quantité et calculer le montant de chaque ligne du tableau
        for(x = 0; x < tableProduitsLength; x++)
        {
            var tr = $("#produits_info_table tbody tr")[x];
            var count = $(tr).attr('id');
            count = count.substring(4);
            var pu = Number($("#pu_"+count).val()) || 0;
            var qte = Number($("#qte_"+count).val()) || 0;
            var sousTotalDeLigne = pu * qte;
            $("#sous_total_"+count).val(sousTotalDeLigne);
            total_brut += sousTotalDeLigne;
            montantTotalGeneral += sousTotalDeLigne;
        }

        $("#montant_total").val(total_brut) ;

        var valeur_taux = (100 - taux_couverture)/100 ;

        var typeDeComplementarite = $('#type_de_complementarite').val();

        var ticket_moderateur = total_brut * valeur_taux;
        var part_assurance = montantTotalGeneral - ticket_moderateur;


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

    $('#modalPrescription')
        .off('shown.bs.modal.modifierBonCalculs')
        .on('shown.bs.modal.modifierBonCalculs', calcule_montant_avec_taux);

    $(function () {
        calcule_montant_avec_taux();
    });

$('#verifier_bon_confort').hide('80');

$("#numbon_confort").keyup(function(){
    if ($("#numbon_confort").val() == '') {
        $('#verifier_bon_confort').hide('80');
    }else{
        $('#verifier_bon_confort').show('80');
    }
});


$("#carte_confort").keyup(function(){
    if ($("#carte_confort").val() == '') {
        $('#verifier_bon_confort').hide('80');
    }else{
        $('#verifier_bon_confort').show('80');
    }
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

</script>
<script>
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

