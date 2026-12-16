<style>
    .form-check.form-switch .form-check-input {
        width: 2.5em;
        height: 1.3em;
        background-color: #e9ecef;
        border-radius: 2em;
        transition: background 0.2s;
    }
    .form-check.form-switch .form-check-input:checked {
        background-color: #5bccf6;
        box-shadow: 0 0 0 0.2rem rgba(91,204,246,.25);
    }
    .form-check-label {
        font-weight: 500;
        color: #073460;
        font-size: 1.05rem;
    }
    .card {
        border-radius: 1.5rem;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 6px rgba(91,204,246,0.10);
    }
    .breadcrumb {
        background: none;
        font-size: 1.1rem;
    }
    .badge.bg-dark {
        background: #5bccf6 !important;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .btn-primary {
        background: #5bccf6;
        border: none;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.15);
        transition: background 0.2s, box-shadow 0.2s;
        margin-left:430px;
        width:350px;
    }
    .btn-primary:hover, .btn-primary:focus {
        background: #5bccf6;
        box-shadow: 0 4px 16px rgba(7,52,96,0.18);
    }
    .form-select, .form-control {
        border-radius: 0.75rem;
        font-size: 1.08rem;
        box-shadow: none;
        border: 1px solid #e9ecef;
    }
    .form-select:focus, .form-control:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 0.15rem rgba(91,204,246,.15);
    }
    .divider.divider-dashed .divider-text {
        background: #fff;
        padding: 0 1.2rem;
        border-radius: 1rem;
        font-size: 1.08rem;
    }
    @media (max-width: 991.98px) {
        .col-lg-8.mx-auto { max-width: 100% !important; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-4">
        <div class="col-12 col-lg-8 mx-auto" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent px-0 mb-2">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class='menu-icon tf-icons ti ti-file'></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
            <div class="card shadow-sm border-0 rounded-4 mb-4" style="width:100%;">
                <div class="card-body">
                    <form autocomplete="off">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label for="commercial" class="form-label fw-bold">Commercial</label>
                                <select onchange="selectionne_client_du_commercial();" id="commercial" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez un commercial</option>
                                    @foreach($commerciaux as $value)
                                        <option value="{{$value->codcom}}">{{$value->codcom}} - {{$value->nomcom}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="branche" class="form-label fw-bold">Branche</label>
                                <select id="branche" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une branche</option>
                                    @foreach($branches as $value)
                                        <option value="{{$value->codbranche}}">{{$value->codbranche}} - {{$value->libranche}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 d-flex flex-row gap-4 justify-content-start align-items-center flex-wrap">
                                <div class="form-check form-switch">
                                    <input class="form-check-input radio_fonctionnaire_societe_privee" type="radio" name="radio_fonctionnaire_societe_privee" id="fonctionnaire" value="fonctionnaire">
                                    <label class="form-check-label ms-2" for="fonctionnaire">Fonctionnaire</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input radio_fonctionnaire_societe_privee" type="radio" name="radio_fonctionnaire_societe_privee" id="societe_privee" value="societe_privee">
                                    <label class="form-check-label ms-2" for="societe_privee">Société privée</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input radio_fonctionnaire_societe_privee" type="radio" name="radio_fonctionnaire_societe_privee" id="confort" value="confort">
                                    <label class="form-check-label ms-2" for="confort">Confort</label>
                                </div>
                                <div class="form-check form-switch ms-3">
                                    <input class="form-check-input" type="checkbox" id="syndicat">
                                    <label class="form-check-label ms-2" for="syndicat">Syndicat</label>
                                </div>
                                <div class="col-md-2">
                                <label for="date_debut" class="form-label fw-bold">Date de début</label>
                                <input autocomplete="off" class="form-control" type="date" id="date_debut" placeholder="Date de début" title="Date de début">
                            </div>
                            <div class="col-md-2">
                                <label for="date_fin" class="form-label fw-bold">Date de fin</label>
                                <input autocomplete="off" class="form-control" type="date" id="date_fin" placeholder="Date de fin" title="Date de fin">
                            </div>
                            </div>
                            
                        </div>
                        
                        <div class="divider divider-dashed commissions_societes_privees mt-4 mb-3">
                            <div class="divider-text">
                                <span class="badge rounded-pill bg-dark fs-6">Sociétés privées du commercial</span>
                            </div>
                        </div>
                        <div class="row commissions_societes_privees g-3 align-items-end mb-3">
                            <div id="div_societes_privees" class="col-md-5"></div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input societes_differentes" type="checkbox" name="societes_differentes" id="societes_differentes" value="societes_differentes">
                                    <label class="form-check-label ms-2" for="societes_differentes">Sociétés différentes de la sélection</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid mt-4" style="width:350px; text-align:center;" id="div_btn_afficher_resultats">
                            <button onclick="afficher_resultat_commissions();" type="button" class="btn btn-primary btn-lg rounded-pill shadow" >
                                <i class='menu-icon tf-icons ti ti-list'></i> Afficher les résultats
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="div_retour"></div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_afficher_resultat_commissions" value="{{('afficher_resultat_commissions')}}">
<input type="hidden" id="action_enregistrer_donnees_commissions" value="{{('enregistrer_donnees_commissions')}}">

<script>

    $('.commissions_societes_privees').hide();
    $('#div_btn_afficher_resultats').hide();

    $('.radio_fonctionnaire_societe_privee').click (function(){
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

        if($('.radio_fonctionnaire_societe_privee').is(':checked'))
        {
            if($('#societe_privee').is(':checked'))
            {
                if($('#commercial').val() == '0')
                {
                    $("#societe_privee").prop("checked", false);
                    $("#commercial").focus();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial svp.</font>'
                    })
                    return;
                }
                $('.commissions_societes_privees').show(100);
            }else
            {
                $("#societes_differentes").prop("checked", false);

                $('#societe').val('0');

                if($('#commercial').val() == '0')
                {
                    $("#fonctionnaire").prop("checked", false);
                    $("#confort").prop("checked", false);
                    $("#commercial").focus();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial svp.</font>'
                    })
                    return;
                }
                $('.commissions_societes_privees').hide(100);
            }
            $('#div_btn_afficher_resultats').show();
        }
    });





    function afficher_resultat_commissions()
    {
        var commercial = $("#commercial").val();
        var branche = $("#branche").val();
        var date_debut = $("#date_debut").val();
        var date_fin = $("#date_fin").val();
        var societe = $("#societe").val();
        var signe = "";
        var typop = "";

        if($('#fonctionnaire').is(':checked')){typop = "1";}
        if($('#societe_privee').is(':checked')){typop = "2";}
        if($('#confort').is(':checked')){typop = "3";}
        if($('#societe').val() == 0){signe = "1";}
        if($('#societe').val() != 0){signe = "2";}
        if($('#societes_differentes').is(':checked')){signe = "3";}
        if($('#syndicat').is(':checked')) {syndicat = 1;}else{syndicat = 0;}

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

        if (commercial.replace(/\s+/g, '') == '0')
        {
            $('#commercial').focus();
            $('html, body').animate({ scrollTop: $('#commercial').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial svp.</font>'
            })
            return;
        }

        if (branche.replace(/\s+/g, '') == '0')
        {
            $('#branche').focus();
            $('html, body').animate({ scrollTop: $('#branche').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la branche svp.</font>'
            })
            return;
        }

        $("#div_btn_afficher_resultats").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_afficher_resultat_commissions").val(),
            data: {
                    'commercial': commercial,
                    'branche': branche,
                    'date_debut': date_debut,
                    'date_fin': date_fin,
                    'signe': signe,
                    'typop': typop,
                    'societe': societe,
                    'syndicat': syndicat
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_btn_afficher_resultats").show(150);
                $('html, body').animate({ scrollTop: $('#div_retour').position().top }, 500);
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


    function enregistrer_donnees_commissions()
    {
        var commercial = $("#commercial").val();
        var branche = $("#branche").val();
        var date_debut = $("#date_debut").val();
        var date_fin = $("#date_fin").val();
        var societe = $("#societe").val();
        var signe = "";
        var typop = "";
        var somtot = $("#somtot").val();
        // alert(somtot); return;

        if($('#fonctionnaire').is(':checked')){typop = "1";}
        if($('#societe_privee').is(':checked')){typop = "2";}
        if($('#confort').is(':checked')){typop = "3";}
        if($('#societe').val() == 0){signe = "1";}
        if($('#societe').val() != 0){signe = "2";}
        if($('#societes_differentes').is(':checked')){signe = "3";}
        if($('#syndicat').is(':checked')) {syndicat = 1;}else{syndicat = 0;}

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

        if (commercial.replace(/\s+/g, '') == '0')
        {
            $('#commercial').focus();
            $('html, body').animate({ scrollTop: $('#commercial').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial svp.</font>'
            })
            return;
        }

        if (branche.replace(/\s+/g, '') == '0')
        {
            $('#branche').focus();
            $('html, body').animate({ scrollTop: $('#branche').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la branche svp.</font>'
            })
            return;
        }

        $("#div_btn_afficher_resultats").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_enregistrer_donnees_commissions").val(),
            data: {
                    'commercial': commercial,
                    'branche': branche,
                    'date_debut': date_debut,
                    'date_fin': date_fin,
                    'signe': signe,
                    'typop': typop,
                    'societe': societe,
                    'syndicat': syndicat,
                    'somtot': somtot
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);

                Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectué avec succès.</font>'
                    })

                appelle_page('validation_commissions');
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
