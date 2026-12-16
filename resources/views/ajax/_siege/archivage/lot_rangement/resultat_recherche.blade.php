
<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
@if(count($donnees) > 0)
<div style="border-bottom: 2px solid #e68f3c; border-top: 4px solid #e68f3c; border-left: 2px solid #e68f3c; border-right: 2px solid #e68f3c; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card">
    <div class="card-datatable text-nowrap">
        <div class="col-xl-12">
            <div class="nav-align-top mb-4">
                <div style=" overflow:auto; width:100%; border-radius:5px" class="row card-header">
                    <table id="tableau" class="table table-striped">
                        <thead>
                            <tr>
                                <th>SALLE</th>
                                <th>EPI</th>
                                <th>TRAVEE</th>
                                <th>CASIER</th>
                                <th>RAYONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($donnees as $value)
                                @php
                                    $rayons = "";
                                    $rayon = $value->rayon;
                                    $decoup_rayons = explode(",", $rayon);
                                    foreach($decoup_rayons as $value1)
                                    {
                                        $rayons = "<i class='menu-icon tf-icons ti ti-arrow-right'></i>".$all_model->get_field_by_id('archive_rayon','libelle','id', $value1)."<br>".$rayons;
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <button type="button" class="btn rounded-pill btn-outline-primary waves-effect"><strong>{{$value->nomsal}}</strong></button>
                                    </td>
                                    <td><strong>{{$value->epi}}</strong></td>
                                    <td><strong>{{$value->travee}}</strong></td>
                                    <td><strong>{{$value->casier}}</strong></td>
                                    <td><strong><?=$rayons;?></strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
@if($nom_fichier_archive != '')
    <div style="border-bottom: 2px solid #e68f3c; border-top: 4px solid #e68f3c; border-left: 2px solid #e68f3c; border-right: 2px solid #e68f3c; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card">
        <center>
            <img style="border-radius: 2px; cursor: pointer; width: 100%; height: 600px;" src="{{get_archive_url($nom_fichier_archive)}}" class="img_image_facture">
        </center>
    </div>
@endif
<br>
@else
    <br>
    <span style="width: 100%; font-size: 14pt;" class="badge bg-warning">Aucune donnée trouvée</span>
@endif