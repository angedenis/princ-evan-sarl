
<style>
    .custom-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(91, 204, 246, 0.15);
        background: #fff;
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
    .custom-section-title {
        font-size: 1.2rem;
        color: #3586ff;
        font-weight: 700;
        margin-bottom: 12px;
    }
    .custom-table thead {
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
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
                    <div class="col-md-12 text-center">
                        <div class="custom-section-title mb-2">
                            <i class='menu-icon tf-icons ti ti-calendar'></i>
                            Cartes éditées du jour : {{ date('d/m/Y') }}
                        </div>
                        <button type="button" onclick="chargerCartesDuJour();" class="custom-btn-primary mt-2">
                            <i class='menu-icon tf-icons ti ti-refresh'></i> Actualiser
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="div_resultats" class="col-12">
    <div class="card custom-card">
        <div class="card-header" style="background:transparent; border-bottom:none;">
            <h5 class="custom-section-title mb-0">
                <i class='menu-icon tf-icons ti ti-list'></i>
                Résultats des cartes éditées aujourd'hui
            </h5>
        </div>
        <div class="card-body">
            <div id="loading" style="display: none; text-align: center;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement des données...</p>
            </div>

            <div id="resultats_cartes">
                <!-- Les résultats seront affichés ici -->
            </div>
        </div>
    </div>
</div>

<script>
function chargerCartesDuJour() {
    $('#loading').show();
    $('#resultats_cartes').html('');

    $.ajax({
        url: '/cartes-editees-du-jour',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#loading').hide();

            if (response.success) {
                if (response.count > 0) {
                    afficherResultats(response.data, response.count);
                } else {
                    $('#resultats_cartes').html(`
                        <div class="alert alert-info">
                            <i class='menu-icon tf-icons ti ti-info-circle'></i>
                            Aucune carte n'a été éditée aujourd'hui (${response.date_aujourd_hui}).
                        </div>
                    `);
                }
            } else {
                $('#resultats_cartes').html(`
                    <div class="alert alert-danger">
                        <i class='menu-icon tf-icons ti ti-alert-circle'></i>
                        Erreur lors du chargement des données.
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#loading').hide();
            $('#resultats_cartes').html(`
                <div class="alert alert-danger">
                    <i class='menu-icon tf-icons ti ti-alert-circle'></i>
                    Erreur de connexion au serveur.
                </div>
            `);
        }
    });
}

function afficherResultats(cartes, total) {
    let html = `
        <div class="alert alert-success">
            <i class='menu-icon tf-icons ti ti-check-circle'></i>
            <strong>${total}</strong> carte(s) éditée(s) aujourd'hui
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
                        <th>Heure d'édition</th>
                    </tr>
                </thead>
                <tbody>
    `;

    cartes.forEach((carte, index) => {
        const dateEdition = new Date(carte.dateditioncarte);
        const dateFormatee = dateEdition.toLocaleDateString('fr-FR');
        const heureFormatee = dateEdition.toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'});

        html += `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${carte.matricule}</strong></td>
                <td>${carte.numfam || '-'}</td>
                <td>${carte.nomassure || '-'}</td>
                <td>${carte.prenoms || '-'}</td>
                <td>${dateFormatee}</td>
                <td>${heureFormatee}</td>
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    $('#resultats_cartes').html(html);
}

// Charger automatiquement les données au chargement de la page
$(document).ready(function() {
    chargerCartesDuJour();
});
</script>
