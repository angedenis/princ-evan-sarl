@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
@if(!empty($result))
<div class="card-datatable text-nowrap">
    <center><font size="+2" color="#010101">{{ $title }}</font></center>
    <br/>
    <table width="1500"  >
        <tr>
          <td width="200" style="font-size:18px">REFERENCE CLIENT :</td>
          <td><?php  echo '<b style="font-size:18px">', @$numcli,"_/",@$nomcli ,'</b>' ?></td>
          <td width="200" style="font-size:15px"><?php if( $date_debut!='') echo ' PERIODE DU : ' .date_fr($date_debut) ;  ?></td>
          <td width="300" style="font-size:15px"><?php if( $date_fin !='') echo 'au : '.date_fr($date_fin);  ?></td>
        </tr>
    </table><br />
    <table id="" class="order table table-bordered table-condensed" style="width:100%;">
        <thead>
            <tr>
                <th>N°</th>
                <th>DATE</th>
                <th>PRESTATAIRE</th>
                <th>ASSURE PRINCIPAL</th>
                <th>MATRICULE</th>
                <th>NOM PATIENT</th>
                <th>PRESTATION</th>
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
            $prestataire=$all_model->get_field_by_id('presta','nompresta','codpresta',$value->codpresta);
            $garantie=$all_model->get_field_by_id('garantie','libgaran','codgaran',$value->codgaran);
            $assure_principal=$all_model->get_assure_principal($value->numfam);
            $color = $i % 2 == 0 ? "info" :"default";
        @endphp
            <tr class="{{ $color }}">
                <td>{{ $i }}</td>
                <td>{{ date_fr($value->datebon) }}</td>
                <td>{{ $prestataire }}</td>
                <td>{{ $assure_principal[0]->nomassure }}</td>
                <td>{{ $value->matricule }}</td>
                <td>{{ $value->nomassure }}</td>
                <td>{{ $garantie }}</td>
                <td style="text-align:right">{{ number_format($value->Nbre,0,',',' ') }}</td>
                <td style="text-align:right">{{ number_format($value->TOTAL,0,',',' ') }}</td>
                <td style="text-align:right">{{ number_format($value->NAP,0,',',' ') }}</td>
            </tr>
                <?php
                    $i++;
                    $netapyer=$netapyer+$value->TOTAL;
                    $nbrebon=$nbrebon+$value->Nbre;
                    $parsogemad=$parsogemad+$value->NAP;
                ?>
            @endforeach
            <tr bgcolor="#CCCCCC" style="font-size: 16px; font-weight: bold;">
                <td colspan="7" style="text-align:right">MONTANT TOTAL  : </td>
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
