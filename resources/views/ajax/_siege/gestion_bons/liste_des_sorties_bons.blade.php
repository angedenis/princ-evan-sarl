
<?php use App\Models\All_model; $all_model = new All_model(); ?>
<style>
    .custom-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(91, 204, 246, 0.15);
        background: #fff;
        margin-top: 24px;
    }
    .custom-table thead {
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
        color: #fff;
    }
    .custom-table th, .custom-table td {
        vertical-align: middle;
        color: #fff;
        font-size: 1rem;
    }
    .custom-table tbody tr:hover {
        background: #e6f7ff;
    }
</style>
<div class="card custom-card mb-4">
    <div style="overflow:auto; width:100%; border-radius:16px;" class="card">
        <div class="card-datatable text-nowrap">
            <div class="col-xl-12">
                <div class="nav-align-top mb-4">
                    <div style="overflow:auto; width:100%; border-radius:16px;" class="row card-header">
                        <div class="custom-section-title mb-2" style="font-size:1.2rem; color:#3586ff; font-weight:700;">Liste des sorties de bons</div>
                        <table id="tableau" class="table table-striped custom-table">
                            <thead>
                                <tr>
                                    <th>Code sortie</th>
                                    @if (($choix_effectue == 'distribution_assure') || ($choix_effectue == 'visualisation_numero_bon'))
                                        <th>Matricule</th>
                                    @endif
                                    @if (($choix_effectue == 'distribution_prestataire') || ($choix_effectue == 'visualisation_numero_bon'))
                                    <th>Prestataire / Nom assuré</th>
                                    @endif
                                    <th>Date Sortie</th>
                                    <th>Quantité</th>
                                    <th>Premier numéro</th>
                                    <th>Dernier numéro</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($datas as $data)
                                @php
                                    $infos_presta = $all_model->get_table_where('presta', 'codpresta', $data->codpresta);
                                    if(!empty($infos_presta[0])){
                                        $nompresta = $infos_presta[0]->nompresta;
                                    }else{
                                        $nompresta = '';
                                    }

                                    $nomassure = '';
                                    if(!empty($data->matricule)){
                                        $infos_assure = $all_model->get_table_where('adherent', 'matricule', $data->matricule);
                                        if(!empty($infos_assure[0])){
                                            $nomassure = $infos_assure[0]->nomassure;
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td><span class="badge bg-label-primary me-1" style="font-size:1rem;">{{$data->codesortie}}</span></td>
                                    @if (($choix_effectue == 'distribution_assure') || ($choix_effectue == 'visualisation_numero_bon'))
                                    <td><span class="badge bg-label-primary me-1" style="font-size:1rem;">{{$data->matricule}}</span></td>
                                    @endif
                                    @if (($choix_effectue == 'distribution_prestataire') || ($choix_effectue == 'visualisation_numero_bon'))
                                    <td>
                                        @if(!empty($data->matricule))
                                            <span class="badge bg-label-success me-1" style="font-size:1rem;">{{$nomassure}}</span>
                                        @else
                                            <span class="badge bg-label-success me-1" style="font-size:1rem;">{{$nompresta}}</span>
                                        @endif
                                    </td>
                                    @endif
                                    <td><span class="badge bg-label-warning me-1" style="font-size:1rem;">{{date_fr($data->dateremise)}}</span></td>
                                    <td><span class="badge bg-label-primary me-1" style="font-size:1rem;">{{$data->qtitesortie}}</span></td>
                                    <td><span class="badge bg-label-warning me-1" style="font-size:1rem;">{{$data->pliasse}}</span></td>
                                    <td><span class="badge bg-label-primary me-1" style="font-size:1rem;">{{$data->dliasse}}</span></td>
                                    <td>
                                        <button title="Voulez-vous vraiment supprimer la sortie {{$data->codesortie}} ?" onclick="supprime_sortie_bon('{{$data->codesortie}}');" type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect">
                                            <i class="tf-icons ti ti-trash"></i>
                                        </button>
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
        $('#tableau').DataTable();
    });
</script>
