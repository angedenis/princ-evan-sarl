<style>
    /* Modernisation zone critères */
    .criteres-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 4px rgba(91,204,246,0.08);
        padding: 2.2rem 2rem 1.5rem 2rem;
        margin-bottom: 2.5rem;
        border: 1px solid #e3eafc;
    }
    .criteres-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #073460;
        margin-bottom: 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .criteres-divider {
        border-top: 2px dashed #5bccf6;
        margin: 1.5rem 0 1.2rem 0;
    }
    .criteres-section-title {
        font-size: 1.1rem;
        color: #0d6efd;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .form-check {
        margin-bottom: 1.2rem;
    }
    .switch {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        cursor: pointer;
        font-size: 1.05rem;
    }
    .switch-input:checked + .switch-toggle-slider {
        background: linear-gradient(90deg, #0d6efd 60%, #5bccf6 100%);
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    }
    .switch-toggle-slider {
        width: 44px;
        height: 24px;
        border-radius: 12px;
        background: #e3eafc;
        position: relative;
        transition: background 0.2s;
        margin-right: 0.5rem;
    }
    .switch-on, .switch-off {
        display: none;
    }
    .switch-label {
        font-weight: 600;
        color: #073460;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e3eafc;
        font-size: 1rem;
    }
    .btn-primary {
        background: linear-gradient(90deg, #0d6efd 60%, #5bccf6 100%);
        border: none;
        font-weight: 700;
        border-radius: 8px;
        padding: 0.7rem 2.2rem;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    }
    .btn-primary:hover {
        background: linear-gradient(90deg, #5bccf6 60%, #0d6efd 100%);
    }
    @media (max-width: 768px) {
        .criteres-card { padding: 1.2rem 0.7rem; }
        .criteres-title { font-size: 1.05rem; }
    }
</style>

<div class="criteres-card">
    <div class="criteres-title">
        <span class="alert-icon text-{{$class}} me-2"><i class="ti ti-check ti-xs"></i></span>
        {{$bandeau}}
    </div>
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">Cochez le type de point à afficher *</div>

<div class="row card-header">
    <div class="form-check col-md-4 col-form-label">
        <label for="factures_reglees" class="switch">
            <input type="radio" class="switch-input point_facture" name="point_facture" id="factures_reglees" value="factures_reglees">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Point des factures @if(session()->get('userdata')['user_profil'] < '11') reglées @else traitées @endif</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="factures_non_reglees" class="switch">
            <input type="radio" class="switch-input point_facture" name="point_facture" id="factures_non_reglees" value="factures_non_reglees">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Point des factures non @if(session()->get('userdata')['user_profil'] < '11') réglées @else traitées @endif</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="factures_payees" class="switch">
            <input type="radio" class="switch-input point_facture" name="point_facture" id="factures_payees" value="factures_payees">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Point des factures payées</strong></span>
        </label>
    </div>
    @if(session()->get('userdata')['user_profil'] < '11')
    <div class="form-check col-md-4 col-form-label">
        <label for="cheques" class="switch">
            <input type="radio" class="switch-input point_facture" name="point_facture" id="cheques" value="cheques">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Point des chèques</strong></span>
        </label>
    </div>
    @endif
    <div class="form-check col-md-4 col-form-label">
        <label for="factures_recues" class="switch">
            <input type="radio" class="switch-input point_facture" name="point_facture" id="factures_recues" value="factures_recues">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Point des factures @if(session()->get('userdata')['user_profil'] < '11') reçues @else deposées à SOGEMAD @endif</strong></span>
        </label>
    </div>
</div>
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">Critères complémentaires *</div>
<div class="row card-header" id="criteres_factures_reglees">
    <div class="form-check col-md-4 col-form-label">
        <label for="cheque_remis" class="switch">
            <input type="radio" class="switch-input criteres_factures_reglees" name="criteres_factures_reglees" id="cheque_remis" value="cheque_remis">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Chèques remis</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="cheque_non_remis" class="switch">
            <input type="radio" class="switch-input criteres_factures_reglees" name="criteres_factures_reglees" id="cheque_non_remis" value="cheque_non_remis">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Chèques non remis</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="cheque_remis_et_non_remis" class="switch">
            <input type="radio" class="switch-input criteres_factures_reglees" name="criteres_factures_reglees" id="cheque_remis_et_non_remis" value="cheque_remis_et_non_remis">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Toutes factures @if(session()->get('userdata')['user_profil'] < '11') reglées @else traitées @endif</strong></span>
        </label>
    </div>
</div>
<div class="row card-header" id="criteres_factures_non_reglees">
    <div class="form-check col-md-4 col-form-label">
        <label for="deja_valide" class="switch">
            <input type="radio" class="switch-input criteres_factures_non_reglees" name="criteres_factures_non_reglees" id="deja_valide" value="deja_valide">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Déjà validées</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="non_valide" class="switch">
            <input type="radio" class="switch-input criteres_factures_non_reglees" name="criteres_factures_non_reglees" id="non_valide" value="non_valide">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Non validées</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="valide_et_non_valide" class="switch">
            <input type="radio" class="switch-input criteres_factures_non_reglees" name="criteres_factures_non_reglees" id="valide_et_non_valide" value="valide_et_non_valide">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Toutes factures @if(session()->get('userdata')['user_profil'] < '11') non reglées @else non traitées @endif</strong></span>
        </label>
    </div>
</div>
<div class="row card-header" id="criteres_factures_payees">
    <div class="form-check col-md-4 col-form-label">
        <label for="par_client" class="switch">
            <input type="radio" class="switch-input criteres_factures_payees" name="criteres_factures_payees" id="par_client" value="par_client">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Groupées par clients (souscripteurs)</strong></span>
        </label>
    </div>
    <div class="form-check col-md-4 col-form-label">
        <label for="par_cheque" class="switch">
            <input type="radio" class="switch-input criteres_factures_payees" name="criteres_factures_payees" id="par_cheque" value="par_cheque">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Groupées par chèques émis</strong></span>
        </label>
    </div>
    @if((session()->get('userdata')['user_codpresta'] == 1))
    <div class="form-check col-md-4 col-form-label">
        <label for="par_prestataire" class="switch">
            <input type="radio" class="switch-input criteres_factures_payees" name="criteres_factures_payees" id="par_prestataire" value="par_prestataire">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Groupées par prestataires</strong></span>
        </label>
    </div>
    @endif
</div>
<div class="row card-header" id="criteres_cheques">
    <div class="form-check col-md-4 col-form-label">
        <label for="compagnie" class="form-label" style="font-size: 12pt;"><strong>Numéro de chèque * :</strong></label>
        <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="numero_cheque" value="" placeholder="Numéro de chèque">
    </div>
    <div class="form-check col-md-8 col-form-label">
        <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque * :</strong></label>
        <select id="banque" class="select2 form-select select2-accessible">
            <option value="">Cliquez ici pour rechercher la banque</option>
            @foreach($banques as $banque)
            <option value="{{$banque->codbanq}}">{{$banque->libbanq}}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="row card-header" id="criteres_factures_recues">
    @if((session()->get('userdata')['user_profil'] < '11') || (session()->get('userdata')['user_profil'] == '12'))
    <div class="form-check col-md-3 col-form-label">
        <label for="pharmacie" class="switch">
            <input type="radio" class="switch-input criteres_factures_recues" name="criteres_factures_recues" id="pharmacie" value="pharmacie">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Factures pharmacie</strong></span>
        </label>
    </div>
    @endif
    @if((session()->get('userdata')['user_profil'] < '11') || (session()->get('userdata')['user_profil'] == '13'))
    <div class="form-check col-md-3 col-form-label">
        <label for="clinique" class="switch">
            <input type="radio" class="switch-input criteres_factures_recues" name="criteres_factures_recues" id="clinique" value="clinique">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Factures clinique</strong></span>
        </label>
    </div>
    @endif
    @if(session()->get('userdata')['user_profil'] < '11')
    <div class="form-check col-md-3 col-form-label">
        <label for="remboursement_individuel" class="switch">
            <input type="radio" class="switch-input criteres_factures_recues" name="criteres_factures_recues" id="remboursement_individuel" value="remboursement_individuel">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Remboursement ind.</strong></span>
        </label>
    </div>
    <div class="form-check col-md-3 col-form-label">
        <label for="tout_confondu" class="switch">
            <input type="radio" class="switch-input criteres_factures_recues" name="criteres_factures_recues" id="tout_confondu" value="tout_confondu">
            <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Tout confondu</strong></span>
        </label>
    </div>
    @endif
</div>
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">
        Précisez la date de début et la date de fin & la compagnie @if((session()->get('userdata')['user_codpresta'] == 1)) et le prestataire @endif *
    </div>
<div class="mb-3 row">
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="date_debut" class="form-label" style="font-size: 12pt;"><strong>Du * :</strong></label>
            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_debut" placeholder="Date de début">
        </div>
    </div>
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="date_fin" class="form-label" style="font-size: 12pt;"><strong>Au * :</strong></label>
            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_fin" placeholder="Date de fin" value="{{dateheure(3)}}">
        </div>
    </div>
    <div class="col-md-1 col-form-label">
        <div class="divider divider-vertical divider-primary">
            <div class="divider-text">
                <strong>&</strong>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="compagnie" class="form-label" style="font-size: 12pt;"><strong>Compagnie * :</strong></label>
            <select id="compagnie" class="select2 form-select select2-accessible">
                @foreach($compagnies as $compagnie)
                    <option value="{{$compagnie->codcomp}}">{{$compagnie->libcomp}}</option>
                @endforeach
            </select>
        </div>
    </div>
    @if(session()->get('userdata')['user_codpresta'] == 1)
    <div class="col-md-4 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="prestataire" class="form-label" style="font-size: 12pt;"><strong>Prestataire * :</strong></label>
            <select id="prestataire" class="select2 form-select" data-allow-clear="true">
                <option value="">Cliquez ici pour rechercher le prestataire</option>
                @foreach($prestataires as $prestataire)
                    <option value="{{$prestataire->codpresta}}">{{$prestataire->nompresta}}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">
        Afficher les données liées aux critères renseignés plus haut.
    </div>
    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="prestaConnecte" value="{{ session()->get('userdata')['user_codpresta'] }}">
    <div class="col-md-12 col-form-label btn_afficher mt-3 mb-2">
        <center><button id="btn_affiche_visualisation" onclick="afficher_resultat_stats('{{$status}}');" type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#exLargeModal">Rechercher <i class="ti ti-check me-1"></i></button></center>
    </div>
    <div class="col-md-12 col-form-label">
    </div>
</div>
</div>
<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script type="text/javascript">
    $('#criteres').hide();
    $('#criteres_factures_reglees').hide();
    $('#criteres_factures_non_reglees').hide();
    $('#criteres_factures_payees').hide();
    $('#criteres_cheques').hide();
    $('#criteres_factures_recues').hide();

    $("#factures_reglees").click(function(event){
        $('#criteres').show('slow');
        $('#criteres_factures_reglees').show('slow');
        $('#criteres_factures_non_reglees').hide();
        $('#criteres_factures_payees').hide();
        $('#criteres_cheques').hide();
        $('#criteres_factures_recues').hide();

        $('.criteres_factures_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_non_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_payees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_cheques').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_recues').each(function() {
           $(this).prop('checked', false)
        });

        $('#numero_cheque').val('');
        $('#banque').val('');

    });

    $("#factures_non_reglees").click(function(event){
        $('#criteres').show('slow');
        $('#criteres_factures_reglees').hide();
        $('#criteres_factures_non_reglees').show('slow');
        $('#criteres_factures_payees').hide();
        $('#criteres_cheques').hide();
        $('#criteres_factures_recues').hide();

        $('.criteres_factures_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_non_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_payees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_cheques').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_recues').each(function() {
           $(this).prop('checked', false)
        });

        $('#numero_cheque').val('');
        $('#banque').val('');
    });

    $("#factures_payees").click(function(event){
        $('#criteres').show('slow');
        $('#criteres_factures_reglees').hide();
        $('#criteres_factures_non_reglees').hide();
        $('#criteres_factures_payees').show('slow');
        $('#criteres_cheques').hide();
        $('#criteres_factures_recues').hide();

        $('.criteres_factures_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_non_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_payees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_cheques').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_recues').each(function() {
           $(this).prop('checked', false)
        });

        $('#numero_cheque').val('');
        $('#banque').val('');
    });

    $("#cheques").click(function(event){
        $('#criteres').show('slow');
        $('#criteres_factures_reglees').hide();
        $('#criteres_factures_non_reglees').hide();
        $('#criteres_factures_payees').hide();
        $('#criteres_cheques').show('slow');
        $('#criteres_factures_recues').hide();

        $('.criteres_factures_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_non_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_payees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_cheques').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_recues').each(function() {
           $(this).prop('checked', false)
        });

        $('#numero_cheque').val('');
        $('#banque').val('');

    });

    $("#factures_recues").click(function(event){
        $('#criteres').show('slow');
        $('#criteres_factures_reglees').hide();
        $('#criteres_factures_non_reglees').hide();
        $('#criteres_factures_payees').hide();
        $('#criteres_cheques').hide();
        $('#criteres_factures_recues').show('slow');

        $('.criteres_factures_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_non_reglees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_payees').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_cheques').each(function() {
           $(this).prop('checked', false)
        });

        $('.criteres_factures_recues').each(function() {
           $(this).prop('checked', false)
        });

        $('#numero_cheque').val('');
        $('#banque').val('');
    });
</script>
