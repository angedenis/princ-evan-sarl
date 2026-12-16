/*INTEGRATION AJAX*/
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function visu_etat_cartes_editees() {

    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (date_debut === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
        })
        $("#date_debut").focus();
        return;
    }

    if (date_fin === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
        })
        $("#date_fin").focus();
        return;
    }

    $("#div_retour").show();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

    var url = $("#action_visu_etat_cartes_editees").val();

    $.ajax({
        url: url,
        data: {
            'date_debut': date_debut,
            'date_fin': date_fin
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    var redirection = $("#action_impression_etat_cartes_editees").val();
                    window.open(redirection + '/' + date_debut+ '/' + date_fin, "_blank");
                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#date_debut").focus();

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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

function visu_etat_detail_cartes_editees() {

    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (date_debut === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
        })
        $("#date_debut").focus();
        return;
    }

    if (date_fin === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
        })
        $("#date_fin").focus();
        return;
    }

    $("#div_retour").show();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

    var url = $("#action_visu_etat_detail_cartes_editees").val();

    $.ajax({
        url: url,
        data: {
            'date_debut': date_debut,
            'date_fin': date_fin
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    var redirection = $("#action_impression_etat_detail_cartes_editees").val();
                    window.open(redirection + '/' + date_debut+ '/' + date_fin, "_blank");
                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#date_debut").focus();

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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

function remise_de_cartes() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var choix = $('.choix');
            var critere_affichage = "";
            choix.each(function() {
                if ($(this).is(':checked')) {
                    critere_affichage = $(this).val();
                }
            });

            var matricule_debut = $('#matricule_debut').val();
            var matricule_fin = $('#matricule_fin').val();
            var police = $('#police').val();
            var produit = $('#produit').val();
            var famille_debut = $('#famille_debut').val();
            var famille_fin = $('#famille_fin').val();
            var carte_debut = $('#carte_debut').val();
            var carte_fin = $('#carte_fin').val();


            switch (critere_affichage) {
                case 'par_matricule':
                    if (matricule_debut.replace(/\s+/g, '') == '') {
                        $('#matricule_debut').focus();
                        $('html, body').animate({ scrollTop: $('#matricule_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de début.</font>'
                        })
                        return;
                    }

                    if (matricule_fin.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#matricule_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de fin.</font>'
                        })
                        return;
                    }

                    var option = 'par_matricule' ;
                    var valeur_debut = matricule_debut ;
                    var valeur_fin = matricule_fin ;

                    break;
                case 'par_police':
                    if (police.replace(/\s+/g, '') == '') {
                        $('#police').focus();
                        $('html, body').animate({ scrollTop: $('#police').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la police.</font>'
                        })
                        return;
                    }

                    var option = 'par_police' ;
                    var valeur_debut = police ;
                    var valeur_fin = 'vide' ;

                    break;
                case 'par_produit':
                    if (produit.replace(/\s+/g, '') == '') {
                        $('#produit').focus();
                        $('html, body').animate({ scrollTop: $('#produit').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le code du produit.</font>'
                        })
                        return;
                    }

                    var option = 'par_produit' ;
                    var valeur_debut = produit ;
                    var valeur_fin = 'vide' ;

                    break;
                case 'par_famille':
                    if (famille_debut.replace(/\s+/g, '') == '') {
                        $('#famille_debut').focus();
                        $('html, body').animate({ scrollTop: $('#famille_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de famille de début.</font>'
                        })
                        return;
                    }

                    if (famille_fin.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#famille_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de famille de fin.</font>'
                        })
                        return;
                    }

                    var option = 'par_famille' ;
                    var valeur_debut = famille_debut ;
                    var valeur_fin = famille_fin ;

                    break;
                case 'par_carte':
                    if (carte_debut.replace(/\s+/g, '') == '') {
                        $('#carte_debut').focus();
                        $('html, body').animate({ scrollTop: $('#carte_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de carte de début.</font>'
                        })
                        return;
                    }

                    if (carte_fin.replace(/\s+/g, '') == '') {
                        $('#carte_fin').focus();
                        $('html, body').animate({ scrollTop: $('#carte_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de carte de fin.</font>'
                        })
                        return;
                    }

                    var option = 'par_carte' ;
                    var valeur_debut = carte_debut ;
                    var valeur_fin = carte_fin ;

                    break;
                default:
                    break;
            }
            var url = $("#action_afficher_cartes_a_remettre").val();
            var titre_modal = 'Liste des cartes disponibles pour la remise.';
            $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
            $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
            $("#btn_declenche_modal_universel_historique")[0].click();

            $(".btn_afficher").hide(250);

            $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {'option': option,'valeur_debut': valeur_debut,'valeur_fin': valeur_fin},
        type: 'post',
        success: function(response) {

            $("#div_retour").html('');
            $("#body_modal_historique").html(response);

            $(".btn_afficher").show(250);

            return;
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

function valider_remise_cartes() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var matriculesSelectionnes = $('#matriculesSelectionnes').val();

    if (matriculesSelectionnes === '') {

        $("#btn_declenche_modal_universel_historique")[0].click();

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La remise n\'a pas été effectuée. Veuillez reprendre le processus en prenant soin de sélectionner les cartes concernées par la remise.</font>'
        })
        return;
    }

    $("#div_retour").show();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

    var url = $("#action_valider_remise_cartes").val();

    $.ajax({
        url: url,
        data: {'matriculesSelectionnes': matriculesSelectionnes},
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    $("#btn_declenche_modal_universel_historique")[0].click();

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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

function verifier_informations_distributtion_bons() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var choix = $('.choix');
    var critere_affichage = "";
    choix.each(function() {
        if ($(this).is(':checked')) {
            critere_affichage = $(this).val();
        }
    });

    var codeSite = $('#codeSite').val();
    var profilConnecte = $('#profilConnecte').val();
    var codePrestataire = $('#codePrestataire').val();
    var matricule = $('#matricule').val();

    if((profilConnecte != 1) && (profilConnecte != 7))
    {
        if (codeSite.replace(/\s+/g, '') == '') {
            $('#codeSite').focus();
            $('html, body').animate({ scrollTop: $('#codeSite').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le site de distribution pour lequel vous voulez effectuer la distribution.</font>'
            })
            return;
        }
    }


    switch (critere_affichage) {
        case 'distribution_assure':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }

                    break;
        case 'distribution_prestataire':
                    if (codePrestataire.replace(/\s+/g, '') == '') {
                        $('#codePrestataire').focus();
                        $('html, body').animate({ scrollTop: $('#codePrestataire').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
                default:
                    break;
    }

    var url = $("#action_afficher_infos_distribution").val();
    var titre_modal = 'Affichage du stock de bons.';
    $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#btn_declenche_modal_universel_historique")[0].click();

    $(".btn_afficher").hide(250);

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {'codeSite': codeSite,'profilConnecte': profilConnecte,'codePrestataire': codePrestataire,'matricule': matricule},
        type: 'post',
        success: function(response) {

            $("#div_retour").html('');
            $("#body_modal_historique").html(response);

            $(".btn_afficher").show(250);

            return;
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

function verifier_informations_distributtion_bons() {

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

    var choix = $('.choix');
    var critere_affichage = "";
    choix.each(function() {
        if ($(this).is(':checked')) {
            critere_affichage = $(this).val();
        }
    });

    var codeSite = $('#codeSite').val();
    var profilConnecte = $('#profilConnecte').val();
    var codePrestataire = $('#codePrestataire').val();
    var matricule = $('#matricule').val();

    if((profilConnecte == 1) || (profilConnecte == 7))
    {
        if (codeSite.replace(/\s+/g, '') == '') {
            $('#codeSite').focus();
            $('html, body').animate({ scrollTop: $('#codeSite').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le site de distribution pour lequel vous voulez effectuer la distribution.</font>'
            })
            return;
        }
    }


    switch (critere_affichage) {
        case 'distribution_assure':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }

                    break;
        case 'distribution_prestataire':
                    if (codePrestataire.replace(/\s+/g, '') == '') {
                        $('#codePrestataire').focus();
                        $('html, body').animate({ scrollTop: $('#codePrestataire').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
                default:
                    break;
    }



    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_afficher_infos_distribution").val();
    $("#bouton_verification").hide();

    $.ajax({
        url: url,
        data: {'codeSite': codeSite,'profilConnecte': profilConnecte,'codePrestataire': codePrestataire,'matricule': matricule, 'critere_affichage': critere_affichage},
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

            if($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $("#bouton_verification").show('slow');
            }else{

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $("#bouton_verification").hide('slow');
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function saveDistributionBon() {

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

    var choix_type_bon = $('.choix_type_bon');
    var type_bon = "";
    choix_type_bon.each(function() {
        if ($(this).is(':checked')) {
            type_bon = $(this).val();
        }
    });

    var choix = $('.choix');
    var critere_affichage = "";
    choix.each(function() {
        if ($(this).is(':checked')) {
            critere_affichage = $(this).val();
        }
    });

    var codeSite = $('#codeSite').val();
    var profilConnecte = $('#profilConnecte').val();
    var codePrestataire = $('#codePrestataire').val();
    var matricule = $('#matricule').val();
    var qte_bon_vert = $('#infos_1').val();
    var qte_bon_rose = $('#infos_2').val();
    var qte_bon_sidoux = $('#infos_3').val();
    var qte_bon_ana_rad = $('#infos_4').val();
    var qte_bon_confort = $('#infos_5').val();
    var dateremise = $('#dateremise').val();
    var nomporteur = $('#nomporteur').val();
    var pliasse = $('#pliasse').val();
    var qte_sortie = $('#qte').val();
    var dliasse = $('#dliasse').val();
    var qte_bon_selected = '';
    if(type_bon && $('#infos_' + type_bon).length){
        qte_bon_selected = $('#infos_' + type_bon).val();
    }

    if((profilConnecte == 1) || (profilConnecte == 7))
    {
        if (codeSite.replace(/\s+/g, '') == '') {
            $('#codeSite').focus();
            $('html, body').animate({ scrollTop: $('#codeSite').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le site de distribution pour lequel vous voulez effectuer la distribution.</font>'
            })
            return;
        }
    }


    switch (critere_affichage) {
        case 'distribution_assure':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }

                    break;
        case 'distribution_prestataire':
                    if (codePrestataire.replace(/\s+/g, '') == '') {
                        $('#codePrestataire').focus();
                        $('html, body').animate({ scrollTop: $('#codePrestataire').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
                default:
                    break;
    }

    if (type_bon.replace(/\s+/g, '') == '') {
        $('html, body').animate({ scrollTop: $('#choix_bon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le type de bon.</font>'
        })
        return;
    }

    if (dateremise.replace(/\s+/g, '') == '') {
        $('#dateremise').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de remise.</font>'
        })
        return;
    }

    if (nomporteur.replace(/\s+/g, '') == '') {
        $('#nomporteur').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom de celui qui retire les bons.</font>'
        })
        return;
    }

    if (pliasse.replace(/\s+/g, '') == '') {
        $('#pliasse').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le premier numéro de la liasse de bon à sortir.</font>'
        })
        return;
    }

    if ((qte_sortie.replace(/\s+/g, '') == '') || (qte_sortie.replace(/\s+/g, '') <= 0) ){
        $('#qte').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la quantité de bons à sortir.</font>'
        })
        return;
    }

    if (dliasse.replace(/\s+/g, '') == '') {
        $('#dliasse').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le sernier numéro de la liasse de bon à sortir.</font>'
        })
        return;
    }

    $("#div_retour_save").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_save_distribution_bon").val();
    $("#save_distribution_bon").hide();

    $.ajax({
        url: url,
        data: {'codeSite': codeSite,'profilConnecte': profilConnecte,'codePrestataire': codePrestataire,'matricule': matricule,
                'critere_affichage': critere_affichage, 'qte_bon_vert': qte_bon_vert, 'qte_bon_rose': qte_bon_rose,
                'qte_bon_sidoux': qte_bon_sidoux, 'qte_bon_ana_rad': qte_bon_ana_rad, 'qte_bon_confort': qte_bon_confort,
                'dateremise': dateremise, 'nomporteur': nomporteur, 'pliasse': pliasse, 'qte_sortie': qte_sortie, 'dliasse': dliasse, 'type_bon': type_bon,
                'qte_bon_selected': qte_bon_selected,
              },
        type: 'post',
        success: function(response) {
            $("#div_retour_save").html(response);

            if($("#status_save").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                });

                $("#save_distribution_bon").show('slow');
            }else{

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                });

                var redirection = $("#action_impression_quittance_distribution_bon").val();
                window.open(redirection + '/' + $("#code_sortie").val(), "_blank");

                appelle_page('distribution_bon');
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function saveCommandeBons(choix) {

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
    });

     // Récupérez toutes les cases cochées du tableau
     var casesCochees = $(".checkbox:checked");

     // Initialisez un objet pour stocker les clés et valeurs
     var codeTypeBonEtQte = {};
     var x = 1;

     // Parcourez chaque case cochée
     casesCochees.each(function(index) {
         // Récupérez la clé et la valeur de l'input de la première colonne
         var cle = $(this).closest('tr').find('td:eq(1)').text();
         var libelle = $(this).closest('tr').find('td:eq(2)').text();
         var valeur = $(this).closest('tr').find('td:eq(3) input').val();

         if(valeur == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la quantité de bons '+libelle+' à commander.</font>'
            })
            return;
         }

         codeTypeBonEtQte[x] = cle + '|' + valeur ;

         x = x + 1;
     });

     // Affichez les clés et valeurs dans la console (à titre d'exemple)

     //console.log(codeTypeBonEtQte);

    var fournisseurbon = $('#fournisseurbon').val();
    var codecmde = $('#codecmde').val();
    var datecmde = $('#datecmde').val();


    if (fournisseurbon.replace(/\s+/g, '') == '') {
        $('#fournisseurbon').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le fournisseur de bons.</font>'
        })
        return;
    }

    if (codecmde.replace(/\s+/g, '') == '') {
        $('#codecmde').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez reprendre la procédure, le code de la commande ne doit pas être vide.</font>'
        })
        return;
    }

    if (datecmde.replace(/\s+/g, '') == '') {
        $('#datecmde').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de la commande.</font>'
        })
        return;
    }

    $("#div_retour_save").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_retour").html('');
    var url = $("#action_save_commande_bons").val();
    $("#saveCommandeBons").hide();

    $.ajax({
        url: url,
        data: {'fournisseurbon': fournisseurbon,'codecmde': codecmde,'datecmde': datecmde,'codeTypeBonEtQte': codeTypeBonEtQte,'choix': choix},
        type: 'post',
        success: function(response) {
            $("#div_retour_save").html(response);

            if($("#status_save").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                });

                $("#saveCommandeBons").show('slow');
            }else{

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                });

                appelle_page('commande_bons');
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function listeCommandeBons() {
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $.ajax({
        url: $("#action_liste_commande_bons").val(),
        data: {},
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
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

function supprime_commande_bon(codecmde) {

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer la commande N° " + codecmde + " ? ",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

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

            var url = $('#action_supprime_commande_bon').val();

            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: { 'codecmde': codecmde },
                type: 'post',
                success: function(response) {

                    $("#div_retour_sup").html(response);
                    appelle_page('commande_bons');
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Suppression de la commande effectuée avec succès.</font>'
                    })
                    return;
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
    })
}

function saveLivraisonBons(choix) {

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
    });

    var nbre = $(".checkbox:checked").length;

    if (nbre === 0) {
        $(".checkbox").first().focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner au moins un type et renseigner la quantité livrée.</font>'
        });
        return;
    }

     // Récupérez toutes les cases cochées du tableau
     var casesCochees = $(".checkbox:checked");

     // Initialisez un objet pour stocker les clés et valeurs
     var codeTypeBonEtQte = {};
     var x = 1;
     var hasError = false;

     // Parcourez chaque case cochée
     casesCochees.each(function(index) {
         // Récupérez le code type depuis l'input caché si présent (plus fiable), sinon depuis la cellule (trim)
         var row = $(this).closest('tr');
         var hiddenCode = row.find('td:eq(0) input[type="hidden"]').val();
         var cle = (hiddenCode !== undefined && hiddenCode !== null && hiddenCode !== '') ? hiddenCode : row.find('td:eq(1)').text().trim();
         var libelle = row.find('td:eq(2)').text();
         var qteLivre = row.find('td:eq(5) input').val();
         var qteRestant = row.find('td:eq(6) input').val();
         var pliasseInput = row.find('td:eq(7) input');
         var dliasseInput = row.find('td:eq(8) input');
         // Considérer les liasses comme optionnelles si les champs n'existent pas ou sont bloqués/read-only
         var pliasseExists = pliasseInput.length > 0;
         var dliasseExists = dliasseInput.length > 0;
         var isBlocked = (!pliasseExists || !dliasseExists) || pliasseInput.is('[data-block-liasse="1"]') || dliasseInput.is('[data-block-liasse="1"]') || pliasseInput.is('[readonly]') || dliasseInput.is('[readonly]');
         var pliasse = pliasseInput.val();
         var dliasse = dliasseInput.val();

         if(qteLivre == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la quantité de bons '+libelle+' livrés.</font>'
            });
            hasError = true;
            return false;
         }

         if(!isBlocked){
             if(pliasse == ''){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le 1er numéro de liasse de bons '+libelle+' livrés.</font>'
                });
                hasError = true;
                return false;
             }

             if(dliasse == ''){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le dernier numéro de liasse de bons '+libelle+' livrés.</font>'
                });
                hasError = true;
                return false;
             }
         } else {
             pliasse = '0';
             dliasse = '0';
         }

         if(qteLivre*1 > qteRestant*1 && (qteRestant*1) !== 0){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">D&eacute;sol&eacute; ! La quantité  bons '+libelle+' que vous voulez enrégistrer est supérieure à la quantité de bons '+libelle+' qui doit être livrée.</font>'
            });

       }

        if(!isBlocked){
            if(pliasse*1 >= dliasse*1){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Attention !!! Le premier numéro de la liasse des bons '+libelle+' ne doit pas être supérieur ou égal au dernier numéro de la liasse.</font>'
                });
                hasError = true;
                return false;
            }

            if(((pliasse*1+qteLivre*1)-1) != ((dliasse*1))){
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Attention !!! Le dernier numéro de la liasse des bons '+libelle+' est certainement incorrect.</font>'
                });
                hasError = true;
                return false;
            }
        }

         codeTypeBonEtQte[x] = cle + '|' + qteLivre + '|' + pliasse + '|' + dliasse ;

         x = x + 1;
      });

      if (hasError) {
          return;
      }

      if (Object.keys(codeTypeBonEtQte).length === 0) {
         Toast.fire({
             icon: 'error',
             title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner au moins une ligne valide (quantité et, si requis, numéros de liasse).</font>'
         })
         return;
     }

      // Affichez les clés et valeurs dans la console (à titre d'exemple)

     // console.log(codeTypeBonEtQte);



     var commandebon = $('#commandebon').val();

     var date_livraison = $('#date_livraison').val();


     if (commandebon.replace(/\s+/g, '') == '') {
         $('#commandebon').focus();
         Toast.fire({
             icon: 'error',
             title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la commande pour laquelle vous voulez renseigner une livraison.</font>'
         })
         return;
     }

     if (date_livraison.replace(/\s+/g, '') == '') {
         $('#date_livraison').focus();
         Toast.fire({
             icon: 'error',
             title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de livraison.</font>'
         })
         return;
     }

     $("#div_retour_save").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
     $("#div_retour").html('');
     var url = $("#action_save_livraison_bons").val();
     $("#saveLivraisonBons").hide();

     $.ajax({
         url: url,
         data: {'commandebon': commandebon,'date_livraison': date_livraison,'codeTypeBonEtQte': codeTypeBonEtQte,'choix': choix},
         type: 'post',
         success: function(response) {
             $("#div_retour_save").html(response);

             if($("#status_save").val() == 'success') {
                 Toast.fire({
                     icon: 'success',
                     title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                 });

                 appelle_page('livraison_bons');

                 $("#saveLivraisonBons").show('slow');
                 return;
             }else{

                 Toast.fire({
                     icon: 'success',
                     title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                 });

                 appelle_page('livraison_bons');
             }

             $('html, body').animate({ scrollTop: '0px' }, 250);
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

function saveApprovisionSite() {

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
    });

    var codsite = $('#codsite').val();

    var qtetotale = $('#qtetotale').val();

    if (codsite.replace(/\s+/g, '') == '') {
        $('#codsite').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir le site à approvisionner.</font>'
        });
        return;
    }

    var date_approvision = $('#date_approvision').val();

    if (date_approvision.replace(/\s+/g, '') == '') {
        $('#date_approvision').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de l\'approvisionnement.</font>'
        });
        return;
    }

    var nbre = $('#nbre').val();

    if (nbre.replace(/\s+/g, '') == 0) {
        $('#nbre').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la quantité de bons concernée par l\'approvisionnement ainsi que les numéros de liasse.</font>'
        });
        return;
    }

     // Récupérez toutes les cases cochées du tableau
     var casesCochees = $(".checkbox:checked");

     // Initialisez un objet pour stocker les clés et valeurs
     var codeTypeBonEtQte = {};
     var x = 1;

     // Parcourez chaque case cochée
     casesCochees.each(function(index) {
         // Récupérez la clé et la valeur de l'input de la première colonne
         var typebon = $(this).closest('tr').find('td:eq(1) input').val();
         var libelle = $(this).closest('tr').find('td:eq(1)').text();
         var pliasse = $(this).closest('tr').find('td:eq(2) input').val();
         var qte = $(this).closest('tr').find('td:eq(3) input').val();
         var dliasse = $(this).closest('tr').find('td:eq(4) input').val();

         if(qte == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la quantité de bons '+libelle+' à approvisionner.</font>'
            });
            return;
         }

         if(pliasse == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le 1er numéro de liasse de bons '+libelle+' à approvisionner.</font>'
            });
            return;
         }

         if(dliasse == ''){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le dernier numéro de liasse de bons '+libelle+' à approvisionner.</font>'
            });
            return;
         }

       if(pliasse*1 >= dliasse*1){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Attention !!! Le premier numéro de la liasse des bons '+libelle+' ne doit pas être supérieur ou égal au dernier numéro de la liasse.</font>'
            });
            return;
        }

        if(((pliasse*1+qte*1)-1) != ((dliasse*1))){
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Attention !!! Le dernier numéro de la liasse des bons '+libelle+' est certainement incorrect.</font>'
            });
            return;
        }

         codeTypeBonEtQte[x] = typebon + '|' + qte + '|' + pliasse + '|' + dliasse ;

         if (Object.keys(codeTypeBonEtQte).length === 0) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner les informations relatives à la livraison.</font>'
            })
            return;
        }

         x = x + 1;
     });

     // Affichez les clés et valeurs dans la console (à titre d'exemple)

   //console.log(codeTypeBonEtQte);

    $("#div_retour_save").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_retour").html('');
    var url = $("#action_save_approvision_site").val();
    $("#saveApprovisionSite").hide();

    $.ajax({
        url: url,
        data: {'codsite': codsite,'date_approvision': date_approvision,'codeTypeBonEtQte': codeTypeBonEtQte,'qtetotale': qtetotale},
        type: 'post',
        success: function(response) {
            $("#div_retour_save").html(response);

            if($("#status_save").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                });

                $("#saveApprovisionSite").show('slow');
                return;
            }else{

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message_save").val() + '</font>'
                });

                appelle_page('approvisionner_site');
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function bordereau_edition_cartes() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var choix = $('.choix');
            var critere_affichage = "";
            choix.each(function() {
                if ($(this).is(':checked')) {
                    critere_affichage = $(this).val();
                }
            });

            var matricule_debut = $('#matricule_debut').val();
            var matricule_fin = $('#matricule_fin').val();
            var police = $('#police').val();
            var produit = $('#produit').val();
            var famille_debut = $('#famille_debut').val();
            var famille_fin = $('#famille_fin').val();
            var carte_debut = $('#carte_debut').val();
            var carte_fin = $('#carte_fin').val();


            switch (critere_affichage) {
                case 'par_matricule':
                    if (matricule_debut.replace(/\s+/g, '') == '') {
                        $('#matricule_debut').focus();
                        $('html, body').animate({ scrollTop: $('#matricule_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de début.</font>'
                        })
                        return;
                    }

                    if (matricule_fin.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#matricule_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de fin.</font>'
                        })
                        return;
                    }

                    var option = 'par_matricule' ;
                    var valeur_debut = matricule_debut ;
                    var valeur_fin = matricule_fin ;

                    break;
                case 'par_police':
                    if (police.replace(/\s+/g, '') == '') {
                        $('#police').focus();
                        $('html, body').animate({ scrollTop: $('#police').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la police.</font>'
                        })
                        return;
                    }

                    var option = 'par_police' ;
                    var valeur_debut = police ;
                    var valeur_fin = 'vide' ;

                    break;
                case 'par_produit':
                    if (produit.replace(/\s+/g, '') == '') {
                        $('#produit').focus();
                        $('html, body').animate({ scrollTop: $('#produit').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le code du produit.</font>'
                        })
                        return;
                    }

                    var option = 'par_produit' ;
                    var valeur_debut = produit ;
                    var valeur_fin = 'vide' ;

                    break;
                case 'par_famille':
                    if (famille_debut.replace(/\s+/g, '') == '') {
                        $('#famille_debut').focus();
                        $('html, body').animate({ scrollTop: $('#famille_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de famille de début.</font>'
                        })
                        return;
                    }

                    if (famille_fin.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#famille_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de famille de fin.</font>'
                        })
                        return;
                    }

                    var option = 'par_famille' ;
                    var valeur_debut = famille_debut ;
                    var valeur_fin = famille_fin ;

                    break;
                case 'par_carte':
                    if (carte_debut.replace(/\s+/g, '') == '') {
                        $('#carte_debut').focus();
                        $('html, body').animate({ scrollTop: $('#carte_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de carte de début.</font>'
                        })
                        return;
                    }

                    if (carte_fin.replace(/\s+/g, '') == '') {
                        $('#carte_fin').focus();
                        $('html, body').animate({ scrollTop: $('#carte_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de carte de fin.</font>'
                        })
                        return;
                    }

                    var option = 'par_carte' ;
                    var valeur_debut = carte_debut ;
                    var valeur_fin = carte_fin ;

                    break;
                default:
                    break;
            }

            $("#div_retour").show();
            $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

            var url = $("#action_afficher_bordereau_edition_cartes").val();

    $.ajax({
        url: url,
        data: {'option': option,'valeur_debut': valeur_debut,'valeur_fin': valeur_fin},
        type: 'post',
        success: function(response) {

            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    var redirection = $("#action_impression_bordereau_edition_cartes").val();
                    window.open(redirection + '/' + option+ '/' + valeur_debut+ '/' + valeur_fin, "_blank");
                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#date_debut").focus();

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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

function visu_etat_historique_conso_assure() {

    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();
    var matricule = $("#matricule").val();
    var typeDePrestation = $("#typeDePrestation").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (date_debut === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
        })
        $("#date_debut").focus();
        return;
    }

    if (date_fin === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
        })
        $("#date_fin").focus();
        return;
    }

    if (matricule === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
        })
        $("#matricule").focus();
        return;
    }

    if (typeDePrestation === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le type de prestation.</font>'
        })
        $("#typeDePrestation").focus();
        return;
    }

    $("#div_retour").show();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

    var url = $("#action_visu_etats_historique_conso").val();

    $.ajax({
        url: url,
        data: {
            'date_debut': date_debut,
            'date_fin': date_fin,
            'matricule': matricule,
            'typeDePrestation': typeDePrestation
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    var redirection = $("#action_impression_etat_historique_conso_assure").val();
                    window.open(redirection + '/' + date_debut+ '/' + date_fin+ '/' + matricule+ '/' + typeDePrestation, "_blank");
                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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

function rechercheInfosAssureConfort() {

    var matriculeConfort = $("#matriculeConfort").val();
    var numbon = $("#numbon").val();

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

    if (numbon.replace(/\s+/g, '') == '') {
        $("#numbon").focus();
        $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon.</font>'
        })
        return;
    }

    if (matriculeConfort.replace(/\s+/g, '') == '') {
        $("#matriculeConfort").focus();
        $('html, body').animate({ scrollTop: $('#matriculeConfort').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule confort.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_rechercher_infos").hide(150);

    $.ajax({
        url: $("#action_recherche_infos_assure_confort").val(),
        data: {
            'numbon': numbon,'matriculeConfort': matriculeConfort,
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            //$("#div_rechercher_infos").show(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })

                return;
            }

            $('#section_products').show('slow');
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

function verifier_informations_sortie_bons() {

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

    var choix = $('.choix');
    var critere_affichage = "";
    choix.each(function() {
        if ($(this).is(':checked')) {
            critere_affichage = $(this).val();
        }
    });

    var profilConnecte = $('#profilConnecte').val();
    var codePrestataire = $('#codePrestataire').val();
    var matricule = $('#matricule').val();
    var numeroBon = $('#numeroBon').val();



    switch (critere_affichage) {
        case 'distribution_assure':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }

                    break;
        case 'distribution_prestataire':
                    if (codePrestataire.replace(/\s+/g, '') == '') {
                        $('#codePrestataire').focus();
                        $('html, body').animate({ scrollTop: $('#codePrestataire').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
        case 'visualisation_numero_bon':
                        if (numeroBon.replace(/\s+/g, '') == '') {
                            $('#numeroBon').focus();
                            $('html, body').animate({ scrollTop: $('#numeroBon').position().top }, 500);
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nuréro du bon.</font>'
                            })
                            return;
                        }

                        break;
                default:
                    break;
    }



    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_afficher_infos_visualisation_bon").val();
    $("#bouton_verification").hide();

    $.ajax({
        url: url,
        data: {'profilConnecte': profilConnecte,'codePrestataire': codePrestataire,'matricule': matricule,'numeroBon': numeroBon, 'critere_affichage': critere_affichage},
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

            if($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $("#bouton_verification").show('slow');
            }else{

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $("#bouton_verification").hide('slow');
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function supprime_sortie_bon(codesortie) {

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer la sortie N° " + codesortie + " ? ",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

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

            var url = $('#action_supprime_sortie_bon').val();

            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: { 'codesortie': codesortie },
                type: 'post',
                success: function(response) {

                    $("#div_retour").html(response);

                    if($("#status").val() == 'erreur') {
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                        });

                        $("#bouton_verification").show('slow');
                    }else{

                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                        });

                        $("#bouton_verification").hide('slow');

                        appelle_page('visualisation_sortie');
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
    })
}

function liste_globale_assure() {

    var compagnie = $("#compagnie").val();
    var client = $("#client").val();
    var population = $("#population").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (compagnie.replace(/\s+/g, '') == '') {
        $('#compagnie').focus();
        $('html, body').animate({ scrollTop: $('#compagnie').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir la compagnie.</font>'
        })
        return;
    }

    if (client.replace(/\s+/g, '') == '') {
        $('#client').focus();
        $('html, body').animate({ scrollTop: $('#client').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir le client pour lequel vous voulez tirer afficher l\'état.</font>'
        })
        return;
    }

    if (population.replace(/\s+/g, '') == '') {
        $('#population').focus();
        $('html, body').animate({ scrollTop: $('#population').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir la population concernée.</font>'
        })
        return;
    }


            $("#div_retour").show();
            $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

            var url = $("#action_afficher_liste_globale_assure").val();

    $.ajax({
        url: url,
        data: {'compagnie': compagnie,'client': client,'population': population},
        type: 'post',
        success: function(response) {

            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    var redirection = $("#action_impression_liste_globale_assure").val();
                    window.open(redirection + '/' + compagnie+ '/' + client+ '/' + population, "_blank");
                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#date_debut").focus();

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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

function etats_statistiques() {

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

    var choix = $('.choix');
    var critere_requette = "";
    choix.each(function() {
        if ($(this).is(':checked')) {
            critere_requette = $(this).val();
        }
    });

    var cibles = $('.cibles');
    var critere_cible = "";
    cibles.each(function() {
        if ($(this).is(':checked')) {
            critere_cible = $(this).val();
        }
    });

    var numfam = $('#numfam').val();
    var matricule = $('#matricule').val();
    var presta = $('#presta').val();
    var codtypgar = $('#codtypgar').val();
    var codgaran = $('#codgaran').val();
    var codpat = $('#codpat').val();
    var datedebut = $('#datedebut').val();
    var datefin = $('#datefin').val();

    var codcomp = $('#codcomp').val();
    var client = $('#client').val();


    switch (critere_cible) {
        case 'par_matricule':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }

                    break;
        case 'par_famille':
                    if (numfam.replace(/\s+/g, '') == '') {
                        $('#numfam').focus();
                        $('html, body').animate({ scrollTop: $('#numfam').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez le numéro de famille.</font>'
                        })
                        return;
                    }

                    break;
        case 'par_client':
                        if (client.replace(/\s+/g, '') == '') {
                            $('#client').focus();
                            $('html, body').animate({ scrollTop: $('#client').position().top }, 500);
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du client.</font>'
                            })
                            return;
                        }

                        break;
                default:
                    break;
    }

    switch (critere_requette) {

        case '1':
        case '2':
        case '3' :
        case '4' :
        case '5' :
        case '23' :
        case '24' :
        case '6'  :
        case '9'  :
        case '11' :
        case '27' :
        case '7' :
        case '8' :
        case '28' :
        case '10' :
        case '12' :
        case '13' :
        case '25' :

        if (datedebut === '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
            })
            $("#date_debut").focus();
            return;
        }

        if(datefin === '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
            })
            $("#date_fin").focus();
            return;
        }

        break;

        case '22' :

        if(client.replace(/\s+/g, '') == '') {
            $('#client').focus();
            $('html, body').animate({ scrollTop: $('#client').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du client.</font>'
            })
            return;
        }

        break;
    }

    if (numfam === '') {
        numfam = 0 ;
    }

    if (matricule === '') {
        matricule = 0 ;
    }

    if (client === '') {
        client = 0 ;
    }

    if(presta === ''){
        presta = 0 ;
    }

    if(codgaran === ''){
        codgaran = 0 ;
    }

    if(codtypgar === ''){
        codtypgar = 0 ;
    }

    if(codpat === ''){
        codpat = 0 ;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_afficher_etats_statistiques").val();
    $("#bouton_etats_stats").hide();

    /*alert(codcomp) ;
    alert(client) ;
    alert(critere_requette) ;
    alert(numfam) ;
    alert(presta) ;
    alert(codtypgar) ;
    alert(codpat) ;
    alert(datedebut) ;
    alert(datefin) ;

    return false;*/

    $.ajax({
        url: url,
        data: {'codcomp': codcomp,'client': client,'critere_requette': critere_requette,'matricule': matricule,'numfam': numfam,'presta': presta,'codtypgar': codtypgar, 'codgaran': codgaran, 'codpat': codpat, 'datedebut': datedebut, 'datefin': datefin},
        type: 'post',
        success: function(response) {

            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();
            var datedebut = $("#date_debut").val();
            var datefin = $("#date_fin").val();

            switch (status) {
                case 'success':
                    var redirection = $("#action_impression_etats_statistiques").val();
                    window.open(redirection + '/' + datedebut+ '/' + datefin+ '/' + codcomp+ '/' + client+ '/' + critere_requette+ '/'+ matricule+ '/' + numfam+ '/' + presta+ '/' + codgaran + '/' + codtypgar + '/' + codpat, "_blank");
                    $("#bouton_etats_stats").hide('slow');
                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#bouton_etats_stats").hide('slow');

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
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


