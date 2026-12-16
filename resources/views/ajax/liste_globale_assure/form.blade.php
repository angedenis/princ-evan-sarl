

<style>
    .custom-card-lg {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 4px rgba(91,204,246,0.08);
        padding: 2.5rem 2.2rem 2.2rem 2.2rem;
        margin-bottom: 2.5rem;
        border: 1.5px solid #5bccf6;

        margin-left: auto;
        margin-right: auto;
    }
    .custom-header-lg {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .custom-header-lg .custom-title-lg {
        font-size: 1.7rem;
        font-weight: 700;
        color: #073460;
        margin-bottom: 0;
    }
    .custom-header-lg .custom-breadcrumb-lg {
        font-size: 1rem;
        color: #5bccf6;
        font-weight: 600;
        margin-right: 1.2rem;
    }
    .custom-form-label {
        font-size: 1.08rem;
        color: #073460;
        font-weight: 600;
        margin-bottom: 0.4rem;
    }
    .custom-form-select {
        border-radius: 10px;
        border: 1.5px solid #c7e1fc;
        font-size: 1rem;
        background: #fafdff;
        color: #073460;
        transition: border 0.2s;
    }
    .custom-form-select:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 2px #c7e1fc33;
    }
    .custom-action-section {
        text-align: center;
        margin-top: 1.5rem;
    }
    @media (max-width: 768px) {
        .custom-card-lg { padding: 1.2rem 0.7rem; }
        .custom-header-lg .custom-title-lg { font-size: 1.2rem; }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y" style="width: 100%;">
    <div class="custom-card-lg">
        <div class="custom-header-lg">
            <span class="custom-breadcrumb-lg">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #0d6efd; text-decoration: underline;">
                    Accueil
                </a> /
            </span>
            <span class="custom-title-lg"><i class='menu-icon tf-icons ti ti-printer'></i> {{@$bandeau}}</span>
        </div>
        <form onsubmit="event.preventDefault(); liste_globale_assure();">
            <div class="row g-4 mb-2">
                <div class="col-md-4">
                    <label for="compagnie" class="custom-form-label">Compagnie <span style="color:#e74c3c">*</span></label>
                    <select id="compagnie" class="select2 form-select custom-form-select select2-accessible">
                        <option value="">Choix</option>
                        @foreach($compagnies as $compagnie)
                        <option value="{{$compagnie->codcomp}}">{{$compagnie->libcomp}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="client" class="custom-form-label">Client <span style="color:#e74c3c">*</span></label>
                    <select id="client" class="select2 form-select custom-form-select select2-accessible">
                        <option value="">Choix</option>
                        @foreach($clients as $client)
                        <option value="{{$client->numcli}}">{{$client->nomcli}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="population" class="custom-form-label">Population <span style="color:#e74c3c">*</span></label>
                    <select id="population" class="select2 form-select custom-form-select select2-accessible">
                        <option value="0">Assurés principaux</option>
                        <option value="1">Toutes les familles</option>
                    </select>
                </div>
            </div>
            <div class="custom-action-section">
                <button type="submit" class="btn btn-lg btn-success px-4 shadow-sm">
                    <i class='menu-icon tf-icons ti ti-search'></i> Visualiser l'état
                </button>
            </div>
        </form>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

