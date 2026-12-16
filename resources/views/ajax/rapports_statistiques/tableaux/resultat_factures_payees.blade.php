@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
@if(!empty($result))
<div class="card-datatable text-nowrap">
    <center><font size="+2" color="#010101">{{ $title }}</font></center>
    <br/>
        @php
            $mont=0;
            $codpres2=0;
            $tot="";
            $id=0;
            $monttotal=0;
            $tmontrejet=0;
            $tmontfrai=0;
            $tmontregle=0;
            $i=0;
            $j=0;
            $lign = 0;
        @endphp
        @foreach($result as $value)
        @php
            $lign++;
            $nompres= $all_model->get_field_by_id('presta','nompresta','codpresta',$value->codpresta);
            $nomcli=$all_model->get_field_by_id('client','nomcli','numcli',$value->numcli);
            $libcourt=$all_model->get_field_by_id('banque','libcourt','codbanq',$value->codbanq);
            $mandate=$all_model->get_field_by_id('procuration','nomproc','cni',$value->cni);

            if($detail==1){
                $champ ='numcli';
                $codpres=$value->$champ;
                $enteteordre="SOCIETE : ".$codpres."---".$nomcli;
                $piedsTotal = $nomcli;
            }else if($detail==2){
                $champ ='numcheq';
                $codpres=$value->$champ;
                $enteteordre="NUMERO CHEQUE : ".$codpres;
                $piedsTotal = $codpres;
            }else{
                $champ ='codpresta';
                $codpres=$value->$champ;
                $enteteordre="PRESTATAIRE : ".$codpres."---".$nompres;
                $piedsTotal = $nompres;
            }
        @endphp
        <?php
            if($codpres!==$codpres2){
            $j++;
            echo $tot;
        ?>
        <div  style="overflow:auto; width:100%; border-radius:5px"><font style="font-size:14px;
                    text-align:left">{{ $j }}_/ {{ $enteteordre  }}</font></div>
                    <br/>
            <table id="" class="order table table-bordered table-condensed" style="width:100%;">
                <thead>
                     <tr>
                        <th>N°</th>
                        <th>RECEPTION</th>
                        <th>DEPOT</th>
                        <th>FACTURE</th>
                        <th>DATE FACTURE</th>
                        <th>CLIENT</th>
                        <th>CHEQUE</th>
                        <th>BANQUE</th>
                        <th>DATE CHEQUE</th>
                        <th>FRAIS REELS</th>
                        <th>MONTANT REGLE</th>
                        <th>MONTANT REJET</th>
                        <th>MANDATE</th>
                        <th>DATE REMISE</th>
                    </tr>
                </thead>
                <tbody style="font-size: 10pt;">
                    @php
                        $tot ="";
                        $tmontrejet=0;
                        $tmontfrai=0;
                        $tmontregle=0;
                    @endphp
        <?php } ?>
                    @php
                        $montfrai=$value->montantsin;
                        $tmontfrai=$tmontfrai+$montfrai;

                        $montregle=$value->montpaye;
                        $tmontregle=$tmontregle+$montregle;

                        $montrejet=$value->montrejet;
                        $tmontrejet=$tmontrejet+$montrejet;
                    @endphp
                    <tr>
                        <td>{{ $lign }}</td>
                        <td>{{ $value->numrecep }}</td>
                        <td>{{ date_fr($value->datdep) }}</td>
                        <td>{{ $value->refact }}</td>
                        <td>{{ date_fr($value->datfact) }}</td>
                        <td>{{ $nomcli }}</td>
                        <td>{{ $value->numcheq }}</td>
                        <td>{{ $libcourt }}</td>
                        <td>{{ date_fr($value->datecheq) }}</td>
                        <td style="text-align:right">{{ number_format($montfrai,0,',',' ') }}</td>
                        <td style="text-align:right">{{ number_format($montregle,0,',',' ') }}</td>
                        <td style="text-align:right">{{ number_format($montrejet,0,',',' ') }}</td>
                        <td>{{ $mandate }}</td>
                        <td>{{ date_fr($value->dateremise) }}</td>
                    </tr>
                    <?php
                        $i++;
                        $tot ="<tr bgcolor=\"#CCCCCC\" style=\"font-size: 16px; font-weight: bold;\">
                                <td colspan=\"9\" style=\"text-align:right\">TOTAL ".$piedsTotal." : </td>
                                <td style=\"text-align:right\">".number_format($tmontfrai,0,',',' ')." </td>
                                <td style=\"text-align:right\">".number_format($tmontregle,0,',',' ')." </td>
                                <td style=\"text-align:right\">".number_format($tmontrejet,0,',',' ')." </td>
                                <td colspan=\"2\"></td>
                                </tr></tbody>
                                </table>";
                        $codpres2=$value->$champ;
                    ?>
                    @endforeach
            <?php echo $tot;?>
<div  style="width:100%; text-align:left"><font style="font-size:14px;text-align:left">Nombre de ligne : {{ $i }}</font></div>
</div>
@else
<div  style="width:100%; text-align:left"><font style="font-size:14px;text-align:left">Pas de données.</font></div>
@endif
<style type="text/css">
    table, caption, th, td {
        border: 1px solid rgb(121, 121, 122);
        border-collapse: collapse;
        font-size: 10px;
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
