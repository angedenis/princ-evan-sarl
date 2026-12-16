<!DOCTYPE html>
<html>
<head>
    <title>Nombre de bénéficiaires par filiation par produit</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ $bandeau ?? 'Nombre de bénéficiaires par filiation par produit' }}</h4>
                    </div>
                    <div class="card-body">
                        @if(isset($resultats) && count($resultats) > 0)
                            <!-- Tableau des résultats -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Filiation</th>
                                            <th>Produit</th>
                                            <th>Nombre de bénéficiaires</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($resultats as $resultat)
                                        <tr>
                                            <td>{{ $resultat->libfiliation }}</td>
                                            <td>{{ $resultat->libprod }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $resultat->nombre_beneficiaires }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Résumé par filiation -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Résumé par filiation</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Filiation</th>
                                                            <th>Total bénéficiaires</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $resume_filiation = [];
                                                            foreach($resultats as $resultat) {
                                                                $filiation = $resultat->libfiliation;
                                                                if (!isset($resume_filiation[$filiation])) {
                                                                    $resume_filiation[$filiation] = 0;
                                                                }
                                                                $resume_filiation[$filiation] += $resultat->nombre_beneficiaires;
                                                            }
                                                        @endphp
                                                        @foreach($resume_filiation as $filiation => $total)
                                                        <tr>
                                                            <td>{{ $filiation }}</td>
                                                            <td class="text-center">
                                                                <span class="badge bg-success">{{ $total }}</span>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Résumé par produit -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Résumé par produit</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Produit</th>
                                                            <th>Total bénéficiaires</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $resume_produit = [];
                                                            foreach($resultats as $resultat) {
                                                                $produit = $resultat->libprod;
                                                                if (!isset($resume_produit[$produit])) {
                                                                    $resume_produit[$produit] = 0;
                                                                }
                                                                $resume_produit[$produit] += $resultat->nombre_beneficiaires;
                                                            }
                                                        @endphp
                                                        @foreach($resume_produit as $produit => $total)
                                                        <tr>
                                                            <td>{{ $produit }}</td>
                                                            <td class="text-center">
                                                                <span class="badge bg-info">{{ $total }}</span>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info">
                                Aucun résultat trouvé. Vérifiez que les tables adherent, filiation et produit contiennent des données.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
