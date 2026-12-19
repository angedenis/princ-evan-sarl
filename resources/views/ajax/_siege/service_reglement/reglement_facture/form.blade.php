@include('ajax._siege.partials.style_reglement')


<div class="container-xxl flex-grow-1 container-p-y reglement-factures">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'reglement_facture',
        'titre' => $bandeau ?? 'Règlement des factures',
        'sous_titre' => 'Réglez les factures validées d\'un prestataire par chèque, virement ou mobile money.',
        'icone' => 'cash-banknote',
    ])

    <!-- Étape 1 : recherche -->
    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-search"></i></div>
            <div>
                <h2>1. Rechercher les factures à régler</h2>
                <span>Seules les factures validées et pas encore payées sont proposées. Le champ marqué d'un <strong>*</strong> est obligatoire.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); recherche_factures_a_regler();">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-6">
                            <label for="prestataire" class="form-label">Prestataire <span class="required">*</span></label>
                            <select id="prestataire" class="select2 form-select">
                                <option value="0">Sélectionnez le prestataire</option>
                                @foreach($presta as $value)
                                    <option value="{{ $value->codpresta }}">{{ $value->codpresta }} - {{ $value->nompresta }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Compagnie masquée : le règlement porte toujours sur la compagnie 1 (codcomp) --}}
                        <input type="hidden" id="compagnie" value="1">
                        <div class="rg-field rg-col-2">
                            <label for="mois_conso" class="form-label">Mois de consommation</label>
                            <select id="mois_conso" class="select2 form-select">
                                <option value="0">Tous</option>
                                @foreach(['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'] as $i => $mois)
                                    <option value="{{ sprintf('%02d', $i + 1) }}">{{ sprintf('%02d', $i + 1) }} - {{ $mois }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-2">
                            <label for="annee_conso" class="form-label">Année</label>
                            <select id="annee_conso" class="select2 form-select">
                                <option value="0">Toutes</option>
                                @for($i = 0; $i <= 4; $i++)
                                    <option value="{{ date('Y') - $i }}">{{ date('Y') - $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="rg-field rg-col-2" id="btn_recherche_facture_reglement">
                            <button type="submit" class="rg-btn rg-btn--bloc"><i class="ti ti-search"></i> Rechercher</button>
                        </div>
                    </div>
                    <span class="rg-aide">Le mois ne filtre que s'il est choisi avec l'année.</span>
                </form>
            </div>
        </div>
    </div>

    <!-- Résultats -->
    <div class="section-title">RÈGLEMENTS PRÊTS À PAYER</div>
    <div id="div_retour">
        <div class="rg-vide">
            <i class="ti ti-file-search"></i>
            <strong>Aucune recherche lancée</strong>
            <span>Choisissez un prestataire, puis cliquez sur « Rechercher ».</span>
        </div>
    </div>
</div>

<input type="hidden" id="action_ajoute_reglement_pour_paiement" value="{{ url('ajoute_reglement_pour_paiement') }}">
<input type="hidden" id="action_enregistrer_paiement_reglement" value="{{ url('enregistrer_paiement_reglement') }}">

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>

<script>
// select2 propre à la page Règlement (et au détail injecté dans #div_affiche_details_reglement) :
// pleine largeur, libellé de la 1re option comme indication, liste rattachée au champ, textes en français.
window.rf_init_select2 = function (portee) {
    $(portee || '.reglement-factures').find('select.select2').each(function () {
        var $s = $(this);
        if ($s.data('rf-s2')) { return; }
        if ($s.data('select2')) { $s.select2('destroy'); }
        if (!$s.parent().hasClass('position-relative')) { $s.wrap('<div class="position-relative"></div>'); }
        var premiere = $s.find('option').first();
        var $modal = $s.closest('.modal');
        $s.select2({
            width: '100%',
            placeholder: premiere.val() === '' ? premiere.text() : undefined,
            allowClear: premiere.val() === '' && !!$s.data('effacable'),
            minimumResultsForSearch: $s.find('option').length > 8 ? 0 : Infinity,
            dropdownParent: $modal.length ? $modal : $s.parent(),
            language: {
                noResults: function () { return 'Aucun résultat'; },
                searching: function () { return 'Recherche...'; }
            }
        }).data('rf-s2', true);
    });
};
rf_init_select2('.reglement-factures');
</script>

<script>
// Propre à cette page : remplace la version du JS global (dashboard_scripts_du_dashboard_3.min.js)
function recherche_factures_a_regler() {

    var prestataire = $("#prestataire").val();
    var compagnie = $("#compagnie").val();
    var mois_conso = $("#mois_conso").val();
    var annee_conso = $("#annee_conso").val();

    if (!prestataire || prestataire.replace(/\s+/g, '') == '0') {
        Swal.fire({
            icon: 'warning',
            title: '<font style="font-size: 12pt;">Sélectionnez un prestataire svp.</font>',
            showConfirmButton: true
        }).then(function () { $("#prestataire").select2('open'); });
        return;
    }

    $("#div_retour").html('<div class="rg-chargement"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#btn_recherche_facture_reglement button").prop('disabled', true);

    $.ajax({
        url: $("#action_recherche_factures_a_regler").val(),
        data: {
            'prestataire': prestataire,
            'compagnie': compagnie,
            'mois_conso': mois_conso,
            'annee_conso': annee_conso
        },
        type: 'post',
        success: function(response) {
            $("#btn_recherche_facture_reglement button").prop('disabled', false);
            $("#div_retour").html(response);
        },
        error: function(x) {
            $("#btn_recherche_facture_reglement button").prop('disabled', false);
            var message = (x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.';
            $("#div_retour").html('<div class="rg-vide"><i class="ti ti-alert-triangle"></i><strong>Recherche impossible</strong><span></span></div>');
            $("#div_retour .rg-vide span").text(message);
            Swal.fire({
                icon: 'error',
                title: '<font style="font-size: 12pt;">' + $('<div>').text(message).html() + '</font>',
                showConfirmButton: true
            });
        }
    });
}
</script>
