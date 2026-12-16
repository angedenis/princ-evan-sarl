<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class admin_model extends Model
{
	public function get_user_by_id($id) {
		$query = $this->db->get_where('user', array('user_id' => $id));
		return $query->row_array();
	}

	public function get_user_by_name($name) {
		$this->db->where('user_username', $name);
		return $this->db->get('user')->result();
	}

	public function get_users_liste() {
		$query = $this->db->query("SELECT * FROM `user` ORDER BY `user_username` ASC");
		return $query->result_array();
	}

    public function get_users_siege() {
        $query = $this->db->query("SELECT * FROM `user` WHERE user_codpresta=1 and user_actif=0 ORDER BY `user_username` ASC");
        return $query->result_array();
    }

    public function get_pharma_prod() {
        $query = $this->db->query("SELECT * FROM `pharmaprod` ORDER BY `pr_nom` ASC");
        return $query->result_array();
    }

    public function get_infos_cheque($codbanq,$numcheq) {
        $query = $this->db->query("SELECT presta.codpresta,libelcheq,datecrea
                                            from presta,reglement,recepsin
                                            where presta.codpresta=recepsin.codpresta
                                            and reglement.numregle=recepsin.numregle
                                            and codbanq='$codbanq' and numcheq='$numcheq'");
        return $query->row_array();
    }

    public function get_preleve_banque($client,$banque) {
        $query = $this->db->query("SELECT * FROM banque, adherent, police, client
                                                          WHERE banque.codbanq = adherent.codbanq
                                                          AND adherent.polrempl = police.polrempl
                                                          AND police.numcli = client.numcli
                                                          AND banque.codbanq = '$banque'
                                                          AND client.numcli = '$client'
                                                          AND client.pub = '1'
                                                          AND adherent.preleve = '1'
                                                          AND adherent.prebanc = '1'
                                                          ORDER BY police.polrempl ASC");
        return $query->result_array();
    }

    public function get_preleve_solde($client) {
        $query = $this->db->query("SELECT * FROM banque, adherent, police, client
                                                          WHERE banque.codbanq = adherent.codbanq
                                                          AND adherent.polrempl = police.polrempl
                                                          AND police.numcli = client.numcli
                                                          AND client.numcli = '$client'
                                                          AND client.pub = '1'
                                                          AND adherent.preleve = '1'
                                                          AND adherent.prebanc = '0'
                                                          ORDER BY police.polrempl ASC");
        return $query->result_array();
    }

    public function get_situation_sortie_mat($matricule)
    {
        if(!empty($matricule))
        {
            $sql = "SELECT * FROM gestionbon
                    WHERE matricule = '$matricule'
                    AND pliasse > 0
                    AND dliasse > 0
                    ORDER BY dateremise DESC";
        }

        $result = DB::select($sql);
        return $result;
    }

    public function get_situation_sortie_presta($codpresta)
    {
        if(!empty($codpresta))
        {
            $sql = "SELECT * FROM gestionbon
                    WHERE codpresta = '$codpresta'
                    AND pliasse > 0
                    AND dliasse > 0
                    ORDER BY dateremise DESC";


        }

        $result = DB::select($sql);
        return $result;
    }


    public function get_dossiers($date_remise,$type_dossier) {

        if($type_dossier == 1)
        {
            $query = $this->db->query("SELECT DISTINCT reglement.numregle, reglement.numcheq , reglement.dateremise, recepsin.codpresta, presta.nompresta FROM recepsin, reglement, presta WHERE presta.codpresta=recepsin.codpresta AND recepsin.numregle= reglement.numregle AND recepsin.archive =0 AND reglement.numregle LIKE 'C%' AND reglement.numcheq IS NOT NULL AND reglement.dateremise = '$date_remise' AND presta.codecateg != 6");
        }

        if($type_dossier == 3)
        {
            $query = $this->db->query("SELECT DISTINCT reglement.numregle, reglement.numcheq , reglement.dateremise, recepsin.codpresta, presta.nompresta FROM recepsin, reglement, presta WHERE presta.codpresta=recepsin.codpresta AND recepsin.numregle= reglement.numregle AND recepsin.archive =0 AND reglement.numregle LIKE 'C%' AND reglement.numcheq IS NOT NULL AND reglement.dateremise = '$date_remise' AND presta.codecateg = 6");
        }

        return $query->result_array();
    }

    public function get_bon_codeaff($numbon,$codeaffection) {
        $query = $this->db->query("SELECT * FROM soin WHERE numbon = $numbon AND codeaff = '$codeaffection'");
        return $query->row_array();
    }

    public function get_infos_reglement($codbanq,$numcheq) {
        $query = $this->db->query("SELECT distinct(reglement.numregle), libcourt,montregle
                                                    FROM reglement, recepsin, presta,banque
                                                    WHERE reglement.numregle = recepsin.numregle
                                                    AND recepsin.codpresta = presta.codpresta
                                                    and reglement.codbanq=banque.codbanq
                                                    AND numcheq =  '$numcheq'
                                                    AND reglement.codbanq = '".$codbanq."'");
        return $query->result_array();
    }

    public function get_prestataires_liste() {
        $query = $this->db->query("SELECT * FROM `presta` WHERE actif = 1 ORDER BY `codecateg` DESC");
        return $query->result_array();
    }

	public function get_sessions_liste() {
		$query = $this->db->query("SELECT * FROM `session` ORDER BY `last_activity` DESC");
		return $query->result_array();
	}

	public function oneness_control($user_username='') {
		$query = $this->db->get_where('user', array('user_username' => $user_username));
		$row = $query->row_array();
		if ($row) return FALSE;
		else return TRUE;
	}

	////////BACKUP RESTORE/////////
    function create_backup($type) {
        $this->load->dbutil();


        $options = array(
            'format' => 'txt', // gzip, zip, txt
            'add_drop' => TRUE, // Whether to add DROP TABLE statements to backup file
            'add_insert' => TRUE, // Whether to add INSERT data to backup file
            'newline' => "\n"               // Newline character used in backup file
        );


        if ($type == 'all') {
            $tables = array('');
            $file_name = 'system_backup';
        } else {
            $tables = array('tables' => array($type));
            $file_name = 'backup_' . $type;
        }

        $backup = & $this->dbutil->backup(array_merge($options, $tables));


        $this->load->helper('download');
        force_download($file_name . '.sql', $backup);
    }

    /////////RESTORE TOTAL DB/ DB TABLE FROM UPLOADED BACKUP SQL FILE//////////
    function restore_backup() {
        move_uploaded_file($_FILES['userfile']['tmp_name'], 'uploads/data_backup/backup.sql');
        $this->load->dbutil();

        $prefs = array(
            'filepath' => 'uploads/data_backup/backup.sql',
            'delete_after_upload' => TRUE,
            'delimiter' => ';'
        );
        $restore = & $this->dbutil->restore($prefs);
        unlink($prefs['filepath']);
    }

    /////////DELETE DATA FROM TABLES///////////////
    function truncate($type) {
        if ($type == 'all') {
            $this->db->truncate('adherent');
            $this->db->truncate('bon');
            $this->db->truncate('soin');
            $this->db->truncate('medicservis');
            $this->db->truncate('detailmedics');
            $this->db->truncate('recepsin');
        } else {
            $this->db->truncate($type);
        }
    }


    function get_image_url($type = '', $id = '')
    {
        $photo = url('imagesogemad/'.$id.'.png');
        if(!File::exists($photo)){$photo = url('uploads/default.png');}
        return $photo;
    }


    function get_image_url_bis($type = '', $id = '') {

        //$rep = $this->config->item('image_assure_url') ;

        $rep = "https://www.caresogemad.net/" ;

        $headers= @get_headers($rep);///verification du lien


        if((strpos($headers[0],'404') === false)){
            $image_url = $rep.$type.'/'.$id.'.png';
            if($id == 'S'){
                $image_url = url('uploads/default.png');
            }
        }else{
            if (file_exists('uploads/'.$type.'/'.$id.'.jpg')){
                $image_url = url('uploads/'.$type.'/'.$id.'.jpg');
            }else{
                $image_url = url('uploads/default.png');
            }
        }
        return $image_url;
    }

    function get_archive_url($type = '', $id = '') {

        $rep = $this->config->item('image_archive_url') ;

        $url= $rep.$type.'/'.$id.'.jpeg';

         if (file_exists('../'.$type.'/'.$id.'.jpeg'))
         //if(false!==file($url))
         {
            $image_url = '../'.$type.'/'.$id.'.jpeg';
            //$image_url = $url ;
         }
         else
         {
            $image_url = '';
         }

        return $image_url;
    }

    public function photo_file_delete($type = '', $id = '') {

       //$rep = $this->config->item('image_assure_url') ;

        //$file = $rep.$type.'/'. $id ;

        $lien = '../imagesogemad/'.$id ;

        if(!empty($lien.'.png'))
        {
            unlink($lien.'.png');
            return TRUE;
        }
         elseif (!empty($lien.'.jpg')) {
            unlink($lien.'.jpg');
            return TRUE;
        } elseif (!empty($lien.'.gif')) {
            unlink($lien.'.gif');
            return TRUE;
        }
        return FALSE;

    }

    public function get_conso_mensuelle_famille($numfamille)
    {
        $group_data = array('numfam' => $numfamille);

        $sql = "SELECT matricule FROM adherent WHERE numfam = :numfam";

        $query = DB::select($sql, $group_data);

        $consommation_F = 0;

        foreach ($query  as $key => $value) {

            $data = array('matricule' => $value->matricule);

            $sql = "SELECT SUM(partsogemad) AS PARTSOGEMAD FROM medicservis
                    WHERE matricule = :matricule
                    AND EXTRACT(YEAR FROM Dateservi) = EXTRACT(YEAR FROM now())
                    AND EXTRACT(MONTH FROM Dateservi) = EXTRACT(MONTH FROM now())";

            $result_query = DB::select($sql, $data);

            $consommation_F = $consommation_F + (isset($result_query[0]->PARTSOGEMAD) && $result_query[0]->PARTSOGEMAD !== null ? $result_query[0]->PARTSOGEMAD : 0);

        }

        return $consommation_F ;
    }

    public function get_conso_annuelle_famille($numfamille)
    {
        $group_data = array('numfam' => $numfamille);

        $sql = "SELECT matricule FROM adherent WHERE numfam = :numfam";

        $query = DB::select($sql, $group_data);

        $consommation_F = 0;

        foreach ($query  as $key => $value) {

            $data = array('matricule' => $value->matricule);

            $sql = "SELECT SUM(partsogemad) AS PARTSOGEMAD FROM medicservis
                    WHERE matricule = :matricule
                    AND EXTRACT(YEAR FROM Dateservi) = EXTRACT(YEAR FROM now())";


            $result_query = DB::select($sql, $data);

            $consommation_F = $consommation_F + (isset($result_query[0]->PARTSOGEMAD) && $result_query[0]->PARTSOGEMAD !== null ? $result_query[0]->PARTSOGEMAD : 0);

        }

        return $consommation_F ;
    }


    public function get_plafond_pharmacie($matricule)
    {
        $group_data = array('matricule' => $matricule);

        $sql = "SELECT plafpharmacie,plafannuelpharm,polrempl,codprod,plafond_mensuel_fam,plafond_annuel_fam FROM adherent WHERE matricule = :matricule";

        $result = DB::select($sql, $group_data);

        return $result ;
    }

    public function get_client_sans_produit()
    {
        $sql = "SELECT * FROM client WHERE numcli not in (SELECT numcli FROM produit) AND numcli in (SELECT numcli FROM police)";

        $query = $this->db->query($sql);

        return $query->result_array();
    }

    public function get_typegarantie()
    {
        $sql = "SELECT * FROM typgarantie WHERE codtypgar <> 'NR'";

        $query = $this->db->query($sql);

        return $query->result_array();
    }

    public function verif_garantieproduit($codprod,$codtypgar)
    {
        $group_data = array('codprod' => $codprod,'codtypgar' => $codtypgar);

        $sql = "SELECT * FROM garantieproduit  WHERE codprod = ? AND codtypgar = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_matricules_famille($numfam)
    {
        $group_data = array('numfam' => $numfam);

        $sql = "SELECT * FROM adherent WHERE numfam = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_plafond_garantieprod($codprod,$codtypgar)
    {
        $group_data = array('codprod' => $codprod,'codtypgar' => $codtypgar);

        $sql = "SELECT * FROM garantieproduit WHERE codprod = ? AND codtypgar = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_conso_mensuelle($matricule)
    {
        $group_data = array('matricule' => $matricule);

        $sql = "SELECT SUM(partsogemad) AS PARTSOGEMAD
            FROM medicservis
            WHERE matricule = :matricule
            AND EXTRACT(YEAR FROM dateservi) = EXTRACT(YEAR FROM now())
            AND EXTRACT(MONTH FROM dateservi) = EXTRACT(MONTH FROM now())";

        $result = DB::select($sql, $group_data);

        return $result ;
    }

    public function get_conso_annuelle($matricule)
    {
        $group_data = array('matricule' => $matricule);

        $sql = "SELECT SUM(partsogemad) AS PARTSOGEMAD
                FROM medicservis
                WHERE matricule = :matricule
                AND EXTRACT(YEAR FROM dateservi) = EXTRACT(YEAR FROM now())";

        $result = DB::select($sql, $group_data);

        return $result;
    }

    public function get_trace_gestionbon($numbon)
    {
        $group_data = array('numbon' => $numbon);
        $sql = "SELECT gestionbon.codesortie,tdetailbon.numbon,gestionbon.codpresta,gestionbon.matricule,gestionbon.codsit,gestionbon.cotypbon,gestionbon.pliasse,gestionbon.dliasse,gestionbon.dateremise,gestionbon.qtitesortie
        FROM gestionbon, tdetailbon
        WHERE gestionbon.codesortie = tdetailbon.codesortie
        AND tdetailbon.numbon = :numbon LIMIT 1";
        $query = DB::select($sql, $group_data);
        return $query;
    }

    public function get_trace_gestionbon_service($numbon,$codpresta,$codservice)
    {
        $group_data = array(
                    'numbon' => $numbon,
                    'codpresta' => $codpresta,
                    'codeservice' => $codservice
            );
        $sql = "SELECT tdetailbon.numbon,gestionbon.codpresta,gestionbon.matricule,gestionbon.codsit FROM gestionbon,tdetailbon WHERE gestionbon.codesortie = tdetailbon.codesortie AND tdetailbon.numbon = ? AND gestionbon.codpresta = ? AND gestionbon.codeservice = ?";
        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_presta_gestionbon($numbon,$codpresta)
    {
        $group_data = array(
                    'numbon' => $numbon,
                    'codpresta' => $codpresta
            );
        $sql = "SELECT tdetailbon.numbon FROM gestionbon,tdetailbon WHERE gestionbon.codesortie = tdetailbon.codesortie AND tdetailbon.numbon = ? AND gestionbon.codpresta = ?";
        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_situation_bon($numbon)
    {
        $group_data = array(
                    'numbon' => $numbon
            );
        $sql = "SELECT numbon,annule FROM bon WHERE numbon = ?";
        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_assure_habilite($matricule)
    {
        $group_data = array(
                    'codtypgar' => 'CONS',
                    'matricule' => $matricule
            );
        $sql = "SELECT adherent.matricule, adherent.nomassure, adherent.datenais,adherent.codefiliation,

                    adherent.polrempl, client.nomcli, produit.codprod,produit.libprod, client.codcomp,type_tarif , garantieproduit. *

                    FROM adherent, police, client, produit, garantieproduit

                    WHERE adherent.codprod = produit.codprod

                    AND produit.codprod = garantieproduit.codprod

                    AND adherent.polrempl = police.polrempl

                    AND police.numcli = client.numcli

                    AND garantieproduit.codtypgar = :codtypgar

                    AND adherent.matricule = :matricule";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_infos_tarif($tabletarif,$codprod,$codpresta)
    {
        $group_data = array(
                    'codprod' => $codprod,
                    'codpresta' => $codpresta
            );
        $sql = "SELECT $tabletarif.mtjour,$tabletarif.forfait,$tabletarif.mtnjnf,$tabletarif.mtprof,garantie.codgaran,garantie.libgaran FROM $tabletarif,garantie WHERE $tabletarif.codgaran=garantie.codgaran AND garantie.pratique=1  AND $tabletarif.codprod=? AND  $tabletarif.codpresta=? GROUP BY garantie.libgaran";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_my_tarif($my_tarifpresta,$codegaran,$codproduit,$prestataire)
    {
        $group_data = array(
                    'codgaran' => $codegaran,
                    'codprod' => $codproduit,
                    'codpresta' => $prestataire
            );
        $sql = "SELECT mtjour,mtnjnf,mtprof FROM $my_tarifpresta WHERE codgaran = ? AND codprod = ? AND codpresta = ? limit 1";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_garantie($tabletarif,$codprod,$codpresta)
    {
        $group_data = array(
                    'codprod' => $codprod,
                    'codpresta' => $codpresta
            );
        $sql = "SELECT $tabletarif.mtjour,$tabletarif.forfait,$tabletarif.mtnjnf,$tabletarif.mtprof,garantie.codgaran,garantie.libgaran FROM $tabletarif,garantie WHERE $tabletarif.codgaran=garantie.codgaran AND garantie.pratique=1  AND $tabletarif.codprod=? AND  $tabletarif.codpresta=? ORDER BY garantie.libgaran";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_infos_affection()
    {
        $sql = "SELECT codeaff FROM affection WHERE codeaff <> 'NR' ORDER BY codeaff";
        $query = DB::select($sql);
        return $query;
    }

    function search_infos_param($title,$table,$param){

        if($table == 'medecin')
        {
            $this->db->like('nomedecin', $title , 'both');
            $this->db->where('codpresta', $param);
            $this->db->order_by('nomedecin', 'ASC');
           return $this->db->get('medecin')->result_array();
        }

        if($table == 'pharmaprod')
        {
            $this->db->like('pr_nom', $title , 'both');
            $this->db->where('pr_code', $param);
            $this->db->order_by('pr_nom', 'ASC');
           return $this->db->get('pharmaprod')->result_array();
        }
    }

    function search_infos($title,$table){

        if($table == 'pharmaprod')
        {
            $this->db->like('pr_nom', $title , 'both');
            $this->db->order_by('pr_nom', 'ASC');
           return $this->db->get('pharmaprod')->result_array();
        }

              if($table == 'produit')
        {
            $this->db->like('libprod', $title , 'both');
            $this->db->order_by('libprod', 'ASC');
           return $this->db->get('produit')->result_array();
        }

        if($table == 'adherent')
        {
            $group_data = array('nomassure' => $title.'%');

            /*$this->db->like('nomassure', $title , 'both');
            $this->db->order_by('nomassure', 'ASC');
           return $this->db->get('adherent')->result_array();*/

         $sql = "SELECT nomassure,numfam,nomcli FROM adherent,client,police  WHERE datret IS NULL AND adherent.polrempl=police.polrempl AND client.numcli=police.numcli AND nomassure LIKE ? order by nomassure";

         $query = $this->db->query($sql, $group_data);

          return $query->result_array();

        }
    }

    public function get_infos_cons($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT garantieproduit.tauxpol,adherent.sexe,adherent.codefiliation,adherent.datenais
                                        FROM garantieproduit,adherent
                                        WHERE adherent.codprod = garantieproduit.codprod
                                        and adherent.matricule = ?
                                        and garantieproduit.codtypgar='CONS'";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_adherent($numfam)
    {
        $group_data = array(
                    'numfam' => $numfam
            );
        $sql = "SELECT adherent. * , produit.codprod, produit.libprod, produit.mtprod, police.polrempl,police.numpol,police.dateff,police.datech,client.numcli,client.nomcli,compagnie.codcomp, compagnie.libcomp, commerciaux.codcom, commerciaux.nomcom,client.pub

                FROM adherent

                LEFT OUTER JOIN produit ON adherent.codprod = produit.codprod

                LEFT OUTER JOIN police ON adherent.polrempl = police.polrempl

                LEFT OUTER JOIN client ON police.numcli = client.numcli

                LEFT OUTER JOIN compagnie ON client.codcomp = compagnie.codcomp

                LEFT OUTER JOIN commerciaux ON commerciaux.codcom = adherent.codcom

                WHERE adherent.numfam = ?

                AND adherent.numembr = 1
                ";


        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_famille($numfam,$nummembre)
    {
        $group_data = array('numfam' => $numfam,'numembr' => $nummembre);

        $sql = "SELECT adherent. * , produit.codprod, produit.libprod, produit.mtprod, police.polrempl,police.numpol,police.dateff,police.datech,client.numcli,client.nomcli,compagnie.codcomp, compagnie.libcomp, commerciaux.codcom, commerciaux.nomcom,client.pub

                FROM adherent

                LEFT OUTER JOIN produit ON adherent.codprod = produit.codprod

                LEFT OUTER JOIN police ON adherent.polrempl = police.polrempl

                LEFT OUTER JOIN client ON police.numcli = client.numcli

                LEFT OUTER JOIN compagnie ON client.codcomp = compagnie.codcomp

                LEFT OUTER JOIN commerciaux ON commerciaux.codcom = adherent.codcom

                WHERE adherent.numfam = ?

                AND adherent.numembr = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_pathochronique($matricule)
    {
        $group_data = array('matricule' => $matricule);

        $sql = "SELECT * FROM  patho_declare,pathologie WHERE patho_declare.codpat = pathologie.codpat AND patho_declare.matricule = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_info_use_bon($codpresta,$numbon)
    {
        $group_data = array(
                    'codpresta' => $codpresta,
                    'numbon' => $numbon
            );
        $sql = "SELECT codpresta, cotypbon, nomporteur,qtitesortie,dateremise,pliasse,dliasse,codesortie FROM  gestionbon WHERE gestionbon.codpresta= ? AND dliasse = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_info_print_bon($numbon)
    {
        $group_data = array(
                    'numbon' => $numbon
            );
        $sql = "SELECT bon.*,medecin.nomedecin,presta.nompresta
                                            FROM bon,medecin,presta
                                            WHERE bon.codmed = medecin.codmed
                                            AND  bon.codpresta = presta.codpresta
                                            AND numbon = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }


    public function get_info_print_bon_new_gestion($numbon)
    {
        $group_data = array(
                    'numbon' => $numbon
            );
        $sql = "SELECT bon.*,presta.nompresta
                                            FROM bon,medecin,presta
                                            WHERE bon.codpresta = presta.codpresta
                                            AND numbon = :numbon";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_user_print_bon($login)
    {
        $group_data = array(
                    'user_username' => $login
            );
        $sql = "SELECT user_first_name,user_last_name FROM user WHERE user_username = :user_username";

        $query = DB::select($sql,$group_data);
        return $query;
    }


    public function get_infos_assure_bon($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT adherent.matricule, adherent.nomassure, adherent.datenais, adherent.polrempl,adherent.numfam, adherent.sexe, adherent.codprod, client.nomcli, produit.libprod, garantieproduit. *
            FROM adherent, police, client, produit, garantieproduit
            WHERE adherent.codprod = produit.codprod
            AND garantieproduit.codprod = produit.codprod
            AND adherent.polrempl = police.polrempl
            AND client.numcli = police.numcli
            AND adherent.matricule = :matricule";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_assure_principal($numfam, $codprod)
    {
        /*$sql = "SELECT adherent.nomassure AS nomassure, adherent.numfam AS numfam FROM adherent WHERE codefiliation = 1 AND numfam = '$numfam' AND codprod = '$codprod'";
        $query = DB::select($sql);
        return $query;*/

        $group_data = array('numfam' => $numfam);
		$sql = "SELECT nomassure,matricule,tel
                FROM adherent
                WHERE numfam= :numfam
                and numembr like '%1'";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_patho_declare($codpatho,$matricule)
    {
        $sql = "SELECT * FROM patho_declare WHERE codpat IN ('".$codpatho."') AND matricule = '".$matricule."'";

        $query = $this->db->query($sql);

        return $query->row_array();
    }

    public function get_patho_soigne($pr_code)
    {
        $group_data = array(
                    'pr_code' => $pr_code
            );
        $sql = "SELECT codpat FROM patho_soigne WHERE pr_code = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_unique_pharma_prod($pr_code)
    {
        $group_data = array(
                    'pr_code' => $pr_code
            );
        $sql = "SELECT pr_nom FROM pharmaprod WHERE pr_code = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

     public function get_taux_assure($codprod)
    {
        $group_data = array('codprod' => $codprod,'codtypgar' => 'PHA');

        $sql = "SELECT * FROM garantieproduit WHERE codprod = :codprod AND codtypgar = :codtypgar";
        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_cons_idem($matricule,$codgaran)
    {
        $dateDuJour = date('Y-m-d');

        $group_data = array(
                    'matricule' => $matricule,
                    'codgaran' => $codgaran,
                    'datebon' => $dateDuJour,
                    'annule' => false,
                    'montant' => 0,
                    'partsog' => 0
            );
        $sql = "SELECT * FROM bon WHERE matricule = ? AND codgaran = ? AND datebon::date = ? AND annule = ? AND montant > ? AND partsog > ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    /*public function bon_moins_de_4jrs($matricule)
    {
        $dateDuJour = date('Y-m-d');

        $group_data = array('annule' => 0,
                    'matricule' => $matricule
                    );

        $sql = "SELECT count(numbon) as nbreDeBonJour,max(datebon) as dateMax
                FROM bon
                WHERE DATEDIFF( NOW(),datebon) < 4
                AND annule =?
                AND matricule = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }*/

    public function bon_moins_de_4jrs($matricule,$codgaran)
    {

        $group_data = array('codgaran' => $codgaran,
                            'annule' => 0,
                            'matricule' => $matricule
                    );

        $sql = "SELECT count(numbon) as nbreDeBonJour
                FROM bon
                WHERE codgaran = ?
                AND annule =?
                AND matricule = ?
                AND DATEDIFF(NOW(),datebon) < 4";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }


     public function get_nbre_bon_journalier($matricule)
    {
        $dateDuJour = date('Y-m-d');

        $group_data = array(
                    'matricule' => $matricule,
                    'datebon' => $dateDuJour
            );
        $sql = "SELECT count(numbon) as nbreDeBonJour,max(datebon) as dateMax FROM bon WHERE matricule = ? AND datebon::date = ? AND annule = false";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_nbre_bon_hebdo($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT count(numbon) as nbreDeBon,max(datebon) as dateMax FROM bon WHERE matricule = ? AND EXTRACT(WEEK FROM datebon) = EXTRACT(WEEK FROM now()) AND annule = false";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_adherent($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT patho_chronique,taux_majoration,accord_patho,date_debut_patho,date_fin_patho FROM adherent WHERE matricule = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_ville_cons($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT DISTINCT ville
                FROM bon,presta
                WHERE matricule = ?
                AND NOW() - datebon <= interval '15 days'
                AND bon.codpresta = presta.codpresta and annule = false AND partsog >0";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_ville_cons_null($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT DISTINCT ville
                FROM bon,presta
                WHERE matricule = ?
                AND NOW() - datebon <= interval '15 days'
                AND bon.codpresta = presta.codpresta and annule = false";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_max_bon_facture($matricule,$codegaran)
    {
        $group_data = array(
                    'matricule' => $matricule,
                    'codegaran' => $codegaran
            );
        $sql = "SELECT codpresta,codgaran,datebon
                FROM bon
                WHERE matricule = ?
                AND codgaran = ?
                AND DATEDIFF(NOW(),datebon) <=15 AND annule = false";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

     public function get_infos_simple_garantie($codgaran)
    {
        $group_data = array(
                    'codgaran' => $codgaran
            );
        $sql = "SELECT libgaran FROM garantie WHERE codgaran = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

     public function get_nbre_bon_mensuel($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT count(numbon) as nbreDeBon,max(datebon) as dateMax FROM bon WHERE matricule = ? AND EXTRACT(YEAR FROM datebon) = EXTRACT(YEAR FROM now()) AND EXTRACT(MONTH FROM datebon) = EXTRACT(MONTH FROM now()) AND annule = false";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

     public function get_nbre_bon_mensuel_autre($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule
            );
        $sql = "SELECT count(numbon) as nbreDeBon,max(datebon) as dateMax FROM bon WHERE matricule = ? AND EXTRACT(YEAR FROM datebon) = EXTRACT(YEAR FROM now()) AND EXTRACT(MONTH FROM datebon) = EXTRACT(MONTH FROM now()) AND annule = false AND partsog > 0";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

     public function get_simple_gestion_bon($codeprestataire,$date_new_gestion)
    {
        $group_data = array(
                    'codpresta' => $codeprestataire,
                    'dateremise' => $date_new_gestion
            );
        $sql = "SELECT codpresta, cotypbon, nomporteur,qtitesortie,dateremise,pliasse,dliasse
                FROM  gestionbon
                WHERE codpresta = :codpresta
                AND dateremise >= :dateremise
                AND bonutilise = 0
                ORDER BY dateremise DESC";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_gestion_bon($codeprestataire,$date_new_gestion,$codeservice)
    {
        $group_data = array(
                    'codeservice' => $codeservice,
                    'codpresta' => $codeprestataire,
                    'dateremise' => $date_new_gestion
            );

        $sql = "SELECT codpresta, cotypbon, nomporteur,qtitesortie,dateremise,pliasse,dliasse
                FROM  gestionbon
                WHERE codeservice = :codeservice
                AND codpresta = :codpresta
                AND dateremise >= :dateremise
                AND bonutilise = 0 ORDER BY  dateremise DESC";

        $result = DB::select($sql, $group_data);
        return $result;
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

    public function get_bon_utilise($param_1,$param_2)
    {
        $group_data = array(
                    'pattern_bon' => $this->bonNumeroPattern($param_1),
                    'numero_debut' => extraire_numero_bon($param_1),
                    'numero_fin' => extraire_numero_bon($param_2)
            );

        $sql = "SELECT count(numbon) AS nbreDeBon
                FROM bon
                WHERE TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_seuil_bon($param)
    {
        $group_data = array(
                    'codtypbon' => $param
            );

        $sql = "SELECT seuil
               FROM typebon
               WHERE codtypbon = :codtypbon";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_bon_non_annule($param_1,$param_2)
    {
        $group_data = array(
                    'pattern_bon' => $this->bonNumeroPattern($param_1),
                    'numero_debut' => extraire_numero_bon($param_1),
                    'numero_fin' => extraire_numero_bon($param_2)
            );

        $sql = "SELECT count(numbon) as nbrebon
                FROM bon
                WHERE annule=0
                AND TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_bon_annule($param_1,$param_2)
    {
        $group_data = array(
                    'pattern_bon' => $this->bonNumeroPattern($param_1),
                    'numero_debut' => extraire_numero_bon($param_1),
                    'numero_fin' => extraire_numero_bon($param_2)
            );

        $sql = "SELECT count(numbon) as nbrebon
                FROM bon
                WHERE annule=1
                AND TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_dernier_bon($param_1,$param_2)
    {
        $group_data = array(
                    'pattern_bon' => $this->bonNumeroPattern($param_1),
                    'numero_debut' => extraire_numero_bon($param_1),
                    'numero_fin' => extraire_numero_bon($param_2)
            );

        $sql = "SELECT MAX(" . $this->bonNumeroExpression('numbon') . ") as maxbon
                FROM bon
                WHERE TRIM(numbon) REGEXP :pattern_bon
                AND " . $this->bonNumeroExpression('numbon') . " BETWEEN :numero_debut AND :numero_fin";

        $result = DB::select($sql, $group_data);
        return $result;
    }

    public function get_bon_consultation($matricule)
    {
        $codpresta = session()->get('userdata')['user_codpresta'];

        $group_data = array(
                    'codpresta' => $codpresta,
                    'matricule' => $matricule
            );

        $sql = "SELECT * FROM bon
                        WHERE DATEDIFF( NOW(),datebon) < 1
                        AND codpresta = :codpresta
                        AND matricule = :matricule
                        AND annule = '0'
                        ORDER BY numbon";

        $result = DB::select($sql, $group_data);
        return $result;
    }

     public function get_save_prestabon($numbon)
    {
        $codpresta = session()->get('userdata')['user_codpresta'];

        $group_data = array(
                    'codpresta' => $codpresta,
                    'numbon' => $numbon
            );

        $sql = "SELECT numbon,annule FROM bon
                        WHERE codpresta = :codpresta
                        AND numbon = :numbon";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_valeur_z()
    {
        $codpresta = session()->get('userdata')['user_codpresta'];

        $group_data = array(
                    'codpresta' => $codpresta,
                    'codgaran' => 'Z'
            );

        $sql = "SELECT mtjour
                FROM tarifpresta
                WHERE codpresta = ?
                AND codgaran = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_valeur_b()
    {
        $codpresta = $this->session->userdata('user_codpresta');

        $group_data = array(
                    'codpresta' => $codpresta,
                    'codgaran' => 'B'
            );

        $sql = "SELECT mtjour
                FROM tarifpresta
                WHERE codpresta = ?
                AND codgaran = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_valeur($table,$codpresta,$codgaran,$codprod)
    {
        $group_data = array(
                    'codpresta' => $codpresta,
                    'codgaran' => $codgaran,
                    'codprod' => $codprod);

        $sql = "SELECT mtjour
                FROM $table
                WHERE codpresta = :codpresta
                AND codgaran = :codgaran
                AND codprod = :codprod";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_valeur_simple($table,$codpresta,$codgaran)
    {
        $group_data = array(
                    'codpresta' => $codpresta,
                    'codgaran' => $codgaran);

        $sql = "SELECT mtjour
                FROM $table
                WHERE codpresta = :codpresta
                AND codgaran = :codgaran";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_affection_soin($numbon)
    {
        $group_data = array('numbon' => $numbon);
        $sql = "SELECT DISTINCT codeaff FROM soin WHERE numbon = :numbon";
        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_affection_soinpharma($numbon)
    {
        $group_data = array('numbon' => $numbon);

        $sql = "SELECT DISTINCT codeaff
                FROM soin_pharma
                WHERE numbon= :numbon";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_infos_biologie()
    {
        $group_data = array(
                    'numexam' => 'b'.'%'
            );
        $sql = "SELECT *
                FROM examen
                WHERE numexam LIKE ? ORDER BY denomination";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    /*public function get_infos_imagerie()
    {
        $codpresta = $this->session->userdata('user_codpresta');

        if($codpresta == 'S354C')//LA CLINIQUE LE FROMAGER-GAGNOA N'A PAS DROIT AUX IMAGERIES DE TYPE RADIOGRAPHIE
        {
            $group_data = array(
                    'denomination' => 'ECHOGRAPHIE'.'%'
            );

            $sql = "SELECT *
                    FROM examen
                    WHERE denomination LIKE ? ORDER BY denomination";
        }
        else
        {
             $group_data = array(
                    'numexam' => 'z'.'%',
                    'numexam' => 'y'.'%'
            );

            $sql = "SELECT *
                    FROM examen
                    WHERE numexam LIKE ?
                    OR numexam LIKE ? ORDER BY denomination";
       }

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }*/

    public function get_infos_imagerie()
    {
         $sql = "SELECT *
                    FROM examen
                    WHERE codfamexam = 'Y'
                    OR codfamexam = 'Z' ORDER BY denomination";

        $query = $this->db->query($sql);

        return $query->result_array();
    }

    public function get_nbre_bonbio($matricule,$typedemande)
    {
        $codpresta = $this->session->userdata('user_codpresta');

        if($typedemande == 'biologie')
        {
            $decoupe = 'ANA' ;
        }

        if($typedemande == 'imagerie')
        {
            $decoupe = 'RADIO' ;
        }

        $group_data = array(
                    'matricule' => $matricule,
                    'numbonanal' => $decoupe.'%'
            );

        $sql = "SELECT count(numbonanal) as nbreDeBon,max(datetraite) as dateMax
            FROM bondanalyse
            WHERE matricule = ?
            AND numbonanal like ?
            AND EXTRACT(YEAR FROM datetraite) = EXTRACT(YEAR FROM now())
            AND EXTRACT(MONTH FROM datetraite) = EXTRACT(MONTH FROM now())";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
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

        $sql = "SELECT max($id_name) AS maxi
                FROM $table
                WHERE $id_name like ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }
    
    public function get_nbre_jour($numero)
    {
        $sql = "SELECT DATEDIFF(CURDATE(), DATE(datebon)) AS jour
            FROM bon
            WHERE numbon = ?";
        return DB::select($sql, [$numero]);
    }

    // public function get_nbre_jour($numero)
    // {
    //     $sql = "SELECT (NOW()::date - datebon::date) AS jour
    //         FROM bon
    //         WHERE numbon = '$numero'";
    //     $query = DB::select($sql);
    //     return $query;
    // }

    public function get_bondanalyse($numero)
    {
        $group_data = array('numbonanal' => $numero,'annule' => 0);

        $sql = "SELECT * FROM bondanalyse WHERE numbonanal = ? AND annule = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

        public function get_hospit($numero)
        {
            $group_data = array('numpch' => $numero,'annule' => 0);

            $sql = "SELECT * FROM prischar WHERE numpch = ? AND annule = ?";

            $query = $this->db->query($sql, $group_data);

            return $query->row_array();
        }

    public function get_infos_assure($matricule)
    {
        $group_data = array('matricule' => $matricule,'codtypgar' => 'EXAM');

        $sql = "SELECT matricule,numembr,numfam,client.numcli,nomassure,dateincorp,datenais,datret,accord_patho,date_debut_patho,date_fin_patho,patho_chronique,police.polrempl,client.nomcli,nom,adherent.datadh,tel,prenoms, produit.libprod,produit.codprod,client.codcomp,tauxpub,tauxpol,type_tarif
            FROM adherent  left outer join police on adherent.polrempl=police.polrempl
                        left outer join client on client.numcli=police.numcli
                        left outer join produit on produit.codprod=adherent.codprod
                        left outer join garantieproduit on produit.codprod=garantieproduit.codprod
            WHERE adherent.matricule=? AND garantieproduit.codtypgar = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_assure_pharm($numbon)
    {
        $sql = "SELECT bon.numbon,adherent.matricule,adherent.nomassure,adherent.numfam,presta.nompresta,produit.libprod,produit.codprod,client.nomcli,
                       garantieproduit.tauxpub,client.codcomp,garantieproduit.tauxcomp,adherent.polrempl, nomedecin, codtypets
                FROM adherent
                left outer join bon on adherent.matricule=bon.matricule
                left outer join presta on presta.codpresta=bon.codpresta
                left outer join produit on produit.codprod=adherent.codprod
                left outer join police on police.polrempl=adherent.polrempl
                left outer join client on client.numcli=police.numcli
                left outer join garantieproduit on garantieproduit.codprod = adherent.codprod
                left outer join medecin on CAST(bon.codmed AS UNSIGNED) = medecin.codmed
                WHERE bon.numbon = ?
                AND garantieproduit.codtypgar = ?";
        $query = DB::select($sql, [$numbon, 'PHA']);
        return $query;
    }

    public function get_infos_assure_pharm_modif($numbon)
    {
        $group_data = array('numbon' => $numbon,'codtypgar' => 'PHA');

        $sql = "
SELECT medicservis.numbon,
       adherent.matricule,
       adherent.nomassure,
       adherent.numfam,
       presta.nompresta,
       produit.libprod,
       produit.codprod,
       client.nomcli,
       garantieproduit.tauxpub,
       client.codcomp,
       garantieproduit.tauxcomp,
       adherent.polrempl
FROM adherent
LEFT JOIN medicservis
       ON adherent.matricule = medicservis.matricule
LEFT JOIN presta
       ON presta.codpresta = medicservis.codpresta
LEFT JOIN produit
       ON produit.codprod = adherent.codprod
LEFT JOIN police
       ON police.polrempl = adherent.polrempl
LEFT JOIN client
       ON client.numcli = police.numcli
LEFT JOIN garantieproduit
       ON garantieproduit.codprod = adherent.codprod
      AND garantieproduit.codtypgar = :codtypgar
WHERE medicservis.numbon = :numbon
";

        $query = DB::select($sql, $group_data);
        return $query;
    }

    /*public function get_infos_pharma_matricule($numbon)
    {
        $group_data = array('numbon' => $numbon);

        $sql = "SELECT adherent.nomassure,adherent.datenais,produit.codprod,produit.libprod,police.polrempl,client.nomcli,gestionbon.matricule,tdetailbon.codesortie,adherent.numfam,garantieproduit.tauxcomp,client.codcomp,garantieproduit.tauxpub,gestionbon.codpresta,gestionbon.codsit
                                     FROM adherent,produit,police,client,gestionbon,tdetailbon,garantieproduit
                                     WHERE adherent.codprod        = produit.codprod
                                     AND adherent.polrempl         = police.polrempl
                                     AND police.numcli             = client.numcli
                                     AND adherent.matricule        = gestionbon.matricule
                                     AND gestionbon.codesortie     = tdetailbon.codesortie
                                     AND tdetailbon.numbon         = ?
                                     AND produit.codprod           = garantieproduit.codprod
                                     AND garantieproduit.codtypgar = 'PHA'";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }
*/
/*
    public function get_infos_pharma_matricule($numbon)
    {
        $group_data = array('numbon' => $numbon);

        $sql = "SELECT adherent.nomassure,adherent.datenais,produit.codprod,produit.libprod,police.polrempl,client.nomcli,gestionbon.matricule,tdetailbon.codesortie,adherent.numfam,garantieproduit.tauxcomp,client.codcomp,garantieproduit.tauxpub,gestionbon.codpresta,gestionbon.codsit
                FROM adherent
                LEFT OUTER JOIN gestionbon ON adherent.matricule=gestionbon.matricule
                LEFT OUTER JOIN tdetailbon ON tdetailbon.codesortie=gestionbon.codesortie
                LEFT OUTER JOIN produit ON produit.codprod=adherent.codprod
                LEFT OUTER JOIN police ON police.polrempl=adherent.polrempl
                LEFT OUTER JOIN client ON client.numcli=police.numcli
                LEFT OUTER JOIN garantieproduit ON garantieproduit.codprod = adherent.codprod
                WHERE tdetailbon.numbon = ?
                AND garantieproduit.codtypgar = 'PHA'";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }*/

    public function get_infos_pharma_matricule($numbon)
    {
        $group_data = array('numbon' => $numbon);

        $sql = "SELECT adherent.matricule,adherent.nomassure,adherent.datenais,adherent.numfam,produit.codprod,produit.libprod,police.polrempl,client.nomcli,garantieproduit.tauxcomp,client.codcomp,garantieproduit.tauxpub
                FROM adherent,produit,police,client,garantieproduit WHERE adherent.matricule = (SELECT matricule FROM gestionbon WHERE codesortie = (SELECT codesortie FROM tdetailbon WHERE numbon = :numbon))
                AND produit.codprod=adherent.codprod
                AND police.polrempl=adherent.polrempl
                AND client.numcli=police.numcli
                AND garantieproduit.codprod = adherent.codprod
                AND garantieproduit.codtypgar = 'PHA'";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_infos_pharma($matricule)
    {
        $group_data = array('matricule' => $matricule);

        $sql = "SELECT adherent.matricule,adherent.nomassure,adherent.datenais,adherent.numfam,produit.codprod,produit.libprod,police.polrempl,client.nomcli,garantieproduit.tauxcomp,client.codcomp,garantieproduit.tauxpub
                FROM adherent,produit,police,client,garantieproduit WHERE adherent.matricule = :matricule
                AND produit.codprod=adherent.codprod
                AND police.polrempl=adherent.polrempl
                AND client.numcli=police.numcli
                AND garantieproduit.codprod = adherent.codprod
                AND garantieproduit.codtypgar = 'PHA'";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_infos_pharma_site($numbon,$matricule)
    {
        $group_data = array('matricule' => $matricule,'numbon' => $numbon);

        $sql = "SELECT adherent.nomassure,adherent.datenais,produit.codprod,produit.libprod,police.polrempl,client.nomcli,gestionbon.matricule,tdetailbon.codesortie,adherent.numfam,garantieproduit.tauxcomp,client.codcomp,garantieproduit.tauxpub,gestionbon.codpresta,gestionbon.codsit
                                     FROM adherent,produit,police,client,gestionbon,tdetailbon,garantieproduit
                                     WHERE adherent.codprod        = produit.codprod
                                     AND adherent.polrempl         = police.polrempl
                                     AND police.numcli             = client.numcli
                                     AND adherent.matricule        = :matricule
                                     AND gestionbon.codesortie     = tdetailbon.codesortie
                                     AND tdetailbon.numbon         = :numbon
                                     AND produit.codprod           = garantieproduit.codprod
                                     AND garantieproduit.codtypgar = 'PHA'";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_infos_pharma_presta($numbon,$matricule)
    {
        $group_data = array('matricule' => $matricule,'numbon' => $numbon);

        $sql = "SELECT adherent.nomassure,adherent.datenais,produit.codprod,produit.libprod,police.polrempl,client.nomcli,gestionbon.matricule,tdetailbon.codesortie,adherent.numfam,garantieproduit.tauxcomp,client.codcomp,garantieproduit.tauxpub,gestionbon.codpresta,gestionbon.codsit
                                         FROM adherent,produit,police,client,gestionbon,tdetailbon,garantieproduit
                                         WHERE adherent.codprod        = produit.codprod
                                         AND adherent.polrempl         = police.polrempl
                                         AND police.numcli             = client.numcli
                                         AND adherent.matricule        = :matricule
                                         AND gestionbon.codesortie     = tdetailbon.codesortie
                                         AND tdetailbon.numbon         = :numbon
                                         AND produit.codprod           = garantieproduit.codprod
                                         AND garantieproduit.codtypgar = 'PHA'";

        $query = DB::select($sql,$group_data);
        return $query;
    }

    public function get_infos_demande($numdemande)
    {
        $group_data = array('numdemande' => $numdemande);

        $sql = "SELECT * FROM demandeprischar WHERE numdemande=?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_examen_demande($numdemande)
    {
        $group_data = array('numdemande' => $numdemande);

        $sql = "SELECT idexamdemande,denomination,cot,examendemande.numdemande,numexam FROM examendemande,demandeprischar WHERE demandeprischar.numdemande=examendemande.numdemande AND examendemande.numdemande=?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_historique_bondanalyse($matricule,$datedebut,$datefin)
    {
        $group_data = array('annule' => 0,
                            'matricule' => $matricule,
                            'datedebut' => $datedebut,
                            'datefin' => $datefin
                        );

        $sql = "SELECT * FROM bondanalyse WHERE annule =? AND matricule =? And datebon  BETWEEN ? AND ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_infos_bondanalyse($numbonanal)
    {
        $group_data = array('annule' => 0,
                            'numbonanal' => $numbonanal,
                            'codtypgar' => 'exam');

        $sql = "SELECT distinct(adherent.matricule),bondanalyse.numbonanal,produit.codprod,examen.numexam,garantieproduit.tauxpol,garantieproduit.tauxpub,adherent.numfam,detailanal.numdetailanal,detailanal.denomination,client.numcli,client.nomcli,nomassure,datenais,tel,detailanal.cot ,adherent.nom,adherent.prenoms,bondanalyse.libaffection,login,bondanalyse.datetraite,adherent.type_tarif,bondanalyse.prelevement
                FROM adherent,bondanalyse,produit,detailanal,examen,garantieproduit,client,police
                WHERE adherent.matricule=bondanalyse.matricule
                AND produit.codprod=adherent.codprod
                AND examen.numexam=detailanal.numexam
                AND client.numcli=police.numcli
                AND detailanal.numbonanal=bondanalyse.numbonanal
                AND adherent.codprod=garantieproduit.codprod
                AND bondanalyse.annule=?
                AND bondanalyse.numbonanal=?
                AND garantieproduit.codtypgar=?
                AND adherent.polrempl=police.polrempl";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_infos_prischar($numpch)
    {
        $group_data = array('numbonanal' => $numpch,
                            );

        $sql = "SELECT *
                FROM adherent,prischar,client,police,garantie,presta
                WHERE prischar.matricule=adherent.matricule
                AND adherent.polrempl=police.polrempl
                AND client.numcli=police.numcli
                AND prischar.codgaran=garantie.codgaran
                AND prischar.codpresta=presta.codpresta
                AND prischar.numpch=?
                AND prischar.annule=0";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_detailbonanalyse($table,$id,$codprestat,$codprod)
    {
        $group_data = array('numbonanal' => $id,
                            'codpresta' => $codprestat,
                            'codprod' => $codprod);

        $sql = "SELECT distinct(detailanal.numbonanal),detailanal.denomination,detailanal.cot,detailanal.numexam,$table.mtjour
                FROM detailanal,examen,$table
                WHERE detailanal.numbonanal = ?
                AND examen.numexam = detailanal.numexam
                AND $table.codgaran = examen.codgaran
                AND $table.codpresta = ?
                AND $table.codprod = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_detailbonanalyse_rad($table,$id,$codprestat,$codprod)
    {
        $group_data = array('numbonanal' => $id,
                            'codpresta' => $codprestat,
                            'codprod' => $codprod);

        $sql = "SELECT distinct(detailanal.numbonanal),detailanal.denomination,detailanal.cot,detailanal.numexam,$table.mtjour
                FROM detailanal,examen,$table
                WHERE detailanal.numbonanal = ?
                AND examen.numexam = detailanal.numexam
                AND $table.codgaran = examen.codgaran
                AND $table.codpresta = ?
                AND $table.codprod = ?
                AND detailanal.numexam LIKE 'Y%'";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_detailbonanalyse_simple($table,$id,$codprestat)
    {
        $group_data = array('numbonanal' => $id,
                            'codpresta' => $codprestat);

        $sql = "SELECT distinct(detailanal.numbonanal),detailanal.denomination,detailanal.cot,detailanal.numexam,$table.mtjour
                FROM detailanal,examen,$table
                WHERE detailanal.numbonanal = ?
                AND examen.numexam = detailanal.numexam
                AND $table.codgaran = examen.codgaran
                AND $table.codpresta = ?
                AND detailanal.numexam LIKE 'Y%'";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_detailbonanalyse_simple_rad($table,$id,$codprestat)
    {
        $group_data = array('numbonanal' => $id,
                            'codpresta' => $codprestat);

        $sql = "SELECT distinct(detailanal.numbonanal),detailanal.denomination,detailanal.cot,detailanal.numexam,$table.mtjour
                FROM detailanal,examen,$table
                WHERE detailanal.numbonanal = ?
                AND examen.numexam = detailanal.numexam
                AND $table.codgaran = examen.codgaran
                AND $table.codpresta = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_historique_bondanalyse_bis($matricule,$date_debut,$date_fin)
    {
        $group_data = array('matricule' => $matricule,
                            'date_debut' => $date_debut,
                            'date_fin' => $date_fin);

        $sql = "SELECT bondanalyse.numbonanal,datebon,cot,denomination,libaffection,nompresta
                FROM bondanalyse,detailanal,presta
                WHERE bondanalyse.numbonanal=detailanal.numbonanal
                AND bondanalyse.matricule = ?
                AND bondanalyse.annule = 0
                AND bondanalyse.codpresta=presta.codpresta
                AND datebon  BETWEEN ? AND ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_historique_hospit($matricule,$date_debut,$date_fin)
    {
        $group_data = array('matricule' => $matricule,
                            'date_debut' => $date_debut,
                            'date_fin' => $date_fin);

        $sql = "SELECT *
                FROM adherent,prischar,presta,garantie
                WHERE adherent.matricule=prischar.matricule
                AND prischar.codpresta=presta.codpresta
                AND prischar.codgaran=garantie.codgaran
                AND prischar.annule<>1
                AND adherent.matricule= ?
                AND datetraite  BETWEEN ? AND ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_carte_edite($date_debut,$date_fin)
    {
        $group_data = array('date_debut' => $date_debut,
                            'date_fin' => $date_fin);

        $sql = "SELECT *
                FROM adherent
                WHERE carte=1
                AND dateditioncarte  BETWEEN ? AND ?";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }





    public function get_detailanal_rad($numbonanal)
    {
        $group_data = array('numbonanal' => $numbonanal);

        $sql = "SELECT distinct(detailanal.numbonanal),denomination,cot,numexam
                FROM detailanal
                WHERE numbonanal = ?
                AND detailanal.numexam LIKE 'Z%'";

        $query = $this->db->query($sql, $group_data);

        return $query->result_array();
    }

    public function get_infos_presta_bondanalyse($numbonanal)
    {
        $group_data = array('numbonanal' => $numbonanal,'annule' => 0);

        $sql = "SELECT bondanalyse.codpresta,presta.codtypets,presta.nompresta,presta.tarif_AM,presta.tarif_AP
                FROM bondanalyse,presta
                WHERE bondanalyse.codpresta = presta.codpresta
                AND numbonanal = ?
                AND annule = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_detailanal($numbonanal)
    {
        $group_data = array('numbonanal' => $numbonanal);

        $sql = "SELECT * FROM detailanal WHERE numbonanal= :numbonanal";

        $query = DB::select($sql,$group_data);
        return $query;
    }

     public function get_nbre_bondanalyse_mensuel($matricule)
    {
        $group_data = array(
                    'matricule' => $matricule,
                    'annule' => 0
            );
        $sql = "SELECT count(numbonanal) as nbreDeBon,max(datetraite) as dateMax
                FROM bondanalyse
                WHERE matricule = ?
                AND annule = ?
                AND EXTRACT(MONTH FROM datetraite) = EXTRACT(MONTH FROM now())";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_nbre_hospit($matricule,$typedemande)
    {
        $codpresta = $this->session->userdata('user_codpresta');

        if($typedemande == 'hospitalisation')
        {
            $decoupe = 'HOS' ;
        }

        if($typedemande == 'maternite')
        {
            $decoupe = 'MAT' ;
        }

        if($typedemande == 'mise_en_observation')
        {
            $decoupe = 'MEO' ;
        }

        if($typedemande == 'soin_infimier')
        {
            $decoupe = 'SOIN' ;
        }

        if($typedemande == 'reeducation')
        {
            $decoupe = 'REED' ;
        }

        if($typedemande == 'chirugie')
        {
            $decoupe = 'CHIR' ;
        }
        if($typedemande == 'soindentaire')
        {
            $decoupe = 'DENT' ;
        }
        if($typedemande == 'optique')
        {
            $decoupe = 'OPTIQ' ;
        }

        $group_data = array(
                    'matricule' => $matricule,
                    'numpch' => $decoupe.'%'
            );

        $sql = "SELECT count(numpch) as nbreDeBon,max(debsej) as dateMax
                FROM prischar
                WHERE matricule = ?
                AND numpch like ?
                AND annule = 0
                AND EXTRACT(YEAR FROM debsej) = EXTRACT(YEAR FROM now())
                AND EXTRACT(MONTH FROM debsej) = EXTRACT(MONTH FROM now())";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_max_numdemande_hospit($typedemande,$table,$id_name)
    {
         if($typedemande == 'hospitalisation')
        {
            $decoupe = 'HOS' ;
        }

        if($typedemande == 'maternite')
        {
            $decoupe = 'MAT' ;
        }

        if($typedemande == 'mise_en_observation')
        {
            $decoupe = 'MEO' ;
        }

        if($typedemande == 'soin_infimier')
        {
            $decoupe = 'SOIN' ;
        }

        if($typedemande == 'reeducation')
        {
            $decoupe = 'REED' ;
        }

        if($typedemande == 'chirugie')
        {
            $decoupe = 'CHIR' ;
        }
        if($typedemande == 'soindentaire')
        {
            $decoupe = 'DENT' ;
        }
        if($typedemande == 'optique')
        {
            $decoupe = 'OPTIQ' ;
        }

        $group_data = array('numdemande' => $decoupe.'%');

        $sql = "SELECT max($id_name) AS maxi
                FROM $table
                WHERE $id_name like ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    public function get_user_reset($user_username,$codpresta)
    {
        $group_data = array(
                    'user_username' => $user_username,
                    'codpresta' => $codpresta
            );
        $sql = "SELECT *
                FROM user
                WHERE user_username = ?
                AND user_codpresta = ?";

        $query = $this->db->query($sql, $group_data);

        return $query->row_array();
    }

    ////////private message//////
    function send_new_private_message() {

        $message    = $this->input->post('message');

        $timestamp  = strtotime(date("Y-m-d H:i:s"));

        $reciever   = $this->input->post('reciever');

        $objetmessage   = $this->input->post('objetmessage');

        //$attachment   = $this->input->post('attachment');

       $nomdoc = str_replace(' ', '-', $_FILES["attachment"]["name"]) ;

       $nomdoc = str_replace("'", '-', $nomdoc) ;


         if($nomdoc != '')
         {
            $piecejointe = 1;
         }
         else{
            $piecejointe = 0;
         }

         $resumemessage = $objetmessage;

         $sender     = $this->session->userdata('user_name');


        //check if the thread between those 2 users exists, if not create new thread
        $i=0;
        foreach ($reciever as $row) :

      /*$num1 = $this->db->get_where('message_thread', array('sender' => $sender, 'reciever' => $row))->num_rows();
      $num2 = $this->db->get_where('message_thread', array('sender' => $row, 'reciever' => $sender))->num_rows();*/

        //if ($num1 == 0 && $num2 == 0) {

            $message_thread_code                        = substr(md5(rand(100000000, 20000000000)), 0, 15);
            $data_message_thread['message_thread_code'] = $message_thread_code;
            $data_message_thread['sender']              = $sender;
            $data_message_thread['reciever']            = $row ;
            $this->db->insert('message_thread', $data_message_thread);
        /*}
        if ($num1 > 0)
        {


            $message_thread_code = $this->db->get_where('message_thread', array('sender' => $sender, 'reciever' => $row))->row()->message_thread_code;

            $data_message_thread['message_thread_code'] = $message_thread_code;
            $data_message_thread['sender']              = $sender;
            $data_message_thread['reciever']            = $row;
            $this->db->insert('message_thread', $data_message_thread);
        }
        if ($num2 > 0)
        {

            $message_thread_code = $this->db->get_where('message_thread', array('sender' => $row, 'reciever' => $sender))->row()->message_thread_code;

            $data_message_thread['message_thread_code'] = $message_thread_code;
            $data_message_thread['sender']              = $sender;
            $data_message_thread['reciever']            = $row;
            //$this->db->insert('message_thread', $data_message_thread);
        }*/

        $data_message['message_thread_code']    = $message_thread_code;
        $data_message['message']                = $message;
        $data_message['sender']                 = $sender;
        $data_message['timestamp']              = $timestamp;
        $data_message['objetmessage']              = $objetmessage;
        $data_message['resumemessage']              = $resumemessage;
        $data_message['piecejointe']              = $piecejointe;
        $data_message['nompiecejointe']              = $nomdoc;

        $this->db->insert('message', $data_message);
$i++;
        endforeach;

        if($piecejointe == 1)
        {
            $nomdoc = $_FILES["attachment"]["name"];

            $nouveaunom = $message_thread_code.'-'.$nomdoc ;

            move_uploaded_file($_FILES['attachment']['tmp_name'], 'uploads/attachement/' . $nouveaunom);
        }

        return $message_thread_code;
    }

    function send_reply_message($message_thread_code) {
        $message    = $this->input->post('message');
        $timestamp  = strtotime(date("Y-m-d H:i:s"));
        $sender     = $this->session->userdata('user_name');

        $nomdoc = str_replace(' ', '-', $_FILES["attachment"]["name"]) ;

        $nomdoc = str_replace("'", '-', $nomdoc) ;

        if($nomdoc != '')
        {
            $piecejointe = 1;
        }
        else{
            $piecejointe = 0;
        }




        $reciever   = $this->input->post('reciever');

        $objetmessage    = $this->input->post('objetmessage');
        $message_thread_code    = $this->input->post('message_thread_code');

        do {
                $message_thread_code   = substr(md5(rand(100000000, 20000000000)), 0, 15);

                $nbr_res = $this->all_model->get_fullrow('message','message_thread_code',$message_thread_code);

            } while ($nbr_res);

        $data_message['message_thread_code']    = $message_thread_code;
        $data_message['message']                = $message;
        $data_message['sender']                 = $sender;
        $data_message['timestamp']              = $timestamp;
        $data_message['read_status']              = 0;
        $data_message['objetmessage']              = $objetmessage;
        $data_message['resumemessage']              = $objetmessage;
        $data_message['piecejointe']              = $piecejointe;
        $data_message['nompiecejointe']              = $nomdoc;


        $this->db->insert('message', $data_message);


        $data_message_thread['message_thread_code'] = $message_thread_code;
        $data_message_thread['sender']              = $sender;
        $data_message_thread['reciever']            = $reciever;
        $this->db->insert('message_thread', $data_message_thread);



        if($piecejointe == 1)
        {
            $nomdoc = $_FILES["attachment"]["name"];

            $nouveaunom = $message_thread_code.'-'.$nomdoc ;

            move_uploaded_file($_FILES['attachment']['tmp_name'], 'uploads/attachement/' . $nouveaunom);
        }

        return $message_thread_code;
    }

    function mark_thread_messages_read($message_thread_code) {

        $current_user     = $this->session->userdata('user_name');
        $this->db->where('sender !=', $current_user);
        $this->db->where('message_thread_code', $message_thread_code);
        $this->db->update('message', array('read_status' => 1));
    }

    function count_unread_message_of_thread($message_thread_code) {
        $unread_message_counter = 0;

        $current_user     = $this->session->userdata('user_name');
        $messages = $this->db->get_where('message', array('message_thread_code' => $message_thread_code))->result_array();
        foreach ($messages as $row) {
            if ($row['sender'] != $current_user && $row['read_status'] == '0')
                $unread_message_counter++;
        }
        return $unread_message_counter;
    }

     function thread_messages() {

        $current_user     = $this->session->userdata('user_name');
        $this->db->select('*');
        $this->db->from('message');
        $this->db->join('message_thread', 'message.message_thread_code = message_thread.message_thread_code');
        $this->db->where('message_thread.reciever', $current_user);
        $query = $this->db->get();

        return $query->result_array();
    }

    function thread_send_messages() {

        $current_user     = $this->session->userdata('user_name');
        $this->db->select('*');
        $this->db->from('message');
        $this->db->join('message_thread', 'message.message_thread_code = message_thread.message_thread_code');
        $this->db->where('message_thread.sender', $current_user);
        $query = $this->db->get();
        return $query->result_array();
    }

    function count_unread_message_of_user() {
        $unread_user_message_counter = 0;

        $current_user     = $this->session->userdata('user_name');
        $this->db->select('*');
        $this->db->from('message');
        $this->db->join('message_thread', 'message.message_thread_code = message_thread.message_thread_code');
        $this->db->where('message_thread.reciever', $current_user);
        $query = $this->db->get();

        $messages = $query->result_array();

        foreach ($messages as $row) {
            if (($row['sender'] != $current_user) && ($row['read_status'] == 0))
            {
                $unread_user_message_counter++;
            }

        }
        return $unread_user_message_counter;
    }

    function verifier_status_message($message_thread_code) {

        $current_user     = $this->session->userdata('user_name');

        $this ->db->select(' * ');
        $this ->db->from('message');
        $this ->db->where('message_thread_code', $message_thread_code);
        $query = $this->db-> get();

        return $query->row_array();

    }

    function get_unique_message($message_thread_code) {

        $this->db->select('*');
        $this->db->from('message');
        $this->db->where('message.message_thread_code', $message_thread_code);
        $query = $this->db->get();

        return $query->row_array();
    }

    function count_sent_message_of_user() {
        $sent_user_message_counter = 0;

        $current_user     = $this->session->userdata('user_name');
        $this->db->select('*');
        $this->db->from('message');
        $this->db->where('message.sender', $current_user);
        $query = $this->db->get();
        $messages = $query->result_array();

        foreach ($messages as $row) {
            if ($row['sender'] == $current_user)
                $sent_user_message_counter++;
        }
        return $sent_user_message_counter;
    }
}
