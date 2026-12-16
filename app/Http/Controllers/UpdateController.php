<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\All_model;

class UpdateController extends Controller
{
	public function listeBonsAnnulesPrestataire(Request $request)
	{
		$codpresta = session()->get('userdata')['user_codpresta'] ?? null;
		$bons = [];

		if (!empty($codpresta)) {
			$startDate = date('Y-m-01', strtotime('-1 month'));
			$endDate = date('Y-m-t');

			$bons = array_merge($bons, DB::select(
				"SELECT 'CONS' as type, numbon as numero, dateannule as date_annule, userannule as user_annule, motif_annulation as motif, 'bon' as table_name
				 FROM bon WHERE annule = 1 AND codpresta = ? AND DATE(dateannule) BETWEEN ? AND ?
				 ORDER BY dateannule DESC LIMIT 50",
				[$codpresta, $startDate, $endDate]
			));

			$bons = array_merge($bons, DB::select(
				"SELECT LEFT(numbonanal,3) as type, numbonanal as numero, date_annule as date_annule, user_annule as user_annule, motif_annule as motif, 'bondanalyse' as table_name
				 FROM bondanalyse WHERE annule = 1 AND codpresta = ? AND DATE(date_annule) BETWEEN ? AND ?
				 ORDER BY date_annule DESC LIMIT 50",
				[$codpresta, $startDate, $endDate]
			));

			$bons = array_merge($bons, DB::select(
				"SELECT LEFT(numpch,2) as type, numpch as numero, date_annule as date_annule, user_annule as user_annule, motif_annule as motif, 'prischar' as table_name
				 FROM prischar WHERE annule = 1 AND codpresta = ? AND DATE(date_annule) BETWEEN ? AND ?
				 ORDER BY date_annule DESC LIMIT 50",
				[$codpresta, $startDate, $endDate]
			));
		}

		usort($bons, function ($a, $b) {
			$da = !empty($a->date_annule) ? strtotime($a->date_annule) : 0;
			$db = !empty($b->date_annule) ? strtotime($b->date_annule) : 0;
			return $db <=> $da;
		});

		$bons = array_slice($bons, 0, 100);

		return view('ajax/formulaires_universels/partials/liste_bons_annules', ['bons' => $bons]);
	}

	public function restaurerBonAnnule(Request $request)
	{
		$numbon = trim($request->input('numbon') ?? '');
		$table = $request->input('table');
		$codpresta = session()->get('userdata')['user_codpresta'] ?? null;
		$profil = (int) (session()->get('userdata')['user_profil'] ?? 0);
		$isSiege = $profil > 0 && $profil <= 10;

		$allowedTables = ['bon', 'bondanalyse', 'prischar'];
		if (empty($numbon) || !in_array($table, $allowedTables, true)) {
			return response()->json(['status' => 'error', 'message' => 'Paramètres invalides.']);
		}

		if ($table === 'bon') {
			$query = DB::table('bon')->where('numbon', $numbon)->where('annule', 1);
			if (!$isSiege && !empty($codpresta)) {
				$query->where('codpresta', $codpresta);
			}
			$row = $query->first();
			if (!$row) {
				return response()->json(['status' => 'error', 'message' => 'Bon introuvable ou non annulé.']);
			}
			$update = DB::table('bon')->where('numbon', $numbon);
			if (!$isSiege && !empty($codpresta)) {
				$update->where('codpresta', $codpresta);
			}
			$update->update([
				'annule' => 0,
				'dateannule' => null,
				'userannule' => null,
				'motif_annulation' => null,
			]);
		}

		if ($table === 'bondanalyse') {
			$query = DB::table('bondanalyse')->where('numbonanal', $numbon)->where('annule', 1);
			if (!$isSiege && !empty($codpresta)) {
				$query->where('codpresta', $codpresta);
			}
			$row = $query->first();
			if (!$row) {
				return response()->json(['status' => 'error', 'message' => 'Bon introuvable ou non annulé.']);
			}
			$update = DB::table('bondanalyse')->where('numbonanal', $numbon);
			if (!$isSiege && !empty($codpresta)) {
				$update->where('codpresta', $codpresta);
			}
			$update->update([
				'annule' => 0,
				'date_annule' => null,
				'user_annule' => null,
				'motif_annule' => null,
			]);
		}

		if ($table === 'prischar') {
			$query = DB::table('prischar')->where('numpch', $numbon)->where('annule', 1);
			if (!$isSiege && !empty($codpresta)) {
				$query->where('codpresta', $codpresta);
			}
			$row = $query->first();
			if (!$row) {
				return response()->json(['status' => 'error', 'message' => 'Bon introuvable ou non annulé.']);
			}
			$update = DB::table('prischar')->where('numpch', $numbon);
			if (!$isSiege && !empty($codpresta)) {
				$update->where('codpresta', $codpresta);
			}
			$update->update([
				'annule' => 0,
				'date_annule' => null,
				'user_annule' => null,
				'motif_annule' => null,
			]);
		}

		return response()->json(['status' => 'success', 'message' => 'Bon restauré avec succès.']);
	}
    public function annulationBons(Request $request)
	{
		$request_data = $request->all();

        $all_model = new All_model();

        $type_bon = $request_data['type_bon'];
        $numbon = $request_data['numbon'];
        $motif = $request_data['motif_annulation'];

		switch ($type_bon) {
			case 'CONS':
				if($numbon)
				{
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON  **/
                    $table = 'bon' ;
					$retour_in_table_bon = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON **/
					$status = $retour_in_table_bon['status'];

					if($status == 'success'){
                        $table = 'medicservis' ;
						$retour_in_table_medicservis = verifBonInTable($table,$numbon);
						if($retour_in_table_medicservis['status'] == 'success'){
							$dateDuJour = dateheure(3);
                            $login = session()->get('userdata')['user_name'];

							$table = 'bon';

							$data = array('annule' => 1,'dateannule' => $dateDuJour,'userannule' => $login,'motif_annulation' => $motif);

							$id_name = 'numbon' ;

							$id = $numbon ;

							$query = $all_model->update_ligne($table, $data, $id_name, $id);

							$status = 'success';
							$message = 'Le bon a été annulé avec succès.';
                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                                <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();
						}else{
							$status = 'erreur';
							$message = $retour_in_table_medicservis['message'];
                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();
						}
					}else{
						$status = 'erreur';
						$message = "Le numéro de bon que vous avez saisi n'a pas encore été enregistré et imprimé par votre centre au cours de la consultation clinique.";

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon de consultation.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                          <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                     exit();
				}

			break;
			case 'ANA':
				$table = 'bondanalyse' ;

				$debut_bon = substr($numbon,0,3) ;

				if($debut_bon == 'ANA'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON  **/
					$retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numbonanal' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

                        $status = 'success';
						$message = 'Le bon a été annulé avec succès.';
                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();
					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];
                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon de biologie.";
                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}

			break;
			case 'RAD':
				$table = 'bondanalyse' ;
				$debut_bon = substr($numbon,0,3) ;

				if($debut_bon == 'RAD'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON  **/
                     $retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numbonanal' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

						$status = 'success';
						$message = 'Le bon a été annulé avec succès.';
                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();

					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
                    $status = 'erreur';
                    $message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon d'imagerie.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'HO':
				$table = 'prischar' ;
				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'HO'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/
                    $retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

						$status = 'success';
						$message = 'Le bon a été annulé avec succès.';

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();

					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{

					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon d'hospitalisation.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'MO':
				$table = 'prischar' ;

				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'MO'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/
					$retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

						$status = 'success';
						$message = 'Le bon a été annulé avec succès.';

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();
					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon de mise en observation.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'MA':
				$table = 'prischar' ;

				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'MA'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/
					$retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

						$status = 'success';
						$message = 'Le bon a été annulé avec succès.';

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                             exit();
					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon de maternité.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'CH':
				$table = 'prischar' ;
				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'CH'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/
					$retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

						$status = 'success';
						$message = 'Le bon a été annulé avec succès.';

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();

					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{

					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon de chirurgie.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'SD':
				$table = 'prischar' ;

				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'SD'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/
					$retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

							$status = 'success';
							$message = 'Le bon a été annulé avec succès.';

                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();
					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui de soin dentaire.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'RE':
				$table = 'prischar' ;

				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'RE'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$retour_in_table = verifBonInTable($table,$numbon);

					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

							$status = 'success';
							$message = 'Le bon a été annulé avec succès.';

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();

					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui d'un bon de réeducation.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			case 'SI':
				$table = 'prischar' ;

				$debut_bon = substr($numbon,0,2) ;

				if($debut_bon == 'SI'){
					/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/
					$retour_in_table = verifBonInTable($table,$numbon);
					/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE $table **/

					$status = $retour_in_table['status'];

					if($status == 'success'){
						$dateDuJour = dateheure(3);

						$login = session()->get('userdata')['user_name'];

						$data = array('annule' => 1,'date_annule' => $dateDuJour,'motif_annule' => $motif,'user_annule' => $login);

						$id_name = 'numpch' ;

						$id = $numbon ;

						$all_model->update_ligne($table, $data, $id_name, $id);

							$status = 'success';
							$message = 'Le bon a été annulé avec succès.';

                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                            exit();
					}else{
						$status = 'erreur';
						$message = $retour_in_table['message'];

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
					}
				}else{
					$status = 'erreur';
					$message = "Le numéro de bon que vous avez renseigné ne correspond pas à celui de soins infirmiers.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                            <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
				}
			break;
			default:
            $status = 'erreur';
            $message = "Veuillez bien vérifier les paramètres renseignés.";

            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
            exit();
			break;
		}
	}
}
