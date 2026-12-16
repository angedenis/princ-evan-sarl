<?php $i=$nombreligne;?>
<table class="table table-striped" style="width:100%;">
<tbody>
<tr>
    <td width="25%">
        <input autocomplete="off" value="" name="refact_{{$i}}" style="font-weight: bold;" id="refact_{{$i}}" class="form-control sinistres" type="text" placeholder="N° RÉFÉRENCE">
    </td>
    <td width="60%">
        <select id="numcli_{{$i}}" name="numcli_{{$i}}" class="select2 form-select form-select-lg">
            <option value="0">SELECTIONNEZ LE CLIENT</option>
            @foreach($clients as $value)
            <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
            @endforeach
        </select>
    </td>
    <td>
        <input autocomplete="off" value="" name="montant_{{$i}}" style="font-weight: bold;" id="montant_{{$i}}" class="form-control montant champ_positif" type="text" placeholder="MONTANT">
    </td>
    
    
</tr>
</tbody>
</table>
<div id="suite_{{$i+1}}"> </div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>

<script>
    $(document).ready(function(){
    $('.montant').on('input', function() {
        var total = 0;
        $('.montant').each(function() {
            var val = $(this).val()*1;
            total += val;
        });
        $('.montant_total_facture').val(total);
    });
});
</script>