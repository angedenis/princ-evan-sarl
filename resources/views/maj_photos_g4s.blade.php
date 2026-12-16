<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour des photos G4S</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .status-success { color: #28a745; }
        .status-error { color: #dc3545; }
        .status-warning { color: #ffc107; }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .table-responsive { border-radius: 8px; overflow: hidden; }
        .btn-process { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .btn-process:hover { background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%); }
        .summary-card { border-left: 4px solid #667eea; }
        .success-card { border-left: 4px solid #28a745; }
        .error-card { border-left: 4px solid #dc3545; }
        .warning-card { border-left: 4px solid #ffc107; }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0">
                                    <i class="fas fa-images me-2"></i>
                                    Mise à jour des photos G4S
                                </h3>
                                <p class="mb-0 mt-2">Traitement des mises à jour des matricules et renommage des photos</p>
                            </div>
                            <div>
                                <a href="{{ url('/') }}" class="btn btn-outline-light">
                                    <i class="fas fa-home me-2"></i>Accueil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Résumé des opérations -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card summary-card">
                    <div class="card-body text-center">
                        <i class="fas fa-tasks fa-3x text-primary mb-3"></i>
                        <h4 class="card-title">Total des opérations</h4>
                        <h2 class="text-primary">{{ count($resultats) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card success-card">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h4 class="card-title">Succès</h4>
                        <h2 class="text-success">{{ $succes }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card error-card">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h4 class="card-title">Attention/Erreurs</h4>
                        <h2 class="text-warning">{{ $erreurs }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails des opérations -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>
                            Détails des opérations
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(count($resultats) > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Ancien Matricule</th>
                                            <th>Nouveau Matricule</th>
                                            <th>Ancien Chemin</th>
                                            <th>Nouveau Chemin</th>
                                            <th>Statut</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($resultats as $resultat)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $resultat['ancien_matricule'] }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $resultat['nouveau_matricule'] }}</span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $resultat['ancien_chemin'] }}</small>
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $resultat['nouveau_chemin'] }}</small>
                                                </td>
                                                <td>
                                                    @if($resultat['statut'] == 'succes')
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i>Succès
                                                        </span>
                                                    @elseif($resultat['statut'] == 'erreur')
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-times me-1"></i>Erreur
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>Attention
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="status-{{ $resultat['statut'] }}">
                                                        {{ $resultat['message'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucune opération à traiter</h5>
                                <p class="text-muted">Tous les matricules sont déjà à jour.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <button type="button" class="btn btn-process btn-lg" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualiser
                </button>
                <a href="{{ url('/') }}" class="btn btn-secondary btn-lg ms-3">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="text-center text-muted">
                    <small>
                        <i class="fas fa-clock me-1"></i>
                        Traitement effectué le {{ date('d/m/Y à H:i:s') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-refresh toutes les 30 secondes pour voir les mises à jour
        setTimeout(function() {
            window.location.reload();
        }, 30000);

        // Animation des cartes de résumé
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html>
