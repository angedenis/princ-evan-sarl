<style>
    .search-results-container {
        background: #667eea;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }

    .results-header {
        color: white;
        margin-bottom: 1.5rem;
    }

    .results-header h5 {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .results-count {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0;
    }

    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-custom {
        margin-bottom: 0;
    }

    .table-custom thead {
        background: #667eea;
        color: white;
    }

    .table-custom thead th {
        border: none;
        font-weight: 600;
        padding: 1rem;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: white;
    }

    .table-custom tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }

    .table-custom tbody tr:hover {
        background-color: #f8f9ff;
        transform: scale(1.01);
    }

    .table-custom tbody td {
        padding: 1.2rem;
        vertical-align: middle;
    }

    .reglement-numero {
        font-weight: 600;
        color: #667eea;
        font-size: 0.95rem;
    }

    .presta-name {
        color: #333;
        font-weight: 500;
    }

    .periode-badge {
        display: inline-block;
        background: #667eea;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .montant-display {
        font-weight: 700;
        color: #28a745;
        font-size: 1.1rem;
    }

    .btn-view {
        background: #667eea;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.5);
        color: white;
    }

    .btn-view i {
        font-size: 1.2rem;
    }

    .no-results {
        text-align: center;
        padding: 3rem;
        color: #999;
    }

    .no-results i {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #ddd;
    }

    @media (max-width: 768px) {
        .search-results-container {
            padding: 1.5rem;
        }

        .table-custom thead th:nth-child(3),
        .table-custom tbody td:nth-child(3) {
            display: none;
        }

        .table-custom {
            font-size: 0.9rem;
        }
    }
</style>

@if(count($resultat) > 0)
    <div class="table-container">
        <div class="table-responsive">
            <table id="tableau_bons_saisis" class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 60px; color:#fff;">Action</th>
                        <th style="color:#fff;">Numéro de règlement</th>
                        <th style="color:#fff;">Prestataire</th>
                        <th style="color:#fff;">Période</th>
                        <th class="text-end" style="color:#fff;">Montant du sinistre</th>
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
