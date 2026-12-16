<?php
    use Illuminate\Support\Facades\Session;
    use App\Models\All_model;
    $all_model = new All_model();

    $netapyer = 0;
    $i = 0;
    $b = 1;
    $somtot = 0;
?>

<title>Etat des commissions</title>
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
                <span style="font-size: 10pt;">{{date_fr(date('Y-m-d'))}}</span>
            </td>
        </tr>
    </table><br>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #e1f4fb;">
        <tr>
            <td valign="top">
                <span style="font-size: 11pt;">
                    @if ($typop == 3)
                    <strong class="text-center d-block"><center>ETAT DES COMMISSIONS SUR ENCAISSEMENTS | CONFORT</center></strong>
                @else
                    <strong><center>ETAT DES COMMISSIONS SUR ENCAISSEMENTS</center></strong>
                @endif
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="right">
        <tr>
            <td valign="top" style="text-align: left; font-size: 11pt;">
                R&eacute;f&eacute;rence apporteur : <span style="font-weight: bold;">{{$choisir}} - {{$all_model->get_field_by_id('commerciaux', 'nomcom', 'codcom', $choisir)}}</span>
            </td>
            <td valign="top" style="text-align: left; font-size: 11pt;">
                P&eacute;riode du : <strong>{{date_fr($date_debut) ?? ''}}</strong>
            </td>
            <td valign="top" style="text-align: left; font-size: 11pt;">
                Au : <strong>{{date_fr($date_fin) ?? ''}}</strong>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size: 9pt;">
        <thead>
            <?php if($typop == 3 && $syndicat == 0){ ?>
                <tr style="background: #e1f4fb; font-size: 10pt;">
                    <th><strong>N&deg;</strong></th>
                    <th><strong>Matricule</strong></th>
                    <th><strong>Client</strong></th>
                    <th><strong>Lieu Prelev</strong></th>
                    <th><strong>Prime AD</strong></th>
                    <th><strong>NBR PREL</strong></th>
                    <th><strong>COM</strong></th>
                    <th><strong>NAP (F.CFA)</strong></th>
                </tr>
            <?php }else{ ?>
                <tr style="background: #e1f4fb; font-size: 10pt;">
                    <th><strong>N&deg;</strong></th>
                    <th><strong>Num. Encaiss.</strong></th>
                    <th><strong>Date</strong></th>
                    <th><strong>Matricule</strong></th>
                    <th><strong>Client</strong></th>
                    <th><strong>Lieu Prelev</strong></th>
                    <th><strong>Prime AD</strong></th>
                    <th><strong>Taux</strong></th>
                    <th><strong>Com HT</strong></th>
                    <th><strong>ComBrut</strong></th>
                    <th><strong>Taxe</strong></th>
                    <th><strong>NAP (F.CFA)</strong></th>
                </tr>
            <?php } ?>
        </thead>
        <tbody>
            <?php
                foreach($donnees as $row)
                {
                    // var_dump($row); exit;
                    if ($syndicat == 0)
                    {
                        if($typop == 1)
                        {
                            $mtforfait=$row->mtforfait;
                            $interpret=$row->designation; 
                            $ndest=$row->nomassure;
                            $numenc = $row->numencais;
                            if ($interpret=="PAYE")  
                            { 
                                if ($mtforfait!=0)
                                {   							    
                                    $mt = $row->mtprod;
                                    $comht=0;
                                    $tauxc=0;
                                    $combrut=0;
                                    $taxe=0;
                                    $comapaye=$mtforfait; 
                                    $primht=$mtforfait;
                                }
                                else
                                {
                                    $recupmont = $row->mtprod;
                                    if ($choisir=='CO005')
                                    {
                                        if ($recupmont == 15800)
                                        {
                                            // $mt = 20000;
                                            $mt=$row->mtprod;
                                        }
                                        else 
                                        {
                                            if($recupmont == 17850)
                                            {
                                                // $mt = 20000;
                                                $mt=$row->mtprod;
                                            }
                                            else  
                                            {
                                                if($recupmont == 9825)										   
                                                {
                                                    // $mt = 20000;
                                                    $mt=$row->mtprod;
                                                }else
                                                {
                                                    $mt = $row->mtprod;
                                                }
                                            }
                                        }
                                    }
                                    else // 
                                    { 
                                        if ($choisir=='CO008')
                                        {													
                                            if($recupmont==17850)														
                                            {
                                                // $mt =40000;
                                                $mt=$row->mtprod;
                                            }else
                                            {
                                                if($recupmont==9825)
                                                {
                                                    // $mt = 20000;
                                                    $mt=$row->mtprod;
                                                }else if($recupmont==15800)
                                                {
                                                    // $mt = 30665;
                                                    $mt=$row->mtprod;
                                                }else
                                                {
                                                    $mt = $row->mtprod;
                                                }
                                            }			
                                        }
                                        else	
                                        {
                                            $mt = $row->mtprod;
                                        }
                                                
                                    }
                                            
                                    $comht=round(($mt/1.145));//COMMISSION BRUTE
                                    $tauxc= $row->tauxcom;
                                    $combrut=round(($comht*$tauxc)/100);
                                    $taxe=round(($combrut*7.5)/100);
                                    $comapaye=$combrut-$taxe; 
                                    $primht=$mt-round(($mt*0.18));
                                }
                            }else 
                            {
                                $mt =0; 
                                $comht=round(($mt/1.145));//COMMISSION BRUTE
                                $tauxc= $row->tauxcom;
                                $combrut=round(($comht*$tauxc)/100);
                                $taxe=round(($combrut*7.5)/100);
                                $comapaye=$combrut-$taxe; 
                                $primht=$mt-round(($mt*0.18));
                            }
                            
                            $netapyer  = $netapyer + $comapaye;
                            $somtot=$somtot + $comapaye;
                            $cbank= $row->codbanq;
                            $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
                            // $color = $i % 2 == 0 ? "info" :"default";
                            //print_r ($row);
                                
                            echo "<tr> 
                                    <td>".$b."</td>
                                    <td>".$numenc."</td>
                                    <td>".date_fr($row->datexe)."</td> 
                                    <td>".$row->matricule."</td>
                                    <td>".$row->nomassure."</td>
                                    <td>".$nombank."</td>
                                    <td>".$mt."</td>
                                    <td>".$tauxc."</td> 
                                    <td>".$comht."</td>
                                    <td>".$combrut."</td>
                                    <td>".$taxe."</td>
                                    <td>".$comapaye."</td>
                                </tr>";
                        }/////fin calcul commission fonctionnaire
                        
                        if ($typop == 2)
                        {
                            $mt = $row->mtpreleve; 
                            $numenc = $row->numencais;
                            if ($codclient == 68)
                            {$comht=round(($mt/1.03));}//COMMISSION BRUTE
                            else
                            {$comht=round(($mt/1.145));}//COMMISSION BRUTE
                            $tauxc= $row->tauxcom;
                            $combrut=round(($comht*$tauxc)/100);
                            $taxe=round(($combrut*7.5)/100);
                            $comapaye=$combrut-$taxe; 
                            $netapyer=$netapyer+$comapaye;
                            $lieu="CAISSE";
                            $color = $i % 2 == 0 ? "info" :"default";
                                            //print_r ($row);
                            
                            echo "<tr class=$color> 
                                <td>".$b."</td>
                                <td>".$numenc."</td>
                                <td>".date_fr($row->datexe)."</td> 
                                <td>".$row->numcli."</td>
                                <td>".$row->nomcli."</td>
                                <td>".$lieu."</td>
                                <td>".$mt."</td>
                                <td>".$tauxc."</td> 
                                <td>".$comht."</td>
                                <td>".$combrut."</td>
                                <td>".$taxe."</td>
                                <td>".$comapaye."</td>
                            </tr>";

                        }/////fin calcul commission prive

                        if ($typop == 3)
                        {
                            $mt = $row->mtpreleve;
                            $cbank = $row->codbanq;
                            $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
                            $comapaye = 500 * $row->nbr;
                            $somtot = $somtot + $comapaye;
                            $netapyer = $netapyer + $comapaye;

                            echo "<tr>
                                    <td>".$b."</td>
                                    <td>".$row->matricule."</td>
                                    <td>".$row->nomassure."</td>
                                    <td>".$nombank."</td>
                                    <td>".$mt."</td>
                                    <td>".$row->nbr."</td>
                                    <td>500</td>
                                    <td>".$comapaye."</td>
                                </tr>";
                        }/////fin calcul commission confort
                    }///////////////if ($syndicat == 0)
                    else 
                    {
                        $interpret = $row->libcourt;
                        if($interpret=="PAYE")
                        { 
                            $mt=$row->libcourt;
                            $comapaye= $row->mtprod;
                        }
                        else  
                        { 
                            $mt =0;
                            $comapaye= $mt;
                        }
                        $tauxc= 0;
                        $primht= 0;
                        $comht= 0;
                        $combrut= 0;
                        $comht=0;
                        $taxe=0;
                        $numenc = $row->numencais;	
                        $somtot=$somtot+$comapaye;
                        $cbank =  $row->codbanq;
                        $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
                        $netapyer=$netapyer + $comapaye;
                        $color = $i % 2 == 0 ? "info" :"default";
                                        //print_r ($row);
                        
                        echo "<tr class=$color>
                                <td>".$b."</td>
                                <td>".$numenc."</td> 
                                <td>".date_fr($row->datexe)."</td> 
                                <td>".$row->matricule."</td>
                                <td>".$row->nomassure."</td>
                                <td>".$nombank."</td>
                                <td>".$mt."</td>
                                <td>".$tauxc."</td> 
                                <td>".$comht."</td>
                                <td>".$combrut."</td>
                                <td>".$taxe."</td>
                                <td>".$comapaye."</td>
                            </tr>";
                    }
                    $i++;
                    $b++;					 
                }
            ?>
        </tbody>
        <tfoot>
                <tr style="background: #e1f4fb; font-size: 12pt; font-weight: bold;">
                    <?php if($typop == 3 && $syndicat == 0){ ?>
                        <td colspan="7">Montant Total</td>
                        <td>{{number_format($netapyer, 0, ',', '.')}}</td>
                    <?php }else{ ?>
                        <td colspan="11">Montant Total</td>
                        <td>{{number_format($netapyer, 0, ',', '.')}}</td>
                    <?php } ?>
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
                Aucune donnée trouvée.
            </td>
        </tr>
    </table>
<?php
    }
    
    # SUPPRESSION DES DONNEES PASSEES EN SESSION
    // Session::forget('choisir');
    // Session::forget('syndicat');
    // Session::forget('typop');
    // Session::forget('donnees');
    // Session::forget('codclient');
?>