<?php
use App\Models\All_model;
$all_model = new All_model();
?>
<style>
    .validation-factures {
        --vf-red: #d71920;
        --vf-red-dark: #a90f16;
        --vf-ink: #20232a;
        --vf-muted: #707783;
        --vf-line: #e5e7eb;
        --vf-surface: #ffffff;
        --vf-canvas: #f3f4f6;
        color: var(--vf-ink);
    }

    /* ---------- Fil d'Ariane ---------- */
    .validation-factures .vf-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        font-size: 0.82rem;
    }

    .validation-factures .vf-breadcrumb a {
        color: #69717d;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: color 0.15s ease;
    }

    .validation-factures .vf-breadcrumb a:hover { color: var(--vf-red); }

    .validation-factures .vf-breadcrumb-sep { color: #b4b8bf; }

    .validation-factures .vf-breadcrumb-current {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border: 1px solid #f0c5c7;
        border-radius: 999px;
        background: #fff2f2;
        color: var(--vf-red-dark);
        font-size: 0.74rem;
        font-weight: 750;
    }

    /* ---------- En-tête ---------- */
    .validation-factures .vf-intro {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin: 0 0 20px;
        padding: 0 2px;
    }

    .validation-factures .vf-intro-kicker {
        color: #a7acb5;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.14em;
    }

    .validation-factures .vf-intro h1 {
        margin: 4px 0;
        color: var(--vf-ink);
        font-size: clamp(1.35rem, 2.4vw, 1.9rem);
        font-weight: 800;
        letter-spacing: -0.035em;
    }

    .validation-factures .vf-intro p {
        max-width: 620px;
        margin: 0;
        color: var(--vf-muted);
        font-size: 0.82rem;
        line-height: 1.5;
    }

    .validation-factures .vf-intro-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        border: 1px solid #f0c5c7;
        border-radius: 10px;
        background: #fff2f2;
        color: var(--vf-red-dark);
        font-size: 0.72rem;
        font-weight: 750;
        white-space: nowrap;
    }

    /* ---------- Carte ---------- */
    .validation-factures .vf-card {
        margin-bottom: 22px;
        border: 1px solid var(--vf-line);
        border-radius: 18px;
        background: var(--vf-surface);
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.08);
    }

    .validation-factures .vf-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 22px;
        border-bottom: 1px solid #e5e7eb;
        border-radius: 18px 18px 0 0;
        background: #ffffff;
        color: var(--vf-ink);
    }

    .validation-factures .vf-card-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 10px;
        background: #fff2f2;
        color: var(--vf-red);
        font-size: 1.2rem;
    }

    .validation-factures .vf-card-head h2 {
        margin: 0;
        color: var(--vf-ink);
        font-size: 1rem;
        font-weight: 800;
    }

    .validation-factures .vf-card-head span {
        display: block;
        margin-top: 2px;
        color: var(--vf-muted);
        font-size: 0.78rem;
    }

    .validation-factures .vf-card-body {
        padding: 22px;
        border-radius: 0 0 18px 18px;
        background: var(--vf-canvas);
    }

    /* ---------- Deux modes de recherche ---------- */
    .validation-factures .vf-search-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        align-items: stretch;
        gap: 16px;
    }

    .validation-factures .vf-panel {
        display: flex;
        flex-direction: column;
        gap: 14px;
        padding: 18px;
        border: 1px solid var(--vf-line);
        border-radius: 13px;
        background: #ffffff;
        box-shadow: 0 5px 16px rgba(25, 28, 34, 0.045);
    }

    .validation-factures .vf-panel-head {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .validation-factures .vf-panel-icon {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border-radius: 9px;
        background: #fff2f2;
        color: var(--vf-red);
        font-size: 1.05rem;
    }

    .validation-factures .vf-panel--bon .vf-panel-icon {
        background: #eef0f3;
        color: var(--vf-ink);
    }

    .validation-factures .vf-panel-head strong {
        display: block;
        color: var(--vf-ink);
        font-size: 0.82rem;
        font-weight: 800;
    }

    .validation-factures .vf-panel-head small {
        display: block;
        color: var(--vf-muted);
        font-size: 0.72rem;
    }

    .validation-factures .vf-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 0;
    }

    .validation-factures .form-label {
        display: block;
        margin-bottom: 6px;
        color: #666d78;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .validation-factures .form-label .required { color: var(--vf-red); }

    .validation-factures .vf-input {
        height: 46px;
        border: 1px solid #dfe1e5;
        border-radius: 10px;
        background: #fafafb;
        color: var(--vf-red-dark);
        font-size: 0.95rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-align: center;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .validation-factures .vf-input::placeholder {
        color: #a7acb5;
        font-weight: 600;
        letter-spacing: 0;
    }

    .validation-factures .vf-input:focus {
        border-color: var(--vf-red);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.11);
    }

    .validation-factures .vf-btn {
        display: inline-flex;
        width: 100%;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 750;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .validation-factures .vf-btn:hover,
    .validation-factures .vf-btn:focus {
        color: #ffffff;
        transform: translateY(-1px);
        outline: none;
    }

    .validation-factures .vf-btn--primary { background: var(--vf-red); }

    .validation-factures .vf-btn--primary:hover,
    .validation-factures .vf-btn--primary:focus {
        background: var(--vf-red-dark);
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.22);
    }

    /* Recherche par bon : bouton secondaire à contour, le rouge plein reste pour l'action principale */
    .validation-factures .vf-btn--dark {
        border: 1px solid var(--vf-ink) !important;
        background: #ffffff !important;
        color: var(--vf-ink) !important;
    }

    .validation-factures .vf-btn--dark:hover,
    .validation-factures .vf-btn--dark:focus {
        background: #f6f7f8 !important;
        color: var(--vf-ink) !important;
        box-shadow: none;
    }

    .validation-factures .vf-btn:focus-visible {
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.25);
    }

    /* Séparateur « OU » */
    .validation-factures .vf-or {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #a7acb5;
    }

    .validation-factures .vf-or::before,
    .validation-factures .vf-or::after {
        width: 1px;
        flex: 1 1 auto;
        background: #d6d8dd;
        content: "";
    }

    .validation-factures .vf-or span {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border: 1px solid #d6d8dd;
        border-radius: 999px;
        background: #ffffff;
        color: var(--vf-muted);
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    /* ---------- Lien bordereau ---------- */
    .validation-factures #div_lien_imprime {
        margin-top: 16px;
    }

    .validation-factures .vf-print-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border: 1px solid #f0c5c7;
        border-radius: 12px;
        background: #fff6f6;
        color: var(--vf-red-dark);
        font-size: 0.8rem;
        font-weight: 700;
    }

    .validation-factures .vf-print-bar > span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .validation-factures .vf-print {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 999px;
        background: var(--vf-red);
        color: #ffffff;
        font-size: 0.76rem;
        font-weight: 750;
        text-decoration: none;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .validation-factures .vf-print:hover,
    .validation-factures .vf-print:focus {
        background: var(--vf-red-dark);
        color: #ffffff;
        transform: translateY(-1px);
    }

    /* ---------- Titre de section + zones de résultats ---------- */
    .validation-factures .section-title {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 10px;
        margin: 0 0 12px;
        color: var(--vf-ink);
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .validation-factures .section-title::before { width: 18px; height: 3px; border-radius: 2px; background: var(--vf-red); content: ""; }
    .validation-factures .section-title::after { flex: 1; height: 1px; background: #e5e7eb; content: ""; }

    .validation-factures .vf-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 38px 20px;
        border: 1px dashed #d6d8dd;
        border-radius: 14px;
        background: #ffffff;
        color: var(--vf-muted);
        text-align: center;
    }

    .validation-factures .vf-empty i {
        display: grid;
        width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 14px;
        background: #fff2f2;
        color: var(--vf-red);
        font-size: 1.5rem;
    }

    .validation-factures .vf-empty strong {
        color: var(--vf-ink);
        font-size: 0.9rem;
    }

    .validation-factures .vf-empty span { font-size: 0.78rem; }

    /* Habillage des tableaux renvoyés en AJAX */
    .validation-factures #div_retour .table,
    .validation-factures #div_retour_modification_bon .table {
        margin-bottom: 0;
        font-size: 0.8rem;
    }

    .validation-factures #div_retour .table thead th,
    .validation-factures #div_retour_modification_bon .table thead th {
        border-bottom: 3px solid #d71920 !important;
        background: #20232a !important;
        color: #ffffff !important;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        white-space: nowrap;
    }

    .validation-factures #div_retour .table tbody tr:hover > *,
    .validation-factures #div_retour_modification_bon .table tbody tr:hover > * {
        --bs-table-accent-bg: #fff3f3;
        background: #fff3f3;
    }

    .validation-factures .page-item.active .page-link,
    .validation-factures .dataTables_paginate .paginate_button.current {
        border-color: var(--vf-red) !important;
        background: var(--vf-red) !important;
        color: #ffffff !important;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .validation-factures .vf-search-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .validation-factures .vf-or {
            flex-direction: row;
        }

        .validation-factures .vf-or::before,
        .validation-factures .vf-or::after {
            width: auto;
            height: 1px;
        }
    }

    @media (max-width: 767.98px) {
        .validation-factures .vf-intro {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }

        .validation-factures .vf-card-head,
        .validation-factures .vf-card-body { padding: 14px; }

        .validation-factures .vf-panel { padding: 14px; }

        .validation-factures .vf-print { width: 100%; justify-content: center; }
    }

    /* ---------- Éléments hors de la page (toasts, modale) ---------- */
    .vf-sk .sk-wave-rect { background-color: #d71920 !important; }

    .vf-swal-btn {
        padding: 6px 16px !important;
        border: 0 !important;
        border-radius: 999px !important;
        background: #d71920 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .vf-swal-btn:hover { background: #a90f16 !important; }

    .vf-modal-title {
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

    .vf-modal-title i { color: #ff8e93; }

    .vf-modal-title strong { color: #ff9a9d; }
</style>

<div class="container-xxl flex-grow-1 container-p-y validation-factures">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'validation_factures',
        'titre' => 'Validation des factures',
        'sous_titre' => 'Retrouvez les factures d\'un règlement à valider, ou recherchez directement un bon.',
        'icone' => 'shield-check',
    ])

    <!-- Recherche -->
    <div class="vf-card">
        <div class="vf-card-head">
            <div class="vf-card-icon"><i class="ti ti-search"></i></div>
            <div>
                <h2>Rechercher un dossier</h2>
                <span>Choisissez l'un des deux modes de recherche.</span>
            </div>
        </div>
        <div class="vf-card-body">
            <div class="vf-search-grid">
                <!-- Par numéro de règlement -->
                <div class="vf-panel">
                    <div class="vf-panel-head">
                        <div class="vf-panel-icon"><i class="ti ti-receipt"></i></div>
                        <div>
                            <strong>Par numéro de règlement</strong>
                            <small>Affiche les factures à valider du règlement.</small>
                        </div>
                    </div>
                    <form class="vf-form" onsubmit="event.preventDefault(); recherche_factures_a_valider('');">
                        <div>
                            <label for="numregle" class="form-label">Numéro de règlement <span class="required">*</span></label>
                            <input autocomplete="off" maxlength="10" class="form-control vf-input" type="text" id="numregle" placeholder="Ex. 0000012345">
                        </div>
                        <div class="boutons">
                            <button id="id_rechercher_facture_a_valider_modif" type="submit" class="vf-btn vf-btn--primary">
                                <i class="ti ti-search"></i> Rechercher
                            </button>
                        </div>
                    </form>
                </div>

                <div class="vf-or"><span>OU</span></div>

                <!-- Par numéro de bon -->
                <div class="vf-panel vf-panel--bon">
                    <div class="vf-panel-head">
                        <div class="vf-panel-icon"><i class="ti ti-ticket"></i></div>
                        <div>
                            <strong>Par numéro de bon</strong>
                            <small>Ouvre le détail d'un bon précis.</small>
                        </div>
                    </div>
                    <form class="vf-form" onsubmit="event.preventDefault(); rechercher_bon_decompt();">
                        <div>
                            <label for="numbon_recherche" class="form-label">Numéro de bon <span class="required">*</span></label>
                            <input autocomplete="off" class="form-control vf-input" type="text" id="numbon_recherche" placeholder="Numéro du bon">
                        </div>
                        <div class="boutons">
                            <button id="id_rechercher_bon_a_modif_valid" type="submit" class="vf-btn vf-btn--primary">
                                <i class="ti ti-search"></i> Rechercher le bon
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lien bordereau -->
            <div id="div_lien_imprime">
                <div class="vf-print-bar">
                    <span><i class="ti ti-info-circle"></i> Le bordereau ne s'est pas affiché ?</span>
                    <a id="lien_imprime" onclick="rwt(this)" target="_blank" href="{{URL('imprimer_bordereau_reception')}}" data-wpurl="{{URL('imprimer_bordereau_reception')}}" class="vf-print">
                        <i class="ti ti-printer"></i> Afficher le bordereau
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats -->
    <div class="section-title">RÉSULTATS DE LA RECHERCHE</div>
    <div id="div_retour" class="col-12">
        <div class="vf-empty">
            <i class="ti ti-file-search"></i>
            <strong>Aucune recherche lancée</strong>
            <span>Saisissez un numéro de règlement ou un numéro de bon, puis lancez la recherche.</span>
        </div>
    </div>
    <div id="div_retour_modification_bon" class="col-12"></div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="action_recherche_factures_a_valider" value="{{('recherche_factures_a_valider')}}">
<input type="hidden" id="action_recherche_numbon_decompt" value="{{('recherche_numbon_decompt')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function() {
        $('#tablegif').DataTable();
    });
</script>

<script>
    $("#div_lien_imprime").hide();
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#div_retour_modification_bon').hide();
    $('#numregle').focus();

    // Règlement demandé depuis la caisse ou un dossier de remboursement : recherche lancée directement
    $(function () {
        if (!window.VF_NUMREGLE) { return; }
        $('#numregle').val(window.VF_NUMREGLE);
        window.VF_NUMREGLE = null;
        recherche_factures_a_valider('');
    });

    // ---------- Outils communs ----------
    function vf_toast(message) {
        Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: true,
            confirmButtonText: 'Compris',
            buttonsStyling: false,
            timer: 15000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#20232a',
            iconColor: '#d71920',
            customClass: {
                popup: 'shadow-lg rounded-4 p-3',
                title: 'fw-bold',
                confirmButton: 'vf-swal-btn'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        }).fire({
            icon: 'error',
            title: '<span style="font-size: 10pt; color: #20232a;">' + message + '</span>'
        });
    }

    function vf_erreur_serveur() {
        Swal.fire({
            position: 'top',
            icon: 'error',
            iconColor: '#d71920',
            title: '<span style="font-size: 13pt;">Erreur serveur, actualisez la page svp.</span>',
            showConfirmButton: true,
            buttonsStyling: false,
            customClass: { confirmButton: 'vf-swal-btn' },
            timer: 15000
        });
    }

    function vf_loader() {
        return '<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2000;">'
            + '<div class="sk-wave vf-sk">'
            + '<div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div>'
            + '<div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div>'
            + '</div></div>';
    }

    function vf_echappe(texte) {
        return $('<div>').text(texte).html();
    }

    // ---------- Recherche par numéro de règlement ----------
    function recherche_factures_a_valider()
    {
        var numregle = $("#numregle").val();

        if (numregle.replace(/\s+/g, '') == '') {
            $("#numregle").focus();
            vf_toast('Saisissez le numéro de règlement svp.');
            return;
        }

        $('#div_retour').show().html(vf_loader());
        $('#div_retour_modification_bon').hide(80);
        $(".boutons").hide(50);

        $.ajax({
            url: $("#action_recherche_factures_a_valider").val(),
            data: { 'numregle': numregle },
            type: 'post',
            success: function(response) {
                $('#div_retour').html(response);
                if ($("#status").val() == 'erreur') {
                    vf_toast($("#message").val());
                }
            },
            error: function() {
                $('#div_retour').html('');
                vf_erreur_serveur();
            },
            complete: function() {
                // Réaffiche les boutons même en cas d'erreur
                $(".boutons").show(50);
            }
        });
    }

    // ---------- Recherche par numéro de bon ----------
    function rechercher_bon_decompt()
    {
        var numbon_recherche = $("#numbon_recherche").val();

        if (numbon_recherche.replace(/\s+/g, '') == '') {
            $("#numbon_recherche").focus();
            vf_toast('Saisissez le numéro de bon svp.');
            return;
        }

        $('#div_retour_modification_bon').hide(80);
        $('#div_retour').hide(80);

        $("#titre_modal_historique").html(
            '<div class="vf-modal-title"><i class="ti ti-list"></i> RÉSULTAT DE RECHERCHE POUR : <strong>'
            + vf_echappe(numbon_recherche) + '</strong></div>'
        );
        $("#body_modal_historique").html(vf_loader());
        $("#btn_declenche_modal_universel_historique")[0].click();

        $.ajax({
            url: $("#action_recherche_numbon_decompt").val(),
            data: {
                'numbon_recherche': numbon_recherche,
                'option': 'numbon'
            },
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
            },
            error: function() {
                $("#body_modal_historique").html('');
                vf_erreur_serveur();
            }
        });
    }
</script>