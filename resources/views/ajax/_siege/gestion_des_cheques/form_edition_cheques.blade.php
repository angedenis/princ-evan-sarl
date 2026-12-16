
<style>
    .ec-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .ec-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .ec-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .ec-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding: 10px 12px;
    }
    .ec-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .ec-actions {
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 14px;
        width: 100%;
        padding: 10px 0;
    }
    .ec-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ec-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row ec-page">
        <div class="col-md-6 mb-4 ec-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 ec-card">
            <div class="card-body">
                <div class="row">
                    <div id="infos_criteres_1" class="ec-panel">
                        <div class="row">
                            <div class="col-md-5 col-form-label">
                                <div class="col-md-12 mb-4">
                                    <label for="prestataire" class="form-label ec-title"><strong>Prestataire * :</strong></label>
                                    <select id="prestataire" onchange="search_libcheq();" class="select2 form-select">
                                        <option value="0">Cliquez ici pour rechercher le prestataire</option>
                                        @foreach($prestataires as $prestataire)
                                            <option value="{{$prestataire->codpresta}}">{{$prestataire->nompresta}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-7 col-form-label">
                                <div class="mb-4">
                                    <label for="libcheq" class="form-label ec-title"><strong>Chèque à émettre à l'ordre de :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="libcheq" placeholder="" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2"></div>
                    <div id="infos_criteres_2" class="ec-panel">
                        <div class="row">
                            <div class="col-md-6 col-form-label">
                                <div class="col-md-12 mb-4">
                                    <label for="banque" class="form-label ec-title"><strong>Banque * :</strong></label>
                                    <select id="banque" class="select2 form-select">
                                        <option value="0">Cliquez ici pour rechercher la banque</option>
                                        @foreach($banques as $banque)
                                            <option value="{{$banque->codbanq}}">{{$banque->libbanq}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <div class="mb-4">
                                    <label for="date_cheque" class="form-label ec-title"><strong>Date d'édition du chèque :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_cheque" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <div class="mb-4">
                                    <label for="montant_cheque" class="form-label ec-title"><strong>Montant du chèque à éditer :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="montant_cheque" placeholder="Montant en chiffres" onkeypress="return activate_number(event);">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2"></div>
                    <div id="" class="btn_afficher ec-actions">
                        <br>
                            <center>
                                <button onclick="imprimer_cheques()" type="button" class="btn btn-primary waves-effect waves-light ec-btn">
                                    <i class="ti ti-check me-1"></i> Afficher l'état d'impression
                                </button>
                                <button onclick="appelle_page('edition_cheque');" type="button" class="btn btn-youtube waves-effect waves-light ec-btn">
                                    <i class="ti ti-x me-1"></i>
                                    Annuler l'opération
                                </button>
                            </center>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>


</script>
