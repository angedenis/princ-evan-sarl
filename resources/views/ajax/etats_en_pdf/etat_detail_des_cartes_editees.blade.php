@if(!empty($cartes_editees))
<title>Etat des cartes éditées</title>
        <table width="100%">
            <tr>
                <td>
                    <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                </td>
            </tr>
        </table>
        <br/>
        <caption>Etat Détaillé des cartes éditées Du :  {{ date_fr($date_debut) }} Au : {{ date_fr($date_fin) }}</caption>
        <br/>
        <table width="100%">
            <thead style="text-align:left">
                <th width="5%">N°</th>
                <th width="8%" style="text-align:left">Famille</th>
                <th width="16%" style="text-align:left">Matricule</th>
                <th width="61%" style="text-align:left">Nom De L'Assuré</th>
                <th width="10%" style="text-align:left">Date Impression</th>
            </thead>
            <tbody>
            @php
                $i=1;
                $total=0;
            @endphp

            @foreach ($cartes_editees as $value)
                <tr>
                    <td style="text-align:right">{{ $i }}</td>
                    <td style="text-align:center">{{ $value->numfam }}</td>
                    <td>{{ $value->matricule }}</td>
                    <td>{{ $value->nomassure }}</td>
                    <td>{{ date_fr($value->dateditioncarte) }}</td>
                </tr>
                @php
                    $i++;
                @endphp
            @endforeach
            </tbody>
        </table>
@else
    <table width="100%">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
        </tr>
        <tr>
            <td>
                <br>
                Aucune carte n'a été imprimée au cours de la période que vous avez précisé.<br>
            </td>
        </tr>
    </table>
@endif

<style type="text/css">
    table, caption, th, td {
        border: 1px solid rgb(121, 121, 122);
        border-collapse: collapse;
        font-size: 12px;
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
