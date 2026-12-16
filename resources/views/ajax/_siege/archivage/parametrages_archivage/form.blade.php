
<style>
    body {
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
    }
    .rubriques_accueil {
        border: none !important;
        border-radius: 20px !important;
        background: #fff !important;
        box-shadow: 0 6px 32px 0 rgba(88,184,229,0.13), 0 2px 12px 0 rgba(40,40,40,0.08) !important;
        transition: box-shadow 0.22s, transform 0.18s, border 0.18s;
        cursor: pointer;
        min-height: 120px;
        margin-bottom: 1.5rem;
        padding: 0.5rem 0.2rem;
    }
    .rubriques_accueil:hover {
        transform: scale(1.045);
        box-shadow: 0 16px 40px 0 rgba(88,184,229,0.18), 0 6px 18px 0 rgba(40,40,40,0.13);
        border: 2px solid #4ed19c !important;
    }
    .rubriques_accueil .card-body {
        padding: 1.2rem 1.1rem 1.1rem 1.1rem;
    }
    .rubriques_accueil h4 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
        letter-spacing: 0.01em;
    }
    .rubriques_accueil .content-left {
        color: #6c757d;
        font-size: 1.04rem;
        font-weight: 500;
    }
    .rubriques_accueil .badge {
        background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%) !important;
        color: #fff !important;
        font-size: 1.35rem;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        border-radius: 50% !important;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 0.5rem;
    }
    .rubriques_accueil .badge i {
        font-size: 1.5rem;
    }
    .container-xxl {
        margin-top: 1.5rem;
    }
    .row.mb-4.g-4 {
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        margin-bottom: 2.2rem !important;
    }
    @media (max-width: 900px) {
        .rubriques_accueil { min-height: 90px; padding: 0.2rem 0.1rem; }
        .rubriques_accueil h4 { font-size: 1.08rem; }
        .rubriques_accueil .badge { font-size: 1.1rem; width: 38px; height: 38px; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size: 14pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-settings'></i> {{@$bandeau}}
        </div>
        <div class="mb-3"></div>
    </div>
    <div class="row mb-4 g-4">
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('gestion_salles_archives');" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Salles</strong></h4>
                            Des archives
                        </div>
                        <span class="badge bg-label-twitter rounded-circle p-2">
                            <i class="ti ti-plus ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('gestion_epi');" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Epis</strong></h4>
                            Des salles
                        </div>
                        <span class="badge bg-label-twitter rounded-circle p-2">
                            <i class="ti ti-plus ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('gestion_travees');" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Travées</strong></h4>
                            Des épis
                        </div>
                        <span class="badge bg-label-twitter rounded-circle p-2">
                            <i class="ti ti-plus ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('gestion_casiers');" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Casiers</strong></h4>
                            Des travées
                        </div>
                        <span class="badge bg-label-twitter rounded-circle p-2">
                            <i class="ti ti-plus ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('gestion_rayons');" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Rayons</strong></h4>
                            Des casiers
                        </div>
                        <span class="badge bg-label-twitter rounded-circle p-2">
                            <i class="ti ti-plus ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-1"></div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_form_parametre_archivage" value="{{('form_parametre_archivage')}}">

<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#boutons_2').hide();
</script>
