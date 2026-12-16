<?php
    use App\Models\All_model;
    $all_model = new All_model();
    use Illuminate\Support\Facades\Session;
    $numero_rangement = "";
?>

@if(count($donnees) > 0)
@php
    Session::put('facture_a_ranger_en_salle', $donnees);
    Session::put('date_remise_cheque_archive', $donnees[0]->dateremise);
    $numero_rangement = $donnees[0]->numero_rangement;
@endphp
<br>
@if($donnees[0]->rangement == 1)
<div style="border-bottom: 2px solid #e68f3c; border-top: 4px solid #e68f3c; border-left: 2px solid #e68f3c; border-right: 2px solid #e68f3c; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card">
@else
<div style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card">
@endif
    <div class="card-datatable text-nowrap">
        <div class="col-xl-12">
            <div class="nav-align-top mb-4">
                <div style=" overflow:auto; width:100%; border-radius:5px" class="row card-header">
                    @if($donnees[0]->rangement == 1)
                        <div class="row">
                            <div class="d-flex align-items-center lh-1 me-3 mb-3 mb-sm-0">
                                <span class="badge badge-dot bg-warning me-1"></span> <strong><i>Cette journée a été archivée, néanmoins vous pouvez toujours modifier le lieu de rangement.</i><strong>
                            </div>
                        </div>
                    @endif
                    <table id="tableau" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NUMERO DE REGLEMENT</th>
                                <th>NOM PRESTA</th>
                                <th>NUMERO CHEQUE</th>
                                <th>DATE DU CHEQUE</th>
                                <th>DATE DE REMISE</th>
                                <th>BANQUE</th>
                                <th>MONTANT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($donnees as $value)
                            <tr>
                                <td>{{$value->numregle}}</td>
                                <td>{{$value->nompresta ?? ''}}</td>
                                <td>
                                    <button onclick="recherche_direct_num_cheque('{{$value->numcheq}}');" style="width: 100%;" type="button" class="btn rounded-pill btn-outline-info waves-effect">
                                        <i class="tf-icons ti ti-search ti-xs me-1"></i>
                                        {{$value->numcheq}}
                                    </button>
                                </td>
                                <td>{{date_fr($value->datecheq)}}</td>
                                <td>{{date_fr($value->dateremise)}}</td>
                                <td>{{$value->libcourt}}</td>
                                <td><span class="badge bg-label-primary me-1">{{$value->montregle}}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if($donnees[0]->rangement == 1)
        <div style="border-bottom: 2px solid #e68f3c; border-top: 4px solid #e68f3c; border-left: 2px solid #e68f3c; border-right: 2px solid #e68f3c; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card">
        @else
        <div style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card">
        @endif
            <div class="mb-1 row">
                <div style="margin-bottom: 5px;" class="col-md-3">
                    <label for="salle_archive" class="form-label" style="font-size: 12pt;"><strong>Salle d'archive * :</strong></label>
                    <select multiple onchange="recherche_param_archive('epi');" id="salle_archive" class="select2 form-select form-select-lg">
                        <option value="0">Salle</option>
                        @foreach($salles as $value)
                            <option value="{{$value->numsal}}">{{$value->nomsal}}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 5px;" class="col-md-3">
                    <label for="epi_salle" class="form-label" style="font-size: 12pt;"><strong>Epi * :</strong></label>
                    <select onchange="recherche_param_archive('travee');" id="epi_salle" class="select2 form-select form-select-lg">
                        <option value=""></option>
                    </select>
                </div>
                <div style="margin-bottom: 5px;" class="col-md-2">
                    <label for="travee_salle" class="form-label" style="font-size: 12pt;"><strong>Travée * :</strong></label>
                    <select onchange="recherche_param_archive('casier');" id="travee_salle" class="select2 form-select form-select-lg">
                        <option value=""></option>
                    </select>
                </div>
                <div style="margin-bottom: 5px;" class="col-md-2">
                    <label for="casier_salle" class="form-label" style="font-size: 12pt;"><strong>Casier * :</strong></label>
                    <select onchange="recherche_param_archive('rayon');" id="casier_salle" class="select2 form-select form-select-lg">
                        <option value=""></option>
                    </select>
                </div>
                <div style="margin-bottom: 5px;" class="col-md-2">
                    <label for="rayon_salle" class="form-label" style="font-size: 12pt;"><strong>Rayon * :</strong></label>
                    <select id="rayon_salle" class="select2 form-select select2-hidden-accessible" multiple="">
                        <option value=""></option>
                    </select>
                </div>
            </div>
        </div>
        <div id="btn_enregistre_rangement" style="margin-bottom: 5px;" class="col-md-12">
            <br>
            <center>
                @if($donnees[0]->rangement == 1)
                <button onclick="enregistrer_rangement('modification');" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="submit" class="btn btn-warning waves-effect waves-light">
                    Modifier le rangement <i class='menu-icon tf-icons ti ti-edit'></i>
                </button>
                @else
                <button onclick="enregistrer_rangement('enregistrement');" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="submit" class="btn btn-success waves-effect waves-light">
                    Enregistrer le rangement <i class='menu-icon tf-icons ti ti-check'></i>
                </button>
                @endif
            </center>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
@else
    <br>
    <span style="width: 100%; font-size: 14pt;" class="badge bg-warning">Aucune facture remise et non archivée n'a été trouvée</span>
@endif

<div id="retour_enreg_facture_salle"></div>

<input type="hidden" id="numero_rangement" value="{{$numero_rangement}}">
<input type="hidden" id="action_recherche_param_archive" value="{{('recherche_param_archive')}}">
<input type="hidden" id="action_enregistrer_rangement" value="{{('enregistrer_rangement')}}">
<input type="hidden" id="action_recherche_direct_num_cheque" value="{{('recherche_direct_num_cheque')}}">
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>

<script>
    function recherche_param_archive(param)
    {
        var formData = new FormData();

        if(param == 'epi')
        {
            formData.append('param', param);
            formData.append('salle_archive', $("#salle_archive").val());
        }

        if(param == 'travee')
        {
            formData.append('param', param);
            formData.append('epi_salle', $("#epi_salle").val());
        }

        if(param == 'casier')
        {
            formData.append('param', param);
            formData.append('travee_salle', $("#travee_salle").val());
        }

        if(param == 'rayon')
        {
            formData.append('param', param);
            formData.append('casier_salle', $("#casier_salle").val());
        }

        $.ajax({
        url: $("#action_recherche_param_archive").val(),
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
                if(param == 'epi'){$("#epi_salle").html(response);}
                if(param == 'travee'){$("#travee_salle").html(response);}
                if(param == 'casier'){$("#casier_salle").html(response);}
                if(param == 'rayon'){$("#rayon_salle").html(response);}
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

    function enregistrer_rangement(action)
    {
        var salles_archive = $("#salle_archive").val(); // tableau de valeurs
        var epi_salle = $("#epi_salle").val();
        var travee_salle = $("#travee_salle").val();
        var casier_salle = $("#casier_salle").val();
        var rayon_salle = $("#rayon_salle").val();
        var numero_rangement = $("#numero_rangement").val();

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

        if(!salles_archive || salles_archive.length === 0 || salles_archive.includes('0'))
        {
            $("#salle_archive").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la/les salle(s) svp.</font>'
            })
            return;
        }

        if((epi_salle == '0')||(epi_salle == ''))
        {
            $("#epi_salle").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'épi svp.</font>'
            })
            return;
        }

        if((travee_salle == '0')||(travee_salle == ''))
        {
            $("#travee_salle").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la travée svp.</font>'
            })
            return;
        }

        if((casier_salle == '0')||(casier_salle == ''))
        {
            $("#casier_salle").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le casier svp.</font>'
            })
            return;
        }

        if((rayon_salle == '0')||(rayon_salle == ''))
        {
            $("#rayon_salle").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le rayon svp.</font>'
            })
            return;
        }

        $("#btn_enregistre_rangement").hide(80);
        $("#retour_enreg_facture_salle").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        var total = salles_archive.length;
        var done = 0;
        var responses = [];

        salles_archive.forEach(function(salle_archive) {
            var formData = new FormData();
            formData.append('salle_archive', salle_archive);
            formData.append('epi_salle', epi_salle);
            formData.append('travee_salle', travee_salle);
            formData.append('casier_salle', casier_salle);
            formData.append('rayon_salle', rayon_salle);
            formData.append('numero_rangement', numero_rangement);
            formData.append('action', action);

            $.ajax({
                url: $("#action_enregistrer_rangement").val(),
                data: formData,
                type: 'POST',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    responses.push(response);
                    done++;
                    if(done === total) {
                        $("#retour_enreg_facture_salle").html(responses.join('<hr>'));
                        $("#btn_enregistre_rangement").show(80);
                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès pour toutes les salles sélectionnées.</font>'
                        })
                    }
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
        });
    }

    function recherche_direct_num_cheque(numcheq)
    {
        $("#btn_declenche_modal_universel_historique")[0].click();
        $("#titre_modal_historique").html('');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        var formData = new FormData();
        formData.append('numcheq', numcheq);

        $.ajax({
        url: $("#action_recherche_direct_num_cheque").val(),
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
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
