@include('ajax._siege.partials.style_reglement')

<style>
    /* ---------- Saisie des bons manuels (propre à cette page) ---------- */
    .saisie-bons .sb-note {
        display: flex; gap: 10px; align-items: flex-start; margin-top: 14px; padding: 10px 14px;
        border-radius: 10px; background: #fff8e6; color: #6b5414; font-size: .76rem;
    }
    .saisie-bons .sb-note i { color: #b7861b; font-size: 1.05rem; }
    .saisie-bons #loader_fin_de_saisie { position: fixed; top: 50%; left: 50%; z-index: 1090; transform: translate(-50%, -50%); }
    .saisie-bons .sb-loader { padding: 10px 18px; border-radius: 14px; background: #fff; box-shadow: 0 10px 24px rgba(25, 28, 34, .18); }
    .saisie-bons .sb-lien-imprime { margin-top: 12px; color: var(--rg-muted); font-size: .78rem; }
    .saisie-bons .sb-lien-imprime a { margin: 0 4px; color: var(--rg-red); font-weight: 800; }
</style>

<div class="container-xxl flex-grow-1 container-p-y reglement-factures saisie-bons">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'saisie_des_bons',
        'titre' => $bandeau ?? 'Saisie des bons manuels',
        'sous_titre' => 'Choisissez le prestataire et la facture reçue, saisissez ses bons, puis terminez la saisie.',
        'icone' => 'pencil',
        'etapes' => ['Prestataire', 'Facture', 'Saisie des bons', 'Fin de saisie'],
        'etapes_id' => 'sb_etapes',
    ])

    <!-- Étape 1 : prestataire -->
    <div class="rg-card" id="sb_carte_prestataire">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-building-hospital"></i></div>
            <div>
                <h2>1. Choisir le prestataire</h2>
                <span>Ses factures pas encore saisies s'affichent automatiquement.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); liste_des_sinistres_du_prestataire();">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-9">
                            <label for="prestataire" class="form-label">Prestataire <span class="required">*</span></label>
                            <select id="prestataire" class="select2 form-select">
                                <option value="0">Sélectionnez le prestataire</option>
                                @foreach($presta as $value)
                                    <option value="{{ $value->codpresta }}">{{ $value->codpresta }} - {{ $value->nompresta }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-3 boutons">
                            <button type="submit" class="rg-btn rg-btn--bloc">
                                <i class="ti ti-refresh"></i> Afficher les factures
                            </button>
                        </div>
                    </div>
                </form>
                <div class="sb-note">
                    <i class="ti ti-info-circle"></i>
                    <span>Bons d'analyse ou de radio édités par l'imprimeur (centres publics) : choisissez le type
                        <strong>ANALYSE - RADIO MANUELLE [ ARM/ ]</strong> lors de la saisie.</span>
                </div>
                <div id="div_lien_imprime" class="sb-lien-imprime">
                    Si le bordereau ne s'est pas affiché, cliquez
                    <a id="lien_imprime" onclick="rwt(this)" target="_blank" href="{{ URL('imprimer_bordereau_reception') }}"
                       data-wpurl="{{ URL('imprimer_bordereau_reception') }}"><i class="ti ti-printer"></i> ici</a>
                    pour l'afficher.
                </div>
            </div>
        </div>
    </div>

    <div id="div_retour"></div>

    <div id="loader_fin_de_saisie">
        <div class="sb-loader"><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></div>
    </div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{ URL('') }}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>

<script src="{{ config('app.url') }}public/thm/assets/js/js_telecharges/sweet_alert_2.js"></script>
<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>
    // Propre à cette page : parcours simplifié de saisie des bons manuels.
    $("#div_lien_imprime").hide();
    $('#loader_fin_de_saisie').hide();

    // Le choix du prestataire suffit : ses factures se chargent sans clic supplémentaire.
    $('#prestataire').on('change', function () {
        vide_ancien_resultat();
        if ($(this).val() != '0') {
            liste_des_sinistres_du_prestataire();
        }
    });

    function vide_ancien_resultat()
    {
        $("#div_retour").html('');
        sb_etape(1);
    }

    // Indicateur d'étape du bandeau (1 prestataire, 2 facture, 3 saisie, 4 fin)
    function sb_etape(n)
    {
        fx_etape('sb_etapes', n);
    }
</script>
