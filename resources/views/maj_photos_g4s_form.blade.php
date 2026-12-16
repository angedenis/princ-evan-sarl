<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour des photos G4S</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 4rem 0; 
        }
        .btn-process { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            border: none; 
            padding: 15px 40px; 
            font-size: 1.1rem; 
            border-radius: 50px; 
        }
        .btn-process:hover { 
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%); 
            transform: translateY(-2px); 
        }
    </style>
</head>
<body class="bg-light">
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-images me-3"></i>
                Mise à jour des photos G4S
            </h1>
            <p class="lead mb-4">
                Système automatisé de mise à jour des matricules et renommage des photos
            </p>
            <a href="{{ route('maj_photos_g4s') }}" class="btn btn-light btn-lg me-3">
                <i class="fas fa-play me-2"></i>
                Lancer le traitement
            </a>
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-home me-2"></i>
                Retour à l'accueil
            </a>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            À propos de cette fonction
                        </h3>
                        <p class="card-text">
                            Cette fonction permet de traiter automatiquement la mise à jour des matricules 
                            dans le système G4S. Elle récupère les données de la table <code>equivals</code> 
                            et renomme les fichiers photos correspondants selon les nouveaux matricules.
                        </p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Récupération des données de mise à jour</li>
                            <li><i class="fas fa-check text-success me-2"></i>Vérification de l'existence des fichiers</li>
                            <li><i class="fas fa-check text-success me-2"></i>Renommage automatique des photos</li>
                            <li><i class="fas fa-check text-success me-2"></i>Rapport détaillé des opérations</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
