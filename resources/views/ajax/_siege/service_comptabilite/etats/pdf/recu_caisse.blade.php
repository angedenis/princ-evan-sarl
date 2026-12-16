
<?php
    // use Dompdf\Dompdf;
    // use Dompdf\Options;
    // use SimpleSoftwareIO\QrCode\Facades\QrCode;
    use App\Models\All_model;
    $all_model = new All_model();

    // Sécurisation : vérifier que $donnees[0] existe avant tout accès
    $libelle_entete = '';
    $num_simple = '';
    if(isset($donnees[0])) {
        $libelle_entete = ($donnees[0]->action == 'enc') ? "BON D'ENTREE DE CAISSE" : "BON DE SORTIE DE CAISSE";
        # FORMATAGE NUMERO RECU
        $num_simple = $donnees[0]->numrecu ?? '';
        $longueur = strlen($num_simple);
        while($longueur < 7)
        {
            $num_simple = '0'.$num_simple;
            $longueur++;
        }
    }
    // Générer le code QR et sauvegarder l'image
    //$mdp_decrypte = openssl_decrypt($mdp, "AES-128-ECB" ,$key_password);   //Decrypter le mdp 
    // $num_operation = "//-_// Numéro de l'opération de caisse //-}// de la comptabilite @ de SOGEMAD-CA ###+";
    // $numenreg_cripte = openssl_encrypt($numenreg, "AES-128-ECB" ,$num_operation);   //Crypter le mdp
    // $qr_code = "https://sogemadcare.com/site/gddjiubsffxq325kaxpm887oudjn56709/".$numenreg_cripte; // Remplacez par vos propres données
    // QrCode::size(90)->generate($qr_code, "uploads/qr_code/".session()->get('userdata')['user_name'].".png");
?>

<title>Reçu de l'opération N° {{$numenreg}}</title>
<!-- FORCER ORIENTATION PORTRAIT ET AMÉLIORER LE DESIGN -->
<style>
    @page {
        size: A4 portrait;
        margin: 1.5cm 1.2cm 1.5cm 1.2cm;
    }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f8f9fa;
        color: #222;
    }
    .recu-container {
        border: 1.5px solid #007bff;
        border-radius: 10px;
        background: #fff;
        padding: 18px 28px 18px 28px;
        margin-bottom: 18px;
    }
    .entete-table {
        width: 100%;
        border: none;
    }
    .entete-table td {
        vertical-align: top;
        padding: 0 8px;
    }
    .entete-logo {
        width: 120px;
        height: 48px;
        border-radius: 6px;
    }
    .entete-rciv {
        font-size: 11pt;
        color: #007bff;
        font-weight: bold;
    }
    .entete-union {
        font-size: 9pt;
        color: #555;
    }
    .entete-num {
        font-size: 11pt;
        color: #222;
        font-weight: bold;
    }
    .entete-libelle {
        font-size: 12pt;
        color: #007bff;
        font-weight: bold;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        background: #e9ecef;
        border-radius: 6px;
        margin-bottom: 10px;
    }
    .info-table td {
        padding: 8px 0;
        font-size: 13pt;
    }
    .details-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .details-table td {
        padding: 7px 6px;
        font-size: 11pt;
        border-bottom: 1px solid #dee2e6;
    }
    .details-table tr:last-child td {
        border-bottom: none;
    }
    .details-label {
        color: #555;
        font-weight: 500;
        width: 28%;
    }
    .details-value {
        color: #222;
        font-weight: bold;
        width: 72%;
        font-size: 13pt;
    }
    .visa-table {
        width: 100%;
        border-collapse: collapse;
        background: #f1f3f6;
        border-radius: 6px;
    }
    .visa-table td {
        padding: 12px 0 8px 0;
        font-size: 12pt;
        text-align: center;
        border-bottom: 1px dashed #b0b0b0;
    }
    .visa-table tr:last-child td {
        border-bottom: none;
    }
    .visa-label {
        color: #007bff;
        font-weight: bold;
    }
    .visa-value {
        color: #222;
        font-size: 12pt;
        font-weight: 600;
    }
    hr {
        border: none;
        border-top: 1.5px dashed #007bff;
        margin: 18px 0;
    }
</style>
<?php
    if(isset($donnees[0]))
    {
        if($donnees[0]->codoper == 4)
        {
            $verif_societe_mere = $all_model->get_table_where('client', 'numcli', $donnees[0]->numcli);
            if(count($verif_societe_mere) === 0)
            {
                $verif_sous_societe = $all_model->get_table_where('sousclients', 'numsouscli', $donnees[0]->numcli);
                if(count($verif_sous_societe) > 0)
                {
                    $nom_societe_mere = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $verif_sous_societe[0]->numcli);
                    $beneficiaire = $nom_societe_mere.'/'.$verif_sous_societe[0]->nomsouscli;
                }
            }else
            {
                // $beneficiaire = $verif_societe_mere[0]->nomcli;
                $beneficiaire = $donnees[0]->ndest;
            }
        }else
        {
            $beneficiaire = $donnees[0]->ndest;
        }

        # MONTANT & LIBELLE
        if(isset($donnees_montant_recu[0]))
        {
            $montant_recu = $donnees_montant_recu[0]->montant;
            $libelle_recu = $donnees_montant_recu[0]->libelle;
        }else
        {
            $montant_recu = $donnees[0]->mtpreleve;
            $libelle_recu = $donnees[0]->libel;
        }

?>

    <div class="recu-container">
        <table class="entete-table">
            <tr>
                <td align="left" valign="top">
                    <img class="entete-logo" src="{{config('app.url')}}public/thm/img/logoweb.png">
                </td>
                <td align="center" valign="top">
                    <span style="font-size: 8pt;">
                        Abidjan Plateau BD Delafosse,<br>
                        SICOGI Cité Esculape 2 Bat. G,<br>
                        2<sup>ème</sup> étage face BCEAO,<br>
                        11 BP 1310 Abidjan 11, Tél.: (225) 27 20 22 09 71<br>
                        Tél.: (225) 27 20 22 09 48 / Fax: (225) 27 20 22 09 56
                    </span>
                </td>
                <td align="center" valign="top">
                    <span class="entete-rciv">REPUBLIQUE DE CÔTE D'IVOIRE</span><br>
                    <span class="entete-union"><i>Union - Discipline - Travail</i></span><br>
                    <span class="entete-num"><strong>{{$num_simple ?? ''}}</strong></span><br>
                    <span class="entete-libelle"><strong>{{$libelle_entete}}</strong></span>
                </td>
            </tr>
        </table>
    </div>
    <table class="info-table">
        <tr>
            <td><strong>DATE : {{date_fr($donnees[0]->datenregistre)}}</strong></td>
            <td><strong>N° DE L'OPERATION : {{$numenreg}}</strong></td>
        </tr>
    </table>
    <table class="details-table">
        <tr>
            <td class="details-label">MONTANT EN CHIFFRE :</td>
            <td class="details-value">{{number_format($montant_recu, 0, ',', '.')}} F.CFA</td>
        </tr>
        <tr>
            <td class="details-label">MONTANT EN LETTRE :</td>
            <td class="details-value" style="font-size:11pt;">{{chiffre_vers_lettre($montant_recu)}} FRANCS CFA</td>
        </tr>
        <tr>
            <td class="details-label">MOTIF :</td>
            <td class="details-value" style="font-size:11pt;">{{$libelle_recu}}</td>
        </tr>
    </table>
    <table class="visa-table">
        <tr>
            <td class="visa-label">VISA COMPTABILITE</td>
            <td class="visa-label">VISA BENEFICIAIRE</td>
            <td class="visa-label">MODE DE PAIEMENT</td>
        </tr>
        <tr>
            <td class="visa-value">{{$donnees[0]->user_first_name}}</td>
            <td class="visa-value">{{$beneficiaire}}</td>
            <td class="visa-value">{{$donnees[0]->libtypencais}} @if($donnees[0]->typencais == 3) N° : {{$donnees[0]->ncpte}} @endif</td>
        </tr>
    </table>
    <hr>
    <div class="recu-container">
        <table class="entete-table">
            <tr>
                <td align="left" valign="top">
                    <img class="entete-logo" src="{{config('app.url')}}public/thm/img/logoweb.png">
                </td>
                <td align="center" valign="top">
                    <span style="font-size: 8pt;">
                        Abidjan Plateau BD Delafosse,<br>
                        SICOGI Cité Esculape 2 Bat. G,<br>
                        2<sup>ème</sup> étage face BCEAO,<br>
                        11 BP 1310 Abidjan 11, Tél.: (225) 27 20 22 09 71<br>
                        Tél.: (225) 27 20 22 09 48 / Fax: (225) 27 20 22 09 56
                    </span>
                </td>
                <td align="center" valign="top">
                    <span class="entete-rciv">REPUBLIQUE DE CÔTE D'IVOIRE</span><br>
                    <span class="entete-union"><i>Union - Discipline - Travail</i></span><br>
                    <span class="entete-num"><strong>{{$num_simple ?? ''}}</strong></span><br>
                    <span class="entete-libelle"><strong>{{$libelle_entete}}</strong></span>
                </td>
            </tr>
        </table>
    </div>
    <table class="info-table">
        <tr>
            <td><strong>DATE : {{date_fr($donnees[0]->datenregistre)}}</strong></td>
            <td><strong>N° DE L'OPERATION : {{$numenreg}}</strong></td>
        </tr>
    </table>
    <table class="details-table">
        <tr>
            <td class="details-label">MONTANT EN CHIFFRE :</td>
            <td class="details-value">{{number_format($montant_recu, 0, ',', '.')}} F.CFA</td>
        </tr>
        <tr>
            <td class="details-label">MONTANT EN LETTRE :</td>
            <td class="details-value" style="font-size:11pt;">{{chiffre_vers_lettre($montant_recu)}} FRANCS CFA</td>
        </tr>
        <tr>
            <td class="details-label">MOTIF :</td>
            <td class="details-value" style="font-size:11pt;">{{$libelle_recu}}</td>
        </tr>
    </table>
    <table class="visa-table">
        <tr>
            <td class="visa-label">VISA COMPTABILITE</td>
            <td class="visa-label">VISA BENEFICIAIRE</td>
            <td class="visa-label">MODE DE PAIEMENT</td>
        </tr>
        <tr>
            <td class="visa-value">{{$donnees[0]->user_first_name}}</td>
            <td class="visa-value">{{$beneficiaire}}</td>
            <td class="visa-value">{{$donnees[0]->libtypencais}} @if($donnees[0]->typencais == 3) N° : {{$donnees[0]->ncpte}} @endif</td>
        </tr>
    </table>
    <!-- <center><img src="uploads/qr_code/{{session()->get('userdata')['user_name']}}.png" alt="Code QR"></center> -->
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
                Aucune correspondance trouvée.
            </td>
        </tr>
    </table>
<?php } ?>
