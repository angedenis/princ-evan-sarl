<style>
    .pg-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .pg-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .pg-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .pg-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding: 10px 12px;
    }
    .pg-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .pg-actions {
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 14px;
        width: 100%;
        padding: 10px 0;
    }
    .pg-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .pg-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row pg-page">
        <div class="col-md-6 mb-4 pg-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Paramétrages divers</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-check'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 pg-card">
            <div class="card-body">
                <div class="mb-3"></div>
                <div class="mb-3 row">
                    <div class="pg-panel">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-md-4">
                                <label for="action" class="form-label pg-title"><strong>Action * :</strong></label>
                                <select id="action_executee" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une action</option>
                                    <option value="montant_global_cheq_instance">Montant global des chèques en instance</option>
                                    <option value="montant_global_cheq_remis">Montant global des chèques remis</option>
                                    <option value="montant_global_cheq">Montant global des chèques (Remis et en instance)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="mandate" class="form-label pg-title"><strong>Date de début * :</strong></label>
                                <input autocomplete="off" class="form-control" type="date" id="date_debut" placeholder="Date de début">
                            </div>
                            <div class="col-md-4">
                                <label for="no_piece" class="form-label pg-title"><strong>Date de fin * :</strong></label>
                                <input autocomplete="off" class="form-control" type="date" id="date_fin" placeholder="Date de fin">
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>
                <div class="mb-3"></div>
                <div class="btn_afficher pg-actions" id="div_btn_recherche">
                    <br>
                    <center>
                        <button onclick="afficher_resultat_cheque_global();" type="button" class="btn btn-success waves-effect waves-light pg-btn">
                            Afficher le résultat<i class="ti ti-check me-1"></i>
                        </button>
                        <button onclick="appelle_page('accueil');" type="button" class="btn btn-youtube waves-effect waves-light pg-btn">
                            Annuler
                            <i class="ti ti-x me-1"></i>
                        </button>
                    <center>
                    <br>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_afficher_resultat_cheque_global" value="{{('afficher_resultat_cheque_global')}}">
<input type="hidden" id="action_affiche_mandates" value="{{('affiche_mandates')}}">

<script>
    function afficher_resultat_cheque_global()
    {
        var date_debut = $("#date_debut").val();
        var date_fin = $("#date_fin").val();
        var action_executee = $("#action_executee").val();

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

        if (date_debut.replace(/\s+/g, '') == '') {
            $("#date_debut").focus();
            $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de début svp.</font>'
            })
            return;
        }

        if (date_fin.replace(/\s+/g, '') == '') {
            $("#date_fin").focus();
            $('html, body').animate({ scrollTop: $('#date_fin').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de fin svp.</font>'
            })
            return;
        }

        if (action_executee.replace(/\s+/g, '') == '0') {
            $("#action_executee").focus();
            $('html, body').animate({ scrollTop: $('#action_executee').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une action à exécuter svp.</font>'
            })
            return;
        }

        $(".btn_afficher").hide(100);
        var url = $("#action_afficher_resultat_cheque_global").val();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                    'date_debut': date_debut,
                    'date_fin': date_fin,
                    'action_executee': action_executee
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $(".btn_afficher").show(100);

                return;

                if ($("#status").val() == 'erreur') {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Le mandaté a été ajouté avec succès.</font>'
                })
                appelle_page('procuration');
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
</script>
