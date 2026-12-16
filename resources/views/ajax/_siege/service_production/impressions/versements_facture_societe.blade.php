@php
    use App\Models\All_model; $all_model = new All_model();
    if(count($donnees_details_versements_facture) === 0)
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
                    <strong>DATE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>N° OPERATION</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>MONTANT (F.CFA)</strong>
                </span>
            </td>
        </tr>
    </thead>
    <tbody>
        @php
            $total = 0;
            $i = 0;
        @endphp
        @foreach($donnees_details_versements_facture as $value)
        <tr>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{date_fr($value->datenregistre)}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->numenreg}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{number_format($value->mtpreleve, 0, ',', '.')}}
                </span>
            </td>
        </tr>
        @php
            $i++;
            $total += $value->mtpreleve;
        @endphp
        @endforeach
    </tbody>
    <tfoot>
        <td colspan="2" valign="top" style="background: #d0d5db">
            <span style="font-size: 10pt;">
                TOTAL
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 10pt; font-weight: bold;">
                {{number_format($total, 0, ',', '.')}}
            </span>
        </td>
    </tfoot>
</table>
<span style="font-size: 9pt;"><i>Nombre de versement(s) : {{$i}}</i></span><br><br>