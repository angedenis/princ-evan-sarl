@include('ajax._siege.partials.style_reglement')
@include('ajax._siege.service_production.factures_societes._style')

<div class="container-xxl flex-grow-1 container-p-y reglement-factures" id="page_factures_societes">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'recherche_facture',
        'titre' => 'Trouver une facture',
        'sous_titre' => 'Retrouvez les factures d\'une société et leur état de règlement.',
        'icone' => 'file-search',
    ])

    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-search"></i></div>
            <div>
                <h2>Rechercher les factures</h2>
                <span>La liste s'affiche dès que la société et l'année sont choisies.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-6">
                            <label for="societe" class="form-label">Société privée <span class="required">*</span></label>
                            <select onchange="recherche_facture_societe();" id="societe" class="select2 form-select">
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
                            <label for="annee" class="form-label">Année de facture <span class="required">*</span></label>
                            <select onchange="recherche_facture_societe();" id="annee" class="select2 form-select">
                                <option value="0">Sélectionnez une année</option>
                                @for($i=0; $i<=4; $i++)
                                @php $annee = date('Y')-$i; @endphp
                                <option value="{{$annee}}">{{$annee}}</option>
                                @endfor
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
