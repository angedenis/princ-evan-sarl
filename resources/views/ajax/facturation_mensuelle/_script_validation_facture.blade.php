{{-- Validation de la facture mensuelle (prestataire) : bons détachés, liste des bons contrôlée par le serveur,
     messages d'erreur métier. Inclus par les tableaux de facturation mensuelle (standard et optique). --}}
<script>
// Propre à cette page : remplace la version du JS global (dashboard_scripts_du_dashboard_3.min.js)
function valider_imprimer_facture_mensuelle(montant_total_facture) {

    var numero_facture_presta = $("#numero_facture_presta").val();
    var montant_facture_presta = $("#montant_facture_presta").val();
    var periode_facture = $("#periode_facture").val();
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

    // Bons rattachés à la facture (les bons « détachés » restent disponibles pour une facturation ultérieure)
    if ($('.invoice-bon-row[data-bon-numbon]').length > 0 && $('.invoice-bon-row[data-bon-numbon]').not('.invoice-bon-detache').length === 0) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Tous les bons sont détachés : rattachez au moins un bon pour établir la facture.</font>'
        })
        return;
    }

    if (numero_facture_presta.replace(/\s+/g, '') == '') {
        $("#numero_facture_presta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de votre facture adressée à SOGEMAD svp.</font>'
        })
        return;
    }

    if ((montant_facture_presta.replace(/\s+/g, '') == '') || (isNaN(montant_facture_presta)) || (montant_facture_presta.replace(/\s+/g, '') <= '0')) {
        $("#montant_facture_presta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le montant de votre facture est obligatoire et doit être supérieur à 0 F.CFA.</font>'
        })
        return;
    }

    if (montant_total_facture * 1 != montant_facture_presta * 1) {
        $("#montant_facture_presta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le montant de la facture que vous deposez doit être égal à celui du bordereau.<br> Si ce n\'est pas le cas, alors veuillez nous contacter aux contacts suivants pour obtenir de l\'aide : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.</font>'
        })
        return;
    }

    var bordereauWindow = null;
    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment valider la facture avec le montant " + montant_total_facture + " F.CFA ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3aba73',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui valider la facture',
        cancelButtonText: 'Non',
        preConfirm: function() {
            bordereauWindow = window.open('about:blank', '_blank');
            if (bordereauWindow) {
                window.focus();
            }
        },
    }).then((result) => {
        if (result.isConfirmed) {
            var url = $('#action_valider_imprimer_facturation_mensuelle').val();

            const generationToast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false
            });
            generationToast.fire({
                icon: 'info',
                title: 'Génération du bordereau en cours...'
            });
            $("#div_lien_imprime").hide();

            // Bons affichés (source + numéro) : le serveur vérifie qu'ils sont toujours facturables
            var bons_affiches = [];
            $('.invoice-bon-row[data-bon-numbon]').not('.invoice-bon-detache').each(function() {
                bons_affiches.push({
                    source: $(this).attr('data-bon-source') || '',
                    numbon: $(this).attr('data-bon-numbon') || ''
                });
            });
            var type_selectionne = $('#type_facturation_selectionne').last().val() || (typeof type_de_facturation !== 'undefined' ? type_de_facturation : '');

            $.ajax({
                url: url,
                data: {
                    'codpresta': $('#codpresta_facturation_selectionne').last().val() || '',
                    'type_de_facturation': type_selectionne,
                    'periode_facture': periode_facture,
                    'numero_facture_presta': numero_facture_presta,
                    'montant_total': montant_total_facture,
                    'bons': bons_affiches,
                },
                type: 'post',
                dataType: 'json',
                success: function(response) {
                    if (!response || response.success !== true || !response.pdf_url) {
                        if (bordereauWindow && !bordereauWindow.closed) {
                            bordereauWindow.close();
                        }
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'La validation a échoué',
                            text: response && response.message ? response.message : 'Le bordereau n\'a pas pu être généré.',
                            showConfirmButton: false,
                            timer: 7000,
                            timerProgressBar: true
                        });
                        return;
                    }

                    var $formulaireFacture = $('#div_form_historique');
                    var printUrl = response.pdf_url;
                    if ($formulaireFacture.length) {
                        var $confirmation = $('<div>', {
                            class: 'alert alert-success d-flex align-items-center invoice-validation-success-state',
                            role: 'status'
                        });
                        $confirmation.append($('<i>', {
                            class: 'ti ti-circle-check',
                            'aria-hidden': 'true'
                        }));
                        $confirmation.append($('<span>').text(response.message));
                        $confirmation.append($('<a>', {
                            href: printUrl,
                            target: '_blank',
                            rel: 'noopener',
                            class: 'btn btn-success btn-sm ms-auto'
                        }).text('Ouvrir le bordereau'));

                        $formulaireFacture.replaceWith($confirmation);
                        $('.invoice-billing-heading h3').text('Facture validée');
                        $('.invoice-billing-heading span').text('Le bordereau est prêt à être imprimé.');
                        $('#tableau thead th:first').text('Statut');
                        $('.invoice-row-actions').each(function() {
                            $(this).empty().append(
                                $('<span>', { class: 'invoice-validated-badge' })
                                    .append($('<i>', { class: 'ti ti-circle-check', 'aria-hidden': 'true' }))
                                    .append(document.createTextNode(' Validé'))
                            );
                        });
                    }

                    $("#div_lien_imprime").show();
                    $("#lien_imprime").attr('href', printUrl);
                    if (bordereauWindow && !bordereauWindow.closed) {
                        bordereauWindow.location.href = printUrl;
                        bordereauWindow.focus();
                    }

                    const successToast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 6500,
                        timerProgressBar: true,
                        background: '#ffffff',
                        color: '#19364c',
                        iconColor: '#198754',
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer);
                            toast.addEventListener('mouseleave', Swal.resumeTimer);
                        }
                    });
                    successToast.fire({
                        icon: 'success',
                        title: 'Facture validée',
                        text: response.message
                    });
                    //  window.open($("#url_de_base").val() + 'imprimer_details_bordereau', '_blank'); // Pour imprimer les détails du bordereau
                    return;
                },
                error: function(x, xs, xt) {
                    if (bordereauWindow && !bordereauWindow.closed) {
                        bordereauWindow.close();
                    }
                    // Erreur métier (numéro déjà utilisé, bons déjà facturés, total modifié...) : on affiche le message du serveur
                    var message = (x.responseJSON && x.responseJSON.message) ? x.responseJSON.message : 'Erreur serveur, actualisez la page svp.';
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: 'La facture n\'a pas été enregistrée',
                        text: message,
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            });
        }
    })
}
</script>
