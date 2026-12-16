@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<title>BORDEREAU DE PAIE DU MOIS DE : {{$titre_document}}</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center>BORDEREAU DE PAIE DU MOIS DE : <span style="font-weight: 900;">{{$titre_document}}</span></center></strong>
            </div>
        </td>
    </tr>
</table>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>PRESTATAIRE</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>MONTANT</strong>
            </span>
        </td>
    </tr>
    @php $i = 0; $total = 0; @endphp
    @foreach($donnees_bordereau_paie_login as $value)
    <tr>
        <td valign="top">
            <span style="font-size: 10pt;">
                {{$value->codpresta}} - {{$value->nompresta}}
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
            {{number_format($value->montpaye ?? "0", 0, ',', '.')}}
            </span>
        </td>
    </tr>
    @php
        $i++;
        $total += $value->montpaye;
    @endphp
    @endforeach
    <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong><center>TOTAL DU BORDEREAU DE PAIE</center></strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>{{number_format($total ?? "0", 0, ',', '.')}}</strong>
            </span>
        </td>
    </tr>
</table>

<span style="font-size: 8pt;"><i>Nombre de ligne(s) : {{$i}}</i></span><br><br>
