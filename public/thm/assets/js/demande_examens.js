function getExamActionUrl(actionId) {
    var action = $('#' + actionId).val();
    var baseUrl = $('#url_de_base').val();

    if (!action) {
        console.error('Missing examination action URL: ' + actionId);
        return null;
    }

    if (!baseUrl) {
        console.error('Missing base URL for the examination request.');
        return action;
    }

    return new URL(action.replace(/^\/+/, ''), baseUrl.replace(/\/?$/, '/')).toString();
}

function SelectListExamen() {
    var typeExamen = $("#typeExamen").val();

    $("#div_msg_payer_difference_montant").html('');

    switch (typeExamen) {
        case 'biologie':
            var choix = 'save_biologie';
            $('#choix').val(choix);
            $('#valeur_psang').val($('#prelevement').val());
            $('#difference_montant_psang').val($('#differencePrelevement').val());
            $('.zone_prelevement').show('slow');

            break;
        case 'imagerie':
            var choix = 'save_imagerie';
            $('#choix').val(choix);
            $('#difference_montant_psang').val(0);
            $('.zone_prelevement').hide('slow');
            break;

        default:
            return false;
    }

    var row_id = 1;
    var url = getExamActionUrl('action_recherche_liste_examen');

    if (!url) {
        return false;
    }

    $.ajax({
        url: url,
        type: 'post',
        data: { choix: choix },
        dataType: 'json',
        success: function(response) {

            var html = '<tr id="row_' + row_id + '">' +
                '<td>' +
                '<select class="form-control select_group biologie" data-row-id="' + row_id + '" id="biologie_' + row_id + '" name="biologie[]" style="width:100%;" onchange="getBiologieData(' + row_id + ')">' +
                '<option value="">Veuillez selectionner un examen dans la liste.</option>';
            $.each(response, function(index, value) {
                html += '<option value="' + value.numexam + '">' + value.denomination + '</option>';
            });

            html += '</select>' +
                '</td>' +
                '<td><input type="text" name="cotation[]" style="color:black; font-weight:bold; font-size:18; text-align:center" id="cotation_' + row_id + '" class="form-control" onkeyup="getTotal(' + row_id + ')" autocomplete="off" disabled></td>' +
                '<td><input type="text" name="amount[]" style="color:black; font-weight:bold; font-size:18; text-align:center" id="amount_' + row_id + '" class="form-control" disabled><input type="hidden" name="difference_montant[]" id="difference_montant_' + row_id + '" class="form-control"></td>' +
                '<td><button type="button" class="btn btn-danger btn-icon-compact" title="Retirer" onclick="removeRow(\'' + row_id + '\')"><i class="ti ti-trash"></i></button></td>' +
                '</tr>';

            $("#biologie_info_table tbody").html(html);
            $(".biologie").select2();
            var valeur_psang = $('#valeur_psang').val();
            $('#montant_prelevement').val(valeur_psang);

            if (choix == 'save_imagerie') {
                $('#montant_prelevement').val(0);
                $('.prelevement_sanguin').hide();
            }

            $('#difference_montant_1').val(0);

            // Recalculer les montants.
            subAmount();

            $('#zone_facture').show('slow');
            $('#zone_save').hide('slow');
        },
        error: function(jqXHR, textStatus, errorThrown) {
            alert(jqXHR);
            alert(textStatus);
            alert(errorThrown);
            alert('Erreur survenue dans le processus');
        }

    });

    return false;
}

$(document).ready(function() {

    $('#zone_facture').hide();
    $('#zone_save').hide();

    $("#add_row_biologie").unbind('click').bind('click', function() {

        $('#zone_save').hide('slow');

        var count_table_tbody_tr = $("#biologie_info_table tbody tr").length;
        var row_id = count_table_tbody_tr + 1;
        var choix = $('#choix').val();
        var url = getExamActionUrl('action_recherche_liste_examen');

        if (!url) {
            return false;
        }

        $.ajax({
            url: url,
            type: 'post',
            data: { choix: choix },
            dataType: 'json',
            success: function(response) {
                // console.log(response);
                var html = '<tr id="row_' + row_id + '">' +
                    '<td>' +
                    '<select class="form-control select_group biologie" data-row-id="' + row_id + '" id="biologie_' + row_id + '" name="biologie[]" style="width:100%;" onchange="getBiologieData(' + row_id + ')">' +
                    '<option value="">Veuillez selectionner un examen dans la liste.</option>';
                $.each(response, function(index, value) {
                    html += '<option value="' + value.numexam + '">' + value.denomination + '</option>';
                });

                html += '</select>' +
                    '</td>' +
                    '<td><input type="text" name="cotation[]" style="color:black; font-weight:bold; font-size:18; text-align:center" id="cotation_' + row_id + '" class="form-control" onkeyup="getTotal(' + row_id + ')" autocomplete="off" disabled></td>' +
                    '<td><input type="text" name="amount[]" style="color:black; font-weight:bold; font-size:18; text-align:center" id="amount_' + row_id + '" class="form-control" disabled><input type="hidden" name="difference_montant[]" id="difference_montant_' + row_id + '" class="form-control"></td>' +
                    '<td><button type="button" class="btn btn-danger btn-icon-compact" title="Retirer" onclick="removeRow(\'' + row_id + '\')"><i class="ti ti-trash"></i></button></td>' +
                    '</tr>';

                if (count_table_tbody_tr >= 1) {
                    $("#biologie_info_table tbody tr:last").after(html);
                } else {
                    $("#biologie_info_table tbody").html(html);
                }

                $(".biologie").select2();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert(jqXHR);
                alert(textStatus);
                alert(errorThrown);
                alert('Erreur survenue dans le processus');
            }

        });

        return false;
    });
});

var choix = $('#choix').val();
var valeur_psang = $('#valeur_psang').val();
$('#montant_prelevement').val(valeur_psang);

if (choix == 'save_imagerie') {
    $('#montant_prelevement').val(0);
    // Recalculer les montants.
    subAmount();
    $('.prelevement_sanguin').hide();
}


$('#sans_prelevement').on('click', function() {

    if ($('#sans_prelevement').is(':checked')) {
        $('#prelevement_sanguin').val(1);
        var mont_prelevement = $('#montant_prelevement').val();
        $('#mont_prelevement').val(mont_prelevement);
        $('#montant_prelevement').val(0);
        // Recalculer les montants.
        subAmount();
    } else {
        $('#prelevement_sanguin').val(0);
        $('#montant_prelevement').val($('#mont_prelevement').val());
        // Recalculer les montants.
        subAmount();
    }
});


function getBiologieData(row_id) {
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

    var examen_id = $("#biologie_" + row_id).val();

    var choix = $('#choix').val();

    var codePresta = $('#codePresta').val();

    var url = getExamActionUrl('action_recherche_facture_examen');

    if (!url) {
        $("#retour_verif").hide();
        return;
    }


    $("#retour_verif").show();
    $("#retour_verif").html(
        '<div class="analyse-radio-loader" role="status" aria-live="polite">' +
            '<div class="analyse-radio-loader__card">' +
                '<span class="analyse-radio-loader__spinner" aria-hidden="true"></span>' +
                '<span>Chargement des informations de l’examen...</span>' +
            '</div>' +
        '</div>'
    );

    if (codePresta.replace(/\s+/g, '') == '') {
        $('#prestataire_accueil').focus();
        $('html, body').animate({ scrollTop: $('#prestataire_accueil').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Choisissez le centre d\'accueil svp.</font>'
        });
        $("#retour_verif").hide();
        removeRow(row_id);
        return;
    }


    if (examen_id.replace(/\s+/g, '') == '') {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir un examen avant de poursuivre.</font>'
        })

        $("#div_msg_payer_difference_montant").html('');

        $('#zone_save').hide('slow');

        return;

    } else {

        $('#zone_save').hide('slow');

        if (choix == 'save_biologie') {

            var codePresta = $("#codePresta").val();
            var codeProduit = $("#codeProduit").val();
            var typeTarifAssure = $("#typeTarifAssure").val();

            $.ajax({
                url: url,
                type: 'post',
                data: { examen_id: examen_id, choix: choix, codePresta: codePresta, typeTarifAssure: typeTarifAssure, codeProduit: codeProduit },
                dataType: 'json',
                success: function(response) {
                    $("#retour_verif").html(response);
                    $("#retour_verif").hide();

                    $("#payerDifference").val(response.payerDifference);
                    //$("#differenceMontant").val(response.differenceMontant);
                    $("#difference_montant_" + row_id).val(response.differenceMontantB);
                    $("#difference_montant_psang").val(response.differenceMontantPsang);

                    $("#cotation_" + row_id).val(response.cotation);
                    $("#valeur_b").val(response.valeurB);
                    $("#montant_prelevement").val($('#prelevement').val());
                    $('#valeur_psang').val($('#prelevement').val());
                    $('#difference_montant_psang').val($('#differencePrelevement').val());
                    $('#familleExamen').val('B');

                    var valeur_b = $('#valeur_b').val();
                    var total = Number(response.cotation) * Number(valeur_b);

                    $("#amount_" + row_id).val(total);

                    // Recalculer les montants.
                    subAmount();
                    if (response.payerDifference == 'oui') {
                        $("#div_msg_payer_difference_montant").html('<div class="alert alert-success d-flex align-items-center" role="alert"><span class="alert-icon text-success me-2"><i class="ti ti-check ti-xs"></i></span>Le calcul effectué ici ne tient pas compte du taux de couverture seulemenent. Une différence de montant s\'ajoute au tcket moderateur.</div>');
                    } else {
                        $("#div_msg_payer_difference_montant").html('');
                    }


                    $('#zone_save').show('slow');
                }, // /success
                error: function(jqXHR, textStatus, errorThrown) {
                    alert(jqXHR);
                    alert(textStatus);
                    alert(errorThrown);
                    alert('Erreur survenue dans le processus');
                }

            }); // /ajax function to fetch the product data

        }

        if (choix == 'save_imagerie') {

            var codePresta = $("#codePresta").val();
            var codeProduit = $("#codeProduit").val();
            var typeTarifAssure = $("#typeTarifAssure").val();

            $.ajax({
                url: url,
                type: 'post',
                data: { examen_id: examen_id, choix: choix, codePresta: codePresta, typeTarifAssure: typeTarifAssure, codeProduit: codeProduit },
                dataType: 'json',
                success: function(response) {

                    $("#retour_verif").html(response);
                    $("#retour_verif").hide();

                    $("#difference_montant_" + row_id).val(response.differenceMontant);
                    $("#difference_montant_psang").val(0);

                    if (response.familleExamen == 'Z') {
                        $("#payerDifference").val(response.payerDifference);

                        $("#cotation_" + row_id).val(response.cotation);
                        $("#valeur_z").val(response.montantPresta);

                        var valeur_z = $('#valeur_z').val();
                        var total = Number(response.cotation) * Number(valeur_z);

                        $("#amount_" + row_id).val(total);
                        $("#amount_value_" + row_id).val(total);

                        $('#familleExamen').val('Z');
                        // Recalculer les montants.
                        subAmount();
                        if (response.payerDifference == 'oui') {
                            $("#div_msg_payer_difference_montant").html('<div class="alert alert-success d-flex align-items-center" role="alert"><span class="alert-icon text-success me-2"><i class="ti ti-check ti-xs"></i></span>Le calcul effectué ici ne tient pas compte du taux de couverture seulemenent. Une différence de montant s\'ajoute au tcket moderateur.</div>');
                        } else {
                            $("#div_msg_payer_difference_montant").html('');
                        }

                    } else {

                        var montant = Number(response.montantPresta);

                        $("#payerDifference").val(response.payerDifference);
                        $("#differenceMontant").val(response.differenceMontant);

                        $("#cotation_" + row_id).val(0);

                        var total = Number(montant);

                        $("#amount_" + row_id).val(total);
                        $("#amount_value_" + row_id).val(total);

                        $('#familleExamen').val('Y');

                        // Recalculer les montants.
                        subAmount();

                        if (response.payerDifference == 'oui') {
                            $("#div_msg_payer_difference_montant").html('<div class="alert alert-success d-flex align-items-center" role="alert"><span class="alert-icon text-success me-2"><i class="ti ti-check ti-xs"></i></span>Le calcul effectué ici ne tient pas compte du taux de couverture seulemenent. Une différence de montant s\'ajoute au tcket moderateur.</div>');
                        } else {
                            $("#div_msg_payer_difference_montant").html('');
                        }
                    }

                    $('#zone_save').show('slow');

                },
                error: function() { alert("Erreur Serveur.."); }

            });

        }
    }

}

function getTotal(row = null) {
    if (row) {
        var total = Number($("#rate_value_" + row).val()) * Number($("#cotation_" + row).val());

        $("#amount_" + row).val(total);
        $("#amount_value_" + row).val(total);

        // Recalculer les montants.
        subAmount();

    } else {
        alert('Aucune ligne !! veuillez actualiser la page SVP.');
    }
}

// Fonction qui permet de calculer les différents montants (Montant total, Ticket Modérateur et Part Assurance).
// Cette fonction est appellée à chaque action de l'utilisateur pour recalculer les différents montants.
function subAmount() {
    // Récuperer le taux de couverture de l'assuré
    var taux_couverture = $('#taux_couverture').val();
    // Récuperer le choix d'action de l'utilisateur (Action concernant une demande de biologie "save_biologie" ou d'imagerie "save_imagerie")
    var choix = $('#choix').val();
    // Récuperer le nombre de ligne que comporte le tableau
    var tableBiologieLength = $("#biologie_info_table tbody tr").length;
    // Déclarer et initialiser les variables
    var totalSubAmount = 0;
    var differenceMontantLigne = 0;
    // Faire une boucle pour récupérer le montant de l'examen et la différence de montant de chaque ligne du tableau
    for (x = 0; x < tableBiologieLength; x++) {
        var tr = $("#biologie_info_table tbody tr")[x];
        var count = $(tr).attr('id');
        count = count.substring(4);
        totalSubAmount = Number(totalSubAmount) + Number($("#amount_" + count).val());
        differenceMontantLigne = Number(differenceMontantLigne) + Number($("#difference_montant_" + count).val());
    }

    // Récupérer le montant du prélèvement ou le mettre à zero si le choix concerne l'imagerie
    if (choix == 'save_biologie') {
        var montant_prelevement = $('#montant_prelevement').val();
        $('.zone_prelevement').show('slow');
    } else {
        var montant_prelevement = 0;
        $('.zone_prelevement').hide('slow');
    }

    // Ajouter le montant du prélèvement au montant total des examens sélectionnés
    totalSubAmount = totalSubAmount + Number(montant_prelevement);

    // Cacher la zone concernant le bouton d'envoi de la demande s'il n'y a aucune ligne dans le tableau ou si le montant total est inférieur ou égal à zero.
    if ((tableBiologieLength <= 0) || (totalSubAmount <= 0)) {
        $('#zone_save').hide('slow');
    }

    // Affecter le montant total à l'input prevu pour afficher le montant total
    $("#montant_total").val(totalSubAmount);

    // Difference de montant entre le prestataire et l'assuré
    var differenceMontantPsang = $('#difference_montant_psang').val() * 1;
    var differenceMontant = differenceMontantPsang + differenceMontantLigne;
    var payerDifference = $('#payerDifference').val();

    // Mettre la variable de la difference de montant à zero si l'assuré ne doit pas supporter la différence de montant
    if (payerDifference == 'non') {
        differenceMontant = 0;
    }

    // Calcul du ticket modérarteur
    var valeur_taux = (100 - taux_couverture) / 100;
    var ticket_moderateur = ((Number($("#montant_total").val())) * valeur_taux) + Number(differenceMontant);

    // Affecter le montant du ticket moderateur à l'input prevu pour afficher la part de l'assuré (Ticket Modérateur)
    $("#ticket_moderateur").val(ticket_moderateur);

    // Calcul de la part de l'assurance
    var ticket_moderateur_brut = (Number($("#montant_total").val())) * valeur_taux;
    var part_assurance = (Number(totalSubAmount) - ticket_moderateur_brut) - Number(differenceMontant);

    // Affecter le montant de la part de l'assurance à l'input prevu pour afficher la part de l'assurance (Part Assurance)
    $("#part_assurance").val(Number(part_assurance));

}

// Fonction supprimer une ligne du tableau.
function removeRow(tr_id) {
    $("#biologie_info_table tbody tr#row_" + tr_id).remove();
    // Recalculer les montants.
    subAmount();
}

// Fonction supprimer le tableau entier.
function removeTable() {
    $("#biologie_info_table tbody tr").remove();
    // Recalculer les montants.
    subAmount();
}
