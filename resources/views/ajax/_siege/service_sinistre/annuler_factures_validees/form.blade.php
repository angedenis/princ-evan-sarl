<?php
use App\Models\All_model;
$all_model = new All_model();
?>
<style>
    .av-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .av-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .av-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .av-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .av-input {
        font-weight: 700;
        text-align: center;
        color: #ef4444;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        height: 44px;
    }
    .av-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        background: #ffffff;
    }
    .av-btn {
        width: 100%;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .av-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row av-page">
        <div class="col-md-12 mb-4 av-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 av-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-5" style="margin-bottom: 6px;">
                            <label for="numero_sinistre" class="form-label av-title">
                                <strong>
                                    VEUILLEZ RENSEIGNER UN NUMERO DE SINISTRE :
                                </strong>
                            </label>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 8px;">
                            <input autocomplete="off" maxlength="10" class="form-control av-input" type="text" id="numero_sinistre" placeholder="Numéro de sinistre">
                        </div>
                        <div class="col-md-3 boutons" style="margin-bottom: 8px;">
                            <center>
                                <button type="button" onclick="annuler_validation_facture('numero_sinistre');" class="btn btn-youtube waves-effect waves-light av-btn">
                                    <i class='menu-icon tf-icons ti ti-x'></i> Annuler la validation <i class='menu-icon tf-icons ti ti-file'></i>
                                </button>
                            </center>
                        </div>
                        <div class="divider divider-dashed class_slide_type">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    OU
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-5" style="margin-bottom: 6px;">
                            <label for="numregle" class="form-label av-title">
                                <strong>
                                    VEUILLEZ RENSEIGNER UN NUMERO DE REGLEMENT :
                                </strong>
                            </label>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 8px;">
                            <input autocomplete="off" maxlength="10" class="form-control av-input" type="text" id="numregle" placeholder="Numéro de règlement">
                        </div>
                        <div class="col-md-3 boutons" style="margin-bottom: 8px;">
                            <center>
                                <button type="button" onclick="annuler_validation_facture('numregle');" class="btn btn-youtube waves-effect waves-light av-btn">
                                    <i class='menu-icon tf-icons ti ti-x'></i> Annuler les validations <i class='menu-icon tf-icons ti ti-file-text'></i>
                                </button>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
    </div>
</div>
<input type="hidden" id="action_annuler_validation_facture" value="{{('annuler_validation_facture')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function() {
        $('#tablegif').DataTable();
    });
</script>

<script>
    $('#numero_sinistre').focus();

    function annuler_validation_facture(option)
    {
        var valeur_option = $("#" + option).val();
        var message = "";

        const Toast = Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: true,
            confirmButtonText: 'Compris',
            timer: 15000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#0f172a',
            iconColor: '#ef4444',
            customClass: {
                popup: 'shadow-lg rounded-4 p-3',
                title: 'fw-bold',
                confirmButton: 'btn btn-primary btn-sm rounded-pill px-3'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        if (valeur_option.replace(/\s+/g, '') == '') {
            $("#" + option).focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Fournissez cette information svp.</font>'
            })
            return;
        }

        if(option == 'numero_sinistre')
        {
            message = "Cette action procédera à l'annulation de la validation du sinistre N° " + valeur_option + " et cette action est irréversible. Voulez-vous continuer svp ?";
        }

        if(option == 'numregle')
        {
            message = "Cette action procédera à l'annulation de la validation de tous les sinistres appartenant au règlement N° " + valeur_option + " et cette action est irréversible. Voulez-vous continuer svp ?";
        }

        Swal.fire({
        title: 'Confirmation',
        text: message,
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#7cb64f',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
        }).then((result) => {
            if (result.isConfirmed) {

                $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
                $(".boutons").hide(50);

                $.ajax({
                    url: $("#action_annuler_validation_facture").val(),
                    data: {
                            'option': option,
                            'valeur_option': valeur_option
                        },
                    type: 'post',
                    success: function(response) {
                        $("#div_retour").html(response);
                        $(".boutons").show(50);
                        if ($("#status").val() == 'erreur') {
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })
                            return;
                        }
                        Toast.fire({
                                icon: 'success',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })
                        $("#" + option).val('');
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
            } else {
                return;
            }
        })

    }

    function rechercher_bon_decompt()
    {
        var numbon_recherche = $("#numbon_recherche").val();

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

        if (numbon_recherche.replace(/\s+/g, '') == '') {
            $("#numbon_recherche").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de bon svp.</font>'
            })
            return;
        }

        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i>RESULTAT DE RECHERCHE POUR : ' + numbon_recherche + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        $.ajax({
            url: $("#action_recherche_numbon_decompt").val(),
            data: {
                'numbon_recherche': numbon_recherche
            },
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
