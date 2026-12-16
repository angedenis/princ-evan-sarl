<!DOCTYPE html>
<html>
<head>
    <title>Bordéreau de commande de bons</title>
    <style type="text/css">
        table, caption, th, td {
            border: 1px solid rgb(121, 121, 122);
            border-collapse: collapse;
            font-size: 13px;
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
</head>
<body>
<?php $all_model = new \App\Models\All_model(); ?>
@if(!empty($infos_detail_commande) && !empty($infos_commande))
    <table width="100%">
        <tr>
            <td>
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
            </td>
        </tr>
    </table>
    <br/>
    <caption>BORDEREAU DE COMMANDE DE BON</caption>
    <br/>
    <table width="50%">
        <tr>
            <td style="text-align:right; width:40%">N° de commande</td>
            <td style="text-align:center; width:60%">{{ isset($infos_commande[0]->codecmde) ? $infos_commande[0]->codecmde : 'N/A' }}</td>
        </tr>
        <tr>
            <td style="text-align:right">Date de la commande</td>
            <td style="text-align:center">{{ isset($infos_commande[0]->datecmde) ? date_fr($infos_commande[0]->datecmde) : 'N/A' }}</td>
        </tr>
        <tr>
            <td style="text-align:right">Fournisseur</td>
            <td style="text-align:center">
                @php
                    $nom_fournisseur = isset($infos_commande[0]->numfrs) ? $all_model->get_field_by_id('fournisseurbon', 'nomfrs', 'numfrs', $infos_commande[0]->numfrs) : '';
                @endphp
                {{ $nom_fournisseur ?: 'N/A' }}
            </td>
        </tr>
    </table>
    <br>
    <table width="100%">
        <thead>
            <th width="5%">N°</th>
            <th width="70%">Désignation</th>
            <th width="25%">Quantité</th>
        </thead>
        <tbody></tbody>
        @php
            $i=1;
            $total=0;
        @endphp

        @foreach ($infos_detail_commande as $value)
            @php
                $infos_typebon = $all_model->get_table_where('typebon', 'codtypbon', $value->codtypbon);
                $designation = !empty($infos_typebon[0]) ? trim($infos_typebon[0]->LIBTYPBON) : 'Type de bon inconnu';
            @endphp
            <tr>
                <td>{{ $i }}</td>
                <td>{{ $designation }}</td>
                <td style="text-align:center">{{ isset($value->qtetypbon) ? (int)$value->qtetypbon : 0 }}</td>
            </tr>
            @php
                $total += isset($value->qtetypbon) ? (int)$value->qtetypbon : 0;
                $i++;
            @endphp
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" style="text-align:right">Total quantité</th>
                <th style="text-align:center">{{ $total }}</th>
            </tr>
        </tfoot>
    </table>
@else
    <table width="100%">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
            </td>
        </tr>
        <tr>
            <td>
                <br>
                <strong>Pas de données pour cette commande.</strong><br>
                <p>Vérifiez que la commande demandée existe et contient des détails.</p>
            </td>
        </tr>
    </table>
@endif


-----------------------------------------------------------------------------------------------------------------------------------


@if(!empty($infos_detail_commande) && !empty($infos_commande))
    <table width="100%">
        <tr>
            <td>
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
            </td>
        </tr>
    </table>
    <br/>
    <caption>BORDEREAU DE COMMANDE DE BON</caption>
    <br/>
    <table width="50%">
        <tr>
            <td style="text-align:right; width:40%">N° de commande</td>
            <td style="text-align:center; width:60%">{{ isset($infos_commande[0]->codecmde) ? $infos_commande[0]->codecmde : 'N/A' }}</td>
        </tr>
        <tr>
            <td style="text-align:right">Date de la commande</td>
            <td style="text-align:center">{{ isset($infos_commande[0]->datecmde) ? date_fr($infos_commande[0]->datecmde) : 'N/A' }}</td>
        </tr>
        <tr>
            <td style="text-align:right">Fournisseur</td>
            <td style="text-align:center">
                @php
                    $nom_fournisseur = isset($infos_commande[0]->numfrs) ? $all_model->get_field_by_id('fournisseurbon', 'nomfrs', 'numfrs', $infos_commande[0]->numfrs) : '';
                @endphp
                {{ $nom_fournisseur ?: 'N/A' }}
            </td>
        </tr>
    </table>
    <br>
    <table width="100%">
        <thead>
            <th width="5%">N°</th>
            <th width="70%">Désignation</th>
            <th width="25%">Quantité</th>
        </thead>
        <tbody></tbody>
        @php
            $i=1;
            $total=0;
        @endphp

        @foreach ($infos_detail_commande as $value)
            @php
                $infos_typebon = $all_model->get_table_where('typebon', 'codtypbon', $value->codtypbon);
                $designation = !empty($infos_typebon[0]) ? trim($infos_typebon[0]->LIBTYPBON) : 'Type de bon inconnu';
            @endphp
            <tr>
                <td>{{ $i }}</td>
                <td>{{ $designation }}</td>
                <td style="text-align:center">{{ isset($value->qtetypbon) ? (int)$value->qtetypbon : 0 }}</td>
            </tr>
            @php
                $total += isset($value->qtetypbon) ? (int)$value->qtetypbon : 0;
                $i++;
            @endphp
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" style="text-align:right">Total quantité</th>
                <th style="text-align:center">{{ $total }}</th>
            </tr>
        </tfoot>
    </table>
@else
    <table width="100%">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
            </td>
        </tr>
        <tr>
            <td>
                <br>
                <strong>Pas de données pour cette commande.</strong><br>
                <p>Vérifiez que la commande demandée existe et contient des détails.</p>
            </td>
        </tr>
    </table>
@endif
</body>
</html>
