<style>
    /* Modernisation zone critères suivi conso */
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
    <div class="criteres-section-title">Précisez les différents critères de recherche *</div>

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
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="typePrestataire" class="form-label" style="font-size: 12pt;"><strong>Type de prestataire * :</strong></label>
            <select id="typePrestataire" class="select2 form-select select2-accessible">
                <option value="">Choix</option>
                <option value="clinique">CLINIQUE</option>
                <option value="pharmacie">PHARMACIE</option>
            </select>
        </div>
    </div>
    <div class="form-check col-md-2 col-form-label">
        <label class="switch">
            <input type="checkbox" class="switch-input" id="grouper" />
            <span class="switch-toggle-slider">
              <span class="switch-on">Switch</span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label"><strong>Grouper/Client</strong></span>
        </label>
    </div>

    <div class="col-md-4 col-form-label" id="div_client">
        <div class="col-md-12 mb-4">
            <label for="client" class="form-label" style="font-size: 12pt;"><strong>Client * :</strong></label>
            <select id="client" class="select2 form-select" data-allow-clear="true">
                <option value="">Choix</option>
                @foreach($clients as $client)
                    <option value="{{$client->numcli}}">{{$client->nomcli}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">Afficher les données liées aux critères renseignés plus haut.</div>
    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="prestaConnecte" value="{{ session()->get('userdata')['user_codpresta'] }}" disabled>
    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="grouperParClient" value="0" disabled>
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
$("#grouper").click(function(event){

    if($(this).prop("checked") == true){
        $('#div_client').hide('slow');
        $('#grouperParClient').val(1);
    }else{
        $('#div_client').show('slow');
        $('#grouperParClient').val(0);
    }

});
</script>
