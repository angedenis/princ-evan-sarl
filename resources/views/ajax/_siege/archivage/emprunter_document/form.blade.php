
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8 mx-auto" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-file"></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body py-4">
                    <form class="form-horizontal" method="post" autocomplete="off">
                        <div class="row g-3 align-items-end mb-3">
                            <div class="col-md-12">
                                <label for="agent" class="form-label fw-bold">Nom de l'agent qui emprunte le document <span class="text-danger">*</span></label>
                                <select id="agent" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez un agent</option>
                                    @foreach($utilisateurs_siege as $value)
                                        <option value="{{$value->user_first_name}}">{{$value->user_first_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 align-items-end mb-3">
                            <div class="col-md-3">
                                <div class="form-check form-switch">
                                    <input type="radio" class="form-check-input document_emprunte" name="document_emprunte" id="facture" value="FACTURE" onclick="donne_focus();">
                                    <label class="form-check-label fw-bold text-danger" for="facture">FACTURE</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check form-switch">
                                    <input type="radio" class="form-check-input document_emprunte" name="document_emprunte" id="convention_prestataire" value="CONVENTION PRESTATAIRE" onclick="donne_focus();">
                                    <label class="form-check-label fw-bold text-danger" for="convention_prestataire">CONVENTION PRESTATAIRE</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check form-switch">
                                    <input type="radio" class="form-check-input document_emprunte" name="document_emprunte" id="bulletin_adhesion" value="BULLETIN D'ADHESION" onclick="donne_focus();">
                                    <label class="form-check-label fw-bold text-danger" for="bulletin_adhesion">BULLETIN D'ADHESION</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control fw-bold text-danger" type="text" id="reference_document" placeholder="Référence du document">
                            </div>
                        </div>
                        <div class="row g-3 align-items-end mb-3">
                            <div class="col-md-4">
                                <label for="date_emprunt" class="form-label fw-bold">Date d'emprunt <span class="text-danger">*</span></label>
                                <input autocomplete="off" class="form-control fw-bold" type="date" id="date_emprunt" placeholder="Date d'emprunt" value="{{date('Y-m-d')}}">
                            </div>
                            <div class="col-md-4">
                                <label for="delai_emprunt" class="form-label fw-bold">Délai Emprunt <span class="text-danger">*</span></label>
                                <input autocomplete="off" class="form-control fw-bold" type="number" id="delai_emprunt" placeholder="Nombre de jours">
                            </div>
                            <div class="col-md-4">
                                <label for="date_retour" class="form-label fw-bold">Date de retour</label>
                                <input autocomplete="off" class="form-control fw-bold" type="date" id="date_retour" placeholder="Date de retour">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12 d-flex flex-wrap gap-3 justify-content-center bg-light rounded-3 py-3">
                                <button onclick="enregistre_emprunt_document();" type="button" class="btn btn-lg btn-success px-4 shadow-sm">
                                    <i class="ti ti-check"></i> Enregistrer
                                </button>
                                <button onclick="appelle_page('afficher_liste_emprunts_documents', '', 'non');" type="button" class="btn btn-lg btn-info px-4 shadow-sm">
                                    <i class="ti ti-list"></i> Liste des emprunts de documents
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div id="div_retour"></div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function donne_focus() {
        $('#reference_document').focus();
    }
</script>
<style>
    .breadcrumb {
        background: #f8f9fa;
        font-size: 1.1rem;
    }
    .card {
        border-radius: 10px;
    }
    .form-label {
        font-size: 1.05rem;
    }
    .form-control, .form-select {
        font-size: 1.08rem;
    }
    .btn-success {
        background: #5bccf6;
        border: none;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(91,204,246,0.08);
        transition: background 0.2s;
    }
    .btn-success:hover, .btn-success:focus {
        background: #3bb3d6;
    }
    .btn-info {
        background: #58b8e5;
        border: none;
        font-weight: 600;
        color: #222;
        box-shadow: 0 2px 8px rgba(88,184,229,0.13);
        transition: background 0.2s, color 0.2s;
    }
    .btn-info:hover, .btn-info:focus {
        background: #3bb3d6;
        color: #fff;
    }
    .form-check-label.text-danger {
        font-size: 1.08rem;
    }
    .form-control:disabled, .form-control[readonly] {
        background: #f8f9fa;
        color: #aaa;
    }
    @media (max-width: 991.98px) {
        .card { margin-bottom: 1.5rem; }
        .form-label { font-size: 1rem; }
        .btn { font-size: 1rem; }
    }
</style>
