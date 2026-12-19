
<style>
    .custom-card-optique {
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #e3f2fd 0%, #f8fafc 100%);
        box-shadow: 0 4px 24px 0 rgba(88, 184, 229, 0.15), 0 1.5px 6px 0 rgba(0,0,0,0.08);
        width: 100%;
        margin-bottom: 24px;
        padding: 24px 32px 18px 32px;
    }
    .custom-card-optique .card-header {
        background: transparent;
        border: none;
        padding: 0;
        margin-bottom: 18px;
    }
    .custom-badge-optique {
        font-size: 1.1rem;
        background: linear-gradient(90deg, #58b8e5 0%, #00c6fb 100%);
        color: #fff;
        border-radius: 8px;
        padding: 10px 18px;
        box-shadow: 0 2px 8px 0 rgba(88, 184, 229, 0.10);
        margin-bottom: 18px;
        display: inline-block;
    }
    .custom-select-optique {
        width: 100%;
        border-radius: 8px;
        border: 1.5px solid #58b8e5;
        padding: 10px 12px;
        font-size: 1rem;
        background: #fff;
        box-shadow: 0 1px 4px 0 rgba(88, 184, 229, 0.07);
        margin-bottom: 10px;
        transition: border-color 0.2s;
    }
    .custom-select-optique:focus {
        border-color: #00c6fb;
        outline: none;
    }
    #div_retour_bon_optique.custom-card-retour {
        background: #f8fafc;
        border-radius: 12px;
        box-shadow: 0 2px 12px 0 rgba(88, 184, 229, 0.10);
        border: 1.5px solid #58b8e5;
        margin-top: 20px;
        min-height: 80px;
        padding: 18px 24px;
    }
    @media (max-width: 600px) {
        .custom-card-optique, #div_retour_bon_optique.custom-card-retour {
            padding: 12px 6px;
        }
    }
</style>

<div class="custom-card-optique">
    <div class="row card-header">
        <span class="custom-badge-optique">
            Veuillez sélectionner uniquement les prises en charge dont vous déposez les équipements.
        </span>
        <div class="col-md-12 mb-2 mb-md-0">
            <select id="numbons" class="custom-select-optique select2" multiple>
                @foreach($donnees as $value)
                    <option value="{{$value->numbon}}|{{$value->montant}}|{{$value->numcli}}|{{$value->nomcli}}|{{$value->matricule}}|{{$value->nomassure}}|{{$value->datebon}}|{{$value->codcomp}}|{{$value->facture ?? 0}}|{{$value->numrecep ?? ''}}">
                        {{$value->numbon}} : {{number_format($value->montant, 0, ',', '.')}} F.CFA{{ ($value->facture ?? 0) == 1 ? ' ✓ Déjà facturé' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div id="div_retour_bon_optique" class="col-12 custom-card-retour"></div>

<input type="hidden" id="periode_facture" value="{{$periode_facture ?? ''}}">
<input type="hidden" id="codpresta_facturation_selectionne" value="{{ $codpresta_facturation ?? '' }}">
<input type="hidden" id="type_facturation_selectionne" value="{{ $type_de_facturation ?? '' }}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_ajout_bon_facturation_mensuelle_optique" value="{{('ajout_bon_facturation_mensuelle_optique')}}">
<script>
    $(document).ready(function() {
        $("#numbons").on("change", function()
        {
            var numbons = $("#numbons").val();
            var periode_facture = $("#periode_facture").val();
            var url = $("#action_ajout_bon_facturation_mensuelle_optique").val();
            $("#div_retour_bon_optique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

            // alert(numbons); return;
            $.ajax({
                url: url,
                data: {'numbons': numbons, 'periode_facture': periode_facture},
                type: 'post',
                success: function(response) {
                    $('#div_retour_bon_optique').html(response);
                    return;
                },
                statusCode: {
                    404: function() {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'error',
                            title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                            showConfirmButton: true,

                            timer: 10000
                        })
                        return;
                    }
                },
                error: function(x, xs, xt) {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                        showConfirmButton: true,

                        timer: 10000
                    })
                    return;
                }
            });
        });
    });
</script>
