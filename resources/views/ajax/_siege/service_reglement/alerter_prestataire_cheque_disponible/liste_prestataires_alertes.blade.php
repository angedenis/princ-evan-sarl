<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
<style>
    .pa-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .pa-wrap {
        overflow: auto;
        width: 100%;
        border-radius: 12px;
    }
    .pa-table thead th {
        background: #f1f5f9;
        color: #0f172a;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }
    .pa-table tbody tr:hover {
        background: #f8fafc;
    }
    .pa-soft-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 10px;
        font-weight: 700;
        font-size: 10.5pt;
        width: 100%;
    }
</style>
<div class="pa-card">
    <div class="pa-wrap card">
        <div class="card-datatable text-nowrap">
            <div class="mb-3 row">
                <div class="col-md-12 col-xl-12 div_a_cacher_apres_validation">
                    <div class="nav-align-top mb-4">
                        <div class="row card-header pa-wrap">
                            <table id="tableau_cheque_instance" class="table table-striped pa-table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Code du prestataire</th>
                                        <th>Nom du prestataire</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($prestataires_alertes as $value)
                                    <tr>
                                        <td>
                                            <button onclick="supprime_la_ligne('cheq_presta_dispo', 'codpresta', '{{$value->codpresta}}', 'alerter_prestataire_cheque_disponible');" type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect">
                                                <i class="tf-icons ti ti-trash"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <span class="badge pa-soft-badge me-1">{{$value->codpresta}}</span>
                                        </td>
                                        <td>
                                            <span class="badge pa-soft-badge me-1">{{$value->nompresta}}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="div_scroll" class="col-md-12 col-xl-12"></div>
            </div>
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau_cheque_instance').DataTable();
    });
</script>
