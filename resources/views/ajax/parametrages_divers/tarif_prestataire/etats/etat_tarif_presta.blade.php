<?php
    use App\Models\All_model; $all_model = new All_model();
?>

<title>Etat de règlement de fonds maladie</title>
<!-- ORIENTATION DE LA PAGE EN PAYSAGE -->
<style>
    @page { size: landscape; }
</style>
<?php if(count($donnees_tarifs_du_prestataire) > 0){ ?>
    <table width="100%" border="0">
        <tr>
            <td align="left" valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
            </td>
            <td align="right" valign="top">
                <span style="font-size: 9pt;">{{date_fr(date('Y-m-d'))}}</span>
            </td>
        </tr>
    </table><br>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #e1f4fb;">
        <tr>
            <td valign="top">
                <span style="font-size: 13pt;">
                    <strong><center>TARIFS DU PRESTATAIRE</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="right">
        <tr>
            <td valign="top" style="text-align: left; font-size: 12pt;">
                Prestataire : <strong>{{$codpresta}} - {{$all_model->get_field_by_id('presta', 'nompresta', 'codpresta', $codpresta)}}</strong>
            </td>
            <td valign="top" style="text-align: left; font-size: 12pt;">
                Type de tarif : <strong>{{$type_tarif}}</strong>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0;">
        <thead>
            <tr style="background: #e1f4fb;">
                <th>CODE GARANTIE</th>
                <th>LIBELLE GARANTIE</th>
                <th>MONTANT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donnees_tarifs_du_prestataire as $value)
            <tr>
                <td>
                    <span style='font-size: 10pt;'>{{$value->codgaran}}</span>
                </td>
                <td>
                    <span style='font-size: 10pt;'>{{$value->libgaran}}</span>
                </td>
                <td>
                    <strong><span style='width: 100%;'>{{number_format($value->mtjour, 0, ',', '.')}}</span></strong>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
<?php }else{ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
        <tr>
            <td valign="top">
                <br>
                Aucun tarif trouvé.
            </td>
        </tr>
    </table>
<?php } ?>