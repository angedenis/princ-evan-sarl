
@php $total_part_sog = 0; @endphp
<style>
    .page-facturation .section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }

    .page-facturation .card-header,
    .page-facturation .card-body {
        background: transparent;
    }

    .page-facturation .form-control {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .page-facturation .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    .page-facturation .btn {
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(59, 130, 246, 0.25);
    }

    .page-facturation .table thead th {
        text-transform: uppercase;
        font-size: 0.75rem;
        color: #64748b;
        letter-spacing: 0.04em;
    }

    .page-facturation .table tbody tr {
        vertical-align: middle;
    }

    .page-facturation .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-radius: 14px;
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        color: #fff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
    }

    .page-facturation .page-header .title {
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .page-facturation .section-title {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.75rem;
    }

    .page-facturation .card-elevated {
        border-radius: 16px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14);
    }

    .page-facturation .table thead {
        background: #f8fafc;
    }

    .page-facturation .badge-soft {
        background: #eef2ff;
        color: #1d4ed8;
        border: 1px solid #c7d2fe;
    }

    .page-facturation .alert-soft-info {
        background: #eff6ff;
        color: #1e3a8a;
        border: 1px solid #bfdbfe;
    }

    .page-facturation .alert-soft-danger {
        background: #fef2f2;
        color: #7f1d1d;
        border: 1px solid #fecaca;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-facturation">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="title">
                    <i class='menu-icon tf-icons ti ti-barcode'></i> {{$bandeau ?? ""}}
                </div>
                <div class="text-white-50">
                    <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #e0f2fe;">Accueil</a> /
                    <span>Facturation interne</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 section-card card-elevated" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%;">
            <div class="card-body">
                <div class="section-title">Rechercher une prise en charge</div>
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-3 col-form-label">
                            <label for="numero_prise_en_charge" class="form-label col-form-label"><strong>Numéro de prise en charge * :</strong></label>
                        </div>
                        <div class="col-md-4 col-form-label">
                            <input autocomplete="off" class="form-control" type="text" value="@if($recherche_bon == 'oui'){{$numbon ?? ''}}@endif" id="numero_prise_en_charge" placeholder="Saisir le numéro de la prise en charge">
                        </div>
                        <div id="boutons" class="col-md-5 col-form-label">
                            <center>
                                <button type="button" onclick="recherche_donnees_bon_a_facturer();" class="btn btn-success waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Rechercher la prise en charge à facturer
                                </button>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card mb-4 section-card card-elevated" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%;">
            <div class="card-body">
                <div class="section-title">Résultats de facturation</div>
                <div style="overflow:auto; width:100%; border-radius:5px">
                    <div class="card-datatable text-nowrap">
                        @if(count($donnees_facturation) > 0)
                        <div class="alert alert-soft-info d-flex align-items-center" role="alert">
                            <span class="alert-icon text-info me-2">
                            <i class="ti ti-barcode ti-xs"></i>
                            </span>
                            <strong>Liste des prises en charge à facturer pour ce mois.</strong>
                        </div>
                        <table id="example" class="table table-hover align-middle" style="width:100%;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Numéro de bon</th>
                                    <th>Assuré</th>
                                    <th>Part SOGEMAD (F.CFA)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($donnees_facturation as $value)
                                <tr>
                                    <td>
                                        @if($value->partsog == 0)
                                        <button onclick="offcanvas_universel('facturation_interne', 'prischar', 'numpch', '{{addslashes($value->numbon)}}', '{{addslashes($value->matricule)}}', '{{addslashes($value->nomassure)}}|{{addslashes($value->nomcli)}}|{{addslashes($value->datebon)}}|{{addslashes($value->partsog)}}|facturation_interne');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn rounded-pill btn-youtube waves-effect">
                                            <i class="tf-icons ti ti-barcode ti-xs me-1"></i> Facturer
                                        </button>
                                        @php $class = 'danger' @endphp
                                        @else
                                        <button onclick="offcanvas_universel('facturation_interne', 'prischar', 'numpch', '{{addslashes($value->numbon)}}', '{{addslashes($value->matricule)}}', '{{addslashes($value->nomassure)}}|{{addslashes($value->nomcli)}}|{{addslashes($value->datebon)}}|{{addslashes($value->partsog)}}|facturation_interne');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn rounded-pill btn-success waves-effect">
                                            <i class="tf-icons ti ti-edit ti-xs me-1"></i> Modifier
                                        </button>
                                        @php $class = 'success' @endphp
                                        @endif
                                    </td>
                                    <td>
                                        <span style="width: 100%; margin-bottom: 5px;; font-size: 10pt;" class="badge rounded-pill badge-soft">
                                            Accordée le {{date_fr($value->datebon)}}
                                        </span><br>
                                        <span class="badge rounded-pill badge-soft" style="width: 100%; font-size: 12pt;">
                                            <span style="color: red;">
                                                {{$value->numbon}}
                                            </span>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill badge-soft" style="font-size: 10pt;">{{$value->matricule}}</span><br> {{$value->nomassure}}
                                    </td>
                                    <td>
                                        <span style="width: 100%; margin-bottom: 5px;; font-size: 10pt;" class="badge rounded-pill bg-{{$class}}">
                                            {{number_format($value->partsog, 0, ',', '.')}}
                                        </span>
                                    </td>
                                </tr>
                                @php
                                    $total_part_sog = $total_part_sog + $value->partsog;
                                @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3"></td>
                                    <td>
                                        <center>
                                            @php
                                                if($total_part_sog == 0){$class1 = 'danger';}else{$class1 = 'success';}
                                            @endphp
                                            <span style="width: 100%; margin-bottom: 5px; font-size: 12pt;" class="badge rounded-pill bg-{{$class1}}">
                                                {{number_format($total_part_sog, 0, ',', '.')}} F.CFA
                                            </span>
                                        </center>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                        @else
                        <div class="alert alert-soft-danger d-flex align-items-center" role="alert">
                            <span class="alert-icon text-danger me-2">
                            <i class="ti ti-x ti-xs"></i>
                            </span>
                            <strong>Aucun numéro de bon à facturer n'a été trouvé.</strong>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>
