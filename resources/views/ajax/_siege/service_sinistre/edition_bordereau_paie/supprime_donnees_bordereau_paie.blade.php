<form id="recep_form" method="POST">
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="alert alert-info align-items-center" role="alert">
                    <div class="row">
                        <div class="col-md-6">
                            <select id="type_bordereau" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez le type de bordereau</option>
                                <option value="pharmacie">Bordereau de paie des pharmacies</option>
                                <option value="clinique_privee">Bordereau de paie des cliniques privées</option>
                                <option value="centre_public">Bordereau des centres publiques</option>
                            </select>
                        </div>
                        <div id="div_btn_bordereau_paie" class="col-md-6">
                            <button onclick="supprimer_donnees_bordereau_paie();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                <i class="tf-icons ti ti-trash ti-xs me-1"></i> Supprimer les données
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<div id="retour_suppression_bp"></div>

<input type="hidden" id="action_supprimer_donnees_bordereau_paie" value="{{('supprimer_donnees_bordereau_paie')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function supprimer_donnees_bordereau_paie()
    {
        var type_bordereau = $("#type_bordereau").val();

        if(type_bordereau == '0')
        {
            $("#retour_suppression_bp").html('<span style="color: red; font-weight: 900;">Sélectionnez le type de prestataire svp.</span>');
            $("#type_bordereau").focus();
            return;
        }

        $("#div_btn_bordereau_paie").hide(80);
        $("#retour_suppression_bp").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        
        $.ajax({
            url: $("#action_supprimer_donnees_bordereau_paie").val(),
            data: {'type_bordereau': type_bordereau},
            type: 'post',
            success: function(response) {
                $("#retour_suppression_bp").html(response);
                $("#div_btn_bordereau_paie").show(80);

                if(response != '<span style="color: red;">Aucune donnée trouvée.</span>')
                {
                    $("#retour_suppression_bp").html('<span style="color: green; font-weight: 900;">Toutes les données ont été supprimées avec succès.</span>');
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

