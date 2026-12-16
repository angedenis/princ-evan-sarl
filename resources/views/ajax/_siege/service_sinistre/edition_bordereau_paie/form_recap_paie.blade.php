<form id="recep_form" method="POST">
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="alert alert-info align-items-center" role="alert">
                    <div class="row">
                        <div class="col-md-4">
                            <select id="type_bordereau" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez le type de bordereau</option>
                                <option value="pharmacie">Bordereau de paie des pharmacies</option>
                                <option value="clinique_privee">Bordereau de paie des cliniques privées</option>
                                <option value="centre_public">Bordereau des centres publiques</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input autocomplete="off" name="titre_document" style="font-weight: bold;" id="titre_document" class="form-control" type="text" placeholder="TITRE DU DOCUMENT" value="DETAILS DU BORDEREAU DE PAIE">
                        </div>
                        <div id="div_btn_bordereau_paie" class="col-md-4">
                            <button onclick="recherche_donnees_details_bordereau_paie();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-success waves-effect waves-light">
                                <i class="tf-icons ti ti-printer ti-xs me-1"></i> Imprimer les détails
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<div id="retour_imprime_ajout_bordereau_paie"></div>

<input type="hidden" id="action_recherche_donnees_details_bordereau_paie" value="{{('recherche_donnees_details_bordereau_paie')}}">
<input type="hidden" id="action_etat_details_bordereau_paie" value="{{('etat_details_bordereau_paie')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function recherche_donnees_details_bordereau_paie()
    {
        var type_bordereau = $("#type_bordereau").val();
        var titre_document = $("#titre_document").val();

        if(type_bordereau == '0')
        {
            $("#retour_imprime_ajout_bordereau_paie").html('<span style="color: red; font-weight: 900;">Sélectionnez le type de prestataire svp.</span>');
            $("#type_bordereau").focus();
            return;
        }

        $("#div_btn_bordereau_paie").hide(80);
        $("#retour_imprime_ajout_bordereau_paie").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        
        $.ajax({
            url: $("#action_recherche_donnees_details_bordereau_paie").val(),
            data: {'type_bordereau': type_bordereau, 'titre_document': titre_document},
            type: 'post',
            success: function(response) {
                $("#retour_imprime_ajout_bordereau_paie").html(response);
                $("#div_btn_bordereau_paie").show(80);

                if(response != '<span style="color: red;">Aucune donnée trouvée.</span>')
                {
                    var redirection = $("#action_etat_details_bordereau_paie").val();
                    window.open(redirection, "_blank");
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
</script>

