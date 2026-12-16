
<div class="etat-stat-card">
    <div class="etat-stat-header d-flex align-items-center mb-3">
        <span class="etat-stat-breadcrumb">
            <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #0d6efd;">
                Accueil
            </a> /
        </span>
        <span class="etat-stat-title"><i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}</span>
    </div>
    <form name="formulaire" id="f1" action="<?php //echo $registration ?>" method="post" target="_blank" class="form-horizontal">
        <div class="etat-stat-form-card">



             <?php ///////////// //// /   REQUETTES POUR LES AUTRES COMPAGNIES    /////////////////////////////////?>

                        <div class="mask">
                            <div class="divider divider-dashed">
                                <div class="divider-text">
                                    <strong>
                                        CHOIX DE LA REQUETTE
                                    </strong>
                                </div>
                            </div>
                            <div class="mb-3 row">
                            <div class="form-check col-md-6 col-form-label">
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_1" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_1" value="1">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>1--Récapitulatif des dépenses par tranches d'âge</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_2" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_2" value="2">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>2--Détail des sinistres par famille</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_3" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_3" value="3">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>3--Détail des sinistres par prestataire</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_4" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_4" value="4">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>4--Détail des sinistres par type de pathologie</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_5" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_5" value="5">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>5--Hit parade des consommations par type de garantie par client par famille</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_6" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_6" value="6">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>6--Récapitulatif des sinistres par client</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_7" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_7" value="7">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>7--Détail des sinistres par membre</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_8" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_8" value="8">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>8--Hit parade des consommations des familles par produit</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_9" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_9" value="9">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>9--Récapitulatif des primes des clients par mois</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_10" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_10" value="10">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>10--ETAT DES RECEPTIONS MOIS/MOIS PAR PRESTATAIRE</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_11" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_11" value="11">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>11--ETAT DES RECEPTIONS MOIS/MOIS PAR CLIENT</strong></span>
                                </label>
                            </div>
                        </div>
                        <div class="form-check col-md-6 col-form-label">
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_12" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_12" value="12">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>12--ETAT DES RECEPTIONS DES REMBOURSEMENTS INDIVIDUELS MOIS/MOIS PAR CLIENT</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_13" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_13" value="13">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>13--ETAT DES RECEPTIONS GLOBALE MOIS/MOIS</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_14" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_14" value="14">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>14--ETAT DES RECEPTIONS PHARMACIE MOIS/MOIS</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_15" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_15" value="15">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>15--ETAT DES RECEPTIONS CLINIQUE MOIS/MOIS</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_16" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_16" value="16">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>16--ETAT DES RECEPTIONS DES CLIENTS PAR PRESTATAIRE</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_17" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_17" value="17">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>17--ETAT DES CLIENTS EN PORTEFEUILLE</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_18" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_18" value="18">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>18--SUIVI DES COSOMMATIONS PAR FAMILLE</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_19" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_19" value="19">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>19--SUIVI DES PRISES EN CHARGES EXAMENS</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_20" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_20" value="20">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>20--SUIVI DES PRISES EN CHARGES PAR PRESTATAIRE</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_21" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_21" value="21">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>21--SUIVI DES PRISES EN CHARGES</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_22" class="switch">
                                    <input type="radio" class="switch-input choix" name="requette" id="requette_22" value="22">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>22--ETAT COMPARATIF ANNUEL DES CONSOMMATIONS PAR FAMILLE</strong></span>
                                </label>
                            </div>
                            </div>
                        </div>
                    </div>

             <?php ///////////// //// /   REQUETTES POUR LES AUTRES COMPAGNIES    /////////////////////////////////?>


                         <div class="show">

                            <div class="divider divider-dashed">
                                <div class="divider-text">
                                    <strong>
                                        CHOIX DE LA REQUETTE
                                    </strong>
                                </div>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_23" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="requette_23" value="23">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>1--Détail des sinistres par famille</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_24" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="requette_24" value="requette_24">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>2--Détail des sinistres par prestataire</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_27" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="requette_27" value="27">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>3--Récapitulatif des sinistres par client</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_28" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="requette_28" value="28">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>4--Hit parade des consommations des familles par produit</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_25" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="requette_25" value="25">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>5--ETAT DES RECEPTIONS GLOBALE MOIS/MOIS</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-12 col-form-label">
                                <label for="requette_26" class="switch">
                                    <input type="radio" class="switch-input choix" name="choix" id="requette_26" value="26">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>6--ETAT DES RECEPTIONS DES CLIENTS PAR PRESTATAIRE</strong></span>
                                </label>
                            </div>
                            </div>


             <?php ///////////// //// /   //////////////////////////////////////  /////////////////////////////////?>

             <div id="parametre" >
                <div class="divider divider-dashed">
                    <div class="divider-text">
                        <strong>
                            AU BESOIN, VEUILLEZ RENSEIGNER LES PARAMETRES SUPPLEMENTAIRES
                        </strong>
                    </div>
                </div>

                            <div id="cible">
                                <div class="divider divider-dashed">
                                    <div class="divider-text">
                                        <strong>
                                            PARAMETRES CIBLES
                                        </strong>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="form-check col-md-4 col-form-label">
                                        <label for="par_matricule" class="switch">
                                            <input type="radio" class="switch-input cibles" name="cibles" id="par_matricule" value="par_matricule">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"></span>
                                                <span class="switch-off"></span>
                                            </span>
                                            <span class="switch-label"><strong>Etats pour un matricule</strong></span>
                                        </label>
                                    </div>
                                    <div class="form-check col-md-4 col-form-label">
                                        <label for="par_famille" class="switch">
                                            <input type="radio" class="switch-input cibles" name="cibles" id="par_famille" value="par_famille">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"></span>
                                                <span class="switch-off"></span>
                                            </span>
                                            <span class="switch-label"><strong>Etats pour une famille</strong></span>
                                        </label>
                                    </div>
                                    <div class="form-check col-md-4 col-form-label">
                                        <label for="par_client" class="switch">
                                            <input type="radio" class="switch-input cibles" name="cibles" id="par_client" value="par_client">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"></span>
                                                <span class="switch-off"></span>
                                            </span>
                                            <span class="switch-label"><strong>Etats pour un client</strong></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3 row" id="parametres_cibles">
                                    <div class="col-12 row">
                                            <div class="col-md-3 col-form-label">
                                                <label for="matricule" class="form-label" style="font-size: 12pt;"><strong>Matricule :</strong></label>
                                                <input style="font-weight: bold;" autocomplete="off" class="form-control" type="text" id="matricule" placeholder="Saisir un matricule">
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">
                                                <div class="divider divider-vertical divider-dashed">
                                                    <div class="divider-text">
                                                        <strong>OU</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-form-label">
                                                <label for="numfam" class="form-label" style="font-size: 12pt;"><strong>Numéro de famille :</strong></label>
                                                <input style="font-weight: bold;" autocomplete="off" class="form-control champ_positif" type="text" id="numfam" placeholder="Saisir un numéro de famille">
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">
                                                <div class="divider divider-vertical divider-dashed">
                                                    <div class="divider-text">
                                                        <strong>OU</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5 col-form-label">
                                                <div class="mb-4">
                                                    <label for="client" class="form-label" style="font-size: 12pt;"><strong>CLIENT :</strong></label>
                                                       <select id="client" class="select2 form-select select2-accessible" data-allow-clear="true">
                                                        <option value="">Choix</option>
                                                        @foreach($clients as $client)
                                                        <option value="{{$client->numcli}}">{{$client->nomcli}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>

                            <div id="filtre">
                                <div class="divider divider-dashed">
                                    <div class="divider-text">
                                        <strong>
                                            PARAMETRE FILTRE
                                        </strong>
                                    </div>
                                </div>
                                <div class="mb-3 row" id="patho">
                                    <div class="col-md-4 col-form-label">
                                        <div class="mb-4">
                                            <label for="presta" class="form-label" style="font-size: 12pt;"><strong>PRESTATAIRE :</strong></label>
                                               <select id="presta" class="select2 form-select select2-accessible" data-allow-clear="true">
                                                <option value="">Choix</option>
                                                @foreach($prestataires as $prestataire)
                                                <option value="{{$prestataire->codpresta}}">{{$prestataire->nompresta}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-form-label">
                                        <div class="mb-4">
                                            <label for="codtypgar" class="form-label" style="font-size: 12pt;"><strong>TYPE GARANTIE :</strong></label>
                                               <select id="codtypgar" class="select2 form-select select2-accessible" data-allow-clear="true">
                                                <option value="">Choix</option>
                                                @foreach($typgaranties as $typgarantie)
                                                <option value="{{$typgarantie->codtypgar}}">{{$typgarantie->libtypgar}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-form-label">
                                        <div class="mb-4">
                                            <label for="codgaran" class="form-label" style="font-size: 12pt;"><strong>GARANTIE :</strong></label>
                                               <select id="codgaran" class="select2 form-select select2-accessible" data-allow-clear="true">
                                                <option value="">Choix</option>
                                                @foreach($garanties as $garantie)
                                                <option value="{{$garantie->codgaran}}">{{$garantie->libgaran}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-form-label">
                                        <div class="mb-4">
                                            <label for="codpat" class="form-label" style="font-size: 12pt;"><strong>PATHOLOGIE :</strong></label>
                                              <select id="codpat" class="select2 form-select select2-accessible" data-allow-clear="true">
                                                <option value="">Choix</option>
                                                @foreach($pathologies as $pathologie)
                                                <option value="{{$pathologie->codpat}}">{{$pathologie->libelle}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            <div id="period">
                                <div class="divider divider-dashed">
                                    <div class="divider-text">
                                        <strong>
                                            PERIODE DE CONSOMMATION.
                                        </strong>
                                    </div>
                                </div>
                                    <div class="mb-3 row">
                                        <div class="col-md-2 col-form-label">
                                            <div class="mb-4">
                                                <label for="datedebut" class="form-label" style="font-size: 12pt;"><strong>Date début * :</strong></label>
                                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="datedebut" placeholder="JJ/MM/AAAA">
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-form-label">
                                            <div class="mb-4">
                                                <label for="datefin" class="form-label" style="font-size: 12pt;"><strong>Date fin * :</strong></label>
                                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="datefin" placeholder="JJ/MM/AAAA">
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-form-label">
                                            <div class="mb-4">
                                                <label for="periodpred" class="form-label" style="font-size: 12pt;"><strong>Période Prédéfinie * :</strong></label>
                                                <select class="select2 form-select select2-accessible" id="periodpred" data-allow-clear="true">
                                                    <option value="">Choix</option>
                                                    <option value="1">Aujourd'hui</option>
                                                    <option value="2">Hier</option>
                                                    <option value="3">Semaine en cours</option>
                                                    <option value="4">Semaine Précédente</option>
                                                    <option value="5">Mois en cours</option>
                                                    <option value="6">Mois précédent</option>
                                                    <option value="7">Année en cours</option>
                                                    <option value="8">Année précédente</option>
                                                    </select>
                                            </div>
                                        </div>

                                        <div class="col-md-1 col-form-label">
                                            <div class="divider divider-vertical divider-primary">
                                                <div class="divider-text">
                                                    <strong>ou</strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-form-label">
                                            <div class="mb-4">
                                                <input id="activeperiod" type="checkbox" value="" /><label>Utiliser état périodique</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-form-label">
                                            <div class="form-check col-md-3 col-form-label">
                                                <label for="periode_1" class="switch">
                                                    <input type="radio" class="switch-input periode" name="periode" id="periode_1" value="mois">
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on"></span>
                                                        <span class="switch-off"></span>
                                                    </span>
                                                    <span class="switch-label"><strong>Mensuel</strong></span>
                                                </label>
                                            </div>
                                            <div class="form-check col-md-2 col-form-label">
                                                <label for="periode_0" class="switch">
                                                    <input type="radio" class="switch-input periode" name="periode" id="periode_0" value="annee">
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on"></span>
                                                        <span class="switch-off"></span>
                                                    </span>
                                                    <span class="switch-label"><strong>Annuel</strong></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                        </div>
                        <div id="periode22">
                            <div class="divider divider-dashed">
                                <div class="divider-text">
                                    <strong>
                                        PERIODE DE CONSOMMATION.
                                    </strong>
                                </div>
                            </div>
                                <div class="mb-3 row">
                                    <div class="col-md-2 col-form-label">
                                        <div class="mb-4">
                                            <label for="datedebut" class="form-label" style="font-size: 12pt;"><strong>Année début-De : *</strong></label>
                                            <select class="select2 form-select select2-accessible" name="datedebut" id="anneed">
                                                <option value=''>Année début</option>
                                                <?php
                                                for ($j=0; $j<101; $j++)
                                                { $anne=2000+$j;
                                                echo "<option value='$anne'>".$anne."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-form-label">
                                        <div class="mb-4">
                                            <label for="datefin" class="form-label" style="font-size: 12pt;"><strong>Année fin-A : *</strong></label>
                                            <select class="select2 form-select select2-accessible" name="datefin" id="anneef">
                                                <option value=''>Année fin</option>
                                                <?php
                                                for ($j=0; $j<101; $j++)
                                                { $anne=2000+$j;
                                                echo "<option value='$anne'>".$anne."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                    </div
                      </p>
                    </div>
                </div>
        </div>


        <div class="etat-stat-btn-row">
            <button id="bouton_etats_stats" type="button" onclick="etats_statistiques();" class="btn btn-lg btn-primary etat-stat-btn">
                <i class='menu-icon tf-icons ti ti-search'></i> Afficher l'état
            </button>
        </div>
    </form>
    <input type="hidden" value="{{ $compagnie }}" id="codcomp"/>
    <div id="div_retour" class="col-12"></div>
</div>
<input type="hidden" id="action_autocomplete_assure" value="{{('autocomplete_famille_assure')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<style>
.etat-stat-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(7,52,96,0.10);
    border: 1.5px solid #5bccf6;
    padding: 2.2rem 2rem 2rem 2rem;
    margin: 0 auto 2.5rem auto;
    max-width: 100%;
    font-family: 'Segoe UI', Arial, sans-serif;
}
.etat-stat-header {
    border-bottom: 2px solid #e3eafc;
    padding-bottom: 0.7rem;
    margin-bottom: 1.2rem;
    display: flex;
    align-items: center;
    gap: 1.2rem;
}
.etat-stat-breadcrumb {
    font-size: 1rem;
    color: #5bccf6;
    font-weight: 600;
}
.etat-stat-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #073460;
}
.etat-stat-form-card {
    background: #fafdff;
    border-radius: 12px;
    border: 1px solid #e3eafc;
    padding: 1.5rem 1.2rem 1.2rem 1.2rem;
    margin-bottom: 1.5rem;
}
.etat-stat-btn-row {
    display: flex;
    justify-content: center;
    margin-top: 1.5rem;
}
.etat-stat-btn {
    font-size: 1.1rem;
    font-weight: 600;
    padding: 0.7em 2.2em;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    transition: background 0.2s, color 0.2s;
}
.etat-stat-btn:hover {
    background: #073460;
    color: #fff;
}
@media (max-width: 900px) {
    .etat-stat-card { padding: 1.2rem 0.7rem; }
    .etat-stat-title { font-size: 1.1rem; }
    .etat-stat-form-card { padding: 0.7rem 0.5rem; }
    .etat-stat-btn { font-size: 1rem; padding: 0.5em 1.2em; }
}
</style>

<script type="text/javascript">
    $(document).ready(function(){
        $('.param').show();
    });

    </script>




    <script type="text/javascript">
    $(document).ready(function(){
        $('#parametres_cibles').hide();

        $("#par_matricule").click(function(event){
            $('#parametres_cibles').show('slow');
            $('#numfam').val('');
            $("#client").val('').trigger('change');
            $('#matricule').prop('disabled', false);
            $('#numfam').prop('disabled', true);
            $('#matricule').focus();

            $('#datedebut').val('');
            $('#datefin').val('');
            $("#periodpred").val('').trigger('change');
            $("#presta").val('').trigger('change');
            $("#codtypgar").val('').trigger('change');
            $("#codgaran").val('').trigger('change');
            $("#codpat").val('').trigger('change');
            $("#activeperiod").prop('checked', false);
            $("#periode_0").attr('disabled','disabled');
            $("#periode_1").attr('disabled','disabled');
        });

        $("#par_famille").click(function(event){
            $('#parametres_cibles').show('slow');
            $('#matricule').val('');
            $("#client").val('').trigger('change');
            $('#numfam').prop('disabled', false);
            $('#matricule').prop('disabled', true);
            $('#numfam').focus();

            $('#datedebut').val('');
            $('#datefin').val('');
            $("#periodpred").val('').trigger('change');
            $("#presta").val('').trigger('change');
            $("#codtypgar").val('').trigger('change');
            $("#codgaran").val('').trigger('change');
            $("#codpat").val('').trigger('change');
            $("#activeperiod").prop('checked', false);
            $("#periode_0").attr('disabled','disabled');
            $("#periode_1").attr('disabled','disabled');
        });

        $("#par_client").click(function(event){
            $('#parametres_cibles').show('slow');
            $('#numfam').val('');
            $('#matricule').val('');
            $('#client').prop('disabled', false);
            $('#numfam').prop('disabled', true);
            $('#matricule').prop('disabled', true);
            $('#client').focus();

            $('#datedebut').val('');
            $('#datefin').val('');
            $("#periodpred").val('').trigger('change');
            $("#presta").val('').trigger('change');
            $("#codtypgar").val('').trigger('change');
            $("#codgaran").val('').trigger('change');
            $("#codpat").val('').trigger('change');
            $("#activeperiod").prop('checked', false);
            $("#periode_0").attr('disabled','disabled');
            $("#periode_1").attr('disabled','disabled');
        });

        $('.periode').each(function() {
           $(this).prop('checked', false);
        });

        $("#activeperiod").prop('checked', false);

        $("#periode_0").attr('disabled','disabled');
        $("#periode_1").attr('disabled','disabled');

     //affichage du choix de la  periodes predefinies********
    var d = new Date();
    var month = d.getMonth()+1;

        $('#periodpred').on("change paste keyup", function(){

            $("#activeperiod").prop('checked', false);
            $("#periode_0").attr('disabled','disabled');
            $("#periode_1").attr('disabled','disabled');

            if($(this).val() == 1)//aujourd' hui
            {
                    var day = d.getDate();
                    var annee = d.getFullYear();
                    var mois = (month<10 ? '0' : '') + month ;
                    var jour = (day<10 ? '0' : '') + day;

                    var today = jour + '/' + mois + '/' + annee;
                    $('#datedebut').val(today);
                    $('#datefin').val(today);

                }else if ($(this).val() == 2)//hier
                {
                    var day = d.getDate()-1;
                    var jour = (day<10 ? '0' : '') + day;
                    var annee = d.getFullYear();
                    var mois = (month<10 ? '0' : '') + month ;

                    var hier = jour + '/' + mois + '/' + annee;
                    $('#datedebut').val(hier);
                    $('#datefin').val(hier);

                }else if ($(this).val() == 3)//semaine en cours
                {
                    var jour = d.getDate() - d.getDay() +1;
                    var annee = d.getFullYear();
                    var annee2 = d.getFullYear();
                    var jour2 =jour + 6;
                    var mois = (month<10 ? '0' : '') + month ;
                    var mois2 = (month<10 ? '0' : '') + month ;

                    if(mois==01 || mois==03 || mois==05 || mois==07 || mois==08 || mois==10 || mois==12)
                            {
                                    if (jour2>31)
                                    {
                                        var mois2 = mois+ 1;
                                                if (mois2>12)
                                                {
                                                    var mois2 = mois2-12;
                                                    var annee2 = annee+1;
                                                }
                                        var jour2 =jour2 - 31;
                                    }
                                    if (jour2==31)
                                    {
                                        var mois2 = mois+ 1;
                                                if (mois2>12)
                                                {
                                                    var mois2 = mois2-12;
                                                    var annee2 = annee+1;
                                                }
                                        var jour2 =jour2 - 30;
                                    }


                                    if (jour<=0)
                                        {
                                            if(mois==01)
                                            {

                                                var mois = mois- 1;
                                                    if (mois<=0)
                                                    {
                                                        var mois2 = 12+mois;
                                                        var annee = annee-1;
                                                    }

                                                var jour = 31+jour;

                                            }
                                            else if(mois==03)
                                            {

                                                var mois = mois-1;
                                                var jour = 28+jour;

                                            }
                                            else if(mois==08)
                                            {

                                                var mois = mois-1;
                                                var jour = 31+jour;

                                            }else
                                            {

                                                var mois = mois- 1;
                                                var jour = 30+jour;
                                            }
                                    }

                            }else
                            if (mois==02)
                            {
                                 if(jour2>28)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 28;
                                    }
                                    if (jour2==28)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 27;
                                    }
                                    if (jour<=0)
                                    {
                                        var mois = mois- 1;
                                        var jour = 31+jour;
                                    }
                            }
                            else
                            {
                                if (jour2>30)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 30;
                                    }
                                if (jour2==30)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 29;
                                    }
                                if (jour<=0)
                                    {
                                        var mois = mois- 1;
                                        var jour = 31+jour;
                                    }

                            }
                    jour='0'+jour;    jour=jour.substr(-2);
                    jour2='0'+jour2;  jour2=jour2.substr(-2);
                    mois='0'+mois;    mois=mois.substr(-2);
                    mois2='0'+mois2;  mois2=mois2.substr(-2);

                    var debut = jour + '/' + mois + '/' + annee;
                    var fin = jour2 + '/' + mois2 + '/' + annee2;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);

                }else if ($(this).val() == 4)//semaine précédente
                {
                    var jour = d.getDate() - d.getDay() +1;
                    var annee = d.getFullYear();
                    var annee2 = d.getFullYear();
                    var jour2 =jour + 6;
                    var mois = (month<10 ? '0' : '') + month ;
                    var mois2 = (month<10 ? '0' : '') + month ;
                        jour=jour-7;
                        jour2=jour2-7;

                    if(mois==01 || mois==03 || mois==05 || mois==07 || mois==08 || mois==10 || mois==12)
                            {
                                    if (jour2>31)
                                    {
                                        var mois2 = mois+ 1;
                                                if (mois2>12)
                                                {
                                                    var mois2 = mois2-12;
                                                    var annee2 = annee+1;
                                                }
                                        var jour2 =jour2 - 31;
                                    }
                                    if (jour2==31)
                                    {
                                        var mois2 = mois+ 1;
                                                if (mois2>12)
                                                {
                                                    var mois2 = mois2-12;
                                                    var annee2 = annee+1;
                                                }
                                        var jour2 =jour2 - 30;
                                    }


                                    if (jour<=0)
                                        {
                                            if(mois==01)
                                            {

                                                var mois = mois- 1;
                                                    if (mois<=0)
                                                    {
                                                        var mois2 = 12+mois;
                                                        var annee = annee-1;
                                                    }

                                                var jour = 31+jour;

                                            }
                                            else if(mois==03)
                                            {

                                                var mois = mois-1;
                                                var jour = 28+jour;

                                            }
                                            else if(mois==08)
                                            {

                                                var mois = mois-1;
                                                var jour = 31+jour;

                                            }else
                                            {

                                                var mois = mois- 1;
                                                var jour = 30+jour;
                                            }
                                    }

                            }else
                            if (mois==02)
                            {
                                 if (jour2>28)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 28;
                                    }
                                    if (jour2==28)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 27;
                                    }
                                    if (jour<=0)
                                    {
                                        var mois = mois- 1;
                                        var jour = 31+jour;
                                    }

                            }
                            else
                            {
                                if (jour2>30)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 30;
                                    }
                                if (jour2==30)
                                    {
                                        var mois2 = mois+ 1;
                                        var jour2 =jour2 - 29;
                                    }
                                if (jour<=0)
                                    {
                                        var mois = mois- 1;
                                        var jour = 31+jour;
                                    }

                            }
                    jour='0'+jour;    jour=jour.substr(-2);
                    jour2='0'+jour2;  jour2=jour2.substr(-2);
                    mois='0'+mois;    mois=mois.substr(-2);
                    mois2='0'+mois2;  mois2=mois2.substr(-2);


                    var debut = jour + '/' + mois + '/' + annee;
                    var fin = jour2 + '/' + mois2 + '/' + annee2;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);

                }else if ($(this).val() == 5)//mois en cours
                {

                    var jour = '01';
                    var annee = d.getFullYear();
                    var mois = (month<10 ? '0' : '') + month ;
                        if(mois==01 || mois==03 || mois==05 || mois==07 || mois==08 || mois==10 || mois==12){
                            var jour2='31';
                            }else if (mois==02){ var jour2='28';}
                            else {var jour2='30'; }
                    var debut = jour + '/' + mois + '/' + annee;
                    var fin = jour2 + '/' + mois + '/' + annee;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);

                }else if ($(this).val() == 6)//mois précédent
                {
                    var jour = '01';
                    var annee = d.getFullYear();
                    var m = month-1;
                    if (month==1){ var m = 12; var annee = d.getFullYear()-1;}
                    var mois = (m<10 ? '0' : '') + m ;
                        if(mois==01 || mois==03 || mois==05 || mois==07 || mois==08 || mois==10 || mois==12){
                            var jour2='31';
                            }else if (mois==02){ var jour2='28';}
                            else {var jour2='30'; }
                    var debut = jour + '/' + mois + '/' + annee;
                    var fin = jour2 + '/' + mois + '/' + annee;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);

                }else if ($(this).val() == 7)//année en cours
                {
                    var jour1 = '01';
                    var annee = d.getFullYear();
                    var mois1 = '01';
                    var jour2 = '31';
                    var mois2 = '12';

                    var debut = jour1 + '/' + mois1 + '/' + annee;
                    var fin = jour2 + '/' + mois2 + '/' + annee;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);

                }else if ($(this).val() == 8)//anneé précédente
                {
                    var jour1 = '01';
                    var annee = d.getFullYear();
                    var an = annee-1;
                    var mois1 = '01';
                    var jour2 = '31';
                    var mois2 = '12';

                    var debut = jour1 + '/' + mois1 + '/' + an;
                    var fin = jour2 + '/' + mois2 + '/' + an;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);

                }


        });
    //*************************************************************************************************************

    });
    //*********************************************************************************

    //controle de la recherce de compagnie
    $(document).ready(function(){
        $(".show").hide();
        $(".show").attr('disabled','disabled');
    var verif =$("#codcomp").val();
        if (verif !== '1')//affiche le bouton de recherche pour sogemad seulement
        {$("#rechcompagnie").hide();
        $('#libcomp').prop('readonly', true);
        $('#codcomp').prop('readonly', true);
        $(".mask").hide();
        $(".show").show();
        $(".show").removeAttr('disabled');
        $(".mask").attr('disabled','disabled');
        }


    //gerer etat des radio (annuel et mensuel) desactiver ou activer
    //$("#periode_0").attr('disabled','disabled');
    //$("#periode_1").attr('disabled','disabled');
    //$("#period").hide();
    $("#periode22").hide();
    //$("#filtre").hide();
    //$("#famille").hide();
    //$("#compagnie").hide();
    //$("#period").hide();
    //$("#client").hide();
    //$("#parametre").hide();
    //$("#parametre").hide();
    //$("#patho").hide();
    //quand choix requette 22

    var val= $('#req').val();
        if(val == 22)
        {
            $("#periode22").show();
            $('#anneed').attr('required','required');
            $('#anneef').attr('required','required')
            $("#period").hide();

        }else
        {
            $("#periode22").hide();
            $("#period").show();
            $('#anneed').removeAttr('required');
            $('#anneef').removeAttr('required');

        }



    $('[name = requette]').click (function(){
        var val= $(this).val();

        if(val == 22)
        {
            $("#periode22").show();
            $('#anneed').attr('required','required');
            $('#anneef').attr('required','required')
            $("#period").hide();

        }else
        {
            $("#periode22").hide();
            $("#period").show();
            $('#anneed').removeAttr('required');
            $('#anneef').removeAttr('required');

        }
    });



    $('#activeperiod').click (function(){

      if($('#activeperiod').is(':checked') ) //si cest cocher
      {
        /*
        */

        $("#periode_0").removeAttr('disabled');
        $("#periode_1").removeAttr('disabled');
        //$('#periodpred').attr('readonly','readonly');

        $('#datedebut').val('');
        $('#datefin').val('');
        //$("#periodpred").val('').trigger('change');

        $('[name=periode]').on("change paste keyup", function(){
            var d = new Date();
            var month = d.getMonth()+1;
            if ($(this).val() == 'annee')
                {//si radio 'Annuel' est coché

            var jour1 = '01';
                    var annee = d.getFullYear();
                    var mois1 = '01';
                    var jour2 = '31';
                    var mois2 = '12';

                    var debut = jour1 + '/' + mois1 + '/' + annee;
                    var fin = jour2 + '/' + mois2 + '/' + annee;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);
                }

                else if ($(this).val() == 'mois')//si radio 'Mensuel' est coché
                {

                    var jour = '01';
                    var annee = d.getFullYear();
                    var mois = (month<10 ? '0' : '') + month ;
                        if(mois==01 || mois==03 || mois==05 || mois==07 || mois==08 || mois==10 || mois==12){
                            var jour2='31';
                            }else if (mois==02){ var jour2='28';}
                            else {var jour2='30'; }
                    var debut = jour + '/' + mois + '/' + annee;
                    var fin = jour2 + '/' + mois + '/' + annee;
                    $('#datedebut').val(debut);
                    $('#datefin').val(fin);
                }
        });

      }
      else if($('#activeperiod').is(':not(:checked)') ) //si cest decocher
      {
        $("#periode_0").attr('disabled','disabled');
        $("#periode_1").attr('disabled','disabled');
        $('#periodpred').removeAttr('readonly');
      }


    });
    });


    $('#anneed').on("change paste keyup", function() {
          var valeur = $(this).val();
            $('#datedebut').val(valeur);
    });

    $('#anneef').on("change paste keyup", function() {
          var valeur = $(this).val();
            $('#datefin').val(valeur);
    });


    $("input[type='radio'][name='requette']").click (function(){
    var requette = $(this).val();
        $('#req').val(requette);
    //alert(requette);
    });


    //choisir un adherent pour obtenir un code famille
    function affichage1(){
        $('#dialog').dialog({
            autoOpen: false,
            bgiframe: true,
            modal: true,
            width: 'auto',
            height: 'auto',
            show: 'blind',
            position: 'center',
            title: 'Choisir un numéro de famille'
        });
        $.ajax({
            type: 'GET',
            url: 'PHP/recherche_adherant.php',
            data: 'req='+$('#req').val()+"&choisir="+$('#choisir').val()+"&page="+$('#page').val()+"&nomassure="+$('#nomassure').val(),
            success: function(msg){
                $('#dialog').html(msg);
                $('#dialog').dialog('open');

                $('#btClose').bind('click', function(){
                    $('#dialog').dialog('close');
                });

            },
            error: function(){alert("Erreur Serveur");}
        });
    }

    $(document).ready(function(){

        $('#rechfamille').click(function(){
            affichage1();
        });

    });

    //recherche de la compagnie
    function affichage2(){
        $('#dialog').dialog({
            autoOpen: false,
            bgiframe: true,
            modal: true,
            width: 'auto',
            height: 'auto',
            show: 'blind',
            position: 'center',
            title: 'Choisir une compagnie'
        });
        $.ajax({
            type: 'GET',
            url: 'PHP/choix_compagnie.php',
            data: 'req='+$('#req').val()+"&page="+$('#page').val(),
            success: function(msg){
                $('#dialog').html(msg);
                $('#dialog').dialog('open');

                $('#btClose').bind('click', function(){
                    $('#dialog').dialog('close');
                });

            },
            error: function(){alert("Erreur Serveur");}
        });
    }

    $(document).ready(function(){

        $('#rechcompagnie').click(function(){
            affichage2();
        });

    });

    //choisir le client
    function affichage3(){
        $('#dialog').dialog({
            autoOpen: false,
            bgiframe: true,
            modal: true,
            width: 'auto',
            height: 'auto',
            show: 'blind',
            position: 'center',
            title: 'Choisir un client'
        });
        $.ajax({
            type: 'GET',
            url: 'PHP/choix_client.php',
            data: 'req='+$('#req').val()+"&page="+$('#page').val()+"&nomcli="+$('#nomcli').val()+"&codcomp="+$('#codcomp').val(),
            success: function(msg){
                $('#dialog').html(msg);
                $('#dialog').dialog('open');

                $('#btClose').bind('click', function(){
                    $('#dialog').dialog('close');
                });

            },
            error: function(){alert("Erreur Serveur");}
        });
    }

    $(document).ready(function(){

        $('#rechclient').click(function(){
            affichage3();
        });

    });

    //choisir le prestataire
    function affichage4(){
        $('#dialog').dialog({
            autoOpen: false,
            bgiframe: true,
            modal: true,
            width: 'auto',
            height: 'auto',
            show: 'blind',
            position: 'center',
            title: 'Choisir un prestataire'
        });
        $.ajax({
            type: 'GET',
            url: 'PHP/choix_presta1.php',
            data: 'req='+$('#req').val()+"&codpresta="+$('#codpresta').val()+"&page="+$('#page').val()+"&nompresta="+$('#nompresta').val()+"&matr="+$('#matr').val()+"&codcomp="+$('#codcomp').val()+"&numcli="+$('#numcli').val(),
            success: function(msg){
                $('#dialog').html(msg);
                $('#dialog').dialog('open');

                $('#btClose').bind('click', function(){
                    $('#dialog').dialog('close');
                });

            },
            error: function(){alert("Erreur Serveur");}
        });
    }

    $(document).ready(function(){

        $('#rechpresta').click(function(){
            affichage4();
        });

    });
    </script>
    <script>
        $(function () {
            $('#nom').autocomplete({
                source: $('#action_autocomplete_assure').val(),
                minLength: 2,  // MINIMUM CARACTERE : 2
            });
        });
    </script>
