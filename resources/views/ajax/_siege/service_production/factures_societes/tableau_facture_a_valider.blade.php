<?php
    use Illuminate\Support\Facades\Session;
    use App\Models\All_model;
    $all_model = new All_model();

    $libelle_periode = "";
    if($periode == 1){$libelle_periode = "MENSUELLE";}
    if($periode == 3){$libelle_periode = "TRIMESTRIELLE";}
    if($periode == 6){$libelle_periode = "SEMESTRIELLE";}
    if($periode == 12){$libelle_periode = "ANNUELLE";}

    $effectif_actif = 0;
    $effectif_retrait = 0;

    $total_cotisation = 0;
    $cumul_cotisation = 0;

    $cumul_cotisation = 0;
    $cumul_surcotisation = 0;
    $cumul_adhesion = 0;
    $cumul_total_cotisation = 0;
?>
<style>
    .modern-table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 2px solid #5bccf6;
        padding: 1.5rem 1rem;
        margin-bottom: 1.5rem;
    }
    .modern-table th, .modern-table td {
        vertical-align: middle !important;
        font-size: 1rem;
    }
    .modern-table thead th {
        background: #f8fafc;
        color: #073460;
        font-weight: 700;
        border-bottom: 2px solid #5bccf6;
    }
    .modern-table .badge {
        font-size: 1em;
        padding: 0.5em 1em;
        border-radius: 8px;
        font-weight: 500;
    }
    .modern-table .badge-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 0.5em;
    }
    @media (max-width: 768px) {
        .modern-table-card {
            padding: 0.5rem 0.2rem;
            border-radius: 6px;
        }
        .modern-table th, .modern-table td {
            font-size: 0.95rem;
        }
    }
</style>
<div class="row modern-table-card" style="overflow:auto; width:100%;">
    <div class="table-responsive">
        <table id="tableau_facture" class="table table-striped modern-table align-middle">
            <thead>
                <tr>
                    <th>Retraits</th>
                    <th>Matricule</th>
                    <th>Produit</th>
                    <th>Cotisations</th>
                    <th>Surcotisations</th>
                    <th>Droit d'adhésion</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees_frais_supplementaires as $value)
                @php
                    if(($value->datret == '0000-00-00')||($value->datret == '')||($value->datret == NULL)||($value->datret == null))
                    {
                        $cotisation = $value->primbase * $periode;
                        $surcotisation = ($value->montmajautre + $value->montmaj) * $periode;
                        $adhesion = $value->adhesion;
                        $total_cotisation = $cotisation + $surcotisation + $adhesion;
                        $cumul_cotisation += $cotisation;
                        $cumul_surcotisation += $surcotisation;
                        $cumul_adhesion += $adhesion;
                        $cumul_total_cotisation += $total_cotisation;
                        $message_retrait = "Actif";
                        $class = "success";
                        $effectif_actif++;
                        $italic = "";
                    }else{
                        $cotisation = 0;
                        $surcotisation = 0;
                        $adhesion = 0;
                        $total_cotisation = 0;
                        $message_retrait = "Retiré le ".date_fr($value->datret);
                        $class = "danger";
                        $effectif_retrait++;
                        $italic = "font-style: italic;";
                    }
                @endphp
                <tr>
                    <td>
                        <div style="font-weight: bold;" class="d-flex align-items-center lh-1">
                            <span class="badge badge-dot bg-{{$class}}"></span><i>{{$message_retrait}}</i>
                        </div>
                    </td>
                    <td><span style="width:100%; {{$italic}}" class="badge bg-label-{{$class}}">{{$value->mat}} | {{$value->nomassure}}</span></td>
                    <td>{{$value->libprod}}</td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($cotisation, 0, ',', '.')}}</span></td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($surcotisation, 0, ',', '.')}}</span></td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($adhesion, 0, ',', '.')}}</span></td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($total_cotisation, 0, ',', '.')}}</span></td>
                </tr>
                @endforeach
                @foreach($donnees_facture_societes as $value)
                @php
                    if(($value->datret == '0000-00-00')||($value->datret == '')||($value->datret == NULL)||($value->datret == null))
                    {
                        $cotisation = $value->primbase * $periode;
                        $surcotisation = ($value->montmajautre + $value->montmaj + $value->majoration_acpci) * $periode;
                        $adhesion = $value->adhesion;
                        $total_cotisation = $cotisation + $surcotisation + $adhesion;
                        $cumul_cotisation += $cotisation;
                        $cumul_surcotisation += $surcotisation;
                        $cumul_adhesion += $adhesion;
                        $cumul_total_cotisation += $total_cotisation;
                        $message_retrait = "Actif";
                        $class = "success";
                        $effectif_actif++;
                        $italic = "";
                    }else{
                        $cotisation = 0;
                        $surcotisation = 0;
                        $majoration_acpci = 0;
                        $adhesion = 0;
                        $total_cotisation = 0;
                        $message_retrait = "Retiré le ".date_fr($value->datret);
                        $class = "danger";
                        $effectif_retrait++;
                        $italic = "font-style: italic;";
                    }
                @endphp
                <tr>
                    <td>
                        <div style="font-weight: bold;" class="d-flex align-items-center lh-1">
                            <span class="badge badge-dot bg-{{$class}}"></span><i>{{$message_retrait}}</i>
                        </div>
                    </td>
                    <td><span style="width:100%; {{$italic}}" class="badge bg-label-{{$class}}">{{$value->mat}} | {{$value->nomassure}}</span></td>
                    <td>{{$value->libprod}}</td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($cotisation, 0, ',', '.')}}</span></td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($surcotisation, 0, ',', '.')}}</span></td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($adhesion, 0, ',', '.')}}</span></td>
                    <td><span class="badge bg-label-{{$class}}">{{number_format($total_cotisation, 0, ',', '.')}}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="divider divider-dashed mt-4">
    <div class="divider-text">
        <strong>
            <span class="badge rounded-pill bg-dark shadow-sm" style="font-size: 1.1rem; padding: 0.7em 2em; letter-spacing: 1px;">RECAPITULATIF DE LA FACTURE {{$libelle_periode}}</span>
        </strong>
    </div>
</div>
<div class="row modern-table-card">
    <div class="row g-3">
        <div class="col-md-4">
            <span class="badge bg-label-primary mb-2"><span class="badge badge-dot bg-primary"></span><strong>EFFECTIF DES ASSURES ACTIFS : {{number_format($effectif_actif, 0, ',', '.')}}</strong></span>
        </div>
        <div class="col-md-4">
            <span class="badge bg-label-danger mb-2"><span class="badge badge-dot bg-danger"></span><strong>EFFECTIF DES ASSURES RETIRES : {{number_format($effectif_retrait, 0, ',', '.')}}</strong></span>
        </div>
        <div class="col-md-4">
            <span class="badge bg-label-linkedin mb-2"><span class="badge badge-dot bg-linkedin"></span><strong>EFFECTIF TOTAL : {{number_format($effectif_actif + $effectif_retrait, 0, ',', '.')}}</strong></span>
        </div>
        <div class="col-md-4">
            <span class="badge bg-label-primary mb-2" style="font-size: 1.1rem;"><strong>COTISATIONS : {{number_format($cumul_cotisation, 0, ',', '.')}} F.CFA</strong></span>
        </div>
        <div class="col-md-4">
            <span class="badge bg-label-danger mb-2" style="font-size: 1.1rem;"><strong>SURCOTISATIONS : {{number_format($cumul_surcotisation, 0, ',', '.')}} F.CFA</strong></span>
        </div>
        <div class="col-md-4">
            <span class="badge bg-label-linkedin mb-2" style="font-size: 1.1rem;"><strong>DROITS D'ADHESION : {{number_format($cumul_adhesion, 0, ',', '.')}} F.CFA</strong></span>
        </div>
        <div class="col-md-12">
            <span class="badge bg-label-youtube mb-2" style="font-size: 1.3rem;"><strong>MONTANT TOTAL DE LA FACTURE : {{number_format($montant_facture = $cumul_cotisation + $cumul_surcotisation + $cumul_adhesion, 0, ',', '.')}} F.CFA</strong></span>
        </div>
        @if($montant_facture != 0)
        <div class="col-md-6">
            <select id="mois_facture" class="select2 form-select form-select-lg modern-input">
                <option value="0">Sélectionnez le mois de la facture</option>
                <option value="1">Janvier</option>
                <option value="2">Février</option>
                <option value="3">Mars</option>
                <option value="4">Avril</option>
                <option value="5">Mai</option>
                <option value="6">Juin</option>
                <option value="7">Juillet</option>
                <option value="8">Août</option>
                <option value="9">Septembre</option>
                <option value="10">Octobre</option>
                <option value="11">Novembre</option>
                <option value="12">Décembre</option>
            </select>
        </div>
        <div class="col-md-6 d-flex align-items-center">
            <button style="width:100%;" onclick="valider_facture_societe_privee();" type="button" class="btn rounded-pill btn-success px-4 py-2 shadow-sm modern-btn">
                <i class="tf-icons ti ti-plus ti-xs me-1"></i> Valider la facture
            </button>
        </div>
        @endif
    </div>
</div>

@php
    # SERIALISATION DE L'OBJET POUR L'ENREGISTREMENT DE LA FACTURE VALIDEE
    Session::put('donnees_frais_supplementaires', serialize($donnees_frais_supplementaires));
    Session::put('donnees_facture_societes', serialize($donnees_facture_societes));
    Session::put('numcli', serialize($societe));
    Session::put('periode', serialize($periode));
    Session::put('assurecouvert', serialize($effectif_actif));
    Session::put('tmontbase', serialize($cumul_cotisation));
    Session::put('tmontmaj', serialize($cumul_surcotisation));
    Session::put('tadhesion', serialize($cumul_adhesion));
    Session::put('montfacture', serialize($montant_facture));
@endphp

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau_facture').DataTable({
            "lengthMenu": [ [10, 25, 50, 100, -1], [10, 25, 50, 100, "Tout afficher"] ],
            "pageLength": -1
        });
    });
</script>
