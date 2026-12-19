@include('ajax._siege.partials.style_reglement')
<style>
    /* ---------- Caisse ---------- */

    .reglement-factures .cs-solde { border-left-color: var(--rg-ink); background: var(--rg-ink); color: #fff; }
    .reglement-factures .cs-solde small { color: #a7acb5 !important; }
    .reglement-factures .cs-solde strong { color: #fff; font-size: 1.35rem !important; }
    .reglement-factures .cs-solde span, .reglement-factures .rg-kpi span { display: block; margin-top: 2px; color: var(--rg-muted); font-size: .7rem; }
    .reglement-factures .cs-solde span { color: #a7acb5; }
    .reglement-factures .cs-kpi-entree { border-left-color: var(--rg-green); }
    .reglement-factures .cs-kpi-entree strong { color: var(--rg-green); }
    .reglement-factures .cs-kpi-sortie { border-left-color: var(--rg-red); }
    .reglement-factures .cs-kpi-sortie strong { color: var(--rg-red-dark); }

    .reglement-factures .cs-raccourcis { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
    .reglement-factures .cs-raccourci { padding: 5px 11px; border: 1px solid transparent; border-radius: 999px; background: #f1f2f4; color: #3a4049; font-size: .74rem; font-weight: 700; cursor: pointer; }
    .reglement-factures .cs-raccourci:hover, .reglement-factures .cs-raccourci.actif { border-color: var(--rg-ink); background: var(--rg-ink); color: #fff; }
    .reglement-factures .cs-montant { height: 56px; font-size: 1.45rem !important; font-weight: 800 !important; letter-spacing: .02em; font-variant-numeric: tabular-nums; }
    .reglement-factures .cs-montant-lettres { min-height: 18px; color: var(--rg-muted); font-size: .72rem; font-style: italic; }
    .reglement-factures .cs-mois { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 6px; }
    .reglement-factures .cs-mois label { margin: 0; cursor: pointer; }
    .reglement-factures .cs-mois input { position: absolute; opacity: 0; pointer-events: none; }
    .reglement-factures .cs-mois span { display: block; padding: 8px 0; border: 1px solid var(--rg-line); border-radius: 8px; background: #fff; font-size: .74rem; font-weight: 800; text-align: center; }
    .reglement-factures .cs-mois input:checked + span { border-color: var(--rg-red); background: var(--rg-red); color: #fff; }
    .reglement-factures .cs-mois input:focus-visible + span { outline: 2px solid var(--rg-red); outline-offset: 2px; }
    .reglement-factures .cs-fonds { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
    .reglement-factures .cs-fonds div { padding: 10px 12px; border-radius: 10px; background: #fafafb; }
    .reglement-factures .cs-fonds small { display: block; color: var(--rg-muted); font-size: .66rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
    .reglement-factures .cs-fonds strong { font-size: .95rem; font-variant-numeric: tabular-nums; }
    .reglement-factures .cs-negatif { color: var(--rg-red-dark) !important; }
    .reglement-factures .cs-positif { color: var(--rg-green) !important; }
    .reglement-factures .cs-jauge { height: 7px; margin-top: 6px; overflow: hidden; border-radius: 999px; background: #eef0f2; }
    .reglement-factures .cs-jauge i { display: block; height: 100%; border-radius: 999px; background: var(--rg-green); }
    .reglement-factures .cs-jauge i.alerte { background: #e5a100; }
    .reglement-factures .cs-jauge i.depasse { background: var(--rg-red); }
    .reglement-factures .cs-nature { grid-template-columns: repeat(2, minmax(0, 1fr)); margin: 14px 0 0; }
    .reglement-factures tr.cs-annule td { color: #a7acb5; text-decoration: line-through; }
    .reglement-factures tr.cs-annule td.cs-motif { text-decoration: none; }
    .reglement-factures tr.cs-auto td { background: #fafafb; color: var(--rg-muted); font-size: .74rem; }
    .reglement-factures .cs-actions { display: flex; gap: 6px; justify-content: flex-end; }
    .reglement-factures .cs-icone-btn { display: inline-grid; width: 32px; height: 32px; place-items: center; border: 1px solid transparent; border-radius: 8px; background: #f1f2f4; color: var(--rg-ink); cursor: pointer; }
    .reglement-factures .cs-icone-btn:hover { border-color: var(--rg-ink); background: var(--rg-ink); color: #fff; }
    .reglement-factures .cs-icone-btn.danger:hover { border-color: var(--rg-red); background: var(--rg-red); }
    .reglement-factures .cs-recap { display: flex; flex-wrap: wrap; gap: 4px 14px; align-items: center; font-size: .8rem; }
    .reglement-factures .cs-recap b { font-size: 1.2rem; font-variant-numeric: tabular-nums; }
    .reglement-factures .cs-filtre-zone { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
    .reglement-factures [hidden] { display: none !important; }
    .reglement-factures .rg-alerte { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; border: 1px solid #f3d19c; border-radius: 12px; background: #fffaf0; color: #7a4a00; font-size: .8rem; }
    .reglement-factures .rg-alerte i { font-size: 1.3rem; }
    .ui-autocomplete { z-index: 2000 !important; max-height: 300px; overflow-y: auto; }
    @media (max-width: 991.98px) {
        .reglement-factures .cs-fonds { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .reglement-factures .cs-mois { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }

    /* ---------- Caisse : rendu compact et lisible ----------
       Pas de bordures épaisses : séparations par l'espacement et des filets très clairs (#eef0f3).
       Une seule carte pour la saisie, sections séparées par un filet ; tailles réduites pour limiter le défilement. */
    #page_caisse { --cs-filet: #eef0f3; --cs-bord: #e4e7ec; }

    /* Chiffres du jour : un bandeau blanc, valeurs séparées par des filets fins */
    #page_caisse .rg-kpis { gap: 0; margin-bottom: 14px; overflow: hidden; border: 1px solid var(--cs-bord); border-radius: 14px; background: #fff; }
    #page_caisse .rg-kpi { padding: 12px 18px; border: 0; border-left: 1px solid var(--cs-filet); border-radius: 0; background: transparent; }
    #page_caisse .rg-kpi:first-child { border-left: 0; }
    #page_caisse .rg-kpi small { font-size: .64rem; letter-spacing: .07em; }
    #page_caisse .rg-kpi strong { margin-top: 2px; font-size: 1.05rem; }
    #page_caisse .rg-kpi span { margin-top: 1px; font-size: .68rem; }
    #page_caisse .cs-solde { background: transparent; color: var(--rg-ink); }
    #page_caisse .cs-solde small, #page_caisse .cs-solde span { color: var(--rg-muted) !important; }
    #page_caisse .cs-solde strong { color: var(--rg-ink); font-size: 1.2rem !important; }

    /* Onglets : barre latérale commune (fx-onglets--lateral, partiel entete_factures), ici des boutons */
    #page_caisse .cs-onglet { font-family: inherit; text-align: left; }

    /* Saisie : une seule carte, trois sections séparées par un filet */
    #page_caisse #cs_form { border: 1px solid var(--cs-bord); border-radius: 14px; background: #fff; box-shadow: 0 1px 2px rgba(25, 28, 34, .04); }
    #page_caisse #cs_form[hidden] { display: none; }
    #page_caisse #cs_form > .rg-card { margin: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    #page_caisse #cs_form > .rg-card + .rg-card { border-top: 1px solid var(--cs-filet); }
    #page_caisse .rg-card { margin-bottom: 14px; border-color: var(--cs-bord); border-radius: 14px; box-shadow: 0 1px 2px rgba(25, 28, 34, .04); }
    #page_caisse .rg-card-head { gap: 10px; padding: 14px 20px 4px; border-bottom: 0; border-radius: 0; background: transparent; }
    #page_caisse .rg-card-head .rg-icone { width: 28px; height: 28px; flex-basis: 28px; border-radius: 8px; font-size: .95rem; }
    #page_caisse .rg-card-head h2 { font-size: .88rem; }
    #page_caisse .rg-card-head span { margin-top: 0; font-size: .72rem; }
    #page_caisse .rg-card-body { padding: 8px 20px 16px 58px; border-radius: 0; background: transparent; }
    #page_caisse [data-panneau="journal"] .rg-card-body, #page_caisse [data-panneau="fonds"] .rg-card-body { padding-left: 20px; }
    #page_caisse .rg-panel { padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    #page_caisse .rg-panel-titre { margin: 14px 0 8px !important; font-size: .7rem; }
    #page_caisse .rg-grid { align-items: start; gap: 10px 12px; }
    #page_caisse .form-label { margin-bottom: 4px; font-size: .7rem; }
    #page_caisse .rg-aide { margin-top: 3px; font-size: .68rem; }

    /* Champs plus bas */
    #page_caisse .form-control, #page_caisse .form-select,
    #page_caisse .select2-container--default .select2-selection--single { min-height: 38px; height: 38px; border-color: var(--cs-bord) !important; border-radius: 8px !important; font-size: .8rem; }
    /* Select2 : flèche dessinée, retrait du texte et liste détachée du fond */
    #page_caisse .select2-selection--single { position: relative; }
    #page_caisse .select2-selection--single .select2-selection__rendered { padding-right: 34px; padding-left: 14px; }
    #page_caisse .select2-selection--single .select2-selection__arrow { display: none; }
    #page_caisse .select2-selection--single::after { position: absolute; top: 50%; right: 15px; width: 8px; height: 8px; margin-top: -6px; border-right: 2px solid #707783; border-bottom: 2px solid #707783; transform: rotate(45deg); content: ""; pointer-events: none; }
    #page_caisse .select2-container--open .select2-selection--single::after { margin-top: -2px; transform: rotate(225deg); }
    #page_caisse .select2-dropdown { overflow: hidden; border: 1px solid var(--cs-bord); border-radius: 10px; box-shadow: 0 12px 28px rgba(25, 28, 34, .16); font-size: .82rem; }
    #page_caisse .select2-results__option { font-size: .82rem; }
    #page_caisse .select2-search--dropdown .select2-search__field { min-height: 36px; padding: 0 10px; border: 1px solid var(--cs-bord); border-radius: 8px; outline: none; }
    #page_caisse .select2-search--dropdown .select2-search__field:focus { border-color: var(--rg-red); }
    #page_caisse .cs-montant { height: 42px !important; font-size: 1.2rem !important; }
    #page_caisse .rg-reference { height: 38px; font-size: .86rem; }

    /* Cartes à choisir (sens, mode) : filet de 1 px, sélection par la couleur du fond */
    #page_caisse .rg-modes { gap: 8px; margin-bottom: 12px; }
    #page_caisse .rg-mode-carte { gap: 10px; padding: 8px 12px; border: 1px solid var(--cs-bord); border-radius: 10px; }
    #page_caisse .rg-mode-carte i { width: 30px; height: 30px; flex: 0 0 30px; border-radius: 8px; font-size: 1rem; }
    #page_caisse .rg-mode-carte strong { font-size: .8rem; }
    #page_caisse .rg-mode-carte span { font-size: .68rem; }
    #page_caisse .rg-mode:hover .rg-mode-carte { border-color: #d5d9df; background: #fafbfc; }
    #page_caisse .rg-mode input:checked + .rg-mode-carte { border-color: rgba(215, 25, 32, .45); background: var(--rg-red-soft); box-shadow: none; }

    /* Entrée / sortie : deux grands boutons, pleins quand ils sont choisis (vert = argent reçu, rouge = argent remis) */
    #page_caisse .cs-sens { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
    #page_caisse .cs-sens .rg-mode { --cs-ton: var(--rg-red); --cs-ton-clair: var(--rg-red-soft); --cs-ombre: rgba(215, 25, 32, .28); }
    #page_caisse .cs-sens .cs-sens-entree { --cs-ton: var(--rg-green); --cs-ton-clair: var(--rg-green-soft); --cs-ombre: rgba(18, 128, 92, .28); }
    #page_caisse .cs-sens .rg-mode-carte { position: relative; gap: 14px; height: 100%; min-height: 76px; padding: 14px 52px 14px 16px; border: 1px solid transparent; border-radius: 14px; background: var(--cs-ton-clair); transition: background-color .15s ease, box-shadow .15s ease; }
    #page_caisse .cs-sens .rg-mode-carte i { width: 46px; height: 46px; flex: 0 0 46px; border-radius: 12px; background: #fff; color: var(--cs-ton); font-size: 1.5rem; }
    #page_caisse .cs-sens .rg-mode-carte strong { color: var(--cs-ton); font-size: 1.02rem; font-weight: 800; }
    #page_caisse .cs-sens .rg-mode-carte span span { margin-top: 2px; color: #4a505b; font-size: .76rem; }
    #page_caisse .cs-sens .rg-mode-carte::after { position: absolute; top: 50%; right: 18px; display: grid; width: 22px; height: 22px; margin-top: -11px; place-items: center; border: 2px solid var(--cs-ton); border-radius: 50%; background: #fff; color: var(--cs-ton); font-size: .8rem; font-weight: 900; line-height: 1; opacity: .55; content: ""; }
    #page_caisse .cs-sens .rg-mode:hover .rg-mode-carte { border-color: var(--cs-ton); background: var(--cs-ton-clair); }
    #page_caisse .cs-sens .rg-mode input:checked + .rg-mode-carte { border-color: var(--cs-ton); background: var(--cs-ton); box-shadow: 0 8px 20px var(--cs-ombre); }
    #page_caisse .cs-sens .rg-mode input:checked + .rg-mode-carte i { background: #fff; color: var(--cs-ton); }
    #page_caisse .cs-sens .rg-mode input:checked + .rg-mode-carte strong, #page_caisse .cs-sens .rg-mode input:checked + .rg-mode-carte span span { color: #fff; }
    #page_caisse .cs-sens .rg-mode input:checked + .rg-mode-carte::after { border-color: #fff; opacity: 1; content: "\2713"; }
    #page_caisse .cs-sens .rg-mode input:focus-visible + .rg-mode-carte { outline: 3px solid var(--cs-ton); outline-offset: 3px; }
    @media (max-width: 575.98px) { #page_caisse .cs-sens { grid-template-columns: minmax(0, 1fr); gap: 10px; } }

    /* Modes de règlement : même langage que entrée / sortie, plein rouge quand il est choisi */
    #page_caisse .cs-modes { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; margin-bottom: 12px; }
    #page_caisse .cs-modes .rg-mode-carte { position: relative; align-items: center; gap: 8px; height: 100%; min-height: 46px; padding: 7px 10px 7px 8px; border: 1px solid transparent; border-radius: 10px; background: #f4f5f7; text-align: left; transition: background-color .15s ease, box-shadow .15s ease; }
    #page_caisse .cs-modes .rg-mode-carte i { width: 28px; height: 28px; flex: 0 0 28px; border-radius: 8px; background: #fff; color: var(--rg-red); font-size: 1rem; }
    #page_caisse .cs-modes .rg-mode-carte strong { font-size: .78rem; font-weight: 800; line-height: 1.2; }
    #page_caisse .cs-modes .rg-mode:hover .rg-mode-carte { border-color: rgba(215, 25, 32, .35); background: var(--rg-red-soft); }
    #page_caisse .cs-modes .rg-mode input:checked + .rg-mode-carte { border-color: var(--rg-red); background: var(--rg-red); box-shadow: 0 3px 10px rgba(215, 25, 32, .2); }
    #page_caisse .cs-modes .rg-mode input:checked + .rg-mode-carte i { background: #fff; color: var(--rg-red); }
    #page_caisse .cs-modes .rg-mode input:checked + .rg-mode-carte strong { color: #fff; }
    #page_caisse .cs-modes .rg-mode input:checked + .rg-mode-carte::after { position: absolute; top: -6px; right: -6px; display: grid; width: 18px; height: 18px; place-items: center; border: 1px solid var(--rg-red); border-radius: 50%; background: #fff; color: var(--rg-red); font-size: .66rem; font-weight: 900; line-height: 1; content: "\2713"; }
    #page_caisse .cs-modes .rg-mode input:focus-visible + .rg-mode-carte { outline: 3px solid var(--rg-red); outline-offset: 3px; }
    @media (max-width: 991.98px) { #page_caisse .cs-modes { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { #page_caisse .cs-modes { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* Raccourcis et mois : pastilles fines */
    #page_caisse .cs-raccourcis { gap: 5px; margin-top: 4px; }
    #page_caisse .cs-raccourci { padding: 4px 10px; font-size: .72rem; }
    #page_caisse .cs-raccourci:hover { border-color: transparent; background: #e6e8eb; color: var(--rg-ink); }
    #page_caisse .cs-raccourci.actif { border-color: transparent; background: var(--rg-red); color: #fff; }
    #page_caisse .cs-mois { grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 4px; }
    #page_caisse .cs-mois span { padding: 9px 0; border-color: var(--cs-bord); border-radius: 7px; font-size: .7rem; }
    #page_caisse .cs-mois label:hover span { background: #f6f7f9; }

    /* Récapitulatif : barre claire, plus d'aplat noir */
    #page_caisse .rg-barre { position: sticky; bottom: 10px; gap: 10px 16px; margin: 14px -4px 0; padding: 10px 14px; border: 1px solid var(--cs-bord); border-radius: 12px; background: #f7f8fa; color: var(--rg-ink); box-shadow: 0 6px 18px rgba(25, 28, 34, .08); }
    #page_caisse .cs-recap { flex: 1 1 260px; min-width: 0; color: #3a4049; font-size: .78rem; }
    #page_caisse .cs-recap b { color: var(--rg-ink); font-size: 1.05rem; }
    #page_caisse .rg-btn { min-height: 38px; padding: 8px 16px; border-radius: 9px; font-size: .8rem; }
    #page_caisse .rg-btn--clair { background: #fff; border-color: var(--cs-bord); }
    #page_caisse .rg-btn--clair:hover:not(:disabled) { border-color: #cfd3d9; background: #f1f2f4; color: var(--rg-ink); }

    /* Journal et fonds : lignes plus serrées, filets clairs */
    #page_caisse .rg-table-zone { border-color: var(--cs-bord); border-radius: 10px; }
    #page_caisse .rg-table td { padding: 7px 10px; border-top-color: var(--cs-filet); }
    #page_caisse .rg-table thead th { padding: 8px 10px; }
    #page_caisse .rg-table tfoot td { padding: 8px 10px; border-top: 1px solid var(--cs-bord); }
    #page_caisse .cs-icone-btn { width: 28px; height: 28px; border-radius: 7px; }
    #page_caisse .cs-fonds div { padding: 8px 10px; }
    #page_caisse .rg-alerte { padding: 9px 12px; border-color: #f6e2bf; }

    @media (max-width: 1199.98px) { #page_caisse .cs-mois { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
    @media (max-width: 991.98px) {
        #page_caisse .rg-kpi:nth-child(3) { border-left: 0; }
        #page_caisse .rg-kpi:nth-child(n+3) { border-top: 1px solid var(--cs-filet); }
        #page_caisse .rg-card-body { padding-left: 20px; }
    }
    #page_caisse .cs-etape { display: block; margin-top: 4px; padding: 6px 10px; border: 0; border-radius: 8px; background: var(--rg-red-soft); color: var(--rg-red-dark); font-size: .76rem; font-weight: 700; cursor: pointer; }
    #page_caisse .cs-etape:hover, #page_caisse .cs-etape:focus-visible { background: var(--rg-red); color: #fff; outline: 0; }
    /* Assurés trouvés (remboursement individuel) */
    #page_caisse #cs_assures { max-height: 250px; margin-top: 6px; overflow-y: auto; border-radius: 10px; background: #f7f8fa; }
    #page_caisse #cs_assures button { display: block; width: 100%; padding: 9px 12px; border: 0; border-top: 1px solid var(--cs-filet); background: transparent; color: var(--rg-ink); font-size: .8rem; text-align: left; cursor: pointer; }
    #page_caisse #cs_assures button:first-child { border-top: 0; }
    #page_caisse #cs_assures button:hover, #page_caisse #cs_assures button:focus-visible { outline: 0; background: var(--rg-red-soft); }
    #page_caisse #cs_assures span { display: block; color: var(--rg-muted); font-size: .72rem; }
    #page_caisse #cs_assures p { margin: 0; padding: 10px 12px; color: var(--rg-muted); font-size: .78rem; }

    /* Libellé imposé (fonds maladie) : visiblement non modifiable */
    #page_caisse #cs_taux, #page_caisse #cs_libelle[readonly], #page_caisse #cs_montant[readonly] { background: #f3f4f6; color: #3a4049; cursor: not-allowed; }

    @media (max-width: 767.98px) {
        #page_caisse .rg-card-head, #page_caisse .rg-card-body { padding-right: 14px; padding-left: 14px; }
    }
</style>

@php
    $noms_modes = [1 => 'Espèces', 3 => 'Chèque', 4 => 'Virement bancaire'];
    $icones_modes = [1 => 'ti-cash', 3 => 'ti-writing-sign', 4 => 'ti-building-bank', 7 => 'ti-device-mobile', 8 => 'ti-device-mobile-message'];
    $raccourcis = ['entree' => [4 => 'Règlement prime société', 36 => 'Approvisionnement', 55 => 'Divers'],
                   'sortie' => \App\Services\Caisse::OPERATIONS_SORTIE];
    $noms_mois = ['Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];
@endphp

<div class="container-xxl flex-grow-1 container-p-y reglement-factures" id="page_caisse">
    @include('ajax._siege.partials.entete_factures', [
        'titre' => $bandeau,
        'sous_titre' => 'Entrées, sorties et fonds maladie des sociétés.',
        'icone' => 'cash-banknote',
        'onglets' => false,
        'rubrique' => 'Comptabilité',
    ])

    <nav class="fx-onglets fx-onglets--lateral" aria-label="Caisse">
        <button type="button" class="fx-onglet cs-onglet est-actif" data-onglet="saisie" aria-current="page">
            <span class="fx-onglet-icone"><i class="ti ti-plus" aria-hidden="true"></i></span>
            <span class="fx-onglet-texte">Nouvelle opération<small>Entrée ou sortie de caisse</small></span>
        </button>
        <button type="button" class="fx-onglet cs-onglet" data-onglet="journal">
            <span class="fx-onglet-icone"><i class="ti ti-list-details" aria-hidden="true"></i></span>
            <span class="fx-onglet-texte">Journal de caisse<small id="cs_nb_jour">{{ $totaux->nb }} aujourd'hui</small></span>
        </button>
        <button type="button" class="fx-onglet cs-onglet" data-onglet="fonds">
            <span class="fx-onglet-icone"><i class="ti ti-building-community" aria-hidden="true"></i></span>
            <span class="fx-onglet-texte">Fonds maladie<small>Situation des sociétés</small></span>
        </button>
    </nav>

    <div id="cs_chiffres">@include('ajax._siege.service_comptabilite.encaissement._chiffres')</div>

    <!-- ===================== Nouvelle opération ===================== -->
    <div data-panneau="saisie">
        <form id="cs_form" autocomplete="off" onsubmit="event.preventDefault(); cs_enregistrer();">
            <div class="rg-card">
                <div class="rg-card-head">
                    <div class="rg-icone"><i class="ti ti-arrows-exchange"></i></div>
                    <div>
                        <h2>1. Nature de l'opération</h2>
                        <span>Entrée ou sortie de caisse, puis l'opération. Le compte comptable suit automatiquement.</span>
                    </div>
                </div>
                <div class="rg-card-body">
                    <div class="rg-panel">
                        <div class="rg-modes cs-sens">
                            <label class="rg-mode cs-sens-entree">
                                <input type="radio" name="sens" value="entree" checked>
                                <span class="rg-mode-carte"><i class="ti ti-arrow-down-left"></i><span><strong>Entrée de caisse</strong><span>Argent reçu : prime société, approvisionnement, divers</span></span></span>
                            </label>
                            <label class="rg-mode">
                                <input type="radio" name="sens" value="sortie">
                                <span class="rg-mode-carte"><i class="ti ti-arrow-up-right"></i><span><strong>Sortie de caisse</strong><span>Argent remis : remboursement, bon, transport, mission</span></span></span>
                            </label>
                        </div>
                        <div class="rg-grid">
                            <div class="rg-field rg-col-6">
                                <label for="cs_operation" class="form-label">Opération <span class="required">*</span></label>
                                <select id="cs_operation" name="codoper" class="form-select">
                                    <option value="">Choisissez l'opération</option>
                                    {{-- Listes limitées à OPERATIONS_ENTREE et OPERATIONS_SORTIE (même contrôle côté serveur) --}}
                                    @foreach($operations->where('codemvt', 1)->whereIn('codoper', \App\Services\Caisse::OPERATIONS_ENTREE) as $o)
                                        <option value="{{ $o->codoper }}" data-mvt="1" data-compte="{{ $o->libcpt }}">{{ $o->liboper }}</option>
                                    @endforeach
                                    @foreach(\App\Services\Caisse::OPERATIONS_SORTIE as $code => $libelle)
                                        @if($o = $operations->firstWhere('codoper', $code))
                                            <option value="{{ $code }}" data-mvt="2" data-compte="{{ $o->libcpt }}">{{ mb_strtoupper($libelle) }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="rg-aide" id="cs_compte">Compte : —</span>
                            </div>
                            <div class="rg-field rg-col-6">
                                <span class="form-label">Les plus courantes</span>
                                @foreach($raccourcis as $sens => $liste)
                                    <div class="cs-raccourcis" data-raccourcis="{{ $sens }}" @if($sens !== 'entree') hidden @endif>
                                        @foreach($liste as $code => $libelle)
                                            @if($operations->firstWhere('codoper', $code))
                                                <button type="button" class="cs-raccourci" data-code="{{ $code }}">{{ $libelle }}</button>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rg-card">
                <div class="rg-card-head">
                    <div class="rg-icone"><i class="ti ti-user"></i></div>
                    <div>
                        <h2 id="cs_titre_tiers">2. Qui verse l'argent ?</h2>
                        <span id="cs_aide_tiers">Le nom figure sur le reçu.</span>
                    </div>
                </div>
                <div class="rg-card-body">
                    <div class="rg-panel">
                        <!-- Société (fonds maladie ou facture) -->
                        <div id="cs_bloc_societe" hidden>
                            <div class="rg-grid">
                                <div class="rg-field rg-col-6">
                                    <label for="cs_societe" class="form-label">Société <span class="required">*</span></label>
                                    <select id="cs_societe" name="numcli" class="form-select">
                                        <option value="">Choisissez la société</option>
                                        @foreach($societes as $c)
                                            @continue($c->nom === '') {{-- fiche client sans nom --}}
                                            <option value="{{ $c->numcli }}">{{ $c->nom }}@if($c->mere) — sous-société de {{ $c->mere }}@endif</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div id="cs_zone_societe"></div>
                        </div>
                        <!-- Adhérent (prime) -->
                        <div id="cs_bloc_adherent" hidden>
                            <div class="rg-grid">
                                <div class="rg-field rg-col-6">
                                    <label for="cs_adherent" class="form-label">Adhérent <span class="required">*</span></label>
                                    <input id="cs_adherent" type="text" class="form-control" placeholder="Matricule ou nom (2 caractères au moins)">
                                    <input type="hidden" id="cs_matricule" name="matricule">
                                    <span class="rg-aide" id="cs_adherent_choisi">Choisissez l'adhérent dans la liste proposée.</span>
                                </div>
                            </div>
                        </div>
                        <!-- Remboursement individuel : assuré, puis son règlement -->
                        <div id="cs_bloc_remboursement" hidden>
                            <div class="rg-grid">
                                <div class="rg-field rg-col-6">
                                    <label for="cs_assure" class="form-label">Assuré <span class="required">*</span></label>
                                    <input id="cs_assure" type="text" class="form-control" placeholder="Matricule ou nom (3 caractères au moins)">
                                    <span class="rg-aide" id="cs_assure_choisi">Choisissez l'assuré dans la liste proposée.</span>
                                    <div id="cs_assures" aria-live="polite"></div>
                                </div>
                            </div>
                            <div id="cs_zone_remboursement" aria-live="polite"></div>
                        </div>
                        <!-- Nom libre -->
                        <div id="cs_bloc_tiers">
                            <div class="rg-grid">
                                <div class="rg-field rg-col-6">
                                    <label for="cs_tiers" class="form-label" id="cs_libelle_tiers">Versé par <span class="required">*</span></label>
                                    <input id="cs_tiers" name="tiers" type="text" class="form-control" maxlength="80" placeholder="Nom et prénoms ou raison sociale">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rg-card">
                <div class="rg-card-head">
                    <div class="rg-icone"><i class="ti ti-receipt-2"></i></div>
                    <div>
                        <h2 id="cs_titre_montant">3. Montant et règlement</h2>
                        <span id="cs_aide_montant">Si plusieurs mois sont cochés, le montant est réparti à parts égales entre eux.</span>
                    </div>
                </div>
                <div class="rg-card-body">
                    <div class="rg-panel">
                        <div class="rg-grid">
                            <div class="rg-field rg-col-4">
                                <label for="cs_montant" class="form-label">Montant (F CFA) <span class="required">*</span></label>
                                <input id="cs_montant" name="montant" type="text" inputmode="numeric" class="form-control cs-montant" placeholder="0">
                                <div class="cs-montant-lettres" id="cs_montant_info"></div>
                            </div>
                            {{-- Règlement prime société : taux de gestion de la société choisie (lecture seule) --}}
                            <div class="rg-field rg-col-4" id="cs_champ_taux" hidden>
                                <label for="cs_taux" class="form-label">Taux de gestion</label>
                                <input id="cs_taux" type="text" class="form-control cs-montant" readonly tabindex="-1">
                                <span class="rg-aide" id="cs_repartition" aria-live="polite"></span>
                            </div>
                            <div class="rg-field rg-col-8" id="cs_champ_libelle">
                                <label for="cs_libelle" class="form-label">Libellé du reçu</label>
                                <input id="cs_libelle" name="libelle" type="text" class="form-control" maxlength="120" placeholder="Repris du compte de l'opération">
                                <span class="rg-aide" id="cs_aide_libelle"></span>
                            </div>
                            {{-- Branche masquée : maladie par défaut --}}
                            <input type="hidden" id="cs_branche" name="codbranche" value="{{ \App\Services\Caisse::BRANCHE_MALADIE }}">
                        </div>

                        {{-- Sans objet pour un remboursement individuel : espèces, et mois du dossier --}}
                        <div id="cs_bloc_mode_periode">
                        <p class="rg-panel-titre" style="margin-top: 18px;"><i class="ti ti-wallet"></i> Mode de règlement</p>
                        <div class="rg-modes cs-modes">
                            @foreach($modes as $m)
                                <label class="rg-mode">
                                    <input type="radio" name="typencais" value="{{ $m->typencais }}" @checked($m->typencais == \App\Services\Caisse::MODE_ESPECE)>
                                    <span class="rg-mode-carte"><i class="ti {{ $icones_modes[$m->typencais] ?? 'ti-wallet' }}"></i><strong>{{ $noms_modes[$m->typencais] ?? ucfirst(mb_strtolower($m->libtypencais)) }}</strong></span>
                                </label>
                            @endforeach
                        </div>
                        <div class="rg-grid rg-mode-champs" id="cs_champs_mode" hidden>
                            <div class="rg-field rg-col-4" id="cs_champ_banque">
                                <label for="cs_banque" class="form-label">Banque <span class="required">*</span></label>
                                <select id="cs_banque" name="codbanq" class="form-select">
                                    <option value="">Choisissez la banque</option>
                                    @foreach($banques as $b)
                                        <option value="{{ $b->codbanq }}">{{ trim($b->libbanq) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rg-field rg-col-4">
                                <label for="cs_reference" class="form-label" id="cs_libelle_reference">Référence <span class="required">*</span></label>
                                <input id="cs_reference" name="reference" type="text" class="form-control rg-reference" maxlength="80">
                            </div>
                            <div class="rg-field rg-col-4">
                                <span class="rg-aide" id="cs_aide_mode"></span>
                            </div>
                        </div>

                        <p class="rg-panel-titre" style="margin-top: 18px;"><i class="ti ti-calendar"></i> Mois concerné(s)</p>
                        <div class="rg-grid">
                            <div class="rg-field rg-col-2">
                                <label for="cs_annee" class="form-label">Année <span class="required">*</span></label>
                                <select id="cs_annee" name="annee" class="form-select">
                                    @for($a = (int) date('Y') + 1; $a >= (int) date('Y') - 3; $a--)
                                        <option value="{{ $a }}" @selected($a == (int) date('Y'))>{{ $a }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="rg-field" style="grid-column: span 10;">
                                <span class="form-label">Mois <span class="required">*</span></span>
                                <div class="cs-mois">
                                    @foreach($noms_mois as $i => $nom)
                                        <label><input type="checkbox" name="mois[]" value="{{ $i + 1 }}" @checked($i + 1 == (int) date('n'))><span>{{ $nom }}</span></label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>

                    <div class="rg-barre">
                        <div class="cs-recap" id="cs_recap"><span>Renseignez l'opération et le montant.</span></div>
                        <button type="button" class="rg-btn rg-btn--clair" onclick="cs_reinitialiser();" style="margin-left: auto;"><i class="ti ti-eraser"></i> Effacer</button>
                        <button type="submit" class="rg-btn rg-btn--vert" id="cs_bouton_enregistrer" style="margin-left: 0;"><i class="ti ti-device-floppy"></i> Enregistrer</button>
                    </div>
                </div>
            </div>
        </form>
        <div id="cs_zone_succes"></div>
    </div>

    <!-- ===================== Journal ===================== -->
    <div data-panneau="journal" hidden>
        <div class="rg-card">
            <div class="rg-card-head">
                <div class="rg-icone"><i class="ti ti-list-details"></i></div>
                <div>
                    <h2>Journal de caisse</h2>
                    <span>Les opérations du jour peuvent être annulées (motif obligatoire) ; les jours passés sont en lecture seule.</span>
                </div>
            </div>
            <div class="rg-card-body">
                <div class="rg-panel">
                    <div class="cs-filtre-zone">
                        <div class="rg-field">
                            <label for="cs_date_journal" class="form-label">Date</label>
                            <input id="cs_date_journal" type="date" class="form-control" value="{{ $date_journal }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <button type="button" class="rg-btn rg-btn--clair" onclick="$('#cs_date_journal').val('{{ date('Y-m-d') }}'); cs_charger_journal();"><i class="ti ti-calendar-event"></i> Aujourd'hui</button>
                        <div class="rg-field" style="flex: 1; min-width: 200px;">
                            <label for="cs_filtre_journal" class="form-label">Filtrer</label>
                            <input id="cs_filtre_journal" type="search" class="form-control" placeholder="Nom, libellé, n° d'opération, référence…">
                        </div>
                    </div>
                </div>
                <div id="cs_zone_journal" style="margin-top: 16px;">@include('ajax._siege.service_comptabilite.encaissement._journal')</div>
            </div>
        </div>
    </div>

    <!-- ===================== Fonds maladie ===================== -->
    <div data-panneau="fonds" hidden>
        <div class="rg-card">
            <div class="rg-card-head">
                <div class="rg-icone"><i class="ti ti-building-community"></i></div>
                <div>
                    <h2>Fonds maladie des sociétés</h2>
                    <span>Fonds de gestion déposé par chaque société, consommé par les sinistres validés de ses assurés.</span>
                </div>
            </div>
            <div class="rg-card-body">
                <div class="rg-panel">
                    <form class="cs-filtre-zone" onsubmit="event.preventDefault(); cs_charger_fonds();">
                        <div class="rg-field">
                            <label for="cs_fonds_du" class="form-label">Du</label>
                            <input id="cs_fonds_du" type="date" class="form-control" value="{{ $fonds_du }}">
                        </div>
                        <div class="rg-field">
                            <label for="cs_fonds_au" class="form-label">Au</label>
                            <input id="cs_fonds_au" type="date" class="form-control" value="{{ $fonds_au }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <button type="submit" class="rg-btn"><i class="ti ti-refresh"></i> Calculer</button>
                        <div class="rg-field" style="flex: 1; min-width: 200px;">
                            <label for="cs_filtre_fonds" class="form-label">Société</label>
                            <input id="cs_filtre_fonds" type="search" class="form-control" placeholder="Filtrer par nom…">
                        </div>
                    </form>
                    <span class="rg-aide">Le solde porte sur la période choisie : élargissez les dates pour un solde cumulé.</span>
                </div>
                <div id="cs_zone_fonds" style="margin-top: 16px;"></div>
                <div id="cs_zone_releve" style="margin-top: 16px;"></div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="cs_url" value="{{ url('caisse') }}">
<input type="hidden" id="cs_url_assures" value="{{ url('remboursement_individuel/assures') }}">
<input type="hidden" id="cs_url_autocomplete" value="{{ url('autocomplete_assure') }}">

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    (function () {
        var OP_PRIME = {{ \App\Services\Caisse::OP_PRIME }}, OP_SOCIETE = {{ \App\Services\Caisse::OP_SOCIETE }},
            OP_REMB = {{ \App\Services\Caisse::OP_REMBOURSEMENT }};

        window.CS = {
            url: function (chemin) { return $('#cs_url').val() + '/' + chemin; },
            format: function (n) { return Number(n || 0).toLocaleString('fr-FR').replace(/[\s  ]/g, '.'); },
            nombre: function (t) { return parseInt(String(t || '').replace(/[^\d]/g, ''), 10) || 0; },
            echapper: function (t) { return $('<div>').text(t == null ? '' : t).html(); },
            chargement: '<div class="rg-chargement"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>',
            erreur: function (x) {
                var m = (x && x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.';
                Swal.fire({ icon: x && x.status && x.status < 500 ? 'warning' : 'error', title: '<font style="font-size: 12pt;">' + CS.echapper(m) + '</font>' });
            },
            succes: function (m) { Swal.fire({ toast: true, position: 'top-end', timer: 3500, showConfirmButton: false, icon: 'success', title: m }); },
            post: function (chemin, donnees, ok, fin) {
                return $.ajax({ url: CS.url(chemin), type: 'post', data: donnees }).done(ok).fail(CS.erreur).always(fin || function () {});
            },
            sens: function () { return $('input[name="sens"]:checked').val(); },
            remboursement: function () { return CS.operation() === OP_REMB; },
            operation: function () { return parseInt($('#cs_operation').val(), 10) || 0; },
            mode: function () { return parseInt($('input[name="typencais"]:checked').val(), 10) || 0; },
            nature: function () { return 'facture'; } // règlement prime société : toujours une facture
        };

        // Select2 initialisé ici, sans le fichier forms-selects.js (absent selon l'adresse du serveur).
        // Recherche affichée seulement dans les longues listes (sociétés, banques).
        $('#page_caisse select').each(function () {
            if (!$.fn.select2 || $(this).data('select2')) { return; }
            $(this).wrap('<div class="position-relative"></div>').select2({
                width: '100%',
                placeholder: $(this).find('option[value=""]').text(),
                dropdownParent: $(this).parent(),
                minimumResultsForSearch: 12,
                language: { noResults: function () { return 'Aucun résultat'; }, searching: function () { return 'Recherche…'; } }
            });
        });

        // Onglets
        $('.cs-onglet').on('click', function () {
            var o = $(this).data('onglet');
            $('.cs-onglet').removeClass('est-actif').removeAttr('aria-current'); $(this).addClass('est-actif').attr('aria-current', 'page');
            $('[data-panneau]').each(function () { this.hidden = $(this).data('panneau') !== o; });
            if (o === 'fonds' && !$('#cs_zone_fonds').children().length) { cs_charger_fonds(); }
        });

        // Sens : ne proposer que les opérations correspondantes
        var options = $('#cs_operation option[data-mvt]').clone();
        function appliquer_sens() {
            var mvt = CS.sens() === 'sortie' ? '2' : '1';
            var actuelle = $('#cs_operation').val();
            $('#cs_operation').find('option[data-mvt]').remove();
            $('#cs_operation').append(options.filter('[data-mvt="' + mvt + '"]').clone());
            $('#cs_operation').val(options.filter('[value="' + actuelle + '"][data-mvt="' + mvt + '"]').length ? actuelle : '').trigger('change.select2');
            $('[data-raccourcis]').each(function () { this.hidden = $(this).data('raccourcis') !== CS.sens(); });
            appliquer_operation();
        }
        $('input[name="sens"]').on('change', appliquer_sens);
        $('#cs_operation').on('change', appliquer_operation);
        $('.cs-raccourci').on('click', function () { $('#cs_operation').val(String($(this).data('code'))).trigger('change'); });

        function appliquer_operation() {
            var op = CS.operation(), opt = $('#cs_operation option:selected');
            $('#cs_compte').text('Compte : ' + (opt.data('compte') || '—'));
            $('.cs-raccourci').removeClass('actif').filter('[data-code="' + op + '"]').addClass('actif');
            var entree = CS.sens() === 'entree';
            $('#cs_bloc_societe')[0].hidden = op !== OP_SOCIETE;
            $('#cs_bloc_adherent')[0].hidden = op !== OP_PRIME;
            $('#cs_bloc_tiers')[0].hidden = op === OP_SOCIETE || op === OP_PRIME || op === OP_REMB;
            basculer_remboursement(op === OP_REMB);
            $('#cs_titre_tiers').text(op === OP_SOCIETE ? '2. Société cliente' : (op === OP_PRIME ? '2. Adhérent' : op === OP_REMB ? '2. Assuré à rembourser' : (entree ? '2. Qui verse l\'argent ?' : '2. À qui l\'argent est remis ?')));
            $('#cs_aide_tiers').text(op === OP_SOCIETE ? 'Choisissez la société. Sans facture en attente, elle est créée à l\'enregistrement.' : op === OP_REMB ? 'Cherchez l\'assuré, puis choisissez le règlement à payer.' : (entree ? 'Nom de la personne qui verse l\'argent.' : 'Nom de la personne à qui l\'argent est remis.'));
            $('#cs_libelle_tiers').html((entree ? 'Versé par' : 'Bénéficiaire') + ' <span class="required">*</span>');
            if (op !== OP_SOCIETE && !$('#cs_libelle').data('modifie')) { $('#cs_libelle').val(opt.data('compte') || ''); }
            libelle_auto();
            $('input[name="typencais"]:checked').trigger('change');
        }
        $('#cs_libelle').on('input', function () { $(this).data('modifie', true); });

        // Remboursement individuel : le règlement choisi fixe le montant, payé en espèces
        function basculer_remboursement(actif) {
            var avant = $('#cs_montant').prop('readonly');
            $('#cs_bloc_remboursement')[0].hidden = !actif;
            $('#cs_bloc_mode_periode')[0].hidden = actif;
            $('#cs_champ_libelle')[0].hidden = actif;
            $('#cs_montant').prop('readonly', actif);
            $('#cs_titre_montant').text(actif ? '3. Montant à remettre' : '3. Montant et règlement');
            $('#cs_aide_montant').text(actif ? 'Montant validé du règlement, remis en espèces à l\'assuré.' : 'Si plusieurs mois sont cochés, le montant est réparti à parts égales entre eux.');
            if (actif) { $('input[name="typencais"][value="{{ \App\Services\Caisse::MODE_ESPECE }}"]').prop('checked', true); montant_du_reglement(); }
            else if (avant) { $('#cs_montant').val('').trigger('input'); } // ne pas garder le montant d'un règlement
        }
        function montant_du_reglement() {
            $('#cs_montant').val($('input[name="num_reglement"]:checked').data('montant') || '').trigger('input');
        }
        function charger_reglements(matricule, numregle) {
            $('#cs_zone_remboursement').html(CS.chargement);
            montant_du_reglement();
            CS.post('remboursements', { matricule: matricule }, function (r) {
                $('#cs_zone_remboursement').html(r.html);
                var $choix = $('input[name="num_reglement"]');
                // Règlement demandé depuis le dossier, ou le seul à payer
                (numregle ? $choix.filter(function () { return this.value === numregle; }) : ($choix.length === 1 ? $choix : $())).prop('checked', true);
                montant_du_reglement();
            }).fail(function () { $('#cs_zone_remboursement').html(''); });
        }
        $('#cs_zone_remboursement').on('change', 'input[name="num_reglement"]', montant_du_reglement);

        function choisir_assure(matricule, nom, numregle) {
            $('#cs_assure').val(nom).data('matricule', matricule);
            $('#cs_assure_choisi').html('<strong>' + CS.echapper(nom) + '</strong> · ' + CS.echapper(matricule));
            charger_reglements(matricule, numregle);
        }
        // Recherche pendant la frappe (ou Entrée), sans bibliothèque externe
        var attente = null, recherche = null;
        function chercher_assures() {
            var texte = $('#cs_assure').val().trim();
            clearTimeout(attente);
            if (recherche) { recherche.abort(); recherche = null; }
            if (texte.length < 3) { $('#cs_assures').html(''); return; }
            recherche = $.ajax({ url: $('#cs_url_assures').val(), type: 'post', data: { texte: texte } })
                .done(function (r) {
                    $('#cs_assures').html(r.assures.length ? r.assures.map(function (a) {
                        return '<button type="button" data-matricule="' + CS.echapper(a.matricule) + '" data-nom="' + CS.echapper(a.nomassure) + '"><strong>' + CS.echapper(a.nomassure)
                            + '</strong><span>' + CS.echapper(a.matricule) + (a.nomcli ? ' · ' + CS.echapper(a.nomcli) : '') + '</span></button>';
                    }).join('') : '<p>Aucun assuré trouvé : vérifiez le matricule ou le nom.</p>');
                })
                .fail(function (x) { if (x.statusText !== 'abort') { CS.erreur(x); } });
        }
        $('#cs_assures').on('click', 'button', function () {
            $('#cs_assures').html('');
            choisir_assure($(this).attr('data-matricule'), $(this).attr('data-nom'));
        });
        $('#cs_assure').on('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); chercher_assures(); }
        }).on('input', function () {
            clearTimeout(attente);
            attente = setTimeout(chercher_assures, 350);
            if (!$(this).data('matricule')) { return; }
            $(this).data('matricule', '');
            $('#cs_assure_choisi').text('Choisissez l\'assuré dans la liste proposée.');
            $('#cs_zone_remboursement').html('');
            montant_du_reglement();
        });

        // Règlement prime société : libellé rempli d'après les mois choisis, non modifiable. Autres opérations : libre.
        var NOMS_MOIS = ['JANVIER', 'FEVRIER', 'MARS', 'AVRIL', 'MAI', 'JUIN', 'JUILLET', 'AOUT', 'SEPTEMBRE', 'OCTOBRE', 'NOVEMBRE', 'DECEMBRE'];
        function libelle_auto() {
            var fonds = CS.operation() === OP_SOCIETE;
            $('#cs_libelle').prop('readonly', fonds);
            if (!fonds) {
                $('#cs_aide_libelle').text('Libellé libre, repris sur le reçu.');
                return;
            }
            var mois = $('input[name="mois[]"]:checked').map(function () { return NOMS_MOIS[this.value - 1]; }).get();
            $('#cs_libelle').val(mois.length
                ? 'REGLEMENT FACTURE POUR ' + (mois.length > 1 ? 'LES MOIS DE ' : 'LE MOIS DE ') + mois.join(', ') + ' ' + $('#cs_annee').val()
                : 'REGLEMENT FACTURE');
            $('#cs_aide_libelle').text(mois.length ? 'Rempli automatiquement d\'après les mois choisis.' : 'Cochez le ou les mois concernés.');
        }
        $('input[name="mois[]"], #cs_annee').on('change', libelle_auto);

        // Société : fonds et factures
        $('#cs_societe').on('change', function () {
            var numcli = $(this).val();
            $('#cs_zone_societe').html(numcli ? CS.chargement : '');
            recap();
            if (!numcli) { return; }
            CS.post('societe', { numcli: numcli }, function (r) { $('#cs_zone_societe').html(r.html); recap(); })
                .fail(function () { $('#cs_zone_societe').html(''); });
        });
        $(document).on('change', '#page_caisse input[name="nature"], #page_caisse input[name="num_facture"]', function () {
            var facture = CS.nature() === 'facture';
            $('#cs_liste_factures').prop('hidden', !facture);
            libelle_auto();
            var f = $('input[name="num_facture"]:checked');
            if (facture && f.data('reste') && !CS.nombre($('#cs_montant').val())) { $('#cs_montant').val(CS.format(f.data('reste'))).trigger('input'); }
            recap();
        });

        // Adhérent : autocomplétion historique (MATRICULE | NOM | …)
        if ($.fn.autocomplete) {
            $('#cs_adherent').autocomplete({
                source: $('#cs_url_autocomplete').val(), minLength: 2,
                select: function (e, ui) {
                    var p = String(ui.item.value).split(' | ');
                    $('#cs_matricule').val(p[0] || '');
                    $('#cs_adherent_choisi').html('<strong>' + CS.echapper(p[1] || '') + '</strong> · ' + CS.echapper(p[0] || ''));
                    setTimeout(function () { $('#cs_adherent').val(p[1] || ''); recap(); }, 0);
                }
            });
        }
        $('#cs_adherent').on('input', function () { $('#cs_matricule').val(''); $('#cs_adherent_choisi').text('Choisissez l\'adhérent dans la liste proposée.'); });

        // Mode de règlement
        $('input[name="typencais"]').on('change', function () {
            var m = CS.mode(), banque = m === 3 || m === 4, mobile = m === 7 || m === 8;
            $('#cs_champs_mode')[0].hidden = !(banque || mobile);
            $('#cs_champ_banque')[0].hidden = !banque;
            $('#cs_libelle_reference').html((m === 3 ? 'Numéro du chèque' : (m === 4 ? 'Référence du virement' : 'ID de la transaction')) + ' <span class="required">*</span>');
            $('#cs_aide_mode').text(banque && CS.sens() === 'entree' ? 'Le chèque ou le virement ne reste pas en caisse : une sortie automatique du même montant est enregistrée.' : '');
            recap();
        });

        // Montant
        $('#cs_montant').on('input', function () {
            var n = CS.nombre(this.value), nb = $('input[name="mois[]"]:checked').length;
            this.value = n ? CS.format(n) : '';
            $('#cs_montant_info').text(n && nb > 1 && !CS.remboursement() ? nb + ' mois × ' + CS.format(Math.floor(n / nb)) + ' F CFA' : '');
            recap();
        });
        $('input[name="mois[]"]').on('change', function () { $('#cs_montant').trigger('input'); });
        $('#cs_tiers').on('input', recap);

        // Prime société : part de gestion et part versée au fonds maladie
        function repartition(n) {
            var situation = $('#cs_situation_societe'), visible = CS.operation() === OP_SOCIETE && situation.length > 0;
            $('#cs_champ_taux')[0].hidden = !visible;
            $('#cs_champ_libelle').toggleClass('rg-col-4', visible).toggleClass('rg-col-8', !visible);
            if (!visible) { return; }
            var taux = parseFloat(situation.data('taux')) || 0, nb = $('input[name="mois[]"]:checked').length || 1;
            // Même arrondi que le serveur : mois par mois, le reste de la division sur le dernier
            var part = Math.floor(n / nb), gestion = 0;
            for (var i = 0; i < nb; i++) { gestion += Math.round((i === nb - 1 ? n - part * (nb - 1) : part) * taux / 100); }
            $('#cs_taux').val(String(taux).replace('.', ',') + ' %');
            $('#cs_repartition').html(n ? 'Gestion : ' + CS.format(gestion) + ' F · <strong>Fonds maladie : + ' + CS.format(n - gestion) + ' F</strong>' : '');
        }

        function recap() {
            repartition(CS.nombre($('#cs_montant').val()));
            var op = $('#cs_operation option:selected'), n = CS.nombre($('#cs_montant').val());
            if (!CS.operation()) { $('#cs_recap').html('<span>Renseignez l\'opération et le montant.</span>'); return; }
            var tiers = CS.operation() === OP_SOCIETE ? $('#cs_societe option:selected').text() : (CS.operation() === OP_PRIME ? $('#cs_adherent').val() : (CS.remboursement() ? ($('#cs_assure').data('matricule') ? $('#cs_assure').val() : '') : $('#cs_tiers').val()));
            var reglement = CS.remboursement() ? ($('input[name="num_reglement"]:checked').val() || 'à choisir') : '';
            var entree = CS.sens() === 'entree';
            $('#cs_recap').html(
                '<span class="rg-tag" style="background:' + (entree ? 'var(--rg-green)' : 'var(--rg-red)') + ';color:#fff;">' + (entree ? 'Entrée' : 'Sortie') + '</span>'
                + '<span>' + CS.echapper(op.text()) + (CS.operation() === OP_SOCIETE ? ' · ' + ($('input[name="num_facture"]:checked').length && $('input[name="num_facture"]:checked').val() !== '{{ \App\Services\Caisse::NOUVELLE_FACTURE }}' ? 'facture ' + $('input[name="num_facture"]:checked').val() : ($('#cs_liste_factures').length && !$('input[name="num_facture"]:checked').length ? 'facture à choisir' : 'nouvelle facture')) : '') + (reglement ? ' · règlement ' + CS.echapper(reglement) : '') + '</span>'
                + (tiers && CS.operation() !== OP_SOCIETE || $('#cs_societe').val() ? '<span>' + CS.echapper(tiers) + '</span>' : '')
                + '<span>' + CS.echapper($('input[name="typencais"]:checked').closest('label').find('strong').text()) + '</span>'
                + '<b>' + CS.format(n) + ' F CFA</b>');
        }
        window.cs_recap = recap;

        appliquer_sens();
        $('input[name="typencais"]:checked').trigger('change');

        // Arrivée depuis un dossier de remboursement (« Payer à la caisse »)
        if (window.CS_REMBOURSEMENT) {
            var demande = window.CS_REMBOURSEMENT;
            window.CS_REMBOURSEMENT = null;
            $('input[name="sens"][value="sortie"]').prop('checked', true).trigger('change');
            $('#cs_operation').val(String(OP_REMB)).trigger('change');
            choisir_assure(demande.matricule, demande.nom, demande.numregle);
        }

        // Filtres côté navigateur
        $('#cs_filtre_journal').on('input', function () {
            var t = this.value.toLowerCase();
            $('#cs_zone_journal tbody tr').each(function () { this.hidden = t && $(this).text().toLowerCase().indexOf(t) === -1; });
        });
        $('#cs_filtre_fonds').on('input', function () {
            var t = this.value.toLowerCase();
            $('#cs_zone_fonds tbody tr').each(function () { this.hidden = t && $(this).text().toLowerCase().indexOf(t) === -1; });
        });
        $('#cs_date_journal').on('change', cs_charger_journal);
    })();

    function cs_donnees()
    {
        var d = $('#cs_form').serializeArray().reduce(function (o, c) {
            if (c.name === 'mois[]') { (o.mois = o.mois || []).push(c.value); } else { o[c.name] = c.value; }
            return o;
        }, {});
        d.montant = CS.nombre(d.montant);
        d.nature = CS.nature();
        d.num_facture = $('input[name="num_facture"]:checked').val() || '';
        d.tiers = CS.operation() === {{ \App\Services\Caisse::OP_PRIME }} ? $('#cs_adherent').val() : d.tiers;
        return d;
    }

    function cs_enregistrer()
    {
        var d = cs_donnees();
        if (!d.codoper) { Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">Choisissez l\'opération.</font>' }); return; }
        if (CS.remboursement() && !d.num_reglement) { $('#cs_assure').focus(); Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">' + ($('#cs_assure').data('matricule') ? 'Choisissez le règlement à payer.' : 'Cherchez et choisissez l\'assuré.') + '</font>' }); return; }
        if (!d.montant) { $('#cs_montant').focus(); Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">Saisissez le montant.</font>' }); return; }
        if (!CS.remboursement() && (!d.mois || !d.mois.length)) { Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">Cochez au moins un mois.</font>' }); return; }

        var entree = d.sens === 'entree';
        Swal.fire({
            icon: 'question',
            title: '<font style="font-size: 13pt;">' + (CS.remboursement() ? 'Payer ce remboursement ?' : entree ? 'Enregistrer cette entrée ?' : 'Enregistrer cette sortie ?') + '</font>',
            html: '<div style="font-size: 11pt;">' + $('#cs_recap').html() + '</div>',
            showCancelButton: true, confirmButtonText: 'Oui, enregistrer', cancelButtonText: 'Annuler', confirmButtonColor: entree ? '#12805c' : '#d71920'
        }).then(function (c) {
            if (!c.isConfirmed) { return; }
            $('#cs_bouton_enregistrer').prop('disabled', true);
            CS.post('enregistrer', d, function (r) {
                CS.succes(r.message);
                $('#cs_zone_succes').html(
                    '<div class="rg-succes"><i class="ti ti-check"></i><h3>' + CS.echapper(r.message) + '</h3>'
                    + '<p>Opération n° <strong>' + CS.echapper(r.numenreg) + '</strong></p>'
                    + '<div class="rg-succes-actions">'
                    // Reçu uniquement pour le règlement prime société
                    + (r.recu_url ? '<a class="rg-btn rg-btn--vert" target="_blank" href="' + r.recu_url + '"><i class="ti ti-printer"></i> Imprimer le reçu</a>' : '')
                    + (r.quittance_url ? '<a class="rg-btn rg-btn--vert" target="_blank" rel="noopener" href="' + r.quittance_url + '"><i class="ti ti-receipt"></i> Quittance à faire signer</a>' : '')
                    + '<button type="button" class="rg-btn rg-btn--clair" onclick="cs_nouvelle_operation();"><i class="ti ti-plus"></i> Nouvelle opération</button></div></div>');
                $('#cs_form').prop('hidden', true);
                if (r.recu_url || r.quittance_url) { window.open(r.recu_url || r.quittance_url, '_blank'); }
                cs_charger_journal();
            }, function () { $('#cs_bouton_enregistrer').prop('disabled', false); });
        });
    }

    // Règlement pas encore payable : ouvre la page de l'étape manquante, sur le bon dossier
    function cs_etape_dossier(numrecep) { window.RI_DOSSIER = numrecep; appelle_page('remboursement_individuel', '', 'oui'); }
    function cs_etape_validation(numregle) { window.VF_NUMREGLE = numregle; appelle_page('validation_factures', '', 'oui'); }

    function cs_reinitialiser()
    {
        $('#cs_montant, #cs_tiers, #cs_reference, #cs_adherent, #cs_matricule, #cs_assure').val('');
        $('#cs_assure').data('matricule', '');
        $('#cs_assure_choisi').text('Choisissez l\'assuré dans la liste proposée.');
        $('#cs_zone_remboursement, #cs_assures').html('');
        $('#cs_libelle').val('').data('modifie', false);
        $('#cs_societe, #cs_banque').val('').trigger('change');
        $('#cs_adherent_choisi').text('Choisissez l\'adhérent dans la liste proposée.');
        $('#cs_montant_info').text('');
        $('#cs_operation').trigger('change');
    }

    function cs_nouvelle_operation()
    {
        $('#cs_zone_succes').html('');
        $('#cs_form').prop('hidden', false);
        cs_reinitialiser();
        $('html, body').animate({ scrollTop: $('#page_caisse').offset().top }, 300);
    }

    function cs_charger_journal()
    {
        $('#cs_zone_journal').html(CS.chargement);
        CS.post('journal', { date: $('#cs_date_journal').val() }, function (r) {
            $('#cs_zone_journal').html(r.html);
            $('#cs_chiffres').html(r.chiffres);
            $('#cs_nb_jour').text($('#cs_nb_aujourdhui').val() + ' aujourd\'hui');
            $('#cs_filtre_journal').trigger('input');
        });
    }

    function cs_annuler(numenreg, libelle)
    {
        Swal.fire({
            icon: 'warning',
            title: '<font style="font-size: 13pt;">Annuler le reçu ?</font>',
            html: '<div style="font-size: 10.5pt; margin-bottom: 8px;">' + CS.echapper(libelle) + '<br><small>Toutes les lignes du reçu (et la sortie automatique d\'un chèque ou d\'un virement) seront annulées.</small></div>',
            input: 'text', inputPlaceholder: 'Motif de l\'annulation (obligatoire)',
            inputValidator: function (v) { if (!v || v.trim().length < 5) { return 'Indiquez le motif (5 caractères au moins).'; } },
            showCancelButton: true, confirmButtonText: 'Annuler le reçu', cancelButtonText: 'Fermer', confirmButtonColor: '#d71920'
        }).then(function (c) {
            if (!c.isConfirmed) { return; }
            CS.post('annuler', { numenreg: numenreg, motif: c.value }, function (r) { CS.succes(r.message); cs_charger_journal(); });
        });
    }

    function cs_charger_fonds()
    {
        $('#cs_zone_releve').html('');
        $('#cs_zone_fonds').html(CS.chargement);
        CS.post('fonds', { du: $('#cs_fonds_du').val(), au: $('#cs_fonds_au').val() }, function (r) {
            $('#cs_zone_fonds').html(r.html);
            $('#cs_filtre_fonds').trigger('input');
        }).fail(function () { $('#cs_zone_fonds').html(''); });
    }

    function cs_releve(numcli)
    {
        $('#cs_zone_releve').html(CS.chargement);
        $('html, body').animate({ scrollTop: $('#cs_zone_releve').offset().top - 80 }, 300);
        CS.post('releve', { numcli: numcli, du: $('#cs_fonds_du').val(), au: $('#cs_fonds_au').val() }, function (r) {
            $('#cs_zone_releve').html(r.html);
        }).fail(function () { $('#cs_zone_releve').html(''); });
    }

    function cs_deposer(numcli)
    {
        $('.cs-onglet[data-onglet="saisie"]').trigger('click');
        cs_nouvelle_operation();
        $('input[name="sens"][value="entree"]').prop('checked', true).trigger('change');
        $('#cs_operation').val('{{ \App\Services\Caisse::OP_SOCIETE }}').trigger('change');
        $('#cs_societe').val(String(numcli)).trigger('change');
    }
</script>

@if($numero_operation !== '')
    <script>window.open('{{ url('impression_recu_caisse/'.$numero_operation) }}', '_blank');</script>
@endif
