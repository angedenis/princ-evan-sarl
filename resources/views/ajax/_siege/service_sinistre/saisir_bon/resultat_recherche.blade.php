<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>

@if(count($sinistres) > 0)
<form id="recep_form" method="POST">
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div style=" overflow:auto; width:100%; border-radius:5px">
                    <div class="card-datatable text-nowrap">
                        <div class="alert alert-info align-items-center" role="alert">
                            <div class="row">
                                <div class="col-md-3">
                                    <span class="alert-icon text-info me-2">
                                        <i class="ti ti-barcode ti-xs"></i>
                                    </span>
                                    <strong>Sinistres non traités</strong>
                                </div>
                                <div class="col-md-2">
                                    <input id="numero_sinistre_recherche" autocomplete="off" style="font-weight: bold; width: 100%;" class="form-control" type="text" placeholder="N° sinistre">
                                </div>
                                <div class="col-md-3">
                                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="offcanvas_universel('rechercher_sinistre', '{{$codpresta}}');" type="button" class="btn rounded-pill btn-warning waves-effect">
                                        <i class="tf-icons ti ti-search ti-xs me-1"></i> Rechercher le sinistre
                                    </button>
                                    <a id="a_offcanvas_recherche_sinistre" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
                                </div>
                                <div style="text-align: right;" class="col-md-4">
                                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="offcanvas_universel('ajouter_sinistre_prestataire', '{{$codpresta}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn rounded-pill btn-youtube waves-effect">
                                        <i class="tf-icons ti ti-plus ti-xs me-1"></i> Ajouter un sinistre du prestataire
                                    </button>
                                </div>
                            </div>
                        </div>
                        <table id="tableau_sinistre" class="table table-striped" style="width:100%;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>N° SINITRE</th>
                                    <th>NUM. REFÉRENCE</th>
                                    <th>CLIENT</th>
                                    <th>MONTANT</th>
                                    <th>PÉRIODE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sinistres as $sinistre)
                                @php
                                    $typefact = $sinistre->type; 
                                    $conversion_objet_en_tableau = (array) $sinistre;
                                    # var_dump($conversion_objet_en_tableau); exit;
                                @endphp
                                <tr>
                                    <td width="15%">
                                        <button id="btn_montrer_les_details_du_sinitre_a_saisir" onclick="montrer_les_details_du_sinitre_a_saisir(@php echo htmlspecialchars(json_encode($conversion_objet_en_tableau)); @endphp);" type="button" class="btn rounded-pill btn-info waves-effect">
                                            <i class="tf-icons ti ti-edit ti-xs me-1"></i> Saisir des bons
                                        </button>
                                    </td>
                                    <td width="15%">{{$sinistre->refact}}</td>
                                    <td>{{$sinistre->numrecep}}</td>
                                    <td>{{$sinistre->nomcli}}</td>
                                    <td>
                                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 12pt; font-weight: bold;">
                                            <span style="color: red;">{{number_format($sinistre->montdepot?? "0", 0, ',', '.')}} F.CFA</span>
                                        </span>
                                    </td>
                                    <td>{{libelle_periode($sinistre->periodconso)}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<form id="form_detail" method="POST">
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div style="">
                    <div class="card-datatable text-nowrap">
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <div onclick="retour_a_la_liste_des_sinistres();">
                                <button style="cursor: pointer; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-sm btn-dark waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-arrow-left'></i> Retour à la liste des sinistres
                                </button>
                                &nbsp;&nbsp;&nbsp;
                            </div>
                            <span class="alert-icon text-info me-2">
                                <i class="ti ti-barcode ti-xs"></i>
                            </span>
                            <strong>Détails du sinistre sélectionné.</strong>
                        </div>
                        <div class="row">
                            <div class="fw-medium col-md-2">
                                <label class="switch switch-info">
                                    <input id="complementaire" type="checkbox" class="switch-input valeurs_modifiables" disabled>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                    <span class="switch-label"><strong>Complémentaire</strong></span>
                                </label>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label class="switch switch-info">
                                    <input id="validee" type="checkbox" class="switch-input" disabled>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                    <span class="switch-label"><strong>Validée</strong></span>
                                </label>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label class="switch switch-info">
                                    <input id="en_reglement" type="checkbox" class="switch-input" disabled>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                    <span class="switch-label"><strong>En règlement</strong></span>
                                </label>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label class="switch switch-info">
                                    <input id="prefinancee" type="checkbox" class="switch-input valeurs_modifiables" disabled>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                    <span class="switch-label"><strong>Préfinancée</strong></span>
                                </label>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label class="switch switch-info">
                                    <input id="reglee" type="checkbox" class="switch-input" disabled>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                    <span class="switch-label"><strong>Réglée</strong></span>
                                </label>
                            </div>
                            <div class="fw-medium col-md-2">
                                <label class="switch switch-info">
                                    <input id="archivee" type="checkbox" class="switch-input" disabled>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                    <span class="switch-label"><strong>Archivée</strong></span>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3"></div>
                        <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="mb-3"></div>
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="numregle" class="form-label" style="font-size: 12pt;"> <strong> Numéro de réglement :  </strong></label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-4">
                                    <input id="numregle" autocomplete="off" style="font-weight: bold;" class="form-control" type="text" disabled>  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="nomcli" class="form-label" style="font-size: 12pt;"> <strong> Société / Groupe :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-4">
                                    <input id="nomcli"  autocomplete="off" style="font-weight: bold;" class="form-control affiche_par_defaut" type="text"  disabled>
                                    <span class="affiche_lors_des_modifs">
                                        <select id="client_modif_sinistre" name="client_modif_sinistre" class="select2 form-select form-select-lg">
                                            <option value="0">Sélectionnez le client</option>
                                            @foreach($clients as $value)
                                            <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                            @endforeach
                                        </select>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="nomedecin" class="form-label" style="font-size: 12pt;"> <strong> Nom du medecin :  </strong></label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-4">
                                    <input id="nomedecin" autocomplete="off" style="font-weight: bold;" class="form-control affiche_par_defaut" type="text" disabled>
                                    <span class="affiche_lors_des_modifs">
                                        <select id="medecin_modif_sinistre" name="medecin_modif_sinistre" class="select2 form-select form-select-lg">
                                            <option value="0">Sélectionnez le médecin</option>
                                            @foreach($medecins as $value)
                                            <option value="{{$value->codmed}}">{{$value->nomedecin}}</option>
                                            @endforeach
                                        </select>
                                    </span>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="typfact" class="form-label" style="font-size: 12pt;"> <strong> Type de facture :  </strong></label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-4">
                                    <input id="libfact" autocomplete="off" style="font-weight: bold;" class="form-control affiche_par_defaut" type="text" disabled>
                                    <span class="affiche_lors_des_modifs">
                                        <select id="typfact_modif_sinistre" name="typfact_modif_sinistre" class="select2 form-select form-select-lg">
                                            <option value="0">Sélectionnez le type de facture</option>
                                            @foreach($typfact as $value)
                                            <option value="{{$value->typfact}}">{{$value->libfact}}</option>
                                            @endforeach
                                        </select>
                                    </span> 
                                    <input type="hidden" id="idtypfact">  
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"></div>
                        <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="mb-3"></div>
                            <div class="mb-3 row"> <!--Wills -->
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="refact" class="form-label" style="font-size: 12pt;"> <strong> Réference facture :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="refact" autocomplete="off" style="font-weight: bold;" class="form-control valeurs_modifiables" type="text" disabled >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="datfact" class="form-label" style="font-size: 12pt;"> <strong> Date facture :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="datfact"  autocomplete="off" style="font-weight: bold;" class="form-control valeurs_modifiables" type="date"  disabled>  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="datcrea" class="form-label" style="font-size: 12pt;"> <strong> Date saisie :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="datcrea" autocomplete="off" style="font-weight: bold;" class="form-control" type="date" disabled >  
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="montdepot" class="form-label" style="font-size: 12pt;"> <strong> Montant déposé :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="montdepot" autocomplete="off" style="font-weight: bold; color: red; font-size: 12pt;" class="form-control champ_positif valeurs_modifiables" type="text" disabled >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="datdep" class="form-label" style="font-size: 12pt;"> <strong> Date dépot :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="datdep"  autocomplete="off" style="font-weight: bold;" class="form-control valeurs_modifiables" type="date" disabled >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="periodconso" class="form-label" style="font-size: 12pt;"> <strong> Période conso :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <span class="affiche_lors_des_modifs">
                                        <select id="mois" class="select2 form-select form-select-lg">
                                            <option value="0">Mois</option>
                                            <option value="01">01 - Janvier</option>
                                            <option value="02">02 - Février</option>
                                            <option value="03">03 - Mars</option>
                                            <option value="04">04 - Avril</option>
                                            <option value="05">05 - Mai</option>
                                            <option value="06">06 - Juin</option>
                                            <option value="07">07 - Juillet</option>
                                            <option value="08">08 - Août</option>
                                            <option value="09">09 - Septembre</option>
                                            <option value="10">10 - Octobre</option>
                                            <option value="11">11 - Novembre</option>
                                            <option value="12">12 - Décembre</option>
                                        </select>
                                        <div class="mb-1"></div>
                                        <select id="annee" class="select2 form-select form-select-lg">
                                            <option value="0">Année</option>
                                            @for($i=0; $i<=4; $i++)
                                            @php $annee = date('Y')-$i; @endphp
                                            <option value="{{$annee}}">{{$annee}}</option>
                                            @endfor
                                        </select>
                                    </span>
                                    <input id="periodconso" autocomplete="off" style="font-weight: bold;" class="form-control affiche_par_defaut" type="text" disabled>  
                                </div>
                            </div>
                        </div>
                        <!-- <div style="border-radius:10px;padding:20px 10px 10px 10px;margin-top:10px; border:1px solid #026B9D" >
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="montantsin" class="form-label" style="font-size: 12pt;"> <strong> Montant sinitre :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="montantsin" autocomplete="off" style="font-weight: bold;" class="form-control" type="text" disabled >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="montpaye" class="form-label" style="font-size: 12pt;"> <strong> Montant payé :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="montpaye"  autocomplete="off" style="font-weight: bold;" class="form-control" type="text"  disabled>  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="montrejet" class="form-label" style="font-size: 12pt;"> <strong> Montant rejet :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="montrejet"  autocomplete="off" style="font-weight: bold;" class="form-control" type="text" disabled >  
                                </div>
                            </div>
                        </div> -->
                        <div class="mb-3"></div>
                        <div id="div_btn_recherche" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                            <br>
                            <center>
                                <span class="affiche_par_defaut">
                                    <button onclick="active_modification_sinistre();" type="button" class="btn btn-warning waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                        Modifier le sinistre
                                        <i class="ti ti-edit me-1"></i>
                                    </button>
                                    <button onclick="saisie_des_bons_du_sinistre_selectionne();" type="button" class="btn btn-success waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                        Saisir les bons du sinistre
                                        <i class="ti ti-arrow-right  me-1"></i>
                                    </button>
                                </span>
                                <span class="affiche_lors_des_modifs">
                                    <button onclick="applique_modifications();" type="button" class="btn btn-warning waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                        Appliquer les modifications
                                        <i class="ti ti-check me-1"></i>
                                    </button>
                                    <button onclick="annule_les_modifications();" type="button" class="btn btn-youtube waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                        Annuler les modifications
                                        <i class="ti ti-x  me-1"></i>
                                    </button>
                                </span>
                            <center>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</form>
<form id="form_saisir" method="POST">
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div style="">
                    <div class="card-datatable text-nowrap">
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <div>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="retour_a_la_liste_des_sinistres();" class="btn btn-sm btn-dark waves-effect waves-light">
                                        <i class='menu-icon tf-icons ti ti-arrow-left'></i> Retour à la liste des sinistres
                                </button>
                                &nbsp;&nbsp;&nbsp;
                            </div>
                            <span class="alert-icon text-info me-2">
                                <i class="ti ti-barcode ti-xs"></i>
                            </span>
                            <strong>Veuillez saisir les bons du sinistre.</strong>
                        </div>
                        <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="mb-3"></div>    
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="matricule" class="form-label" style="font-size: 12pt;"> <strong> Rechercher l'assuré :  </strong></label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-3">
                                    <input id="matricule"  placeholder="Matricule de l'assuré"  autocomplete="off" style="font-weight: bold;" class="form-control vid" type="text"  >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-5">
                                    <span id="nomassure" style="font-weight: bold;" class="form-control vid" type="text"></span>  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                <div id="buttondiv">
                                    <button id="btn_recherche_assure" style="width: 100%;" type="button" onclick="recherche_assure_pour_saisir_de_bons_manuels();" class=" btn btn-success waves-effect waves-light">
                                        <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                    </button>
                                </div>
                                <div id="div_retour_assure"></div>
                                    <div class="loader_recherche_assure"> 
                                    <center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="alert alert-info align-items-center" role="alert">
                            <div class="row">
                                <div class="col-md-5"><label for="typebon" style="color: red; font-size: 18px; font-weight: bold;"> SELECTIONNEZ LE TYPE DE BON A SAISIR</label></div>
                                <div class="col-md-7">
                                    <center>
                                        <select onchange="afficher_liste_des_garanties_pour_le_type_de_bon('oui');" id="typebon" name="typebon" style="width: 300px" class="select2 form-select">
                                            <option id="default" value="0" > Veuillez choisir le type de bon </option>
                                            <option value="CONS" @php if($typebon == 'CONS'){echo 'selected';} @endphp >CONSULTATION </option>
                                            @if(($coupee != 'P'))
                                                <option value="ANA" @if(in_array($typebon, ['ANA', 'ANA/'], true)) selected @endif>ANALYSE [ ANA + 3 chiffres + année ]</option>
                                                <option value="RADIO" @if(in_array($typebon, ['RADIO', 'RAD/'], true)) selected @endif>RADIO [ RADIO + 3 chiffres + année ]</option>
                                                <option value="ARM/" @if($typebon=='ARM/') selected @endif>ANALYSE - RADIO MANUELLE [ ARM/ ]</option>
                                                <option value="HOS" @if(in_array($typebon, ['HOS', 'HO/'], true)) selected @endif>HOSPITALISATION [ HOS + 3 chiffres + année ]</option>
                                                <option value="CHIR" @if(in_array($typebon, ['CHIR', 'CH/'], true)) selected @endif>CHIRURGIE [ CHIR + 3 chiffres + année ]</option>
                                                <option value="MEO" @if(in_array($typebon, ['MEO', 'MO/'], true)) selected @endif>MISE EN OBSERVATION [ MEO + 3 chiffres + année ]</option>
                                                <option value="MAT" @if(in_array($typebon, ['MAT', 'MA/'], true)) selected @endif>MATERNITE [ MAT + 3 chiffres + année ]</option>
                                                <option value="SOIN" @if(in_array($typebon, ['SOIN', 'SI/'], true)) selected @endif>SOIN INFIRMIER [ SOIN + 3 chiffres + année ]</option>
                                                <option value="OPTIQ" @if(in_array($typebon, ['OPTIQ', 'OP/'], true)) selected @endif>OPTIQUE [ OPTIQ + 3 chiffres + année ]</option>
                                                <option value="DENT" @if(in_array($typebon, ['DENT', 'SD/'], true)) selected @endif>SOIN DENTAIRE [ DENT + 3 chiffres + année ]</option>
                                                <option value="REED" @if(in_array($typebon, ['REED', 'RE/'], true)) selected @endif>REEDUCATION [ REED + 3 chiffres + année ]</option>
                                                <option value="FM/" @if($typebon=='FM/') selected @endif>FRAIS MEDICAUX [ FM/ ]</option>
                                            @endif		
                                        </select>
                                    </center>
                                </div>
                            </div>
                        </div>
                        <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="mb-3"></div>    
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-1">
                                    <label for="numsin" class="form-label" style="font-size: 12pt;"> <strong>N° Sinistre :  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="numsin" autocomplete="off" style="font-weight: bold;" class="form-control" type="text" disabled>  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-1">
                                    <label for="numbon" class="form-label" style="font-size: 12pt;"> <strong> N° Bon:  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="numbon"  autocomplete="off" style="font-weight: bold;" class="form-control vid" type="text" readonly>  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    @if($coupee == 'P')
                                        <select id="lettre" class="form-select">
                                            <option value="0">Lettre</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                        </select>
                                    @endif
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="datesoin" class="form-label" style="font-size: 12pt;"> <strong> Date de soin:  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input  id="datesoin" autocomplete="off" style="font-weight: bold;" class="form-control vid" type="date"  >  
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="ref" class="form-label" style="font-size: 12pt;"> <strong> Référence de la facture:  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="ref" autocomplete="off" style="font-weight: bold;" class="form-control" type="text" disabled >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="datecrea" class="form-label" style="font-size: 12pt;"> <strong> Date de création:  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="datecrea"  autocomplete="off" style="font-weight: bold;" class="form-control" type="date"  >  
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <label for="datefinsoin" class="form-label" style="font-size: 12pt;"> <strong> Date de fin soin:  </strong>  </label>
                                </div>
                                <div style="margin-bottom: 5px;" class="col-md-2">
                                    <input id="datefinsoin" autocomplete="off" style="font-weight: bold;" class="form-control  vid" type="date"  >  
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"></div>
                        <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <div class="mb-3"></div>    
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px;" class="col-md-6">
                                    <div class="affichage" style="height:300px; width:100%;overflow: auto;" >
                                        <div id="affiche_garanties">
                                            <table class="table table-striped" style="width:100%;" id="tablegif">
                                                <thead  style="background-color:#073460;color:#FFFFFF">
                                                    <tr>
                                                        <th></th>
                                                        <th style="color:#FFFFFF"> <strong>Codes</strong>  </th> 
                                                        <th style="color:#FFFFFF"> <strong>Garanties</strong> </th>                                   
                                                    </tr>
                                                </thead>
                                                <tr>
                                                    <td colspan="3" style="text-align: center">
                                                    <br>
                                                    <br>
                                                    <br>
                                                    <label style="color: red; font-size: 18px;text-align: center" id="etapesGaranties"><span class="badge rounded-pill bg-youtube" style="font-size: 16pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">1/ RENSEIGNEZ LE MATRICULE DE L'ASSURÉ</span></label> 
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div id="loader_garanties" style="text-align: center; display: none;"><br><br><img width="350" src="{{config('app.url')}}public/thm/img/loader_garantie.gif"></div>
                                    </div>
                                    <hr>
                                    <span id="span_code_affection">
                                        <label for="code_affection" class="form-label" style="font-size: 12pt;"><strong> Sélectionnez les codes d'affection</strong></label>
                                        <div name="code_affection[]" id="code_affection" class="select2-primary">
                                            <select placeholder="Sélectionnez les codes" id="liste_codes_affection_saisie_bon" class="select2 form-select vid" multiple>
                                                @foreach($affections as $value)
                                                    <option value="{{$value->codeaff}}">{{$value->codeaff}} - {{$value->libaff}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </span>
                                </div>
                                <div style="margin-bottom: 5px;border-left: thick double #073460;" class="col-md-6">    
                                    <table width="100%" border="0" class="table table-striped">
                                        <tbody>
                                            <tr style="text-align:center;background-color:#073460;color:#FFFFFF">
                                                <td colspan="4" style="text-align:center; background-color:#073460; color:#FFFFFF">
                                                    <span style="width:100%;" class="badge rounded-pill bg-primary">
                                                        <input class="vide" type="radio" onclick="$('#mtconv').val($(this).val());" name="choix" id="mtjour"  value="0" style="margin-left:4%">
                                                        <font face="Tahoma, Geneva, sans-serif" ;=""> <strong>Montant jour</strong></font>
                                                        <input class="vide" type="radio" onclick="$('#mtconv').val($(this).val());" name="choix" id="mtjnf" value="0" style="margin-left:4%">
                                                        <font face="Tahoma, Geneva, sans-serif" ;=""><strong>Montant férier</strong></font>
                                                        <input class="vide" type="radio" onclick="$('#mtconv').val($(this).val());" name="choix" id="mtprof" value="0" style="margin-left:4%">
                                                        <font face="Tahoma, Geneva, sans-serif" ;=""><strong>Montant professeur</strong></font>
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" style="text-align:center;color:#073460;" ><label> <strong>COUVERTURE</strong>  </label></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <div class="col-md-12">
                                                        <label for="mtconv" class="form-label" style="font-size: 12pt;"><strong>Montant conventionnel :</strong></label>
                                                        <input class="form-control champ_positif vid" type="number" name="mtconv" id="mtconv" placeholder="Montant conventionnel">
                                                        <input class="form-control champ_positif vid" type="hidden" name="convention" id="convention">
                                                    </div>
                                                </td>
                                                <td colspan="2">
                                                    <div class="col-md-12">
                                                        <label for="mtexclu" class="form-label" style="font-size: 12pt;"><strong>Montant exclu :</strong></label>
                                                        <input oninput="calcule_montant_rembourse();" class="form-control champ_positif vid" type="number" name="mtexclu" id="mtexclu" placeholder="Montant exclu">
                                                        <input class="form-control champ_positif vid" type="hidden" name="convention" id="convention">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <div class="col-md-12">
                                                        <label for="mtsoin" class="form-label" style="font-size: 12pt;"><strong>Montant de soin :</strong></label>
                                                        <input class="form-control champ_positif vid" type="number" name="mtsoin" id="mtsoin" placeholder="Montant de soin">
                                                    </div>
                                                </td>
                                                <td colspan="2">
                                                    <div class="col-md-12">
                                                        <label for="mtremb" class="form-label" style="font-size: 12pt;"><strong>Montant remboursé :</strong></label>
                                                        <input class="form-control champ_positif vid" type="text" name="mtremb" id="mtremb" placeholder="Montant remboursé" style="width:100%; color: red; font-weight: bold;">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control vid" id="motif" placeholder="Saisir le motif de rejet" aria-describedby="floatingInputHelp" style="width:100%; font-weight: bold;">
                                                        <label for="motif">Motif de rejet</label>
                                                        <div id="floatingInputHelp" class="form-text">Saisissez un motif s'il y a un rejet.</div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="text-align:center;color:#073460;">
                                                    <label> <strong>GARANTIE COUVERTE</strong></label>
                                                </td>
                                                <td bgcolor="#8CC1C8">&nbsp;</td>
                                                <td bgcolor="#8CC1C8">&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <input class="form-control vid" type="hidden" name="codgaran" id="codgarans" disabled="disabled" value="" style="width:60%"> 
                                                    <input class="form-control vid" type="text" name="libgaran" id="libgarans" disabled="disabled" value="" style="width:100%">
                                                </td>
                                                <td><label>Taux :</label></td>
                                                <td><input class="form-control champ_positif vid" type="number" name="taux" id="taux" required="" value="" style="width:100%"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    
                                    @if($coupee == 'P')
                                    <br>
                                    <center>
                                        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="restreindre_produits_pharmacie();" class="btn btn-dark waves-effect waves-light">
                                            Restreindre des produits en pharmacie <i class="ti ti-x  me-1"></i>
                                        </button>
                                    </center>
                                    <hr>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"></div>
                        <div id="div_btn_recherche" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                            <br>
                            <center>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="enregistrer_le_bon_dans_decompt();" class="btn btn-success waves-effect waves-light" >Enregistrer le bon <i class="ti ti-file  me-1"></i></button>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="fin_de_saisie_des_bons_du_sinistre('fin_saisie', '', '');" class="btn btn-youtube waves-effect waves-light">Fin de la saisie  <i class="ti ti-check me-1"></i> </button>
                            <center>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</form>
<div id="retour_enregistre_decompt"></div>
@else
<!-- <div class="offcanvas-header">
    <span></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div> -->
<div class="alert alert-secondary" role="alert">
    <strong>Aucune facture trouvée.</strong>
</div>
@endif
<div id="div_retour_modif_sinistre"></div>
<input type="hidden" id="numcli">
<input type="hidden" id="typfact">
<input type="hidden" id="numclisinistre">	
<input type="hidden" id="typpresta" value="<?php echo $coupee ?>">						
<input type="hidden" id="numcliassure">	
<input type="hidden" id="etat-saisie">	
<!-- <input type="hidden" id="id" value="">	 -->
<input type="hidden" id="codgaransexiste" value="<?php echo $codgarans ?>">		
<input type="hidden" id="codtypets" value="" />		
<input type="hidden" id="codpresta" value="<?php echo $codpresta?>">	
<input type="hidden" id="today" value="<?php echo trim(dateheure(3));?>">	
<input type="hidden" id="mode" value="INSERTION">
<input type="hidden" id="max_numbon">
<input type="hidden" id="codmed" value="">	
<input type="hidden" id="numrecep" value="">	
<input type="hidden" id="code_medicament" value="">	
<input type="hidden" id="num_sinistre_modif" value="">
<input type="hidden" id="action_modification_sinistre" value="{{('modification_sinistre')}}">
<input type="hidden" id="action_vide_code_affection" value="{{('vide_code_affection')}}">
<input type="hidden" id="action_restreindre_produits_pharmacie" value="{{('restreindre_produits_pharmacie')}}">
<!--<input type="hidden" id="typefact" value="{{$typefact ?? ''}}">
<input type="hidden" id="codpresta" value="{{$codpresta ?? ''}}">
<input type="hidden" id="periode" value="{{$periode ?? ''}}">
-->

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>

<script>
    $("#form_saisir").hide();
    $("#form_detail").hide();
    $(".loader_recherche_assure").hide();
</script>
<script>
    $(document).ready(function() {
        $('#tableau_sinistre').DataTable();
    });
</script>

<script>
$('html, body').animate({ scrollTop: $('#tableau_sinistre').position().top }, 250);
// $(function () {
//     $('#medicament_rejet').autocomplete({
//         source: '/autocomplete_assure',
//         minLength: 2,  // MINIMUM CARACTERE : 2
//     });
// });

// function ajout_medicament_temp()
// {

// }

$(document).ready( function () {
$('#nomassure').hide();



$('#numbon').on("change paste keyup", function() {
    var typebon = $('#typebon').val();
    var numbon = $('#numbon').val();
    var typfact = $('#typfact').val()*1;
    var mode = $('#mode').val();
    var configuration = configurationNumerotationDemande(typebon);

    if (mode != 'MODIFICATION' && configuration) {
        var valeur = String(numbon || '').toUpperCase();
        var prefixeAttendu = configuration.prefixe;
        var prefixeAncien = configuration.ancien;
        var prefixeValide = prefixeAttendu.indexOf(valeur) === 0
            || prefixeAncien.indexOf(valeur) === 0
            || valeur.indexOf(prefixeAttendu) === 0
            || valeur.indexOf(prefixeAncien) === 0;

        if (!prefixeValide) {
            valeur = prefixeAttendu;
        }

        var longueurMax = Math.max(prefixeAttendu.length + 7, prefixeAncien.length + 10);
        if (valeur.length > longueurMax) {
            valeur = valeur.substring(0, longueurMax);
        }

        $('#numbon').val(valeur);
        $('#max_numbon').val(valeur);
        return;
    }
    
    if(mode!='MODIFICATION')
    {
        if((typfact!=5)&&(typfact!=2))
        {
            if(typebon=='CONS'){ var max=7; var min=0;} 
            else if(typebon=='ARM/')
            { 
                var max=12; var min=4;
                var contr = numbon.substr(0,min);
                if(typebon!=contr){ $('#numbon').val(typebon); }
            }
            else if((typebon=='ANA/')||(typebon=='RAD/'))
            { 
                var max=12; var min=4;
                var contr = numbon.substr(0,min);
                if(typebon!=contr){ $('#numbon').val(typebon); }
            } 
            else 
            { 
                var max=11; var min=3; 
                var contr = numbon.substr(0,min);
                if(typebon!=contr){ $('#numbon').val(typebon); }
            }
        }else
        {
            if(typebon=='CONS'){ var max=10; var min=0;} 
            else if(typebon=='ARM/')
            { 
                var max=12; var min=4;
                var contr = numbon.substr(0,min);
                if(typebon!=contr){ $('#numbon').val(typebon); }
            }
            else if((typebon=='ANA/')||(typebon=='RAD/'))
            { 
                var max=14; var min=4;
                var contr = numbon.substr(0,min);
                if(typebon!=contr){ $('#numbon').val(typebon); }
            } 
            else 
            { 
                var max=13; var min=3; 
                var contr = numbon.substr(0,min);
                if(typebon!=contr){ $('#numbon').val(typebon); }
            }	
        }
        var long = numbon.length;
        if (long==max)
        { 
            $('#max_numbon').val($('#numbon').val()); 
        }
        if(long>max)
        {
            $('#numbon').val($('#max_numbon').val());
        }
        if (long==min)
        { 
            $('#max_numbon').val($('#numbon').val()); 
        }
        if(long<min)
        {
            $('#numbon').val($('#max_numbon').val());
        }
    }
});

function valeurCalcul()
{	
    mtexclu = 0;
    mtconv = $('#mtconv').val()*1;
    mtsoin = $('#mtsoin').val()*1;
    taux = $('#taux').val()*1;
    //console.log(mtsoin);
    if (mtconv==0)
    {
        mtexclu = $('#mtexclu').val()*1;
        mtremb = (mtsoin-mtexclu) * taux / 100;
        $('#mtremb').val(mtremb);
    }else
    {
        mtexclu = mtsoin - mtconv;
        mtremb = mtsoin * taux / 100;
        $('#mtremb').val(mtremb);
        if (mtexclu > 0)
        {
            mtremb = mtconv * taux / 100;
            $('#mtremb').val(mtremb);
            $('#mtexclu').val(mtexclu);
            $('#motif').val('NON RESPECT DE LA CONVENTION');
            $('#motif').attr('required', 'required');
        }else{
            $('#mtexclu').val(0);
            $('#motif').val('');
        }
    }
}

$('#mtconv').change(function(){
    valeurCalcul(); 
  });
  
  $('#taux').on("change paste keyup", function() {
    valeurCalcul(); 
  });
  
  $('#mtsoin').on("change paste keyup", function() {
    valeurCalcul(); 
  });
  
  
  $('#mtexclu').focusout(function(e) {
    mtexclu = $('#mtexclu').val()*1;
    mtsoin = $('#mtsoin').val()*1;
    taux = $('#taux').val()*1;
    var temp = mtsoin - mtexclu;
    var temp1 = mtexclu * taux / 100;
    mtremb = temp * taux / 100;
    $('#mtremb').val(mtremb);
    $('#mtexclu').val(temp1);
    if(mtexclu > 0)
    {
        $('#motif').attr('required', 'required');
    }else
    {
        $('#motif').removeAttr('required');
    }
  });
  
});

// Wills
$('.affiche_lors_des_modifs').hide();
function active_modification_sinistre()
{
    $('.valeurs_modifiables').prop('disabled', false);
    $('.affiche_par_defaut').hide(60);
    $('.affiche_lors_des_modifs').show(60);
}

function annule_les_modifications()
{
    $('.valeurs_modifiables').prop('disabled', true);
    $('.affiche_par_defaut').show(60);
    $('.affiche_lors_des_modifs').hide(60);
    retour_a_la_liste_des_sinistres();
}

function applique_modifications()
{
    var complementaire = $("#complementaire");
    var prefinancee = $("#prefinancee");
    var client_modif_sinistre = $("#client_modif_sinistre").val();
    var medecin_modif_sinistre = $("#medecin_modif_sinistre").val();
    var typfact_modif_sinistre = $("#typfact_modif_sinistre").val();
    var refact = $("#refact").val();
    var datfact = $("#datfact").val();
    var datcrea = $("#datcrea").val();
    var montdepot = $("#montdepot").val();
    var datdep = $("#datdep").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();
    var num_sinistre_modif = $("#num_sinistre_modif").val();

    if(complementaire.is(":checked")){complementaire = '1';}else{complementaire = '0';}
    if(prefinancee.is(":checked")){prefinancee = '1';}else{prefinancee = '0';}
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
    })

    if (client_modif_sinistre.replace(/\s+/g, '') == '0') {
        $("#client_modif_sinistre").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le client svp.</font>'
        })
        return;
    }

    if (medecin_modif_sinistre.replace(/\s+/g, '') == '0') {
        $("#medecin_modif_sinistre").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le médecin svp.</font>'
        })
        return;
    }

    if (typfact_modif_sinistre.replace(/\s+/g, '') == '0') {
        $("#typfact_modif_sinistre").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de facture svp.</font>'
        })
        return;
    }

    if (refact.replace(/\s+/g, '') == '') {
        $("#refact").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la référence de la facture svp.</font>'
        })
        return;
    }

    if (datfact.replace(/\s+/g, '') == '') {
        $("#datfact").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de la facture svp.</font>'
        })
        return;
    }

    if (datcrea.replace(/\s+/g, '') == '') {
        $("#datcrea").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de saisie svp.</font>'
        })
        return;
    }

    if ((montdepot.replace(/\s+/g, '') == '')||(montdepot.replace(/\s+/g, '') == '0')) {
        $("#montdepot").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant déposé svp.</font>'
        })
        return;
    }

    if (datdep.replace(/\s+/g, '') == '0') {
        $("#datdep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de dépot svp.</font>'
        })
        return;
    }
    
    if (mois.replace(/\s+/g, '') == '0') {
        $("#mois").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois de dépot svp.</font>'
        })
        return;
    }

    if (annee.replace(/\s+/g, '') == '0') {
        $("#annee").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'année de dépot svp.</font>'
        })
        return;
    }
    
    $("#div_retour_modif_sinistre").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_btn_recherche").hide(80);

    $.ajax({
        url: $("#action_modification_sinistre").val(),
        data: {
            'complementaire': complementaire,
            'prefinancee': prefinancee,
            'client_modif_sinistre': client_modif_sinistre,
            'medecin_modif_sinistre': medecin_modif_sinistre,
            'typfact_modif_sinistre': typfact_modif_sinistre,
            'refact': refact,
            'datfact': datfact,
            'datcrea': datcrea,
            'montdepot': montdepot,
            'datdep': datdep,
            'mois': mois,
            'annee': annee,
            'num_sinistre_modif': num_sinistre_modif
        },
        type: 'post',
        success: function(response) {
            liste_des_sinistres_du_prestataire();
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function restreindre_produits_pharmacie()
{
    var numbon = $("#numbon").val();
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
    })

    if ((numbon.replace(/\s+/g, '') == '')||(numbon.length != 7))
    {
        $("#numbon").focus();
        $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de bon svp.<br> Le numéro de bon doit contenir 7 chiffres.</font>'
        })
        return;
    }

    $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> RESTREINDRE DES PRODUITS EN PHARMACIE [ Bon n° <span style="color: red; font-weight: bold;">' + numbon + '</span> ] </div>');
    $("#btn_declenche_modal_universel_historique")[0].click();
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_restreindre_produits_pharmacie").val(),
        data: { 'numbon': numbon },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}
</script>