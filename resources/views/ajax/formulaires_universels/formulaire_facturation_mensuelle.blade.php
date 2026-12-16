<style>
    .invoice-monthly-workspace {
        --im-ink: #30272a;
        --im-muted: #7c6e71;
        --im-line: #eee1e2;
        --im-primary: #d71920;
        --im-deep: #a90f16;
        --im-soft: #fff3f3;
        --im-accent: #f09a9e;
        --im-ring: rgba(215, 25, 32, .14);
        color: var(--im-ink);
    }

    .invoice-monthly-workspace.invoice-monthly-clinique {
        --im-primary: #c01820;
        --im-deep: #871018;
        --im-soft: #fff1f1;
        --im-accent: #d71920;
        --im-ring: rgba(192, 24, 32, .14);
    }

    .invoice-monthly-banner {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1.25rem 1.4rem;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 18px;
        background: linear-gradient(118deg, #282326 0%, #43272c 58%, #8f151d 100%);
        color: #fff;
        box-shadow: 0 16px 34px rgba(90,18,24,.15);
    }

    .invoice-monthly-banner::after {
        position: absolute;
        top: -90px;
        right: 12%;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025);
        content: "";
        pointer-events: none;
    }

    .invoice-banner-icon,
    .invoice-banner-copy,
    .invoice-banner-step {
        position: relative;
        z-index: 1;
    }

    .invoice-banner-icon {
        display: grid;
        width: 46px;
        height: 46px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 15px;
        background: rgba(255, 255, 255, .1);
        color: #ffe0e1;
        font-size: 1.35rem;
    }

    .invoice-banner-copy small {
        display: block;
        margin-bottom: .15rem;
        color: #ffd5d7;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .invoice-banner-copy h2 {
        margin: 0;
        color: #fff;
        font-size: 1.12rem;
        font-weight: 780;
    }

    .invoice-banner-copy p {
        margin: .25rem 0 0;
        color: rgba(255, 255, 255, .76);
        font-size: .82rem;
    }

    .invoice-banner-step {
        padding: .45rem .7rem;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 999px;
        background: rgba(65,0,5,.16);
        color: #fff;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .invoice-monthly-card {
        padding: 1.4rem;
        border: 1px solid var(--im-line);
        border-top: 4px solid var(--im-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(62,25,29,.07);
    }

    .invoice-monthly-fields {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(200px, .85fr);
        align-items: end;
        gap: 1rem;
        margin: 0;
    }

    .invoice-monthly-fields > .invoice-form-field {
        width: auto;
        max-width: none;
        padding: 0;
    }

    .invoice-form-field > .col-md-12 {
        margin: 0 !important;
        padding: 0;
    }

    .invoice-monthly-workspace .invoice-form-label {
        display: block;
        margin-bottom: .5rem;
        color: var(--im-ink);
        font-size: .86rem;
        font-weight: 700;
    }

    .invoice-monthly-workspace .form-select,
    .invoice-monthly-workspace .select2-container--default .select2-selection--single {
        min-height: 48px;
        border: 1px solid var(--im-line) !important;
        border-radius: 10px;
        background: #fff !important;
        color: var(--im-ink);
        font-size: .94rem;
        box-shadow: 0 2px 6px rgba(62,25,29,.025);
    }

    .invoice-monthly-workspace .form-select:focus {
        border-color: var(--im-primary) !important;
        box-shadow: 0 0 0 3px var(--im-ring) !important;
    }

    .invoice-monthly-workspace .position-relative,
    .invoice-monthly-workspace .select2-container {
        width: 100% !important;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single {
        height: 48px;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: .85rem;
        color: var(--im-ink) !important;
        line-height: 46px;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px;
        right: 8px;
    }

    .invoice-monthly-workspace .select2-container--default.select2-container--focus .select2-selection--single,
    .invoice-monthly-workspace .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--im-primary) !important;
        box-shadow: 0 0 0 3px var(--im-ring) !important;
    }

    .invoice-monthly-workspace .select2-dropdown {
        overflow: hidden;
        border-color: var(--im-line) !important;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(62,25,29,.14);
    }

    .invoice-monthly-workspace .select2-results__options {
        max-height: 240px;
        overflow-y: auto;
        overscroll-behavior-y: contain;
    }

    .invoice-monthly-workspace .select2-results__option--highlighted[aria-selected] {
        background: var(--im-primary) !important;
        color: #fff !important;
    }

    .invoice-monthly-workspace .select2-results__option[aria-selected="true"] {
        background: var(--im-soft) !important;
        color: var(--im-deep) !important;
    }

    .invoice-monthly-workspace .select2-search__field:focus {
        border-color: var(--im-primary) !important;
        box-shadow: 0 0 0 3px var(--im-ring) !important;
        outline: 0;
    }

    .invoice-monthly-fields .btn_afficher {
        display: block;
        align-self: end;
    }

    .invoice-action-btn {
        display: inline-flex;
        width: 100%;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .7rem 1rem;
        border: 0;
        border-bottom: 3px solid #780c12;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--im-primary), var(--im-deep));
        color: #fff;
        font-size: .86rem;
        font-weight: 750;
        box-shadow: 0 8px 18px rgba(169,15,22,.18);
        transition: background .18s, transform .18s, box-shadow .18s;
    }

    .invoice-action-btn:hover {
        transform: translateY(-1px);
        background: linear-gradient(135deg, var(--im-deep), #7d0d13);
        color: #fff;
        box-shadow: 0 11px 22px rgba(169,15,22,.24);
    }

    .invoice-action-btn:focus-visible {
        outline: 3px solid var(--im-ring);
        outline-offset: 3px;
    }

    .invoice-print-actions,
    .invoice-validation-state {
        grid-column: 1 / -1;
        margin: 0;
        padding: 1rem 0 0;
        border-top: 1px solid var(--im-line);
    }

    .invoice-print-actions {
        color: var(--im-muted);
        font-size: .84rem;
    }

    .invoice-print-link {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin: .65rem .55rem 0 0;
        padding: .55rem .75rem;
        border: 1px solid var(--im-line);
        border-radius: 10px;
        background: var(--im-soft);
        color: var(--im-deep);
        font-size: .82rem;
        font-weight: 700;
        text-decoration: none;
        transition: background .18s, border-color .18s;
    }

    .invoice-print-link:hover {
        border-color: var(--im-primary);
        background: #fff;
        color: var(--im-primary);
    }

    .invoice-validation-state {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid var(--im-line);
        border-radius: 12px;
        background: linear-gradient(110deg, var(--im-soft), #fffafa);
        color: var(--im-deep);
        font-size: .88rem;
        line-height: 1.5;
    }

    .invoice-validation-state-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 10px;
        background: #fff;
        color: var(--im-primary);
        font-size: 1.15rem;
    }

    .invoice-validation-state strong {
        display: block;
        margin-bottom: .15rem;
        color: var(--im-ink);
    }

    .invoice-validation-state .invoice-action-btn {
        width: auto;
        min-width: 190px;
        margin-left: auto;
    }

    @media (max-width: 767.98px) {
        .invoice-monthly-banner {
            grid-template-columns: auto minmax(0, 1fr);
            padding: 1rem;
        }

        .invoice-banner-step {
            grid-column: 2;
            justify-self: start;
        }

        .invoice-monthly-card {
            padding: 1rem;
        }

        .invoice-monthly-fields {
            grid-template-columns: minmax(0, 1fr);
        }

        .invoice-monthly-fields .btn_afficher {
            grid-column: 1;
        }

        .invoice-validation-state {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .invoice-validation-state .invoice-action-btn {
            width: 100%;
            margin-left: 0;
        }
    }
</style>
@php
    $mois_actuel = date('m');
    $annee_actuel = date('Y');
    $mois_factures = [
        '01' => 'JANVIER',
        '02' => 'FEVRIER',
        '03' => 'MARS',
        '04' => 'AVRIL',
        '05' => 'MAI',
        '06' => 'JUIN',
        '07' => 'JUILLET',
        '08' => 'AOÛT',
        '09' => 'SEPTEMBRE',
        '10' => 'OCTOBRE',
        '11' => 'NOVEMBRE',
        '12' => 'DECEMBRE',
    ];
    $mois_precedent = $mois_actuel == '01'
        ? '12'
        : sprintf('%02d', (int) $mois_actuel - 1);
    $profil_facturation = (string) session()->get('userdata')['user_profil'];
    $theme_clinique = in_array($profil_facturation, ['13', '14'], true);
@endphp

<section class="invoice-monthly-workspace{{ $theme_clinique ? ' invoice-monthly-clinique' : '' }}">
    <header class="invoice-monthly-banner">
        <div class="invoice-banner-icon" aria-hidden="true"><i class="ti ti-calendar-stats"></i></div>
        <div class="invoice-banner-copy">
            <small>Facturation mensuelle</small>
            <h2>Préparer le bordereau</h2>
            <p>Choisissez la période, puis consultez ou imprimez vos documents.</p>
        </div>
        <span class="invoice-banner-step">01&nbsp; / &nbsp;PÉRIODE</span>
    </header>

    <section class="invoice-monthly-card">
    <div id="retour_form_facturation_mensuelle" class="invoice-monthly-fields">
        <div class="invoice-form-field col-md-4">
            <div class="col-md-12 mb-4">
                <label for="mois" class="invoice-form-label">
                    <strong>Mois concerné <span aria-hidden="true">*</span></strong>
                </label>
                <select id="mois" class="invoice-month-select form-select form-select-lg">
                    @foreach($mois_factures as $numero_mois => $nom_mois)
                        <option value="{{ $numero_mois }}" @if($numero_mois == $mois_precedent) selected @endif>{{ $nom_mois }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="invoice-form-field col-md-4">
            <div class="col-md-12 mb-4">
                <label for="annee" class="invoice-form-label">
                    <strong>Année concernée <span aria-hidden="true">*</span></strong>
                </label>
                <select id="annee" class="select2 form-select form-select-lg">
                    @if($mois_actuel == '01')
                        <option value="{{$annee_actuel-1}}">{{$annee_actuel-1}}</option>
                    @else
                        <option value="{{$annee_actuel}}">{{$annee_actuel}}</option>
                        @if(session()->get('userdata')['user_profil'] == '16')
                            <option value="{{$annee_actuel-1}}">{{$annee_actuel-1}}</option>
                        @endif
                    @endif
                </select>
            </div>
        </div>
        <div class="invoice-form-field col-md-4 btn_afficher">
            @if(isset($facture_validee) && $facture_validee == true)
                <button id="btn_affiche_visualisation" onclick="reimprimer_bordereau_facture('{{ $id_facture ?? '' }}');" type="button" class="invoice-action-btn">
                    <i class="ti ti-printer" aria-hidden="true"></i>
                    Réimprimer le bordereau
                </button>
            @else
                <button id="btn_affiche_visualisation" onclick="recherche_affiche_donnees_facturation_mensuelle();" type="button" class="invoice-action-btn">
                    <i class="ti ti-search" aria-hidden="true"></i>
                    Rechercher et afficher
                </button>
            @endif
        </div>
        <div id="div_lien_imprime" class="invoice-print-actions">
            <span>Documents de facturation</span>
            <a id="lien_imprime" target="_blank" href="{{URL('imprimer_bordereau')}}" class="invoice-print-link">
                <i class="tf-icons ti ti-printer" aria-hidden="true"></i>
                Bordereau
            </a>
            <a id="lien_imprime_details" target="_blank" href="{{URL('imprimer_details_bordereau')}}" class="invoice-print-link">
                <i class="tf-icons ti ti-list" aria-hidden="true"></i>
                Détails du bordereau
            </a>
        </div>
        @if(isset($facture_validee) && $facture_validee == true)
            <div class="invoice-validation-state" role="status">
                <span class="invoice-validation-state-icon" aria-hidden="true">
                    <i class="ti ti-circle-check"></i>
                </span>
                <div>
                    <strong>Bordereau déjà validé</strong>
                    <span>Vous pouvez le réimprimer si nécessaire.</span>
                </div>
                <button onclick="reimprimer_bordereau_facture('{{ $id_facture ?? '' }}');" type="button" class="invoice-action-btn">
                    <i class="ti ti-printer" aria-hidden="true"></i>
                    Réimprimer le bordereau
                </button>
            </div>
        @endif
    </div>
    </section>
</section>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $("#div_lien_imprime").hide();

    $(function() {
        var $mois = $('#mois');
        if ($mois.length && !$mois.hasClass('select2-hidden-accessible')) {
            $mois.wrap('<div class="position-relative invoice-month-select-wrap"></div>');
            $mois.select2({
                width: '100%',
                placeholder: 'Sélectionnez un mois',
                minimumResultsForSearch: 0,
                dropdownParent: $mois.parent()
            });
        }
    });

    // Fonction pour réimprimer le bordereau validé
    function reimprimer_bordereau_facture(id_facture) {
        if(!id_facture) {
            alert('Identifiant de facture manquant.');
            return;
        }
        // Ouvre le PDF du bordereau dans un nouvel onglet (adaptez l'URL selon votre route Laravel)
        var url = '/sogemadsante/facturation/bordereau/pdf/' + encodeURIComponent(id_facture);
        window.open(url, '_blank');
    }
</script>
