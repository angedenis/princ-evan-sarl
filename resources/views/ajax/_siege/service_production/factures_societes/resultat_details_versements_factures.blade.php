
@php
    use App\Models\All_model; $all_model = new All_model();
    $total = 0;
@endphp

@if(count($donnees) > 0)
<div class="divider divider-dashed">
    <div class="divider-text"  style="font-size: 16pt;">
        <strong>
            <center>
                <a target="_blank" href="{{URL('impression_donnees_details_versements_facture')}}" type="button" class="btn btn-info waves-effect">
                    Tout imprimer <i class="tf-icons ti ti-printer"></i>
                </a>
            </center>
        </strong>
    </div>
</div>
<center>
    <div class="card" style="border-bottom: 6px solid #58b8e5; border-top: 2px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; border-radius:5px 5px 0px 0px; box-shadow: 10px 0px 5px rgba(0, 0, 0, 0.8); width:80%; font-weight: bold; font-size: 16pt; color: #4b4b4b;">
        MONTANT TOTAL DE LA FACTURE : {{number_format($montfacture, 0, ',', '.')}} F.CFA
    </div>
</center>
<div style=" overflow:auto; width:100%;border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <div style=" border-radius:5px" class="row card-header">
        <table id="tableau_details" class="table table-striped">
            <thead>
                <tr>
                    <th></th>
                    <th><strong>DATE</strong></th>
                    <th><strong>NUMERO OPERATION</strong></th>
                    <th><strong>MONTANT</strong></th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees as $value)
                <tr>
                    <td>
                        <a target="_blank" href="{{URL('impression_recu_caisse/'.$value->numenreg)}}" type="button" class="btn btn-icon rounded-pill btn-info waves-effect">
                            <i class="tf-icons ti ti-printer"></i>
                        </a>
                    </td>
                    <td>{{date_fr($value->datenregistre)}}</td>
                    <td>
                        <span class="badge bg-label-primary me-1">{{$value->numenreg}}</span>
                    </td>
                    <td>
                        <span style="width: 100%; font-size: 13pt; font-weight: bold;" class="badge bg-label-primary me-1">{{number_format($value->mtpreleve, 0, ',', '.')}} F.CFA</span>
                    </td>
                </tr>
                @php
                    $total += $value->mtpreleve;
                @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>TOTAL</strong></td>
                    <td>
                        <h5>
                            <span style="width: 100%; font-size: 13pt; font-weight: bold;" class="badge bg-label-primary me-1">{{number_format($total, 0, ',', '.')}} F.CFA</span>
                        </h5>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
    <center>
        <div class="card" style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; border-radius:0px 0px 5px 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width:80%; font-weight: bold; font-size: 16pt; color: #4b4b4b;">
            MONTANT RESTANT A PAYER : {{number_format($montfacture - $total, 0, ',', '.')}} F.CFA
        </div>
    </center>
<script>
    $(document).ready(function() {
        $('#tableau_details').DataTable();
    });
</script>
@else
<div class="alert alert-warning d-flex align-items-center" role="alert">
    <span class="alert-icon text-warning me-2">
    <i class="ti ti-info-circle ti-xs"></i>
    </span>
    Aucun versement trouvé sur cette facture.
</div>
@endif