<?php
	use App\Models\All_model;
	$all_model = new All_model();
?>

<!-- <div  style="height:300px; width:100%;overflow: auto; " > -->

<table class="table table-striped" style="width:100%;" id="tablegif">
<thead  style="background-color:#073460;color:#FFFFFF">
	<tr>
		<th></th>
		<th style="color:#FFFFFF"> <strong>Codes</strong>  </th> 
		<th style="color:#FFFFFF"> <strong>Garanties</strong> </th>                                   
	</tr>
</thead>
<tbody style="cursor:pointer">
<?php
	$somgaran=0;
	$sinfamille=0;
	$consogaranmembre =0;
	$plafmembre =0;
	
	if(!$codprod)
	{
		echo ' <tr><td colspan="3" style="text-align: center"><br><br><br>
				<label style="color: red; font-size: 18px;text-align: center">
				1-VEUILLEZ RENSEIGNER L\'ASSURE CONCERNE
				</label>
			</td>
		</tr>';exit;
	}

	if(!$typebon)
	{
		echo ' <tr><td colspan="3" style="text-align: center"><br><br><br>
				<label style="color: red; font-size: 18px;text-align: center">
				2/ VEUILLEZ SELECTIONNER LE TYPE DE BON
				</label>
			</td>
		</tr>';exit;
	}
	
	$presta=$codpresta1;  $prodcod=$codprod;
	$coup=substr($codpresta1, -1);
	$radical = \App\Support\RequestNumber::radicalFromNumber($typebon);
	
	if(in_array($radical, ['ANA', 'RAD', 'RE'], true)||($typebon=='ARM/')){
		$codtypgar='EXAM';
		$condition="and garantie.codgaran in ('FREXAM','RED','REEDUC','KINE')";
	}else if (in_array($radical, ['HO', 'MO'], true)){
		$codtypgar='HOS';
		$condition="and garantie.codgaran in ('HOS','MEO')";
	}else if ($radical=='CH'){
		$codtypgar='CHIR';
		$condition="and garantie.codgaran in ('K','TRAITCHIR','CHIR')";
	}else if ($radical=='MA'){
		$codtypgar='MAT';
		$condition="";
	}else if ($radical=='OP'){
		$codtypgar='OPTIQ';
		$condition="";
	}else if ($radical=='SD'){
		$codtypgar='DENT';
		$condition="and garantie.codgaran in ('PROTD','DENT','DENTF')";
	}else if ($radical=='SI'){
		$codtypgar='SOIN';
		$condition="and garantie.codgaran in ('SOI','SINT')";
	}else{
		$codtypgar='CONS';
		$condition="";
		
		if ($coup=='p' || $coup=='P')
		{ $presta='SPHARM' ; /*$prodcod='PHARCOD';*/ $codtypets=5;$codtypgar='PHA';} 
		
	}
	//echo $codtypgar;
	
//-------------CAS DES REMBOURSEMENTS INDIVIDUELS --------------------
	
	if (($codpresta1=='SINDIV') || ($typfact==3))// SI PRESTATAIRE SINDIV
	{
		if($codtypgar=='CONS')
		{
			$ANDcodtypgar="AND codtypgar in ('CONS','PHA')";
		}else 
		{
			$ANDcodtypgar="AND codtypgar = '$codtypgar'";
		}
		
		$sinfamille = 0; 
		$entete_garantie = $all_model->entete_garantie($prodcod, $ANDcodtypgar); 
		foreach($entete_garantie as $row)
		{
			$i = 0;
			$garanties = $all_model->listes_des_garanties($row->codtypgar, $condition); 
			$somtypgar = 0;
			foreach($garanties as $rowl)
			{	
				$mtjour = 0; $mtnjnf=0; $mtprof = 0;
				$tauxph = 30;
				if($rowl->codgaran == 'PHCOMP'){$tauxph = 30;}	
				if($rowl->codgaran == 'PRODPHAR'){$tauxph = $row->tauxpol;}				

				$somgaran = $somtypgar = 0;
				$color = $i % 2 == 0 ? "info" :"default";
				//print_r ($row);
				echo "<tr class=$color>
					<td><input type='radio' onClick=\"$('#codgarans').val('".$rowl->codgaran."');$('#libgarans').val(".htmlspecialchars(json_encode(trim((string) $rowl->libgaran)), ENT_QUOTES).");var tauxpol =".$row->tauxpol.";var tauxpub =".$row->tauxpub.";$('#mtjour').val('$mtjour'); $('#mtjnf').val('$mtnjnf'); $('#mtprof').val('$mtprof'); var codtypets =".$codtypets.";  if (codtypets == 1){ $('#taux').val(tauxpol);} else if (codtypets == 2){ $('#taux').val(tauxpub);}  else if (codtypets == 5){ $('#taux').val('$tauxph');}\" required name='garantie'  class='checkbox' value=''
					"; if($codgaran==$rowl->codgaran){ echo 'checked'; } echo "></td>
					<input type='hidden' name='lib'  value='".$row->codtypgar."' >
					<td>".$rowl->codgaran."</td>
					<td >".$rowl->libgaran."</td>
					</tr>";
				$i++;
			}
			$sinfamille = $sinfamille + $somtypgar;
		}
	}
	//------------CAS DES CABINETS DENTAIRES---------------------------
	else if ( $coup=='D' && $codtypgar=='DENT')//si prestataire est cabinet dentaire
	{ 

		if(($codtypgar=='CONS')&&(($typfact==5)||($typfact==2)))
		{ $ANDcodtypgar="AND codtypgar in ('CONS','PHA')"; }
		else 
		{ $ANDcodtypgar="AND codtypgar = '$codtypgar'"; }
		
		$sinfamille=0; 
		$entete_garantie = $all_model->entete_garantie($prodcod,$ANDcodtypgar ); 
		foreach($entete_garantie as $row )
		{

			$i=0;
			$garanties = $all_model->listes_des_garanties($row->codtypgar,$condition ); 
			$somtypgar =0;
			foreach($garanties as $rowl)
			{	

				$mtjour=0;$mtnjnf=0;$mtprof=0;
				$tauxph=30;
				if($rowl->codgaran=='PHCOMP'){ $tauxph=30;}	
				if($rowl->codgaran=='PRODPHAR'){ $tauxph=$row->tauxpol;}			

				$somgaran=$somtypgar = 0;
				$color = $i % 2 == 0 ? "info" :"default";
				//print_r ($row);
				echo "<tr class=$color>
				<td><input type='radio' onClick=\"$('#codgarans').val('".$rowl->codgaran."');$('#libgarans').val(".htmlspecialchars(json_encode(trim((string) $rowl->libgaran)), ENT_QUOTES).");var tauxpol =".$row->tauxpol.";var tauxpub =".$row->tauxpub.";$('#mtjour').val('$mtjour'); $('#mtjnf').val('$mtnjnf'); $('#mtprof').val('$mtprof'); var codtypets =".$codtypets.";  if (codtypets == 1){ $('#taux').val(tauxpol);} else if (codtypets == 2){ $('#taux').val(tauxpub);} else if (codtypets == 5){ $('#taux').val('$tauxph');} \" required name='garantie'  class='checkbox' value=''
				"; if($codgaran==$rowl->codgaran){ echo 'checked'; } echo " ></td>
				<input type='hidden' name='lib'  value='".$row->codtypgar."' >
				<td>".$rowl->codgaran."</td>
				<td >".$rowl->libgaran."</td>
				</tr>";
				$i++;
			}
			$sinfamille = $sinfamille + $somtypgar;
		}
	}
	
//------------ CAS DES CLINIQUES-----------------------------------
	else
	{

		if(($codtypgar=='CONS')&&(($typfact==5)||($typfact==2)))
		{ $ANDcodtypgar="AND codtypgar in ('CONS','PHA')"; }
		else 
		{ $ANDcodtypgar="AND codtypgar = '$codtypgar'"; }		

		$sinfamille=0; 
		// $ANDcodtypgar.$prodcod;
		//echo $prodcod;
		$entete_garantie = $all_model->entete_garantie($prodcod,$ANDcodtypgar ); 
		if(!empty($entete_garantie))
		{
			foreach($entete_garantie as $row )
			{
				$tauxcomp=$row->tauxcomp;
				$i=0;		
				$garanties = $all_model->listes_des_garanties_clinique($row->codtypgar,$condition,$presta); 
				$somtypgar =0;
				foreach($garanties as $rowl)
				{	
					//print_r($rowl);
					$mtjour=$rowl->mtjour;$mtnjnf=$rowl->mtnjnf;$mtprof=$rowl->mtprof;	
					$somgaran=0;
					$tauxph=30;
					if($rowl->codgaran == 'PHCOMP'){ $tauxph=30;}	
					if($rowl->codgaran == 'PRODPHAR'){ $tauxph=$row->tauxpol;}	

					$color = $i % 2 == 0 ? "info" :"default";
					$libgarans = trim($row->codtypgar).'-'.trim($rowl->codgaran);
					echo "<tr class=$color>
					<td><input type='radio' onClick=\"$('#codgarans').val('".$rowl->codgaran."');$('#libgarans').val(".htmlspecialchars(json_encode(trim((string) $rowl->libgaran)), ENT_QUOTES).");var tauxpol =".$row->tauxpol.";var tauxpub =".$row->tauxpub.";$('#mtjour').val('".$mtjour."'); $('#mtjnf').val('".$mtnjnf."'); $('#mtprof').val('".$mtprof."'); var codtypets =".$codtypets.";  if (codtypets == 1){ $('#taux').val(tauxpol);} else if (codtypets == 2){ $('#taux').val(tauxpub);}  else if (codtypets == 5){ $('#taux').val('".$tauxph."');}\" required name='garantie'  class='checkbox' value=''
					"; if($codgaran==$rowl->codgaran){ echo 'checked'; } echo "></td>
					<input type='hidden' name='lib'  value='".$row->codtypgar."' >
					<td>".$rowl->codgaran."</td>
					<td >".$rowl->libgaran."</td>
					</tr>";
					$i++;
				}
			} 
		}
		else
		{	
            if($codtypgar=='CONS')
            {
				$color = $i % 2 == 0 ? "info" :"default";
				echo "<tr class=$color>
				<td><input type='radio' onClick=\"$('#codgarans').val('CONSREJET');$('#libgarans').val('CONSULTATION A REJETTER');var tauxpol =0;var tauxpub =0;$('#mtjour').val(0); $('#mtjnf').val(0); $('#mtprof').val(0); var codtypets =".$codtypets.";  if (codtypets == 1){ $('#taux').val(tauxpol);} else if (codtypets == 2){ $('#taux').val(tauxpub);}  else if (codtypets == 5){ $('#taux').val('$tauxph');}\" required name='garantie'  class='checkbox' value=''
				></td>
				<input type='hidden' name='lib'  value='CONSREJET' >
				<td style=\"color:red; font-weight:bold; font-size:14px;\">CONSREJET</td>
				<td style=\"color:red; font-weight:bold; font-size:20px;\" >CONSULTATION A REJETTER</td>
				</tr>";
            }
		}
	}
?>

</tbody>
</table>
<!-- <div id="loader_garanties" style="text-align: center; display: none;"><br><br><img width="350" src="https://i.pinimg.com/originals/49/23/29/492329d446c422b0483677d0318ab4fa.gif"></div> -->
<!-- </div> -->
<script type="text/javascript">
//$("#loader_garanties1").hide();	
</script>

<?php exit;  ?>
