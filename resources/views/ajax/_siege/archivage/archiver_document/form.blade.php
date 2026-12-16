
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
        <div class="col-lg-8" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body py-4">
                    <form class="form-horizontal" method="post" autocomplete="off">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="numero_cheque" class="form-label fw-bold">Numéro de chèque <span class="text-danger">*</span></label>
                                <input class="form-control text-danger fw-bold" type="text" id="numero_cheque" placeholder="Saisir le numéro de chèque">
                            </div>
                            <div class="col-md-6">
                                <label for="banque" class="form-label fw-bold">Banque <span class="text-danger">*</span></label>
                                <select id="banque" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une banque</option>
                                    @foreach($banque as $value)
                                        <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-grid">
                                <label class="form-label fw-bold">&nbsp;</label>
                                <button type="button" onclick="verifie_archivage_electronique();" class="btn btn-success btn-lg shadow-sm">
                                    <i class="ti ti-search me-1"></i> Rechercher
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
    $('#numero_cheque').focus();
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
    .form-control.text-danger {
        font-size: 1.1rem;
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
    .select2-container .select2-selection--single {
        height: 48px !important;
        padding: 8px 12px;
        font-size: 1.1rem;
        border-radius: 6px;
    }
    @media (max-width: 991.98px) {
        .card { margin-bottom: 1.5rem; }
        .form-label { font-size: 1rem; }
    }
</style>
