<?php
    use App\Models\All_model;
    $all_model = new All_model();
    $n = 0;
?>
<!-- <div style="border-bottom: 4px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <br>
    <div class="mb-3 row">
        <div style="margin-bottom: 2px;" class="col-md-5">
            <label for="medecin" class="form-label" style="font-size: 12pt;"><strong>Sélectionnez le médecin conseil qui a traité le bon :</strong></label>
        </div>
        <div class="select2-primary col-md-7">
            <select placeholder="Sélectionnez le medecin" id="medecin" class="select2 form-select vide">
                    <option value="0">Médecin</option>
                @foreach($medecins as $value)
                    <option value="{{$value->codmed}}">{{$value->nomedecin}}</option>
                @endforeach
            </select>
        </div>
    </div>
</div> -->
<div class="mb-3"></div>
<div id="autocompletion_dans_ce_modal" style="border-bottom: 4px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <br>
    @if(count($resultat_medicaments) > 0)
        @foreach($resultat_medicaments as $value)
        @php $n++; @endphp
        <div class="row card-header">
            <div class="col-md-5">
                <strong>Médicament {{$n}}</strong>
                <span style="width: 100%; font-weight: bold; font-size: 11pt;" class="badge bg-label-primary">
                    {{$value->pr_nom}} X {{$value->qteserv}} = <span style="color: red;">{{number_format($value->prixuni*$value->qteserv ?? "0", 0, ',', '.')}} F.CFA</span>
                </span>
                <input type="hidden" id="medicament_{{$n}}" value="{{$value->pr_nom}} .::. {{$value->pr_code}} .::. {{$value->rembourse_en_comp}} .::. {{$value->code_non_conforme}}">
            </div>
            <div class="fw-medium col-md-3"><br>
                <label class="switch switch-info">
                    <input id="medicament_exclu_{{$n}}" type="checkbox" class="switch-input">
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="ti ti-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="ti ti-x"></i>
                        </span>
                    </span>
                    <span class="switch-label"><strong>Médicament {{$n}} exclu</strong></span>
                </label>
            </div>
            <div style="margin-bottom: 5px;" class="col-md-5">
                <strong>Affections non conformes médicament {{$n}}</strong>
                <span style="width: 100%; font-weight: bold; font-size: 11pt;" class="badge bg-label-primary">
                    <div class="select2-primary">
                        <div class="position-relative">
                            <select id="affections_exclues_{{$n}}" class="select2 form-select select2-hidden-accessible" multiple="">
                                @foreach($codaffection as $value2)
                                    <option value="{{$value2->codeaff}}">{{$value2->codeaff}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </span>
            </div>
        </div>
        <hr>
        @endforeach
    @else
        <div class="row card-header">
            <div class="col-md-5">
                <strong>Médicament 1</strong><br>
                <input class="form-control champ_medicament" type="text" id="medicament_1" value="" placeholder="Saisir puis sélectionner le médicament 1">
            </div>
            <div class="fw-medium col-md-3"><br>
                <label class="switch switch-info">
                    <input id="medicament_exclu_1" type="checkbox" class="switch-input">
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="ti ti-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="ti ti-x"></i>
                        </span>
                    </span>
                    <span class="switch-label"><strong>Médicament 1 exclu</strong></span>
                </label>
            </div>
            <div style="margin-bottom: 5px;" class="col-md-4">
                <strong>Affections non conformes médicament 1</strong>
                <span style="width: 100%; font-weight: bold; font-size: 11pt;" class="badge bg-label-primary">
                    <div class="select2-primary">
                        <div class="position-relative">
                            <select id="affections_exclues_1" class="select2 form-select select2-hidden-accessible" multiple="">
                                @foreach($codaffection as $value2)
                                    <option value="{{$value2->codeaff}}" >{{$value2->codeaff}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </span>
            </div>
        </div><hr>
        <div class="row card-header">
            <div class="col-md-5">
                <strong>Médicament 2</strong><br>
                <input class="form-control champ_medicament" type="text" id="medicament_2" value="" placeholder="Saisir puis sélectionner le médicament 2">
            </div>
            <div class="fw-medium col-md-3"><br>
                <label class="switch switch-info">
                    <input id="medicament_exclu_2" type="checkbox" class="switch-input">
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="ti ti-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="ti ti-x"></i>
                        </span>
                    </span>
                    <span class="switch-label"><strong>Médicament 2 exclu</strong></span>
                </label>
            </div>
            <div style="margin-bottom: 5px;" class="col-md-4">
                <strong>Affections non conformes médicament 2</strong>
                <span style="width: 100%; font-weight: bold; font-size: 11pt;" class="badge bg-label-primary">
                    <div class="select2-primary">
                        <div class="position-relative">
                            <select id="affections_exclues_2" class="select2 form-select select2-hidden-accessible" multiple="">
                                @foreach($codaffection as $value2)
                                    <option value="{{$value2->codeaff}}" >{{$value2->codeaff}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </span>
            </div>
        </div><hr>
        <div class="row card-header">
            <div class="col-md-5">
                <strong>Médicament 3</strong><br>
                <input class="form-control champ_medicament" type="text" id="medicament_3" value="" placeholder="Saisir puis sélectionner le médicament 3">
            </div>
            <div class="fw-medium col-md-3"><br>
                <label class="switch switch-info">
                    <input id="medicament_exclu_3" type="checkbox" class="switch-input">
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="ti ti-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="ti ti-x"></i>
                        </span>
                    </span>
                    <span class="switch-label"><strong>Médicament 3 exclu</strong></span>
                </label>
            </div>
            <div style="margin-bottom: 5px;" class="col-md-4">
                <strong>Affections non conformes médicament 3</strong>
                <span style="width: 100%; font-weight: bold; font-size: 11pt;" class="badge bg-label-primary">
                    <div class="select2-primary">
                        <div class="position-relative">
                            <select id="affections_exclues_3" class="select2 form-select select2-hidden-accessible" multiple="">
                                @foreach($codaffection as $value2)
                                    <option value="{{$value2->codeaff}}" >{{$value2->codeaff}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </span>
            </div>
        </div>
    @endif
    <br>
</div>
<br>
<div id="div_retour_restriction"></div>
<br>
<div id="div_btn_restreindre_medicament" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
    <br>
    <center>
        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" onclick="enregistrer_restriction_medicament();" class="btn btn-success waves-effect waves-light"><i class="ti ti-check me-1"></i> Enregistrer la restriction</button>
        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" data-bs-dismiss="modal" class="btn btn-youtube waves-effect waves-light"><i class="ti ti-x me-1"></i> Annuler</button>
    <center>
    <br>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<input type="hidden" id="action_autocomplete_medicaments_delacres_beneficiaire" value="{{('autocomplete_medicaments_exclusion')}}">
<input type="hidden" id="action_enregistrer_restriction_medicament" value="{{('enregistrer_restriction_medicament')}}">

<script>
    $(function () {
        $('.champ_medicament').autocomplete({
            source: $('#action_autocomplete_medicaments_delacres_beneficiaire').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
            appendTo: "#autocompletion_dans_ce_modal"
        });
    });

    function enregistrer_restriction_medicament()
    {
        var medicament_1 = $("#medicament_1").val();
        var affections_exclues_1 = $("#affections_exclues_1").val();
        var medicament_2 = $("#medicament_2").val();
        var affections_exclues_2 = $("#affections_exclues_2").val();
        var medicament_3 = $("#medicament_3").val();
        var affections_exclues_3 = $("#affections_exclues_3").val();

        var medicament_exclu_1 = $("#medicament_exclu_1");
        var medicament_exclu_2 = $("#medicament_exclu_2");
        var medicament_exclu_3 = $("#medicament_exclu_3");

        if(medicament_exclu_1.is(":checked")){medicament_exclu_1 = '1';}else{medicament_exclu_1 = '0';}
        if(medicament_exclu_2.is(":checked")){medicament_exclu_2 = '1';}else{medicament_exclu_2 = '0';}
        if(medicament_exclu_3.is(":checked")){medicament_exclu_3 = '1';}else{medicament_exclu_3 = '0';}
        
        $("#div_retour_restriction").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#div_btn_restreindre_medicament").hide(80);

        $.ajax({
            url: $("#action_enregistrer_restriction_medicament").val(),
            data: {
                'medicament_1': medicament_1,
                'affections_exclues_1': affections_exclues_1,
                'medicament_2': medicament_2,
                'affections_exclues_2': affections_exclues_2,
                'medicament_3': medicament_3,
                'affections_exclues_3': affections_exclues_3,
                'medicament_exclu_1': medicament_exclu_1,
                'medicament_exclu_2': medicament_exclu_2,
                'medicament_exclu_3': medicament_exclu_3
            },
            type: 'post',
            success: function(response) {
                $("#div_btn_restreindre_medicament").show(80);
                $("#div_retour_restriction").html(response);
                // $("#btn_ferme_modal_historique")[0].click();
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