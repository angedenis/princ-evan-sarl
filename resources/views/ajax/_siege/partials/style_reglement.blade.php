{{-- Styles partagés : règlement des factures, quittance de règlement (classe racine .reglement-factures) --}}
<style>
    .reglement-factures {
        --rg-red: #d71920;
        --rg-red-dark: #a90f16;
        --rg-red-soft: #fff2f2;
        --rg-ink: #20232a;
        --rg-muted: #707783;
        --rg-line: #e5e7eb;
        --rg-canvas: #f3f4f6;
        --rg-green: #12805c;
        --rg-green-soft: #e9f7f1;
        color: var(--rg-ink);
    }

    /* ---------- Bandeau ---------- */
    .reglement-factures .rg-bandeau {
        display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        margin-bottom: 22px; padding: 1.2rem 1.5rem;
        border: 1px solid var(--rg-ink); border-radius: 18px;
        background: radial-gradient(circle at 100% 0%, rgba(215, 25, 32, .24), transparent 42%), var(--rg-ink);
        color: #fff; box-shadow: 0 12px 34px rgba(25, 28, 34, .12);
    }
    .reglement-factures .rg-bandeau-heading { display: flex; align-items: center; gap: .9rem; min-width: 0; }
    .reglement-factures .rg-icone {
        display: grid; width: 46px; height: 46px; flex: 0 0 46px; place-items: center;
        border: 1px solid rgba(255, 255, 255, .12); border-radius: 12px;
        background: rgba(215, 25, 32, .22); color: #ff8e93; font-size: 1.35rem;
    }
    .reglement-factures .rg-eyebrow { margin: 0 0 .2rem; color: #a7acb5; font-size: .68rem; font-weight: 800; letter-spacing: .12em; }
    .reglement-factures .rg-bandeau h1 { margin: 0; color: #fff; font-size: 1.22rem; font-weight: 750; line-height: 1.2; }
    .reglement-factures .rg-pastille {
        display: inline-flex; margin: .45rem 0 0; padding: .25rem .55rem;
        border: 1px solid rgba(255, 255, 255, .12); border-radius: 6px;
        background: rgba(255, 255, 255, .08); color: #e3e5e8; font-size: .76rem; font-weight: 650;
    }
    .reglement-factures .rg-retour {
        display: inline-flex; align-items: center; gap: .4rem; padding: .5rem .9rem;
        border: 1px solid transparent; border-radius: 7px;
        background: rgba(255, 255, 255, .08); color: #fff; font-size: .8rem; font-weight: 700; white-space: nowrap; cursor: pointer;
    }
    .reglement-factures .rg-retour:hover { border-color: var(--rg-red); background: var(--rg-red); color: #fff; }

    /* ---------- Cartes ---------- */
    .reglement-factures .rg-card {
        margin-bottom: 22px; border: 1px solid var(--rg-line); border-radius: 18px;
        background: #fff; box-shadow: 0 12px 34px rgba(25, 28, 34, .08);
    }
    /* En-tête de carte clair : un seul aplat sombre par écran au plus (barre d'action) */
    .reglement-factures .rg-card-head {
        display: flex; align-items: center; gap: 14px; padding: 16px 22px;
        border-bottom: 1px solid var(--rg-line); border-radius: 18px 18px 0 0;
        background: #fff; color: var(--rg-ink);
    }
    .reglement-factures .rg-card-head .rg-icone {
        width: 40px; height: 40px; flex-basis: 40px; border: 0;
        background: var(--rg-red-soft); color: var(--rg-red); font-size: 1.2rem;
    }
    .reglement-factures .rg-card-head h2 { margin: 0; color: var(--rg-ink); font-size: 1rem; font-weight: 800; }
    .reglement-factures .rg-card-head span { display: block; margin-top: 2px; color: var(--rg-muted); font-size: .78rem; }
    .reglement-factures .rg-card-head .rg-head-fin { margin-left: auto; text-align: right; }
    .reglement-factures .rg-card-head .rg-head-fin h2 { color: var(--rg-red); font-size: 1.2rem; white-space: nowrap; }
    .reglement-factures .rg-card-head .rg-head-fin > span { font-size: .75rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
    .reglement-factures .rg-card-head .rg-retour { border-color: var(--rg-line); background: #fff; color: var(--rg-ink); }
    .reglement-factures .rg-card-head .rg-retour:hover { border-color: var(--rg-red); background: var(--rg-red-soft); color: var(--rg-red-dark); }
    .reglement-factures .rg-card-body { padding: 22px; border-radius: 0 0 18px 18px; background: var(--rg-canvas); }
    .reglement-factures .rg-panel {
        padding: 18px; border: 1px solid var(--rg-line); border-radius: 13px;
        background: #fff; box-shadow: 0 5px 16px rgba(25, 28, 34, .045);
    }
    .reglement-factures .rg-panel + .rg-panel { margin-top: 16px; }
    .reglement-factures .rg-panel-titre {
        display: flex; align-items: center; gap: 8px; margin: 0 0 14px;
        color: var(--rg-ink); font-size: .78rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase;
    }
    .reglement-factures .rg-panel-titre i { color: var(--rg-red); font-size: 1.05rem; }

    /* ---------- Grille et champs ---------- */
    .reglement-factures .rg-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); align-items: end; gap: 14px 12px; }
    .reglement-factures .rg-col-1 { grid-column: span 1; }
    .reglement-factures .rg-col-2 { grid-column: span 2; }
    .reglement-factures .rg-col-3 { grid-column: span 3; }
    .reglement-factures .rg-col-4 { grid-column: span 4; }
    .reglement-factures .rg-col-5 { grid-column: span 5; }
    .reglement-factures .rg-col-6 { grid-column: span 6; }
    .reglement-factures .rg-col-7 { grid-column: span 7; }
    .reglement-factures .rg-col-8 { grid-column: span 8; }
    .reglement-factures .rg-col-9 { grid-column: span 9; }
    .reglement-factures .rg-col-12 { grid-column: span 12; }
    .reglement-factures .rg-field { min-width: 0; }
    .reglement-factures .form-label { display: block; margin-bottom: 6px; color: #666d78; font-size: .72rem; font-weight: 700; }
    .reglement-factures .form-label .required { color: var(--rg-red); }
    .reglement-factures .rg-aide { display: block; margin-top: 6px; color: var(--rg-muted); font-size: .72rem; }

    .reglement-factures .form-control,
    .reglement-factures .form-select,
    .reglement-factures .select2-container--default .select2-selection--single {
        min-height: 44px; border: 1px solid #dfe1e5 !important; border-radius: 9px !important;
        background-color: #fff; color: var(--rg-ink); font-size: .82rem; font-weight: 600; box-shadow: none;
    }
    .reglement-factures .form-control:focus,
    .reglement-factures .form-select:focus,
    .reglement-factures .select2-container--default.select2-container--focus .select2-selection--single,
    .reglement-factures .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--rg-red) !important; box-shadow: 0 0 0 3px rgba(215, 25, 32, .11) !important;
    }
    .reglement-factures .select2-container { width: 100% !important; }
    .reglement-factures .rg-field > .position-relative { width: 100%; }
    .reglement-factures .select2-container--default .select2-selection--single { display: flex; align-items: center; }
    .reglement-factures .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--rg-ink); line-height: normal; }
    .reglement-factures .select2-container--default .select2-selection--single .select2-selection__arrow { height: 42px; right: 6px; }
    .reglement-factures .select2-container--default .select2-results__option--highlighted[aria-selected] { background: var(--rg-red) !important; color: #fff !important; }
    .reglement-factures .rg-reference {
        height: 48px; border-color: #f0c5c7 !important; color: var(--rg-red-dark) !important;
        font-size: 1rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase;
    }
    .reglement-factures .rg-reference::placeholder { color: #a7acb5; font-size: .82rem; font-weight: 600; letter-spacing: 0; text-transform: none; }

    /* ---------- Boutons ---------- */
    .reglement-factures .rg-btn {
        display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 18px; border: 1px solid var(--rg-red); border-radius: 10px;
        background: var(--rg-red); color: #fff; font-size: .82rem; font-weight: 750; cursor: pointer;
        transition: background-color .15s ease, transform .15s ease, box-shadow .15s ease;
    }
    .reglement-factures .rg-btn:hover:not(:disabled) {
        border-color: var(--rg-red-dark); background: var(--rg-red-dark); color: #fff;
        box-shadow: 0 8px 18px rgba(215, 25, 32, .22); transform: translateY(-1px);
    }
    .reglement-factures .rg-btn:disabled { opacity: .45; cursor: not-allowed; }
    .reglement-factures .rg-btn--bloc { width: 100%; }
    .reglement-factures .rg-btn--clair { border-color: transparent; background: #f1f2f4; color: var(--rg-ink); }
    .reglement-factures .rg-btn--clair:hover:not(:disabled) { border-color: var(--rg-ink); background: var(--rg-ink); color: #fff; box-shadow: none; }
    .reglement-factures .rg-btn--vert { border-color: var(--rg-green); background: var(--rg-green); }
    .reglement-factures .rg-btn--vert:hover:not(:disabled) { border-color: #0c6648; background: #0c6648; box-shadow: 0 8px 18px rgba(18, 128, 92, .25); }

    /* ---------- Titre de section ---------- */
    .reglement-factures .section-title {
        display: flex; align-items: center; gap: 10px; margin: 0 0 12px;
        color: var(--rg-ink); font-size: .8rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase;
    }
    .reglement-factures .section-title::before { width: 18px; height: 3px; border-radius: 2px; background: var(--rg-red); content: ""; }
    .reglement-factures .section-title::after { flex: 1; height: 1px; background: var(--rg-line); content: ""; }

    /* ---------- État vide ---------- */
    .reglement-factures .rg-vide {
        display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 38px 20px;
        border: 1px dashed #d6d8dd; border-radius: 14px; background: #fff; color: var(--rg-muted); text-align: center;
    }
    .reglement-factures .rg-vide i {
        display: grid; width: 52px; height: 52px; place-items: center; border-radius: 14px;
        background: var(--rg-red-soft); color: var(--rg-red); font-size: 1.5rem;
    }
    .reglement-factures .rg-vide strong { color: var(--rg-ink); font-size: .9rem; }
    .reglement-factures .rg-vide span { font-size: .78rem; }
    .reglement-factures .rg-chargement { padding: 46px 0; }

    /* ---------- Tableaux ---------- */
    .reglement-factures .rg-table-zone { overflow: auto; max-height: 520px; border: 1px solid var(--rg-line); border-radius: 12px; }
    .reglement-factures .rg-table { width: 100%; margin: 0; font-size: .8rem; }
    .reglement-factures .rg-table thead th {
        position: sticky; top: 0; z-index: 2; padding: 11px 12px; border: 0;
        border-bottom: 1px solid var(--rg-line); background: #f6f7f8; color: #4a505b; font-size: .75rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap;
    }
    .reglement-factures .rg-table td { padding: 10px 12px; border-top: 1px solid #eef0f2; color: #3a4049; vertical-align: middle; }
    .reglement-factures .rg-table tbody tr { transition: background-color .12s ease; }
    .reglement-factures .rg-table tbody tr:hover { background: #fff6f6; }
    .reglement-factures .rg-table tbody tr.rg-choisi { background: #fff0f0; }
    .reglement-factures .rg-table tfoot td { padding: 11px 12px; border-top: 2px solid var(--rg-ink); font-weight: 800; background: #fafafb; }
    .reglement-factures .rg-num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .reglement-factures .rg-code {
        display: inline-block; padding: 3px 8px; border: 1px solid #f0c5c7; border-radius: 6px;
        background: var(--rg-red-soft); color: var(--rg-red-dark); font-weight: 800; letter-spacing: .04em;
    }
    .reglement-factures .rg-sous { display: block; margin-top: 3px; color: var(--rg-muted); font-size: .72rem; white-space: normal; }
    .reglement-factures .rg-tag {
        display: inline-flex; align-items: center; gap: 4px; padding: 2px 7px; border-radius: 999px;
        background: #eef0f2; color: #4b525d; font-size: .68rem; font-weight: 750;
    }
    .reglement-factures .rg-tag--portail { background: var(--rg-green-soft); color: var(--rg-green); }
    .reglement-factures .rg-montant-paye { color: var(--rg-green); font-weight: 800; }
    .reglement-factures .rg-montant-rejet { color: var(--rg-red-dark); }
    .reglement-factures .form-check-input { width: 1.15rem; height: 1.15rem; cursor: pointer; }
    .reglement-factures .form-check-input:checked { border-color: var(--rg-red); background-color: var(--rg-red); }
    .reglement-factures .form-check-input:focus { border-color: var(--rg-red); box-shadow: 0 0 0 3px rgba(215, 25, 32, .15); }

    /* ---------- Barre de sélection ---------- */
    .reglement-factures .rg-barre {
        position: sticky; bottom: 12px; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; gap: 12px 22px;
        margin-top: 16px; padding: 14px 18px; border-radius: 14px; background: var(--rg-ink); color: #fff;
        box-shadow: 0 14px 30px rgba(25, 28, 34, .25);
    }
    .reglement-factures .rg-barre-info small { display: block; color: #a7acb5; font-size: .66rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
    .reglement-factures .rg-barre-info strong { font-size: 1.05rem; font-variant-numeric: tabular-nums; }
    .reglement-factures .rg-barre-info strong.rg-total { color: #7ee2b8; font-size: 1.25rem; }
    .reglement-factures .rg-barre .rg-btn { margin-left: auto; }

    /* ---------- Indicateurs ---------- */
    .reglement-factures .rg-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
    .reglement-factures .rg-kpi { padding: 14px 16px; border: 1px solid var(--rg-line); border-left: 4px solid var(--rg-ink); border-radius: 12px; background: #fff; }
    .reglement-factures .rg-kpi small { display: block; color: var(--rg-muted); font-size: .68rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .reglement-factures .rg-kpi strong { display: block; margin-top: 4px; font-size: 1.15rem; font-weight: 800; font-variant-numeric: tabular-nums; }
    .reglement-factures .rg-kpi--net { border-left-color: var(--rg-green); background: var(--rg-green-soft); }
    .reglement-factures .rg-kpi--net strong { color: var(--rg-green); font-size: 1.3rem; }
    .reglement-factures .rg-kpi--rejet { border-left-color: var(--rg-red); }
    .reglement-factures .rg-kpi--rejet strong { color: var(--rg-red-dark); }

    .reglement-factures .rg-beneficiaire { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .reglement-factures .rg-beneficiaire div { padding: 10px 12px; border-radius: 10px; background: #fafafb; }
    .reglement-factures .rg-beneficiaire small { display: block; color: var(--rg-muted); font-size: .68rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
    .reglement-factures .rg-beneficiaire strong { font-size: .84rem; }

    /* ---------- Choix du mode ---------- */
    .reglement-factures .rg-modes { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
    .reglement-factures .rg-mode { position: relative; margin: 0; cursor: pointer; }
    .reglement-factures .rg-mode input { position: absolute; opacity: 0; pointer-events: none; }
    .reglement-factures .rg-mode-carte {
        display: flex; height: 100%; align-items: center; gap: 12px; padding: 14px 16px;
        border: 2px solid var(--rg-line); border-radius: 13px; background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
    }
    .reglement-factures .rg-mode-carte i {
        display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border-radius: 11px;
        background: #f1f2f4; color: var(--rg-ink); font-size: 1.3rem; transition: inherit;
    }
    .reglement-factures .rg-mode-carte strong { display: block; font-size: .88rem; }
    .reglement-factures .rg-mode-carte span { display: block; color: var(--rg-muted); font-size: .72rem; }
    .reglement-factures .rg-mode:hover .rg-mode-carte { border-color: #e8a3a6; }
    .reglement-factures .rg-mode input:checked + .rg-mode-carte { border-color: var(--rg-red); background: var(--rg-red-soft); box-shadow: 0 0 0 3px rgba(215, 25, 32, .1); }
    .reglement-factures .rg-mode input:checked + .rg-mode-carte i { background: var(--rg-red); color: #fff; }
    .reglement-factures .rg-mode input:focus-visible + .rg-mode-carte { outline: 2px solid var(--rg-red); outline-offset: 2px; }
    .reglement-factures .rg-mode-champs[hidden] { display: none !important; }

    /* ---------- Succès ---------- */
    .reglement-factures .rg-succes { padding: 28px 22px; border: 1px solid #bfe6d4; border-radius: 16px; background: var(--rg-green-soft); text-align: center; }
    .reglement-factures .rg-succes > i {
        display: inline-grid; width: 60px; height: 60px; place-items: center; border-radius: 50%;
        background: var(--rg-green); color: #fff; font-size: 1.8rem;
    }
    .reglement-factures .rg-succes h3 { margin: 12px 0 4px; font-size: 1.1rem; font-weight: 800; }
    .reglement-factures .rg-succes p { margin: 0 0 16px; color: #3a4049; font-size: .84rem; }
    .reglement-factures .rg-succes-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .reglement-factures .rg-col-1, .reglement-factures .rg-col-2, .reglement-factures .rg-col-3 { grid-column: span 6; }
        .reglement-factures .rg-col-4 { grid-column: span 6; }
        .reglement-factures .rg-col-7, .reglement-factures .rg-col-8, .reglement-factures .rg-col-9 { grid-column: span 12; }
        .reglement-factures .rg-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767.98px) {
        .reglement-factures .rg-bandeau { align-items: flex-start; flex-direction: column; }
        .reglement-factures .rg-card-head, .reglement-factures .rg-card-body { padding: 14px; }
        .reglement-factures .rg-grid > * { grid-column: 1 / -1; }
        .reglement-factures .rg-modes, .reglement-factures .rg-beneficiaire { grid-template-columns: minmax(0, 1fr); }
        .reglement-factures .rg-barre .rg-btn { width: 100%; margin-left: 0; }
    }
</style>
