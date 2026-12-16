<style>
    .auth-mini {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e6eef7;
        box-shadow: 0 10px 24px rgba(16, 24, 40, 0.08);
        padding: 16px;
    }
    .auth-mini .table {
        border-radius: 12px;
        overflow: hidden;
    }
    .auth-mini .btn { border-radius: 999px; }
</style>

@php
    use Illuminate\Support\Facades\Session;
    $total_prelevement = 0;
    $i = 0;
    $toutes_donnees = [];
    $donnees_impayes = [];
    $donnees_payes = [];
@endphp
<div class="auth-mini">
<table id="tableau_2" class="table table-striped" style="border-bottom: 4px solid #073454; border-top: 4px solid #073454; border-left: 1px solid #073454; border-right: 1px solid #073454; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
    <thead>
        <tr style="background: #073454; font-size: 14pt;">
            <th style="color: #fff; font-weight: bold;">Matricule</th>
            <th style="color: #fff; font-weight: bold;">Mois</th>
            <th style="color: #fff; font-weight: bold;">Montant (F.CFA)</th>
            <th style="color: #fff; font-weight: bold;">Libellé</th>
            <th style="color: #fff; font-weight: bold;">Date prélèvement</th>
            <th style="color: #fff; font-weight: bold;">Statut</th>
        </tr>
    </thead>
    <tbody>
        @foreach($infos_prelevements as $value)
            @php
                if ($value->mois==1){$mois="Janvier";}
                if ($value->mois==2){$mois="Février";}
                if ($value->mois==3){$mois="Mars";}
                if ($value->mois==4){$mois="Avril";}
                if ($value->mois==5){$mois="Mai";}
                if ($value->mois==6){$mois="Juin";}
                if ($value->mois==7){$mois="Juillet";}
                if ($value->mois==8){$mois="Août";}
                if ($value->mois==9){$mois="Septembre";}
                if ($value->mois==10){$mois="Octobre";}
                if ($value->mois==11){$mois="Novembre";}
                if ($value->mois==12){$mois="Décembre";}

                $montant = $value->mtpreleve;
                $class = 'success';
                $couleur = 'green';
                if($value->codetraite !== '00')
                {
                    $montant = 0; $class = 'danger'; $couleur = 'red';
                    $donnees_impayes[] = $value;
                }else
                {
                    $donnees_payes[] = $value;
                }

                $toutes_donnees[] = $value;

                $total_prelevement += $montant;
                $i++;
            @endphp
            <tr>
                <td>
                    {{$value->matricule}}
                </td>
                <td>
                    {{$mois}} {{substr($value->datexe, 0, 4);}}
                </td>
                <td>
                    <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold;">
                        <span style="color: {{$couleur}};">
                        @if($montant > 0)
                            +{{number_format($montant ?? "0", 0, ',', '.')}}
                        @else
                            {{number_format($montant ?? "0", 0, ',', '.')}}
                        @endif
                        </span>
                    </span>
                </td>
                <td>
                    {{$value->libcourt}}
                </td>
                <td>
                    {{date_fr($value->datexe)}}
                </td>
                <td>
                    <span class="badge badge-dot bg-{{$class}} me-1"></span> {{$value->designation}}
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background: #073454; font-size: 14pt;">
            <td style="color: #fff" colspan="2">
                TOTAL DES PRELEVEMENTS
            </td>
            <td style="color: #fff">
                <center>{{number_format($total_prelevement ?? "0", 0, ',', '.')}}</center>
            </td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </tfoot>
</table>
@if($i > 0)
        <input type="hidden" name="nbre_prel" name="nbre_prel" id="{{$i}}">
        <div class="mb-3 row">
            <div id="boutons" class="col-md-12">
                <div style="background: #f1f4f9; border-radius: 12px; width: 100%; border: 1px solid #e6eef7;">
                    <br>
                        <center>
                            <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_payes').'?'.http_build_query(['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin])}}">
                                <button name="btn_imprimer_impayes" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-success waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-check'></i> Payés uniquement &nbsp; <i class='menu-icon tf-icons ti ti-printer'></i>
                                </button>
                            </a>
                            <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_impayes').'?'.http_build_query(['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin])}}">
                                <button name="btn_imprimer_impayes" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-youtube waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-x'></i> Impayés uniquement &nbsp; <i class='menu-icon tf-icons ti ti-printer'></i>
                                </button>
                            </a>
                            <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_tout_etat').'?'.http_build_query(['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin])}}">
                                <button name="btn_imprimer_tout_etat" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-info waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-barcode'></i> Payés & impayés &nbsp; <i class='menu-icon tf-icons ti ti-printer'></i>
                                </button>
                            </a>
                        </center>
                    <br>
                </div>
                </div>
        </div>
@else
        <div class="mb-3 text-center">
            <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_tout_etat').'?'.http_build_query(['matricule' => $matricule, 'date_debut' => $date_debut, 'date_fin' => $date_fin])}}">
                <button name="btn_imprimer_tout_etat" type="button" class="btn btn-info waves-effect waves-light">
                    <i class="menu-icon tf-icons ti ti-printer"></i> Imprimer les prélèvements
                </button>
            </a>
        </div>
@endif
            </div>
<script>
    $(document).ready(function() {
        $('#tableau_2').DataTable();
    });
    $('html, body').animate({ scrollTop: $('#tableau_2').position().top }, 500);
</script>

@php
    Session::put('date_debut', serialize($date_debut));
    Session::put('date_fin', serialize($date_fin));
    Session::put('donnees_payes', serialize($donnees_payes));
    Session::put('donnees_impayes', serialize($donnees_impayes));
    Session::put('toutes_donnees', serialize($toutes_donnees));
@endphp
