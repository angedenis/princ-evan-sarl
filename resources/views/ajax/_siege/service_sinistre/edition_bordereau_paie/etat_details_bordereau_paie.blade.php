@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<title>{{$titre_document}}</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center><span style="font-weight: 900;">{{$titre_document}}</span></center></strong>
            </div>
        </td>
    </tr>
</table>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 2px solid black; border-radius: 5px;">
    <tr style="background: #002264; font-weight: bold; font-size: 11pt; color: white;">
        <td valign="top">
            <span style="font-size: 11pt;">
                <strong>#</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 11pt;">
                <strong>NUMERO DE REGLEMENT</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 11pt;">
                <strong>MONTANT (F.CFA)</strong>
            </span>
        </td>
    </tr>
    @php
        $i = 0;
        $total = 0;
        $codpresta = "";
        $codpresta1 = "";
        $initial = 0;
        $total_global = 0;
    @endphp
    @foreach($donnees_details_bordereau_paie_login as $value)
        @if(($codpresta != $value->codpresta)&&($codpresta != $codpresta1))
            <tr style="background: #e7f1f7; font-weight: bold; font-size: 10pt;">
                <td colspan="2" valign="top">
                    <span style="font-size: 10pt;">
                        <strong><center>TOTAL {{$nompresta}} ({{$i}} REGLEMENT(S))</center></strong>
                    </span>
                </td>
                <td valign="top">
                    <span style="font-size: 12pt;">
                        <strong>{{number_format($total ?? "0", 0, ',', '.')}}</strong>
                    </span>
                </td>
            </tr>
            <tr style="background: white; font-weight: bold; font-size: 11pt;">
                <td colspan="3" valign="top">
                    <span style="font-size: 11pt;">
                        &nbsp;
                    </span>
                </td>
            </tr>
            <tr style="background: #e7f1f7; font-weight: bold; font-size: 10pt;">
                <td colspan="3" valign="top">
                    <span style="font-size: 10pt;">
                        <center>{{$value->codpresta}} - {{$value->nompresta}}</center>
                    </span>
                </td>
            </tr>
            @php
                $i = 0;
                $total = 0;
                $codpresta = "";
            @endphp
        @endif
        
        @if(($codpresta1 == '')&&($codpresta == '')&&($initial == 0))
        <tr style="background: white; font-weight: bold; font-size: 11pt;">
            <td colspan="3" valign="top">
                <span style="font-size: 11pt;">
                    &nbsp;
                </span>
            </td>
        </tr>
        <tr style="background: #e7f1f7; font-weight: bold; font-size: 10pt;">
            <td colspan="3" valign="top">
                <span style="font-size: 10pt;">
                    <center>{{$value->codpresta}} - {{$value->nompresta}}</center>
                </span>
            </td>
        </tr>
        @endif

        @php
            $i++;
        @endphp
        <tr>
            <td style="width: 20px" valign="top">
                <span style="font-size: 10pt;">
                    {{$i}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$value->numregle}}
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                {{number_format($value->montpaye ?? "0", 0, ',', '.')}}
                </span>
            </td>
        </tr>
    @php
        $initial++;
        $total += $value->montpaye;
        $codpresta = $value->codpresta;
        $nompresta = $value->nompresta;
        $total_global += $value->montpaye;
    @endphp
    @endforeach
    <tr style="background: #e7f1f7; font-weight: bold; font-size: 10pt;">
        <td colspan="2" valign="top">
            <span style="font-size: 10pt;">
                <strong><center>TOTAL {{$value->nompresta}} ({{$i}} REGLEMENT(S))</center></strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
                <strong>{{number_format($total ?? "0", 0, ',', '.')}}</strong>
            </span>
        </td>
    </tr>
    <tr style="background: white; font-weight: bold; font-size: 11pt;">
        <td colspan="3" valign="top">
            <span style="font-size: 11pt;">
                &nbsp;
            </span>
        </td>
    </tr>
    <tr style="background: #002264; font-weight: bold; font-size: 11pt; color: white;">
        <td colspan="2" valign="top">
            <span style="font-size: 11pt;">
                <strong>MONTANT GLOBAL POUR {{$initial}} REGLEMENT(S)</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 13pt;">
                <strong>{{number_format($total_global ?? "0", 0, ',', '.')}}</strong>
            </span>
        </td>
    </tr>
</table>
