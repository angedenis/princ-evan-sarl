<?php
    use App\Models\All_model;
    use Illuminate\Support\Facades\Session;
    $all_model = new All_model();
?>
<div style=" overflow:auto; width:100%; border-radius:5px" class="card">
    <div class="card-datatable text-nowrap">
        <div class="col-xl-12">
            <div class="nav-align-top mb-4">
                <div class="row p-sm-4 p-0">
                    <div class="col-md-4 col-form-label">
                        <span style="width: 100%;" class="badge bg-label-primary me-1"><span style="color: red;">{{$donnees[0]->codpresta}}</span></span>
                    </div>
                    <div class="col-md-4 col-form-label">
                        <span style="width: 100%;" class="badge bg-label-primary me-1">Libellé du chèque : {{$all_model->get_field_by_id('presta', 'libelcheq', 'codpresta', $donnees[0]->codpresta)}}</span>
                    </div>
                    <div class="col-md-4 col-form-label">
                        <span style="width: 100%;" class="badge bg-label-primary me-1">Date du chèque : {{date_fr($donnees[0]->datecheq)}}</span>
                    </div>
                </div>
                <div class="divider divider-dashed">
                    <div class="divider-text">
                        <strong>
                            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">ARCHIVAGE ELECTRONIQUE</span>
                            @if($url_fichier != '')
                            <button title="Supprimer le fichier archivé" onclick="supprime_fichier_facture_archivee('{{$nom_fichier_archive}}', '{{$numero_cheque}}', '{{$banque}}');" type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect">
                                <i class="tf-icons ti ti-trash"></i>
                            </button>
                            @else
                            <span id="span_btn_supprime_fichier_archive">
                                <button title="Supprimer le fichier archivé" onclick="supprime_fichier_facture_archivee('{{$nom_fichier_archive}}', '{{$numero_cheque}}', '{{$banque}}');" type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect">
                                    <i class="tf-icons ti ti-trash"></i>
                                </button>
                            </span>
                            @endif
                        </strong>
                    </div>
                </div>
                <div class="row p-sm-4 p-0">
                    <center>
                        <img onclick="selectionne_img_famille('photo_{{$nom_fichier_archive}}');" id="div_photo_{{$nom_fichier_archive}}" style="border-radius: 10px; cursor: pointer; width: 90%; height: 600px;" src="{{$url_fichier}}" class="img_image_facture">
                    </center><br>
                    <input style="display: none;" onchange="upload_image_archivage('{{$nom_fichier_archive}}'); loadFile(event);" accept="image/jpeg" name="photo_{{$nom_fichier_archive}}" id="photo_{{$nom_fichier_archive}}" type="file" />
                </div>
                <div class="divider divider-dashed">
                    <div class="divider-text">
                        <strong>
                            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">DETAILS DU SINISTRE</span>
                        </strong>
                    </div>
                </div>
                <div style=" overflow:auto; width:100%; border-radius:5px" class="row card-header">
                    <table id="tableau" class="table table-striped">
                        <thead>
                            <tr>
                                <th>BANQUE</th>
                                <th>BANQUE</th>
                                <th>N° DE REGLEMENT</th>
                                <th>MONTANT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $numeros_reglement = []; $numregle0 = ""; @endphp
                            @foreach($donnees as $value)
                            @php
                                if($url_fichier != '')
                                {
                                    $donnees = ['archive' => 1];
                                    $all_model->update_ligne('recepsin', $donnees, 'numrecep', $value->numrecep);
                                }

                                $numregle1 = $value->numregle;
                                if($numregle1 != $numregle0){$numeros_reglement[] = $value->numregle;}
                                $numregle0 = $numregle1;
                            @endphp
                            <tr>
                                <td><span class="badge bg-label-primary me-1">{{$value->numrecep}}</span></td>
                                <td><span class="badge bg-label-primary me-1">{{$value->codbanq}} - {{$value->libbanq}}</span></td>
                                <td><span class="badge bg-label-primary me-1">{{$value->numregle}}</span></td>
                                <td><span class="badge bg-label-primary me-1"><span style="color: red;">{{number_format($value->montpaye ?? '0', 0, ',', '.')}} F.CFA</span></span></td>
                            </tr>
                            @endforeach
                            @php
                                # SERIALISATION DES NUMEROS DE SINISTRE ET MISE EN SESSION
                                Session::put('numeros_reglement', serialize($numeros_reglement));
                            @endphp
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour_upload_image"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
    
    $('#span_btn_supprime_fichier_archive').hide();
</script>
