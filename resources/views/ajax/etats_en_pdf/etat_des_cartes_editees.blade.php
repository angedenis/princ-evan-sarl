@if(!empty($cartes_editees))
<title>Etat des cartes editees</title>
        <table class="report-header" width="100%">
            <tr>
                <td class="header-logo">
                    <img class="logo" src="{{config('app.url')}}public/thm/img/logoweb.png">
                </td>
                <td class="header-title">
                    <div class="title">Etat des cartes editees</div>
                    <div class="subtitle">Du : {{ date_fr($date_debut) }} Au : {{ date_fr($date_fin) }}</div>
                </td>
            </tr>
        </table>
        <br/>
        <table class="report-table" width="100%">
            <thead>
                <tr>
                    <th width="5%">N°</th>
                    <th width="70%">Client</th>
                    <th width="25%">Nombre de cartes</th>
                </tr>
            </thead>
            <tbody>
            @php
                $i=1;
                $total=0;
            @endphp

            @foreach ($cartes_editees as $value)
                <tr>
                    <td class="cell-center">{{ $i }}</td>
                    <td>{{ $value->nomcli }}</td>
                    <td class="cell-center">{{ $value->nbre }}</td>
                </tr>
                @php
                    $i++;
                    $total=$total+$value->nbre;
                @endphp
            @endforeach
                <tr class="total-row">
                    <td colspan="2" class="cell-right">Nombre Total de Cartes Editees</td>
                    <td class="cell-center">{{ number_format($total,0,',',' ') }}</td>
                </tr>
            </tbody>
        </table>
@else
    <table class="report-header" width="100%">
        <tr>
            <td valign="top">
                <img class="logo" src="{{config('app.url')}}public/thm/img/logoweb.png">
            </td>
        </tr>
        <tr>
            <td>
                <br>
                Aucune carte n'a ete imprimee au cours de la periode que vous avez precise.<br>
            </td>
        </tr>
    </table>
@endif

<style type="text/css">
    body {
        font-family: Arial, sans-serif;
        color: #1f2a37;
    }

    .report-header {
        border-collapse: collapse;
        margin-bottom: 6px;
    }

    .header-logo {
        width: 20%;
    }

    .logo {
        width: 130px;
        height: 50px;
        border-radius: 6px;
    }

    .header-title {
        text-align: right;
        vertical-align: middle;
    }

    .title {
        font-size: 16px;
        font-weight: bold;
        color: #1f4a63;
    }

    .subtitle {
        font-size: 12px;
        color: #4b5563;
    }

    .report-table {
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .report-table th,
    .report-table td {
        border: 1px solid #9aa4b2;
        padding: 5px 6px;
    }

    .report-table thead th {
        background-color: #e6eef5;
        color: #1f4a63;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        font-size: 11.5px;
    }

    .report-table tbody tr:nth-child(odd) {
        background-color: #f7fafc;
    }

    .report-table tbody tr:nth-child(even) {
        background-color: #ffffff;
    }

    .cell-center {
        text-align: center;
    }

    .cell-right {
        text-align: right;
    }

    .total-row td {
        font-weight: bold;
        background-color: #e9f4ff;
    }
</style>
