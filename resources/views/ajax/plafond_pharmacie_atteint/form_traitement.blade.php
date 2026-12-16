@php use App\Models\All_model; $all_model = new All_model(); @endphp
<style>
    .modern-card-form {
        background: linear-gradient(120deg, #e3f2fd 0%, #f8fafc 100%);
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(88,184,229,0.10), 0 1.5px 6px rgba(0,0,0,0.07);
        padding: 24px 18px 18px 18px;
        margin-bottom: 32px;
        border: 2px solid #58b8e5;
    }
    .modern-section-form {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.10);
        border: 1.5px solid #58b8e5;
        margin-bottom: 18px;
        padding: 18px 12px 8px 12px;
    }
    .modern-badge-form {
        background: #58b8e5;
        color: #fff;
        border-radius: 8px;
        font-size: 12pt;
        padding: 6px 14px;
        margin: 2px 4px;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(88,184,229,0.10);
        display: inline-block;
    }
    .modern-badge-form.red {
        background: #e53935;
        color: #fff;
    }
    .modern-input-form {
        border-radius: 8px;
        border: 1.5px solid #58b8e5;
        font-size: 1.08rem;
        padding: 8px 12px;
        margin-bottom: 8px;
        background: #f8fafc;
        color: #1a3557;
        box-shadow: 0 1px 4px rgba(88,184,229,0.08);
    }
    .modern-btn-form {
        border-radius: 20px;
        font-weight: 600;
        font-size: 1.08rem;
        padding: 8px 22px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.15);
        margin: 0 8px 8px 0;
        background: linear-gradient(90deg, #58b8e5 0%, #6dd5ed 100%);
        color: #fff;
        border: none;
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn-form:hover {
        background: #1a3557;
        color: #fff;
    }
    .modern-btn-cancel {
        background: linear-gradient(90deg, #e53935 0%, #ffb199 100%);
        color: #fff;
        border: none;
    }
    .modern-btn-cancel:hover {
        background: #b71c1c;
        color: #fff;
    }
    .modern-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a3557;
        margin-bottom: 10px;
    }
</style>
<div class="col-12 modern-card-form">
    <div class="modern-section-form">
        <div class="row">
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Matricule :</label>
                <span class="modern-badge-form">{{$matricule}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Nom :</label>
                <span class="modern-badge-form">{{$nom_fam}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Prénoms :</label>
                <span class="modern-badge-form">{{$prenoms}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Société :</label>
                <span class="modern-badge-form">{{$nomcli}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Produit :</label>
                <span class="modern-badge-form">{{$libprod}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Sous traitement ?</label>
                <span class="modern-badge-form red">{{$statut_patho}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Contact :</label>
                <span class="modern-badge-form">{{$tel}}</span>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label modern-section-title">Consommation :</label>
                <span class="modern-badge-form">{{number_format($montant_conso, 0, ',', '.')}}</span>
            </div>
        </div>
    </div>
    @if($statut_patho == 'OUI')
        @php $pathologie = $all_model->les_pathologies_declarees($matricule); @endphp
    @else
        @php $pathologie = []; @endphp
    @endif
    @if(count($pathologie) > 0)
    <div class="modern-section-form">
        <div class="modern-section-title" style="color:#e53935;">Pathologies déclarées :</div>
        <div>
            @foreach($pathologie as $value)
            <span class="modern-badge-form">[{{$value->codpat}}] {{$value->libelle}}</span>
            @endforeach
        </div>
    </div>
    @endif
    @if(count($historique_autorisation) > 1)
    <div class="modern-section-form">
        <div class="modern-section-title">Historique des autorisations :</div>
        <div>
            @foreach($historique_autorisation as $value)
            <span class="modern-badge-form">Le {{date_fr($value->date_traite)}} : Mensuel {{$value->ancien_plafond_mensuel}} | Annuel {{$value->ancien_plafond_annuel}}</span>
            @endforeach
        </div>
    </div>
    @endif
    <div class="modern-section-form">
        <div class="row">
            <div class="col-md-5 mb-2">
                <label for="obs" class="form-label modern-section-title">Observation *</label>
                <input autocomplete="off" class="form-control modern-input-form" type="text" id="obs" placeholder="Observation">
            </div>
            <div class="col-md-5 mb-2">
                <label for="message" class="form-label modern-section-title">Message à envoyer</label>
                <input autocomplete="off" class="form-control modern-input-form" type="text" id="message" placeholder="Message">
            </div>
            <div class="col-md-2 mb-2">
                <label for="contact" class="form-label modern-section-title">Contact</label>
                <input autocomplete="off" class="form-control modern-input-form" type="text" id="contact" placeholder="10 chiffres">
            </div>
        </div>
    </div>
    <div class="mb-3"></div>
    <div class="btn_afficher" id="div_btn_recherche" style="background: #e3f2fd; border-radius: 10px; width: 100%;">
        <br>
        <center>
            <button onclick="valider_autorisation('{{$matricule}}');" type="button" class="modern-btn-form btn-success waves-effect waves-light">
                <i class="ti ti-check me-1"></i> Valider autorisation
            </button>
            <button onclick="affiche_plafonds_atteints('retour');" type="button" class="modern-btn-form modern-btn-cancel waves-effect waves-light">
                <i class="ti ti-x me-1"></i> Annuler
            </button>
        <center>
        <br>
    </div>
</div>
<div id="div_retour_valid"></div>
<input type="hidden" id="action_valider_autorisation" value="{{('valider_autorisation')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function valider_autorisation(matricule)
    {
        var obs = $("#obs").val();
        var message = $("#message").val();
        var contact = $("#contact").val();
        if (obs.replace(/\s+/g, '') == '')
        {
            $("#obs").focus();
            $("#div_retour_valid").html("<br><span style='color: red; font-weight: bold;'>Saisissez une observation svp.</span>");
            return;
        }else{$("#div_retour_valid").html("");}
        if (message.replace(/\s+/g, '') != '')
        {
            if ((contact.replace(/\s+/g, '') == '') || (isNaN(contact)) || (contact.length != 10))
            {
                $("#contact").focus();
                $("#div_retour_valid").html("<br><span style='color: red; font-weight: bold;'>Saisissez un contact à 10 chiffres svp ou videz le champ message.</span>");
                return;
            }else{$("#div_retour_valid").html("");}
        }
        $("#div_btn_recherche").hide(150);
        $("#div_retour_valid").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_valider_autorisation").val(),
            data: {
                    'obs': obs,
                    'message': message,
                    'contact': contact,
                    'matricule': matricule
                  },
            type: 'post',
            success: function(response) {
                affiche_plafonds_atteints('retour');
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
