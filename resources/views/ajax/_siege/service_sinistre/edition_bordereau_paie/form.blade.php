@php
    use App\Services\BordereauPaie;
    $mois_courant = date('m');
@endphp
@include('ajax._siege.partials.style_reglement')

<style>
    /* Bordereau de paie : filtres compacts, séparations claires */
    .bordereau-paie .bp-filtres .rg-grid { align-items: end; }
    .bordereau-paie .bp-filtres .select2-selection--multiple { min-height: 42px; border: 1px solid #d9dce1; border-radius: 10px; }
    .bordereau-paie .bp-filtres .select2-selection--multiple .select2-selection__choice { margin-top: 6px; border: none; border-radius: 6px; background: #fff2f2; color: #a90f16; font-size: .75rem; font-weight: 700; }
    .bordereau-paie .bp-filtres .select2-container--focus .select2-selection--multiple { border-color: var(--rg-ink); }
</style>

<div class="container-xxl flex-grow-1 container-p-y reglement-factures bordereau-paie">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'bordereau_de_paie',
        'titre' => 'Bordereau de paie',
        'sous_titre' => 'Imprimez le bordereau des règlements payés d\'une période de consommation, pour tous les prestataires ou une sélection.',
        'icone' => 'file-dollar',
    ])

    <div class="rg-card bp-filtres">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-filter"></i></div>
            <div>
                <h2>Choisir la période et les prestataires</h2>
                <span>Le bordereau reprend les règlements payés de la période de consommation choisie. Laissez « Prestataires » vide pour les prendre tous.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); bp_rechercher();">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-3">
                            <label for="bp_mois" class="form-label">Mois de consommation</label>
                            <select id="bp_mois" class="select2 form-select">
                                <option value="">Toute l'année</option>
                                @foreach(BordereauPaie::MOIS as $i => $mois)
                                    @php $m = sprintf('%02d', $i + 1); @endphp
                                    <option value="{{ $m }}" @selected($m === $mois_courant)>{{ $mois }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-2">
                            <label for="bp_annee" class="form-label">Année <span class="required">*</span></label>
                            <select id="bp_annee" class="select2 form-select">
                                @for($a = (int) date('Y'); $a >= (int) date('Y') - 5; $a--)
                                    <option value="{{ $a }}">{{ $a }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="rg-field rg-col-3">
                            <label for="bp_type" class="form-label">Type de prestataire</label>
                            <select id="bp_type" class="select2 form-select">
                                @foreach(BordereauPaie::TYPES as $code => $libelle)
                                    <option value="{{ $code }}">{{ $libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-2" id="bp_btn_rechercher">
                            <button type="submit" class="rg-btn rg-btn--bloc"><i class="ti ti-search"></i> Afficher</button>
                        </div>
                        <div class="rg-field rg-col-12">
                            <label for="bp_prestataires" class="form-label">Prestataires (facultatif)</label>
                            <select id="bp_prestataires" class="select2 form-select" multiple data-placeholder="Tous les prestataires">
                                @foreach($presta as $p)
                                    <option value="{{ $p->codpresta }}">{{ $p->codpresta }} - {{ $p->nompresta }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="section-title">APERÇU DU BORDEREAU</div>
    <div id="bp_resultat">
        <div class="rg-vide">
            <i class="ti ti-file-search"></i>
            <strong>Aucune recherche lancée</strong>
            <span>Choisissez la période, puis cliquez sur « Afficher » pour voir et imprimer le bordereau.</span>
        </div>
    </div>
</div>

<input type="hidden" id="bp_action_rechercher" value="{{ url('bordereau_paie/rechercher') }}">

<script>
    // Propre à cette page : select2 pleine largeur, textes en français, liste rattachée au champ
    $('.bordereau-paie select.select2').each(function () {
        var $s = $(this);
        if ($s.data('select2')) { $s.select2('destroy'); }
        if (!$s.parent().hasClass('position-relative')) { $s.wrap('<div class="position-relative"></div>'); }
        $s.select2({
            width: '100%',
            placeholder: $s.data('placeholder') || undefined,
            allowClear: !!$s.attr('multiple'),
            closeOnSelect: !$s.attr('multiple'),
            minimumResultsForSearch: $s.find('option').length > 8 ? 0 : Infinity,
            dropdownParent: $s.parent(),
            language: {
                noResults: function () { return 'Aucun résultat'; },
                searching: function () { return 'Recherche...'; }
            }
        });
    });

    function bp_rechercher() {
        var donnees = {
            annee: $('#bp_annee').val(),
            mois: $('#bp_mois').val(),
            type: $('#bp_type').val(),
            prestataires: $('#bp_prestataires').val() || []
        };

        $('#bp_resultat').html('<div class="rg-chargement"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $('#bp_btn_rechercher button').prop('disabled', true);

        $.ajax({
            url: $('#bp_action_rechercher').val(),
            type: 'post',
            data: donnees,
            success: function (response) {
                $('#bp_btn_rechercher button').prop('disabled', false);
                $('#bp_resultat').html(response);
            },
            error: function (x) {
                $('#bp_btn_rechercher button').prop('disabled', false);
                var message = (x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.';
                $('#bp_resultat').html('<div class="rg-vide"><i class="ti ti-alert-triangle"></i><strong>Recherche impossible</strong><span></span></div>');
                $('#bp_resultat .rg-vide span').text(message);
            }
        });
    }
</script>
