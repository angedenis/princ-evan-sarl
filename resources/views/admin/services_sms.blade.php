<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Services SMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="/thm/assets/css/app-loader.css?v={{ time() }}">
    <style>
        .service-card {
            transition: all 0.3s ease;
            border-left: 4px solid #0d6efd;
        }
        .service-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        .distributeur-badge {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }
        .status-active {
            border-left-color: #198754;
        }
        .btn-change {
            transition: all 0.2s ease;
        }
        .btn-change:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">
                            <i class="ti ti-message-circle text-primary"></i>
                            Gestion des Services SMS
                        </h2>
                        <p class="text-muted mt-2">
                            Gérez les distributeurs SMS pour chaque service de l'application
                        </p>
                    </div>
                    <div>
                        <button class="btn btn-outline-primary me-2" onclick="actualiserListe()">
                            <i class="ti ti-refresh"></i> Actualiser
                        </button>
                        <button class="btn btn-primary" onclick="ouvrirModalNouveauService()">
                            <i class="ti ti-plus"></i> Nouveau Service
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerte d'information -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    <i class="ti ti-info-circle"></i>
                    <strong>Comment ça marche ?</strong><br>
                    Chaque service peut utiliser un distributeur SMS différent. Pour changer le distributeur d'un service,
                    cliquez sur "Changer de distributeur" et sélectionnez le nouveau distributeur. Le changement est immédiat
                    et aucune modification de code n'est nécessaire.
                </div>
            </div>
        </div>

        <!-- Liste des services SMS -->
        <div id="listeServicesSms" class="row">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-3 text-muted">Chargement des services SMS...</p>
            </div>
        </div>
    </div>

    <!-- Modal pour changer le distributeur -->
    <div class="modal fade" id="modalChangerDistributeur" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ti ti-switch-horizontal"></i> Changer de distributeur
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Service concerné</label>
                        <input type="text" id="serviceNomModal" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Distributeur actuel</label>
                        <input type="text" id="distributeurActuelModal" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="selectNouveauDistributeur" class="form-label fw-bold">
                            Nouveau distributeur <span class="text-danger">*</span>
                        </label>
                        <select id="selectNouveauDistributeur" class="form-select">
                            <option value="">-- Sélectionner un distributeur --</option>
                        </select>
                    </div>
                    <div id="infosDistributeur" class="alert alert-light d-none">
                        <h6 class="mb-2">Informations du distributeur</h6>
                        <div><strong>ID Sender:</strong> <span id="infoSender"></span></div>
                        <div><strong>Base URL:</strong> <span id="infoBaseUrl"></span></div>
                        <div><strong>Méthode:</strong> <span id="infoMethode"></span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="confirmerChangementDistributeur()">
                        <i class="ti ti-check"></i> Confirmer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour créer un nouveau service -->
    <div class="modal fade" id="modalNouveauService" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ti ti-plus"></i> Créer un nouveau service SMS
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nouveauServiceNom" class="form-label fw-bold">
                            Nom du service <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nouveauServiceNom" class="form-control"
                               placeholder="Ex: prise_en_charge, validation, notification">
                        <small class="text-muted">
                            Utilisez un nom sans espaces, avec des underscores (_)
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="nouveauServiceDistributeur" class="form-label fw-bold">
                            Distributeur <span class="text-danger">*</span>
                        </label>
                        <select id="nouveauServiceDistributeur" class="form-select">
                            <option value="">-- Sélectionner un distributeur --</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="creerNouveauService()">
                        <i class="ti ti-check"></i> Créer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let tousLesDistributeurs = [];
        let serviceActuel = null;

        // Charger les services au démarrage
        document.addEventListener('DOMContentLoaded', function() {
            chargerServicesSms();
            chargerTousLesDistributeurs();
        });

        // Charger tous les services SMS
        function chargerServicesSms() {
            $.ajax({
                url: '/sogemadsante/service-sms/list',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        afficherServices(response.data);
                    } else {
                        afficherErreur('Erreur lors du chargement des services');
                    }
                },
                error: function() {
                    afficherErreur('Erreur de connexion au serveur');
                }
            });
        }

        // Charger tous les distributeurs
        function chargerTousLesDistributeurs() {
            $.ajax({
                url: '/sogemadsante/service-sms/distributeurs/list',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        tousLesDistributeurs = response.data;
                    }
                }
            });
        }

        // Afficher la liste des services
        function afficherServices(services) {
            let html = '';

            if (services.length === 0) {
                html = `
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="ti ti-alert-circle"></i>
                            Aucun service SMS configuré. Créez votre premier service !
                        </div>
                    </div>
                `;
            } else {
                services.forEach(function(service) {
                    html += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card service-card ${service.compte_id ? 'status-active' : ''}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0">
                                            <i class="ti ti-message-circle text-primary"></i>
                                            ${service.service_nom}
                                        </h5>
                                        <span class="badge ${service.compte_id ? 'bg-success' : 'bg-warning'}">
                                            ${service.compte_id ? 'Configuré' : 'Non configuré'}
                                        </span>
                                    </div>

                                    ${service.compte_libelle ? `
                                        <div class="mb-3">
                                            <label class="text-muted small">Distributeur actuel</label>
                                            <div class="distributeur-badge bg-light rounded p-2">
                                                <i class="ti ti-server"></i>
                                                <strong>${service.compte_libelle}</strong>
                                            </div>
                                        </div>

                                        ${service.compte_idsender ? `
                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="ti ti-id"></i> Sender: ${service.compte_idsender}
                                                </small>
                                            </div>
                                        ` : ''}
                                    ` : `
                                        <div class="alert alert-warning py-2 px-3 mb-3">
                                            <i class="ti ti-alert-circle"></i>
                                            <small>Aucun distributeur configuré</small>
                                        </div>
                                    `}

                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary btn-sm btn-change"
                                                onclick='ouvrirModalChangerDistributeur(${JSON.stringify(service)})'>
                                            <i class="ti ti-switch-horizontal"></i>
                                            Changer de distributeur
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm"
                                                onclick="testerEnvoi('${service.service_nom}')">
                                            <i class="ti ti-send"></i>
                                            Tester l'envoi
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            $('#listeServicesSms').html(html);
        }

        // Ouvrir le modal pour changer le distributeur
        function ouvrirModalChangerDistributeur(service) {
            serviceActuel = service;

            $('#serviceNomModal').val(service.service_nom);
            $('#distributeurActuelModal').val(service.compte_libelle || 'Aucun');

            // Remplir la liste des distributeurs
            let optionsHtml = '<option value="">-- Sélectionner un distributeur --</option>';
            tousLesDistributeurs.forEach(function(dist) {
                if (dist.id !== service.compte_id) {
                    optionsHtml += `<option value="${dist.id}">${dist.libelle}</option>`;
                }
            });
            $('#selectNouveauDistributeur').html(optionsHtml);

            // Afficher les infos du distributeur sélectionné
            $('#selectNouveauDistributeur').on('change', function() {
                const distId = $(this).val();
                if (distId) {
                    const dist = tousLesDistributeurs.find(d => d.id == distId);
                    if (dist) {
                        $('#infoSender').text(dist.idsender || 'N/A');
                        $('#infoBaseUrl').text(dist.base_url || 'N/A');
                        $('#infoMethode').text(dist.methode || 'N/A');
                        $('#infosDistributeur').removeClass('d-none');
                    }
                } else {
                    $('#infosDistributeur').addClass('d-none');
                }
            });

            var modal = new bootstrap.Modal(document.getElementById('modalChangerDistributeur'));
            modal.show();
        }

        // Confirmer le changement de distributeur
        function confirmerChangementDistributeur() {
            const idCompte = $('#selectNouveauDistributeur').val();

            if (!idCompte) {
                alert('Veuillez sélectionner un distributeur');
                return;
            }

            $.ajax({
                url: '/sogemadsante/service-sms/changer-distributeur',
                method: 'POST',
                data: {
                    service_nom: serviceActuel.service_nom,
                    id_compte: idCompte,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        bootstrap.Modal.getInstance(document.getElementById('modalChangerDistributeur')).hide();
                        afficherSucces(response.message);
                        chargerServicesSms();
                    } else {
                        afficherErreur(response.message);
                    }
                },
                error: function() {
                    afficherErreur('Erreur lors du changement de distributeur');
                }
            });
        }

        // Ouvrir le modal pour créer un nouveau service
        function ouvrirModalNouveauService() {
            // Remplir la liste des distributeurs
            let optionsHtml = '<option value="">-- Sélectionner un distributeur --</option>';
            tousLesDistributeurs.forEach(function(dist) {
                optionsHtml += `<option value="${dist.id}">${dist.libelle}</option>`;
            });
            $('#nouveauServiceDistributeur').html(optionsHtml);

            $('#nouveauServiceNom').val('');
            var modal = new bootstrap.Modal(document.getElementById('modalNouveauService'));
            modal.show();
        }

        // Créer un nouveau service
        function creerNouveauService() {
            const nomService = $('#nouveauServiceNom').val().trim();
            const idCompte = $('#nouveauServiceDistributeur').val();

            if (!nomService || !idCompte) {
                alert('Veuillez remplir tous les champs obligatoires');
                return;
            }

            $.ajax({
                url: '/sogemadsante/service-sms/creer',
                method: 'POST',
                data: {
                    nom_service: nomService,
                    idcompte: idCompte,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        bootstrap.Modal.getInstance(document.getElementById('modalNouveauService')).hide();
                        afficherSucces(response.message);
                        chargerServicesSms();
                    } else {
                        afficherErreur(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let erreurs = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        afficherErreur(erreurs);
                    } else {
                        afficherErreur('Erreur lors de la création du service');
                    }
                }
            });
        }

        // Tester l'envoi SMS
        function testerEnvoi(serviceNom) {
            const numero = prompt('Entrez le numéro de téléphone pour le test (format: 0707696592):');
            if (!numero) return;

            const message = prompt('Entrez le message de test:', 'Test SMS depuis ' + serviceNom);
            if (!message) return;

            $.ajax({
                url: '/sogemadsante/service-sms/test',
                method: 'POST',
                data: {
                    service_nom: serviceNom,
                    numero: numero,
                    message: message,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        afficherSucces('SMS de test envoyé avec succès !');
                    } else {
                        afficherErreur(response.message);
                    }
                },
                error: function(xhr) {
                    afficherErreur(
                        xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Erreur lors de l\'envoi du SMS de test'
                    );
                }
            });
        }

        // Actualiser la liste
        function actualiserListe() {
            chargerServicesSms();
            chargerTousLesDistributeurs();
            afficherSucces('Liste actualisée');
        }

        // Afficher un message de succès
        function afficherSucces(message) {
            // Vous pouvez utiliser votre système de notification existant
            alert('✓ ' + message);
        }

        // Afficher un message d'erreur
        function afficherErreur(message) {
            // Vous pouvez utiliser votre système de notification existant
            alert('✗ ' + message);
        }
    </script>
</body>
</html>
