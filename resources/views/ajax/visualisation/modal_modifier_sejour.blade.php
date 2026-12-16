<!-- Modal pour modifier les dates de séjour -->
<div class="modal fade" id="modalModifierSejon" tabindex="-1" aria-labelledby="modalModifierSejonLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #58b8e5 0%, #2f1c9c 100%); color: white;">
                <h5 class="modal-title" id="modalModifierSejonLabel">
                    <i class="tf-icons ti ti-calendar me-2"></i> Modifier les dates de séjour
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="numbon_sejour" value="">

                <div class="mb-3">
                    <label for="debsej_input" class="form-label"><strong>Date de début de séjour</strong></label>
                    <input type="date" class="form-control" id="debsej_input" placeholder="YYYY-MM-DD">
                    <small class="form-text text-muted">Format: YYYY-MM-DD</small>
                </div>

                <div class="mb-3">
                    <label for="finsej_input" class="form-label"><strong>Date de fin de séjour</strong></label>
                    <input type="date" class="form-control" id="finsej_input" placeholder="YYYY-MM-DD">
                    <small class="form-text text-muted">Format: YYYY-MM-DD</small>
                </div>

                <div class="alert alert-info" role="alert">
                    <i class="tf-icons ti ti-info-circle me-2"></i>
                    <strong>Note :</strong> Les dates doivent être cohérentes (date de fin ≥ date de début).
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="enregistrer_modification_sejour()">
                    <i class="tf-icons ti ti-save me-2"></i> Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>
