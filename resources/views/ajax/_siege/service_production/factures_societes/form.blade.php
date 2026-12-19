@include('ajax._siege.partials.style_reglement')
@include('ajax._siege.service_production.factures_societes._style')

<div class="container-xxl flex-grow-1 container-p-y reglement-factures" id="page_factures_societes">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'facture_societe_privee',
        'titre' => 'Créer une facture',
        'sous_titre' => 'Établissez la facture d\'une société privée ou d\'une sous-société.',
        'icone' => 'file-plus',
    ])

    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-search"></i></div>
            <div>
                <h2>Société et période</h2>
                <span>Le détail de la facture s'affiche dès que la société et la période sont choisies.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-6">
                            <label for="societe" class="form-label">Société privée <span class="required">*</span></label>
                            <select onchange="debute_process_facture_societe();" id="societe" class="select2 form-select">
                                <option value="0">Sélectionnez une société</option>
                                @foreach($client_portefeuille as $value)
                                    <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                @endforeach
                                @foreach($sousclients as $value)
                                    <option value="{{$value->numsouscli}}">{{$value->nomsouscli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-6">
                            <label for="periode" class="form-label">Période de facture <span class="required">*</span></label>
                            <select onchange="debute_process_facture_societe();" id="periode" class="select2 form-select">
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
<script>fs_init_select2();</script>
<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#div_confort').hide();
    $('#boutons_2').hide();
</script>
