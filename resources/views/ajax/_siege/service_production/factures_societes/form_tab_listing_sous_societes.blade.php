
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-11">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0 pb-2">
                    <span class="badge rounded-pill bg-dark fs-6 px-4 py-2 shadow-sm">
                        <i class="ti ti-list-details me-2"></i>LISTE DES ASSURÉS DES SOUS-SOCIÉTÉS
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-9"></div>
                        <div class="col-md-3">
                            <label for="sous_societe_listing" class="form-label fw-semibold">Filtrer par sous-société</label>
                            <select onchange="filtre_tableau();" id="sous_societe_listing" class="select2 form-select form-select-lg">
                                <option value="0">Sous-société</option>
                                @foreach($sousclients as $value)
                                <option value="{{$value->nomsouscli}}">{{$value->nomsouscli}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive rounded-3 shadow-sm">
                        <table id="tableau_listing" class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>Assuré</th>
                                    <th>Options et Taux</th>
                                    <th>Sous-société</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assures as $value)
                                @php
                                    if($value->matricule_affecte){$class = "primary";}else{$class = "danger";}
                                @endphp
                                <tr>
                                    <td>
                                        <button onclick="supprime_la_ligne('sousclientsdetails', 'matricule', '{{$value->matricule}}', 'listing_sous_societe')" title="Voulez-vous supprimer {{$value->nomassure}} ?" type="button" class="btn btn-icon rounded-pill btn-outline-danger shadow-sm">
                                            <i class="tf-icons ti ti-trash"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{$class}} text-wrap w-100 py-2 px-3 fs-6">{{$value->matricule}} | {{$value->nomassure}}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{$class}} px-3 py-2 fs-6">{{$value->libprod}}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{$class}} px-3 py-2 fs-6">{{$value->nomsouscli}}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        tableauListing = $('#tableau_listing').DataTable();
    });

    function filtre_tableau()
    {
        var sous_societe_listing_select = $('#sous_societe_listing').val();
        if(sous_societe_listing_select != 0)
        {
            tableauListing.column(3).search(sous_societe_listing_select).draw();
        }else
        {
            tableauListing.column(3).search('').draw();
        }
    }
</script>
