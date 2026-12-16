

<div class="offcanvas-header border-bottom-0 pb-0">
    <span class="badge rounded-pill bg-danger-subtle text-danger fs-6 shadow-sm px-4 py-2">
        <i class="ti ti-calendar me-1"></i> Date d'activité : {{date_fr(dateheure(3))}}
    </span>
    <button id="btn_ferme_offcanvas" type="button" class="btn-close text-danger" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
</div>
<div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
    <div class="divider divider-dashed my-3">
        <div class="divider-text fs-5 fw-bold">
            <i class="ti ti-report-money me-1"></i> Bilan de la journée
        </div>
    </div>
    <div class="d-flex flex-column align-items-center justify-content-center mb-4">
        <div class="mb-2">
            <span class="badge bg-success fs-6 px-4 py-2 me-2">
                <i class="ti ti-arrow-down me-1"></i> {{number_format($total_entree[0]->montant_total, 0, ',', '.')}} F.CFA
            </span>
            <span class="badge bg-danger fs-6 px-4 py-2">
                <i class="ti ti-arrow-up me-1"></i> {{number_format($total_sortie[0]->montant_total, 0, ',', '.')}} F.CFA
            </span>
        </div>
        <div>
            <span class="badge bg-primary fs-4 px-5 py-3 shadow">
                <i class="ti ti-balance me-1"></i> Balance :
                {{number_format($total_entree[0]->montant_total - $total_sortie[0]->montant_total, 0, ',', '.')}} F.CFA
            </span>
        </div>
    </div>
    <div class="card bg-light border-0 rounded-4 shadow-sm mb-0">
        <div class="card-body text-center py-4">
            <button onclick="cloturer_la_caisse();" type="button" class="btn btn-danger btn-lg rounded-pill px-5 shadow">
                <i class="ti ti-check me-2"></i> Fermer la caisse
            </button>
        </div>
    </div>
</div>
<input type="hidden" id="balance" value="{{$total_entree[0]->montant_total - $total_sortie[0]->montant_total}}">
