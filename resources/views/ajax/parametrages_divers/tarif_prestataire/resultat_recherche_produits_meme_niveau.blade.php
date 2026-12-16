@php use App\Models\All_model; $all_model = new All_model(); @endphp

@if(count($donnees_produits) > 0)
    <div class="mb-3"></div>
    <div class="row">
        <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div style="overflow:auto; width:100%; max-height:52vh; min-height:250px; border-radius:5px">
                <div class="card-datatable text-nowrap">
                    <br>
                    <div class="alert alert-primary align-items-center" role="alert">
                        <div class="row">
                            <div class="col-md-4">
                                <span class="alert-icon text-primary me-2">
                                    <i class="ti ti-check ti-xs"></i>
                                </span>
                                <strong>Produit sélectionné : {{$codprod}} - {{$libprod}} / Niveau : {{$niv}}.</strong>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-warning align-items-center" role="alert">
                        <div class="row">
                            <div class="col-md-4">
                                <span class="alert-icon text-warning me-2">
                                    <i class="ti ti-circle ti-xs"></i>
                                </span>
                                <strong>Sélectionnez un produit dans le tableau pour enregistrer ses tarifs sur {{$libprod}}</strong>
                            </div>
                        </div>
                    </div>
                    <table id="tableau_produits" class="table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th></th>
                                <th><strong><center>CLIENT</center></strong></th>
                                <th><strong><center>CODE PRODUIT</center></strong></th>
                                <th><strong><center>LIBELLE PRODUIT</center></strong></th>
                                <th><strong><center>NIVEAU</center></strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donnees_produits as $value)
                            <tr>
                                <td>
                                    <center>
                                        <label class="switch">
                                            <input name="produit_selectionne" onclick="ajoute_le_produit_pour_tarification();" type="radio" class="switch-input produit_selectionne" value="{{$value->codprod}}">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </center>
                                </td>
                                <td>
                                    <strong><center>{{$value->nomcli}}</center></strong>
                                </td>
                                <td>
                                    <strong><center>{{$value->codprod}}</center></strong>
                                </td>
                                <td>
                                    <span style="font-size: 13pt; width: 100%;" class="badge bg-label-primary me-1"><strong>{{$value->libprod}}</strong></span>
                                </td>
                                <td width="15%">
                                    <center><span style="font-size: 13pt;" class="badge bg-label-primary me-1">{{$value->numniv}}</span></center>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mb-3"></div>
        <div class="col-md-12 col-form-label">
            <div class="btn_afficher" id="div_btn_enregistre" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button onclick="enregistrer_tarifs_client();" type="button" class="btn btn-success waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <i class="ti ti-plus me-1"></i>
                        Enregistrer les tarifs
                    </button>
                    <button onclick="appelle_page('parametrages_divers');" type="button" class="btn btn-youtube waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <i class="ti ti-x  me-1"></i>
                        Annuler
                    </button>
                <center>
                <br>
            </div>
        </div>
        
        <div id="retour_enregistre_tarif_client" class="mb-3"></div>
    </div>
    <input type="hidden" id="autorisation_aux_garanties" value="oui">
@else
<br>
<div class="alert alert-warning" role="alert">
    Aucun produit trouvé pour les critères renseignés.
</div>
@endif
<input type="hidden" id="action_enregistre_tarif_client" value="{{('enregistre_tarif_client')}}">
<input type="hidden" id="codprod_new" value="{{$codprod}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau_produits').DataTable({
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "Tout afficher"] ],
            "pageLength": -1
        });
    });

    function enregistrer_tarifs_client()
    {
        var valeur_produit_selectionne = "";
        var type_tarif = $('#type_tarif').val();
        var codprod_new = $('#codprod_new').val();
        var produit_selectionne = $('.produit_selectionne');

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 300000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        produit_selectionne.each
        (
            function()
            {
                if ($(this).is(':checked'))
                {
                    valeur_produit_selectionne = $(this).val();
                }
            }
        );

        if(type_tarif == '0')
        {
            $('#type_tarif').focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le tarif appliqué svp.</font>'
            })
            return;
        }

        if(valeur_produit_selectionne == '')
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un produit dans le tableau svp.</font>'
            })
            return;
        }

        $("#div_btn_enregistre").hide(150);
        $("#retour_enregistre_tarif_client").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_enregistre_tarif_client").val(),
            data: {
                'type_tarif': type_tarif,
                'valeur_produit_selectionne': valeur_produit_selectionne,
                'codprod_new': codprod_new
            },
            type: 'post',
            success: function(response) {
                $("#div_rechercher_afficher_resultat_etat_comptabilite").show();
                $("#div_btn_enregistre").show(150);
                $("#retour_enregistre_tarif_client").html(response);

                if ($("#status").val() == 'erreur')
                {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    });
                    return;
                }else
                {
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                    });
                    appelle_page('enregistrer_tarif_prestataire');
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

