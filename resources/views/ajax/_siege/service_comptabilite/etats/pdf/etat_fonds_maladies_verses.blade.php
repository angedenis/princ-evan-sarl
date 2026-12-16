<?php
    use App\Models\All_model; $all_model = new All_model();
    // var_dump($donnees); exit;
?>

<title>Etat de règlement de fonds maladie</title>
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
                    <strong><center>ETAT DES REGLEMENTS DES FONDS MALADIES</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="right">
        <tr>
            <td valign="top" style="text-align: left; font-size: 12pt;">
                Client : <strong>{{$num_societe_fonds_maladie}} - {{$nom_societe_fonds_maladie}}</strong>
            </td>
            <td valign="top" style="text-align: left; font-size: 12pt;">
                Période : Du <strong>{{date_fr($date_debut)}}</strong> au <strong>{{date_fr($date_fin)}}</strong>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0;">
        <thead>
            <tr style="background: #e1f4fb;">
                <th>LIBELLE</th>
                <th>BENEFICIAIRE</th>
                <th>DATE</th>
                <th>MOIS</th>
                <th>MODE</th>
                <th>MONTANT</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($donnees as $value)
            @php
                $periode = date('Y-m', strtotime($value->datexe));
            @endphp
            <tr>
                <td>
                    <span style='font-size: 10pt;'>{{$value->libel}}</span>
                </td>
                <td>
                    <span style='font-size: 10pt;'>{{$value->ndest}}</span>
                </td>
                <td>
                    <span style='font-size: 10pt;'><strong>{{date_fr($value->datenregistre)}}</strong></span>
                </td>
                <td>
                    <span style='font-size: 10pt;'>{{libelle_periode($periode)}}</span>
                </td>
                <td>
                    <span style='font-size: 10pt;'>{{$all_model->get_field_by_id('typencais', 'libtypencais', 'typencais', $value->typencais)}}</span>
                    @if($value->typencais == 3)
                        :<br><strong>{{$value->ncpte}}</strong>
                    @endif
                </td>
                <td>
                    <strong><span style='width: 100%;'>{{number_format($value->mtpreleve, 0, ',', '.')}}</span></strong>
                </td>
            </tr>
            @php $total += $value->mtpreleve; @endphp
            @endforeach
            <tr>
                <td colspan="5" style="text-align: left; font-weight: bold;">TOTAL</td>
                <td><span style="font-size: 14pt; width: 100%; text-align: left;" ><strong>{{number_format($total, 0, ',', '.')}}</strong></span></td>
            </tr>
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
                Aucune facture trouvée.
            </td>
        </tr>
    </table>
<?php } ?>