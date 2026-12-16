@php
    use App\Models\All_model; $all_model = new All_model();
    use Illuminate\Support\Facades\Session;
    $donnees = is_array($donnees) ? $donnees : [];
    $premiere_donnee = $donnees[0] ?? null;
    $matricule = $prelevement_matricule ?? ($premiere_donnee->matricule ?? Session::get('prelevement_matricule', ''));
    $numfam = $prelevement_numfam ?? ($premiere_donnee->numfam ?? Session::get('prelevement_numfam', ''));
    $nom_assure = $prelevement_nomassure ?? ($premiere_donnee->nomassure ?? Session::get('prelevement_nomassure', ''));

    # RECHERCHE DE LA BANQUE DE L'ASSURE
    $infos_banque = $matricule !== '' ? $all_model->infos_banque_adherent($matricule) : [];
    if(count($infos_banque) > 0)
    {
        $preleve_banq = $infos_banque[0]->prebanc;
        $libelle_banque = $infos_banque[0]->libcourt;
    }else
    {
        $preleve_banq = "";
        $libelle_banque = "";
    }
    # var_dump($infos_banque); exit;
@endphp

<title>{{$titre}}</title>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td></td>
        <td style="text-align: right;">
            <span style="font-size: 10pt;">{{date_fr(date('Y-m-d'))}}</span>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="0" align="center">
    <tr>
        <td>
            <div style="border-collapse: collapse; border: 1px dashed black; font-size: 14pt; background: #e1f4fb">
                <strong><center>{{$titre}}</center></strong>
            </div>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="0" align="">
    <tr>
        <td style="width: 20%">
            <div style="font-size: 13pt;">
                Famille : <strong>{{$numfam}}</strong>
            </div>
        </td>
        <td style="width: 80%">
            <div style="font-size: 13pt; text-align: center;">
                Adhérent : <strong>{{$matricule}} - {{$nom_assure}}</strong>
            </div>
        </td>
        @if($preleve_banq == 1)
        <td style="width: 20%">
            <div style="font-size: 13pt; text-align: right;">
                Banque : <strong>{{$libelle_banque}}</strong>
            </div>
        </td>
        @endif
    </tr>
</table>
<hr>
<table width="100%" border="0" align="">
    <tr>
        <td>
            <div style="font-size: 13pt;">
                Prélèvements du <strong>{{date_fr($date_debut)}}</strong> au <strong>{{date_fr($date_fin)}}</strong>
            </div>
        </td>
    </tr>
</table>
<table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px solid black;">
    <thead>
        <tr style="font-weight: bold; font-size: 12pt;">
            <td style="background: #e1f4fb;" valign="top">
                <span>
                    <strong></strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>JANVIER</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>FEVRIER</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>MARS</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>AVRIL</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>MAI</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>JUIN</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>JUILLET</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>AOÛT</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>SEPTEMBRE</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>OCTOBRE</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>NOVEMBRE</strong>
                </span>
            </td>
            <td valign="top">
                <span>
                    <strong>DECEMBRE</strong>
                </span>
            </td>
            <td style="background: #e1f4fb;" valign="top">
                <span>
                    <strong>CUMUL</strong>
                </span>
            </td>
        </tr>
    </thead>
    <tbody>
        @php
            $i = 0;
            $total_soin = 0;
            $total_nap = 0;
            $total_exclu = 0;
            $total_prelevement = 0;
            $color = 'color: green;';

            $prime_janvier_solde = 0;
            $prime_fevrier_solde = 0;
            $prime_mars_solde = 0;
            $prime_avril_solde = 0;
            $prime_mai_solde = 0;
            $prime_juin_solde = 0;
            $prime_juillet_solde = 0;
            $prime_aout_solde = 0;
            $prime_septembre_solde = 0;
            $prime_octobre_solde = 0;
            $prime_novembre_solde = 0;
            $prime_decembre_solde = 0;
            
            $prime_janvier_banque = 0;
            $prime_fevrier_banque = 0;
            $prime_mars_banque = 0;
            $prime_avril_banque = 0;
            $prime_mai_banque = 0;
            $prime_juin_banque = 0;
            $prime_juillet_banque = 0;
            $prime_aout_banque = 0;
            $prime_septembre_banque = 0;
            $prime_octobre_banque = 0;
            $prime_novembre_banque = 0;
            $prime_decembre_banque = 0;
            
            $prime_janvier_caisse = 0;
            $prime_fevrier_caisse = 0;
            $prime_mars_caisse = 0;
            $prime_avril_caisse = 0;
            $prime_mai_caisse = 0;
            $prime_juin_caisse = 0;
            $prime_juillet_caisse = 0;
            $prime_aout_caisse = 0;
            $prime_septembre_caisse = 0;
            $prime_octobre_caisse = 0;
            $prime_novembre_caisse = 0;
            $prime_decembre_caisse = 0;

            $cumul_solde = 0;
            $cumul_banque = 0;
            $cumul_caisse = 0;
            // var_dump($donnees); exit;
        @endphp
        @foreach($donnees as $value)
        @php

            $montant = $value->mtpreleve;
            $class = 'success';
            $color = 'color: green;';
            if($value->codetraite !== '00')
            {
                $montant = 0;
            }

            $total_prelevement += $montant;
            $i++;
            
            if($value->libcourt == 'SOLDE')
            {
                if ($value->mois==1){$prime_janvier_solde += $montant;}
                if ($value->mois==2){$prime_fevrier_solde += $montant;}
                if ($value->mois==3){$prime_mars_solde += $montant;}
                if ($value->mois==4){$prime_avril_solde += $montant;}
                if ($value->mois==5){$prime_mai_solde += $montant;}
                if ($value->mois==6){$prime_juin_solde += $montant;}
                if ($value->mois==7){$prime_juillet_solde += $montant;}
                if ($value->mois==8){$prime_aout_solde += $montant;}
                if ($value->mois==9){$prime_septembre_solde += $montant;}
                if ($value->mois==10){$prime_octobre_solde += $montant;}
                if ($value->mois==11){$prime_novembre_solde += $montant;}
                if ($value->mois==12){$prime_decembre_solde += $montant;}

                # CUMUL
                $cumul_solde += $montant;
            }

            else if($value->libcourt == 'CAIS')
            {
                if ($value->mois==1){$prime_janvier_caisse += $montant;}
                if ($value->mois==2){$prime_fevrier_caisse += $montant;}
                if ($value->mois==3){$prime_mars_caisse += $montant;}
                if ($value->mois==4){$prime_avril_caisse += $montant;}
                if ($value->mois==5){$prime_mai_caisse += $montant;}
                if ($value->mois==6){$prime_juin_caisse += $montant;}
                if ($value->mois==7){$prime_juillet_caisse += $montant;}
                if ($value->mois==8){$prime_aout_caisse += $montant;}
                if ($value->mois==9){$prime_septembre_caisse += $montant;}
                if ($value->mois==10){$prime_octobre_caisse += $montant;}
                if ($value->mois==11){$prime_novembre_caisse += $montant;}
                if ($value->mois==12){$prime_decembre_caisse += $montant;}

                # CUMUL
                $cumul_caisse += $montant;
            }

            else
            {
                if ($value->mois==1){$prime_janvier_banque += $montant;}
                if ($value->mois==2){$prime_fevrier_banque += $montant;}
                if ($value->mois==3){$prime_mars_banque += $montant;}
                if ($value->mois==4){$prime_avril_banque += $montant;}
                if ($value->mois==5){$prime_mai_banque += $montant;}
                if ($value->mois==6){$prime_juin_banque += $montant;}
                if ($value->mois==7){$prime_juillet_banque += $montant;}
                if ($value->mois==8){$prime_aout_banque += $montant;}
                if ($value->mois==9){$prime_septembre_banque += $montant;}
                if ($value->mois==10){$prime_octobre_banque += $montant;}
                if ($value->mois==11){$prime_novembre_banque += $montant;}
                if ($value->mois==12){$prime_decembre_banque += $montant;}
                
                # CUMUL
                $cumul_banque += $montant;
            }
                
        @endphp
        @endforeach
        
        <tr>
            <td style="background: #e1f4fb;">
                SOLDE
            </td>
            <td>
                {{number_format($prime_janvier_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_fevrier_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_mars_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_avril_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_mai_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_juin_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_juillet_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_aout_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_septembre_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_octobre_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_novembre_solde ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_decembre_solde ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                <span class="badge bg-label-primary me-1" style="width: 100%; {{$color}}">
                    <span>
                        <center>{{number_format($cumul_solde ?? "0", 0, ',', '.')}}</center>
                    </span>
                </span>
            </td>
        </tr>
        
        <tr>
            <td style="background: #e1f4fb;">
                BANQUE
            </td>
            <td>
                {{number_format($prime_janvier_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_fevrier_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_mars_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_avril_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_mai_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_juin_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_juillet_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_aout_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_septembre_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_octobre_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_novembre_banque ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_decembre_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                <span class="badge bg-label-primary me-1" style="width: 100%; {{$color}}">
                    <span>
                        <center>{{number_format($cumul_banque ?? "0", 0, ',', '.')}}</center>
                    </span>
                </span>
            </td>
        </tr>
        
        <tr>
            <td style="background: #e1f4fb;">
                CAISSE
            </td>
            <td>
                {{number_format($prime_janvier_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_fevrier_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_mars_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_avril_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_mai_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_juin_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_juillet_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_aout_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_septembre_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_octobre_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_novembre_caisse ?? "", 0, ',', '.')}}
            </td>
            <td>
                {{number_format($prime_decembre_caisse ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                <span class="badge bg-label-primary me-1" style="width: 100%; {{$color}}">
                    <span>
                        <center>{{number_format($cumul_caisse ?? "0", 0, ',', '.')}}</center>
                    </span>
                </span>
            </td>
        </tr>
    </tbody>
    <tfoot>
        <tr style="font-weight: bold; font-size: 14pt;">
            <td style="background: #e1f4fb;">
                TOTAL
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_janvier_solde + $prime_janvier_caisse + $prime_janvier_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_fevrier_solde + $prime_fevrier_caisse + $prime_fevrier_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_mars_solde + $prime_mars_caisse + $prime_mars_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_avril_solde + $prime_avril_caisse + $prime_avril_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_mai_solde + $prime_mai_caisse + $prime_mai_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_juin_solde + $prime_juin_caisse + $prime_juin_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_juillet_solde + $prime_juillet_caisse + $prime_juillet_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_aout_solde + $prime_aout_caisse + $prime_aout_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_septembre_solde + $prime_septembre_caisse + $prime_septembre_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_octobre_solde + $prime_octobre_caisse + $prime_octobre_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_novembre_solde + $prime_novembre_caisse + $prime_novembre_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                {{number_format($prime_decembre_solde + $prime_decembre_caisse + $prime_decembre_banque ?? "", 0, ',', '.')}}
            </td>
            <td style="background: #e1f4fb;">
                <span style="width: 100%; font-weight: bold; font-size: 14pt; color: #080e40;">
                    <center>{{number_format($total_prelevement ?? "0", 0, ',', '.')}}</center>
                </span>
            </td>
        </tr>
    </tfoot>
</table>