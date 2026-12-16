@php
    use App\Models\All_model;
    $all_model = new All_model();
@endphp
<div class="row card-body beneficiaire-wrapper">
    <div class="col-xl-12">
        <header class="beneficiaire-intro">
            <div>
                <h2>Ajouter un bénéficiaire</h2>
                <p>Renseignez les informations personnelles et les paramètres de couverture.</p>
            </div>
            <span class="beneficiaire-intro-icon" aria-hidden="true"><i class="ti ti-user-plus"></i></span>
        </header>
        <div class="nav-align-top mb-4">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                    <div class="card-body">
                        <div class="row info-card">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-2 col-form-label">Police :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{$resultat[0]->polrempl}}</span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Compagnie :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{$resultat[0]->libcomp}}</span>
                                    </div>
                                    <div class="col-md-2 col-form-label">N° de carte :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->numcart ?? 'Aucun numéro'}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Client :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->nomcli}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Effet :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr($resultat[0]->dateff)}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Echéance :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr($resultat[0]->datech)}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Famille :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{$resultat[0]->numfam}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Matricule :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{$resultat[0]->matricule}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Nom :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->nom}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Prénoms :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->prenoms}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Carte éditée :</div>
                                    <div class="col-md-4 col-form-label">
                                    @if($resultat[0]->carte == 1)
                                        <label class="switch switch-primary">
                                            <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                            <input id="checkbox_carte_editee" type="checkbox" class="switch-input" checked="" disabled>
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    @else
                                        <label class="switch switch-primary">
                                            <span class="switch-label"style="font-size: 12pt;"><strong>Non</strong></span>
                                            <input id="checkbox_carte_editee" type="checkbox" class="switch-input" disabled>
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    @endif
                                    </div>
                                    <div class="col-md-2 col-form-label">Assurance :</div>
                                    <div class="form-check col-md-4 col-form-label">
                                        @if($resultat[0]->replik == 1)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                                <input id="adherent_deja_assure" type="checkbox" class="switch-input" checked="" disabled>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @else
                                            <label class="switch switch-primary">
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Non</strong></span>
                                                <input id="adherent_deja_assure" type="checkbox" class="switch-input" disabled>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <br>
                                <center>
                                    <img onclick="selectionne_img_famille('photo_{{$resultat[0]->matricule}}');" id="div_photo_{{$resultat[0]->matricule}}" class="photo-frame" src="{{photo_assure($resultat[0]->matricule)}}">
                                </center><br>
                                <input style="display: none;" onchange="upload_image_famille('{{$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{$resultat[0]->matricule}}" id="photo_{{$resultat[0]->matricule}}" type="file" />
                            </div>
                        </div>
                        <br>
                        <nav class="beneficiary-wizard-nav" aria-label="Étapes du bénéficiaire">
                            <button type="button" class="beneficiary-wizard-step active" data-step-target="1">
                                <span>1</span><strong>Identité</strong>
                            </button>
                            <button type="button" class="beneficiary-wizard-step" data-step-target="2">
                                <span>2</span><strong>Administratif</strong>
                            </button>
                            <button type="button" class="beneficiary-wizard-step" data-step-target="3">
                                <span>3</span><strong>Tarification</strong>
                            </button>
                            <button type="button" class="beneficiary-wizard-step" data-step-target="4">
                                <span>4</span><strong>Plafonds</strong>
                            </button>
                        </nav>
                        <div class="beneficiary-wizard-step-panel active" data-step="1">
                        <div class="section-banner">
                            <span class="section-banner-title">Renseignez les informations du bénéficiaire</span>
                        </div>
                        <div class="row p-sm-4 p-0 photo-card">
                            <div class="col-md-4 mb-md-0 mb-4 ps-0"></div>
                            <div class="col-md-4 mb-md-0 mb-4 ps-0">
                                <center>
                                <img onclick="selectionne_img('photo_1');" id="div_photo_1" class="photo-frame" src="{{config('app.url')}}public/thm/img/icone_ajouter_photo.png">
                                </center>
                                <input style="display: none;" onchange="loadFile(event)" accept="image/png" name="photo_1" id="photo_1" type="file" />
                                <br>
                                <span id="retour_matricule_beneficiaire" style="font-size: 14pt; width: 100%; margin-bottom: 5px;" class="badge bg-danger retour_creation_adherent"></span>
                                <span id="retour_nom_prenoms_beneficiaire" style="font-size: 14pt; width: 100%;" class="badge bg-danger retour_creation_adherent"></span>
                            </div>
                        </div>
                        <div class="row form-card">
                            <div class="col-md-3 col-form-label">
                                <label for="nom_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Nom * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="nom_beneficiaire" placeholder="Saisir le nom du bénéficiaire" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="prenoms_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Prénoms * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="prenoms_beneficiaire" placeholder="Prénoms du bénéficiaire" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="datenais_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de naissance * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" max="{{date('Y-m-d')}}" class="form-control" type="date" id="datenais_beneficiaire" placeholder="Date de naissance" value="">
                                <span id="retour_age_beneficiaire" style="font-size: 10pt;  margin-top:6px; display:flex;" class="badge bg-danger retour_creation_adherent"></span>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="lieu_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Lieu de naissance * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="lieu_beneficiaire" placeholder="Lieu de naissance du bénéficiaire" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="profession_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Profession * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="profession_beneficiaire" placeholder="Profession du bénéficiaire" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="sexe_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Sexe * :</strong></label>
                                <select id="sexe_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le sexe</option>
                                    <option value="1">Masculin</option>
                                    <option value="2">Féminin</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="filiation_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Filiation *:</strong></label>
                                <select id="filiation_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la filiation</option>
                                    @foreach($filiations as $value)
                                        @if($value->codefiliation != 1) <option value="{{$value->codefiliation}}">{{$value->libfiliation}}</option> @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_incorporation_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date d'incorporation * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" max="{{date('Y-m-d')}}" class="form-control" type="date" id="date_incorporation_beneficiaire" placeholder="Date d'incorporation">
                            </div>
                        </div>
                        </div>
                        <div class="beneficiary-wizard-step-panel" data-step="2">
                        <div class="section-banner"><span class="section-banner-title">Informations administratives</span></div>
                        <div class="row form-card">
                            <div class="col-md-3 col-form-label">
                                <label for="date_certificat_frequentataion_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de certificat fréquent. :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_certificat_frequentataion_beneficiaire" placeholder="Date de certificat" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_certificat_tutelle_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date certificat tutelle :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_certificat_tutelle_beneficiaire" placeholder="Date de tutelle" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_suspension_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de suspension :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_suspension_beneficiaire" placeholder="Date de suspension" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_retrait_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date de retrait :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_retrait_beneficiaire" placeholder="Date de retrait" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="motif_suspension_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif de suspension :</strong></label>
                                <textarea class="form-control" id="motif_suspension_beneficiaire" rows="1" placeholder="Motif de suspension" style="font-weight: bold;"></textarea>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="motif_retrait_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif de retrait :</strong></label>
                                <textarea class="form-control" id="motif_retrait_beneficiaire" rows="1" placeholder="Motif de retrait" style="font-weight: bold;"></textarea>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="matricule_cnam_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Matricule CNAM :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="matricule_cnam_beneficiaire" placeholder="Saisir le matricule CNAM" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="matricule_confort_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Matricule CONFORT :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="matricule_confort_beneficiaire" placeholder="Saisir le matricule CONFORT" value="">
                            </div>
                        </div>
                        </div>
                        <div class="beneficiary-wizard-step-panel" data-step="3">
                        <div class="section-banner"><span class="section-banner-title">Tarification et pathologies</span></div>
                        <div class="row form-card">
                            <div class="col-md-3 col-form-label">
                                <label for="type_tarification_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Tarification bénéficiaire :</strong></label>
                                <select id="type_tarification_beneficiaire" class="select2 form-select form-select-lg">
                                    @if($resultat[0]->type_tarif == 'AM') <option value="AM" selected>Régime auto financé</option> @endif
                                    @if($resultat[0]->type_tarif == 'AP') <option value="AP" selected>Régime assurance</option> @endif
                                    @if($resultat[0]->type_tarif == 'N') <option value="N" selected>Régime normal</option> @endif
                                    @if($resultat[0]->type_tarif == 'PB') <option value="PB" selected>Régime prime basse</option> @endif
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="taux_majoration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Taux Majoration :</strong></label>
                                <select id="taux_majoration_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Pas de pathologie</option>
                                    <option value="10">10% de taux</option>
                                    <option value="20">20% de taux</option>
                                    <option value="30">30% de taux</option>
                                    <option value="65">65% de taux</option>
                                    <option value="70">70% de taux</option>
                                    <option value="80">80% de taux</option>
                                    <option value="90">90% de taux</option>
                                    <option value="100">100% de taux</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="accord_majoration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Accord de majoration :</strong></label>
                                <select id="accord_majoration_beneficiaire" class="select2 form-select form-select-lg">
                                    <option value="0">Choisir l'accord</option>
                                    <option value="1">Majoration acceptée</option>
                                    <option value="2">Majoration refusée</option>
                                    <option value="3">Majoration annulée</option>
                                    <option value="4">Accord de 24H</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_declaration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date déclaration :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_declaration_beneficiaire" value="">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_annulation_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Date d'annulation :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_annulation_beneficiaire" value="">
                            </div>
                            <div class="col-md-3 col-form-label select2-primary">
                                <label for="pathologie_chronique_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Pathologies chroniques :</strong></label>
                                <select id="pathologie_chronique_beneficiaire" class="select2 form-select-primary select2-hidden-accessible" multiple="">
                                    @foreach($pathologie as $value)
                                        <option value="{{$value->codpat}}" data-select2-id="{{$value->codpat}}">{{$value->libelle}} [ {{$value->codpat}} ] </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label select2-primary">
                                <label for="motif_majoration_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Motif de la majoration :</strong></label>
                                <textarea class="form-control" id="motif_majoration_beneficiaire" rows="1" placeholder="Motif de la majoration" style="font-weight: bold;">{{$medicaments_interdits[0]->motifmajor ?? ''}}</textarea>
                            </div>
                        </div>
                        </div>
                        <div class="beneficiary-wizard-step-panel" data-step="4">
                        <div class="section-banner"><span class="section-banner-title">Plafonds de prise en charge</span></div>
                        <div class="row form-card">
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_mensuel_individuel_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond mensuel individuel :</strong></label>
                                <input autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_mensuel_individuel_beneficiaire" placeholder="Plafond individuel mensuel" value="{{$resultat[0]->plafpharmacie}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_mensuel_famille_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond mensuel par famille :</strong></label>
                                <input autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_mensuel_famille_beneficiaire" placeholder="Plafond mensuel par famille" value="{{$resultat[0]->plafond_mensuel_fam}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_annuel_individuel_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond annuel individuel :</strong></label>
                                <input autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_annuel_individuel_beneficiaire" placeholder="Plafond individuel annuel" value="{{$resultat[0]->plafannuelpharm}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="plafond_annuel_famille_beneficiaire" class="form-label" style="font-size: 12pt;"><strong>Plafond annuel par famille :</strong></label>
                                <input autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_annuel_famille_beneficiaire" placeholder="Saisir le matricule CONFORT" value="{{$resultat[0]->plafond_annuel_fam}}">
                            </div>
                        </div>
                        </div>
                    </div>
                    <br>
                    <div id="boutons_ajout_beneficiaire">
                        <div class="action-bar">
                            <div class="beneficiary-wizard-actions">
                                <button type="button" id="beneficiary-wizard-prev" class="btn btn-outline-secondary rounded-pill">
                                    <i class="ti ti-arrow-left me-1"></i> Précédent
                                </button>
                                <button type="button" id="beneficiary-wizard-next" class="btn beneficiary-wizard-next rounded-pill">
                                    Suivant <i class="ti ti-arrow-right ms-1"></i>
                                </button>
                            </div>
                            <center class="beneficiary-wizard-save">
                                <!--<button onclick="enregistrer_beneficiaire('{{$resultat[0]->polrempl}}', '{{$resultat[0]->numfam}}', '{{$num_membre ?? ''}}', '{{$resultat[0]->codprod}}');" class="btn rounded-pill btn-primary waves-effect waves-light btn-shadow">-->
                                <button id="btn_enregistrer_beneficiaire" type="button" data-pol="{{$resultat[0]->polrempl}}" data-numfam="{{$resultat[0]->numfam}}" data-nummembre="{{$num_membre ?? ''}}" data-codprod="{{$resultat[0]->codprod}}" class="btn rounded-pill btn-primary waves-effect waves-light btn-shadow">
                                    <i class="ti ti-user me-1"></i> Enregistrer le bénéficiaire
                                </button>
                                <button data-bs-dismiss="modal" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light btn-shadow">
                                    <i class="tf-icons ti ti-x ti-xs me-1"></i> Fermer la fenêtre
                                </button>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour_beneficiaire"></div>
<input type="hidden" id="police_beneficiaire" value="{{$resultat[0]->polrempl}}">
<input type="hidden" id="compagnie_beneficiaire" value="{{$resultat[0]->libcomp}}">
<input type="hidden" id="numfam_beneficiaire" value="{{$resultat[0]->numfam}}">
<input type="hidden" id="codprod" value="{{$resultat[0]->codprod}}">
<input type="hidden" id="date_adhesion" value="{{$resultat[0]->datadh}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<style>
    .beneficiaire-wrapper {
        --beneficiaire-red: #d71920;
        --beneficiaire-red-dark: #a90f16;
        --beneficiaire-ink: #20232a;
        --beneficiaire-muted: #707783;
        --beneficiaire-line: #e5e7eb;
        --beneficiaire-canvas: #f3f4f6;
        color: var(--beneficiaire-ink);
    }

    .beneficiaire-wrapper .beneficiaire-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 16px;
        padding: 17px 18px;
        border: 1px solid #f0c5c7;
        border-radius: 14px;
        background: linear-gradient(135deg, #20232a 0%, #30343c 72%, #6c2428 100%);
        color: #fff;
    }

    .beneficiaire-wrapper .beneficiaire-intro h2 {
        margin: 0 0 3px;
        color: #fff;
        font-size: 1.22rem;
        font-weight: 800;
    }

    .beneficiaire-wrapper .beneficiaire-intro p {
        margin: 0;
        color: #d6d9df;
        font-size: 0.82rem;
    }

    .beneficiaire-wrapper .beneficiary-wizard-nav {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        margin: 4px 0 14px;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step {
        display: flex;
        min-height: 48px;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border: 1px solid var(--beneficiaire-line);
        border-radius: 10px;
        background: #fff;
        color: var(--beneficiaire-muted);
        text-align: left;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step span {
        display: grid;
        width: 26px;
        height: 26px;
        flex: 0 0 26px;
        place-items: center;
        border-radius: 50%;
        background: #eceef1;
        color: #626873;
        font-size: 0.76rem;
        font-weight: 800;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step strong {
        font-size: 0.76rem;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step.active {
        border-color: #efb8bb;
        background: #fff7f7;
        color: var(--beneficiaire-red-dark);
    }

    .beneficiaire-wrapper .beneficiary-wizard-step.active span {
        background: var(--beneficiaire-red);
        color: #fff;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step.completed span {
        background: var(--beneficiaire-ink);
        color: #fff;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step-panel {
        display: none;
    }

    .beneficiaire-wrapper .beneficiary-wizard-step-panel.active {
        display: block;
        animation: beneficiaryStepIn .18s ease-out;
    }

    @keyframes beneficiaryStepIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .beneficiaire-wrapper .beneficiaire-intro-icon {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 12px;
        background: rgba(255,255,255,.08);
        color: #fff;
        font-size: 1.25rem;
    }

    .beneficiaire-wrapper .info-card,
    .beneficiaire-wrapper .form-card {
        border: 1px solid var(--beneficiaire-line);
        border-top: 3px solid var(--beneficiaire-red);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 10px 26px rgba(32,35,42,.07);
        font-size: 0.82rem;
        padding: 14px 12px;
        margin-left: 0;
        margin-right: 0;
    }

    .beneficiaire-wrapper .info-card {
        background: linear-gradient(180deg, #fafafa 0%, #fff 75%);
    }

    .beneficiaire-wrapper .form-card .col-form-label,
    .beneficiaire-wrapper .info-card .col-form-label {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .beneficiaire-wrapper .form-card .form-label {
        margin: 0;
        color: #454b55;
        font-size: 0.78rem;
    }

    .beneficiaire-wrapper .section-divider {
        height: 1px;
        margin: 16px 4px;
        background: #eceef1;
    }

    .beneficiaire-wrapper .badge.bg-label-primary {
        background: #f2f4f6 !important;
        color: var(--beneficiaire-ink) !important;
        border: 1px solid #e3e5e8;
        border-radius: 8px;
        padding: 7px 9px;
        box-shadow: none;
    }

    .beneficiaire-wrapper .photo-card {
        border: 1px dashed #dfe2e6;
        border-radius: 12px;
        background: var(--beneficiaire-canvas);
        box-shadow: none;
        margin: 10px 0 6px;
    }

    .beneficiaire-wrapper .section-banner {
        display: flex;
        min-height: 42px;
        align-items: center;
        padding: 9px 14px;
        margin: 8px 0 14px;
        border: 0;
        border-left: 4px solid var(--beneficiaire-red);
        border-radius: 9px;
        background: var(--beneficiaire-ink);
        box-shadow: none;
    }

    .beneficiaire-wrapper .section-banner-title {
        color: #fff;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: .06em;
    }

    .beneficiaire-wrapper .photo-frame {
        width: 200px;
        height: 210px;
        border: 2px solid #e1e4e8;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 8px 18px rgba(32,35,42,.12);
        cursor: pointer;
        transition: transform .18s ease, border-color .18s ease;
    }

    .beneficiaire-wrapper .photo-frame:hover {
        border-color: var(--beneficiaire-red);
        transform: translateY(-2px);
    }

    .beneficiaire-wrapper .action-bar {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid var(--beneficiaire-line);
        border-radius: 12px;
        background: #fafafa;
        box-shadow: none;
    }

    .beneficiaire-wrapper .beneficiary-wizard-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .beneficiaire-wrapper .beneficiary-wizard-next {
        border: 0;
        background: var(--beneficiaire-ink);
        color: #fff;
    }

    .beneficiaire-wrapper .beneficiary-wizard-save {
        display: none;
        margin-top: 10px;
    }

    .beneficiaire-wrapper .beneficiary-wizard-save.active {
        display: block;
    }

    .beneficiaire-wrapper .btn-shadow {
        min-height: 42px;
        padding: 9px 16px;
        box-shadow: none;
    }

    #btn_enregistrer_beneficiaire {
        border: 0;
        background: linear-gradient(110deg, var(--beneficiaire-red), var(--beneficiaire-red-dark));
        color: #fff;
    }

    .beneficiaire-wrapper .form-control,
    .beneficiaire-wrapper .form-select {
        min-height: 44px;
        border: 1px solid #dfe3e7;
        border-radius: 9px;
        background: #fff;
        box-shadow: none;
    }

    .beneficiaire-wrapper .form-control:focus,
    .beneficiaire-wrapper .form-select:focus {
        border-color: var(--beneficiaire-red);
        box-shadow: 0 0 0 3px rgba(215,25,32,.10);
    }

    @media (max-width: 767.98px) {
        .beneficiaire-wrapper .beneficiaire-intro {
            align-items: flex-start;
        }

        .beneficiaire-wrapper .beneficiary-wizard-nav {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .beneficiaire-wrapper .beneficiary-wizard-step {
            min-height: 44px;
        }

        .beneficiaire-wrapper .beneficiary-wizard-actions {
            width: 100%;
        }

        .beneficiaire-wrapper .photo-frame {
            width: 150px;
            height: 170px;
        }
    }
</style>
<script>
    $("#div_msg_erreur").hide();
</script>

<script>
    $(document).ready(function(){
        var beneficiaryWizardRoot = $('.beneficiaire-wrapper');
        var beneficiaryWizardCurrent = 1;

        function showBeneficiaryWizardStep(step) {
            step = Math.max(1, Math.min(4, parseInt(step, 10) || 1));
            beneficiaryWizardCurrent = step;

            beneficiaryWizardRoot.find('.beneficiary-wizard-step-panel').removeClass('active');
            beneficiaryWizardRoot.find('.beneficiary-wizard-step-panel[data-step="' + step + '"]').addClass('active');
            beneficiaryWizardRoot.find('.beneficiary-wizard-step').removeClass('active');
            beneficiaryWizardRoot.find('.beneficiary-wizard-step[data-step-target="' + step + '"]').addClass('active');

            beneficiaryWizardRoot.find('.beneficiary-wizard-step').each(function() {
                var target = parseInt($(this).attr('data-step-target'), 10);
                $(this).toggleClass('completed', target < step);
            });

            $('#beneficiary-wizard-prev').prop('disabled', step === 1);
            $('#beneficiary-wizard-next').toggle(step < 4);
            $('.beneficiary-wizard-save').toggleClass('active', step === 4);

            var $activePanel = beneficiaryWizardRoot.find('.beneficiary-wizard-step-panel.active');
            if ($activePanel.length) {
                $activePanel.find('input, select, textarea').first().trigger('focus');
            }
        }

        beneficiaryWizardRoot.on('click', '.beneficiary-wizard-step', function() {
            showBeneficiaryWizardStep($(this).attr('data-step-target'));
        });

        $('#beneficiary-wizard-prev').on('click', function() {
            showBeneficiaryWizardStep(beneficiaryWizardCurrent - 1);
        });

        $('#beneficiary-wizard-next').on('click', function() {
            showBeneficiaryWizardStep(beneficiaryWizardCurrent + 1);
        });

        showBeneficiaryWizardStep(1);

        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });

        // Affichage conditionnel des champs documents selon la filiation
        function afficher_documents_par_filiation() {
            var filiation = $('#filiation_beneficiaire').val();
            // Masquer tout
            $('#section_documents_filiation').hide();
            $('.doc-field').hide();
            // Réinitialiser les inputs file
            $('#doc_cni_beneficiaire, #doc_extrait_naissance_beneficiaire, #doc_certificat_frequentation_beneficiaire, #doc_rapport_medical_beneficiaire, #doc_certificat_tutelle_beneficiaire').val('');

            if (filiation == '1' || filiation == '2' || filiation == '6') {
                // Adhérent (1) / conjoint (2) / seconde épouse (6) → CNI + rapport médical
                $('#section_documents_filiation').show();
                $('.doc-cni').show();
                $('.doc-rapport-medical').show();
            } else if (filiation == '3' || filiation == '4') {
                // Enfants → extrait + certificat de fréquentation + rapport médical
                $('#section_documents_filiation').show();
                $('.doc-extrait').show();
                $('.doc-frequentation').show();
                $('.doc-rapport-medical').show();
            } else if (filiation == '5') {
                // Enfant hors famille → mêmes documents + certificat de tutelle
                $('#section_documents_filiation').show();
                $('.doc-extrait').show();
                $('.doc-frequentation').show();
                $('.doc-rapport-medical').show();
                $('.doc-tutelle').show();
            }
        }
        // Écouter le change natif et le select2:select
        $(document).on('change', '#filiation_beneficiaire', afficher_documents_par_filiation);
        $(document).on('select2:select', '#filiation_beneficiaire', afficher_documents_par_filiation);

        // Validation d'âge pour filiation Enfant (codes 3,4,5) -> bloquer si > 25 ans
        function calculateAge(dateString) {
            if (!dateString) return null;
            var today = new Date();
            var birthDate = new Date(dateString);
            if (isNaN(birthDate.getTime())) return null;
            var age = today.getFullYear() - birthDate.getFullYear();
            var m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return age;
        }

        function checkAgeForFiliation() {
            var filiation = $('#filiation_beneficiaire').val();
            var dob = $('#datenais_beneficiaire').val();
            $('#retour_age_beneficiaire').text('');
            $('#btn_enregistrer_beneficiaire').prop('disabled', false);

            // Si pas de date ou filiation non-enfant, rien à faire
            if (!dob) return;
            if (filiation === '3' || filiation === '4' || filiation === '5' || filiation === '7') {
                var age = calculateAge(dob);
                if (age === null) return;
                if (age > 25) {
                    $('#retour_age_beneficiaire').text('Âge invalide : ' + age + ' ans (doit être inférieur à 26 ans)');
                    $('#btn_enregistrer_beneficiaire').prop('disabled', true);
                }
            }
        }

        // Lancer la validation lors des changements pertinents
        $(document).on('change', '#filiation_beneficiaire', function(){ afficher_documents_par_filiation(); checkAgeForFiliation(); });
        $(document).on('select2:select', '#filiation_beneficiaire', function(){ afficher_documents_par_filiation(); checkAgeForFiliation(); });
        $(document).on('change input', '#datenais_beneficiaire', function(){ checkAgeForFiliation(); });

        // Fonction toast simple (Bootstrap 5)
        function showToast(message, type) {
            type = type || 'primary';
            var toastId = 'toast_' + Date.now();
            var toastHtml = '\n+                <div id="' + toastId + '" class="toast align-items-center text-bg-' + type + ' border-0" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; top: 20px; right: 20px; z-index: 1200;">\n+                    <div class="d-flex">\n+                        <div class="toast-body">' + message + '</div>\n+                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>\n+                    </div>\n+                </div>';
            var $toast = $(toastHtml).appendTo('body');
            try {
                var bsToast = new bootstrap.Toast(document.getElementById(toastId), { delay: 6000 });
                bsToast.show();
                document.getElementById(toastId).addEventListener('hidden.bs.toast', function () { $toast.remove(); });
            } catch (e) {
                // si bootstrap absent, fallback alert
                alert(message);
                $toast.remove();
            }
        }

        // Intercepter le clic sur le bouton Enregistrer
        $(document).on('click', '#btn_enregistrer_beneficiaire', function(e){
            var $btn = $(this);
            if ($btn.prop('disabled')) {
                var msg = $('#retour_age_beneficiaire').text() || 'Action bloquée.';
                showToast(msg, 'danger');
                e.preventDefault();
                return false;
            }

            // Récupérer les paramètres depuis les data-attrs et appeler la fonction existante
            var pol = $btn.data('pol');
            var numfam = $btn.data('numfam');
            var nummembre = $btn.data('nummembre') || '';
            var codprod = $btn.data('codprod');
            if (typeof enregistrer_beneficiaire === 'function') {
                enregistrer_beneficiaire(pol, numfam, nummembre, codprod);
            } else {
                showToast('Fonction d\'enregistrement introuvable.', 'warning');
            }
        });
    });
</script>