@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
<div style="margin-bottom: 12px;">
    <button type="button" class="btn btn-primary" onclick="imprimerEtatConsommationFamillePharmacie()">
        <i class="ti ti-printer me-1"></i> Imprimer l'état
    </button>
</div>
<div id="etat-consommation-famille-pharmacie">
@if(!empty($results))
    <center><font size="+2" color="#010101">{{ $title }}</font></center>
    <br/>
    <table width="1500" class="tftable" >
        <tr>
          <td style="font-size:18px">CLIENT: <strong><?=$info_assure[0]->nomcli;?></strong></td>
          <td style="font-size:18px">FAMILLE: <strong><?=$numfam;?></strong></td>
          <td style="font-size:18px">TEL. ADH. PRINC.: <strong><?=$info_assure[0]->tel;?></strong></td>
          <td width="200" style="font-size:15px"><?php if( $date_debut!='') echo ' PERIODE DU : <strong>' .date_fr($date_debut) ;  ?></strong></td>
          <td width="300" style="font-size:15px"><?php if( $date_fin!='') echo 'AU : <strong>'.date_fr($date_fin);  ?></strong></td>
          </tr>
      </table><br />
      <?php
        $netapyer1=0;
        $parsogemad1=0;
        $netapyer=0;
        $tot='';
        $parsogemad=0;
        $matricule2="";
        $i=1;
        $fermeture="";
        $cpteur = 0 ;
        //************************************************************************************************************
        foreach ($results as $value)
            {
                    $matricule1=$value->matricule;
                    $netapyer1=$netapyer1+$value->mtbon;
                        $parsogemad1=$parsogemad1+$value->partsogemad;

                    if($matricule1!=$matricule2)
                    {
                        echo $tot;
                        $fermeture;
                        $netapyer=0;
                        $tot="";
                        $parsogemad=0;
                        echo"<table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
                            <thead class=\"thead\">
                                <th class=\"td\">N°</th>
                                <th class=\"td\">DATE</th>
                                <th class=\"td\">N° BON</th>
                                <th class=\"td\">MATRICULE</th>
                                <th class=\"td\">NOM PATIENT</th>
                                <th class=\"td\">PRESTATAIRE</th>
                                <th class=\"td\">MEDICAMENT</th>
                                <th class=\"td\">TOTAL MONTANT</th>
                                <th class=\"td\">NAP SOGEMAD</th>
                            </thead>
                            <tbody>";
                            $i=1;
                        }
                    $medicament=$all_model->get_medicament_pharm($value->numbon);
                    $color = $i % 2 == 0 ? "info" :"default";
                    echo "<tr class=$color>
                    <td>".$i."</td>
                    <td>".date_fr($value->Dateservi)."</td>
                    <td>".$value->numbon."</td>
                    <td>".$value->matricule."</td>
                    <td>".$value->nomassure."</td>
                    <td>".$value->nompresta."</td>";
                            echo "<td>";
                            $y=1;
                            foreach ($medicament as $value1)
                                {
                                echo $y."-".$value1->pr_nom."  [".$value1->prixuni."  X  ".$value1->qteserv." ] <br>";
                                $y++;
                                }
                            echo "</td>";
                    echo "<td>".number_format($value->mtbon,0,',',' ')."</td>
                    <td>".number_format($value->partsogemad,0,',',' ')."</td>
                    </tr>";
                    $i++;
                $netapyer=$netapyer+$value->mtbon;
                $parsogemad=$parsogemad+$value->partsogemad;

                $tot= "<tr bgcolor=\"#CECECE\" style=\"font-size: 16px; font-weight: bold;\">
                <td colspan=\"7\" style=\"text-align:right\">MONTANT (" .$value->nomassure. ") : </td>
                <td >".number_format($netapyer,0,',',' ')." </td>
                <td >".number_format($parsogemad,0,',',' ')." </td>
                </tr>";

                $matricule2=$value->matricule;

                $fermeture="</tbody></table>";

            }

            echo $tot;

        echo "<tr bgcolor=\"#C0C0C0\" style=\"font-size: 16px; font-weight: bold;\">
                <td colspan=\"7\" style=\"text-align:right\">MONTANT TOTAL  : </td>
                <td >".number_format($netapyer1,0,',',' ')." </td>
                <td >".number_format($parsogemad1,0,',',' ')." </td>
        </tr>
        </tbody>
        </table>";
        ?>
@else
<table width="1500"  >
    <tr>
      <td width="200" style="font-size:18px">Pas de données.</td>
    </tr>
</table>
@endif
</div>
<script>
function imprimerEtatConsommationFamillePharmacie() {
    var report = document.getElementById('etat-consommation-famille-pharmacie');
    if (!report) {
        return;
    }

    var printWindow = window.open('', '_blank');
    if (!printWindow) {
        window.alert("Autorisez les fenêtres contextuelles pour imprimer l'état.");
        return;
    }

    var styles = Array.prototype.map.call(
        document.querySelectorAll('link[rel="stylesheet"], style'),
        function (style) {
            if (style.tagName.toLowerCase() === 'link') {
                return '<link rel="stylesheet" href="' + style.href.replace(/"/g, '&quot;') + '">';
            }
            return style.outerHTML;
        }
    ).join('');
    var generatedAt = new Date().toLocaleString('fr-FR');

    printWindow.document.open();
    printWindow.document.write(
        '<!doctype html><html><head><meta charset="utf-8">' +
        '<base href="' + document.baseURI.replace(/"/g, '&quot;') + '">' +
        '<title>État de consommation par famille pharmacie</title>' +
        styles +
        '<style>' +
        '@page{size:A4 landscape;margin:7mm}' +
        'body{margin:0;color:#1f2937;font:8pt/1.2 Arial,Helvetica,sans-serif}' +
        '.print-header{display:flex;justify-content:space-between;align-items:flex-end;border-bottom:1px solid #17365d;padding-bottom:3px;margin-bottom:6px}' +
        '.print-brand{font-size:11pt;font-weight:700;letter-spacing:.3px;color:#17365d}' +
        '.print-date{font-size:7pt;color:#64748b}' +
        '#etat-consommation-famille-pharmacie>center{display:block;margin:0 0 6px;font-size:12pt;font-weight:700;color:#17365d;text-align:left}' +
        '#etat-consommation-famille-pharmacie>center font{font-size:12pt!important;color:#17365d!important}' +
        '#etat-consommation-famille-pharmacie>br{display:none}' +
        '.tftable{width:100%!important;table-layout:fixed;margin:0 0 6px!important;background:#f8fafc!important;border-collapse:collapse}' +
        '.tftable td{padding:3px 4px!important;border:1px solid #cbd5e1!important;font-size:7pt!important;color:#334155;overflow-wrap:anywhere}' +
        '.tftable strong{color:#17365d!important}' +
        '.order.table{width:100%!important;table-layout:fixed;margin:0 0 5px!important;border-collapse:collapse;page-break-inside:auto;font-size:6.5pt!important}' +
        '.order.table th{background:#17365d!important;color:#fff!important;font-size:6.5pt!important;font-weight:700;text-transform:uppercase}' +
        '.order.table th,.order.table td{padding:2px 3px!important;border:1px solid #94a3b8!important;vertical-align:top;overflow-wrap:anywhere}' +
        '.order.table td{color:#1f2937}' +
        '.order.table td:nth-child(7){font-size:6pt!important}' +
        '.order.table tbody tr:nth-child(even){background:#f1f5f9!important}' +
        '.order.table tr[bgcolor="#CECECE"] td{background:#e2e8f0!important;color:#17365d!important;font-weight:700}' +
        '.order.table tr[bgcolor="#C0C0C0"] td{background:#dbeafe!important;color:#17365d!important;font-weight:700}' +
        '.order.table tr{page-break-inside:auto;page-break-after:auto}' +
        '.order.table{break-inside:auto}' +
        '.order.table thead{display:table-header-group}' +
        'td,th{-webkit-print-color-adjust:exact;print-color-adjust:exact}' +
        '</style></head><body>' +
        '<header class="print-header"><div class="print-brand">SOGEMAD</div><div class="print-date">Édité le ' + generatedAt + '</div></header>' +
        report.innerHTML +
        '</body></html>'
    );
    printWindow.document.close();
    window.setTimeout(function () {
        if (printWindow.closed) {
            return;
        }
        printWindow.focus();
        printWindow.print();
    }, 700);
}
</script>
