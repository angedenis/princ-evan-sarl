<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
<style>
    .modern-card-point-result {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 2px solid #5bccf6;
        padding: 2rem 1rem 1.5rem 1rem;
        margin-bottom: 1.5rem;
    }
    .modern-table-point th, .modern-table-point td {
        vertical-align: middle !important;
        font-size: 1rem;
    }
    .modern-table-point thead th {
        background: #f8fafc;
        color: #073460;
        font-weight: 700;
        border-bottom: 2px solid #5bccf6;
    }
    .modern-table-point .badge {
        font-size: 1em;
        padding: 0.5em 1em;
        border-radius: 8px;
        font-weight: 500;
    }
    .modern-table-point .btn {
        margin-bottom: 2px;
    }
    .modern-legend-point {
        margin-bottom: 1.2em;
        font-size: 1rem;
        display: flex;
        gap: 1.5em;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
    }
    .modern-legend-point .badge-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 0.5em;
    }
    @media (max-width: 768px) {
        .modern-card-point-result {
            padding: 0.5rem 0.2rem;
            border-radius: 6px;
        }
        .modern-table-point th, .modern-table-point td {
            font-size: 0.95rem;
        }
        .modern-legend-point {
            font-size: 0.95rem;
            gap: 0.7em;
        }
    }
</style>
<div class="col-xl-12">
    <div class="modern-card-point-result nav-align-top mb-4">
        <div class="divider divider-dashed">
            <div class="divider-text" style="font-size: 16pt;">
                <strong>
                    <center>
                        <a target="_blank" href="{{URL('impression_donnees_point_factures_societes')}}" type="button" class="btn btn-info shadow-sm">
                            Tout imprimer <i class="tf-icons ti ti-printer"></i>
                        </a>
                    </center>
                </strong>
            </div>
        </div>
        <div class="tab-content">
            <div class="modern-legend-point">
                <span><span class="badge badge-dot bg-success"></span> <strong>Facture réglée entièrement (Soldée)</strong></span>
                <span><span class="badge badge-dot bg-warning"></span> <strong>Facture réglée partiellement</strong></span>
                <span><span class="badge badge-dot bg-danger"></span> <strong>Facture non réglée du tout</strong></span>
            </div>
            <div class="table-responsive">
                <table id="tableau" class="table table-striped modern-table-point align-middle" style="width:100%; font-size: 11pt;">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Numéro facture</th>
                            <th>Montant</th>
                            <th>Réglé</th>
                            <th>Restant</th>
                            <th>Date facture</th>
                            <th>Société</th>
                            <th>Période</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donnees_factures as $value)
                            @php
                                $libelle_periode = "";
                                $libelle_mois = "";
                                if($value->periode == 1){$libelle_periode = "MENSUELLE";}
                                if($value->periode == 3){$libelle_periode = "TRIMESTRIELLE";}
                                if($value->periode == 6){$libelle_periode = "SEMESTRIELLE";}
                                if($value->periode == 12){$libelle_periode = "ANNUELLE";}

                                if($value->pmois == 1){$libelle_mois = "JANVIER";}
                                if($value->pmois == 2){$libelle_mois = "FEVRIER";}
                                if($value->pmois == 3){$libelle_mois = "MARS";}
                                if($value->pmois == 4){$libelle_mois = "AVRIL";}
                                if($value->pmois == 5){$libelle_mois = "MAI";}
                                if($value->pmois == 6){$libelle_mois = "JUIN";}
                                if($value->pmois == 7){$libelle_mois = "JUILLET";}
                                if($value->pmois == 8){$libelle_mois = "AOUT";}
                                if($value->pmois == 9){$libelle_mois = "SEPTEMBRE";}
                                if($value->pmois == 10){$libelle_mois = "OCTOBRE";}
                                if($value->pmois == 11){$libelle_mois = "NOVEMBRE";}
                                if($value->pmois == 12){$libelle_mois = "DECEMBRE";}

                                $nom_societe = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $value->numcli);
                                if(!$nom_societe)
                                {
                                    $nom_societe = $all_model->get_field_by_id('sousclients', 'nomsouscli', 'numsouscli', $value->numcli);
                                }

                                $decoup_date_facture = explode('-', $value->datefact);
                                if($value->montfacture == $value->montant_regle){$class_dot = 'success';}
                                if(($value->montfacture > $value->montant_regle)&&($value->regle != 1)){$class_dot = 'warning';}
                                if($value->montfacture - $value->montant_regle == $value->montfacture){$class_dot = 'danger';}
                            @endphp
                        <tr>
                            <td>
                                <a href="{{config('app.url')}}impression_facture_client/{{$value->numfacture}}" target="_blank">
                                    <button title="Imprimer la facture" type="button" class="btn btn-icon rounded-pill btn-info shadow-sm">
                                        <i class="tf-icons ti ti-printer"></i>
                                    </button>
                                </a>
                                <a style="cursor: pointer;">
                                    <button onclick="details_versements_facture('{{$value->numfacture}}', '{{$nom_societe}}', '{{$value->montfacture}}');" title="Détails des versements" type="button" class="btn btn-icon rounded-pill btn-warning shadow-sm">
                                        <i class="tf-icons ti ti-list"></i>
                                    </button>
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-label-primary">
                                    {{$value->numfacture}}
                                    <span class="badge badge-dot bg-{{$class_dot}}"></span>
                                </span>
                            </td>
                            <td><span style="font-size: 1.1em; font-weight: bold;">{{number_format($value->montfacture, 0, ',', '.')}}</span></td>
                            <td><span style="font-size: 1.1em; font-weight: bold;">{{number_format($value->montant_regle, 0, ',', '.')}}</span></td>
                            <td><span style="font-size: 1.1em; font-weight: bold;">{{number_format($value->montfacture-$value->montant_regle, 0, ',', '.')}}</span></td>
                            <td>{{date_fr($value->datefact)}}</td>
                            <td>{{$nom_societe}}</td>
                            <td>{{$libelle_periode}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="action_details_versements_facture" value="{{('details_versements_facture')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#contact_patient').focus();
    $(document).ready(function() {
        $('#tableau').DataTable();
    });

    function details_versements_facture(num_facture, nomcli, montfacture)
    {
        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> VERSEMENTS DE LA FACTURE N° ' + num_facture + ' :: ' + nomcli + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        var url = $("#action_details_versements_facture").val();
        $.ajax({
            url: url,
            data: { 'num_facture': num_facture, 'montfacture': montfacture, 'nomcli': nomcli },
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
