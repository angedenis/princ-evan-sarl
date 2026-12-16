<style>
    .facture-card {
        width: 100%;
        border: 1px solid #dbe4ef;
        border-top: 4px solid #5bccf6;
        border-radius: 8px;
        box-shadow: 0 8px 18px rgba(27, 39, 51, 0.12);
    }

    .facture-content-wrap {
        overflow: auto;
        width: 100%;
        border-radius: 6px;
    }

    .facture-form-label {
        font-size: 11pt;
        font-weight: 700;
        color: #344054;
    }

    .facture-input-strong {
        font-weight: 700;
    }

    .facture-divider {
        margin: 0.5rem 0 1rem;
        border-color: #e5e7eb;
    }

    .facture-option-row {
        margin-bottom: 5px;
    }

    .facture-table {
        width: 100%;
    }

    .facture-table thead th {
        background: #f3f6fa;
        color: #334155;
        font-weight: 700;
        border-bottom: 1px solid #dbe4ef;
    }

    .montant-total-input {
        font-weight: 700;
        color: #dc2626;
        background: #fff7f7;
    }

    .facture-add-btn {
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.25);
    }

    .facture-actions-panel {
        background: #eef2f7;
        border: 1px solid #dbe4ef;
        border-radius: 10px;
        width: 100%;
        padding: 1rem;
    }

    .facture-action-btn {
        box-shadow: 0 6px 14px rgba(17, 24, 39, 0.15);
    }

    #ajoutligneLoader > div {
        transform: translate(-50%, -50%);
    }
</style>

<form id="recep_form" method="POST">
    <div class="col-12">
        <div class="card mb-4 facture-card">
            <div class="card-body">
                <div class="facture-content-wrap">
                    <div class="card-datatable text-nowrap">
                        <div class="mb-3 row ">
                            <div class="alert alert-info d-flex align-items-center" role="alert">
                                <span class="alert-icon text-info me-2">
                                    <i class="ti ti-barcode ti-xs"></i>
                                </span>
                                <strong>Saisie de l'entête de la facture du prestataire.</strong>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="datfact" class="form-label facture-form-label">Date de facture :</label>
                                <input max='{{date("Y-m-d")}}' autocomplete="off" class="form-control facture-input-strong" type="date" id="datfact">
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="datdep" class="form-label facture-form-label">Date de dépôt :</label>
                                <input max='{{date("Y-m-d")}}' autocomplete="off" class="form-control facture-input-strong" type="date" id="datdep">
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="mois" class="form-label facture-form-label">Période :</label>
                                <select id="mois" class="select2 form-select form-select-lg">
                                    <option value="0">Mois</option>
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
                            <div class="col-md-2 col-form-label">
                                <label for="annee" class="form-label facture-form-label">&nbsp;</label>
                                <select id="annee" class="select2 form-select form-select-lg">
                                    <option value="0">Année</option>
                                    @for($i=0; $i<=4; $i++)
                                    @php $annee = date('Y')-$i; @endphp
                                    <option value="{{$annee}}">{{$annee}}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="annee" class="form-label facture-form-label">Type de facture</label>
                                <select id="typfact" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le type de facture</option>
                                    @foreach($typfact as $value)
                                    <option value="{{$value->typfact}}">{{$value->libfact}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <hr class="facture-divider">
                            <div class="col-md-3 facture-option-row">
                                <div class="form-check form-check-primary mt-3">
                                    <label class="form-check-label" for="complementaire">Facture complémentaire ?</label>
                                    <input class="form-check-input" type="checkbox" value="" id="complementaire">
                                </div>
                            </div>
                            <div class="col-md-3 facture-option-row">
                                <div class="form-check form-check-primary mt-3">
                                    <label class="form-check-label" for="prefinance">Facture préfinancée ?</label>
                                    <input class="form-check-input" type="checkbox" value="" id="prefinance">
                                </div>
                            </div>
                            <div class="col-md-6 facture-option-row">
                                <div class="col-md-12">
                                    <select id="codmed" class="select2 form-select form-select-lg">
                                        <option value="0">Sélectionnez un médecin</option>
                                        @foreach($medecins as $value)
                                        <option value="{{$value->codmed}}">{{$value->nomedecin}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <span class="alert-icon text-info me-2">
                                <i class="ti ti-barcode ti-xs"></i>
                            </span>
                            <strong>Saisie des détails de la facture du prestataire.</strong>
                        </div>
                        <table id="example_total" class="table table-striped facture-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td width="25%">
                                    </td>
                                    <td width="60%">
                                    </td>
                                    <td>
                                        <strong>MONTANT TOTAL</strong>
                                        <input disabled autocomplete="off" value="0" name="montant_total_facture" id="montant_total_facture" class="form-control montant_total_facture montant-total-input" type="text" placeholder="MONTANT TOTAL">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <table id="example_details" class="table table-striped facture-table">
                            <thead>
                                <tr>
                                    <th><strong>NUM. RÉFÉRENCE</strong></th>
                                    <th><strong>CLIENT</strong></th>
                                    <th><strong>MONTANT</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i=1; $i<= 5; $i++)
                                <tr>
                                    <td width="25%">
                                        <input autocomplete="off" value="" name="refact_{{$i}}" id="refact_{{$i}}" class="form-control sinistres facture-input-strong" type="text" placeholder="N° RÉFÉRENCE">
                                    </td>
                                    <td width="60%">
                                        <select id="numcli_{{$i}}" name="numcli_{{$i}}" class="select2 form-select form-select-lg">
                                            <option value="0">SELECTIONNEZ LE CLIENT</option>
                                            @foreach($clients as $value)
                                            <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input autocomplete="off" value="" name="montant_{{$i}}" id="montant_{{$i}}" class="form-control montant champ_positif facture-input-strong" type="text" placeholder="MONTANT">
                                    </td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                        <div id="suite_{{$i}}"></div>
                        <br><center>
                        <button id="ajouterlignebtn" onclick="ajouter_une_ligne();" title="Ajouter une ligne" type="button" class="btn btn-icon rounded-pill btn-primary waves-effect facture-add-btn">
                            <i class="tf-icons ti ti-plus"></i>
                        </button></center>
                        <!-- <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);"  type="button" class="btn btn-info waves-effect waves-light">Ajouter une ligne +</button> -->
                        <div id="ajoutligneLoader">
                            <div><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

</form>

<div id="div_btn_recherche" class="facture-actions-panel">
    <center>
    <button onclick="traiter_reception_factures_manuelles();" type="button" class="btn btn-success waves-effect waves-light facture-action-btn">
        <i class="ti ti-check me-1"></i>
        Saisie terminée
    </button>
    <button onclick="appelle_page('saisie_des_factures_manuelles');" type="button" class="btn btn-youtube waves-effect waves-light facture-action-btn">
        <i class="ti ti-x me-1"></i>
        Annuler la facture
    </button>
    <button onclick="offcanvas_universel('rechercher_facture_existante');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-primary waves-effect waves-light facture-action-btn">
        <i class="ti ti-search me-1"></i>
        Rechercher une facture
    </button>
    <br>
    <br>
    <center>
</div>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>

<script>
    $("#ajoutligneLoader").hide();

    $(document).ready(function(){
    $('.montant').on('input', function() {
        var total = 0;
        $('.montant').each(function() {
            var val = $(this).val()*1;
            total += val;
        });
        $('.montant_total_facture').val(total);
    });
});
</script>

<input type="hidden" id="nombreligne" value="{{$i-1}}">
<!--<input type="hidden" id="typefact" value="{{$typefact ?? ''}}">
<input type="hidden" id="codpresta" value="{{$codpresta ?? ''}}">
<input type="hidden" id="periode" value="{{$periode ?? ''}}">
-->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<div id="loarder_recherche_facture"></div>