@php
    use App\Models\All_model; $all_model = new All_model();

    if(count($donnees) > 0){}else{echo 'Cette prise en charge est inconnue.<br>Suivez la procédure normale d\'impression si vous possédez cette prise en charge.';exit;}

    $infos_utilisateur = $all_model->get_table_where('user', 'user_username', $donnees[0]->login ?? '');
    $infos_adherent = $all_model->recherche_adherent_principal($donnees[0]->numfam);
    $donnees_tarif_presta = type_tarification($donnees[0]->tarif_AM, $donnees[0]->tarif_AP, $infos_adherent[0]->type_tarif);

    if($donnees[0]->typepch == 2){$type_hospit = 'Prolongation';}else{$type_hospit = 'Initiale';}
    if(count($donnees_code) > 0){$imprime = $donnees_code[0]->imprime;}else{$imprime = '0';}
     $userSignature = '/home/sogemad/public_html/sogemadsante/public/uploads/signature/' . $donnees[0]->login . '.jpg';
     $fileUrl = 'https://sogemad.com/sogemadsante/public/uploads/signature/' . $donnees[0]->login . '.jpg';
    $defaultSignature = asset('uploads/signature/EKOU.jpg');
    $userdata = session()->get('userdata') ?? [];
    $public_qr_validated = $public_qr_validated ?? false;
    $numpchValue = $numpch ?? ($donnees[0]->numpch ?? '');
    $numpchParts = \App\Support\RequestNumber::routeParts($numpchValue);
    $radical = $numpchParts['radical'];
    $numero = $numpchParts['numero'];
    $qrToken = $numpchValue ? hash_hmac('sha256', $numpchValue, config('app.key')) : '';
    $qrDownloadUrl = ($radical && $numero) ? url('impression_prise_en_charge_public/'.$radical.'/'.$numero.'/'.$qrToken) : '';
    $qrDownloadUrlEncoded = $qrDownloadUrl ? urlencode($qrDownloadUrl) : '';
@endphp

<title>Attestation de prise en charge : {{$numpch}}</title>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .bon-container {
            background: #fff;
            max-width: 900px;
            margin: 10px auto 70px auto;
            border-radius: 10px;
            padding: 12px 16px 14px 16px;
        }

        .bon-header {
            display: flex;
            /* justify-content: space-between;
            align-items: center; */
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .bon-header img {
            width: 90px;
            height: 34px;
            border-radius: 4px;
        }

        .bon-title {
            text-align: center;
            color: #0a3d62;
            font-size: 1.05rem;
            font-weight: 700;
            background: #dfe6f3;
            letter-spacing: 0.4px;
            padding: 6px 10px;
            border-radius: 6px;
            margin: 0 0 10px 0;
        }

        .message-box {
            font-size: 0.92rem;
            line-height: 1.45;
            background: #fffbe6;
            border-left: 4px solid #f1c40f;
            padding: 8px 10px;
            border-radius: 6px;
            margin-top: 10px;
        }

        .qr-box {
            margin-top: 6px;
            text-align: center;
        }

        .qr-box img {
            width: 70px;
            height: 70px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            background: #fff;
        }

        .qr-caption {
            font-size: 0.6rem;
            color: #555;
            margin-top: 3px;
        }

        .bon-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .bon-container td,
        .bon-container th {
            padding: 5px 7px;
            border-color: #94a3b8;
        }

        .bon-container table[border="1"] {
            border: 1px solid #94a3b8;
        }

        .bon-container table[border="1"] td,
        .bon-container table[border="1"] th {
            border: 1px solid #94a3b8;
        }

        .bon-container table[style*="border: 1px dashed"] {
            background: #f1f5f9;
            border-color: #94a3b8 !important;
        }

        .bon-container h3,
        .bon-container h4 {
            margin: 8px 0 10px 0;
            text-align: center;
            color: #0a3d62;
            background: #fff;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 1rem;
            letter-spacing: 0.4px;
        }

        /* Contenu principal */
        .content {
            margin-bottom: 100px; /* Ajuster pour éviter le chevauchement avec le pied de page */
        }

        /* Pied de page */
        .footer {
            font-family: Arial, sans-serif;
            position: fixed;
            left: 0;
            bottom: -15px;
            width: 100%;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #ffffff;
            padding-top: 10px;
        }

        /* Pour la pagination (si nécessaire) */
        .page-number:before {
            content: "Page " counter(page);
        }

        @media (max-width: 700px) {
            .bon-container {
                padding: 10px 12px;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 6mm;
            }

            body {
                background: #fff;
            }

            .bon-container {
                margin: 0;
                padding: 4mm;
                border-radius: 0;
                /* box-shadow: none; */
            }

            .bon-header {
                margin-bottom: 6px;
                padding-bottom: 4px;
            }

            .bon-title {
                font-size: 0.75rem;
                padding: 3px 6px;
                margin-bottom: 4px;
            }

            .bon-container td,
            .bon-container th {
                padding: 2px 3px;
                font-size: 8pt;
            }

            .bon-container h3,
            .bon-container h4 {
                margin: 4px 0 6px 0;
                font-size: 0.8rem;
                padding: 3px 6px;
            }

            .bon-container table[border="1"] {
                border-color: #6b7280;
            }

            .bon-container table[border="1"] td,
            .bon-container table[border="1"] th {
                border-color: #6b7280;
            }

            .bon-container table[style*="border: 1px dashed"] {
                background: #f8fafc;
            }

            .footer {
                position: static;
                margin-top: 4px;
                border-top: 1px solid #94a3b8;
                padding-top: 4px;
                font-size: 9px;
            }

            br {
                display: none;
                content: "";
            }
        }
    </style>
</head>
@if(((($userdata['user_codpresta'] ?? null) == 1))||($imprime == 1)||($public_qr_validated))
    <div class="bon-container">
    @if($donnees[0]->natpch == '1')
    <!-- PRISE EN CHARGE D'HOSPITALISATION -->
    <div class="bon-header">
        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
        <div></div>
    </div>
    <div class="bon-title">PRISE EN CHARGE D'HOSPITALISATION ({{$type_hospit}})</div>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">

            </td>
            <td align="right"></td>
        </tr>
    </table>
    <br>
    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: black; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b>
                <!--@if($qrDownloadUrlEncoded)-->
                <!--    <div class="qr-box">-->
                <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                <!--    </div>-->
                <!--@endif-->
            </td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>

    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "0000-00-00")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Type de garantie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    HOSPITALISATION
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Date d'entrée</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{date_fr($donnees[0]->debsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Date de sortie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{date_fr($donnees[0]->finsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        @if($donnees[0]->dateprol)
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Prolongation</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->sejour ?? ""}} JOUR(S) A COMPTER DU {{date_fr($donnees[0]->dateprol ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        @else
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Nombre de jours</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->sejour ?? ""}} JOUR(S) A COMPTER DU {{date_fr($donnees[0]->debsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        @endif
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Motif</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->motifhosp ?? ""}}
                </span>
            </td>
        </tr>
        @if($donnees[0]->observation != "")
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 10pt;">
                    <strong>OBSERVATION : {{$donnees[0]->observation ?? "" }}</strong>
                </span>
            </td>
        </tr>
        @endif
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 10pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br>
                </center>
                à concurrence de {{$donnees[0]->taux}}% des frais réellement exposés relatif à son hospitalisation sous reserve des
                exclusions formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td colspan="3" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>NB : HOSPITALISATION</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <center>Plafond de la chambre</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <center>AMI</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <center>Tarif souscrit</center>
                </span>
            </td>
        </tr>
        <tr>
            <td width="25%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>{{number_format($donnees[0]->plafmembre1 ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td width="25%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>{{number_format($donnees[0]->montant_ami ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td width="50%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>{{$donnees_tarif_presta['tarificationC']}}</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 10pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE D'HOSPITALISATION -->

    @if($donnees[0]->natpch == '2')
    <!-- PRISE EN CHARGE DE MATERNITE -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE DE MATERNITE</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: black; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b>
                <!--@if($qrDownloadUrlEncoded)-->
                <!--    <div class="qr-box">-->
                <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                <!--    </div>-->
                <!--@endif-->
            </td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>
    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "0000-00-00")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Type de garantie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    MATERNITE
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Date d'entrée</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{date_fr($donnees[0]->debsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Date de sortie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{date_fr($donnees[0]->finsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Nombre de jours</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->sejour ?? ""}} JOUR(S) A COMPTER DU {{date_fr($donnees[0]->debsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Motif</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->motifhosp ?? ""}}
                </span>
            </td>
        </tr>
        @if($donnees[0]->observation != "")
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 10pt;">
                    <strong>OBSERVATION : {{$donnees[0]->observation ?? "" }}</strong>
                </span>
            </td>
        </tr>
        @endif
    </table>
    <br>
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 10pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br>
                </center>
                à concurrence du plafond relatif à son accouchement sous reserve des exclusions formellement
                spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>NB : MATERNITE</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td width="50%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 11pt;">
                    <center>Part Assurance</center>
                </span>
            </td>
            <td width="50%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 11pt;">
                    <strong><center>{{number_format($donnees[0]->montremb ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 10pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE D'HOSPITALISATION -->

    @if($donnees[0]->natpch == '3')
    <!-- PRISE EN CHARGE D'OPTIQUE -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE D'OPTIQUE</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: black; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b>
                <!--@if($qrDownloadUrlEncoded)-->
                <!--    <div class="qr-box">-->
                <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                <!--    </div>-->
                <!--@endif-->
            </td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>
    <br>
    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>Type de garantie</center></strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>FRAIS D'OPTIQUE (VERRES ET MONTURE)</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br><br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br><br>
                </center>
                à concurrence du forfait relatif à l'acquisition de son équipement optique sous reserve des
                exclusions formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td colspan="3" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>NB : FRAIS D'OPTIQUE (VERRES ET MONTURE)</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <center>Montant</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <center>Part de l'assurance</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <center>Part de l'adhérent</center>
                </span>
            </td>
        </tr>
        <tr>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 11pt;">
                    <strong><center>{{number_format($donnees[0]->montsoin ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 11pt;">
                    <strong><center>{{number_format($donnees[0]->montremb ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 11pt;">
                    <strong><center>{{number_format($donnees[0]->tickmod ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 10pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE D'OPTIQUE -->


    @if($donnees[0]->natpch == '4')
    <!-- PRISE EN CHARGE DE CHIRURGIE -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE DE CHIRURGIE</center></strong>
                </span>
            </td>
        </tr>
    </table>
    <br>
    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: black; font-size: 16pt;" rowspan="2"><b>{{$numpch}}</b>
                <!--@if($qrDownloadUrlEncoded)-->
                <!--    <div class="qr-box">-->
                <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                <!--    </div>-->
                <!--@endif-->
            </td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>

    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:10pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "0000-00-00")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top" width="25%">
                <span style="font-size: 10pt;">
                    <strong>Type de garantie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    CHIRURGIE
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Date d'entrée</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{date_fr($donnees[0]->debsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Date de sortie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{date_fr($donnees[0]->finsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Nombre de jours</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->sejour ?? ""}} JOUR(S) A COMPTER DU {{date_fr($donnees[0]->debsej ?? "0000-00-00")}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 10pt;">
                    <strong>Motif</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 10pt;">
                    {{$donnees[0]->motifhosp ?? ""}}
                </span>
            </td>
        </tr>
        @if($donnees[0]->observation != "")
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 10pt;">
                    <strong>OBSERVATION : {{$donnees[0]->observation ?? "" }}</strong>
                </span>
            </td>
        </tr>
        @endif
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 11pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br>
                </center>
                à concurrence de {{$donnees[0]->taux}}% des frais réellement exposés relatif à son hospitalisation sous reserve des
                exclusions formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 10pt;">
                    <strong><center>NB : CHIRUGIE</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td width="50%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 14pt;">
                    <center>Part Assurance</center>
                </span>
            </td>
            <td width="50%" style="background: #e8e8e8;" valign="top">
                <span style="font-size: 14pt;">
                    <strong><center>{{number_format($donnees[0]->montremb ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 10pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE CHIRUGIE -->


    @if($donnees[0]->natpch == '5')
    <!-- PRISE EN CHARGE DE MISE EN OBSERVATION -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE DE MISE EN OBSERVATION</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:11pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: red; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b></td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>

    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:12pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>Type de garantie</center></strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>Motif</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>MISE EN OBSERVATION</center></strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>{{$donnees[0]->motifhosp ?? ""}}</center></strong>
                </span>
            </td>
        </tr>
        @if($donnees[0]->observation != "")
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 12pt;">
                    <strong>OBSERVATION : {{$donnees[0]->observation ?? "" }}</strong>
                </span>
            </td>
        </tr>
        @endif
    </table>
    <br>
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br><br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br><br>
                </center>
                à concurrence de {{$donnees[0]->taux}}% des frais réellement exposés relatif à sa mise en observation sous
                reserve des exclusions formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Plafond de chambre</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Montant de l'AMI</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Tarif souscrit</center>
                </span>
            </td>
        </tr>
        <tr>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 13pt;">
                    <strong><center>{{number_format($donnees[0]->plafmembre1 ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 13pt;">
                    <strong><center>{{number_format($donnees[0]->montant_ami ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 13pt;">
                    <strong><center>{{$donnees_tarif_presta['tarificationC']}}</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE DE MISE EN OBSERVATION -->


    @if($donnees[0]->natpch == '6')
    <!-- PRISE EN CHARGE DE SOINS INFIRMIERS -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE DE SOINS INFIRMIERS</center></strong>
                </span>
            </td>
        </tr>
    </table>
<br>
    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:11pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: red; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b></td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>

    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:12pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>Type de garantie</center></strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>Motif</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>SOINS INFIRMIERS</center></strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>{{$donnees[0]->motifhosp ?? ""}}</center></strong>
                </span>
            </td>
        </tr>
        @if($donnees[0]->observation != "")
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 12pt;">
                    <strong>OBSERVATION : {{$donnees[0]->observation ?? "" }}</strong>
                </span>
            </td>
        </tr>
        @endif
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br><br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br><br>
                </center>
                à concurrence de {{$donnees[0]->taux}}% des frais réellement exposés relatif à ses soins infirmiers sous reserve
                des exclusions formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    <br>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE DE SOINS INFIRMIERS -->



    @if($donnees[0]->natpch == '7')
    <!-- PRISE EN CHARGE DE REEDUCATION -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE DE REEDUCATION</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:11pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: black; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b>
                <!--@if($qrDownloadUrlEncoded)-->
                <!--    <div class="qr-box">-->
                <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                <!--    </div>-->
                <!--@endif-->
            </td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>

    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:12pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "0000-00-00")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong>Type de garantie</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    REEDUCATION
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong>Motif</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    {{$donnees[0]->motifhosp ?? ""}}
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong>Nombre de séances accordées</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                {{number_format($donnees[0]->sejour ?? "0", 0, ',', '.')}} séance(s) accordée(s)
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong>Prix de la séance</strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    {{number_format($donnees[0]->plafmembre1 ?? "0", 0, ',', '.')}} F.CFA
                </span>
            </td>
        </tr>
        @if($donnees[0]->observation != "")
        <tr>
            <td colspan="2" valign="top">
                <span style="font-size: 12pt;">
                    <strong>OBSERVATION : {{$donnees[0]->observation ?? "" }}</strong>
                </span>
            </td>
        </tr>
        @endif
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br>
                </center>
                à concurrence du plafond du nombre de séances relatif à sa réeducation sous reserve des
                exclusions formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td colspan="3" valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>NB : REEDUCATION</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Montant</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Part de l'assurance</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Part de l'adhérent</center>
                </span>
            </td>
        </tr>
        <tr>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 17pt;">
                    <strong><center>{{number_format($donnees[0]->montsoin ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 17pt;">
                    <strong><center>{{number_format($donnees[0]->montremb ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 17pt;">
                    <strong><center>{{number_format($donnees[0]->tickmod ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE DE REEDUCATION -->

    @if($donnees[0]->natpch == '8')
    <!-- PRISE EN CHARGE DE SOINS DENTAIRES -->
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #d6d5d5;">
        <tr>
            <td valign="top">
                <span style="font-size: 15pt;">
                    <strong><center>PRISE EN CHARGE DE SOINS DENTAIRES</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="700px" border="1" style="border-collapse: separate; border: 1px solid black; border-spacing: 0; font-size:11pt;">
        <tr>
            <td><b>Bon imprimé le</b></td>
            <td><b>{{date_fr(dateheure(3))}}</b></td>
            <td rowspan="2"><b>N° de bon</b></td>
        </tr>
        <tr>
            <td><b>Bon imprimé par</b></td>
            <td><b>{{ $userdata['user_first_name'] ?? "" }}</b></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><b>{{ $userdata['user_phone'] ?? "" }}</b></td>
            <td style="color: black; font-size: 18pt;" rowspan="2"><b>{{$numpch}}</b>
                <!--@if($qrDownloadUrlEncoded)-->
                <!--    <div class="qr-box">-->
                <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                <!--    </div>-->
                <!--@endif-->
            </td>
        </tr>
        <tr>
            <td><b>Exécutant</b></td>
            <td><b>{{$donnees[0]->nompresta ?? ""}}</b></td>
        </tr>
    </table>

    <table width="700px" border="0" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; font-size:12pt;">
        <tr>
            <td><strong>Adhérent </strong></td>
            <td>: {{$infos_adherent[0]->nomassure ?? ""}}</td>
            <td rowspan="7"><img class="img-fluid rounded my-3" src="{{photo_assure($donnees[0]->matricule)}}" height="110" width="110" alt="Photo assuré" /></td>
        </tr>
        <tr>
            <td><strong>Patient </strong></td>
            <td>: {{$donnees[0]->nomassure ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Né(e) le </strong></td>
            <td>: {{date_fr($donnees[0]->datenais ?? "")}}</td>
        </tr>
        <tr>
            <td><strong>Police </strong></td>
            <td>: {{$donnees[0]->polrempl ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Matricule </strong></td>
            <td>: {{$donnees[0]->matricule ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Societe </strong></td>
            <td>: {{$donnees[0]->nomcli ?? ""}}</td>
        </tr>
        <tr>
            <td><strong>Contact du patient </strong></td>
            <td>: {{$donnees[0]->contactpatient ?? ""}}</td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black;">
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>Type de garantie</center></strong>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>SOINS DENTAIRES</center></strong>
                </span>
            </td>
        </tr>
        @if(!empty($donnees[0]->motifhosp))
            <tr>
                <td valign="top">
                    <span style="font-size: 12pt;">
                        <strong><center>Motif</center></strong>
                    </span>
                </td>
                <td valign="top">
                    <span style="font-size: 12pt;">
                        {{ $donnees[0]->motifhosp }}
                    </span>
                </td>
            </tr>
        @endif
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                <center>
                    Nous Soussignée, SOGEMAD, 11 BP 1310 Abidjan 11, attestons couvrir<br><br>
                    <strong>{{$donnees[0]->nomassure ?? ""}}</strong><br><br>
                </center>
                à concurrence de {{$donnees[0]->taux}}% des frais réellement exposés relatif à ses soins dentaires sous reserve
                des exclusions et du plafond formellement spécifiées dans le contrat.<br>
            </td>
        </tr>
    </table>

    <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td colspan="3" valign="top">
                <span style="font-size: 12pt;">
                    <strong><center>NB : SOINS DENTAIRES</center></strong>
                </span>
            </td>
        </tr>
        <tr>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Montant</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Part de l'assurance</center>
                </span>
            </td>
            <td valign="top">
                <span style="font-size: 12pt;">
                    <center>Part de l'adhérent</center>
                </span>
            </td>
        </tr>
        <tr>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 17pt;">
                    <strong><center>{{number_format($donnees[0]->montsoin ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 17pt;">
                    <strong><center>{{number_format($donnees[0]->montremb ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
            <td style="background: #e8e8e8;" valign="top">
                <span style="font-size: 17pt;">
                    <strong><center>{{number_format($donnees[0]->tickmod ?? "0", 0, ',', '.')}} F.CFA</center></strong>
                </span>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size: 13pt;" colspan="2">
                Nous vous rappelons que les factures doivent nous parvenir au plus tard dans les TRENTE(30)
                jours qui suivent l'engagement des frais, faute de quoi la facture sera rejetée.<br><br>
                <center>Pour servir et faire valoir ce que de droit.</center><br><br>
            </td>
        </tr>
    </table>
    @endif
    <!-- FIN DE LA PRISE EN CHARGE DE SOINS DENTAIRE -->


    <!-- SIGNATURE DU GESTIONNAIRE -->
    <table width="100%" border="0" align="center">
        <tr>
            <td style="font-size:09pt;">
                <center>Fait à Abidjan le {{date_fr($donnees[0]->datepch)}}</center>
            </td>
            <td style="font-size:09pt;">
                <center><strong><u>LE GESTIONNAIRE</u></strong></center>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                @if (file_exists($userSignature))

                <center><img style="width: 150px; height: 90px; border-radius: 5px; margin-bottom:-150px;" src="{{$fileUrl}}"></center>
                @else
                    <center><h5></h5></center>
                @endif
            </td>
        </tr>
    </table>
    <div class="footer">
        <p>
          <span style="font-size: 09pt;">
                11 B.P 1310 Abidjan 11 Tel: 27 20 22 09 71 / Fax: 27 20 22 09 56
          </span>
        </p>
    </div>
    </div>
@else
    <div class="bon-container">
        <div class="bon-header">
            <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
            <div></div>
        </div>
        <div class="bon-title">ATTESTATION DE PRISE EN CHARGE</div>
        <div class="message-box">
            Impossible d'afficher cette prise en charge.<br>
            Vous devez d'abord vérifier le code de validation avant d'afficher les informations de cette prise en charge.
        </div>
    </div>
@endif
