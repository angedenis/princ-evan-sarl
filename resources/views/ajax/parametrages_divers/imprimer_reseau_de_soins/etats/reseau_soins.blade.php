<?php
    use App\Models\All_model; $all_model = new All_model();
?>


<title>Réseau dédié</title>
<style>
    body { font-family: Arial, sans-serif; }
    .etat-header-table { width: 100%; margin-bottom: 0.5rem; }
    .etat-header-table td { vertical-align: top; }
    .etat-title-table {
        width: 100%;
        border-collapse: collapse;
        border: 0;
        margin-bottom: 0.5rem;
    }
    .etat-title-main {
        background: linear-gradient(90deg, #210c9a 60%, #58b8e5 100%);
        color: #fff;
        font-size: 1.5rem;
        font-weight: 900;
        border-radius: 10px;
        padding: 0.7rem 0;
        text-align: center;
        letter-spacing: 1px;
        box-shadow: 0 2px 8px 0 rgba(33,12,154,0.13);
    }
    .etat-title-dedie {
        background: linear-gradient(90deg, #210c9a 60%, #e55a58 100%);
        color: #fff;
        font-size: 1.5rem;
        font-weight: 900;
        border-radius: 10px;
        padding: 0.7rem 0;
        text-align: center;
        letter-spacing: 1px;
        box-shadow: 0 2px 8px 0 rgba(229,90,88,0.13);
    }
    .etat-info-table {
        width: 100%;
        margin-bottom: 1.2rem;
        font-size: 1.1rem;
    }
    .etat-info-table td { padding: 0.2rem 0.5rem; }
    .etat-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1.2rem;
        background: #fff;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.10);
        border-radius: 8px;
        overflow: hidden;
    }
    .etat-table th, .etat-table td {
        border: 1px solid #e3e8f7;
        padding: 0.5rem 0.7rem;
        font-size: 11pt;
        text-align: left;
    }
    .etat-table th {
        background: #e1f4fb;
        font-size: 1.1rem;
        font-weight: 700;
        color: #210c9a;
        text-align: center;
    }
    .etat-section-title {
        background: #210c9a;
        color: #fff;
        font-size: 1.1rem;
        font-weight: 700;
        text-align: center;
        border-radius: 6px;
        padding: 0.3rem 0;
        margin: 0.5rem 0;
        letter-spacing: 0.5px;
    }
    .etat-categ-title {
        background: #e1f4fb;
        color: #210c9a;
        font-size: 1.1rem;
        font-weight: 700;
        text-align: center;
        border-radius: 6px;
        padding: 0.3rem 0;
        margin: 0.5rem 0;
        letter-spacing: 0.5px;
    }
    @media print {
        .etat-card, .etat-table, .etat-title-main, .etat-title-dedie { box-shadow: none !important; }
        body { background: #fff !important; }
    }
</style>
<table class="etat-header-table">
    <tr>
        <td align="left">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td align="right">
            <span style="font-size: 9pt;">{{date_fr(date('Y-m-d'))}}</span>
        </td>
    </tr>
</table>
<table class="etat-info-table">
    <tr>
        <td style="font-size: 13pt;">SOCIETE : <strong>{{$nom_client}}</strong></td>
        <td style="font-size: 13pt;">PRODUIT : <strong>{{$libelle_produit}}</strong></td>
    </tr>
</table>
<table class="etat-title-table">
    <tr>
        <td class="etat-title-main">RESEAU DE SOINS PERMANENT</td>
    </tr>
</table>
<table class="etat-table">
    <thead>
        <tr>
            <th>PRESTATAIRE</th>
            <th>COMMUNE</th>
            <th>SITUATION GEOGRAPHIQUE</th>
            <th>CONTACT</th>
        </tr>
    </thead>
    <tbody>
        @php
            $commune1 = "";
            $codecateg1 = "";
            $n = 0;
        @endphp
        @foreach($donnees_reseau as $value)
            @php
                $n++;
                $commune = $value->commune;
                $codecateg = $value->codecateg;
            @endphp
            @if(($commune == '')&&($n == 1))
                <tr><td colspan="4"><br></td></tr>
                <tr><td class="etat-section-title" colspan="4">CENTRES SANS COMMUNE</td></tr>
                @php $commune1 = $value->commune; @endphp
            @endif
            @if($commune != $commune1)
                <tr><td colspan="4"><br><br></td></tr>
                <tr><td class="etat-section-title" colspan="4">{{$commune}}</td></tr>
                @php $commune1 = $value->commune; @endphp
            @endif
            @if($codecateg != $codecateg1)
                <tr><td class="etat-categ-title" colspan="4">{{$value->libcateg}}</td></tr>
                @php $codecateg1 = $value->codecateg; @endphp
            @endif
            <tr>
                <td>{{$value->nompresta}}</td>
                <td>{{$commune1}}</td>
                <td>{{$value->sitgeo}}</td>
                <td>{{$value->tel}}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if(count($reseau_dedie) > 0)
    <table class="etat-title-table">
        <tr>
            <td class="etat-title-dedie">RESEAU DEDIE</td>
        </tr>
    </table>
    <table class="etat-table">
        <thead>
            <tr>
                <th>PRESTATAIRE</th>
                <th>COMMUNE</th>
                <th>SITUATION GEOGRAPHIQUE</th>
                <th>CONTACT</th>
            </tr>
        </thead>
        <tbody>
            @php $n = 0; @endphp
            @foreach($reseau_dedie as $value)
                @php
                    $n++;
                    $commune = $value->commune;
                    $codecateg = $value->codecateg;
                @endphp
                @if(($commune == '')&&($n == 1))
                    <tr><td colspan="4"><br></td></tr>
                    <tr><td class="etat-section-title" colspan="4">CENTRES SANS COMMUNE</td></tr>
                    @php $commune1 = $value->commune; @endphp
                @endif
                @if($commune != $commune1)
                    <tr><td colspan="4"><br><br></td></tr>
                    <tr><td class="etat-section-title" colspan="4">{{$commune}}</td></tr>
                    @php $commune1 = $value->commune; @endphp
                @endif
                @if($codecateg != $codecateg1)
                    <tr><td class="etat-categ-title" colspan="4">{{$value->libcateg}}</td></tr>
                    @php $codecateg1 = $value->codecateg; @endphp
                @endif
                <tr>
                    <td>{{$value->nompresta}}</td>
                    <td>{{$value->commune}}</td>
                    <td>{{$value->sitgeo}}</td>
                    <td>{{$value->tel}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@php exit; @endphp
