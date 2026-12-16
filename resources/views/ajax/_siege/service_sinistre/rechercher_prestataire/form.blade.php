<style>
    .rp-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .rp-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .rp-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .rp-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding: 10px 12px;
    }
    .rp-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .rp-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row rp-page">
        <div class="col-md-6 mb-4 rp-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}
        </div>
        <!-- <div style="text-align: right;" class="col-md-6 mb-4">
            <button type="button" onclick="liste_utilisateurs();" class="btn btn-xs btn-warning waves-effect waves-light">
                <i class='menu-icon tf-icons ti ti-list'></i> Liste des utilisateurs
            </button>
        </div> -->
    </div>
    <div class="col-12">
        <div class="card mb-4 rp-card">
            <div class="card-body">
                <div class="row">
                    <div class="rp-panel">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-md-4">
                                <select id="ville" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la ville</option>
                                    @foreach($ville as $value)
                                        <option value="{{$value->idville}}">{{$value->nomville}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="div_bouton_recherche" class="col-md-4">
                                <button onclick="rechercher_prestataire_localite();" type="button" class="btn btn-success waves-effect waves-light rp-btn">
                                    <i class="ti ti-search me-1"></i>
                                    Rechercher les prestataires
                                </button>
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>
                <div id="div_retour" class="col-12"></div>
            </div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_rechercher_prestataire_localite" value="{{('rechercher_prestataire_localite')}}">

<script>
    $("#ville").focus();

    function rechercher_prestataire_localite()
    {
        var ville = $('#ville').val();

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

        if (ville.replace(/\s+/g, '') == '0')
        {
            $("#ville").focus();
            $("#div_retour").html("");
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une ville svp.</font>'
            })
            return;
        }

        $('#div_bouton_recherche').hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_rechercher_prestataire_localite").val(),
            data: {'ville': ville},
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $('#div_bouton_recherche').show(80);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    function recherche_produit_tarification()
    {
        type_tarif = "";
        prestataire_ou_client = "";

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

        if(param == 'client')
        {
            type_tarif = "tarif_client";
            prestataire_ou_client = $('#client_prestataire').val();

            if (prestataire_ou_client.replace(/\s+/g, '') == '0')
            {
                $("#div_retour_produits_tarification").html('');
                $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
                $("#prestataire_ou_client").focus();
                $("#div_retour_produits_tarification").html('<input type="hidden" id="autorisation_aux_garanties" value="non">');

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le client svp.</font>'
                })
                return;
            }
        }

        if(param == 'prestataire')
        {
            type_tarif = "tarif_prestataire";
            prestataire_ou_client = $('#client_prestataire').val();

            if (prestataire_ou_client.replace(/\s+/g, '') == '0')
            {
                $("#div_retour_produits_tarification").html('');
                $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
                $("#prestataire_ou_client").focus();
                $("#div_retour_produits_tarification").html('<input type="hidden" id="autorisation_aux_garanties" value="non">');

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
                })
                return;
            }
        }

        $("#div_retour_produits_tarification").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_produit_tarification").val(),
            data: {'type_tarif': type_tarif, 'prestataire_ou_client': prestataire_ou_client},
            type: 'post',
            success: function(response) {
                $("#div_retour_produits_tarification").html(response);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    function recherche_des_garanties_du_type_de_garantie_selectionne()
    {
        var type_garantie = $('#type_garantie').val();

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

        if($('#autorisation_aux_garanties').val() == 'non')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Aucun produit à tarifer.<br>Sélectionnez le prestataire ou le client svp.</font>'
                })
            return;
        }

        if(type_garantie == '0')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la garantie svp.</font>'
                })
            return;
        }

        $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_recherche_des_garanties_du_type_de_garantie_selectionne").val(),
            data: {'type_garantie': type_garantie},
            type: 'post',
            success: function(response) {
                $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html(response);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }
</script>
