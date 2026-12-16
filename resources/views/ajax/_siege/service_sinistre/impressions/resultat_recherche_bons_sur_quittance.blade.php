@php
    use App\Models\All_model; $all_model = new All_model();
    if(count($donnees_recherche_bons_facture) === 0)
    {
        echo "Aucune donnée trouvée."; exit();
    }
@endphp

<title>{{$title}}</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center>{{$title}}</center></strong>
            </div>
        </td>
        <td>
            <span style="font-size: 10pt;">{{date_fr(date('Y-m-d'))}}</span>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="0" align="center">
    <tr>
        <td>
            <div style="font-size: 16pt;">
                <strong><center>{{$donnees_recherche_bons_facture[0]->nompresta}}</center></strong>
            </div>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <thead>
        <tr style="background: #e1f4fb; font-weight: bold; font-size: 9pt;">
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>N° SINISTRE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>N° BON</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>MATRICULE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>NOM ASSURE</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>CLIENT</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>DATE BON</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>MONT. SOIN</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>N.A.P.</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>MONT. EXCLU</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    <strong>MOTIF D'EXCLUSION</strong>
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
        @endphp
        @foreach($donnees_recherche_bons_facture as $value)
        <tr>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->numrecep}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->numbon}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->matricule}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->nomassure}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->nomcli}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{date_fr($value->datsoin)}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{number_format($value->montsoin ?? "0", 0, ',', '.')}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{number_format($value->montremb ?? "0", 0, ',', '.')}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{number_format($value->montexcl ?? "0", 0, ',', '.')}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 9pt;">
                    {{$value->motif}}
                </span>
            </td>
            
        </tr>
        @php
            $i++;
            $total_soin += $value->montsoin;
            $total_nap += $value->montremb;
            $total_exclu += $value->montexcl;
        @endphp
        @endforeach
    </tbody>
    <tfoot>
        <td colspan="6" valign="top" style="background: #d0d5db">
            <span style="font-size: 9pt;">
                TOTAUX
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 9pt;">
                {{$total_soin}}
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 9pt;">
                {{$total_nap}}
            </span>
        </td>
        <td valign="top" style="background: #d0d5db">
            <span style="font-size: 9pt;">
                {{$total_exclu}}
            </span>
        </td>
        <td style="border-bottom: 0px; border-right: 0px;" valign="top"></td>
    </tfoot>
</table>
<span style="font-size: 9pt;"><i>Nombre de ligne(s) : {{$i}}</i></span><br><br>