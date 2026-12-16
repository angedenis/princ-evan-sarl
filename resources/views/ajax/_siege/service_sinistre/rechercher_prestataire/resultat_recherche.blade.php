@php use App\Models\All_model; $all_model = new All_model(); @endphp

<style>
    .rp-result-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .rp-result-header {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
    }
    .rp-soft-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 10px;
        font-weight: 700;
        font-size: 11.5pt;
        width: 100%;
    }
    .rp-table thead th {
        background: #f1f5f9;
        color: #0f172a;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }
    .rp-table tbody tr:hover {
        background: #f8fafc;
    }
    .rp-pill {
        border-radius: 999px;
        padding: 2px 10px;
        font-weight: 700;
    }
</style>

@if(count($donnees) > 0)
    <div class="mb-3"></div>
    <div class="row">
        <div class="rp-result-card" style="width:100%;">
            <div style="overflow:auto; width:100%; border-radius:12px">
                <div class="card-datatable text-nowrap">
                    <div class="mb-2"></div>
                    <div class="rp-result-header align-items-center" role="alert">
                        <div class="row">
                            <div class="col-md-4">
                                <span class="alert-icon text-info me-2">
                                    <i class="ti ti-plus ti-xs"></i>
                                </span>
                                <strong>Résultat de la recherche.</strong>
                            </div>
                        </div>
                    </div>
                        <strong>
                            <span class="badge badge-dot bg-success me-1"></span> Prestataire actif /
                            <span class="badge badge-dot bg-danger me-1"></span> Prestataire inactif
                        </strong>
                    <table id="tableau_presta" class="table table-striped rp-table" style="width:100%;">
                        <thead>
                            <tr>
                                <th><strong><center>NOM PRESTATAIRE</center></strong></th>
                                <th><strong><center>NIVEAU</center></strong></th>
                                <th><strong><center>ACPCI</center></strong></th>
                                <th><strong><center>COMMUNE</center></strong></th>
                                <th><strong><center>CONTACT</center></strong></th>
                                <th><strong><center>SITUATION GEOGRAPHIQUE</center></strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donnees as $value)
                            <tr>
                                <td>
                                    <span class="badge rp-soft-badge me-1" style="text-align: left;">
                                        <strong>
                                            @if($value->actif == 1)
                                                <span class="badge badge-dot bg-success me-1"></span>
                                            @else
                                                <span class="badge badge-dot bg-danger me-1"></span>
                                            @endif

                                            {{$value->codpresta}} - {{$value->nompresta}}
                                        </strong>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rp-soft-badge me-1"><strong>{{$value->numniv ?? 0}}</strong></span>
                                </td>
                                <td width="15%">
                                    @if(($value->tarif_AM == 1)||($value->tarif_AP == 1))
                                        <span class="badge rp-soft-badge me-1" style="background:#fef2f2; color:#991b1b;"><strong>OUI</strong></span>
                                    @else
                                        <span class="badge rp-soft-badge me-1"><strong>NON</strong></span>
                                    @endif
                                </td>
                                <td width="15%">
                                    {{$value->commune}}
                                </td>
                                <td width="15%">
                                    {{$value->tel}}
                                </td>
                                <td width="15%">
                                    {{$value->sitgeo}}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="autorisation_aux_garanties" value="oui">
@else
<br>
<div class="rp-result-header" role="alert">
    Aucune correspondance trouvée.
</div>
@endif

<script>
    $(document).ready(function() {
        $('#tableau_presta').DataTable();
    });
</script>
