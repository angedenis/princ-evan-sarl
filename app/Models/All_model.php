<?php

//namespace App;
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Support\RequestNumber;

class All_model extends Model
{

        public static function validateFactureDates($dateDepot, $dateFacture, $dateJour = null)
    {
        if (empty($dateDepot) || empty($dateFacture)) {
            return false;
        }

        $dateDepotTs = strtotime((string) $dateDepot);
        $dateFactureTs = strtotime((string) $dateFacture);
        $dateJourTs = strtotime((string) ($dateJour ?? date('Y-m-d')));

        if ($dateDepotTs === false || $dateFactureTs === false || $dateJourTs === false) {
            return false;
        }

        return $dateDepotTs >= $dateFactureTs && $dateDepotTs <= $dateJourTs;
    }

    public function get_table(string $table)
	{
		$result = DB::table($table)->get();
		return $result ;
    }

	public function get_table_where($table,$id_name, $id)
	{
		$result = DB::table($table)->where($id_name , $id)->get();
		return $result;
	}

    public function listes_medecins()
{
    return DB::table('medecin')->get();
}

    public function get_user_sinistre()
    {
    $donnees = ['codpresta' => 1, 'actif' => 0, 'profil_id' => 4];
    $sql = "SELECT * FROM user WHERE user_codpresta = :codpresta AND user_actif = :actif AND user_profil_id = :profil_id";
    $result = DB::SELECT($sql, $donnees);
    return $result;

    }



    public function get_max_id($table,$nomchamp)
	{
		$result = DB::table($table)->max($nomchamp);
		return $result;
    }

        public function get_next_numcart()
    {
        $maxNumcart = (int) $this->get_max_id('adherent', 'numcart');
        return $maxNumcart > 0 ? $maxNumcart + 1 : 1;
    }


	public function get_max_id1($table, $nomchamp, $valeur)
	{
        return DB::table($table)->where($nomchamp, $valeur)->get();
	}

    public function get_quantity($table,$nomchamp,$idchamp,$id)
	{
		$result = DB::table($table)->where($idchamp, $id)->count($nomchamp);
		return $result;
    }

    public function get_simple_quantity($table,$nomchamp)
	{
		$result = DB::table($table)->count($nomchamp);
		return $result;
    }

    public function get_fullrow($table, $id_name, $id)
    {
		return DB::table($table)->where($id_name, $id)->first();
    }

    public function get_field_by_id($table, $field, $id_name, $id)
    {
		return DB::table($table)->where($id_name, $id)->value($field) ?? "";
    }

    public function add_ligne_with_return_id($table, $data)
    {
		$result = DB::table($table)->insertGetId($data);
		return $result;
    }

    public function add_ligne($table, $data)
    {
		$result = DB::table($table)->insert($data);
		return $result;
    }

    public function update_ligne($table, $data, $id_name, $id)
    {
		$result = DB::table($table)->where($id_name , $id)->update($data);
		return $result;
    }

    public function delete_ligne($table, $id_name, $id)
    {
		$result = DB::table($table)->where($id_name , $id)->delete();
		return $result;
	}

	public function verif_indentifiant($login)
	{
        return DB::table('user')->where('user_username', $login)->first();
	}

	public function get_bon_autorise($numbon,$matricule)
	{
        return DB::table('autorisation_plafond_bon')
            ->where('numbon', $numbon)
            ->where('matricule', $matricule)
            ->get();
	}
    public function nombre_examens()
	{
		$sql =  "SELECT COUNT(numdemande) as nombre FROM demandeprischar
				WHERE ((etatdemande IS NULL) OR (etatdemande = ''))
				and DATEDIFF(NOW(), date) <= 30
				and ((numdemande LIKE 'RADIO%') OR (numdemande LIKE 'RAD/%') OR (numdemande LIKE 'ANA%'))";
        $row = DB::selectOne($sql);
        return $row->nombre ?? 0;
	}

	// public function nombre_examens()
	// {
	// 	$sql =  "SELECT COUNT(numdemande) as nombre
	// 			FROM demandeprischar, adherent, presta, client, police
	// 			WHERE adherent.matricule = demandeprischar.matricule
	// 			and demandeprischar.codpresta = presta.codpresta
	// 			and adherent.polrempl = police.polrempl
	// 			and police.numcli = client.numcli
	// 			and typedemande='analyse'
	// 			and ((etatdemande IS NULL) OR (etatdemande = ''))
	// 			and DATEDIFF(NOW(), date) <= 30
	// 			ORDER BY date DESC, heure DESC";
	// 	$query = DB::SELECT($sql);
	// 	return $query[0]->nombre ?? 0;
	// }


 /**
     * Insert an array of rows in batches to avoid long single queries.
     * @param string $table
     * @param array $rows
     * @param int $batchSize
     * @return void
     */
    public function insert_batch(string $table, array $rows, int $batchSize = 100)
    {
        if (empty($rows)) {
            return;
        }
        $chunks = array_chunk($rows, $batchSize);
        foreach ($chunks as $chunk) {
            DB::table($table)->insert($chunk);
        }
    }
	public function nombre_autres_prischar()
	{
		$sql =  "SELECT COUNT(numdemande) as nombre
        FROM demandeprischar, adherent, presta, client, police
        WHERE adherent.matricule = demandeprischar.matricule
        AND demandeprischar.codpresta = presta.codpresta
        AND adherent.polrempl = police.polrempl
        AND police.numcli = client.numcli
        AND typedemande = 'hospitalisation'
        AND ((etatdemande IS NULL) OR (etatdemande = ''))
        AND DATEDIFF(NOW(), date) <= 30";
        $row = DB::selectOne($sql);
        return $row->nombre ?? 0;
	}

	public function nombre_prischar($radical)
	{
		[$newPrefix, $legacyPrefix] = RequestNumber::searchPatterns($radical);
		$sql =  "SELECT COUNT(numdemande) as nombre FROM demandeprischar
				WHERE ((etatdemande IS NULL) OR (etatdemande = ''))
				and DATEDIFF(NOW(), date) <= 30
                and (numdemande LIKE :new_prefix OR numdemande LIKE :legacy_prefix)";
        $row = DB::selectOne($sql, ['new_prefix' => $newPrefix, 'legacy_prefix' => $legacyPrefix]);
        return $row->nombre ?? 0;
	}

	public function nombre_soins_dentaires()
	{
		$sql =  "SELECT COUNT(numdemandedent) as nombre FROM dentaire
				WHERE ((etatdemande IS NULL) OR (etatdemande = ''))
				and DATEDIFF(NOW(), datedemande) <= 30";
        $row = DB::selectOne($sql);
        return $row->nombre ?? 0;
	}

	public function presta_police_interdite($codpresta, $police)
	{
        return DB::table('presta_police_interdite')
            ->select('codpresta')
            ->where('codpresta', $codpresta)
            ->where('police', $police)
            ->limit(1)
            ->get();
	}

    public function getUserPermissions($user_role): iterable
	{
		$requete = "SELECT * FROM permission_role,permissions
                    WHERE permission_role.permission_id = permissions.id
                    and role_id = :role_id";
		$result = DB::SELECT($requete, ['role_id' => $user_role]);
		return $result;
	}

	public function get_avenant($codprod)
	{
		$donnees = ['codprod' => $codprod, "actif" => 1];
		$sql = "SELECT datech FROM avenant WHERE codprod = :codprod and actif = :actif";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_niveau_assure($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql = "SELECT produit.numniv,adherent.codprod FROM adherent,produit WHERE adherent.codprod = produit.codprod and  adherent.matricule = :matricule";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_niveau_presta($codpresta)
	{
		$donnees = ['codpresta' => $codpresta];
		$sql = "SELECT numniv,tarif_AM,tarif_AP,ville,codtypets FROM presta WHERE codpresta = :codpresta";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_reseau_dedie($codpresta,$codprod)
	{
		$donnees = ['codpresta' => $codpresta, 'codprod' => $codprod];
		$sql = "SELECT * FROM reseaudedie1 WHERE codpresta = :codpresta and codprod = :codprod";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_reseau_nondedie($codpresta,$codprod)
	{
		$donnees = ['codpresta' => $codpresta, 'codprod' => $codprod];
		$sql = "SELECT * FROM reseaudedie WHERE codpresta = :codpresta and codprod = :codprod";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function nombre_consultations_jour()
	{
		$sql =  "SELECT COUNT(numbon) as nombre FROM bon
				WHERE annule = 0 AND datebon >= CURDATE()
  AND datebon < DATE_ADD(CURDATE(), INTERVAL 1 DAY);";
        $row = DB::selectOne($sql);
        return $row->nombre ?? 0;
	}

	public function nombre_pharmacies_jour()
	{
		$sql =  "SELECT COUNT(numbon) AS nombre
FROM medicservis
WHERE annule = 0
  AND Dateservi >= CURDATE()
  AND Dateservi < DATE_ADD(CURDATE(), INTERVAL 1 DAY);";
        $row = DB::selectOne($sql);
        return $row->nombre ?? 0;
	}


	public function recherche_adherent_principal($numfam)
	{
		$donnees = ['numfam' => $numfam, 'codefiliation' => 1];
		$sql =  "SELECT matricule, nomassure, client.numcli as numcli, nomcli, adherent.codprod as codprod, tel, client.codcomp as codcomp, type_tarif, libprod
				FROM adherent, produit, police, client
				WHERE adherent.polrempl = police.polrempl
				and adherent.codprod = produit.codprod
				and police.numcli = client.numcli
				and adherent.numfam = :numfam
				and adherent.codefiliation = :codefiliation";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function montant_garantie_presta($table_tarification,$codpresta,$codgaran)
	{
		$donnees = ['codpresta' => $codpresta, 'codgaran' => $codgaran];
		$sql = "SELECT mtjour FROM $table_tarification WHERE codpresta = :codpresta and codgaran = :codgaran LIMIT 0,1";
        return DB::selectOne($sql, $donnees);
	}

	public function max_numero_prise_en_charge($table, $champ, $radical)
	{
        $sql = "SELECT MAX($champ) as numdemande FROM $table WHERE $champ LIKE :prefix";
        return DB::selectOne($sql, ['prefix' => RequestNumber::prefixForRadical($radical) . '%']);
	}

	public function recuperer_info_compte_sms($indice)
	{
		$donnees = ['indice' => $indice];
		$sql = "SELECT *  FROM compte_sms, service_envoi_sms
		WHERE compte_sms.id = service_envoi_sms.idcompte
		and service_envoi_sms.id = :indice";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

    public function analyses_radios_en_attente($limit = null, $offset = 0, $oldestFirst = false)
	{
        $sortDirection = $oldestFirst ? 'ASC' : 'DESC';
		$sql = "SELECT numdemande as numbon, adherent.matricule as matricule, adherent.numfam as numfam, nomassure, nomcli, accord_patho, date_debut_patho, date_fin_patho,
             date, heure, demandeprischar.codpresta,
				presta.nompresta as nompresta, presta.surveillance_examen as surveillance_examen, renseigclini as motif, demandeprischar.tel as telphone_patient, verdict,
				login_traitement_en_cours, login_marquage, obs_marquage, client.codcomp as codcomp
				FROM demandeprischar, adherent, presta, client, police
				WHERE adherent.matricule = demandeprischar.matricule
				and demandeprischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and typedemande='analyse'
				and ((etatdemande IS NULL) OR (etatdemande = ''))
                and DATEDIFF(NOW(), date) <= 30
                ORDER BY date $sortDirection, heure $sortDirection";
        if ($limit !== null) {
            $limit = (int) $limit;
            $offset = (int) $offset;
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        $result = DB::SELECT($sql);
		return $result;
	}

    public function hospit_maternite_en_attente($limit = null, $offset = 0, $oldestFirst = false)
	{
        $sortDirection = $oldestFirst ? 'ASC' : 'DESC';
		$sql = "SELECT numdemande as numbon, adherent.matricule as matricule, adherent.numfam as numfam, nomassure, nomcli, date, heure,
				demandeprischar.codpresta, presta.nompresta as nompresta, motifhospit as motif, demandeprischar.tel as telphone_patient, verdict, login_traitement_en_cours, login_marquage, obs_marquage, client.codcomp as codcomp
				FROM demandeprischar, adherent, presta, client, police
				WHERE adherent.matricule = demandeprischar.matricule
				and demandeprischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and typedemande='hospitalisation'
				and ((etatdemande IS NULL) OR (etatdemande = ''))
                and DATEDIFF(NOW(), date) <= 30
                ORDER BY date $sortDirection, heure $sortDirection";
        if ($limit !== null) {
            $limit = (int) $limit;
            $offset = (int) $offset;
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        $result = DB::SELECT($sql);
		return $result;
	}

    public function soins_dentaires_en_attente($limit = null, $offset = 0, $oldestFirst = false)
	{
        $sortDirection = $oldestFirst ? 'ASC' : 'DESC';
		$sql = "SELECT numdemandedent as numbon, adherent.matricule as matricule, adherent.numfam as numfam, nomassure, nomcli, datedemande as date, heuredemande as heure,
				prestataire as codpresta, presta.nompresta as nompresta, dentaire.contactpatient as telphone_patient, login_traitement_en_cours, login_marquage, obs_marquage, client.codcomp as codcomp
				FROM dentaire, adherent, presta, client, police
				WHERE adherent.matricule = dentaire.matricule
				and dentaire.prestataire = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and ((etatdemande IS NULL) OR (etatdemande = ''))
                and DATEDIFF(NOW(), datedemande) <= 30
                ORDER BY date $sortDirection, heure $sortDirection";
        if ($limit !== null) {
            $limit = (int) $limit;
            $offset = (int) $offset;
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        $result = DB::SELECT($sql);
		return $result;
	}

	public function details_dentaires($num_demande)
	{
		$donnees = ['num_demande' => $num_demande];
		$sql = "SELECT * FROM dentaire, detaildentaire, presta, adherent
				WHERE dentaire.numdemandedent = detaildentaire.numdemandedent
				and dentaire.prestataire = presta.codpresta
				and dentaire.matricule = adherent.matricule
				and dentaire.numdemandedent = :num_demande";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function details_sd_valides($num_demande)
	{
		$donnees = ['num_demande' => $num_demande];
		$sql = "SELECT numdemandedent, nomdent, traitement
				FROM detaildentaire, liste_soins_dentaire
				WHERE detaildentaire.traitementdent = liste_soins_dentaire.id
				and detaildentaire.numdemandedent = :num_demande";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_garantieproduit_infos($codprod, $codtypgar)
	{
		$donnees = ['codprod' => $codprod, "codtypgar" => $codtypgar];
		$sql = "SELECT * FROM garantieproduit, garantie
				WHERE garantieproduit.codtypgar = garantie.codtypgar
				and garantieproduit.codprod = :codprod and garantieproduit.codtypgar = :codtypgar";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_garantieproduit_direct($codprod, $codtypgar)
	{
		$donnees = ['codprod' => $codprod, "codtypgar" => $codtypgar];
		$sql = "SELECT * FROM garantieproduit WHERE garantieproduit.codprod = :codprod and garantieproduit.codtypgar = :codtypgar";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function montant_ami($codpresta, $table)
	{
		$donnees = ['codpresta' => $codpresta, 'codgaran' => 'SOI'];
		$sql = "SELECT * FROM $table WHERE codpresta = :codpresta and codgaran = :codgaran and mtjour != 0 LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function info_de_la_demande_hospit_maternite($num_demande)
	{
		$donnees = ['numdemande' => $num_demande];
		$sql = "SELECT demandeprischar.matricule as matricule, demandeprischar.date as date_demande, login_traitement_en_cours, nomassure, datenais, demandeprischar.tel as contact_patient, numfam, numembr, adherent.polrempl as polrempl,
		adherent.codprod as codprod, adherent.datadh as datadh, dateincorp, codtypets, presta.nompresta as nompresta, presta.codpresta as codpresta, tarif_AM, tarif_AP, type_tarif, avis, nbrejour, motifhospit, login_marquage,
		obs_marquage, client.codcomp as codcomp, etatdemande, libprod, adherent.replik as replik
		FROM demandeprischar, adherent, produit, presta, client, police
		WHERE demandeprischar.matricule = adherent.matricule
		and demandeprischar.codpresta = presta.codpresta
		and adherent.polrempl = police.polrempl
		and adherent.codprod = produit.codprod
		and police.numcli = client.numcli
		and numdemande = :numdemande";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function info_de_la_demande_analyse_radio($num_demande)
	{
		$donnees = ['num_demande' => $num_demande];
		$sql = "SELECT demandeprischar.matricule as matricule, demandeprischar.date as date_demande, login_traitement_en_cours, nomassure, datenais, demandeprischar.tel as contact_patient, accord_patho, date_debut_patho, date_fin_patho, numfam, numembr, adherent.polrempl as polrempl,
		adherent.codprod as codprod, adherent.datadh as datadh, dateincorp, codtypets, presta.nompresta as nompresta, presta.codpresta as codpresta, tarif_AM, tarif_AP, type_tarif, avis, nbrejour, motifhospit, login_marquage, obs_marquage,
		client.codcomp as codcomp, verdict, observation, auteur_appel, date_appel, heure_appel, renseigclini, medecin, specialitemed, etatdemande, libprod, montant_psang_souscrit, montant_psang_applique, adherent.replik as replik
		FROM demandeprischar, adherent, produit, presta, client, police
		WHERE demandeprischar.matricule = adherent.matricule
		and demandeprischar.codpresta = presta.codpresta
		and adherent.polrempl = police.polrempl
		and adherent.codprod = produit.codprod
		and police.numcli = client.numcli
		and numdemande = :num_demande";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function info_de_la_demande_dentaire($num_demande)
	{
		$donnees = ['numdemandedent' => $num_demande];
		$sql = "SELECT dentaire.matricule as matricule, presta.codpresta as codpresta, dentaire.montant as montant, nomassure, datenais, contactpatient as contact_patient, numfam, numembr, adherent.polrempl as polrempl,
		adherent.codprod as codprod, adherent.datadh as datadh, dateincorp, codtypets, presta.nompresta as nompresta, tarif_AM, tarif_AP, type_tarif, login_traitement_en_cours, login_marquage,
		obs_marquage, client.codcomp as codcomp, etatdemande, libprod, adherent.replik as replik
		FROM dentaire, adherent, presta, client, police, produit
		WHERE adherent.matricule = dentaire.matricule
		and dentaire.prestataire = presta.codpresta
		and adherent.polrempl = police.polrempl
		and adherent.codprod = produit.codprod
		and police.numcli = client.numcli
		and numdemandedent = :numdemandedent";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function historique_prise_en_charge_dentaire($matricule, $date_debut, $date_fin)
	{
        $donnees = ['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin];
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numpch, prischar.montsoin as montsoin,
				prischar.montremb as montremb, prischar.tickmod as tickmod, nomassure, numfam, nompresta, datepch, nomcli, client.codcomp as codcomp
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and annule != 1
				and prischar.matricule = :matricule
				and (prischar.numpch LIKE 'DENT%' OR prischar.numpch LIKE 'SD/%')
                and prischar.datepch BETWEEN :date_debut and :date_fin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function historique_soins_dentaires_refuses($matricule, $date_debut, $date_fin)
	{
		$donnees = [
			'matricule' => $matricule,
			'date_debut' => $date_debut,
			'date_fin' => $date_fin,
			'etatdemande' => 'refuse',
		];
		$sql = "SELECT dentaire.matricule as matricule, dentaire.numdemandedent as numpch,
				nomassure, numfam, nompresta, dentaire.datedemande as date_demande,
				nomcli, dentaire.motifrefus, dentaire.daterefus, dentaire.heurerefus,
				dentaire.user_refus
				FROM dentaire, adherent, presta, police, client
				WHERE dentaire.matricule = adherent.matricule
				and dentaire.prestataire = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and dentaire.etatdemande = :etatdemande
				and dentaire.matricule = :matricule
				and dentaire.datedemande BETWEEN :date_debut and :date_fin
				ORDER BY dentaire.datedemande DESC";
		return DB::SELECT($sql, $donnees);
	}

	public function historique_prise_en_charge_hospit_maternite($matricule, $date_debut, $date_fin)
	{
        $donnees = ['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin];
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numpch, prischar.montsoin as montsoin,
				prischar.montremb as montremb, prischar.tickmod as tickmod, nomassure, numfam, nompresta,
				datepch, nomcli, prischar.sejour as sejour, prischar.motifhosp as motifhosp, debsej, finsej, client.codcomp as codcomp
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and annule != 1
				and police.numcli = client.numcli
				and prischar.matricule = :matricule
                and prischar.datepch BETWEEN :date_debut and :date_fin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function historique_hospit_maternite_refusees($matricule, $date_debut, $date_fin)
	{
		$donnees = [
			'matricule' => $matricule,
			'date_debut' => $date_debut,
			'date_fin' => $date_fin,
			'etatdemande' => 'refuse',
		];
		$sql = "SELECT demandeprischar.matricule as matricule, demandeprischar.numdemande as numpch,
				nomassure, numfam, nompresta, demandeprischar.date as date_demande,
				nomcli, demandeprischar.motifhospit, demandeprischar.motifrefus,
				demandeprischar.daterefus, demandeprischar.heurerefus, demandeprischar.user_refus
				FROM demandeprischar, adherent, presta, police, client
				WHERE demandeprischar.matricule = adherent.matricule
				and demandeprischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and demandeprischar.etatdemande = :etatdemande
				and demandeprischar.numdemande NOT LIKE 'ANA%'
				and demandeprischar.numdemande NOT LIKE 'RAD%'
				and demandeprischar.numdemande NOT LIKE 'OPTIQ%'
				and demandeprischar.numdemande NOT LIKE 'OP/%'
				and demandeprischar.matricule = :matricule
				and demandeprischar.date BETWEEN :date_debut and :date_fin
				ORDER BY demandeprischar.date DESC";
		return DB::SELECT($sql, $donnees);
	}

    public function getInfosTarif(string $tabletarif, string $codprod, string $codpresta) : array
    {
        $donnees = ['codprod' => $codprod,'codpresta' => $codpresta];
        $sql = "SELECT $tabletarif.mtjour,$tabletarif.forfait,$tabletarif.mtnjnf,$tabletarif.mtprof,garantie.codgaran,garantie.libgaran, COUNT(*) as nbre_de_ligne
                FROM $tabletarif,garantie
                WHERE $tabletarif.codgaran=garantie.codgaran
                and garantie.pratique=1
                and $tabletarif.codprod= :codprod
                and  $tabletarif.codpresta= :codpresta
                GROUP BY garantie.libgaran,$tabletarif.mtjour,$tabletarif.forfait,$tabletarif.mtnjnf,$tabletarif.mtprof,garantie.codgaran";
        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function getInfosAssureHabilite(string $matricule) : array
    {
        $donnees = ['codtypgar' => 'CONS','matricule' => $matricule];
        $sql = "SELECT adherent.matricule, adherent.nomassure, adherent.datenais,adherent.codefiliation,adherent.polrempl, client.nomcli, produit.codprod,produit.libprod, client.codcomp,type_tarif , garantieproduit. *
                FROM adherent, police, client, produit, garantieproduit
                WHERE adherent.codprod = produit.codprod
                and produit.codprod = garantieproduit.codprod
                and adherent.polrempl = police.polrempl
                and police.numcli = client.numcli
                and garantieproduit.codtypgar = :codtypgar
                and adherent.matricule = :matricule";
        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function getInfosGarantie(string $type_garantie) : array
    {
        if($type_garantie){

            if($type_garantie === 'CONS'){
                $donnees = ['codtypgar' => $type_garantie,'pratique' => 1];
                $sql = "SELECT *
                        FROM garantie
                        WHERE pratique = :pratique
                        and codtypgar = :codtypgar
                        ORDER BY libgaran";
                $result = DB::SELECT($sql, $donnees);
            }else{
                $donnees = ['codtypgar' => $type_garantie];
                $sql = "SELECT *
                        FROM garantie
                        WHERE codtypgar = :codtypgar";
                $result = DB::SELECT($sql, $donnees);
            }
        }else{
            $result = [];
        }

        return $result;
    }

    public function getAutorisationsDiverses(string $type_bon, string $matricule, string $codpresta, string $codgaran, string $date_autorisation) : array
	{
        $donnees = ['type_bon' => $type_bon,'matricule' => $matricule,'codpresta' => $codpresta,'codgaran' => $codgaran,'date_autorisation' => $date_autorisation];

		$sql = "SELECT * FROM autorisations_diverses
                WHERE type_bon = :type_bon
                and matricule = :matricule
                and codgaran = :codgaran
                and codpresta = :codpresta
                and date_autorisation = :date_autorisation";

		$result = DB::SELECT($sql, $donnees);

		return $result;
	}

    public function getVilleCons(string $matricule, $parametre) : array
    {
        $donnees = ['matricule' => $matricule];
        if($parametre == 0){
            $sql = "SELECT idville
                    FROM bon
                    INNER JOIN presta ON bon.codpresta = presta.codpresta
                    WHERE bon.matricule = :matricule
                    AND bon.datebon >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)
                    AND bon.annule = 0
                    AND bon.partsog > 0";
        }else{
            $sql = "SELECT idville
                    FROM bon
                    INNER JOIN presta ON bon.codpresta = presta.codpresta
                    WHERE bon.matricule = :matricule
                    AND bon.datebon >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)
                    AND bon.annule = 0";
        }


        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getMaxBbonFacture(string $matricule,string $codegaran)
    {
        $donnees = ['matricule' => $matricule,'codegaran' => $codegaran];
        $sql = "SELECT codpresta,codgaran,datebon
                FROM bon
                WHERE matricule = :matricule
                AND codgaran = :codegaran
                AND partsog > 0
                AND datebon >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
                AND annule =0";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getBonPrintMoinsDe4Jrs(string $matricule, string $codegaran) : array
    {
        $donnees = ['matricule' => $matricule,'codegaran' => $codegaran,'annule' => 0];

        $sql = "SELECT count(numbon) as nbreDeBonJour
                FROM bon
                WHERE codgaran = :codegaran
                and annule = :annule
                and matricule = :matricule
                and datebon >= DATE_SUB(CURDATE(), INTERVAL 3 DAY)";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getConsultationIdem(string $matricule, string $codgaran) : array
    {
        $dateDuJour = date('Y-m-d');
        $dateDuLendemain = date('Y-m-d', strtotime($dateDuJour.' +1 day'));
        $donnees = [
            'matricule' => $matricule,
            'codgaran' => $codgaran,
            'dateDebut' => $dateDuJour,
            'dateFin' => $dateDuLendemain,
            'annule' => 0,
            'montant' => 0,
            'partsog' => 0,
        ];

        $sql = "SELECT numbon,codpresta,codgaran
                FROM bon
                WHERE matricule = :matricule
                AND codgaran = :codgaran
                AND datebon >= :dateDebut
                AND datebon < :dateFin
                AND annule = :annule
                AND montant > :montant
                AND partsog > :partsog";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getMyTarif(string $my_tarifpresta, string $codegaran, string $codproduit, string $prestataire)
    {
        if(!empty($codproduit)){
            $donnees = ['codgaran' => $codegaran,'codprod' => $codproduit,'codpresta' => $prestataire];

            $sql = "SELECT mtjour,mtnjnf,mtprof,forfait
                    FROM $my_tarifpresta
                    WHERE codgaran = :codgaran
                    and codprod = :codprod
                    and codpresta = :codpresta
                    limit 1";
        }else{
            $donnees = ['codgaran' => $codegaran,'codpresta' => $prestataire];

            $sql = "SELECT mtjour,mtnjnf,mtprof,forfait
                    FROM $my_tarifpresta
                    WHERE codgaran = :codgaran
                    and codpresta = :codpresta
                    limit 1";
        }


        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getTraceGestionBon($numeroBon)
    {
        $donnees = ['numbon' => $numeroBon];

        $sql = "SELECT tdetailbon.numbon,gestionbon.codpresta,gestionbon.matricule,gestionbon.codsit,gestionbon.cotypbon
                FROM gestionbon,tdetailbon
                WHERE gestionbon.codesortie = tdetailbon.codesortie
                and tdetailbon.numbon = :numbon";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getTraceGestionBonService($numbon, string $codpresta, $codservice)
    {
        $donnees = ['numbon' => $numbon,'codpresta' => $codpresta,'codeservice' => $codservice];

        $sql = "SELECT tdetailbon.numbon,gestionbon.codpresta,gestionbon.matricule,gestionbon.codsit
                FROM gestionbon,tdetailbon
                WHERE gestionbon.codesortie = tdetailbon.codesortie
                and tdetailbon.numbon = :numbon
                and gestionbon.codpresta = :codpresta
                and gestionbon.codeservice = :codeservice";

        $result = DB::SELECT($sql, $donnees);

         return $result;
    }

    public function getSituationBon($numbon)
    {
        $donnees = ['numbon' => $numbon];
        $sql = "SELECT numbon,annule
                FROM bon
                WHERE numbon = :numbon";
        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getNbreDeBonJournalier(string $matricule)
    {
        $dateDuJour = date('Y-m-d');
        $dateDuLendemain = date('Y-m-d', strtotime($dateDuJour.' +1 day'));
        $donnees = [
            'matricule' => $matricule,
            'dateDebut' => $dateDuJour,
            'dateFin' => $dateDuLendemain,
        ];

        $sql = "SELECT count(numbon) as nbreDeBonJour,max(datebon) as dateMax
                FROM bon
                WHERE matricule = :matricule
                AND datebon >= :dateDebut
                AND datebon < :dateFin
                AND annule = 0";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getNbreDeBonHebdo(string $matricule)
    {
        $donnees = ['matricule' => $matricule];

        $sql = "SELECT count(numbon) as nbreDeBon,max(datebon) as dateMax FROM bon WHERE matricule = :matricule and EXTRACT(WEEK FROM datebon) = EXTRACT(WEEK FROM now()) and annule = 0";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getNbreDeBonMensuel(string $matricule)
    {
        $donnees = ['matricule' => $matricule];

        $sql = "SELECT count(numbon) as nbreDeBon,max(datebon) as dateMax
                FROM bon
                WHERE matricule = :matricule
                AND datebon >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                AND datebon < DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01')
                AND annule = 0";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getNbreDeBonMensuelAutre(string $matricule)
    {
        $donnees = ['matricule' => $matricule];

        $sql = "SELECT count(numbon) as nbreDeBon,max(datebon) as dateMax
                FROM bon
                WHERE matricule = :matricule
                AND datebon >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                AND datebon < DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01')
                AND annule = 0
                AND partsog > 0";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    private function bonNumeroExpression(string $column): string
    {
        return "CASE
                    WHEN UPPER(LEFT(TRIM($column), 2)) = 'BC'
                        THEN CAST(SUBSTRING(TRIM($column), 3) AS UNSIGNED)
                    WHEN UPPER(LEFT(TRIM($column), 1)) = 'P'
                        THEN CAST(SUBSTRING(TRIM($column), 2) AS UNSIGNED)
                    ELSE CAST(LEFT(TRIM($column), 6) AS UNSIGNED)
                END";
    }

    private function bonNumeroPattern(string $numeroBon): string
    {
        $numeroBon = strtoupper(trim($numeroBon));

        if (preg_match('/^BC[0-9]{4}$/', $numeroBon)) {
            return '^BC[0-9]{4}$';
        }

        if (preg_match('/^P[0-9]{1,6}$/', $numeroBon)) {
            return '^P[0-9]{1,6}$';
        }

        if (preg_match('/^[0-9]{1,6}P$/', $numeroBon)) {
            return '^[0-9]{1,6}P$';
        }

        return '^[0-9]{1,6}BC$';
    }

    public function getInfosUseBon(string $codpresta, $numbon)
    {
        $donnees = [
            'codpresta' => $codpresta,
            'numero_bon' => extraire_numero_bon($numbon),
            'pattern_bon' => $this->bonNumeroPattern($numbon),
        ];

        $sql = "SELECT codpresta, cotypbon, nomporteur,qtitesortie,dateremise,pliasse,dliasse,codesortie
                FROM gestionbon
                WHERE codpresta = :codpresta
                AND TRIM(dliasse) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('dliasse') . " = :numero_bon";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getSimpleGestionBon($codeprestataire, $date_new_gestion)
    {
        $donnees = ['codpresta' => $codeprestataire, 'dateremise' => $date_new_gestion];

        $sql = "SELECT codpresta, cotypbon, nomporteur,qtitesortie,dateremise,pliasse,dliasse
                FROM  gestionbon
                WHERE codpresta = :codpresta
                and dateremise >= :dateremise
                and bonutilise = 0
                AND TRIM(pliasse) REGEXP '^(BC[0-9]{4}|P[0-9]{1,6}|[0-9]{1,6}(BC|P))$'
                AND TRIM(dliasse) REGEXP '^(BC[0-9]{4}|P[0-9]{1,6}|[0-9]{1,6}(BC|P))$'
                ORDER BY  dateremise DESC";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getGestionBon(string $codeprestataire, string $date_new_gestion, $codeservice)
    {
        $donnees = [
                    'codeservice' => $codeservice,
                    'codpresta' => $codeprestataire,
                    'dateremise' => $date_new_gestion
                ];

        $sql = "SELECT codpresta, cotypbon, nomporteur,qtitesortie,dateremise,pliasse,dliasse
                FROM  gestionbon
                WHERE codeservice = :codeservice
                and codpresta = :codpresta
                and dateremise >= :dateremise
                and bonutilise = 0
                AND TRIM(pliasse) REGEXP '^(BC[0-9]{4}|P[0-9]{1,6}|[0-9]{1,6}(BC|P))$'
                AND TRIM(dliasse) REGEXP '^(BC[0-9]{4}|P[0-9]{1,6}|[0-9]{1,6}(BC|P))$'
                ORDER BY  dateremise DESC";

        $result = DB::SELECT($sql, $donnees);

        return $result ;
    }

    public function getBonUtilise($param_1,$param_2)
    {
        $donnees = [
            'pattern_bon' => $this->bonNumeroPattern($param_1),
            'numero_debut' => extraire_numero_bon($param_1),
            'numero_fin' => extraire_numero_bon($param_2),
        ];

        $sql = "SELECT count(numbon) as nbreBon
                FROM bon
                WHERE TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getSeuilBon($param)
    {
        $donnees = ['codtypbon' => $param];

        $sql = "SELECT seuil
               FROM typebon
               WHERE codtypbon = :codtypbon";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getBonNonAnnule($param_1,$param_2)
    {
        $donnees = [
            'pattern_bon' => $this->bonNumeroPattern($param_1),
            'numero_debut' => extraire_numero_bon($param_1),
            'numero_fin' => extraire_numero_bon($param_2),
        ];

        $sql = "SELECT count(numbon) as nbrebon
                FROM bon
                WHERE annule = 0
                AND TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getBonAnnule($param_1,$param_2)
    {
        $donnees = [
            'pattern_bon' => $this->bonNumeroPattern($param_1),
            'numero_debut' => extraire_numero_bon($param_1),
            'numero_fin' => extraire_numero_bon($param_2),
        ];

        $sql = "SELECT count(numbon) as nbrebon
                FROM bon
                WHERE annule = 1
                AND TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getDernierBon($param_1,$param_2)
    {
        $donnees = [
            'pattern_bon' => $this->bonNumeroPattern($param_1),
            'numero_debut' => extraire_numero_bon($param_1),
            'numero_fin' => extraire_numero_bon($param_2),
        ];

        $sql = "SELECT MAX(" . $this->bonNumeroExpression('numbon') . ") as maxbon
                FROM bon
                WHERE TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $row = DB::selectOne($sql, $donnees);

        return $row ? [$row] : [];
    }

    public function getDernierNumeroBonBC()
    {
        $sql = "SELECT MAX(numero) AS maxbon
                FROM (
                    SELECT CAST(SUBSTRING(TRIM(numbon), 3) AS UNSIGNED) AS numero
                    FROM bon
                    WHERE TRIM(numbon) REGEXP '^BC[0-9]{4}$'
                    UNION ALL
                    SELECT CAST(SUBSTRING(TRIM(numbon), 3) AS UNSIGNED) AS numero
                    FROM tdetailbon
                    WHERE TRIM(numbon) REGEXP '^BC[0-9]{4}$'
                    UNION ALL
                    SELECT CAST(SUBSTRING(TRIM(pliasse), 3) AS UNSIGNED) AS numero
                    FROM gestionbon
                    WHERE TRIM(pliasse) REGEXP '^BC[0-9]{4}$'
                    UNION ALL
                    SELECT CAST(SUBSTRING(TRIM(dliasse), 3) AS UNSIGNED) AS numero
                    FROM gestionbon
                    WHERE TRIM(dliasse) REGEXP '^BC[0-9]{4}$'
                ) AS numeros_bon";

        $row = DB::selectOne($sql);

        return $row ? (int) $row->maxbon : 0;
    }

    public function getPathoSoigne(string $pr_code)
    {
        $donnees = ['pr_code' => $pr_code];

        $sql = "SELECT codpat FROM patho_soigne WHERE pr_code = :pr_code";

        $result = DB::SELECT($sql, $donnees);

        return $result ;
    }

    public function verifInterdictionMedicament(string $pr_code,string $matricule)
	{
        $donnees = ['pr_code' => $pr_code, 'matricule' => $matricule];

		$sql = "SELECT * FROM medicaments_interdits WHERE pr_code = :pr_code and matricule = :matricule";

		$result = DB::SELECT($sql, $donnees);

        return $result ;
	}

    public function getPathoDeclare(string $codpatho,string $matricule)
    {
        $sql = "SELECT * FROM patho_declare WHERE codpat IN ('".$codpatho."') and matricule = '".$matricule."'";

        $result = DB::SELECT($sql);

        return $result ;
    }

    public function getUniquePharmaProd(string $pr_code)
    {
        $donnees = ['pr_code' => $pr_code];

        $sql = "SELECT pr_nom FROM pharmaprod WHERE pr_code = :pr_code";

        $result = DB::SELECT($sql,$donnees );

        return $result ;
    }

    public function listePharmaprodPourSelect(string $pr_code)
    {

        $sql = "SELECT pr_code, pr_nom FROM pharmaprod ORDER BY pr_nom";
        return DB::select($sql);
    }

    public function isMedicamentAutorisePourMatricule(string $pr_code, string $matricule): bool
    {
        return DB::table('medicaments_autorises_rembourse')
            ->where('pr_code', $pr_code)
            ->where('matricule', $matricule)
            ->exists();
    }

    public function ajouterMedicamentAutorisePourMatricule(string $pr_code, string $matricule, ?string $cree_par = null): bool
    {
        $data = [
            'pr_code' => $pr_code,
            'matricule' => $matricule,
            'cree_par' => $cree_par,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        try {
            DB::table('medicaments_autorises_rembourse')->insert($data);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function supprimerMedicamentAutorisePourMatricule(int $id): void
    {
        DB::table('medicaments_autorises_rembourse')->where('id', $id)->delete();
    }

    public function listeMedicamentsAutorisesPourMatricule(?string $term = null)
    {
        if ($term) {
            $term = '%'.$term.'%';
            $sql = "SELECT mar.id, mar.pr_code, pp.pr_nom, mar.matricule, mar.created_at
                    FROM medicaments_autorises_rembourse mar
                    LEFT JOIN pharmaprod pp ON pp.pr_code = mar.pr_code
                    WHERE mar.matricule LIKE ? OR mar.pr_code LIKE ? OR pp.pr_nom LIKE ?
                    ORDER BY mar.created_at DESC";
            return DB::select($sql, [$term, $term, $term]);
        }
        $sql = "SELECT mar.id, mar.pr_code, pp.pr_nom, mar.matricule, mar.created_at
                FROM medicaments_autorises_rembourse mar
                LEFT JOIN pharmaprod pp ON pp.pr_code = mar.pr_code
                ORDER BY mar.created_at DESC";
        return DB::select($sql);
    }

    public function delete_lignes($table, $id_name, $id) {
		// suppression de plus d'une ligne de la table
        $result = DB::table($table)->where($id_name , $id)->delete();
	}

	public function historique_prise_en_charge_analyses_radios($matricule, $date_debut, $date_fin)
	{
        $donnees = ['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin];
		$sql = "SELECT bondanalyse.matricule as matricule, bondanalyse.numbonanal as numbonanal, bondanalyse.montant_brut as montant_brut,
				bondanalyse.part_sogemad as part_sogemad, bondanalyse.ticket_moderateur as ticket_moderateur, nomassure, numfam, nompresta,
				datebon, nomcli, bondanalyse.libaffection as libaffection, client.codcomp as codcomp
				FROM bondanalyse, adherent, presta, police, client
				WHERE bondanalyse.matricule = adherent.matricule
				and bondanalyse.codpresta = presta.codpresta
				and annule != 1
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and bondanalyse.matricule = :matricule
                and bondanalyse.datebon BETWEEN :date_debut and :date_fin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function historique_examens_radios_refuses($matricule, $date_debut, $date_fin)
	{
		$donnees = [
			'matricule' => $matricule,
			'date_debut' => $date_debut,
			'date_fin' => $date_fin,
			'etatdemande' => 'refuse',
		];
		$sql = "SELECT demandeprischar.matricule as matricule, demandeprischar.numdemande as numbonanal,
				nomassure, numfam, nompresta, demandeprischar.date as datebon, nomcli,
				demandeprischar.renseigclini as libaffection, demandeprischar.motifrefus,
				demandeprischar.daterefus, demandeprischar.heurerefus, demandeprischar.user_refus
				FROM demandeprischar, adherent, presta, police, client
				WHERE demandeprischar.matricule = adherent.matricule
				and demandeprischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and demandeprischar.etatdemande = :etatdemande
				and ((demandeprischar.numdemande LIKE 'ANA%') OR (demandeprischar.numdemande LIKE 'RAD%'))
				and demandeprischar.matricule = :matricule
				and demandeprischar.date BETWEEN :date_debut and :date_fin
				ORDER BY demandeprischar.date DESC";
		return DB::SELECT($sql, $donnees);
	}

	public function get_nbre_hospit($matricule, $radical)
    {
		$donnees = ['matricule' => $matricule, 'numpch' => $radical.'%', 'annule' => 0];
        $sql = "SELECT count(numpch) as nbre_de_bon, max(debsej) as date_max
                FROM prischar WHERE matricule = :matricule
                and numpch LIKE :numpch
                and annule = :annule
                and EXTRACT(YEAR_MONTH FROM debsej) = EXTRACT(YEAR_MONTH FROM NOW())";
		$row = DB::selectOne($sql, $donnees);
		return $row ? [$row] : [];
    }

	public function get_autorisations_diverses($type_bon, $matricule, $codpresta, $codgaran, $date_autorisation)
	{
		$donnees = ['type_bon' => $type_bon,
					'matricule' => $matricule,
					'codgaran' => $codgaran,
					'codpresta' => $codpresta,
					'date_autorisation' => $date_autorisation
					];
		$sql = "SELECT * FROM autorisations_diverses
				WHERE type_bon = :type_bon
				and matricule = :matricule
				and codgaran = :codgaran
				and codpresta = :codpresta
				and date_autorisation = :date_autorisation";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_last_hospit($matricule, $codpresta)
	{
		$donnees = ['matricule' => $matricule,
					'codpresta' => $codpresta,
					'numdemande' => 'HOS%',
					'numdemande_legacy' => 'HO/%'
					];
		$sql = "SELECT MAX(date) as date, MAX(numdemande) as numdemande, etatdemande, heure, nbrejour AS nbrejours
				FROM demandeprischar
				WHERE matricule = :matricule
				and codpresta = :codpresta
				and (numdemande LIKE :numdemande OR numdemande LIKE :numdemande_legacy)
				and etatdemande = 'traite'
				GROUP BY numdemande, etatdemande, heure, nbrejour
				ORDER BY numdemande DESC
				LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function get_last_hospit_attente($matricule, $codpresta)
	{
		$donnees = ['matricule' => $matricule,
					'codpresta' => $codpresta,
					'numdemande' => 'HOS%',
					'numdemande_legacy' => 'HO/%'
					];
		$sql = "SELECT MAX(date) as date, MAX(numdemande) as numdemande, etatdemande, heure, nbrejour AS nbrejours
				FROM demandeprischar
				WHERE matricule = :matricule
				and codpresta = :codpresta
				and (numdemande LIKE :numdemande OR numdemande LIKE :numdemande_legacy)
                and etatdemande = ''
				GROUP BY numdemande, etatdemande, heure, nbrejour
				ORDER BY numdemande DESC
				LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function infos_code_validation($numpch)
	{
		$donnees = ['numdemande' => $numpch];
		$sql = "SELECT codevalidation, nompresta, natpch, datepch, login, codevaldemande.codpresta as codpresta, imprime
				FROM codevaldemande, presta, prischar
				WHERE codevaldemande.codpresta = presta.codpresta
				and codevaldemande.numdemande = prischar.numpch
				and numdemande = :numdemande";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function infos_code_validation_verif_simple($numpch)
	{
		$donnees = ['numdemande' => $numpch];
		$sql = "SELECT codevalidation, codevaldemande.codpresta as codpresta, imprime
				FROM codevaldemande, presta
				WHERE codevaldemande.codpresta = presta.codpresta
				and numdemande = :numdemande";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function infos_de_la_prise_en_charge($numpch)
	{
		$donnees = ['numpch' => $numpch];
		$sql = "SELECT prischar.matricule as matricule, natpch, prischar.numpch as numpch, prischar.montsoin as montsoin, prischar.login as login,
				prischar.montremb as montremb, prischar.tickmod as tickmod, nomassure, numfam, datenais, adherent.polrempl as polrempl, contactpatient,
				nompresta, tarif_AM, tarif_AP, prischar.taux as taux, datepch, nomcli, prischar.sejour as sejour, prischar.observation as observation, prischar.motifhosp as motifhosp,
				debsej, finsej, typepch, plafmembre1, montant_ami, client.codcomp as codcomp, dateprol
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and prischar.numpch = :numpch";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

    public function getSavePrestabon($numbon, string $codpresta)
    {
        $donnees = ['numbon' => $numbon, 'codpresta' => $codpresta];

        $sql = "SELECT * FROM bon WHERE codpresta = :codpresta and numbon = :numbon";

        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function getTarifs(string $tableTarif, string $codePrestataire, string $codeGarantie, array $options = [])
    {
        // Traitement du code produit
        if (isset($options['codeProduit'])) {
            // Prise en considération de cette option
            $donnees = ['codpresta' => $codePrestataire, 'codgaran' => $codeGarantie, 'codprod' => $options['codeProduit']];

            $sql = "SELECT * FROM $tableTarif WHERE codpresta = :codpresta and codgaran = :codgaran and codprod = :codprod";
        }else{

            $donnees = ['codpresta' => $codePrestataire, 'codgaran' => $codeGarantie];

            $sql = "SELECT * FROM $tableTarif WHERE codpresta = :codpresta and codgaran = :codgaran";
        }

        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function getListeExamens(array $options = [])
    {
        if (isset($options['typeExamen'])) {
            // Prise en considération de cette option
            $donnees = ['codfamexam' => 'B'];

            switch ($options['typeExamen']) {
                case 'biologie':
                        $sql = "SELECT * FROM examen WHERE codfamexam = :codfamexam ORDER BY denomination";
                    break;
                case 'imagerie':
                        $sql = "SELECT * FROM examen WHERE codfamexam != :codfamexam ORDER BY denomination";
                    break;
                default:
                        $sql = "SELECT * FROM examen ORDER BY denomination";
                    break;
            }
        }else{
            $sql = "SELECT * FROM examen ORDER BY denomination";
        }

        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function getNbreDeBonValide(string $matricule,string $typeBon, string $periode)
    {
        switch ($typeBon) {
            case 'biologie':
                $table = 'bondanalyse' ;
                [$newPrefix, $legacyPrefix] = RequestNumber::searchPatterns('ANA');
                $donnees = [
                    'matricule' => $matricule,
                    'new_prefix' => $newPrefix,
                    'legacy_prefix' => $legacyPrefix,
                    'annule' => 0,
                ];

                if($periode == 'mois'){
                    $sql = "SELECT count(numbonanal) as nbreDeBon,max(datetraite) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and (numbonanal like :new_prefix OR numbonanal like :legacy_prefix)
                        and annule = :annule
                        and EXTRACT(YEAR_MONTH FROM datetraite) = EXTRACT(YEAR_MONTH FROM now())";
                }else{
                    $sql = "SELECT count(numbonanal) as nbreDeBon,max(datetraite) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and (numbonanal like :new_prefix OR numbonanal like :legacy_prefix)
                        and annule = :annule
                        and EXTRACT(YEAR FROM datetraite) = EXTRACT(YEAR FROM now())";
                }
                break;
            case 'imagerie':
                $table = 'bondanalyse' ;
                [$newPrefix, $legacyPrefix] = RequestNumber::searchPatterns('RAD');
                $donnees = [
                    'matricule' => $matricule,
                    'new_prefix' => $newPrefix,
                    'legacy_prefix' => $legacyPrefix,
                    'annule' => 0,
                ];

                if($periode == 'mois'){
                $sql = "SELECT count(numbonanal) as nbreDeBon,max(datetraite) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and (numbonanal like :new_prefix OR numbonanal like :legacy_prefix)
                        and annule = :annule
                        and EXTRACT(YEAR_MONTH FROM datetraite) = EXTRACT(YEAR_MONTH FROM now())";
                }else{
                    $sql = "SELECT count(numbonanal) as nbreDeBon,max(datetraite) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and (numbonanal like :new_prefix OR numbonanal like :legacy_prefix)
                        and annule = :annule
                        and EXTRACT(YEAR FROM datetraite) = EXTRACT(YEAR FROM now())";
                }
                break;
            case 'consultation':
                $table = 'bon' ;
                $donnees = ['matricule' => $matricule,'annule' => 0];

                if($periode == 'mois'){
                $sql = "SELECT count(numbon) as nbreDeBon,max(datetbon) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and annule = :annule
                        and EXTRACT(YEAR_MONTH FROM datebon) = EXTRACT(YEAR_MONTH FROM now())";
                }else{
                    $sql = "SELECT count(numbon) as nbreDeBon,max(datetbon) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and annule = :annule
                        and EXTRACT(YEAR FROM datebon) = EXTRACT(YEAR FROM now())";
                }
                break;
            case 'pharmacie':
                $table = 'medicservis' ;
                $donnees = ['matricule' => $matricule,'annule' => 0];

                if($periode == 'mois'){
                $sql = "SELECT count(numbon) as nbreDeBon,max(Dateservi) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and annule = :annule
                        and EXTRACT(YEAR_MONTH FROM Dateservi) = EXTRACT(YEAR_MONTH FROM now())";
                }else{
                    $sql = "SELECT count(numbon) as nbreDeBon,max(Dateservi) as dateMax
                        FROM $table
                        WHERE matricule = :matricule
                        and annule = :annule
                        and EXTRACT(YEAR FROM Dateservi) = EXTRACT(YEAR FROM now())";
                }
            break;

            default:
                    # code...
            break;
        }

        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
    }

    public function get_max_numdemande($typedemande,$table,$id_name)
    {
        if($typedemande == 'biologie')
        {
            $decoupe = 'ANA' ;
        }

        if($typedemande == 'imagerie')
        {
            $decoupe = 'RADIO' ;
        }

        $group_data = array('numdemande' => $decoupe.'%');

        $sql = "SELECT max($id_name) as maxi
                FROM $table
                WHERE $id_name like ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function nombre_ligne_non_validee_assure_plafond_atteint($matricule)
	{
		$group_data = array('matricule' => $matricule, 'traite' => '1');
		$sql =  "SELECT * FROM seuils_pharmacie WHERE matricule = :matricule AND ((traite != :traite) OR (traite IS NULL))";
        $result = DB::SELECT($sql, $group_data);
		return $result;
	}

    public function nombre_total_bon($matricule, $annee)
	{
        $group_data = array('matricule' => $matricule,'Dateservi' => $annee.'%');
		$sql =  "SELECT COUNT(numbon) as nbre FROM medicservis WHERE matricule = :matricule and Dateservi LIKE :Dateservi";
        $row = DB::selectOne($sql, $group_data);
        return $row ? [$row] : [];
	}

    public function get_membre_actif($numfam)
	{
        $group_data = array('numfam' => $numfam);
		$sql = "SELECT * FROM adherent WHERE datret IS NULL and numfam= :numfam";
		$result = DB::SELECT($sql, $group_data);

		return $result;
	}

    public function getReceptionFactures(string $table, string $codpresta, string $id_name, string $id_value)
    {
        $sql = "SELECT * FROM $table WHERE codpresta = :codpresta and $id_name = :id_value";

        return DB::SELECT($sql, ['codpresta' => $codpresta, 'id_value' => $id_value]);
    }


    public function visualisation_hospitalisation_maternite_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numbon, prischar.montsoin as montant_brut,
				prischar.montremb as part_sogemad, prischar.tickmod as ticket_moderateur, nomassure, numfam, nompresta,
				prischar.datetraite as datetraite, heuretraite, nomcli, prischar.sejour as sejour, prischar.motifhosp as motif, debsej, finsej, client.codcomp as codcomp
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}


    public function visualisation_analyse_radio_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT bondanalyse.matricule as matricule, bondanalyse.numbonanal as numbon, bondanalyse.montant_brut as montant_brut,
				bondanalyse.part_sogemad as part_sogemad, bondanalyse.ticket_moderateur as ticket_moderateur, nomassure, numfam, nompresta,
				bondanalyse.datetraite as datetraite, heuretraite, nomcli, client.codcomp as codcomp
				FROM bondanalyse, adherent, presta, police, client
				WHERE bondanalyse.matricule = adherent.matricule
				and bondanalyse.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}

	public function informations_de_la_demande_soumise($numdemande)
	{
		$donnees = ['numdemande' => $numdemande];
		$sql = "SELECT demandeprischar.date as datedemande, demandeprischar.heure as heuredemande, demandeprischar.nbrejour as sejour, demandeprischar.renseigclini as motif, demandeprischar.tel as contact_patient
				FROM demandeprischar
				WHERE numdemande = :numdemande";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function informations_de_la_demande_soumise_soins_dentaires($numdemande)
	{
		$donnees = ['numdemandedent' => $numdemande];
		$sql = "SELECT dentaire.datedemande as datedemande, dentaire.heuredemande as heuredemande, dentaire.contactpatient as contact_patient
				FROM dentaire
				WHERE numdemandedent = :numdemandedent";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

    public function visualisation_optique_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numbon, prischar.montsoin as montant_brut,
				prischar.montremb as part_sogemad, prischar.tickmod as ticket_moderateur, nomassure, numfam, nompresta,
				prischar.datetraite as datetraite, heuretraite, nomcli, prischar.sejour as sejour, prischar.motifhosp as motif,
				debsej, finsej, client.codcomp as codcomp, prischar.contactpatient as contact_patient
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}

    public function visualisation_soins_dentaires_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numbon, prischar.montsoin as montant_brut,
				prischar.montremb as part_sogemad, prischar.tickmod as ticket_moderateur, nomassure, numfam, nompresta,
				prischar.datetraite as datetraite, heuretraite, dentaire.datedemande as datedemande, dentaire.heuredemande as heuredemande,
				nomcli, prischar.sejour as sejour, prischar.motifhosp as motif, debsej, finsej, client.codcomp as codcomp, dentaire.contactpatient as contact_patient
				FROM prischar, dentaire, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and prischar.numpch = dentaire.numdemandedent
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
                $result = DB::SELECT($sql, $bindings);
		return $result;
	}

    public function visualisation_hospitalisation_maternite_analyse_radio_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT demandeprischar.matricule as matricule, demandeprischar.numdemande as numbon, nomassure, numfam, nompresta, accord_patho, date_debut_patho, date_fin_patho,
				demandeprischar.date as datedemande, demandeprischar.heure as heuredemande, nomcli, client.codcomp as codcomp, demandeprischar.tel as contact_patient
				FROM demandeprischar, adherent, presta, police, client
				WHERE demandeprischar.matricule = adherent.matricule
				and demandeprischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and ((etatdemande IS NULL) OR (etatdemande = ''))
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}

    public function visualisation_hospitalisation_maternite_analyse_radio_refusees($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT demandeprischar.matricule as matricule, demandeprischar.numdemande as numbon, nomassure, numfam, nompresta,
				demandeprischar.date as datedemande, demandeprischar.heure as heuredemande, nomcli, client.codcomp as codcomp,
				demandeprischar.tel as contact_patient, motifrefus, user_refus
				FROM demandeprischar, adherent, presta, police, client
				WHERE demandeprischar.matricule = adherent.matricule
				and demandeprischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and etatdemande = 'refuse'
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}

    public function visualisation_dentaire_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT dentaire.matricule as matricule, dentaire.numdemandedent as numbon, nomassure, numfam, nompresta,
				dentaire.datedemande as datedemande, dentaire.heuredemande as heuredemande, nomcli, client.codcomp as codcomp, dentaire.contactpatient as contact_patient
				FROM dentaire, adherent, presta, police, client
				WHERE dentaire.matricule = adherent.matricule
				and dentaire.prestataire = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and ((etatdemande IS NULL) OR (etatdemande = ''))
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}

    public function visualisation_dentaire_refusees($suite_req_presta, $suite_req_date_num_demande, $suite_req, array $bindings = [])
	{
		$sql = "SELECT dentaire.matricule as matricule, dentaire.numdemandedent as numbon, nomassure, numfam, nompresta,
				dentaire.datedemande as datedemande, dentaire.heuredemande as heuredemande, nomcli, client.codcomp as codcomp,
				dentaire.contactpatient as contact_patient, motifrefus
				FROM dentaire, adherent, presta, police, client
				WHERE dentaire.matricule = adherent.matricule
				and dentaire.prestataire = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and etatdemande = 'refuse'
				$suite_req
				$suite_req_presta
				$suite_req_date_num_demande";
        $result = DB::SELECT($sql, $bindings);
		return $result;
	}

	public function tableau_de_bord_donnees_consultations($date_debut, $date_fin, $codpresta)
	{
		$date_debut = $date_debut.' 00:00:00';
		$date_fin = $date_fin.' 23:59:59';

		$donnees = [
					'annule' => 0,
					'codpresta' => $codpresta,
					'date_debut' => $date_debut,
					'date_fin' => $date_fin
				   ];
		$sql = "SELECT bon.matricule as matricule, bon.numbon as numbon, bon.datebon as datebon,
				bon.montant as montant, bon.partsog as partsog, nomassure, nomcli, libgaran
				FROM bon, garantie, adherent, presta, police, client
				WHERE bon.matricule = adherent.matricule
				and bon.codgaran = garantie.codgaran
				and bon.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and bon.annule = :annule
				and bon.codpresta = :codpresta
				and bon.datebon BETWEEN :date_debut and :date_fin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function tableau_de_bord_donnees_analyse_radio($date_debut, $date_fin, $codpresta)
	{
		$donnees = [
					'annule' => 0,
					'codpresta' => $codpresta,
					'date_debut' => $date_debut,
					'date_fin' => $date_fin
				   ];
		$sql = "SELECT bondanalyse.matricule as matricule, bondanalyse.numbonanal as numbon, bondanalyse.datebon as datebon,
				bondanalyse.montant_brut as montant, bondanalyse.part_sogemad as partsog, nomassure, nomcli
				FROM bondanalyse, adherent, presta, police, client
				WHERE bondanalyse.matricule = adherent.matricule
				and bondanalyse.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and bondanalyse.annule = :annule
				and bondanalyse.codpresta = :codpresta
				and bondanalyse.datebon BETWEEN :date_debut and :date_fin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function tableau_de_bord_donnees_hospit_maternite($date_debut, $date_fin, $codpresta)
	{
		$donnees = [
					'annule' => 0,
					'codpresta' => $codpresta,
					'date_debut' => $date_debut,
					'date_fin' => $date_fin
				   ];
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numbon, prischar.datepch as datebon,
				prischar.montsoin as montant, prischar.montremb as partsog, nomassure, nomcli
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and prischar.annule = :annule
				and prischar.codpresta = :codpresta
				and prischar.datepch BETWEEN :date_debut and :date_fin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}


    public function tableau_de_bord_donnees_pharmacie($date_debut, $date_fin, $codpresta, $suite_complementaire)
	{
		$donnees = [
					'codpresta_actif' => $codpresta,
					'date_debut_actif' => $date_debut,
					'date_fin_actif' => $date_fin,
					'codpresta_supprime' => $codpresta,
					'date_debut_supprime' => $date_debut,
					'date_fin_supprime' => $date_fin
				   ];
        $sql = "SELECT medicservis.matricule as matricule, medicservis.numbon as numbon, medicservis.Dateservi as datebon, taux,
                medicservis.complementaire as complementaire,
                medicservis.complementaire_confort as complementaire_confort,
                medicservis.complementaire_cmu as complementaire_cmu,
                medicservis.associe_a_confort as associe_a_confort,
				medicservis.mtbon as montant, medicservis.partsogemad as partsog, nomassure, nomcli,
                0 as is_deleted
				FROM medicservis, adherent, presta, police, client
				WHERE medicservis.matricule = adherent.matricule
				and medicservis.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and medicservis.codpresta = :codpresta_actif
				$suite_complementaire
				and medicservis.Dateservi BETWEEN :date_debut_actif and :date_fin_actif
                UNION ALL
                SELECT medicservis_supprime.matricule as matricule, medicservis_supprime.numbon as numbon, medicservis_supprime.Dateservi as datebon, medicservis_supprime.taux as taux,
                medicservis_supprime.complementaire as complementaire,
                medicservis_supprime.complementaire_confort as complementaire_confort,
                medicservis_supprime.complementaire_cmu as complementaire_cmu,
                medicservis_supprime.associe_a_confort as associe_a_confort,
				medicservis_supprime.mtbon as montant, medicservis_supprime.partsogemad as partsog, nomassure, nomcli,
                1 as is_deleted
				FROM medicservis_supprime, adherent, presta, police, client
				WHERE medicservis_supprime.matricule = adherent.matricule
				and medicservis_supprime.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and medicservis_supprime.codpresta = :codpresta_supprime
				$suite_complementaire
				and medicservis_supprime.Dateservi BETWEEN :date_debut_supprime and :date_fin_supprime
                ORDER BY datebon DESC";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}
// 	public function tableau_de_bord_donnees_pharmacie($date_debut, $date_fin, $codpresta, $suite_complementaire)
// 	{
// 		$donnees = [
// 					'codpresta' => $codpresta,
// 					'date_debut' => $date_debut,
// 					'date_fin' => $date_fin
// 				   ];
// 		$sql = "SELECT medicservis.matricule as matricule, medicservis.numbon as numbon, medicservis.Dateservi as datebon, taux,
// 				medicservis.mtbon as montant, medicservis.partsogemad as partsog, nomassure, nomcli
// 				FROM medicservis, adherent, presta, police, client
// 				WHERE medicservis.matricule = adherent.matricule
// 				and medicservis.codpresta = presta.codpresta
// 				and adherent.polrempl = police.polrempl
// 				and police.numcli = client.numcli
// 				and medicservis.codpresta = :codpresta
// 				$suite_complementaire
// 				and medicservis.Dateservi BETWEEN :date_debut and :date_fin";
// 		$result = DB::SELECT($sql, $donnees);
// 		return $result;
// 	}

	public function prise_en_charge_a_facturer($codpresta, $mois)
	{
		$donnees = [
					'annule' => 0,
					'codpresta' => $codpresta,
					'mois' => $mois.'%',
					'hospit' => 'HOS%',
					'hospit_legacy' => 'HO/%',
					'meo' => 'MEO%',
					'meo_legacy' => 'MO/%',
					'si' => 'SOIN%',
					'si_legacy' => 'SI/%'
				   ];
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numbon, prischar.datepch as datebon,
				prischar.montsoin as montant, prischar.montremb as partsog, nomassure, nomcli
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and prischar.annule = :annule
				and prischar.codpresta = :codpresta
				and prischar.datepch LIKE :mois
				and ((prischar.numpch LIKE :hospit) OR (prischar.numpch LIKE :hospit_legacy)
				OR (prischar.numpch LIKE :meo) OR (prischar.numpch LIKE :meo_legacy)
				OR (prischar.numpch LIKE :si) OR (prischar.numpch LIKE :si_legacy))";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function donnees_bon_a_facturer($codpresta, $numbon)
	{
		$donnees = [
					'annule' => 0,
					'codpresta' => $codpresta,
					'numpch' => $numbon,
					'hospit' => 'HOS%',
					'hospit_legacy' => 'HO/%',
					'meo' => 'MEO%',
					'meo_legacy' => 'MO/%',
					'si' => 'SOIN%',
					'si_legacy' => 'SI/%'
				   ];
		$sql = "SELECT prischar.matricule as matricule, prischar.numpch as numbon, prischar.datepch as datebon,
				prischar.montsoin as montant, prischar.montremb as partsog, nomassure, nomcli
				FROM prischar, adherent, presta, police, client
				WHERE prischar.matricule = adherent.matricule
				and prischar.codpresta = presta.codpresta
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and prischar.annule = :annule
				and prischar.codpresta = :codpresta
				and prischar.numpch = :numpch
				and ((prischar.numpch LIKE :hospit) OR (prischar.numpch LIKE :hospit_legacy)
				OR (prischar.numpch LIKE :meo) OR (prischar.numpch LIKE :meo_legacy)
				OR (prischar.numpch LIKE :si) OR (prischar.numpch LIKE :si_legacy))";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	/**
	 * Filtre SQL qui écarte les bons déjà facturés : rattachés à une facture du portail (facture_presta_bons)
	 * ou déjà saisis dans un décompte (factures de l'ancien circuit déjà réceptionnées).
	 * $source est écrit en dur par l'appelant (bon | prischar | bondanalyse | medicservis), jamais reçu du navigateur.
	 */
	private function filtre_bons_non_factures(bool $actif, string $source, string $colonne_numbon): string
	{
		if (!$actif) {
			return '';
		}

		// Bons de l'ancien circuit : ils ne sont pas dans facture_presta_bons, mais ceux déjà réceptionnés
		// sont dans decompt (numéro préfixé comme à la réception : consultation 0000…C, pharmacie 0000…).
		$numbon_decompte = match ($source) {
			'bon'         => "CONCAT('0000', ".$colonne_numbon.", 'C')",
			'medicservis' => "CONCAT('0000', ".$colonne_numbon.")",
			default       => $colonne_numbon,
		};

		// decompt.numbon est en latin1 : on convertit le numéro cherché (et non la colonne), sinon l'index
		// de decompt n'est pas utilisé et chaque bon parcourt toute la table.
		return " AND NOT EXISTS (SELECT 1 FROM facture_presta_bons fpb WHERE fpb.source = '".$source."' AND fpb.numbon = ".$colonne_numbon.") "
			." AND NOT EXISTS (SELECT 1 FROM decompt dcp WHERE dcp.numbon = CONVERT(".$numbon_decompte." USING latin1)) ";
	}

	/** @param bool $non_factures_seulement true = écarter les bons déjà présents dans une facture */
	public function facture_bons_consultation($codpresta, $periode_facture, bool $non_factures_seulement = false)
	{
		$donnees = [
					'codpresta' => $codpresta,
					'annule' => 0,
					'periode_facturation' => $periode_facture.'%',
					'partsog' => '0'
					];
		$filtre = $this->filtre_bons_non_factures($non_factures_seulement, 'bon', 'bon.numbon');
		$sql = "SELECT DISTINCT(bon.numbon) as numbon, 'bon' as source, bon.datebon as datebon, partsog as montant, bon.matricule as matricule, nomassure, bon.codcomp as codcomp, bon.codpresta as codpresta, nomcli, client.numcli as numcli
				FROM bon, adherent, police, client
				WHERE bon.matricule = adherent.matricule
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and bon.codpresta = :codpresta
				and annule = :annule
				and datebon LIKE :periode_facturation
				and partsog > :partsog
				$filtre
				ORDER BY numcli, datebon";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	/**
	 * @param string|null $profil  profil du prestataire facturé ; null = profil de l'utilisateur connecté (ancien comportement).
	 *                             À passer quand un agent facture pour un prestataire.
	 * @param bool $non_factures_seulement true = écarter les bons déjà facturés (et, en optique, les demandes marquées facturées)
	 */
	public function facture_prises_charge($codpresta, $periode_facture, $suite_prischar, ?string $profil = null, bool $non_factures_seulement = false)
	{
		$profil = $profil ?? (string) (session()->get('userdata')['user_profil'] ?? '');
		$filtre = $this->filtre_bons_non_factures($non_factures_seulement, 'prischar', 'prischar.numpch');

        if($profil == '16')
        {
			if ($non_factures_seulement) {
				$filtre .= " AND IFNULL(codevaldemande.facture, 0) = 0 ";
			}
			# OPTIQUE
			$donnees = [
						'datepch' => $periode_facture.'%',
						'daterattrapage' => $periode_facture.'%',
						'annule' => 0,
						'imprime' => 1,
						'codpresta' => $codpresta
					];
			$sql = "SELECT numpch as numbon, 'prischar' as source, datepch as datebon, montremb as montant, prischar.matricule as matricule, nomassure, prischar.codcomp as codcomp, prischar.codpresta as codpresta, nomcli, client.numcli as numcli, codevaldemande.facture as facture, (SELECT r.numrecep FROM recepsin r WHERE r.numregle = codevaldemande.numregle AND r.numcli = client.numcli LIMIT 1) as numrecep
			FROM prischar, codevaldemande, adherent, police, client
			WHERE prischar.numpch = codevaldemande.numdemande
			and prischar.matricule = adherent.matricule
			and adherent.polrempl = police.polrempl
			and police.numcli = client.numcli
			and (
					((datepch LIKE :datepch) and ((daterattrapage IS NULL) OR (daterattrapage = '0000-00-00')))
					OR
					((daterattrapage LIKE :daterattrapage) and (daterattrapage IS NOT NULL))
				)
			and annule = :annule
			and imprime = :imprime
			and prischar.codpresta = :codpresta
			$suite_prischar
			$filtre
			ORDER BY numcli, datebon";
		}else
		{
			# AUTRES
			$donnees = [
						'datepch' => $periode_facture.'%',
						'daterattrapage' => $periode_facture.'%',
						'annule' => 0,
						'codpresta' => $codpresta
					];
			$sql = "SELECT numpch as numbon, 'prischar' as source, datepch as datebon, montremb as montant, prischar.matricule as matricule, nomassure, prischar.codcomp as codcomp, prischar.codpresta as codpresta, nomcli, client.numcli as numcli
			FROM prischar, adherent, police, client
			WHERE prischar.matricule = adherent.matricule
			and adherent.polrempl = police.polrempl
			and police.numcli = client.numcli
			and (
					((datepch LIKE :datepch) and ((daterattrapage IS NULL) OR (daterattrapage = '0000-00-00')))
					OR
					((daterattrapage LIKE :daterattrapage) and (daterattrapage IS NOT NULL))
				)
			and annule = :annule
			and prischar.codpresta = :codpresta
			$suite_prischar
			$filtre
			ORDER BY numcli, datebon";
		}
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	/** @param bool $non_factures_seulement true = écarter les bons déjà présents dans une facture */
	public function facture_pch_analyse_radio($codpresta, $periode_facture, bool $non_factures_seulement = false)
	{
		$filtre = $this->filtre_bons_non_factures($non_factures_seulement, 'bondanalyse', 'bondanalyse.numbonanal');
		$donnees = [
					'annule' => 0,
					'datebon' => $periode_facture.'%',
					'daterattrapage' => $periode_facture.'%',
					'codpresta' => $codpresta
				   ];
		$sql = "SELECT DISTINCT(bondanalyse.numbonanal) as numbon, 'bondanalyse' as source, datebon, bondanalyse.matricule as matricule,
				nomassure, bondanalyse.codcomp as codcomp, bondanalyse.part_sogemad as montant,
				bondanalyse.codpresta as codpresta, nomcli, client.numcli as numcli
				FROM bondanalyse, adherent, police, client
				WHERE bondanalyse.matricule = adherent.matricule
				and adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and annule = :annule
                and (
                        ((datebon LIKE :datebon) and ((daterattrapage IS NULL) OR (daterattrapage = '0000-00-00')))
                        OR
                        ((daterattrapage LIKE :daterattrapage) and (daterattrapage IS NOT NULL))
                    )
				and bondanalyse.codpresta = :codpresta
				$filtre
				ORDER BY numcli, datebon";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	/** @param bool $non_factures_seulement true = écarter les bons déjà présents dans une facture */
	public function facture_bons_pharmacie($codpresta, $periode_facture, $suite_pharmacie, bool $non_factures_seulement = false)
	{
		$filtre = $this->filtre_bons_non_factures($non_factures_seulement, 'medicservis', 'medicservis.numbon');
		$donnees = [
					'periode_facturation' => $periode_facture.'%',
					'codpresta' => $codpresta
				   ];
		$sql = "SELECT medicservis.numbon as numbon, 'medicservis' as source, Dateservi as datebon, partsogemad as montant, medicservis.matricule as matricule, nomassure, medicservis.codcomp as codcomp, medicservis.codpresta as codpresta, nomcli, client.numcli as numcli
		FROM medicservis, adherent, police, client
		WHERE medicservis.matricule = adherent.matricule
		and adherent.polrempl = police.polrempl
		and police.numcli = client.numcli
		and Dateservi LIKE :periode_facturation
		and medicservis.codpresta = :codpresta
        and annule = 0
		$suite_pharmacie
		$filtre
		ORDER BY numcli, Dateservi";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	/** Factures déjà déposées (nouveau circuit facture_presta) pour un prestataire, une période et un type. */
	public function factures_deposees($codpresta, $periode_facture, $type_facture)
	{
		return DB::table('facture_presta as f')
			->leftJoin('facture_presta_bons as b', 'b.id_facture', '=', 'f.id')
			->where('f.codpresta', $codpresta)
			->where('f.periodconso', $periode_facture)
			->where('f.type_facture', $type_facture)
			->groupBy('f.id', 'f.refact', 'f.datfact', 'f.montant_reclame', 'f.statut', 'f.cree_par', 'f.created_at')
			->orderBy('f.id')
			->get(['f.id', 'f.refact', 'f.datfact', 'f.montant_reclame', 'f.statut', 'f.cree_par', 'f.created_at', DB::raw('COUNT(b.id) as nb_bons')]);
	}

	public function verif_bordereau_valide($codpresta, $periode_facture, $type)
	{
		$donnees = [
					'codpresta' => $codpresta,
					'periode_facture' => $periode_facture,
					'typfact' => 4
				   ];
		$sql = "SELECT * FROM recepsin
				WHERE codpresta = :codpresta
				and periodconso = :periode_facture
				and typfact = :typfact
				$type
				";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function details_du_reglement($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT numrecep, type, refact, datfact, montantsin, nomcli, client.numcli as numcli, libcomp, typfact, montdepot
		FROM recepsin, client, compagnie
		WHERE recepsin.numcli = client.numcli
		and client.codcomp = compagnie.codcomp
		and numregle = :numregle
		ORDER BY numcli";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function infos_num_reglement($numregle)
	{
		$donnees = [
					'numregle' => $numregle
				   ];
		$sql = "SELECT refact, periodconso FROM recepsin WHERE numregle = :numregle LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function infos_num_reglement_bordereau($numregle)
	{
		$donnees = [
					'numregle' => $numregle
				   ];
		$sql = "SELECT refact, periodconso,presta.codpresta as codpresta,nompresta, datdep, codmed,recepsin.type as type, traite, typfact, complement
				FROM recepsin, presta
				WHERE recepsin.codpresta=presta.codpresta and numregle = :numregle LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verification_existance_produit_pharmaceutique($medicament)
	{
		$donnees = [
					'pr_nom' => '%'.$medicament.'%'
				   ];
        $sql = "SELECT pr_code, pr_nom, IFNULL(rembourse_en_comp,0) AS rembourse_en_comp FROM pharmaprod WHERE pr_nom LIKE :pr_nom ORDER BY pr_nom";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function infos_bordereau_prestataire($codpresta, $mois, $annee)
	{
		if($mois == 12)
		{
			$mois_facturation = '1';
			$annee = $annee + 1;
		}else{$mois_facturation = $mois + 1;}

		if(strlen($mois_facturation) < 2){$mois_facturation = '0'.$mois_facturation;}
		$periode = $annee."-".$mois_facturation;

		$donnees = [
					'codpresta' => $codpresta,
					'periode' => '%'.$periode.'%',
					'typfact' => 4
				   ];
		$sql = "SELECT numregle, SUM(montpaye) as montpaye FROM recepsin
				WHERE codpresta = :codpresta
				and datcrea LIKE :periode
				and typfact = :typfact
				GROUP BY numregle";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function verif_validation_depot($codpresta, $periode)
	{
		$donnees = [
					'codpresta' => $codpresta,
					'periode' => $periode
					];
		$sql = "SELECT montant_depot FROM reception_facture_box WHERE codpresta = :codpresta and periode_fact = :periode";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function prix_medicament($code_medicament)
	{
		$donnees = ['pr_code' => $code_medicament];
		$sql =  "SELECT pharmaprod.pr_nom as nom_prod, detailmedics.prixuni as prix_prod
				 FROM pharmaprod, detailmedics
				 WHERE pharmaprod.pr_code = detailmedics.pr_code
				 and pharmaprod.pr_code LIKE :pr_code
				 LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verifier_prise_lunettes($matricule)
	{
        $codpresta = $codpresta ?? "";
        $periode = $periode ?? "";
		$donnees = [
					'codpresta' => $codpresta,
					'periode' => $periode
					];
		$sql = "SELECT montant_depot FROM reception_facture_box WHERE codpresta = :codpresta and periode_fact = :periode";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function verifie_la_derniere_prise_de_lunettes_de_l_assure($matricule)
	{
		$donnees = [
					'matricule' => $matricule,
					'annule' => 0,
					'numpch' => 'OPTIQ%',
					'numpch_legacy' => 'OP/%'
					];
		$sql = "SELECT MAX(datepch) as derniere_pch
				FROM prischar
				WHERE matricule = :matricule
				and annule = :annule
				and (numpch LIKE :numpch OR numpch LIKE :numpch_legacy)";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function rechercher_le_dernier_numero_de_prise_en_charge_optique($matricule)
	{
		$donnees = [
					'matricule' => $matricule,
					'annule' => 0,
					'numpch' => 'OPTIQ%',
					'numpch_legacy' => 'OP/%'
					];
		$sql = "SELECT MAX(numpch) as derniere_pch
				FROM prischar
				WHERE matricule = :matricule
				and annule = :annule
				and (numpch LIKE :numpch OR numpch LIKE :numpch_legacy)";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function garanties_du_produit($codprod)
	{
		$donnees = ['codprod' => $codprod];
		$sql = "SELECT * FROM garantieproduit, typgarantie
				WHERE garantieproduit.codtypgar = typgarantie.codtypgar
				and garantieproduit.codprod = :codprod";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function mise_a_jour_garantie_produit($donnees)
	{
		$sql = "UPDATE garantieproduit
				SET tauxpol = :tauxpol,
					tauxpub = :tauxpub,
					tauxcomp = :tauxcomp,
					carence = :carence,
					plafond = :plafond
				WHERE codtypgar = :codtypgar
				and codprod = :codprod
				";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function infos_du_client($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT *
				FROM police, client, compagnie
				WHERE police.numcli = client.numcli
				and  client.codcomp = compagnie.codcomp
				and client.numcli = :numcli";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_assure($suite_req)
	{
		$sql = "SELECT adherent.*, compagnie.libcomp as libcomp, police.numpol as numpol, client.nomcli as nomcli, client.numcli as numcli, police.dateff as dateff, police.dateff as datech
				FROM adherent, police, client, compagnie
				WHERE adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and client.codcomp = compagnie.codcomp
				$suite_req";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function recherche_assure_par_terme($terme)
	{
		return DB::table('adherent')
			->join('police', 'adherent.polrempl', '=', 'police.polrempl')
			->join('client', 'police.numcli', '=', 'client.numcli')
			->join('compagnie', 'client.codcomp', '=', 'compagnie.codcomp')
			->select(
				'adherent.*',
				'compagnie.libcomp as libcomp',
				'police.numpol as numpol',
				'client.nomcli as nomcli',
				'client.numcli as numcli',
				'police.dateff as dateff',
				'police.dateff as datech'
			)
			->where(function ($query) use ($terme) {
				$query->where('adherent.matricule', $terme)
					->orWhere('adherent.numfam', $terme)
					->orWhere('adherent.nomassure', 'like', '%' . $terme . '%');
			})
			->get();
	}

	public function verifie_si_code_pathologie_declare($matricule, $codpat)
	{
		$donnees = ['matricule' => $matricule, 'codpat' => $codpat];
		$sql = "SELECT codpat
				FROM patho_declare
				WHERE matricule = :matricule
				and codpat = :codpat";
        return DB::table('patho_declare')
            ->where('matricule', $matricule)
            ->where('codpat', $codpat)
            ->value('codpat') ?? '';
	}

	/**********************************************/
	public function get_liste_presta_sanitaire()
	{
		$sql = "SELECT * FROM presta WHERE codecateg not in (6,8,9) and actif = 1 ORDER BY nompresta";
        $result = DB::select($sql);
		return $result ?? '';
	}

    public function get_infos_bondanalyse($numbonanal)
	{
		$donnees = ['numbonanal' => $numbonanal, 'codtypgar' => 'exam', 'annule' => 0];
		$sql = "SELECT distinct(adherent.matricule),bondanalyse.numbonanal,bondanalyse.libaffection,produit.codprod,garantieproduit.tauxpol,garantieproduit.tauxpub,adherent.numfam,client.numcli,client.nomcli,nomassure,datenais,adherent.tel,adherent.nom,adherent.prenoms,login,user.user_phone,user.user_first_name,user.user_last_name,bondanalyse.datetraite,adherent.type_tarif,bondanalyse.prelevement,bondanalyse.montant_psang_souscrit,bondanalyse.montant_psang_applique,bondanalyse.montant_brut,bondanalyse.part_sogemad,bondanalyse.ticket_moderateur,presta.codpresta,presta.nompresta,presta.tarif_AP,presta.tarif_AM,presta.codtypets
                FROM adherent,bondanalyse,produit,garantieproduit,client,police,presta,user
                WHERE adherent.matricule=bondanalyse.matricule
                and produit.codprod=adherent.codprod
                and presta.codpresta=bondanalyse.codpresta
                and client.numcli=police.numcli
                and user.user_username=bondanalyse.login
                and adherent.codprod=garantieproduit.codprod
                and bondanalyse.annule= :annule
                and bondanalyse.numbonanal= :numbonanal
                and garantieproduit.codtypgar= :codtypgar
                and adherent.polrempl=police.polrempl";
		$result = DB::select($sql, $donnees);
		return $result;
	}

public function rapport_factures_reglees($date1,$date2,$codpresta,$codcomp,$detail)
	{

		$group_data = array('date1' => $date1,'date2' => $date2);

		if($codpresta){ $andcodpresta="and recepsin.codpresta ='$codpresta'"; }else{ $andcodpresta='';}
		if($codcomp){ $andcodcomp="and codcomp ='$codcomp'"; }else{ $andcodcomp='';}
		if($detail==1){ $andremise="and remise =1"; }else if($detail==2){ $andremise='and remise !=1';}else{ $andremise='';}

		$sql = " SELECT distinct(recepsin.numrecep),recepsin.datdep,recepsin.refact,recepsin.datfact,
							recepsin.numcli,reglement.numcheq,reglement.codbanq,reglement.datecheq,
							recepsin.codpresta,montantsin,montpaye,montrejet,dateremise,cni
							FROM recepsin,  reglement, decompt,client
							WHERE recepsin.numregle = reglement.numregle
							and recepsin.numrecep= decompt.numrecep $andcodpresta
							and recepsin.numcli= client.numcli $andcodcomp
							and regler =1 and traite =1 and valide =1
							$andremise
							and datdep BETWEEN :date1 and :date2
							order by recepsin.codpresta, datdep asc,recepsin.numcli,reglement.codbanq";

        $result = DB::select($sql, $group_data);
		return $result;
	}

    public function rapport_factures_point_des_cheques($date1,$date2,$codpresta,$codcomp,$numcheq,$codbanq)
	{
		$group_data = array('date1' => $date1,'date2' => $date2);

		if($codpresta){ $andcodpresta="and recepsin.codpresta ='$codpresta'"; }else{ $andcodpresta='';}
		if($codcomp){ $andcodcomp="and codcomp ='$codcomp'"; }else{ $andcodcomp='';}
		if ($codbanq) { $andcodbanq="and reglement.codbanq='$codbanq'" ;}else { $andcodbanq="";}
		if ($numcheq) { $andnumcheq="and numcheq = '$numcheq'" ;}else { $andnumcheq="";}

		$sql = "SELECT reglement.numcheq,reglement.datecheq, tab1.codpresta,codbanq,sum(montregle) as montpaye
							FROM reglement,(SELECT distinct(numregle),codpresta
											FROM recepsin WHERE traite=1 and
											valide=1 $andcodpresta
											and typfact != '2') as tab1
							WHERE tab1.numregle = reglement.numregle
							and regler =1
							$andnumcheq
							$andcodbanq
							and datecheq BETWEEN :date1 and :date2
							GROUP BY reglement.numcheq,reglement.codbanq,datecheq,reglement.numcheq,tab1.codpresta
							ORDER BY reglement.codbanq,datecheq asc,reglement.numcheq,tab1.codpresta";

        $result = DB::select($sql, $group_data);
        return $result;
	}

	public function rapport_factures_point_factures_recues($date1,$date2,$codpresta,$codcomp,$detail)
	{
		$group_data = array('date1' => $date1,'date2' => $date2);

		if($codpresta){ $andcible="and codpresta ='$codpresta'"; }else{ $andcible='';}
		if($codcomp){ $andcodcomp="and codcomp ='$codcomp'"; }else{ $andcodcomp='';}
		if($detail==1){ $andcodpresta=" and codpresta like '%P'"; }else if($detail==2){ $andcodpresta=" and codpresta NOT LIKE '%P' and codpresta NOT LIKE '%SINDIV' ";}else if($detail==3){ $andcodpresta=" and codpresta LIKE '%SINDIV' ";}else{ $andcodpresta='';}


		$sql = " SELECT distinct(recepsin.numrecep),numcli,datdep,recepsin.codpresta,montantsin,montpaye,montrejet,numcheq,codbanq,datecheq,dateremise,cni
						FROM recepsin,  reglement
						WHERE recepsin.numregle = reglement.numregle
						$andcodpresta
						$andcible
						and datdep BETWEEN :date1 and :date2
						order by recepsin.codpresta, datdep,datecheq asc";

        $result = DB::select($sql, $group_data);
        return $result;
	}

	public function rapport_factures_remises($date1,$date2,$codpresta,$codcomp,$detail)
	{
		$group_data = array('date1' => $date1,'date2' => $date2);

		if($codpresta){ $andcodpresta="and recepsin.codpresta ='$codpresta'"; }else{ $andcodpresta='';}
		if($codcomp){ $andcodcomp="and codcomp ='$codcomp'"; }else{ $andcodcomp='';}

		if($detail==1){ $orderby="order by recepsin.numcli, datdep asc"; }else
		if($detail==2){ $orderby='order by numcheq, datdep asc';}else
		{ $orderby='order by  recepsin.codpresta';}

		$sql = " SELECT distinct(recepsin.numrecep),recepsin.datdep,recepsin.refact,recepsin.datfact,
							recepsin.numcli,reglement.numcheq,reglement.codbanq,reglement.datecheq,
							recepsin.codpresta,montantsin,montpaye,montrejet,dateremise,cni
							FROM recepsin,  reglement, decompt,client
							WHERE recepsin.numregle = reglement.numregle
							and recepsin.numrecep= decompt.numrecep $andcodpresta
							and recepsin.numcli= client.numcli $andcodcomp
							and regler =1 and traite =1 and valide =1
							and remise =1
							and datdep BETWEEN :date1 and :date2
							$orderby ";

		$result = DB::select($sql, $group_data);
		return $result;
	}


	public function rapport_factures_non_reglees($date1,$date2,$codpresta,$codcomp,$detail)
	{
		$group_data = array('date1' => $date1,'date2' => $date2);

		if($codpresta){ $andcodpresta="and recepsin.codpresta ='$codpresta'"; }else{ $andcodpresta='';}
		if($codcomp){ $andcodcomp="and codcomp ='$codcomp'"; }else{ $andcodcomp='';}
		if($detail==1){ $andvalide="and traite =1 and valide =1"; }else if($detail==2){ $andvalide='and valide !=1';}else{ $andvalide='';}

		$sql = " SELECT distinct(recepsin.numrecep),recepsin.datdep,recepsin.refact,recepsin.datfact,
							recepsin.numcli,recepsin.codpresta,montantsin,montpaye,montrejet
							FROM recepsin,  reglement, decompt,client
							WHERE recepsin.numregle = reglement.numregle
							and recepsin.numrecep= decompt.numrecep $andcodpresta
							and recepsin.numcli= client.numcli $andcodcomp
							and regler !=1  $andvalide
							and datdep BETWEEN :date1 and :date2
							ORDER BY recepsin.codpresta, datdep asc,recepsin.numcli ";
		$result = DB::select($sql, $group_data);
		return $result;
	}

    public function get_consommation_periodique($date_debut,$date_fin,$type_prestataire,array $options = [])
	{
        switch ($type_prestataire) {
            case 'clinique':
                if (isset($options['client'])) {
                    // Prise en considération de cette option
                    $group_data = ['date_debut' => $date_debut, 'date_fin' => $date_fin, 'numcli' => $options['client']];
                    $sql = "SELECT LEFT(bon.datebon,10) as datebon,bon.matricule,bon.codpresta,adherent.nomassure,bon.codgaran,count(bon.numbon) as Nbre,SUM(bon.montant) as TOTAL,SUM(bon.partsog) as NAP,adherent.numfam
                            FROM bon,adherent,police,client
                            WHERE LEFT(bon.datebon,10) BETWEEN :date_debut and :date_fin
                            and bon.matricule=adherent.matricule
                            and adherent.polrempl=police.polrempl
                            and police.numcli=client.numcli
                            and client.numcli= :numcli
                            and bon.annule=0
                            GROUP BY LEFT(bon.datebon,10),bon.matricule,bon.codpresta,adherent.nomassure,adherent.numfam,bon.codgaran
                            ORDER BY LEFT(bon.datebon,10)";
                }else{
                    $group_data = ['date_debut' => $date_debut, 'date_fin' => $date_fin];
                    $sql = "SELECT bon.codpresta,presta.nompresta,presta.tel,count(bon.codpresta) as nbre,sum(bon.montant) as total,sum(bon.partsog) as nap
                            FROM bon,presta
                            WHERE bon.annule=0
                            and left(bon.datebon,10) BETWEEN :date_debut and :date_fin
                            and bon.codpresta=presta.codpresta
                            GROUP BY presta.nompresta,bon.codpresta,presta.tel
                            ORDER BY total desc";
                }

                break;
            case 'pharmacie':
                if (isset($options['client'])) {
                    // Prise en considération de cette option
                    $group_data = ['date_debut' => $date_debut, 'date_fin' => $date_fin, 'numcli' => $options['client']];
                    $sql = "SELECT medicservis.dateservi,medicservis.matricule,medicservis.codpresta,adherent.nomassure,presta.nompresta,count(medicservis.numbon) as Nbre,SUM(medicservis.mtbon) as TOTAL,SUM(medicservis.partsogemad) as NAP,adherent.numfam
                            FROM medicservis,adherent,presta,police,client
                            WHERE medicservis.dateservi BETWEEN :date_debut and :date_fin
                            and medicservis.codpresta=presta.codpresta
                            and medicservis.matricule=adherent.matricule
                            and adherent.polrempl=police.polrempl
                            and police.numcli=client.numcli
                            and client.numcli= :numcli
                            GROUP BY medicservis.dateservi,medicservis.matricule,medicservis.codpresta,adherent.nomassure,adherent.numfam,presta.nompresta
                            ORDER BY NAP desc";
                }else{
                    $group_data = ['date_debut' => $date_debut, 'date_fin' => $date_fin];
                    $sql = "SELECT medicservis.codpresta,presta.nompresta,presta.tel,count(medicservis.codpresta) as nbre,sum(medicservis.mtbon) as total,sum(medicservis.partsogemad) as nap
                            FROM medicservis,presta
                            WHERE medicservis.dateservi BETWEEN :date_debut and :date_fin
                            and medicservis.codpresta=presta.codpresta
                            GROUP BY medicservis.codpresta,presta.nompresta,presta.tel
                            ORDER BY nap desc";
                }
                break;
            default:
                # code...
                break;
        }

		$result = DB::select($sql, $group_data);
		return $result;
	}

    public function get_assure_principal($numfam)
	{
        $group_data = array('numfam' => $numfam);
		$sql = "SELECT nomassure,matricule,tel
                FROM adherent
                WHERE numfam = :numfam
                and codefiliation = '1'";

        $result = DB::select($sql, $group_data);
        return $result;
	}

//     public function get_infos_cartes($critere_affichage,$choix_type_affichage,array $options = [],$choix_type_de_carte)
// 	{
//         $date = date('Y-m-d');

//         switch ($critere_affichage) {
//             case 'par_matricule':
//                 if (isset($options['matricule_debut']) && isset($options['matricule_fin'])) {
//                 $group_data = array('matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);
//                 }

//                 if($choix_type_affichage == 'impression_recto'){

//                     $sql = "SELECT *
//                             FROM adherent, produit, client
//                             WHERE adherent.codprod = produit.codprod
//                             and produit.numcli = client.numcli
//                             and adherent.datret IS NULL
//                             and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
//                             and carte=0
//                             and dateditioncarte IS NULL";

//                     $dataUpdate = array('dateditioncarte' => $date, 'matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);

//                     $sqlUpdate = "UPDATE adherent
//                                   SET carte=1, dateditioncarte = :dateditioncarte
//                                   WHERE matricule BETWEEN :matricule_debut and :matricule_fin";

//                     $result = DB::select($sql, $group_data);
//                     //DB::select($sqlUpdate, $dataUpdate);
//                     return $result;

//                 }elseif($choix_type_affichage == 'visualisation') {
//                     $sql = "SELECT *
//                             FROM adherent, produit, client
//                             WHERE adherent.codprod = produit.codprod
//                             and produit.numcli = client.numcli
//                             and adherent.datret IS NULL
//                             and adherent.matricule BETWEEN :matricule_debut and :matricule_fin";

//                     $result = DB::select($sql, $group_data);
//                     return $result;
//                 }elseif($choix_type_affichage == 'impression_verso'){
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.matricule BETWEEN :matricule_debut and :matricule_fin";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }

//                 break;
//             case 'par_police':
//                 if (isset($options['police'])) {
//                     $group_data = array('police' => $options['police']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police
//                                 and adherent.codefiliation IN (1,2)
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }

//                         $dataUpdate = array('dateditioncarte' => $date, 'police' => $options['police']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE adherent.polrempl = :police";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif(($choix_type_affichage == 'visualisation') || ($choix_type_affichage == 'impression_verso')) {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;
//             case 'par_produit':
//                 if (isset($options['produit'])) {
//                     $group_data = array('produit' => $options['produit']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit
//                                 and adherent.codefiliation IN (1,2)
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }



//                         $dataUpdate = array('dateditioncarte' => $date, 'produit' => $options['produit']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE adherent.codprod = :produit";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif($choix_type_affichage == 'visualisation') {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;
//             case 'par_famille':
//                 if (isset($options['famille_debut']) && isset($options['famille_fin'])) {
//                     $group_data = array('famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin
//                                 and adherent.codefiliation IN (1,2)
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }

//                         $dataUpdate = array('dateditioncarte' => $date, 'famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE numfam BETWEEN :famille_debut and :famille_fin";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif($choix_type_affichage == 'visualisation') {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;
//             case 'par_carte':
//                 if (isset($options['carte_debut']) && isset($options['carte_fin'])) {
//                     $group_data = array('carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin
//                                 and adherent.codefiliation IN (1,2)
//                                 and carte=0
//                                 and dateditioncarte IS NULL";
//                         }



//                         $dataUpdate = array('dateditioncarte' => $date, 'carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE numcart BETWEEN :carte_debut and :carte_fin";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif($choix_type_affichage == 'visualisation') {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;

//             default:
//                 return [] ;
//             break;
//         }
// 	}

//     public function get_infos_cartes($critere_affichage,$choix_type_affichage,array $options = [],$choix_type_de_carte)
// 	{
//         $date = date('Y-m-d');

//         switch ($critere_affichage) {
//             case 'par_matricule':
//                 if (isset($options['matricule_debut']) && isset($options['matricule_fin'])) {
//                 $group_data = array('matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);
//                 }

//                 if($choix_type_affichage == 'impression_recto'){

//                     $sql = "SELECT *
//                             FROM adherent, produit, client
//                             WHERE adherent.codprod = produit.codprod
//                             and produit.numcli = client.numcli
//                             and adherent.datret IS NULL
//                             and adherent.matricule BETWEEN :matricule_debut and :matricule_fin";

//                     $dataUpdate = array('dateditioncarte' => $date, 'matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);

//                     $sqlUpdate = "UPDATE adherent
//                                   SET carte=1, dateditioncarte = :dateditioncarte
//                                   WHERE matricule BETWEEN :matricule_debut and :matricule_fin";

//                     $result = DB::select($sql, $group_data);
//                     //DB::select($sqlUpdate, $dataUpdate);
//                     return $result;

//                 }elseif($choix_type_affichage == 'visualisation') {
//                     $sql = "SELECT *
//                             FROM adherent, produit, client
//                             WHERE adherent.codprod = produit.codprod
//                             and produit.numcli = client.numcli
//                             and adherent.datret IS NULL
//                             and adherent.matricule BETWEEN :matricule_debut and :matricule_fin";

//                     $result = DB::select($sql, $group_data);
//                     return $result;
//                 }elseif($choix_type_affichage == 'impression_verso'){
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.matricule BETWEEN :matricule_debut and :matricule_fin";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }

//                 break;
//             case 'par_police':
//                 if (isset($options['police'])) {
//                     $group_data = array('police' => $options['police']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $dataUpdate = array('dateditioncarte' => $date, 'police' => $options['police']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE adherent.polrempl = :police";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif(($choix_type_affichage == 'visualisation') || ($choix_type_affichage == 'impression_verso')) {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.polrempl = :police
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;
//             case 'par_produit':
//                 if (isset($options['produit'])) {
//                     $group_data = array('produit' => $options['produit']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit
//                                 and adherent.codefiliation IN (1,2)";
//                         }



//                         $dataUpdate = array('dateditioncarte' => $date, 'produit' => $options['produit']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE adherent.codprod = :produit";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif($choix_type_affichage == 'visualisation') {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.codprod = :produit
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;
//             case 'par_famille':
//                 if (isset($options['famille_debut']) && isset($options['famille_fin'])) {
//                     $group_data = array('famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $dataUpdate = array('dateditioncarte' => $date, 'famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE numfam BETWEEN :famille_debut and :famille_fin";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif($choix_type_affichage == 'visualisation') {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numfam BETWEEN :famille_debut and :famille_fin
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;
//             case 'par_carte':
//                 if (isset($options['carte_debut']) && isset($options['carte_fin'])) {
//                     $group_data = array('carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);
//                     }

//                     if($choix_type_affichage == 'impression_recto'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin
//                                 and adherent.codefiliation IN (1,2)";
//                         }



//                         $dataUpdate = array('dateditioncarte' => $date, 'carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);

//                         $sqlUpdate = "UPDATE adherent
//                                       SET carte=1, dateditioncarte = :dateditioncarte
//                                       WHERE numcart BETWEEN :carte_debut and :carte_fin";

//                         $result = DB::select($sql, $group_data);
//                         //DB::select($sqlUpdate, $dataUpdate);
//                         return $result;

//                     }elseif($choix_type_affichage == 'visualisation') {
//                         $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin";

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }elseif($choix_type_affichage == 'impression_verso'){

//                         if($choix_type_de_carte == 'base'){
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin";
//                         }else{
//                             $sql = "SELECT *
//                                 FROM adherent, produit, client
//                                 WHERE adherent.codprod = produit.codprod
//                                 and produit.numcli = client.numcli
//                                 and adherent.datret IS NULL
//                                 and adherent.numcart BETWEEN :carte_debut and :carte_fin
//                                 and adherent.codefiliation IN (1,2)";
//                         }

//                         $result = DB::select($sql, $group_data);
//                         return $result;
//                     }
//                 break;

//             default:
//                 return [] ;
//             break;
//         }
// 	}


    public function get_infos_cartes($critere_affichage,$choix_type_affichage,array $options = [],$choix_type_de_carte)
	{
        $date = date('Y-m-d');

        switch ($critere_affichage) {
            case 'par_matricule':
                if (isset($options['matricule_debut']) && isset($options['matricule_fin'])) {
                $group_data = array('matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);
                }

                if($choix_type_affichage == 'impression_recto'){
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
                                ORDER BY adherent.carte ASC";
                        }

                    $dataUpdate = array('dateditioncarte' => $date, 'matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);

                    $sqlUpdate = "UPDATE adherent
                                  SET carte=1, dateditioncarte = :dateditioncarte
                                  WHERE matricule BETWEEN :matricule_debut and :matricule_fin";

                    $result = DB::select($sql, $group_data);
                    //DB::select($sqlUpdate, $dataUpdate);
                    return $result;

                }elseif($choix_type_affichage == 'visualisation') {
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
                                ORDER BY adherent.carte ASC";
                        }

                    $result = DB::select($sql, $group_data);
                    return $result;
                }elseif($choix_type_affichage == 'impression_verso'){
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.matricule BETWEEN :matricule_debut and :matricule_fin
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }

                break;
            case 'par_police':
                if (isset($options['police'])) {
                    $group_data = array('police' => $options['police']);
                    }

                    if($choix_type_affichage == 'impression_recto'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.polrempl = :police
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.polrempl = :police
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $dataUpdate = array('dateditioncarte' => $date, 'police' => $options['police']);

                        $sqlUpdate = "UPDATE adherent
                                      SET carte=1, dateditioncarte = :dateditioncarte
                                      WHERE adherent.polrempl = :police";

                        $result = DB::select($sql, $group_data);
                        //DB::select($sqlUpdate, $dataUpdate);
                        return $result;

                    }elseif($choix_type_affichage == 'visualisation') {
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.polrempl = :police
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.polrempl = :police
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }elseif($choix_type_affichage == 'impression_verso'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.polrempl = :police";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.polrempl = :police
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }
                break;
            case 'par_produit':
                if (isset($options['produit'])) {
                    $group_data = array('produit' => $options['produit']);
                    }

                    if($choix_type_affichage == 'impression_recto'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.codprod = :produit
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.codprod = :produit
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }



                        $dataUpdate = array('dateditioncarte' => $date, 'produit' => $options['produit']);

                        $sqlUpdate = "UPDATE adherent
                                      SET carte=1, dateditioncarte = :dateditioncarte
                                      WHERE adherent.codprod = :produit";

                        $result = DB::select($sql, $group_data);
                        //DB::select($sqlUpdate, $dataUpdate);
                        return $result;

                    }elseif($choix_type_affichage == 'visualisation') {
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.codprod = :produit
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.codprod = :produit
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }elseif($choix_type_affichage == 'impression_verso'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.codprod = :produit
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.codprod = :produit
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }
                break;
            case 'par_famille':
                if (isset($options['famille_debut']) && isset($options['famille_fin'])) {
                    $group_data = array('famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);
                    }

                    if($choix_type_affichage == 'impression_recto'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numfam BETWEEN :famille_debut and :famille_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numfam BETWEEN :famille_debut and :famille_fin
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $dataUpdate = array('dateditioncarte' => $date, 'famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);

                        $sqlUpdate = "UPDATE adherent
                                      SET carte=1, dateditioncarte = :dateditioncarte
                                      WHERE numfam BETWEEN :famille_debut and :famille_fin";

                        $result = DB::select($sql, $group_data);
                        //DB::select($sqlUpdate, $dataUpdate);
                        return $result;

                    }elseif($choix_type_affichage == 'visualisation') {
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numfam BETWEEN :famille_debut and :famille_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numfam BETWEEN :famille_debut and :famille_fin
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }elseif($choix_type_affichage == 'impression_verso'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numfam BETWEEN :famille_debut and :famille_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numfam BETWEEN :famille_debut and :famille_fin
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }
                break;
            case 'par_carte':
                if (isset($options['carte_debut']) && isset($options['carte_fin'])) {
                    $group_data = array('carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);
                    }

                    if($choix_type_affichage == 'impression_recto'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numcart BETWEEN :carte_debut and :carte_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numcart BETWEEN :carte_debut and :carte_fin
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }



                        $dataUpdate = array('dateditioncarte' => $date, 'carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);

                        $sqlUpdate = "UPDATE adherent
                                      SET carte=1, dateditioncarte = :dateditioncarte
                                      WHERE numcart BETWEEN :carte_debut and :carte_fin";

                        $result = DB::select($sql, $group_data);
                        //DB::select($sqlUpdate, $dataUpdate);
                        return $result;

                    }elseif($choix_type_affichage == 'visualisation') {
                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numcart BETWEEN :carte_debut and :carte_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numcart BETWEEN :carte_debut and :carte_fin
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }elseif($choix_type_affichage == 'impression_verso'){

                        if($choix_type_de_carte == 'base'){
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numcart BETWEEN :carte_debut and :carte_fin
                                ORDER BY adherent.carte ASC";
                        }else{
                            $sql = "SELECT *
                                FROM adherent, produit, client
                                WHERE adherent.codprod = produit.codprod
                                and produit.numcli = client.numcli
                                and adherent.datret IS NULL
                                and adherent.numcart BETWEEN :carte_debut and :carte_fin
                                and adherent.codefiliation IN (1,2)
                                ORDER BY adherent.carte ASC";
                        }

                        $result = DB::select($sql, $group_data);
                        return $result;
                    }
                break;

            default:
                return [] ;
            break;
        }
	}

    public function get_compagnies_infos($matricule)
	{
    		$sql = "SELECT client.codcomp
            FROM client WHERE
            numcli = (SELECT numcli FROM police WHERE polrempl = LEFT(:matricule, 4))";

    		$result = DB::select($sql, ['matricule' => $matricule]);
        return $result;
	}

    public function get_contrat_infos($codprod,$matricule)
	{
        $group_data = array('codprod' => $codprod,'matricule' => $matricule);

		$sql = "SELECT *
                FROM avenant,adherent
                WHERE avenant.polrempl = adherent.polrempl
                and avenant.codprod = :codprod
                and avenant.actif =1
                and adherent.matricule = :matricule";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_niveau_infos($codprod)
	{
        $group_data = array('codprod' => $codprod);

		$sql = "SELECT *
                FROM produit,niveau
                WHERE produit.numniv= niveau.numniv
                and produit.codprod = :codprod";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_adherent_infos($numfam)
	{
        $group_data = array('numfam' => $numfam);

		$sql = "SELECT *
                FROM adherent
                WHERE numfam =:numfam
                and codefiliation=1
				and datret IS NULL";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_patho_matricule($matricule,$matricule1)
	{
        $group_data = array('matricule' => $matricule,'matricule1' => $matricule1);

		$sql = "SELECT patho_declare.matricule
                FROM adherent,patho_declare
                WHERE adherent.matricule=patho_declare.matricule
                and patho_declare.matricule BETWEEN :matricule and :matricule1";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_patho_famille($numfam,$numfam1)
	{
        $group_data = array('numfam' => $numfam,'numfam1' => $numfam1);

		$sql = "SELECT patho_declare.matricule
                FROM adherent,patho_declare
                WHERE adherent.matricule=patho_declare.matricule
                and adherent.numfam BETWEEN :numfam and :numfam1";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_avenant_infos($codprod,$matricule)
	{
        $group_data = array('codprod' => $codprod,'matricule' => $matricule);
		$sql = "SELECT *
                FROM avenant,adherent
                WHERE avenant.polrempl = adherent.polrempl
                and avenant.codprod = :codprod
                and avenant.actif = 1
                and adherent.matricule = :matricule";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function police_du_client($numcli)
	{
		$group_data = array('numcli' => $numcli);

		$sql = "SELECT polrempl, nomcli FROM police, client
				WHERE police.numcli = client.numcli
				and police.numcli = :numcli
				and police.suspendu = 0";
		$result = DB::select($sql, $group_data);
        return $result;
	}

    public function donnees_etat_patho_par_client($polrempl)
	{
        $sql = "SELECT patho_declare.matricule as matricule, pathologie.libelle as pathologie, numfam, nomassure, libfiliation
                FROM patho_declare, adherent, pathologie, filiation
                WHERE patho_declare.matricule = adherent.matricule
                and patho_declare.codpat = pathologie.codpat
                and adherent.codefiliation = filiation.codefiliation
                and adherent.matricule LIKE :polrempl
                ORDER BY adherent.numfam, adherent.codefiliation";
        $result = DB::select($sql, ['polrempl' => $polrempl.'%']);
        return $result;
	}

    public function info_assure($matricule)
	{
		$group_data = array('matricule' => $matricule);

		$sql = "SELECT nomcli, tel FROM adherent, police, client
				WHERE adherent.polrempl = police.polrempl
				and police.numcli = client.numcli
				and adherent.matricule = :matricule";
		$result = DB::select($sql,$group_data);
        return $result;
	}

    public function get_consodetail_clinique($date_debut,$date_fin,$numfam)
	{
        $group_data = array('date_debut' => $date_debut, 'date_fin' => $date_fin, 'numfam' => $numfam);

		$sql = "SELECT left(bon.datebon,10) as datebon, bon.numbon,adherent.matricule,adherent.nomassure,bon.codgaran,bon.montant,bon.partsog,bon.codpresta,bon.codmed
                FROM bon,adherent
                WHERE bon.matricule=adherent.matricule
                and bon.annule=0
                and left(bon.datebon,10) BETWEEN :date_debut and :date_fin
                and adherent.numfam= :numfam
                ORDER BY adherent.matricule,datebon";

        $result = DB::select($sql,$group_data);
        return $result;
	}

    public function get_consodetail_pharmacie($date_debut,$date_fin,$numfam)
	{
        $group_data = array('date_debut' => $date_debut, 'date_fin' => $date_fin, 'numfam' => $numfam);

		$sql = "SELECT medicservis.Dateservi,medicservis.numbon,adherent.matricule,adherent.nomassure,presta.nompresta,medicservis.mtbon,medicservis.partsogemad
                FROM medicservis,adherent,presta
                WHERE medicservis.matricule=adherent.matricule
                and medicservis.codpresta=presta.codpresta
                and medicservis.Dateservi BETWEEN :date_debut and :date_fin
                and adherent.numfam= :numfam
                ORDER BY adherent.nomassure,medicservis.Dateservi";

        $result = DB::select($sql,$group_data);
        return $result;
	}

    public function get_affection($numbon)
	{
        $group_data = array('numbon' => $numbon);

		$sql = "SELECT libaff FROM soin WHERE numbon= :numbon";

		$result = DB::select($sql,$group_data);
        return $result;
	}

    public function get_medicament_pharm($numbon)
	{
        $group_data = array('numbon' => $numbon);

		$sql = "SELECT detailmedics.pr_code,pr_nom,qteserv,prixuni
                FROM detailmedics,pharmaprod
                WHERE detailmedics.pr_code=pharmaprod.pr_code
                and detailmedics.numbon= :numbon";

        $result = DB::select($sql,$group_data);
        return $result;
	}

    public function factures_non_regler_bis($codpresta,$periode,$compagnie)
	{

		if(!empty($compagnie) && !empty($periode))
		{
            $group_data = array(
				'codpresta' => $codpresta,
					 'datecrea' => '2000-01-01',
					 'periodconso' => $periode,
					 'codcomp' => $compagnie
					);

			$sql = "SELECT reglement.numregle, sum(montantsin) as montsoin, sum(montpaye) as montpaye, sum(montrejet) as montrejet, sum(montdepot) as montdepot
			FROM reglement,recepsin,client
			WHERE reglement.numregle=recepsin.numregle
			and recepsin.numcli = client.numcli
			and recepsin.codpresta = :codpresta
			and datecrea >= :datecrea
			and recepsin.periodconso = :periodconso
			and regler!=1
			and remise!=1
			and archive!=1
            and montpaye > 0
			and reglement.numregle LIKE 'CO%'
			and recepsin.valide = 1
			and recepsin.traite = 1
			and client.codcomp = :codcomp
			GROUP BY reglement.numregle";
		}

		if(!empty($compagnie) && empty($periode))
		{
            $group_data = array(
				'codpresta' => $codpresta,
					 'datecrea' => '2000-01-01',
					 'codcomp' => $compagnie
					);
			$sql = "SELECT reglement.numregle, sum(montantsin) as montsoin, sum(montpaye) as montpaye, sum(montrejet) as montrejet, sum(montdepot) as montdepot
			FROM reglement,recepsin,client
			WHERE reglement.numregle=recepsin.numregle
			and recepsin.numcli = client.numcli
			and recepsin.codpresta = :codpresta
			and datecrea >= :datecrea
			and regler!=1
			and remise!=1
			and archive!=1
            and montpaye > 0
			and reglement.numregle LIKE 'CO%'
			and recepsin.valide = 1
			and recepsin.traite = 1
			and client.codcomp = :codcomp
			GROUP BY reglement.numregle";
		}

		if(empty($compagnie) && !empty($periode))
		{
            $group_data = array(
				'codpresta' => $codpresta,
					 'datecrea' => '2000-01-01',
					 'periodconso' => $periode
					);

			$sql = "SELECT reglement.numregle, sum(montantsin) as montsoin, sum(montpaye) as montpaye, sum(montrejet) as montrejet, sum(montdepot) as montdepot
			FROM reglement,recepsin
			WHERE reglement.numregle=recepsin.numregle
			and recepsin.codpresta = :codpresta
			and datecrea >= :datecrea
			and recepsin.periodconso = :periodconso
			and regler!=1
			and remise!=1
			and archive!=1
            and montpaye > 0
			and reglement.numregle LIKE 'CO%'
			and recepsin.valide = 1
			and recepsin.traite = 1
			GROUP BY reglement.numregle";
		}

		if(empty($compagnie) && empty($periode))
		{
            $group_data = array(
				'codpresta' => $codpresta,
					 'datecrea' => '2000-01-01'
					);

			$sql = "SELECT reglement.numregle, sum(montantsin) as montsoin, sum(montpaye) as montpaye, sum(montrejet) as montrejet, sum(montdepot) as montdepot
			FROM reglement,recepsin
			WHERE reglement.numregle=recepsin.numregle
			and recepsin.codpresta = :codpresta
			and datecrea >= :datecrea
			and regler!=1
			and remise!=1
			and archive!=1
            and montpaye > 0
			and reglement.numregle LIKE 'CO%'
			and recepsin.valide = 1
			and recepsin.traite = 1
			GROUP BY reglement.numregle";
		}


		$result = DB::select($sql,$group_data);
        return $result;
	}

    public function get_mandate($codpresta)
	{
 		$group_data = array('codpresta' => $codpresta );

		$sql = "SELECT * FROM procuration WHERE  codpresta = :codpresta AND valide=1";
        $result = DB::select($sql,$group_data);
        return $result;
	}

    public function reception_facture_imprime_bis($codpresta,$periode_conso,$compagnie)
	{
		if(!empty($compagnie) && !empty($periode_conso))
		{
            $group_data = array(
				'codpresta' => $codpresta,
				'periodconso' => $periode_conso,
				'codcomp' => $compagnie
		    );

			$sql = "SELECT recepsin.*
                    FROM recepsin,reglement,client
                    WHERE reglement.numregle=recepsin.numregle
                    and  recepsin.numcli = client.numcli
                    and  recepsin.codpresta = :codpresta
                    and  recepsin.periodconso = :periodconso
                    and recepsin.datcrea >= '2018-01-01'
                    and montpaye > 0
                    and  reglement.regler != 1
                    and  client.codcomp = :codcomp ";
		}

		if(empty($compagnie) && !empty($periode_conso))
		{
            $group_data = array(
				'codpresta' => $codpresta,
				'periodconso' => $periode_conso
		    );

			$sql = "SELECT recepsin.*
                    FROM recepsin,reglement
                    WHERE reglement.numregle=recepsin.numregle
                    and  recepsin.codpresta = :codpresta
                    and  recepsin.periodconso = :periodconso
                    and recepsin.datcrea >= '2018-01-01'
                    and montpaye > 0
                    and  reglement.regler != 1";
		}

		if(!empty($compagnie) && empty($periode_conso))
		{
            $group_data = array(
				'codpresta' => $codpresta,
				'codcomp' => $compagnie
		    );

			$sql = "SELECT recepsin.*
                    FROM recepsin,reglement,client
                    WHERE reglement.numregle=recepsin.numregle
                    and  recepsin.numcli = client.numcli
                    and  recepsin.codpresta = :codpresta
                    and recepsin.datcrea >= '2018-01-01'
                    and montpaye > 0
                    and  reglement.regler != 1
                    and  client.codcomp = :codcomp";
		}

		if(empty($compagnie) && empty($periode_conso))
		{
            $group_data = array('codpresta' => $codpresta);

			$sql = "SELECT  recepsin.*
                    FROM recepsin,reglement
                    WHERE reglement.numregle=recepsin.numregle
                    and  recepsin.codpresta = :codpresta
                    and recepsin.datcrea >= '2018-01-01'
                    and montpaye > 0
                    and  reglement.regler != 1";
		}


		$result = DB::select($sql,$group_data);
        return $result;
	}

    public function reception_facture_imprime($numregle)
	{
		$group_data = array('numregle' => $numregle);

        $sql = "SELECT recepsin.*
                FROM recepsin,reglement
				WHERE reglement.numregle=recepsin.numregle
				and  recepsin.numregle = :numregle";

		$result = DB::select($sql,$group_data);
        return $result;
	}

    public function sum_info_encaiss($numregle)
	{
		$group_data = array('numregle' => $numregle);

		$sql = "SELECT SUM(montpaye) as montpaye,nomcli,client.numcli
                FROM recepsin,client
				WHERE client.numcli=recepsin.numcli
                and numregle = :numregle
                GROUP BY nomcli,numcli";

        $result = DB::select($sql,$group_data);
        return $result;
	}

    public function affiche_bordereau_reglement($numcheq,$codbanq)
	{
		$group_data = array('numcheq' => $numcheq,'codbanq' => $codbanq);

		$sql = "SELECT recepsin.numcli,recepsin.refact,recepsin.numrecep,reglement.numregle,reglement.datecrea,recepsin.datdep,montdepot,montpaye,montrejet,datecheq
				FROM reglement,recepsin
				WHERE reglement.numregle = recepsin.numregle
				and valide = 1
				and numcheq = :numcheq
				and codbanq = :codbanq
                ORDER BY reglement.numregle,recepsin.numcli";

        $result = DB::select($sql,$group_data);
        return $result;
	}

    public function info_presta_numcheq($numcheq,$codbanq)
	{
		$group_data = array('numcheq' => $numcheq,'codbanq' => $codbanq);

		$sql = "SELECT distinct(recepsin.codpresta) as codpresta,nompresta
				FROM recepsin,presta,reglement
				WHERE recepsin.codpresta=presta .codpresta
				and reglement.numregle=recepsin.numregle
				and numcheq = :numcheq
				and codbanq = :codbanq
                limit 0,1";

        $row = DB::selectOne($sql,$group_data);
        return $row ? [$row] : [];
	}

    public function get_liste_presta_pharmacie()
	{
		$sql = "SELECT * FROM presta WHERE codecateg = 6 and actif = 1 ORDER BY nompresta";
        $result = DB::select($sql);
		return $result ?? '';
	}

    public function get_consommation_client($police, $codpresta, $date_debut, $date_fin)
	{
		$group_data = array('date_debut' => $date_debut, 'date_fin' => $date_fin,'polrempl' => $police,'codefiliation' => 1,'codpresta' => $codpresta);

		$sql = "SELECT distinct(numfam), medicservis.matricule, nomassure FROM adherent, medicservis
				WHERE adherent.matricule = medicservis.matricule
				and adherent.polrempl = :polrempl
				and codefiliation = :codefiliation
				and medicservis.codpresta = :codpresta
				and medicservis.Dateservi BETWEEN :date_debut and :date_fin
				GROUP BY numfam,medicservis.matricule,nomassure";
		$result = DB::select($sql,$group_data);
		return $result ?? '';
	}

    public function conso_pharm_famille($numfam, $codpresta, $date_debut, $date_fin)
	{
		$group_data = array('date_debut' => $date_debut, 'date_fin' => $date_fin,'numfam' => $numfam,'codpresta' => $codpresta);

		$sql = "SELECT SUM(partsogemad) as conso_famille FROM medicservis, adherent
				WHERE medicservis.matricule = adherent.matricule
				and adherent.numfam = :numfam
				and codpresta = :codpresta
				and medicservis.Dateservi BETWEEN :date_debut and :date_fin";
		$result = DB::select($sql,$group_data);
		return $result ?? '';
	}

	/*******************FIN ***************************/

	public function verifie_si_un_medicament_a_ete_servi_au_moins_une_fois($code_medicament)
	{
		$donnees = ['pr_code' => $code_medicament];
		$sql =  "SELECT pr_code FROM detailmedics WHERE pr_code = :pr_code LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function medicaments_interdits_au_beneficiaire($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql = "SELECT medicaments_interdits.pr_code as pr_code, pharmaprod.pr_nom as pr_nom, motif_interdiction
				FROM medicaments_interdits, pharmaprod
				WHERE medicaments_interdits.pr_code = pharmaprod.pr_code
				and matricule = :matricule ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function medicaments_declares($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql = "SELECT medic_pathologie_declares.medicament as pr_code, pharmaprod.pr_nom as pr_nom
				FROM medic_pathologie_declares, pharmaprod
				WHERE medic_pathologie_declares.medicament = pharmaprod.pr_code
				and matricule = :matricule ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function les_produits_confort()
	{
		$donnees = ['libprod' => '%CONFORT%'];
		$sql = "SELECT * FROM produit WHERE libprod LIKE :libprod";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_table_frais_sup($numcli)
	{
		$donnees = ['numcli' => $numcli.'%'];
		$sql = "SELECT nom, produit.codprod as codprod, libprod, tdetailfactures.adhesion as droit_adhesion, tdetailfactures.id as id, surcotise, concat('0000',matprel) as mat
		FROM tdetailfactures, produit
		WHERE matricule LIKE :numcli
		and tdetailfactures.codprod = produit.codprod
		ORDER BY CONVERT(SUBSTRING(mat, -4), SIGNED INTEGER), produit.codprod, nom";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_matricule_next($numcli)
	{
		$donnees = ['numcli' => $numcli.'%'];
		$sql = "SELECT MAX(matricule) as matricule FROM tdetailfactures WHERE matricule LIKE :numcli";
        $row = DB::selectOne($sql, $donnees);
        $max_matricule = $row->matricule ?? '';
		$decoup = explode('-', $max_matricule);
		$num1 = $decoup[1] ?? 0;
		$num2 = $num1 + 1;
		$matricule = $numcli.'-'.$num2;
		return $matricule;
	}

	public function get_souscli_liste_facture($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT nomassure, libprod, mtprod as primbase, datret, adherent.matricule as choisir, montmaj, primeprelve, concat('0000',matprel) as mat, montmajautre, 0 as adhesion, majoration_acpci
				FROM sousclientsdetails, adherent, produit
				WHERE sousclientsdetails.matricule = adherent.matricule
				and adherent.codprod = produit.codprod
				and numembr LIKE '%1'
				and numsouscli = :numcli
				ORDER BY datret, nomassure";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_cli_liste_facture($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT nomassure, libprod, mtprod as primbase, datret, matricule as choisir, montmaj, primeprelve, concat('0000',matprel) as mat, montmajautre, 0 as adhesion, majoration_acpci
		FROM adherent, produit
		WHERE adherent.codprod = produit.codprod
		and numembr LIKE '%1'
		and numcli = :numcli
		ORDER BY datret, nomassure";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_table_frais_sup_facture($numcli)
	{
		$donnees = ['numcli' => $numcli.'%'];
		$sql = "SELECT nom as nomassure, libprod, mtprod as primbase, tdetailfactures.adhesion as adhesion, tdetailfactures.id as id,
		surcotise as montmaj, 0 as montmajautre, concat('0000',matprel) as mat, null as datret
		FROM tdetailfactures, produit
		WHERE matricule LIKE :numcli
		and produit.codprod = tdetailfactures.codprod ORDER BY nom";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function gerener_num_facture_client()
	{
		$annee = date('Y');
		$donnees = ['annee' => $annee.'%'];
		$sql = "SELECT MAX(id) as partie_numerique FROM factureclient WHERE datefact LIKE :annee";
        $row = DB::selectOne($sql, $donnees);
        if(empty($row->partie_numerique)){ return 1; }
        return $row->partie_numerique + 1;
	}

	public function infos_de_la_facture_du_client($num_facture)
	{
		$donnees = ['num_facture' => $num_facture];
		$sql = "SELECT *
		FROM factureclient
		LEFT JOIN client ON factureclient.numcli = client.numcli
		LEFT JOIN sousclients ON factureclient.numcli = sousclients.numsouscli
		WHERE factureclient.numfacture = :num_facture";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_factures_de_la_societe($societe, $annee)
	{
		$donnees = ['numcli' => $societe, 'annee_facture' => $annee.'%'];
		$sql = "SELECT * FROM factureclient WHERE numcli = :numcli and datefact LIKE :annee_facture";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_point_factures_societe($suite_req_societe, $suite_req_annee, $suite_req_type_facture)
	{
		$sql = "SELECT * FROM factureclient WHERE montfacture > 0 $suite_req_societe $suite_req_annee $suite_req_type_facture ";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function details_versement_facture($num_facture)
	{
		$donnees = ['num_facture_societe_privee' => $num_facture];
		$sql = "SELECT * FROM encaissement
				INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
				WHERE encaissement.num_facture_societe_privee = :num_facture_societe_privee
				AND ordre_recu_compta.action = 'enc'
				ORDER BY datetirage DESC";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function details_de_la_facture_du_client($num_facture)
	{
		$donnees = ['num_facture' => $num_facture];
		$sql = "SELECT *
		FROM factureclient_detail
		LEFT JOIN client ON factureclient_detail.numcli = client.numcli
		LEFT JOIN sousclients ON factureclient_detail.numcli = sousclients.numsouscli
		WHERE factureclient_detail.numfacture = :num_facture";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function numero_sous_societe_suivant($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT MAX(numsouscli) as max_numsouscli FROM sousclients WHERE numcli = :numcli";
        $row = DB::selectOne($sql, $donnees);
        $max_matricule = $row->max_numsouscli ?? '';
		$decoup = explode('/', $max_matricule);
		$num1 = $decoup[1] ?? 0;
		$num2 = $num1 + 1;
		$numero_sous_societe = 'S'.$numcli.'/'.$num2;
		return $numero_sous_societe;
	}

	public function les_assures_de_la_societe($numcli)
	{
		$donnees = ['numcli' => $numcli, 'codefiliation' => 1];
		$sql = "SELECT adherent.matricule as matricule, adherent.nomassure as nomassure, produit.codprod as codprod, produit.libprod as libprod, sousclientsdetails.matricule as matricule_affecte
		FROM adherent
		LEFT JOIN sousclientsdetails ON adherent.matricule = sousclientsdetails.matricule
		INNER JOIN police ON adherent.polrempl = police.polrempl
		INNER JOIN produit ON adherent.codprod = produit.codprod
		WHERE police.numcli = :numcli
		and codefiliation = :codefiliation
		and ((datret = '') OR (datret IS NULL) OR (datret IS null) OR (datret = '0000-00-00'))";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function les_assures_de_la_societe_affectes($numcli)
	{
		$donnees = ['numcli' => $numcli, 'codefiliation' => 1];
		$sql = "SELECT adherent.matricule as matricule, adherent.nomassure as nomassure, produit.codprod as codprod, produit.libprod as libprod, sousclientsdetails.matricule as matricule_affecte, nomsouscli
		FROM adherent
		INNER JOIN sousclientsdetails ON adherent.matricule = sousclientsdetails.matricule
		INNER JOIN sousclients ON sousclientsdetails.numsouscli = sousclients.numsouscli
		INNER JOIN police ON adherent.polrempl = police.polrempl
		INNER JOIN produit ON adherent.codprod = produit.codprod
		WHERE police.numcli = :numcli
		and codefiliation = :codefiliation
		and ((datret = '') OR (datret IS NULL) OR (datret IS null) OR (datret = '0000-00-00'))";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function derniere_ouverture_fermeture_caisse()
	{
		$sql = "SELECT * FROM caisse ORDER BY caisse.datecaisse DESC, caisse.idcaisse DESC LIMIT 2";
		$result = DB::SELECT($sql);
		return $result;
	}

// 	public function auto_recherche_adherent($term)
// 	{
// 		$donnees = ['nomassure' => '%'.$term.'%'];
// 		$sql = "SELECT CONCAT_WS(' | ', matricule, nomassure, tel, codguich, numcptbanq, clerib) as nomassure FROM adherent WHERE codefiliation = 1 and nomassure LIKE :nomassure";
// 		$result = DB::SELECT($sql, $donnees);
// 		return $result;
// 	}

    public function auto_recherche_adherent($term)
	{
		$donnees = ['nomassure' => '%'.$term.'%', 'matricule' => '%'.$term.'%'];
		$sql = "SELECT CONCAT_WS(' | ', matricule, nomassure, tel, codguich, numcptbanq, clerib) as nomassure FROM adherent WHERE codefiliation = 1 and (nomassure LIKE :nomassure OR matricule LIKE :matricule) AND ((datret = '') OR (datret IS NULL) OR (datret IS null) OR (datret = '0000-00-00'))";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function auto_recherche_famille_adherent($term)
	{
		$donnees = ['nomassure' => '%'.$term.'%'];
		$sql = "SELECT CONCAT_WS(' | ', nomassure, numfam, nomcli) as nomassure
		FROM adherent, police, client
		WHERE adherent.polrempl = police.polrempl
		AND police.numcli = client.numcli
		AND nomassure LIKE :nomassure";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function auto_recherche_famille_identite($term)
	{
		return DB::table('adherent')
			->select('matricule', 'nomassure')
			->where(function ($query) use ($term) {
				$query->where('matricule', 'like', '%' . $term . '%')
					->orWhere('nomassure', 'like', '%' . $term . '%');
			})
			->orderBy('nomassure')
			->limit(20)
			->get();
	}

	public function auto_recherche_medicaments($term)
	{
		$donnees = ['pr_nom' => '%'.$term.'%'];
		$sql = "SELECT CONCAT_WS(' | ', pr_code, pr_nom) as medicament
		FROM pharmaprod
		WHERE pr_nom LIKE :pr_nom";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function autocomplete_medicaments_exclusion($term)
	{
		$donnees = ['pr_nom' => '%'.$term.'%'];
		$sql = "SELECT CONCAT_WS(' .::. ', pr_nom, pr_code, rembourse_en_comp, code_non_conforme) as medicament
		FROM pharmaprod
		WHERE pr_nom LIKE :pr_nom";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_compte_operation($operation)
	{
		$donnees = ['operation' => $operation];
		$sql = "SELECT * FROM comptes
				INNER JOIN operations ON operations.numcpt = comptes.numcpt
				INNER JOIN mouvements ON mouvements.codemvt = comptes.codemvt
				WHERE operations.codoper = :operation";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_facture_societe_societe_privee($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT * FROM factureclient WHERE numcli = :numcli AND ((regle IS NULL) OR (regle = 0)) and datefact > '2023-12-01'";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function les_operations_encaissement_de_la_journee($date)
	{
		$donnees = ['datenregistre' => $date];
		$sql = "SELECT * FROM encaissement
				INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
				WHERE encaissement.datenregistre = :datenregistre
				ORDER BY action asc, datetirage asc";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function bilan_du_jour($date, $action)
	{
		$donnees = ['datenregistre' => $date, 'action' => $action];
		$sql = "SELECT SUM(mtpreleve) as montant_total FROM encaissement
				INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
				WHERE encaissement.datenregistre = :datenregistre
				and action = :action";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function rechercher_afficher_resultat_etat_comptabilite($date_debut, $date_fin, $critere)
	{
		if($critere == 'entrees_sorties_globales')
		{
			$donnees = ['date_debut' => $date_debut, 'date_fin' => $date_fin];
			$sql = "SELECT * FROM encaissement
					INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
					WHERE encaissement.datenregistre BETWEEN :date_debut and  :date_fin
					ORDER BY action asc, datetirage asc";
			$result = DB::SELECT($sql, $donnees);
		}

		if($critere == 'recherche_recu_compta')
		{
			$donnees = ['date_debut' => $date_debut, 'date_fin' => $date_fin];
			$sql = "SELECT * FROM encaissement
					INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
					WHERE encaissement.datenregistre BETWEEN :date_debut and  :date_fin
					ORDER BY action asc, datetirage asc";
			$result = DB::SELECT($sql, $donnees);
		}

		return $result;
	}

	public function rechercher_reglement_fonds_maladie($date_debut, $date_fin, $societe)
	{
		$donnees = ['date_debut' => $date_debut, 'date_fin' => $date_fin, 'type_encaiss' => 'enc',  'numcli' => '%'.$societe.'%'];
		$sql = "SELECT *
				FROM encaissement
				INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
				WHERE ordre_recu_compta.action = :type_encaiss
				AND encaissement.numcli LIKE :numcli
				AND encaissement.datexe BETWEEN :date_debut AND :date_fin
				ORDER BY datetirage DESC";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}
    
	public function rechercher_afficher_resultat_etat_par_numero($numero_recu)
	{
		$donnees = ['numero_recu' => $numero_recu];
		$sql = "SELECT * FROM encaissement
				INNER JOIN ordre_recu_compta ON ordre_recu_compta.numenreg = encaissement.numenreg
				WHERE encaissement.numenreg = :numero_recu";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

    public function verifie_archivage_electronique($numcheq, $codbanq)
	{
        $donnees = ['codbanq' => $codbanq, 'numcheq' => $numcheq];
        $sql = "SELECT recepsin.codpresta as codpresta, datecrea, reglement.codbanq as codbanq,
				reglement.numregle as numregle, reglement.montregle as montregle, libcourt, libbanq, datecheq, numrecep, montpaye
				FROM reglement, recepsin, banque
				WHERE reglement.numregle = recepsin.numregle
				and reglement.codbanq = banque.codbanq
				and reglement.codbanq = :codbanq
				and numcheq = :numcheq
				ORDER BY recepsin.numregle";
		$result = DB::SELECT($sql, $donnees);
		return $result;
    }

    public function verifie_archivage_electronique_reedition_cheq($numcheq)
	{
		$donnees = ['numcheq' => $numcheq];
        $sql = "SELECT recepsin.codpresta as codpresta, datecrea, reglement.codbanq as codbanq,
				reglement.numregle as numregle, reglement.montregle as montregle, libcourt, libbanq, datecheq, numrecep, montpaye
				FROM cheques_reedites, reglement, recepsin, banque
				WHERE cheques_reedites.ancien_cheque = reglement.numcheq
				and reglement.numregle = recepsin.numregle
				and reglement.codbanq = banque.codbanq
				and cheques_reedites.nouveau_cheque = :numcheq
				ORDER BY recepsin.numregle";
		$result = DB::SELECT($sql, $donnees);
		return $result;
    }

    public function info_cheque_banque($numcheq, $codbanq)
	{
        $donnees = ['codbanq' => $codbanq, 'numcheq' => $numcheq];
        $sql = "SELECT * FROM reglement WHERE reglement.codbanq = :codbanq and numcheq = :numcheq";
		$result = DB::SELECT($sql, $donnees);
		return $result;
    }

    public function selectionne_client_du_commercial($commercial)
	{
        $donnees = ['commercial' => $commercial];
        $sql = "SELECT numcli, nomcli, commerciaux.codcom as codcom
				FROM client, commerciaux
				WHERE commerciaux.codcom = client.codcom
				and commerciaux.codcom = :commercial";
		$result = DB::SELECT($sql, $donnees);
		return $result;
    }

	public function get_users_siege()
	{
		$donnees = ['codpresta' => 1, 'actif' => 0];
		$sql = "SELECT * FROM user WHERE user_codpresta = :codpresta and user_actif = :actif ORDER BY user_username asc";
		$result = DB::SELECT($sql, $donnees);
		return $result;
    }

    public function factures_non_reglees($codpresta, $suite_periode, $suite_compagnie)
	{
		$donnees = [
					'codpresta' => $codpresta,
					'datecrea' => '2000-01-01',
					'regler' => 1,
					'remise' => 1,
					'archive' => 1,
					'montpaye' => 0,
					'valide' => 1,
					'traite' => 1,
					'numregle' => 'CO%'
				   ];
		$sql = "SELECT reglement.numregle as numregle, SUM(montantsin) as montsoin, SUM(montpaye) as montpaye, SUM(montrejet) as montrejet, SUM(montdepot) as montdepot
				FROM reglement, recepsin, client
				WHERE reglement.numregle = recepsin.numregle
				and recepsin.numcli = client.numcli
				and recepsin.codpresta = :codpresta
				and datecrea >= :datecrea
				and regler != :regler
				and remise != :remise
				and archive != :archive
				and montpaye > :montpaye
				and reglement.numregle LIKE :numregle
				and recepsin.valide = :valide
				and recepsin.traite = :traite
				$suite_periode
				$suite_compagnie
				GROUP BY reglement.numregle ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function les_factures_du_reglement($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT recepsin.*, client.nomcli as nomcli
				FROM recepsin, reglement, client
				WHERE reglement.numregle = recepsin.numregle
				and recepsin.numcli = client.numcli
				and recepsin.numregle = :numregle ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function les_donnees_du_cheque($numero_cheque)
	{
		$donnees = ['numero_cheque' => $numero_cheque];
		$sql = "SELECT SUM(montregle) as montregle
				FROM reglement, client
				WHERE reglement.numregle = recepsin.numregle
				and recepsin.numcli = client.numcli
				and recepsin.numregle = :numregle ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_reception_factures_systeme($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT recepsin.*, nomcli
				FROM recepsin, client
				WHERE numregle = :numregle
				and recepsin.numcli = client.numcli
				and typfact = 4";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recuperation_du_taux_de_couverture($codgaran,$numcli,$matricule)
	{

		$group_data = [
				'matricule' => $matricule,
				'codgaran' => $codgaran,
				'numcli' => $numcli
			];


		$sql = "SELECT tauxpol,tauxpub
				FROM garantieproduit,produit,garantie,adherent
				WHERE garantieproduit.codtypgar = garantie.codtypgar
				and garantieproduit.codprod = produit.codprod
				and adherent.codprod=produit.codprod
				and adherent.matricule = :matricule
				and garantie.codgaran = :codgaran
				and numcli= :numcli ";
		$result = DB::SELECT($sql, $group_data);

		if(count($result) > 0)
		{
			$result = $result[0];
			$tauxpol = $result->tauxpol;
			$tauxpub = $result->tauxpub;
			if ($tauxpol!=0){$taux=$tauxpol;}else{$taux=$tauxpub;}
		}else
		{
			$taux = 0;
		}


		return $taux ;

	}

	public function saisie_des_bons_pharmacie($numrecep,$refact,$complement)
	{

		if($complement==1){ $codgaran='PHCOMP';}else{$codgaran='PRODPHAR'; }

		$group_data =[
				'codgaran' => $codgaran,
				'complementaire' => $complement,
				'numrecep' => $numrecep
		];

		$sql = "SELECT distinct(medicservis.numbon) as numbon,medicservis.Dateservi as datebon,medicservis.mtbon as montant,medicservis.partsogemad as partsog,medicservis.matricule, :codgaran as codgaran,recepsin.numrecep,recepsin.refact,medicservis.codpresta,recepsin.numcli
		from recepsin, reglement,  medicservis
		where reglement.numregle = recepsin.numregle
		and medicservis.codpresta = recepsin.codpresta
		and medicservis.partsogemad != '0'
		and medicservis.complementaire = :complementaire
		and recepsin.numcli in (SELECT numcli FROM police WHERE polrempl = LEFT(medicservis.matricule, 4) )
		and recepsin.numrecep = :numrecep
		and periodconso = LEFT(medicservis.Dateservi,7)";
		$result = DB::SELECT($sql, $group_data);

		foreach ($result as $value)
		{
			$numb=$value->numbon ?? NULL;
			$daftsoin = $value->datebon;

			if($daftsoin == '0000-00-00'){$daftsoin = NULL;}

			$data['numbon']	    =	'0000'.$numb;
			$data['datsoin']	=	$value->datebon ?? NULL;
			$data['montsoin']	=	$value->montant ?? NULL;
			$data['datcrea']	=	dateheure(3);
			$data['montremb']	=	$value->partsog ?? NULL;
			$data['matricule']	=	$value->matricule ?? NULL;
			$data['codgaran']	=	$value->codgaran ?? NULL;
			$data['numrecep']	=	$value->numrecep ?? NULL;
			$data['idbon']	    =	$refact;
			$data['codpresta']	=	$value->codpresta ?? NULL;
			$data['numcli']	    =	$value->numcli ?? NULL;

			$data['datfsoin']	    =	$daftsoin ?? NULL;
			$data['montbase']	    =	0;
			$data['montexcl']	    =	0;
			$data['motif']	    =	' ';

			$data['tauxpol']    =	$this->recuperation_du_taux_de_couverture($data['codgaran'],$data['numcli'],$data['matricule']);

			//saisie dans la table DECOMPT
			$verif=$this->get_table_where('decompt','numbon', $data['numbon']);
			if(empty($verif[0])){
				$this->add_ligne('decompt', $data);
			}
		}

	}

	public function saisie_des_bons_consultation($numrecep,$refact,$new_gestion)
	{

		$group_data = ['numrecep' => $numrecep];

		$sql = "SELECT distinct(bon.numbon) as numbon,bon.datebon,bon.montant,bon.partsog,
				bon.matricule,bon.codgaran,recepsin.numrecep,recepsin.refact,bon.codpresta,recepsin.numcli
				from recepsin, reglement,  bon
				where reglement.numregle = recepsin.numregle
				and bon.codpresta = recepsin.codpresta
				and bon.montant != '0'
				and bon.annule !='1'
				and recepsin.numcli in (SELECT numcli FROM police WHERE polrempl = LEFT(bon.matricule, 4) )
				and recepsin.numrecep = :numrecep
				and periodconso = LEFT(bon.datebon,7) and type = 1";
		$result = DB::SELECT($sql, $group_data);

		//$data='';
		foreach ($result as $value)
		{
			$datebon = $value->datebon;
			if($datebon == '0000-00-00'){$datebon = NULL;}

			$numb = $value->numbon;
			$data['numbon']	    =	'0000'.$numb.'C';
			$data['datsoin']	=	$value->datebon ?? NULL;
			$data['montsoin']	=	$value->montant ?? NULL;
			$data['datcrea']	=	dateheure(3);
			$data['montremb']	=	$value->partsog ?? NULL;
			$data['matricule']	=	$value->matricule ?? NULL;
			$data['codgaran']	=	$value->codgaran ?? NULL;
			$data['numrecep']	=	$value->numrecep ?? NULL;
			$data['idbon']	    =	$refact ?? NULL;
			$data['codpresta']	=	$value->codpresta ?? NULL;
			$data['numcli']	    =	$value->numcli ?? NULL;
			$data['datfsoin']	    =	$datebon ?? NULL;
			$data['montbase']	    =	0;
			$data['montexcl']	    =	0;
			$data['motif']	    =	' ';
			$data['tauxpol']    =	$this->recuperation_du_taux_de_couverture($data['codgaran'],$data['numcli'],$data['matricule']);

			//saisie dans la table DECOMPT
			$verif = $this->get_table_where('decompt','numbon', $data['numbon']);

			if(count($verif) === 0)
			{
				$this->add_ligne('decompt', $data);
			}

			//enregistrement des soins
			$codaffection = $this->get_table_where('soin', 'numbon', $numb);
			if(count($codaffection) === 0)
			{
				$codaffection = $this->get_table_where('soin_pharma', 'numbon', $numb);
			}

			foreach($codaffection as $codaff)
			{
				$data_verif = [
								'codpat' => $codaff->codeaff,
								'numbon' => $data['numbon']
							  ];
				$sql = "SELECT * FROM detailpath WHERE codpat = :codpat and numbon = :numbon ";
				$temp_verif = DB::SELECT($sql, $data_verif);
				if(count($temp_verif) === 0)
				{
					$this->add_ligne('detailpath', $data_verif);
				}
			}
		}

	}


	public function saisie_des_bons_analyses($numrecep,$refact)
	{
		$group_data = ['numrecep' => $numrecep];
		/*$sql = "SELECT distinct(bondanalyse.numbonanal) as numbon,bondanalyse.datebon,
				bondanalyse.matricule,recepsin.numrecep,recepsin.refact,recepsin.codpresta,recepsin.numcli,analyse.montant as montant,analyse.montant as partsog, 'FREXAM' as codgaran
				from recepsin, reglement, bondanalyse, analyse
				where reglement.numregle = recepsin.numregle
				and bondanalyse.codpresta = recepsin.codpresta
				and bondanalyse.numbonanal = analyse.numbonanal
				and recepsin.numcli in (SELECT numcli FROM police WHERE polrempl = LEFT(bondanalyse.matricule, 4) )
				and recepsin.numrecep = :numrecep
                and bondanalyse.annule = 0
				and (periodconso = LEFT(bondanalyse.datebon,7) OR periodconso = LEFT(daterattrapage,7))
				and type = 1 ";*/
		$sql = "SELECT distinct(bondanalyse.numbonanal) as numbon,bondanalyse.datebon,
				bondanalyse.matricule,recepsin.numrecep,recepsin.refact,recepsin.codpresta,recepsin.numcli,bondanalyse.montant_brut as montant,bondanalyse.part_sogemad as partsog, 'FREXAM' as codgaran
				from recepsin, reglement, bondanalyse
				where reglement.numregle = recepsin.numregle
				and bondanalyse.codpresta = recepsin.codpresta
				and recepsin.numcli in (SELECT numcli FROM police WHERE polrempl = LEFT(bondanalyse.matricule, 4) )
				and recepsin.numrecep = :numrecep
                and bondanalyse.annule = 0
				and (periodconso = LEFT(bondanalyse.datebon,7) OR periodconso = LEFT(daterattrapage,7))
				and type = 1 ";
		$result = DB::SELECT($sql, $group_data);

		//$data='';
		foreach ($result as $value)
		{
			$datebon = $value->datebon;
			if($datebon == '0000-00-00'){$datebon = NULL;}

			$numb = $value->numbon ?? NULL;
			$data['numbon']	    =	$numb ?? NULL;
			$data['datsoin']	=	$value->datebon ?? NULL;
			$data['montsoin']	=	$value->montant ?? NULL;
			$data['datcrea']	=	dateheure(3);
			$data['montremb']	=	$value->partsog ?? NULL;
			$data['matricule']	=	$value->matricule ?? NULL;
			$data['codgaran']	=	$value->codgaran ?? NULL;
			$data['numrecep']	=	$value->numrecep ?? NULL;
			$data['idbon']	    =	$refact ?? NULL;
			$data['codpresta']	=	$value->codpresta ?? NULL;
			$data['numcli']	    =	$value->numcli ?? NULL;
			$data['datfsoin']	=	$datebon ?? NULL;
			$data['montbase']	=	0;
			$data['montexcl']	=	0;
			$data['motif']	    =	' ';
			$data['tauxpol']    =	$this->recuperation_du_taux_de_couverture($data['codgaran'],$data['numcli'],$data['matricule']);

			//saisie dans la table DECOMPT
			$verif = $this->get_table_where('decompt','numbon', $data['numbon']);
			if(count($verif) === 0)
			{
				$this->add_ligne('decompt', $data);
			}
		}
	}

	public function saisie_des_prise_en_charge_non_hospit($numrecep,$refact)
	{
		$group_data = ['numrecep' => $numrecep];
		$sql = "SELECT distinct(numpch) as numbon,datepch as datebon,prischar.montsoin as montant, prischar.montremb as partsog,prischar.matricule,prischar.codgaran,recepsin.numrecep,recepsin.refact,recepsin.codpresta,
				recepsin.numcli,finsej
				from recepsin, reglement, prischar
				where reglement.numregle = recepsin.numregle
				and prischar.codpresta = recepsin.codpresta
				and prischar.montremb != '0'
                and prischar.annule = 0
				and natpch != 1
				and recepsin.numcli in (SELECT numcli FROM police WHERE polrempl = LEFT(prischar.matricule, 4) )
				and recepsin.numrecep = :numrecep
				and (periodconso = LEFT(prischar.datepch,7)  OR  periodconso = LEFT(daterattrapage,7)  )";
		$result = DB::SELECT($sql, $group_data);
		//$data='';
		foreach ($result as $value)
		{
			$finsej = $value->finsej ?? NULL;
			if($finsej == '0000-00-00'){$finsej = NULL;}

			$numb = $value->numbon ?? NULL;
			$data['numbon']	    =	$numb ?? NULL;
			$data['datsoin']	=	$value->datebon ?? NULL;
			$data['montsoin']	=	$value->montant ?? NULL;
			$data['datcrea']	=	dateheure(3);
			$data['montremb']	=	$value->partsog ?? NULL;
			$data['matricule']	=	$value->matricule ?? NULL;
			$data['codgaran']	=	$value->codgaran ?? NULL;
			$data['numrecep']	=	$value->numrecep ?? NULL;
			$data['idbon']	    =	$refact ?? NULL;
			$data['codpresta']	=	$value->codpresta ?? NULL;
			$data['numcli']	    =	$value->numcli ?? NULL;
			$data['datfsoin']	=	$finsej ?? NULL;
			$data['montbase']	=	0;
			$data['montexcl']	=	0;
			$data['motif']	    =	' ';
			$data['tauxpol']    =	$this->recuperation_du_taux_de_couverture($data['codgaran'],$data['numcli'],$data['matricule']);

			//saisie dans la table DECOMPT
			$verif = $this->get_table_where('decompt','numbon', $data['numbon']);
			if(count($verif) === 0)
			{
				$this->add_ligne('decompt', $data);
			}
		}
	}

	public function saisie_des_prise_en_charge_hospit($numrecep,$refact)
	{

		$group_data = [
						'numrecep' => $numrecep,
						'annule' => 0
					  ];

		$sql = "SELECT
                    distinct(numpch) as numbon,
                    datepch as datebon,
                    sum(montsoin) as montant,
                    sum(montremb) as partsog,
                    prischar.matricule,
                    prischar.codgaran,
                    recepsin.numrecep,
                    recepsin.refact,
                    recepsin.codpresta,
                    recepsin.numcli
                FROM
                    recepsin,
                    reglement,
                    prischar
                WHERE
                    reglement.numregle = recepsin.numregle
                    AND prischar.codpresta = recepsin.codpresta
                    AND natpch = 1
                    AND recepsin.numcli IN (SELECT numcli FROM police WHERE polrempl = LEFT(prischar.matricule, 4))
                    AND recepsin.numrecep = :numrecep
                    AND prischar.annule = :annule
                    AND (periodconso = LEFT(prischar.datepch, 7) OR periodconso = LEFT(daterattrapage, 7))
                GROUP BY numpch, datebon, prischar.matricule, prischar.codgaran, recepsin.numrecep, recepsin.refact, recepsin.codpresta, recepsin.numcli;";
		$result = DB::SELECT($sql, $group_data);

		foreach ($result as $value)
		{
			$finsej = $value->finsej ?? NULL;
			if($finsej == '0000-00-00'){$finsej = NULL;}

			$numb = $value->numbon ?? NULL;
			$data['numbon']	    =	$numb ?? NULL;
			$data['datsoin']	=	$value->datebon ?? NULL;
			$data['montsoin']	=	$value->montant ?? NULL;
			$data['datcrea']	=	dateheure(3);
			$data['montremb']	=	$value->partsog ?? NULL;
			$data['matricule']	=	$value->matricule ?? NULL;
			$data['codgaran']	=	$value->codgaran ?? NULL;
			$data['numrecep']	=	$value->numrecep ?? NULL;
			$data['idbon']	    =	$refact;
			$data['codpresta']	=	$value->codpresta ?? NULL;
			$data['numcli']	    =	$value->numcli ?? NULL;
			$data['datfsoin']	=	$finsej ?? NULL;
			$data['montbase']	=	0;
			$data['montexcl']	=	0;
			$data['motif']	    =	' ';
			$data['tauxpol']    =	$this->recuperation_du_taux_de_couverture($data['codgaran'],$data['numcli'],$data['matricule']);

			//saisie dans la table DECOMPT
			$verif = $this->get_table_where('decompt','numbon', $data['numbon']);
			if(count($verif) === 0)
			{
				$this->add_ligne('decompt', $data);
			}
		}
	}

	public function saisie_des_prise_en_charge_autres_hospit($numrecep,$refact)
	{
		$donnees = [
					'numrecep' => $numrecep,
					'annule' => 0
					];
		$sql = "SELECT distinct(numpch) as numbon,datepch as datebon,sum(montsoin) as montant, sum(montremb) as partsog,prischar.matricule,prischar.codgaran,recepsin.numrecep,recepsin.refact,recepsin.codpresta,
				recepsin.numcli
				FROM recepsin, reglement,  prischar
				WHERE reglement.numregle = recepsin.numregle
				and prischar.codpresta = recepsin.codpresta
				and natpch != 1
				and recepsin.numcli in (SELECT numcli FROM police WHERE polrempl = LEFT(prischar.matricule, 4) )
				and recepsin.numrecep = :numrecep
                and prischar.annule = :annule
				and (periodconso = LEFT(prischar.datepch,7) OR periodconso = LEFT(daterattrapage,7))
				GROUP BY numpch, datebon, prischar.matricule, prischar.codgaran, recepsin.numrecep, recepsin.refact, recepsin.codpresta, recepsin.numcli";
		$result = DB::SELECT($sql, $donnees);
		//$data='';
		foreach ($result as $value)
		{
			$finsej = $value->finsej ?? NULL;
			if($finsej == '0000-00-00'){$finsej = NULL;}

			$numb = $value->numbon ?? NULL;
			$data['numbon']	    =	$numb ?? NULL;
			$data['datsoin']	=	$value->datebon ?? NULL;
			$data['montsoin']	=	$value->montant ?? NULL;
			$data['datcrea']	=	dateheure(3);
			$data['montremb']	=	$value->partsog ?? NULL;
			$data['matricule']	=	$value->matricule ?? NULL;
			$data['codgaran']	=	$value->codgaran ?? NULL;
			$data['numrecep']	=	$value->numrecep ?? NULL;
			$data['idbon']	    =	$refact ?? NULL;
			$data['codpresta']	=	$value->codpresta ?? NULL;
			$data['numcli']	    =	$value->numcli ?? NULL;
			$data['datfsoin']	=	$finsej ?? NULL;
			$data['montbase']	=	0;
			$data['montexcl']	=	0;
			$data['motif']	    =	' ';
			$data['tauxpol']    =	$this->recuperation_du_taux_de_couverture($data['codgaran'], $data['numcli'],$data['matricule']);

			//saisie dans la table DECOMPT
			$verif = $this->get_table_where('decompt','numbon', $data['numbon']);
			if(count($verif) === 0)
			{
				$this->add_ligne('decompt', $data);
			}
		}
	}

	public function verifier_reception_existe($codpresta, $numcli, $periodconso, $typbon, $refact)
	{
		$donnees = [
					'codpresta' => $codpresta,
					'numcli' => $numcli,
					'periodconso' => $periodconso,
					'complement' => $typbon,
					'refact' => $refact
					];
		$sql = " SELECT * FROM recepsin WHERE codpresta = :codpresta and numcli = :numcli and periodconso = :periodconso and complement = :complement and refact = :refact ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function mise_a_jour_recepsin($numrecep, $refact, $datdep, $codmed)
	{
		$donnees = [
					'datdep' => $datdep,
					'codmed' => $codmed,
					'traite' => '1'
					];
		$this->update_ligne('recepsin', $donnees, 'numrecep', $numrecep);
	}

	public function get_typfactures_saisie_manuelle()
	{

		$sql = "SELECT * FROM typfacture WHERE typfact != 4";
		$result = DB::SELECT($sql);
		return $result;
	}


	public function get_liste_sinistre_pour_saisie($codpresta)
	{
		$donnees = [
					'codpresta' => $codpresta
					];

		$sql = "SELECT  recepsin.*, nomcli, libfact, codtypets, regler,
		CASE
			WHEN recepsin.codmed = 0 THEN 'Aucun médecin'
			ELSE medecin.nomedecin
		END as nomedecin
		FROM  recepsin
		LEFT JOIN medecin ON recepsin.codmed = medecin.codmed and medecin.codpresta = 1,
		client,reglement,typfacture,presta
		WHERE  recepsin.numcli=client.numcli
		and recepsin.numregle=reglement.numregle
		and recepsin.codpresta =presta.codpresta
		and recepsin.codpresta =:codpresta
		and recepsin.traite != 1
		and recepsin.valide != 1
		and reglement.regler != 1
		and reglement.remise != 1
		and recepsin.archive != 1
		and datcrea >= '2023-01-01'
		and recepsin.typfact = typfacture.typfact
		and recepsin.typfact != 4
		ORDER BY  datcrea DESC,numregle, recepsin.numcli ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}


	public function entete_garantie($codprod,$filtre)
	{
		$group_data = array(
				'codprod' => $codprod
		);

		$sql = "SELECT DISTINCT(codtypgar) as codtypgar,tauxpol,tauxpub,tauxcomp,carence
				FROM garantieproduit
				WHERE codprod =:codprod
				$filtre ";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}


	public function listes_des_garanties_clinique($codtypgar,$condition,$presta)
	{
		$group_data = array(
				'codpresta' => $presta,
				'codtypgar' => $codtypgar
		);

// 		$sql = "SELECT DISTINCT(garantie.codgaran) as codgaran,libgaran, mtjour, mtnjnf, mtprof
// 				FROM  tarifpresta, garantie
// 				WHERE codpresta =  :codpresta
// 				and garantie.codgaran=tarifpresta.codgaran
// 				and garantie.codtypgar = :codtypgar
// 				$condition";
// 		$result = DB::SELECT($sql, $group_data);

		$sql = "SELECT DISTINCT(garantie.codgaran) as codgaran,libgaran, mtjour, mtnjnf, mtprof
				FROM  tarifpresta, garantie
				WHERE codpresta =  :codpresta
				and garantie.codgaran=tarifpresta.codgaran
				and garantie.codtypgar = :codtypgar
				";
		$result = DB::SELECT($sql, $group_data);

		if(count($result) === 0)
		{
			$sql = "SELECT DISTINCT(garantie.codgaran) as codgaran,libgaran, mtjour, mtnjnf, mtprof
				FROM  tarifpresta_am, garantie
				WHERE codpresta =  :codpresta
				and garantie.codgaran=tarifpresta_am.codgaran
				and garantie.codtypgar = :codtypgar
				";
			$result = DB::SELECT($sql, $group_data);
		}

		return $result;
	}

	public function listes_des_garanties($codtypgar,$condition)
	{
		$group_data = array(
				'codtypgar' => $codtypgar
		);

		$sql = "SELECT DISTINCT(garantie.codgaran) as codgaran,libgaran
				FROM  garantie
				WHERE garantie.codtypgar =  :codtypgar
				$condition ";
				$result = DB::SELECT($sql, $group_data);
				return $result;
	}

	public function verif_niveau_traitement_facture_remise($numcheq, $banque)
	{
		$group_data = ['numcheq' => $numcheq, 'codbanq' => $banque];
		$sql = "SELECT typfact, traite, valide, regler, remise, archive, codpresta
				FROM recepsin, reglement
				WHERE reglement.numregle = recepsin.numregle
				and reglement.numcheq = :numcheq
				and reglement.codbanq = :codbanq
				ORDER BY traite asc, valide asc, remise asc, archive asc, typfact asc
				LIMIT 0,1";
        $row = DB::selectOne($sql, $group_data);
        return $row ? [$row] : [];

	}

	public function infos_remise_cheque($numcheq, $banque)
	{
		$group_data = ['numcheq' => $numcheq, 'codbanq' => $banque];
		$sql = "SELECT SUM(montregle) as montant, datecheq, dateremise, reglement.codbanq as codbanq, cni, numcheq, libbanq, remise
				FROM reglement
				INNER JOIN banque ON reglement.codbanq = banque.codbanq
				WHERE reglement.numcheq = :numcheq
                AND reglement.codbanq = :codbanq
				GROUP BY codbanq, datecheq, dateremise, cni, numcheq, remise, libbanq, remise";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function applique_remise_cheque($suite_req_update, $num_cheque_modif, $banque)
	{
        $sql = "UPDATE reglement $suite_req_update WHERE numcheq = :numcheq AND codbanq = :codbanq";
        $result = DB::UPDATE($sql, ['numcheq' => $num_cheque_modif, 'codbanq' => $banque]);
		return $result;
	}

	public function cheque_en_instance($codpresta)
	{
		$group_data = ['codpresta' => $codpresta, 'regler' => 1, 'remise' => 0, 'datecheq' => '2018-01-01'];
        $sql = "SELECT datfact, refact, reglement.numcheq, reglement.codbanq, banque.libbanq, datecheq, SUM(montpaye) as montpaye
                FROM (SELECT numregle, datfact, refact, montpaye FROM recepsin WHERE codpresta = :codpresta ) as tab1
                INNER JOIN reglement ON tab1.numregle = reglement.numregle
                INNER JOIN banque ON reglement.codbanq = banque.codbanq
                WHERE reglement.regler = :regler
                AND reglement.remise = :remise
                AND reglement.datecheq >= :datecheq
                GROUP BY reglement.numcheq, reglement.codbanq, banque.libbanq, datecheq, datfact, refact
                ORDER BY datecheq, datfact, refact DESC";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function prestataires_deja_alertes_cheque_disponible()
	{
		$sql = "SELECT presta.codpresta as codpresta, presta.nompresta as nompresta
				FROM cheq_presta_dispo, presta
				WHERE cheq_presta_dispo.codpresta = presta.codpresta
				ORDER BY id  DESC";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function informations_de_reedition_de_cheque($numero_cheque_a_remplacer, $banque)
	{
		$donnees = ['numero_cheque_a_remplacer' => $numero_cheque_a_remplacer, 'remise' => 1, 'codbanq' => $banque];
		$sql = "SELECT SUM(montregle) as montregle, numcheq, datecheq, dateremise, banque.codbanq as codbanq, libbanq
				FROM reglement, banque
				WHERE reglement.codbanq = banque.codbanq
				and reglement.numcheq = :numero_cheque_a_remplacer
				and reglement.remise = :remise
				and reglement.codbanq = :codbanq
				GROUP BY numcheq, datecheq, dateremise, codbanq, libbanq";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function infos_presta_cheque($numero_cheque_a_remplacer, $banque)
	{
		$donnees = ['numero_cheque_a_remplacer' => $numero_cheque_a_remplacer, 'codbanq' => $banque];
		$sql = "SELECT presta.codpresta AS codpresta, presta.nompresta AS nompresta
				FROM reglement, recepsin, presta
				WHERE reglement.numregle = recepsin.numregle
				and recepsin.codpresta = presta.codpresta
				and reglement.numcheq = :numero_cheque_a_remplacer
				and reglement.codbanq = :codbanq
				LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

    public function maj_cheq_reedite($suite_req_update, $numcheq, $banque_ancien_cheque)
	{
        $sql = "UPDATE reglement $suite_req_update WHERE numcheq = :numcheq AND codbanq = :codbanq";
        $result = DB::UPDATE($sql, ['numcheq' => $numcheq, 'codbanq' => $banque_ancien_cheque]);
		return $result;
	}

	public function liste_des_cheques_reedites()
	{
		$sql = "SELECT *
				FROM cheques_reedites, presta, banque
				WHERE cheques_reedites.codpresta = presta.codpresta
				and cheques_reedites.codbanq = banque.codbanq";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function liste_reglement_ajout_possible($codpresta)
	{
		$donnees = [
					'codpresta' => $codpresta,
					'traite' => 1,
					'valide' => 1,
					'regler' => 1,
					'remise' => 1,
					'archive' => 1,
					'datcrea' => '2018-01-01'
					];
		$sql = "SELECT DISTINCT(recepsin.numregle) as numregle, periodconso, datcrea
				FROM recepsin, reglement
				WHERE recepsin.numregle=reglement.numregle
				and recepsin.codpresta = :codpresta
				and recepsin.traite != :traite
				and recepsin.valide != :valide
				and reglement.regler != :regler
				and reglement.remise != :remise
				and recepsin.archive != :archive
				and datcrea >= :datcrea
				ORDER BY datcrea DESC, periodconso";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function get_typefacture()
	{
		$sql = "SELECT * FROM typfacture WHERE typfact IN ('2','3') ";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function recuperation_sinistre_de_recherche($numrecep)
	{
		$donnees = ['numrecep' => $numrecep];
		$sql = "SELECT recepsin.*, nomcli, libfact, codtypets, regler, remise,
				CasE
					WHEN recepsin.codmed = 0 THEN 'Aucun médecin'
					ELSE medecin.nomedecin
				END as nomedecin
				FROM recepsin
				LEFT JOIN medecin ON recepsin.codmed = medecin.codmed and medecin.codpresta = 1,
				client, reglement, typfacture, presta
				WHERE recepsin.numcli=client.numcli
				and recepsin.numregle = reglement.numregle
				and recepsin.codpresta =presta.codpresta
				and datcrea >= '2023-01-01'
				and recepsin.typfact = typfacture.typfact
				and numrecep = :numrecep
				ORDER BY  datcrea DESC,numregle, recepsin.numcli
				LIMIT 0, 1 ";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verifier_saisie_existante($numbon, $numbon_trim)
	{
		$donnees = [
					'numbon' => $numbon,
					'numbon_trim' => '%'.$numbon_trim.'%'
					];
		$sql = " SELECT * FROM decompt WHERE ((numbon = :numbon) OR (numbon LIKE :numbon_trim))";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function saisie_sinistre_termine($codsin)
	{
		$donnees = ['numrecep' => $codsin];
		$sql = "SELECT SUM(montsoin) as a, SUM(montremb) as b, SUM(montexcl) as c FROM decompt WHERE numrecep = :numrecep ";
		$result = DB::SELECT($sql, $donnees);

		if(count($result) > 0)
		{
			$data = [
						'montantsin' => $result[0]->a,
						'montpaye' => $result[0]->b,
						'montrejet' => $result[0]->c,
						'traite' => 1
					];
			$this->update_ligne('recepsin', $data, 'numrecep', $codsin);
		}
	}

	public function verif_niveau_traitement_facture($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT typfact, traite, valide, regler, remise, archive
				FROM recepsin, reglement
				WHERE reglement.numregle=recepsin.numregle
				and recepsin.numregle = :numregle
				ORDER BY traite asc, valide asc, remise asc, archive asc, typfact asc
				LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function factures_a_valider($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT recepsin.*, nomcli, nompresta FROM recepsin, client, reglement, presta
				WHERE recepsin.numcli=client.numcli
				and recepsin.numregle=reglement.numregle
				and recepsin.codpresta=presta.codpresta
				and recepsin.numregle = :numregle
				and datcrea >= '2018-01-01'
				ORDER BY datcrea DESC, numregle, recepsin.numcli";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function valider_facture($codsin)
	{
		$donnees = ['numrecep' => $codsin];
		$sql = "SELECT SUM(montsoin) as a, SUM(montremb) as b, SUM(montexcl) as c FROM decompt WHERE numrecep = :numrecep ";
		$result = DB::SELECT($sql, $donnees);

		if(count($result) > 0)
		{
			$data = [
						'montantsin' => $result[0]->a,
						'montpaye' => $result[0]->b,
						'montrejet' => $result[0]->c,
						'datevalide' => dateheure(3),
						'user_valide' => session()->get('userdata')['user_name'],
						'valide' => 1
					];
			$this->update_ligne('recepsin', $data, 'numrecep', $codsin);
		}
	}

	public function verif_point_des_factures_a_payer($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT regler, remise, recepsin.*
				FROM recepsin, reglement
				WHERE reglement.numregle = recepsin.numregle
				and recepsin.numregle = :numregle
				ORDER BY regler DESC, remise DESC, archive DESC
				LIMIT 0,1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function point_des_factures_a_payer($numregle)
	{
		$donnees = ['numregle' => $numregle, 'valide' => 1, 'traite' => 1];
		$sql = "SELECT DISTINCT(decompt.numbon), decompt.matricule,
				recepsin.numrecep, recepsin.numcli, decompt.datsoin,
				decompt.montexcl, decompt.montremb, recepsin.valide, motif, nomcli
				FROM recepsin, decompt, client
				WHERE recepsin.numrecep = decompt.numrecep
				and recepsin.numcli = client.numcli
				and recepsin.numregle = :numregle
				and recepsin.valide = :valide
				and recepsin.traite = :traite
				and decompt.numbon NOT IN (SELECT numbon FROM bon_a_retires)
				ORDER BY recepsin.numcli, decompt.matricule, decompt.numbon, decompt.datsoin";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function etat_quittance($numregle, $etape)
	{
		$donnees = ['numregle' => $numregle];
		switch($etape){
			case 1 :
            $sql = "SELECT DISTINCT(recepsin.numrecep), recepsin.refact, recepsin.datdep,
                SUM(decompt.montremb) AS montsoin, SUM(decompt.montexcl) AS montexcl,
                client.nomcli, user_valide, presta.nompresta
                FROM reglement, recepsin, presta, client, decompt
                WHERE reglement.numregle = recepsin.numregle
                AND presta.codpresta = recepsin.codpresta
                AND recepsin.numrecep = decompt.numrecep
                AND recepsin.numcli = client.numcli
                AND recepsin.valide = 1
                AND reglement.numregle = :numregle
                AND decompt.numbon NOT IN (SELECT numbon FROM bon_a_retires)
                GROUP BY recepsin.numrecep, recepsin.refact, recepsin.datdep, client.nomcli, user_valide, presta.nompresta";
				break;
			case 2 :
				$sql = "SELECT distinct(decompt.numbon), decompt.matricule,
						recepsin.numrecep,recepsin.numcli, decompt.datsoin,
						decompt.montexcl, decompt.montremb ,decompt.montsoin, decompt.motif,tauxpol,codgaran
						from recepsin, decompt
						where recepsin.numrecep = decompt.numrecep
						and recepsin.numregle = :numregle
						and decompt.numbon not in (SELECT numbon from bon_a_retires)
						order by recepsin.numcli,decompt.matricule,decompt.numbon,decompt.datsoin";
				break;
			case 3 :
				$sql = "SELECT distinct(decompt.numbon), decompt.matricule,
						recepsin.numrecep,recepsin.numcli, decompt.datsoin,
						decompt.montexcl, decompt.montremb ,decompt.montsoin, decompt.motif,tauxpol,codgaran
						from recepsin, decompt
						where recepsin.numrecep = decompt.numrecep
						and recepsin.numregle = :numregle
						and decompt.numbon not in (SELECT numbon from bon_a_retires)
						and decompt.montexcl > 0
						order by recepsin.numcli,decompt.matricule,decompt.numbon,decompt.datsoin";
				break;
		}

		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function info_etat_quittance($numregle)
	{
		$donnees = ['numregle' => $numregle, 'valide' => 1];
		$sql = "SELECT SUM(montpaye) as montremb,recepsin.datcrea,recepsin.codpresta,libelcheq,nompresta,recepsin.numrecep, datfact
		from recepsin,presta
		where recepsin.numregle = :numregle
		and valide = :valide
		and recepsin.codpresta = presta.codpresta
		GROUP BY recepsin.numregle, recepsin.datcrea,recepsin.codpresta,libelcheq,nompresta,recepsin.numrecep, datfact";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function som_montremb_etat_quittance($numregle)
	{
		$donnees = ['numregle' => $numregle, 'valide' => 1];
		$sql = "SELECT SUM(montpaye) as montremb
		from recepsin,presta
		where recepsin.numregle = :numregle
		and valide = :valide
		and recepsin.codpresta = presta.codpresta";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recup_nomassure_etat_quittance($numrecep)
	{
		$donnees = ['numrecep' => $numrecep];
		$sql = "SELECT adherent.numfam as numfam, nomassure from decompt,adherent
			where adherent.matricule = decompt.matricule
			and numrecep = :numrecep limit 0 , 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function membre1_par_num_famille($numfam)
	{
		$group_data = ['numembr' => 1, 'numfam' => $numfam];
		$sql = "SELECT nomassure FROM adherent WHERE numembr = :numembr and numfam = :numfam";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function recherche_infos_recu_caisse($numenreg)
	{
		$group_data = ['numenreg' => $numenreg];
		$sql = "SELECT * FROM encaissement, ordre_recu_compta, user, typencais
		WHERE encaissement.numenreg = ordre_recu_compta.numenreg
		and ordre_recu_compta.login = user.user_username
		and encaissement.typencais = typencais.typencais
		and encaissement.numenreg = :numenreg";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function liste_des_clients()
	{
        $sql = "SELECT client.*, compagnie.libcomp
        FROM client
        INNER JOIN compagnie ON client.codcomp = compagnie.codcomp";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function prises_en_charge_mensuel_opticien($codpresta, $agence, $mois)
	{
		$donnees = ['codpresta' => $codpresta, 'agence' => $agence, 'mois' => $mois.'%'];
		$sql = "SELECT SUM(montremb) as montant_total_mensuel
		FROM prischar
		WHERE codpresta = :codpresta
		AND agence_optique = :agence
		AND datepch LIKE :mois";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function verifions_si_un_assure_du_client_a_consomme($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT * FROM client, police, adherent
		WHERE client.numcli = police.numcli
		AND police.polrempl = adherent.polrempl
		AND client.numcli = :numcli
		LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verifions_si_un_assure_cree_pour_ce_produit($codprod)
	{
		$donnees = ['codprod' => $codprod];
		$sql = "SELECT * FROM adherent WHERE codprod = :codprod LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verifie_si_parametrage_carte($codprod)
	{
		$donnees = ['codprod' => $codprod];
		$sql = "SELECT * FROM garantieproduit WHERE codprod = :codprod LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function desactivation_des_autres_avenants($codprod, $type_avenant)
	{
		$donnees = ['codprod' => $codprod, 'numavt' => $type_avenant];
		$sql = "UPDATE avenant SET actif = 0 WHERE codprod = :codprod AND numavt =:numavt";
		$result = DB::UPDATE($sql, $donnees);
	}

    /*public function getTarifsDeMemeNiveau(string $tableTarif, string $codePrestataire, string $codeGarantie, string $niveauDuProduit)
    {
        $donnees = ['codpresta' => $codePrestataire, 'codgaran' => $codeGarantie, 'numniv' => $niveauDuProduit];

        $sql = "SELECT * FROM $tableTarif,produit
                WHERE $tableTarif.codprod = produit.codprod
                AND produit.numniv = :numniv
                AND codpresta = :codpresta
                AND codgaran = :codgaran
                LIMIT 1";

        $result = DB::SELECT($sql, $donnees);
        return $result;
    }*/

    public function getTarifsDeMemeNiveau(string $tableTarif, string $codePrestataire, string $codeGarantie, string $niveauDuProduit)
    {
        $donnees = ['codpresta' => $codePrestataire, 'codgaran' => $codeGarantie, 'numniv' => $niveauDuProduit];

        $sql = "SELECT * FROM $tableTarif,produit
                WHERE $tableTarif.codprod = produit.codprod
                AND produit.numniv = :numniv
                AND codpresta = :codpresta
                AND codgaran = :codgaran
                LIMIT 1";

        $result = DB::SELECT($sql, $donnees);

        if(empty($result)){
            $donnees = ['codpresta' => $codePrestataire, 'codgaran' => $codeGarantie];

            $sql = "SELECT * FROM $tableTarif
                    WHERE codpresta = :codpresta
                    AND codgaran = :codgaran
                    LIMIT 1";

            $result = DB::SELECT($sql, $donnees);

            if(empty($result)){

                $donneesPresta = ['codpresta' => $codePrestataire];

                $sqlPresta = "SELECT numniv FROM presta WHERE codpresta = :codpresta";
                $resultPresta = DB::SELECT($sqlPresta, $donneesPresta);

                if(!empty($resultPresta)){
                    $niveauPresta = $resultPresta[0]->numniv ;
                }else{
                    $niveauPresta = 0 ;
                }

                if($niveauPresta > 0){
                    $donnees = ['codgaran' => $codeGarantie, 'numniv' => $niveauPresta];
                    $sql = "SELECT * FROM $tableTarif,presta,typetablissement,categpresta
                            WHERE $tableTarif.codpresta = presta.codpresta
                            AND presta.codtypets = typetablissement.codetypets
			                AND presta.codecateg = categpresta.codecateg
                            AND presta.numniv = :numniv
                            AND codgaran = :codgaran
                            LIMIT 1";

                    $result = DB::SELECT($sql, $donnees);
                }else{
                    $donneesRechercheGenerale = ['codgaran' => $codeGarantie];

                    $sqlRechercheGenerale = "SELECT * FROM $tableTarif WHERE codgaran = :codgaran LIMIT 1";

                    $result = DB::SELECT($sqlRechercheGenerale, $donneesRechercheGenerale);
                }

            }
        }

        return $result;
    }

	public function verifions_si_medicament_declare_deja_ajoute($matricule, $pr_code)
	{
		$donnees = ['matricule' => $matricule, 'medicament' => $pr_code];
		$sql = "SELECT * FROM medic_pathologie_declares WHERE matricule = :matricule AND medicament = :medicament LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verifions_si_medicament_interdit_deja_ajoute($matricule, $pr_code)
	{
		$donnees = ['matricule' => $matricule, 'pr_code' => $pr_code];
		$sql = "SELECT * FROM medicaments_interdits WHERE matricule = :matricule AND pr_code = :pr_code LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

    public function get_carte_edite_nombre($date_debut,$date_fin)
    {
        $donnees = ['date_debut' => $date_debut, 'date_fin' => $date_fin];

        $sql = "SELECT nomcli,count(matricule) as nbre
                FROM adherent,police,client
                WHERE adherent.polrempl=police.polrempl
                AND police.numcli=client.numcli
                AND carte=1 and dateditioncarte
                BETWEEN :date_debut AND :date_fin
                GROUP BY client.nomcli
                ORDER BY nbre DESC";
        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function get_carte_edite($date_debut,$date_fin)
    {
        $group_data = array('date_debut' => $date_debut,
                            'date_fin' => $date_fin);

        $sql = "SELECT *
                FROM adherent
                WHERE carte=1
                AND dateditioncarte
                BETWEEN :date_debut AND :date_fin";

        $result = DB::SELECT($sql, $group_data);
        return $result;
    }

    public function get_cartes_editees_du_jour()
    {
        $date_aujourd_hui = date('Y-m-d');

        $sql = "SELECT *
                FROM adherent
                WHERE carte = 1
                AND DATE(dateditioncarte) = :date_aujourd_hui
                ORDER BY dateditioncarte DESC";

        $result = DB::SELECT($sql, ['date_aujourd_hui' => $date_aujourd_hui]);
        return $result;
    }

    public function get_infos_cartes_a_remettre($critere_affichage,array $options = [])
	{
        switch ($critere_affichage) {
            case 'par_matricule':
                if (isset($options['matricule_debut']) && isset($options['matricule_fin'])) {
                $group_data = array('matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);
                }
                    $sql = "SELECT matricule,numfam,police.polrempl,nomassure,nomcli
                            FROM adherent,client,police
                            WHERE police.polrempl=adherent.polrempl
                            AND police.numcli=client.numcli
                            AND adherent.matricule BETWEEN :matricule_debut AND :matricule_fin
                            AND carte=1
                            AND dateremisecarte is NULL";

                    $result = DB::select($sql, $group_data);
                    return $result;

                break;
            case 'par_police':
                if (isset($options['police'])) {
                    $group_data = array('police' => $options['police']);
                    }
                        $sql = "SELECT matricule,numfam,police.polrempl,nomassure,nomcli
                                FROM adherent,client,police
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.polrempl = :police
                                AND carte=1
                                AND dateremisecarte is NULL";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;
            case 'par_produit':
                if (isset($options['produit'])) {
                    $group_data = array('produit' => $options['produit']);
                    }

                        $sql = "SELECT matricule,numfam,police.polrempl,nomassure,nomcli
                                FROM adherent,client,police
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.codprod = :produit
                                AND carte=1
                                AND dateremisecarte is NULL";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;
            case 'par_famille':
                if (isset($options['famille_debut']) && isset($options['famille_fin'])) {
                    $group_data = array('famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);
                    }
                        $sql = "SELECT matricule,numfam,police.polrempl,nomassure,nomcli
                                FROM adherent,client,police
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.numfam BETWEEN :famille_debut and :famille_fin
                                AND carte=1
                                AND dateremisecarte is NULL";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;
            case 'par_carte':
                if (isset($options['carte_debut']) && isset($options['carte_fin'])) {
                    $group_data = array('carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);
                    }

                        $sql = "SELECT matricule,numfam,police.polrempl,nomassure,nomcli
                                FROM adherent,client,police
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.datret IS NULL
                                AND adherent.numcart BETWEEN :carte_debut and :carte_fin
                                AND carte=1
                                AND dateremisecarte is NULL";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;

            default:
                return [] ;
            break;
        }
	}

    public function get_situation_bon_bis($codsite)
	{
        $group_data = array('codsite' => $codsite);
		$sql = "SELECT * FROM approvisionnement_bon,approvisionnement_bon_detail
		        WHERE approvisionnement_bon.code_appro = approvisionnement_bon_detail.code_appro
		        AND approvisionnement_bon.codsite = :codsite
		        AND approvisionnement_bon_detail.qterestant > 0";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_approvision_bon($codtypbon)
	{
        $group_data = array('codtypbon' => $codtypbon);

		$sql = "SELECT * FROM approvisionnement_bon_detail
                WHERE codtypbon = :codtypbon
                AND qterestant > 0
                ORDER BY qterestant DESC";

		$result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_stock_bon_site($codsite)
	{
        $group_data = array('codsite' => $codsite);

		$sql = "SELECT codtypbon as codetypebon,sum(qterestant) as qte, max(date_appro) as date_appro FROM approvisionnement_bon,approvisionnement_bon_detail
		WHERE approvisionnement_bon.code_appro = approvisionnement_bon_detail.code_appro
		AND approvisionnement_bon.codsite = :codsite
        AND approvisionnement_bon_detail.qterestant > 0 GROUP BY codtypbon";

        $result = DB::select($sql, $group_data);
        return $result;
	}

    public function get_stockbon($codpresta)
	{
        $group_data = array('codpresta' => $codpresta);

		$sql = "SELECT stockbon FROM presta WHERE codpresta = :codpresta";

        $row = DB::selectOne($sql, $group_data);
        return $row ? [$row] : [];
    }
    public function recupere_un_utilisateur_du_prestataire($codpresta)
    {
        $donnees = ['codpresta' => $codpresta];
        $sql = "SELECT *
                FROM user
                WHERE user_codpresta = :codpresta
				LIMIT 0, 1";
		$row = DB::selectOne($sql, $donnees);
		return $row ? [$row] : [];
    }

    public function rechercher_toutes_les_tables_de_la_bd()
    {
        $sql = "SHOW TABLES";
        $result = DB::SELECT($sql);
        return $result;
    }

    public function recherche_colonnes_de_la_table($table)
    {
        $sql = "SHOW COLUMNS FROM $table";
        $result = DB::SELECT($sql);
        return $result;
    }

    public function recherche_valeur_dans_la_table($table, $colonne, $valeur_a_rechercher)
    {
        $sql = "SELECT * FROM $table WHERE $colonne LIKE :valeur";
        return DB::SELECT($sql, ['valeur' => '%'.$valeur_a_rechercher.'%']);
    }

	public function recherche_donnees_prelevement_aller($banque)
	{
		$donnees = [
						'prebanc' => 1,
						'preleve' => 1,
						'codbanq' => $banque
					   ];

		$sql = "SELECT adherent.matricule AS matricule, adherent.nomassure AS nomassure, adherent.codbanq AS codbanq,
				adherent.codguich AS codguich, adherent.numcptbanq AS numcptbanq, adherent.clerib AS clerib,
				adherent.primeprelve AS primeprelve, banque.libcourt AS libcourt
				FROM adherent,banque
				WHERE adherent.codbanq = banque.codbanq
				AND ((adherent.datret IS NULL) OR (adherent.datret = '0000-00-00') OR (adherent.datret = ''))
				-- AND adherent.numembr LIKE '%1'
				AND adherent.codefiliation = '1'
				AND adherent.prebanc = :prebanc
				AND adherent.preleve = :preleve
				AND banque.codbanq = :codbanq
				ORDER BY adherent.nomassure";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function recherche_code_branche_pour_enregistrement($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql = "SELECT produit.codbranche AS codbranche FROM adherent, produit WHERE adherent.codprod = produit.codprod AND adherent.matricule = :matricule";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function recherche_matricule_assure_preleve_pour_enregistrement($matprel)
	{
        $donnees = ['matprel' => $matprel, 'codefiliation' => 1, 'preleve' => 1];
        $sql = "SELECT adherent.matricule AS matricule, produit.codbranche AS codbranche, police.numcli AS numcli
				FROM adherent, produit, police
				WHERE adherent.matprel = :matprel
				AND adherent.codefiliation = :codefiliation
				AND adherent.codprod = produit.codprod
				AND adherent.polrempl = police.polrempl
				AND adherent.preleve = :preleve";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

    public function recherche_matricule_assure_solde($matprel){
        $result = [];
        $donnees = ['matprel' => $matprel, 'codefiliation' => 1, 'preleve' => 1];
        $adherents = DB::SELECT("SELECT adherent.matricule as matricule,adherent.codprod as codprod  FROM adherent WHERE adherent.matprel = :matprel AND adherent.preleve = :preleve AND adherent.codefiliation = :codefiliation AND adherent.retire = 0 AND adherent.suspendu = 0", $donnees);

        if(empty($adherents)){
            return [];
        }
        $adherent = $adherents[0];
        $produits = DB::SELECT("SELECT produit.codbranche AS codbranche FROM produit WHERE codprod = :codprod", ["codprod"=>$adherent->codprod]);
        $polices = DB::SELECT("SELECT police.numcli AS numcli FROM police WHERE polrempl = :polrempl", ["polrempl"=>substr($adherent->matricule, 0, 4)]);
		$codbranche = !empty($produits) ? $produits[0]->codbranche : null;
        $numcli = !empty($polices) ? $polices[0]->numcli : null;
        return [
        'matricule' => $adherent->matricule,
        'codprod' => $adherent->codprod,
        'codbranche' => $codbranche,
        'numcli' => $numcli
    ];

    }

    // public function recherche_matricule_assure_preleve_pour_enregistrement($matprel)
	// {
    //     // print((string)$matprel);
	// 	$donnees = [
    //             'matprel' =>$matprel
    //         ];

    //         $sql = "
        // $row = DB::selectOne($sql, $donnees);
        // return $row ? [$row] : [];
    //             FROM
    //                 adherent a
    //             WHERE
    //                 a.matprel = :matprel
    //         ";

    //         return $result = DB::select($sql, $donnees);
    //     }

	public function liste_commissions_fonctionnaire_par_date($choisirbranche, $choisir, $datedebut, $datefin)
	{
		$sql = "SELECT encaissement.datexe, encaissement.matricule, adherent.nomassure, encaissement.codbanq, encaissement.mtpreleve, adherent.codprod, gestauxcom.tauxcom,
				encaissement.numencais, encaissement.codoper, banque.libcourt, tbtraitement.designation, produit.mtprod, gestauxcom.mtforfait
				FROM adherent, encaissement, branche, gestauxcom, banque, tbtraitement,produit
				WHERE encaissement.matricule = adherent.matricule
				AND gestauxcom.codprod = adherent.codprod
				AND gestauxcom.codcom = adherent.codcom
				AND encaissement.codbranche = branche.codbranche
				AND encaissement.codbanq=banque.codbanq
				AND banque.codbanq=tbtraitement.codbanq
				AND encaissement.codetraite=tbtraitement.cdtrt
				AND adherent.codprod=produit.codprod
				AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
				AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
				AND encaissement.codbranche = '$choisirbranche'
				AND adherent.codcom = '$choisir'
				AND (encaissement.codoper < 4)
				AND encaissement.datexe BETWEEN '$datedebut' AND '$datefin'
				ORDER BY adherent.nomassure";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_commissions_fonctionnaire_sans_date($choisirbranche, $choisir)
	{
		$sql = "SELECT encaissement.datexe,encaissement.matricule,adherent.nomassure,encaissement.codbanq,encaissement.mtpreleve,adherent.codprod,gestauxcom.tauxcom,
				encaissement.numencais,encaissement.codoper,banque.libcourt,tbtraitement.designation,produit.mtprod,gestauxcom.mtforfait
				FROM adherent, encaissement, branche, gestauxcom, banque, tbtraitement, produit
				WHERE encaissement.matricule = adherent.matricule
				AND gestauxcom.codprod = adherent.codprod
				AND gestauxcom.codcom = adherent.codcom
				AND encaissement.codbranche = branche.codbranche
				AND encaissement.codbanq=banque.codbanq
				AND banque.codbanq=tbtraitement.codbanq
				AND encaissement.codetraite=tbtraitement.cdtrt
				AND adherent.codprod=produit.codprod
				AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
				AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
				AND encaissement.codbranche = '$choisirbranche'
				AND adherent.codcom= '$choisir'
				AND (encaissement.codoper < 4)
				ORDER BY adherent.nomassure";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_commissions_confort($choisirbranche, $choisir, $datedebut, $datefin)
	{

		$sql = "SELECT encaissement.matricule, COUNT(encaissement.matricule)  AS nbr, adherent.nomassure, encaissement.codbanq, encaissement.mtpreleve, adherent.codprod,
				banque.libcourt, tbtraitement.designation, produit.mtprod
				FROM adherent, encaissement, branche,  banque, tbtraitement,produit
				WHERE encaissement.matricule = adherent.matricule
				AND encaissement.codbranche = branche.codbranche
				AND encaissement.codbanq=banque.codbanq
				AND banque.codbanq=tbtraitement.codbanq
				AND encaissement.codetraite=tbtraitement.cdtrt
				AND adherent.codprod=produit.codprod
				AND ((encaissement.comapport = 111) OR (encaissement.comapport = '111'))
				AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
				AND encaissement.codbranche = '$choisirbranche'
				AND adherent.codcom = '$choisir'
				AND (encaissement.codoper < 4)";

                if($datedebut && $datefin){
                    $sql .= "AND encaissement.datexe BETWEEN '$datedebut' AND '$datefin'";
                }

                $sql .= "GROUP BY
                        encaissement.matricule,
                        adherent.nomassure,
                        adherent.codprod,
                        banque.libcourt,
                        tbtraitement.designation,
                        encaissement.codbanq,
                        encaissement.mtpreleve,
                        produit.mtprod
                        ORDER BY adherent.nomassure";
            $result = DB::SELECT($sql);
            return $result;
	}

    public function liste_commissions_confort_pour_enregistrer($choisirbranche, $choisir, $datedebut, $datefin)
	{
		$sql = "SELECT encaissement.matricule, adherent.nomassure, encaissement.codbanq, encaissement.mtpreleve, adherent.codprod,
				banque.libcourt, tbtraitement.designation, produit.mtprod,encaissement.numencais, encaissement.datexe
				FROM adherent, encaissement, branche,  banque, tbtraitement,produit
				WHERE encaissement.matricule = adherent.matricule
				AND encaissement.codbranche = branche.codbranche
				AND encaissement.codbanq=banque.codbanq
				AND banque.codbanq=tbtraitement.codbanq
				AND encaissement.codetraite=tbtraitement.cdtrt
				AND adherent.codprod=produit.codprod
				AND ((encaissement.comapport = 111) OR (encaissement.comapport = '111'))
				AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
				AND encaissement.codbranche = '$choisirbranche'
				AND adherent.codcom = '$choisir'
				AND (encaissement.codoper < 4)";

                if($datedebut && $datefin){
                    $sql .= "AND encaissement.datexe BETWEEN '$datedebut' AND '$datefin'";
                }


            $result = DB::SELECT($sql);
            return $result;
	}

	public function liste_commissions_toutes_societes_privees_commercial($choisirbranche, $choisir, $datedebut, $datefin)
	{
		$sql = "SELECT encaissement.datexe,encaissement.numcli,client.nomcli,encaissement.mtpreleve,client.tauxcom,encaissement.numencais
				FROM encaissement ,branche,client,ordre_recu_compta
				WHERE encaissement.codbranche = branche.codbranche
				AND encaissement.numcli = client.numcli
				AND encaissement.numenreg = ordre_recu_compta.numenreg
				AND ordre_recu_compta.action = 'enc'
				AND client.codcom = '$choisir'
				AND encaissement.codbranche = '$choisirbranche'
				AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
				AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
				AND
				AND encaissement.codoper=4
				AND datexe BETWEEN '$datedebut' AND '$datefin'
				ORDER BY client.nomcli";
		$result = DB::SELECT($sql);
        return $result;
                    $row = DB::selectOne($sql, $donnees);
                    return $row ? [$row] : [];
    }
	public function liste_commissions_une_societes_privees_commercial($choisirbranche, $choisir, $datedebut, $datefin, $codclient)
	{
		$sql = "SELECT encaissement.datexe,encaissement.numcli,client.nomcli,encaissement.mtpreleve,client.tauxcom,encaissement.numencais
				FROM encaissement ,branche,client,ordre_recu_compta
				WHERE encaissement.codbranche = branche.codbranche
				AND encaissement.numcli = client.numcli
				AND encaissement.numenreg = ordre_recu_compta.numenreg
				AND ordre_recu_compta.action = 'enc'
				AND client.codcom= '$choisir'
				AND encaissement.codbranche= '$choisirbranche'
				AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
				AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
				AND encaissement.codoper=4
				AND encaissement.numcli='$codclient'
				AND datexe BETWEEN '$datedebut' AND '$datefin'
				ORDER BY datexe";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_commissions_toutes_societes_privees_commercial_sauf_celle_choisie($choisirbranche, $choisir, $datedebut, $datefin, $codclient)
	{
		$sql = "SELECT encaissement.datexe,encaissement.numcli,client.nomcli,encaissement.mtpreleve,client.tauxcom,encaissement.numencais
				FROM encaissement ,branche,client,ordre_recu_compta
				WHERE  encaissement.codbranche = branche.codbranche
				AND encaissement.numenreg = ordre_recu_compta.numenreg
				AND ordre_recu_compta.action = 'enc'
				AND  encaissement.numcli = client.numcli AND client.codcom= '".$choisir."'
				AND encaissement.codbranche= '".$choisirbranche."'
				AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
				AND datexe  BETWEEN '".$datedebut."' and '".$datefin."' AND encaissement.codoper=4
				AND encaissement.numcli !='".$codclient."
				ORDER BY datexe";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_versements_societes_sans_date($choisirbranche, $choisir)
	{
		$sql = "SELECT encaissement.datexe,encaissement.numcli,client.nomcli,encaissement.mtpreleve,client.tauxcom,encaissement.numencais
		FROM encaissement ,branche,client,ordre_recu_compta
		WHERE encaissement.codbranche = branche.codbranche AND  encaissement.numcli = client.numcli AND client.codcom= '".$choisir."'
		AND encaissement.numenreg = ordre_recu_compta.numenreg
		AND ordre_recu_compta.action = 'enc'
		AND encaissement.codbranche= '".$choisirbranche."'
		AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
		 AND encaissement.codoper=4 ORDER BY client.nomcli";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_versements_societes_signe_2($choisirbranche, $choisir, $codclient)
	{
		$sql = "SELECT encaissement.datexe,encaissement.numcli,client.nomcli,encaissement.mtpreleve,client.tauxcom,encaissement.numencais
		FROM encaissement ,branche,client,ordre_recu_compta
		WHERE  encaissement.codbranche = branche.codbranche AND  encaissement.numcli = client.numcli
		AND encaissement.numenreg = ordre_recu_compta.numenreg
		AND ordre_recu_compta.action = 'enc'
		AND client.codcom= '".$choisir."' AND encaissement.codbranche= '".$choisirbranche."'
		AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
		AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
		AND encaissement.codoper=4
		AND encaissement.numcli='".$codclient."' ORDER BY datexe";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_versements_societes_signe_3($choisirbranche, $choisir, $codclient)
	{
		$sql = "SELECT encaissement.datexe,encaissement.numcli,client.nomcli,encaissement.mtpreleve,client.tauxcom,encaissement.numencais
		FROM encaissement ,branche,client,ordre_recu_compta
		WHERE  encaissement.codbranche = branche.codbranche
		AND encaissement.numenreg = ordre_recu_compta.numenreg
		AND ordre_recu_compta.action = 'enc'
		AND  encaissement.numcli = client.numcli AND client.codcom= '".$choisir."' AND encaissement.codbranche= '".$choisirbranche."'
		AND ((encaissement.comapport = 0) OR (encaissement.comapport = '') OR (encaissement.comapport IS NULL))
		AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
		AND encaissement.codoper=4
		and encaissement.numcli !='".$codclient."'
		ORDER BY datexe";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_commissions_syndicat_par_date($choisirbranche, $choisir, $datedebut, $datefin)
	{
		$sql = "SELECT encaissement.datexe,encaissement.matricule,adherent.nomassure,encaissement.codbanq,encaissement.mtpreleve,adherent.codprod,
		encaissement.numencais,encaissement.codoper,banque.libcourt,tbtraitement.designation,produit.mtprod,gestauxcom.mtforfait
		FROM  adherent,encaissement,branche,tbtraitement,produit,police,banque,gestauxcom
		WHERE encaissement.matricule = adherent.matricule AND encaissement.codbranche = branche.codbranche
		AND ((encaissement.comsyndic = 0) OR (encaissement.comsyndic = '') OR (encaissement.comsyndic IS NULL))
		AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
		AND encaissement.codbranche='".$choisirbranche."' AND adherent.polrempl=police.polrempl
		AND police.numcli='".$choisir."'  AND encaissement.datexe
		BETWEEN '".$datedebut."' and '".$datefin."'  AND (encaissement.codoper < 4)  AND encaissement.codbanq=banque.codbanq
		AND banque.codbanq=tbtraitement.codbanq AND encaissement.codetraite=tbtraitement.cdtrt AND police.numcli=gestauxcom.codcom
		AND  adherent.codprod=gestauxcom.codprod AND adherent.codprod=produit.codprod ORDER BY adherent.nomassure";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_commissions_syndicat_sans_date($choisirbranche, $choisir, $datedebut, $datefin)
	{
		$sql = "SELECT encaissement.datexe,encaissement.matricule,adherent.nomassure,encaissement.codbanq,encaissement.mtpreleve,adherent.codprod,
		encaissement.numencais,encaissement.codoper,banque.libcourt,tbtraitement.designation,produit.mtprod,gestauxcom.mtforfait
		FROM  adherent,encaissement,branche,tbtraitement,produit,police,banque,gestauxcom
		WHERE encaissement.matricule = adherent.matricule AND  encaissement.codbranche = branche.codbranche
		AND ((encaissement.comsyndic = 0) OR (encaissement.comsyndic = '') OR (encaissement.comsyndic IS NULL))
		AND ((encaissement.etatanul = 0) OR (encaissement.etatanul = '') OR (encaissement.etatanul IS NULL))
		AND encaissement.codbranche='".$choisirbranche."'
		AND adherent.polrempl=police.polrempl AND police.numcli='".$choisir."' AND encaissement.datexe  BETWEEN '".$datedebut."' and '".$datefin."'
		AND (encaissement.codoper < 4)  AND encaissement.codbanq=banque.codbanq  AND banque.codbanq=tbtraitement.codbanq
		AND encaissement.codetraite=tbtraitement.cdtrt AND police.numcli=gestauxcom.codcom AND
		adherent.codprod=gestauxcom.codprod AND adherent.codprod=produit.codprod ORDER BY adherent.nomassure";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function max_commission_valid()
	{
		$sql = "SELECT numcomvalid FROM commissionvalid ORDER BY numcomvalid DESC LIMIT 1";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function max_commission()
	{
		$sql = "SELECT numcommi FROM commission ORDER BY numcommi DESC  LIMIT 1";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function qte_boncommande($codcomde,$codtypbon)
	{
        $donnees = ['codcomde' => $codcomde, 'codtypbon' => $codtypbon];
		$sql = "SELECT * FROM detail_commande_bon
                WHERE codecmde = :codcomde
                AND codtypbon = :codtypbon";

        $result = DB::SELECT($sql,$donnees);
        return $result;
    }

	public function recherche_comissions_non_payes($commercial)
	{
		$donnees = ['paye' => 0, 'codcom' => $commercial];
		$sql = "SELECT * FROM commissionvalid, branche WHERE commissionvalid.paye = :paye AND commissionvalid.codcom = :codcom AND montcom > 0";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function recherche_operations_commissions()
	{
		$donnees = ['liboper' => '%commission%'];
		$sql = "SELECT * FROM operations WHERE liboper LIKE :liboper";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function dernier_numero_commission()
	{
		$sql = "SELECT numcompaie FROM paiecommission ORDER BY numcompaie DESC LIMIT 1";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function rechercher_bon_dans_decompt($numbon_recherche)
	{
		$donnees = ['numbon_recherche' => '%'.$numbon_recherche.'%'];
		$sql = "SELECT * FROM decompt WHERE numbon LIKE :numbon_recherche";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function rechrcher_facture_existante($codpresta_facture_existante, $suite_req)
	{
		$donnees = ['codpresta' => $codpresta_facture_existante];
		$sql = "SELECT * FROM recepsin, presta
				WHERE recepsin.codpresta = presta.codpresta
				AND recepsin.codpresta = :codpresta
				$suite_req ";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function donnees_regelement_recherche($numero_reglement)
	{
		$donnees = ['numero_reglement' => $numero_reglement];
		$sql = "SELECT * FROM recepsin, presta
				WHERE recepsin.codpresta = presta.codpresta
				AND recepsin.numregle = :numero_reglement";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function rechercher_bons_facture($suite_req)
	{
		$sql = "SELECT
					recepsin.numrecep AS numrecep, recepsin.numregle AS numregle, decompt.numbon AS numbon, decompt.matricule AS matricule, adherent.nomassure AS nomassure,
					client.nomcli AS nomcli, decompt.datsoin AS datsoin, decompt.montsoin AS montsoin, decompt.montremb AS montremb,
					decompt.montexcl AS montexcl, decompt.motif AS motif
				FROM recepsin, presta, decompt, client, adherent
				WHERE recepsin.codpresta = presta.codpresta
				AND recepsin.numrecep = decompt.numrecep
				AND recepsin.numcli = client.numcli
				AND decompt.matricule = adherent.matricule
				$suite_req
				ORDER BY recepsin.codpresta";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function liste_totale_des_bons_du_reglement($numregle, $suite_req)
	{
		$sql = "SELECT
					presta.nompresta AS nompresta, recepsin.numrecep AS numrecep, decompt.numbon AS numbon, decompt.matricule AS matricule, adherent.nomassure AS nomassure,
					client.nomcli AS nomcli, decompt.datsoin AS datsoin, decompt.montsoin AS montsoin, decompt.montremb AS montremb,
					decompt.montexcl AS montexcl, decompt.motif AS motif
				FROM recepsin, presta, decompt, client, adherent
				WHERE recepsin.codpresta = presta.codpresta
				AND recepsin.numrecep = decompt.numrecep
				AND recepsin.numcli = client.numcli
				AND decompt.matricule = adherent.matricule
				AND recepsin.numregle = '$numregle'
				$suite_req
				ORDER BY recepsin.codpresta";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_commande_encours($codecommande)
	{
        $group_data = ['codecmde' => $codecommande];
		$sql = "SELECT * FROM detail_commande_bon WHERE codecmde = :codecmde";
		$result = DB::SELECT($sql, $group_data);
        return $result;
	}

    public function maj_detail_commande($codecmde, $codtypbon,$qtelivree)
	{
		$group_data = array('codecmde' => $codecmde,'codtypbon' => $codtypbon);

		$sql = "SELECT * FROM detail_commande_bon WHERE codecmde = :codecmde AND codtypbon = :codtypbon";
		$result = DB::SELECT($sql, $group_data);

		$qte = $result;
		$qteInitiale = isset($qte[0]) ? (int)$qte[0]->qterestant : 0;
		$aLivrer = max(0, (int)$qtelivree);
		$qte_restant = max(0, $qteInitiale - $aLivrer);

		$sql = "UPDATE detail_commande_bon SET qterestant = $qte_restant WHERE codecmde = :codecmde AND codtypbon = :codtypbon";

		$result = DB::SELECT($sql, $group_data);

		return $qte_restant ;
	}

	public function maj_commandebon($codecmde,$date_livraison)
	{
		$group_data = array('date_livraison_totale' => $date_livraison,'codecmde' => $codecmde);

		$sql = "UPDATE commandebon SET etat = 1,date_livraison_totale = :date_livraison_totale  WHERE codecmde = :codecmde";

		$result = DB::SELECT($sql, $group_data);
	}

		public function get_familles_bordereau_a_editer($date_decochecarte = null)
	{
        $sql = "SELECT adherent.matricule, adherent.numfam, adherent.nomassure, adherent.aediter, adherent.dateheure_aediter, adherent.confort, police.numcli, client.nomcli AS client
				FROM adherent
				LEFT JOIN police ON police.polrempl = adherent.polrempl
				LEFT JOIN client ON client.numcli = police.numcli
				WHERE adherent.carte = 0
				AND adherent.aediter = 1
				AND (dateditioncarte IS NULL OR dateditioncarte = '')
				AND (dateremisecarte IS NULL OR dateremisecarte = '')
				AND (adherent.datret IS NULL OR adherent.datret = '')
				AND (adherent.datesuspend IS NULL OR adherent.datesuspend = '')
				AND (adherent.retire IS NULL OR adherent.retire = 0)
				AND (adherent.suspendu IS NULL OR adherent.suspendu = 0)
				ORDER BY numfam";

		return DB::select($sql);
	}

    public function get_infos_cartes_a_imprimer($critere_affichage,array $options = [])
	{
        switch ($critere_affichage) {
            case 'par_matricule':
                if (isset($options['matricule_debut']) && isset($options['matricule_fin'])) {
                $group_data = array('matricule_debut' => $options['matricule_debut'],'matricule_fin' => $options['matricule_fin']);
                }
                    $sql = "SELECT matricule,numfam,nomassure,datenais,adherent.datadh,libfiliation,police.polrempl,nomcli,client.codcomp
                            FROM adherent,client,police,filiation
                            WHERE police.polrempl=adherent.polrempl
                            AND police.numcli=client.numcli
                            AND adherent.codefiliation=filiation.codefiliation
                            AND adherent.matricule BETWEEN :matricule_debut AND :matricule_fin
                            AND carte=0
                            AND datret is NULL
                            AND dateditioncarte is NULL
                            ORDER BY numfam";

                    $result = DB::select($sql, $group_data);
                    return $result;

                break;
            case 'par_police':
                if (isset($options['police'])) {
                    $group_data = array('police' => $options['police']);
                    }
                        $sql = "SELECT matricule,numfam,nomassure,datenais,adherent.datadh,libfiliation,police.polrempl,nomcli,client.codcomp
                                FROM adherent,client,police,filiation
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.codefiliation=filiation.codefiliation
                                AND adherent.polrempl = :police
                                AND carte=0
                                AND datret is NULL
                                AND dateditioncarte is NULL
                                ORDER BY numfam";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;
            case 'par_produit':
                if (isset($options['produit'])) {
                    $group_data = array('produit' => $options['produit']);
                    }

                        $sql = "SELECT matricule,numfam,nomassure,datenais,adherent.datadh,libfiliation,police.polrempl,nomcli,client.codcomp
                                FROM adherent,client,police,filiation
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.codefiliation=filiation.codefiliation
                                AND adherent.codprod = :produit
                                AND carte=0
                                AND datret is NULL
                                AND dateditioncarte is NULL
                                ORDER BY numfam";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;
            case 'par_famille':
                if (isset($options['famille_debut']) && isset($options['famille_fin'])) {
                    $group_data = array('famille_debut' => $options['famille_debut'],'famille_fin' => $options['famille_fin']);
                    }
                        $sql = "SELECT matricule,numfam,nomassure,datenais,adherent.datadh,libfiliation,police.polrempl,nomcli,client.codcomp
                                FROM adherent,client,police,filiation
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.codefiliation=filiation.codefiliation
                                AND adherent.numfam BETWEEN :famille_debut and :famille_fin
                                AND carte=0
                                AND datret is NULL
                                AND dateditioncarte is NULL
                                ORDER BY numfam";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;
            case 'par_carte':
                if (isset($options['carte_debut']) && isset($options['carte_fin'])) {
                    $group_data = array('carte_debut' => $options['carte_debut'],'carte_fin' => $options['carte_fin']);
                    }

                        $sql = "SELECT matricule,numfam,nomassure,datenais,adherent.datadh,libfiliation,police.polrempl,nomcli,client.codcomp
                                FROM adherent,client,police,filiation
                                WHERE police.polrempl=adherent.polrempl
                                AND police.numcli=client.numcli
                                AND adherent.codefiliation=filiation.codefiliation
                                AND adherent.numcart BETWEEN :carte_debut and :carte_fin
                                AND carte=0
                                AND datret is NULL
                                AND dateditioncarte is NULL
                                ORDER BY numfam";

                        $result = DB::select($sql, $group_data);
                        return $result;
                break;

            default:
                return [] ;
            break;
        }
	}

	public function get_conso_detaillee($date_debut,$date_fin,$numfam,$typePrestation)
	{
        $group_data = array('date_debut' => $date_debut, 'date_fin' => $date_fin, 'numfam' => $numfam);

        switch ($typePrestation) {
            case 'consultation':
                    $sql = "SELECT left(bon.datebon,10) as datebon, bon.numbon,adherent.matricule,adherent.nomassure,bon.codgaran,bon.montant,bon.partsog,bon.codpresta,bon.codmed
                    FROM bon,adherent
                    WHERE bon.matricule=adherent.matricule
                    and bon.annule=0
                    and left(bon.datebon,10) BETWEEN :date_debut and :date_fin
                    and adherent.numfam= :numfam
                    ORDER BY adherent.matricule,datebon";
                break;
            case 'pharmacie':
                    $sql = "SELECT medicservis.Dateservi,medicservis.numbon,adherent.matricule,adherent.nomassure,presta.nompresta,medicservis.mtbon,medicservis.partsogemad
                    FROM medicservis,adherent,presta
                    WHERE medicservis.matricule=adherent.matricule
                    and medicservis.codpresta=presta.codpresta
                    and medicservis.Dateservi BETWEEN :date_debut and :date_fin
                    and adherent.numfam= :numfam
                    ORDER BY adherent.nomassure,medicservis.Dateservi";
                break;
            case 'biologie_imagerie':
                    $sql = "SELECT datebon, numbonanal,adherent.matricule,adherent.nomassure,montant_brut,part_sogemad,ticket_moderateur,codpresta,medtraitrant
                    FROM bondanalyse,adherent
                    WHERE bondanalyse.matricule=adherent.matricule
                    AND bondanalyse.annule=0
                    AND datebon BETWEEN :date_debut and :date_fin
                    AND adherent.numfam= :numfam
                    ORDER BY adherent.matricule,datebon";
                break;
            case 'admission':
                    $sql = "SELECT datepch, numpch,adherent.matricule,adherent.nomassure,codgaran,motifhosp,codpresta
                    FROM prischar,adherent
                    WHERE prischar.matricule=adherent.matricule
                    AND prischar.annule=0
                    AND datepch BETWEEN :date_debut and :date_fin
                    AND adherent.numfam= :numfam
                    AND prischar.natpch NOT IN (3,8)
                    ORDER BY adherent.matricule,datepch";
                break;
            case 'optique':
                    $sql = "SELECT datepch, numpch,adherent.matricule,adherent.nomassure,codgaran,motifhosp,codpresta
                    FROM prischar,adherent
                    WHERE prischar.matricule=adherent.matricule
                    AND prischar.annule=0
                    AND datepch BETWEEN :date_debut and :date_fin
                    AND adherent.numfam= :numfam
                    AND prischar.natpch=3
                    ORDER BY adherent.matricule,datepch";
                break;
            case 'soins_dentaire':
                    $sql = "SELECT datepch, numpch,adherent.matricule,adherent.nomassure,codgaran,motifhosp,codpresta
                    FROM prischar,adherent
                    WHERE prischar.matricule=adherent.matricule
                    AND prischar.annule=0
                    AND datepch BETWEEN :date_debut and :date_fin
                    AND adherent.numfam= :numfam
                    AND prischar.natpch=8
                    ORDER BY adherent.matricule,datepch";
                break;

            default:
                # code...
                break;
        }

        $result = DB::select($sql,$group_data);
        return $result;
	}

	public function recherche_des_produits_servis_sur_le_bon($numbon)
	{
		$donnees =['numbon' => $numbon];
		$sql =  "SELECT detailmedics.pr_code AS pr_code, prixuni, qteserv, pr_nom
				FROM detailmedics, pharmaprod
				WHERE detailmedics.pr_code = pharmaprod.pr_code
				AND detailmedics.numbon = :numbon";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function get_max_liasse($type)
	{
		$donnees =['type' => $type];
		$sql =  "SELECT max(numcot) as numcot FROM lotrangement WHERE codtyprang = :type";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function compte_plafond_pharm_att()
	{
		$donnees = ['traite' => '1'];
		$sql =  "SELECT COUNT(id) AS nbre FROM seuils_pharmacie WHERE traite != :traite OR traite IS NULL";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function assures_plafond_pharm_atteint()
	{
		$donnees = ['traite' => '1'];
        $sql =  "SELECT seuils_pharmacie.matricule AS matricule, adherent.nom AS nom_fam, adherent.prenoms AS prenoms, adherent.nomassure AS nom, montant_conso, ancien_plafond_mensuel, ancien_plafond_annuel, adherent.plafond_annuel_fam AS plafond_annuel_fam, libprod, tel
				FROM seuils_pharmacie, adherent, produit
				WHERE seuils_pharmacie.matricule = adherent.matricule
				AND adherent.codprod = produit.codprod
				AND ((traite != :traite) OR (traite IS NULL))";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function visualisation_conso_pharmacie_plafond_atteint($matricule)
	{
		$donnees = ['matricule' => $matricule, 'annee' => date('Y').'%'];
		$sql =  "SELECT *
				FROM medicservis, adherent, presta
				WHERE medicservis.matricule = adherent.matricule
				AND medicservis.codpresta = presta.codpresta
				AND medicservis.matricule = :matricule
				AND Dateservi LIKE :annee";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function produit_servis($numbon)
	{
		$donnees = ['numbon' => $numbon];
		$sql =  "SELECT prixuni, qteserv, pr_nom
		FROM detailmedics, pharmaprod
		WHERE detailmedics.pr_code = pharmaprod.pr_code
		AND detailmedics.numbon = :numbon";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function les_pathologies_declarees($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql =  "SELECT *
		FROM patho_declare, pathologie
		WHERE patho_declare.codpat = pathologie.codpat
		AND patho_declare.matricule = :matricule";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function societe_matricule($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql =  "SELECT client.numcli AS numcli, nomcli
		FROM adherent, police, client
		WHERE adherent.polrempl = police.polrempl
		AND police.numcli = client.numcli
		AND adherent.matricule = :matricule";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function historique_autorisation($matricule)
	{
		$donnees = ['matricule' => $matricule, 'annee' => date('Y').'%'];
		$sql =  "SELECT *
				FROM seuils_pharmacie
				WHERE matricule = :matricule
				AND date_traite like :annee";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function informations_factures_annul_validation($champ, $valeur)
	{
		$donnees = ['valeur' => $valeur];
		$sql =  "SELECT *
				FROM recepsin, reglement
				WHERE recepsin.numregle = reglement.numregle
				AND $champ = :valeur";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function les_mandates_du_prestataire($suite_req)
	{
		$sql =  "SELECT nomproc, cni, nompresta FROM procuration, presta
				WHERE procuration.codpresta = presta.codpresta
				$suite_req ";
		$result = DB::SELECT($sql);
        return $result;
	}

	public function selectionne_les_pathologies_assure($matricule)
	{
		$donnees = ['matricule' => $matricule];
		$sql =  "SELECT pathologie.codpat AS codpat, libelle FROM patho_declare, pathologie
				WHERE patho_declare.codpat = pathologie.codpat
				AND patho_declare.matricule = :matricule";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function requete_situation_prelevement_adherent($matricule, $datedebut, $datefin)
	{
		$donnees = [
					'matricule' => $matricule,
					'codoper' => 5,
					'datedebut' => $datedebut,
					'datefin' => $datefin
				   ];
		$sql =  "SELECT encaissement.matricule,MONTH(encaissement.datexe) AS mois,encaissement.mtpreleve,banque.libcourt,encaissement.datexe,
				encaissement.codbanq,encaissement.codetraite,tbtraitement.designation, nomassure, numfam
				FROM encaissement,tbtraitement,banque, adherent
				WHERE encaissement.codetraite=tbtraitement.cdtrt
				AND encaissement.codbanq=tbtraitement.codbanq
				AND encaissement.matricule=adherent.matricule
				AND encaissement.codbanq=banque.codbanq
				AND encaissement.matricule = :matricule
				AND encaissement.codoper <= :codoper
				AND encaissement.datexe BETWEEN :datedebut AND :datefin
				ORDER BY encaissement.codbanq, MONTH(encaissement.datexe)";
		$result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function get_utilisation_bon($numbon_1,$numbon_2)
	{
		$donnees = [
            'pattern_bon' => $this->bonNumeroPattern($numbon_1),
            'numero_debut' => extraire_numero_bon($numbon_1),
            'numero_fin' => extraire_numero_bon($numbon_2),
        ];
        $numeroBonSql = $this->bonNumeroExpression('numbon');
		$sql = "SELECT * FROM bon
                WHERE TRIM(numbon) REGEXP :pattern_bon
                AND $numeroBonSql BETWEEN :numero_debut AND :numero_fin
                AND numbon NOT LIKE '%P'";

        $result = DB::select($sql,$donnees);

        if(empty($result[0])){
            $sql = "SELECT * FROM medicservis
                    WHERE TRIM(numbon) REGEXP :pattern_bon
                    AND $numeroBonSql BETWEEN :numero_debut AND :numero_fin
                    AND numbon NOT LIKE '%PA'";
            $result = DB::select($sql,$donnees);
        }

        return $result;
	}

	public function recherche_nompresta_numcheq($num_cheque, $codbanq)
	{
		$donnees = ['numcheq' => $num_cheque, 'codbanq' => $codbanq];
		$sql =  "SELECT nompresta
				FROM reglement, recepsin, presta
				WHERE reglement.numregle = recepsin.numregle
				AND recepsin.codpresta = presta.codpresta
				AND reglement.numcheq = :numcheq
                AND reglement.codbanq = :codbanq";
		$result = DB::SELECT($sql, $donnees);
        return $result[0]->nompresta ?? '';
	}

	public function donnees_facturation_mensuelle($prestataire, $periode)
	{
		$donnees = [
					'codpresta' => $prestataire,
					'datcrea' => $periode.'%'
				   ];
		$sql = "SELECT DISTINCT(numregle) AS numregle
				FROM recepsin
				WHERE codpresta = :codpresta
				and datcrea LIKE :datcrea
				and typfact = 4";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function un_matricule_confort_adherent($numfam)
	{
		$donnees = ['numfam' => $numfam];
		$sql = "SELECT *
				FROM adherent
				WHERE numfam = :numfam
				and confort = 1
				and codefiliation = 1";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_les_garanties_de_ce_type($type_garantie)
	{
		$donnees = ['type_garantie' => '%'.$type_garantie.'%'];
		$sql = "SELECT *
				FROM garantie
				WHERE codtypgar LIKE :type_garantie";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function les_prestataires_a_tarifer($suite_requete_presta)
	{
		$sql = "SELECT codpresta, nompresta FROM presta $suite_requete_presta ";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function getTarifProduitIdem(string $my_tarifpresta, string $codegaran, string $prestataire, string $niveau_produit)
    {
        $donnees = ['codgaran' => $codegaran,'codpresta' => $prestataire,'numniv' => $niveau_produit];

        $sql = "SELECT mtjour,mtnjnf,mtprof,forfait
                FROM $my_tarifpresta
                WHERE codprod IN (SELECT codprod FROM produit WHERE numniv = :numniv)
                AND codpresta = :codpresta
                AND codgaran = :codgaran
                LIMIT 1" ;

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

	public function infos_affections_liees($medicament)
	{
		$donnees = ['medicament' => $medicament];
		$sql = "SELECT pathologie.codpat AS codpat
				FROM patho_soigne, pathologie
				WHERE patho_soigne.codpat = pathologie.codpat
				AND patho_soigne.pr_code = :medicament";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_prestataires_localite($ville)
	{
		$donnees = ['ville' => $ville.'%'];
		$sql = "SELECT * FROM presta WHERE idville = :ville";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function details_factures_sinistre($numrecep)
	{
		$donnees = ['numrecep' => $numrecep];
		$sql = "SELECT * FROM decompt WHERE numrecep = :numrecep ORDER BY numbon";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function infos_bordereau_paie($numregle)
	{
		$donnees = ['numregle' => $numregle];
		$sql = "SELECT SUM(montpaye) AS montpaye, numregle, codpresta
				FROM recepsin WHERE numregle = :numregle
				AND valide = 1
				GROUP BY numregle, codpresta";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_donnees_bordereau_paie_login($login, $suite_req)
	{
		$donnees = ['login' => $login];
		$sql = "SELECT SUM(montpaye) AS montpaye, tmpbordereau.codpresta AS codpresta, presta.nompresta AS nompresta
				FROM tmpbordereau, presta
				WHERE tmpbordereau.codpresta = presta.codpresta
				AND tmpbordereau.login = :login
				$suite_req
				GROUP BY codpresta, nompresta
				ORDER BY montpaye DESC";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_donnees_details_bordereau_paie_login($login, $suite_req)
	{
		$donnees = ['login' => $login];
		$sql = "SELECT numregle, montpaye, tmpbordereau.codpresta AS codpresta, presta.nompresta AS nompresta
				FROM tmpbordereau, presta
				WHERE tmpbordereau.codpresta = presta.codpresta
				AND tmpbordereau.login = :login
				$suite_req
				ORDER BY codpresta";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function recherche_donnees_transfere_bordereau_paie($suite_req)
	{
		$sql = "SELECT tmpbordereau.codpresta AS codpresta, tmpbordereau.numregle AS numregle
				FROM tmpbordereau, presta
				WHERE tmpbordereau.codpresta = presta.codpresta
				$suite_req
				ORDER BY codpresta";
		$result = DB::SELECT($sql);
		return $result;
	}
    
	public function cheque_global($date_debut, $date_fin, $suite_req, $suite_req_pharmacie_clinique)
	{
		$group_data = ['date_debut' => $date_debut, 'date_fin' => $date_fin];
		$sql = "SELECT SUM(montpaye) as montpaye
				FROM recepsin, reglement
				WHERE recepsin.numregle = reglement.numregle
				$suite_req
				$suite_req_pharmacie_clinique
				AND reglement.datecheq BETWEEN :date_debut AND :date_fin";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function get_liste_globale_assure($compagnie, $client,$population)
	{
	    DB::statement("SET SESSION wait_timeout=300");
        DB::statement("SET SESSION interactive_timeout=300");
        $query = DB::table('adherent as a')
        ->select([
            'a.matricule',
            'a.numfam',
            'a.nomassure',
            'a.datenais',
            'a.datecrea',
            'a.datadh',
            'a.datret',
            'f.libfiliation',
            'a.codprod',
            'a.polrempl',
        ])
        ->join('filiation as f', 'f.codefiliation', '=', 'a.codefiliation')
        ->join('police as p', 'p.polrempl', '=', 'a.polrempl')
        ->join('client as c', 'c.numcli', '=', 'p.numcli')
        ->whereNull('a.datret')
        ->where('c.codcomp', $compagnie)
        ->where('c.numcli', $client)
        ->orderBy('a.numfam')
        ->orderBy('a.matricule');

    if ($population == 0) {
        $query->where('a.codefiliation', 1);
    }


    $results = collect();

    $query->chunk(200, function ($adherents) use (&$results) {
        $results = $results->merge($adherents);
    });

    return $results;
	}


	public function get_population($client)
	{
		$sql = "SELECT  count(adherent.matricule) as nombre FROM adherent
                        WHERE datret IS NULL
                        AND LEFT(adherent.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli AND client.numcli='$client')";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_consommation_population($client)
	{
		$sql = "SELECT sum(montremb) as somme FROM adherent,decompt
                        WHERE adherent.matricule= decompt.matricule
                        AND datret IS NULL
                        AND LEFT(adherent.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli AND
                        client.numcli='$client')";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_population_par_tranche($client,$date1,$date2)
	{
		$sql = "SELECT  count(adherent.matricule) as nombre FROM adherent
						WHERE  datret IS NULL
						AND LEFT(adherent.matricule, 4) in
						(SELECT polrempl FROM police,client
						WHERE police.numcli = client.numcli AND client.numcli='$client' )
						AND datenais BETWEEN '$date2' AND '$date1' ";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_conso_population_par_tranche($client,$date1,$date2,$datedebut,$datefin)
	{
		$sql = "SELECT count(adherent.matricule) as nombre, sum(montremb) as somme FROM adherent,decompt
						WHERE adherent.matricule= decompt.matricule
						AND LEFT(adherent.matricule, 4) in
						(SELECT polrempl FROM police,client
						WHERE police.numcli = client.numcli
						AND client.numcli='$client' )
						AND datenais BETWEEN '$date2' AND '$date1'
						AND datcrea BETWEEN '$datedebut' AND '$datefin'";
		$result = DB::SELECT($sql);
        return $result;
	}

     public function get_etat_statistiques_3($codcomp,$datedebut,$datefin, array $options = [])
	{
        // COMPAGNIE
        if(isset($options['codcomp'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND decompt.codgaran =:codgaran
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta =:codpresta
                        AND decompt.codgaran =:codgaran
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND decompt.codgaran =:codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND decompt.codgaran =:codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp =:codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
            ORDER BY codtypgar";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND decompt.codgaran =:codgaran
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND decompt.codgaran =:codgaran
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND codtypgar=:codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND decompt.codgaran =:codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND decompt.codgaran =:codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['codcomp' => $codcomp,'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  garantie.codgaran= decompt.codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND decompt.codgaran = :codgaran
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt,adherent,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND codpresta = :codpresta
                                                AND decompt.codgaran = :codgaran
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt,adherent ,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND codpresta = :codpresta
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND decompt.codgaran = :codgaran
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND codpresta = :codpresta
                                                AND decompt.codgaran = :codgaran
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
            ORDER BY codtypgar";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND decompt.codgaran = :codgaran
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND decompt.codgaran = :codgaran
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND codtypgar= :codtypgar
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND decompt.codgaran = :codgaran
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                                                FROM decompt ,adherent ,garantie
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND decompt.codgaran = :codgaran
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  garantie.codgaran= decompt.codgaran
                                                AND detailpath.numbon =decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['numfam' => $options['numfam'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numfam= :numfam
                        AND  garantie.codgaran= decompt.codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND decompt.codgaran = :codgaran
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND decompt.codgaran = :codgaran
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND decompt.codgaran = :codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND decompt.codgaran = :codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
            ORDER BY codtypgar";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['client' => $options['client'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt,adherent,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND codpresta = :codpresta
                        AND LEFT(decompt.matricule, 4) IN
                        (SELECT polrempl FROM police WHERE numcli IN
                        (SELECT numcli FROM client))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND decompt.codgaran = :codgaran
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND decompt.codgaran = :codgaran
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND codtypgar= :codtypgar
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND decompt.codgaran = :codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY codtypgar";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND decompt.codgaran = :codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND detailpath.numbon =decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['client' => $options['client'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,decompt.matricule,nomassure,montremb,decompt.codgaran,codtypgar,id
                        FROM decompt ,adherent ,garantie
                        WHERE  adherent.matricule= decompt.matricule
                        AND  numcli= :client
                        AND  garantie.codgaran= decompt.codgaran
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ))
                        AND decompt.datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY codtypgar";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

	}

    public function get_sinistres_par_client(array $options = [],$datedebut,$datefin)
	{
        if(isset($options['client'])) {

            $group_data = ['client' => $options['client'],'date_debut' => $datedebut,'date_fin' => $datefin];

		    $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montremb) as montremb,left(datsoin,7) as datsoin
				FROM decompt,client ,police
				WHERE police.numcli=client.numcli
				AND police.polrempl=LEFT(decompt.matricule, 4)
				AND client.numcli= :client
				AND datsoin BETWEEN :date_debut AND :date_fin
				group by client.numcli,left(datsoin,7)
				order by client.numcli,left(datsoin,7) ASC";

            $result = DB::SELECT($sql, $group_data);

        }else{

            $group_data = ['date_debut' => $datedebut,'date_fin' => $datefin];

		    $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montremb) as montremb,left(datsoin,7) as datsoin
					FROM decompt,client ,police
					WHERE police.numcli=client.numcli
					AND police.polrempl=LEFT(decompt.matricule, 4)
					and datsoin BETWEEN :date_debut AND :date_fin
					group by client.numcli,left(datsoin,7)
					order by client.numcli,left(datsoin,7) ASC";

            $result = DB::SELECT($sql, $group_data);
        }

        return $result;
	}

	public function get_sinistres_par_client_2(array $options = [],$datedebut,$datefin, $ANDcodetraite,$ANDtypeprel)
	{
        $result = [];

        if(isset($options['client'])) {

            $group_data = ['client' => $options['client'],'date_debut' => $datedebut,'date_fin' => $datefin];

		    $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(mtpreleve) as mtpreleve,datexe
								FROM encaissement,client
								WHERE encaissement.numcli=client.numcli
								AND client.numcli= :client
								and datexe BETWEEN :date_debut AND :date_fin
								".$ANDcodetraite."
								".$ANDtypeprel."
								and portefeuil=1
								AND etatanul = '0'
								AND codoper <=4
								group by  datexe,encaissement.numcli
								order by encaissement.numcli,datexe ASC";

            $result = DB::SELECT($sql, $group_data);

        }

        return $result;
	}

    public function get_cotisations_par_client(array $options = [],$datedebut,$datefin)
	{
        if(isset($options['client'])) {

            $group_data = ['client' => $options['client'],'date_debut' => $datedebut,'date_fin' => $datefin];

            if(isset($options['pub'])) {

                if($options['pub'] == 1){

                    $ANDcodetraite= $options['ANDcodetraite'];
                    $ANDtypeprel= $options['ANDtypeprel'];

                    $group_data = ['client' => $options['client'],'date_debut' => $datedebut,'date_fin' => $datefin];

                   $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(mtpreleve) as mtpreleve,datexe
                    FROM encaissement,client
                    WHERE encaissement.numcli=client.numcli
                    AND client.numcli= :client
                    and datexe BETWEEN :date_debut AND :date_fin
                    ".$ANDcodetraite."
                    ".$ANDtypeprel."
                    and portefeuil=1
                    AND etatanul = '0'
                    AND codoper <=4
                    group by  datexe,encaissement.numcli
                    order by encaissement.numcli,datexe ASC";
                    $result = DB::SELECT($sql, $group_data);
                }

            }else{

                $ANDtypeprel= $options['ANDtypeprel'];

                $group_data = ['client' => $options['client'],'date_debut' => $datedebut,'date_fin' => $datefin];

                $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(mtpreleve) as mtpreleve,datexe
                    FROM encaissement,client
                    WHERE encaissement.numcli=client.numcli
                    AND client.numcli= :client
                    and datexe BETWEEN :date_debut AND :date_fin
                    ".$ANDtypeprel."
                    and portefeuil=1
                    AND etatanul = '0'
                    AND codoper <=4
                    group by  datexe,encaissement.numcli
                    order by encaissement.numcli,datexe ASC";

                $result = DB::SELECT($sql, $group_data);
            }
        }else{

		    $sql = "SELECT numcli,pub FROM client order by nomcli";

            $result = DB::SELECT($sql);
        }


        return $result;
	}

    public function get_reception_par_client(array $options = [],$periodDeb2,$periodFin2)
	{

            if(isset($options['client'])) {

                if(isset($options['AndCodpresta'])){

                    $AndCodpresta= $options['AndCodpresta'];

                    $group_data = ['client' => $options['client'],'periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                   $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso
                           FROM recepsin,client,presta
                           WHERE recepsin.numcli=client.numcli
                           AND recepsin.codpresta=presta.codpresta
                           AND client.numcli= :client
                           ".$AndCodpresta."
                            AND periodconso BETWEEN :periodDeb2 AND :periodFin2
                            group by recepsin.numcli,periodconso
                            order by recepsin.numcli,periodconso ASC";
                    $result = DB::SELECT($sql, $group_data);
                }else{
                    $group_data = ['client' => $options['client'],'periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                   $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso
                           FROM recepsin,client,presta
                           WHERE recepsin.numcli=client.numcli
                           AND recepsin.codpresta=presta.codpresta
                           AND client.numcli= :client
                           AND periodconso BETWEEN :periodDeb2 AND :periodFin2
                            group by recepsin.numcli,periodconso
                            order by recepsin.numcli,periodconso ASC";
                    $result = DB::SELECT($sql, $group_data);
                }

            }else{

                if(isset($options['AndCodpresta'])){

                    $AndCodpresta= $options['AndCodpresta'];

                    $group_data = ['periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                   $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso
                            FROM recepsin,client,presta
                            WHERE recepsin.numcli=client.numcli
                            AND recepsin.codpresta=presta.codpresta
                            ".$AndCodpresta."
                            and periodconso BETWEEN :periodDeb2 AND :periodFin2
                            group by recepsin.numcli,periodconso
                            order by recepsin.numcli,periodconso ASC";
                    $result = DB::SELECT($sql, $group_data);
                }else{
                    $group_data = ['periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                   $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso
                            FROM recepsin,client,presta
                            WHERE recepsin.numcli=client.numcli
                            AND recepsin.codpresta=presta.codpresta
                            AND periodconso BETWEEN :periodDeb2 AND :periodFin2
                            group by recepsin.numcli,periodconso
                            order by recepsin.numcli,periodconso ASC";
                    $result = DB::SELECT($sql, $group_data);
                }
            }

        return $result;
	}

    public function get_all_population_par_tranche($codcomp)
	{
		$sql = "SELECT count(adherent.matricule) as nombre FROM adherent
                            WHERE datret IS NULL
                            AND LEFT(adherent.matricule, 4) in
                            (SELECT polrempl FROM police,client
                            WHERE police.numcli = client.numcli AND client.codcomp='$codcomp')";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_all_conso_population_par_tranche($codcomp,$datedebut,$datefin)
	{
		$sql = "SELECT sum(montremb) as montant FROM adherent,decompt
                            WHERE adherent.matricule= decompt.matricule
                            AND datret IS NULL
                            AND LEFT(adherent.matricule, 4) in
                            (SELECT polrempl FROM police,client
                            WHERE police.numcli = client.numcli AND
                            client.codcomp='$codcomp')
                            AND datcrea BETWEEN '$datedebut' AND '$datefin'";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_nbre_total_population_par_tranche($codcomp,$date2,$date1)
	{
		$sql = "SELECT  count(adherent.matricule) as nbre FROM adherent
                            WHERE  datret IS NULL
                            AND LEFT(adherent.matricule, 4) in
                            (SELECT polrempl FROM police,client
                            WHERE police.numcli = client.numcli AND client.codcomp='$codcomp' )
                            AND datenais BETWEEN '$date2' AND '$date1'";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_nbre_population_par_tranche($codcomp,$date2,$date1,$datedebut,$datefin)
	{
		$sql = "SELECT count(adherent.matricule) as nbre, sum(montremb) as montant FROM adherent,decompt
                            WHERE adherent.matricule= decompt.matricule
                            AND LEFT(adherent.matricule, 4) in
                            (SELECT polrempl FROM police,client
                            WHERE police.numcli = client.numcli
                            AND client.codcomp='$codcomp' )
                            AND datenais BETWEEN '$date2' AND '$date1'
                            AND datcrea BETWEEN '$datedebut' AND '$datefin'";
		$result = DB::SELECT($sql);
        return $result;
	}

    public function get_etat_statistiques_5($codcomp,$datedebut,$datefin, array $options = [])
	{
        // COMPAGNIE
        if(isset($options['codcomp'])){
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                        AND  LEFT(decompt .matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt ,adherent,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND recepsin.codpresta = :codpresta
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                        AND  LEFT(decompt .matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        AND recepsin.numrecep = decompt.numrecep
                        ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codtypgar= :codtypgar)
                        AND  LEFT(decompt .matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND recepsin.codpresta = :codpresta
                        AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        AND recepsin.numrecep = decompt.numrecep
                        ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent,detailpath,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND recepsin.codpresta = :codpresta
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codgaran = :codgaran)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        AND recepsin.numrecep = decompt.numrecep
                      ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND recepsin.codpresta = :codpresta
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codgaran = :codgaran)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        AND recepsin.numrecep = decompt.numrecep
                        ORDER BY numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt ,adherent , detailpath,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND recepsin.codpresta = :codpresta
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        AND recepsin.numrecep = decompt.numrecep
                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt ,adherent,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND recepsin.codpresta = :codpresta
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        AND recepsin.numrecep = decompt.numrecep
                        ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt ,adherent , detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                        AND  LEFT(decompt .matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                       ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent
                        WHERE  adherent.matricule = decompt.matricule
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent,detailpath
                        WHERE  adherent.matricule = decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codgaran in (SELECT codgaran
                        FROM garantie WHERE codtypgar= :codtypgar)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                        ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                        FROM decompt,adherent
                        WHERE  adherent.matricule= decompt.matricule
                        AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp = :codcomp))
                        AND datsoin BETWEEN :date_debut AND :date_fin
                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt,adherent, detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['codcomp' => $codcomp,'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT TB1.*,adherent.`nomassure` AS assure FROM adherent, (SELECT nomassure AS beneficiaire,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  LEFT(decompt .matricule, 4) IN
                                                (SELECT polrempl FROM police WHERE numcli IN
                                                (SELECT numcli FROM `client` WHERE codcomp = :codcomp))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam ) AS TB1
                                                WHERE LEFT( adherent.`matricule`,13)= LEFT( TB1.matricule,13) AND adherent.`numembr`=1";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :datefin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
								FROM decompt ,adherent,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
								AND datsoin BETWEEN :date_debut AND :date_fin
								AND recepsin.numrecep = decompt.numrecep
								ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :datefin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
								FROM decompt ,adherent , detailpath,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon = decompt.numbon
								AND detailpath.codpat = :codpat
								AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt .matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
								AND datsoin BETWEEN :date_debut AND :date_fin
								AND recepsin.numrecep = decompt.numrecep
								ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
								FROM decompt,adherent,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt .matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client))
								AND datsoin BETWEEN :date_debut AND :date_fin
								AND recepsin.numrecep = decompt.numrecep
								ORDER BY numfam";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client ))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($codcomp)) {
                $group_data = ['numfam' => $options['numfam'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  numfam= :numfam
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police WHERE numcli in
                                                (SELECT numcli FROM client))
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent ,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client')
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :datedebut AND :datefin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent ,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['client' => $options['client'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent ,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND recepsin.codpresta = :codpresta
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('client' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND codgaran in (SELECT codgaran
                                                FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($options['client'])) {

                $group_data = ['client' => $options['client'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND datsoin BETWEEN :date_debut AND :date_fin
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

	}

    public function get_etat_statistiques_6($codcomp,$datedebut,$datefin,$TableRecepsin, $TableGarantie,$JoinRecepsinDecompt, $JoinGarantieDecompt, $AndCodpresta, $AndCodTypGar, array $options = [])
	{

        if(isset($options['numfam'])) {

            $numfam = $options['numfam'] ;

                $sql = "SELECT concat(adherent.matricule,'--',nomassure) AS 'adherant',tb1.*
                    FROM adherent, (SELECT concat(adherent.matricule,'--',nomassure)
                    adherent.codprod,libprod,sum(montremb) as montant,adherent.numfam
                    FROM decompt ,adherent , produit ".$TableRecepsin."".$TableGarantie."
                    WHERE  adherent.matricule= decompt.matricule
                    AND adherent.codprod = produit.codprod
                    ".$JoinRecepsinDecompt."
                    ".$JoinGarantieDecompt."
                    ".$AndCodpresta."
                    ".$AndCodTypGar."
                    AND numfam='$numfam'
                    AND decompt.datsoin BETWEEN '$datedebut' AND '$datefin'
                    group by numfam) AS tb1
                    WHERE adherent.numfam= tb1.numfam AND adherent.codefiliation=1
                    ORDER BY adherent.codprod,numfam,adherent.matricule";
                        $result = DB::SELECT($sql);
                        return $result;


        }

        if(isset($options['client'])) {

            $numcli = $options['client'];

            echo $sql = "SELECT concat(adherent.matricule,'--',nomassure) AS 'adherant',tb1.*
                    FROM adherent, (SELECT concat(adherent.matricule,'--',nomassure),
                    adherent.codprod,libprod,sum(montremb) as montant,adherent.numfam
                    FROM decompt ,adherent , produit ".$TableRecepsin."".$TableGarantie."
                    WHERE  adherent.matricule= decompt.matricule
                    AND adherent.codprod = produit.codprod
                    ".$JoinRecepsinDecompt."
                    ".$JoinGarantieDecompt."
                    ".$AndCodpresta."
                    ".$AndCodTypGar."
                    AND  LEFT(decompt.matricule, 4) in
                    (SELECT polrempl FROM police,client
                    WHERE police.numcli = client.numcli AND client.numcli=$numcli)
                    AND decompt.datsoin BETWEEN '$datedebut' AND '$datefin'
                    group by numfam) AS tb1
                    WHERE adherent.numfam= tb1.numfam AND adherent.codefiliation=1
                    ORDER BY adherent.codprod,numfam,adherent.matricule";

            $result = DB::SELECT($sql);

            return $result;


        }

        if(isset($options['compagnie'])) {

            $codcomp = $options['compagnie'];

            $sql = "SELECT concat(adherent.matricule,'--',nomassure) AS 'adherant',tb1.*
                        FROM adherent, (SELECT concat(adherent.matricule,'--',nomassure),
                        adherent.codprod,libprod,sum(montremb) as montant,adherent.numfam
                        FROM decompt ,adherent , produit ".$TableRecepsin."".$TableGarantie."
                        WHERE  adherent.matricule= decompt.matricule
                        AND adherent.codprod = produit.codprod
                        ".$JoinRecepsinDecompt."
                        ".$JoinGarantieDecompt."
                        ".$AndCodpresta."
                        ".$AndCodTypGar."
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli AND client.codcomp='$codcomp')
                        AND decompt.datsoin BETWEEN '$datedebut' AND '$datefin'
                        group by numfam) AS tb1

                        WHERE adherent.numfam= tb1.numfam AND adherent.codefiliation=1
                        ORDER BY adherent.codprod,numfam,adherent.matricule";
                    $result = DB::SELECT($sql);
                    return $result;
        }
    }

	public function infos_banque_adherent($matricule)
	{
		$group_data = ['matricule' => $matricule];
		$sql = "SELECT prebanc, libcourt
					FROM adherent
					INNER JOIN banque ON adherent.codbanq = banque.codbanq
					WHERE adherent.matricule = :matricule";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function recherche_infos_recu_groupe_caisse($numenreg)
	{
		$group_data = ['numenreg' => '%'.$numenreg.'%'];
		$sql = "SELECT montant, libelle FROM recu_comptabilite
				WHERE numenreg LIKE :numenreg";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function niveau_du_produit_de_ce_matricule($matricule)
	{
		$group_data = ['matricule' => $matricule];
		$sql = "SELECT produit.numniv AS numniv, produit.codprod AS codprod, produit.libprod AS libprod
				FROM adherent, produit
				WHERE adherent.codprod = produit.codprod
				AND adherent.matricule = :matricule";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function produit_du_meme_niveau($niveau)
	{
		$group_data = ['niveau' => $niveau];
		$sql = "SELECT codprod, libprod, nomcli, numniv
				FROM produit, client
				WHERE produit.numcli = client.numcli
				AND produit.numniv = :niveau";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function verif_existance_tarif($table, $codprod)
	{
		$sql = "SELECT COUNT(codprod) AS nbre_tarif FROM $table WHERE codprod = '$codprod'";
		$result = DB::SELECT($sql);
		return $result[0]->nbre_tarif;
	}

	public function insert_select_tarif_client($table, $codprod, $codprod_new)
	{
		$sql = "INSERT INTO $table (codpresta, codgaran, codcomp, mtjour, forfait, mtnjnf, mtprof, codprod)
				SELECT codpresta, codgaran, codcomp, mtjour, forfait, mtnjnf, mtprof, '$codprod_new'
				FROM $table
				WHERE codprod = '$codprod'";
		$result = DB::SELECT($sql);
	}

	public function execute_cette_requete($requete)
	{
		$result = DB::SELECT($requete);
	}

	public function recherche_les_tarifs_du_prestataire($table, $codpresta)
	{
		$group_data = ['codpresta' => $codpresta];
		$sql = "SELECT DISTINCT(garantie.codgaran) AS codgaran, libgaran, mtjour
				FROM $table, garantie
				WHERE $table.codgaran = garantie.codgaran
				AND $table.codpresta = :codpresta";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function reseau_de_soins($niveau)
	{
		$group_data = ['niveau' => $niveau, 'codecateg' => 15];
		$sql = "SELECT codpresta, nompresta, commune.nomcommune AS commune, tel, sitgeo, presta.codecateg AS codecateg, libcateg
				FROM presta, categpresta, commune
				WHERE presta.codecateg = categpresta.codecateg
				AND presta.idcommune = commune.idcommune
				AND presta.numniv <= :niveau
				AND presta.codecateg != :codecateg
				ORDER BY commune.nomcommune, presta.codecateg";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function reseau_dedie($codprod)
	{
		$group_data = ['codprod' => $codprod, 'codecateg' => 15];
		$sql = "SELECT presta.*, libcateg
				FROM reseaudedie1, presta, categpresta, commune
				WHERE reseaudedie1.codpresta = presta.codpresta
				AND presta.idcommune = commune.idcommune
				AND presta.codecateg = categpresta.codecateg
				AND reseaudedie1.codprod = :codprod
				AND presta.codecateg != :codecateg
				ORDER BY commune.nomcommune, presta.codecateg";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	//public function factures_a_acrchiver($date_creation)
	//{
	//	$group_data = ['date_remise' => $date_creation, 'remise' => 1];
	//	$sql = "SELECT reglement.numregle AS numregle, reglement.numcheq AS numcheq, libcourt, datecheq, dateremise,  montregle, rangement, numero_rangement
	//			FROM reglement, banque
	//			WHERE reglement.codbanq = banque.codbanq
	//			AND reglement.dateremise = :date_remise
	//			AND remise = :remise
	//			ORDER BY numcheq";
	//	$result = DB::SELECT($sql, $group_data);
	//	return $result;
	//}


    public function factures_a_archiver_periode_presta($date_debut, $date_fin, $prestataire = null)
    {
        $group_data = [
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'remise' => 1
        ];
    $sql = "SELECT reglement.numregle AS numregle, presta.nompresta AS nompresta, reglement.numcheq AS numcheq, libcourt, datecheq, dateremise, montregle, rangement, numero_rangement\n                FROM reglement\n                INNER JOIN banque ON reglement.codbanq = banque.codbanq\n                LEFT JOIN recepsin ON recepsin.numregle = reglement.numregle\n                LEFT JOIN presta ON recepsin.codpresta = presta.codpresta\n                WHERE reglement.dateremise >= :date_debut\n                AND reglement.dateremise <= :date_fin\n                AND remise = :remise";
        if (!empty($prestataire)) {
            $sql .= " AND recepsin.codpresta = :prestataire";
            $group_data['prestataire'] = $prestataire;
        }
        $sql .= " ORDER BY numcheq";
        $result = DB::SELECT($sql, $group_data);
        return $result;
    }
    /**
     * Retourne la liste des prestataires (id, nom)
     */
    public function getPrestataires()
    {
        // Adapter le nom de la table et des champs selon votre base
        $sql = "SELECT codpresta AS id, nompresta AS nom FROM presta ORDER BY nompresta";
        return DB::SELECT($sql);
    }

	public function recherche_salle_archive($mode, $cle)
	{
		if($mode == 'numcheq')
		{
			$group_data = ['numcheq' => $cle, 'rangement' => 1];
			$sql = "SELECT reglement.numcheq AS numcheq, archive_sallearchiv.nomsal AS nomsal, archive_casier.libelle AS casier, archive_epis.libelle AS epi,
							archive_rangement_en_salle.rayon AS rayon, archive_travees.libelle AS travee, banque.libcourt AS libcourt
					FROM reglement, archive_rangement_en_salle, archive_sallearchiv, archive_casier, archive_epis, archive_travees, banque
					WHERE reglement.numero_rangement = archive_rangement_en_salle.id
					AND archive_rangement_en_salle.salle = archive_sallearchiv.numsal
					AND archive_rangement_en_salle.casier = archive_casier.id
					AND archive_rangement_en_salle.epi = archive_epis.id
					AND archive_rangement_en_salle.travee = archive_travees.id
					AND reglement.codbanq = banque.codbanq
					AND reglement.numcheq = :numcheq
					AND reglement.rangement  = :rangement
					LIMIT 1";
		}

		if($mode == 'date_remise')
		{
			$group_data = ['date_remise' => $cle, 'rangement' => 1];
			$sql = "SELECT reglement.numcheq AS numcheq, archive_sallearchiv.nomsal AS nomsal, archive_casier.libelle AS casier, archive_epis.libelle AS epi,
							archive_rangement_en_salle.rayon AS rayon, archive_travees.libelle AS travee
					FROM reglement, archive_rangement_en_salle, archive_sallearchiv, archive_casier, archive_epis, archive_travees
					WHERE reglement.numero_rangement = archive_rangement_en_salle.id
					AND archive_rangement_en_salle.salle = archive_sallearchiv.numsal
					AND archive_rangement_en_salle.casier = archive_casier.id
					AND archive_rangement_en_salle.epi = archive_epis.id
					AND archive_rangement_en_salle.travee = archive_travees.id
					AND reglement.dateremise = :date_remise
					AND reglement.rangement  = :rangement
					LIMIT 1";
		}

		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function infos_archives_epi()
	{
		$sql = "SELECT *
				FROM archive_epis, archive_sallearchiv
				WHERE archive_epis.salle = archive_sallearchiv.numsal";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function infos_archive_travees()
	{
		$sql = "SELECT archive_travees.*, archive_travees.epi AS epi_id, archive_epis.libelle AS epi, archive_sallearchiv.nomsal as salle
				FROM archive_travees, archive_epis, archive_sallearchiv
				WHERE archive_travees.epi = archive_epis.id
				AND archive_epis.salle = archive_sallearchiv.numsal";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function infos_archive_casier()
	{
		$sql = "SELECT archive_casier.*, archive_casier.travee AS travee_id, archive_epis.libelle AS epi, archive_sallearchiv.nomsal as salle, archive_travees.libelle as travees
				FROM archive_casier, archive_travees, archive_epis, archive_sallearchiv
				WHERE archive_casier.travee = archive_travees.id
				AND archive_travees.epi = archive_epis.id
				AND archive_epis.salle = archive_sallearchiv.numsal
				";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function get_etat_statistiques_2($codcomp,$datedebut,$datefin, array $options = [])
	{
        // COMPAGNIE
        if(isset($options['codcomp'])){
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.codpresta = :codpresta
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar )
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.codpresta = :codpresta
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.codpat = :codpat
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['codcomp' => $codcomp,'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.codpresta = :codpresta
                                                    AND decompt.codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id,recepsin.codpresta
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    ORDER BY numfam";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($codcomp)) {
                $group_data = ['numfam' => $options['numfam'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt,recepsin ,adherent
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {

            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $codgaran = $codgaran ?? "";

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran ='$codgaran' AND codtypgar=:codtypgar )
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :datedebut AND :datefin
                                                    ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decomp,adherent, detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut' AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numcli' => $options['client'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.codpat = :codpat
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($options['client'])) {
                $group_data = ['numcli' => $options['client'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,numfam,id
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND recepsin.numrecep = decompt.numrecep
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

	}

	public function get_client_en_porteuille($codcomp)
	{
		$donnees = ['codcomp' => $codcomp];
		$sql = "SELECT numcli,nomcli,mtprime,tauxcom,nomcom
				FROM client,commerciaux
				WHERE client.codcom=commerciaux.codcom
				AND codcomp = :codcomp
				AND portefeuil='1'
				ORDER BY nomcli";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

    public function get_nombre_adherent($numcli)
    {
        $donnees = ['numcli' => $numcli];

        $sql = "SELECT count(matricule) as nombre_adherent FROM client, adherent, police
				WHERE adherent.polrempl = police.polrempl
				AND police.numcli=client.numcli
				AND adherent.datret  is null
				AND adherent.numembr='1'
				AND client.numcli = :numcli";
        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function get_nombre_beneficiaire($numcli)
    {
        $donnees = ['numcli' => $numcli];

        $sql = "SELECT count(matricule) as nombre_beneficiaire FROM client, adherent, police
				WHERE adherent.polrempl = police.polrempl
				AND police.numcli=client.numcli
				AND adherent.datret  is null
				AND adherent.numembr!='1'
				AND client.numcli = :numcli";
        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function get_etat_statistiques_9($codcomp,array $options = [])
	{
        if(isset($options['codcomp'])) {

            if(isset($options['codpresta'])) {

                $group_data = ['codpresta' => $options['codpresta']];

    		    $sql = "SELECT datebon,libaffection,medtraitrant,numexam,bondanalyse.matricule,bondanalyse.numbonanal ,nomassure
                        FROM bondanalyse ,adherent ,detailanal
                        WHERE  adherent.matricule= bondanalyse.matricule
                        AND codpresta = :codpresta
                        AND detailanal.numbonanal= bondanalyse.numbonanal
                        AND  LEFT(bondanalyse.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp= :codcomp) )
                        ORDER BY bondanalyse.matricule,bondanalyse.numbonanal";

                $result = DB::SELECT($sql, $group_data);

            }else{
               $group_data = ['codcomp' => $codcomp];


    		   $sql = "SELECT datebon,libaffection,medtraitrant,numexam,bondanalyse.matricule,bondanalyse.numbonanal,nomassure
                        FROM bondanalyse,adherent,detailanal
                        WHERE adherent.matricule = bondanalyse.matricule
                        AND detailanal.numbonanal = bondanalyse.numbonanal
                        AND  LEFT(bondanalyse.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client WHERE codcomp= :codcomp))
                        ORDER BY bondanalyse.matricule,bondanalyse.numbonanal";

                $result = DB::SELECT($sql, $group_data);

            }
        }

        if(isset($options['numfam'])) {

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta']];

                $sql = "SELECT datebon,libaffection,medtraitrant,numexam,bondanalyse.matricule,bondanalyse.numbonanal ,nomassure
                        FROM bondanalyse ,adherent ,detailanal
                        WHERE  adherent.matricule= bondanalyse.matricule
                        AND numfam = :numfam
                        AND codpresta = :codpresta
                        AND detailanal.numbonanal= bondanalyse.numbonanal
                        AND  LEFT(bondanalyse.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ) )
                        ORDER BY bondanalyse.matricule,bondanalyse.numbonanal";

                $result = DB::SELECT($sql, $group_data);

            }else{

                $group_data = ['numfam' => $options['numfam']];

                $sql = "SELECT datebon,libaffection,medtraitrant,numexam,bondanalyse.matricule,bondanalyse.numbonanal ,nomassure
                        FROM bondanalyse ,adherent ,detailanal
                        WHERE  adherent.matricule= bondanalyse.matricule
                        AND numfam = :numfam
                        AND detailanal.numbonanal= bondanalyse.numbonanal
                        AND  LEFT(bondanalyse.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli in
                        (SELECT numcli FROM client ) )
                        ORDER BY bondanalyse.matricule,bondanalyse.numbonanal";

                $result = DB::SELECT($sql, $group_data);
            }
        }

        if(isset($options['numcli'])) {

            if(isset($options['codpresta'])) {

                $group_data = ['numcli' => $options['numcli'],'codpresta' => $options['codpresta']];

                $sql = "SELECT datebon,libaffection,medtraitrant,numexam,bondanalyse.matricule,bondanalyse.numbonanal,nomassure
                        FROM bondanalyse ,adherent ,detailanal
                        WHERE  adherent.matricule= bondanalyse.matricule
                        AND codpresta = :codpresta
                        AND detailanal.numbonanal= bondanalyse.numbonanal
                        AND  LEFT(bondanalyse.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli= :numcli)
                        ORDER BY bondanalyse.matricule,bondanalyse.numbonanal";

                $result = DB::SELECT($sql, $group_data);

            }else{

                $group_data = ['numcli' => $options['numcli']];

                $sql = "SELECT datebon,libaffection,medtraitrant,numexam,bondanalyse.matricule,bondanalyse.numbonanal,nomassure
                        FROM bondanalyse ,adherent ,detailanal
                        WHERE  adherent.matricule= bondanalyse.matricule
                        AND detailanal.numbonanal= bondanalyse.numbonanal
                        AND  LEFT(bondanalyse.matricule, 4) in
                        (SELECT polrempl FROM police WHERE numcli= :numcli)
                        ORDER BY bondanalyse.matricule,bondanalyse.numbonanal";

                $result = DB::SELECT($sql, $group_data);
            }
        }

        return $result;
	}

    public function get_etat_statistiques_10($codcomp, array $options = [])
	{
        // COMPAGNIE
        if(isset($options['codcomp'])){
           //codcomp+codpresta+codtypgar+codgaran
            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp =  :codcomp
                                AND codpresta = :codpresta
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND codpresta = :codpresta
                                AND garantie.codgaran= prischar.codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codgaran']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpresta' => $options['codpresta']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND codpresta = :codpresta
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND codpresta = :codpresta
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND garantie.codgaran= prischar.codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp

            if(isset($options['codcomp'])) {
                $group_data = array('codcomp' => $codcomp);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent
                                WHERE  adherent.matricule= prischar.matricule
                                AND codcomp = :codcomp
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli )
                                ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran
            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent, garantie
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND codpresta = :codpresta
                                    AND garantie.codgaran= prischar.codgaran
                                    AND prischar.codgaran= :codgaran
                                    AND codtypgar = :codtypgar
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent, garantie
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND codpresta = :codpresta
                                    AND garantie.codgaran= prischar.codgaran
                                    AND codtypgar = :codtypgar
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpresta']) && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent, garantie
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND codpresta = :codpresta
                                    AND garantie.codgaran= prischar.codgaran
                                    AND prischar.codgaran= :codgaran
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND codpresta = :codpresta
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent, garantie
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND garantie.codgaran= prischar.codgaran
                                    AND prischar.codgaran= :codgaran
                                    AND codtypgar = :codtypgar
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent, garantie
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND garantie.codgaran= prischar.codgaran
                                    AND codtypgar = :codtypgar
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent, garantie
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND garantie.codgaran= prischar.codgaran
                                    AND prischar.codgaran= :codgaran
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp

            if(isset($options['numfam'])) {

                $group_data = ['numfam' => $options['numfam']];

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                    motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                    FROM prischar ,adherent
                                    WHERE  adherent.matricule= prischar.matricule
                                    AND numfam = :numfam
                                    AND  LEFT(prischar.matricule, 4) in
                                    (SELECT polrempl FROM police,client
                                    WHERE police.numcli = client.numcli )
                                    ORDER BY codpresta,prischar.matricule";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {
            //codcomp+codpresta+codtypgar+codgaran
            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codpresta = :codpresta
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta'])  && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codpresta = :codpresta
                                AND garantie.codgaran= prischar.codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpresta']) && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND codpresta = :codpresta
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('client' => $options['client'],'codpresta' => $options['codpresta']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent
                                WHERE  adherent.matricule= prischar.matricule
                                AND codpresta = :codpresta
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar']) && isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codtypgar' => $options['codtypgar'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar,adherent,garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND garantie.codgaran= prischar.codgaran
                                AND codtypgar = :codtypgar
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('client' => $options['client'],'codgaran' => $options['codgaran']);

                $sql = "SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent, garantie
                                WHERE  adherent.matricule= prischar.matricule
                                AND garantie.codgaran= prischar.codgaran
                                AND prischar.codgaran= :codgaran
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp

            if(isset($options['client'])) {

                $group_data = ['client' => $options['client']];

                $sql = "SELECT  codgaran,numpch,montremb,datepch,dateprol,
                                motifhosp,prischar.matricule,codpresta,nomassure,sejour
                                FROM prischar ,adherent
                                WHERE  adherent.matricule= prischar.matricule
                                AND  LEFT(prischar.matricule, 4) in
                                (SELECT polrempl FROM police,client
                                WHERE police.numcli = client.numcli AND client.numcli= :client)
                                ORDER BY codpresta,prischar.matricule";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }
        }

	}

    public function get_reception_pharmacie($numcli,$periodDeb2,$periodFin2,$typEtabl,$AndCodpresta)
	{
		$sql = "SELECT sum(montdepot) as montdepot,periodconso
                    FROM recepsin,presta,client
                    WHERE recepsin.codpresta=presta.codpresta
                    AND recepsin.numcli=client.numcli
                    AND client.numcli='$numcli'
                    ".$typEtabl."
                    ".$AndCodpresta."
                    and periodconso BETWEEN '$periodDeb2' AND '$periodFin2'
                    group by periodconso ";
		$result = DB::SELECT($sql);
		return $result;
	}

    public function get_reception_pharmacie_compagnie($codcomp,$periodDeb2,$periodFin2,$typEtabl,$AndCodpresta)
	{
		$sql = "SELECT sum(montdepot) as montdepot,periodconso
                    FROM recepsin,presta,client
                    WHERE recepsin.codpresta=presta.codpresta
                    AND recepsin.numcli=client.numcli
                    AND client.codcomp='$codcomp'
                    ".$typEtabl."
                    ".$AndCodpresta."
                    and periodconso BETWEEN '$periodDeb2' AND '$periodFin2'
                    group by periodconso ";
		$result = DB::SELECT($sql);
		return $result;
	}

    public function get_reception_client($numcli,$periodDeb2,$periodFin2,$AndCodpresta)
	{
		$sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso,
                     presta.codpresta,nompresta
                    FROM recepsin,client ,presta
                    WHERE recepsin.numcli=client.numcli
                    AND recepsin.codpresta=presta.codpresta
                    AND client.numcli='$numcli'
                    ".$AndCodpresta."
                    and periodconso BETWEEN '$periodDeb2' AND '$periodFin2'
                    group by recepsin.numcli,periodconso,presta.codpresta
                    order by recepsin.numcli,periodconso ASC";
		$result = DB::SELECT($sql);
		return $result;
	}

    public function get_reception_client_compagnie($codcomp,$periodDeb2,$periodFin2,$AndCodpresta)
	{
		$sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso,recepsin.numcli
                    FROM recepsin,client,presta
                    WHERE recepsin.numcli=client.numcli
                    AND recepsin.codpresta=presta.codpresta
                    AND codcomp='$codcomp'
                    ".$AndCodpresta."
                    and periodconso BETWEEN '$periodDeb2' AND '$periodFin2'
                    group by recepsin.numcli,periodconso
                    order by recepsin.numcli,periodconso ASC";
		$result = DB::SELECT($sql);
		return $result;
	}

    public function get_etat_statistiques_8($codcomp, array $options = [])
	{
        $datedebut = $datedebut ?? "";
        $datefin = $datefin ?? "";
        // COMPAGNIE
        if(isset($options['codcomp'])){
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                        FROM decompt,adherent,detailpath
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND codpresta = :codpresta
                        AND codgaran in (SELECT codgaran FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                        AND  LEFT(decompt.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                        ORDER BY decompt.matricule,numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE  codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE  codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran =:codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt,adherent,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt,adherent,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['codcomp' => $codcomp,'datedebut' => $options['datedebut'],
                        'datefin' => $options['datefin']];

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli AND codcomp = :codcomp)
                                                AND decompt.datsoin BETWEEN :datedebut AND :datefin
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['numfam'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['numfam'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['numfam']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['numfam']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['numfam'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['numfam'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['numfam'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta']];

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['numfam' => $options['numfam']];

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numfam= :numfam
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('client' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT nomassure,decompt.matricule,montremb,numfam,id
                                                FROM decompt ,adherent , detailpath,recepsin
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND detailpath.codpat = :codpat
                                                AND recepsin.codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police
                                                    WHERE numcli = :client)
                                                AND recepsin.numrecep = decompt.numrecep
                                                ORDER BY numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt .matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codpresta = :codpresta
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam ";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numcli' => $options['client'],'codpresta' => $options['codpresta']];

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codpresta = :codpresta
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codtypgar' => $options['codtypgar']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codtypgar= :codtypgar)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codgaran' => $options['codgaran']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND codgaran in (SELECT codgaran
                                                    FROM garantie WHERE codgaran = :codgaran)
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam ";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat']);

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND detailpath.codpat = :codpat
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['numcli' => $options['client'],'datedebut' => $options['datedebut'],
                        'datefin' => $options['datefin']];

                $sql = "SELECT datsoin,decompt.numbon,codgaran,
                                                            codpresta,montremb,codpat,numfam,decompt.matricule,nomassure,id
                                                FROM decompt ,adherent ,detailpath
                                                WHERE  adherent.matricule= decompt.matricule
                                                AND detailpath.numbon = decompt.numbon
                                                AND  numcli= :numcli
                                                AND  LEFT(decompt.matricule, 4) in
                                                (SELECT polrempl FROM police,client
                                                WHERE police.numcli = client.numcli)
                                                AND datsoin BETWEEN :datedebut AND :datefin
                                                ORDER BY decompt.matricule,numfam";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

	}

    public function get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, array $options = [])
	{
        switch ($requette) {
            case '13':
            case '25':
                        if(isset($options['numcli'])) {
                            $group_data = ['numcli' => $options['numcli'],'periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                            $sql = "SELECT sum(montdepot) as montdepot,periodconso
                                       FROM recepsin,presta,client
                                       WHERE recepsin.codpresta=presta.codpresta
                                       AND recepsin.numcli=client.numcli
                                       AND client.numcli= :numcli
                                       ".$options['typEtabl']."
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN :periodDeb2 AND :periodFin2
                                       group by periodconso";
                        }

                        if(isset($options['codcomp'])) {
                            $group_data = ['periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                            $sql = "SELECT sum(montdepot) as montdepot,periodconso
                                       FROM recepsin,presta,client
                                       WHERE recepsin.codpresta=presta.codpresta
                                       AND recepsin.numcli=client.numcli
                                       ".$options['typEtabl']."
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN :periodDeb2 AND :periodFin2
                                       group by periodconso";
                        }
                break;
            case '12':

                        if(isset($options['numcli'])) {
                            $group_data = ['numcli' => $options['numcli'],'periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                            $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso
                                       FROM recepsin,client ,presta
                                       WHERE recepsin.numcli=client.numcli
                                       AND recepsin.codpresta=presta.codpresta
                                       AND recepsin.codpresta ='SINDIV'
                                       AND client.numcli= :numcli
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN :periodDeb2 AND :periodFin2
                                       group by recepsin.numcli,periodconso
                                       order by recepsin.numcli,periodconso ASC";
                        }

                        if(isset($options['codcomp'])) {
                            $group_data = ['periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                            $sql = "SELECT concat(client.numcli,'-',nomcli) as nomcli,sum(montdepot) as montdepot,periodconso
                                       FROM recepsin,client,presta
                                       WHERE recepsin.numcli=client.numcli
                                       AND recepsin.codpresta=presta.codpresta
                                       AND recepsin.codpresta ='SINDIV'
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN :periodDeb2 AND :periodFin2
                                       group by recepsin.numcli,periodconso
                                       order by recepsin.numcli,periodconso ASC";
                        }
                break;
            case '10' :
                if(isset($options['numcli'])) {
                    $group_data = ['numcli' => $options['numcli'],'periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                    $sql = "SELECT concat(presta.codpresta,'-',nompresta) as nompresta,sum(montdepot) as montdepot,periodconso
                                       FROM recepsin,presta,client
                                       WHERE recepsin.codpresta=presta.codpresta
                                       and recepsin.numcli=client.numcli
                                       AND recepsin.numcli= :numcli
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN :periodDeb2 AND :periodFin2
                                       Group by recepsin.codpresta,periodconso
                                       order by recepsin.codpresta,periodconso ASC";
                }

                if(isset($options['codcomp'])) {
                    $group_data = ['periodDeb2' => $periodDeb2,'periodFin2' => $periodFin2];

                    $sql = "SELECT concat(presta.codpresta,'-',nompresta) as nompresta,sum(montdepot) as montdepot,periodconso
                                       FROM recepsin,presta,client
                                       WHERE recepsin.codpresta=presta.codpresta
                                       and recepsin.numcli=client.numcli
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN :periodDeb2 AND :periodFin2
                                       Group by recepsin.codpresta,periodconso
                                       order by recepsin.codpresta,periodconso ASC";
                }
                break;
            default:
                # code...
            break;
        }

		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

    public function get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, array $options = [])
	{
        // COMPAGNIE
        if(isset($options['codcomp'])){
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                        FROM decompt ,adherent , detailpath,recepsin
                        WHERE  adherent.matricule= decompt.matricule
                        AND detailpath.numbon = decompt.numbon
                        AND detailpath.codpat = :codpat
                        AND recepsin.numrecep = decompt.numrecep
                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt,adherent, detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar =:codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($options['codcomp'])) {

                $group_data = ['codcomp' => $codcomp,'date_debut' => $datedebut,
                        'date_fin' => $datefin];
                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client WHERE codcomp = :codcomp))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";

                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt,adherent,detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,codpresta,id,nomassure
                                                    FROM decompt,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND  numfam= :numfam
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  numfam= :numfam
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  numfam= :numfam
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  numfam= :numfam
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  numfam= :numfam
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND  numfam= :numfam
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($codcomp)) {
                $group_data = ['numfam' => $options['numfam'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  numfam= :numfam
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police WHERE numcli in
                                                    (SELECT numcli FROM client ))
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN  :date_debut AND  :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent ,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numcli' => $options['client'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt,adherent,recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                        AND recepsin.codpresta = :codpresta
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codtypgar= :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran FROM garantie WHERE codtypgar = :codtypgar)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                        WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND codgaran in (SELECT codgaran
                                                        FROM garantie WHERE codgaran = :codgaran)
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                    WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , detailpath, recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND detailpath.numbon = decompt.numbon
                                                    AND detailpath.codpat = :codpat
                                                    AND  LEFT(decompt.matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                            WHERE numcli= :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($options['client'])) {
                $group_data = ['numcli' => $options['client'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,recepsin.codpresta,id,nomassure
                                                    FROM decompt ,adherent , recepsin
                                                    WHERE  adherent.matricule= decompt.matricule
                                        AND recepsin.numrecep = decompt.numrecep
                                                    AND  LEFT(decompt .matricule, 4) in
                                                    (SELECT polrempl FROM police
                                                            WHERE numcli = :numcli)
                                                    AND datsoin BETWEEN :date_debut AND :date_fin
                                                    ORDER BY recepsin.codpresta,datsoin";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

	}

    public function get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, array $options = [])
	{
        // COMPAGNIE
        if(isset($options['codcomp'])){
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :odpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {
                $group_data = array('codcomp' => $codcomp,'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin'
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_ebut AND :datefin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt,adherent,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('codcomp' => $codcomp,'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('codcomp' => $codcomp,'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($codcomp)) {
                $group_data = ['codcomp' => $codcomp,'date_debut' => $datedebut,
                        'date_fin' => $datefin];
                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client WHERE codcomp = :codcomp))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";

                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // FAMILLE

        if(isset($options['numfam'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt .matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numfam' => $options['numfam'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numfam' => $options['numfam'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numfam' => $options['numfam'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numfam' => $options['numfam'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client ))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta

            if(isset($codcomp)) {
                $group_data = ['numfam' => $options['numfam'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND  numfam= :numfam
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police WHERE numcli in
								(SELECT numcli FROM client))
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

        // CLIENT

        if(isset($options['client'])) {
            //codcomp+codpresta+codtypgar+codgaran+codpat
            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codgaran

            if(isset($options['codpresta'])  && isset($options['codgaran'])  && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                        $result = DB::SELECT($sql, $group_data);
                        return $result;
            }

            //codcomp+codpresta+codtypgar+codpat

            if(isset($options['codpat']) && isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codtypgar

            if(isset($options['codpresta']) && isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpresta+codgaran

            if(isset($options['codpat']) && isset($options['codpresta'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
            $result = DB::SELECT($sql, $group_data);
            return $result;
            }

            //codcomp+codpresta+codpat

            if(isset($options['codpat']) && isset($options['codpresta'])) {
                $group_data = array('numcli' => $options['client'],'codpresta' => $options['codpresta'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codpresta

            if(isset($options['codpresta'])) {

                $group_data = ['numcli' => $options['client'],'codpresta' => $options['codpresta'],'date_debut' => $datedebut,
                'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie,recepsin
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
					AND recepsin.numrecep = decompt.numrecep
					AND recepsin.codpresta = :codpresta
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";

                $result = DB::SELECT($sql, $group_data);

                return $result;
            }

            //codcomp+codtypgar+codgaran+codpat

            if(isset($options['codpat']) && isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codpat' => $options['codpat'],'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								 AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran
									AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar+codgaran

            if(isset($options['codtypgar'])  && isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran
									 AND codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codtypgar+codpat

            if(isset($options['codtypgar'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codtypgar

            if(isset($options['codtypgar'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codtypgar' => $options['codtypgar'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								 AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codtypgar= :codtypgar)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codgaran+codpat

            if(isset($options['codgaran'])  && isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codcomp' => $codcomp,'codgaran' => $options['codgaran'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                    $result = DB::SELECT($sql, $group_data);
                    return $result;
            }

            //codcomp+codgaran

            if(isset($options['codgaran'])) {
                $group_data = array('numcli' => $options['client'],'codgaran' => $options['codgaran'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND codgaran in (SELECT codgaran
									FROM garantie WHERE codgaran = :codgaran)
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp+codpat

            if(isset($options['codpat'])) {
                $group_data = array('numcli' => $options['client'],'codpat' => $options['codpat'],'date_debut' => $datedebut,
                'date_fin' => $datefin);

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								 AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND detailpath.codpat = :codpat
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
								 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }

            //codcomp

            if(isset($options['client'])) {
                $group_data = ['numcli' => $options['client'],'date_debut' => $datedebut,
                        'date_fin' => $datefin];

                $sql = "SELECT decompt.numbon,datsoin,codgaran,montsoin,montremb,typat,id
								FROM decompt ,adherent ,detailpath,pathologie
								WHERE  adherent.matricule= decompt.matricule
								 AND detailpath.numbon =decompt.numbon
								AND detailpath.codpat = pathologie.codpat
								AND  LEFT(decompt.matricule, 4) in
								(SELECT polrempl FROM police
									 WHERE numcli = :numcli)
							    AND datsoin BETWEEN :date_debut AND :date_fin
								ORDER BY typat";
                $result = DB::SELECT($sql, $group_data);
                return $result;
            }
        }

	}

	public function agences_un_opticien($codpresta)
	{
		$group_data = ['codpresta' => $codpresta];
		$sql = "SELECT presta_sous_presta_optique.id AS id_agence, nompresta, nomcommune, quartier, plafond, tel
				FROM presta_sous_presta_optique, presta, commune
				WHERE presta_sous_presta_optique.codpresta = presta.codpresta
				AND presta_sous_presta_optique.commune = commune.idcommune
				AND presta.codpresta = :codpresta
				";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function agences_tous_opticiens()
	{
		$sql = "SELECT presta.codpresta, nompresta, nomcommune, quartier, plafond, tel
				FROM presta_sous_presta_optique, presta, commune
				WHERE presta_sous_presta_optique.codpresta = presta.codpresta
				AND presta_sous_presta_optique.commune = commune.idcommune
				ORDER BY presta.codpresta
				";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function consommation_agence($agence, $mois)
	{
		$group_data = ['agence' => $agence, 'mois' => $mois.'%'];
		$sql = "SELECT SUM(montremb) AS total_conso
				FROM prischar WHERE agence_optique = :agence
				AND datepch LIKE :mois";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function duplicatas($numfam, $nomassure, $datenais, $matricule)
	{
		$group_data = ['numfam' => $numfam, 'nomassure' => $nomassure, 'datenais' => $datenais, 'matricule' => $matricule];
		$sql = "SELECT matricule
				FROM adherent
				WHERE numfam = :numfam
				AND nomassure = :nomassure
				AND datenais = :datenais
				AND matricule > :matricule
				ORDER BY matricule DESC
				";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function get_etat_statistiques_13($numcli)
	{
		$donnees = ['numcli' => $numcli];
		$sql = "SELECT  distinct(decompt.matricule) as matricule,nomassure,numfam
                FROM adherent, decompt
                WHERE adherent.matricule= decompt.matricule
                AND  LEFT( decompt.matricule, 4) in  (SELECT polrempl FROM police,client
                WHERE police.numcli = client.numcli AND client.numcli= :numcli)
                AND numembr = 1
                ORDER BY numfam";

		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

    public function get_etat_statistiques_13_bis($annee, $numfam)
	{
    		$sql = "SELECT sum(montremb) as montremb
            FROM decompt,adherent
            WHERE  adherent.matricule= decompt.matricule
            AND numfam = :numfam AND decompt.datsoin LIKE :annee";
    		return DB::SELECT($sql, ['numfam' => $numfam, 'annee' => $annee.'%']);
	}

	public function reinitialisation_plafonds_atteints($numero_police)
	{
		$donnees = [
					'traite' => 1,
					'date_traite' => dateheure(3),
					'heure_traite' => dateheure(5),
					'login_traite' => session()->get('userdata')['user_name'],
					'obs' => "RENOUVELLEMENT AVENANT",
					'police' => $numero_police."%",
					'non_traite' => 0
					];

		$sql = "UPDATE seuils_pharmacie
				SET traite = :traite,
					date_traite = :date_traite,
					heure_traite = :heure_traite,
					login_traite = :login_traite,
					obs = :obs
				WHERE matricule LIKE :police
				AND ((traite = :non_traite) OR (traite IS NULL))
				";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function assures_patho_declares()
	{
		$sql = "SELECT * FROM adherent WHERE accord_patho = 1 AND retire != 1 LIMIT 0,10000";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function stock_prestataire($codpresta)
	{
		$group_data = ['codpresta' => $codpresta, 'bonutilise' => 0, 'bonannuler' => 0, 'dateremise' => '2022-01-01'];
		$sql = "SELECT * FROM gestionbon
				WHERE codpresta = :codpresta
				AND bonutilise = :bonutilise
				AND bonannuler = :bonannuler
				AND dateremise >= :dateremise
				ORDER BY gestionbon.dateremise DESC";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function stock_assure($matricule)
	{
		$group_data = ['matricule' => $matricule, 'bonutilise' => 0, 'bonannuler' => 0, 'dateremise' => '2022-01-01'];
		$sql = "SELECT * FROM gestionbon
				WHERE matricule = :matricule
				AND bonutilise = :bonutilise
				AND bonannuler = :bonannuler
				AND dateremise >= :dateremise
				ORDER BY gestionbon.dateremise DESC";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function verifie_sortie_decompt($numbon)
	{
		$group_data = ['numbon' => '%'.$numbon.'%'];
		$sql = "SELECT numbon FROM decompt
				WHERE numbon = :numbon
				LIMIT 0, 1";
        $row = DB::selectOne($sql, $group_data);
        return $row ? [$row] : [];
	}

	public function check_plafond_dentaire($codprod)
	{
		$group_data = ['codprod' => $codprod, 'codtypgar' => 'DENT'];
		$sql = "SELECT plafond FROM garantieproduit
				WHERE codprod = :codprod
				AND codtypgar = :codtypgar
				LIMIT 0, 1";
        $row = DB::selectOne($sql, $group_data);
        return $row ? [$row] : [];
	}

	public function check_conso_dentaire($matricule, $annee)
	{
		$group_data = ['matricule' => $matricule, 'annee' => $annee.'%'];
		$sql = "SELECT SUM(montremb) AS conso_dentaire
				FROM prischar
				WHERE matricule = :matricule
                AND numpch LIKE 'SD%'
				AND datepch LIKE :annee";
		$result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function stock_prestataire_seuil($seuil)
	{
		$sql = "SELECT
					presta.nompresta AS nompresta,
					bd.codpresta AS codpresta,
					COUNT(bd.numbon) AS bons_restants
				FROM
					(
						-- Obtenir tous les bons distribués
						SELECT
							g.codpresta,
							t.numbon
						FROM
							gestionbon g
						JOIN
							tdetailbon t ON g.codesortie = t.codesortie
						WHERE g.dateremise >= '2022-01-01'
					) AS bd
				LEFT JOIN
					(
						-- Bons utilisés dans les consultations
						SELECT DISTINCT
							numbon
						FROM
							bon
					) AS buc ON bd.numbon = buc.numbon
				LEFT JOIN
					(
						-- Bons utilisés en pharmacie
						SELECT DISTINCT
							numbon
						FROM
							medicservis
					) AS bup ON bd.numbon = bup.numbon
				LEFT JOIN
					(
						-- Bons utilisés dans les décomptes
						SELECT DISTINCT
							numbon
						FROM
							decompt
					) AS bud ON bd.numbon = bud.numbon
				LEFT JOIN
					presta ON presta.codpresta = bd.codpresta
				WHERE
					presta.new_gestion = 1
					AND buc.numbon IS NULL    -- Pas trouvé dans consultation
					AND bup.numbon IS NULL -- Pas trouvé en pharmacie
					AND bud.numbon IS NULL -- Pas trouvé dans décompte
				GROUP BY
					bd.codpresta, presta.nompresta
				HAVING
					COUNT(bd.numbon) <= $seuil -- Remplacez $seuil par la valeur souhaitée
				ORDER BY
					bd.codpresta;";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function stock_assure_seuil($seuil)
	{
		$sql = "SELECT
					adherent.nomassure AS nompresta,
					bd.matricule AS codpresta,
					COUNT(bd.numbon) AS bons_restants
				FROM
					(
						-- Obtenir tous les bons distribués
						SELECT
							g.matricule,
							t.numbon
						FROM
							gestionbon g
						JOIN
							tdetailbon t ON g.codesortie = t.codesortie
					) AS bd
				LEFT JOIN
					(
						-- Bons utilisés dans les consultations
						SELECT DISTINCT
							numbon
						FROM
							bon
					) AS buc ON bd.numbon = buc.numbon
				LEFT JOIN
					(
						-- Bons utilisés en pharmacie
						SELECT DISTINCT
							numbon
						FROM
							medicservis
					) AS bup ON bd.numbon = bup.numbon
				LEFT JOIN
					(
						-- Bons utilisés dans les décomptes
						SELECT DISTINCT
							numbon
						FROM
							decompt
					) AS bud ON bd.numbon = bud.numbon
				LEFT JOIN
					adherent ON adherent.matricule = bd.matricule
				WHERE
					buc.numbon IS NULL    -- Pas trouvé dans consultation
					AND bup.numbon IS NULL -- Pas trouvé en pharmacie
					AND bud.numbon IS NULL -- Pas trouvé dans décompte
				GROUP BY
					bd.matricule, adherent.nomassure
				HAVING
					COUNT(bd.numbon) <= $seuil -- Remplacez $seuil par la valeur souhaitée
				ORDER BY
					bd.matricule;";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function check_replik($numfam)
	{
		$donnees = ['numfam' => $numfam, 'replik' => '1'];
		$sql = "SELECT COUNT(matricule) AS nbre_replik FROM adherent WHERE numfam = :numfam AND replik = :replik ";
		$result = DB::SELECT($sql, $donnees);
		return $result[0]->nbre_replik;
	}

	public function donnees_assures_pathologies_chroniques($suite_req)
	{
		$sql = "SELECT patho_declare.codpat, pathologie.libelle AS libelle_pathologie, client.numcli AS numcli, client.nomcli AS nomcli, adherent.nomassure AS nomassure, adherent.numfam AS numfam, adherent.matricule AS matricule
				FROM adherent
				INNER JOIN police ON adherent.polrempl = police.polrempl
				INNER JOIN client ON police.numcli = client.numcli
				INNER JOIN patho_declare ON adherent.matricule = patho_declare.matricule
				INNER JOIN pathologie ON patho_declare.codpat = pathologie.codpat
				WHERE adherent.retire != 1
				$suite_req
				ORDER BY client.numcli, adherent.numfam, adherent.matricule";
		$result = DB::SELECT($sql);
		return $result;
	}

	public function adherent_principal_simplement($numfam)
	{
		$donnees = ['numfam' => $numfam];
		$sql = "SELECT nomassure
				FROM adherent
				WHERE numfam = :numfam
				AND codefiliation = 1 ";
		$result = DB::SELECT($sql, $donnees);
		return $result[0]->nomassure ?? '';
	}

	public function getPrixExamenForfait(string $codpresta, string $numexam)
    {
        $donnees = ['codpresta' => $codpresta, 'numexam' => $numexam];

        $sql = "SELECT *
                FROM tarifpresta_labo_forfait
                WHERE codpresta = :codpresta
                AND numexam = :numexam";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function verifier_bon_pharmacie($numbon,array $options = [])
	{
        $donnees = ['numbon' => '%' . $numbon . '%'];

        if(isset($options['codpresta'])) {
            $donnees['codpresta'] = $options['codpresta'];

            if(isset($options['bon_confort'])) {
                $sql = "SELECT * FROM medicservis
                        WHERE codpresta = :codpresta
                        AND numbon_confort LIKE :numbon";
            } else {
                $sql = "SELECT * FROM medicservis
                        WHERE codpresta = :codpresta
                        AND numbon LIKE :numbon";
            }
        } else {
            if(isset($options['bon_confort'])) {
                $sql = "SELECT * FROM medicservis
                        WHERE numbon_confort LIKE :numbon";
            } else {
                $sql = "SELECT * FROM medicservis
                        WHERE numbon LIKE :numbon";
            }
        }

        $result = DB::SELECT($sql, $donnees);
        return $result;
	}
    // public function verifier_bon_pharmacie($numbon, array $options = [])
    // {
    //     $isLike = strpos($numbon, '%') !== false;
    //     $hasSuffix = preg_match('/[A-Za-z]$/', (string) $numbon) === 1;
    //     $lastChar = strtoupper(substr((string) $numbon, -1));
    //     $params = [];
    //     $where = [];

    //     if (isset($options['codpresta'])) {
    //         $where[] = 'codpresta = :codpresta';
    //         $params['codpresta'] = $options['codpresta'];
    //     }

    //     $col = isset($options['bon_confort']) ? 'numbon_confort' : 'numbon';

    //     if ($isLike) {
    //         $where[] = "$col LIKE :numbon";
    //         $params['numbon'] = $numbon;
    //         $sql = "SELECT * FROM medicservis WHERE " . implode(' AND ', $where) . " LIMIT 1";
    //     } elseif ($hasSuffix && $lastChar === 'P') {
    //         // Un bon saisi en ...P peut etre enregistre en ...PA ou ...PB.
    //         $where[] = "($col = :numbon OR $col = :numbonA OR $col = :numbonB)";
    //         $params['numbon'] = $numbon;
    //         $params['numbonA'] = $numbon . 'A';
    //         $params['numbonB'] = $numbon . 'B';
    //         $sql = "SELECT * FROM medicservis WHERE " . implode(' AND ', $where) . "
    //                 ORDER BY CASE
    //                     WHEN $col = :numbon THEN 0
    //                     WHEN $col = :numbonA THEN 1
    //                     WHEN $col = :numbonB THEN 2
    //                     ELSE 3
    //                 END
    //                 LIMIT 1";
    //     } elseif ($hasSuffix) {
    //         $where[] = "$col = :numbon";
    //         $params['numbon'] = $numbon;
    //         $sql = "SELECT * FROM medicservis WHERE " . implode(' AND ', $where) . " LIMIT 1";
    //     } else {
    //         // Saisie sans suffixe: accepter la forme exacte ou les souches A/B.
    //         $where[] = "($col = :numbon OR $col = :numbonA OR $col = :numbonB)";
    //         $params['numbon'] = $numbon;
    //         $params['numbonA'] = $numbon . 'A';
    //         $params['numbonB'] = $numbon . 'B';
    //         $sql = "SELECT * FROM medicservis WHERE " . implode(' AND ', $where) . "
    //                 ORDER BY CASE
    //                     WHEN $col = :numbon THEN 0
    //                     WHEN $col = :numbonA THEN 1
    //                     WHEN $col = :numbonB THEN 2
    //                     ELSE 3
    //                 END
    //                 LIMIT 1";
    //     }

    //     $result = DB::select($sql, $params);
    //     return $result ? $result[0] : null;
    // }

    /**
     * Méthode optimisée pour récupérer toutes les informations d'un bon en une seule requête
     */
    public function get_bon_complete_info($numbon, $codpresta = null)
    {
        $donnees = ['numbon' => $numbon];

        $sql = "SELECT
                    b.numbon,
                    b.matricule,
                    b.annule,
                    b.datebon,
                    b.codpresta as bon_codpresta,
                    a.nomassure,
                    a.numfam,
                    a.codprod,
                    a.polrempl,
                    p.libprod,
                    c.nomcli,
                    c.numcli,
                    g.tauxpol,
                    g.tauxcomp,
                    g.tauxpub,
                    pr.nompresta,
                    pr.codtypets,
                    ms.Dateservi,
                    ms.codpresta as ms_codpresta,
                    ms.numbon_confort,
                    ms.complementaire,
                    ms.complementaire_confort,
                    ms.complementaire_cmu,
                    ms.associe_a_confort
                FROM bon b
                LEFT JOIN adherent a ON b.matricule = a.matricule
                LEFT JOIN produit p ON a.codprod = p.codprod
                LEFT JOIN police pol ON a.polrempl = pol.polrempl
                LEFT JOIN client c ON pol.numcli = c.numcli
                LEFT JOIN garantieproduit g ON a.codprod = g.codprod AND g.codtypgar = 'PHA'
                LEFT JOIN presta pr ON b.codpresta = pr.codpresta
                LEFT JOIN medicservis ms ON b.numbon = ms.numbon
                WHERE b.numbon = :numbon";

        if ($codpresta) {
            $sql .= " AND (ms.codpresta = :codpresta OR ms.codpresta IS NULL)";
            $donnees['codpresta'] = $codpresta;
        }

        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    /**
     * Méthode optimisée pour vérifier l'existence des souches A et B
     */
    public function check_bon_souches($numbon)
    {
        $donnees = ['numbon' => $numbon];

        $sql = "SELECT
                    numbon,
                    codpresta,
                    Dateservi,
                    (SELECT nompresta FROM presta WHERE codpresta = ms.codpresta) as nompresta
                FROM medicservis ms
                WHERE numbon IN (:numbonA, :numbonB)
                ORDER BY numbon";

        $donnees['numbonA'] = $numbon . 'A';
        $donnees['numbonB'] = $numbon . 'B';

        $result = DB::SELECT($sql, $donnees);
        return $result;
    }

    public function getNbreDePriseDeProduitMensuel(string $matricule, string $pr_code)
    {
        $donnees = ['matricule' => $matricule,'pr_code' => $pr_code];

        $sql = "SELECT COUNT(*) AS total
                FROM detailmedics d
                JOIN medicservis m ON d.numbon = m.numbon
                WHERE m.matricule = :matricule
                AND d.pr_code = :pr_code
                AND EXTRACT(YEAR_MONTH FROM m.Dateservi) = EXTRACT(YEAR_MONTH FROM NOW())";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function getNbreDeMedicamentSaved(string $numbon, string $table)
    {
        $donnees = ['numbon' => $numbon];

        $sql = "SELECT COUNT(*) AS total_lignes
                FROM $table
                WHERE numbon = :numbon";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function verifMedicamentDejaServis(string $matricule, string $pr_code, string $numbon, string $codpresta)
    {
        $donnees = ['matricule' => $matricule,'pr_code' => $pr_code,'numbon' => $numbon,'codpresta' => $codpresta];

        $sql = "SELECT *
                FROM detailmedics d
                JOIN medicservis m ON d.numbon = m.numbon
                WHERE m.matricule = :matricule
                AND d.pr_code = :pr_code
                AND d.numbon = :numbon
                AND m.codpresta != :codpresta";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function medicaments_prescrits_en_ligne(string $numbon)
    {
        $donnees = ['numbon' => $numbon];

        $sql = "SELECT p.*
                FROM prescriptions p
                LEFT JOIN detailmedics d
                ON LEFT(d.numbon, LENGTH(d.numbon) - 1) = p.numbon
                    AND d.pr_code = p.pr_code
                WHERE p.numbon = :numbon";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function medicaments_non_servis(string $numbon)
    {
        $donnees = ['numbon' => $numbon];

        $sql = "SELECT p.*
                FROM prescriptions p
                LEFT JOIN detailmedics d
                ON LEFT(d.numbon, LENGTH(d.numbon) - 1) = p.numbon
                    AND d.pr_code = p.pr_code
                WHERE p.numbon = :numbon
                AND p.servi = 0";

        $result = DB::SELECT($sql, $donnees);

        return $result;
    }

    public function get_derniere_distribution_auto()
	{
		$donnees = ['pliasse' => '%P%', 'dliasse' => '%P%'];
		$sql = "SELECT * FROM gestionbon
				WHERE pliasse LIKE :pliasse
				AND dliasse LIKE :dliasse
				ORDER BY idbon DESC LIMIT 0, 1";
        $row = DB::selectOne($sql, $donnees);
        return $row ? [$row] : [];
	}

	public function verifie_existance_cheque_banque($numero_cheque, $banque)
	{
		$donnees = ['numero_cheque' => $numero_cheque, 'banque' => $banque];
		$sql = "SELECT * FROM reglement WHERE numcheq = :numero_cheque AND codbanq = :banque ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function mention_medicament_servi($numbon, $pr_code)
	{
		$donnees = ['servi' => 1, 'numbon' => $numbon, 'pr_code' => $pr_code];
		$sql = "UPDATE prescriptions SET servi = :servi WHERE numbon = :numbon AND pr_code = :pr_code";
		DB::SELECT($sql, $donnees);
	}

	public function verif_si_produit_renouvelle_deja($matricule, $pr_code)
	{
		$donnees = ['matricule' => $matricule, 'pr_code' => $pr_code, 'reste_periode1' => 'a_vie', 'reste_periode2' => 0];
		$sql = "SELECT * FROM renouvellement_medicament
                WHERE matricule = :matricule
                AND pr_code = :pr_code
                AND ((reste_periode = :reste_periode1) OR (reste_periode > :reste_periode2))";
        $result = DB::SELECT($sql, $donnees);
        return $result;
	}

	public function applique_maj($req)
	{
        DB::SELECT($req);
	}

	public function maj_cofos()
	{
        // MOIS M - 1
        $m = date('m');
        $m_1 = $m-1;
        if($m == '01')
        {
            $mois = '12';
            $annee = date('Y') - 1;
            $date_finale = $annee.'-'.$mois.'-01';
        }else
        {
            $mois = substr('00000'.$m_1, -2);
            $date_finale = date('Y').'-'.$mois.'-01';
        }
		$sql = "SELECT adherent.matricule AS matricule, matricule_confort FROM adherent
                INNER JOIN encaissement ON adherent.matricule_confort = encaissement.matricule
                WHERE LEFT(adherent.matricule, 4) IN ('1227','1270','1273', '1274','1277','1061','1161','1058','1059','1204','1154')
                AND adherent.confort = 1
                AND encaissement.datexe = '$date_finale'";
        $result = DB::SELECT($sql);
        return $result;
	}

	public function stat_graph($police, $mois_stat, $acte)
	{
        if($acte == "")
        {
            # ANA RAD
            $sql = "SELECT SUM(part_sogemad) AS examen FROM bondanalyse WHERE datebon LIKE '$mois_stat-%' AND LEFT(matricule, 4) = '$police'";
            $result_ana_rad = DB::SELECT($sql)[0]->examen ?? 0;
            // var_dump($result_ana_rad); exit;

            # PCH
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
            $result_pch = DB::SELECT($sql)[0]->pch ?? 0;

            # BON
            $sql = "SELECT SUM(partsog) AS bon FROM bon WHERE datebon LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
            $result_bon = DB::SELECT($sql)[0]->bon ?? 0;

            # PHARMACIE
            $sql = "SELECT SUM(partsogemad) AS pharmacie FROM medicservis WHERE Dateservi LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
            $result_pharmacie = DB::SELECT($sql)[0]->pharmacie ?? 0;

            return $result_ana_rad + $result_pch + $result_bon + $result_pharmacie;
        }

        if($acte == 'cons')
        {
            $sql = "SELECT SUM(partsog) AS bon FROM bon WHERE datebon LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
            return $result_bon = DB::SELECT($sql)[0]->bon ?? 0;
        }

        if($acte == 'ana_rad')
        {
            $sql = "SELECT SUM(part_sogemad) AS examen FROM bondanalyse WHERE datebon LIKE '$mois_stat-%' AND LEFT(matricule, 4) = '$police'";
            return $result_ana_rad = DB::SELECT($sql)[0]->examen ?? 0;
        }

        if($acte == 'ho')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'HOS%' OR numpch LIKE 'HO/%')";
            return $result_ho = DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'ma')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'MAT%' OR numpch LIKE 'MA/%')";
            return $result_ma = DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'ch')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'CHIR%' OR numpch LIKE 'CH/%')";
            return $result_ch = DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 're')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'REED%' OR numpch LIKE 'RE/%')";
            return $result_re = DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'mo')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'MEO%' OR numpch LIKE 'MO/%')";
            return DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'si')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'SOIN%' OR numpch LIKE 'SI/%')";
            return DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'sd')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'DENT%' OR numpch LIKE 'SD/%')";
            return DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'op')
        {
            $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police' AND (numpch LIKE 'OPTIQ%' OR numpch LIKE 'OP/%')";
            return DB::SELECT($sql)[0]->pch ?? 0;
        }

        if($acte == 'pharm')
        {
            $sql = "SELECT SUM(partsogemad) AS pharmacie FROM medicservis WHERE Dateservi LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
            return DB::SELECT($sql)[0]->pharmacie ?? 0;
        }

        # ANA RAD
		// $sql = "SELECT SUM(part_sogemad) AS examen FROM bondanalyse WHERE datebon LIKE '$mois_stat-%' AND LEFT(matricule, 4) = '$police'";
        // $result_ana_rad = DB::SELECT($sql)[0]->examen ?? 0;
        // // var_dump($result_ana_rad); exit;

        // # PCH
		// $sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
        // $result_pch = DB::SELECT($sql)[0]->pch ?? 0;

        // # BON
		// $sql = "SELECT SUM(partsog) AS bon FROM bon WHERE datebon LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
        // $result_bon = DB::SELECT($sql)[0]->bon ?? 0;

        // # PHARMACIE
		// $sql = "SELECT SUM(partsogemad) AS pharmacie FROM medicservis WHERE Dateservi LIKE '$mois_stat%' AND LEFT(matricule, 4) = '$police'";
        // $result_pharmacie = DB::SELECT($sql)[0]->pharmacie ?? 0;

        // return $result_ana_rad + $result_pch + $result_bon + $result_pharmacie;
	}

	public function stat_graph_assure($matricule, $mois_stat)
	{
        # ANA RAD
		$sql = "SELECT SUM(part_sogemad) AS examen FROM bondanalyse WHERE datebon LIKE '$mois_stat-%' AND matricule = '$matricule'";
        $result_ana_rad = DB::SELECT($sql)[0]->examen ?? 0;
        // var_dump($result_ana_rad); exit;

        # PCH
		$sql = "SELECT SUM(montremb) AS pch FROM prischar WHERE datepch LIKE '$mois_stat%' AND matricule = '$matricule'";
        $result_pch = DB::SELECT($sql)[0]->pch ?? 0;

        # BON
		$sql = "SELECT SUM(partsog) AS bon FROM bon WHERE datebon LIKE '$mois_stat%' AND matricule = '$matricule'";
        $result_bon = DB::SELECT($sql)[0]->bon ?? 0;

        # PHARMACIE
		$sql = "SELECT SUM(partsogemad) AS pharmacie FROM medicservis WHERE Dateservi LIKE '$mois_stat%' AND matricule = '$matricule'";
        $result_pharmacie = DB::SELECT($sql)[0]->pharmacie ?? 0;

        return $result_ana_rad + $result_pch + $result_bon + $result_pharmacie;
	}

	public function stat_graph_famille($numfam, $mois_stat)
	{
        # ANA RAD
		$sql = "SELECT SUM(part_sogemad) AS examen
        FROM bondanalyse
        INNER JOIN adherent ON bondanalyse.matricule = adherent.matricule
        WHERE datebon LIKE '$mois_stat-%' AND numfam = '$numfam'";
        $result_ana_rad = DB::SELECT($sql)[0]->examen ?? 0;
        // var_dump($result_ana_rad); exit;

        # PCH
		$sql = "SELECT SUM(montremb) AS pch
        FROM prischar
        INNER JOIN adherent ON prischar.matricule = adherent.matricule
        WHERE datepch LIKE '$mois_stat%' AND numfam = '$numfam'";
        $result_pch = DB::SELECT($sql)[0]->pch ?? 0;

        # BON
		$sql = "SELECT SUM(partsog) AS bon
        FROM bon
        INNER JOIN adherent ON bon.matricule = adherent.matricule
        WHERE datebon LIKE '$mois_stat%' AND numfam = '$numfam'";
        $result_bon = DB::SELECT($sql)[0]->bon ?? 0;

        # PHARMACIE
		$sql = "SELECT SUM(partsogemad) AS pharmacie
        FROM medicservis
        INNER JOIN adherent ON medicservis.matricule = adherent.matricule
        WHERE Dateservi LIKE '$mois_stat%' AND numfam = '$numfam'";
        $result_pharmacie = DB::SELECT($sql)[0]->pharmacie ?? 0;

        return $result_ana_rad + $result_pch + $result_bon + $result_pharmacie;
	}

	public function prescriptions_du_bon($numbon)
	{
        $group_data = ['numbon' => $numbon];
		$sql =  "SELECT * FROM prescriptions
                 INNER JOIN pharmaprod ON prescriptions.pr_code = pharmaprod.pr_code
                 WHERE prescriptions.numbon = :numbon ";
        $result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function verif_agent_sog_connecte($codpresta)
	{
        $group_data = ['codpresta' => $codpresta, 'agent' => 1];
		$sql =  "SELECT user_username FROM session_utilisa
                 INNER JOIN user ON session_utilisa.login = user.user_username
                 WHERE codpresta = :codpresta AND agent_sogemad = :agent";
        $result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function nombre_renouvellement_prescription()
	{
		$sql =  "SELECT count(distinct(matricule)) AS nbre_renouv FROM renouvellement_medicament";
        $result = DB::SELECT($sql);
		return $result;
	}

	public function donnees_renouvellement_prescription()
	{
		$sql =  "SELECT renouvellement_medicament.date, renouvellement_medicament.matricule AS matricule,
                        adherent.nomassure AS nomassure, adherent.tel AS tel, client.nomcli AS nomcli
                 FROM renouvellement_medicament, adherent, client, police
                 WHERE renouvellement_medicament.matricule = adherent.matricule
                 AND adherent.polrempl = police.polrempl
                 AND client.numcli = police.numcli
                 GROUP BY renouvellement_medicament.date, renouvellement_medicament.matricule, adherent.nomassure, adherent.tel, client.nomcli
                ";
        $result = DB::SELECT($sql);
		return $result;
	}

	public function donnees_renouvellement_prescriptions($matricule, $date)
	{
        $group_data = ['matricule' => $matricule, 'date' => $date];
		$sql =  "SELECT pharmaprod.pr_nom AS pr_nom
                 FROM renouvellement_medicament, adherent, client, police, pharmaprod
                 WHERE renouvellement_medicament.matricule = adherent.matricule
                 AND adherent.polrempl = police.polrempl
                 AND client.numcli = police.numcli
                 AND renouvellement_medicament.pr_code = pharmaprod.pr_code
                 AND renouvellement_medicament.matricule = :matricule
                 AND renouvellement_medicament.date = :date
                 GROUP BY pharmaprod.pr_nom
                ";
        $result = DB::SELECT($sql, $group_data);
		return $result;
	}

	public function donnees_sessions_utilisateurs()
	{
		$sql =  "SELECT session_utilisa.login AS login, session_utilisa.codpresta AS codpresta, presta.nompresta AS nompresta,
                        session_utilisa.date AS date, session_utilisa.heure AS heure, user.user_first_name AS nomutilisateur
                 FROM session_utilisa
                 INNER JOIN presta ON session_utilisa.codpresta = presta.codpresta
                 INNER JOIN user ON session_utilisa.login = user.user_username
                 ";
        $result = DB::SELECT($sql);
		return $result;
	}

	public function informations_du_sinistre($num_sinistre)
	{
		$donnees = [
					'num_sinistre' => $num_sinistre
					];

		$sql = "SELECT  recepsin.*, nomcli, libfact, codtypets, regler,
		CASE
			WHEN recepsin.codmed = 0 THEN 'Aucun médecin'
			ELSE medecin.nomedecin
		END as nomedecin
		FROM  recepsin
		LEFT JOIN medecin ON recepsin.codmed = medecin.codmed and medecin.codpresta = 1,
		client,reglement,typfacture,presta
		WHERE  recepsin.numcli=client.numcli
		and recepsin.numregle=reglement.numregle
		and recepsin.codpresta =presta.codpresta
		and recepsin.numrecep =:num_sinistre
		and recepsin.valide != 1
		and reglement.regler != 1
		and reglement.remise != 1
		and recepsin.archive != 1
		and datcrea >= '2023-01-01'
		and recepsin.typfact = typfacture.typfact
		-- and recepsin.typfact != 4
		ORDER BY  datcrea DESC,numregle, recepsin.numcli ";
		$result = DB::SELECT($sql, $donnees);
		return $result;
	}

	public function montant_total_bons_saisis($numrecep)
	{
        $donnees = ['numrecep' => $numrecep];
		$sql =  "SELECT SUM(montremb) AS montant_total FROM decompt WHERE numrecep = :numrecep";
        $result = DB::SELECT($sql, $donnees);
		return $result[0]->montant_total ?? 0;
	}

	public function validation_sinistre_agent($utilisateur, $date_debut, $date_fin)
	{
        $donnees = [
                        'user_valide' => $utilisateur,
                        'date_debut' => $date_debut,
                        'date_fin' => $date_fin,
                   ];
		$sql =  "SELECT * FROM recepsin
                 INNER JOIN presta ON recepsin.codpresta = presta.codpresta
                 WHERE user_valide = :user_valide
                 AND datevalide BETWEEN :date_debut AND :date_fin
                 ORDER BY numregle";
        return DB::SELECT($sql, $donnees);
	}
    // --- AJOUT POUR LISTE DES MEDECINS ---
    public function listeMedecins()
{
    $donnees_medecins = All_model::paginate(10); // Charge seulement 10 médecins à la fois
    $bandeau = "Liste des médecins";
    return view('ajax.parametrages_divers.liste_medecins.form', compact('donnees_medecins', 'bandeau'));
}

	public function maj_photos_g4s()
	{

		$sql = "SELECT * FROM equivals WHERE nvo_matr LIKE '1284%'";
        $result = DB::SELECT($sql);
        return $result;
	}

	/**
	 * Obtient le nombre de bénéficiaires par filiation par produit
	 * @return array
	 */
	public function get_nombre_beneficiaires_par_filiation_par_produit()
	{
		$sql = "SELECT
					f.libfiliation,
					p.libprod,
					COUNT(a.matricule) as nombre_beneficiaires
				FROM adherent a
				INNER JOIN filiation f ON a.codefiliation = f.codefiliation
				INner JOIN produit p ON a.codprod = p.codprod
				WHERE a.datret IS NULL
				AND a.carte = 0
				GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
				ORDER BY f.libfiliation, p.libprod";

		$result = DB::SELECT($sql);
		return $result;
	}

	/**
	 * Obtient les consommations par produit selon la société choisie
	 * @param string $societe Code de la société
	 * @param string $date_debut Date de début de la période
	 * @param string $date_fin Date de fin de la période
	 * @return array
	 */
	public function get_consommations_par_produit_par_societe($societe = null, $date_debut = null, $date_fin = null)
	{
		$where_conditions = [];
		$donnees = [];

		// Ajouter la condition de société si spécifiée
		if ($societe) {
			$where_conditions[] = "c.numcli = :societe";
			$donnees['societe'] = $societe;
		}

		// Ajouter les conditions de date si spécifiées
		if ($date_debut) {
			$where_conditions[] = "r.datcrea >= :date_debut";
			$donnees['date_debut'] = $date_debut;
		}

		if ($date_fin) {
			$where_conditions[] = "r.datcrea <= :date_fin";
			$donnees['date_fin'] = $date_fin;
		}

		$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

		$sql = "SELECT
					p.libprod,
					COUNT(DISTINCT r.numrecep) as nombre_consommations,
					COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
					SUM(d.montremb) as montant_total
				FROM recepsin r
				INNER JOIN client c ON r.numcli = c.numcli
				INNER JOIN police pol ON c.numcli = pol.numcli
				INNER JOIN adherent a ON pol.polrempl = a.polrempl
				INNER JOIN produit p ON a.codprod = p.codprod
				INNER JOIN reglement reg ON r.numregle = reg.numregle
				INNER JOIN decompt d ON r.numrecep = d.numrecep
				$where_clause
				AND r.valide != 1
				AND reg.regler != 1
				AND reg.remise != 1
				AND r.archive != 1
				GROUP BY p.codprod, p.libprod
				ORDER BY p.libprod";

		$result = DB::SELECT($sql, $donnees);
		return $result;
	}


}
