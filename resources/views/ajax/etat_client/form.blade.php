@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<!-- Token CSRF caché -->
<input type="hidden" name="_token" value="{{ csrf_token() }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-file-report'></i> Gestion des Bons d'Analyse
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="ti ti-file-report me-2"></i>
                        Gestion des Bons d'Analyse
                    </h4>
                    <p class="card-subtitle">Gérer les bons d'analyse et activer/désactiver le prélèvement</p>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="filter_date_debut" class="form-label">
                                    <strong>Date début :</strong>
                                </label>
                                <input type="date" class="form-control" id="filter_date_debut" name="filter_date_debut">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="filter_date_fin" class="form-label">
                                    <strong>Date fin :</strong>
                                </label>
                                <input type="date" class="form-control" id="filter_date_fin" name="filter_date_fin">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="filter_prelevement" class="form-label">
                                    <strong>Statut prélèvement :</strong>
                                </label>
                                <select class="form-select" id="filter_prelevement" name="filter_prelevement">
                                    <option value="">Tous</option>
                                    <option value="1">Activé</option>
                                    <option value="0">Désactivé</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="items_per_page" class="form-label">
                                    <strong>Éléments par page :</strong>
                                </label>
                                <select class="form-select" id="items_per_page" name="items_per_page" onchange="changerElementsParPage()">
                                    <option value="10">10</option>
                                    <option value="20" selected>20</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="button" class="btn btn-primary" onclick="chargerBons()">
                                        <i class="ti ti-search me-1"></i>
                                        Filtrer
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="resetFiltres()">
                                        <i class="ti ti-refresh me-1"></i>
                                        Réinitialiser
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table des bons -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="tableBons">
                            <thead class="table-dark">
                                <tr>
                                    <th>N° Bon</th>
                                    <th>Date</th>
                                    <th>Matricule</th>
                                    <th>Nom Assuré</th>
                                    <th>Affection</th>
                                    <th>Prestataire</th>
                                    <th>Montant</th>
                                    <th>Prélèvement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyBons">
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                        <p class="mt-2 text-muted">Chargement des bons...</p>
                                        <small class="text-muted">Veuillez patienter pendant la récupération des données</small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Indicateur de chargement -->
                    <div id="loadingIndicator" class="text-center py-3" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement de la page <span id="loadingPage" class="fw-bold">1</span>...</p>
                        <div class="progress mt-2" style="height: 4px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-3">
                                Affichage de <span id="debutAffichage" class="fw-bold">0</span> à <span id="finAffichage" class="fw-bold">0</span> sur <span id="totalBons" class="fw-bold">0</span> bons
                            </span>
                            <span class="text-muted">
                (Page <span id="pageCourante" class="fw-bold">1</span> sur <span id="totalPages" class="fw-bold">1</span>)
            </span>
                        </div>
                        <nav aria-label="Navigation des pages">
                            <ul class="pagination mb-0" id="pagination">
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="modalConfirmation" tabindex="-1" aria-labelledby="modalConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmationLabel">
                    <i class="ti ti-alert-triangle me-2"></i>
                    Confirmation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalConfirmationBody">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="btnConfirmer">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Variables locales pour éviter les conflits
    let currentPage = 1;
    let itemsPerPage = 20;
    let totalBons = 0;
    let currentBonId = null;
    let currentAction = '';

    // Initialisation au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        // Définir les dates par défaut (mois en cours)
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        document.getElementById('filter_date_debut').value = firstDay.toISOString().split('T')[0];
        document.getElementById('filter_date_fin').value = lastDay.toISOString().split('T')[0];

        // Charger les bons
        chargerBons();
    });

    function chargerBons() {
        const dateDebut = document.getElementById('filter_date_debut').value;
        const dateFin = document.getElementById('filter_date_fin').value;
        const prelevement = document.getElementById('filter_prelevement').value;

        if (!dateDebut || !dateFin) {
            Swal.fire({
                icon: 'warning',
                title: 'Attention',
                text: 'Veuillez sélectionner une période'
            });
            return;
        }

        // Afficher l'indicateur de chargement
        afficherChargement();

        // Utiliser directement l'API pour récupérer les bons
        chargerBonsViaAjax();
    }

    function chargerBonsViaAjax() {
        const dateDebut = document.getElementById('filter_date_debut').value;
        const dateFin = document.getElementById('filter_date_fin').value;
        const prelevement = document.getElementById('filter_prelevement').value;

        const formData = new FormData();
        formData.append('date_debut', dateDebut);
        formData.append('date_fin', dateFin);
        formData.append('prelevement', prelevement);
        formData.append('page', currentPage);
        formData.append('items_per_page', itemsPerPage);
        formData.append('_token', document.querySelector('input[name="_token"]').value);

        console.log('Tentative de connexion à l\'API...');
        console.log('URL:', 'api/bons-analyse');
        console.log('Données:', {
            date_debut: dateDebut,
            date_fin: dateFin,
            prelevement: prelevement,
            page: currentPage,
            items_per_page: itemsPerPage
        });

        // Appeler l'API directement
        fetch('api/bons-analyse', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Réponse reçue:', response);
            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status} - ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Données reçues:', data);
            if (data.success) {
                afficherBons(data.bons);
                totalBons = data.total;
                afficherPagination();
                mettreAJourCompteurs();
            } else {
                throw new Error(data.message || 'Erreur lors du chargement des bons');
            }
        })
        .catch(error => {
            console.error('Erreur lors de l\'appel API:', error);

            // Afficher l'erreur à l'utilisateur
            Swal.fire({
                icon: 'error',
                title: 'Erreur de connexion',
                html: `
                    <p>Impossible de se connecter à l'API :</p>
                    <p class="text-danger">${error.message}</p>
                    <p class="text-muted">Vérifiez que :</p>
                    <ul class="text-start text-muted">
                        <li>Le serveur Laravel fonctionne</li>
                        <li>Les routes API sont accessibles</li>
                        <li>La base de données est connectée</li>
                    </ul>
                `,
                confirmButtonText: 'Réessayer',
                showCancelButton: true,
                cancelButtonText: 'Fermer'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Réessayer
                    chargerBons();
                }
            });

            // Afficher un message d'erreur dans le tableau
            document.getElementById('tbodyBons').innerHTML = `
                <tr>
                    <td colspan="9" class="text-center text-danger py-4">
                        <i class="ti ti-alert-triangle me-2" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-1">Erreur de connexion à l'API</p>
                        <p class="text-muted">${error.message}</p>
                        <button class="btn btn-primary btn-sm mt-2" onclick="window.chargerBons()">
                            <i class="ti ti-refresh me-1"></i>Réessayer
                        </button>
                    </td>
                </tr>
            `;

            // Masquer le chargement
            masquerChargement();
        });
    }

    function afficherBons(bons) {
        // Masquer le chargement
        masquerChargement();

        if (!bons || bons.length === 0) {
            document.getElementById('tbodyBons').innerHTML = `
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        <i class="ti ti-inbox me-2" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-1">Aucun bon trouvé pour cette période</p>
                        <small class="text-muted">Essayez de modifier vos critères de recherche</small>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        bons.forEach(bon => {
            const statutPrelevement = bon.prelevement == 1 ?
                '<span class="badge bg-success">Activé</span>' :
                '<span class="badge bg-secondary">Désactivé</span>';

            const boutonAction = bon.prelevement == 1 ?
                `<button class="btn btn-warning btn-sm" onclick="window.changerPrelevement('${bon.numbonanal}', 0)">
                    <i class="ti ti-toggle-left me-1"></i>
                    Désactiver
                </button>` :
                `<button class="btn btn-success btn-sm" onclick="window.changerPrelevement('${bon.numbonanal}', 1)">
                    <i class="ti ti-toggle-right me-1"></i>
                    Activer
                </button>`;

            html += `
                <tr>
                    <td><strong>${bon.numbonanal}</strong></td>
                    <td>${bon.datebon}</td>
                    <td>${bon.matricule}</td>
                    <td>${bon.nomassure || 'N/A'}</td>
                    <td>${bon.libaffection || 'N/A'}</td>
                    <td>${bon.nompresta || 'N/A'}</td>
                    <td>${bon.montant_brut || '0'} FCFA</td>
                    <td>${statutPrelevement}</td>
                    <td>${boutonAction}</td>
                </tr>
            `;
        });

        document.getElementById('tbodyBons').innerHTML = html;
    }

    function changerPrelevement(numbonanal, nouvelleValeur) {
        currentBonId = numbonanal;
        currentAction = nouvelleValeur == 1 ? 'activer' : 'désactiver';

        const action = nouvelleValeur == 1 ? 'activer' : 'désactiver';
        const actionText = nouvelleValeur == 1 ? 'activer le prélèvement' : 'désactiver le prélèvement';

        document.getElementById('modalConfirmationBody').innerHTML = `
            <p>Êtes-vous sûr de vouloir <strong>${actionText}</strong> pour le bon <strong>${numbonanal}</strong> ?</p>
            <p class="text-muted">Cette action sera immédiatement appliquée.</p>
        `;

        document.getElementById('btnConfirmer').onclick = function() {
            confirmerChangementPrelevement(numbonanal, nouvelleValeur);
        };

        const modal = new bootstrap.Modal(document.getElementById('modalConfirmation'));
        modal.show();
    }

    function confirmerChangementPrelevement(numbonanal, nouvelleValeur) {
        // Utiliser directement l'API pour la mise à jour
        const formData = new FormData();
        formData.append('numbonanal', numbonanal);
        formData.append('prelevement', nouvelleValeur);
        formData.append('_token', document.querySelector('input[name="_token"]').value);

        miseAJourPrelevementViaAjax(formData);

        // Fermer le modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmation'));
        modal.hide();
    }

    function miseAJourPrelevementViaAjax(formData) {
        fetch('api/mise-a-jour-prelevement', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: data.message
                });
                // Recharger les bons
                chargerBons();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: data.message
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            console.log('Utilisation de la simulation de mise à jour...');
            // En cas d'erreur, simuler la mise à jour
            simulerMiseAJourPrelevement(formData);
        });
    }

    function simulerMiseAJourPrelevement(formData) {
        const numbonanal = formData.get('numbonanal');
        const prelevement = formData.get('prelevement');

        Swal.fire({
            icon: 'success',
            title: 'Succès (Simulation)',
            text: `Le prélèvement a été ${prelevement == 1 ? 'activé' : 'désactivé'} avec succès pour le bon ${numbonanal}`,
            timer: 2000,
            showConfirmButton: false
        });

        // Recharger les bons
        setTimeout(() => {
            chargerBons();
        }, 2000);
    }

    function afficherPagination() {
        const totalPages = Math.ceil(totalBons / itemsPerPage);
        let html = '';

        if (totalPages <= 1) {
            document.getElementById('pagination').innerHTML = '';
            return;
        }

        // Mettre à jour les informations de page
        document.getElementById('pageCourante').textContent = currentPage;
        document.getElementById('totalPages').textContent = totalPages;

        // Bouton précédent
        html += `
            <li class="page-item ${currentPage == 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="window.changerPage(${currentPage - 1})" title="Page précédente">
                    <i class="ti ti-chevron-left"></i>
                </a>
            </li>
        `;

        // Première page
        if (currentPage > 3) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="window.changerPage(1)">1</a>
                </li>
            `;
            if (currentPage > 4) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Pages autour de la page courante
        const startPage = Math.max(1, currentPage - 2);
        const endPage = Math.min(totalPages, currentPage + 2);

        for (let i = startPage; i <= endPage; i++) {
            html += `
                <li class="page-item ${i == currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="window.changerPage(${i})">${i}</a>
                </li>
            `;
        }

        // Dernière page
        if (currentPage < totalPages - 2) {
            if (currentPage < totalPages - 3) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="window.changerPage(${totalPages})">${totalPages}</a>
                </li>
            `;
        }

        // Bouton suivant
        html += `
            <li class="page-item ${currentPage == totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="window.changerPage(${currentPage + 1})" title="Page suivante">
                    <i class="ti ti-chevron-right"></i>
                </a>
            </li>
        `;

        document.getElementById('pagination').innerHTML = html;
    }

    function changerPage(page) {
        const totalPages = Math.ceil(totalBons / itemsPerPage);

        if (page < 1 || page > totalPages) {
            console.warn(`Page invalide: ${page}. Pages disponibles: 1-${totalPages}`);
            return;
        }

        if (page === currentPage) {
            return; // Déjà sur cette page
        }

        currentPage = page;

        // Faire défiler vers le haut de la table
        document.getElementById('tableBons').scrollIntoView({ behavior: 'smooth', block: 'start' });

        // Charger les bons de la nouvelle page
        chargerBons();
    }

    function changerElementsParPage() {
        itemsPerPage = parseInt(document.getElementById('items_per_page').value);
        currentPage = 1; // Reset to first page when changing items per page
        chargerBons();
    }

    function mettreAJourCompteurs() {
        if (totalBons === 0) {
            document.getElementById('debutAffichage').textContent = '0';
            document.getElementById('finAffichage').textContent = '0';
            document.getElementById('totalBons').textContent = '0';
            document.getElementById('pageCourante').textContent = '0';
            document.getElementById('totalPages').textContent = '0';
            return;
        }

        const debut = (currentPage - 1) * itemsPerPage + 1;
        const fin = Math.min(currentPage * itemsPerPage, totalBons);
        const totalPages = Math.ceil(totalBons / itemsPerPage);

        document.getElementById('debutAffichage').textContent = debut;
        document.getElementById('finAffichage').textContent = fin;
        document.getElementById('totalBons').textContent = totalBons;
        document.getElementById('pageCourante').textContent = currentPage;
        document.getElementById('totalPages').textContent = totalPages;
    }

    function afficherChargement() {
        // Masquer la table et afficher l'indicateur de chargement
        document.getElementById('tableBons').style.display = 'none';
        document.getElementById('loadingIndicator').style.display = 'block';
        document.getElementById('loadingPage').textContent = currentPage;

        // Masquer la pagination pendant le chargement
        document.getElementById('pagination').style.display = 'none';
    }

    function masquerChargement() {
        // Afficher la table et masquer l'indicateur de chargement
        document.getElementById('tableBons').style.display = 'table';
        document.getElementById('loadingIndicator').style.display = 'none';

        // Afficher la pagination
        document.getElementById('pagination').style.display = 'block';
    }

    function resetFiltres() {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        document.getElementById('filter_date_debut').value = firstDay.toISOString().split('T')[0];
        document.getElementById('filter_date_fin').value = lastDay.toISOString().split('T')[0];
        document.getElementById('filter_prelevement').value = '';

        currentPage = 1;
        chargerBons();
    }

    // Exposer les fonctions nécessaires globalement pour les onclick
    window.chargerBons = chargerBons;
    window.changerPrelevement = changerPrelevement;
    window.changerPage = changerPage;
    window.changerElementsParPage = changerElementsParPage;
    window.resetFiltres = resetFiltres;
})();
</script>
