<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
<div class="card" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <div class="card-datatable text-nowrap">
        <div class="mb-3 row">
            <div class="col-md-12 col-xl-12 div_a_cacher_apres_validation">
                <div class="nav-align-top mb-4">
                    <div style="overflow:auto; width:100%; border-radius:5px" >
                        <table id="tableau_reglement" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Archivage</th>
                                    <th>Chèques</th>
                                    <th>Montants</th>
                                    <th>Prestataire</th>
                                    <th>Motif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cheques_reedites as $value)
                                <tr>
                                    <td>
                                        @if($value->date_archivage)
                                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;">
                                            {{date_fr($value->date_archivage)}}<br>
                                            @if(get_archive_url(explode('.', $value->image_cheque ?? '.')[0]))
                                            <a target="_blank" href="{{get_archive_url(explode('.', $value->image_cheque ?? '.')[0]) ?? ''}}">
                                                <img style="width: 80px; border-radius: 10px;" src="{{get_archive_url(explode('.', $value->image_cheque)[0])}}">
                                            </a>
                                            @else
                                            <a style="cursor: pointer" onclick="verifie_archivage_electronique('{{$value->nouveau_cheque}}','{{$value->codbanq}}','oui');">
                                                <img style="width: 80px; border-radius: 10px;" src="{{get_archive_url(explode('.', $value->image_cheque)[0])}}">
                                            </a>
                                            @endif
                                        </span>
                                        @else
                                        <center>
                                            <button onclick="verifie_archivage_electronique('{{$value->nouveau_cheque}}','{{$value->codbanq}}','oui');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                                <i class="tf-icons ti ti-file ti-xs me-1"></i> Archivage
                                            </button>
                                        </center>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;">
                                            Ancien : {{$value->ancien_cheque}} <br>
                                            Nouveau : <span style="color: red;">{{$value->nouveau_cheque}}</span><br>
                                            <span style="color: red;">
                                                {{$value->libbanq}}
                                            </span>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;">
                                            Ancien : {{number_format($value->montant_initial, 0, ',', '.')}} F.CFA<br>
                                            Nouveau : <span style="color: red;">{{number_format($value->montant_reedition, 0, ',', '.')}} F.CFA</span><br>
                                            Réédité le : <span style="color: red;">{{date_fr($value->date_reedition)}}</span>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;">{{$value->nompresta}}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;">{{$value->motif_reedition}}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="div_affiche_details_reglement" class="col-md-12 col-xl-12"></div>
            <div id="div_scroll" class="col-md-12 col-xl-12"></div>
        </div>
    </div>
</div>
<div id="div_retour_montant_regler"></div>
<input class="form-control" type="hidden" id="libelcheq" value="{{$libelcheq ?? ''}}">
<input class="form-control" type="hidden" id="adresse" value="{{$adresse ?? ''}}">

<input type="hidden" id="action_ajoute_reglement_pour_paiement" value="{{('ajoute_reglement_pour_paiement')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau_reglement').DataTable();
    });
    $(document).ready(function() {
        $('#tableau_factures').DataTable();
    });

    function coche_tout()
    {
        if($('#tout_cocher').is(':checked'))
        {
            $(".coche_reglement").prop("checked", true);
            ajoute_reglement_pour_paiement();
        }else
        {
            $(".coche_reglement").prop("checked", false);
            $('#div_affiche_details_reglement').html('');
        }
    }

    function ajoute_reglement_pour_paiement()
    {
        var libelcheq = $('#libelcheq').val();
        var adresse = $('#adresse').val();
        var numeros_reglement = [];
        var coche_reglement = $('.coche_reglement');
        var coche_reglement_selectionne = '';
        coche_reglement.each(function() {
            if ($(this).is(':checked'))
            {
                coche_reglement_selectionne = $(this).val();
                numeros_reglement.push($(this).val());
            }
        });

        if(coche_reglement_selectionne == ''){$("#tout_cocher").prop("checked", false); $('#div_affiche_details_reglement').html(''); return;}

        $('#div_affiche_details_reglement').html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        
        $.ajax({
            url: $('#action_ajoute_reglement_pour_paiement').val(),
            data: {
                'numeros_reglement': numeros_reglement,
                'libelcheq': libelcheq,
                'adresse': adresse,
            },
            type: 'post',
            success: function(response) {
                $('#div_affiche_details_reglement').html(response);
                $('html, body').animate({ scrollTop: $('#div_scroll').position().top }, 250);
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
