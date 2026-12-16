<?php use App\Models\All_model; $all_model = new All_model();?>
<div class="divider divider-dashed">
    <div class="divider-text">
        <strong>
            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">LES FACTURES DU CLIENT</span>
        </strong>
    </div>
</div>
<table id="tableau_donnees_factures_client" class="table table-striped">
    <thead>
        <tr>
            <th></th>
            <th>Facture</th>
            <th>Montant réglé</th>
            <th>Montant restant</th>
        </tr>
    </thead>
    <tbody>
        @foreach($donnees as $value)
        @php $decoup = explode('-', $value->datefact) @endphp
        <tr>
            <th>
                <label for="facture_{{$value->id}}" class="switch">
                    <input onclick="ajoute_montant_facture('{{$value->montfacture}}', '{{$value->numfacture}}', '{{$value->montant_regle}}', '{{date_fr($value->datefact)}}');" type="radio" class="switch-input radio_facture_client" name="radio_facture_client" id="facture_{{$value->id}}" value="{{$value->numfacture}}|{{$value->montfacture}}">
                    <span class="switch-toggle-slider">
                        <span class="switch-on"></span>
                        <span class="switch-off"></span>
                    </span>
                </label>
            </th>
            <td>
                <label for="facture_{{$value->id}}" class="switch">
                    <div class="form-check col-md-12 col-form-label">
                        <span style="width:100%; text-align: left;" class="badge bg-label-primary me-1">
                            <span style="font-size: 12pt;">{{$value->numfacture}}</span>
                            du {{date_fr($value->datefact)}} pour le mois de @if($value->pmois) {{libelle_mois($value->pmois)}} @endif {{$decoup[0]}} :
                            <span style="font-size: 12pt;">{{number_format($value->montfacture, 0, ',', '.')}} F.CFA</span>
                        </span>
                    </div>
                </label>
            </td>
            <td>
                <label for="facture_{{$value->id}}" class="switch">
                    <span class="badge bg-label-primary me-1">{{number_format($value->montant_regle ?? 0, 0, ',', '.')}} F.CFA</span>
                </label>
            </td>
            <td>
                <label for="facture_{{$value->id}}" class="switch">
                    <span class="badge bg-label-danger me-1">
                        <span style="font-size: 12pt;">{{number_format($value->montfacture - $value->montant_regle ?? 0, 0, ',', '.')}} F.CFA</span>
                    </span>
                </label>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<input type="hidden" id="montant_regle" value="">
<input type="hidden" id="montant_restant" value="">

<script>
    $(document).ready(function() {
        $('#tableau_donnees_factures_client').DataTable();
    });

    function ajoute_montant_facture(montant_facture, numfacture, montant_regle, datefact)
    {
        if((montant_regle == '')||(montant_regle == 0)){montant_regle = 0;}
        if((montant_facture == '')||(montant_facture == 0)){montant_facture = 0;}

        $('#facture_selectionnee').val('oui');
        $("#montant").attr("max", montant_facture);
        $('html, body').animate({ scrollTop: $('#div_montant_et_infos').position().top }, 500);
        $('#div_infos_facture_client').show(80);
        $('#span_numfacture').html(numfacture);
        $('#span_montant_facture').html(montant_facture);
        $('#span_montant_regle').html(montant_regle);
        $('#montant_regle').val(montant_regle);
        $('#span_montant_restant').html(montant_facture*1-montant_regle*1);
        $('#montant_restant').val(montant_facture*1-montant_regle*1);
    }
</script>