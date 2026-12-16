
<style>
    .modern-breadcrumb-facture {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-facture a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-facture a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-facture {
        border-radius: 16px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #5bccf6;
        border-bottom: 2px solid #5bccf6;
        border-left: 2px solid #5bccf6;
        border-right: 2px solid #5bccf6;
        transition: box-shadow 0.18s;
    }
    .modern-card-facture:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-facture .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1.08em;
        margin-bottom: 0.2em;
    }
    .modern-card-facture select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
        width: 100%;
    }
    .modern-card-facture select.form-select:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 2px #5bccf633;
    }
    @media (max-width: 900px) {
        .modern-breadcrumb-facture { font-size: 0.98em; padding: 0.7em 0.7em 0.7em 0.7em; }
        .modern-card-facture { padding: 0.5em 0.2em 0.5em 0.2em; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-facture">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <span style="color:#2f1c9c;"><i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-facture">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="row align-items-end g-3">
                        <div class="col-md-6 col-12 mb-2">
                            <label for="societe" class="form-label"><strong>Société privée *</strong></label>
                            <select onchange="debute_process_facture_societe();" id="societe" class="select2 form-select form-select-lg" style="width:100%">
                                <option value="0">Sélectionnez une société</option>
                                @foreach($client_portefeuille as $value)
                                    <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                @endforeach
                                @foreach($sousclients as $value)
                                    <option value="{{$value->numsouscli}}">{{$value->nomsouscli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 col-12 mb-2">
                            <label for="periode" class="form-label"><strong>Période de facture *</strong></label>
                            <select onchange="debute_process_facture_societe();" id="periode" class="select2 form-select form-select-lg" style="width:100%">
                                <option value="0">Sélectionnez une période</option>
                                <option value="1">Mensuelle</option>
                                <option value="3">Trimestrielle</option>
                                <option value="6">Semestrielle</option>
                                <option value="12">Annuelle</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour" class="row"></div>
</div>
<!-- <div class="col-12"></div> -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#div_confort').hide();
    $('#boutons_2').hide();
</script>
