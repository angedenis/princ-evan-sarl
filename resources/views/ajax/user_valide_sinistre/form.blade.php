<style>
    .modern-card-sinistre {
        background: #f8fafc;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(60, 72, 88, 0.10);
        border: none;
        padding: 1.5rem 1.2rem 1.2rem 1.2rem;
        margin-bottom: 1.2rem;
        margin-top: 0.5rem;
        transition: box-shadow 0.3s;
        position: relative;
    }
    .modern-card-sinistre label {
        font-size: 1.05rem;
        color: #2d2d44;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .modern-card-sinistre .form-select,
    .modern-card-sinistre .form-control {
        border-radius: 8px !important;
        border: 1px solid #d0d8ee !important;
        font-size: 1.01rem;
        box-shadow: 0 1px 3px rgba(60, 72, 88, 0.06);
        background: #fff;
        color: #22223b;
        transition: border 0.2s, box-shadow 0.2s;
    }
    .modern-card-sinistre .form-select:focus,
    .modern-card-sinistre .form-control:focus {
        border: 1.5px solid #58b8e5 !important;
        box-shadow: 0 2px 8px rgba(88, 184, 229, 0.13);
        background: #fff;
        color: #22223b;
    }
    .modern-card-sinistre .modern-btn-sinistre {
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.05rem;
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        background: linear-gradient(90deg, #56ab2f 0%, #a8e063 100%);
        color: #fff;
        border: none;
        padding: 0.6rem 2rem;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
        width: 100%;
    }
    .modern-card-sinistre .modern-btn-sinistre:hover {
        background: linear-gradient(90deg, #a8e063 0%, #56ab2f 100%);
        color: #fff;
        box-shadow: 0 4px 16px rgba(60, 72, 88, 0.13);
    }
    @media (max-width: 900px) {
        .modern-card-sinistre {
            padding: 1.1rem 0.5rem 1.1rem 0.5rem;
        }
        .modern-card-sinistre .modern-btn-sinistre {
            padding: 0.7rem 0;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4" style="font-size: 1.1rem;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-sinistre">
            <div class="card-body p-0">
                <form onsubmit="event.preventDefault(); recherche_validation_sinistre();">
                    <div class="row align-items-end">
                        <div class="mb-3 col-md-4">
                            <label for="utilisateur" class="form-label"><strong>Agent du sinistre *</strong></label>
                            <select id="utilisateur" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez un agent</option>
                                @foreach($utilisateurs as $value)
                                    <option value="{{$value->user_username}}|{{$value->user_first_name}}">{{$value->user_first_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="date_debut" class="form-label"><strong>Date de début *</strong></label>
                            <input autocomplete="off" class="form-control" type="date" id="date_debut" placeholder="Date de début" max="{{date('Y-m-d')}}">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="date_fin" class="form-label"><strong>Date de fin *</strong></label>
                            <input autocomplete="off" class="form-control" type="date" id="date_fin" placeholder="Date de fin" max="{{date('Y-m-d')}}">
                        </div>
                        <div class="mb-3 col-md-4" id="div_bouton_recherche">
                            <button type="submit" class="modern-btn-sinistre">
                                <i class="ti ti-search me-1"></i>
                                Rechercher les sinistres validées
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div id="div_retour" class="col-12"></div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_rechercher_validation_sinistre_agent" value="{{('rechercher_validation_sinistre_agent')}}">

<script>
    $("#ville").focus();

    function recherche_validation_sinistre()
    {
        var utilisateur = $('#utilisateur').val();
        var date_debut = $('#date_debut').val();
        var date_fin = $('#date_fin').val();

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

        if (utilisateur.replace(/\s+/g, '') == '0')
        {
            $("#utilisateur").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un agent svp.</font>'
            })
            return;
        }

        if (date_debut.replace(/\s+/g, '') == '')
        {
            $("#date_debut").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début svp.</font>'
            })
            return;
        }

        if (date_fin.replace(/\s+/g, '') == '')
        {
            $("#date_fin").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de fin svp.</font>'
            })
            return;
        }

        $('#div_bouton_recherche').hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_rechercher_validation_sinistre_agent").val(),
            data: {
                    'utilisateur': utilisateur,
                    'date_debut': date_debut,
                    'date_fin': date_fin
                  },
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
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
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
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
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
