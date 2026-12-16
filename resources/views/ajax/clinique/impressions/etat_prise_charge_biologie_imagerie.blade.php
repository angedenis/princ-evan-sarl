@php
    use App\Models\All_model; $all_model = new All_model();

    $imprime = '';
    $autorisation_impression = '';
    $infos_presta = [];

    if(is_array($infos_bon)) $infos_bon = null;

    if(!empty($infos_bon)){
        $infos_presta = $all_model->get_table_where('presta', 'codpresta', $infos_bon->codpresta);

        $verif_imprime = $all_model->get_table_where('codevaldemande', 'numdemande', $infos_bon->numbonanal);
        if(count($verif_imprime) > 0)
        {
            $imprime = $verif_imprime[0]->imprime;

            if(((session()->get('userdata') ?? [])['user_codpresta'] ?? null) == 1||($imprime == 1))
            {
                $autorisation_impression = 'oui';
            }else
            {
                $autorisation_impression = 'non';
            }
        }else
        {
            $autorisation_impression = 'oui';
        }
    }
@endphp

@php
    $numbonanal = $infos_bon->numbonanal ?? '';
    $numbonanalParts = \App\Support\RequestNumber::routeParts($numbonanal);
    $radical = $numbonanalParts['radical'];
    $numero = $numbonanalParts['numero'];
    $qrToken = $numbonanal ? hash_hmac('sha256', $numbonanal, config('app.key')) : '';
    $qrDownloadUrl = ($radical && $numero) ? url('impression_bon_biologie_imagerie_public/'.$radical.'/'.$numero.'/'.$qrToken) : '';
    $qrDownloadUrlEncoded = $qrDownloadUrl ? urlencode($qrDownloadUrl) : '';
@endphp

<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f7f9fa;
        color: #222;
        margin: 0;
        padding: 0;
    }
    .bon-container {
        background: #fff;
        max-width: 900px;
        margin: 10px auto 5px auto;
        border-radius: 10px;
        padding: 12px 16px 14px 16px;
        font-size: 12px;
    }
    .bon-header {
        display: flex;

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
        font-size: 0.95rem;
        font-weight: 700;
        background: #dfe6f3;
        letter-spacing: 0.4px;
        padding: 6px 10px;
        border-radius: 6px;
        margin: 0 0 10px 0;
    }
    .message-box {
        font-size: 0.82rem;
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
        width: 80px;
        height: 80px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        background: #fff;
    }
    .qr-caption {
        font-size: 0.65rem;
        color: #555;
        margin-top: 4px;
    }
    .bon-container table {
        width: 100%;
        border-collapse: collapse;
    }
    .bon-container td,
    .bon-container th {
        padding: 4px 6px;
        border-color: #94a3b8;
        font-size: 12px !important;
    }
    .bon-container table[border="1"],
    .bon-container table[style*="border: 1px solid"] {
        border: 1px solid #94a3b8 !important;
    }
    .bon-container table[border="1"] td,
    .bon-container table[border="1"] th,
    .bon-container table[style*="border: 1px solid"] td,
    .bon-container table[style*="border: 1px solid"] th {
        border: 1px solid #94a3b8 !important;
    }
    .bon-container h4 {
        margin: 6px 0 8px 0;
        text-align: center;
        color: #0a3d62;
        background: #dfe6f3;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 0.85rem;
        letter-spacing: 0.4px;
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
        }
        .bon-title {
            font-size: 0.78rem;
            padding: 3px 6px;
            margin-bottom: 4px;
        }
        .bon-container td,
        .bon-container th {
            padding: 2px 3px;
            font-size: 7.5pt !important;
        }
        .bon-container h4 {
            font-size: 0.72rem;
            padding: 3px 6px;
            margin: 4px 0 6px 0;
        }
        br {
            display: none;
            content: "";
        }
    }
</style>

@if(!empty($infos_bon))
    @if($autorisation_impression == 'oui')
        <title>Attestation de prise en charge : {{$infos_bon->numbonanal}}</title>
        <div class="bon-container">
            <div class="bon-header">
                <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
                <div></div>
            </div>
            <div class="bon-title">PRISE EN CHARGE MEDICALE (BIOLOGIE OU IMAGERIE)</div>
        <table cellspacing="0" style="width: 100%;border: 1px solid black">
            <tr style="width: 100%;">
                <td style="width: 16%;font-size:10px;font-weight: bold;border: 1px solid black;border-bottom: 0px;padding:3px 4px;">
                Bon Imprimé le
                </td>
                <td style="width: 64%;font-size:10px;border: 1px solid black;border-bottom: 0px;border-right: 0px;border-left: 0px;padding:3px 4px;">
                    {{date_fr(dateheure(3))}}
                </td>
                <td rowspan="4" style="width: 20%;border: 1px solid black;text-align:center;vertical-align:middle;background:#f9f9f9;padding:8px 6px;">
                    <div style="font-size:11px;color:#0a3d62;font-weight:600;margin-bottom:6px;">N° DE BON</div>
                    <div style="font-size:18px;font-weight:bold;color:black;letter-spacing:1.5px;margin-bottom:8px;"><b>{{$infos_bon->numbonanal}}</b></div>
                    <!--@if($qrDownloadUrlEncoded)-->
                    <!--    <div class="qr-box">-->
                    <!--        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $qrDownloadUrlEncoded }}" alt="QR téléchargement PDF">-->
                    <!--        <div class="qr-caption">Scanner pour télécharger</div>-->
                    <!--    </div>-->
                    <!--@endif-->
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 16%;font-size:10px;font-weight: bold;border: 1px solid black;border-bottom: 0px;padding:3px 4px;">
                    Bon Imprimé par
                </td>
                <td style="width: 46%;font-size:10px;border: 1px solid black;border-bottom: 0px;border-right: 0px;border-left: 0px;padding:3px 4px;">
                    {{$user_connecte ?? ""}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 16%;font-size:10px;border: 1px solid black;font-weight: bold;border-bottom: 0px;padding:3px 4px;">
                    Contact
                </td>
                <td style="width: 46%;font-size:10px;border: 1px solid black;border-bottom: 0px;border-right: 0px;border-left: 0px;padding:3px 4px;">
                    {{$infos_bon->user_phone ?? ""}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 16%;font-size:10px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    Exécutant
                </td>
                <td style="width: 46%;font-size:10px;border: 1px solid black;border-right: 0px;border-left: 0px;padding:3px 4px;">
                    {{$infos_bon->nompresta ?? ""}}
                </td>
            </tr>
        </table>

        <table cellspacing="0" style="width: 100%">
            <tr style="width: 100%;">
                <td style="width: 18%;font-size:11px;font-weight: bold;padding:2px 4px;">
                    Adherent
                </td>
                <td style="width: 62%;font-size:11px;padding:2px 4px;">
                    : {{$assuPrincipal ?? ""}}
                </td>
                <td rowspan="6" style="width: 20%;padding:2px;">
                    @if($image_link != '')
                        <img style="width: 100px; height: 125px;" src="{{ $image_link }}">
                    @else
                        <img style="width: 100px; height: 125px;" src="">
                    @endif
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 18%;font-size:11px;font-weight: bold;padding:2px 4px;">
                    Patient
                </td>
                <td style="width: 62%;font-size:11px;padding:2px 4px;">
                    : {{$infos_bon->nomassure ?? ""}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 18%;font-size:11px;font-weight: bold;padding:2px 4px;">
                    Matricule
                </td>
                <td style="width: 62%;font-size:11px;padding:2px 4px;">
                    : {{$infos_bon->matricule ?? ""}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 18%;font-size:11px;font-weight: bold;padding:2px 4px;">
                    Né(e) le
                </td>
                <td style="width: 62%;font-size:11px;padding:2px 4px;">
                    : {{date_fr($infos_bon->datenais ?? "0000-00-00")}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 18%;font-size:11px;font-weight: bold;padding:2px 4px;">
                    Société
                </td>
                <td style="width: 62%;font-size:11px;padding:2px 4px;">
                    : {{$infos_bon->nomcli ?? ""}}
                </td>
            </tr>

            <tr style="width: 100%;">
                <td style="width: 18%;font-size:11px;font-weight: bold;padding:2px 4px;">
                    Contact du patient
                </td>
                <td style="width: 62%;font-size:11px;padding:2px 4px;">
                    : {{$infos_bon->tel ?? ""}}
                </td>
            </tr>
        </table>

        <table cellspacing="0" style="width: 100% ;border: 1px solid black">
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    Tarifs souscrits
                </td>
                <td style="width: 58%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    {{ strtoupper($tarificationC) }}
                </td>
                <td rowspan="4" style="width: 20%;border: 1px solid black;padding:4px;">
                    <div style="text-align:center; font-size:9px;font-weight:normal;margin-bottom:4px;">Cachet et Signature (Medecin Conseil)</div>
                    @if($signature != '')
                        <center><img style="width: 75px; height: 50px; border-radius: 4px;"  src="{{ $signature }}"></center>
                    @else
                        <div style="height:50px;"></div>
                    @endif
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    Tarifs Appliqués
                </td>
                <td style="width: 58%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    {{ $tarificationA }}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    Renseignement Clinique
                </td>
                <td style="width: 58%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    {{ $infos_bon->libaffection }}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    Date de validation bon
                </td>
                <td style="width: 58%;font-size:11px;border: 1px solid black;font-weight: bold;padding:3px 4px;">
                    {{ date_fr($infos_bon->datetraite) }}
                </td>
            </tr>
        </table>
        <H4 style="text-align:center;font-size:11px;padding:4px 8px;margin:6px 0;"><u>EXAMENS ACCORDES</u></H4>
        <table cellspacing="0" style="width: 100%; border: 1px solid black">
            <thead>
                <tr style="width: 100%">
                    <td style="text-transform:uppercase;width: 50%;font-size:10px;border: 1px solid black;text-align:left;font-weight: bold;padding:3px 4px;">Dénomination</td>

                    <td style="text-transform:uppercase;width: 15%;font-size:10px;border: 1px solid black;text-align:center;font-weight: bold;border-left: 0px;border-right: 0px;padding:3px 4px;">{{ $libelle2 }}</td>

                    <td style="text-transform:uppercase;width: 15%;font-size:10px;border: 1px solid black;text-align:center;font-weight: bold;padding:3px 4px;">{{ $libelle3 }}</td>

                    <td style="text-transform:uppercase;width: 20%;font-size:10px;border: 1px solid black;text-align:center;font-weight: bold;border-left: 0px;padding:3px 4px;">Montant</td>
                </tr>
            </thead>
            <tbody>
                @php $montant_total_examens = 0; $montant_total_examens_souscrit = 0; @endphp
                @foreach ($examensValides as $examenValide)
                @php
                    //if($infos_bon->codpresta == 'S1276CS') // 25/03/2024 CENTRE DE SANTE URBAIN COMMUNAUTAIRE DE GONZAGUEVILLE(CSUCOM)
                    if($infos_presta[0]->forfait_labo == 1)
                    {
                        //$infos_examem = $all_model->get_table_where('examen', 'numexam', $examenValide->numexam);
                        $infos_examem = $all_model->getPrixExamenForfait($infos_bon->codpresta, $examenValide->numexam);

                        if(!empty($infos_examem[0])){
                            //$prix_examen = $infos_examem[0]->prix_forfait ;
                            $prix_examen = $infos_examem[0]->mtjour ;
                        }else{
                            $prix_examen = 0 ;
                        }
                    }
                @endphp
                    <tr style="width: 100%;">
                        <td style="width: 50%;border: 1px solid black;text-align:left;border-bottom: 0px;font-size:10px;padding:2px 4px;">
                            {{ $examenValide->denomination }}
                        </td>
                        <td style="width: 15%;border: 1px solid black;text-align:center;border-bottom: 0px;border-right: 0px;border-left: 0px;font-size:10px;padding:2px 4px;">

                            @if(substr($examenValide->numexam,0,1) == 'Y')
                                {{ number_format($examenValide->valeur_b_z_montant_applique,0,',',' ') }}
                            @else
                                {{ $examenValide->cot }}
                            @endif
                        </td>
                        <td style="width: 15%;border: 1px solid black;text-align:center;border-bottom: 0px;font-size:10px;padding:2px 4px;">
                            @if(substr($examenValide->numexam,0,1) == 'Y')
                                -
                            @elseif($infos_presta[0]->forfait_labo == 1 /*$infos_bon->codpresta == 'S1276CS'*/)
                                -
                            @else
                                {{ number_format($examenValide->valeur_b_z_montant_applique,0,',',' ') }}
                            @endif
                        </td>
                        <td style="width: 20%;border: 1px solid black;text-align:right;border-bottom: 0px;border-left: 0px;font-size:10px;padding:2px 4px;">
                            @if(substr($examenValide->numexam,0,1) == 'Y')
                                {{ number_format($examenValide->valeur_b_z_montant_applique,0,',',' ') }} FCFA
                            @elseif($infos_presta[0]->forfait_labo == 1 /*$infos_bon->codpresta == 'S1276CS'*/)
                                {{ number_format($prix_examen,0,',',' ') }} FCFA
                            @else
                                {{ number_format($examenValide->valeur_b_z_montant_applique,0,',',' ') }} FCFA
                            @endif
                        </td>
                    </tr>
                    @php
                        if(substr($examenValide->numexam,0,1) == 'Y')
                        {
                            $montant_total_examens += $examenValide->valeur_b_z_montant_applique;
                            $montant_total_examens_souscrit += $examenValide->valeur_b_z_montant_souscrit;
                        }elseif($infos_presta[0]->forfait_labo == 1 /*$infos_bon->codpresta == 'S1276CS'*/){
                            $montant_total_examens += $prix_examen;
                            $montant_total_examens_souscrit += $prix_examen;
                        }else{
                            $montant_total_examens += $examenValide->valeur_b_z_montant_applique;
                            $montant_total_examens_souscrit += $examenValide->valeur_b_z_montant_souscrit;
                        }
                    @endphp
                @endforeach
            </tbody>
        </table>

        @if ($afficheMontantPrelevement == 'oui')
            <table cellspacing="0" style="width: 100%">
                <tr style="width: 100%;">
                    <td style="width: 80%;font-size:11px;font-weight: bold;border: 1px solid black;border-top: 0px;padding:3px 4px;">
                        PRELEVEMENT
                    </td>
                    <td style="width: 20%;font-size:11px;border: 1px solid black;text-align: right;border-left: 0px;border-top: 0px;padding:3px 4px;">
                        {{ number_format($infos_bon->montant_psang_applique,0,',',' ') }} FCFA
                    </td>
                </tr>
            </table>
        @endif
        <table cellspacing="0" style="width: 100%">
            <tr style="width: 100%;">
                <td style="width: 80%;font-size:11px;font-weight: bold;text-align: right;border-right: ;border-top: 1px;padding:3px 4px;">
                    Montant Total (Analyses Biologiques ou Imageries Médicales)
                </td>
                <td style="width: 20%;font-size:18px;border: 1px;text-align: right;background-color: #D6D5D5;border-left: 0px;border-top: 0px;border-top: 1px;padding:3px 4px;"><b>
                    @php
                        if ($afficheMontantPrelevement == 'non')
                        {
                            $total_examens_preleve = $montant_total_examens;
                            $total_examens_preleve_souscrit = $montant_total_examens_souscrit;
                        }else
                        {
                            $total_examens_preleve = $montant_total_examens + $infos_bon->montant_psang_applique;
                            $total_examens_preleve_souscrit = $montant_total_examens_souscrit + $infos_bon->montant_psang_souscrit;;
                        }
                    @endphp
                    {{ number_format($total_examens_preleve,0,',',' ') }} FCFA</b>
                </td>
            </tr>
        </table>
        <br/>
        <table cellspacing="0" style="width: 100%">
            <tr style="width: 100%;">
                <td style="width: 30%;border: 1px solid black;text-align: center;font-weight:bold;font-size:10px;border-bottom: 0px;padding:2px 4px;" >
                    Signature et contact du patient <br/> (Mention obligatoire)
                </td>
                <td colspan="2" style="width: 40%;border:1px solid black;text-align:center;text-transform:uppercase;font-weight:bold;border-right: 0px;border-bottom: 0px;font-size:10px;padding:2px 4px;">Part</td>
                <td style="width: 30%;border:1px solid black;text-align: center;font-weight:bold;font-size:10px;border-bottom: 0px;padding:2px 4px;">Date <br/>Signature et cachet du centre</td>
            </tr>
            @php
                $part_sogemad_fin = $total_examens_preleve_souscrit * $taupubrecup/100;
                $part_assure_fin = $total_examens_preleve - $part_sogemad_fin;
                # $montant_brut = $part_sogemad_fin + $part_assure_fin;

                # MISE A JOUR DANS LA TABLE BONDANALYSE
                $donnees_maj = [
                                    'montant_brut' => $total_examens_preleve,
                                    'part_sogemad' => $part_sogemad_fin,
                                    'ticket_moderateur' => $part_assure_fin
                                ];
                $all_model->update_ligne('bondanalyse', $donnees_maj, 'numbonanal' , $infos_bon->numbonanal);

                $infos_nouveaux_montant = $all_model->get_table_where('bondanalyse', 'numbonanal' , $infos_bon->numbonanal);

                $part_assure_finale = $infos_nouveaux_montant[0]->ticket_moderateur;
                $part_sogemad_finale = $infos_nouveaux_montant[0]->part_sogemad;
                /*if($afficherNb == 'oui')
                {
                    $montant_a_ajouter = $total_examens_preleve - $total_examens_preleve_souscrit;
                    $part_assure_finale = $infos_nouveaux_montant[0]->ticket_moderateur + $montant_a_ajouter;
                    $part_sogemad_finale = $total_examens_preleve_souscrit*$taupubrecup/100;
                }*/

            @endphp
            <tr style="width: 100%;">
                <td style="width: 30%;height: 10%;font-size:11px;font-weight: bold;border: 1px solid black;padding:2px;"></td>
                <td style="width: 21%;border:1px solid black;font-weight: bold;text-align: center;font-size:11px;padding:4px;">
                    <u>Assuré</u> {{ $taupolrecup }} % <br/><br/>
                    {{ number_format($part_assure_finale,0,',',' ') }} FCFA
                </td>
                <td style="width: 22%;border:1px solid black;font-weight: bold;text-align: center;border-right: 0px;font-size:11px;padding:4px;">
                    <u>SOGEMAD</u> {{ $taupubrecup }} % <br/><br/>
                    {{ number_format($part_sogemad_finale,0,',',' ') }} FCFA
                </td>
                <td style="width: 30%;height: 10%;font-size:11px;font-weight: bold;border: 1px solid black;padding:2px;"></td>
            </tr>
        </table>
        <br/>
        @if($afficherNb == 'oui')
            <table cellspacing="0" style="width: 100%">
                <tr style="width: 100%;">
                    <td style="width: 100%;font-size:10px;font-weight: bold;border-bottom: 0px;padding:3px 4px;">
                        @php
                            switch ($libelleNb) {
                                case 'B / Prélèvement':
                                    if($afficheMontantPrelevement == 'oui'){
                                        $montantSouscrit = number_format($montantSouscritB,0,',',' ').' / '.number_format($infos_bon->montant_psang_souscrit,0,',',' ') ;
                                    }else{
                                        $montantSouscrit = number_format($montantSouscritB,0,',',' ');
                                        $libelleNb = 'B' ;
                                    }
                                break;
                                case 'Forfait':
                                    $montantSouscrit = number_format($montantSouscritY,0,',',' ') ;
                                break;
                                case 'Z':
                                    $montantSouscrit = number_format($montantSouscritZ,0,',',' ') ;
                                break;
                                case 'Z / Forfait':
                                    $montantSouscrit = number_format($montantSouscritZ,0,',',' ').' / '.number_format($montantSouscritY,0,',',' ');
                                break;

                                default:
                                    $montantSouscrit = '';
                                break;
                            }

                        @endphp
                        N.B : Tarification de base de l'assuré ({{ $libelleNb }} : {{ $montantSouscrit }})
                    </td>
                </tr>
            </table>
        @endif
        </div>
    @else
        <div class="bon-container">
            <div class="bon-header">
                <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
                <div></div>
            </div>
            <div class="bon-title">PRISE EN CHARGE MEDICALE (BIOLOGIE OU IMAGERIE)</div>
            <div class="message-box">
                Impossible d'afficher cette prise en charge.<br>
                Vous devez d'abord vérifier le code de validation avant d'afficher les informations de cette prise en charge.
            </div>
        </div>
    @endif
@else
    <div class="bon-container">
        <div class="bon-header">
            <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
            <div></div>
        </div>
        <div class="bon-title">PRISE EN CHARGE MEDICALE (BIOLOGIE OU IMAGERIE)</div>
        <div class="message-box">Cette prise en charge est inexistante.</div>
    </div>
@endif
