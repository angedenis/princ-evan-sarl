<style>
    .pr-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .pr-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .pr-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .pr-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding: 10px 12px;
    }
    .pr-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .pr-actions {
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 14px;
        width: 100%;
        padding: 10px 0;
    }
    .pr-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .pr-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row pr-page">
        <div class="col-md-6 mb-4 pr-breadcrumb">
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
            <i class='menu-icon tf-icons ti ti-users'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 pr-card">
            <div class="card-body">
                <div class="mb-3"></div>
                <div class="mb-3 row">
                    <div class="pr-panel">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-md-4">
                                <label for="prestataire" class="form-label pr-title"><strong>Prestataire * :</strong></label>
                                <select id="prestataire" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez</option>
                                    @foreach($presta as $value)
                                    <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="mandate" class="form-label pr-title"><strong>Mandaté * :</strong></label>
                                <input autocomplete="off" class="form-control" type="text" id="mandate" placeholder="Nom du mandaté">
                            </div>
                            <div class="col-md-4">
                                <label for="no_piece" class="form-label pr-title"><strong>N° pièce identité * :</strong></label>
                                <input autocomplete="off" class="form-control" type="text" id="no_piece" placeholder="N° de la pièce">
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>
                <div class="mb-3"></div>
                <div class="btn_afficher pr-actions" id="div_btn_recherche">
                    <br>
                    <center>
                        <button onclick="ajouter_mandate();" type="button" class="btn btn-success waves-effect waves-light pr-btn">
                            Ajouter le mandaté <i class="ti ti-plus me-1"></i>
                        </button>
                        <button onclick="afficher_mandate();" type="button" class="btn btn-instagram waves-effect waves-light pr-btn">
                            Afficher les mandatés
                            <i class="ti ti-users me-1"></i>
                        </button>
                    <center>
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_ajouter_mandate" value="{{('ajouter_mandate')}}">
<input type="hidden" id="action_affiche_mandates" value="{{('affiche_mandates')}}">

<script>
    function ajouter_mandate()
    {
        var prestataire = $("#prestataire").val();
        var mandate = $("#mandate").val();
        var no_piece = $("#no_piece").val();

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

        if (prestataire.replace(/\s+/g, '') == '0') {
            $("#prestataire").focus();
            $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
            })
            return;
        }

        if (mandate.replace(/\s+/g, '') == '') {
            $("#mandate").focus();
            $('html, body').animate({ scrollTop: $('#mandate').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le nom du mandaté svp.</font>'
            })
            return;
        }

        if (no_piece.replace(/\s+/g, '') == '') {
            $("#no_piece").focus();
            $('html, body').animate({ scrollTop: $('#no_piece').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le numéro de la pièce d\'identité du mandaté svp.</font>'
            })
            return;
        }

        $(".btn_afficher").hide(100);
        var url = $("#action_ajouter_mandate").val();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                    'prestataire': prestataire,
                    'mandate': mandate,
                    'no_piece': no_piece
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $(".btn_afficher").show(100);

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

    function afficher_mandate()
    {
        var prestataire = $("#prestataire").val();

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

        if(prestataire == '0'){var titre_modal = "LISTE DES TOUS LES MANDATES";}else{var titre_modal = "LISTE DES MANDATES DU PRESTATAIRE SELECTIONNE";}

        $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_declenche_modal_universel_historique")[0].click();

        var url = $("#action_affiche_mandates").val();
        $.ajax({
            url: url,
            data: { 'prestataire': prestataire },
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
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
