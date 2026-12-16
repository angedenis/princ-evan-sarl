
<style>
    .rc-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .rc-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .rc-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .rc-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .rc-input {
        font-weight: 700;
        text-align: center;
        color: #ef4444;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        height: 44px;
    }
    .rc-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        background: #ffffff;
    }
    .rc-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .rc-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row rc-page">
        <div class="col-md-12 mb-4 rc-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-file'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 rc-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 6px;" class="col-md-4">
                            <label for="numero_cheque" class="form-label rc-title">
                                <strong>SAISIR LE NUMERO DU CHEQUE :</strong>
                            </label>
                        </div>
                        <div style="margin-bottom: 8px;" class="col-md-3">
                            <input class="form-control rc-input" type="text" id="numero_cheque" placeholder="Saisir le numéro de chèque" autocomplete="off">
                        </div>
                        <div style="margin-bottom: 8px;" class="col-md-3">
                            <select id="banque0" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez une banque</option>
                                @foreach($banque as $value)
                                    <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="div_rechercher_infos" style="margin-bottom: 8px;" class="col-md-2">
                            <center>
                                <button onclick="recherche_informations_remise_cheque();" type="button" class="btn rounded-pill btn-primary waves-effect waves-light rc-btn">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                                </button>
                            </center>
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
