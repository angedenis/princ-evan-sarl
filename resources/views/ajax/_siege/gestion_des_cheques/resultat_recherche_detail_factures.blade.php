<?php
use App\Models\All_model; $all_model = new All_model();
							$montfacture=0;
							$mont=0;
							$j=0;
							$affiche1="";
							echo "<table border=\"1\" style=\"width:100%\" class=\"table table-bordered table-striped table-condensed\">
										<thead>
										<th>N° Sinistre </th>
										<th>N° Reglement</th>
										<th>N° Facture </th>
										<th>Client</th>
										 <th>Montant</th>
										</thead>
										<tbody  style=\"cursor:pointer\">";
							$i=0;
							foreach($results as $rowl)
                            {$i++;	$color = $i % 2 == 0 ? "info" :"default";


								$numfacture =$rowl->refact;
								$numcli =$rowl->numcli;
								$nomcli=$all_model->get_field_by_id('client', 'nomcli', 'numcli', $numcli);





				echo "<tr class=$color>
						<td>".$rowl->numrecep."</td>
						<td>".$rowl->numregle."</td>
						<td>".$numfacture."</td>
						<td>".$nomcli."</td>
						<td>".$rowl->montpaye."</td>
						</tr>";


						}
						echo "</tbody></table>";

exit;

?>
