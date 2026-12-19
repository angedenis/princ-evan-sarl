{{-- Remboursement individuel : mise en forme propre à la page (s'ajoute à partials/style_reglement) --}}
<style>
    #page_remboursement_individuel { --ri-gris: #5f6672; --ri-filet: #eceef1; --ri-fond: #f6f7f9; }
    #page_remboursement_individuel [hidden] { display: none !important; }
    #page_remboursement_individuel .rg-card { border-color: var(--ri-filet); box-shadow: 0 6px 20px rgba(25, 28, 34, .05); }
    #page_remboursement_individuel .form-label, #page_remboursement_individuel .rg-aide, #page_remboursement_individuel .rg-sous { color: var(--ri-gris); font-size: .76rem; }
    #page_remboursement_individuel button:focus-visible, #page_remboursement_individuel a:focus-visible { outline: 2px solid var(--rg-red); outline-offset: 2px; }

    /* ---------- Onglets ---------- */
    #page_remboursement_individuel .ri-onglets { display: flex; gap: 4px; margin: 0 0 20px; overflow-x: auto; border-bottom: 1px solid #d5dbe4; }
    #page_remboursement_individuel .ri-onglet { display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 0 16px; border: 0; border-bottom: 3px solid transparent; background: transparent; color: #4a505b; font-size: .9rem; font-weight: 700; white-space: nowrap; }
    #page_remboursement_individuel .ri-onglet:hover { color: var(--rg-ink); }
    #page_remboursement_individuel .ri-onglet:focus-visible { outline-offset: -3px; }
    #page_remboursement_individuel .ri-onglet.actif { border-bottom-color: var(--rg-red); color: var(--rg-red); }
    #page_remboursement_individuel .ri-onglet .rg-tag { background: #fff; color: var(--rg-red-dark); font-size: .74rem; }

    /* Nouveau dépôt : fond gris arrondi autour des cartes */
    #page_remboursement_individuel #ri_panneau_depot { padding: 22px; border: 1px solid var(--rg-line); border-radius: 18px; background: var(--rg-canvas); }
    #page_remboursement_individuel #ri_panneau_depot > .rg-card { margin-bottom: 0; }
    #page_remboursement_individuel #ri_zone_famille > * { margin-top: 22px; margin-bottom: 0; }
    @media (max-width: 767.98px) { #page_remboursement_individuel #ri_panneau_depot { padding: 12px; } }

    /* ---------- Blocs ---------- */
    #page_remboursement_individuel .ri-bloc { padding: 24px; }
    #page_remboursement_individuel .ri-bloc + .ri-bloc { border-top: 1px solid var(--ri-filet); }
    #page_remboursement_individuel .ri-titre { margin: 0 0 4px; color: var(--rg-ink); font-size: 1.02rem; font-weight: 800; }
    #page_remboursement_individuel .ri-intro { max-width: 72ch; margin: 0 0 16px; color: var(--ri-gris); font-size: .84rem; line-height: 1.5; }
    #page_remboursement_individuel .ri-ligne { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 20px; }
    #page_remboursement_individuel .ri-lien { display: inline-flex; align-items: center; gap: 7px; min-height: 40px; padding: 0 4px; border: 0; background: transparent; color: var(--rg-red-dark); font-size: .84rem; font-weight: 700; }
    #page_remboursement_individuel .ri-lien:hover { text-decoration: underline; }

    /* ---------- Recherche de l'assuré ---------- */
    #page_remboursement_individuel .ri-recherche { display: flex; gap: 10px; align-items: flex-end; }
    #page_remboursement_individuel .ri-recherche .rg-field { flex: 1; }
    #page_remboursement_individuel .ri-recherche .rg-btn { min-height: 48px; min-width: 150px; }
    #page_remboursement_individuel .ri-resultats { display: block; max-height: 420px; margin-top: 12px; overflow-y: auto; }
    #page_remboursement_individuel .ri-assure { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr) auto; align-items: center; gap: 4px 18px; width: 100%; min-height: 54px; padding: 9px 12px; border: 0; border-top: 1px solid var(--ri-filet); background: transparent; text-align: left; }
    #page_remboursement_individuel .ri-assure:first-child { border-top: 0; }
    #page_remboursement_individuel .ri-assure:hover { background: #fff6f6; }
    #page_remboursement_individuel .ri-assure:focus-visible { outline-offset: -2px; }
    #page_remboursement_individuel .ri-assure strong { display: block; color: var(--rg-ink); font-size: .88rem; }
    #page_remboursement_individuel .ri-assure small { display: block; margin-top: 1px; color: var(--ri-gris); font-size: .78rem; }
    #page_remboursement_individuel .ri-assure > span:nth-child(2) { color: #3a4049; font-size: .82rem; }
    #page_remboursement_individuel .ri-assure > i { color: #9aa0aa; }

    /* ---------- Famille ---------- */
    #page_remboursement_individuel .ri-info-mois { display: flex; gap: 9px; margin-top: 14px; padding: 11px 14px; border-radius: 10px; background: var(--ri-fond); color: #3a4049; font-size: .82rem; line-height: 1.5; }
    #page_remboursement_individuel .ri-info-mois i { margin-top: 2px; color: var(--ri-gris); font-size: 1.05rem; }

    /* ---------- Filtres du suivi : les compteurs servent de filtre ---------- */
    #page_remboursement_individuel .ri-filtres { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; margin-bottom: 20px; }
    #page_remboursement_individuel .ri-filtre { min-height: 72px; padding: 11px 16px; border: 1px solid transparent; border-radius: 12px; background: var(--ri-fond); color: var(--rg-ink); text-align: left; transition: background-color .15s ease, border-color .15s ease; }
    #page_remboursement_individuel .ri-filtre:hover { background: #eef0f3; }
    #page_remboursement_individuel .ri-filtre span { display: block; color: var(--ri-gris); font-size: .8rem; font-weight: 700; }
    #page_remboursement_individuel .ri-filtre strong { display: block; margin-top: 2px; font-size: 1.35rem; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; }
    #page_remboursement_individuel .ri-filtre[aria-pressed="true"] { border-color: var(--rg-red); background: var(--rg-red-soft); }
    #page_remboursement_individuel .ri-filtre[aria-pressed="true"] span, #page_remboursement_individuel .ri-filtre[aria-pressed="true"] strong { color: var(--rg-red-dark); }

    /* ---------- Tableaux ---------- */
    #page_remboursement_individuel .rg-table-zone { border-color: var(--ri-filet); }
    #page_remboursement_individuel .rg-table { font-size: .84rem; }
    #page_remboursement_individuel .rg-table thead th { padding: 12px 14px; border-bottom: 0; background: var(--rg-red); color: #fff; font-size: .78rem; font-weight: 700; letter-spacing: 0; text-transform: none; }
    #page_remboursement_individuel .rg-table td { padding: 12px 14px; border-top-color: var(--ri-filet); }
    #page_remboursement_individuel .rg-table tfoot td { border-top: 1px solid #cfd3d9; background: var(--ri-fond); }
    #page_remboursement_individuel .rg-table td.rg-montant-paye { color: #0f6f50; }
    #page_remboursement_individuel .rg-table td.rg-montant-rejet { color: var(--rg-red-dark); }
    #page_remboursement_individuel .rg-code { padding: 0; border: 0; background: transparent; color: var(--rg-ink); letter-spacing: .02em; white-space: nowrap; }
    #page_remboursement_individuel .ri-ligne-cliquable { cursor: pointer; }
    #page_remboursement_individuel .ri-table td.rg-num .rg-sous { max-width: 190px; margin-left: auto; }
    #page_remboursement_individuel .ri-ouvrir { display: inline-flex; align-items: center; gap: 4px; min-height: 36px; padding: 0 10px; border: 0; border-radius: 8px; background: transparent; color: var(--rg-red-dark); font-size: .8rem; font-weight: 700; }
    #page_remboursement_individuel .ri-ligne-cliquable:hover .ri-ouvrir { background: #fff; }
    #page_remboursement_individuel .ri-oter { display: inline-grid; width: 38px; height: 38px; place-items: center; border: 0; border-radius: 9px; background: transparent; color: var(--ri-gris); font-size: 1.1rem; }
    #page_remboursement_individuel .ri-oter:hover { background: var(--rg-red-soft); color: var(--rg-red-dark); }

    #page_remboursement_individuel .ri-statut { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: .76rem; font-weight: 700; white-space: nowrap; }
    #page_remboursement_individuel .ri-statut::before { width: 7px; height: 7px; border-radius: 50%; background: currentColor; content: ""; }
    #page_remboursement_individuel .ri-statut--en_saisie { background: #eef0f2; color: #3a4049; }
    #page_remboursement_individuel .ri-statut--saisi { background: #fff4e5; color: #8a5200; }
    #page_remboursement_individuel .ri-statut--valide { background: var(--rg-red-soft); color: var(--rg-red-dark); }
    #page_remboursement_individuel .ri-statut--paye { background: var(--rg-green-soft); color: #0c6648; }

    #page_remboursement_individuel .ri-pagination { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    #page_remboursement_individuel .ri-pagination button { min-width: 40px; min-height: 40px; padding: 0 10px; border: 0; border-radius: 9px; background: var(--ri-fond); color: var(--rg-ink); font-size: .82rem; font-weight: 700; }
    #page_remboursement_individuel .ri-pagination button:hover { background: #e9ebef; }
    #page_remboursement_individuel .ri-pagination button.actif { background: var(--rg-red); color: #fff; }

    /* ---------- Dossier ---------- */
    #page_remboursement_individuel .ri-entete { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 16px 32px; }
    #page_remboursement_individuel .ri-entete h2 { margin: 0; color: var(--rg-ink); font-size: 1.3rem; font-weight: 800; line-height: 1.3; }
    #page_remboursement_individuel .ri-entete h2:focus { outline: none; }
    #page_remboursement_individuel .ri-entete p { margin: 5px 0 0; color: var(--ri-gris); font-size: .84rem; line-height: 1.5; }
    #page_remboursement_individuel .ri-montant { text-align: right; }
    #page_remboursement_individuel .ri-montant small { display: block; color: var(--ri-gris); font-size: .82rem; font-weight: 700; }
    #page_remboursement_individuel .ri-montant strong { color: var(--rg-green); font-size: 2.1rem; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; white-space: nowrap; }
    #page_remboursement_individuel .ri-montant strong span { font-size: 1rem; }

    #page_remboursement_individuel .ri-etapes { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); margin: 22px 0 0; padding: 0; list-style: none; }
    #page_remboursement_individuel .ri-etapes li { position: relative; display: block; padding: 14px 8px 0 0; border-radius: 0; background: transparent; color: var(--ri-gris); font-size: .82rem; font-weight: 700; }
    #page_remboursement_individuel .ri-etapes li::before { position: absolute; top: 4px; right: 0; left: 0; height: 2px; background: #dfe2e7; content: ""; }
    #page_remboursement_individuel .ri-etapes li::after { position: absolute; top: 0; left: 0; width: 10px; height: 10px; border-radius: 50%; background: #c4c9d1; content: ""; }
    #page_remboursement_individuel .ri-etapes li.fait { background: transparent; color: #0c6648; }
    #page_remboursement_individuel .ri-etapes li.fait::before, #page_remboursement_individuel .ri-etapes li.fait::after { background: var(--rg-green); }
    #page_remboursement_individuel .ri-etapes li.encours { background: transparent; color: var(--rg-red-dark); }
    #page_remboursement_individuel .ri-etapes li.encours::after { background: var(--rg-red); box-shadow: 0 0 0 4px rgba(215, 25, 32, .14); }

    #page_remboursement_individuel .ri-faits { display: flex; flex-wrap: wrap; gap: 14px 36px; margin: 22px 0 0; }
    #page_remboursement_individuel .ri-faits dt { color: var(--ri-gris); font-size: .78rem; font-weight: 600; }
    #page_remboursement_individuel .ri-faits dd { margin: 2px 0 0; color: var(--rg-ink); font-size: .92rem; font-weight: 700; font-variant-numeric: tabular-nums; }

    /* Saisie d'un acte : le formulaire à gauche, le décompte calculé à droite */
    #page_remboursement_individuel .ri-saisie { display: grid; grid-template-columns: minmax(0, 1fr) 270px; align-items: start; gap: 28px; }
    #page_remboursement_individuel .ri-saisie fieldset { min-width: 0; margin: 0; padding: 0; border: 0; }
    #page_remboursement_individuel .ri-saisie fieldset + fieldset { margin-top: 20px; }
    #page_remboursement_individuel .ri-saisie legend { float: none; width: auto; margin: 0 0 10px; padding: 0; color: var(--rg-ink); font-size: .86rem; font-weight: 800; }
    #page_remboursement_individuel .ri-saisie .rg-grid { align-items: start; }
    #page_remboursement_individuel .ri-saisie .rg-reference { height: 44px; font-size: .9rem; }
    #page_remboursement_individuel .ri-decompte { position: sticky; top: 90px; padding: 18px; border-radius: 12px; background: var(--ri-fond); }
    #page_remboursement_individuel .ri-decompte dl { margin: 0; }
    #page_remboursement_individuel .ri-decompte dl > div { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; padding: 6px 0; font-size: .84rem; }
    #page_remboursement_individuel .ri-decompte dt { color: var(--ri-gris); font-weight: 600; }
    #page_remboursement_individuel .ri-decompte dd { margin: 0; font-weight: 700; font-variant-numeric: tabular-nums; }
    #page_remboursement_individuel .ri-decompte .ri-decompte-total { display: block; margin: 8px 0 14px; padding-top: 12px; border-top: 1px solid #dcdfe4; }
    #page_remboursement_individuel .ri-decompte-total dd { color: var(--rg-green); font-size: 1.6rem; font-weight: 800; line-height: 1.25; }
    #page_remboursement_individuel .ri-erreur { display: block; margin-top: 5px; color: #b3141a; font-size: .78rem; font-weight: 700; }
    #page_remboursement_individuel [aria-invalid="true"], #page_remboursement_individuel .ri-invalide .select2-selection { border-color: var(--rg-red) !important; }

    #page_remboursement_individuel .ri-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 20px; }
    #page_remboursement_individuel .ri-note { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 24px; padding: 14px 18px; border-radius: 12px; background: #fff7e6; color: #6f4500; font-size: .86rem; line-height: 1.5; }
    #page_remboursement_individuel .ri-note p { flex: 1 1 320px; max-width: 80ch; margin: 0; color: inherit; }
    #page_remboursement_individuel .ri-note--vert { background: var(--rg-green-soft); color: #0c5a40; }
    #page_remboursement_individuel .rg-modes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    #page_remboursement_individuel .rg-mode-carte { border-width: 1px; }
    #page_remboursement_individuel .rg-mode input:checked + .rg-mode-carte { box-shadow: none; }
    #page_remboursement_individuel .rg-mode-carte span { font-size: .8rem; }
    #page_remboursement_individuel .rg-mode-carte strong { color: var(--rg-ink); }

    /* ---------- Select2 ---------- */
    #page_remboursement_individuel .select2-selection--single { position: relative; }
    #page_remboursement_individuel .select2-selection--single .select2-selection__rendered { padding-right: 38px; padding-left: 14px; }
    #page_remboursement_individuel .select2-selection--single .select2-selection__arrow { display: none; }
    #page_remboursement_individuel .select2-selection--single::after { position: absolute; top: 50%; right: 16px; width: 8px; height: 8px; margin-top: -6px; border-right: 2px solid #707783; border-bottom: 2px solid #707783; transform: rotate(45deg); content: ""; pointer-events: none; }
    #page_remboursement_individuel .select2-container--open .select2-selection--single::after { margin-top: -2px; transform: rotate(225deg); }
    #page_remboursement_individuel .select2-selection--multiple { min-height: 44px; border: 1px solid #dfe1e5 !important; border-radius: 9px !important; font-size: .82rem; }
    #page_remboursement_individuel .select2-selection--multiple .select2-search__field { height: 30px; margin: 5px 0 0 8px; font-family: inherit; font-size: .82rem; line-height: 30px; }
    #page_remboursement_individuel .select2-container--focus .select2-selection--multiple { border-color: var(--rg-red) !important; box-shadow: 0 0 0 3px rgba(215, 25, 32, .11); }
    #page_remboursement_individuel .select2-dropdown { border: 1px solid #dfe1e5; border-radius: 10px; box-shadow: 0 12px 28px rgba(25, 28, 34, .16); font-size: .84rem; overflow: hidden; }
    #page_remboursement_individuel .select2-search--dropdown .select2-search__field { min-height: 38px; padding: 0 10px; border: 1px solid #dfe1e5; border-radius: 8px; outline: none; }
    #page_remboursement_individuel .select2-search--dropdown .select2-search__field:focus { border-color: var(--rg-red); }

    /* ---------- Petits écrans ---------- */
    @media (max-width: 1099.98px) {
        #page_remboursement_individuel .ri-saisie { grid-template-columns: minmax(0, 1fr); }
        #page_remboursement_individuel .ri-decompte { position: static; }
    }
    @media (max-width: 767.98px) {
        #page_remboursement_individuel .ri-bloc { padding: 18px 16px; }
        #page_remboursement_individuel .ri-onglet { padding: 0 10px; font-size: .84rem; }
        #page_remboursement_individuel .ri-recherche { flex-direction: column; align-items: stretch; }
        #page_remboursement_individuel .ri-assure { grid-template-columns: minmax(0, 1fr) auto; }
        #page_remboursement_individuel .ri-assure > span:nth-child(2) { grid-row: 2; }
        #page_remboursement_individuel .ri-assure > i { grid-row: 1 / span 2; grid-column: 2; }
        #page_remboursement_individuel .ri-filtres { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        #page_remboursement_individuel .ri-filtre:first-child { grid-column: 1 / -1; }
        #page_remboursement_individuel .ri-montant { text-align: left; }
        #page_remboursement_individuel .rg-modes { grid-template-columns: minmax(0, 1fr); }
        #page_remboursement_individuel .ri-actions .rg-btn { width: 100%; }

        /* Une ligne de tableau devient une fiche : plus de défilement horizontal */
        #page_remboursement_individuel .rg-table-zone { max-height: none !important; border: 0; }
        #page_remboursement_individuel .ri-table, #page_remboursement_individuel .ri-table tbody, #page_remboursement_individuel .ri-table tfoot, #page_remboursement_individuel .ri-table tr, #page_remboursement_individuel .ri-table td { display: block; width: 100%; }
        #page_remboursement_individuel .ri-table thead { display: none; }
        #page_remboursement_individuel .ri-table tr { padding: 12px 0; border-top: 1px solid #dcdfe4; }
        #page_remboursement_individuel .ri-table td { display: flex; justify-content: space-between; gap: 16px; padding: 4px 0; border: 0; background: transparent; text-align: right; white-space: normal; }
        #page_remboursement_individuel .ri-table td[data-label]::before { flex: 0 0 auto; color: var(--ri-gris); font-weight: 600; text-align: left; content: attr(data-label); }
        #page_remboursement_individuel .ri-table td:empty { display: none; }
        #page_remboursement_individuel .ri-table td .ri-ouvrir, #page_remboursement_individuel .ri-table td .ri-oter { margin-left: auto; }
    }
    @media (prefers-reduced-motion: reduce) { #page_remboursement_individuel * { transition: none !important; } }
</style>
