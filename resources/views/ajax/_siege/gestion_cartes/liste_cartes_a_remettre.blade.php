@if(!empty($donnees))
<p>
    <h5 class="card-header"><span class="badge rounded-pill bg-danger">Veuillez cocher les cases qui correspondent aux cartes à remettre. La case de l'entête du tableau vous permet de cocher ou décocher toutes les cases du tableau.</span></h5>
</p>
<table width="100%">
    <thead>
        <th style="text-align:center"><input id="selectAll" type="checkbox" title="Cocher|Decocher Tout"/></th>
        <th>Matricule</th>
        <th>Famille</th>
        <th>Police</th>
        <th>Assure</th>
        <th>Photo </th>
        <th>Client</th>
    </thead>
    <tbody>
            @php
                $i=1;
            @endphp

            @foreach ($donnees as $value)
                <tr>
                    <td style="text-align:center"><input class="checkbox" type="checkbox" value="{{ $value->matricule }}"></td>
                    <td>{{ $value->matricule }}</td>
                    <td style="text-align:center">{{ $value->numfam }}</td>
                    <td>{{ $value->polrempl }}</td>
                    <td>{{ $value->nomassure }}</td>
                    <td ><center><img class="image" src="{{ image_assure($value->matricule) }}" style="height:30px;"/></center></td>
                    <td>{{ $value->nomcli }}</td>
                </tr>
            @php
                $i++;
            @endphp
            @endforeach
    </tbody>
</table>
<br/>
<input class="col-md-12 mb-3" id="matriculesSelectionnes" type="hidden" value="">
<div id="div_retour" class="col-12"></div>
<center>
<div class="col-md-6 mb-3" id="valider_remise_cartes">
    <button onclick="valider_remise_cartes();"  type="button" class="btn btn-success waves-effect waves-light"><i class="ti ti-check me-1"></i> Valider la remise</button>
</div>
</center>
@else
<center>
    <p>
        <h5 class="card-header"><span class="badge rounded-pill bg-info">Aucune carte n'est disponible pour être remise en fonction des critères que vous avez renseignés.</span></h5>
    </p>
</center>
@endif

<style type="text/css">
    table, caption, th, td {
        border: 1px solid rgb(121, 121, 122);
        border-collapse: collapse;
        font-size: 14px;
    }
    caption, th, td {
        padding: 3px;
    }

    caption {
        background-color: lightgrey;
    }

    th {
        background-color: lightgrey;
    }
</style>
<script type="text/javascript">

$(document).ready(function() {
    // Lorsque la case à cocher "Sélectionner tout" est cochée/décochée
    $("#selectAll").change(function() {
        // Si elle est cochée, cochez toutes les cases du tableau, sinon décochez-les
        $(".checkbox").prop('checked', $(this).prop("checked"));

        /***********************/
        // Récupérez toutes les cases cochées du tableau
        var casesCochées = $(".checkbox:checked");

        // Initialisez un tableau pour stocker les valeurs des inputs de la première colonne
        var valeursPremiereColonne = [];

        // Parcourez chaque case cochée
        casesCochées.each(function() {
            // Récupérez la valeur de l'input de la première colonne
            var valeurInput = $(this).closest('tr').find('td:eq(0) input').val();

            // Ajoutez la valeur au tableau
            valeursPremiereColonne.push(valeurInput);
        });

        // Affichez les valeurs dans la console (à titre d'exemple)
        //console.log(valeursPremiereColonne);
        $("#matriculesSelectionnes").val(valeursPremiereColonne);

        /**********************/
    });

    // Lorsqu'une case à cocher dans le corps du tableau est cochée/décochée
    $(".checkbox").change(function() {
        // Vérifiez si toutes les cases du corps du tableau sont cochées, puis cochez la case "Sélectionner tout"
        if($(".checkbox:checked").length == $(".checkbox").length) {
            $("#selectAll").prop('checked', true);
        }else{
            $("#selectAll").prop('checked', false);
        }
    });

    // Lorsqu'une case à cocher dans le corps du tableau est cochée/décochée
    $(".checkbox").change(function() {
        // Récupérez toutes les cases cochées du tableau
        var casesCochées = $(".checkbox:checked");

        // Initialisez un tableau pour stocker les valeurs des inputs de la première colonne
        var valeursPremiereColonne = [];

        // Parcourez chaque case cochée
        casesCochées.each(function() {
            // Récupérez la valeur de l'input de la première colonne
            var valeurInput = $(this).closest('tr').find('td:eq(0) input').val();

            // Ajoutez la valeur au tableau
            valeursPremiereColonne.push(valeurInput);
        });

        // Affichez les valeurs dans la console (à titre d'exemple)
        //console.log(valeursPremiereColonne);
        $("#matriculesSelectionnes").val(valeursPremiereColonne);
    });
});
</script>
