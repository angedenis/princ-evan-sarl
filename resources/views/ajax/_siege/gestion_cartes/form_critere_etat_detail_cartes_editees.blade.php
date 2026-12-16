

<style>
    .custom-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(91, 204, 246, 0.15);
        background: #fff;
        margin-top: 24px;
    }
    .custom-card-success {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(40, 167, 69, 0.10);
        background: #f6fffa;
        margin-top: 24px;
    }
    .custom-btn-primary {
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 32px;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(53, 134, 255, 0.10);
        transition: background 0.2s;
    }
    .custom-btn-primary:hover {
        background: linear-gradient(90deg, #3586ff 0%, #5bccf6 100%);
    }
    .custom-btn-success {
        background: linear-gradient(90deg, #28a745 0%, #5bccf6 100%);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 24px;
        font-size: 1rem;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.10);
        transition: background 0.2s;
    }
    .custom-btn-success:hover {
        background: linear-gradient(90deg, #5bccf6 0%, #28a745 100%);
    }
    .custom-form-control {
        border-radius: 8px;
        border: 1px solid #e0e7ef;
        font-size: 1rem;
        padding: 8px 14px;
        box-shadow: none;
        transition: border 0.2s;
    }
    .custom-form-control:focus {
        border: 1.5px solid #5bccf6;
        outline: none;
    }
    .custom-section-title {
        font-size: 1.1rem;
        color: #3586ff;
        font-weight: 700;
        margin-bottom: 12px;
    }
    .custom-table thead {
        background: linear-gradient(90deg, #5bccf6 0%, #28a745 100%);
        color: #fff;
    }
    .custom-table th, .custom-table td {
        vertical-align: middle;
        font-size: 1rem;
    }
    .custom-table tbody tr:hover {
        background: #e6f7ff;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-7">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #3586ff;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-shopping-cart'></i> <span style="font-weight:600; color:#3586ff;">{{@$bandeau}}</span>
        </div>
    </div>
    <div class="col-12">
        <div class="card custom-card mb-4">
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="custom-section-title mb-4">Critères de recherche détaillée</div>
                        <div class="row align-items-end justify-content-center mb-3">
                            <div class="col-md-2">
                                <label for="date_debut" class="custom-label">Date de début <span style="color:red">*</span> :</label>
                                <input autocomplete="off" class="form-control custom-form-control" type="date" id="date_debut" placeholder="Date de début">
                            </div>
                            <div class="col-md-2">
                                <label for="date_fin" class="custom-label">Date de fin <span style="color:red">*</span> :</label>
                                <input autocomplete="off" class="form-control custom-form-control" type="date" id="date_fin" placeholder="Date de fin" value="{{dateheure(3)}}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" onclick="visu_etat_detail_cartes_editees();" class="custom-btn-primary w-100">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Visualiser l'état
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 mt-4">
        <div class="card custom-card-success">
            <div class="card-header" style="background:transparent; border-bottom:none;">
                <h5 class="custom-section-title mb-0" style="color:#28a745;">
                    <i class='menu-icon tf-icons ti ti-calendar'></i>
                    Cartes éditées aujourd'hui ({{ date('d/m/Y') }})
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6 text-center">
                        <button type="button" onclick="chargerCartesDuJour();" class="custom-btn-success">
                            <i class='menu-icon tf-icons ti ti-refresh'></i> Actualiser les cartes du jour
                        </button>
                    </div>
                    <div class="col-md-6 text-end">
                        <label for="cartes_par_page" class="form-label me-2">Cartes par page:</label>
                        <select id="cartes_par_page" class="form-select form-select-sm d-inline-block w-auto custom-form-control" onchange="changerCartesParPage()">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

                <div id="loading_cartes_jour" style="display: none; text-align: center;">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des cartes du jour...</p>
                </div>

                <div id="resultats_cartes_jour">
                    <!-- Les résultats des cartes du jour seront affichés ici -->
                </div>

                <!-- Pagination -->
                <div id="pagination_cartes_jour" class="d-flex justify-content-between align-items-center mt-3">
                    <div class="pagination-info">
                        <small class="text-muted">Affichage de <span id="debut_affichage">0</span> à <span id="fin_affichage">0</span> sur <span id="total_cartes">0</span> cartes</small>
                    </div>
                    <div class="pagination-controls">
                        <button type="button" id="btn_prev" class="btn btn-sm btn-outline-secondary" onclick="pagePrecedente()" disabled>
                            <i class='menu-icon tf-icons ti ti-chevron-left'></i> Précédent
                        </button>
                        <span class="mx-2">
                            Page <span id="page_actuelle">1</span> sur <span id="total_pages">1</span>
                        </span>
                        <button type="button" id="btn_next" class="btn btn-sm btn-outline-secondary" onclick="pageSuivante()" disabled>
                            Suivant <i class='menu-icon tf-icons ti ti-chevron-right'></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<!-- Section des cartes éditées du jour -->


<script>
// Variables globales pour la pagination
var toutesLesCartes = [];
var pageActuelle = 1;
var cartesParPage = 10;

function chargerCartesDuJour() {
    $('#loading_cartes_jour').show();
    $('#resultats_cartes_jour').html('');

    $.ajax({
        url: 'cartes-editees-du-jour',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#loading_cartes_jour').hide();

            if (response.success) {
                if (response.count > 0) {
                    afficherResultatsCartesJour(response.data, response.count);
                } else {
                    $('#resultats_cartes_jour').html(`
                        <div class="alert alert-info">
                            <i class='menu-icon tf-icons ti ti-info-circle'></i>
                            Aucune carte n'a été éditée aujourd'hui (${response.date_aujourd_hui}).
                        </div>
                    `);
                }
            } else {
                $('#resultats_cartes_jour').html(`
                    <div class="alert alert-danger">
                        <i class='menu-icon tf-icons ti ti-alert-circle'></i>
                        Erreur lors du chargement des données.
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#loading_cartes_jour').hide();
            $('#resultats_cartes_jour').html(`
                <div class="alert alert-danger">
                    <i class='menu-icon tf-icons ti ti-alert-circle'></i>
                    Erreur de connexion au serveur.
                </div>
            `);
        }
    });
}

function afficherResultatsCartesJour(cartes, total) {
    // Stocker toutes les cartes pour la pagination
    toutesLesCartes = cartes;
    pageActuelle = 1;

    // Afficher le tableau paginé
    afficherTableauPagine();

    // Mettre à jour les informations de pagination
    mettreAJourPagination();
}

function afficherTableauPagine() {
    const totalCartes = toutesLesCartes.length;
    const totalPages = Math.ceil(totalCartes / cartesParPage);
    const debut = (pageActuelle - 1) * cartesParPage;
    const fin = Math.min(debut + cartesParPage, totalCartes);

    // Extraire les cartes de la page actuelle
    const cartesPage = toutesLesCartes.slice(debut, fin);

    let html = `
        <div class="alert alert-success">
            <i class='menu-icon tf-icons ti ti-check-circle'></i>
            <strong>${totalCartes}</strong> carte(s) éditée(s) aujourd'hui
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover custom-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Matricule</th>
                        <th>Famille</th>
                        <th>Nom de l'assuré</th>
                        <th>Prénoms</th>
                        <th>Date d'édition</th>
                        <th>Etat</th>
                    </tr>
                </thead>
                <tbody>
    `;

    cartesPage.forEach((carte, index) => {
        const dateEdition = new Date(carte.dateditioncarte);
        const dateFormatee = dateEdition.toLocaleDateString('fr-FR');
        const numeroLigne = debut + index + 1;

        html += `
            <tr>
                <td>${numeroLigne}</td>
                <td><strong>${carte.matricule}</strong></td>
                <td>${carte.numfam || '-'}</td>
                <td>${carte.nom || '-'}</td>
                <td>${carte.prenoms || '-'}</td>
                <td>${dateFormatee}</td>
                <td>${carte.carte == 1 ? '<span class="badge bg-success">Imprimé</span>' : '<span class="badge bg-secondary">Non imprimé</span>'}</td>
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    $('#resultats_cartes_jour').html(html);
}

function mettreAJourPagination() {
    const totalCartes = toutesLesCartes.length;
    const totalPages = Math.ceil(totalCartes / cartesParPage);
    const debut = (pageActuelle - 1) * cartesParPage + 1;
    const fin = Math.min(pageActuelle * cartesParPage, totalCartes);

    // Mettre à jour les informations d'affichage
    $('#debut_affichage').text(debut);
    $('#fin_affichage').text(fin);
    $('#total_cartes').text(totalCartes);
    $('#page_actuelle').text(pageActuelle);
    $('#total_pages').text(totalPages);

    // Activer/désactiver les boutons de navigation
    $('#btn_prev').prop('disabled', pageActuelle <= 1);
    $('#btn_next').prop('disabled', pageActuelle >= totalPages);

    // Afficher/masquer la pagination selon le nombre de cartes
    if (totalCartes <= cartesParPage) {
        $('#pagination_cartes_jour').hide();
    } else {
        $('#pagination_cartes_jour').show();
    }
}

function pagePrecedente() {
    if (pageActuelle > 1) {
        pageActuelle--;
        afficherTableauPagine();
        mettreAJourPagination();
    }
}

function pageSuivante() {
    const totalPages = Math.ceil(toutesLesCartes.length / cartesParPage);
    if (pageActuelle < totalPages) {
        pageActuelle++;
        afficherTableauPagine();
        mettreAJourPagination();
    }
}

function changerCartesParPage() {
    cartesParPage = parseInt($('#cartes_par_page').val());
    pageActuelle = 1; // Retour à la première page
    if (toutesLesCartes.length > 0) {
        afficherTableauPagine();
        mettreAJourPagination();
    }
}

// Charger automatiquement les cartes du jour au chargement de la page
$(document).ready(function() {
    chargerCartesDuJour();
});
</script>
