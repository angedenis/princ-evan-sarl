@php $n_ligne = 0; @endphp
@if(count($donnees) > 0)
<style>
    .modern-card-base {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 2px solid #5bccf6;
        padding: 2rem 1rem 1.5rem 1rem;
        margin-bottom: 1.5rem;
    }
    .modern-label-base {
        font-size: 1rem;
        color: #073460;
        font-weight: 500;
        margin-bottom: 0.3em;
    }
    .modern-input-base {
        font-weight: 700;
        border-radius: 8px;
        border: 1.5px solid #5bccf6;
        background: #f8fafc;
        text-align: center;
        font-size: 1.1rem;
        transition: border-color 0.2s;
        color: red;
    }
    .modern-input-base:focus {
        border-color: #073460;
        box-shadow: 0 0 0 2px #5bccf6;

    }
    .modern-btn-base {
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn-base:hover {
        background: #073460 !important;
        color: #fff !important;
    }
    @media (max-width: 768px) {
        .modern-card-base {
            padding: 0.5rem 0.2rem;
            border-radius: 6px;
        }
        .modern-input-base {
            font-size: 1rem;
        }
        .modern-btn-base {
            font-size: 1rem;
        }
    }
</style>
<div class="row modern-card-base g-3">
    @foreach($donnees as $value)
    @php $n_ligne++; @endphp
    <div class="col-md-2 col-6 mb-2">
        <input value="{{$value->codprod}}" disabled autocomplete="off" class="form-control modern-input-base" type="text" id="codprod_{{$n_ligne}}">
        <div class="modern-label-base text-center mt-1">Code</div>
    </div>
    <div class="col-md-5 col-12 mb-2">
        <input value="{{$value->libprod}}" disabled autocomplete="off" class="form-control modern-input-base" type="text">
        <div class="modern-label-base text-center mt-1">Produit</div>
    </div>
    <div class="col-md-2 col-6 mb-2">
        <input value="{{number_format($value->mtprod, 0, ',', '.')}} F" disabled autocomplete="off" class="form-control modern-input-base" type="text">
        <div class="modern-label-base text-center mt-1">Tarif actuel</div>
    </div>
    <div class="col-md-3 col-12 mb-2">
        <input autocomplete="off" class="form-control champ_positif modern-input-base" type="text" id="nouveau_montant_{{$n_ligne}}" placeholder="Montant à modifier">
        <div class="modern-label-base text-center mt-1">Nouveau montant</div>
    </div>
    @endforeach
</div>
<div id="boutons_modifie" class="mt-3">
    <div class="d-flex justify-content-center">
        <button onclick="modifier_tarif_base();" type="button" class="btn rounded-pill btn-linkedin px-4 py-2 shadow-sm modern-btn-base">
            <i class="tf-icons ti ti-edit ti-xs me-1"></i> Modifier les tarifs de base
        </button>
    </div>
</div>
<div id="div_retour_modifie_tarif"></div>
<input type="hidden" id="n_ligne" value="{{$n_ligne}}">
<input type="hidden" id="numcli" value="{{$numcli}}">
<input type="hidden" id="action_modifier_tarif_base" value="{{('modifier_tarif_base')}}">

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });

    function modifier_tarif_base()
    {
        var n_ligne = $('#n_ligne').val();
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
        var nouveau_tarif_base = [];
        for(i = 1; i <= n_ligne; i++)
        {
            var valeur = $('#codprod_'+i).val()+'|'+$('#nouveau_montant_'+i).val();
            nouveau_tarif_base.push(valeur);
        }
        $('#boutons_modifie').hide(80);
        $("#div_retour_modifie_tarif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_modifier_tarif_base").val(),
            data: {
                    'nouveau_tarif_base': nouveau_tarif_base
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour_modifie_tarif").html(response);
                $('#boutons_modifie').show(80);
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.<br><br><strong>Seules les valeurs supérieures à 0 ont été prises en compte.</strong></font>'
                })
                affiche_la_tarification_base($("#numcli").val());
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
@else
    <strong>Aucun produit trouvé pour ce client.</strong>
@endif
