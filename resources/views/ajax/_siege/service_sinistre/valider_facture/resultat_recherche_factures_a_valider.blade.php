<style>
    .vf-resultats {
        --vfr-red: #d71920;
        --vfr-red-dark: #a90f16;
        --vfr-ink: #20232a;
        --vfr-muted: #707783;
        --vfr-line: #e5e7eb;
        --vfr-surface: #ffffff;
        --vfr-canvas: #f3f4f6;
        --vfr-green: #16834f;
        color: var(--vfr-ink);
    }

    /* ---------- Carte ---------- */
    .vf-resultats .vfr-card {
        margin-bottom: 22px;
        border: 1px solid var(--vfr-line);
        border-radius: 18px;
        background: var(--vfr-surface);
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.08);
    }

    .vf-resultats .vfr-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 22px;
        border-radius: 18px 18px 0 0;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.24), transparent 42%),
            var(--vfr-ink);
        color: #ffffff;
    }

    .vf-resultats .vfr-head-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .vf-resultats .vfr-head-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 11px;
        background: rgba(215, 25, 32, 0.22);
        color: #ff8e93;
        font-size: 1.25rem;
    }

    .vf-resultats .vfr-head h2 {
        margin: 0;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .vf-resultats .vfr-head-title span {
        display: block;
        margin-top: 2px;
        color: #c2c6ce;
        font-size: 0.74rem;
    }

    .vf-resultats .vfr-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .vf-resultats .vfr-stat {
        display: flex;
        flex-direction: column;
        min-width: 110px;
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.055);
    }

    .vf-resultats .vfr-stat small {
        color: #a7acb5;
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .vf-resultats .vfr-stat strong {
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .vf-resultats .vfr-stat--amount strong { color: #ff9a9d; }
    .vf-resultats .vfr-stat--ok strong { color: #7fe0ad; }

    .vf-resultats .vfr-body {
        padding: 22px;
        border-radius: 0 0 18px 18px;
        background: var(--vfr-canvas);
    }

    .vf-resultats .vfr-panel {
        padding: 18px;
        border: 1px solid var(--vfr-line);
        border-radius: 13px;
        background: #ffffff;
        box-shadow: 0 5px 16px rgba(25, 28, 34, 0.045);
    }

    .vf-resultats .vfr-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 14px;
        padding: 10px 12px;
        border: 1px solid #f0c5c7;
        border-radius: 10px;
        background: #fff6f6;
        color: var(--vfr-red-dark);
        font-size: 0.78rem;
        font-weight: 700;
    }

    .vf-resultats .vfr-note i { font-size: 1.1rem; }

    /* ---------- Tableau ---------- */
    .vf-resultats .vfr-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--vfr-line);
        border-radius: 12px;
    }

    .vf-resultats .table {
        width: 100% !important;
        margin: 0 !important;
        font-size: 0.8rem;
    }

    .vf-resultats .table thead th {
        padding: 12px 14px;
        border-bottom: 0 !important;
        background: var(--vfr-ink);
        color: #ffffff !important;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        white-space: nowrap;
    }

    .vf-resultats .table tbody td {
        padding: 11px 14px;
        border-color: #eef0f2;
        color: #3a4049;
        vertical-align: middle;
        white-space: nowrap;
    }

    .vf-resultats .table-striped > tbody > tr:nth-of-type(odd) > * {
        --bs-table-accent-bg: #fafafb;
    }

    .vf-resultats .table tbody tr:hover > * {
        --bs-table-accent-bg: #fff3f3;
        background: #fff3f3;
    }

    .vf-resultats .vfr-presta {
        color: var(--vfr-ink);
        font-weight: 700;
    }

    .vf-resultats .vfr-ref {
        display: inline-block;
        padding: 4px 9px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: var(--vfr-red-dark);
        font-size: 0.76rem;
        font-weight: 800;
    }

    .vf-resultats .vfr-client {
        color: #3a4049;
        font-weight: 600;
    }

    .vf-resultats .vfr-amount {
        color: var(--vfr-red);
        font-weight: 800;
        text-align: right;
    }

    .vf-resultats .vfr-period {
        color: var(--vfr-muted);
        font-weight: 600;
    }

    .vf-resultats .vfr-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 750;
    }

    .vf-resultats .vfr-status--ok {
        border: 1px solid #bfe5d0;
        background: #eefaf3;
        color: var(--vfr-green);
    }

    .vf-resultats .vfr-status--wait {
        border: 1px solid #f0c5c7;
        background: #fff2f2;
        color: var(--vfr-red-dark);
    }

    /* Boutons d'action dans le tableau */
    .vf-resultats .vfr-actions {
        display: inline-flex;
        gap: 6px;
    }

    .vf-resultats .vfr-icon-btn {
        display: inline-grid;
        width: 34px;
        height: 34px;
        place-items: center;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 1rem;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    .vf-resultats .vfr-icon-btn:hover,
    .vf-resultats .vfr-icon-btn:focus {
        transform: translateY(-1px);
        outline: none;
    }

    /* Bouton œil : action principale de la ligne, rouge et légèrement agrandi */
    .vf-resultats .vfr-icon-btn--view {
        position: relative;
        width: 40px;
        height: 40px;
        border: 1px solid var(--vfr-red);
        border-radius: 10px;
        background: var(--vfr-red);
        box-shadow: 0 6px 14px rgba(215, 25, 32, 0.28);
        color: #ffffff;
    }

    .vf-resultats .vfr-icon-btn--view i {
        font-size: 1.35rem;
    }

    /* Survol : dégradé noir-rouge du bandeau */
    .vf-resultats .vfr-icon-btn--view:hover,
    .vf-resultats .vfr-icon-btn--view:focus {
        border-color: var(--vfr-red-dark);
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.75), transparent 70%),
            var(--vfr-ink);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(32, 35, 42, 0.3), 0 0 0 3px rgba(215, 25, 32, 0.15);
    }

    /* Facture encore à valider : halo rouge qui pulse doucement pour attirer l'œil */
    .vf-resultats .vfr-icon-btn--todo::after {
        position: absolute;
        inset: -4px;
        border: 2px solid rgba(215, 25, 32, 0.55);
        border-radius: 13px;
        content: "";
        pointer-events: none;
        animation: vfr-halo 1.8s ease-out infinite;
    }

    @keyframes vfr-halo {
        0%   { opacity: 0.9; transform: scale(0.96); }
        100% { opacity: 0;   transform: scale(1.12); }
    }

    @media (prefers-reduced-motion: reduce) {
        .vf-resultats .vfr-icon-btn--todo::after { animation: none; opacity: 0.6; }
    }

    .vf-resultats .vfr-icon-btn--cut {
        /* Même taille que le bouton « œil » */
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #fff2f2;
        color: var(--vfr-red);
    }

    .vf-resultats .vfr-icon-btn--cut i {
        font-size: 1.35rem;
    }

    .vf-resultats .vfr-icon-btn--cut:hover,
    .vf-resultats .vfr-icon-btn--cut:focus {
        background: var(--vfr-red);
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(215, 25, 32, 0.22);
    }

    /* ---------- DataTables ---------- */
    .vf-resultats .dataTables_wrapper .row:first-child,
    .vf-resultats .dataTables_wrapper .row:last-child {
        margin: 0;
        padding: 10px 4px;
    }

    .vf-resultats .dataTables_wrapper .dataTables_filter input,
    .vf-resultats .dataTables_wrapper .dataTables_length select {
        border: 1px solid #dfe1e5;
        border-radius: 8px;
        font-size: 0.78rem;
    }

    .vf-resultats .dataTables_wrapper .dataTables_filter input:focus,
    .vf-resultats .dataTables_wrapper .dataTables_length select:focus {
        border-color: var(--vfr-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
        outline: none;
    }

    .vf-resultats .dataTables_wrapper .dataTables_info {
        color: var(--vfr-muted);
        font-size: 0.75rem;
    }

    .vf-resultats .page-item.active .page-link,
    .vf-resultats .dataTables_paginate .paginate_button.current {
        border-color: var(--vfr-red) !important;
        background: var(--vfr-red) !important;
        color: #ffffff !important;
    }

    /* ---------- État vide ---------- */
    .vf-resultats .vfr-empty-head {
        display: flex;
        justify-content: flex-end;
        padding: 0 0 8px;
        border: 0;
    }

    .vf-resultats .vfr-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 38px 20px;
        border: 1px dashed #d6d8dd;
        border-radius: 14px;
        background: #ffffff;
        color: var(--vfr-muted);
        text-align: center;
    }

    .vf-resultats .vfr-empty i {
        display: grid;
        width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 14px;
        background: #fff2f2;
        color: var(--vfr-red);
        font-size: 1.5rem;
    }

    .vf-resultats .vfr-empty strong {
        color: var(--vfr-ink);
        font-size: 0.9rem;
    }

    .vf-resultats .vfr-empty span { font-size: 0.78rem; }

    /* ---------- Responsive ---------- */
    @media (max-width: 767.98px) {
        .vf-resultats .vfr-head,
        .vf-resultats .vfr-body { padding: 14px; }

        .vf-resultats .vfr-panel { padding: 12px; }

        .vf-resultats .vfr-stats { width: 100%; }

        .vf-resultats .vfr-stat { flex: 1 1 0; }
    }

    /* ---------- Boutons SweetAlert (hors de la page) ---------- */
    .vfr-swal-confirm,
    .vfr-swal-cancel {
        margin: 0 4px !important;
        padding: 8px 18px !important;
        border: 0 !important;
        border-radius: 10px !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
    }

    .vfr-swal-confirm {
        background: #d71920 !important;
        color: #ffffff !important;
    }

    .vfr-swal-confirm:hover { background: #a90f16 !important; }

    .vfr-swal-cancel {
        background: #f1f2f4 !important;
        color: #20232a !important;
    }

    .vfr-swal-cancel:hover { background: #e2e4e8 !important; }
</style>

<div class="vf-resultats">
@if(count($donnees) > 0)
    <?php
        $collection_donnees = collect($donnees);
        $total_depot = $collection_donnees->sum(function ($s) { return (float) ($s->montdepot ?? 0); });
        $nb_validees = $collection_donnees->where('valide', 1)->count();
        $acces_detachement = in_array(session()->get('userdata')['user_acces'] ?? null, [4, 1]);
    ?>
    <div class="vfr-card">
        <!-- En-tête -->
        <div class="vfr-head">
            <div class="vfr-head-title">
                <div class="vfr-head-icon"><i class="ti ti-file-check"></i></div>
                <div>
                    <h2>Factures à valider</h2>
                    <span>Liste des factures rattachées à ce numéro de règlement</span>
                </div>
            </div>
            <div class="vfr-stats">
                <div class="vfr-stat">
                    <small>FACTURES</small>
                    <strong>{{ count($donnees) }}</strong>
                </div>
                <div class="vfr-stat vfr-stat--ok">
                    <small>VALIDÉES</small>
                    <strong>{{ $nb_validees }} / {{ count($donnees) }}</strong>
                </div>
                <div class="vfr-stat vfr-stat--amount">
                    <small>MONTANT TOTAL</small>
                    <strong>{{ number_format($total_depot, 0, ',', '.') }} F.CFA</strong>
                </div>
            </div>
        </div>

        <div class="vfr-body">
            <div class="vfr-panel">
                <div class="vfr-note">
                    <i class="ti ti-eye"></i>
                    <span>Cliquez sur l'<strong>œil rouge</strong> pour afficher les bons saisis sur une facture.</span>
                </div>
                <div class="vfr-table-wrap">
                    <table id="tableau" class="table table-striped">
                        <thead>
                            <tr>
                                <th>ACTIONS</th>
                                <th>PRESTATAIRE</th>
                                <th>N° SINISTRE</th>
                                <th>SOCIÉTÉ / GROUPE</th>
                                <th class="text-end">MONTANT</th>
                                <th>PÉRIODE</th>
                                <th>STATUT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donnees as $sinistre)
                            <tr>
                                <td>
                                    <div class="vfr-actions">
                                        <button onclick="fin_de_saisie_des_bons_du_sinistre('validation', '{{$sinistre->numrecep}}', '{{$sinistre->valide}}', '{{$sinistre->montdepot}}');" title="Voir les bons saisis sur la facture" aria-label="Voir les bons saisis sur la facture" type="button" class="vfr-icon-btn vfr-icon-btn--view @if($sinistre->valide != 1) vfr-icon-btn--todo @endif">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                        @if($acces_detachement && $sinistre->valide != 1)
                                        <button onclick="detacher_facture('{{$sinistre->numrecep}}');" title="Détacher la facture" type="button" class="vfr-icon-btn vfr-icon-btn--cut">
                                            <i class="ti ti-scissors"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                                <td><span class="vfr-presta">{{$sinistre->nompresta}}</span></td>
                                <td><span class="vfr-ref">{{$sinistre->numrecep}}</span></td>
                                <td><span class="vfr-client">{{$sinistre->nomcli}}</span></td>
                                <td class="vfr-amount" data-order="{{ (float) ($sinistre->montdepot ?? 0) }}">
                                    {{number_format($sinistre->montdepot ?? 0, 0, ',', '.')}} F.CFA
                                    @if(!empty($sinistre->id_facture) && $sinistre->valide == 1 && $sinistre->montant_liquide !== null)
                                        <br><small class="text-muted">Liquidé {{ number_format((float) $sinistre->montant_liquide, 0, ',', '.') }}
                                        @if((float) $sinistre->montant_rejete > 0) · rejeté {{ number_format((float) $sinistre->montant_rejete, 0, ',', '.') }} @endif</small>
                                    @endif
                                </td>
                                <td><span class="vfr-period">{{libelle_periode($sinistre->periodconso)}}</span></td>
                                <td>
                                    @if($sinistre->valide == 1)
                                    <span class="vfr-status vfr-status--ok"><i class="ti ti-circle-check"></i> Validée</span>
                                    @elseif(!empty($sinistre->id_facture) && $sinistre->traite != 1)
                                    {{-- Facture du portail pas encore réceptionnée : la validation sera refusée --}}
                                    <span class="vfr-status vfr-status--wait"><i class="ti ti-inbox"></i> {{ ($sinistre->statut ?? '') === 'pieces_manquantes' ? 'Pièces manquantes' : 'À réceptionner' }}</span>
                                    @else
                                    <span class="vfr-status vfr-status--wait"><i class="ti ti-clock"></i> À valider</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="offcanvas-header vfr-empty-head">
        <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="vfr-empty">
        <i class="ti ti-file-off"></i>
        <strong>Aucune correspondance trouvée</strong>
        <span>Aucune facture n'est rattachée à ce numéro de règlement.</span>
    </div>
@endif
</div>

<input type="hidden" id="numregle" value="{{$numregle ?? ''}}">
<input type="hidden" id="typefact" value="{{$typefact ?? ''}}">
<input type="hidden" id="codpresta" value="{{$codpresta ?? ''}}">
<input type="hidden" id="action_detachement_facture" value="{{('detachement_facture')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#datedep').focus();

    $(document).ready(function() {
        $('#tableau').DataTable({
            order: [],
            columnDefs: [{ targets: 0, orderable: false, searchable: false }],
            language: {
                search: "Rechercher :",
                lengthMenu: "Afficher _MENU_ lignes",
                info: "_START_ à _END_ sur _TOTAL_ factures",
                infoEmpty: "Aucune facture",
                infoFiltered: "(filtré sur _MAX_ au total)",
                zeroRecords: "Aucune facture ne correspond à la recherche",
                emptyTable: "Aucune facture",
                paginate: { first: "Premier", last: "Dernier", next: "Suivant", previous: "Précédent" }
            }
        });
    });

    function vfr_toast(icon, message, avecBouton) {
        Swal.mixin({
            toast: true,
            position: 'center',
            showConfirmButton: !!avecBouton,
            confirmButtonText: 'Compris',
            buttonsStyling: false,
            customClass: { confirmButton: 'vfr-swal-confirm' },
            timer: 30000,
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

    function detacher_facture(numrecep) {
        Swal.fire({
            title: 'Détacher la facture ?',
            html: "Un nouveau numéro de règlement sera généré et la facture <strong>" + numrecep + "</strong> y sera rattachée.<br>Voulez-vous vraiment continuer ?",
            icon: 'warning',
            iconColor: '#d71920',
            showCancelButton: true,
            confirmButtonText: '<i class="ti ti-scissors"></i> Oui, détacher',
            cancelButtonText: 'Non, annuler',
            reverseButtons: true,
            focusCancel: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'vfr-swal-confirm',
                cancelButton: 'vfr-swal-cancel'
            }
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            vfr_toast('info', 'Détachement de <strong>' + numrecep + '</strong> en cours. Veuillez patienter svp...', false);

            $.ajax({
                url: $("#action_detachement_facture").val(),
                data: { 'numrecep': numrecep },
                type: 'post',
                success: function(response) {
                    $("#retour_detachement").html(response);
                    vfr_toast('success', 'Détachement effectué avec succès.', true);
                    recherche_factures_a_valider();
                },
                error: function() {
                    Swal.fire({
                        position: 'top',
                        icon: 'error',
                        iconColor: '#d71920',
                        title: '<span style="font-size: 13pt;">Erreur serveur, actualisez la page svp.</span>',
                        showConfirmButton: true,
                        buttonsStyling: false,
                        customClass: { confirmButton: 'vfr-swal-confirm' },
                        timer: 15000
                    });
                }
            });
        });
    }
</script>