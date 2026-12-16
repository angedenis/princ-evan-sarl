@php
    use App\Models\All_model; $all_model = new All_model();
    $numfacture = $all_model->infos_num_reglement_bordereau($numero_reglement);
    
    # sinistres
    if(count($numfacture) > 0)
    {
        $periode_facture = libelle_periode($numfacture[0]->periodconso);
    }else{echo '<br><span style="font-size: 12pt; font-weight: bold;">Il semble que les informations fournies soient incorrectes. Renseignez à nouveau le formulaire avec des informations correctes svp.</span>'; exit;}
@endphp

<title>Détails de la facture N° {{$numero_reglement}}</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center>Détails de la facture N° {{$numero_reglement}}</center></strong>
            </div>
        </td>
    </tr>
</table>
@if($numfacture[0]->traite == 1)
<table width="100%" border="0" align="center">
    <tr>
        <td style="font-size: 11pt;" valign="top">
            <span style="font-size: 23pt;"><center><strong>FACTURES SAISIES<strong></center></span>
        </td>
    </tr>
</table>
@endif
<table width="100%" border="0" align="center">
    <tr>
        <td style="font-size: 11pt;" valign="top">
            PRESTATAIRE : {{$numfacture[0]->codpresta}} - {{$numfacture[0]->nompresta}}<br>
            @if(substr($numfacture[0]->codpresta, -1) == 'P')
                @if($numfacture[0]->complement == 1) FACTURE DES BONS COMPLEMENTAIRES @else FACTURE DES BONS NON COMPLEMENTAIRES @endif 
            @else
                @if($numfacture[0]->type == 2) FACTURE D'ACTES INTERNES @else FACTURE D'ACTES EXTERNES @endif
            @endif
        </td>
    </tr>
</table>
<table width="100%" border="0" align="center">
    <tr>
        <td width="33%">
            <div style="font-size: 13pt;">
                <strong><center>N° DE FACTURE : {{explode('-', $numfacture[0]->refact)[0] ?? ""}}@if(explode('-', $numfacture[0]->refact)[1] ?? "" != '')-{{explode('-', $numfacture[0]->refact)[1] ?? ""}} @endif</center></strong>
            </div>
        </td>
        <td style="font-size: 11pt;" width="33%">
            <center>DATE DEPÔT : {{date_fr($numfacture[0]->datdep)}}</center>
        </td>
        <td style="font-size: 11pt;" width="33%">
            <center>PERIODE : {{$periode_facture}}</center>
        </td>
    </tr>
</table>

@php
    $donnee_reglement = $all_model->details_du_reglement($numero_reglement);
@endphp
<table width="100%" border="0">
    <tr>
        <td style="font-size: 13pt;" width="60%" valign="top">
           <strong>N° DE REGLEMENT : {{$numero_reglement}} (COMPAGNIE : {{$donnee_reglement[0]->libcomp}})</strong>
        </td>
        @if($numfacture[0]->type == 2)
        <td style="font-size: 13pt;" align="left" width="40%" valign="top">
           <strong>MEDECIN : {{$all_model->get_field_by_id('medecin','nomedecin','codmed',$numfacture[0]->codmed)}}</strong>
        </td>
        @endif
    </tr>
</table>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>N° Sinistre</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>Type sinistre</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>Référence facture</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>Date facture</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>Client</strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>Montant</strong>
            </span>
        </td>
    </tr>
    @php $i = 0; $total = 0; $mont=0; @endphp
    @foreach($donnee_reglement as $value)
    <tr>
        <td valign="top">
            <span style="font-size: 10pt;">
                {{$value->numrecep}}
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
                @if($value->type == 2) 2-ACTES INTERNES @else 1-ACTES EXTERNES @endif
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
                {{$value->refact}}
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
                {{date_fr($value->datfact)}}
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
                {{$value->nomcli}}
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 10pt;">
                {{number_format($value->montdepot ?? "0", 0, ',', '.')}}
                @php  $mont = $value->montdepot; @endphp
            </span>
        </td>
    </tr>
    @php
        $i++;
        $total = $total + $mont;
    @endphp
    @endforeach
    <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
        <td colspan="5" valign="top">
            <span style="font-size: 12pt;">
                <strong><center>TOTAL DU REGLEMENT N° {{$numero_reglement}}</center></strong>
            </span>
        </td>
        <td valign="top">
            <span style="font-size: 12pt;">
                <strong>{{number_format($total ?? "0", 0, ',', '.')}}</strong>
            </span>
        </td>
    </tr>
</table>

<span style="font-size: 8pt;"><i>Nombre de ligne(s) : {{$i}}</i></span><br><br>
<span style="font-size: 11pt;"><center><strong>TOTAL :  {{$numfacture[0]->codpresta}} - {{$numfacture[0]->nompresta}} : {{number_format($total ?? "0", 0, ',', '.')}} F.CFA<strong></center></span><br>
