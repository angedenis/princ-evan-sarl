<?php
use App\Models\All_model;
use App\Models\admin_model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Services\BrevoSmsService;

# FONCTION DE CONVERSION DE CHIFFRE EN LETTRE
function chiffre_vers_lettre($montant_en_chiffre)
{
    $convert = explode('.',$montant_en_chiffre);
    if ($montant_en_chiffre<0) return 'MOINS '.chiffre_vers_lettre(-$montant_en_chiffre);
    if ($montant_en_chiffre<17){
    switch ($montant_en_chiffre){
    case 1: return 'UN';
    case 2: return 'DEUX';
    case 3: return 'TROIS';
    case 4: return 'QUATRE';
    case 5: return 'CINQ';
    case 6: return 'SIX';
    case 7: return 'SEPT';
    case 8: return 'HUIT';
    case 9: return 'NEUF';
    case 10: return 'DIX';
    case 11: return 'ONZE';
    case 12: return 'DOUZE';
    case 13: return 'TREIZE';
    case 14: return 'QUATORZE';
    case 15: return 'QUINZE';
    case 16: return 'SEIZE';
    }
    } else if ($montant_en_chiffre<20){
    return 'DIX-'.chiffre_vers_lettre($montant_en_chiffre-10);
    } else if ($montant_en_chiffre<100){
    if ($montant_en_chiffre%10==0){
    switch ($montant_en_chiffre){
    case 20: return 'VINGT';
    case 30: return 'TRENTE';
    case 40: return 'QUARANTE';
    case 50: return 'CINQUANTE';
    case 60: return 'SOIXANTE';
    case 70: return 'SOIXANTE-DIX';
    case 80: return 'QUATRE-VINGT';
    case 90: return 'QUATRE-VINGT-DIX';
    }
    } elseif (substr($montant_en_chiffre, -1)==1){
    if( ((int)($montant_en_chiffre/10)*10)<70 ){
    return chiffre_vers_lettre((int)($montant_en_chiffre/10)*10).'-ET-UN';
    } elseif ($montant_en_chiffre==71) {
    return 'SOIXANTE-ET-ONZE';
    } elseif ($montant_en_chiffre==81) {
    return 'QUATRE-VINGT-UN';
    } elseif ($montant_en_chiffre==91) {
    return 'QUATRE-VINGT-ONZE';
    }
    } elseif ($montant_en_chiffre<70){
    return chiffre_vers_lettre($montant_en_chiffre-$montant_en_chiffre%10).'-'.chiffre_vers_lettre($montant_en_chiffre%10);
    } elseif ($montant_en_chiffre<80){
    return chiffre_vers_lettre(60).'-'.chiffre_vers_lettre($montant_en_chiffre%20);
    } else{
    return chiffre_vers_lettre(80).'-'.chiffre_vers_lettre($montant_en_chiffre%20);
    }
    } else if ($montant_en_chiffre==100){
    return 'CENT';
    } else if ($montant_en_chiffre<200){
    return chiffre_vers_lettre(100).' '.chiffre_vers_lettre($montant_en_chiffre%100);
    } else if ($montant_en_chiffre<1000){
    return chiffre_vers_lettre((int)($montant_en_chiffre/100)).' '.chiffre_vers_lettre(100).' '.chiffre_vers_lettre($montant_en_chiffre%100);
    } else if ($montant_en_chiffre==1000){
    return 'MILLE';
    } else if ($montant_en_chiffre<2000){
    return chiffre_vers_lettre(1000).' '.chiffre_vers_lettre($montant_en_chiffre%1000).' ';
    } else if ($montant_en_chiffre<1000000){
    return chiffre_vers_lettre((int)($montant_en_chiffre/1000)).' '.chiffre_vers_lettre(1000).' '.chiffre_vers_lettre($montant_en_chiffre%1000);
    }
    else if ($montant_en_chiffre==1000000){
    return 'MILLION';
    }
    else if ($montant_en_chiffre<2000000){
    return 'UN MILLION '.chiffre_vers_lettre($montant_en_chiffre%1000000).' ';
    }
    else if ($montant_en_chiffre<1000000000){
    return chiffre_vers_lettre((int)($montant_en_chiffre/1000000)).' '.chiffre_vers_lettre(1000000).' '.chiffre_vers_lettre($montant_en_chiffre%1000000);
    }
}

# RENVOYER L'HEURE SERVEUR EN GMT
function dateheure($choix = "" )
{
    switch(intval( $choix))
    {
        case 1: $dateheure = gmdate("Y-m-d H:i:s", time());//date & heure format anglais
        break;
        case 2: $dateheure = gmdate("d-m-Y H:i:s", time());//date & heure format francais
        break;
        case 3: $dateheure =  gmdate("Y-m-d", time()); // date format anglais
        break;
        case 4: $dateheure =  gmdate("d-m-Y", time()); // date format francais
        break;
        case 5: $dateheure = gmdate("H:i:s", time());//heure
        break;
        case 6: $dateheure = gmdate("d M Y H:i:s", time())." GMT"; //jour en lettre & date
        break;
        case 7: $dateheure = gmdate("H:i", time());//heure
        break;
    }
    return $dateheure;
}

# RENVOYER LA DATE AU FORMAT FRANCAIS JJ/MM/AAAA
function date_fr($date)
{
    if($date)
    {
        list($an,$mois,$j)= explode("-", $date);
        $datefr = $j."/".$mois."/".$an;
        return $datefr;
    }
}

// FORMATAGE DE LA DATE EN ANGLAIS
function date_en($date)
{
    if($date)
    {
    list($j,$mois,$an) = explode("/", $date);
    $dateen = $an."-".$mois."-".$j;
    return $dateen;
    }
}

# ENVOYER SMS A UN CONTACT A 10 CHIFFRES
function envoyer_sms($contact,$message)
{
    // envoyer_sms_actif($contact, $message); // Envoi SMS temporairement désactivé.
    return false;
}

/**
 * Envoyer un SMS via un service spécifique
 *
 * @param string $serviceNom Nom du service (ex: 'prise_en_charge', 'validation', etc.)
 * @param string $contact Numéro de téléphone
 * @param string $message Message SMS
 * @return bool Succès de l'envoi
 */
function envoyer_sms_par_service($serviceNom, $contact, $message)
{
    // app(\App\Services\SmsService::class)->envoyerParService($serviceNom, $contact, $message);
    return false;
}

/**
 * Envoyer un SMS avec le distributeur SMS actif
 * Récupère automatiquement le distributeur configuré dans service_envoi_sms
 *
 * @param string $to Numéro de téléphone
 * @param string $text Message SMS
 */
function envoyer_sms_actif($to, $text)
{
    // app(\App\Services\SmsService::class)->envoyerAvecDetection($to, $text);
    return false;
}

# GENERER UN CODE AVEC DES LETTRES MAJUSCULES
function generation_chaine_majuscule($longueur)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $longueur; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}



# GENERER UN CODE EN CHIFFRE
function generation_code_chiffre($longueur)
{
    $characters = '0123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $longueur; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

# GENERER UN CODE DE CHIFFRE ET DE LETTRES
function generation_code_chiffre_lettre($longueur)
{
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $longueur; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}


# VERIFICATION DU MATRICULE DE L'ASSURE
function check_assure($matricule, $menu)
{
    $all_model = new All_model();

    $normaliser_date = function ($val) {
        if (!$val) return '';
        $val = trim((string)$val);
        if ($val === '' || $val === '0000-00-00') return '';
        if (strpos($val, '/') !== false) {
            $parts = explode('/', $val);
            if (count($parts) === 3) {
                return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }
        }
        return substr($val, 0, 10);
    };

    /***CONDITION 1**************VERIFIER SI L'ASSURE EST EN VIGUEUR ************/
    $table = 'adherent';
    $id_name = 'matricule';
    $id = $matricule;
    $codpresta = session()->get('userdata')['user_codpresta'];

    # ON VERIFIE DANS LA TABLE adherent
    $adherent_array = $page_data['adherent_array'] = $all_model->get_table_where($table, $id_name, $id);

    if(count($adherent_array) === 0)
    {
        # S'IL NE TROUVE RIEN, ON VERIFIE DANS LA TABLE equival
        $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $id);
        if(count($equival_array) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Veuillez choisir un matricule valide avant de poursuivre cette opération.">
            ';
            exit();
        }
        else
        {
            $adherent_array = $page_data['adherent_array'] = $all_model->get_table_where($table, $id_name, $equival_array[0]->matricule);
            $dateretrait = $adherent_array[0]->datret;
            $suspendu = $adherent_array[0]->suspendu;
            $datesuspend = $adherent_array[0]->datesuspend;
            $policeAssure = $adherent_array[0]->polrempl;
            $codproduitAssure = $adherent_array[0]->codprod;
            $matricule = $adherent_array[0]->matricule;

            $codeservice = session()->get('userdata')['user_codeservice'];
            $codeprestataire = session()->get('userdata')['user_codpresta'];
            $presta_array = $page_data['presta_array'] = $all_model->get_table_where('presta', 'codpresta', $codeprestataire);

            if($menu == 'consultation_clinique')
            {
                if(($codeservice == 2)&&($codeprestataire == 'S008C'))
                {
                    if($presta_array[0]->gestion_par_service == 1)
                    {
                        if($policeAssure != '1235')
                        {
                            echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="message" value="Le bon de cet assur&eacute; ne peut pas être imprimé avec le compte utilisateur que vous avez utilisé pour vous connecter. Veuillez utiliser le compte utilisateur prévu à cet effet.">
                            ';
                            exit();
                        }
                    }
                }

                if(($codeservice == 1)&&($codeprestataire == 'S008C'))
                {
                    if($presta_array['gestion_par_service'] == 1)
                    {
                        if($policeAssure == '1235')
                        {
                            echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="message" value="Le bon de cet assur&eacute; ne peut pas être imprimé avec le compte utilisateur que vous avez utilisé pour vous connecter. Veuillez utiliser le compte utilisateur prévu à cet effet.">
                            ';
                            exit();
                        }
                    }
                }
            }

            # VERIFICATION DE L'AVENANT
            $avenant_array = $all_model->get_avenant($codproduitAssure);
            if($avenant_array[0]->datech < date('Y-m-d') )
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le contrat du soucripteur de cet assuré est arrivé à échéance. Aucune action n\'est donc possible.">
                ';
                exit();
            }

            $dateretrait_check = $normaliser_date($dateretrait);
            if ($dateretrait_check !== '')
            {
                if(date('Y-m-d') >= $dateretrait_check)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cet assur&eacute; est retir&eacute; depuis le '.date_fr($dateretrait).'. Aucune action n\'est donc possible avec son matricule.">
                    ';
                    exit();
                }
            }

            if ($suspendu == 1)
            {
                $datesuspend_check = $normaliser_date($datesuspend);
                if($datesuspend_check !== '' && date('Y-m-d') >= $datesuspend_check)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cet assur&eacute; est suspendu depuis le '.date_fr($datesuspend).'. Aucune action n\'est donc possible avec son matricule.">
                    ';
                    exit();
                }
            }

            if($codpresta == 'S1044CS') // DOCTEUR A DOMICILE (D.A.D)
            {
                // SI LA POLICE EST DIFFERENTE DE CELLE DU PERSONNEL SOGEMAD ET DU PERSONNEL 3 A ET DU PERSONNEL FEDAS
                if (($policeAssure != '1001')&&($policeAssure != '1211')&&($policeAssure != '1216'))
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cet assur&eacute; n\'a pas droit aux prestations de votre centre. Pour plus d\'informations, veuillez joindre SOGEMAD aux numéros suivants : <br> 20 22 09 71 / 53 43 44 45 / 52 10 81012 / 57 35 95 19.">
                    ';
                    exit();
                }
            }

            /*CONDITION 2******VERIFICATION DU RESEAU DEDIE DE L'ASSURE ***********/
            /***********************NIVEAU DE L'ADHERENT****************************/
            $niveau_assure_array = $all_model->get_niveau_assure($matricule);
            $adhenumniv = $niveau_assure_array[0]->numniv;
            $adhecodprod = $niveau_assure_array[0]->codprod;

            /***********************NIVEAU DU PRESTATAIRE***********************************/
            $niveau_presta_array = $all_model->get_niveau_presta($codpresta);
            $prestanumniv = $niveau_presta_array[0]->numniv;
            $tarif_AM = $niveau_presta_array[0]->tarif_AM;
            $tarif_AP = $niveau_presta_array[0]->tarif_AP;

            # LE TARIF APPLIQUE
            $page_data['tarificationP'] = $tarificationP = type_tarification($tarif_AP, $tarif_AM,$adherent_array[0]->type_tarif)['tarificationP'];
            $page_data['table_de_tarification'] = type_tarification($tarif_AP, $tarif_AM,$adherent_array[0]->type_tarif)['table_de_tarification'];

            # REFUSER L'ACCES AUX ASSURES AGENT DE L'ETAT
            if(($adhenumniv == 9) && ($menu != 'servir_bon') && ($menu != 'distribution_bon'))
            {
                $message = "Cet assur&eacute; n'a pas droit &agrave; ce centre. Le produit auquel il a souscrit ne permet l'accès qu'aux pharmacies.<br><br>
                                    NIVEAU DU CENTRE : ".$prestanumniv." <br><br>
                                    NIVEAU DU PATIENT : ".$adhenumniv."";
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="'.$message.'">
                ';
                exit();
            }

            if($adhenumniv < $prestanumniv)
            {
                /***********************RESEAU DEDIE***********************************/
                $niveau_presta_array = $all_model->get_reseau_dedie($codpresta,$adhecodprod);
                if(count($niveau_presta_array) === 0)
                {
                    $message = "Cet assur&eacute; n'a pas droit &agrave; ce centre.<br><br>
                                            NIVEAU DU CENTRE : ".$prestanumniv." <br><br>
                                            NIVEAU DU PATIENT : ".$adhenumniv." <br><br>";
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="'.$message.'">
                    ';
                    exit();
                }

            }

            /***********************RESEAU NON DEDIE***********************/
            $reseau_refuse = $all_model->get_reseau_nondedie($codpresta,$adhecodprod);
            if(count($reseau_refuse) != 0)
            {
                echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Votre centre a été retiré du reseau de soin de cet assuré.">
                    ';
                exit();
            }

            /*CONDITION 3************VERIFICATION DE L'AGE ***********/
            $filiation = $adherent_array[0]->codefiliation;
            if(($filiation > 2) && ($filiation != 6) && ($filiation != 8))
            {
                $date_naissance = $adherent_array[0]->datenais;
                $anneNaissance = substr($date_naissance, 0,4);
                $ageAssure = date('Y') - $anneNaissance;
                if(($ageAssure >= 21) && ($ageAssure < 26))
                {
                    $certificat = $adherent_array[0]->certificat;
                    $date_certificat = $adherent_array[0]->depotcertif;
                    $anneCertificat = substr($date_certificat, 0,4);
                    $annee_en_cours = date('Y');
                    if($anneCertificat != $annee_en_cours)
                    {
                        echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="message" value="Impossible de faire la consultation, l\'assuré n\'a pas fourni de certificat de fréquentation pour l\'année en cours.">
                            ';
                        exit();
                    }
                }

                if($ageAssure > 25)
                {
                    echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Impossible de faire la consultation, l\'age de l\'assuré ne lui permet pas de bénéficier des services de l\'assurance.">
                        ';
                    exit();
                }
            }
            /*CONDITION 4************SI L'ASSURE EST EN VIGUEUR ***********/
        }
    }
    else
    {
        $dateretrait = $adherent_array[0]->datret;
        $suspendu = $adherent_array[0]->suspendu;
        $datesuspend = $adherent_array[0]->datesuspend;
        $policeAssure = $adherent_array[0]->polrempl;
        $codproduitAssure = $adherent_array[0]->codprod;

        $codeservice = session()->get('userdata')['user_codeservice'];
        $codeprestataire = session()->get('userdata')['user_codpresta'];
        $presta_array = $page_data['presta_array'] = $all_model->get_table_where('presta', 'codpresta', $codeprestataire);

        if(($codeservice == 2)&&($codeprestataire == 'S008C'))
        {
            if($presta_array[0]->gestion_par_service == 1)
            {
                if($policeAssure != '1235')
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le bon de cet assur&eacute; ne peut pas être imprimé avec le compte utilisateur que vous avez utilisé pour vous connecter. Veuillez utiliser le compte utilisateur prévu à cet effet.">
                    ';
                    exit();
                }
            }
        }

        if(($codeservice == 1)&&($codeprestataire == 'S008C'))
        {
            if($presta_array[0]->gestion_par_service == 1)
            {
                if($policeAssure == '1235')
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le bon de cet assur&eacute; ne peut pas être imprimé avec le compte utilisateur que vous avez utilisé pour vous connecter. Veuillez utiliser le compte utilisateur prévu à cet effet.">
                    ';
                    exit();
                }
            }
        }

        $avenant_array = $all_model->get_avenant($codproduitAssure);
        if($avenant_array[0]->datech < date('Y-m-d') )
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Le contrat du soucripteur de cet assuré est arrivé à échéance. Aucune action n\'est donc possible.">
            ';
            exit();
        }

        $dateretrait_check = $normaliser_date($dateretrait);
        if ($dateretrait_check !== '')
        {
            if(date('Y-m-d') >= $dateretrait_check)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Cet assur&eacute; est retir&eacute; depuis le '.date_fr($dateretrait).'. Aucune action n\'est donc possible avec son matricule.">
                ';
                exit();
            }
        }

        if ($suspendu == 1)
        {
            $datesuspend_check = $normaliser_date($datesuspend);
            if($datesuspend_check !== '' && date('Y-m-d') >= $datesuspend_check)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Cet assur&eacute; est suspendu depuis le '.date_fr($datesuspend).'. Aucune action n\'est donc possible avec son matricule.">
                ';
                exit();
            }
        }

        if($codpresta == 'S1044CS') // DOCTEUR A DOMICILE (D.A.D)
        {
            // SI LA POLICE EST DIFFERENTE DE CELLE DU PERSONNEL SOGEMAD ET DU PERSONNEL 3 A ET DU PERSONNEL FEDAS
            if (($policeAssure != '1001')&&($policeAssure != '1211')&&($policeAssure != '1216'))
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Cet assur&eacute; n\'a pas droit aux prestations de votre centre. Pour plus d\'informations, veuillez joindre SOGEMAD aux numéros suivants : <br> 20 22 09 71 / 53 43 44 45 / 52 10 81012 / 57 35 95 19.">
                ';
                exit();
            }
        }

        /*CONDITION 2******VERIFICATION DU RESEAU DEDIE DE L'ASSURE ***********/
        /***********************NIVEAU DE L'ADHERENT****************************/
        $niveau_assure_array = $all_model->get_niveau_assure($matricule);
        $adhenumniv = $niveau_assure_array[0]->numniv;
        $adhecodprod = $niveau_assure_array[0]->codprod;

        /***********************NIVEAU DU PRESTATAIRE***********************************/
        $niveau_presta_array = $all_model->get_niveau_presta($codpresta);
        $prestanumniv = $niveau_presta_array[0]->numniv;
        $tarif_AM = $niveau_presta_array[0]->tarif_AM;
        $tarif_AP = $niveau_presta_array[0]->tarif_AP;

        # LE TARIF APPLIQUE
        $page_data['tarificationP'] = $tarificationP = type_tarification($tarif_AP, $tarif_AM, $adherent_array[0]->type_tarif)['tarificationP'];
        $page_data['table_de_tarification'] = type_tarification($tarif_AP, $tarif_AM, $adherent_array[0]->type_tarif)['table_de_tarification'];

        // REFUSER L'ACCES AUX ASSURES AGENT DE L'ETAT
        if(($adhenumniv == 9) && ($menu != 'servir_bon') && ($menu != 'distribution_bon'))
        {
            $message = "Cet assur&eacute; n'a pas droit &agrave; ce centre. Le produit auquel il a souscrit ne permet l'accès qu'aux pharmacies.<br><br>
                                NIVEAU DU CENTRE : ".$prestanumniv." <br><br>
                                NIVEAU DU PATIENT : ".$adhenumniv."";
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="'.$message.'">
            ';
            exit();
        }

        if($adhenumniv < $prestanumniv)
        {
            /***********************RESEAU DEDIE***********************************/
            $niveau_presta_array = $all_model->get_reseau_dedie($codpresta,$adhecodprod);
            if(count($niveau_presta_array) === 0)
            {
                $message = "Cet assur&eacute; n'a pas droit &agrave; ce centre.<br><br>
                                        NIVEAU DU CENTRE : ".$prestanumniv." <br><br>
                                        NIVEAU DU PATIENT : ".$adhenumniv." <br><br>";
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="'.$message.'">
                ';
                exit();
            }

        }

        /***********************RESEAU NON DEDIE***********************/
        $reseau_refuse = $all_model->get_reseau_nondedie($codpresta,$adhecodprod);
        if(count($reseau_refuse) != 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Votre centre a été retiré du reseau de soin de cet assuré.">
                ';
            exit();
        }

        /*CONDITION 3************VERIFICATION DE L'AGE ***********/
        $filiation = $adherent_array[0]->codefiliation;
        if(($filiation > 2) && ($filiation != 6) && ($filiation != 8))
        {
            $date_naissance = $adherent_array[0]->datenais;
            $anneNaissance = substr($date_naissance, 0,4);
            $ageAssure = date('Y') - $anneNaissance;
            if(($ageAssure >= 21) && ($ageAssure < 26))
            {
                $certificat = $adherent_array[0]->certificat;
                $date_certificat = $adherent_array[0]->depotcertif;
                $anneCertificat = substr($date_certificat, 0,4);
                $annee_en_cours = date('Y');
                if($anneCertificat != $annee_en_cours)
                {
                    echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Impossible de faire la consultation, l\'assuré n\'a pas fourni de certificat de fréquentation pour l\'année en cours.">
                        ';
                    exit();
                }
            }

            if($ageAssure > 25)
            {
                echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Impossible de faire la consultation, l\'age de l\'assuré ne lui permet pas de bénéficier des services de l\'assurance.">
                    ';
                exit();
            }
        }
        /*CONDITION 4************SI L'ASSURE EST EN VIGUEUR ***********/
    }
    return $page_data;
}

function photo_assure($matricule)
{
    // EN LIGNE
    $chemin_photo = "../imagesogemad/".$matricule.".png";

    if(File::exists($chemin_photo))
    {
        $chemin_photo = "https://www.caresogemad.net/imagesogemad/".$matricule.".png";
    }else
    {
        # PHOTO PAR DEFAUT
        $chemin_photo = config('app.url')."public/uploads/imagesogemad/default.jpg";
    }
    return $chemin_photo;
}

function type_tarification(string $tarif_AP, string $tarif_AM, string $type_tarif)
{
    # CONTROLE POUR LE CHOIX DE LA TABLE DE TARIFICATION

	if($type_tarif){

		if($type_tarif=='N'){ # si la tarification de l'assuré est TARIF NORMAL
            # Tarif souscrit par l'assuré
            $tarificationC ='Tarification SOGEMAD';
            $niveau_assure = 1 ;
            $table_assure = 'tarifpresta' ;
            $page_data['tarificationC'] = "TARIFICATION NORMALE";
		}else{ # si la tarification de l'assuré n'est pas TARIF NORMAL

			switch ($type_tarif) {
				case 'AM':
                    # Tarif souscrit par l'assuré
                    $tarificationC ='Tarification Mutuelle';
                    $niveau_assure = 2 ;
                    $table_assure = 'tarifpresta_am' ;
                    $page_data['tarificationC'] = "TARIFICATION REGIME AUTOFINANCE";
				break;

				case 'AP':
                    # Tarif souscrit par l'assuré
                    $tarificationC ='Tarification Regime Assurance';
                    $niveau_assure = 3 ;
                    $table_assure = 'tarifpresta_ap' ;
                    $page_data['tarificationC'] = "TARIFICATION REGIME ASSURANCE";
				break;

				case 'PB':
                    # Tarif souscrit par l'assuré
                    $tarificationC ='Tarification Prime Basse';
                    $niveau_assure = 0 ;
                    $table_assure = 'tarifpresta_pb' ;
                    $page_data['tarificationC'] = "TARIFICATION PRIME BASSE";
				break;

				default:
					# Tarif souscrit par l'assuré
                    $tarificationC ='Tarification SOGEMAD';
                    $niveau_assure = 1 ;
                    $table_assure = 'tarifpresta' ;
                    $page_data['tarificationC'] = "TARIFICATION NORMALE";
				break;
			}
		}
	}

    if(($tarif_AP == 1) && ($tarif_AM == 1)){
        if($type_tarif != 'AP'){
            # Tarif appliqué à l'assuré
            $page_data['tarificationA'] = "TARIFICATION REGIME AUTOFINANCE";
            # Tarif pratiqué (prestataire)
            $page_data['tarificationP'] = "TARIFICATION REGIME AUTOFINANCE";
            # Table de tarifs du prestataire
            $page_data['table_de_tarification'] = 'tarifpresta_am';
            $page_data['niveau_presta'] = 2 ;
            $page_data['niveau_assure'] = $niveau_assure ;
            # Table de tarifs de l'assure
            $page_data['table_assure'] = $table_assure ;

            return $page_data;

        }else{
            # Tarif appliqué à l'assuré
            $page_data['tarificationA'] = "TARIFICATION REGIME ASSURANCE";
            # Tarif pratiqué (prestataire)
            $page_data['tarificationP'] = "TARIFICATION REGIME ASSURANCE";
            # Table de tarifs du prestataire
            $page_data['table_de_tarification'] = 'tarifpresta_ap';
            $page_data['niveau_presta'] = 3 ;
            $page_data['niveau_assure'] = $niveau_assure ;
            # Table de tarifs de l'assure
            $page_data['table_assure'] = $table_assure ;

            return $page_data;
        }
    }

    if(($tarif_AP == 0) && ($tarif_AM == 1)){
        # Tarif appliqué à l'assuré
        $page_data['tarificationA'] = "TARIFICATION REGIME AUTOFINANCE";
        # Tarif pratiqué (prestataire)
        $page_data['tarificationP'] = "TARIFICATION REGIME AUTOFINANCE";
        # Table de tarifs du prestataire
        $page_data['table_de_tarification'] = 'tarifpresta_am';
        $page_data['niveau_presta'] = 2 ;
        $page_data['niveau_assure'] = $niveau_assure ;
        # Table de tarifs de l'assure
        $page_data['table_assure'] = $table_assure ;

        return $page_data;
    }

    if(($tarif_AP == 1) && ($tarif_AM == 0)){
        # Tarif appliqué à l'assuré
        $page_data['tarificationA'] = "TARIFICATION REGIME ASSURANCE";
        # Tarif pratiqué (prestataire)
        $page_data['tarificationP'] = "TARIFICATION REGIME ASSURANCE";
        # Table de tarifs du prestataire
        $page_data['table_de_tarification'] = 'tarifpresta_ap';
        $page_data['niveau_presta'] = 3 ;
        $page_data['niveau_assure'] = $niveau_assure ;
        # Table de tarifs de l'assure
        $page_data['table_assure'] = $table_assure ;

        return $page_data;
    }

    if(($tarif_AP == 0) && ($tarif_AM == 0)){
        # Tarif appliqué à l'assuré
        $page_data['tarificationA'] = "TARIFICATION NORMALE";
        # Tarif pratiqué (prestataire)
        $page_data['tarificationP'] = "TARIFICATION NORMALE";
        # Table de tarifs du prestataire
        $page_data['table_de_tarification'] = 'tarifpresta';
        $page_data['niveau_presta'] = 1 ;
        $page_data['niveau_assure'] = $niveau_assure ;
        # Table de tarifs de l'assure
        //$page_data['table_assure'] = $table_assure ;
        $page_data['table_assure'] = 'tarifpresta' ;

        return $page_data;
    }
}

# RECHERCHER UN ADHERENT PRINCIPAL
function recherche_adherent_principal($numfam)
{
    $all_model = new All_model();
    return $all_model->recherche_adherent_principal($numfam);
}

# SUPPRIMER UNE LIGNE
function supprime($table, $id, $valeur_id)
{
    $all_model = new All_model();
    $all_model->delete_ligne($table, $id, $valeur_id);
    return 0;
}

# SUPPRIMER UNE LIGNE
function annule($numbon, $motif)
{
    $all_model = new All_model();
    $radical = \App\Support\RequestNumber::radicalFromNumber($numbon);

    if(($radical == 'ANA')||($radical == 'RAD'))
    {
        $donnees = array('annule' => 1, 'date_annule' => dateheure(3), 'motif_annule' => $motif, 'user_annule' => session()->get('userdata')['user_name']);
        $all_model->update_ligne('bondanalyse', $donnees, 'numbonanal', $numbon);
    }else
    {
        $donnees = array('annule' => 1, 'date_annule' => dateheure(3),'motif_annule' => $motif, 'user_annule' => session()->get('userdata')['user_name']);
        $all_model->update_ligne('prischar', $donnees, 'numpch', $numbon);
    }
}

# LIBERER LA DEMANDE QUI ETAIT EN COURS DE TRAITEMENT
function libere_demandes()
{
    $all_model = new All_model();

    # DEMANDE HOSPIT MATERNITE
    $donnees = array('login_traitement_en_cours' => null);
    $all_model->update_ligne('demandeprischar', $donnees, 'login_traitement_en_cours', session()->get('userdata')['user_name']);

    # DEMANDE DENTAIRE
    $donnees = array('login_traitement_en_cours' => null);
    $all_model->update_ligne('dentaire', $donnees, 'login_traitement_en_cours', session()->get('userdata')['user_name']);

    return 0;
}

# OBTENIR LE CODE GARANTIE ET NATURE DE LA PRISE EN CHARGE
function codgaran_natpch_prischar($radical)
{
    $radical = \App\Support\RequestNumber::radicalFromNumber($radical);
    $page_data['garantie'] = "";
    $page_data['natpch'] = "";
    if($radical == 'HO'){$page_data['garantie'] = 'HOS'; $page_data['libelle_nature'] = 'HOSPITALISATION'; $page_data['natpch'] = 1;}
    if($radical == 'MA'){$page_data['garantie'] = 'MAT'; $page_data['libelle_nature'] = 'MATERNITE'; $page_data['natpch'] = 2;}
    if($radical == 'OP'){$page_data['garantie'] = 'OPTIQ'; $page_data['libelle_nature'] = 'OPTIQUE'; $page_data['natpch'] = 3;}
    if($radical == 'CH'){$page_data['garantie'] = 'CHIR'; $page_data['libelle_nature'] = 'CHIRURGIE'; $page_data['natpch'] = 4;}
    if($radical == 'MO'){$page_data['garantie'] = 'HOS'; $page_data['libelle_nature'] = 'MISE EN OBSERVATION'; $page_data['natpch'] = 5;}
    if($radical == 'SI'){$page_data['garantie'] = 'SOIN'; $page_data['libelle_nature'] = 'SOINS INFIRMIERS'; $page_data['natpch'] = 6;}
    if($radical == 'RE'){$page_data['garantie'] = 'REED'; $page_data['libelle_nature'] = 'REEDUCATION'; $page_data['natpch'] = 7;}
    if($radical == 'SD'){$page_data['garantie'] = 'DENT'; $page_data['libelle_nature'] = 'SOINS DENTAIRES'; $page_data['natpch'] = 8;}
    if($radical == 'ANA'){$page_data['garantie'] = 'EXAM'; $page_data['libelle_nature'] = 'BIOLOGIE'; $page_data['natpch'] = '';}
    if($radical == 'RAD'){$page_data['garantie'] = 'EXAM'; $page_data['libelle_nature'] = 'IMAGERIE'; $page_data['natpch'] = '';}
    return $page_data;
}

# GENERER UN NUMERO DE PRISE EN CHARGE
function genere_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $table_demande_accordee, $champ_demande_accordee, $radical)
{
    $all_model = new All_model();
    $numero_en_attente = $all_model->max_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $radical)?->numdemande ?? "";
    $numero_accordee = $all_model->max_numero_prise_en_charge($table_demande_accordee, $champ_demande_accordee, $radical)?->numdemande ?? "";

    return \App\Support\RequestNumber::next(
        $radical,
        [$numero_en_attente, $numero_accordee],
        date('Y')
    );
}
# METHODE D'ENVOI DE SMS : INFOBIP
function methode_info_bip($username,$password,$sender,$text,$base_url,$to)
{
    $requete = "";
	$num= substr($to,-10);
	$to='+225'.$num;
	$data = array(
		'user' => $username,
		'password' => $password,
		'sender' => $sender,
		'type' => 'LongSMS',
		'GSM' => $to,
		'SMSText' => $text,
	);
	foreach ($data as $parametre => $valeur) {
		$requete .= $parametre.'='.urlencode($valeur).'&';
	}
	// $responseJson = file_get_contents($base_url.'?'.$requete);
	return false;
}

# METHODE D'ENVOI DE SMS : DIAWARA
function methode_diawara($username,$password,$sender,$text,$base_url,$to)
{
	$num= substr($to,-10);
	$to='+225'.$num;
	$from = $sender;
	$messageId = '';
	$notifyUrl = '';
	$notifyContentType = '';
	$callbackData = '';

	//$postUrl = "https://api.infobip.com/sms/1/text/advanced";
	$postUrl = $base_url;

	// creating an object for sending SMS
	$destination = array("messageId" => $messageId, "to" => $to);
	$destination = array("to" => $to);

	$message = array(
                    "from" => $from,
                    "destinations" => array($destination),
                    "text" => $text
                    ,"notifyUrl" => $notifyUrl,
                    "notifyContentType" => $notifyContentType,
                    "callbackData" => $callbackData
					);

	$postData = array("messages" => array($message));
	$postDataJson = json_encode($postData);

	$ch = curl_init();
	$header = array("Content-Type:application/json", "Accept:application/json");

	curl_setopt($ch, CURLOPT_URL, $postUrl);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
	curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
	curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
	curl_setopt($ch, CURLOPT_MAXREDIRS, 2);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $postDataJson);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

	// response of the POST request
	// $response = curl_exec($ch);
	curl_close($ch);
	return false;
}

# METHODE D'ENVOI DE SMS : MONDIALSMS
function methode_mondial_sms($username,$password,$sender,$text,$base_url,$to)
{
	$param = array(
        'username' => $username,
        'password' => $password,
        'sender' => $sender,
        'text' => $text,
        'type' => 'text',
    );

	$num= substr($to,-10);
	$to='+225'.$num;
    $recipients = array($to);
    $post = 'to=' . implode(';', $recipients);
    foreach ($param as $key => $val) {
        $post .= '&' . $key . '=' . rawurlencode($val);
    }
    $url = $base_url ;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Connection: close"));
    // $result = curl_exec($ch);
    curl_close($ch);
    return false;
}



# METHODE D'ENVOI DE SMS : MTARGET
function methode_m_target($username,$password,$sender,$text,$base_url,$to,$methode)
{
	$num= substr($to,-10);
	$to='+225'.$num;
	$postUrl = $base_url;
	$curl = curl_init();

	curl_setopt_array($curl, array(
	CURLOPT_URL => $postUrl,
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => "",
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 30,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => "POST",
	CURLOPT_POSTFIELDS => "username=".$username."&password=".$password."&msisdn=".$to."&msg=".$text."&sender=".$sender."",
	  CURLOPT_SSL_VERIFYPEER => false,
	));

	// $response = curl_exec($curl);
	curl_close($curl);
	return false;
}

# METHODE D'ENVOI DE SMS : ORANGE (avec OAuth 2.0)
function methode_orange($username,$password,$sender,$text,$base_url,$to)
{
    // $username = Client ID Orange
    // $password = Client Secret Orange
    // Étape 1 : Obtenir le token OAuth
    \Log::info("[ORANGE] Génération du token OAuth...");

    $curlToken = curl_init();
    curl_setopt_array($curlToken, array(
        CURLOPT_URL => "https://api.orange.com/oauth/v3/token",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_HTTPHEADER => array(
            "Authorization: Basic " . base64_encode($username . ':' . $password),
            "Content-Type: application/x-www-form-urlencoded"
        ),
        CURLOPT_POSTFIELDS => "grant_type=client_credentials",
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ));

    // $tokenResponse = curl_exec($curlToken);
    $tokenErr = curl_error($curlToken);
    $tokenHttpCode = curl_getinfo($curlToken, CURLINFO_HTTP_CODE);
    curl_close($curlToken);

    if ($tokenErr) {
        \Log::error("[ORANGE] Erreur cURL lors de la génération du token: {$tokenErr}");
        return "cURL Error (Token): " . $tokenErr;
    }

    if ($tokenHttpCode !== 200) {
        \Log::error("[ORANGE] Échec de la génération du token OAuth (HTTP {$tokenHttpCode}): " . $tokenResponse);
        return false;
    }

    $tokenData = json_decode($tokenResponse, true);
    if (!isset($tokenData['access_token'])) {
        \Log::error("[ORANGE] Token OAuth non trouvé dans la réponse: " . $tokenResponse);
        return false;
    }

    $accessToken = $tokenData['access_token'];
    \Log::info("[ORANGE] Token OAuth généré avec succès (expire dans {$tokenData['expires_in']}s)");

    // Étape 2 : Envoyer le SMS avec le token
    $num = substr($to, -10);
    $to = '+225' . $num;

    // Construire l'URL complète avec le sender
    $postUrl = rtrim($base_url, '/') . '/' . urlencode($sender) . '/requests';

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $postUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer " . $accessToken,
            "Content-Type: application/json"
        ),
        CURLOPT_POSTFIELDS => json_encode(array(
            "outboundSMSMessageRequest" => array(
                "address" => array($to),
                "senderAddress" => $sender,
                "outboundSMSTextMessage" => array(
                    "message" => $text
                )
            )
        )),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ));

    // $response = curl_exec($curl);
    $err = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    \Log::info("[ORANGE] Requête SMS: TO={$to}, URL={$postUrl}, HTTP={$httpCode}");

    if($err) {
        \Log::error("[ORANGE] Erreur cURL lors de l'envoi SMS: {$err}");
        return "cURL Error #:" . $err;
    } else {
        \Log::info("[ORANGE] Réponse brute (HTTP {$httpCode}): " . substr($response, 0, 500));

        // Orange retourne 201/200 pour succès
        if(in_array($httpCode, [200, 201])) {
            \Log::info("[ORANGE] SMS envoyé avec succès !");
            return 'OK';
        } else {
            \Log::error("[ORANGE] Erreur API (HTTP {$httpCode}): " . $response);
            return false;
        }
    }
}

# FONCTION D'ENVOI DE SMS SELON LA METHODE D'ENVOI A UTILISER
function executer_envoi($username,$password,$sender,$text,$base_url,$to,$methode)
{
    switch ($methode)
    {
        case 1 :
            // Envoi SMS temporairement désactivé.
            break;
        case 2:
            // Envoi SMS temporairement désactivé.
            break;
        case 3:
            // Envoi SMS temporairement désactivé.
            break;
        case 4:
            // Envoi SMS temporairement désactivé.
            break;
        case 5:
            // Envoi SMS temporairement désactivé.
            break;
        case 6:
            // Envoi SMS temporairement désactivé.
            break;
        default:
            \Log::warning("Méthode SMS non reconnue: " . $methode);
            return false;
    }
    return false;
}

# ENVOYER SMS EN PRECISANT L'INDICE
function envoyer_sms_indice($to, $text, $indice)
{
    // executer_envoi($username, $password, $sender, $text, $base_url, $to, $methode);
    return false;
}

# SOLDE DU COMPTE SMS MONDIAL_SMS
function solde_mondial_sms()
{
    $url = "https://smpp1.valorisetelecom.com/api/api_balance.php?username=SOGEMAD&password=102030SO";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    //curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Connection: close"));
    $result = curl_exec($ch);

    curl_close($ch);
    return $result;
}

# SOLDE DU COMPTE SMS MTARGET_SMS
function solde_m_target()
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api-public.mtarget.fr/balance?username=sogemad&password=ONCZLhKz",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "GET",
      CURLOPT_SSL_VERIFYPEER => false,
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
      return "cURL Error #:" . $err;
    } else {
       $response = json_decode($response) ;
       return $response->{'amount'} ;
    }
}


# SELECTION DE LA COULEUR DU NOMBRE DE DEMANDE EN ATTENTE
function class_nombre_demande_en_attente($nombre)
{
    if($nombre == 0){$class = "secondary";}
    if(($nombre > 0)&&($nombre <= 5)){$class = "info";}
    if(($nombre > 5)&&($nombre < 10)){$class = "warning";}
    if($nombre >= 10){$class = "danger";}
    return $class;
}

function code_validation_demande()
{
    $all_model = new All_model();

    do
    {
        $localIP = getHostByName(php_uname('n'));
        $iparr = explode(".", $localIP);
        $lastIpChar = $iparr[3];
        $composeIp ='00'.$lastIpChar;
        $ip = substr($composeIp, -3);
        $mois = date("m");
        $annee = date("Y");
        $periode = $mois.'/'.$annee;
        $arr2 = str_split($annee, 2);
        $fin=$arr2[1];
        $random_chars="";
        $characters = array("A","B","C","D","E","F","G","H","J","K","L","M","N","P","Q","R","S","T","U","V","W","X","Y","Z","1","2","3","4","5","6","7","8","9");
        $keys = array();
        while(count($keys) < 5) {
            $x = mt_rand(0, count($characters)-1);
            if(!in_array($x, $keys)) {
                $keys[] = $x;
            }
        }
        foreach($keys as $key){
            $random_chars .= $characters[$key];
        }
        $code ='V'.$ip.$random_chars.$fin;
        $resultat = $all_model->get_table_where('codevaldemande', 'codevalidation', $code);
    } while (count($resultat) > 0);
    return $code;
}

function typeTarificationAssure(string $type_tarif) : array
{
	# CONTROLE POUR LE CHOIX DE LA TABLE DE TARIFICATION

	if($type_tarif){

		if($type_tarif==='N'){ # si la tarification de l'assuré est TARIF NORMAL
			$surfixe = '';
			$tarificationA = "Tarification SOGEMAD";
            $tarificationC ='Tarification SOGEMAD';
		}else{ # si la tarification de l'assuré n'est pas TARIF NORMAL

			switch ($type_tarif) {
				case 'AM':
					$acpci = 'Mutuelle';
                    $tarificationC ='Tarification Mutuelle';
				break;

				case 'AP':
					$acpci = 'Assurance';
                    $tarificationC ='Tarification Regime Assurance';
				break;

				case 'PB':
					$acpci = 'Economique';
                    $tarificationC ='Tarification Prime Basse';
				break;

				default:
					# code...
				break;
			}

			$tarif_='tarif_'; # prefixe de variable

			$nomvariable = $tarif_.$type_tarif; # nom de variable (qui sera tarif_AM si type_tarif=AM / ou tarif_AP si type_tarif = AP)

			$$nomvariable; # une indirection (le nom de la variable est une variable (donnera $tarif_AM ou $tarif_AP))
			# en fonction de la tarification choisie par l'assuré, on verifie si la colonne correspondante dans la table prestataire est à 1; si oui alors le prestataire pratique la tarification choisi pas l'assuré, on ciblera donc la table de tarification terminant pas le code du type de tarification choisi par l'assuré. si non, alors le prestataire ne pratique pas la tarification choisie par l'assuré, on ciblera donc la table de tarification par defaut( celle sans surfixe)
			if($$nomvariable==1){
				$surfixe = '_'.strtolower($type_tarif);
				$tarificationA="Tarification Regime ".$acpci;
			}else{
				$surfixe = '';
				$tarificationA ="Tarification SOGEMAD";
			}
		}

		# $tabletarif = $tabletarif.$surfixe;
		if($tarif_AP ?? '' == 1){
			$page_data['table'] = $tabletarif = 'tarifpresta_ap';

			$page_data['tarificationA'] = "Tarification ACPCI Assurance";

			$page_data['niveau_presta'] = 3 ;
		}

		if($tarif_AM ?? '' == 1){
			$page_data['table'] = $tabletarif = 'tarifpresta_am';

			$page_data['tarificationA'] = "Tarification ACPCI Mutuelle";

			$page_data['niveau_presta'] = 2 ;
		}

		if(($tarif_AP ?? '' == 0) && ($tarif_AM ?? '' == 0)){
			$page_data['table'] = $tabletarif = 'tarifpresta';

			$page_data['tarificationA'] = "Tarification SOGEMAD";

			$page_data['niveau_presta'] = 1 ;
		}
	}

    # Tarif appliqué à l'assuré
	$page_data['tarificationA'] = $tarificationA;

    # Tarif souscrit (client)
	$page_data['tarificationC'] = $tarificationC;

    return $page_data;
}

function formaterUnNumeroDeBon(string $numero_bon) : string
{
    $taille = 7 ;
    //endsWithLetter($numero_bon) ? $taille = 8 : $taille = 7;
    endsWithLetter($numero_bon) && strtoupper(substr($numero_bon, -1)) !== 'P' ? $taille = 8 : $taille = 7;

    if(strlen(trim($numero_bon)) > $taille){
    	   $numero_bon = substr($numero_bon,-$taille) ;
    }

	while(strlen(trim($numero_bon)) < $taille)
	{
	    $numero_bon = '0'.$numero_bon;
    }

	return $numero_bon ;

}

function controlParticulierAvantEnregistrementDuBon(string $matricule, string $codgaran, string $type_bon)
{
    $all_model = new All_model();

	$output = array('status' => 'success');

	if($matricule){
		$policeAssure = trim(substr($matricule, 0, 4)) ;
        $codpresta = session()->get('userdata')['user_codpresta'];
		$table = 'presta';
		$id_name = 'codpresta';
		$id = $codpresta ;

		$dateDuJour = dateheure(3);

		$date_autorisation = $dateDuJour ;

		$infos_autorisation  = $all_model->getAutorisationsDiverses($type_bon, $matricule, $codpresta, $codgaran, $date_autorisation) ;

		$infos_prestataire  = $all_model->get_fullrow($table, $id_name, $id) ;

		$categoriePresta = $infos_prestataire->codecateg;

			if(empty($infos_autorisation)){
				/**CONTROLE JOURNALIER DES CONSULTATIONS EFFECTUEES PAR L'ASSURE  **/

					$dateDuJour = dateheure(3);

					//RECHERCHE DU NOMBRE DE BON PRESCRIT DANS LA JOURNEE POUR CET PATIENT
					$resultBonPrescrit  = $all_model->getNbreDeBonJournalier($matricule);

					$nbreDeBonPrescrit = (!empty($resultBonPrescrit) && isset($resultBonPrescrit[0]->nbreDeBonJour)) ? $resultBonPrescrit[0]->nbreDeBonJour : 0;

					$dateMax = (!empty($resultBonPrescrit) && isset($resultBonPrescrit[0]->dateMax)) ? $resultBonPrescrit[0]->dateMax : null;


					if(($categoriePresta == 15)&&($codpresta != 1)&&($codpresta != 'S1369INF')&&($codpresta != 'S1357INF') && ($codpresta != 'S1390INF')) // SI ON SE TROUVE DANS UNE INFIRMERIE
					{
						$resultBonSemaine  = $all_model->getNbreDeBonHebdo($matricule);

						$bonDeLaSemaine = (!empty($resultBonSemaine) && isset($resultBonSemaine[0]->nbreDeBon)) ? $resultBonSemaine[0]->nbreDeBon : 0;

						$dateBonDeLaSemaine = (!empty($resultBonSemaine) && isset($resultBonSemaine[0]->dateMax)) ? $resultBonSemaine[0]->dateMax : null;

						/*if($nbreDeBonPrescrit >= 1)
						{
							$output['status'] = 'error';

							$output['message'] = "Un bon de consultation a déjà été enregistré aujourd'hui pour cet assuré.
			                                Vous n'êtes donc pas autorisé à enregistrer celui-ci.
			                                Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants :
			                                01 52 10 81 12 / 01 72 59 53 18 / 07 57 35 95 19.";

			                return $output;

						}*/

					}
					else // SI ON SE TROUVE DANS UN CENTRE AUTRE QU'UNE INFIRMERIE
					{
						if($nbreDeBonPrescrit >= 2)
						{
							$output['status'] = 'error';

							$output['message'] = "Deux bons de consultation ont déjà été enregistrés aujourd'hui pour cet assuré.
			                                Vous n'êtes donc pas autorisé à enregistrer celui-ci.";

			                return $output;
						}
					}

			/**CONTROLE MENSUEL DES CONSULTATIONS EFFECTUEES PAR L'ASSURE **/

					if(($categoriePresta == 15)||($codpresta== 1))
					{
						$resultBonFacture  = $all_model->getNbreDeBonMensuel($matricule);

						$nbreDeBon = $resultBonFacture[0]->nbreDeBon;

						$dateMax = $resultBonFacture[0]->dateMax;
					}
					else
					{
						$resultBonFacture  = $all_model->getNbreDeBonMensuelAutre($matricule);

						$nbreDeBon = $resultBonFacture[0]->nbreDeBon;

						$dateMax = $resultBonFacture[0]->dateMax;
					}

			/**SI LE NOMBRE DE BONS FACTURE A DEJE ATTEINT 3 **/

					if ($nbreDeBon >= 3)
					{
						$dateDuJour = dateheure(1);

						$diffEntreDate = strtotime($dateDuJour)-strtotime($dateMax);
						$nbreDeJour = intval($diffEntreDate/86400)+1;

			/**SI LE NOMBRE DE JOURS ENTRE LA DERNIERE CONSULTATION ET CELLE DU JOUR EXEDE 15 **/

							/**AUCUNE CONSULTATION N'EST POSSIBLE CAR LE STOCK DE 3 BONS EST EPUISE POUR CET ASSURE **/

							$output['status'] = 'error';

							$output['message'] = "L'assuré a épuisé son stock de bons octroyé par SOGEMAD.
													Veuillez informer l'assurance SOGEMAD aux numéros suivants :
													01 52 10 81 12 / 01 72 59 53 18 / 07 57 35 95 19.
													Sinon, aucune consultation ne sera possible pour l'assuré.";

			                return $output;

					}

					if($policeAssure == '1100')
					{
						$resultBonFacture  = $all_model->getNbreDeBonMensuel($matricule);

						$nbreDeBonGandour = $resultBonFacture[0]->nbreDeBon;

						$dateMax = $resultBonFacture[0]->dateMax;

						/**SI LE NOMBRE DE BONS FACTURE OU PAS A DEJE ATTEINT 3 **/

						if ($nbreDeBonGandour >= 3)
						{
							$dateDuJour = dateheure(1);

							$diffEntreDate = strtotime($dateDuJour)-strtotime($dateMax);
							$nbreDeJour = intval($diffEntreDate/86400)+1;

							/**AUCUNE CONSULTATION N'EST POSSIBLE CAR LE STOCK DE 3 BONS EST EPUISE POUR CET ASSURE **/

							$output['status'] = 'error';

							$output['message'] = "L'assuré de la NOUVELLE PARFUMERIE GANDOUR a épuisé son stock de bons octroyé par SOGEMAD.
												Veuillez informer l'assurance SOGEMAD aux numéros suivants :
												01 52 10 81 12 / 01 72 59 53 18 / 07 57 35 95 19.
												Sinon, aucune consultation ne sera possible pour l'assuré.";

				            return $output;

						}
					}

				}else{

					$nbre_bon_autorise = $infos_autorisation[0]->nbre_bon_autorise;

					$nbre_bon_imprime = $infos_autorisation[0]->nbre_bon_imprime;

					if($nbre_bon_imprime == $nbre_bon_autorise)
					{
						$output['status'] = 'error';

						$output['message'] = "Le nombre de bon de consultation autorisé aujourd'hui pour cet assuré a été atteint.
												Vous n'êtes donc pas autorisé à enregistrer celui-ci.
												Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants :
												01 52 10 81 12 / 01 72 59 53 18 / 07 57 35 95 19.";

						return $output;

					}else{

						$nbre_bon_imprime = $nbre_bon_imprime + 1 ;

						$data = array('nbre_bon_imprime' => $nbre_bon_imprime);

						$all_model->update_ligne('autorisations_diverses', $data, 'id', $infos_autorisation[0]->id);

						$output['status'] = 'success';

						$output['message'] = "";

					}
				}

			return $output;
		}
	}

function bonChronologiqueDisponible($gestion_par_service, $codeservice, $date_new_gestion)
{
    $all_model = new All_model();

    $output = array('status' => 'success');

    $codeprestataire = session()->get('userdata')['user_codpresta'];

    $libelleservice = '';

    if($gestion_par_service == 0){

        $retour_infos  = $all_model->getSimpleGestionBon($codeprestataire,$date_new_gestion);

        $i=0;
    }
    else
    {
        $codeservice = session()->get('userdata')['user_codeservice'];

        $prestataire_infos  = $all_model->get_fullrow('presta','codpresta',$codeprestataire);

        $retour_infos  = $all_model->getGestionBon($codeprestataire,$prestataire_infos->date_new_gestion,$codeservice);

        $table = 'service_prestataire';
        $id_name = 'codeservice';
        $id = $codeservice;

        $rowService  = $all_model->get_fullrow($table, $id_name, $id);

        if(!empty($rowService))
        {
            $libelleservice = $rowService->libelleservice ;
        }
        else
        {
            $libelleservice = '';
        }

        $i=0;
    }
        $qteStock = 0 ;

        $qteUtilise = 0 ;

        $qteAnnule = 0 ;

        $stock = '';

        $stock2 = '';

    if(!empty($retour_infos)){

        foreach ($retour_infos as $value)
        {
            $rowBonUtilise  = $all_model->getBonUtilise($value->pliasse,$value->dliasse);

            $rowSeuilBon  = $all_model->getSeuilBon($value->cotypbon);

            $qteBonRestant = $value->qtitesortie - $rowBonUtilise[0]->nbreBon ;

            $qteStock = $qteStock + $qteBonRestant ;

            $rowBNonannule  = $all_model->getBonNonAnnule($value->pliasse,$value->dliasse);

            $qteUtilise = $qteUtilise + $rowBNonannule[0]->nbrebon ;

            $rowBannule  = $all_model->getBonAnnule($value->pliasse,$value->dliasse);

            $qteAnnule = $qteAnnule + $rowBannule[0]->nbrebon ;

            $rowDernierBonUtilise  = $all_model->getDernierBon($value->pliasse,$value->dliasse);

            if(empty($rowDernierBonUtilise) || ($rowDernierBonUtilise == NULL) || (!isset($rowDernierBonUtilise[0]->maxbon)))
            {
                $NouveauBon = $value->pliasse ;
            }
            else
            {
                if(session()->get('userdata')['sans_bon'] == 1)
                {
                    $partie_numerique = substr($rowDernierBonUtilise[0]->maxbon ?? 0, 0, -1); // Supprime la lettre P
                    $partie_numerique_incremente = $partie_numerique + 1;
                    $NouveauBon = $partie_numerique_incremente.'P';
                }else
                {
                    $NouveauBon0 = $rowDernierBonUtilise[0]->maxbon ?? 0 ;
                    $NouveauBon = $NouveauBon0 + 1;
                }
            }

            $i++;

            $qteBonSortie = $value->qtitesortie;

            $pliasse = $value->pliasse ;

            $dliasse = $value->dliasse ;

            $stock = $stock.' [ '.$pliasse .' à '. $dliasse .' ] ' ;
        }

        $nbreBonUtilise = $qteUtilise ;

        $nbreBonAnnule = $qteAnnule ;

        $resteStock = $qteStock;

        $nbdechiffre = strlen($NouveauBon); //compter le nombre de chiffre du numéro de bon

        if($nbdechiffre < 7)
        {
            $str = "" . $NouveauBon ;

            while(strlen($str) < 7)
            {
                $str = "0" . $str;
            }

            $NouveauBon = $str ;
        }


        if($stock == '')
        {
            $output['status'] = 'error';

            $output['bon_a_utilise'] = '';

            $output['resteStock'] = $qteStock;

            $output['message'] = "ATTENTION CONSULTATION IMPOSSIBLE ! ! ! VOUS N'AVEZ PLUS DE BON EN STOCK ; VEUILLEZ CONTACTER SOGEMAD. AUX NUMEROS SUIVANTS : (+225) 20 22 09 71 / 20 01 30 00";

            return $output;

        }
        else
        {
            $output['status'] = 'success';

            $output['bon_a_utilise'] = $NouveauBon;

            $output['resteStock'] = $qteStock;

            $output['message'] = "Votre Stock actuel de bon ".$libelleservice." : <font color='#FF0000' style='font-size:20px;font-weight: bold;'> ".$stock." </font>";

            return $output;

        }

    }else{
        $output['status'] = 'error';

        $output['bon_a_utilise'] = '';

        $output['resteStock'] = $qteStock;

        $output['message'] = "ATTENTION CONSULTATION IMPOSSIBLE ! ! ! VOUS N'AVEZ PLUS DE BON EN STOCK ; VEUILLEZ CONTACTER SOGEMAD. AUX NUMEROS SUIVANTS : (+225) 20 22 09 71 / 20 01 30 00";

        return $output;
    }

}

# OBTENIR LE NOM DE DOMAINE
function nom_de_domaine()
{
    return 'http://'.request()->getHost();
}

function verification_droit_hospitalisation($matricule, $codpresta, $type_prise_en_charge_selectionnee)
{
    $all_model = new All_model();
    $numdemande_modif = "";

    $result0 = $all_model->get_last_hospit_attente($matricule, $codpresta);
    if(count($result0) > 0)
    {
        $message = "Une prise en charge d'hospitalisation est déjà en attente de traitement pour ce patient.<br>
                        Veuillez donc attendre le retour avant d'envoyer une autre.";
        echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="'.$message.'">
            ';
        exit();
    }

    $result = $all_model->get_last_hospit($matricule, $codpresta);
    if(count($result) != 0)
    {
        if(($result[0]->etatdemande == "")||($result[0]->etatdemande == NULL))
        {
            $message = "Une prise en charge d'hospitalisation est déjà en attente de traitement pour ce patient.<br>
                        Veuillez donc attendre le retour avant d'envoyer une autre.";
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="'.$message.'">
                ';
            exit();
        }else
        {
            $infos_prischar = $all_model->get_table_where('prischar', 'numpch', $result[0]->numdemande);
            if(count($infos_prischar) != 0)
            {
                // On transforme les 2 dates en timestamp
                $date1 = strtotime($infos_prischar[0]->finsej);
                $date2 = strtotime(date('Y-m-d'));
                // On récupère la différence de timestamp entre les 2 précédents
                $nbre_jours_timestamp = $date2 - $date1;
                // ** Pour convertir le timestamp (exprimé en secondes) en jours **
                // On sait que 1 heure = 60 secondes * 60 minutes et que 1 jour = 24 heures donc :
                $nbre_jours = (int)($nbre_jours_timestamp/86400); // 86 400 = 60*60*24

                # POUR ENVOYER UNE PROLONGATION
                if(($nbre_jours >= 0)&&($nbre_jours <= 4)&&($type_prise_en_charge_selectionnee == 'prolongation'))
                {
                    return $numdemande_modif = $result[0]->numdemande; // Prolongation
                }

                # LE JOUR DE SORTIE, UNE DEMANDE D'HOSPITALISATION ENVOYEE PASSE EN PROLONGATION
                if(($nbre_jours == 0)&&($type_prise_en_charge_selectionnee == 'initiale'))
                {
                    $message = "Une prise en charge initiale d'hospitalisation est déjà en cours, celle-ci est donc considérée comme une prolongation.<br>
                                Cochez simplement prolongation pour continuer ou le système le fera automatiquement pour vous.";
                    echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="'.$message.'">
                        ';
                    return $numdemande_modif = $result[0]->numdemande; // Prolongation
                }

                # SI L UTILISATEUR ESSAIE D ENVOYER UNE PROLONGATION SANS AVOIR ENVOYE UNE DEMANDE INITIALE
                if(($nbre_jours > 4)&&($type_prise_en_charge_selectionnee == 'prolongation'))
                {
                    $message = "Aucune prise en charge initiale n'a été trouvée pour ce patient.<br>
                                Celle-ci est considérée comme une demande initiale.<br>
                                Veuillez donc cocher initiale pour pouvoir envoyer la demande.";
                    echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="'.$message.'">
                        ';
                    exit();
                }

                # SI LA DATE DE SORTIE N'EST PAS ENCORE ARRIVEE
                if($nbre_jours < 0)
                {
                    $message = "Une prise en charge d'hospitalisation dont le séjour prend fin le ".date_fr($infos_prischar[0]->finsej)." a été déjà accordée pour ce patient.<br>
                                Vous pouvez donc envoyer une autre demande d'hospitalisation pour lui <span style='color: red;'>à partir du ".date_fr($infos_prischar[0]->finsej)."</span>.";
                    echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="'.$message.'">
                        ';
                    exit();
                }
            }

            # SI L UTILISATEUR ESSAIE D ENVOYER UNE PROLONGATION SANS AVOIR ENVOYE UNE DEMANDE INITIALE
            if(($type_prise_en_charge_selectionnee == 'prolongation')&&(count($infos_prischar) === 0))
            {
                $message = "Aucune prise en charge initiale n'a été trouvée pour ce patient.<br>
                            Celle-ci est considérée comme une demande initiale.<br>
                            Veuillez donc cocher initiale pour pouvoir envoyer la demande.";
                echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="'.$message.'">
                    ';
                exit();
            }
        }
    }
}

function verifie_droit_type_prise_en_charge($matricule, $radical, $codpresta, $type_pch, $sexe)
{
    $all_model = new All_model();

    if(($sexe == 1)&&($radical == 'MA'))
    {
        $message_erreur = "La maternité n'est réservée qu'aux femmes.";
        echo '
            <input type="hidden" id="status" value="erreur">
            <input type="hidden" id="message" value="'.$message_erreur.'">
        ';
        exit();
    }

    # CONTROLE DES DEMANDES DE D'HOSPIT/MATERNITE SOUMISES A ENTENTE PREALABLE  Wills ici
    $bon_facture = $all_model->get_nbre_hospit($matricule, $radical);

    if($bon_facture[0]->nbre_de_bon > 3)
    {
        # VERIFICATION D'AUTORISATIONS DIVERSES
        $infos_autorisation  = $all_model->get_autorisations_diverses($radical, $matricule, $codpresta, $radical, dateheure(3));
        if(count($infos_autorisation) === 0)
        {
            // var_dump($infos_autorisation); exit;
            $message_erreur = "<span style='color: red;'>
                                <u><center>ATTENTION VEUILLEZ INFORMER L'ASSURE !!!</center></u><br><br>
                                Vous avez épuisé votre stock de bons en ".$type_pch." pour ce mois.<br>
                                Veuillez contacter l'assurance SOGEMAD aux numéros suivants : <br>
                                27 20 22 09 71 / 01 53 43 44 45 / 01 52 10 81 12 / 07 57 35 95 19. <br>
                                Sinon, aucune demande de prise en charge en ".$type_pch." ne sera possible.<br><br>
                                </span>";
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="'.$message_erreur.'">
            ';
            exit();
        }else
        {
            if($infos_autorisation[0]->nbre_bon_autorise == $infos_autorisation[0]->nbre_bon_imprime)
            {
                $message_erreur = "Le nombre de bon en ".$type_pch." autorisé aujourd'hui pour cet assuré a été atteint.
                                    Vous n'êtes donc pas autorisé à enregistrer celui-ci.
                                    Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants :
                                    27 20 22 09 71 / 01 53 43 44 45 / 01 52 10 81 12 / 07 57 35 95 19.";
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="'.$message_erreur.'">
                ';
                exit();
            }
        }
    }
}

function verifBonInTable($table, $numbon)
{
    $all_model = new All_model();

    switch ($table) {
        case 'prischar':
                    $id_name = 'numpch';
			        $id      = $numbon ;
                    $in_table = $all_model->get_table_where($table, $id_name, $id);

                    if(empty($in_table[0])){
                        $output['status'] = 'error';
                        $output['message'] = "Le bon que vous voulez annuler est innexistant dans la table des prises en charges validées." ;
                        return $output;
                    }else{
                        $prestataire = session()->get('userdata')['user_codpresta'];
                        if(($in_table[0]->codpresta == $prestataire) || $prestataire == 1){
                            $output['status'] = 'success';
                        }else{
                            $output['status'] = 'error';
                            $output['message'] = "Impossible d'annuler cet bon car il n'a pas été validé pour le compte de votre centre.";
                        }
                        return $output;
                    }
            break;

        case 'bondanalyse':
                    $id_name = 'numbonanal';
                    $id      = $numbon ;
                    $in_table = $all_model->get_table_where($table, $id_name, $id);

                    if(empty($in_table[0])){
                        $output['status'] = 'error';
                        $output['message'] = "Le bon que vous voulez annuler est innexistant dans la table des prises en charges d'analyse et radio validées." ;
                        return $output;
                    }else{
                        $prestataire = session()->get('userdata')['user_codpresta'];
                        if(($in_table[0]->codpresta == $prestataire) || $prestataire == 1){
                            $output['status'] = 'success';
                        }else{
                            $output['status'] = 'error';
                            $output['message'] = "Impossible d'annuler cet bon car il n'a pas été validé pour le compte de votre centre.";
                        }
                        return $output;
                    }
            break;
        case 'bon':
                $id_name = 'numbon';
                $id      = $numbon ;
                $in_bon = $all_model->get_table_where($table, $id_name, $id);

                if(empty($in_bon[0])){
                    $output['status'] = 'error';
                    $output['message'] = "Le numéro de bon que vous avez saisi n'a pas encore été utilisé pour une consultation clinique. Veuillez donc l'imprimer avant de poursuivre.";
                    return $output;
                }else{
                    $codpresta = session()->get('userdata')['user_codpresta'];

                    $save_prestabon = $all_model->getSavePrestabon($numbon,$codpresta);

                    if(empty($save_prestabon)){
                        $output['status'] = 'error';
                        $output['message'] = "Le numéro de bon que vous avez saisi n'a pas encore été enregistré et imprimé par votre centre au cours de la consultation clinique.";
                        return $output;
                    }else{
                        if(($save_prestabon[0]->annule) == 1){
                            $output['bon_annule'] = 1;
                        }else{
                            $output['bon_annule'] = 0;
                        }

                        $output['infosBon'] = $save_prestabon[0];

                        $output['status'] = 'success';
                        $output['message'] = "Le numéro de bon est valide. Vous pouvez maintenant poursuivre l'opération entammée.";
                        return $output;
                    }
                }
        break;

        case 'medicservis':
                    $id_name = 'numbon';
                    $id      = $numbon ;

                    $in_medicservis = $all_model->get_table_where($table, $id_name, $id);

                    if(!isset($in_medicservis[0]->numbon)){
                        $output['status'] = 'success';

                        return $output;
                    }else{
                        $table   = 'presta';
                        $id_name = 'codpresta';
                        $id      = $in_medicservis[0]->codpresta ;
                        $presta = $all_model->get_table_where($table, $id_name, $id);
                        $output['status'] = 'error';
                        $output['message'] = "Le numéro de bon que vous avez saisi a été déjà servi à la date du ".date_fr($in_medicservis[0]->Dateservi)." par pharmacie portant le nom : ".$presta[0]->nompresta.". Il est donc impossible de l'annuler.";

                        return $output;
                    }
        break;

        default:
            # code...
        break;
    }
}

function nombreDeJourEntreDeuxDates(string $date1, string $date2)
{
    # On transforme les 2 dates en timestamp
    $date1 = strtotime($date1);
    $date2 = strtotime($date2);

    # On récupère la différence de timestamp entre les 2 précédents
    if($date1 > $date2){
        $nbJoursTimestamp = $date1 - $date2;
    }else{
        $nbJoursTimestamp = $date2 - $date1;
    }

    # Pour convertir le timestamp (exprimé en secondes) en jours
    # On sait que 1 heure = 60 secondes * 60 minutes et que 1 jour = 24 heures donc :
    $nbJours = $nbJoursTimestamp/86400; // 86 400 = 60*60*24

    return $nbJours;
}

function generer_code($table, $id_name, $prefixe)
{
    $all_model = new All_model();
    do {
        // SCRIPT DE GENERATION DU CODE
        $annee = date("Y");
        $arr2 = str_split($annee, 2);
        $fin = $arr2[1]; // recuperation des 2 derniers caractere de l'année
        $random_chars = "";
        $characters = array("A","B","C","D","E","F","G","H","J","K","L","M","N","P","Q","R","S","T","U","V","W","X","Y","Z","1","2","3","4","5","6","7","8","9");
        $keys = array();
        while(count($keys) < 6)
        {
            $x = mt_rand(0, count($characters)-1);
            if(!in_array($x, $keys))
            {
                $keys[] = $x;
            }
        }
        foreach($keys as $key)
        {
            $random_chars .= $characters[$key];
        }
        $code = $prefixe.$random_chars.$fin;
        $result = $all_model->get_table_where($table, $id_name, $code);
    } while (count($result) > 0);
    return $code;
}

function generer_code_produit($table, $id_name, $prefixe)
{
    $annee = date('Y');
    $suffixeAnnee = substr($annee, -2);
    $codesExistants = DB::table($table)
        ->where($id_name, 'like', 'PE%' . $suffixeAnnee)
        ->pluck($id_name);

    $sequence = 1;
    foreach($codesExistants as $codeExistant)
    {
        if(strlen((string) $codeExistant) === 9
            && substr((string) $codeExistant, 0, 2) === 'PE'
            && ctype_digit(substr((string) $codeExistant, 2, 5))
            && substr((string) $codeExistant, 7, 2) === $suffixeAnnee)
        {
            $sequence = max($sequence, intval(substr((string) $codeExistant, 2, 5)) + 1);
        }
    }

    if($sequence > 99999)
    {
        throw new \RuntimeException('La limite annuelle de 99999 produits est atteinte pour l’année '.$annee.'.');
    }

    $code = 'PE' . str_pad((string) $sequence, 5, '0', STR_PAD_LEFT) . $suffixeAnnee;
    $all_model = new All_model();
    if(count($all_model->get_table_where($table, $id_name, $code)) > 0)
    {
        throw new \RuntimeException('Le code produit '.$code.' existe déjà.');
    }

    return $code;
}

function libelle_periode($periode)
{
    $decoup_period = explode('-', $periode);
    $mois = $decoup_period[1];
    if($mois == '01'){$libelle_mois = 'JANVIER ';}
    if($mois == '02'){$libelle_mois = 'FEVRIER ';}
    if($mois == '03'){$libelle_mois = 'MARS ';}
    if($mois == '04'){$libelle_mois = 'AVRIL ';}
    if($mois == '05'){$libelle_mois = 'MAI ';}
    if($mois == '06'){$libelle_mois = 'JUIN ';}
    if($mois == '07'){$libelle_mois = 'JUILLET ';}
    if($mois == '08'){$libelle_mois = 'AOUT ';}
    if($mois == '09'){$libelle_mois = 'SEPTEMBRE ';}
    if($mois == '10'){$libelle_mois = 'OCTOBRE ';}
    if($mois == '11'){$libelle_mois = 'NOVEMBRE ';}
    if($mois == '12'){$libelle_mois = 'DECEMBRE ';}
    return $libelle_mois.$decoup_period[0];
}

function libelle_mois($mois)
{
    if($mois == '1'){$libelle_mois = 'Janvier ';}
    if($mois == '2'){$libelle_mois = 'Février ';}
    if($mois == '3'){$libelle_mois = 'Mars ';}
    if($mois == '4'){$libelle_mois = 'Avril ';}
    if($mois == '5'){$libelle_mois = 'Mais';}
    if($mois == '6'){$libelle_mois = 'Juin';}
    if($mois == '7'){$libelle_mois = 'Juillet';}
    if($mois == '8'){$libelle_mois = 'Août';}
    if($mois == '9'){$libelle_mois = 'Septembre';}
    if($mois == '10'){$libelle_mois = 'Octobre';}
    if($mois == '11'){$libelle_mois = 'Novembre';}
    if($mois == '12'){$libelle_mois = 'Décembre';}
    return $libelle_mois;
}

function generer_matricule_assure($polrempl)
{
    $all_model = new All_model();
    $matricule_numfam = [];
    $result_num = $all_model->get_max_id('adherent', 'numfam');
    $dernNumFam = $result_num;
    $numfam = $dernNumFam + 1;
    /********** Debut Generation du matricule ******************/
    $str = "".$numfam ;
    while(strlen($str) < 7)
    {
        $str = "0".$str;
    }
    $numfam = $str;
    $matricule = $polrempl.$numfam.'01';
    /********** Fin Generation du matricule ******************/
    $famille = $numfam;
    $matricule_numfam = ['matricule' => $matricule, 'numfam' => $famille];
    return $matricule_numfam;
}

function generer_matricule_assure_beneficiaire($polrempl, $numfam, $num_membre)
{
    $all_model = new All_model();
    $matricule_numfam = [];
    /********** Debut Generation du matricule bénéficiaire ******************/
    $str = "".$numfam;
    while(strlen($str) < 7)
    {
        $str = "0".$str;
    }
    $numfam = $str;

    $str1 = "".$num_membre;
    while(strlen($str1) < 2)
    {
        $str1 = "0".$str1;
    }
    $num_membre = $str1;
    $matricule = $polrempl.$numfam.$num_membre;
    /********** Fin Generation du matricule bénéficiaire ******************/
    $matricule_numfam = ['matricule' => $matricule, 'numfam' => $numfam];
    return $matricule_numfam;
}

//FORMATAGE DATETIME TO DATE FR
function date_time_fr($date1)
{
    if($date1)
    {
        list($dateANG, $heure)= explode(" ", $date1);
        list($an,$mois,$j)= explode("-", $dateANG);
        $datefr = $j."/".$mois."/".$an;
        return $datefr;
    }
}

# RENVOYER LA DATE AU FORMAT FRANCAIS JJ/MM/AAAA
function date_fr_libelle($date)
{
    if($date)
    {
        $libelle_mois = "";
        list($an,$mois,$j)= explode("-", $date);
        $datefr = $j."/".$mois."/".$an;
        if($mois == '01'){$libelle_mois = 'Janvier ';}
        if($mois == '02'){$libelle_mois = 'Février ';}
        if($mois == '03'){$libelle_mois = 'Mars ';}
        if($mois == '04'){$libelle_mois = 'Avril ';}
        if($mois == '05'){$libelle_mois = 'Mai ';}
        if($mois == '06'){$libelle_mois = 'Juin ';}
        if($mois == '07'){$libelle_mois = 'Juillet ';}
        if($mois == '08'){$libelle_mois = 'Août ';}
        if($mois == '09'){$libelle_mois = 'Septembre ';}
        if($mois == '10'){$libelle_mois = 'Octobre ';}
        if($mois == '11'){$libelle_mois = 'Novembre ';}
        if($mois == '12'){$libelle_mois = 'Décembre ';}

        return $j." ".$libelle_mois.$an;
    }
}

function generer_code_encaissement($table, $id_name, $prefixe, $longueur)
{
    $all_model = new All_model();
    do {
        // SCRIPT DE GENERATION DU CODE
        $annee = date("Y");
        $arr2 = str_split($annee, 2);
        $fin = $arr2[1]; // recuperation des 2 derniers caractere de l'année
        $random_chars = "";
        $characters = array("A","B","C","D","E","F","G","H","J","K","L","M","N","P","Q","R","S","T","U","V","W","X","Y","Z","1","2","3","4","5","6","7","8","9");
        $keys = array();
        while(count($keys) < $longueur)
        {
            $x = mt_rand(0, count($characters)-1);
            if(!in_array($x, $keys))
            {
                $keys[] = $x;
            }
        }
        foreach($keys as $key)
        {
            $random_chars .= $characters[$key];
        }
        $code = $prefixe.$random_chars.$fin;
        $result = $all_model->get_table_where($table, $id_name, $code);
    } while (count($result) > 0);
    return $code;
}

function get_archive_url($nom_fichier_archive = '')
{
    # REPERTOIRE DES FICHIERS ARCHIVES (A calibrer pour attaquer les fichiers des archives en ligne)
    $fichier = "../archivage/".$nom_fichier_archive.'.jpeg';
    if (file_exists($fichier))
    {
        $url_fichier = config('app.url').$fichier.'?t='.time();
    } else {
        $url_fichier = '';
    }
    return $url_fichier;
}

function generer_numcheq()
{
    $all_model = new All_model();
    do
    {
        $annee = date("Y");
        $arr2 = str_split($annee, 2);
        $fin = $arr2[1];
        $random_chars = "";
        $characters = array("0","1","2","3","4","5","6","7","8","9");
        $keys = array();
        while(count($keys) < 6) {
            $x = mt_rand(0, count($characters)-1);
            if(!in_array($x, $keys)) {
                $keys[] = $x;
            }
        }
        foreach($keys as $key){
            $random_chars .= $characters[$key];
        }
        $numcheq = $random_chars.$fin;
        $nbr_resnumcheq = $all_model->get_table_where('reglement','numcheq', $numcheq);
    } while (count($nbr_resnumcheq) > 0);
    return $numcheq;
}
//FORMATAGE DATETIME TO DATE AU FORMAT ANGLAIS
function date_time_to_date_anglais($date)
{
    if($date)
    {
        list($dateANG, $heure)= explode(" ", $date);
        list($an,$mois,$j)= explode("-", $dateANG);
        $dateAng = $an."-".$mois."-".$j;
        return $dateAng;
    }
}

function image_assure($matricule)
{
    // return "https://caresogemad.net/imagesogemad/".$matricule.".png";
    // $chemin_photo = "public/uploads/imagesogemad/".$matricule.".png";

    // if(File::exists($chemin_photo))
    // {
    //      $chemin_photo = config('app.url')."public/uploads/imagesogemad/".$matricule.".png";
    // }else
    // {
    //     # PHOTO PAR DEFAUT
    //     $chemin_photo = config('app.url')."public/uploads/imagesogemad/default.jpg";
    // }
    // return $chemin_photo;

    // EN LIGNE
    $chemin_photo = "../imagesogemad/".$matricule.".png";

    if(File::exists($chemin_photo))
    {
        $chemin_photo = "https://www.caresogemad.net/imagesogemad/".$matricule.".png";
    }else
    {
        # PHOTO PAR DEFAUT
        $chemin_photo = config('app.url')."public/uploads/imagesogemad/default.jpg";
    }
    return $chemin_photo;
}

function validateDate($date, $format = 'Y-m-d H:i:s')
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}

function int2str2($nombre){
    $nb1 = Array('un','deux','trois','quatre','cinq','six','sept','huit','neuf','dix','onze','douze','treize','quatorze','quinze','seize','dix-sept','dix-huit','dix-neuf');

    $nb2 = Array('vingt','trente','quarante','cinquante','soixante','soixante','quatre-vingt','quatre-vingt');

    # Décomposition du chiffre
    # Séparation du nombre entier et des décimales
    if (preg_match("/\b,\b/i", $nombre)){
        $nombre = explode(',',$nombre);
    }else{
        $nombre = explode('.',$nombre);
    }
    $nmb = $nombre[0];

    # Décomposition du nombre entier par tranche de 3 nombre (centaine, dizaine, unitaire)
    $i=0;
    while(strlen($nmb)>0){
        $nbtmp[$i]=substr($nmb,-3);
        if( strlen($nmb)>3  ){
            $nmb=substr($nmb,0,strlen($nmb)-3);
        }else{
            $nmb='';
        }
        $i++;
    }
    $j=$i;
    $nblet='';
    ## Taitement du côté entier
    for($i=$j;$i>=0;$i--){
        if(strlen(trim($nbtmp[$i]))==3){
            $ntmp=substr($nbtmp[$i],1);

            if(substr($nbtmp[$i],0,1)<>1 && substr($nbtmp[$i],0,1)<>0){
                $nblet.=$nb1[substr($nbtmp[$i],0,1)-1];
                if( $ntmp<>0 ){
                    $nblet.=' cent ';
                }else{
                    $nblet.=' cents ';
                }
            }elseif( substr($nbtmp[$i],0,1)<>0 ){
                $nblet.='cent ';
            }

        }else{
          $ntmp=$nbtmp[$i];
        }

        if($ntmp>0 && $ntmp<20){
            if( !($i==1 && $nbtmp[$i]==1) ){
                $nblet.=$nb1[$ntmp-1].' ';
            }
        }

        if($ntmp>=20 && $ntmp<60){
            switch(substr($ntmp,1,1)){
                case 1 :    $sep=' et ';
                            break;
                case 0 :    $sep='';
                            break;
                default:    $sep='-';
            }
            $nblet.=$nb2[substr($ntmp,0,1)-2].$sep.$nb1[substr($ntmp,1,1)-1].' ';
        }

        if($ntmp>=60 && $ntmp<80){
            $nblet.=$nb2[4];
            switch(substr($ntmp,1,1)){
                case 1 :    $sep=' et ';
                            break;
                case 0 :    $sep='';
                            break;
                default:    $sep='-';
            }

                if(substr($ntmp,0,1)<>7){
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)-1].' ';
                }else{
                    if(substr($ntmp,1,1)+9==9)$sep='-';
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)+9].' ';
                }

        }

        if($ntmp>=80 && $ntmp<100){
            $nblet.=$nb2[6];
            switch(substr($ntmp,1,1)){
                case 1 :    $sep=' et ';
                            break;
                case 0 :    $sep='';
                            break;
                default:    $sep='-';
            }

            //if(substr($ntmp,1,1)<>0){
                if(substr($ntmp,0,1)<>9){
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)-1];
                    if(substr($ntmp,1,1)==0)$nblet.='s';
                }else{
                    if(substr($ntmp,1,1)==0)$sep='-';
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)+9];
                }
            $nblet.=' ';
            //}elseif(substr($ntmp,0,1)<>9){
            //    $nblet.='s ';
            //}else{
            //    $nblet.=' ';
            //}
        }

        if($i==1 && $nbtmp[$i]<>0){
            if($nbtmp[$i]>1){
              $nblet.='mille ';
            }else{
              $nblet.='mille ';
            }
        }


        if($i==2 && $nbtmp[$i]<>0){
            if($nbtmp[$i]>1){
              $nblet.='millions ';
            }else{
              $nblet.='million ';
            }
        }

        if($i==3 && $nbtmp[$i]<>0){
            if($nbtmp[$i]>1){
              $nblet.='milliards ';
            }else{
              $nblet.='milliard ';
            }
        }


    }

    if( $nombre[0]>1 )$nblet.=' ';
    if( $nombre[0]==1 )$nblet.=' ';

    ## Traitement du côté décimale
    if( $nombre[0]>0 && $nombre[1]>0 )$nblet.=' et ';
    $ntmp=substr($nombre[1],0,2);
    if( !empty($ntmp) ){
        if($ntmp>0 && $ntmp<20){
            $nblet.=$nb1[$ntmp-1].' ';
        }

        if($ntmp>=20 && $ntmp<60){
            switch(substr($ntmp,1,1)){
                case 1 :    $sep=' et ';
                            break;
                case 0 :    $sep='';
                            break;
                default:    $sep='-';
            }
            $nblet.=$nb2[substr($ntmp,0,1)-2].$sep.$nb1[substr($ntmp,1,1)-1].' ';
        }

        if($ntmp>=60 && $ntmp<80){
            $nblet.=$nb2[4];
            switch(substr($ntmp,1,1)){
                case 1 :    $sep=' et ';
                            break;
                case 0 :    $sep='';
                            break;
                default:    $sep='-';
            }

                if(substr($ntmp,0,1)<>7){
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)-1].' ';
                }else{
                    if(substr($ntmp,1,1)+9==9)$sep='-';
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)+9].' ';
                }

        }

        if($ntmp>=80 && $ntmp<100){
            $nblet.=$nb2[6];
            switch(substr($ntmp,1,1)){
                case 0 :    $sep='';
                            break;
                default:    $sep='-';
            }

                if(substr($ntmp,0,1)<>9){
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)-1];
                    if(substr($ntmp,1,1)==0)$nblet.='s';
                }else{
                    if(substr($ntmp,1,1)==0)$sep='-';
                    $nblet.=$sep.$nb1[substr($ntmp,1,1)+9];
                }
            $nblet.=' ';

        }

        if($ntmp<>0 && !empty($ntmp) ){
            if($ntmp>1){
                $nblet.='cents ';
            }else{
                $nblet.='cent ';
            }
        }
    }

    return $nblet;

}

function int2str($a)
    {
		$convert = explode('.',$a);
		if ($a<0) return 'MOINS '.int2str(-$a);
		if ($a<17){
		switch ($a){
		case 1: return 'UN';
		case 2: return 'DEUX';
		case 3: return 'TROIS';
		case 4: return 'QUATRE';
		case 5: return 'CINQ';
		case 6: return 'SIX';
		case 7: return 'SEPT';
		case 8: return 'HUIT';
		case 9: return 'NEUF';
		case 10: return 'DIX';
		case 11: return 'ONZE';
		case 12: return 'DOUZE';
		case 13: return 'TREIZE';
		case 14: return 'QUATORZE';
		case 15: return 'QUINZE';
		case 16: return 'SEIZE';
		}
		} else if ($a<20){
		return 'DIX-'.int2str($a-10);
		} else if ($a<100){
		if ($a%10==0){
		switch ($a){
		case 20: return 'VINGT';
		case 30: return 'TRENTE';
		case 40: return 'QUARANTE';
		case 50: return 'CINQUANTE';
		case 60: return 'SOIXANTE';
		case 70: return 'SOIXANTE-DIX';
		case 80: return 'QUATRE-VINGT';
		case 90: return 'QUATRE-VINGT-DIX';
		}
		} elseif (substr($a, -1)==1){
		if( ((int)($a/10)*10)<70 ){
		return int2str((int)($a/10)*10).'-ET-UN';
		} elseif ($a==71) {
		return 'SOIXANTE-ET-ONZE';
		} elseif ($a==81) {
		return 'QUATRE-VINGT-UN';
		} elseif ($a==91) {
		return 'QUATRE-VINGT-ONZE';
		}
		} elseif ($a<70){
		return int2str($a-$a%10).'-'.int2str($a%10);
		} elseif ($a<80){
		return int2str(60).'-'.int2str($a%20);
		} else{
		return int2str(80).'-'.int2str($a%20);
		}
		} else if ($a==100){
		return 'CENT';
		} else if ($a<200){
		return int2str(100).' '.int2str($a%100);
		} else if ($a<1000){
		return int2str((int)($a/100)).' '.int2str(100).' '.int2str($a%100);
		} else if ($a==1000){
		return 'MILLE';
		} else if ($a<2000){
		return int2str(1000).' '.int2str($a%1000).' ';
		} else if ($a<1000000){
		return int2str((int)($a/1000)).' '.int2str(1000).' '.int2str($a%1000);
		}
		else if ($a==1000000){
		return 'MILLION';
		}
		else if ($a<2000000){
		return 'UN MILLION '.int2str($a%1000000).' ';
		}
		else if ($a<1000000000){
		return int2str((int)($a/1000000)).' '.int2str(1000000).' '.int2str($a%1000000);
		}
    }

function generer_code_sortie_bon($table, $id_name, $prefixe, $longueur)
{
    $all_model = new All_model();
    do {
        // SCRIPT DE GENERATION DU CODE
        $annee = date("Y");
        $arr2 = str_split($annee, 2);
        $fin = $arr2[1]; // recuperation des 2 derniers caractere de l'année
        $random_chars = "";
        $characters = array("A","B","C","D","E","F","G","H","J","K","L","M","N","P","Q","R","S","T","U","V","W","X","Y","Z","1","2","3","4","5","6","7","8","9");
        $keys = array();
        while(count($keys) < $longueur)
        {
            $x = mt_rand(0, count($characters)-1);
            if(!in_array($x, $keys))
            {
                $keys[] = $x;
            }
        }
        foreach($keys as $key)
        {
            $random_chars .= $characters[$key];
        }
        $code = $prefixe.$random_chars.$fin;
        $result = $all_model->get_table_where($table, $id_name, $code);
    } while (count($result) > 0);
    return $code;
}

function endsWithLetter($string) {
    // Expression régulière qui vérifie si la chaîne se termine par une lettre (majuscule ou minuscule)
    return preg_match('/[a-zA-Z]$/', $string) === 1;
}

function distribution_automatique($codpresta)
{
    $all_model = new All_model();
    $donnees_derniere_distribution_auto = $all_model->get_derniere_distribution_auto();
    if(count($donnees_derniere_distribution_auto) > 0)
    {
        $dliasse = $donnees_derniere_distribution_auto[0]->dliasse;
    }else
    {
        $dliasse = '000000P';
    }

    $qte_bon_a_approvisionner = session()->get('userdata')['qte_bon_a_approvisionner'];
    $dliasse_numerique = substr($dliasse, 0, -1); // Supprime la lettre S
    $nvlle_pliasse_numerique = $dliasse_numerique + 1;
    $nvlle_dliasse_numerique = $dliasse_numerique + $qte_bon_a_approvisionner;

    # GENERATION DES NOUVEAUX NUMERO DE PLIASSE ET DLIASSE
    $nvlle_pliasse = substr('000000'.$nvlle_pliasse_numerique , -6 ).'P';
    $nvlle_dliasse = substr('000000'.$nvlle_dliasse_numerique , -6 ).'P';

    $codesortie = generer_code_sortie_bon('gestionbon', 'codesortie', 'D', 7) ;
    $donnees = [
                'codesortie' => $codesortie,
                'dateremise' => dateheure(3),
                'codpresta' => $codpresta,
                'bonutilise' => 0,
                'bonannuler' => 0,
                'cotypbon' => 1,
                'qtitesortie' => $qte_bon_a_approvisionner,
                'nomporteur' => session()->get('userdata')['nompresta'],
                'cible' => 0,
                'pliasse' => $nvlle_pliasse,
                'dliasse' => $nvlle_dliasse,
                'codeservice' => 0
              ];
    $all_model->add_ligne('gestionbon', $donnees);

    for($b = $nvlle_pliasse_numerique; $b <= $nvlle_dliasse_numerique; $b++)
    {
        $numbon = substr('000000'.$b , -6 ).'P';
        $donnees = ['codesortie' => $codesortie, 'numbon' => $numbon, 'dateremise' => dateheure(3)];
        $all_model->add_ligne('tdetailbon', $donnees);
    }
}
