<?php
    use App\Models\All_model;
    $all_model = new All_model();
    $nom_assure = $all_model->get_field_by_id('adherent', 'nomassure', 'matricule', $details_bon->matricule);
    $infos_recepsin = $all_model->get_table_where('recepsin', 'numrecep', $details_bon->numrecep);
    $nom_presta = $all_model->get_field_by_id('presta', 'nompresta', 'codpresta', $details_bon->codpresta);

    # RECUPERATION DES CODE D'AFFECTION SAISIS
    $codes_affection = $all_model->get_table_where('detailpath', 'numbon', $details_bon->numbon);
    $tableau_codes = [];

    # SI LES CODES EXISTENT DANS detailpath
    if(count($codes_affection) > 0)
    {
        foreach($codes_affection as $value_code)
        {
            $tableau_codes[] = $value_code->codpat;
        }
    }else
    {
        # SI LES CODES N'EXISTENT PAS DANS detailpath
        # RECUPERATION DU NUMERO DE BON D'ORIGINAL
        $numbon_base = substr($details_bon->numbon, -8, 7);
        $codes_affection = $all_model->get_table_where('soin', 'numbon', $numbon_base);
        if(count($codes_affection) === 0)
        {
            $codes_affection = $all_model->get_table_where('soin_pharma', 'numbon', $numbon_base);
        }

        foreach($codes_affection as $value_code)
        {
            $tableau_codes[] = $value_code->codeaff;
        }
    }

    # Dates au format AAAA-MM-JJ (un champ date reste vide si la valeur contient l'heure ou vaut 0000-00-00)
    $date_champ = function ($date) {
        $date = substr((string) $date, 0, 10);
        return ($date === '' || $date === '0000-00-00') ? '' : $date;
    };
?>
<style>
    .bon-modif {
        --bm-red: #d71920;
        --bm-red-dark: #a90f16;
        --bm-ink: #20232a;
        --bm-muted: #707783;
        --bm-line: #e5e7eb;
        --bm-surface: #ffffff;
        --bm-canvas: #f3f4f6;
        --bm-green: #16834f;
        --bm-green-dark: #12663f;
        color: var(--bm-ink);
    }

    /* ---------- Carte ---------- */
    .bon-modif .bm-card {
        margin-bottom: 22px;
        border: 1px solid var(--bm-line);
        border-radius: 18px;
        background: var(--bm-surface);
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.08);
    }

    .bon-modif .bm-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 22px;
        border-radius: 18px 18px 0 0;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.24), transparent 42%),
            var(--bm-ink);
        color: #ffffff;
    }

    .bon-modif .bm-head-title {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .bon-modif .bm-back {
        display: inline-flex;
        height: 42px;
        align-items: center;
        gap: 6px;
        padding: 0 14px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.09);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 750;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .bon-modif .bm-back:hover,
    .bon-modif .bm-back:focus {
        border-color: var(--bm-red);
        background: var(--bm-red);
        color: #ffffff;
        outline: none;
    }

    .bon-modif .bm-head h2 {
        margin: 0;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .bon-modif .bm-head h2 strong { color: #ff9a9d; }

    .bon-modif .bm-head-title span {
        display: block;
        margin-top: 2px;
        color: #c2c6ce;
        font-size: 0.74rem;
        overflow-wrap: anywhere;
    }

    .bon-modif .bm-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .bon-modif .bm-stat {
        display: flex;
        flex-direction: column;
        min-width: 110px;
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.055);
    }

    .bon-modif .bm-stat small {
        color: #a7acb5;
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .bon-modif .bm-stat strong {
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .bon-modif .bm-body {
        display: flex;
        flex-direction: column;
        gap: 16px;
        padding: 22px;
        border-radius: 0 0 18px 18px;
        background: var(--bm-canvas);
    }

    /* ---------- Panneaux ---------- */
    .bon-modif .bm-panel {
        padding: 18px;
        border: 1px solid var(--bm-line);
        border-radius: 13px;
        background: #ffffff;
        box-shadow: 0 5px 16px rgba(25, 28, 34, 0.045);
    }

    .bon-modif .bm-panel-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 14px;
        color: var(--bm-ink);
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.06em;
    }

    .bon-modif .bm-panel-title i {
        color: var(--bm-red);
        font-size: 1rem;
    }

    .bon-modif .bm-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 14px 12px;
    }

    .bon-modif .bm-span-3 { grid-column: span 3; }
    .bon-modif .bm-span-4 { grid-column: span 4; }
    .bon-modif .bm-span-6 { grid-column: span 6; }
    .bon-modif .bm-span-8 { grid-column: span 8; }
    .bon-modif .bm-span-9 { grid-column: span 9; }
    .bon-modif .bm-span-12 { grid-column: span 12; }

    .bon-modif .bm-field { min-width: 0; }

    .bon-modif .form-label {
        display: block;
        margin-bottom: 6px;
        color: #666d78;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .bon-modif .form-label .required { color: var(--bm-red); }

    .bon-modif .form-control,
    .bon-modif .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        border: 1px solid #dfe1e5;
        border-radius: 9px;
        background-color: #ffffff;
        color: var(--bm-ink);
        font-size: 0.82rem;
        font-weight: 700;
        box-shadow: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .bon-modif .form-control:focus,
    .bon-modif .select2-container--default.select2-container--focus .select2-selection--multiple,
    .bon-modif .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: var(--bm-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.11);
    }

    .bon-modif .form-control:disabled {
        border-color: #e6e7ea;
        background: #f6f7f8;
        color: #4e5560;
        cursor: not-allowed;
    }

    .bon-modif .form-text {
        margin-top: 5px;
        color: var(--bm-muted);
        font-size: 0.7rem;
    }

    .bon-modif .bm-input-remb {
        border-color: #f0c5c7;
        background: #fff6f6;
        color: var(--bm-red) !important;
        font-size: 0.95rem;
        font-weight: 800;
    }

    /* Select2 multiple (codes d'affection) */
    .bon-modif .select2-container { width: 100% !important; }

    .bon-modif .select2-container--default .select2-selection--multiple { padding: 3px 6px; }

    .bon-modif .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 0;
    }

    .bon-modif .select2-container--default .select2-selection--multiple .select2-selection__choice {
        margin: 3px 0;
        padding: 3px 7px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: var(--bm-red-dark);
        font-size: 0.7rem;
        font-weight: 700;
    }

    .bon-modif .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        margin-right: 5px;
        color: var(--bm-red);
    }

    .bon-modif .select2-container--open { z-index: 30; }

    .bon-modif .select2-dropdown {
        overflow: hidden;
        border: 1px solid #dfe1e5;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(25, 28, 34, 0.15);
    }

    .bon-modif .select2-results__options {
        max-height: 220px;
        overflow-y: auto;
    }

    .bon-modif .select2-container--default .select2-results__option {
        padding: 8px 11px;
        font-size: 0.76rem;
    }

    .bon-modif .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: var(--bm-red) !important;
        color: #ffffff !important;
    }

    .bon-modif .select2-container--default .select2-results__option[aria-selected="true"] {
        background: #fff0f0;
        color: var(--bm-red-dark);
    }

    /* ---------- Saisie (gauche) + récapitulatif (droite) ---------- */
    .bon-modif .bm-split {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }

    /* Le récapitulatif reste visible pendant le défilement */
    .bon-modif .bm-panel--recap {
        position: sticky;
        top: 90px;
    }

    /* Valeur d'origine affichée sous un champ modifié */
    .bon-modif .bm-avant {
        display: block;
        margin-top: 5px;
        color: var(--bm-muted);
        font-size: 0.7rem;
        font-weight: 600;
    }

    .bon-modif .bm-avant[hidden] { display: none; }
    .bon-modif .bm-avant s { color: #9aa0a9; }

    .bon-modif .form-control.bm-modifie {
        border-color: #f5b041;
        background-color: #fffaf0;
    }

    /* Bouton dans l'alerte du récapitulatif */
    .bon-modif .bm-recap-appliquer {
        margin-top: 8px;
        padding: 6px 12px;
        border: 1px solid #d98e04;
        border-radius: 8px;
        background: #ffffff;
        color: #7a4700;
        font-size: 0.74rem;
        font-weight: 800;
        cursor: pointer;
    }

    .bon-modif .bm-recap-appliquer:hover,
    .bon-modif .bm-recap-appliquer:focus {
        background: #d98e04;
        color: #ffffff;
        outline: none;
    }

    /* Indicateur de modifications non enregistrées */
    .bon-modif .bm-non-enregistre {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-right: auto;
        padding: 6px 11px;
        border: 1px solid #f5d08a;
        border-radius: 999px;
        background: #fff8e6;
        color: #7a4700;
        font-size: 0.74rem;
        font-weight: 800;
    }

    .bon-modif .bm-non-enregistre[hidden] { display: none; }

    .bon-modif .bm-garanties {
        position: relative;
        max-height: 420px;
        margin-top: 14px;
        overflow: auto;
        border: 1px solid var(--bm-line);
        border-radius: 12px;
        background: #fafafb;
    }

    /* Rien à afficher : la zone des garanties disparaît */
    .bon-modif .bm-garanties:has(#affiche_garanties:empty):has(#loader_garanties[style*="display: none"]) {
        display: none;
    }

    /* Récapitulatif du calcul */
    .bon-modif .bm-recap {
        overflow: hidden;
        border: 1px solid var(--bm-line);
        border-radius: 12px;
    }

    .bon-modif .bm-recap-ligne {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        border-bottom: 1px solid #eef0f2;
        font-size: 0.8rem;
    }

    .bon-modif .bm-recap-ligne span { color: var(--bm-muted); font-weight: 600; }
    .bon-modif .bm-recap-ligne strong { color: var(--bm-ink); font-weight: 800; white-space: nowrap; }
    .bon-modif .bm-recap-ligne--moins strong { color: #b45309; }
    .bon-modif .bm-recap-ligne--base { background: #fafafb; }

    .bon-modif .bm-recap-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px;
        background: var(--bm-red);
        color: #ffffff;
    }

    .bon-modif .bm-recap-total span { font-size: 0.78rem; font-weight: 800; letter-spacing: 0.04em; }
    .bon-modif .bm-recap-total strong { font-size: 1.15rem; font-weight: 800; white-space: nowrap; }

    .bon-modif .bm-recap-alerte {
        padding: 10px 14px;
        border-top: 1px solid #f5d08a;
        background: #fff8e6;
        color: #7a4700;
        font-size: 0.76rem;
        font-weight: 700;
        line-height: 1.45;
    }

    .bon-modif .bm-stat--remb {
        border-color: var(--bm-red);
        background: var(--bm-red);
    }

    .bon-modif .bm-stat--remb small { color: #ffe1e2; }

    .bon-modif #loader_garanties { padding: 30px 10px; }

    .bon-modif #loader_garanties img { max-width: 100%; }

    .bon-modif .bm-garantie-bar {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 120px;
        gap: 12px;
        padding: 12px;
        border: 1px solid #f0c5c7;
        border-radius: 11px;
        background: #fff6f6;
    }

    .bon-modif .bm-garantie-bar .form-label { color: var(--bm-red-dark); }

    /* ---------- Boutons ---------- */
    .bon-modif .bm-btn {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 19px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 750;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .bon-modif .bm-btn:hover,
    .bon-modif .bm-btn:focus {
        color: #ffffff;
        transform: translateY(-1px);
        outline: none;
    }

    .bon-modif .bm-btn--save { background: var(--bm-green); }

    .bon-modif .bm-btn--save:hover,
    .bon-modif .bm-btn--save:focus {
        background: var(--bm-green-dark);
        box-shadow: 0 8px 18px rgba(22, 131, 79, 0.22);
    }

    .bon-modif .bm-btn--finish { background: var(--bm-red); }

    .bon-modif .bm-btn--finish:hover,
    .bon-modif .bm-btn--finish:focus {
        background: var(--bm-red-dark);
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.22);
    }

    .bon-modif .bm-btn--dark {
        width: 100%;
        background: linear-gradient(90deg, var(--bm-ink) 0%, var(--bm-red) 100%);
    }

    .bon-modif .bm-btn--dark:hover,
    .bon-modif .bm-btn--dark:focus {
        background: linear-gradient(90deg, var(--bm-red) 0%, var(--bm-ink) 100%);
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.22);
    }

    .bon-modif .bm-btn:focus-visible { box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.25); }

    .bon-modif .bm-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 18px;
        border: 1px solid #e7e8eb;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(25, 28, 34, 0.06);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1199.98px) {
        .bon-modif .bm-split { grid-template-columns: minmax(0, 1fr); }
        .bon-modif .bm-garanties { max-height: 320px; }
    }

    @media (max-width: 767.98px) {
        .bon-modif .bm-head,
        .bon-modif .bm-body { padding: 14px; }

        .bon-modif .bm-panel { padding: 12px; }

        .bon-modif .bm-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }

        .bon-modif .bm-span-3,
        .bon-modif .bm-span-4 { grid-column: span 3; }

        .bon-modif .bm-span-6,
        .bon-modif .bm-span-8,
        .bon-modif .bm-span-9,
        .bon-modif .bm-span-12 { grid-column: span 6; }

        .bon-modif .bm-stats { width: 100%; }
        .bon-modif .bm-stat { flex: 1 1 0; }
    }

    @media (max-width: 575.98px) {
        .bon-modif .bm-grid { grid-template-columns: minmax(0, 1fr); }
        .bon-modif .bm-grid > * { grid-column: 1 / -1 !important; }
        .bon-modif .bm-garantie-bar { grid-template-columns: minmax(0, 1fr); }
        .bon-modif .bm-actions .bm-btn { width: 100%; }
    }

    /* ---------- Éléments hors de la page (toasts, modale, loader) ---------- */
    .bm-sk .sk-wave-rect { background-color: #d71920 !important; }

    .bm-swal-btn {
        padding: 6px 16px !important;
        border: 0 !important;
        border-radius: 999px !important;
        background: #d71920 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .bm-swal-btn:hover { background: #a90f16 !important; }

    .bm-swal-btn.bm-swal-btn--clair {
        margin-right: 8px !important;
        background: #f1f2f4 !important;
        color: #20232a !important;
    }

    .bm-swal-btn.bm-swal-btn--clair:hover { background: #e2e4e8 !important; }

    .bm-modal-title {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 12px 16px;
        border-left: 4px solid #d71920;
        border-radius: 10px;
        background: #20232a;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .bm-modal-title i { color: #ff8e93; }
    .bm-modal-title strong { color: #ff9a9d; }
    /* Montant conventionnel repris de tarifpresta */
    .bon-modif .bm-tarifs { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
    .bon-modif .bm-tarif { padding: 4px 10px; border: 1px solid #dfe1e5; border-radius: 999px; background: #fff; font-size: .72rem; font-weight: 700; cursor: pointer; }
    .bon-modif .bm-tarif:hover:not(:disabled) { border-color: #20232a; }
    .bon-modif .bm-tarif.actif { border-color: #12805c; background: #e9f7f1; color: #12805c; }
    .bon-modif .bm-tarif:disabled { opacity: .45; cursor: not-allowed; }
    .bon-modif .bm-tarif-source { display: block; margin-top: 4px; color: #707783; font-size: .7rem; }
</style>

<form id="form_modification_bon" method="POST" onsubmit="event.preventDefault();" class="bon-modif">
    <div class="bm-card">
        <!-- En-tête -->
        <div class="bm-head">
            <div class="bm-head-title">
                <button @if($option == 'numbon') onclick="bm_quitter(liste_des_option_numbon);" @else onclick="bm_quitter(liste_des_option_numregle);" @endif id="btn_retour_de_modification" type="button" class="bm-back">
                    <i class="ti ti-arrow-left"></i> Retour
                </button>
                <div>
                    <h2>Modification du bon N° <strong>{{$details_bon->numbon ?? ''}}</strong></h2>
                    <span>{{$details_bon->codpresta ?? ''}} - {{$nom_presta}}</span>
                </div>
            </div>
            <div class="bm-stats">
                <div class="bm-stat">
                    <small>SINISTRE</small>
                    <strong>{{$details_bon->numrecep ?? '—'}}</strong>
                </div>
                <div class="bm-stat">
                    <small>RÉF. FACTURE</small>
                    <strong>{{$infos_recepsin[0]->refact ?? '—'}}</strong>
                </div>
                <div class="bm-stat bm-stat--remb">
                    <small>REMBOURSÉ</small>
                    <strong id="bm_stat_remb">{{ number_format((float) ($details_bon->montremb ?? 0), 0, ',', '.') }} F.CFA</strong>
                </div>
            </div>
        </div>

        <div class="bm-body">
            <!-- Assuré -->
            <div class="bm-panel">
                <div class="bm-panel-title"><i class="ti ti-user"></i> INFORMATIONS DE L'ASSURÉ</div>
                <div class="bm-grid">
                    <div class="bm-field bm-span-4">
                        <label for="matricule" class="form-label">Matricule</label>
                        <input disabled id="matricule" value="{{$details_bon->matricule ?? ''}}" placeholder="Matricule de l'assuré" autocomplete="off" class="form-control" type="text">
                    </div>
                    <div class="bm-field bm-span-8">
                        <label for="nomassure" class="form-label">Nom de l'assuré</label>
                        <input disabled id="nomassure" value="{{$nom_assure ?? ''}}" placeholder="Nom de l'assuré" autocomplete="off" class="form-control" type="text">
                    </div>
                </div>
            </div>

            {{-- Sélection du type de bon (désactivée)
            <div class="alert alert-info align-items-center" role="alert">
                <div class="row">
                    <div class="col-md-5"><label for="typebon" style="color: red; font-size: 18px; font-weight: bold;"> SELECTIONNEZ LE TYPE DE BON A SAISIR</label></div>
                    <div class="col-md-7">
                        <center>
                            <select onchange="afficher_liste_des_garanties_pour_le_type_de_bon('oui');" id="typebon" name="typebon" style="width: 300px" class="select2 form-select">
                                <option id="default" value="0" > Veuillez choisir le type de bon </option>
                                <option value="CONS" @php if($typebon == 'CONS'){echo 'selected';} @endphp >CONSULTATION </option>
                                @if(($coupee != 'P'))
                                    <option value="ANA/" @if($typebon=='ANA/') selected @endif>ANALYSE [ ANA/ ]</option>
                                    <option value="RAD/" @if($typebon=='RAD/') selected @endif>RADIO [ RAD/ ]</option>
                                    <option value="HO/" @if($typebon=='HO/') selected @endif>HOSPITALISATION [ HO/ ]</option>
                                    <option value="CH/" @if($typebon=='CH/') selected @endif>CHIRURGIE [ CH/ ]</option>
                                    <option value="MO/" @if($typebon=='MO/') selected @endif>MISE EN OBSERVATION [ MO/ ]</option>
                                    <option value="MA/" @if($typebon=='MA/') selected @endif>MATERNITE [ MA/ ]</option>
                                    <option value="SI/" @if($typebon=='SI/') selected @endif>SOIN INFIRMIER [ SI/ ]</option>
                                    <option value="OP/" @if($typebon=='OP/') selected @endif>OPTIQUE [ OP/ ]</option>
                                    <option value="SD/" @if($typebon=='SD/') selected @endif>SOIN DENTAIRE [ SD/ ]</option>
                                    <option value="RE/" @if($typebon=='RE/') selected @endif>REEDUCATION [ RE/ ]</option>
                                @endif
                            </select>
                        </center>
                    </div>
                </div>
            </div>
            --}}

            <!-- Bon & facture -->
            <div class="bm-panel">
                <div class="bm-panel-title"><i class="ti ti-file-invoice"></i> BON ET FACTURE</div>
                <div class="bm-grid">
                    <div class="bm-field bm-span-4">
                        <label for="numsin" class="form-label">Numéro de sinistre <span class="required">*</span></label>
                        <input value="{{$details_bon->numrecep ?? ''}}" id="numsin" maxlength="10" autocomplete="off" class="form-control" type="text">
                        <small class="bm-avant" data-pour="numsin" hidden></small>
                    </div>
                    <div class="bm-field bm-span-4">
                        <label for="numbon" class="form-label">Numéro de bon</label>
                        <input value="{{$details_bon->numbon ?? ''}}" id="numbon" autocomplete="off" class="form-control vid" type="text" disabled>
                    </div>
                    <div class="bm-field bm-span-4">
                        <label for="ref" class="form-label">Référence de la facture</label>
                        <input id="ref" value="{{$infos_recepsin[0]->refact ?? ''}}" autocomplete="off" class="form-control" type="text" disabled>
                    </div>
                    <div class="bm-field bm-span-4">
                        <label for="datecrea" class="form-label">Date de création</label>
                        <input value="{{ $date_champ($details_bon->datcrea ?? '') }}" id="datecrea" autocomplete="off" class="form-control" type="date" disabled>
                    </div>
                    <div class="bm-field bm-span-4">
                        <label for="datesoin" class="form-label">Date de soin</label>
                        <input value="{{ $date_champ($details_bon->datsoin ?? '') }}" id="datesoin" autocomplete="off" class="form-control vid" type="date">
                        <small class="bm-avant" data-pour="datesoin" hidden></small>
                    </div>
                    <div class="bm-field bm-span-4">
                        <label for="datefinsoin" class="form-label">Date de fin de soin</label>
                        <input value="{{ $date_champ($details_bon->datfsoin ?? '') }}" id="datefinsoin" autocomplete="off" class="form-control vid" type="date">
                        <small class="bm-avant" data-pour="datefinsoin" hidden></small>
                    </div>
                </div>
            </div>

            <!-- Saisie + récapitulatif -->
            <div class="bm-split">
                <div class="bm-panel">
                    <div class="bm-panel-title"><i class="ti ti-edit"></i> MONTANTS ET AFFECTIONS</div>
                    <div class="bm-grid">
                        <div class="bm-field bm-span-12">
                            <span id="span_code_affection">
                                <label for="liste_codes_affection_saisie_bon" class="form-label">Codes d'affection</label>
                                <div id="code_affection" class="select2-primary">
                                    <select id="liste_codes_affection_saisie_bon" class="select2 form-select vid" multiple data-placeholder="Sélectionnez les codes">
                                        @foreach($affections as $value)
                                        <option value="{{$value->codeaff}}" @if(in_array($value->codeaff, $tableau_codes)) selected @endif>{{$value->codeaff}} - {{$value->libaff}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </span>
                        </div>

                        <div class="bm-field bm-span-6">
                            <label for="mtconv" class="form-label">Montant conventionnel</label>
                            <input class="form-control champ_positif vid" type="number" name="mtconv" id="mtconv" placeholder="Montant conventionnel" value="{{$details_bon->montbase ?? '0'}}" disabled>
                            <input class="champ_positif vid" type="hidden" name="convention" id="convention">
                            @php
                                $tarif_bon = \App\Services\TarifConventionnel::pour((string) ($details_bon->codpresta ?? ''), (string) ($details_bon->codgaran ?? ''), (string) ($details_bon->matricule ?? ''));
                            @endphp
                            <small class="bm-avant" data-pour="mtconv" hidden></small>
                            <div class="bm-tarifs" id="bm_tarifs" aria-label="Montants conventionnels de la garantie"></div>
                            <span class="bm-tarif-source" id="bm_tarif_source"></span>
                        </div>
                        <div class="bm-field bm-span-6">
                            <label for="mtexclu" class="form-label">Montant exclu</label>
                            <input class="form-control champ_positif vid" type="number" name="mtexclu" id="mtexclu" placeholder="Montant exclu" value="{{$details_bon->montexcl ?? '0'}}">
                            <small class="bm-avant" data-pour="mtexclu" hidden></small>
                        </div>
                        <div class="bm-field bm-span-6">
                            <label for="mtsoin" class="form-label">Montant de soin <span class="required">*</span></label>
                            <input class="form-control champ_positif vid" type="number" name="mtsoin" id="mtsoin" placeholder="Montant de soin" value="{{$details_bon->montsoin ?? '0'}}">
                            <small class="bm-avant" data-pour="mtsoin" hidden></small>
                        </div>
                        <div class="bm-field bm-span-6">
                            <label for="mtremb" class="form-label">Montant remboursé <span class="required">*</span></label>
                            <input class="form-control champ_positif vid bm-input-remb" type="number" name="mtremb" id="mtremb" placeholder="Montant remboursé" value="{{$details_bon->montremb ?? '0'}}">
                            <small class="bm-avant" data-pour="mtremb" hidden></small>
                        </div>
                        <div class="bm-field bm-span-12">
                            <label for="motif" class="form-label">Motif de rejet <span class="required" id="motif_obligatoire" hidden>*</span></label>
                            <input value="{{$details_bon->motif ?? ''}}" type="text" class="form-control vid" id="motif" placeholder="Saisir le motif de rejet" aria-describedby="floatingInputHelp">
                            <div id="floatingInputHelp" class="form-text">Obligatoire si un montant est exclu.</div>
                        </div>

                        <div class="bm-field bm-span-12">
                            <div class="bm-garantie-bar">
                                <div>
                                    <label for="libgarans" class="form-label">Garantie couverte</label>
                                    <input class="vid" value="{{$details_bon->codgaran ?? ''}}" type="hidden" name="codgaran" id="codgarans" disabled="disabled">
                                    @php
                                        // Libellé de la garantie (les codes de la table garantie peuvent avoir des espaces en fin)
                                        $code_garantie_bon = trim((string) ($details_bon->codgaran ?? ''));
                                        $libelle_garantie_bon = $code_garantie_bon !== ''
                                            ? trim((string) \Illuminate\Support\Facades\DB::table('garantie')->whereRaw('TRIM(codgaran) = ?', [$code_garantie_bon])->value('libgaran'))
                                            : '';
                                    @endphp
                                    <input class="form-control vid" value="{{ $libelle_garantie_bon !== '' ? $libelle_garantie_bon : $code_garantie_bon }}" title="Code : {{ $code_garantie_bon }}" type="text" name="libgaran" id="libgarans" disabled="disabled">
                                </div>
                                <div>
                                    <label for="taux" class="form-label">Taux (%) <span class="required">*</span></label>
                                    <input class="form-control champ_positif vid" value="{{$details_bon->tauxpol ?? ''}}" type="number" name="taux" id="taux">
                                    <small class="bm-avant" data-pour="taux" hidden></small>
                                </div>
                            </div>
                        </div>

                        @if($coupee == 'P')
                        <div class="bm-field bm-span-12">
                            <button type="button" onclick="restreindre_produits_pharmacie();" class="bm-btn bm-btn--dark">
                                <i class="ti ti-pill-off"></i> Restreindre des produits en pharmacie
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="bm-panel bm-panel--recap">
                    <div class="bm-panel-title"><i class="ti ti-calculator"></i> RÉCAPITULATIF DU CALCUL</div>

                    <!-- Mis à jour en direct pendant la saisie -->
                    <div class="bm-recap">
                        <div class="bm-recap-ligne">
                            <span>Montant de soin</span>
                            <strong id="recap_soin">0 F.CFA</strong>
                        </div>
                        <div class="bm-recap-ligne">
                            <span>Montant conventionnel</span>
                            <strong id="recap_conv">—</strong>
                        </div>
                        <div class="bm-recap-ligne bm-recap-ligne--moins">
                            <span>− Montant exclu</span>
                            <strong id="recap_exclu">0 F.CFA</strong>
                        </div>
                        <div class="bm-recap-ligne bm-recap-ligne--base">
                            <span>= Base remboursable</span>
                            <strong id="recap_base">0 F.CFA</strong>
                        </div>
                        <div class="bm-recap-ligne">
                            <span>× Taux de couverture</span>
                            <strong id="recap_taux">0 %</strong>
                        </div>
                        <div class="bm-recap-total">
                            <span>Montant remboursé</span>
                            <strong id="recap_remb">0 F.CFA</strong>
                        </div>
                        <div id="recap_alerte" class="bm-recap-alerte" role="alert" hidden></div>
                    </div>

                    <!-- Zone des garanties (remplie par le script de saisie si besoin) -->
                    <div class="bm-garanties affichage">
                        <div id="affiche_garanties"></div>
                        <div id="loader_garanties" style="text-align: center; display: none;">
                            <img width="350" src="{{config('app.url')}}public/thm/img/loader_garantie.gif" alt="Chargement des garanties">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Actions -->
            <div id="div_btn_recherche" class="bm-actions">
                <span id="bm_non_enregistre" class="bm-non-enregistre" role="status" hidden>
                    <i class="ti ti-alert-circle"></i> Modifications non enregistrées
                </span>
                <button type="button" onclick="modifier_le_bon_dans_decompt();" class="bm-btn bm-btn--save">
                    <i class="ti ti-device-floppy"></i> Modifier le bon
                </button>
                <button type="button" onclick="bm_quitter(function () { fin_de_saisie_des_bons_du_sinistre('fin_saisie', '', ''); });" class="bm-btn bm-btn--finish">
                    Fin de la saisie <i class="ti ti-check"></i>
                </button>
            </div>
        </div>
    </div>
</form>

<div id="div_retour_modification_bon_decompt" class="col-12"></div>
<input type="hidden" id="action_tarif_conventionnel" value="{{ url('tarif_conventionnel') }}">
<div id="div_retour_modif_loader" class="col-12"></div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="action_recherche_factures_a_valider" value="{{('recherche_factures_a_valider')}}">
<input type="hidden" id="action_recherche_numbon_decompt" value="{{('recherche_numbon_decompt')}}">
<input type="hidden" id="numrecep" value="{{$details_bon->numrecep ?? ''}}">
<input type="hidden" id="numbon_modif" value="{{$details_bon->numbon ?? ''}}">
<input type="hidden" id="action_restreindre_produits_pharmacie" value="{{('restreindre_produits_pharmacie')}}">
<input type="hidden" id="action_modifier_le_bon_dans_decompt" value="{{('modifier_le_bon_dans_decompt')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    // ---------- Initialisation Select2 ----------
    (function () {
        var $scope = $('.bon-modif');

        if (typeof window.initializeFormSelects === 'function') {
            window.initializeFormSelects($scope);
        }

        if ($.fn.select2) {
            $scope.find('select.select2').each(function () {
                var $select = $(this);
                if ($select.hasClass('select2-hidden-accessible')) {
                    return;
                }
                if (!$select.parent().hasClass('position-relative')) {
                    $select.wrap('<div class="position-relative"></div>');
                }
                $select.select2({
                    width: '100%',
                    placeholder: $select.data('placeholder') || 'Sélectionnez',
                    dropdownParent: $select.parent()
                });
            });
        }

        $scope.on('select2:open', 'select.select2', function () {
            $('.select2-container--open .select2-search__field').last().attr('placeholder', 'Rechercher...');
        });
    })();

    // ---------- Outils communs ----------
    function bm_toast(icon, message) {
        Swal.mixin({
            toast: true,
            position: 'center',
            showConfirmButton: true,
            confirmButtonText: 'Compris',
            buttonsStyling: false,
            customClass: { confirmButton: 'bm-swal-btn' },
            timer: 15000,
            timerProgressBar: true,
            iconColor: icon === 'success' ? '#16834f' : '#d71920',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        }).fire({
            icon: icon,
            title: '<span style="font-size: 10pt; color: #20232a;">' + message + '</span>'
        });
    }

    function bm_erreur_serveur() {
        Swal.fire({
            position: 'top',
            icon: 'error',
            iconColor: '#d71920',
            title: '<span style="font-size: 13pt;">Erreur serveur, actualisez la page svp.</span>',
            showConfirmButton: true,
            buttonsStyling: false,
            customClass: { confirmButton: 'bm-swal-btn' },
            timer: 15000
        });
    }

    function bm_loader() {
        return '<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2000;">'
            + '<div class="sk-wave bm-sk">'
            + '<div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div>'
            + '<div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div>'
            + '</div></div>';
    }

    function bm_focus(selecteur) {
        var $champ = $(selecteur);
        if (!$champ.length) {
            return;
        }
        $('html, body').animate({ scrollTop: $champ.offset().top - 120 }, 400);
        $champ.focus();
    }

    // ---------- Calculs ----------
    // Montants en F CFA : toujours arrondis à l'unité
    function bm_nombre(selecteur) {
        var valeur = parseFloat(String($(selecteur).val() || '').replace(',', '.'));
        return isNaN(valeur) ? 0 : valeur;
    }

    function bm_fcfa(montant) {
        return Math.round(montant).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' F.CFA';
    }

    function valeurCalcul()
    {
        var mtconv = bm_nombre('#mtconv');
        var mtsoin = bm_nombre('#mtsoin');
        var taux = bm_nombre('#taux');
        var mtexclu;

        if (mtconv == 0)
        {
            mtexclu = bm_nombre('#mtexclu');
        }
        else
        {
            // Tarif conventionnel dépassé : la différence est exclue
            mtexclu = Math.max(mtsoin - mtconv, 0);
            $('#mtexclu').val(mtexclu);
            if (mtexclu > 0)
            {
                $('#motif').val('NON RESPECT DE LA CONVENTION').attr('required', 'required');
            }
            else if ($('#motif').val() === 'NON RESPECT DE LA CONVENTION')
            {
                $('#motif').val('').removeAttr('required');
            }
        }

        $('#mtremb').val(Math.round(Math.max(mtsoin - mtexclu, 0) * taux / 100));
        bm_maj_recap();
    }

    // Montant exclu saisi à la main : on recalcule le remboursé SANS modifier le montant exclu.
    // (Avant, le champ était remplacé par « exclu × taux / 100 » : 3 000 exclus à 70 % devenaient 2 100.)
    $('#mtexclu').on('change focusout', function () {
        if (bm_nombre('#mtconv') == 0)
        {
            var mtexclu = bm_nombre('#mtexclu');
            $('#mtremb').val(Math.round(Math.max(bm_nombre('#mtsoin') - mtexclu, 0) * bm_nombre('#taux') / 100));
            if (mtexclu > 0) { $('#motif').attr('required', 'required'); } else { $('#motif').removeAttr('required'); }
        }
        bm_maj_recap();
    });

    $('#mtconv').change(function () { valeurCalcul(); });

    /* ---------- Montant conventionnel : tarif de la garantie chez le prestataire (tarifpresta) ---------- */
    var bm_tarif = @json($tarif_bon);
    var bm_types_tarif = [['mtjour', 'Jour'], ['mtnjnf', 'Nuit / férié'], ['mtprof', 'Professeur']];

    function bm_afficher_tarif() {
        var actuel = bm_nombre('#mtconv');
        if (!bm_tarif) {
            $('#bm_tarifs').html('');
            $('#bm_tarif_source').text('Aucun tarif conventionnel pour cette garantie chez ce prestataire.');
            return;
        }
        $('#bm_tarifs').html(bm_types_tarif.map(function (t) {
            var m = bm_tarif[t[0]] || 0;
            return '<button type="button" class="bm-tarif' + (m > 0 && m === actuel ? ' actif' : '') + '" data-montant="' + m + '"' + (m > 0 ? '' : ' disabled') + '>'
                + t[1] + ' : ' + (m > 0 ? bm_fcfa(m) : '—') + '</button>';
        }).join(''));
        $('#bm_tarif_source').text('Source : ' + bm_tarif.source + '.');
    }

    function bm_appliquer_tarif(montant) {
        $('#mtconv').val(montant).trigger('change');
        bm_afficher_tarif();
    }

    $(document).off('click.bmtarif').on('click.bmtarif', '#bm_tarifs .bm-tarif', function () {
        bm_appliquer_tarif(parseInt($(this).data('montant'), 10) || 0);
    });

    // Autre garantie choisie dans la liste : on reprend son tarif (montant jour par défaut)
    $(document).off('click.bmgarantie').on('click.bmgarantie', '#affiche_garanties input[name="garantie"]', function () {
        setTimeout(function () {
            var codgaran = $('#codgarans').val();
            if (!codgaran) { return; }
            $('#bm_tarif_source').text('Recherche du tarif…');
            $.post($('#action_tarif_conventionnel').val(), {
                codpresta: @json(trim((string) ($details_bon->codpresta ?? ''))),
                codgaran: codgaran,
                matricule: @json(trim((string) ($details_bon->matricule ?? '')))
            }).done(function (r) {
                bm_tarif = r.tarif;
                bm_appliquer_tarif(bm_tarif ? (bm_tarif.mtjour || bm_tarif.mtnjnf || bm_tarif.mtprof || 0) : 0);
            }).fail(function () { $('#bm_tarif_source').text('Tarif indisponible : réessayez.'); });
        }, 0);
    });


    $('#taux').on('change paste keyup', function () { valeurCalcul(); });
    $('#mtsoin').on('change paste keyup', function () { valeurCalcul(); });
    $('#mtremb').on('change paste keyup', function () { bm_maj_recap(); });

    // Récapitulatif à gauche + total de l'en-tête
    function bm_maj_recap()
    {
        var mtsoin = bm_nombre('#mtsoin');
        var mtconv = bm_nombre('#mtconv');
        var mtexclu = bm_nombre('#mtexclu');
        var taux = bm_nombre('#taux');
        var mtremb = bm_nombre('#mtremb');
        var base = Math.max(mtsoin - mtexclu, 0);
        var attendu = Math.round(base * taux / 100);
        var alertes = [];

        $('#recap_soin').text(bm_fcfa(mtsoin));
        $('#recap_conv').text(mtconv > 0 ? bm_fcfa(mtconv) : '—');
        $('#recap_exclu').text(bm_fcfa(mtexclu));
        $('#recap_base').text(bm_fcfa(base));
        $('#recap_taux').text(taux + ' %');
        $('#recap_remb').text(bm_fcfa(mtremb));
        $('#bm_stat_remb').text(bm_fcfa(mtremb));

        if (mtexclu > mtsoin) { alertes.push('Le montant exclu dépasse le montant de soin.'); }
        if (taux > 100) { alertes.push('Le taux dépasse 100 %.'); }
        var ecart = mtremb !== attendu;
        if (ecart) { alertes.push('Le montant remboursé saisi (' + bm_fcfa(mtremb) + ') diffère du calcul (' + bm_fcfa(attendu) + ').'); }

        $('#recap_alerte')
            .html(alertes.join('<br>') + (ecart ? '<br><button type="button" class="bm-recap-appliquer" onclick="bm_appliquer_calcul();">Appliquer le calcul : ' + bm_fcfa(attendu) + '</button>' : ''))
            .prop('hidden', alertes.length === 0);

        // Motif obligatoire dès qu'un montant est exclu
        $('#motif_obligatoire').prop('hidden', !(mtexclu > 0));

        bm_maj_modifications();
    }

    function bm_appliquer_calcul()
    {
        $('#mtremb').val(Math.round(Math.max(bm_nombre('#mtsoin') - bm_nombre('#mtexclu'), 0) * bm_nombre('#taux') / 100));
        bm_maj_recap();
    }

    // ---------- Suivi des modifications ----------
    // Valeurs chargées depuis la base : servent à afficher « Avant : … » et à prévenir avant de quitter
    var bm_champs_suivis = ['numsin', 'datesoin', 'datefinsoin', 'mtconv', 'mtexclu', 'mtsoin', 'mtremb', 'motif', 'taux'];
    var bm_valeurs_origine = {};
    var bm_codes_origine = JSON.stringify(($('#liste_codes_affection_saisie_bon').val() || []).slice().sort());

    bm_champs_suivis.forEach(function (id) {
        bm_valeurs_origine[id] = String($('#' + id).val() || '').trim();
    });

    function bm_libelle_valeur(id, valeur) {
        if (valeur === '') { return 'vide'; }
        if (['mtconv', 'mtexclu', 'mtsoin', 'mtremb'].indexOf(id) !== -1) { return bm_fcfa(parseFloat(valeur) || 0); }
        if (id === 'taux') { return valeur + ' %'; }
        if (id === 'datesoin' || id === 'datefinsoin') { return valeur.split('-').reverse().join('/'); }
        return valeur;
    }

    function bm_modifications_en_cours()
    {
        var codes = JSON.stringify(($('#liste_codes_affection_saisie_bon').val() || []).slice().sort());
        return codes !== bm_codes_origine || bm_champs_suivis.some(function (id) {
            return String($('#' + id).val() || '').trim() !== bm_valeurs_origine[id];
        });
    }

    function bm_maj_modifications()
    {
        if (typeof bm_valeurs_origine === 'undefined' || !Object.keys(bm_valeurs_origine).length) { return; }

        bm_champs_suivis.forEach(function (id) {
            var actuelle = String($('#' + id).val() || '').trim();
            var modifie = actuelle !== bm_valeurs_origine[id];
            $('#' + id).toggleClass('bm-modifie', modifie);
            $('.bm-avant[data-pour="' + id + '"]')
                .html(modifie ? 'Avant : <s>' + $('<div>').text(bm_libelle_valeur(id, bm_valeurs_origine[id])).html() + '</s>' : '')
                .prop('hidden', !modifie);
        });

        $('#bm_non_enregistre').prop('hidden', !bm_modifications_en_cours());
    }

    $('.bon-modif').on('input change', 'input, select', function () { bm_maj_modifications(); });

    // Retour / Fin de la saisie : on prévient si des modifications n'ont pas été enregistrées
    function bm_quitter(action)
    {
        if (!bm_modifications_en_cours()) { action(); return; }

        Swal.fire({
            title: 'Modifications non enregistrées',
            html: 'Les changements faits sur ce bon seront perdus.<br>Cliquez d\'abord sur « Modifier le bon » pour les enregistrer.',
            icon: 'warning',
            iconColor: '#d71920',
            showCancelButton: true,
            confirmButtonText: 'Quitter sans enregistrer',
            cancelButtonText: 'Rester sur le bon',
            reverseButtons: true,
            focusCancel: true,
            buttonsStyling: false,
            customClass: { confirmButton: 'bm-swal-btn', cancelButton: 'bm-swal-btn bm-swal-btn--clair' }
        }).then(function (resultat) {
            if (resultat.isConfirmed) { action(); }
        });
    }

    bm_maj_recap();

    // ---------- Restreindre des produits en pharmacie ----------
    function restreindre_produits_pharmacie()
    {
        var numbon = $("#numbon_modif").val();

        if (numbon.replace(/\s+/g, '') == '')
        {
            bm_focus('#numbon');
            bm_toast('error', 'Saisissez le numéro de bon svp.<br>Le numéro de bon doit contenir 7 chiffres.');
            return;
        }

        $("#titre_modal_historique").html(
            '<div class="bm-modal-title"><i class="ti ti-pill-off"></i> RESTREINDRE DES PRODUITS EN PHARMACIE — Bon n° <strong>'
            + $('<div>').text(numbon).html() + '</strong></div>'
        );
        $("#btn_declenche_modal_universel_historique")[0].click();
        $("#body_modal_historique").html(bm_loader());

        $.ajax({
            url: $("#action_restreindre_produits_pharmacie").val(),
            data: { 'numbon': numbon },
            type: 'post',
            success: function (response) {
                $("#body_modal_historique").html(response);
            },
            error: function () {
                $("#body_modal_historique").html('');
                bm_erreur_serveur();
            }
        });
    }

    // ---------- Modifier le bon ----------
    function modifier_le_bon_dans_decompt()
    {
        var numsin = $("#numsin").val();
        var numbon = $("#numbon_modif").val();
        var mtexclu = $("#mtexclu").val();
        var mtsoin = $("#mtsoin").val();
        var mtremb = $("#mtremb").val();
        var motif = $("#motif").val();
        var mtconv = $("#mtconv").val();
        var taux = $("#taux").val();
        var liste_codes_affection_saisie_bon = $("#liste_codes_affection_saisie_bon").val();
        var datesoin = $("#datesoin").val();
        var datefinsoin = $("#datefinsoin").val();
        var aujourdhui = new Date().toISOString().slice(0, 10);

        if ((numsin == '') || (numsin.length != 10))
        {
            bm_focus('#numsin');
            bm_toast('error', 'Saisissez le numéro de sinistre svp.<br>Le numéro de sinistre doit comporter 10 caractères.');
            return;
        }

        if (numbon.replace(/\s+/g, '') == '')
        {
            bm_focus('#numbon');
            bm_toast('error', 'Aucun numéro de bon à modifier n\'a été trouvé.');
            return;
        }

        if (mtexclu == '')
        {
            mtexclu = 0;
        }

        if (datesoin !== '' && datesoin > aujourdhui)
        {
            bm_focus('#datesoin');
            bm_toast('error', 'La date de soin ne peut pas être dans le futur.');
            return;
        }

        if (datesoin !== '' && datefinsoin !== '' && datefinsoin < datesoin)
        {
            bm_focus('#datefinsoin');
            bm_toast('error', 'La date de fin de soin doit être après la date de soin.');
            return;
        }

        if (mtsoin.replace(/\s+/g, '') == '')
        {
            bm_focus('#mtsoin');
            bm_toast('error', 'Renseignez le montant du soin svp.');
            return;
        }

        if (mtremb.replace(/\s+/g, '') == '')
        {
            bm_focus('#mtremb');
            bm_toast('error', 'Renseignez le montant remboursé svp.');
            return;
        }

        if (mtexclu * 1 > 0 && motif.replace(/\s+/g, '') == '')
        {
            bm_focus('#motif');
            bm_toast('error', 'Renseignez le motif du rejet svp.');
            return;
        }

        if ((taux.replace(/\s+/g, '') == '') || (taux.replace(/\s+/g, '') == '0'))
        {
            bm_focus('#taux');
            bm_toast('error', 'Renseignez le taux de couverture svp.');
            return;
        }

        if (taux * 1 < 0 || taux * 1 > 100)
        {
            bm_focus('#taux');
            bm_toast('error', 'Le taux de couverture doit être compris entre 1 et 100 %.');
            return;
        }

        if (mtsoin * 1 < 0 || mtexclu * 1 < 0 || mtremb * 1 < 0)
        {
            bm_focus('#mtsoin');
            bm_toast('error', 'Les montants ne peuvent pas être négatifs.');
            return;
        }

        if (mtexclu * 1 > mtsoin * 1)
        {
            bm_focus('#mtexclu');
            bm_toast('error', 'Le montant exclu ne peut pas dépasser le montant de soin.');
            return;
        }

        if (mtremb * 1 > (mtsoin * 1 - mtexclu * 1))
        {
            bm_focus('#mtremb');
            bm_toast('error', 'Le montant remboursé ne peut pas dépasser le montant de soin moins le montant exclu.');
            return;
        }

        $("#div_retour_modif_loader").html(bm_loader());
        $("#div_btn_recherche").hide(80);

        $.ajax({
            url: $("#action_modifier_le_bon_dans_decompt").val(),
            data: {
                'numbon': numbon,
                'numsin': numsin,
                'mtexclu': mtexclu,
                'mtsoin': mtsoin,
                'mtremb': mtremb,
                'mtconv': mtconv,
                'motif': motif,
                'taux': taux,
                'datesoin': datesoin,
                'datefinsoin': datefinsoin,
                'liste_codes_affection_saisie_bon': liste_codes_affection_saisie_bon
            },
            type: 'post',
            success: function (response) {
                $("#div_retour_modification_bon_decompt").html(response);

                // Enregistré : les valeurs actuelles deviennent les nouvelles valeurs d'origine
                bm_champs_suivis.forEach(function (id) { bm_valeurs_origine[id] = String($('#' + id).val() || '').trim(); });
                bm_codes_origine = JSON.stringify(($('#liste_codes_affection_saisie_bon').val() || []).slice().sort());
                bm_maj_modifications();

                bm_toast('success', 'Modification effectuée avec succès.<br>Vous devez valider la fin de saisie pour appliquer la modification au montant à régler sur la facture.');
            },
            error: function () {
                bm_erreur_serveur();
            },
            complete: function () {
                // Toujours retirer le loader et réafficher les boutons, même en cas d'erreur
                $("#div_retour_modif_loader").html('');
                $("#div_btn_recherche").show(80);
            }
        });
    }

    function liste_des_option_numbon() { $("#id_rechercher_bon_a_modif_valid")[0].click(); }
    function liste_des_option_numregle() { $("#id_rechercher_facture_a_valider_modif")[0].click(); }

    // Après la mémorisation des valeurs d'origine : un bon sans montant conventionnel
    // le reprend du tarif de sa garantie (les champs modifiés affichent « Avant : … »)
    if (bm_nombre('#mtconv') === 0 && bm_tarif && (bm_tarif.mtjour || bm_tarif.mtnjnf || bm_tarif.mtprof)) {
        bm_appliquer_tarif(bm_tarif.mtjour || bm_tarif.mtnjnf || bm_tarif.mtprof);
        $('#bm_tarif_source').text('Repris du tarif : ' + bm_tarif.source + '. Vérifiez avant d\'enregistrer.');
    } else {
        bm_afficher_tarif();
    }
</script>