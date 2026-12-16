@php use App\Models\All_model; $all_model = new All_model();@endphp
<div align="center" style="height:auto;width:100%; margin-left:auto; margin-right:auto">
    <table>
      <tr>
        <td width="23%" ><img src="{{config('app.url')}}public/thm/img/logoweb.png" width="160" height="50" style="margin-bottom:0;"/></td>
        <td width="42%" style="text-align:center">
            <p>Abidjan Plateau Bd Delafosse,</p>
            <p>SICOGI CIté Esculape 2 Bat G</p>
            <p>2ème étage face BECEAO</p>
            <p>11 BP 1310 Abidjan 11 Tel. : (225)20 22 09 71</p>
            <p>Tel. : (225) 20 22 09 48 / Fax : (225) 20 22 09 56</p>
        </td>
        <td width="35%" style="text-align:center;">
            <p>REPUBLIQUE DE COTE D'IVOIRE</p>
            <p><em> Union-Discipline-Travail</em></p>
            <p>&nbsp;</p>
            <p style="font-size:13px"><strong>QUITTANCE DE SORTIE DE BONS<br><br>N&deg; {{ $codesortie }}</strong></p>
        </td>
      </tr>
    </table>
    <br>
    <table>
        <tr>
         <td><span><strong>OPERATEUR : {{ $nomcomp }}</strong></span></td>
          <td><p> <span><strong>DATE : {{ date_fr($dateRemise) }}</strong></span></p></td>
            <td><p>
              <span><strong>
                @if(!empty($matricule))
                  ASSURÉ : {{ $nomprestataire }}
                @else
                  PRESTATAIRE : {{ $nomprestataire }}
                @endif
              </strong></span>
            </p></td>        
        </tr>
    </table>
    <table>
        <tr>
          <td width="180px"><span>INTERVALLE DE BONS </span></td>
          <td><span><strong> Du N° &nbsp;<span>{{ $pLiass }}</span> &nbsp; Au N° &nbsp; <span>{{ $dLiass }}</span></strong></span></td>
          <td><span><strong>NOMBRE DE BONS SORTIES : <span><?php echo number_format($nombrBon, 0, '', ' ') ?> bon(s)</span></strong></span></td>
        </tr>
        <tr>
          <td><span>ANCIEN STOCK </span></td>
          <td colspan="2"><span><strong><?php echo number_format($stk0, 0, '', ' ') ?> bon(s)</strong></span></td>
        </tr>
        <tr>
          <td><span>NOUVEAU STOCK </span></td>
          <td colspan="2"><span><strong><?php echo number_format($nombrBon, 0, '', ' ') ?> bon(s) + <?php echo number_format($stk0, 0, '', ' '); ?> bon(s) = <?php echo number_format($nombrBon+$stk0, 0, '', ' '); ?> bon(s)</strong></span></td>
        </tr>
        <tr>
          <td colspan="3"><span><center><strong>NB : <i>Les numéros de bons doivent obligatoirement être utilisés dans le logiciel SOGEMAD SANTE, en suivant un ordre chronologique.</i></strong></center></span></td>
        </tr>
      </table>

        <table>
        <tr>
<td style="text-align:center">
  <span><strong>
    @if(!empty($matricule))
      ASSURÉ (DEMANDEUR)
    @else
      PRESTATAIRE (DEMANDEUR)
    @endif
  </strong></span>
</td>          <td style="text-align:center"><span><strong>SERVICE PRODUCTION</strong></span></td>
          <td style="text-align:center"><span><strong>SERVICE INFORMATIQUE</strong></span></td>
          <td style="text-align:center"><span><strong>DIRECTION TECHNIQUE</strong></span></td>
        </tr>
        <tr>
          <td></br></td>
          <td></br></br></br></td>
          <td></br></td>
          <td></td>
        </tr>

      </table>

      <hr style="height:-1px; width:100%; border:dashed" />

      <table>
        <tr>
          <td width="23%" ><img src="{{config('app.url')}}public/thm/img/logoweb.png" width="160" height="50" style="margin-bottom:0;"/></td>
          <td width="42%" style="text-align:center">
              <p>Abidjan Plateau Bd Delafosse,</p>
              <p>SICOGI CIté Esculape 2 Bat G</p>
              <p>2ème étage face BECEAO</p>
              <p>11 BP 1310 Abidjan 11 Tel. : (225)20 22 09 71</p>
              <p>Tel. : (225) 20 22 09 48 / Fax : (225) 20 22 09 56</p>
          </td>
          <td width="35%" style="text-align:center;">
              <p>REPUBLIQUE DE COTE D'IVOIRE</p>
              <p><em> Union-Discipline-Travail</em></p>
              <p>&nbsp;</p>
              <p style="font-size:13px"><strong>QUITTANCE DE SORTIE DE BONS<br><br>N&deg; {{ $codesortie }}</strong></p>
          </td>
        </tr>
      </table>
      <br>
      <table>
          <tr>
           <td><span><strong>OPERATEUR : {{ $nomcomp }}</strong></span></td>
            <td><p> <span><strong>DATE : {{ date_fr($dateRemise) }}</strong></span></p></td>
            <td><p>
              <span><strong>
                @if(!empty($matricule))
                  ASSURÉ : {{ $nomprestataire }}
                @else
                  PRESTATAIRE : {{ $nomprestataire }}
                @endif
              </strong></span>
            </p></td>  
          </tr>
      </table>
      <table>
          <tr>
            <td width="180px"><span>INTERVALLE DE BONS </span></td>
            <td><span><strong> Du N° &nbsp;<span>{{ $pLiass }}</span> &nbsp; Au N° &nbsp; <span>{{ $dLiass }}</span></strong></span></td>
            <td><span><strong>NOMBRE DE BONS SORTIES : <span><?php echo number_format($nombrBon, 0, '', ' ') ?> bon(s)</span></strong></span></td>
          </tr>
          <tr>
            <td><span>ANCIEN STOCK </span></td>
            <td colspan="2"><span><strong><?php echo number_format($stk0, 0, '', ' ') ?> bon(s)</strong></span></td>
          </tr>
          <tr>
            <td><span>NOUVEAU STOCK </span></td>
            <td colspan="2"><span><strong><?php echo number_format($nombrBon, 0, '', ' ') ?> bon(s) + <?php echo number_format($stk0, 0, '', ' '); ?> bon(s) = <?php echo number_format($nombrBon+$stk0, 0, '', ' '); ?> bon(s)</strong></span></td>
          </tr>
          <tr>
            <td colspan="3"><span><center><strong>NB : <i>Les numéros de bons doivent obligatoirement être utilisés dans le logiciel SOGEMAD SANTE, en suivant un ordre chronologique.</i></strong></center></span></td>
          </tr>
        </table>

          <table>
          <tr>
            <td style="text-align:center">
  <span><strong>
    @if(!empty($matricule))
      ASSURÉ (DEMANDEUR)
    @else
      PRESTATAIRE (DEMANDEUR)
    @endif
  </strong></span>
</td>
            <td style="text-align:center"><span><strong>SERVICE PRODUCTION</strong></span></td>
            <td style="text-align:center"><span><strong>SERVICE INFORMATIQUE</strong></span></td>
            <td style="text-align:center"><span><strong>DIRECTION TECHNIQUE</strong></span></td>
          </tr>
          <tr>
            <td></br></td>
            <td></br></br></br></td>
            <td></br></td>
            <td></td>
          </tr>

        </table>
</div>
<style>
    table {
      width: 100%;
      border: 1px solid rgb(121, 121, 122);
      border-collapse: collapse;
      font-size: 12px;
    }

    th, td {
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
      border-radius:5px;
    }

    @media (max-width: 600px) {
      th, td {
        display: block;
        width: 100%;
        border-radius:5px;
      }
    }

    table, caption, th, td {
        border: 1px solid rgb(121, 121, 122);
        border-collapse: collapse;
        font-size: 14px;
        border-radius:5px;
    }
    caption, th, td {
        padding: 3px;
    }
  </style>
