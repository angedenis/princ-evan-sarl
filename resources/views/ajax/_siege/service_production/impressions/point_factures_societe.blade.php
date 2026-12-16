@php
    use App\Models\All_model; $all_model = new All_model();
    if(count($donnees_factures) === 0)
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
        <td>
            &nbsp;
        </td>
        <td style="text-align: right;">
            <span style="font-size: 10pt;">{{date_fr(date('Y-m-d'))}}</span>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center><?=$titre;?></center></strong>
            </div>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <thead>
        <tr style="background: #e1f4fb; font-weight: bold; font-size: 9pt;">
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>NUMERO FACTURE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>MONTANT</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>REGLE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>RESTANT</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>DATE FACTURE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>SOCIETE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>PERIODE</strong>
                </span>
            </td>
        </tr>
    </thead>
    <tbody>
        @php
            $total = 0;
            $total_regle = 0;
            $total_restant = 0;
            $i = 0;
        @endphp
        @foreach($donnees_factures as $value)
        @php
            $libelle_periode = "";
            $libelle_mois = "";
            if($value->periode == 1){$libelle_periode = "MENSUELLE";}
            if($value->periode == 3){$libelle_periode = "TRIMESTRIELLE";}
            if($value->periode == 6){$libelle_periode = "SEMESTRIELLE";}
            if($value->periode == 12){$libelle_periode = "ANNUELLE";}

            if($value->pmois == 1){$libelle_mois = "JANVIER";}
            if($value->pmois == 2){$libelle_mois = "FEVRIER";}
            if($value->pmois == 3){$libelle_mois = "MARS";}
            if($value->pmois == 4){$libelle_mois = "AVRIL";}
            if($value->pmois == 5){$libelle_mois = "MAI";}
            if($value->pmois == 6){$libelle_mois = "JUIN";}
            if($value->pmois == 7){$libelle_mois = "JUILLET";}
            if($value->pmois == 8){$libelle_mois = "AOUT";}
            if($value->pmois == 9){$libelle_mois = "SEPTEMBRE";}
            if($value->pmois == 10){$libelle_mois = "OCTOBRE";}
            if($value->pmois == 11){$libelle_mois = "NOVEMBRE";}
            if($value->pmois == 12){$libelle_mois = "DECEMBRE";}

            $nom_societe = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $value->numcli);
            if(!$nom_societe)
            {
                $nom_societe = $all_model->get_field_by_id('sousclients', 'nomsouscli', 'numsouscli', $value->numcli);
            }

            $decoup_date_facture = explode('-', $value->datefact);
            
            if($value->montfacture == $value->montant_regle){$class_dot = 'success';}
            if(($value->montfacture > $value->montant_regle)&&($value->regle != 1)){$class_dot = 'warning';}
            if($value->montfacture - $value->montant_regle == $value->montfacture){$class_dot = 'danger';}
        @endphp
        <tr>
            <td>
                <span style="width: 100%; font-size: 10pt;" class="badge bg-label-primary me-1">
                    {{$value->numfacture}}
                    <span class="badge badge-dot bg-{{$class_dot}} me-1"></span>
                </span>
            </td>
            <td><span style="font-size: 10pt; font-weight: bold;">{{number_format($value->montfacture, 0, ',', '.')}}</span></td>
            <td><span style="font-size: 10pt; font-weight: bold;">{{number_format($value->montant_regle, 0, ',', '.')}}</span></td>
            <td><span style="font-size: 10pt; font-weight: bold;">{{number_format($value->montfacture-$value->montant_regle, 0, ',', '.')}}</span></td>
            <td style="font-size: 10pt;">
                {{date_fr($value->datefact)}}
            </td>
            <td style="font-size: 10pt;">{{$nom_societe}}</td>
            <td style="font-size: 10pt;">{{$libelle_periode}}</td>
        </tr>
        @php
            $i++;
            $total += $value->montfacture;
            $total_regle += $value->montant_regle;
            $total_restant += $value->montfacture-$value->montant_regle;
        @endphp
        @endforeach
    </tbody>
    <tfoot>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 11pt;">
                TOTAL
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 11pt; font-weight: bold;">
                {{number_format($total, 0, ',', '.')}}
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 11pt; font-weight: bold;">
                {{number_format($total_regle, 0, ',', '.')}}
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 11pt; font-weight: bold;">
                {{number_format($total_restant, 0, ',', '.')}}
            </span>
        </td>
        <td colspan="3" valign="top" style="background: #d0d5db"></td>
    </tfoot>
</table>
<span style="font-size: 9pt;"><i>Nombre de facture(s) : {{$i}}</i></span><br><br>