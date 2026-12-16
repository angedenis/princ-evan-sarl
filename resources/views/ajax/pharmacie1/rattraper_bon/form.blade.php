<style>
    #boutons_2 { display: none !important; }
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
    .col-form-label {
        color: #204870;
        font-weight: 600;
        font-size: 1.08em;
        margin-bottom: 0.2em;
    }
    .form-control, .form-select {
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
    .btn-success, .btn-primary {
        border-radius: 22px !important;
        font-weight: 700;
        font-size: 1.08em;
        padding: 0.7em 2.1em;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        border: none;
    }
    .btn-success:hover, .btn-primary:hover {
        filter: brightness(1.10);
        box-shadow: 0 6px 18px rgba(91, 204, 246, 0.18);
        transform: translateY(-2px) scale(1.03);
    }
    .row {
        align-items: center;
    }
    @media (max-width: 900px) {
        .card-body { padding: 1em 0.3em; }
        .col-form-label { font-size: 1em; }
        .form-control, .form-select { font-size: 1em; }
        .btn-success, .btn-primary { font-size: 1em; padding: 0.5em 1.2em; }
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
            <i class='menu-icon tf-icons ti ti-reload'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <label for="numbon" class="col-md-2 col-form-label"><strong>Numéro du bon * :</strong></label>
                        <div class="col-md-2">
                            <input style="color: red; text-align: center; font-weight: bold; font-size: 12pt;" class="form-control" type="text" value="" id="numbon" placeholder="Numéro du bon" onkeypress="return activate_number(event);">
                        </div>
                        <label for="date_caisse" class="col-md-2 col-form-label"><strong>Date du ticket de caisse :</strong></label>
                        <div class="col-md-2">
                            <input class="form-control" type="date" value="" id="date_caisse">
                        </div>
                        <div id="div_matricule" class="col-md-3">
                            <input class="form-control" type="text" value="" id="matriculeSaisi" placeholder="Saisir le matricule du malade">
                        </div>
                        <div id="div_codpresta" class="col-md-3">
                            <select id="codePrestaSaisi" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="">Cliquez ici pour rechercher centre</option>
                                @foreach($donnees_presta as $value)
                                    <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <hr>
                        <center>
                        <div id="boutons" class="col-md-2 d-flex justify-content-center mb-2">
                            <button type="button" onclick="verification_bon_pharmacie();" class="btn btn-success waves-effect waves-light">
                                <i class='menu-icon tf-icons ti ti-search'></i> Vérifier
                            </button>
                        </div>
                        <div id="boutons_2" class="col-md-2 d-flex justify-content-center mb-2">
                            <button type="button" onclick="verification_bon_manuel();" class="btn btn-primary waves-effect waves-light">
                                <i class='menu-icon tf-icons ti ti-search'></i> Vérifier
                            </button>
                        </div>
                        <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                        <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                        </center>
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

        $('#matriculeSaisi').on('input', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Ajout du 'P' à la fin du numéro de bon lors du blur
        $('#numbon').on('blur', function() {
            var texte = $(this).val();
            if (texte !== '' && !texte.endsWith('P')) {
                $(this).val(texte.toUpperCase() + 'P');
            } else {
                $(this).val(texte.toUpperCase());
            }
        });
    });
</script>
