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
            $libcourt=$all_model->get_field_by_id('banque','libcourt','codbanq',$value->codbanq);
            $libbanq=$all_model->get_field_by_id('banque','libbanq','codbanq',$value->codbanq);
            $codpres=$value->codbanq;
        @endphp
        <?php
            if($codpres!==$codpres2){
            $j++;
            echo $tot;
        ?>
        <div  style="overflow:auto; width:100%; border-radius:5px"><font style="font-size:14px;
                    text-align:left">{{ $j }}_/ BANQUE : {{ $libcourt  }} --- {{ $libbanq}}</font></div>
                    <br/>
            <table id="" class="order table table-bordered table-condensed" style="width:100%;">
                <thead>
                     <tr>
                        <th>N°</th>
                        <th>PRESTATAIRE</th>
                        <th>NUMERO CHEQUE</th>
                        <th>DATE CHEQUE</th>
                        <th>MONTANT</th>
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
                        $montregle=$value->montpaye;
                        $tmontregle=$tmontregle+$montregle;
                    @endphp
                    <tr>
                        <td>{{ $lign }}</td>
                        <td>{{ $nompres }}</td>
                        <td>{{ $value->numcheq }}</td>
                        <td>{{ date_fr($value->datecheq) }}</td>
                        <td style="text-align:right">{{ number_format($montregle,0,',',' ') }}</td>
                    </tr>
                    <?php
                        $i++;
                        $tot ="<tr bgcolor=\"#CCCCCC\" style=\"font-size: 16px; font-weight: bold;\">
                                <td colspan=\"4\" style=\"text-align:right\">TOTAL ".$libcourt." : </td>
                                <td style=\"text-align:right\">".number_format($tmontregle,0,',',' ')." </td>
                                </tr></tbody>
                                </table>";
                        $codpres2=$value->codbanq;
                    ?>
                    @endforeach
            <?php echo $tot;?>
<div  style="width:100%; text-align:left"><font style="font-size:14px;text-align:left">Nombre de ligne : {{ $i }}</font></div>
</div>
@else
<div  style="width:100%; text-align:left"><font style="font-size:14px;text-align:left">Pas de données.</font></div>
@endif

