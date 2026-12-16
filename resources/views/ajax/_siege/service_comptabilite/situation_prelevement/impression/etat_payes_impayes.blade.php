@php
    use App\Models\All_model; $all_model = new All_model();
    if(count($donnees) === 0)
    {
        echo "Aucune donnée trouvée."; exit();
    }
@endphp

<title>{{$titre}}</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td></td>
        <td style="text-align: right;">
            <span style="font-size: 10pt;">{{date_fr(date('Y-m-d'))}}</span>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="0" align="center">
    <tr>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center>{{$titre}}</center></strong>
            </div>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="0" align="">
    <tr>
        <td>
            <div style="font-size: 13pt;">
                Numéro de famille : <strong>{{$donnees[0]->numfam}}</strong>
            </div>
        </td>
        <td>
            <div style="font-size: 13pt;">
                Matricule adhérent : <strong>{{$donnees[0]->matricule}}</strong>
            </div>
        </td>
        <td>
            <div style="font-size: 13pt;">
                Nom adhérent : <strong>{{$donnees[0]->nomassure}}</strong>
            </div>
        </td>
    </tr>
</table>
<hr>
<table width="100%" border="0" align="">
    <tr>
        <td>
            <div style="font-size: 13pt;">
                Prélèvements du <strong>{{date_fr($date_debut)}}</strong> au <strong>{{date_fr($date_fin)}}</strong>
            </div>
        </td>
    </tr>
</table>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <thead>
        <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
            <td valign="top">
                <span>
                    <strong>MOIS</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>LIBELLÉ</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>DATE</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>STATUT</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>MONTANT</strong>
                </span>
            </td>
        </tr>
    </thead>
    <tbody>
        @php
            $i = 0;
            $total_soin = 0;
            $total_nap = 0;
            $total_exclu = 0;
            $total_prelevement = 0;
        @endphp
        @foreach($donnees as $value)
        @php
            if ($value->mois==1){$mois="JANVIER";}
            if ($value->mois==2){$mois="FEVRIER";}
            if ($value->mois==3){$mois="MARS";}
            if ($value->mois==4){$mois="AVRIL";}
            if ($value->mois==5){$mois="MAI";}
            if ($value->mois==6){$mois="JUIN";}
            if ($value->mois==7){$mois="JUILLET";}
            if ($value->mois==8){$mois="AOUT";}
            if ($value->mois==9){$mois="SEPTEMBRE";}
            if ($value->mois==10){$mois="OCTOBRE";}
            if ($value->mois==11){$mois="NOVEMBRE";}
            if ($value->mois==12){$mois="DECEMBRE";}

            $montant = $value->mtpreleve;
            $class = 'success';
            $color = 'color: green;';
            if($value->codetraite !== '00')
            {
                $montant = 0;
                $class = 'danger';
                $color = 'color: red;';
            }

            $total_prelevement += $montant;
            $i++;
        @endphp
        <tr>
            <td>
                {{$mois}} {{substr($value->datexe, 0, 4);}}
            </td>
            <td>
                {{$value->libcourt}}
            </td>
            <td>
                {{date_fr($value->datexe)}}
            </td>
            <td>
                <span class="badge badge-dot bg-{{$class}} me-1"></span> {{$value->designation}}
            </td>
            <td>
                <span class="badge bg-label-primary me-1" style="width: 100%; {{$color}}">
                    <span>
                        <center>{{number_format($montant ?? "0", 0, ',', '.')}}</center>
                    </span>
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
            <td colspan="4">
                TOTAL DES PRELEVEMENTS
            </td>
            <td>
                <span class="" style="width: 100%; font-weight: bold; font-size: 12pt; {{$color}}">
                    <center>{{number_format($total_prelevement ?? "0", 0, ',', '.')}}</center>
                </span>
            </td>
        </tr>
    </tfoot>
</table>
<span><i>Nombre de ligne(s) : {{$i}}.</i></span><br><br>