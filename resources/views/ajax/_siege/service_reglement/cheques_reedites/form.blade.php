
<style>
    .cr-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .cr-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .cr-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .cr-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .cr-input {
        font-weight: 700;
        text-align: center;
        color: #ef4444;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        height: 44px;
    }
    .cr-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        background: #ffffff;
    }
    .cr-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cr-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row cr-page">
        <div class="col-md-8 mb-4 cr-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-file'></i> {{$bandeau}}
        </div>
        <div style="text-align: right;" class="col-md-4 mb-4">
            <button onclick="afficher_la_liste_des_cheques_reedites();" type="button" class="btn btn-sm btn-instagram waves-effect waves-light cr-btn"><i class='menu-icon tf-icons ti ti-list'></i> Liste des chèques réédités</button>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 cr-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 6px;" class="col-md-4">
                            <label for="numero_cheque_a_remplacer" class="form-label cr-title">
                                <strong>NUMERO DU CHEQUE A REMPLACER :</strong>
                            </label>
                        </div>
                        <div style="margin-bottom: 6px;" class="col-md-3">
                            <input class="form-control cr-input" type="text" id="numero_cheque_a_remplacer" placeholder="Saisir le numéro de chèque à remplacer" autocomplete="off">
                        </div>
                        <div style="margin-bottom: 6px;" class="col-md-3">
                            <select id="banque0" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez une banque</option>
                                @foreach($banque as $value)
                                    <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="div_btn_verifier" style="margin-bottom: 6px;" class="col-md-2">
                            <button onclick="recherche_informations_de_reedition_de_cheque();" type="button" class="btn rounded-pill btn-primary waves-effect waves-light cr-btn">
                                <i class='menu-icon tf-icons ti ti-search'></i> Vérifier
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
<input type="hidden" id="action_recherche_informations_de_reedition_de_cheque" value="{{('recherche_informations_de_reedition_de_cheque')}}">

<script>
    $('#numero_cheque_a_remplacer').focus();
</script>
