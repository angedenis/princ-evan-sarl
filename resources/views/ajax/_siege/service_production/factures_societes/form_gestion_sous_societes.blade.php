@include('ajax._siege.partials.style_reglement')
@include('ajax._siege.service_production.factures_societes._style')

<div class="container-xxl flex-grow-1 container-p-y reglement-factures" id="page_factures_societes">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'liste_sous_societes',
        'titre' => 'Sous-sociétés',
        'sous_titre' => 'Créez les sous-sociétés d\'une société et affectez-leur des adhérents.',
        'icone' => 'building-community',
    ])

    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-search"></i></div>
            <div>
                <h2>Choisir la société</h2>
                <span>Les sous-sociétés s'affichent dès que la société est choisie.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-6">
                            <label for="societe" class="form-label">Société privée <span class="required">*</span></label>
                            <select onchange="recherche_les_sous_societes_de_la_societe();" id="societe" class="select2 form-select">
                                <option value="0">Sélectionnez une société</option>
                                @foreach($client_portefeuille as $value)
                                    <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                @endforeach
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
