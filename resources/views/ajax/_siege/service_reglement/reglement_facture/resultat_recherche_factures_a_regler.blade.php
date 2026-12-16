<style>
    .rr-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .rr-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
    }
    .rr-table thead th {
        background: #f1f5f9;
        color: #0f172a;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }
    .rr-table tbody tr:hover {
        background: #f8fafc;
    }
    .rr-soft-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 10px;
        font-weight: 700;
        font-size: 11.5pt;
        width: 100%;
    }
</style>
<div class="card rr-card">
    <div class="card-datatable text-nowrap">
        <div class="row">
            <div class="col-md-12 col-xl-12 div_a_cacher_apres_validation">
                <div class="nav-align-top">
                    <div class="mb-1"></div>
                    <div class="rr-panel">
                        <div class="row card-header" style="border-radius:12px">
                            <div style="overflow:auto; height: 500px; width:100%; border-radius:12px">
                                <table id="tableau_reglement" class="table table-striped rr-table">
                                    <thead>
                                        <tr>
                                            <th>
                                                <label class="switch">
                                                    <input onclick="coche_tout();" type="checkbox" class="switch-input" id="tout_cocher" value="tout_cocher">
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                        </span>
                                                        <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                        </span>
                                                    </span>
                                                </label>
                                            </th>
                                            <th>N° Règlement</th>
                                            <th>Montant à payer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($infos_factures as $value)
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input onclick="ajoute_reglement_pour_paiement();" type="checkbox" class="switch-input coche_reglement" id="{{$value->numregle}}" value="{{$value->numregle}}|{{$value->montpaye}}">
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                        </span>
                                                        <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                        </span>
                                                    </span>
                                                </label>
                                            </td>
                                            <td>
                                                <label style="cursor: pointer;" for="{{$value->numregle}}">
                                                    <span class="badge rr-soft-badge me-1">{{$value->numregle}}</span>
                                                </label>
                                            </td>
                                            <td>
                                                <label style="cursor: pointer;" for="{{$value->numregle}}">
                                                    <span class="badge rr-soft-badge me-1">
                                                        <span style="color: red;">{{number_format($value->montpaye, 0, ',', '.')}} F.CFA</span>
                                                    </span>
                                                </label>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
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
        $('#tableau_reglement').DataTable({
            "pageLength": -1  // Afficher toutes les lignes
        });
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
