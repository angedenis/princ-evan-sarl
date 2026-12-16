<style>
    /* Modernisation zone critères pathologie chronique client */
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
    <div class="col-md-7 col-form-label" id="div_client">
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label" for="client"><strong>Client * :</strong></label>
            <div class="col-sm-9">
                <select id="client" class="select2 form-select" data-allow-clear="true">
                    <option value="">Choix</option>
                    @foreach($clients as $client)
                        <option value="{{$client->numcli}}">{{$client->nomcli}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="col-md-5 col-form-label" id="">
        <div class="col-md-12 mb-4">
            <button id="btn_affiche_visualisation" onclick="afficher_resultat_stats('{{$status}}');" type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#exLargeModal">Afficher l'état <i class="ti ti-check me-1"></i></button>
        </div>
    </div>
    <div class="col-md-12 col-form-label">
    </div>
</div>
</div>
<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script type="text/javascript">
</script>
