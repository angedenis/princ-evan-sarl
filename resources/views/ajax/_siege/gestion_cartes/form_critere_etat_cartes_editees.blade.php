
<style>
    .custom-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(91, 204, 246, 0.15);
        background: #fff;
        margin-top: 24px;
    }
    .custom-divider {
        border-top: 2px dashed #5bccf6;
        margin: 24px 0 16px 0;
    }
    .custom-label {
        font-size: 1rem;
        font-weight: 600;
        color: #222;
    }
    .custom-btn-primary {
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 32px;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(53, 134, 255, 0.10);
        transition: background 0.2s;
    }
    .custom-btn-primary:hover {
        background: linear-gradient(90deg, #3586ff 0%, #5bccf6 100%);
    }
    .custom-form-control {
        border-radius: 8px;
        border: 1px solid #e0e7ef;
        font-size: 1rem;
        padding: 8px 14px;
        box-shadow: none;
        transition: border 0.2s;
    }
    .custom-form-control:focus {
        border: 1.5px solid #5bccf6;
        outline: none;
    }
    .custom-section-title {
        font-size: 1.1rem;
        color: #3586ff;
        font-weight: 700;
        margin-bottom: 12px;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-7">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #3586ff;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-shopping-cart'></i> <span style="font-weight:600; color:#3586ff;">{{@$bandeau}}</span>
        </div>
    </div>
    <div class="col-12">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="custom-section-title mb-4">Visualiser l'état des cartes éditées</div>
                        <div class="row align-items-end justify-content-center mb-3">
                            <div class="col-md-2">
                                <label for="date_debut" class="custom-label">Date de début <span style="color:red">*</span> :</label>
                                <input autocomplete="off" class="form-control custom-form-control" type="date" id="date_debut" placeholder="Date de début">
                            </div>
                            <div class="col-md-2">
                                <label for="date_fin" class="custom-label">Date de fin <span style="color:red">*</span> :</label>
                                <input autocomplete="off" class="form-control custom-form-control" type="date" id="date_fin" placeholder="Date de fin" value="{{dateheure(3)}}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" onclick="visu_etat_cartes_editees();" class="custom-btn-primary w-100">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Visualiser l'état
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
