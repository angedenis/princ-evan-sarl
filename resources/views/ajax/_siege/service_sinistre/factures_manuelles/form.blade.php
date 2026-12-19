@include('ajax._siege.partials.style_reglement')

<style>
    /* ---------- Réception des factures manuelles (propre à cette page) ---------- */
    .factures-manuelles .rg-col-5 { grid-column: span 5; }
    .factures-manuelles .rg-col-7 { grid-column: span 7; }
    .factures-manuelles .rg-col-8 { grid-column: span 8; }
    .factures-manuelles .rg-col-9 { grid-column: span 9; }
    .factures-manuelles .fmr-lien-imprime { margin-top: 12px; color: var(--rg-muted); font-size: .78rem; }
    .factures-manuelles .fmr-lien-imprime a { margin: 0 4px; color: var(--rg-red); font-weight: 800; }
    @media (max-width: 991.98px) {
        .factures-manuelles .rg-col-5, .factures-manuelles .rg-col-7, .factures-manuelles .rg-col-8, .factures-manuelles .rg-col-9 { grid-column: span 12; }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y reglement-factures factures-manuelles">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'saisie_des_factures_manuelles',
        'titre' => $bandeau ?? 'Réception des factures manuelles',
        'sous_titre' => 'Choisissez le prestataire, saisissez l\'entête et les lignes de la facture papier, puis imprimez le bordereau.',
        'icone' => 'file-import',
        'etapes' => ['Prestataire', 'Facture et lignes', 'Bordereau'],
        'etapes_id' => 'fmr_etapes',
    ])

    <!-- Étape 1 : prestataire -->
    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-building-hospital"></i></div>
            <div>
                <h2>1. Choisir le prestataire</h2>
                <span>Le formulaire de la facture s'ouvre dès que le prestataire est choisi.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); commencer_saisie_manuelle_facture();">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-7">
                            <label for="prestataire" class="form-label">Prestataire <span class="required">*</span></label>
                            <select id="prestataire" class="select2 form-select">
                                <option value="0">Sélectionnez le prestataire</option>
                                @foreach($presta as $value)
                                    <option value="{{ $value->codpresta }}">{{ $value->codpresta }} - {{ $value->nompresta }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-3 boutons">
                            <button type="submit" class="rg-btn rg-btn--bloc"><i class="ti ti-file-plus"></i> Nouvelle facture</button>
                        </div>
                        <div class="rg-field rg-col-2">
                            <button type="button" class="rg-btn rg-btn--clair rg-btn--bloc" onclick="fmr_rechercher_facture_existante();"
                                    title="Retrouver une facture déjà enregistrée">
                                <i class="ti ti-search"></i> Retrouver
                            </button>
                        </div>
                    </div>
                </form>
                <div id="div_lien_imprime" class="fmr-lien-imprime">
                    Si le bordereau ne s'est pas affiché, cliquez
                    <a id="lien_imprime" onclick="rwt(this)" target="_blank" href="{{ URL('imprimer_bordereau_reception') }}"
                       data-wpurl="{{ URL('imprimer_bordereau_reception') }}"><i class="ti ti-printer"></i> ici</a>
                    pour l'afficher.
                </div>
            </div>
        </div>
    </div>

    <div id="div_retour"></div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{ URL('') }}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<div id="div_retour_verif"></div>

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>
    // Propre à cette page : réception des factures manuelles.
    $("#div_lien_imprime").hide();

    // Le choix du prestataire ouvre directement le formulaire de la facture
    $('#prestataire').on('change', function () {
        vide_ancien_resultat();
        if ($(this).val() && $(this).val() != '0') {
            commencer_saisie_manuelle_facture();
        }
    });

    function vide_ancien_resultat()
    {
        $("#div_retour").html('');
        fmr_etape(1);
    }

    function fmr_etape(n)
    {
        fx_etape('fmr_etapes', n);
    }

    // Après l'enregistrement par le JS global (traiter_reception_factures_manuelles) : écran de confirmation
    $(document).off('ajaxSuccess.facturesManuelles').on('ajaxSuccess.facturesManuelles', function (e, xhr, reglages) {
        if (!$('.factures-manuelles').length) { $(document).off('ajaxSuccess.facturesManuelles'); return; }
        if (String(reglages.url || '').indexOf('traiter_reception_factures_manuelles') === -1) { return; }
        var numregle = $.trim(xhr.responseText || '');
        if (!/^[A-Za-z0-9\-\/]+$/.test(numregle)) { return; }   // réponse d'erreur (champs cachés status/message)

        var presta = window.fmr_dernier_presta || '0';
        var resume = window.fmr_dernier_total || { nb: 0, total: 0 };
        var lien = $('#lien_imprime').data('wpurl') + '/' + encodeURIComponent(numregle);
        $('#prestataire').val('0').trigger('change.select2');
        fmr_etape(3);
        $('#div_retour').html(
            '<div class="rg-succes">'
            + '<i class="ti ti-check"></i>'
            + '<h3>Facture réceptionnée</h3>'
            + '<p>Règlement <span class="rg-code">' + $('<div>').text(numregle).html() + '</span> · ' + resume.nb + ' sinistre(s) · '
            + (Math.round(resume.total)).toLocaleString('fr-FR').replace(/\u202f|\u00a0/g, '.') + ' F</p>'
            + '<div class="rg-succes-actions">'
            + '<a class="rg-btn rg-btn--clair" target="_blank" href="' + lien + '"><i class="ti ti-printer"></i> Imprimer le bordereau</a>'
            + '<button type="button" class="rg-btn" id="fmr_meme_presta"><i class="ti ti-file-plus"></i> Autre facture du même prestataire</button>'
            + '<button type="button" class="rg-btn rg-btn--vert" onclick="appelle_page(\'saisie_des_bons\');"><i class="ti ti-pencil"></i> Saisir les bons</button>'
            + '</div></div>'
        );
        $('#fmr_meme_presta').on('click', function () { $('#prestataire').val(presta).trigger('change'); });
        $('html, body').animate({ scrollTop: 0 }, 250);
    });

    // La recherche d'une facture existante (parmi celles du prestataire) se fait dans le panneau latéral
    function fmr_rechercher_facture_existante()
    {
        if (!$('#prestataire').val() || $('#prestataire').val() == '0') {
            Swal.mixin({ toast: true, position: 'center', showConfirmButton: false, timer: 4000 })
                .fire({ icon: 'error', title: '<span style="font-size: 10pt;">Sélectionnez d\'abord le prestataire.</span>' });
            $('#prestataire').select2('open');
            return;
        }
        offcanvas_universel('rechercher_facture_existante');
        $('#declenche_offcanvas_universel')[0].click();
    }
</script>
