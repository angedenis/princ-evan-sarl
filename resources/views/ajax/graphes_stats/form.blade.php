<?php
    use App\Models\All_model; $all_model = new All_model();
?>
<div class="row">
    <div class="col-xl-12">
        {{-- <span style="font-size: 14pt;"></span> --}}
        <div class="">
            <ul class="nav nav-tabs nav-fill" role="tablist">
                <li class="nav-item">
                    <button onclick="efface_ancienne_recherche();" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-home" aria-controls="navs-justified-home" aria-selected="true">
                        <span class="badge badge-center bg-success">
                            <i class="ti ti-chart-pie"></i>
                        </span>&nbsp;
                        <strong>CONSO ANNUELLE : ASSURE</strong>
                    </button>
                </li>
                <li class="nav-item">
                    <button onclick="efface_ancienne_recherche();" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-profile" aria-controls="navs-justified-profile" aria-selected="false">
                        <span class="badge badge-center bg-info">
                            <i class="ti ti-chart-pie"></i>
                        </span>&nbsp;
                        <strong>CONSO ANNUELLE : FAMILLE</strong>
                    </button>
                </li>
                <li class="nav-item">
                    <button onclick="efface_ancienne_recherche();" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-messages" aria-controls="navs-justified-messages" aria-selected="false">
                        <span class="badge badge-center bg-warning">
                            <i class="ti ti-chart-pie"></i>
                        </span>&nbsp;
                        <strong>CONSO ANNUELLE : SOCIETE</strong>
                    </button>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4">
                            <select id="annee_assure" name="annee_assure" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez l'année</option>
                                @for($i=2019; $i<=date('Y'); $i++)
                                    <option value="{{$i}}">{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input style="font-weight:bold;" id="matricule" name="matricule" class="form-control form-control" type="text" autocomplete="off" placeholder="Matricule" />
                        </div>
                        <div class="col-md-4 div_btn_graph">
                            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="recherche_stats('assure');" class="btn btn-primary waves-effect waves-light">Rechercher <i class='menu-icon tf-icons ti ti-search'></i></button>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="navs-justified-profile" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4">
                            <select id="annee_famille" name="annee_famille" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez l'année</option>
                                @for($i=2019; $i<=date('Y'); $i++)
                                    <option value="{{$i}}">{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input style="font-weight:bold;" id="matricule_famille" name="matricule_famille" class="form-control form-control" type="text" autocomplete="off" placeholder="Matricule" />
                        </div>
                        <div class="col-md-4 div_btn_graph">
                            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="recherche_stats('famille');" class="btn btn-primary waves-effect waves-light">Rechercher <i class='menu-icon tf-icons ti ti-search'></i></button>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="navs-justified-messages" role="tabpanel">

                    <div id="error_stats" class="alert alert-warning alert-dismissible fade" role="alert">
                        <strong>Veuillez renseigner tous les champs svp</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <div class="row align-items-end">
                        <div class="col-md-3  form-group">
                            {{-- <select id="annee_client" name="annee_client" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez l'année</option>
                                @for($i=2019; $i<=date('Y'); $i++)
                                    <option value="{{$i}}">{{$i}}</option>
                                @endfor
                            </select> --}}
                        <label for="date_debut form-group">Sélectionnez la date de debut</label>
                        <input style="font-weight:bold;" id="date_debut" name="date_debut" class="form-control form-control" type="date"  placeholder="Date de debut" />
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="date_debut">Sélectionnez la date de fin</label>
                            <input style="font-weight:bold;" id="date_fin" name="date_fin" class="form-control form-control" type="date" placeholder="Date de fin" />
                        </div>

                        <div class="col-md-3 ">
                            <select id="client" name="client" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez la société</option>
                                @foreach($client as $value)
                                    <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 div_btn_graph">
                            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="recherche_stats('client');" class="btn btn-primary waves-effect waves-light">Rechercher <i class='menu-icon tf-icons ti ti-search'></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="action_recherche_stats" value="{{('recherche_stats')}}">


<div id="myretour">

</div>
<div id="retour_stats"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_enregistre_parametre_archive" value="{{('enregistre_parametre_archive')}}">
<input type="hidden" id="action_liste_des_agences_un_opticien" value="{{('liste_des_agences_un_opticien')}}">
<input type="hidden" id="action_liste_des_agences_tous_opticiens" value="{{('liste_des_agences_tous_opticiens')}}">

<script>
    function efface_ancienne_recherche()
    {
        $("#retour_stats").html("");
    }
    function imprimer_exporter(){
        window.open("impression/statistique", "_blank");
    }
</script>
