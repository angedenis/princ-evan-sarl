<?php
use App\Models\All_model;
$all_model = new All_model();
?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <center>
                            <a onclick="imprime_recaputilatif_paie();" data-bs-toggle="modal" data-bs-target="#exLargeModal">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-facebook waves-effect waves-light">
                                    <i class="tf-icons ti ti-list ti-xs me-1"></i> Récaputilatif
                                </button>
                            </a>
                        </center>
                    </div>
                    <div class="col-md-3">
                        <center>
                            <a onclick="imprime_bordereau_paie();" data-bs-toggle="modal" data-bs-target="#exLargeModal">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-success waves-effect waves-light">
                                    <i class="tf-icons ti ti-printer ti-xs me-1"></i> Imprimer
                                </button>
                            </a>
                        </center>
                    </div>
                    <div class="col-md-3">
                        <center>
                            <a onclick="transfert_donnees_bordereau_paie();" data-bs-toggle="modal" data-bs-target="#exLargeModal">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-warning waves-effect waves-light">
                                    <i class="tf-icons ti ti-share ti-xs me-1"></i> Transférer
                                </button>
                            </a>
                        </center>
                    </div>
                    <div class="col-md-3">
                        <center>
                            <a onclick="supprime_donnees_bordereau_paie();" data-bs-toggle="modal" data-bs-target="#exLargeModal">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                    <i class="tf-icons ti ti-trash ti-xs me-1"></i> Supprimer
                                </button>
                            </a>
                        </center>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<input type="hidden" id="action_form_recap_paie" value="{{('form_recap_paie')}}">
<input type="hidden" id="action_form_bordereau_paie" value="{{('form_bordereau_paie')}}">
<input type="hidden" id="action_transfert_donnees_bordereau_paie" value="{{('transfert_donnees_bordereau_paie')}}">
<input type="hidden" id="action_supprime_donnees_bordereau_paie" value="{{('supprime_donnees_bordereau_paie')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function imprime_bordereau_paie()
    {
        var titre_modal = "TYPE DE BORDEREAU DE PAIE";

        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        var url = $("#action_form_bordereau_paie").val();
        $.ajax({
            url: url,
            data: {},
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
                $("#span_bouton_valider_demande_hospit_matern").show();
                $("#btn_ferme_offcanvas")[0].click();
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

    function imprime_recaputilatif_paie()
    {
        var titre_modal = "RECAPUTILATIF BORDEREAU DE PAIE";

        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        var url = $("#action_form_recap_paie").val();
        $.ajax({
            url: url,
            data: {},
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
                $("#span_bouton_valider_demande_hospit_matern").show();
                $("#btn_ferme_offcanvas")[0].click();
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

    function transfert_donnees_bordereau_paie()
    {
        var titre_modal = "TRANSFERT DES DONNEES DU BORDEREAU DE PAIE";

        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        var url = $("#action_transfert_donnees_bordereau_paie").val();
        $.ajax({
            url: url,
            data: {},
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
                $("#span_bouton_valider_demande_hospit_matern").show();
                $("#btn_ferme_offcanvas")[0].click();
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

    function supprime_donnees_bordereau_paie()
    {
        var titre_modal = "SUPPRESSION DES DONNEES DU BORDEREAU DE PAIE";

        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        var url = $("#action_supprime_donnees_bordereau_paie").val();
        $.ajax({
            url: url,
            data: {},
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
                $("#span_bouton_valider_demande_hospit_matern").show();
                $("#btn_ferme_offcanvas")[0].click();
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