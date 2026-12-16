<?php use App\Models\All_model; $all_model = new All_model(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css"></script>
<script src="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"></script>

<div class="card-datatable text-nowrap" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <table id="example" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th><strong>PRESTATAIRE</strong></th>
                <th><strong>RESTANT</strong></th>
            </tr>
        </thead>
        <tbody>
            @foreach($donnees as $value)
                @php
                    if($value->bons_restants < 0){$restant = 0;}else{$restant = $value->bons_restants;}
                @endphp
                <tr>
                    <td style="font-size: 13pt;">{{$value->codpresta}} | {{$value->nompresta}}</td>
                    <td style="font-size: 13pt;">
                        <span style="font-size: 13pt; width: 40%;" class="badge rounded-pill bg-info">{{number_format(@$restant, 0, ',', '.')}}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<link rel="stylesheet" href="https://code.jquery.com/jquery-3.7.0.js">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js">

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>