<style>
    /* STYLE DE BASE DES RUBRIQUE */
    .rubriques_accueil {
        transition: transform 0.1s ease-in-out;
    }

    /* AJOUT D'UN EFFET ZOOM AU SURVOL DE LA SOURIS */
    .rubriques_accueil:hover
    {
        transform: scale(1.1);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-link'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div id="card_retour_succes" class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        @if((session()->get('userdata')['user_acces'] < 10)||(session()->get('userdata')['user_acces'] == 13)||(session()->get('userdata')['user_acces'] == 14)||(session()->get('userdata')['user_acces'] == 17))
                        <div class="col-md-4 rubriques_accueil">
                            <div onclick="appelle_page('lance_video', 'consultation')" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <img src="video_formations/img_clinique.jpg" title="" class="card-img-top" alt="" />
                                <center>
                                    <span style="color: black; font-weight: bold; font-size: 15pt;">
                                        Enregistrer un bon de consultation
                                    </span>
                                </center>
                            </div>
                        </div>
                        <div class="col-md-4 rubriques_accueil">
                            <div onclick="appelle_page('lance_video', 'prescriptions')" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <img src="video_formations/prescriptions.jpg" title="" class="card-img-top" alt="" />
                                <center>
                                    <span style="color: black; font-weight: bold; font-size: 15pt;">
                                        Enregistrer les prescriptions
                                    </span>
                                </center>
                            </div>
                        </div>
                        @endif
                        @if((session()->get('userdata')['user_acces'] < 10)||(session()->get('userdata')['user_acces'] == 12))
                        <div class="col-md-4 rubriques_accueil">
                            <div onclick="appelle_page('lance_video', 'medicaments')" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                <img src="video_formations/pharmacie.jpg" title="" class="card-img-top" alt="" />
                                <center>
                                    <span style="color: black; font-weight: bold; font-size: 15pt;">
                                        Servir les médicaments
                                    </span>
                                </center>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour">
        <center>
            <h3>
                <strong>
                    Spécimen d'ordonnance
                </strong>
            </h3>
            <img src="{{URL('public/video_formations/specimen_ordonnace.jpg')}}" style="border-radius: 5px; width: 400px; height: 500px;"></img>
        </center>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    function recherche_les_colonnes()
    {
        var table = $("#table").val();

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
        
        if (table.replace(/\s+/g, '') == '0')
        {
            return;
        }

        $("#div_rechercher_valeur").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_les_colonnes").val(),
            data: { 'table': table },
            type: 'post',
            success: function(response) {
                $("#div_retour").html('');
                $("#colonne").html(response);
                $("#div_rechercher_valeur").show(150);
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

    function rechercher_valeur_dans_la_bd()
    {
        var table = $("#table").val();
        var colonne = $("#colonne").val();
        var valeur_a_rechercher = $("#valeur_a_rechercher").val();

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
        
        if (table.replace(/\s+/g, '') == '0')
        {
            $('#table').focus();
            $('html, body').animate({ scrollTop: $('#table').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner une table svp.</font>'
            })
            return;
        }
        
        if (valeur_a_rechercher.replace(/\s+/g, '') == '')
        {
            $('#valeur_a_rechercher').focus();
            $('html, body').animate({ scrollTop: $('#valeur_a_rechercher').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la valeur à rechercher.</font>'
            })
            return;
        }

        $("#div_rechercher_valeur").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_rechercher_valeur_dans_la_bd").val(),
            data: { 'table': table, 'colonne': colonne, 'valeur_a_rechercher': valeur_a_rechercher },
            type: 'post',
            success: function(response) {
                $("#div_rechercher_valeur").show(150);
                $("#div_retour").html(response);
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
