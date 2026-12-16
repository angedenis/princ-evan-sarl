/**************************************************************************************************************************/
/******************************************        DEBUT JAVASCRIPT RESEAU          ***************************************/
/**************************************************************************************************************************/
$(document).ready(function() {

    $('#save_pch').hide();

    $('#info_sejour').hide();

    $('#montant').hide();

    $('#info_assure').hide();

    $('#select_presta').hide();

    $('#type_pch').hide();

    $('#info_sejour1').hide();

    $('#etape_refuse1').hide();

    $('#etape_renseignement_bon').hide();

    $('#valider_demande_hospit').hide();

    $('#etape_valide_montant').hide();

    $('#etape_valide_bon').hide();

    $('#etape_codeaff').hide();

    $('#liste_biologie').hide();

    $('#liste_imagerie').hide();

    $('#sejour').hide();

    $('#nature_pch').hide();

    $('#type_pch').hide();

    $('#etape_envoi_demande').hide();

    $('#etape_service').hide();

    $('#etape_valide_vente').hide();

    $('#etape_saisie_prod').hide();

    $('#etape_renseignement1').hide();

    $('#etape_med').hide();

    $('#motif_du_refus').hide();

    $('#valider_demande').hide();

    $('#valider_refus').hide();

    $('#ensemble_des_boutons').hide();

    $("#refuser_demande").click(function() {

        $('#motif_du_refus').hide("slow");

        $('#motif_du_refus').show("slow");

        $('#valider_refus').show("slow");

        $('#refuser_demande').hide();

        $('#valider_demande').hide();

        $('#choix').val("refuser");
    });


    //$('#poursuivre').hide();

    $('#responseDiv').removeClass('alert alert-close alert-success').hide();

    $('#message').html('');


    $('#typeExam').change(function() {

        var type_examen = $(this).val();

        if (type_examen == 'biologie') {
            $('#etape_infos_assure').hide('slow');
            $('#liste_biologie').show('slow');
            $('#liste_imagerie').hide();
            $('#etape_envoi_demande').show('slow');
            $('#ensemble_des_boutons').show('slow');
        }

        if (type_examen == 'imagerie') {
            $('#etape_infos_assure').hide('slow');
            $('#liste_imagerie').show('slow');
            $('#liste_biologie').hide();
            $('#etape_envoi_demande').show('slow');
            $('#ensemble_des_boutons').show('slow');
        }

        if (type_examen == '') {
            $('#etape_infos_assure').show('slow');

            $('#liste_biologie').hide();

            $('#liste_imagerie').hide();

            $('#etape_envoi_demande').hide('slow');

            $('#ensemble_des_boutons').hide('slow');

        }

    });


    /*************************************************/

    $("#save_client").click(function(event) {

        event.preventDefault();

        var action = $('#action_client').val();

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_client').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_client').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_client')[0].reset();

                    var etape = $('#etape_client').val();

                    var page = $('#etape_action').val();

                    var redirection = page + '/' + etape;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/
    /**************************SAVE PARAMETRES***********************/

    $("#save_parametre").click(function(event) {

        event.preventDefault();

        var action = $('#action_parametre').val();

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_parametre').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_client').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_client')[0].reset();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/

    $("#save_police").click(function(event) {

        event.preventDefault();

        var action = $('#action_police').val();

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_police').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_police').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_police')[0].reset();

                    var etape = $('#etape_police').val();

                    var page = $('#etape_action').val();

                    var redirection = page + '/' + etape;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/

    $("#save_produit").click(function(event) {

        event.preventDefault();

        var action = $('#action_produit').val();

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_produit').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_produit').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_police')[0].reset();

                    var etape = $('#etape_produit').val();

                    var page = $('#etape_action').val();

                    var redirection = page + '/' + etape;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/

    $("#save_famille").click(function(event) {

        event.preventDefault();

        var action = $('#action_famille').val();

        if ($('#prelevSolde').is(':checked')) {
            $('#prelevSoldeCheck').val(1);
        } else {
            $('#prelevSoldeCheck').val(0);
        }

        if ($('#prelevBanq').is(':checked')) {
            $('#prelevBanqCheck').val(1);
        } else {
            $('#prelevBanqCheck').val(0);
        }

        if ($('#majPrimeCheck').is(':checked')) {
            $('#majPrimePCheck').val(1);
        } else {
            $('#majPrimePCheck').val(0);
        }

        if ($('#patho_check').is(':checked')) {
            $('#pathoChroniqCheck').val(1);
        } else {
            $('#pathoChroniqCheck').val(0);
        }

        if ($('#autre_motif').is(':checked')) {
            $('#autreMotifCheck').val(1);
        } else {
            $('#autreMotifCheck').val(0);
        }

        if ($('#contratCoche').is(':checked')) {
            $('#contratCocheCheck').val(1);
        } else {
            $('#contratCocheCheck').val(0);
        }



        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_famille').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_famille').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_famille')[0].reset();

                    var redirection = $('#redirec_action').val();

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/

    /*************************************************/

    $("#update").click(function(event) {

        event.preventDefault();

        var action = $('#action_famille').val();

        if ($('#prelevSolde').is(':checked')) {
            $('#prelevSoldeCheck').val(1);
        } else {
            $('#prelevSoldeCheck').val(0);
        }

        if ($('#prelevBanq').is(':checked')) {
            $('#prelevBanqCheck').val(1);
        } else {
            $('#prelevBanqCheck').val(0);
        }

        if ($('#majPrimeCheck').is(':checked')) {
            $('#majPrimePCheck').val(1);
        } else {
            $('#majPrimePCheck').val(0);
        }

        if ($('#patho_check').is(':checked')) {
            $('#pathoChroniqCheck').val(1);
        } else {
            $('#pathoChroniqCheck').val(0);
        }

        if ($('#autre_motif').is(':checked')) {
            $('#autreMotifCheck').val(1);
        } else {
            $('#autreMotifCheck').val(0);
        }

        if ($('#carteCoche').is(':checked')) {
            $('#carteCocheCheck').val(1);
        } else {
            $('#carteCocheCheck').val(0);
        }

        if ($('#contratCoche').is(':checked')) {
            $('#contratCocheCheck').val(1);
        } else {
            $('#contratCocheCheck').val(0);
        }

        if ($('#certificatCheck').is(':checked')) {
            $('#certificatChecked').val(1);
        } else {
            $('#certificatChecked').val(0);
        }

        if ($('#tutelleCheck').is(':checked')) {
            $('#tutelleChecked').val(1);
        } else {
            $('#tutelleChecked').val(0);
        }

        /*var data = $('#form_famille_anc').serialize();

    alert(data);
    return false;*/

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_famille_anc').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#update').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    var page = $('#redirection_action').val();

                    var redirection = page + '/' + response.numfam_susp + '/' + response.nummembre_susp;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/

    $("#save_membre").click(function(event) {

        event.preventDefault();

        var action = $('#action_famille').val();

        if ($('#prelevSolde').is(':checked')) {
            $('#prelevSoldeCheck').val(1);
        } else {
            $('#prelevSoldeCheck').val(0);
        }

        if ($('#prelevBanq').is(':checked')) {
            $('#prelevBanqCheck').val(1);
        } else {
            $('#prelevBanqCheck').val(0);
        }

        if ($('#majPrimeCheck').is(':checked')) {
            $('#majPrimePCheck').val(1);
        } else {
            $('#majPrimePCheck').val(0);
        }

        if ($('#patho_check').is(':checked')) {
            $('#pathoChroniqCheck').val(1);
        } else {
            $('#pathoChroniqCheck').val(0);
        }

        if ($('#autre_motif').is(':checked')) {
            $('#autreMotifCheck').val(1);
        } else {
            $('#autreMotifCheck').val(0);
        }

        if ($('#carteCoche').is(':checked')) {
            $('#carteCocheCheck').val(1);
        } else {
            $('#carteCocheCheck').val(0);
        }

        if ($('#contratCoche').is(':checked')) {
            $('#contratCocheCheck').val(1);
        } else {
            $('#contratCocheCheck').val(0);
        }

        if ($('#certificatCheck').is(':checked')) {
            $('#certificatChecked').val(1);
        } else {
            $('#certificatChecked').val(0);
        }

        if ($('#tutelleCheck').is(':checked')) {
            $('#tutelleChecked').val(1);
        } else {
            $('#tutelleChecked').val(0);
        }

        /*var data = $('#form_famille_anc').serialize();

    alert(data);
    return false;*/

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_famille_anc').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#update').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#update').hide();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    var page = $('#redirection_action').val();

                    var redirection = page + '/' + response.numfam_susp + '/' + response.nummembre_susp;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /*************************************************/

    $("#save_garantieproduit").click(function(event) {

        event.preventDefault();

        var empty = 0;
        //VERIFICATION DE CHAQUE INPUT
        $('.taupol :input').each(function() {

            ++empty;

        });

        $('#champnonvide').val(empty);

        var action = $('#action_garantieproduit').val();

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_garantieproduit').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_garantieproduit').show('slow');

                $('#message').html(response.message);

                if (response.error === true) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    var etape = $('#etape_garantieproduit').val();

                    var page = $('#etape_action').val();

                    var redirection = page + '/' + etape + '/' + response.produit;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(textStatus);
            }
        });
    });

    /*************************************************/

    $("#save_avenant").click(function(event) {

        event.preventDefault();

        var action = $('#action_avenant').val();

        // ajax adding data to database
        $.ajax({
            url: action,
            type: "POST",
            data: $('#form_avenant').serialize(),
            dataType: "JSON",
            success: function(response) {
                $('#save_avenant').show('slow');

                $('#message').html(response.message);

                if (response.error === true) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    var etape = $('#etape_avenant').val();

                    var page = $('#etape_action').val();

                    var redirection = page + '/' + etape + '/' + response.produit;

                    location.href = redirection;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(textStatus);
            }
        });
    });




    // POUR LES FORMULAIRES D'INSERTION DE DONNEES DANS LA BD

    $("#ajout").click(function(event) {

        event.preventDefault();

        //$('#ajout').hide();

        var action = $('#action_save_cons').val();

        var post_values = $('#form_save_cons').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_save_cons')[0].reset();

                    var numero_bon = $('#numero_bon').val();

                    var page_1 = $('#action_print_bon').val();

                    var matricule = $('#matricule').val();

                    var page_2 = $('#action_affiche_bon').val();

                    var redirection_1 = page_1 + '/' + numero_bon;

                    var redirection_2 = page_2 + '/' + matricule;

                    window.open(redirection_1, "_blank");

                    location.href = redirection_2;

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    ////////////////

    $("#modifier_bon_pharma").click(function(event) {

        event.preventDefault();

        $('#loader_verif_assure').show();

        $('#modifier_bon_pharma').hide();

        $('.v_cache').hide();

        var numero_bon = $('#numero_bon').val();
        var action = $('#action_verif_pharma').val();

        //alert(numero_bon);alert(action);return;
        $.ajax({
            type: 'POST',
            url: action,
            data: 'numero_bon=' + numero_bon,
            //dataType: "JSON",
            success: function(response) {

                $('#affiche_bon_pharma').hide();

                if (response != 'error') {
                    $('#affiche_bon_pharma').show();

                    $('#affiche_bon_pharma').html(response);

                    $('#loader_verif_assure').hide();

                    $('#modifier_bon_pharma').show();
                }

                if (response == 'error') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_redirect').val();

                    location.href = page;
                }

                if (response == 'bon_manuel_mat') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'mat';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'bon_manuel_presta') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'presta';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'bon_manuel_site') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'mat';

                    location.href = page + '/' + param + '/' + numbon;
                }

            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    });

    ///////


    $("#bon_pharma").click(function(event) {

        event.preventDefault();

        $('#loader_verif_assure').show();

        $('#bon_pharma').hide();

        $('.v_cache').hide();

        //var numero_bon  = $('#numero_bon').val();
        var action = $('#action_verif_pharma').val();

        var post_values = $('#form_verif_assure').serialize();

        //alert(numero_bon);alert(action);return;
        $.ajax({
            type: 'POST',
            url: action,
            //data: 'numero_bon='+numero_bon,
            data: post_values,
            //dataType: "JSON",
            success: function(response) {

                $('#affiche_bon_pharma').hide();

                if (response != 'error') {
                    $('#affiche_bon_pharma').show();

                    $('#affiche_bon_pharma').html(response);

                    $('#loader_verif_assure').hide();

                    $('#bon_pharma').show();
                }

                if (response == 'error') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_redirect').val();

                    location.href = page;
                }

                if (response == 'bon_manuel_mat') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'mat';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'bon_manuel_presta') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'presta';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'bon_manuel_site') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'site';

                    location.href = page + '/' + param + '/' + numbon;
                }

            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    });

    ///////////////////

    $("#bon_pharma_manuel").click(function(event) {

        event.preventDefault();

        $('#loader_verif_assure').show();

        $('#bon_pharma_manuel').hide();

        $('.v_cache').hide();

        var post_values = $('#form_verif_assure').serialize();

        var action = $('#action_verif_pharma_manuel').val();

        //alert(numero_bon);alert(action);return;
        $.ajax({
            type: 'POST',
            url: action,
            data: post_values,
            //dataType: "JSON",
            success: function(response) {

                $('#affiche_bon_pharma').hide();

                if ((response != 'error_1') && (response != 'error_2')) {
                    $('#affiche_bon_pharma').show();

                    $('#affiche_bon_pharma').html(response);

                    $('#loader_verif_assure').hide();

                    $('#bon_pharma_manuel').show();

                    $(".alert").remove();
                }

                if (response == 'error_1') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'mat';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'error_2') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'presta';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'error_6') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'site';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'error_2') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'presta';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'error_3') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel_famille').val();

                    var numbon = $('#numero_bon').val();

                    var param = 'presta';

                    location.href = page + '/' + param + '/' + numbon;
                }

                if (response == 'error_4') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel_famille_mat').val();

                    var matricule = $('#matricule').val();

                    var numbon = $('#numero_bon').val();

                    location.href = page + '/' + matricule + '/' + numbon;
                }

                if (response == 'error_5') {
                    $('#affiche_bon_pharma').hide();

                    var page = $('#action_bon_manuel_famille_site').val();

                    var numbon = $('#numero_bon').val();

                    var matricule = $('#matricule').val();

                    location.href = page + '/' + matricule + '/' + numbon;
                }

            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    });


    // POUR LES FORMULAIRES D'INSERTION DE DONNEES DES UTILISATEURS DANS LA BD

    $("#save_account").click(function(event) {

        event.preventDefault();

        var action = $('#action_save_account').val();

        var post_values = $('#form_save_account').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_save_account')[0].reset();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    // POUR REINITIALISER LE MOT DE PASSE D'UN UTILISATEUR

    $("#reset_password").click(function(event) {

        event.preventDefault();

        var action = $('#action_password_reset').val();

        var post_values = $('#form_password_reset').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_save_account')[0].reset();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });


    // POUR LE FORMULAIRE DE MODIFICATION DES INFOS DE L'UTILISATEUR

    $("#update_account").click(function(event) {

        event.preventDefault();

        var action = $('#action_update_account').val();

        var post_values = $('#form_update_account').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_save_account')[0].reset();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });


    // POUR LE FORMULAIRE DE MODIFICATION DES INFOS DE L'UTILISATEUR

    $("#update_form_info").click(function(event) {

        event.preventDefault();

        var action = $('#action_form_info').val();

        var post_values = $('#form_info').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });



    // POUR LES FORMULAIRES D'INSERTION DE DONNEES DANS LA BD

    $("#envoi_demande").click(function(event) {

        event.preventDefault();

        $('#contact').val($('#contact_patient').val());

        $('#tel_agent').val($('#contact_agent').val());

        var action = $('#action_envoi_demande').val();

        var post_values = $('#form_envoi_demande').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#etape_infos_assure').show('slow');
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#form_envoi_demande')[0].reset();

                    $('#contact_patient').val($('#contact').val());

                    $('#contact_agent').val($('#tel_agent').val());

                    $('#etape_infos_assure').show('slow');

                    $('#autre_assure').show('slow');

                    $('#meme_assure').show('slow');

                    $('#liste_biologie').hide('slow');

                    $('#liste_imagerie').hide('slow');

                    $('#etape_envoi_demande').hide('slow');

                    $('#etape_choix').hide('slow');

                    $('#etape_medecin').hide('slow');

                    $('#etape_renseignement').hide('slow');

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });




    // POUR L'INSERTION DES CODES AFFECTIONS DANS LA BD

    $("#ajout_codeaff").click(function(event) {

        event.preventDefault();

        //$('#ajout').hide();

        var action = $('#action_save_codeaff').val();

        var post_values = $('#form_save_codeaff').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {
                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                } else {
                    $('#etape_codeaff').hide('slow');

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#autre_code').hide();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });



    // POUR L'INSERTION HOSPIT

    $("#envoi_demande1").click(function(event) {

        event.preventDefault();

        //$('#ajout').hide();

        var action = $('#action_envoi_demande1').val();

        var post_values = $('#form_envoi_demande1').serialize();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: post_values,

            dataType: "JSON",

            success: function(response) {

                $('#ajout').show('slow');

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                    $('#etape_envoi_demande').hide();
                    $('#etape_med').hide();
                    $('#sejour').hide();
                    $('#etape_renseignement1').hide();
                    $('#etape_service').hide();
                    $('#type_pch').hide();
                    $('#nature_pch').hide();
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();
                    $('#etape_envoi_demande').hide();
                    $('#etape_med').hide();
                    $('#sejour').hide();
                    $('#etape_renseignement1').hide();
                    $('#etape_service').hide();
                    $('#type_pch').hide();
                    $('#nature_pch').hide();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });
    //// POUR LA VERIFICATION DE L'ASSURE

    $('#loader_verif_assure').hide();

    $("#verif_assure").click(function(event) {

        event.preventDefault();

        $('#verif_assure').hide();

        $('#loader_verif_assure').show();

        var valeur = $('#form_verif_assure').serialize();

        var action = $('#action_verif_assure').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#verif_assure').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();


                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#verif_assure').show('slow');

                    $('#loader_verif_assure').hide();


                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#verif_assure').hide();

                    var matricule = $('#abbrev').val();

                    var page = $('#action_redirect').val();

                    var redirection = page + '/' + matricule;

                    //window.open(redirection);
                    location.href = redirection;

                    /*if(response.infos)
                    {
                      $('#page-content-wrapper').remove();
                      $('#infos').html(response.infos);
                    }*/

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    //// POUR LA VERIFICATION DE L'HISTORIQUE DES BONS D'ANALYSES DE L'ASSURE

    $("#verif_historique").click(function(event) {

        event.preventDefault();

        $('#motif_du_refus').hide();

        $('#verif_historique').hide();

        $('#motif_refus').val('');

        $('#valider_refus').hide();

        var valeur = $('#form_verif_historique').serialize();

        var action = $('#action_verif_historique').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#verif_historique').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();


                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#verif_historique').show('slow');

                    if (response.error === false) {
                        $('#ensemble_des_boutons').show('slow');

                        $('#valider_demande').show('slow');

                        $('#refuser_demande').show('slow');
                    }
                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#verif_historique').show('slow');

                    if (response.error === false) {
                        $('#ensemble_des_boutons').show('slow');

                        $('#valider_demande').show('slow');

                        $('#refuser_demande').show('slow');
                    }

                    if (response.redirect) {

                        var matricule = $('#matricule').val();

                        var date_debut = $('#date_debut').val();

                        var date_fin = $('#date_fin').val();

                        var page = $('#action_redirect').val();

                        var redirection = page + '/' + matricule + '/' + date_debut + '/' + date_fin;

                        window.open(redirection, '_blank');
                    }

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    //// POUR LA VALIDATION DES BONS D'ANALYSES DE L'ASSURE

    $("#valider_demande").click(function(event) {

        event.preventDefault();

        $('#motif_du_refus').hide();

        $('#verif_historique').hide();

        $('#motif_refus').val('');

        $('#refuser_demande').hide();

        $('#valider_refus').hide();

        $('#valider_demande').hide();

        $('#choix').val("accepter");

        var valeur = $('#form_save_bondanalyse').serialize();

        var action = $('#action_save_bondanalyse').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#verif_historique').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();


                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#verif_historique').show('slow');

                    $('#valider_demande').show('slow');

                    if (response.error === false) {
                        $('#ensemble_des_boutons').show('slow');

                        $('#valider_demande').show('slow');

                        $('#refuser_demande').show('slow');
                    }

                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#verif_historique').show('slow');

                    $('#valider_demande').show('slow');

                    if (response.error === false) {
                        $('#ensemble_des_boutons').show('slow');

                        $('#valider_demande').show('slow');

                        $('#refuser_demande').show('slow');
                    }



                    if (response.etat) {
                        var numbonanal = $('#numero_bonanalyse').val();

                        if (response.numero_bonanalyse) {
                            numbonanal = response.numero_bonanalyse;

                            location.href = response.retour;
                        }

                        var page = $('#action_redirection').val();

                        var btncode = response.btncode;

                        var redirection = page + '/' + numbonanal + '/' + btncode;

                        window.open(redirection, '_blank');
                    }

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    //// POUR LE REFUS DES DEMANDES D'ANALYSES DE L'ASSURE

    $("#valider_refus").click(function(event) {

        event.preventDefault();

        $('#motif_du_refus').hide();

        $('#verif_historique').hide();

        $('#refuser_demande').hide();

        $('#valider_refus').hide();

        $('#valider_demande').hide();

        var base_url = $('#base_url').val();

        $('#choix').val("refuser");

        var valeur = $('#form_save_bondanalyse').serialize();

        var action = $('#action_save_bondanalyse').val();

        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#verif_historique').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();

                var base_url = $('#base_url').val();


                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#verif_historique').show('slow');

                    $('#valider_demande').show('slow');

                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').hide();

                    $('#refuser_demande').hide('slow');

                    $('#motif_du_refus').show('slow');

                    $("#valider_refus").show('slow');


                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#verif_historique').show('slow');

                    $('#valider_demande').show('slow');

                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').hide('slow');

                    $('#refuser_demande').hide('slow');

                    $('#motif_du_refus').show('slow');

                    $("#valider_refus").show('slow');

                    /*var page = $('#action_redirection_refus').val();

                    window.location.href = page ;*/

                    if (response.id_demande) {
                        var base_url = $('#base_url').val();

                        var numero = 'numero';

                        var envoi_sms = 'envoi_sms';

                        window.location.href = base_url + envoi_sms + '/' + numero + '/' + response.id_demande;
                    }

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    //// POUR ANNULER UN BON DE CONSULTATION QUI A ETE ENREGISTRE

    $('#loader_verif_assure').hide();

    $("#annuler_bon").click(function(event) {

        event.preventDefault();

        $('#imprimer_bon').hide();

        $('#loader_verif_assure').show();

        var valeur = $('#form').serialize();

        var action = $('#action_annuler_bon').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#annuler_bon').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();


                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#imprimer_bon').show('slow');

                    $('#loader_verif_assure').hide();


                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#loader_verif_assure').hide();

                    /*$('#imprimer_bon').show('slow');

                    var numero_bon = $('#numbon').val();

                    var page = $('#action_redirect').val();

                    var redirection = page+'/'+numero_bon ;

                    window.open(redirection,'_blank');*/


                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#imprimer_bon').show('slow');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    ////////////////////////////

    //// POUR IMPRIMER UN BON DE CONSULTATION QUI A ETE ENREGISTRE

    //$('#loader_verif_assure').hide();

    $("#imprimer_bon").click(function(event) {

        event.preventDefault();

        $('#imprimer_bon').hide();

        //$('#loader_verif_assure').show();

        var valeur = $('#form').serialize();

        var action = $('#action_imprimer_bon').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#imprimer_bon').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();


                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#imprimer_bon').show('slow');

                    //$('#loader_verif_assure').hide();


                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#imprimer_bon').show('slow');

                    var numero_bon = $('#numbon').val();

                    var page = $('#action_redirect').val();

                    var redirection = page + '/' + numero_bon;

                    window.open(redirection, '_blank');


                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#imprimer_bon').show('slow');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    ////////////////////////////


    //// POUR LA VERIFICATION DU NUMERO DE BON UTILISER EN CONSULTATION

    $('#loader_verif_bon').hide();

    $("#verif_bon").click(function(event) {

        event.preventDefault();

        $('#verif_bon').hide();

        $('#loader_verif_bon').show();

        var valeur = $('#form_verif_bon').serialize();

        var action = $('#action_verif_bon').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#verif_bon_rappele').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();

                if (response.error == true) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#verif_bon_rappele').show('slow');

                    $('#loader_verif_bon').hide();

                    $('#verif_bon').show('slow');

                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#verif_bon').show('slow');

                    $('#loader_verif_bon').hide();

                    $('#etape_infos_assure').hide();

                    $('#etape_verif_bon').hide();

                    $('#numero_bon').val($('#numbon').val());

                    $('#etape_renseignement_bon').show('slow');

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    ////////////////////////////

    $("#autre_code").hide();

    $("#autre_code").click(function(event) {

        event.preventDefault();

        $('#etape_codeaff').show();

        if ($('#prescription_renseigne').val() != '') {
            $('#product_info_table').hide();

            $('#prix_recu').hide();
        }

        $('#new_codeaffection').val(1);

    });


    //// POUR LA VERIFICATION DU NUMERO DE BON POUR AJOUT DE CODES AFFECTIONS

    $('#loader_verif_assure').hide();

    $('#infos_renseignees').hide();

    $("#verif_bon_rappele").click(function(event) {

        event.preventDefault();

        $('#verif_bon_rappele').hide();

        $('#loader_verif_assure').show();

        $("#autre_code").hide();

        var valeur = $('#form_rappel_bon').serialize();

        var action = $('#action_rappel_bon').val();


        $.ajax({

            url: action,

            type: "POST",

            data: valeur,

            dataType: "JSON",

            success: function(response) {

                $('#verif_bon_rappele').show('slow');

                $('#message').html(response.message);

                var mess = $('#message').html();

                if (response.error == true) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#verif_bon_rappele').show('slow');

                    $('#loader_verif_assure').hide();

                    $('#etape_codeaff').hide('slow');

                    $('#infos_renseignees').show('slow');

                    if (response.code_existe) {
                        $("#autre_code").show('slow');

                        $('#numero_bon').val($('#numbon').val());
                    }

                    if (response.data_1) {
                        $('#affection_renseigne').val(response.data_1);
                    }

                    if (response.data_2) {
                        $('#prescription_renseigne').val(response.data_2);
                    }



                } else {

                    if (response.data_3) {
                        $('#ticketmoderateur').val(response.data_3);
                    }

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#numero_bon').val($('#numbon').val());

                    $('#etape_codeaff').show('slow');

                    $('#loader_verif_assure').hide();
                    $('#infos_renseignees').hide();

                }

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });
    });

    /* ##################################################################
      ---------- Recherche de la valeur du B et du Z à appliquer pour les prises en charge faite en bureau direct  ----------
      ################################################################## */

    $('#prestataire_accueil').change(function() {

        var action = $('#action_tarif_garantie').val();

        var codpresta = $('#prestataire_accueil').val();

        var codprod = $('#codprod').val();

        var type_tarif = $('#type_tarif').val();

        // ajax adding data to database

        $.ajax({

            url: action,

            type: "POST",

            data: 'codpresta=' + codpresta + '&codprod=' + codprod + '&type_tarif=' + type_tarif,

            dataType: "JSON",

            success: function(response) {
                $('#dialog').html(response);

                var valeur_b = response.valeur_b;

                var valeur_z = response.valeur_z;

                $('#valeur_b').val(valeur_b);

                $('#valeur_z').val(valeur_z);

            },

            error: function(jqXHR, textStatus, errorThrown) {
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').removeClass('alert alert-close alert-success');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-orange');

                $('#responseDiv').addClass('alert alert-close alert-warning').show();
                //alert(errorThrown);
                $('#message').html(errorThrown);
            }
        });

        /*$('#etape_valide_bon').hide('slow');

        $('#etape_valide_montant').hide('slow');

        $('#etape_valide_montant').show('slow');*/

    });

    /* ##################################################################
      ---------- Fin de la recherche de la valeur du B et du Z à appliquer pour les prises en charge faite en bureau direct  ----------
      ################################################################## */


    $('#prestation').change(function() {

        var action = $('#action_cal_tarif').val();

        var matricule = $('#matricule').val();

        var codeacte = $('#prestation').val();

        var resultat = codeacte.split("|"); // SEPARATION DE LA CONCATENATION

        var codegaran = resultat[0];



        if (codeacte == "") {
            $('#part_sogemad').val('');
            $('#part_adher').val('');
            $('#montant_prestation').val('');

            $('#message').html("Veuillez sélectionner une prestation avant de poursuivre");

            $('#responseDiv').removeClass('alert-close alert-success');

            $('#glyph').removeClass('icon-check');

            $('#glyph').addClass('icon-times');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-red');

            $('#responseDiv').addClass('alert alert-close alert-danger').show();

            $.alert("Veuillez sélectionner une prestation avant de poursuivre.");

            $('#etape_valide_bon').hide('slow');

            $('#etape_valide_montant').hide('slow');

        } else {
            // ajax adding data to database

            $.ajax({

                url: action,

                type: "POST",

                data: 'mat=' + matricule + '&codeacte=' + codeacte + '&codegaran=' + codegaran,

                dataType: "JSON",

                success: function(response) {
                    $('#dialog').html(response);



                    /***********************************************************************************************/

                    if (response.val_codeacteprest) // VALEUR CONCATENE DE LA PRESTATION ET DES MONTANTS
                    {
                        var valeur = response.val_codeacteprest;

                        var res = valeur.split("|"); // SEPARATION DE LA CONCATENATION

                        var codeprestation = res[0];
                        var montant_jour = res[1];
                        var montant_jnf = res[2];
                        var montant_prof = res[3];
                        var forfait = res[5];

                        if ((response.age_sup == 'oui')) {
                            $('#message').html(response.message_sup);

                            $('#responseDiv').removeClass('alert-close alert-success');

                            $('#glyph').removeClass('icon-check');

                            $('#glyph').addClass('icon-times');

                            $('#coulDiv').removeClass('bg-green');

                            $('#coulDiv').addClass('bg-red');

                            $('#responseDiv').addClass('alert alert-close alert-danger').show();

                            $.alert(response.message_sup);

                            $('#etape_valide_bon').hide('slow');

                            $('#etape_valide_montant').hide('slow');

                            montant_jour = 0;
                            montant_jnf = 0;
                            montant_prof = 0;

                        } else {
                            if ((response.filiationAssure != 1) && (response.filiationAssure != 2)) {
                                if ((codeprestation == 'CP') || (codeprestation == 'CCPNSFAM')) {
                                    $('#message').html("La consultation prénatale est réservée seulement à l'adhérente et à la conjointe. Il est donc impossible d\'enregistrer un bon de consultation dans cette spécialité pour cet assuré !");

                                    $('#responseDiv').removeClass('alert-close alert-success');

                                    $('#glyph').removeClass('icon-check');

                                    $('#glyph').addClass('icon-times');

                                    $('#coulDiv').removeClass('bg-green');

                                    $('#coulDiv').addClass('bg-red');

                                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                                    $.alert("La consultation prénatale est réservée seulement à l'adhérente et à la conjointe. Il est donc impossible d\'enregistrer un bon de consultation dans cette spécialité pour cet assuré !");

                                    $('#etape_valide_bon').hide('slow');

                                    $('#etape_valide_montant').hide('slow');

                                    montant_jour = 0;
                                    montant_jnf = 0;
                                    montant_prof = 0;
                                }

                            } else {
                                if (response.sexeAssure == 1) {
                                    if ((codeprestation == 'CONSGYNE') || (codeprestation == 'CP') || (codeprestation == 'CCPNSFAM') || (codeprestation == 'CONSOBST') || (codeprestation == 'OBST')) {
                                        $('#message').html("La consultation que vous avez choisie est réservée seulement aux femmes. Il est donc impossible d\'enregistrer un bon de consultation dans cette spécialité pour cet assuré !");

                                        $('#responseDiv').removeClass('alert-close alert-success');

                                        $('#glyph').removeClass('icon-check');

                                        $('#glyph').addClass('icon-times');

                                        $('#coulDiv').removeClass('bg-green');

                                        $('#coulDiv').addClass('bg-red');

                                        $('#responseDiv').addClass('alert alert-close alert-danger').show();

                                        $.alert("La consultation que vous avez choisie est réservée seulement aux femmes. Il est donc impossible d\'enregistrer un bon de consultation dans cette spécialité pour cet assuré !");

                                        $('#etape_valide_bon').hide('slow');

                                        $('#etape_valide_montant').hide('slow');

                                        montant_jour = 0;
                                        montant_jnf = 0;
                                        montant_prof = 0;
                                    }

                                }

                            }



                        }

                        if (response.code_garantie == '') {
                            if ((response.second_bon == 'oui')) {
                                if ((response.code_garantie == codeprestation)) {
                                    $('#message').html(response.message);

                                    $('#responseDiv').removeClass('alert-close alert-success');

                                    $('#coulDiv').removeClass('bg-green');

                                    $('#glyph').removeClass('icon-check');

                                    $('#glyph').addClass('icon-times');

                                    $('#coulDiv').addClass('bg-red');

                                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                                    $.alert(response.message);

                                    montant_jour = 0;
                                    montant_jnf = 0;
                                    montant_prof = 0;
                                }
                            } else {
                                if (response.message_controle != '') {
                                    $('#message').html(response.message_controle);

                                    $('#responseDiv').removeClass('alert-close alert-success');

                                    $('#coulDiv').removeClass('bg-green');

                                    $('#glyph').removeClass('icon-check');

                                    $('#glyph').addClass('icon-times');

                                    $('#coulDiv').addClass('bg-red');

                                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                                    $.alert(response.message_controle);

                                    montant_jour = 0;
                                    montant_jnf = 0;
                                    montant_prof = 0;

                                }
                                if (response.message_traite != '') {
                                    $('#message').html(response.message_traite);

                                    $('#responseDiv').removeClass('alert-close alert-success');

                                    $('#coulDiv').removeClass('bg-green');

                                    $('#glyph').removeClass('icon-check');

                                    $('#glyph').addClass('icon-times');

                                    $('#coulDiv').addClass('bg-red');

                                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                                    $.alert(response.message_traite);

                                    $('#etape_valide_bon').hide('slow');

                                    $('#etape_valide_montant').hide('slow');

                                    montant_jour = 0;
                                    montant_jnf = 0;
                                    montant_prof = 0;

                                }

                            }

                        } else {
                            if ((response.second_bon == 'oui')) {
                                if ((response.code_garantie == codeprestation)) {
                                    $('#message').html(response.message);

                                    $('#responseDiv').removeClass('alert-close alert-success');

                                    $('#coulDiv').removeClass('bg-green');

                                    $('#glyph').removeClass('icon-check');

                                    $('#glyph').addClass('icon-times');

                                    $('#coulDiv').addClass('bg-red');

                                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                                    $.alert(response.message);

                                    montant_jour = 0;
                                    montant_jnf = 0;
                                    montant_prof = 0;
                                }
                            }
                        }


                        /******************************************************************************************/
                        $('#codeprestation').val(codeprestation); // LE CODE DE LA PRESTATION EN JAVASCRIPT
                        /******************************************************************************************/
                        var tauxpolice = $('#tauxpolAssure').val(); // LE TAUX DE LA POLICE DE L'ASSURE
                        /******************************************************************************************/
                        var radiocoche = $('input[type="radio"]:checked').attr('id');

                        /*if(radiocoche == 'jour')
                      {
                      $('#montant_prestation').val(montant_jour);

                      $('#montant_base_prestation').val(response.montant_base_jour);
                   
                      } 
                      else
                      if(radiocoche == 'jnf')
                      {
                      $('#montant_prestation').val(montant_jnf);

                      $('#montant_base_prestation').val(response.montant_base_jnf);
                      }
                      else
                      if(radiocoche == 'prof')
                      {
                      $('#montant_prestation').val(montant_prof);

                      $('#montant_base_prestation').val(response.montant_base_prof);
                      }
                      else
                      {

                      $('#montant_prestation').val(montant_jour);

                      $('#montant_base_prestation').val(response.montant_base_jour);
                      }*/

                        switch (radiocoche) {
                            case 'jour':
                                $('#montant_prestation').val(montant_jour);

                                $('#montant_base_prestation').val(response.montant_base_jour);
                                break;
                            case 'jnf':
                                $('#montant_prestation').val(montant_jnf);

                                $('#montant_base_prestation').val(response.montant_base_jnf);
                                break;
                            case 'prof':
                                $('#montant_prestation').val(montant_prof);

                                $('#montant_base_prestation').val(response.montant_base_prof);
                                break;

                            default:
                                $('#montant_prestation').val(montant_jour);

                                $('#montant_base_prestation').val(response.montant_base_jour);
                                break;
                        }


                        // CALCUL DES PARTS

                        if (forfait == 0) {
                            if (codeprestation != 'SOI') {
                                var montant_base = $('#montant_base_prestation').val() * 1;

                                if ((response.montant_base_jour != '') || (montant_base != '')) {
                                    var montant_base = $('#montant_base_prestation').val() * 1;
                                    var montant = $('#montant_prestation').val() * 1;

                                    if (montant >= montant_base) {
                                        var partsogem = montant_base * $('#taux').val() / 100;
                                        $('#part_sogemad').val(partsogem * 1);

                                        var partassure = montant - $('#part_sogemad').val() * 1;
                                        $('#part_adher').val(partassure);

                                    } else {

                                        $('#montant_prestation').val(montant_base);
                                        var partsogem = montant_base * $('#taux').val() / 100;
                                        $('#part_sogemad').val(partsogem * 1);

                                        var partassure = montant_base - $('#part_sogemad').val();
                                        $('#part_adher').val(partassure);
                                    }
                                } else {

                                    var montant = $('#montant_prestation').val();
                                    var partsogem = montant * $('#taux').val() / 100;
                                    $('#part_sogemad').val(partsogem * 1);

                                    var partassure = montant - $('#part_sogemad').val() * 1;
                                    $('#part_adher').val(partassure);
                                }

                            } else if (codeprestation == 'SOI') {
                                var montantSoin = prompt("Saisir le montant total des soins", "0");

                                if (montantSoin != null) {
                                    var montant = parseInt(montantSoin);
                                    var partsogem = montant * tauxpolice / 100;
                                    $('#part_sogemad').val(partsogem * 1);
                                    var partassure = montant - $('#part_sogemad').val() * 1;
                                    $('#part_adher').val(partassure);
                                    $('#montant_prestation').val(montant);

                                }

                            }
                        } else if (forfait == 1) {
                            var ticketModerateur = prompt("Saisir le ticket moderateur", "0");

                            if (ticketModerateur != null) {
                                var montantSogemad = $('#montant_prestation').val();
                                //alert(montantSogemad);
                                $('#part_sogemad').val(montantSogemad);
                                //$('#part_sogemad').val(montant_jour);
                                $('#part_adher').val(ticketModerateur);
                                var montSog = parseInt(montantSogemad);
                                var ticketMod = parseInt(ticketModerateur);
                                var MontantTotal = montSog + ticketMod;
                                $('#montant_prestation').val(MontantTotal);
                                $('#section_save').show(80);
                            }else
                            {
                                $('#section_save').hide(80);
                            }

                        }
                    }

                    /***********************************************************************************************/

                },

                error: function(jqXHR, textStatus, errorThrown) {
                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#responseDiv').removeClass('alert alert-close alert-success');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-orange');

                    $('#responseDiv').addClass('alert alert-close alert-warning').show();
                    //alert(errorThrown);
                    $('#message').html(errorThrown);
                }
            });

            $('#etape_valide_bon').hide('slow');

            $('#etape_valide_montant').hide('slow');

            $('#etape_valide_montant').show('slow');

        }





    });





    /*############# DEBUT FONCTIONS POUR LES SOINS DENTAIRES #############################*/
    //AJOUT DANS LA TABLE TEMPORAIRE
    $('#loader_ajout_dent').show();
    $('#libelleDent').hide(500);
    $('#divTraitements').hide(500);
    $('#btnAjoutTemp').hide(500);
    $('#divDesDents').show(500);
    $('#loader_ajout_dent').hide();
    $('#divEnregistrer').hide();
    $('#dentsAjoutees').hide();
    $('#dentsAjouteesTemp').hide();
    $('#afficheDentsCliquables').hide();
    $('#envoyerDemande').hide();

    $("#btnAjoutTemp").click(function(event) {

        event.preventDefault();
        $('#btnAjoutTemp').show(500);
        $('#loader_ajout_dent').hide(500);

        var traitements = $('#traitements').val();
        var nomDent = $('#nomDent').val();
        var codpresta = $('#codpresta').val();
        var matricule = $('#matricule').val();
        var login = $('#login').val();
        var action = $('#action_ajout_temp').val();

        var contactAssure = $('#contactAssure').val();
        var dentiste = $('#dentiste').val();
        if (contactAssure == '') {
            $.alert("Veuillez d'abord renseigner le contact de l'assuré!");
            $("#contactAssure:visible:first").focus();
            return false;
        }
        if (dentiste == '') {
            $.alert("Veuillez d'abord renseigner le nom du dentiste!");
            $("#dentiste:visible:first").focus();
            return false;
        }

        $.ajax({
            type: 'POST',
            url: action,
            data: 'traitements=' + traitements + '&nomDent=' + nomDent + '&codpresta=' + codpresta + '&matricule=' + matricule + '&login=' + login,
            dataType: "JSON",
            success: function(response) {

                if (response.error == true) {
                    $.alert(response.message);
                    return false;
                } else {
                    //$.alert(response.message);
                    $.confirm({
                        title: 'Succès',
                        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">' + response.message + '.<br>Voulez-vous ajouter une autre dent et son traitement?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
                        autoClose: 'Non|10000',
                        buttons: {
                            supprime: {
                                btnClass: 'btn-red',
                                text: 'OUI',
                                action: function() {
                                    $('#traitements').val('');
                                    $('#dentsAjoutees').show(500);
                                    $('#libelleDent').hide(500);
                                    $('#divTraitements').hide(500);
                                    $('#btnAjoutTemp').hide(500);
                                    libelleDent.innerHTML = "";
                                    $('#numDent').val("");
                                    $('#dentsAjoutees').show(500);
                                    //return false;
                                }
                            },
                            Non: function() {


                                event.preventDefault();
                                $('#dentsAjoutees').hide(500);
                                $('#loader_ajout_dent').hide(500);
                                $('#dentsClicables').hide(500);
                                $('#dentsAjouteesTemp').show(500);
                                $('#afficheDentsCliquables').show(500);

                                $('#traitements').val('');
                                $('#libelleDent').hide(500);
                                $('#divTraitements').hide(500);
                                $('#btnAjoutTemp').hide(500);
                                libelleDent.innerHTML = "";
                                $('#numDent').val("");

                                //var tableau = "OUI";
                                var matricule = $('#matricule').val();
                                var action = $('#affiche_dents_ajoutees').val();

                                //alert(traitements);alert(nomDent);alert(codpresta);alert(matricule);alert(action);alert(login);return;
                                $.ajax({
                                    type: 'POST',
                                    url: action,
                                    data: 'matricule=' + matricule,
                                    //dataType: "JSON",
                                    success: function(response) {

                                        $('#dentsAjouteesTemp').html(response);
                                        $('#envoyerDemande').show(500);
                                    },
                                    error: function() { $.alert("Erreur Serveur"); }

                                });
                            }
                        }
                    });

                }

            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    });

    $("#dentsAjoutees").click(function(event) {

        event.preventDefault();
        $('#dentsAjoutees').hide(500);
        $('#loader_ajout_dent').hide(500);
        $('#dentsClicables').hide(500);
        $('#dentsAjouteesTemp').show(500);
        $('#afficheDentsCliquables').show(500);

        $('#traitements').val('');
        $('#libelleDent').hide(500);
        $('#divTraitements').hide(500);
        $('#btnAjoutTemp').hide(500);
        libelleDent.innerHTML = "";
        $('#numDent').val("");

        //var tableau = "OUI";
        var matricule = $('#matricule').val();
        var action = $('#affiche_dents_ajoutees').val();

        //alert(traitements);alert(nomDent);alert(codpresta);alert(matricule);alert(action);alert(login);return;
        $.ajax({
            type: 'POST',
            url: action,
            data: 'matricule=' + matricule,
            //dataType: "JSON",
            success: function(response) {

                $('#dentsAjouteesTemp').html(response);
                $('#envoyerDemande').show(500);
            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    });

    $("#afficheDentsCliquables").click(function(event) {
        event.preventDefault();
        $('#dentsAjoutees').show(500);
        $('#afficheDentsCliquables').hide(500);
        $('#loader_ajout_dent').hide(500);
        $('#dentsClicables').show(500);
        $('#dentsAjouteesTemp').show(500);

        $('#envoyerDemande').hide(500);

        $('#traitements').val('');
        $('#dentsAjouteesTemp').hide(500);
        $('#divTraitements').hide(500);
        $('#btnAjoutTemp').hide(500);
        libelleDent.innerHTML = "";
        $('#numDent').val("");
    });

    $("#envoyerDemande").click(function(event) {

        event.preventDefault();

        var contactAssure = $('#contactAssure').val();
        var dentiste = $('#dentiste').val();
        var matricule = $('#matricule').val();
        var action = $('#actionEnvoyerDemandeDentaire').val();

        if (contactAssure == '') {
            $.alert("Veuillez d'abord renseigner le contact de l'assuré!");
            $("#contactAssure:visible:first").focus();
            return false;
        }
        if (dentiste == '') {
            $.alert("Veuillez d'abord renseigner le nom du dentiste!");
            $("#dentiste:visible:first").focus();
            return false;
        }

        $.ajax({
            type: 'POST',
            url: action,
            data: 'contactAssure=' + contactAssure + '&dentiste=' + dentiste + '&matricule=' + matricule,
            dataType: "JSON",
            success: function(response) {

                if (response.error == true) {
                    $.alert(response.message);
                    return false;
                } else {
                    if (response.succes == 'oui') {
                        $('#etape_infos_assure').hide(500);
                        $('#etape_nom_prestataire').hide(500);
                        $('#etape_nom_dentiste').hide(500);
                        $('#divDesDent').hide(500);
                        $('#divEnregistrer').hide(500);

                        $.alert(response.message);
                        setTimeout(function() {
                            location.href = $('#redirectionFinale').val();
                        }, 15000);
                    }

                }

            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    });

    /*############# FIN FONCTIONS POUR LES SOINS DENTAIRES #############################*/
});

/*############# SUPPRESSION D'UN UTILISATEUR #############################*/
function delete_user(user_name) {

    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer cet utilisateur?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {
                    //VERIFIONS QUE L'UTILISATEUR CONNECTE NE VEUT PAS SUPPRIMER SON COMPTE
                    if (user_name == $('#userConnecte').val()) {
                        $.alert('Désolé, supprimer son propre compte est une action non autorisée.');
                        return;
                    }
                    $('#loader').show(500);
                    $('#divAffichage').hide(500);
                    var action = $('#actionSuppression').val();
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: 'user_name=' + user_name,
                        //dataType: "JSON",
                        success: function(response) {
                            $('#loader').hide(500);
                            $('#divAffichage').show(500);
                            $('#divAffichage').html(response);
                            $('#loader').hide(500);
                            $.alert("L'utilisateur a été supprimé avec succès.");
                        },
                        error: function() { $.alert("Erreur Serveur"); }

                    });
                }
            },
            Non: function() { $.alert('Suppression annulée.'); return; }
        }
    });
}
/*############# FIN SUPPRESSION D'UN UTILISATEUR #############################*/

/*############# SUPPRESSION PAR ID #############################*/
function delete_site(table, id_name, id) {
    //var table=$('#table').val();
    //var identifiant=$('#identifiant').val();

    //alert(table);alert(id_name);alert(id);return;
    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer cet utilisateur?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {
                    $('#loader').show(500);
                    $('#divAffichage').hide(500);
                    var action = $('#actionSuppression').val();
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: 'table=' + table + '&id_name=' + id_name + '&id=' + id,
                        dataType: "JSON",
                        success: function(response) {
                            $('#loader').hide(500);
                            $('#divAffichage').show(500);
                            //$('#divAffichage').html(response);
                            $('#loader').hide(500);
                            var redirection = $('#redirection').val();
                            //$.alert("Le site a été supprimé avec succès.");
                            document.location.href = $('#redirection').val();

                        },
                        error: function() { $.alert("Erreur Serveur"); }

                    });
                }
            },
            Non: function() { $.alert('Suppression annulée.'); return; }
        }
    });
}
/*############# FIN SUPPRESSION PAR ID #############################*/


/*############# SUPPRESSION DU PARAMETRAGE GARANTIE PRODUIT #############################*/
function delete_garantieprod(codprod) {

    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer ce parametrage ? <hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {

                btnClass: 'btn-red',
                text: 'OUI',

                action: function() {

                    var action = $('#action_suppression').val();
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: 'codprod=' + codprod,
                        dataType: "JSON",
                        success: function(response) {

                            $('#message').html(response.message);

                            if (response.error) {
                                $('#responseDiv').removeClass('alert-close alert-success');

                                $('#coulDiv').removeClass('bg-green');

                                $('#coulDiv').addClass('bg-red');

                                $('#responseDiv').addClass('alert alert-close alert-danger').show();
                            } else {

                                $('#responseDiv').removeClass('alert alert-close alert-danger');

                                $('#coulDiv').removeClass('bg-red');

                                $('#coulDiv').addClass('bg-green');

                                $('#responseDiv').addClass('alert alert-close alert-success').show();

                                //$('#form_police')[0].reset();

                                var etape = $('#etape_garantieproduit').val();

                                var page = $('#etape_action').val();

                                var redirection = page + '/' + etape + '/' + response.produit;

                                location.href = redirection;

                            }
                        },
                        error: function() { $.alert("Erreur Serveur"); }

                    });
                }
            },
            Non: function() { $.alert('Suppression annulée.'); return; }
        }
    });
}

/*############# SUPPRESSION DU PARAMETRAGE GARANTIE PRODUIT #############################*/
function delete_avenant(codprod) {

    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer cet avenant ? <hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {

                btnClass: 'btn-red',
                text: 'OUI',

                action: function() {

                    var action = $('#action_supp_avenant').val();
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: 'codprod=' + codprod,
                        dataType: "JSON",
                        success: function(response) {

                            $('#message').html(response.message);

                            if (response.error) {
                                $('#responseDiv').removeClass('alert-close alert-success');

                                $('#coulDiv').removeClass('bg-green');

                                $('#coulDiv').addClass('bg-red');

                                $('#responseDiv').addClass('alert alert-close alert-danger').show();
                            } else {

                                $('#responseDiv').removeClass('alert alert-close alert-danger');

                                $('#coulDiv').removeClass('bg-red');

                                $('#coulDiv').addClass('bg-green');

                                $('#responseDiv').addClass('alert alert-close alert-success').show();

                                //$('#form_police')[0].reset();

                                var etape = $('#etape_avenant').val();

                                var page = $('#etape_action').val();

                                var redirection = page + '/' + etape + '/' + response.produit;

                                location.href = redirection;

                            }
                        },
                        error: function() { $.alert("Erreur Serveur"); }

                    });
                }
            },
            Non: function() { $.alert('Suppression annulée.'); return; }
        }
    });
}
/*############# FIN SUPPRESSION DU PARAMETRAGE GARANTIE PRODUIT #############################*/

//CONFIRMATION DE SUPPRESSION DE SOINS DENTAIRE AJOUTES TEMPORAIREMENT
function confirmSupprime(ID) {
    var action = $('#suppression_dent_temp').val();
    var matricule = $('#matricule').val();
    var ActionUser = 'SUPPRIMER';
    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer cet ajout?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {

                    $.ajax({
                        type: "POST",
                        url: action,
                        data: 'ID=' + ID + "&matricule=" + matricule,
                        //dataType: "JSON",
                        success: function(response) {
                            $('#dentsAjouteesTemp').html(response);
                            $.alert('La ligne a été supprimée avec succès.');

                        },
                        error: function() { $.alert("Erreur Serveur"); }
                    });
                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });
};

function confirmSupprimeMedics(ID) {
    var action = $('#action_suppr_medics_patho_declar').val();
    var matricule = $('#matricule').val();
    var ActionUser = 'SUPPRIMER';
    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer ce produit ?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {

                    $.ajax({
                        type: "POST",
                        url: action,
                        data: 'ID=' + ID,
                        //dataType: "JSON",
                        success: function(response) {
                            $('#dentsAjouteesTemp').html(response);
                            $.alert("La ligne a été supprimée avec succès. Elle disparaîtra à l'actualisation de la page.");

                        },
                        error: function() { $.alert("Erreur Serveur"); }
                    });
                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });
};

$('#loader_supprime_detail_dentaire').hide();

function confirmSupprimeDetailDentaire(ID) {
    var action = $('#suppression_detail_dentaire').val();
    var matricule = $('#matricule').val();
    var ActionUser = 'SUPPRIMER';
    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer cette ligne?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {
                    $('#traiterlademande').hide(500);
                    $('#loader_supprime_detail_dentaire').show(500);
                    $.ajax({
                        type: "POST",
                        url: action,
                        data: 'ID=' + ID + "&matricule=" + matricule,
                        //dataType: "JSON",
                        success: function(response) {
                            //$('#dentsAjouteesTemp').show(500);
                            $('#retourDetailsDents').html(response);
                            $('#traiterlademande').show(500);
                            $('#loader_supprime_detail_dentaire').hide(500);
                            //$('#dentsAjouteesTemp1').hide(500);
                            $.alert('La ligne a été supprimée avec succès.');

                        },
                        error: function() { $.alert("Erreur Serveur"); }
                    });
                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });
};
/*############# DEBUT DES FONTIONS POUR LES DENTS CLICABLES #############################*/

//DESELECTIONNER UNE DENT
function DESELECTIONNER() {
    var contactAssure = $('#contactAssure').val();
    var dentiste = $('#dentiste').val();
    if (contactAssure == '') {
        $.alert("Veuillez d'abord renseigner le contact de l'assuré!");
        $("#contactAssure:visible:first").focus();
        //$('#contactAssure').focus();
        return false;
    }
    if (dentiste == '') {
        $.alert("Veuillez d'abord renseigner le nom du dentiste!");
        $("#dentiste:visible:first").focus();
        return false;
    }
    $('#traitements').val('');
    $('#libelleDent').hide(500);
    $('#divTraitements').hide(500);
    $('#btnAjoutTemp').hide(500);
    libelleDent.innerHTML = "";
    $('#numDent').val("");
}
//LOSQU'UNE DENT EST SELECTIONNEE
function DENT_SELECTED(num_dent) {
    var contactAssure = $('#contactAssure').val();
    var dentiste = $('#dentiste').val();
    if (contactAssure == '') {
        $.alert("Veuillez d'abord renseigner le contact de l'assuré!");
        $("#contactAssure:visible:first").focus();
        return false;
    }
    if (dentiste == '') {
        $.alert("Veuillez d'abord renseigner le nom du dentiste!");
        $("#dentiste:visible:first").focus();
        return false;
    }
    $('#traitements').val('');
    $('#libelleDent').hide(500);
    $('#libelleDent').show(500);
    $('#divTraitements').hide(500);
    $('#divTraitements').show(500);
    $('#btnAjoutTemp').hide(500);
    $('#btnAjoutTemp').show(500);
    libelleDent.innerHTML = num_dent;
    $('#nomDent').val(num_dent);
}
/*############# FIN DES FONTIONS POUR LES DENTS CLICABLES #############################*/

//*###########*   ACTIONS JQUERY SUR LA PAGE DE FACTURATION ########################//////////////////

$('#sendcodepc').click(function() {

    var action = $('#action_codeval').val();
    var base_url = $('#base_url').val();
    var codeval = $('#codeval').val();
    var numpch = $('#numpch').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'codeval=' + codeval + '&numpch=' + numpch,
        dataType: "JSON",
        success: function(response) {

            $('#message').html(response.message);

            if (response.error == true) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();



            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();
                if ((response.debut == 'RAD') || (response.debut == 'ANA')) {
                    var action_imprime = 'analyse_radio/print_bondanalyse/';
                } else {
                    var action_imprime = 'hospit_maternite_bd/print_hospit/';
                }

                window.open(base_url + action_imprime + numpch, '_blank');

                setTimeout(function() {
                    window.location.replace(base_url + 'visualisation_demandes/');
                }, 30000);
            }

            setTimeout(function() { $('#responseDiv').hide(250); }, 4500);

        },
        error: function() { alert("Erreur Serveur"); }

    });

});


$('#btnSearchFact').click(function() {

    var action = $('#action_annul_fact').val();
    var codpresta = $('#codpresta').val();

    $('#afficher_facturation').hide(400);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'codpresta=' + codpresta,
        success: function(response) {


            $('#afficher_facturation').html(response);
            $('#afficher_facturation').show(400);



        },
        error: function() { alert("Erreur Serveur"); }

    });

});


function messageSUP(numbon) {

    var action = $('#action_message').val();
    //var codpresta =  $('#codpresta').val();
    $.ajax({
        type: 'POST',
        url: action,
        data: 'numbon=' + numbon,
        dataType: "JSON",
        success: function(response) {

            $('#message').html(response.message);

            if (response.error == true) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();



            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();



            }
            setTimeout(function() {
                $('#responseDiv').hide(250);
            }, 5000);

        },
        error: function() { alert("Erreur Serveur"); }

    });

}

function charger_detail(numbon) {

    var action = $('#action_detail').val();
    var codpresta = $('#codpresta').val();


    $.ajax({
        type: 'POST',
        url: action,
        data: 'codpresta=' + codpresta + '&numbon=' + numbon,

        success: function(response) {

            $('#details').html(response);
            $('#chargeloader').hide();
        },
        error: function() { alert("Erreur Serveur"); }

    });

}
var periode = $('#periode').val();
if (periode) {
    var numbon = 0;
    charger_detail(numbon);

}

function supprimerdetail(numbon) {


    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez vous retirer ce bon  du point mensuel ???<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {


                    charger_detail(numbon);
                    $.alert('Bon retiré avec succès')
                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });




}
//////// <strong>FIN DES ACTIONS JQUERY SUR LA PAGE DE FACTURATION</strong> ***********************///

//envoi de code de validation SMS
$("#sendsms").click(function() {

    var action = $('#action_sms_send').val();
    var action_retour = $('#action_retour').val();
    var sms = $("#sms").val();
    var tel = $("#tel").val();
    var tel_agent = $("#tel_agent").val();
    if ((sms) && (tel)) {

        $.ajax({
            type: 'POST',
            url: action,
            data: 'sms=' + sms + '&tel=' + tel + '&tel_agent=' + tel_agent,
            dataType: "JSON",
            success: function(response) {

                $('#message').html(response.message);

                if (response.error == true) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');





                } else {

                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    window.location.href = "#page-header";

                    $('.smsenvoye').hide(350);


                }
                setTimeout(function() {
                    $('#responseDiv').hide(250);
                }, 5000);
            },
            error: function() { $.alert("Impossible d'envoyer le message, veuillez verifier le compte SMS choisi pour cette action. "); }

        });

    }
});


///// creation et enregistrement des comptes SMS ********************


function AfficherJourFerie() {

    var action = $('#action_liste_ferie').val();
    $("#tferie").hide(300);
    //$('#chargeloader').show(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: '',
        success: function(response) {
            $('#tferie').html(response);
            $('#tferie').show(300);
        },
        error: function() { alert("Erreur Serveur"); }

    });
}

$("#BTNferie").click(function() {

    var action = $('#action_ajout_ferie').val();
    var jferie = $('#jferie').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'jferie=' + jferie,
        dataType: "JSON",
        success: function(response) {
            $('#message').html(response.message);

            if (response.error == true) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');


            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                // responseDiv1

            }
            setTimeout(function() {
                $('#responseDiv').hide(250);
            }, 5000);

        },
        error: function() { alert("Erreur Serveur"); }

    });

    AfficherJourFerie();

});


$("#agent1").change(function() {
    $("#num1").val($("#agent1").val());
    var num1 = $("#num1").val();
    var num2 = $("#num2").val();
    if ((num1 == num2) && (num1 != '') && (num1 != '')) {
        $.alert("Vous ne pouvez pas choisir 2 fois la meme personne !");
        $("#num1").val('');
        $("#agent1").val('')
    }

});
$("#agent2").change(function() {

    $("#num2").val($("#agent2").val());
    var num1 = $("#num1").val();
    var num2 = $("#num2").val();
    if ((num1 == num2) && (num1 != '') && (num1 != '')) {
        $.alert("Vous ne pouvez pas choisir 2 fois la meme personne !");
        $("#num2").val('');
        $("#agent2").val('')
    }


});


$("#BTNcible").click(function() {

    var action = $('#action_ajout_cible').val();
    var cible = $('#cible').val();
    var debut = $('#debut').val();
    var fin = $('#fin').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'cible=' + cible + '&debut=' + debut + '&fin=' + fin,
        dataType: "JSON",
        success: function(response) {
            $('#message').html(response.message);


            if (response.error == true) {
                $('#responseDiv').show();
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');


            } else {
                $('#responseDiv').show();
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                // responseDiv1

            }
            setTimeout(function() {
                $('#responseDiv').hide(250);
            }, 5000);

        },
        error: function() { alert("Erreur Serveur"); }

    });

    //AfficherJourFerie();

});


$("#BTNagent").click(function() {

    var action = $('#action_change_surveillant').val();
    var num1 = $('#num1').val();
    var num2 = $('#num2').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'num1=' + num1 + '&num2=' + num2,
        dataType: "JSON",
        success: function(response) {
            $('#message').html(response.message);


            if (response.error == true) {
                $('#responseDiv').show();
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');


            } else {
                $('#responseDiv').show();
                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                // responseDiv1

            }
            setTimeout(function() {
                $('#responseDiv').hide(250);
            }, 5000);

        },
        error: function() { alert("Erreur Serveur"); }

    });

    //AfficherJourFerie();

});



function AfficherListeComptes() {

    var action = $('#action_liste').val();
    $("#tableauliste").hide(300);
    //$('#chargeloader').show(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: '',
        success: function(response) {
            $('#tableauliste').html(response);
            $('#tableauliste').show(300);
        },
        error: function() { alert("Erreur Serveur"); }

    });
}


//$("#compte_a_changer").change(function(){
function ChangerCompteSMS(val) {


    var action = $('#action_change_compte').val();
    var compte = val;

    $.ajax({
        type: 'POST',
        url: action,
        data: 'compte=' + compte,
        dataType: "JSON",
        success: function(response) {

            $('#message1').html(response.message);
            $('#responseDiv1').show();
            if (response.error == true) {
                $('#responseDiv1').removeClass('alert-close alert-success');

                $('#responseDiv1').addClass('alert alert-close alert-danger').show();

                $('#coulDiv1').removeClass('bg-green');

                $('#coulDiv1').addClass('bg-red');


            } else {

                $('#responseDiv1').removeClass('alert alert-close alert-danger');

                $('#responseDiv1').addClass('alert alert-close alert-success').show();

                $('#coulDiv1').removeClass('bg-red');

                $('#coulDiv1').addClass('bg-green');



            }
            setTimeout(function() {
                $('#responseDiv1').hide(250);
            }, 5000);

        },
        error: function() { alert("Erreur Serveur"); }

    });



}


$("#ajoutercompte").click(function() {

    var action = $('#action_ajout').val();
    var nomcompte = $('#nomcompte').val();
    var fournisseur = $('#fournisseur').val();
    var idsender = $('#idsender').val();
    var numero = $('#numero').val();
    var login = $('#login').val();
    var password = $('#password').val();
    var url = $('#url').val();
    var choix = $('#choix').val();
    var idmod = $('#idmod').val();
    //$("#tableauliste").hide(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'nomcompte=' + nomcompte + '&fournisseur=' + fournisseur + '&idsender=' + idsender + '&numero=' + numero + '&password=' + password + '&login=' + login + '&url=' + url + '&choix=' + choix + '&idmod=' + idmod,
        dataType: "JSON",
        success: function(response) {
            $('#message').html(response.message);

            if (response.error == true) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');


            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');



            }
            setTimeout(function() {
                $('#responseDiv').hide(250);
            }, 5000);

        },
        error: function() { alert("Erreur Serveur"); }

    });

    AfficherListeComptes();

});





////////////// ACTIONS DE VISUALISATION DES DEMANDES /////////////////////////////////////////

function show_suite(id) {
    $('.suite').hide(200);
    $('#suite_' + id).show(300);
}


function afficherPCSNPC(id) {

    var action = $('#action_detail').val();
    var numsearch = $("#numsearch").val();
    var typedemande = $('#typedemande').val();

    $("#afficheSelected").hide(300);
    $('#chargeloader').show(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'typedemande=' + typedemande + '&id=' + id + '&numsearch=' + numsearch,
        success: function(response) {

            $('#afficheSelected').html(response);
            $('#afficheSelected').show(300);
            //$('#btnval').show(500);
            $('#chargeloader').hide(300);
            if (id) {
                messageSUP(id);
            }

        },
        error: function() { alert("Erreur Serveur"); }

    });
}

function afficherPCSDATE(id) {

    var action = $('#action_detail').val();
    var datedeb = $('#datedeb').val();
    var datefin = $('#datefin').val();
    var typedemande = $('#typedemande').val();

    $("#afficheSelected").hide(300);
    $('#chargeloader').show(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'typedemande=' + typedemande + '&id=' + id + '&datedeb=' + datedeb + '&datefin=' + datefin,
        success: function(response) {

            $('#afficheSelected').html(response);
            $('#afficheSelected').show(300);
            //$('#btnval').show(500);
            $('#chargeloader').hide(300);
            if (id) {
                messageSUP(id);
            }

        },
        error: function() { alert("Erreur Serveur"); }

    });
}

function afficherPCS(id) {

    var action = $('#action_detail').val();
    var critere = $("#critere").val();
    var typedemande = $('#typedemande').val();

    $("#afficheSelected").hide(300);
    $('#chargeloader').show(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'typedemande=' + typedemande + '&id=' + id + '&critere=' + critere,
        success: function(response) {

            $('#afficheSelected').html(response);
            $('#afficheSelected').show(300);
            //$('#btnval').show(500);
            $('#chargeloader').hide(300);
            if (id) {
                messageSUP(id);
            }

        },
        error: function() { alert("Erreur Serveur"); }

    });
}

function afficherPC(id) {

    var action = $('#action_detail').val();
    var typedemande = $('#typedemande').val();

    $("#afficheSelected").hide(300);
    $('#chargeloader').show(300);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'typedemande=' + typedemande + '&id=' + id,
        success: function(response) {

            $('#afficheSelected').html(response);
            $('#afficheSelected').show(300);
            //$('#btnval').show(500);
            $('#chargeloader').hide(300);
            if (id) {
                messageSUP(id);
            }

        },
        error: function() { alert("Erreur Serveur"); }

    });
}

function suppimerProd(id, i, nomprod) {


    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez vous supprimer ' + nomprod + ' ???<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {


                    var action = $('#action_sup_prod').val();
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: 'id=' + id,
                        dataType: "JSON",
                        success: function(response) {
                            $('#message').html(nomprod + ' ' + response.message);
                            $('#line_' + i).hide(180);
                            $('#responseDiv').removeClass('alert alert-close alert-danger');
                            $('#coulDiv').removeClass('bg-red');
                            $('#coulDiv').addClass('bg-green');
                            $('#responseDiv').addClass('alert alert-close alert-success').show();


                        },
                        error: function() { alert("Erreur Serveur"); }

                    });


                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });

}

function suppimerPC(id) {


    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez vous supprimer cette prise en charge ???<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {

                    afficherPCS(id); //changer
                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });

}

$("#typedemande").change(function() {

    var presta = $("#presta-co").val();
    //$.alert(presta);
    //if (presta!='1'){
    //var id ='';	
    //afficherPCS(id);
    //liste_demandes
    //}else{
    var critere = $("#critere").val();
    if ((critere == 1) || (critere == 2)) {
        var id = '';
        afficherPCS(id); //changer 
    } else if (critere == 3) {
        var datedeb = $('#datedeb').val();
        var datefin = $('#datefin').val();
        if ((datedeb) && (datefin)) {
            var id = '';
            afficherPCSDATE(id);
        } else {
            $.alert('Veuillez renseigner la période pour réduire le temps de chargement des prises en charge...');
        }
    } else {
        $.alert('Veuillez choisir une option dans la liste à coté pour réduire le temps de chargement des prises en charge...');
        $('#afficheSelected').hide(50);
        $('.suite').hide();
        $('#critereP').hide();
        $('#critere').val('');
        $('#critereP').show(200);
    }

    //}

});

$("#critere").change(function() {
    $('#afficheSelected').hide(50);
    $('.suite').hide(100);
    var critere = $("#critere").val();
    if ((critere == 1) || (critere == 2)) {
        var id = '';
        afficherPCS(id); //changer 
        //liste_demandes	
    } else {
        show_suite(critere);
    }
});

$("#search1").click(function() {

    var datedeb = $('#datedeb').val();
    var datefin = $('#datefin').val();
    if ((datedeb) && (datefin)) {
        var id = '';
        afficherPCSDATE(id);
    } else {
        $.alert('Veuillez renseigner la période pour réduire le temps de chargement des prises en charge...');
    }
});

$("#search2").click(function() {

    var numsearch = $('#numsearch').val();
    if (numsearch) {
        var id = '';
        afficherPCSNPC(id);
    } else {
        $.alert('Veuillez renseigner le numéro de la prise en charge à rechercher...');
    }
});

//// AFFICHAGE DE L'ETAPE NATURE PRISE EN CHARGE

function verif_number() {

    var contact_patient = $('#contact_patient').val();
    if (contact_patient == '') {
        $.alert("Veuillez d'abord renseigner le contact de l'assuré!");
        return false;
    } else if (contact_patient.length == 10) {
        $('#nature_pch').hide('slow');

        $('#nature_pch').hide('slow');

        $('#nature_pch').show('slow');
    } else {
        $.alert("Veuillez renseigner un contact correct (10 caractères)!");
        return false;
    }
}


/**kima**/
//// AFFICHAGE DE L'ETAPE TYPE DE PRISE EN CHARGE
$('.nature_pch').click(function() {

    $('#nature_pch').find('input').each(function() {

        if ($(this).is(':radio')) {
            if ($(this).is(':checked')) {
                $('#type_pch').hide('slow');

                $('#type_pch').show('slow');

                $('#nature_prischar').val($(this).val());

                if ($(this).val() != 'hospitalisation') {
                    $('.prolongation').hide('slow');
                } else {
                    $('.prolongation').show('slow');
                }
            }
        }

    });




});

//// AFFICHAGE DE L'ETAPE DU SERVICE D'ACCEUIL
$('.type_pch').click(function() {

    var matricule = $('#matricule').val();

    var action = $('#verif_action').val();

    if ($('#nature_prischar').val() == 'hospitalisation') {
        if ($('#initiale').is(':checked')) {

            $.ajax({

                url: action,

                type: "POST",

                data: 'id=' + matricule,

                dataType: "JSON",

                success: function(response) {
                    if ((response != 0) && (response != 4)) {
                        if (response == 3) {
                            $.alert('Une demande d\'hospitalisation a déjà été validée pour ce patient, celle ci est considérée comme une prolongation. Veuillez donc cocher prologation avant de poursuivre');

                            $('#initiale').removeAttr('checked');
                            $('#etape_service').hide('slow');
                        }

                        if (response == 1) {
                            $.alert('Une demande d\'hospitalisation est déjà en attente pour ce patient. Impossible donc de soumettre une autre demande d\'hospitalistaion.');

                            $('#initiale').removeAttr('checked');
                            $('#prolongation').removeAttr('checked');
                            $('#hospitalisation').removeAttr('checked');
                            $('#etape_service').hide('slow');
                            $('#type_pch').hide('slow');
                        }

                        if (response == 2) {
                            $.alert('Une demande d\'hospitalisation a déjà été validée pour ce patient. Il n\'existe aucune trace de cette demande validée. Veuillez contacter SOGEMAD.');

                            $('#initiale').removeAttr('checked');
                            $('#prolongation').removeAttr('checked');
                            $('#hospitalisation').removeAttr('checked');
                            $('#etape_service').hide('slow');
                            $('#type_pch').hide('slow');
                        }

                    } else {

                        $('#etape_service').show('slow');
                    }
                },

                error: function(jqXHR, textStatus, errorThrown) {
                    $.alert('errorThrown');
                }
            });

        }

        if ($('#prolongation').is(':checked')) {
            $.ajax({

                url: action,

                type: "POST",

                data: 'id=' + matricule,

                dataType: "JSON",

                success: function(response) {

                    if (response != 3) {
                        if ((response == 0) || (response == 4)) {
                            $.alert('La dernière demande d\'hospitalisation validée pour ce patient a dépassée plus de 4 jours, celle ci est considérée comme une nouvelle demande. Veuillez donc cocher initiale avant de poursuivre');

                            $('#prologation').removeAttr('checked');
                            $('#etape_service').hide('slow');
                        }

                        if (response == 1) {
                            $.alert('Une demande d\'hospitalisation est déjà en attente pour ce patient. Impossible donc de soumettre une autre demande d\'hospitalistaion.');

                            $('#initiale').removeAttr('checked');
                            $('#prolongation').removeAttr('checked');
                            $('#hospitalisation').removeAttr('checked');
                            $('#etape_service').hide('slow');
                            $('#type_pch').hide('slow');
                        }

                        if (response == 2) {
                            $.alert('Une demande d\'hospitalisation a déjà été validée pour ce patient. Il n\'existe aucune trace de cette demande validée. Veuillez contacter SOGEMAD.');

                            $('#initiale').removeAttr('checked');
                            $('#prolongation').removeAttr('checked');
                            $('#hospitalisation').removeAttr('checked');
                            $('#etape_service').hide('slow');
                            $('#type_pch').hide('slow');
                        }

                    } else {

                        $('#etape_service').show('slow');
                    }
                },

                error: function(jqXHR, textStatus, errorThrown) {
                    $.alert('errorThrown');
                }
            });
        }
    } else {

        $('#etape_service').show('slow');
    }


});

/**kima**/

//// AFFICHAGE DE L'ETAPE DE RENSEIGNEMENT CLINIQUE

function verif_service() {

    var service = $('#service').val();
    if (service == '') {
        alert("Veuillez d'abord renseigner le service d'acceuil!");
        return false;
    } else {
        $('#etape_renseignement1').hide('slow');

        $('#etape_renseignement1').hide('slow');

        $('#etape_renseignement1').show('slow');
    }

}

//// AFFICHAGE DE L'ETAPE DE MEDECIN

function verif_rc() {

    var renseignement = $('#renseignement').val();
    if (renseignement == '') {
        alert("Veuillez d'abord renseigner les renseignements cliniques!");
        return false;
    } else {
        $('#sejour').hide('slow');

        $('#sejour').hide('slow');

        $('#sejour').show('slow');
    }

}

//// AFFICHAGE DE L'ETAPE DE VALIDATION DE L'ENVOIE DE LA DEMANDE

function verif_sejour() {

    var sejour = $('#sejour1').val();
    if (sejour == '') {
        alert("Veuillez d'abord renseigner le nombre de jour!");
        return false;
    } else {
        $('#etape_med').hide('slow');

        $('#etape_med').hide('slow');

        $('#etape_med').show('slow');
    }

}
//// AFFICHAGE DE L'ETAPE DE VALIDATION DE L'ENVOIE DE LA DEMANDE

function verif_med() {

    var med = $('#medecin').val();
    if (med == '') {
        alert("Veuillez d'abord renseigner le nom du medecin traitant!");
        return false;
    } else {
        $('#etape_envoi_demande').hide('slow');

        $('#etape_envoi_demande').hide('slow');

        $('#etape_envoi_demande').show('slow');
    }

}

$('#verif_historique1').click(function() {
    $('#nature_pch').hide('slow');

    $('#nature_pch').hide('slow');

    $('#nature_pch').show('slow');

});

//// POUR LA VERIFICATION DE L'HISTORIQUE DES BONS D'ANALYSES DE L'ASSURE

$("#verif_historique1").click(function(event) {

    event.preventDefault();

    $('#motif_du_refus1').hide();

    $('#verif_historique1').hide();

    var valeur = $('#form_verif_historique1').serialize();

    var action = $('#action_verif_historique1').val();


    $.ajax({

        url: action,

        type: "POST",

        data: valeur,

        dataType: "JSON",

        success: function(response) {

            $('#verif_historique1').show('slow');

            $('#message').html(response.message);

            var mess = $('#message').html();

            $('#valider_demande_hospit').show('slow');

            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#verif_historique').show('slow');

                if (response.error === false) {
                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').show('slow');

                    $('#refuser_demande').show('slow');



                }
            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#verif_historique').show('slow');

                if (response.error === false) {
                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').show('slow');

                    $('#refuser_demande').show('slow');
                }

                if (response.redirect) {

                    var matricule = $('#matricule1').val();

                    var date_debut = $('#date_debut').val();

                    var date_fin = $('#date_fin').val();

                    var page = $('#action_redirect').val();

                    var redirection = page + '/' + matricule + '/' + date_debut + '/' + date_fin;

                    window.open(redirection, '_blank');
                }

            }

        },

        error: function(jqXHR, textStatus, errorThrown) {

            $('#responseDiv').removeClass('alert alert-close alert-danger');

            $('#responseDiv').removeClass('alert alert-close alert-success');

            $('#coulDiv').removeClass('bg-red');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-orange');

            $('#responseDiv').addClass('alert alert-close alert-warning').show();
            //$.alert('errorThrown');
            $('#message').html(errorThrown);
        }
    });
});

//// POUR LA VERIFICATION DE L'HISTORIQUE DES BONS D'ANALYSES DE L'ASSURE

$("#executer").click(function(event) {

    event.preventDefault();

    var action = $('#action_etat').val();


    $.ajax({

        url: action,

        type: "POST",

        data: valeur,

        dataType: "JSON",

        success: function(response) {


            var mess = $('#message').html();

            $('#valider_demande_hospit').show('slow');

            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#verif_historique').show('slow');

                if (response.error === false) {
                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').show('slow');

                    $('#refuser_demande').show('slow');



                }
            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#verif_historique').show('slow');



                window.open(action, '_blank');


            }

        },

        error: function(jqXHR, textStatus, errorThrown) {

            $('#responseDiv').removeClass('alert alert-close alert-danger');

            $('#responseDiv').removeClass('alert alert-close alert-success');

            $('#coulDiv').removeClass('bg-red');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-orange');

            $('#responseDiv').addClass('alert alert-close alert-warning').show();
            //$.alert('errorThrown');
            $('#message').html(errorThrown);
        }
    });
});
//****************  FIN FIN FIN FIN  ***********************************************////
//// POUR LA VERIFICATION DE CARTES EDITEES

$("#visualiser").click(function(event) {

    event.preventDefault();

    $('#motif_du_refus').hide();

    $('#verif_historique').hide();

    $('#motif_refus').val('');

    $('#valider_refus').hide();

    var valeur = $('#form_carte_edite').serialize();

    var action = $('#action_verif').val();


    $.ajax({

        url: action,

        type: "POST",

        data: valeur,

        dataType: "JSON",

        success: function(response) {

            $('#verif_historique').show('slow');

            $('#message').html(response.message);

            var mess = $('#message').html();


            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();

                $('#verif_historique').show('slow');

                if (response.error === false) {
                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').show('slow');

                    $('#refuser_demande').show('slow');
                }
            } else {

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                $('#verif_historique').show('slow');
                var date_debut = $('#date_debut').val();

                var date_fin = $('#date_fin').val();

                var page = $('#action_redirect').val();

                var redirection = page + '/' + matricule + '/' + date_debut + '/' + date_fin;

                window.open(redirection, '_blank');

                if (response.error === false) {
                    $('#ensemble_des_boutons').show('slow');

                    $('#valider_demande').show('slow');

                    $('#refuser_demande').show('slow');
                }

                if (response.redirect) {

                    var date_debut = $('#date_debut').val();

                    var date_fin = $('#date_fin').val();

                    var page = $('#action_redirect').val();

                    var redirection = page + '/' + matricule + '/' + date_debut + '/' + date_fin;

                    window.open(redirection, '_blank');
                }

            }

        },

        error: function(jqXHR, textStatus, errorThrown) {

            $('#responseDiv').removeClass('alert alert-close alert-danger');

            $('#responseDiv').removeClass('alert alert-close alert-success');

            $('#coulDiv').removeClass('bg-red');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-orange');

            $('#responseDiv').addClass('alert alert-close alert-warning').show();
            //alert(errorThrown);
            $('#message').html(errorThrown);
        }
    });
});
//****************  FIN FIN FIN FIN  ***********************************************////




////////   FONCTION AJAX ET JS DE TRAITEMENT DE DEMANDES EN LIGNE ///////////////


function change(id) {
    if (id == 1) { var classe = 'btn-danger' }
    if (id == 2) { var classe = 'btn-primary' }
    if (id == 3) { var classe = 'btn-warning' }
    if (id == 4) { var classe = 'btn-info' }
    $(".tile-box").removeClass("btn-primary").addClass("btn-default");
    $("." + id).removeClass("btn-default").addClass(classe);
}

var identifiant = document.getElementById("first");

if (identifiant) {
    setTimeout(function() { document.getElementById("first").click();
        startTimerCheck1(700); }, 700);
}



var interval;

function countdown() {
    var counter = 60;

    interval = setInterval(function() {
        counter--;
        if (counter >= 0) {
            span = document.getElementById("myP");
            span.innerHTML = counter;
        }
        if (counter === 0) {
            clearInterval(counter);
            var id = $('#name_fonction').val();
            Refresh_show(id);
        }

    }, 1000);

}

function Refresh_show(id) {

    if (id == 1) { var typedemande = 'H|E' }
    if (id == 2) { var typedemande = 'A|E' }
    if (id == 3) { var typedemande = 'D|E' }
    if (id == 4) { var typedemande = 'O|E' }
    $('#name_fonction').val(id);
    var action = $('#affiche_online').val();
    $("#afficheSelected").hide(200);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'typedemande=' + typedemande + '&id=',
        success: function(response) {
            $('#afficheSelected').html(response);
            $('#afficheSelected').show(300);
            clearInterval(interval);
            startTimer();
        },
        error: function() { document.getElementById("first").click(); }
    });



}

function Visualisation_online(id) {
    Refresh_show(id);
}

var chrono;

function startTimer() {
    countdown();
}

function testAnim(mouvement, id) {
    $('#' + id).removeClass().addClass(mouvement + ' animated tile-content').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function() {
        $(this).removeClass(mouvement + ' animated');
    });
};

function startTimerCheck1(t) {
    setTimeout(function() {


        var action = $('#action_nbre_online').val();
        $.ajax({
            type: 'POST',
            url: action,
            data: '',
            dataType: "JSON",
            success: function(response) {

                var n1 = response.nbrehospit;
                var n2 = response.nbreanalyse;
                var n3 = response.nbredentaire;
                var n4 = response.nbreoptique;

                testAnim('zoomOut', 'n1');
                $("#n1").html(n1);
                testAnim('zoomIn', 'n1');
                testAnim('tada', 'n1');
                startTimerCheck2(n2, n3, n4);

            },
            error: function() { document.getElementById("first").click(); }
        });

    }, t);
}

function startTimerCheck2(n2, n3, n4) {
    setTimeout(function() {

        testAnim('zoomOut', 'n2');
        $("#n2").html(n2);
        testAnim('zoomIn', 'n2');
        testAnim('tada', 'n2');
        startTimerCheck3(n3, n4);
    }, 400);
}

function startTimerCheck3(n3, n4) {
    setTimeout(function() {

        testAnim('zoomOut', 'n3');
        $("#n3").html(n3);
        testAnim('zoomIn', 'n3');
        testAnim('tada', 'n3');
        startTimerCheck4(n4);
    }, 400);
}

function startTimerCheck4(n4) {
    setTimeout(function() {

        testAnim('zoomOut', 'n4');
        $("#n4").html(n4);
        testAnim('zoomIn', 'n4');
        testAnim('tada', 'n4');
        startTimerCheck1(10000);
    }, 400);
}

$('#refuser_demande1').click(function() {



    $('#etape_refuse1').show('slow');

});

//******************* FIN FIN FIN FIN /*****************************************//




//*********  TRAVAUX SUR PAGE DE PARAMETRAGE DE PLAFOND EN PHARMACIE ***/////

$('#showmt').hide();
$("#btn_mod_plaf").click(function() {

    var matricule = $("#matricule").val();

    if (matricule) {

        var mtplafond = $("#mtplafond").val();
        var action = $("#action_modif_plafond").val();

        $.ajax({
            type: 'POST',
            url: action,
            data: 'matricule=' + matricule + '&mtplafond=' + mtplafond,
            dataType: "JSON",
            success: function(response) {

                $('#message').html(response.message);

                if (response.error) {
                    $('#responseDiv').removeClass('alert-close alert-success');

                    $('#coulDiv').removeClass('bg-green');

                    $('#coulDiv').addClass('bg-red');

                    $('#responseDiv').addClass('alert alert-close alert-danger').show();
                } else {
                    $('#showmt').hide(400);
                    $("#matricule").val('');
                    $("#nomassure").val('');
                    $("#mtplafond").val('');
                    $('#responseDiv').removeClass('alert alert-close alert-danger');

                    $('#coulDiv').removeClass('bg-red');

                    $('#coulDiv').addClass('bg-green');

                    $('#responseDiv').addClass('alert alert-close alert-success').show();
                }

                setTimeout(function() { $('#responseDiv').hide(250); }, 4500);

            },
            error: function() { alert("Erreur Serveur"); }

        });

    } else {
        $('#showmt').hide(400);
    }
});

function recup_mont_plafond(matricule) {


    var action = $("#action_search_plafond").val();
    $('#showmt').hide(400);
    $.ajax({
        type: 'POST',
        url: action,
        data: 'matricule=' + matricule,
        dataType: "JSON",
        success: function(response) {

            $('#mtplafond').val(response.mtplafond);
            $('#showmt').show(400);
        },
        error: function() { alert("Erreur Serveur"); }

    });

}

$(".matriculesearch").focusout(function() {
    var matri = $("#matricule").val();
    var res = matri.split("|");
    var matricule = res[0];
    if (matricule) {

        recup_mont_plafond(matricule);

    } else {
        $('#showmt').hide(400);
    }
});

$(".nomassuresearch").focusout(function() {
    var matri = $("#nomassure").val();
    var res = matri.split("|");
    var matricule = res[1];
    if (matricule) {

        recup_mont_plafond(matricule);

    } else {
        $('#showmt').hide(400);
    }
});


//********* FIN FIN FIN PARAMETRAGE DE PLAFOND EN PHARMACIE ***/////


///*************** PARAMETRAGE AJOUT TARIF RADIO/ANALYSE //******/////	
$("#btn_ajout_tarif").click(function() {

    var codpresta = $("#codpresta").val();
    var codgaran = $("#codgaran").val();
    var typetarif = $("#typetarif").val();
    var tarif_double = $("#tarif_double").val();
    var matricule = $("#matricule").val();

    if ((tarif_double == 'oui') && (matricule == '')) {
        $.alert('Veuillez renseigner le matricule de l\'assuré.');
        return;
    }

    if (codpresta == '') {
        $.alert('Veuiller choisir indiquer le prestataire');
        return;
    }
    if (codpresta) {
        var part = codpresta.substr(-1);
        if (part == 'P' || part == 'p') {
            $.alert('Vous ne pouver pas ajouter de tarif pour une PHARMACIE');
            return;
        }
        if (part == 'o' || part == 'O') {
            $.alert('Vous ne pouver pas ajouter de tarif pour un CENTRE OPTIQUE');
            return;
        }
    }
    if (codgaran == '') {
        $.alert('Veuiller choisir la radio/analyse à ajouter');
        return;
    }
    if (typetarif == '') {
        $.alert('Veuiller choisir le type de tarification<br> <br> NB: Pour la saisie des bons, choisissez <br>TARIFICATION NORMALE');
        return;
    }

    var matricule = $("#matricule").val();
    var mtjour = $("#mtjour").val();
    var action = $("#action_ajout_tarif").val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'mtjour=' + mtjour + '&codpresta=' + codpresta + '&codgaran=' + codgaran + '&typetarif=' + typetarif + '&matricule=' + matricule + '&tarif_double=' + tarif_double,
        dataType: "JSON",
        success: function(response) {

            $('#message').html(response.message);

            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();
            } else {

                $("#codpresta").val('');
                $("#nompresta").val('');
                $("#mtjour").val('');
                $("#codgaran").val('');
                $("#libgaran").val('');
                $("#typetarif").val('');

                $("#matricule").val('');

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();
            }

            setTimeout(function() { $('#responseDiv').hide(250); }, 4500);

        },
        error: function() { alert("Erreur Serveur"); }

    });


});

/////*************************************************************************////////
/*#############TABLEAU DE BORD DES CLINIQUES#########################*/
$('#divPeriodeTblBord').hide();
$('#loader').hide();

$('#consultation').click(function() {
    if ($('#consultation').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher les bons de Consultation?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher les bons de consultation puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'consultation';
    }
});
$('#hospitMatern').click(function() {
    if ($('#hospitMatern').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher les bons autres que Consultation, Analyse et Radio?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher les bons autres que Consultation, Analyse et Radio puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'hospitMatern';
    }
});
$('#analyseRadio').click(function() {
    if ($('#analyseRadio').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher les bons d'Analyse et Radio?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher les bons d'Analyse et Radio puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'analyseRadio';
    }
});


$("#btnAfficherResultat").click(function(event) {
    event.preventDefault();

    if ($('#dateDebut').val() == '') { $.alert("Veuillez renseigner la date de début."); return; }
    if ($('#dateFin').val() == '') { $.alert("Veuillez renseigner la date de fin."); return; }

    $('#divPeriodeTblBord').hide(500);
    $('#divCritere').hide(500);
    $('#affichageResultat').hide(500);
    $('#loader').show(500);

    var dateDebut = $('#dateDebut').val();
    var dateFin = $('#dateFin').val();
    var action = $('#actionAffichage').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'dateDebut=' + dateDebut + "&dateFin=" + dateFin + "&critere=" + critere,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord').show(500);
            $('#divCritere').show(500);
            $('#loader').hide(500);
            $('#affichageResultat').show(500);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });
});

/*############# FIN TABLEAU DE BORD DES CLINIQUES#########################*/

/*############# TABLEAU DE BORD DES OPTICIENS#########################*/
$("#btnAfficherResultatOptique").click(function(event) {
    event.preventDefault();

    if ($('#dateDebut').val() == '') { $.alert("Veuillez renseigner la date de début."); return; }
    if ($('#dateFin').val() == '') { $.alert("Veuillez renseigner la date de fin."); return; }

    $('#divPeriodeTblBord1').hide(500);
    $('#affichageResultat').hide(500);
    $('#loader').show(500);

    var dateDebut = $('#dateDebut').val();
    var dateFin = $('#dateFin').val();
    var action = $('#actionAffichage').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'dateDebut=' + dateDebut + "&dateFin=" + dateFin,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord1').show(500);
            $('#loader').hide(500);
            $('#affichageResultat').show(500);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });
});
/*############# FIN TABLEAU DE BORD DES OPTICIENS#########################*/


/*#############TABLEAU DE BORD DES PHARMACIES#########################*/
$('#divPeriodeTblBord').hide();
$('#loader').hide();

$('#bonNonComplementaires').click(function() {
    if ($('#bonNonComplementaires').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher les bons NON COMPLEMENTAIRES?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher les bons NON COMPLEMENTAIRES puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'nonComplementaires';
    }
});
$('#bonComplementaires').click(function() {
    if ($('#bonComplementaires').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher les bons COMPLEMENTAIRES?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher les bons COMPLEMENTAIRES puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'complementaires';
    }
});
$('#bonComplementairesNonComplementaires').click(function() {
    if ($('#bonComplementairesNonComplementaires').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher les bons COMPLEMENTAIRES et NON COMPLEMENTAIRES?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher les bons COMPLEMENTAIRES et NON COMPLEMENTAIRES puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'complementairesNonComplementaires';
    }
});

//ETATS DE LA DA
$('#etat_da_par_client').click(function() {
    if ($('#etat_da_par_client').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher l'état par client de la Direction des Assurances?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher l'état par client de la Direction des Assurance puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'complementaires';
    }
});

$('#etat_da_par_prestataire').click(function() {
    if ($('#etat_da_par_prestataire').is(':checked')) {
        $('#divPeriodeTblBord').hide(500);
        $('#divPeriodeTblBord').show(500);
        $('#message1').html("<h3><font color='blue'><strong>Pour quelle période voulez-vous afficher l'état par prestataire de la Direction des Assurances?</strong></font></h3>");
        $.alert("Veuillez entrer la période pour laquelle vous voulez afficher l'état par prestataire de la Direction des Assurance puis cliquez sur le bouton AFFICHER LE RESULTAT.");
        $('#dateDebut').val('');
        $('#dateFin').val('');
        $('#affichageResultat').hide(500);
        critere = 'complementaires';
    }
});


$("#btnAfficherResultatPharm").click(function(event) {
    event.preventDefault();

    if ($('#dateDebut').val() == '') { $.alert("Veuillez renseigner la date de début."); return; }
    if ($('#dateFin').val() == '') { $.alert("Veuillez renseigner la date de fin."); return; }

    $('#divPeriodeTblBord').hide(500);
    $('#divCritere').hide(500);
    $('#affichageResultat').hide(500);
    $('#loader').show(500);

    var dateDebut = $('#dateDebut').val();
    var dateFin = $('#dateFin').val();
    var action = $('#actionAffichage').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'dateDebut=' + dateDebut + "&dateFin=" + dateFin + "&critere=" + critere,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord').show(500);
            $('#divCritere').show(500);
            $('#loader').hide(500);
            $('#affichageResultat').show(500);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });

});


//PAGE DE SUPPRESSION DE BONS AU SIEGE
$('#divCritereSupprimer').hide();
$('#divCritereAnnuler').hide();
$('#divNumbon').hide();
$('#loader').hide();

$('#suppression').click(function() {
    if ($('#suppression').is(':checked')) {
        $.alert("ATTENTION!!! La suppression est irréversible.");
        $('#divCritereSupprimer').show(500);
        $('#divCritereAnnuler').hide(500);
        $('#divNumbon').hide(500);
        actionPrincipale = 'suppression';
    }
});

$('#annulation_paquet_utilise').click(function() {
    if ($('#annulation_paquet_utilise').is(':checked')) {
        $.alert("ATTENTION!!! L'annulation est irréversible.");
        $('#divCritereSupprimer').hide(500);
        $('#divCritereAnnuler').show(500);
        $('#divNumbon').hide(500);
        actionPrincipale = 'annulation';
    }
});

//CONSULTATION CLINIQUE
$('#suppr_consultation').click(function() {
    if ($('#suppr_consultation').is(':checked')) {
        $.alert("ATTENTION!!! La suppression de bons de consultation est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#suppr_consultation').val();
    }
});
//PHARMACIE
$('#suppr_pharmacie').click(function() {
    if ($('#suppr_pharmacie').is(':checked')) {
        $.alert("ATTENTION!!! La suppression de bons en pharmacie est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#suppr_pharmacie').val();
    }
});
//ANALYSE ET RADIO
$('#suppr_analyseRadio').click(function() {
    if ($('#suppr_analyseRadio').is(':checked')) {
        $.alert("ATTENTION!!! La suppression de bons d'analyse et radio est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#suppr_analyseRadio').val();
    }
});
//CONSULTATION ET PHARMACIE
$('#suppr_consultation_pharmacie').click(function() {
    if ($('#suppr_consultation_pharmacie').is(':checked')) {
        $.alert("ATTENTION!!! La suppression de bons de consultation et pharmacie est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#suppr_consultation_pharmacie').val();
    }
});
//TOUTES LES PRISE EN CHARGE DE PRISCHAR
$('#suppr_autre_prischar').click(function() {
    if ($('#suppr_autre_prischar').is(':checked')) {
        $.alert("ATTENTION!!! La suppression des prises en charge se trouvant dans la table PRISCHAR est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#suppr_autre_prischar').val();
    }
});
//RENVOYER EN ATTENTE
$('#renvoyer_attente').click(function() {
    if ($('#renvoyer_attente').is(':checked')) {
        $.alert("ATTENTION!!! Cette action va renvoyer la demande en attente, elle est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#renvoyer_attente').val();
    }
});
/*********************************************/
/////////////////////////////////////////////////////////////
/*********************ANNULER************************/
//ANNULER CONSULTATION CLINIQUE
$('#annuleConsultation').click(function() {
    if ($('#annuleConsultation').is(':checked')) {
        $.alert("ATTENTION!!! Ce bon de consultation clinique sera annulé et cette action est irréversible.");
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#annuleConsultation').val();
    }
});

$('#annuleDotationBon').click(function() {
    if ($('#annuleDotationBon').is(':checked')) {
        $('#divNumbon').hide(500);
        $('#numbon').val('');
        $('#divNumbon').show(500);
        action_a_executer = $('#annuleDotationBon').val();
    }
});
/*********************************************/
$("#btnExecuter").click(function(event) {
    event.preventDefault();

    if ($('#numbon').val() == '') { $.alert("Veuillez renseigner le numéro du bon."); return; }

    $('#divCritereSupprimer').hide(500);
    $('#divCritereAnnuler').hide(500);
    $('#divNumbon').hide(500);
    $('#loader').show(500);
    $('#divCritere0').hide(500);

    var numbon = $('#numbon').val();
    var action = $('#actionExecuter').val();
    //alert(action_a_executer);return;

    $.ajax({
        type: 'POST',
        url: action,
        data: 'numbon=' + numbon + "&action_a_executer=" + action_a_executer,
        dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response.message);
            $.alert(response.message);
            if (actionPrincipale == 'suppression') {
                $('#divCritereSupprimer').show(500);
                $('#divCritereAnnuler').hide(500);
            }
            if (actionPrincipale == 'annulation') {
                $('#divCritereAnnuler').show(500);
                $('#divCritereSupprimer').hide(500);
            }
            $('#divNumbon').show(500);
            $('#divCritere0').show(500);
            $('#divCritere').show(500);
            $('#loader').hide(500);
            $('#affichageResultat').show(500);
        },
        error: function() { $.alert("Erreur Serveur"); }
    });
});
//FIN PAGE DE SUPPRESSION DE BONS AU SIEGE

//AU PASSAGE DE LA SOURIS SUR LE LOGO, IMPRESSION CODE VALIDATION OPTIQUE
function codedevalidation(naturepch) {

    if ((naturepch == 3) && ($('#profil_user').val() <= 10)) {
        location.href = $('#liencodevaldemande').val();
        //alert(naturepch);
    } else { return; }

};

// POUR VALIDATION DE DEMANDE(INSERTION ET UPDATE)

$("#valider_demande_hospit").click(function(event) {

    event.preventDefault();

    //$('#ajout').hide();

    var action = $('#action_valide_demande').val();

    var post_values = $('#form_valide_demande').serialize();

    // ajax adding data to database

    $.ajax({

        url: action,

        type: "POST",

        data: post_values,

        dataType: "JSON",

        success: function(response) {
            $('#ajout').show('slow');

            $('#poursuivre').show('slow');


            $('#message').html(response.message);

            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();
            } else {
                $('#etape_codeaff').hide('slow');

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                if (response.etat) {
                    var numpch = $('#numpch').val();

                    if (response.numpch) {
                        numpch = response.numpch;

                        location.href = response.retour;
                    }

                    var page = $('#page_impression').val();

                    var redirection = page + '/' + numpch;

                    window.open(redirection, '_blank');
                }
            }

        },

        error: function(jqXHR, textStatus, errorThrown) {
            $('#responseDiv').removeClass('alert alert-close alert-danger');

            $('#responseDiv').removeClass('alert alert-close alert-success');

            $('#coulDiv').removeClass('bg-red');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-orange');

            $('#responseDiv').addClass('alert alert-close alert-warning').show();
            //alert(errorThrown);
            $('#message').html(errorThrown);
        }
    });
});
// POUR VALIDATION DE DEMANDE(INSERTION ET UPDATE)

$("#save_demande_hospit").click(function(event) {

    event.preventDefault();

    //$('#ajout').hide();

    var action = $('#action_save_demande_hospit').val();

    var post_values = $('#form_save_demande_hospit').serialize();

    // ajax adding data to database

    $.ajax({

        url: action,

        type: "POST",

        data: post_values,

        dataType: "JSON",

        success: function(response) {
            $('#ajout').show('slow');

            $('#poursuivre').show('slow');


            $('#message').html(response.message);

            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();
            } else {
                $('#etape_codeaff').hide('slow');

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                if (response.etat) {
                    var numpch = $('#numpch').val();

                    if (response.numpch) {
                        numpch = response.numpch;
                    }

                    var page = $('#page_impression').val();
                    var numpch = response.numpch;
                    var redirection = page + '/' + numpch;

                    if (response.lienImprimeCouponCodeVal != '') {
                        var redirection = response.lienImprimeCouponCodeVal;
                    }

                    window.open(redirection, '_blank');
                }
            }

        },

        error: function(jqXHR, textStatus, errorThrown) {
            $('#responseDiv').removeClass('alert alert-close alert-danger');

            $('#responseDiv').removeClass('alert alert-close alert-success');

            $('#coulDiv').removeClass('bg-red');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-orange');

            $('#responseDiv').addClass('alert alert-close alert-warning').show();
            //alert(errorThrown);
            $('#message').html(errorThrown);
        }
    });
});

//refuser
$("#valide_refus").click(function(event) {

    event.preventDefault();

    //$('#ajout').hide();

    var action = $('#action_refuse_demande').val();

    var post_values = $('#form_valide_demande').serialize();

    // ajax adding data to database

    $.ajax({

        url: action,

        type: "POST",

        data: post_values,

        dataType: "JSON",

        success: function(response) {
            $('#ajout').show('slow');

            $('#poursuivre').show('slow');


            $('#message').html(response.message);

            if (response.error) {
                $('#responseDiv').removeClass('alert-close alert-success');

                $('#coulDiv').removeClass('bg-green');

                $('#coulDiv').addClass('bg-red');

                $('#responseDiv').addClass('alert alert-close alert-danger').show();
            } else {
                $('#etape_codeaff').hide('slow');

                $('#responseDiv').removeClass('alert alert-close alert-danger');

                $('#coulDiv').removeClass('bg-red');

                $('#coulDiv').addClass('bg-green');

                $('#responseDiv').addClass('alert alert-close alert-success').show();

                if (response.etat) {
                    var numpch = $('#numpch').val();

                    if (response.numpch) {
                        numpch = response.numpch;


                    }

                    var page = $('#page_sms').val();
                    var numpch = response.numpch;
                    var redirection = page + '/' + numpch;

                    window.open(redirection, '_self');
                }
            }

        },

        error: function(jqXHR, textStatus, errorThrown) {
            $('#responseDiv').removeClass('alert alert-close alert-danger');

            $('#responseDiv').removeClass('alert alert-close alert-success');

            $('#coulDiv').removeClass('bg-red');

            $('#coulDiv').removeClass('bg-green');

            $('#coulDiv').addClass('bg-orange');

            $('#responseDiv').addClass('alert alert-close alert-warning').show();
            //alert(errorThrown);
            $('#message').html(errorThrown);
        }
    });
});

//CALCUL TICKET MODERATEUR
$('#montsoin').on("change paste keyup", function() {
    if (($('#montremb').val() != '') && ($('#naturepch').val() == 'optique')) {
        var montremb = $('#montremb').val() * 1;
        var montsoin = $('#montsoin').val() * 1;
        var tickmod = montsoin - montremb;
        $('#tickmod').val(tickmod)

    }
});

$('#montsoin').on("change paste keyup", function() {
    if (($('#montremb').val() != '') && ($('.naturepch').val() == 'optique')) {
        var montremb = $('#montremb').val() * 1;
        var montsoin = $('#montsoin').val() * 1;
        var tickmod = montsoin - montremb;
        $('#tickmod').val(tickmod)

    }
});

$('#montremb').on("change paste keyup", function() {
    if (($('#montsoin').val() != '') && ($('#naturepch').val() == 'optique')) {
        var montremb = $('#montremb').val() * 1;
        var montsoin = $('#montsoin').val() * 1;
        var tickmod = montsoin - montremb;
        $('#tickmod').val(tickmod)

    }
});

//afficher les plafonds
$('[name="naturePriseEnCharge1"]').click(function() {

    var codprod = $('#codprod').val();
    var naturepch = $(this).val();

    var action = $('#action_select_garantie').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'codprod=' + codprod + "&naturepch=" + naturepch,
        dataType: "JSON",
        success: function(response) {
            $('#taux').val(response.tauxpol);
            $('#agemin').val(response.agemin);
            $('#agemax').val(response.agemax);
            $('#carence').val(response.carence);
            $('#plafond').val(response.plafond);
            $('#agemin').val(response.agemin);
            $('#agemax').val(response.agemax);
            $('#carence').val(response.carence);
            $('#plafond').val(response.plafond);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });
});

//CALCUL

$('#tickmod').click(function() {

    var montremb = $('#montremb').val() * 1;
    var montsoin = $('#montsoin').val() * 1;
    var tickmod = montsoin - montremb;
    $('#tickmod').val(tickmod)


});
// POUR VALIDATION DE DEMANDE(INSERTION ET UPDATE)

$('.type_pch1').click(function() {

    if ($('#initiale').is(':checked')) {
        $('#typePriseEnCharge').val('initiale');
    }

    if ($('#prolongation').is(':checked')) {
        $('#typePriseEnCharge').val('prolongation');
    }



    var type_pch = $("#nature_pch input[type='radio']:checked").val();
    $('#select_presta').hide('slow');

    $('#info_assure').hide('slow');

    $('#select_presta').show('slow');

    $('#save_pch').show('slow');

    $('#info_assure').show('slow');

    if ((type_pch == 'hospitalisation') || (type_pch == 'mise_en_observation')) {
        $('#info_sejour1').hide('slow');

        $('#info_sejour1').hide('slow');

        $('#info_sejour1').show('slow');
    }

    if ((type_pch == 'maternite') || (type_pch == 'chirugie') || (type_pch == 'reeducation')) {

        $('#info_sejour1').hide('slow');

        $('#info_sejour1').hide('slow');

        $('#info_sejour1').show('slow');

        $('#montant').hide('slow');

        $('#montant').hide('slow');

        $('#montant').show('slow');
        var ticketmod = document.getElementById('ticketmod');
        var montsoin = document.getElementById('montsoin');
        var chambre = document.getElementById('chambre');
        ticketmod.disabled = true;
        montsoin.disabled = true;
        chambre.disabled = true;
    }
    if ((type_pch == 'soindentaire') || (type_pch == 'optique') || (type_pch == 'soindentaire')) {

        $('#montant').hide('slow');

        $('#montant').hide('slow');

        $('#montant').show('slow');
    }

});

/**************************************************************************************************************************/
/******************************************        FIN JAVASCRIPT RESEAU          *****************************************/
/**************************************************************************************************************************/


/**************************************************************************************************************************/

/**************************************************************************************************************************/
/******************************************        DEBUT JAVASCRIPT SIEGE         *****************************************/
/**************************************************************************************************************************/
//afficher les plafonds
$('#matricule1').focusout(function() {

    var matricule = $('#matricule').val();
    var matr = matricule.split('|');
    var matricule1 = matr[0];
    var action = $('#action_select_matricule').val();

    $.ajax({
        type: 'POST',
        url: action,
        data: 'matricule1=' + matricule1,
        dataType: "JSON",
        success: function(response) {
            $('#codprod').val(response.codprod);
            $('#numniv').val(response.numniv);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });
});




/*****************GESTION DES PRÊTS************/
$("#divSaisiePret").hide();
//AFFICHAGE DES PRETS EN COURS
$("#divCritereBeneficiaire").hide();
$("#divBeneficiaire").hide();
$("#btnPretsRembourses").click(function(event) {
    var action = $('#actionExecuter').val();
    var actionAfaire = 'affichPretsRembourses';

    $("#btnPretsRembourses").prop("class", 'btn btn-warning');
    $("#btnPretsRembourses").prop("disabled", true);
    $("#btnSaisieRemboursement").prop("disabled", false);
    $("#btnSaisieRemboursement").prop("class", 'btn btn-success');
    $("#btnPretsEnCours").prop("disabled", false);
    $("#btnPretsEnCours").prop("class", 'btn btn-success');
    $('input[type=radio]').prop('checked', false);
    $("#btnSaisiePret").prop("disabled", false);
    $("#btnSaisiePret").prop("class", 'btn btn-success');

    $("#divCritereBeneficiaire").hide(500);
    $('#divCritere0').hide(500);
    $('#loader').show(500);
    $('#affichageResultat').hide(500);
    $('#divBeneficiaire').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord1').show(500);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            if ($('#succes').val() == 'oui') { $.alert('Veuillez trouver la liste des prêts remboursés dans le tableau ci-dessous.'); } else { $.alert('Aucun prêt remboursé n\'a été enregistré.'); }
            $('#affichageResultat').show(500);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });
});

//AFFICHAGE DES PRETS EN COURS
$("#divCritereBeneficiaire").hide();
$("#btnPretsEnCours").click(function(event) {
    var action = $('#actionExecuter').val();
    var actionAfaire = 'affichPretsEnCours';

    $("#btnPretsEnCours").prop("disabled", true);
    $("#btnPretsEnCours").prop("class", 'btn btn-warning');
    $("#btnSaisieRemboursement").prop("disabled", false);
    $("#btnSaisieRemboursement").prop("class", 'btn btn-success');
    $("#btnPretsRembourses").prop("disabled", false);
    $("#btnPretsRembourses").prop("class", 'btn btn-success');
    $('input[type=radio]').prop('checked', false);
    $("#btnSaisiePret").prop("disabled", false);
    $("#btnSaisiePret").prop("class", 'btn btn-success');

    $("#divCritereBeneficiaire").hide(500);
    $('#divCritere0').hide(500);
    $('#loader').show(500);
    $('#affichageResultat').hide(500);
    $('#divBeneficiaire').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord1').show(500);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            if ($('#succes').val() == 'oui') { $.alert('Veuillez trouver la liste des prêts en cours de remboursement dans le tableau ci-dessous.'); } else { $.alert('Aucun prêt en cours de remboursement n\'a été enregistré.'); }
            $('#affichageResultat').show(500);
        },
        error: function() { $.alert("Erreur Serveur"); }

    });
});

//SAISIE DES REMBOURSEMENTS
$("#divCriterePret").hide();
$('#divHistoriqueRemboursement').hide();
$("#btnSaisieRemboursement").click(function(event) {

    act = 'saisieRemboursement';

    $("#btnSaisieRemboursement").prop("disabled", true);
    $("#btnSaisieRemboursement").prop("class", 'btn btn-warning');
    $("#btnPretsRembourses").prop("disabled", false);
    $("#btnPretsRembourses").prop("class", 'btn btn-success');
    $("#btnPretsEnCours").prop("disabled", false);
    $("#btnPretsEnCours").prop("class", 'btn btn-success');
    $("#btnSaisiePret").prop("disabled", false);
    $("#btnSaisiePret").prop("class", 'btn btn-success');

    $("#divCritereBeneficiaire").hide(500);
    $("#divCritereBeneficiaire").show(500);
    $('#divCritere0').show(500);
    $('#affichageResultat').hide(500);
    $('#divBeneficiaire').hide(500);

});

//SAISIE DES PRETS
$("#divCriterePret").hide();
$('#divHistoriqueRemboursement').hide();
$("#btnSaisiePret").click(function(event) {

    act = 'saisiePret';

    $("#btnSaisiePret").prop("disabled", true);
    $("#btnSaisiePret").prop("class", 'btn btn-warning');
    $("#btnSaisieRemboursement").prop("disabled", false);
    $("#btnSaisieRemboursement").prop("class", 'btn btn-success');
    $("#btnPretsRembourses").prop("disabled", false);
    $("#btnPretsRembourses").prop("class", 'btn btn-success');
    $("#btnPretsEnCours").prop("disabled", false);
    $("#btnPretsEnCours").prop("class", 'btn btn-success');

    $("#divCritereBeneficiaire").hide(500);
    $("#divCritereBeneficiaire").show(500);
    $('#divCritere0').show(500);
    $('#affichageResultat').hide(500);
    $('#divBeneficiaire').hide(500);
});

//SI ON COCHE COMMERCIAUX
$('#commerciaux').click(function() {
    if ($('#commerciaux').is(':checked')) {
        $.alert("Veuillez saisir le nom du commercial pour qui vous allez saisir le prêt.");
        $("#divBeneficiaire").hide(500);
        $("#divBeneficiaire").show(500);
        $("#nomcom").show(500);
        $("#nomassure").hide(500);
        $("#nomassure").val('');
        $("#matricule").val('');
        $("#nomcom").val('');
        $("#codecom").val('');
        $("#enregistrerVersement").hide(500);
        $('#divHistoriqueRemboursement').hide(500);
        $("#divSaisiePret").hide(500);
    }
});
//SI ON COCHE PERSONNEL SOGEMAD
$('#personnelSOGEMAD').click(function() {
    if ($('#personnelSOGEMAD').is(':checked')) {
        $.alert("Veuillez saisir le nom de l'agent du personnel SOGEMAD pour qui vous allez saisir le prêt.");
        $("#divBeneficiaire").hide(500);
        $("#divBeneficiaire").show(500);
        $("#nomcom").hide(500);
        $("#nomcom").val('');
        $("#nomassure").show(500);
        $("#matricule").val('');
        $("#nomcom").val('');
        $("#codecom").val('');
        $("#enregistrerVersement").hide(500);
        $('#divHistoriqueRemboursement').hide(500);
        $("#divSaisiePret").hide(500);
    }
});

$("#nomcom").focusout(function() {

    if (act == 'saisieRemboursement') {
        nomcom = $("#nomcom").val();
        var decoup = nomcom.split('|');
        var nom = decoup[0];
        var code = decoup[1];
        actionAfaire = 'afficheHistoriqueRemb';
        action = $("#actionHistoriqueRemboursement").val();
        $('#divHistoriqueRemboursement').hide(500);
        //alert(action);return;
        $.ajax({
            type: 'POST',
            url: action,
            data: 'actionAfaire=' + actionAfaire + "&code=" + code + "&nom=" + nom,
            //dataType: "JSON",
            success: function(response) {
                $('#divHistoriqueRemboursement').html(response);
                //$('#divPeriodeTblBord1').show(500);
                $('#loader').hide(500);
                //$('#divCritere0').show(500);
                $('#divHistoriqueRemboursement').show(500);
            },
            error: function() { $.alert("Erreur Serveur"); }

        });
    }
    if (act == 'saisiePret') {
        $("#divSaisiePret").show(500);
    }
});

$("#nomassure").focusout(function() {

    if (act == 'saisieRemboursement') {
        nomassure = $("#nomassure").val();
        if (nomassure == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir le nom du bénéficiare et le sélectionner par la suite.'); return; }
        var decoup = nomassure.split('|');
        var nom = decoup[0];
        var code = decoup[1];
        actionAfaire = 'afficheHistoriqueRemb';
        action = $("#actionHistoriqueRemboursement").val();
        $('#divHistoriqueRemboursement').hide(500);
        //alert(action);return;
        $.ajax({
            type: 'POST',
            url: action,
            data: 'actionAfaire=' + actionAfaire + "&code=" + code + "&nom=" + nom,
            //dataType: "JSON",
            success: function(response) {
                $('#divHistoriqueRemboursement').html(response);
                //$('#divPeriodeTblBord1').show(500);
                $('#loader').hide(500);
                //$('#divCritere0').show(500);
                $('#divHistoriqueRemboursement').show(500);
            },
            error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }

        });
    }
    if (act == 'saisiePret') {
        $("#divSaisiePret").show(500);
    }
});

$('#enregistrerVersement').hide(500);

function saisie_remboursement(code) {
    action = $("#actionHistoriqueRemboursement").val();
    $('#divHistoriqueRemboursement').hide(500);
    actionAfaire = 'afficheDetailsRemb';
    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire + "&code=" + code,
        //dataType: "JSON",
        success: function(response) {
            $('#divHistoriqueRemboursement').html(response);
            $('#loader').hide(500);
            $('#divHistoriqueRemboursement').show(500);
            $('#enregistrerVersement').show(500);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }

    });
}

$("#enregistrerVersement").click(function(event) {

    var action = $('#actionHistoriqueRemboursement').val();
    var actionAfaire = 'enregistrementVersement';

    montVersement = $("#montVersement").val();
    dateVersement = $("#dateVersement").val();
    codpret = $("#codpret").val();
    numversement = $("#numversement").val();
    motif = $("#motif").val();
    montantDuPret = $("#montantDuPret").val();

    if (montVersement == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir le montant du versement.');
        return;
    }
    if (dateVersement == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir la date du versement.');
        return;
    }

    $("#divCritereBeneficiaire").hide(500);
    $('#divCritere0').hide(500);
    $('#loader').show(500);
    $('#affichageResultat').hide(500);
    $('#divBeneficiaire').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire + "&montVersement=" + montVersement + "&dateVersement=" + dateVersement + "&montantDuPret=" + montantDuPret + "&codpret=" + codpret + "&numversement=" + numversement + "&motif=" + motif,
        dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord1').show(500);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            $('#affichageResultat').show(500);

            if (response.ajout == 'oui') {
                $("#btnSaisieRemboursement").prop("disabled", false);
                $("#btnSaisieRemboursement").prop("class", 'btn btn-success');

                $('input[type=text]').val('');
                $('input[type=date]').val('');
                $('input[type=number]').val('');
                $('input[type=password]').val('');
                $('input[type=radio]').prop('checked', false);

                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> SUCCES</strong></font><hr>' + response.message);
            }

        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }

    });
});


$("#enregistrerPret").click(function(event) {
    var action = $('#actionEnregistrementPret').val();
    var actionAfaire = 'enregistrementPret';

    numeroDePret = $("#numeroDePret").val();
    montantDuNouveauPret = $("#montantDuNouveauPret").val();
    primeMensuelle = $("#primeMensuelle").val();
    numeroCheque = $("#numeroCheque").val();
    debutPrelevement = $("#debutPrelevement").val();
    finPrelevement = $("#finPrelevement").val();
    banque = $("#banque").val();
    motifPret = $("#motifPret").val();
    datePret = $("#datePret").val();
    matricule = $("#matricule").val();

    if (numeroDePret == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Le numéro de prêt doit être généré automatiquement.');
        return;
    }
    if (montantDuNouveauPret == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir le montant du prêt.');
        return;
    }
    if (primeMensuelle == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir la prime de prélèvement mensuelle..');
        return;
    }
    if (numeroCheque == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir le numéro de chèque.');
        return;
    }
    if (datePret == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir la date du prêt.');
        return;
    }
    if (debutPrelevement == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir la date de début de prélèvement.');
        return;
    }
    if (finPrelevement == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir la date de fin de prélèvement.');
        return;
    }
    if (banque == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez sélectionner la banque.');
        return;
    }
    if (matricule == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez resaisir le nom du bénéficaire et le sélectionner par la suite.');
        return;
    }

    $('#loader').show(500);
    $('#enregistrerPret').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire + "&numeroDePret=" + numeroDePret + "&montantDuNouveauPret=" + montantDuNouveauPret + "&primeMensuelle=" + primeMensuelle + "&numeroCheque=" + numeroCheque + "&debutPrelevement=" + debutPrelevement + "&finPrelevement=" + finPrelevement + "&banque=" + banque + "&matricule=" + matricule + "&motifPret=" + motifPret + "&datePret=" + datePret,
        dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord1').show(500);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            $('#affichageResultat').show(500);

            if (response.ajout == 'oui') {
                $("#btnSaisiePret").prop("disabled", false);
                $("#btnSaisiePret").prop("class", 'btn btn-success');
                $('#loader').hide(500);
                $('#enregistrerPret').show(500);
                $('#divCritereBeneficiaire').hide(500);
                $('#divBeneficiaire').hide(500);
                $('#divSaisiePret').hide(500);

                $('input[type=text]').val('');
                $('input[type=date]').val('');
                $('input[type=number]').val('');
                $('input[type=password]').val('');
                $('input[type=radio]').prop('checked', false);

                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> SUCCES</strong></font><hr>' + response.message);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }

    });
});

/////////////// AFFICHER OU MASQUER LE BOUTTON D'OUVERTURE DE CAISSE ///////////
if ($('#ouverture').val() == 'autorise') {
    $('#btnOuverture').show();
    $('#btnOperationDeCaisse').hide();
} else { $('#btnOuverture').hide();
    $('#btnOperationDeCaisse').show(); }
/////////// FIN AFFICHER OU MASQUER LE BOUTTON D'OUVERTURE DE CAISSE ///////////

$('#divSaisieOperationCaisse').hide(500);
$('#ouvrirCaisse').hide();
$("#btnOuverture").click(function(event) {

    var action = $('#actionExecuter').val();
    var actionAfaire = 'afficheRepport';
    //alert(actionAfaire);
    $('#loader').show(500);
    $('#enregistrerPret').hide(500);
    $('#resultatReport').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#divPeriodeTblBord1').show(500);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            $('#resultatReport').show(500);
            $('#affichageResultat').show(500);

            if ($('#autoriseOuverture').val()) {
                $('#ouvrirCaisse').show(500);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$("#ouvrirCaisse").click(function(event) {

    var montantReport = $('#montantReport').val();
    var action = $('#actionExecuter').val();
    var actionAfaire = 'enregistreRepportAnouveau';
    //alert(actionAfaire);
    $('#loader').show(500);
    $('#enregistrerPret').hide(500);
    $('#resultatReport').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire + "&montantReport=" + montantReport,
        dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            $('#resultatReport').show(500);
            $('#affichageResultat').show(500);

            if (response.ouverture == 'oui') {
                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> SUCCES</strong></font><hr>' + response.message);
                $('#ouvrirCaisse').hide(500);
                $('#affichageResultat').hide(500);
                $('#btnOuverture').hide(500);
                $('#btnOperationDeCaisse').show(500);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur');; }
    });
});

$('#divAssureClient').hide();
$('#divPeriodeReglementClient').hide();
$('#operations').on('change', function() {

    var action = $('#actionExecuter').val();
    operation = this.value;
    var actionAfaire = 'rechercheCompteEtMouvement';

    if (operation == 4) { nomCli = 'oui'; } else { nomCli = 'non'; }
    if (operation == '') { nomCli = ''; }
    //alert(nomCli);
    $('#divSaisieOperationCaisse').hide(500);
    $('#loader').show(500);
    $('#divInfosassure').hide(500);
    $('#divAssureClient').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire + "&operation=" + operation,
        dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#loader').hide(500);
            $('#divCritere0').show(500);
            $('#divSaisieOperationCaisse').show(500);
            $('#affichageResultat').show(500);
            $('#compteOperation').val(response.libcpt);
            $('#mouvement').val(response.libemvt);
            $('#divAssureClient').show(500);

            if (nomCli == 'oui') {
                $('#divAssureClient').show(500);
                $('#labelSociete').show(500);
                $('#divSociete').show(500);
                $('#labelAssure').hide(500);
                $('#divAssure').hide(500);
                $('#divFinSaisie').show(500);
                $('#commencerLaSaisie').show(500);
                $('#divPeriodeReglementClient').show(500);
            }

            if (nomCli == 'non') {
                $('#divAssureClient').show(500);
                $('#labelSociete').hide(500);
                $('#divSociete').hide(500);
                $('#labelAssure').show(500);
                $('#divAssure').show(500);
                $('#divFinSaisie').show(500);
                $('#commencerLaSaisie').show(500);
                $('#divPeriodeReglementClient').hide(500);
            }

            if (nomCli == '') {
                $('#divAssureClient').hide(500);
                $('#labelSociete').hide(500);
                $('#divSociete').hide(500);
                $('#labelAssure').hide(500);
                $('#divAssure').hide(500);
                $('#divFinSaisie').show(500);
                $('#commencerLaSaisie').hide(500);
                $('#divPeriodeReglementClient').hide(500);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$('#divInfosassure').hide();
$('#loaderAjoutTemp').hide();
$('#terminerEtValider').hide();
$('#divPrimeAnnuelle').hide();
$('#divPrimeAnnuelle0').hide();
$('#divRestantPrime').hide();
$('#divRestantPrime0').hide();

$("#commencerLaSaisie").click(function(event) {
    $('#loaderSuppressionTemp').hide();
    var nomassure = $('#nomassure').val();
    modeReglement = $('#modeReglement').val();
    produitAssurance = $('#produitAssurance').val();
    dateOperation = $('#dateOperation').val();
    var action = $('#actionExecuter').val();
    var actionAfaire = 'rechercheInfosAssure';

    nomcli = "";
    numcli = "";
    moisReglement = "";
    anneeReglement = "";

    if (operation == 4) {
        var table = 'client';
        nomcli = $('#nomcli').val();
        numcli = $('#numcli').val();
        var moisReglement = $('#moisReglement').val();
        var anneeReglement = $('#anneeReglement').val();
    }

    $('#divInfosassure').hide(500);

    if (modeReglement == '') { $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez sélectionner le mode de règlement d'abord."); return; }
    if (produitAssurance == '') { $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez sélectionner le produit d'assurance d'abord."); return; }
    if (dateOperation == '') { $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir la date de l'opération d'abord."); return; }

    if ((operation != 4) && (nomassure == '')) {
        $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir le nom et prénoms de l'assuré d'abord.");
        return;
    }
    if ((operation == 4) && (moisReglement == '')) {
        $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez préciser le mois de règlement de ce client.");
        return;
    }
    if ((operation == 4) && (anneeReglement == '')) {
        $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez préciser le mois de règlement.");
        return;
    }
    if ((operation == 4) && (numcli == '')) {
        $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez saisir le nom de la société d'abord et le sélectionner par la suite.");
        return;
    }

    $('#loaderAjoutTemp').show(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire + "&nomassure=" + nomassure + "&numcli=" + numcli + "&operation=" + operation + "&moisReglement=" + moisReglement + "&anneeReglement=" + anneeReglement,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').html(response);
            $('#loaderAjoutTemp').hide(500);
            $('#divCritere0').show(500);
            $('#resultatReport').show(500);
            $('#affichageResultat').show(500);

            if ($('#reponseRetour').val() == 'favorable') {
                $.alert("<font color='green'><strong><i class='glyph-icon icon-check-square'></i> SUITE DE L'OPERATION</strong></font><hr>Veuillez scroller vers le bas de la page pour ajouter temporairement les opérations...");
                $('#contact').val($('#contactRech').val());
                $('#codeGuichet').val($('#codeguichetRech').val());
                $('#noCompte').val($('#numcptbanqRech').val());
                $('#cleRib').val($('#cleribRech').val());
                $('#divInfosassure').show(500);

                if (operation == 4) {
                    $('#divPrimeAnnuelle0').show();
                    $('#divRestantPrime0').show();
                    $('#divPrimeAnnuelle').show();
                    $('#divRestantPrime').show();

                    $('#primeAnnuelle').val($('#prime_ttc').val());
                    $('#restantPrimeAnnuelle').val($('#reste_a_payer').val());

                    $('#numFacture').val($('#numero_facture_mensuelle').val());
                    $('#nbreAdherent').val($('#nombre_assures').val());

                    $('#primeMensuelle').val($('#montant_facture_mensuelle').val());
                    $('#restantPrimeMensuelle').val($('#montant_facture_mensuelle_restant').val());
                } else {
                    $('#divPrimeAnnuelle').hide();
                    $('#divRestantPrime').hide();
                }


                if (nomCli == 'oui') {
                    var table = 'client';
                }
            } else { $('#divInfosassure').hide(500); }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

//AJOUTER TEMPORAIRE OPERATION ENCAISSEMENT
$("#ajouter_temporairement").click(function(event) {

    var action = $('#actionAjoutEncaissementTemp').val();

    var operations = $('#operations').val();
    var compteOperation = $('#compteOperation').val();
    var mouvement = $('#mouvement').val();
    var modeReglement = $('#modeReglement').val();
    var produitAssurance = $('#produitAssurance').val();
    var dateOperation = $('#dateOperation').val();
    var nomassure = $('#nomassure').val();
    var nomcli = $('#nomcli').val();
    var contact = $('#contact').val();
    var codeGuichet = $('#codeGuichet').val();
    var noCompte = $('#noCompte').val();
    var cleRib = $('#cleRib').val();

    var montantEncaissement = $('#montantEncaissement').val();
    var banque = $('#banque').val();
    var numChequeEncaiss = $('#numChequeEncaiss').val();
    var moisEncaiss = $('#moisEncaiss').val();
    var anneeEncaiss = $('#anneeEncaiss').val();
    //alert(operations);return;
    if (operation == 4) {
        var table = 'client';
        nomcli = $('#nomcli').val();
        numcli = $('#numcli').val();
    }

    //alert(action);return;

    if (montantEncaissement == '') { $.alert("<font color='red'><strong><i class='glyph-icon icon-exclamation-triangle'></i> CHAMP OBLIGATOIRE</strong></font><hr>Veuillez entrer le montant d'abord."); return; }

    $('#affichageDonneesAjouteeTemp').hide(500);
    $('#ajouter_temporairement').hide(500);
    $('#loaderAjoutTemp').show(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'montantEncaissement=' + montantEncaissement + "&banque=" + banque + "&numChequeEncaiss=" + numChequeEncaiss + "&moisEncaiss=" + moisEncaiss + "&anneeEncaiss=" + anneeEncaiss + "&operations=" + operations + "&compteOperation=" + compteOperation + "&mouvement=" + mouvement + "&modeReglement=" + modeReglement + "&produitAssurance=" + produitAssurance + "&dateOperation=" + dateOperation + "&nomassure=" + nomassure + "&nomcli=" + nomcli + "&contact=" + contact + "&codeGuichet=" + codeGuichet + "&noCompte=" + noCompte + "&cleRib=" + cleRib + "&operation=" + operation + "&nomcli=" + nomcli + "&numcli=" + numcli,
        //dataType: "JSON", 
        success: function(response) {
            $('#affichageDonneesAjouteeTemp').show(500);
            $('#affichageDonneesAjouteeTemp').html(response);
            $('#loaderAjoutTemp').hide(500);
            $('#ajouter_temporairement').show(500);

            if ($('#ajouteDonnee').val() == 'oui') {
                $.alert("<font color='green'><strong><i class='glyph-icon icon-check-square'></i> SUCCES</strong></font><hr>Ajout effectué dans la table temporaire.");
                $('#montantEncaissement').val('');
                $('#numChequeEncaiss').val('');
                $('#loaderSuppressionTemp').hide();
                $('#terminerEtValider').show(500);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

//VALIDER LES DONNEES TEMPORAIRE DE ENCAISSEMENT
$('#loaderSuppressionTemp').hide();
//$('divBoutonImpressionRecu').hide();
$('#btnImprimeRecuComptabilite').hide();
$("#terminerEtValider").click(function(event) {

    var action = $('#actionEnregistrerDefinitivement').val();

    var primeAnnuelle = $('#primeAnnuelle').val();
    var restantPrimeAnnuelle = $('#restantPrimeAnnuelle').val();
    var numpolice = $('#numpolice').val();
    var mouvement = $('#mouvement').val();

    $('#affichageDonneesAjouteeTemp').hide(500);
    $('#ajouter_temporairement').hide(500);
    $('#loaderAjoutTemp').show(500);
    $('#terminerEtValider').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'montantEncaissement=' + montantEncaissement + "&primeAnnuelle=" + primeAnnuelle + "&restantPrimeAnnuelle=" + restantPrimeAnnuelle + "&restantPrimeAnnuelle=" + restantPrimeAnnuelle + "&numpolice=" + numpolice + "&mouvement=" + mouvement,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageDonneesAjouteeTemp').show(500);
            $('#affichageDonneesAjouteeTemp').html(response);
            $('#loaderAjoutTemp').hide(500);
            $('#ajouter_temporairement').show(500);
            $('#divSaisieOperationCaisse').hide(500);
            $('#divFinSaisie').hide(500);
            $('#divAssureClient').hide(500);

            if ($('#succes').val() == 'oui') {
                $('input[type=text]').val('');
                $('input[type=date]').val('');
                $('input[type=number]').val('');
                $('textarea').val('');
                $('select').val('');
                $('btnImprimeRecuComptabilite').show(500);
                $('#formImprimeRecu').attr('action', "$('baseUrlEncaiss').val()+'imprime_recu_comptabilite/numero_operation/'+$('numeroEnregistr').val()");
                //formImprimeRecu.submit
                //baseUrlEncaiss
                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> Succès</strong></font><hr> Opération effectuée avec succès.');

            }

        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

//FERMETURE DE CAISSE
$('#fermerCaisse').hide();
$("#btnFermeture").click(function(event) {
    //alert('Fermeture effectuée');return;
    var action = $('#actionExecuter').val();
    var actionAfaire = 'afficheBilanCaisse';
    //alert(action);return;

    $('#affichageResultat').hide(500);
    $('#ajouter_temporairement').hide(500);
    $('#loader').show(500);
    $('#divOuvertureFermetureCaisse').hide(500);
    $('#fermerCaisse').hide(500);
    $('#divSaisieOperationCaisse').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire,
        //dataType: "JSON", Wills ici
        success: function(response) {
            $('#affichageResultat').show(500);
            $('#affichageResultat').html(response);
            $('#loader').hide(500);
            $('#ajouter_temporairement').show(500);
            $('#divSaisieOperationCaisse').hide(500);
            $('#divFinSaisie').hide(500);
            $('#divOuvertureFermetureCaisse').show(500);

            if ($('#caisseOuverte').val() == "non") {
                $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Attention</strong></font><hr> La caisse n\'est pas encore ouverte aujourd\'hui. Il est donc impossible d\'effectuer cette action de fermeture.');
                return;
            }

            $('#fermerCaisse').show(500);

        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$("#fermerCaisse").click(function(event) {
    var soldeCaisse = $('#soldeCaisse').val();
    var dateRepport = $('#dateRepport').val();

    var action = $('#actionExecuter').val();
    var actionAfaire = 'fermetureDeCaisse';

    $('#affichageResultat').hide(500);
    $('#ajouter_temporairement').hide(500);
    $('#loader').show(500);
    $('#divOuvertureFermetureCaisse').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'soldeCaisse=' + soldeCaisse + "&dateRepport=" + dateRepport + "&actionAfaire=" + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').show(500);
            $('#affichageResultat').html(response);
            $('#loader').hide(500);
            $('#ajouter_temporairement').show(500);
            $('#divSaisieOperationCaisse').hide(500);
            $('#divFinSaisie').hide(500);
            $('#divOuvertureFermetureCaisse').show(500);

            $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> Succès</strong></font><hr> Opération effectuée avec succès.');
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$("#btnOperationDeCaisse").click(function(event) {
    $('#divSaisieOperationCaisse').show(500);
    $('#affichageResultat').hide(500);
    $('#fermerCaisse').hide(500);
});

function supprime_la_ligne(ID) {
    var action = $('#actionSupprLign').val();
    $('#loaderSuppressionTemp').show(500);
    $('#ajouter_temporairement').hide(500);
    $('#terminerEtValider').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'ID=' + ID,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageDonneesAjouteeTemp').html(response);
            $('#loaderSuppressionTemp').hide(500);
            $('#divCritere0').show(500);
            $('#resultatReport').show(500);
            $('#affichageResultat').show(500);
            $('#ajouter_temporairement').show(500);

            if ($('#ajouteDonnee').val() == 'oui') {
                $('#terminerEtValider').show(500);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
}

//SI ON COCHE Contrats automobiles DANS COMPTABILITE Wills
$("#loaderAutresContrats").hide(250);
$("#divCompagnie").hide(250);
$('#contratsAutomobiles').click(function() {
    if ($('#contratsAutomobiles').is(':checked')) {
        $.alert("Veuillez sélectionner une compagnie d'assurance pour continuer");
        $("#divProduitAssurance").hide(250);
        $("#divCompagnie").show(250);
        $("#divFormulaireContratAutomobile").hide(250);
        $("#divAutreContrat").hide(250);
    }
});

$('#divFormulaireContratAutomobile').hide();
$('#compagnieAutresOperations').on('change', function() {
    compagnie = $('#compagnieAutresOperations').val();

    if (compagnie == '') { $('#divFormulaireContratAutomobile').hide(500);
        $.alert("Veuillez sélectionner une compagnie d'assurance pour continuer."); return; } else { $('#divFormulaireContratAutomobile').show(500); }

});

$('#divProduitAssurance').hide();
$('#divCompagnieAutresContrat').hide();
$('#autresContrats').click(function() {
    if ($('#autresContrats').is(':checked')) {
        $.alert("Veuillez sélectionner le produit d'assurance");
        $("#divCompagnie").hide(250);
        //$("#divProduitAssurance").show(250);
        $("#divFormulaireContratAutomobile").hide(250);
        $("#divAutreContrat").hide(250);
        $("#divCompagnieAutresContrat").show(250);
    }
});

$('#compagnieAutresContrat').on('change', function() {
    $("#divProduitAssurance").show(250);
    $('#divCompagnieAutresContrat').show();
    $("#divAutreContrat").hide(250);
    return;
});

$('#divAutreContrat').hide();
$('#divSousBranche').hide();
$('#branche').on('change', function() {
    branche = $('#branche').val();

    if ((branche == 22) || (branche == 23)) {
        $('#divSousBranche').show(250);
        $('#divAutreContrat').hide(500);
        $.alert("Veuillez sélectionner une sous-branche d'assurance pour continuer.");
        return;
    } else { $('#divSousBranche').hide(250); }

    if (branche == '') { $('#divAutreContrat').hide(500);
        $.alert("Veuillez sélectionner une branche d'assurance pour continuer."); return; } else { $('#divAutreContrat').show(500); }
    //if(branche == ''){$('#divFormulaireContratAutomobile').hide(500); $.alert("Veuillez sélectionner une branche d'assurance pour continuer.");return;}else{$('#divFormulaireContratAutomobile').show(500);}
});

$('#sousbranche').on('change', function() {
    sousbranche = $('#sousbranche').val();

    if ((sousbranche == '') && ((branche == 22) || (branche == 23))) {
        $('#divSousBranche').show(250);
        $('#divAutreContrat').hide(500);
        $.alert("Veuillez sélectionner une sous-branche d'assurance pour continuer.");
        return;
    } else { $('#divAutreContrat').show(500); }
    //if(branche == ''){$('#divFormulaireContratAutomobile').hide(500); $.alert("Veuillez sélectionner une branche d'assurance pour continuer.");return;}else{$('#divFormulaireContratAutomobile').show(500);}
});

function calculePrimeTTC() {
    var accessoires = $('#accessoires').val() * 1;
    var taxes = $('#taxes').val() * 1;
    var fga = $('#fga').val() * 1;
    var cedeao = $('#cedeao').val() * 1;
    var primeNette = $('#primeNette').val() * 1;

    var primettc = accessoires + taxes + fga + cedeao + primeNette;

    if (primettc > 0) {
        $('#primeTTC').val(primettc);
    } else {
        $('#primeTTC').val(0);
    }
}

function primTTCautreContrat() {
    var coutPolice = $('#coutPolice').val() * 1;
    var montantTaxe = $('#montantTaxe').val() * 1;
    var primeNet = $('#primeNet').val() * 1;

    var primettcAutreContrat = coutPolice + montantTaxe + primeNet;

    if (primettcAutreContrat > 0) {
        $('#primTTCautreContrat').val(primettcAutreContrat);
    } else {
        $('#primTTCautreContrat').val(0);
    }
}

function CalculePrimeNette() {
    var rc = $('#RC').val() * 1;
    var autresGaranties = $('#autresGaranties').val() * 1;

    var primenet = rc + autresGaranties;

    if (primenet > 0) {
        $('#primeNette').val(primenet);
    } else {
        $('#primeNette').val(0);
    }
}

$('#accessoires').on("change paste keyup", function() {
    calculePrimeTTC();
});

$('#taxes').on("change paste keyup", function() {
    calculePrimeTTC();
});

$('#fga').on("change paste keyup", function() {
    calculePrimeTTC();
});

$('#cedeao').on("change paste keyup", function() {
    calculePrimeTTC();
});

$('#RC').on("change paste keyup", function() {
    CalculePrimeNette();
    calculePrimeTTC();
});

$('#autresGaranties').on("change paste keyup", function() {
    CalculePrimeNette();
    calculePrimeTTC();
});

$('#taux_reduction').focusout(function() {

    CalculePrimeNette();

    var primeNette = $('#primeNette').val() * 1;
    var reduction = $('#reduction').val() * 1;
    var PrimeReduc = primeNette * (1 - (reduction / 100));
    $('#primeNette').val(PrimeReduc);

    valeurCalcul();
});

//AUTRES CONTRATS
$('#coutPolice').on("change paste keyup", function() {
    primTTCautreContrat();
});

$('#montantTaxe').on("change paste keyup", function() {
    primTTCautreContrat();
});

$('#primeNet').on("change paste keyup", function() {
    primTTCautreContrat();
});

//ENREGISTRER CONTRAT AUTOMOBILE
$("#enregistrerContratAutomobile").click(function(event) {

    var action = $('#action_enregistrer_contrat_automobile').val();
    typeEnregistrement = '';
    if ($('#contratsAutomobiles').is(':checked')) {
        var typeEnregistrement = 'contratAutomobile';
    }
    //alert(typeEnregistrement);return;
    var compagnieAutresOperations = $('#compagnieAutresOperations').val();
    var nomassure = $('#nomassure').val();
    var immatriculation = $('#immatriculation').val();
    var duplicata = $('#duplicata').val();
    var tauxCommision = $('#tauxCommision').val();
    var numAvenant = $('#numAvenant').val();
    var numPolice = $('#numPolice').val();
    var dateEffet = $('#dateEffet').val();
    var dateEcheance = $('#dateEcheance').val();
    var dateEmission = $('#dateEmission').val();
    var categorie = $('#categorie').val();
    var rc = $('#RC').val();
    var autresGaranties = $('#autresGaranties').val();
    var primeNette = $('#primeNette').val();
    var reduction = $('#reduction').val();
    var accessoires = $('#accessoires').val();
    var taxes = $('#taxes').val();
    var fga = $('#fga').val();
    var cedeao = $('#cedeao').val();
    var primeTTC = $('#primeTTC').val();

    if (nomassure == '') {
        $.alert("Veuillez entrer le nom de l'assuré");
        return;
    }

    if (numPolice == '') {
        $.alert("Veuillez entrer le numéro de police");
        return;
    }

    if (dateEffet == '') {
        $.alert("Veuillez entrer la date d'effet");
        return;
    }

    if (dateEcheance == '') {
        $.alert("Veuillez entrer la date d'échéance");
        return;
    }

    if (dateEmission == '') {
        $.alert("Veuillez entrer la date d'émission");
        return;
    }

    if (accessoires == '') {
        $.alert("Veuillez entrer le montant des accessoires.");
        return;
    }

    if (taxes == '') {
        $.alert("Veuillez entrer le montant des taxes.");
        return;
    }

    if ($('#duplicata').is(':checked')) { duplicata = 1; } else { duplicata = 0; }

    $('#loaderAutresContrats').show(500);
    $('#enregistrerContratAutomobile').hide(500);
    $('#affichageResultat').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'typeEnregistrement=' + typeEnregistrement + "&compagnieAutresOperations=" + compagnieAutresOperations + "&nomassure=" + nomassure + "&immatriculation=" + immatriculation +
            "&duplicata=" + duplicata + "&tauxCommision=" + tauxCommision + "&numAvenant=" + numAvenant + "&numPolice=" + numPolice + "&dateEffet=" + dateEffet + "&dateEcheance=" + dateEcheance + "&dateEmission=" + dateEmission +
            "&rc=" + rc + "&categorie=" + categorie + "&autresGaranties=" + autresGaranties + "&primeNette=" + primeNette + "&reduction=" + reduction + "&accessoires=" + accessoires + "&taxes=" + taxes + "&fga=" + fga +
            "&cedeao=" + cedeao + "&primeTTC=" + primeTTC,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').show(500);
            $('#affichageResultat').html(response);
            $('#loaderAutresContrats').hide(500);
            $('#enregistrerContratAutomobile').show(500);

            if ($('#succes').val() == "oui") {
                $('input[type=text]').val('');
                $('input[type=date]').val('');
                $('input[type=password]').val('');
                $('select').val('');
                $('input[type=checkbox]').prop('checked', false);
                $('input[type=radio]').prop('checked', false);

                $('#divCompagnie').hide(500);
                $('#divFormulaireContratAutomobile').hide(500);
                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> Succès</strong></font><hr> Opération effectuée avec succès.');
            }

            //$.alert(response.message);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

//ENREGISTRER AUTRES CONTRATS
$("#enregistrerAutreContrat").click(function(event) {

    var action = $('#action_enregistrer_autre_contrat').val();
    var compagnieAutresContrat = $('#compagnieAutresContrat').val();
    var branche = $('#branche').val();
    var sousbranche = $('#sousbranche').val();
    var noClient = $('#noClient').val();
    var nomClient = $('#nomClient').val();
    var tauxComm = $('#tauxComm').val();
    var numAven = $('#numAven').val();
    var numPol = $('#numPol').val();
    var dateEff = $('#dateEff').val();
    var dateEmiss = $('#dateEmiss').val();
    var dateEch = $('#dateEch').val();
    var coutPolice = $('#coutPolice').val();
    var montantTaxe = $('#montantTaxe').val();
    var primeNet = $('#primeNet').val();
    var primTTCautreContrat = $('#primTTCautreContrat').val();

    if (compagnieAutresContrat == '') {
        $.alert("Veuillez entrer la compagnie d'assurance.");
        return;
    }

    if ((branche != 22) && (branche != 23)) {
        var sousbranche = '';
    }

    if (numPol == '') {
        $.alert("Veuillez entrer le numéro de police.");
        return;
    }

    if (dateEff == '') {
        $.alert("Veuillez entrer la date d'effet.");
        return;
    }

    if (dateEmiss == '') {
        $.alert("Veuillez entrer la date d'émission.");
        return;
    }

    if (dateEch == '') {
        $.alert("Veuillez entrer la date d'échéance.");
        return;
    }

    if (dateEch < dateEff) {
        $.alert("Impossible d'avoir une date d'effet qui est supérieure à la date d'échéance. Veuillez donc revoir ces deux dates.");
        return;
    }

    $('#loaderAutresContrats').show(500);
    $('#enregistrerContratAutomobile').hide(500);
    $('#affichageResultat').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'compagnieAutresContrat=' + compagnieAutresContrat + "&branche=" + branche + "&sousbranche=" + sousbranche + "&noClient=" + noClient +
            "&nomClient=" + nomClient + "&tauxComm=" + tauxComm + "&numAven=" + numAven + "&numPol=" + numPol + "&dateEff=" + dateEff + "&dateEmiss=" + dateEmiss + "&dateEch=" + dateEch +
            "&coutPolice=" + coutPolice + "&montantTaxe=" + montantTaxe + "&primeNet=" + primeNet + "&primTTCautreContrat=" + primTTCautreContrat,
        //dataType: "JSON",
        success: function(response) {
            $('#affichageResultat').show(500);
            $('#affichageResultat').html(response);
            $('#loaderAutresContrats').hide(500);
            $('#enregistrerContratAutomobile').show(500);

            if ($('#succes').val() == "oui") {
                $('input[type=text]').val('');
                $('input[type=date]').val('');
                $('input[type=password]').val('');
                $('select').val('');
                $('input[type=checkbox]').prop('checked', false);
                $('input[type=radio]').prop('checked', false);

                $('#divCompagnieAutresContrat').hide(500);
                $('#divProduitAssurance').hide(500);
                $('#divAutreContrat').hide(500);
                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> Succès</strong></font><hr> Opération effectuée avec succès.');
            }

            //$.alert(response.message);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});


$('#divAfficheEncaissement').hide();
$('#retour').hide();
$("#afficheEncaissements").click(function(event) {
    $('#afficheEncaissements').hide(500);
    $('#afficheAutresContrats').show(500);
    $('#afficheCommissionsPayees').show(500);
    $('#divCritere1').hide(500);
    $('#retour').show(500);
    $('#divAfficheEncaissement').show(500);
    $('#divAffichageEncaissementAuto').hide(500);
    $('#divCompagnie').hide(500);
    $('#divCompagnieAutresContrat').hide(500);
    $('#divProduitAssurance').hide(500);
    $('#divFormulaireContratAutomobile').hide(500);
    $('#divAutreContrat').hide(500);

    $('input[type=text]').val('');
    $('input[type=date]').val('');
    $('input[type=password]').val('');
    $('select').val('');
    $('input[type=checkbox]').prop('checked', false);
    $('input[type=radio]').prop('checked', false);

    actionAeffectuer = 'afficheLesEncaissements';
});

$("#afficheCommissionsPayees").click(function(event) {
    $('#afficheEncaissements').show(500);
    $('#afficheAutresContrats').show(500);
    $('#afficheCommissionsPayees').hide(500);
    $('#divCritere1').hide(500);
    $('#retour').show(500);
    $('#divAfficheEncaissement').show(500);
    $('#divAffichageEncaissementAuto').hide(500);
    $('#divCompagnie').hide(500);
    $('#divCompagnieAutresContrat').hide(500);
    $('#divProduitAssurance').hide(500);
    $('#divFormulaireContratAutomobile').hide(500);
    $('#divAutreContrat').hide(500);

    $('input[type=text]').val('');
    $('input[type=date]').val('');
    $('input[type=password]').val('');
    $('select').val('');
    $('input[type=checkbox]').prop('checked', false);
    $('input[type=radio]').prop('checked', false);

    actionAeffectuer = 'afficheCommissionPayees';
});

$("#afficheAutresContrats").click(function(event) {
    $('#afficheAutresContrats').hide(500);
    $('#afficheEncaissements').show(500);
    $('#afficheCommissionsPayees').show(500);
    $('#divCritere1').hide(500);
    $('#retour').show(500);
    $('#divAfficheEncaissement').show(500);
    $('#divAffichageEncaissementAuto').hide(500);
    $('#divCompagnie').hide(500);
    $('#divCompagnieAutresContrat').hide(500);
    $('#divProduitAssurance').hide(500);
    $('#divFormulaireContratAutomobile').hide(500);
    $('#divAutreContrat').hide(500);

    $('input[type=text]').val('');
    $('input[type=date]').val('');
    $('input[type=password]').val('');
    $('select').val('');
    $('input[type=checkbox]').prop('checked', false);
    $('input[type=radio]').prop('checked', false);

    actionAeffectuer = 'afficheLesAutresContrats';
});

$("#retour").click(function(event) {
    $('#afficheEncaissements').show(500);
    $('#afficheCommissionsPayees').show(500);
    $('#afficheAutresContrats').show(500);
    $('#divCritere1').show(500);
    $('#divAfficheEncaissement').hide(500);
    $('#retour').hide(500);
    $('#divAffichageEncaissementAuto').hide(500);
    $('#dateDebut').val('');
    $('#dateFin').val('');
    $('#compagnie').val('');
});

$("#afficheEncaissementAutomobile").click(function(event) {

    var action = $('#actionAfficheContratAuto').val();
    var dateDebut = $('#dateDebut').val();
    var dateFin = $('#dateFin').val();
    var compagnie = $('#compagnie').val();

    if (dateDebut == '') { $.alert("Veuillez renseigner la date de début"); return; }
    if (dateFin == '') { $.alert("Veuillez renseigner la date de fin"); return; }
    if (compagnie == '') { $.alert("Veuillez sélectionner une compagnie."); return; }

    $('#loaderAutresContrats').show(500);
    $('#afficheEncaissementAutomobile').hide(500);
    $('#divAffichageEncaissementAuto').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAeffectuer=' + actionAeffectuer + "&dateDebut=" + dateDebut + "&dateFin=" + dateFin + "&compagnie=" + compagnie,
        //dataType: "JSON",
        success: function(response) {
            $('#divAffichageEncaissementAuto').show(500);
            $('#divAffichageEncaissementAuto').html(response);
            $('#loaderAutresContrats').hide(500);
            $('#afficheEncaissementAutomobile').show(500);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });

});


$('#divCriterePeriode').hide(500);
$('#entreeCaisse').click(function() {
    if ($('#entreeCaisse').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#sortieCaisse').click(function() {
    if ($('#sortieCaisse').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#entreeSortieCaisse').click(function() {
    if ($('#entreeSortieCaisse').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#entreeCheque').click(function() {
    if ($('#entreeCheque').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#sortieCheque').click(function() {
    if ($('#sortieCheque').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#entreeSortieCheque').click(function() {
    if ($('#entreeSortieCheque').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#entreeGlobale').click(function() {
    if ($('#entreeGlobale').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#sortieGlobale').click(function() {
    if ($('#sortieGlobale').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});
$('#entreeSortieGlobale').click(function() {
    if ($('#entreeSortieGlobale').is(':checked')) {
        $('#divCriterePeriode').hide(500);
        $('#divCriterePeriode').show(500);
    }
});

$('#loaderPayeComm').hide();
$('#retourAffichageCommission').hide();
$('#commerciauxPayeCom').on('change', function() {

    var action = $('#action_affiche_les_commissions').val();
    var commerciauxPayeCom = $('#commerciauxPayeCom').val();
    var actionAeffectuer = "afficheCommissionDuCommercial";

    if (commerciauxPayeCom == '') { $.alert("Veuillez sélectionner un apporteur");
        $('#retourAffichageCommission').html("");
        $('#retourAffichageCommission').hide(500); return; }
    //return;
    $('#loaderPayeComm').show(500);
    //$('#afficheEncaissementAutomobile').hide(500);
    $('#retourAffichageCommission').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAeffectuer=' + actionAeffectuer + "&commerciauxPayeCom=" + commerciauxPayeCom,
        //dataType: "JSON",
        success: function(response) {
            $('#retourAffichageCommission').show(500);
            $('#retourAffichageCommission').html(response);
            $('#loaderPayeComm').hide(500);
            $('#afficheEncaissementAutomobile').show(500);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });

});

$('#divCritereFonctionnaireSocPriv').hide();
$('#divAutresCriteres').hide();
$('#divChargementTableauCommission').hide();
$('#loaderAffichageComm').hide();
$('#afficherCommissions').hide();
$('#commercial').on('change', function() {
    var commercial = $('#commercial').val();
    var brancheAssurance = $('#brancheAssurance').val();
    $('#afficherCommissions').hide(500);
    if (commercial == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner un commercial.');
        $('#divCritereFonctionnaireSocPriv').hide(500);
        $('#divAutresCriteres').hide(500); return; }
    if (brancheAssurance == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une branche d\'assurance.');
        $('#divCritereFonctionnaireSocPriv').hide(500);
        $('#divAutresCriteres').hide(500); return; }
    $('#divCritereFonctionnaireSocPriv').show(500);
});

$('#brancheAssurance').on('change', function() {
    var commercial = $('#commercial').val();
    var brancheAssurance = $('#brancheAssurance').val();
    $('#afficherCommissions').hide(500);
    if (brancheAssurance == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une branche d\'assurance.');
        $('#divCritereFonctionnaireSocPriv').hide(500);
        $('#divAutresCriteres').hide(500); return; }
    if (commercial == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner un commercial.');
        $('#divCritereFonctionnaireSocPriv').hide(500);
        $('#divAutresCriteres').hide(500); return; }
    $('#divCritereFonctionnaireSocPriv').show(500);
});

$('#fonctionnaires').click(function() {
    if ($('#fonctionnaires').is(':checked')) {
        $('#divAutresCriteres').hide(500);
        $('#divAutresCriteres').show(500);
        $('#societeDuCommercial').hide(500);
        $('#afficherCommissions').show(500);
    }
});

$('#societePrivee').click(function() {
    if ($('#societePrivee').is(':checked')) {
        var action = $('#action_affiche_societes_du_commercial').val();
        var commercial = $('#commercial').val();

        $.ajax({
            type: 'POST',
            url: action,
            data: 'commercial=' + commercial,
            //dataType: "JSON",
            success: function(response) {
                $('#societeDuCommercial').show(500);
                $('#societeDuCommercial').html(response);
                $('#divAutresCriteres').hide(500);
                $('#divAutresCriteres').show(500);
                $('#societeDuCommercial').show(500);
                $('#afficherCommissions').show(500);
            },
            error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
        });
    }
});

$("#divEnregistrePaieComm").hide();
$("#afficherCommissions").click(function(event) {

    var action = $('#action_affiche_commissions').val();
    var commercial = $('#commercial').val();
    var brancheAssurance = $('#brancheAssurance').val();
    var dateDebut = $('#dateDebut').val();
    var dateFin = $('#dateFin').val();
    var actionAeffectuer = "afficheCommissions";
    var operation = "";

    if ((dateDebut != '') && (dateFin == '')) { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Vous devez obligatoirement entrer une date de fin ou vider le champs de la date de début.'); return; }
    if ((dateDebut == '') && (dateFin != '')) { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Vous devez obligatoirement entrer une date de début ou vider le champs de la date de fin.'); return; }
    if (dateDebut > dateFin) { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur de saisie</strong></font><hr>Impossible d\'avoir une date de début qui est supérieure à la date de fin.<br> Veuillez revoir les dates saisies.'); return; }

    if ($('#fonctionnaires').is(':checked')) { var critere0 = $('#fonctionnaires').val(); }

    if ($('#societePrivee').is(':checked')) {
        var critere0 = $('#societePrivee').val();
        var societesDuCommercial = $('#societesDuCommercial').val();

        signe = "";
        if ($('#tous').is(':checked')) { var signe = "tous"; }
        if ($('#egal').is(':checked')) {
            var signe = "egal";
            if (societesDuCommercial == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une société privée de ce commercial.'); return; }
        }
        if ($('#different').is(':checked')) {
            var signe = "different";
            if (societesDuCommercial == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une société privée de ce commercial.'); return; }
        }

        if (signe == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez préciser la société pour laquelle vous voulez afficher les commissions de ce commercial ou précisez si vous voulez afficher les commissions pour toutes les sociétés privées, une seule société,...'); return; }
    }

    $('#divChargementTableauCommission').hide(500);
    $('#loaderAffichageComm').show(500);
    $('#afficherCommissions').hide(500);
    $('#divEnregistrePaieComm').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAeffectuer=' + actionAeffectuer + "&commercial=" + commercial + "&brancheAssurance=" + brancheAssurance + "&dateDebut=" + dateDebut + "&dateFin=" + dateFin + "&societesDuCommercial=" + societesDuCommercial + "&signe=" + signe + "&critere0=" + critere0 + "&operation=" + operation,
        //dataType: "JSON",
        success: function(response) {
            $('#divChargementTableauCommission').show(500);
            $('#divChargementTableauCommission').html(response);
            $('#loaderAffichageComm').hide(500);
            $('#afficherCommissions').show(500);
            $("#divEnregistrePaieComm").show(500);

            if ($('#totalCommission').val() <= 0) {
                $('#enrigistrerCommissions').hide(500);
            } else {
                $('#enrigistrerCommissions').show(500);
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });

});

$("#enrigistrerCommissions").click(function(event) {

    var action = $('#action_affiche_commissions').val();
    var commercial = $('#commercial').val();
    var brancheAssurance = $('#brancheAssurance').val();
    var dateDebut = $('#dateDebut').val();
    var dateFin = $('#dateFin').val();
    var totalCommission = $('#totalCommission').val();
    var actionAeffectuer = "afficheCommissions";
    var operation = "enregistrer";

    if ((dateDebut != '') && (dateFin == '')) { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Vous devez obligatoirement entrer une date de fin ou vider le champs de la date de début.'); return; }
    if ((dateDebut == '') && (dateFin != '')) { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Vous devez obligatoirement entrer une date de début ou vider le champs de la date de fin.'); return; }
    if (dateDebut > dateFin) { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur de saisie</strong></font><hr>Impossible d\'avoir une date de début qui est supérieure à la date de fin.<br> Veuillez revoir les dates saisies.'); return; }

    if ($('#fonctionnaires').is(':checked')) { var critere0 = $('#fonctionnaires').val(); }

    if ($('#societePrivee').is(':checked')) {
        var critere0 = $('#societePrivee').val();
        var societesDuCommercial = $('#societesDuCommercial').val();

        signe = "";
        if ($('#tous').is(':checked')) { var signe = "tous"; }
        if ($('#egal').is(':checked')) {
            var signe = "egal";
            if (societesDuCommercial == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une société privée de ce commercial.'); return; }
        }
        if ($('#different').is(':checked')) {
            var signe = "different";
            if (societesDuCommercial == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une société privée de ce commercial.'); return; }
        }

        if (signe == '') { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez préciser la société pour laquelle vous voulez afficher les commissions de ce commercial ou précisez si vous voulez afficher les commissions pour toutes les sociétés privées, une seule société,...'); return; }

    }

    $('#divChargementTableauCommission').hide(500);
    $('#loaderAffichageComm').show(500);
    $('#afficherCommissions').hide(500);
    $('#enrigistrerCommissions').hide(500);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAeffectuer=' + actionAeffectuer + "&commercial=" + commercial + "&brancheAssurance=" + brancheAssurance + "&dateDebut=" + dateDebut + "&dateFin=" + dateFin + "&societesDuCommercial=" + societesDuCommercial + "&signe=" + signe + "&critere0=" + critere0 + "&operation=" + operation + "&totalCommission=" + totalCommission,
        //dataType: "JSON",
        success: function(response) {
            $('#divChargementTableauCommission').show(500);
            $('#divChargementTableauCommission').html(response);
            $('#loaderAffichageComm').hide(500);
            $('#afficherCommissions').show(500);
            $('#enrigistrerCommissions').show(500);

            if ($('#retour').val() == "succes") {
                $('#enrigistrerCommissions').hide(500);
                $('#divChargementTableauCommission').hide(500);
                $('#afficherCommissions').hide(500);
                $('#divAutresCriteres').hide(500);
                $('#societeDuCommercial').hide(500);
                $('#divCritereFonctionnaireSocPriv').hide(500);
                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> Succès</strong></font><hr> Les commissions ont été enregistrées avec succès.<br>Vous pouvez donc effectuer le paiement.');
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });

});

$('#loaderFichierAller').hide();
$('#divAfficheTableauDonnees').hide();
$("#executerCritereFichierAller").click(function(event) {

    var action = $('#action_affiche_donnees').val();
    var banque = $('#banque').val();
    var moisPrelevement = $('#moisPrelevement').val();
    var dateExecution = $('#dateExecution').val();
    var dateRemise = $('#dateRemise').val();
    var actionAeffectuer = "afficher";

    if (banque == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une banque.');
        return;
    }
    if (moisPrelevement == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez entrer une date du mois de prélèvement.');
        return;
    }
    if (dateExecution == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez entrer la date d\'exécution.');
        return;
    }
    if (dateRemise == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez entrer la date de remise.');
        return;
    }
    $('#divAfficheTableauDonnees').hide(500);
    $('#loaderFichierAller').show(500);
    $('#executerCritereFichierAller').hide(500);
    //return;

    $.ajax({
        type: 'POST',
        url: action,
        data: 'banque=' + banque + "&moisPrelevement=" + moisPrelevement + "&dateExecution=" + dateExecution + "&dateRemise=" + dateRemise + "&actionAeffectuer=" + actionAeffectuer,
        //dataType: "JSON",
        success: function(response) {
            $('#divAfficheTableauDonnees').show(500);
            $('#divAfficheTableauDonnees').html(response);
            $('#loaderFichierAller').hide(500);
            $('#executerCritereFichierAller').show(500);
            //$('#enrigistrerCommissions').show(500);

            /*if($('#retour').val() == "succes")
            {
                $('#enrigistrerCommissions').hide(500);
                $('#divChargementTableauCommission').hide(500);
                $('#afficherCommissions').hide(500);
                $('#divAutresCriteres').hide(500);
                $('#societeDuCommercial').hide(500);
                $('#divCritereFonctionnaireSocPriv').hide(500);
                $.alert('<font color="green"><strong><i class="glyph-icon icon-check-square"></i> Succès</strong></font><hr> Les commissions ont été enregistrées avec succès.<br>Vous pouvez donc effectuer le paiement.');
            }*/
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });

});

$('#loaderFichierRetour').hide();
$("#execu").click(function(event) {
    var codbanq = $('#codbanq').val();
    var typefichier = $('#typefichier').val();

    $('#divAfficheTableauDonneesRetour').hide(500);
    $('#loaderFichierRetour').show(500);
    $('#execu').hide(500);
    $('#enregistrer').hide(500);

    if (codbanq == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une banque.');
        $('#divAfficheTableauDonneesRetour').hide(500);
        $('#loaderFichierRetour').hide(500);
        $('#execu').show(500);
        return;
    }
    if (typefichier == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner un fichier.');
        $('#divAfficheTableauDonneesRetour').hide(500);
        $('#loaderFichierRetour').hide(500);
        $('#execu').show(500);
        return;
    }

    $('#divAfficheTableauDonneesRetour').show(500);
    $('#loaderFichierRetour').hide(500);
    //ON POST LES VALEURS
    form1.submit($('#action_affiche_donnees_retour').val());
});

$('#divAfficheTableauDonnees').hide();
$("#enregistrer").click(function(event) {
    var codbanq = $('#codbanq').val();
    var typefichier = $('#typefichier').val();

    $("#enregistrer").hide();
    $('#loaderFichierRetour').show(500);
    $('#execu').hide(500);

    if (codbanq == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez sélectionner une banque.');
        $('#divAfficheTableauDonneesRetour').show(500);
        $('#loaderFichierRetour').hide(500);
        $('#execu').show(500);
        $('#enregistrer').show(500);
        return;
    }
    if (typefichier == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champ obligatoire</strong></font><hr>Veuillez resélectionner le fichier.');
        $('#divAfficheTableauDonneesRetour').show(500);
        $('#loaderFichierRetour').hide(500);
        $('#execu').show(500);
        $('#enregistrer').show(500);
        return;
    }

    $('#divAfficheTableauDonneesRetour').show(500);
    $('#loaderFichierRetour').hide(500);
    //ON POST LES VALEURS
    form1.submit($('#action_affiche_donnees_retour').val());
});

var reponseAjout = $('#reponseAjout').val();
if (reponseAjout == "succes") {
    $.alert("Opération effectuée avec succès.");
    $('#divAfficheTableauDonneesRetour').hide(500);
    $('#enregistrer').hide(500);
    $('#nombreLignes').val(0);
}

$('#loaderVerifDernierePchOP').hide();
$("#verifierPriseDeLunettes").click(function(event) {
    var action = $('#action_verifie_prise_lunettes').val();
    var matricule = $('#matriculeAssur').val();
    var actionAfaire = "verifierPriseLunettes";

    if (matricule == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champs obligatoire</strong></font><hr>Veuillez renseigner le matricule de l\'assuré.');
        return;
    }

    $('#loaderVerifDernierePchOP').show(250);
    $("#verifierPriseDeLunettes").hide(250);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'matricule=' + matricule + "&actionAfaire=" + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#divRetour').html(response);
            $('#loaderVerifDernierePchOP').hide(250);
            $("#verifierPriseDeLunettes").show(250);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$('#loaderVerifDernierePchOP1').hide();
$("#verifierOpticienActif").click(function(event) {
    var action = $('#action_verifie_prise_lunettes').val();
    var codpresta = $('#codpresta').val();
    var actionAfaire = "verifierOpticienActif";

    if (codpresta == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champs obligatoire</strong></font><hr>Veuillez renseigner le nom de l\'opticien et le sélectionner par la suite.');
        return;
    }

    $('#loaderVerifDernierePchOP1').show(250);
    $("#verifierOpticienActif").hide(250);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'codpresta=' + codpresta + "&actionAfaire=" + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#divRetour').html(response);
            $('#loaderVerifDernierePchOP1').hide(250);
            $("#verifierOpticienActif").show(250);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$('#loaderDispCheq1').hide();
$("#ajouterDisponibiliteCheq").click(function(event) {
    var action = $('#action_disponibilite_cheq').val();
    var codpresta = $('#codpresta').val();
    var nbrecheq = $('#nbrecheq').val();
    var actionAfaire = "verifierAjoutNombrCheqDispo";

    if (codpresta == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champs obligatoire</strong></font><hr>Veuillez renseigner le nom du prestataire et le sélectionner par la suite.');
        return;
    }

    if ((nbrecheq == '') || (nbrecheq <= 0)) {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champs obligatoire</strong></font><hr>Veuillez renseigner le nombre de chèque(s) disponible(s).<br> NB: le nombre de chèque doit être supérieur à 0.');
        return;
    }

    $('#loaderDispCheq1').show(250);
    $("#ajouterDisponibiliteCheq").hide(250);
    $("#affichDisponibiliteCheq").hide(250);
    $('#prestaAjoutesCheqDispo').hide(250);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'codpresta=' + codpresta + "&actionAfaire=" + actionAfaire + "&nbrecheq=" + nbrecheq,
        //dataType: "JSON",
        success: function(response) {
            $('#divRetour').html(response);
            $("#divRetour").show(250);
            $('#loaderDispCheq1').hide(250);
            $("#ajouterDisponibiliteCheq").show(250);
            $("#affichDisponibiliteCheq").show(250);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

$('#loaderDispCheq2').hide();
$('#prestaAjoutesCheqDispo').hide();
$("#affichDisponibiliteCheq").click(function(event) {
    var action = $('#action_disponibilite_cheq').val();
    var codpresta = $('#codpresta').val();
    var nbrecheq = $('#nbrecheq').val();
    var actionAfaire = "affichCheqDispo";
    $('#prestaAjoutesCheqDispo').hide();

    //alert(actionAfaire);return;

    $('#loaderDispCheq2').show(250);
    $("#ajouterDisponibiliteCheq").hide(250);
    $("#affichDisponibiliteCheq").hide(250);
    $("#divRetour").hide(250);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'actionAfaire=' + actionAfaire,
        //dataType: "JSON",
        success: function(response) {
            $('#prestaAjoutesCheqDispo').show(250);
            $('#prestaAjoutesCheqDispo').html(response);
            $('#loaderDispCheq2').hide(250);
            $("#ajouterDisponibiliteCheq").show(250);
            $("#affichDisponibiliteCheq").show(250);
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

//CONFIRMATION DE SUPPRESSION DE SOINS DENTAIRE AJOUTES TEMPORAIREMENT
function supprimAlertPresta(ID) {
    var action = $('#action_disponibilite_cheq').val();
    var ActionUser = 'SUPPRIMER';
    var actionAfaire = "affichCheqDispo";
    $.confirm({
        title: 'Confirmation de suppression',
        content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous vraiment supprimer cet ajout?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
        autoClose: 'Non|10000',
        buttons: {
            supprime: {
                btnClass: 'btn-red',
                text: 'OUI',
                action: function() {

                    $.ajax({
                        type: "POST",
                        url: action,
                        data: 'ID=' + ID + "&ActionUser=" + ActionUser + "&actionAfaire=" + actionAfaire,
                        //dataType: "JSON",
                        success: function(response) {
                            $('#prestaAjoutesCheqDispo').html(response);
                            $.alert('La ligne a été supprimée avec succès.');

                        },
                        error: function() { $.alert("Erreur Serveur"); }
                    });
                }
            },
            Non: function() {
                $.alert('Suppression annulée.');
            }
        }
    });
};

$('#loaderVerifImprimeCode').hide();
$("#imprime_code").click(function(event) {
    var action = $('#action_verifie_prise_lunettes').val();
    var matriculeAssurCodeValid = $('#matriculeAssurCodeValid').val();
    var actionAfaire = "imprime_code";

    if (matriculeAssurCodeValid == '') {
        $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Champs obligatoire</strong></font><hr>Veuillez renseigner le matricule de l\'assuré.');
        return;
    }

    $('#loaderVerifImprimeCode').show(250);
    $("#imprime_code").hide(250);

    $.ajax({
        type: 'POST',
        url: action,
        data: 'matriculeAssurCodeValid=' + matriculeAssurCodeValid + "&actionAfaire=" + actionAfaire,
        //dataType: "JSON",retour
        success: function(response) {
            $('#divRetour').html(response);
            $('#loaderVerifImprimeCode').hide(250);
            $("#imprime_code").show(250);
            if ($("#retour").val() == 'succes') {
                var lien_impression_code = $("#lien_impression_code").val() + $("#numdemande").val();
                //alert(lien_impression_code);return;
                window.open(lien_impression_code, '_blank');
                return;
            }
        },
        error: function() { $.alert('<font color="red"><strong><i class="glyph-icon icon-exclamation-triangle"></i> Erreur</strong></font><hr>Erreur Serveur'); }
    });
});

/*window.addEventListener('beforeunload', function (e) { 
    e.preventDefault(); 
    e.returnValue = ''; 
});*/
/***********************FIN GESTION DES PRETS************************/

/**************************************************************************************************************************/
/******************************************        FIN JAVASCRIPT SIEGE          ******************************************/
/**************************************************************************************************************************/
;