@php
    use App\Models\All_model; $all_model = new All_model();
    $verif_bordereau = $all_model->get_table_where('tmpbordereau', 'numregle', $reception[0]->numregle);
    $checked = '';
    if(count($verif_bordereau) > 0)
    {
        $checked = 'checked';
    }
@endphp
<form id="recep_form" method="POST">
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="alert alert-info align-items-center" role="alert">
                    <div class="row">
                    @if(isset($reception[0]->imprime) && $reception[0]->imprime == 1)
                        <div class="col-md-12" style="margin-bottom: 10px;">
                            <div class="alert alert-warning d-flex align-items-center" role="alert" style="margin-bottom: 0;">
                                <i class="ti ti-alert-triangle ti-xs me-2" style="font-size: 35px;"></i>
                                <strong style="font-size: 35px;">QUITTANCE DE REGLEMENT N° {{$reception[0]->numregle}} déjà imprimée</strong>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-4">
                            <center>
                                <a target="_blank" href="{{config('app.url')}}imprime_quittance_reglement/{{$reception[0]->numregle}}">
                                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-success waves-effect waves-light">
                                        <i class="tf-icons ti ti-printer ti-xs me-1"></i> Imprimer la quittance de règlement
                                    </button>
                                </a>
                            </center>
                        </div>
                        <div class="col-md-4">
                            <center>
                                <a target="_blank" href="{{config('app.url')}}imprime_liste_totale_des_bons/{{$reception[0]->numregle}}">
                                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-warning waves-effect waves-light">
                                        <i class="tf-icons ti ti-printer ti-xs me-1"></i> Liste totale des bons
                                    </button>
                                </a>
                            </center>
                        </div>
                        <div class="col-md-4">
                            <center>
                                <a target="_blank" href="{{config('app.url')}}imprime_liste_des_bons_avec_exclusion/{{$reception[0]->numregle}}">
                                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                        <i class="tf-icons ti ti-printer ti-xs me-1"></i> Liste des bons avec exclusion
                                    </button>
                                </a>
                            </center>
                        </div>
                        <div style="margin-top: 20px;" class="col-md-6">
                            <center>
                                <div class="btn btn-outline-primary waves-effect">
                                    <strong>CONSOMMATIONS DE : {{libelle_periode($reception[0]->periodconso)}}</strong>
                                </div>
                            </center>
                        </div>
                        <div style="margin-top: 20px;" class="col-md-6">
                            <center>
                                <div class="btn btn-outline-primary waves-effect">
                                    <label class="switch switch-primary">
                                        <span class="switch-label"><strong>AJOUTER AU BORDEREAU DE PAIE</strong></span>
                                        <input onclick="ajouter_au_bordereau_de_paie();" type="checkbox" class="switch-input" id="check_ajouter_au_border" {{$checked}}>
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                        &nbsp;&nbsp;&nbsp;
                                    </label>
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
                <div style="overflow:auto; width:100%; border-radius:5px; border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div class="card-datatable text-nowrap">
                        <table id="tableau" class="table table-striped" style="width:100%;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th><span style="color: black; font-weight: bold;">N° SINITRE</th>
                                    <th><span style="color: black; font-weight: bold;">SOCIETE / GROUPE</th>
                                    <th><span style="color: black; font-weight: bold;">N° BON</th>
                                    <th><span style="color: black; font-weight: bold;">MATRICULE</th>
                                    <th><span style="color: black; font-weight: bold;">DATE SOINS</th>
                                    <th><span style="color: black; font-weight: bold;">MONTANT A PAYER</th>
                                    <th><span style="color: black; font-weight: bold;">MONTANT EXCLU</th>
                                    <th><span style="color: black; font-weight: bold;">MOTIF EXCLUSION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($decompt as $value)
                                <tr>
                                    <td>
                                        @if(($value->montexcl > 0)&&($value->montremb == 0))
                                        <button onclick="retirer_bon_decompt_de_la_liste();" title="Voir les bons saisis sur la facture" type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect">
                                            <i class="tf-icons ti ti-x"></i>
                                        </button>
                                        @endif
                                    </td>
                                    <td width="15%">
                                        <span style="font-size: 12pt; width: 100%;" class="badge bg-label-primary me-1"><span style="color: red;">{{$value->numrecep}}</span></span>
                                    </td>
                                    <td>{{$value->nomcli}}</td>
                                    <td>{{$value->numbon}}</td>
                                    <td>{{$value->matricule}}</td>
                                    <td>{{date_fr($value->datsoin)}}</td>
                                    <td><span style="font-size: 12pt; width: 100%;" class="badge bg-label-primary me-1"><span style="color: red;">{{number_format($value->montremb ?? "0", 0, ',', '.')}}</span></span></td>
                                    <td>{{number_format($value->montexcl ?? "0", 0, ',', '.')}}</td>
                                    <td>{{$value->motif}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</form>
<div id="retour_ajout_bordereau_paie"></div>

<input type="hidden" id="action_ajoute_reglement_bordereau_paie" value="{{('ajoute_reglement_bordereau_paie')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#datedep').focus();
    $(document).ready(function() {
        $('#tableau').DataTable();
    });

    function ajouter_au_bordereau_de_paie()
    {
        var numregle = $("#numregle").val();
        var action = "";

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: false,
            timer: 30000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        if ($("#check_ajouter_au_border").is(':checked'))
        {
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Ajout du règlement en cours....</font>'
            })
            action = 'ajouter';
        }else
        {
            Toast.fire({
                icon: 'warning',
                title: '<font style="font-size: 10pt; color: #073460">Retrait du règlement en cours....</font>'
            })
            action = 'retirer';
        }

        $("#retour_ajout_bordereau_paie").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_ajoute_reglement_bordereau_paie").val(),
            data: { 'numregle': numregle, 'action': action },
            type: 'post',
            success: function(response) {

                $("#retour_ajout_bordereau_paie").html(response);

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 30000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                if(action == 'ajouter')
                {
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Ajout effectué avec succès.</font>'
                    })
                }

                if(action == 'retirer')
                {
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Retrait effectué avec succès.</font>'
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
    }
</script>
