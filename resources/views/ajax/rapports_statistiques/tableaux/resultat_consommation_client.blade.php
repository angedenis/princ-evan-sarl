@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
@if(!empty($results))
<div class="card-datatable text-nowrap">
    <center><font size="+2" color="#010101">{{ $title }}</font></center>
    <br/>
    <div align="center" >
        <table width="95%" border="0" >
          <tr>
            <td><h4>CLIENT: <?=$police[0]->nomcli;?></h4></td>
            <td colspan="2"><h4>PHARMACIE: <?=$nompresta;?></h4></td>
            <td><h5>Période du <?= date_fr($date_debut);?> au <?= date_fr($date_fin);?></h5></td>

          </tr>
        </table>
    </div><br />
    <div  style="width:100%; vertical-align:bottom; margin-top:1%" align="center">

        <table width="100%" class="order table table-bordered table-condensed" align="right">
            <thead class="thead">
                <th style=" background-color: blue; color: white;" width="150px" class="td">FAMILLE</th>
                <th style=" background-color: blue; color: white;" width="150px" class="td">MATRICULE</th>
                <th style=" background-color: blue; color: white;" width="800px" class="td">ADHERENT</th>
                <th style=" background-color: blue; color: white;" class="td">CONSOMMATION</th>
            </thead>
            <tbody>

    <?php
        $i = 0;
        $total = 0;
        foreach ($results as $value)
        {
            $numfam = $value->numfam;
            $conso_famille0 = $all_model->conso_pharm_famille($numfam, $codpresta, $date_debut, $date_fin);
            $conso_famille = $conso_famille0[0]->conso_famille;
            if($conso_famille > 0){
                echo "<tr>
                        <td>".$value->numfam."</td>
                        <td>".$value->matricule."</td>
                        <td>".$value->nomassure."</td>
                        <td>".number_format($conso_famille,0,',',' ')."</td>
                    </tr>";
                $total = $total + $conso_famille;
            }
            $i++;
        }
    ?>
        <tr style="background-color: #0000ff; color: white;">
            <td colspan="3">MONTANT TOTAL</td>
            <td><?=number_format($total,0,',',' ');?></td>
        </tr>
    </table>
     </div>
</div>
@else
<center></center><div  style="width:100%; text-align:left"><font style="font-size:14px;text-align:left">Pas de données.</font></div></center>
@endif
