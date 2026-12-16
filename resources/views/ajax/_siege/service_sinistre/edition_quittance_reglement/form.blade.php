<?php
use App\Models\All_model;
$all_model = new All_model();
?>
<style>
    .eq-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .eq-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .eq-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .eq-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .eq-input {
        font-weight: 700;
        text-align: center;
        color: #ef4444;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        height: 44px;
    }
    .eq-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        background: #ffffff;
    }
    .eq-btn {
        width: 100%;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .eq-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
    .eq-print {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.10);
    }
    .eq-print:hover {
        background: #bae6fd;
        color: #0c4a6e;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row eq-page">
        <div class="col-md-6 mb-4 eq-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 eq-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-5" style="margin-bottom: 6px;">
                            <label for="numregle" class="form-label eq-title">
                                <strong>
                                    VEUILLEZ RENSEIGNER UN NUMERO DE REGLEMENT :
                                </strong>
                            </label>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 8px;">
                            <input autocomplete="off" maxlength="10" class="form-control eq-input" type="text" id="numregle" placeholder="Numéro de règlement">
                        </div>
                        <div class="col-md-3 boutons" style="margin-bottom: 8px;">
                            <center>
                                <button type="button" onclick="recherche_informations_quittance();" class="btn btn-success waves-effect waves-light eq-btn">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                </button>
                            </center>
                        </div>
                        <div id="div_lien_imprime" class="col-md-12 col-form-label">
                            Si le bordereau n'est pas affiché, cliquez ici
                            <a id="lien_imprime" onclick="rwt(this)" target="_blank" href="{{URL('imprimer_bordereau_reception')}}" data-wpurl="{{URL('imprimer_bordereau_reception')}}" type="button" class="btn btn-icon rounded-pill waves-effect eq-print">
                                <i class="tf-icons ti ti-printer"></i>
                            </a>
                            pour l'afficher.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<input type="hidden" id="action_recherche_informations_quittance" value="{{('recherche_informations_quittance')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $("#div_lien_imprime").hide();
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#numregle').focus();

    function recherche_informations_quittance()
    {
        var numregle = $("#numregle").val();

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

        if (numregle.replace(/\s+/g, '') == '') {
            $("#numregle").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de règlement svp.</font>'
            })
            return;
        }

        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $(".boutons").hide(50);

        $.ajax({
            url: $("#action_recherche_informations_quittance").val(),
            data: {
                'numregle': numregle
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
