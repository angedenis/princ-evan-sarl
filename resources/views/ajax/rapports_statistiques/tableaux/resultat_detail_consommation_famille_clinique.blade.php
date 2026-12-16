@php
  use App\Models\All_model; $all_model = new All_model();
@endphp
<style>
  .tftable, .order.table {
    border-collapse: collapse;
    width: 100%;
    font-size: 15px;
    background: #f8fafc;
    margin-bottom: 1.5rem;
  }
  .tftable th, .tftable td, .order.table th, .order.table td {
    border: 1px solid #e2e8f0;
    padding: 8px 10px;
    text-align: left;
  }
  .tftable th, .order.table th {
    background: #eff5ff;
    color: #fff;
    font-weight: 700;
    font-size: 16px;
  }
  .order.table tr.info {
    background: #e0e7ff;
  }
  .order.table tr.default {
    background: #fff;
  }
  .order.table tr:hover {
    background: #f1f5f9;
  }
  .order.table tfoot tr, .order.table tr[bgcolor="#CECECE"], .order.table tr[bgcolor="#C0C0C0"] {
    background: #fbbf24 !important;
    color: #22223b !important;
  }
  .order.table tr[bgcolor="#CECECE"] {
    background: #f1f5f9 !important;
    color: #1e40af !important;
  }
  .order.table tr[bgcolor="#C0C0C0"] {
    background: #fde68a !important;
    color: #1e40af !important;
  }
  .tftable td strong, .order.table td strong {
    color: #3b82f6;
  }
  .tftable td {
    font-size: 16px;
  }
  .tftable {
    margin-bottom: 0.5rem;
  }
  @media (max-width: 900px) {
    .tftable, .order.table, .tftable th, .tftable td, .order.table th, .order.table td {
      font-size: 13px;
    }
  }
</style>
<div style="margin-bottom: 12px;">
    <button type="button" class="btn btn-primary" onclick="imprimerEtatConsommationFamilleClinique()">
        <i class="ti ti-printer me-1"></i> Imprimer l'état
    </button>
</div>
<div id="etat-consommation-famille-clinique">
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
      //var_dump($conso_par_client);exit();

      $netapyer1=0;
      $parsogemad1=0;
      $netapyer=0;
      $tot='';
      $parsogemad=0;
      $matricule2="0";
      $i=1;
      $fermeture="";
      //************************************************************************************************************
        foreach ($results as $value)
          {
                     $matricule1=$value->matricule;

                    if($matricule1!=$matricule2 )
                    {
                    echo $tot;
                    echo $fermeture."<br>";
                    echo"<table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
                        <thead class=\"thead\">
                            <th class=\"td\">N°</th>
                            <th class=\"td\">DATE</th>
                            <th class=\"td\">N° BON</th>
                            <th class=\"td\">MATRICULE</th>
                            <th class=\"td\">NOM PATIENT</th>
                            <th class=\"td\">PRESTATAIRE</th>
                            <th class=\"td\">AFFECTION</th>
                            <th class=\"td\">PRESCRIPTEUR</th>
                            <th class=\"td\">TOTAL MONTANT</th>
                            <th class=\"td\">NAP SOGEMAD</th>
                        </thead>
                        <tbody>";
                        $i=1;
                        $netapyer=0;
                        $nbre=0;
                        $parsogemad=0;
                      }
                    $prestataire=@$all_model->get_field_by_id('presta','nompresta','codpresta',$value->codpresta);
                    $medecin=@$all_model->get_field_by_id('medecin','nomedecin','codmed',$value->codmed);
                    $affection=@$all_model->get_affection($value->numbon);
                    //$assure_principal=$this->all_model->get_assure_principal($value->numfam);
                    //$=$this->all_model->get_liste_pathologie($value->numfam);
                    $color = $i % 2 == 0 ? "info" :"default";
                    echo "<tr class=$color>
                    <td>".$i."</td>
                    <td>".date_fr($value->datebon)."</td>
                    <td>".$value->numbon."</td>
                    <td>".$value->matricule."</td>
                    <td>".$value->nomassure."</td>
                    <td>".$prestataire."</td>";
                          echo "<td>";
                          $y=1;
                            foreach ($affection as $value1)
                              {
                                echo $y."-".$value1->libaff."<br>";
                                $y++;
                              }
                          echo "</td>";
                    echo "<td>".$medecin."</td>
                    <td>".number_format($value->montant,0,',',' ')."</td>
                    <td>".number_format($value->partsog,0,',',' ')."</td>";
                    $i++;
                $netapyer=$netapyer+$value->montant;
                $parsogemad=$parsogemad+$value->partsog;

                $matricule2=$value->matricule;
                $tot= "<tr bgcolor=\"#CECECE\" style=\"font-size: 16px; font-weight: bold;\">
                <td colspan=\"8\" style=\"text-align:right\">MONTANT (" .$value->nomassure. ") : </td>
                <td >".number_format($netapyer,0,',',' ')." </td>
                <td >".number_format($parsogemad,0,',',' ')." </td>
                </tr>";
                $fermeture="</tbody></table>";
                $netapyer1 += $value->montant;
                $parsogemad1 += $value->partsog;
          }
      echo $tot;

      echo "<tr bgcolor=\"#C0C0C0\" style=\"font-size: 16px; font-weight: bold;\">
                <td colspan=\"8\" style=\"text-align:right\">MONTANT TOTAL  : </td>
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
function imprimerEtatConsommationFamilleClinique() {
    var report = document.getElementById('etat-consommation-famille-clinique');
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
        '<title>État de consommation par famille clinique</title>' +
        styles +
        '<style>' +
        '@page{size:A4 landscape;margin:7mm}' +
        'body{margin:0;color:#1f2937;font:8pt/1.2 Arial,Helvetica,sans-serif}' +
        '.print-header{display:flex;justify-content:space-between;align-items:flex-end;border-bottom:1px solid #17365d;padding-bottom:3px;margin-bottom:6px}' +
        '.print-brand{font-size:11pt;font-weight:700;letter-spacing:.3px;color:#17365d}' +
        '.print-date{font-size:7pt;color:#64748b}' +
        '#etat-consommation-famille-clinique>center{display:block;margin:0 0 6px;font-size:12pt;font-weight:700;color:#17365d;text-align:left}' +
        '#etat-consommation-famille-clinique>center font{font-size:12pt!important;color:#17365d!important}' +
        '#etat-consommation-famille-clinique>br{display:none}' +
        '.tftable{width:100%!important;table-layout:fixed;margin:0 0 6px!important;background:#f8fafc!important;border-collapse:collapse}' +
        '.tftable td{padding:3px 4px!important;border:1px solid #cbd5e1!important;font-size:7pt!important;color:#334155;overflow-wrap:anywhere}' +
        '.tftable strong{color:#17365d!important}' +
        '.order.table{width:100%!important;table-layout:fixed;margin:0 0 5px!important;border-collapse:collapse;page-break-inside:auto;font-size:6.5pt!important}' +
        '.order.table th{background:#17365d!important;color:#fff!important;font-size:6.5pt!important;font-weight:700;text-transform:uppercase}' +
        '.order.table th,.order.table td{padding:2px 3px!important;border:1px solid #94a3b8!important;vertical-align:top;overflow-wrap:anywhere}' +
        '.order.table td{color:#1f2937}' +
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
