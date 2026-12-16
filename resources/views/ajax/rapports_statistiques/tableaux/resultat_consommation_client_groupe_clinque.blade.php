@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
@if(!empty($result))
<div class="card-datatable text-nowrap">
    <center><font size="+2" color="#010101">{{ $title }}</font></center>
    <br/>
    <table>
        <tr>
          <td style="font-size:15px"><?php if( $date_debut!='') echo ' PERIODE DU : ' .date_fr($date_debut) ;  ?></td>
          <td style="font-size:15px"><?php if( $date_fin !='') echo 'au : '.date_fr($date_fin);  ?></td>
        </tr>
    </table><br />
    <table id="" class="order table table-bordered table-condensed" style="width:100%;">
        <thead>
            <tr>
                <th>N°</th>
                <th>REFERENCE</th>
                <th>PRESTATAIRE</th>
                <th>CONTACT</th>
                <th>NBRE DE BON</th>
                <th>MONTANT TOTAL</th>
                <th>NAP SOGEMAD</th>
            </tr>
        </thead>
        <tbody style="font-size: 10pt;">
        @php
            $netapyer=0;
            $nbrebon=0;
            $parsogemad=0;
            $i=1;
        @endphp
        @foreach($result as $value)
        @php
            $color = $i % 2 == 0 ? "info" :"default";
        @endphp
            <tr class="{{ $color }}">
                <td>{{ $i }}</td>
                <td>{{ $value->codpresta }}</td>
                <td>{{ $value->nompresta }}</td>
                <td>{{ $value->tel }}</td>
                <td style="text-align:right">{{ $value->nbre }}</td>
                <td style="text-align:right">{{ number_format($value->total,0,',',' ') }}</td>
                <td style="text-align:right">{{ number_format($value->nap,0,',',' ') }}</td>
            </tr>
                <?php
                    $i++;
                    $netapyer=$netapyer+$value->total;
                    $nbrebon=$nbrebon+$value->nbre ;
                    $parsogemad=$parsogemad+$value->nap;
                ?>
            @endforeach
            <tr bgcolor="#CCCCCC" style="font-size: 16px; font-weight: bold;">
                <td colspan="4" style="text-align:right">MONTANT TOTAL  : </td>
                <td style="text-align:right">{{ number_format($nbrebon,0,',',' ') }}</td>
                <td style="text-align:right">{{ number_format($netapyer,0,',',' ') }}</td>
                <td style="text-align:right">{{ number_format($parsogemad,0,',',' ') }}</td>
            </tr>
        </tbody>
    </table>
</div>
@else
<center></center><div  style="width:100%; text-align:left"><font style="font-size:14px;text-align:left">Pas de données.</font></div></center>
@endif
