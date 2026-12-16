
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0 pb-2">
                    <ul class="nav nav-pills nav-fill gap-2 mb-0" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#tab_creer_sous_societe" aria-controls="tab_creer_sous_societe" aria-selected="true">
                                <i class="tf-icons ti ti-plus ti-xs me-1"></i> <strong>Créer une sous-société</strong>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button onclick="affecter_adherent_dans_sous_societe();" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_affecter_adherent" aria-controls="tab_affecter_adherent" aria-selected="false">
                                <i class="tf-icons ti ti-arrow-right ti-xs me-1"></i> <strong>Affecter des adhérents dans une sous-société</strong>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button onclick="listing_sous_societes();" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_listing_sous_societes" aria-controls="tab_listing_sous_societes" aria-selected="false">
                                <i class="tf-icons ti ti-list ti-xs me-1"></i> <strong>Listing des sous-sociétés</strong>
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab_creer_sous_societe" role="tabpanel">
                            <form class="row g-3 align-items-end mb-4">
                                <div class="col-md-6">
                                    <label for="nom_sous_societe" class="form-label fw-semibold">Nom de la sous-société <span class="text-danger">*</span></label>
                                    <input autocomplete="off" class="form-control fw-bold" type="text" id="nom_sous_societe" placeholder="Nom de la sous-société">
                                </div>
                                <div class="col-md-4">
                                    <button onclick="enregistre_sous_societe();" type="button" class="btn rounded-pill btn-success btn-lg px-4 shadow mt-2 mt-md-0">
                                        <i class="tf-icons ti ti-plus ti-xs me-1"></i> Créer la sous-société
                                    </button>
                                </div>
                            </form>
                            <div class="my-4">
                                <span class="badge rounded-pill bg-dark fs-6 px-4 py-2 shadow-sm">
                                    <i class="ti ti-list-details me-2"></i>LISTE DES SOUS-SOCIÉTÉS
                                </span>
                            </div>
                            <div class="table-responsive rounded-3 shadow-sm">
                                <table id="tableau" class="table table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th></th>
                                            <th>Sous-société</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sousclients as $value)
                                        <tr>
                                            <td>
                                                <button onclick="supprime_la_ligne('sousclients', 'numsouscli', '{{$value->numsouscli}}', 'sous_client')" title="Voulez-vous supprimer {{$value->nomsouscli}} ?" type="button" class="btn btn-icon rounded-pill btn-outline-danger shadow-sm">
                                                    <i class="tf-icons ti ti-trash"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-primary">{{$value->numsouscli}}</span> <span class="badge bg-label-primary ms-2">{{$value->nomsouscli}}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab_affecter_adherent" role="tabpanel"></div>
                        <div class="tab-pane fade" id="tab_listing_sous_societes" role="tabpanel"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="numcli" value="{{$numcli}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
