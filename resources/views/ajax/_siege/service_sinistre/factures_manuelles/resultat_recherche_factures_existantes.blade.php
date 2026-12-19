<style>
    /* Résultats « Retrouver une facture » : design noir et rouge de la réception */
    .table-container { overflow: hidden; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; }
    .table-custom { margin-bottom: 0; font-size: .8rem; }
    .table-custom thead th {
        padding: 11px 12px; border: 0; background: #20232a; color: #fff;
        font-size: .68rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap;
    }
    .table-custom tbody td { padding: 10px 12px; border-top: 1px solid #eef0f2; vertical-align: middle; }
    .table-custom tbody tr:hover { background: #fff6f6; }
    .reglement-numero {
        display: inline-block; padding: 3px 8px; border: 1px solid #f0c5c7; border-radius: 6px;
        background: #fff2f2; color: #a90f16; font-weight: 800; letter-spacing: .04em;
    }
    .presta-name { color: #3a4049; font-weight: 600; }
    .periode-badge { display: inline-flex; padding: 2px 8px; border-radius: 999px; background: #eef0f2; color: #4b525d; font-size: .72rem; font-weight: 750; }
    .montant-display { color: #12805c; font-weight: 800; font-variant-numeric: tabular-nums; }
    .btn-view {
        display: inline-grid; width: 34px; height: 34px; place-items: center; padding: 0; border: 0; border-radius: 9px;
        background: #fff2f2; color: #a90f16;
    }
    .btn-view:hover { background: #d71920; color: #fff; }
    .no-results { padding: 38px 20px; color: #707783; text-align: center; }
    .no-results i { display: inline-grid; width: 52px; height: 52px; place-items: center; margin-bottom: 8px; border-radius: 14px; background: #fff2f2; color: #d71920; font-size: 1.5rem; }
    @media (max-width: 768px) {
        .table-custom thead th:nth-child(3), .table-custom tbody td:nth-child(3) { display: none; }
    }
</style>

@if(count($resultat) > 0)
    <div class="table-container">
        <div class="table-responsive">
            <table id="tableau_bons_saisis" class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 60px;"></th>
                        <th>N° de règlement</th>
                        <th>Prestataire</th>
                        <th>Période</th>
                        <th class="text-end">Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resultat as $value)
                        @php
                            $mont = ($value->typfact == 4) ? $value->montantsin : $value->montdepot;
                        @endphp
                        <tr>
                            <td>
                                <a
                                    title="Visualiser la facture"
                                    target="_blank"
                                    href="{{ URL('visuliser_resultat_recherche_facture/'.$value->numregle) }}"
                                    class="btn btn-view"
                                    data-bs-toggle="tooltip"
                                >
                                    <i class="tf-icons ti ti-eye"></i>
                                </a>
                            </td>
                            <td>
                                <span class="reglement-numero">{{ $value->numregle }}</span>
                            </td>
                            <td>
                                <span class="presta-name">{{ $value->nompresta }}</span>
                            </td>
                            <td>
                                <span class="periode-badge">{{ libelle_periode($value->periodconso) }}</span>
                            </td>
                            <td class="text-end">
                                <span class="montant-display">{{ number_format($mont, 0, ',', '.') }} F.CFA</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="table-container">
        <div class="no-results">
            <i class="tf-icons ti ti-search"></i>
            <p><strong>Aucune correspondance trouvée</strong></p>
            <small class="text-muted">Essayez avec d'autres critères de recherche</small>
        </div>
    </div>
@endif

<script>
    $(document).ready(function() {
        // Vérifier si DataTable est déjà initialisé
        if ($.fn.DataTable.isDataTable('#tableau_bons_saisis')) {
            $('#tableau_bons_saisis').DataTable().destroy();
        }

        $('#tableau_bons_saisis').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
            },
            pageLength: 10,
            responsive: true,
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            columnDefs: [
                { orderable: false, targets: 0 }
            ]
        });

        // Initialiser les tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
