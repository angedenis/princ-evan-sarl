@php use App\Models\All_model; $all_model = new All_model();@endphp
<div align="center" style="height:auto;width:90%; margin-left:auto; margin-right:auto">
    <div style="" >

    <br />
    <table width="90%" border="0" style="text-align:justify">
      <tr>
        <td colspan="3"><img src="{{config('app.url')}}public/thm/img/logoweb.png" width="160" height="50" style="margin-bottom:0;"/></td>
        <td width="74%" align="center"><span style="border:solid; font-size:18px">BORDEREAU DE REGLEMENT DE FACTURE  </span></td>
        <td width="11%"><?php echo $date1 = date('d/m/Y')?></td>
      </tr>
    </table>
    <table width="80%" border="0" style="text-align:justify">
      <tr>
        <td><p>&nbsp;</p>
        <h5>N° CHEQUE : <?php echo ' '.$numcheq?></h5>
         <h5>PRESTATAIRE :<?php echo ' '.$nompresta?></h5>
          </td>
        </tr>
    </table>

    <div  style="width:100%" align="center">

        <?php 			 $entete ='<table width="100%" class="order table table-bordered table-condensed" align="right" >
                       <thead class="thead">
                       <th class="td">Client</th>
                            <th class="td">Reférence fact.</th>
                            <th class="td">N° Sinistre</th>
                            <th class="td">N° Reglement</th>
                            <th class="td">Date depot</th>
                            <th class="td">Montant Sinistre</th>
                             <th class="td">Montant payé</th>
                            <th class="td">Montant rejet</th>
                            <th class="td">Date cheque</th>
                       </thead>
                       <tbody>';
                       $fintable='';



                                   $i=0;
                                   $reglement2='';
                                   $totnumregle=0;
                                   $totnumcheque=0;

                                       foreach($result as $row)
                                           {



                                   $reglement= $row->numregle;
                                   if ($reglement != $reglement2)
                                   {
                                       echo $fintable;
                                       echo '<div align="left" > <h5>  N° REGLEMENT :'.$reglement.'</h5></div>';
                                       echo $entete;
                                       $totnumregle=0;
                                       $reglement2=$row->numregle;
                                   }


               $nomcli = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $row->numcli);
                           $color = $i % 2 == 0 ? "info" :"default";
                       echo "<tr class=$color>

                               <td class=\"td\">".$nomcli."</td>
                               <td class=\"td\">".$row->refact."</td>
                               <td class=\"td\">".$row->numrecep."</td>
                               <td class=\"td\">".$row->numregle."</td>
                               <td class=\"td\">".date_fr($row->datdep)."</td>
                               <td class=\"td\">".number_format($row->montdepot,0,',',' ')."</td>
                               <td class=\"td\">".number_format($row->montpaye,0,',',' ')."</td>
                               <td class=\"td\">".number_format($row->montrejet,0,',',' ')."</td>
                               <td class=\"td\">".date_fr($row->datecheq)."</td>
                             </tr>";
                                             $i++;

                           @$totnumregle=$totnumregle+$row->montpaye;
                           @$totnumcheque=$totnumcheque+$row->montpaye;
               $fintable='<tr>

                           <td colspan="6" style="text-align:right"><h5> TOTAL N° REGLEMENT : '.$reglement.'</h5></td>
                           <td class="td"><h5>'.number_format($totnumregle,0,',',' ').' </h5> </td>
                           <td></td>
                            <td></td>
                           </tr>
                           </tbody>
                              </table>';


                                               }


                                   ?>
                           <tr>

                        <td colspan="6" style="text-align:right"><h5> TOTAL N° REGLEMENT : <?php echo $reglement?></h5></td>
                           <td class="td"><h5><?php echo number_format($totnumregle,0,',',' ') ?></h5></td>
                           <td></td>
                            <td></td>
                           </tr>
                           </tbody>
                              </table>

            <?php
            echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                         text-align:left\">Nombre de ligne :".$i."</font></div>";
           echo "<div  style=\"width:100%; text-align:center; \"><font style=\"font-size:24px;
                         text-align:left\">TOTAL NUMERO DE CHEQUE ".$numcheq." : ".number_format($totnumcheque,0,',',' ')." F CFA</font></div>"; ?>




               </div>
            </div>
        </div>
