<style>
    .modern-breadcrumb-carence {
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
    .modern-breadcrumb-carence a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-carence a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-carence {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em;
        border-top: 4px solid #3b82f6;
        border-bottom: 2px solid #3b82f6;
        border-left: 2px solid #3b82f6;
        border-right: 2px solid #3b82f6;
        transition: box-shadow 0.18s;
    }
    .modern-card-carence:hover {
        box-shadow: 0 12px 36px rgba(44, 62, 80, 0.18);
    }
    .modern-card-carence .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.5em;
    }
    .modern-card-carence input.form-control, .modern-card-carence select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .modern-card-carence input.form-control:focus, .modern-card-carence select.form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        background: #fff;
    }
    .carence-item {
        padding: 1.2em;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 1em;
        background: #f0f9ff;
        transition: all 0.2s;
    }
    .carence-item:hover {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
    }
    .duree-badge {
        display: inline-block;
        padding: 0.5em 1.2em;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1.05em;
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 2px solid rgba(59, 130, 246, 0.3);
    }
</style>

<div class="modern-breadcrumb-carence">
    <i class="ti ti-calendar-time" style="font-size: 1.3em; color: #3b82f6;"></i>
    <a onclick="appelle_page('accueil')">Accueil</a>
    <span>/</span>
    <a onclick="appelle_page('parametrages_divers')">Paramètres</a>
    <span>/</span>
    <span style="color: #64748b;">Gestion des périodes de carence</span>
</div>

<div class="modern-card-carence">
    <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5em; display: flex; align-items: center; gap: 0.5em;">
        <i class="ti ti-calendar-time" style="color: #3b82f6;"></i>
        Gestion des périodes de carence
    </h4>
    <p style="color: #64748b; margin-bottom: 1.5em;">Définir les délais d'attente obligatoires avant la prise en charge de certaines garanties</p>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Type de garantie / Pathologie</label>
            <select class="form-select select2" id="garantie_carence">
                <option value="">-- Sélectionner --</option>
                <option value="maternite">Maternité</option>
                <option value="hospitalisation">Hospitalisation chirurgicale</option>
                <option value="optique">Optique</option>
                <option value="dentaire">Dentaire (prothèses)</option>
                <option value="chronique">Maladies chroniques</option>
                <option value="psychiatrie">Soins psychiatriques</option>
                <option value="readaptation">Rééducation fonctionnelle</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Durée de carence</label>
            <input type="number" class="form-control" id="duree_carence" placeholder="Ex: 6" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label">Unité</label>
            <select class="form-select" id="unite_carence">
                <option value="jours">Jours</option>
                <option value="mois" selected>Mois</option>
                <option value="annees">Années</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select class="form-select" id="statut_carence">
                <option value="actif">Actif</option>
                <option value="inactif">Inactif</option>
                <option value="suspendu">Suspendu temporairement</option>
            </select>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label">Exceptions (profils exemptés)</label>
            <select class="form-select select2" id="exceptions_carence" multiple>
                <option value="cadres_superieurs">Cadres supérieurs</option>
                <option value="anciens_membres">Anciens membres réadhérents</option>
                <option value="transferts">Transferts d'autres mutuelles</option>
                <option value="vip">Profils VIP</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Observations / Justification</label>
            <textarea class="form-control" id="observations_carence" rows="2" placeholder="Notes complémentaires..."></textarea>
        </div>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-info btn-action-taux" onclick="enregistrerCarence()">
            <i class="ti ti-device-floppy"></i> Enregistrer la période
        </button>
    </div>
</div>

<div class="modern-card-carence">
    <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5em;">
        <i class="ti ti-list"></i> Périodes de carence configurées
    </h5>

    <div id="liste_periodes_carence">
        <!-- Exemples de périodes existantes -->
        <div class="carence-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-heartbeat"></i> Maternité
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Grossesse et accouchement</p>
                </div>
                <div class="col-md-3 text-center">
                    <span class="duree-badge">6 mois</span>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-label-success">Actif</span>
                    <p class="mb-0 text-muted" style="font-size: 0.85em; margin-top: 0.3em;">
                        <i class="ti ti-users"></i> 2 exceptions
                    </p>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierCarence(1)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerCarence(1)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="carence-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-eye"></i> Optique
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Lunettes et verres correcteurs</p>
                </div>
                <div class="col-md-3 text-center">
                    <span class="duree-badge">3 mois</span>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-label-success">Actif</span>
                    <p class="mb-0 text-muted" style="font-size: 0.85em; margin-top: 0.3em;">
                        <i class="ti ti-users"></i> Aucune exception
                    </p>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierCarence(2)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerCarence(2)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="carence-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-tooth"></i> Dentaire (prothèses)
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Prothèses et implants dentaires</p>
                </div>
                <div class="col-md-3 text-center">
                    <span class="duree-badge">12 mois</span>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-label-success">Actif</span>
                    <p class="mb-0 text-muted" style="font-size: 0.85em; margin-top: 0.3em;">
                        <i class="ti ti-users"></i> 1 exception
                    </p>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierCarence(3)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerCarence(3)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="carence-item">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <strong style="color: #1e293b;">
                        <i class="ti ti-stethoscope"></i> Maladies chroniques
                    </strong>
                    <p class="mb-0 text-muted" style="font-size: 0.9em;">Diabète, hypertension, asthme...</p>
                </div>
                <div class="col-md-3 text-center">
                    <span class="duree-badge">90 jours</span>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-label-warning">Suspendu</span>
                    <p class="mb-0 text-muted" style="font-size: 0.85em; margin-top: 0.3em;">
                        <i class="ti ti-users"></i> 3 exceptions
                    </p>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-icon btn-outline-primary" onclick="modifierCarence(4)" title="Modifier">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-icon btn-outline-danger" onclick="supprimerCarence(4)" title="Supprimer">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function enregistrerCarence() {
    var garantie = $('#garantie_carence').val();
    var duree = $('#duree_carence').val();
    var unite = $('#unite_carence').val();
    var statut = $('#statut_carence').val();

    if (!garantie || !duree) {
        Swal.fire({
            icon: 'warning',
            title: 'Champs requis',
            text: 'Veuillez renseigner la garantie et la durée de carence.'
        });
        return;
    }

    // TODO: Implémenter l'appel AJAX pour enregistrer
    Swal.fire({
        icon: 'success',
        title: 'Période enregistrée',
        text: 'La période de carence a été configurée avec succès.',
        timer: 2000
    });

    // Réinitialiser le formulaire
    $('#garantie_carence').val('').trigger('change');
    $('#duree_carence').val('');
    $('#unite_carence').val('mois');
    $('#statut_carence').val('actif');
    $('#exceptions_carence').val([]).trigger('change');
    $('#observations_carence').val('');
}

function modifierCarence(id) {
    Swal.fire({
        icon: 'info',
        title: 'Modification',
        text: 'Fonction de modification à implémenter pour l\'ID: ' + id
    });
}

function supprimerCarence(id) {
    Swal.fire({
        title: 'Confirmer la suppression',
        text: 'Voulez-vous vraiment supprimer cette période de carence ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // TODO: Implémenter l'appel AJAX pour supprimer
            Swal.fire('Supprimée!', 'La période a été supprimée.', 'success');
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
