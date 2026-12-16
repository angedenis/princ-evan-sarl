<style>
    .modern-breadcrumb-taux {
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
    .modern-breadcrumb-taux a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-taux a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-taux {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em;
        border-top: 4px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-taux:hover {
        box-shadow: 0 12px 36px rgba(44, 62, 80, 0.18);
    }
    .modern-card-taux .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.5em;
    }
    .modern-card-taux input.form-control, .modern-card-taux select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .modern-card-taux input.form-control:focus, .modern-card-taux select.form-select:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.15);
        background: #fff;
    }
    .taux-item {
        padding: 1.2em;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 1em;
        background: #fafbfc;
        transition: all 0.2s;
    }
    .taux-item:hover {
        border-color: #58b8e5;
        background: #fff;
        box-shadow: 0 2px 8px rgba(88, 184, 229, 0.1);
    }
    .btn-action-taux {
        border-radius: 8px;
        padding: 0.6em 1.5em;
        font-weight: 600;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .btn-action-taux:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="modern-breadcrumb-taux">
    <i class="ti ti-percentage" style="font-size: 1.3em; color: #58b8e5;"></i>
    <a onclick="appelle_page('accueil')">Accueil</a>
    <span>/</span>
    <a onclick="appelle_page('parametrages_divers')">Paramètres</a>
    <span>/</span>
    <span style="color: #64748b;">Configuration des taux de remboursement</span>
</div>

<div class="modern-card-taux">
    <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5em; display: flex; align-items: center; gap: 0.5em;">
        <i class="ti ti-percentage" style="color: #58b8e5;"></i>
        Configuration des taux de remboursement
    </h4>
    <p style="color: #64748b; margin-bottom: 1.5em;">Définir les pourcentages de remboursement par type de garantie et d'acte médical</p>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Type de garantie</label>
            <select class="form-select select2" id="type_garantie">
                <option value="">-- Sélectionner --</option>
                <option value="consultation">Consultation</option>
                <option value="hospitalisation">Hospitalisation</option>
                <option value="pharmacie">Pharmacie</option>
                <option value="optique">Optique</option>
                <option value="dentaire">Dentaire</option>
                <option value="maternite">Maternité</option>
                <option value="imagerie">Imagerie médicale</option>
                <option value="analyses">Analyses biologiques</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Taux de remboursement (%)</label>
            <input type="number" class="form-control" id="taux_remboursement" placeholder="Ex: 80" min="0" max="100">
        </div>
        <div class="col-md-4">
            <label class="form-label">Plafond annuel (FCFA)</label>
            <input type="number" class="form-control" id="plafond_annuel" placeholder="Ex: 500000">
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <label class="form-label">Description / Notes</label>
            <textarea class="form-control" id="description_taux" rows="2" placeholder="Informations complémentaires..."></textarea>
        </div>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-primary btn-action-taux" onclick="enregistrerTaux()">
            <i class="ti ti-device-floppy"></i> Enregistrer le taux
        </button>
    </div>
</div>

<div class="modern-card-taux">
    <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5em;">
        <i class="ti ti-list"></i> Taux configurés
    </h5>

    <div id="liste_taux_configures">
        <!-- Exemples de taux existants -->
        <div class="taux-item">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <strong style="color: #1e293b;">Consultation générale</strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Médecin généraliste</p>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-primary" style="font-size: 1em; padding: 0.5em 1em;">80%</span>
                </div>
                <div class="col-md-3 text-center">
                    <span style="color: #64748b;">Plafond: <strong>200 000 FCFA</strong></span>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-label-success">Actif</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierTaux(1)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerTaux(1)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="taux-item">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <strong style="color: #1e293b;">Hospitalisation</strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Chambre standard</p>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-success" style="font-size: 1em; padding: 0.5em 1em;">100%</span>
                </div>
                <div class="col-md-3 text-center">
                    <span style="color: #64748b;">Plafond: <strong>1 000 000 FCFA</strong></span>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-label-success">Actif</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierTaux(2)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerTaux(2)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="taux-item">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <strong style="color: #1e293b;">Pharmacie</strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Médicaments génériques</p>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-warning" style="font-size: 1em; padding: 0.5em 1em;">90%</span>
                </div>
                <div class="col-md-3 text-center">
                    <span style="color: #64748b;">Plafond: <strong>300 000 FCFA</strong></span>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-label-success">Actif</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierTaux(3)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerTaux(3)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function enregistrerTaux() {
    var typeGarantie = $('#type_garantie').val();
    var taux = $('#taux_remboursement').val();
    var plafond = $('#plafond_annuel').val();
    var description = $('#description_taux').val();

    if (!typeGarantie || !taux) {
        Swal.fire({
            icon: 'warning',
            title: 'Champs requis',
            text: 'Veuillez renseigner le type de garantie et le taux de remboursement.'
        });
        return;
    }

    // TODO: Implémenter l'appel AJAX pour enregistrer
    Swal.fire({
        icon: 'success',
        title: 'Taux enregistré',
        text: 'Le taux de remboursement a été configuré avec succès.',
        timer: 2000
    });

    // Réinitialiser le formulaire
    $('#type_garantie').val('').trigger('change');
    $('#taux_remboursement').val('');
    $('#plafond_annuel').val('');
    $('#description_taux').val('');
}

function modifierTaux(id) {
    Swal.fire({
        icon: 'info',
        title: 'Modification',
        text: 'Fonction de modification à implémenter pour l\'ID: ' + id
    });
}

function supprimerTaux(id) {
    Swal.fire({
        title: 'Confirmer la suppression',
        text: 'Voulez-vous vraiment supprimer ce taux de remboursement ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // TODO: Implémenter l'appel AJAX pour supprimer
            Swal.fire('Supprimé!', 'Le taux a été supprimé.', 'success');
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
