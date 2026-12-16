
<style>
    .rf2-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .rf2-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .rf2-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .rf2-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .rf2-btn {
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .rf2-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
    .rf2-actions {
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 14px;
        width: 100%;
        padding: 10px 0;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row rf2-page">
        <div class="col-md-12 mb-4 rf2-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-credit-card'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 rf2-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 8px;" class="col-md-3">
                            <label for="prestataire" class="form-label rf2-title"><strong>Prestataire * :</strong></label>
                            <select id="prestataire" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez *</option>
                                @foreach($presta as $value)
                                    <option value="{{$value->codpresta}}|{{$value->libelcheq}}|{{$value->nompresta}}|{{$value->adresse}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="margin-bottom: 8px;" class="col-md-3">
                            <label for="compagnie" class="form-label rf2-title"><strong>Compagnie :</strong></label>
                            <select id="compagnie" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($compagnie as $value)
                                    <option value="{{$value->codcomp}}">{{$value->codcomp}} - {{$value->libcomp}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="margin-bottom: 8px;" class="col-md-3">
                            <label for="mois_conso" class="form-label rf2-title"><strong>Mois de consommation :</strong></label>
                            <select id="mois_conso" class="select2 form-select form-select-lg">
                                <option value="0">Mois de consommation</option>
                                <option value="01">01 - Janvier</option>
                                <option value="02">02 - Février</option>
                                <option value="03">03 - Mars</option>
                                <option value="04">04 - Avril</option>
                                <option value="05">05 - Mai</option>
                                <option value="06">06 - Juin</option>
                                <option value="07">07 - Juillet</option>
                                <option value="08">08 - Août</option>
                                <option value="09">09 - Septembre</option>
                                <option value="10">10 - Octobre</option>
                                <option value="11">11 - Novembre</option>
                                <option value="12">12 - Décembre</option>
                            </select>
                        </div>
                        <div style="margin-bottom: 8px;" class="col-md-3">
                            <label for="annee_conso" class="form-label rf2-title"><strong>Année de consommation :</strong></label>
                            <select id="annee_conso" class="select2 form-select form-select-lg">
                                <option value="0">Année de consommation</option>
                                @for($i=0; $i<=4; $i++)
                                @php $annee = date('Y')-$i; @endphp
                                <option value="{{$annee}}">{{$annee}}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div id="btn_recherche_facture_reglement" class="divider divider-dashed">
                        <div class="rf2-actions">
                            <br>
                                <center>
                                    <button onclick="recherche_factures_a_regler();" type="button" class="btn rounded-pill btn-success waves-effect rf2-btn" id="btn_ajout_temp">
                                        <i class='menu-icon tf-icons ti ti-search'></i>
                                        Rechercher et afficher
                                    </button>
                                </center>
                            <br>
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
