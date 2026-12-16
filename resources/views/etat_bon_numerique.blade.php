@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

@if(!empty($infos_bon))
        <title>Bon de consultation : {{$infos_bon->numbon}}</title>

        <table width="100%" border="0" align="center">
            <tr>
                <td valign="top">
                    <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                    <font size="+1" color="#0000CC"><center></center></font>
                </td>
                <td align="right"></td>
            </tr>
        </table>
        <table cellspacing="0" style="width: 100%">
            <tr style="width: 100%;">
                <td style="width: 100%;font-weight: bold;border: 0px;background-color:#D6D5D5">
                    <h3 style="text-align:center">BON DE CONSULTATION NUMERIQUE</h3>
                </td>
            </tr>
        </table>
        <br>
        <table cellspacing="0" style="width: 100%;border: 1px solid black">
            <tr style="width: 100%;">
                <td style="width: 20%;font-size:16px;border: 1px solid black;font-weight: bold;border-bottom: 0px">
                    Bon Enrégistré le
                </td>
                <td style="width: 62%;font-size:16px;border: 1px solid black;border-bottom: 0px;border-right: 0px;border-left: 0px">
                    {{date_fr($datebon)}}
                </td>
                <td rowspan="4" style="width: 18%;border: 1px solid black;text-align:center;font-size:16px;font-weight: bold;">
                    N° DE BON :
                    <span style="color: red; font-size: 25pt;">{{$infos_bon->numbon}}</span>
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 20%;font-size:16px;font-weight: bold;border: 1px solid black;border-bottom: 0px">
                Bon Imprimé le
                </td>
                <td style="width: 62%;font-size:16px;border: 1px solid black;border-bottom: 0px;border-right: 0px;border-left: 0px">
                    {{date_fr(dateheure(3))}}
                </td>

            </tr>
            <tr style="width: 100%;">
                <td style="width: 20%;font-size:16px;font-weight: bold;border: 1px solid black;border-bottom: 0px">
                    Bon Imprimé par
                </td>
                <td style="width: 62%;font-size:16px;border: 1px solid black;border-bottom: 0px;border-bottom: 0px;border-right: 0px;border-left: 0px">
                    {{$user_connecte ?? ""}}
                </td>
            </tr>

            <tr style="width: 100%;">
                <td style="width: 20%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    Exécutant
                </td>
                <td style="width: 62%;font-size:16px;border: 1px solid black;border-right: 0px;border-left: 0px">
                    {{$infos_bon->nompresta ?? ""}}
                </td>
            </tr>
        </table>
        <table cellspacing="0" style="width: 100%">
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:16px;font-weight: bold;">
                    Adherent
                </td>
                <td style="width: 58%;font-size:16px">
                    : {{$assuPrincipal ?? ""}}
                </td>
                <td rowspan="6" style="width: 20%;">

                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:16px;font-weight: bold;">
                    Patient
                </td>
                <td style="width: 58%;font-size:16px">
                    : {{$infos_assure_bon[0]->nomassure ?? ""}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:16px;font-weight: bold;">
                    Matricule
                </td>
                <td style="width: 58%;font-size:16px">
                    : {{$infos_bon->matricule ?? ""}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:16px;font-weight: bold;">
                    Né(e) le
                </td>
                <td style="width: 58%;font-size:16px">
                    : {{date_fr($infos_assure_bon[0]->datenais ?? "0000-00-00")}}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 22%;font-size:16px;font-weight: bold;">
                    Société
                </td>
                <td style="width: 58%;font-size:16px">
                    : {{$infos_assure_bon[0]->nomcli ?? ""}}
                </td>
            </tr>
        </table>
        <table cellspacing="0" style="width: 100% ;border: 1px solid black">
            <tr style="width: 100%;">
                <td style="width: 25%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    Medecin traitant
                </td>
                <td style="width: 55%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    {{ strtoupper($nomMedecin ?? "") }}
                </td>
                <td rowspan="4" style="width: 20%;border: 1px solid black">
                    <h5 style="text-align:center; font-weight:normal">Cachet et Signature (Medecin Traitant)</h5>
                    @if($signature != '')
                        <center><img style="width: 90px; height: 60px; border-radius: 5px;"  src="{{ $signature }}"></center>
                    @else
                        <h5></h5>
                    @endif
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 25%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    Spécialité
                </td>
                <td style="width: 55%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    {{ strtoupper($specialiteMedecin ?? "") }}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 25%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    Nature de l'acte
                </td>
                <td style="width: 55%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    {{ strtoupper($natureacte) }}
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 25%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    Code Affection
                </td>
                <td style="width: 55%;font-size:16px;border: 1px solid black;font-weight: bold;">
                    @if(count($code_affection) > 0)
                        @php $affection = ""; @endphp
                        @foreach($code_affection as $value)
                        @php $affection = '['.$value->codeaff.'] '.$affection; @endphp
                        @endforeach
                        {{ $affection }}
                    @endif
                </td>
            </tr>
        </table>
        <br
        <table cellspacing="0" style="width: 100%; border: 1px solid black">
            <thead>
                <tr style="width: 100%">
                    <td style="text-transform:uppercase;width: 30%;font-size:12px;border: 1px solid black;text-align:left;font-weight: bold;">Montant Brut</td>

                    <td style="text-transform:uppercase;width: 35%;font-size:12px;border: 1px solid black;text-align:center;font-weight: bold;">Ticket modérateur</td>

                    <td style="text-transform:uppercase;width: 35%;font-size:12px;border: 1px solid black;text-align:center;font-weight: bold;">Tiers payeur</td>
                </tr>
            </thead>
            <tbody>
                <tr style="width: 100%">
                    <td style="text-transform:uppercase;width: 30%;font-size:18px;border: 1px solid black;text-align:center;font-weight: bold;">{{ $infos_bon->montant }}</td>

                    <td style="text-transform:uppercase;width: 35%;font-size:18px;border: 1px solid black;text-align:center;font-weight: bold;">{{ ($infos_bon->montant) - ($infos_bon->partsog) }}</td>

                    <td style="text-transform:uppercase;width: 35%;font-size:18px;border: 1px solid black;text-align:center;font-weight: bold;">{{ $infos_bon->partsog }}</td>
                </tr>
            </tbody>
        </table>
        @if ($prescription_en_ligne == 'oui')
        <H4 style="text-align:center"><u>PRESCRIPTION</u></H4>
        <table cellspacing="0" style="width: 100%; border: 1px solid black">
            <thead>
                <tr style="width: 100%">
                    <td style="text-transform:uppercase;width: 5%;font-size:12px;border: 1px solid black;text-align:center;font-weight: bold;">N°</td>
                    <td style="text-transform:uppercase;width: 65%;font-size:12px;border: 1px solid black;text-align:left;font-weight: bold;">Médicament</td>

                    <td style="text-transform:uppercase;width: 15%;font-size:12px;border: 1px solid black;text-align:center;font-weight: bold;">Quantité</td>

                    {{-- <td style="text-transform:uppercase;width: 15%;font-size:12px;border: 1px solid black;text-align:center;font-weight: bold;">Prix</td> --}}
                    <td style="text-transform:uppercase;width: 15%;font-size:12px;border: 1px solid black;text-align:center;font-weight: bold;">Statut</td>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach(@$infos_detailmedics as $value)
                    @php
                        $infos_pharmaprod = $all_model->get_table_where('pharmaprod', 'pr_code', $value->pr_code);
                    @endphp
                    <tr>
                        <td style="width: 5%;border: 1px solid black;text-align:left;border-bottom: 0px;text-align:center;">
                            {{$i}}
                        </td>
                        <td style="width: 70%;border: 1px solid black;text-align:left;border-bottom: 0px;">
                            {{ $infos_pharmaprod[0]->pr_nom }}
                        </td>
                        <td style="width: 15%;border: 1px solid black;text-align:center;">
                            {{ $value->qte }}
                        </td>
                        {{-- <td style="width: 15%;border: 1px solid black;text-align:center;">

                        </td> --}}
                        <td style="width: 15%;border: 1px solid black;text-align:center;">
                            @if($value->servi == 1)
                                <span style="color: green;"><i><strong>Déjà servi</strong></i></span>
                            @endif
                        </td>
                    </tr>
                    @php $i++ ; @endphp
                @endforeach
            </tbody>
        </table>
        @endif
@else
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
                Ce bon est inexistante.<br>
            </td>
        </tr>
    </table>
@endif
<br>
<span style="font-size: 11pt;"><strong><u>NB</u></strong> : Après la consultation, le numéro de ce bon numérique et les codes d'affection doivent être retranscrits sur l'ordonnance de prescription du médecin.</span>
