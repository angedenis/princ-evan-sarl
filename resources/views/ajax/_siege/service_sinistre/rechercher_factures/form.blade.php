
<style>
    .rf-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .rf-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .rf-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .rf-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding: 10px 12px;
    }
    .rf-input {
        font-weight: 700;
        text-align: center;
        color: #0f172a;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        height: 44px;
    }
    .rf-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        background: #ffffff;
    }
    .rf-btn {
        width: 100%;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .rf-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row rf-page">
        <div class="col-md-12 mb-4 rf-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-search'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 rf-card">
            <div class="card-body">
                <!-- <div class="divider divider-dashed">
                    <div class="divider-text" style="font-size: 13pt;">
                        <strong>
                            Rechercher par le numéro de réception
                        </strong>
                    </div>
                </div> -->
                <div class="rf-panel">
                    <div class="mb-3"></div>
                    <div class="row">
                        <div class="mb-3 row" style="margin-left: 1px;">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="numero_reception" class="form-label col-form-label"><strong>Numéro de réception * :</strong></label>
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4">
                                <input class="form-control rf-input" type="text" id="numero_reception" placeholder="Numéro de réception" autocomplete="off">
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4 boutons">
                                <center>
                                    <button onclick="rechercher_facture('numero_reception');" type="button" class="btn btn-success waves-effect waves-light rf-btn">
                                        <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                    </button>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-1"></div>
                <div class="rf-panel">
                    <div class="mb-3"></div>
                    <div class="row">
                        <div class="mb-3 row" style="margin-left: 1px;">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="numero_facture" class="form-label col-form-label"><strong>Numéro de facture * :</strong></label>
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4">
                                <input class="form-control rf-input" type="text" id="numero_facture" placeholder="Numéro de facture" autocomplete="off">
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4 boutons">
                                <center>
                                    <button onclick="rechercher_facture('numero_facture');" type="button" class="btn btn-success waves-effect waves-light rf-btn">
                                        <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                    </button>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-1"></div>
                <div class="rf-panel">
                    <div class="mb-3"></div>
                    <div class="row">
                        <div class="mb-3 row" style="margin-left: 1px;">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="numero_bon" class="form-label col-form-label"><strong>Numéro de bon * :</strong></label>
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4">
                                <input class="form-control rf-input" type="text" id="numero_bon" placeholder="Numéro de bon" autocomplete="off">
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4 boutons">
                                <center>
                                    <button onclick="rechercher_facture('numero_bon');" type="button" class="btn btn-success waves-effect waves-light rf-btn">
                                        <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                    </button>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-1"></div>
                <div class="rf-panel">
                    <div class="mb-3"></div>
                    <div class="row">
                        <div class="mb-3 row" style="margin-left: 1px;">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="numero_reglement" class="form-label col-form-label"><strong>Numéro de règlement * :</strong></label>
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4">
                                <input class="form-control rf-input" type="text" id="numero_reglement" placeholder="Numéro de règlement" autocomplete="off">
                            </div>
                            <div style="margin-bottom: 8px;" class="col-md-4 boutons">
                                <center>
                                    <button onclick="rechercher_facture('numero_reglement');" type="button" class="btn btn-success waves-effect waves-light rf-btn">
                                        <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                    </button>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">

<input type="hidden" id="action_rechercher_facture" value="{{('rechercher_facture')}}">
<input type="hidden" id="page_redirection" value="{{('resultat_recherche_factures')}}">
<script>
    function rechercher_facture(critere)
    {
        var information_fournie = $("#" + critere).val();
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

        var decoup_critere = critere.split('_');
        if (information_fournie.replace(/\s+/g, '') == '') {
            $("#information_fournie").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de ' + decoup_critere[1] + ' svp.</font>'
            })
            return;
        }

        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $(".boutons").hide(80);

        $.ajax({
            url: $("#action_rechercher_facture").val(),
            data: { 'information_fournie': information_fournie, 'critere': critere, },
            type: 'post',
            success: function(response) {
                $(".boutons").show(80);
                $("#div_retour").html(response);
                if ($('#status').val() == 'erreur')
                {
                    Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Aucune correspondance trouvée.</font>'
                        })
                    return;
                }
                window.open($("#page_redirection").val(), "_blank");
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
