<?php use App\Models\All_model; $all_model = new All_model();?>
@if(count($encaissement_temp) > 0)
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom-0 pb-2">
        <span class="badge rounded-pill bg-info fs-6 px-4 py-2 shadow-sm">
            <i class="ti ti-cash me-2"></i> Encaissements temporaires
        </span>
    </div>
    <div class="card-body">
        <div class="table-responsive rounded-3 shadow-sm mb-4">
            <table id="tableau_donnees_encaissement_temp" class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th>Mois</th>
                        <th>Banque</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total_montant = 0; $i = 0; @endphp
                    @foreach($encaissement_temp as $value)
                    <tr>
                        <td>
                            <button onclick="supprime_ajout_temp_encaissement('{{$i}}')" title="Voulez-vous supprimer cette ligne ?" type="button" class="btn btn-icon rounded-pill btn-danger shadow-sm">
                                <i class="tf-icons ti ti-trash"></i>
                            </button>
                        </td>
                        <td>
                            <span class="badge bg-label-primary fs-6 px-3 py-2 w-100">{{libelle_mois($value['mois']) ?? ''}} {{$value['annee'] ?? ''}}</span>
                        </td>
                        <td>
                            <span class="badge bg-label-primary fs-6 px-3 py-2 w-100">{{$all_model->get_field_by_id('banque', 'libbanq', 'codbanq', $value['banque']) ?? ''}}</span>
                        </td>
                        <td>
                            <span class="badge bg-label-danger fs-6 px-3 py-2 w-100">{{number_format($value['montant'] ?? '0', 0, ',', '.')}} F.CFA</span>
                        </td>
                    </tr>
                    @php $total_montant = $total_montant + $value['montant']; $i++; @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th class="text-end">TOTAL</th>
                        <th><span class="badge bg-label-danger fs-5 px-3 py-2 w-100">{{number_format($total_montant, 0, ',', '.')}} F.CFA</span></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="row mb-3">
            <div class="col-12 text-center">
                <button onclick="enregistre_operation_caisse();" type="button" class="btn rounded-pill btn-success btn-lg px-4 shadow me-2">
                    <i class="tf-icons ti ti-check ti-xs me-1"></i> Enregistrer l'opération
                </button>
                <button onclick="appelle_page('encaissements');" type="button" class="btn rounded-pill btn-youtube btn-lg px-4 shadow">
                    <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler l'opération
                </button>
            </div>
        </div>
    </div>
</div>
@endif
<script>
    $(document).ready(function() {
        $('#tableau_donnees_encaissement_temp').DataTable();
    });
</script>
