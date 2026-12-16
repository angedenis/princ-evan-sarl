<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Etat des prestataires du réseau</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <style>
        body { background:#f5f7fb; }
        .container-report { max-width: 1200px; margin: 30px auto; }
        .brand-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
        .brand-title { font-weight:700; color:#073460; }
        .waterline { border-top:4px solid #58b8e5; margin:10px 0 20px 0; }
        .card { box-shadow: 0 6px 18px rgba(7,52,96,0.q12); border-radius:8px; }
        thead th { position: sticky; top: 0; z-index: 2; }
        .bg-label-primary { background: #e7f0ff; color: #0d6efd; }
        @media print {
            body { background:white; }
            .no-print { display:none !important; }
            .container-report { max-width:100%; margin:0; }
            .card { box-shadow: none !important; border: none !important; }
            .card-header { border: none !important; }
            table { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="container-report">
        <div class="brand-header">
            <div>
                <div class="brand-title">
                    <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo" style="width: 130px; height: 50px; border-radius: 5px;">
                </div>
                {{-- <small class="text-muted">Abidjan, le {{ date('d/m/Y') }}</small> --}}
            </div>
            <div class="no-print">
                <button type="button" class="btn btn-primary" onclick="window.print();">
                    <i class="ti ti-printer"></i> Imprimer
                </button>
            </div>
        </div>
        <div class="waterline"></div>

        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; background: white;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: #f7fbff; border-bottom: 4px solid #58b8e5;">
                <div>
                    <h5 class="mb-0" style="letter-spacing: .5px; text-transform: uppercase; color:#073460;">Etat des prestataires par produit pour le {{ $type_reseau === 'dedie' ? 'réseau dédié' : 'réseau non dédié' }}</h5>
                    <small class="text-muted">Récapitulatif des prestataires selon le type de réseau et les produits sélectionnés</small><br>
                    <small class="text-muted">Client : <b>{{ optional($client)->nomcli }}</b></small>
                </div>
                <div>
                    <span class="badge bg-info" style="font-size: 0.9rem;">{{ $type_reseau === 'dedie' ? 'Réseau dédié' : 'Réseau non dédié' }}</span>
                    @php
                        $totalPrestataires = 0;
                        if (!empty($groupes)) {
                            foreach ($groupes as $g) {
                                $totalPrestataires += (is_countable($g['prestataires']) ? count($g['prestataires']) : 0);
                            }
                        }
                    @endphp
                    <span class="badge bg-primary" style="font-size: 0.9rem;">{{ $totalPrestataires }} prestataire(s)</span>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3" style="border:1px solid #58b8e5; border-left:5px solid #58b8e5; padding:8px; border-radius:4px; background:#f9fcff;">
                    <strong style="color:#073460;">Produits sélectionnés:</strong>
                    @if(!empty($produits))
                        <span class="badge bg-secondary">{{ implode(', ', $produits) }}</span>
                    @else
                        <span class="text-muted">Aucun</span>
                    @endif
                </div>

                @forelse($groupes as $g)
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-2" style="border:1px solid #58b8e5; border-left:6px solid #58b8e5; padding:8px; border-radius:4px; background:#eef7fd;">
                        <h6 class="mb-0">
                            <span class="badge bg-dark">{{ $g['codprod'] }}</span>
                            <span class="text-muted">{{ $g['libprod'] }}</span>
                        </h6>
                        <div>
                            <span class="badge bg-label-primary" style="font-size: 0.85rem;">{{ is_countable($g['prestataires']) ? count($g['prestataires']) : 0 }} prestataire(s)</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped tableau-produit" style="width:100%; border:2px solid #1c7fbf; border-radius:6px; background: white;">
                            <thead class="table-dark" style="background: #58b8e5 !important; color: white;">
                                <tr>
                                    <th style="width:140px;">Code</th>
                                    <th>Prestataire</th>
                                    <th>Niveau</th>
                                    <th style="width:120px;">Téléphone</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($g['prestataires'] as $p)
                                <tr>
                                    <td><strong>{{ $p->codpresta }}</strong></td>
                                    <td>{{ $p->nompresta }}</td>
                                    <td>{{ $p->libniv }}</td>
                                    <td>{{ $p->tel }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Aucun prestataire pour ce produit</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr style="font-weight:bold; background:#f0f6fb;">
                                    <td colspan="2" class="text-end">Total prestataires du produit :</td>
                                    <td>{{ is_countable($g['prestataires']) ? count($g['prestataires']) : 0 }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                @empty
                    <div class="alert alert-info">Aucun résultat à afficher.</div>
                @endforelse

                @php $totalPrestataires = 0; if(!empty($groupes)){ foreach($groupes as $g){ $totalPrestataires += (is_countable($g['prestataires']) ? count($g['prestataires']) : 0); } } @endphp
                <div class="mt-3" style="border:2px solid #1c7fbf; border-radius:6px; background:#f7fbff; padding:10px;">
                    <strong style="color:#073460;">Total général des prestataires :</strong>
                    <span class="badge bg-primary">{{ $totalPrestataires }}</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script>
        $(function(){
            $('.tableau-produit').each(function(){
                var $table = $(this);
                var hasColspan = $table.find('tbody td[colspan]').length > 0;
                var hasRows = $table.find('tbody tr').length > 0;
                if (hasColspan || !hasRows) { return; }
                
            });
        });
    </script>
</body>
</html>

