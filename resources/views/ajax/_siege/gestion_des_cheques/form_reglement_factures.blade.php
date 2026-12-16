<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 2px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px">
            <div class="card-body">
                <div class="mb-3 row">
                    <div class="col-md-4 col-form-label">
                        <div class="col-md-12 mb-4">
                            <label for="prestataire" class="form-label" style="font-size: 12pt;"><strong>Prestataire * :</strong></label>
                            <select id="prestataire" onchange="search_libcheq();" class="select2 form-select" data-allow-clear="true">
                                <option value="">Cliquez ici pour rechercher le prestataire</option>
                                    @foreach($prestataires as $prestataire)
                                <option value="{{$prestataire->codpresta}}">{{$prestataire->nompresta}}</option>
                                    @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="col-md-12 mb-4">
                            <label for="compagnie" class="form-label" style="font-size: 12pt;"><strong>Compagnie * :</strong></label>
                            <select id="compagnie" onchange="search_libcheq();" class="select2 form-select" data-allow-clear="true">
                                <option value="">Cliquez ici pour rechercher le prestataire</option>
                                @foreach($compagnies as $compagnie)
                                    <option value="{{$compagnie->codcomp}}">{{$compagnie->libcomp}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="col-md-12 mb-4">
                            <label for="mois" class="form-label" style="font-size: 12pt;"><strong>Consommation (Mois) * :</strong></label>
                            <select id="mois" onchange="search_libcheq();" class="select2 form-select" data-allow-clear="true">
                                <option value="">Choisir</option>
                                <option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "01") echo 'selected';?> value="01">Janvier</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "02") echo 'selected';?>  value="02">Février</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "03") echo 'selected';?> value="03">Mars </option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "04") echo 'selected';?>  value="04">Avril</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "05") echo 'selected';?> value="05">Mai</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "06") echo 'selected';?>  value="06">Juin</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "07") echo 'selected';?>  value="07">Juillet</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "08") echo 'selected';?>  value="08" >Août</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "09") echo 'selected';?> value="09">Septembre</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "10") echo 'selected';?> value="10">Octobre</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "11") echo 'selected';?> value="11">Novembre</option>
								<option style="font-weight:bold; font-size:15px;color:blue" <?php if($mois == "12") echo 'selected';?> value="12">Décembre</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="col-md-12 mb-4">
                            <label for="annee" class="form-label" style="font-size: 12pt;"><strong>Consommation (Année) * :</strong></label>
                            <select id="annee" onchange="search_libcheq();" class="select2 form-select" data-allow-clear="true">
                                <option value="">Choisir</option>
                                <option style="font-weight:bold; font-size:15px;color:blue" value="2020" <?php if($annee == "2020") echo 'selected';?>>2020</option>
								<option style="font-weight:bold; font-size:15px;color:blue"  value="2021" <?php if($annee == "2021") echo 'selected';?>>2021</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2022" <?php if($annee == "2022") echo 'selected';?>>2022 </option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2023" <?php if($annee == "2023") echo 'selected';?>>2023</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2024" <?php if($annee == "2024") echo 'selected';?>>2024</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2025" <?php if($annee == "2025") echo 'selected';?>>2025</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2026" <?php if($annee == "2026") echo 'selected';?>>2026</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2027" <?php if($annee == "2027") echo 'selected';?>>2027</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2028" <?php if($annee == "2028") echo 'selected';?>>2028</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2029" <?php if($annee == "2029") echo 'selected';?>>2029</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2030" <?php if($annee == "2030") echo 'selected';?>>2030</option>
								<option style="font-weight:bold; font-size:15px;color:blue" value="2031" <?php if($annee == "2031") echo 'selected';?>>2031</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="col-md-12 mb-4">
                            <label for="button"  class="form-label" style="font-size: 12pt;"></label><br/>
                            <button id="button" onclick="afficher_factures()" type="button" class="btn btn-sm btn-success waves-effect waves-light">Afficher <i class="ti ti-check me-1"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
