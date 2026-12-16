@php
    use App\Models\All_model; $all_model = new All_model();
    if(count($donnees_details_bons) > 0)
    {
        $periode_facture = libelle_periode($periode_facture);
    }else{echo 'Les informations fournies sont incorrectes'; exit;}
@endphp

<title>Détails bordereau récaputilatif</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #292a2d;  color: white;">
                <strong><center>{{$titre}}</center></strong>
            </div>
        </td>
    </tr>
</table>
<table width="100%" border="0" align="center">
    <tr>
        <td style="font-size: 11pt;" valign="top">
            PRESTATAIRE : {{session()->get('userdata')['user_codpresta']}} - {{session()->get('userdata')['nompresta']}}<br>
            {{$libelle_type}}
        </td>
    </tr>
</table>
<table width="100%" border="0" align="center">
    <tr>
        <td width="50%">
            <div style="font-size: 13pt;">
                <strong><center>N° DE FACTURE : {{$refact}}</center></strong>
            </div>
        </td>
        <td style="font-size: 11pt;" width="50%">
            <center>PERIODE : {{$periode_facture}}</center>
        </td>
    </tr>
</table>

<table width="100%" border="0" align="center">
    <tr>
        <td style="font-size: 13pt;" valign="top">
           <strong>N° DE REGLEMENT : {{$numeros_reglement[0]}}</strong>
        </td>
    </tr>
</table>

@php
    //exit;
@endphp

<table  width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <thead>
        <tr style="background: #292a2d; font-size: 14pt; color: white;">
            <th><strong>BON</strong></th>
            <th><strong>ASSURE</strong></th>
            <th><strong>DATE</strong></th>
            <th><strong>MONTANT</strong></th>
        </tr>
    </thead>
    <tbody style="font-size: 10pt;">
        <!-- AFFICHAGE DES BONS DE CONSULTATION -->
        @php
            $numcli = "";
            $nomcli1 = "";
            $total = 0;
            $total_cumul = 0;
            $un_bon_sans_montant = 'non';
        @endphp
        @foreach($donnees_details_bons as $value)
            @php $decoup_datebon = explode(' ', $value->datebon); @endphp

            @if(($numcli != $value->numcli)&&($numcli != ""))
                <tr style="background: #b8b9b4;">
                    <td colspan="3"><center><span style="width: 100%; font-size: 11pt;" class="badge bg-dark"><strong>TOTAL {{$nomcli1}}</strong></span></center></td>
                    <td><strong><center>{{number_format($total ?? "0", 0, ',', '.')}}</center></strong></td>
                </tr>
                @php
                    $numcli = "";
                    $nomcli1 = "";
                    $total_cumul = $total_cumul + $total;
                    $total = 0;
                @endphp
            @endif
            @if($numcli != $value->numcli)
                <tr style="background: #f7f7f7;">
                    <td colspan="4"><center><span style="width: 100%; font-size: 11pt;" class="badge bg-dark">{{$value->nomcli}}</span></center></td>
                </tr>
            @endif
            @php
                $date_jour = date('Y-m-d');
                $radical = \App\Support\RequestNumber::radicalFromNumber($value->numbon);
                $partie_numerique = \App\Support\RequestNumber::isRequestNumber($value->numbon);
                if($partie_numerique)
                {
                    if(($radical == 'ANA')||($radical == 'RAD'))
                    {
                        $table_annule_reporte = 'bondanalyse';
                        $champ_numbon = 'numbonanal';
                        $champ_daterattrapage = 'daterattrapage';
                        $champ_annule = 'annule';
                        $champ_date_annule = 'date_annule';
                        $champ_user_annule = 'user_annule';
                        $champ_motif_annule = 'motif_annule';
                    }else
                    {
                        $table_annule_reporte = 'prischar';
                        $champ_numbon = 'numpch';
                        $champ_daterattrapage = 'daterattrapage';
                        $champ_annule = 'annule';
                        $champ_date_annule = 'date_annule';
                        $champ_user_annule = 'user_annule';
                        $champ_motif_annule = 'motif_annule';
                    }
                }else
                {
                    if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '17'))
                    {
                        $table_annule_reporte = 'bon';
                        $champ_numbon = 'numbon';
                        $champ_daterattrapage = '';
                        $champ_annule = 'annule';
                        $champ_date_annule = 'dateannule';
                        $champ_user_annule = 'userannule';
                        $champ_motif_annule = 'motif_annulation';
                    }else
                    {
                        $table_annule_reporte = 'medicservis';
                        $champ_numbon = 'numbon';
                        $champ_daterattrapage = '';
                        $champ_annule = 'annule';
                        $champ_date_annule = 'dateannule';
                        $champ_user_annule = 'userannule';
                        $champ_motif_annule = '';
                    }
                }
            @endphp

            <tr>
                <td><span style="width: 100%;">{{$value->numbon}}</span></td>
                <td>{{$value->matricule}} - {{$value->nomassure}}</td>
                <td style="">{{date_fr($decoup_datebon[0] ?? '0000-00-00')}}</td>
                <td><span style="width: 100%;" class="badge bg-label-primary"><center>{{number_format($value->montant ?? "0", 0, ',', '.')}}</center></span></td>
            </tr>

            @php
                $numcli = $value->numcli;
                $nomcli1 = $value->nomcli;
                $total = $total + $value->montant;
            @endphp
        @endforeach
        @php $total_cumul = $total_cumul + $total; @endphp
        <tr style="background: #b8b9b4;">
            <td colspan="3">
                <center><span style="width: 100%; font-size: 11pt;" class="badge bg-dark"><strong>TOTAL {{$nomcli1}}</strong></span></center>
            </td>
            <td>
                <center><span style="width: 100%; font-size: 11pt;"><strong>{{number_format($total ?? "0", 0, ',', '.')}}</strong></span></center>
            </td>
        </tr>
    </tbody>
    <tfoot>
        <tr style="background: #292a2d; color: white;">
            <td colspan="3">
                <center><span style="width: 100%; font-size: 14pt;"><strong>MONTANT TOTAL DE LA FACTURE</strong></span></center>
            </td>
            <td>
                <center><span style="width: 100%; font-size: 14pt;"><strong>{{number_format($total_cumul ?? "0", 0, ',', '.')}}</strong></span></center>
            </td>
        </tr>
    </tfoot>
</table>


@php
    //exit;
@endphp
<br>
{{-- <span style="font-size: 11pt;"><center><strong>TOTAL : {{session()->get('userdata')['user_codpresta']}} - {{session()->get('userdata')['nompresta']}} : {{number_format($total ?? "0", 0, ',', '.')}}<strong></center></span><br> --}}
<span style="font-size: 11pt;"><center><strong>EN CAS DE RECLAMATION, VEUILLEZ CONSERVER LE NUMERO DE FACTURE : {{$refact}}<strong></center></span>
