<style>
    .vbd-bons {
        --vbd-red: #d71920;
        --vbd-red-dark: #a90f16;
        --vbd-ink: #20232a;
        --vbd-muted: #707783;
        --vbd-line: #e5e7eb;
        color: var(--vbd-ink);
    }

    /* ---------- Carte ---------- */
    .vbd-bons .vbd-card {
        overflow: hidden;
        border: 1px solid var(--vbd-line);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 12px 30px rgba(25, 28, 34, 0.08);
    }
     
    .vbd-bons .vbd-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.24), transparent 42%),
            var(--vbd-ink);
        color: #ffffff;
    }

    .vbd-bons .vbd-head-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .vbd-bons .vbd-head-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 11px;
        background: rgba(215, 25, 32, 0.22);
        color: #ff8e93;
        font-size: 1.2rem;
    }

    .vbd-bons .vbd-head h2 {
        margin: 0;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 800;
    }

    .vbd-bons .vbd-head-title span {
        display: block;
        margin-top: 2px;
        color: #c2c6ce;
        font-size: 0.72rem;
    }

    .vbd-bons .vbd-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .vbd-bons .vbd-stat {
        display: flex;
        flex-direction: column;
        min-width: 110px;
        padding: 7px 12px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.055);
    }

    .vbd-bons .vbd-stat small {
        color: #a7acb5;
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .vbd-bons .vbd-stat strong {
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .vbd-bons .vbd-stat--remb {
        border-color: var(--vbd-red);
        background: var(--vbd-red);
    }

    .vbd-bons .vbd-stat--remb small { color: #ffe1e2; }

    .vbd-bons .vbd-body {
        padding: 18px;
        background: #f3f4f6;
    }

    .vbd-bons .vbd-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--vbd-line);
        border-radius: 12px;
        background: #ffffff;
    }

    /* ---------- Tableau ---------- */
    .vbd-bons .table {
        width: 100% !important;
        margin: 0 !important;
        font-size: 0.8rem;
    }

    .vbd-bons .table thead th {
        padding: 12px 14px;
        border-bottom: 0 !important;
        background: var(--vbd-ink);
        color: #ffffff !important;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .vbd-bons .table tbody td {
        padding: 10px 14px;
        border-color: #eef0f2;
        color: #3a4049;
        vertical-align: middle;
        white-space: nowrap;
    }

    .vbd-bons .table tbody tr:hover > * {
        --bs-table-accent-bg: #fff3f3;
        background: #fff3f3;
    }

    .vbd-bons .table tfoot td {
        padding: 11px 14px;
        border-top: 2px solid var(--vbd-red);
        background: #fff2f2;
        color: var(--vbd-red-dark);
        font-weight: 800;
        white-space: nowrap;
    }

    .vbd-bons .text-end { text-align: right !important; }

    .vbd-bons .vbd-numbon {
        display: inline-block;
        padding: 4px 9px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: var(--vbd-red-dark);
        font-size: 0.78rem;
        font-weight: 800;
    }

    .vbd-bons .vbd-matricule {
        color: var(--vbd-ink);
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .vbd-bons .vbd-montant { color: var(--vbd-ink); font-weight: 700; }
    .vbd-bons .vbd-exclu   { color: var(--vbd-muted); font-weight: 700; }
    .vbd-bons .vbd-exclu--actif { color: #b45309; }
    .vbd-bons .vbd-remb    { color: var(--vbd-red); font-size: 0.88rem; font-weight: 800; }

    /* Bouton modifier */
    .vbd-bons .vbd-edit-btn {
        display: inline-grid;
        width: 36px;
        height: 36px;
        place-items: center;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 9px;
        background: #fdecec;
        color: var(--vbd-red);
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    .vbd-bons .vbd-edit-btn:hover,
    .vbd-bons .vbd-edit-btn:focus {
        border-color: var(--vbd-red);
        background: var(--vbd-red);
        box-shadow: 0 6px 14px rgba(215, 25, 32, 0.25);
        color: #ffffff;
        outline: none;
        transform: translateY(-1px);
    }

    /* ---------- DataTables ---------- */
    .vbd-bons .dataTables_wrapper .row:first-child,
    .vbd-bons .dataTables_wrapper .row:last-child {
        margin: 0;
        padding: 10px 4px;
    }

    .vbd-bons .dataTables_wrapper .dataTables_filter input,
    .vbd-bons .dataTables_wrapper .dataTables_length select {
        border: 1px solid #dfe1e5;
        border-radius: 8px;
        font-size: 0.78rem;
    }

    .vbd-bons .dataTables_wrapper .dataTables_filter input:focus,
    .vbd-bons .dataTables_wrapper .dataTables_length select:focus {
        border-color: var(--vbd-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
        outline: none;
    }

    .vbd-bons .dataTables_wrapper .dataTables_info {
        color: var(--vbd-muted);
        font-size: 0.75rem;
    }

    .vbd-bons .page-item.active .page-link,
    .vbd-bons .dataTables_paginate .paginate_button.current {
        border-color: var(--vbd-red) !important;
        background: var(--vbd-red) !important;
        color: #ffffff !important;
    }

    /* ---------- État vide ---------- */
    .vbd-bons .vbd-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 36px 20px;
        border: 1px dashed #d6d8dd;
        border-radius: 14px;
        background: #ffffff;
        color: var(--vbd-muted);
        text-align: center;
    }

    .vbd-bons .vbd-empty i {
        display: grid;
        width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 14px;
        background: #fff2f2;
        color: var(--vbd-red);
        font-size: 1.5rem;
    }

    .vbd-bons .vbd-empty strong {
        color: var(--vbd-ink);
        font-size: 0.9rem;
    }

    .vbd-bons .vbd-empty span { font-size: 0.78rem; }

    @media (max-width: 767.98px) {
        .vbd-bons .vbd-head,
        .vbd-bons .vbd-body { padding: 12px; }
        .vbd-bons .vbd-stats { width: 100%; }
        .vbd-bons .vbd-stat { flex: 1 1 0; }
    }
</style>

@php
    $bons = collect($resultat ?? []);
    $total_soins = $bons->sum(fn ($b) => (float) ($b->montsoin ?? 0));
    $total_exclu = $bons->sum(fn ($b) => (float) ($b->montexcl ?? 0));
    $total_remb  = $bons->sum(fn ($b) => (float) ($b->montremb ?? 0));
    $f = fn ($montant) => number_format((float) ($montant ?? 0), 0, ',', '.');
@endphp

<div class="vbd-bons">
@if($bons->isNotEmpty())
    <div class="vbd-card div_a_cacher_apres_validation">
        <div class="vbd-head">
            <div class="vbd-head-title">
                <div class="vbd-head-icon"><i class="ti ti-list-details"></i></div>
                <div>
                    <h2>Bons saisis sur la facture</h2>
                    <span>{{ $bons->count() }} bon{{ $bons->count() > 1 ? 's' : '' }} · cliquez sur le crayon pour modifier un bon</span>
                </div>
            </div>
            <div class="vbd-stats">
                <div class="vbd-stat">
                    <small>SOINS</small>
                    <strong>{{ $f($total_soins) }} F.CFA</strong>
                </div>
                <div class="vbd-stat">
                    <small>EXCLU</small>
                    <strong>{{ $f($total_exclu) }} F.CFA</strong>
                </div>
                <div class="vbd-stat vbd-stat--remb">
                    <small>REMBOURSÉ</small>
                    <strong>{{ $f($total_remb) }} F.CFA</strong>
                </div>
            </div>
        </div>

        <div class="vbd-body">
            <div class="vbd-table-wrap">
                <table id="tableau_resultat_recherche_bon" class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>N° de bon</th>
                            <th>Matricule</th>
                            <th class="text-end">Montant des soins</th>
                            <th class="text-end">Montant exclu</th>
                            <th class="text-end">Montant remboursé</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bons as $value)
                        <tr>
                            <td>
                                {{-- Même appel qu'avant : la ligne complète est passée au formulaire de modification --}}
                                <button type="button" class="vbd-edit-btn"
                                        title="Modifier le bon {{ $value->numbon }}" aria-label="Modifier le bon {{ $value->numbon }}"
                                        onclick="modifier_le_bon_decompt({{ json_encode((array) $value) }});">
                                    <i class="ti ti-edit"></i>
                                </button>
                            </td>
                            <td><span class="vbd-numbon">{{ $value->numbon }}</span></td>
                            <td><span class="vbd-matricule">{{ $value->matricule }}</span></td>
                            <td class="text-end" data-order="{{ (float) ($value->montsoin ?? 0) }}">
                                <span class="vbd-montant">{{ $f($value->montsoin) }} F.CFA</span>
                            </td>
                            <td class="text-end" data-order="{{ (float) ($value->montexcl ?? 0) }}">
                                <span class="vbd-exclu {{ (float) ($value->montexcl ?? 0) > 0 ? 'vbd-exclu--actif' : '' }}">{{ $f($value->montexcl) }} F.CFA</span>
                            </td>
                            <td class="text-end" data-order="{{ (float) ($value->montremb ?? 0) }}">
                                <span class="vbd-remb">{{ $f($value->montremb) }} F.CFA</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total · {{ $bons->count() }} bon{{ $bons->count() > 1 ? 's' : '' }}</td>
                            <td class="text-end">{{ $f($total_soins) }} F.CFA</td>
                            <td class="text-end">{{ $f($total_exclu) }} F.CFA</td>
                            <td class="text-end">{{ $f($total_remb) }} F.CFA</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="vbd-empty">
        <i class="ti ti-file-off"></i>
        <strong>Aucun bon trouvé</strong>
        <span>Aucun bon n'a été saisi sur cette facture.</span>
    </div>
@endif
</div>

<input type="hidden" id="action_modifier_le_bon_decompt" value="{{ 'modifier_le_bon_decompt' }}">
<input type="hidden" id="option" value="numbon">

<script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#tableau_resultat_recherche_bon')) {
            $('#tableau_resultat_recherche_bon').DataTable().destroy();
        }
        $('#tableau_resultat_recherche_bon').DataTable({
            order: [],
            columnDefs: [{ targets: 0, orderable: false, searchable: false }],
            language: {
                search: 'Rechercher :',
                lengthMenu: 'Afficher _MENU_ bons',
                info: '_START_ à _END_ sur _TOTAL_ bons',
                infoEmpty: 'Aucun bon',
                infoFiltered: '(filtré sur _MAX_ au total)',
                zeroRecords: 'Aucun bon ne correspond à la recherche',
                emptyTable: 'Aucun bon',
                paginate: { first: 'Premier', last: 'Dernier', next: 'Suivant', previous: 'Précédent' }
            }
        });
    });
</script>