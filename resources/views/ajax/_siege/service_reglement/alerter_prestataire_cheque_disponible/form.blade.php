
<style>
    .ap-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .ap-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .ap-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .ap-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .ap-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ap-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row ap-page">
        <div class="col-md-8 mb-4 ap-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-file'></i> {{$bandeau}}
        </div>
        <div style="text-align: right;" class="col-md-4 mb-4">
            <button onclick="prestataires_deja_alertes_cheque_disponible();" type="button" class="btn btn-sm btn-instagram waves-effect waves-light ap-btn"><i class='menu-icon tf-icons ti ti-list'></i> Prestataires déjà alertés</button>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 ap-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 6px;" class="col-md-4">
                            <label for="prestataire" class="form-label ap-title">
                                <strong>SELECTIONNEZ LE PRESTATAIRE :</strong>
                            </label>
                        </div>
                        <div style="margin-bottom: 8px;" class="col-md-5">
                            <select id="codpresta" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez un prestataire *</option>
                                @foreach($presta as $value)
                                    <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="div_rechercher_infos" style="margin-bottom: 8px;" class="col-md-3">
                            <button onclick="alerter_le_prestataire_cheque_disponible();" type="button" class="btn rounded-pill btn-primary waves-effect waves-light ap-btn">
                                <i class='menu-icon tf-icons ti ti-plus'></i> Alerter le prestataire
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#numero_cheque').focus();
</script>
