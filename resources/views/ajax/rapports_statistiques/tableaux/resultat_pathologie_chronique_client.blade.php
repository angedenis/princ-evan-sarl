@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
@if(!empty($resultat))
<div class="card-datatable text-nowrap">
    <center><font size="+2" color="#010101">{{ $title }}</font></center>
    <br/>
    <table width="1500"  >
        <tr>
          <td width="200" style="font-size:18px">CLIENT : {{ $police[0]->nomcli }}</td>
        </tr>
    </table><br />
    <?php
        $enteteTableau = '<table width="100%" class="order table table-bordered table-condensed" align="right">
            <thead class="thead">
                <th style=" background-color: blue; color: white;" width="150px" class="td">MATRICULE</th>
                <th style=" background-color: blue; color: white;" width="800px" class="td">BENEFIAIRE (ADHERENT)</th>
                <th style=" background-color: blue; color: white;" width="150px" class="td">FILIATION</th>
                <th style=" background-color: blue; color: white;" class="td">PATHOLOGIES</th>
            </thead>
            <tbody>';
        $finTableau = '</tbody>
        </table> ';
        $i=0;
        $numfam = 0;
        $numfam1 = 0;
        $finTableau1 = '';
        foreach ($resultat as  $value)
        {
            $i++;
            $numfam = $value->numfam;
            $adherent_principal = $all_model->recherche_adherent_principal($numfam);
            if($numfam != $numfam1)
            {
                echo $finTableau1;
                echo $enteteTableau;
            }
                echo "<tr>
                    <td>".$value->matricule."</td>
                    <td>".$value->nomassure." ( <strong>Famille > ".$numfam." || ".$adherent_principal[0]->matricule." : ".$adherent_principal[0]->nomassure."</strong> )</td>
                    <td>".$value->libfiliation."</td>
                    <td>".$value->pathologie."</td>
                    </tr>";
            $finTableau1 = $finTableau;
            $numfam1 = $numfam;
        }
        ?>
</div>
@else
<table width="1500"  >
    <tr>
      <td width="200" style="font-size:18px">Pas de données.</td>
    </tr>
</table>
@endif
