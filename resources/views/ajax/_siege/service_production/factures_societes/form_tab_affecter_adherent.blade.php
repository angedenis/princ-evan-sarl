
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0 pb-2">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="ti ti-users me-2"></i>Affectation des assurés à une sous-société
                    </h5>
                </div>
                <div class="card-body">
                    <form class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="sous_societe_affectation" class="form-label fw-semibold">Sous société <span class="text-danger">*</span></label>
                            <select id="sous_societe_affectation" class="select2 form-select form-select-lg mb-2">
                                <option value="0">Sélectionnez la sous-société</option>
                                @foreach($sousclients as $value)
                                <option value="{{$value->numsouscli}}">{{$value->nomsouscli}}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                    <div class="my-4">
                        <span class="badge rounded-pill bg-dark fs-6 px-4 py-2 shadow-sm">
                            <i class="ti ti-list-details me-2"></i>LISTE DES ASSURÉS DE LA SOUS-SOCIÉTÉ
                        </span>
                    </div>
                    <div class="table-responsive rounded-3 shadow-sm">
                        <table id="tableau_affecter" class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Assuré</th>
                                    <th>Options et Taux</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assures as $value)
                                @php
                                    if($value->matricule_affecte){$class = "primary";}else{$class = "danger";}
                                @endphp
                                <tr>
                                    <td>
                                        <div class="form-check form-check-info d-flex align-items-center">
                                            @if($class == 'danger')
                                                <input class="form-check-input checkbox_affectation me-2" type="checkbox" id="{{$value->matricule}}" value="{{$value->matricule}}">
                                            @endif
                                            <label class="form-check-label w-100" for="{{$value->matricule}}">
                                                <span class="badge bg-label-{{$class}} text-wrap w-100 py-2 px-3 fs-6">{{$value->matricule}} | {{$value->nomassure}}</span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{$class}} px-3 py-2 fs-6">{{$value->libprod}}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <div class="bg-light rounded-3 p-3">
                            <div class="text-center">
                                <button onclick="affecter_dans_la_sous_societe();" type="button" class="btn rounded-pill btn-success btn-lg px-4 shadow">
                                    <i class="tf-icons ti ti-arrow-right ti-xs me-2"></i> Affecter la sélection dans la sous-société
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau_affecter').DataTable();
    });
</script>
