<style>
    .modern-breadcrumb-alertes {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-alertes a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-alertes a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-alertes {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em;
        border-top: 4px solid #f59e0b;
        border-bottom: 2px solid #f59e0b;
        border-left: 2px solid #f59e0b;
        border-right: 2px solid #f59e0b;
        transition: box-shadow 0.18s;
    }
    .modern-card-alertes:hover {
        box-shadow: 0 12px 36px rgba(44, 62, 80, 0.18);
    }
    .modern-card-alertes .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.5em;
    }
    .modern-card-alertes input.form-control, .modern-card-alertes select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .modern-card-alertes input.form-control:focus, .modern-card-alertes select.form-select:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        background: #fff;
    }
    .alert-config-item {
        padding: 1.2em;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 1em;
        background: #fffbf5;
        transition: all 0.2s;
    }
    .alert-config-item:hover {
        border-color: #f59e0b;
        background: #fff;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.1);
    }
    .seuil-badge {
        display: inline-block;
        padding: 0.4em 1em;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.95em;
    }
    .seuil-warning {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    .seuil-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    .seuil-info {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
</style>

<div class="modern-breadcrumb-alertes">
    <i class="ti ti-alert-triangle" style="font-size: 1.3em; color: #f59e0b;"></i>
    <a onclick="appelle_page('accueil')">Accueil</a>
    <span>/</span>
    <a onclick="appelle_page('parametrages_divers')">Paramètres</a>
    <span>/</span>
    <span style="color: #64748b;">Configuration des alertes et seuils</span>
</div>

<div class="modern-card-alertes">
    <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5em; display: flex; align-items: center; gap: 0.5em;">
        <i class="ti ti-alert-triangle" style="color: #f59e0b;"></i>
        Configuration des alertes et seuils
    </h4>
    <p style="color: #64748b; margin-bottom: 1.5em;">Définir les seuils d'alerte pour anticiper les dépassements et optimiser la gestion</p>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Type d'alerte</label>
            <select class="form-select select2" id="type_alerte">
                <option value="">-- Sélectionner --</option>
                <option value="plafond_adherent">Plafond adhérent</option>
                <option value="plafond_famille">Plafond famille</option>
                <option value="consommation_mensuelle">Consommation mensuelle</option>
                <option value="consommation_pharmacie">Consommation pharmacie</option>
                <option value="hospitalisation">Hospitalisation prolongée</option>
                <option value="frequence_consultation">Fréquence consultation</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Seuil d'avertissement (%)</label>
            <input type="number" class="form-control" id="seuil_warning" placeholder="Ex: 70" min="0" max="100">
            <small class="text-muted">Alerte jaune</small>
        </div>
        <div class="col-md-3">
            <label class="form-label">Seuil critique (%)</label>
            <input type="number" class="form-control" id="seuil_danger" placeholder="Ex: 90" min="0" max="100">
            <small class="text-muted">Alerte rouge</small>
        </div>
        <div class="col-md-2">
            <label class="form-label">Notification</label>
            <select class="form-select" id="notification_type">
                <option value="email">Email</option>
                <option value="sms">SMS</option>
                <option value="both">Les deux</option>
            </select>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label">Destinataires (emails séparés par virgule)</label>
            <input type="text" class="form-control" id="destinataires" placeholder="admin@sogemad.com, responsable@sogemad.com">
        </div>
        <div class="col-md-6">
            <label class="form-label">Message personnalisé</label>
            <textarea class="form-control" id="message_alerte" rows="2" placeholder="Message optionnel dans la notification..."></textarea>
        </div>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-warning btn-action-taux" onclick="enregistrerAlerte()">
            <i class="ti ti-bell"></i> Enregistrer l'alerte
        </button>
    </div>
</div>

<div class="modern-card-alertes">
    <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5em;">
        <i class="ti ti-list"></i> Alertes configurées
    </h5>

    <div id="liste_alertes_configurees">
        <!-- Exemples d'alertes existantes -->
        <div class="alert-config-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-user"></i> Plafond adhérent individuel
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Suivi consommation annuelle</p>
                </div>
                <div class="col-md-3">
                    <span class="seuil-badge seuil-warning">Avertissement: 70%</span>
                </div>
                <div class="col-md-3">
                    <span class="seuil-badge seuil-danger">Critique: 90%</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierAlerte(1)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerAlerte(1)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <small class="text-muted">
                        <i class="ti ti-mail"></i> Notifications: Email + SMS |
                        <i class="ti ti-users"></i> Destinataires: admin@sogemad.com
                    </small>
                </div>
            </div>
        </div>

        <div class="alert-config-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-building-store"></i> Consommation pharmacie mensuelle
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Dépassement 30 000 FCFA</p>
                </div>
                <div class="col-md-3">
                    <span class="seuil-badge seuil-warning">Avertissement: 80%</span>
                </div>
                <div class="col-md-3">
                    <span class="seuil-badge seuil-danger">Critique: 95%</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierAlerte(2)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerAlerte(2)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <small class="text-muted">
                        <i class="ti ti-mail"></i> Notifications: Email |
                        <i class="ti ti-users"></i> Destinataires: pharmacie@sogemad.com
                    </small>
                </div>
            </div>
        </div>

        <div class="alert-config-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-stethoscope"></i> Fréquence consultation anormale
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Plus de 10 visites/mois</p>
                </div>
                <div class="col-md-3">
                    <span class="seuil-badge seuil-info">Seuil: 10 visites</span>
                </div>
                <div class="col-md-3">
                    <span class="seuil-badge seuil-danger">Critique: 15 visites</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierAlerte(3)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerAlerte(3)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <small class="text-muted">
                        <i class="ti ti-mail"></i> Notifications: Email + SMS |
                        <i class="ti ti-users"></i> Destinataires: controle@sogemad.com
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function enregistrerAlerte() {
    var typeAlerte = $('#type_alerte').val();
    var seuilWarning = $('#seuil_warning').val();
    var seuilDanger = $('#seuil_danger').val();
    var notificationType = $('#notification_type').val();
    var destinataires = $('#destinataires').val();

    if (!typeAlerte || !seuilWarning || !seuilDanger) {
        Swal.fire({
            icon: 'warning',
            title: 'Champs requis',
            text: 'Veuillez renseigner tous les champs obligatoires.'
        });
        return;
    }

    if (parseInt(seuilWarning) >= parseInt(seuilDanger)) {
        Swal.fire({
            icon: 'error',
            title: 'Seuils invalides',
            text: 'Le seuil critique doit être supérieur au seuil d\'avertissement.'
        });
        return;
    }

    // TODO: Implémenter l'appel AJAX pour enregistrer
    Swal.fire({
        icon: 'success',
        title: 'Alerte configurée',
        text: 'L\'alerte a été enregistrée avec succès.',
        timer: 2000
    });

    // Réinitialiser le formulaire
    $('#type_alerte').val('').trigger('change');
    $('#seuil_warning').val('');
    $('#seuil_danger').val('');
    $('#destinataires').val('');
    $('#message_alerte').val('');
}

function modifierAlerte(id) {
    Swal.fire({
        icon: 'info',
        title: 'Modification',
        text: 'Fonction de modification à implémenter pour l\'ID: ' + id
    });
}

function supprimerAlerte(id) {
    Swal.fire({
        title: 'Confirmer la suppression',
        text: 'Voulez-vous vraiment supprimer cette alerte ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // TODO: Implémenter l'appel AJAX pour supprimer
            Swal.fire('Supprimée!', 'L\'alerte a été supprimée.', 'success');
        }
    });
}

$(function() {
    // Initialiser Select2
    if ($.fn.select2) {
        $('.select2').select2({
            width: '100%',
            placeholder: '-- Sélectionner --'
        });
    }
});
</script>
