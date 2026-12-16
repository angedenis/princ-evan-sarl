<style>
    .card.mb-4 {
        border-radius: 18px !important;
        box-shadow: 0 6px 24px rgba(32, 72, 112, 0.10) !important;
        border: 1.5px solid #5bccf6 !important;
        max-width: 100%;
        margin: 0 auto;
        background: #fafdff;
        padding: 0.5em 0.5em 1.5em 0.5em;
    }
    .card-body {
        padding: 2em 1.5em 1.5em 1.5em;
    }
    .form-label {
        color: #204870;
        font-weight: 600;
        font-size: 1.08em;
        margin-bottom: 0.2em;
    }
    .form-control {
        border-radius: 8px !important;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.07);
        font-size: 1.08em;
    }
    #numbon {
        color: #e74c3c !important;
        text-align: center;
        font-weight: bold;
        font-size: 1.1em !important;
    }
    .btn-danger {
        border-radius: 22px !important;
        font-weight: 700;
        font-size: 1.08em;
        padding: 0.7em 2.1em;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        border: none;
    }
    .btn-danger:hover {
        filter: brightness(1.10);
        box-shadow: 0 6px 18px rgba(91, 204, 246, 0.18);
        transform: translateY(-2px) scale(1.03);
    }
    .row { align-items: center; }
    @media (max-width: 900px) {
        .card-body { padding: 1em 0.3em; }
        .form-label { font-size: 1em; }
        .form-control { font-size: 1em; }
        .btn-danger { font-size: 1em; padding: 0.5em 1.2em; }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-trash'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 2px;" class="col-md-2">
                            <label for="numbon" class="form-label" style="font-size: 12pt;">
                                <strong>Numéro du bon * :</strong>
                            </label>
                        </div>
                        <div class="col-md-3">
                            <input class="form-control" type="text" value="" id="numbon" placeholder="Saisir le numéro du bon" onkeypress="return activate_number(event);" autocomplete="off">
                            <small id="numbonHelp" class="form-text text-muted"></small>
                        </div>
                        <div id="div_matricule" class="col-md-3">
                            <input class="form-control" type="text" value="" id="matriculeSaisi" placeholder="Saisir le matricule du malade">
                        </div>
                        <div id="boutons" class="col-md-2 d-flex justify-content-center mb-2">
                            <button type="button" onclick="suppression_bon_pharmacie_formulaire();" class="btn btn-danger waves-effect waves-light">
                                <i class='menu-icon tf-icons ti ti-trash'></i> Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function(){
        $('#div_matricule').hide();
        $('#div_codpresta').hide();
        $('#div_confort').hide();
        $('#boutons_2').hide();

        function validateNumbon() {
            var val = $('#numbon').val();
            var help = '';
            var valid = true;
            // Contrôle : doit finir par A, lettres/chiffres uniquement, longueur min 6
            if(!val) {
                help = 'Veuillez saisir le numéro du bon.';
                valid = false;
            } else if(!/^[0-9A-Za-z]+$/.test(val)) {
                help = 'Le numéro ne doit contenir que des lettres et chiffres.';
                valid = false;
            } else if(val.length < 6) {
                help = 'Le numéro du bon doit contenir au moins 6 caractères.';
                valid = false;
            } else if(!val.match(/[aA]$/)) {
                help = 'Le numéro doit se terminer par la lettre A.';
                valid = false;
            } else {
                help = '<span style="color:green">Numéro du bon valide !</span>';
            }
            $('#numbonHelp').html(help);
            if(valid) {
                $('#numbon').removeClass('is-invalid').addClass('is-valid');
            } else {
                $('#numbon').removeClass('is-valid').addClass('is-invalid');
            }
            return valid;
        }

        // Validation en temps réel
        $('#numbon').on('input', function() {
            var val = $(this).val();
            // Ajout automatique du A si l'utilisateur tape 7 caractères sans A
            if(val.length > 0 && !val.match(/[aA]$/) && val.length >= 7) {
                $(this).val(val + 'A');
            }
            validateNumbon();
        });
        $('#numbon').on('blur', function() {
            // Ajout automatique du A si besoin
            var val = $(this).val();
            if(val && !val.match(/[aA]$/)) {
                $(this).val(val + 'A');
            }
            validateNumbon();
        });
        // Validation au clic sur le bouton
        $('#boutons button').on('click', function(e){
            if(!validateNumbon()) {
                e.preventDefault();
                $('#numbon').focus();
            }
        });
    });
</script>
