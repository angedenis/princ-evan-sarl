<style>
    .modern-breadcrumb-logs {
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
    .modern-breadcrumb-logs a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-logs a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-logs {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em;
        border-top: 4px solid #1e293b;
        border-bottom: 2px solid #1e293b;
        border-left: 2px solid #1e293b;
        border-right: 2px solid #1e293b;
        transition: box-shadow 0.18s;
    }
    .modern-card-logs:hover {
        box-shadow: 0 12px 36px rgba(44, 62, 80, 0.18);
    }
    .modern-card-logs .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.5em;
    }
    .modern-card-logs input.form-control, .modern-card-logs select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .modern-card-logs input.form-control:focus, .modern-card-logs select.form-select:focus {
        border-color: #1e293b;
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.15);
        background: #fff;
    }
    .log-item {
        padding: 1em;
        border-left: 4px solid #cbd5e1;
        margin-bottom: 0.8em;
        background: #f8fafc;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .log-item:hover {
        border-left-color: #1e293b;
        background: #fff;
        box-shadow: 0 2px 8px rgba(30, 41, 59, 0.1);
    }
    .log-item.log-create {
        border-left-color: #10b981;
        background: #f0fdf4;
    }
    .log-item.log-update {
        border-left-color: #3b82f6;
        background: #eff6ff;
    }
    .log-item.log-delete {
        border-left-color: #ef4444;
        background: #fef2f2;
    }
    .log-time {
        font-size: 0.85em;
        color: #64748b;
        font-family: 'Courier New', monospace;
    }
    .log-user {
        font-weight: 600;
        color: #1e293b;
    }
    .log-action {
        display: inline-block;
        padding: 0.2em 0.8em;
        border-radius: 12px;
        font-size: 0.85em;
        font-weight: 600;
        margin-left: 0.5em;
    }
    .log-action.create {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    .log-action.update {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    .log-action.delete {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    .table-logs {
        font-size: 0.95em;
    }
    .table-logs th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 600;
        border-bottom: 2px solid #cbd5e1;
    }
    .table-logs tbody tr:hover {
        background: #f8fafc;
    }
</style>

<div class="modern-breadcrumb-logs">
    <i class="ti ti-history" style="font-size: 1.3em; color: #1e293b;"></i>
    <a onclick="appelle_page('accueil')">Accueil</a>
    <span>/</span>
    <a onclick="appelle_page('parametrages_divers')">Paramètres</a>
    <span>/</span>
    <span style="color: #64748b;">Logs et audit trail</span>
</div>

<div class="modern-card-logs">
    <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5em; display: flex; align-items: center; gap: 0.5em;">
        <i class="ti ti-history" style="color: #1e293b;"></i>
        Logs et audit trail
    </h4>
    <p style="color: #64748b; margin-bottom: 1.5em;">Consulter l'historique complet des modifications et actions effectuées sur les paramètres système</p>

    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">Date de début</label>
            <input type="date" class="form-control" id="date_debut_logs" value="<?php echo date('Y-m-d', strtotime('-7 days')); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Date de fin</label>
            <input type="date" class="form-control" id="date_fin_logs" value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Type d'action</label>
            <select class="form-select" id="type_action_logs">
                <option value="">Toutes les actions</option>
                <option value="create">Création</option>
                <option value="update">Modification</option>
                <option value="delete">Suppression</option>
                <option value="login">Connexion</option>
                <option value="export">Export de données</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Utilisateur</label>
            <input type="text" class="form-control" id="utilisateur_logs" placeholder="Nom d'utilisateur...">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Module / Section</label>
            <select class="form-select select2" id="module_logs">
                <option value="">Tous les modules</option>
                <option value="parametrages">Paramètres système</option>
                <option value="utilisateurs">Gestion utilisateurs</option>
                <option value="prestataires">Prestataires</option>
                <option value="adherents">Adhérents</option>
                <option value="bons">Bons et prises en charge</option>
                <option value="facturation">Facturation</option>
                <option value="remboursement">Remboursements</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Recherche libre</label>
            <input type="text" class="form-control" id="recherche_logs" placeholder="Mots-clés...">
        </div>
    </div>

    <div class="text-end mb-3">
        <button type="button" class="btn btn-secondary" onclick="reinitialiserFiltres()">
            <i class="ti ti-refresh"></i> Réinitialiser
        </button>
        <button type="button" class="btn btn-dark btn-action-taux" onclick="rechercherLogs()">
            <i class="ti ti-search"></i> Rechercher
        </button>
        <button type="button" class="btn btn-success" onclick="exporterLogs()">
            <i class="ti ti-download"></i> Exporter (Excel)
        </button>
    </div>
</div>

<div class="modern-card-logs">
    <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1em;">
        <i class="ti ti-list-details"></i> Historique des actions (158 résultats)
    </h5>

    <div class="table-responsive">
        <table class="table table-logs table-hover">
            <thead>
                <tr>
                    <th style="width: 150px;">Date / Heure</th>
                    <th style="width: 120px;">Utilisateur</th>
                    <th style="width: 100px;">Action</th>
                    <th style="width: 150px;">Module</th>
                    <th>Description</th>
                    <th style="width: 100px;">IP</th>
                    <th style="width: 80px;">Détails</th>
                </tr>
            </thead>
            <tbody id="tbody_logs">
                <tr>
                    <td class="log-time">13/01/2026 14:32:15</td>
                    <td class="log-user">Admin SOGEMAD</td>
                    <td><span class="log-action create">CREATE</span></td>
                    <td>Taux remboursement</td>
                    <td>Création taux "Hospitalisation" à 100%</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.10</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(1)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="log-time">13/01/2026 14:18:42</td>
                    <td class="log-user">Responsable RH</td>
                    <td><span class="log-action update">UPDATE</span></td>
                    <td>Périodes carence</td>
                    <td>Modification période carence "Maternité" : 6 → 9 mois</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.25</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(2)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="log-time">13/01/2026 13:55:18</td>
                    <td class="log-user">Contrôleur Santé</td>
                    <td><span class="log-action update">UPDATE</span></td>
                    <td>Alertes & seuils</td>
                    <td>Ajout alerte "Plafond pharmacie" seuil 80%</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.42</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(3)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="log-time">13/01/2026 11:22:05</td>
                    <td class="log-user">Admin SOGEMAD</td>
                    <td><span class="log-action delete">DELETE</span></td>
                    <td>Prestataires</td>
                    <td>Suppression prestataire "Clinique ABC"</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.10</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(4)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="log-time">13/01/2026 10:45:33</td>
                    <td class="log-user">Gestionnaire Paie</td>
                    <td><span class="log-action create">CREATE</span></td>
                    <td>Utilisateurs</td>
                    <td>Création utilisateur "Jean DUPONT" (profil: Contrôleur)</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.18</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(5)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="log-time">13/01/2026 09:15:12</td>
                    <td class="log-user">Admin SOGEMAD</td>
                    <td><span class="log-action update">UPDATE</span></td>
                    <td>Médicaments</td>
                    <td>Modification prix "Paracétamol 500mg" : 150 → 180 FCFA</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.10</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(6)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="log-time">12/01/2026 16:40:28</td>
                    <td class="log-user">Contrôleur Santé</td>
                    <td><span class="log-action create">CREATE</span></td>
                    <td>Bons</td>
                    <td>Autorisation bon n°BM-2026-00234 pour "Marie KAMARA"</td>
                    <td style="font-family: monospace; font-size: 0.9em;">192.168.1.42</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-icon btn-outline-dark" onclick="voirDetails(7)" title="Détails">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted">
            Affichage de 7 sur 158 résultats
        </div>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">‹</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">...</a></li>
                <li class="page-item"><a class="page-link" href="#">23</a></li>
                <li class="page-item"><a class="page-link" href="#">›</a></li>
            </ul>
        </nav>
    </div>
</div>

<script>
function rechercherLogs() {
    var dateDebut = $('#date_debut_logs').val();
    var dateFin = $('#date_fin_logs').val();
    var typeAction = $('#type_action_logs').val();
    var utilisateur = $('#utilisateur_logs').val();
    var module = $('#module_logs').val();
    var recherche = $('#recherche_logs').val();

    // TODO: Implémenter l'appel AJAX pour rechercher
    Swal.fire({
        icon: 'info',
        title: 'Recherche en cours',
        text: 'Fonction de recherche à implémenter...',
        timer: 1500
    });
}

function reinitialiserFiltres() {
    $('#date_debut_logs').val('<?php echo date('Y-m-d', strtotime('-7 days')); ?>');
    $('#date_fin_logs').val('<?php echo date('Y-m-d'); ?>');
    $('#type_action_logs').val('');
    $('#utilisateur_logs').val('');
    $('#module_logs').val('').trigger('change');
    $('#recherche_logs').val('');
}

function exporterLogs() {
    Swal.fire({
        icon: 'info',
        title: 'Export en cours',
        text: 'Préparation du fichier Excel...',
        timer: 2000
    });
    // TODO: Implémenter l'export Excel
}

function voirDetails(id) {
    Swal.fire({
        title: 'Détails de l\'action #' + id,
        html: `
            <div style="text-align: left; padding: 1em;">
                <p><strong>Action:</strong> Modification</p>
                <p><strong>Utilisateur:</strong> Admin SOGEMAD (ID: 1)</p>
                <p><strong>Date/Heure:</strong> 13/01/2026 14:32:15</p>
                <p><strong>IP:</strong> 192.168.1.10</p>
                <p><strong>Module:</strong> Taux de remboursement</p>
                <hr>
                <p><strong>Anciennes valeurs:</strong></p>
                <pre style="background: #f1f5f9; padding: 0.5em; border-radius: 4px;">{ "taux": 80, "garantie": "Hospitalisation" }</pre>
                <p><strong>Nouvelles valeurs:</strong></p>
                <pre style="background: #f1f5f9; padding: 0.5em; border-radius: 4px;">{ "taux": 100, "garantie": "Hospitalisation" }</pre>
            </div>
        `,
        width: '600px',
        confirmButtonText: 'Fermer'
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
