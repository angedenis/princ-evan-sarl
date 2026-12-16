<?php
    use App\Models\All_model; $all_model = new All_model();
    $total_entree = 0; $total_sortie = 0;
?>

<title>Etat des entrées et sorties globales</title>
<!-- ORIENTATION DE LA PAGE EN PAYSAGE -->
<style>
    @page { size: landscape; }
</style>
<?php if(count($donnees) > 0){ ?>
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
                    <strong><center>ETAT DES ENTREES ET SORTIES GLOBALES</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <br>
    <table width="100%" border="0" align="right">
        <tr>
            <td valign="top" style="text-align: left; font-size: 12pt; font-weight: bold;">
                Période : Du {{date_fr($date_debut)}} au {{date_fr($date_fin)}}
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0;">
        <thead>
            <tr style="background: #e1f4fb;">
                <th>DATE</th>
                <th>OPERATION</th>
                <th>DESTINATAIRE</th>
                <th>ENTREE</th>
                <th>SORTIE</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donnees as $value)
            @php
                if($value->codoper == '99'){$class_strong = " font-weight: bold;";}else{$class_strong = "";}
                if($value->action == 'enc'){$montant_entree = number_format($value->mtpreleve, 0, ',', '.'); $total_entree = $total_entree + $value->mtpreleve; $montant_sortie = "";}
                if($value->action == 'sortie'){$montant_entree = ""; $montant_sortie = number_format($value->mtpreleve, 0, ',', '.'); $total_sortie = $total_sortie + $value->mtpreleve;;}
                if($montant_entree == ""){}else{$montant_entree = "<span style='font-size: 10pt; width: 100%; color: green;".$class_strong."'><strong>+".$montant_entree."</strong></span>";}
                if($montant_sortie == ""){}else{$montant_sortie = "<span style='font-size: 10pt; width: 100%; color: red;'><strong>-".$montant_sortie."</strong></span>";}
            @endphp
            <tr>
                <td>
                    <span style='font-size: 10pt; width: 100%;'><strong>{{date_fr($value->datenregistre)}}</strong></span>
                </td>
                <td>
                    <span style='font-size: 10pt; width: 100%;{{$class_strong}}'>{{$value->libel}}</span>
                </td>
                <td>
                    <span style='font-size: 10pt; width: 100%;'>{{$value->ndest}}</span>
                </td>
                <td>
                    <?=$montant_entree;?>
                </td>
                <td>
                    <?=$montant_sortie;?>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">TOTAL</th>
                <th><span style="font-size: 14pt; width: 100%; color: green;"><strong>+{{number_format($total_entree, 0, ',', '.')}} F.CFA</strong></span></th>
                <th><span style="font-size: 14pt; width: 100%; color: red;"><strong>-{{number_format($total_sortie, 0, ',', '.')}} F.CFA</strong></span></th>
            </tr>
            <tr style="background: #e1f4fb;">
                <th colspan="3">BALANCE</th>
                <th colspan="2"><span style="font-size: 14pt; width: 100%;"><strong>{{number_format($total_entree - $total_sortie, 0, ',', '.')}} F.CFA</strong></span></th>
            </tr>
        </tfoot>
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
                Aucune facture trouvée.
            </td>
        </tr>
    </table>
<?php } ?>
