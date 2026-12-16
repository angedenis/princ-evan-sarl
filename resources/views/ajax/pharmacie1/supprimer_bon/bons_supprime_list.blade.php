
<link rel="stylesheet" href="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/vendor/libs/sweetalert2/sweetalert2.css" />

<style>
    .modern-card-bons {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        overflow: hidden;
        margin-bottom: 1.5em;
    }
    .modern-header-bons {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 1.5em 2em;
        color: white;
        display: flex;
        align-items: center;
        gap: 1em;
    }
    .modern-breadcrumb {
        background: #f8fafc;
        padding: 1em 1.5em;
        border-radius: 10px;
        margin-bottom: 1.5em;
        border-left: 4px solid #667eea;
    }
    .btn-modern-restore {
        background: #10b981;
        color: white;
        border: none;
        padding: 0.6em 1.2em;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9em;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5em;
    }
    .btn-modern-restore:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        color: white;
    }
    #example thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    #example thead th {
        color: white !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85em;
        letter-spacing: 0.5px;
        padding: 1.2em 1em !important;
        border: none !important;
    }
    #example tbody tr {
        transition: all 0.2s ease;
    }
    #example tbody tr:hover {
        background: #f8fafc !important;
        transform: scale(1.01);
    }
    #example tbody td {
        padding: 1em !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .badge-bon-number {
        background: #fef2f2;
        color: #dc2626;
        padding: 0.5em 1em;
        border-radius: 6px;
        font-weight: 700;
        font-size: 1.1em;
        border: 1px solid #fee2e2;
    }
    .amount-total {
        color: #dc2626;
        font-weight: 700;
        font-size: 1.05em;
    }
    .amount-sogemad {
        color: #10b981;
        font-weight: 700;
        font-size: 1.05em;
    }
    .badge-taux {
        background: #eff6ff;
        color: #1e40af;
        padding: 0.4em 0.8em;
        border-radius: 6px;
        font-weight: 600;
        border: 1px solid #dbeafe;
    }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border: 2px solid #e5e7eb !important;
        border-radius: 8px !important;
        padding: 0.5em 1em !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #667eea !important;
        border-color: #667eea !important;
        color: white !important;
        border-radius: 6px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f8fafc !important;
        border-color: #667eea !important;
        color: #667eea !important;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb">
        <span style="color: #6b7280; font-size: 0.95em;">
            <a onclick="appelle_page('accueil')" style="cursor: pointer; color: #667eea; font-weight: 600; text-decoration: none;">
                <i class="ti ti-home" style="font-size: 1.1em;"></i> Accueil
            </a>
            <span style="margin: 0 0.5em;">/</span>
        </span>
        <span style="color: #374151; font-weight: 600; font-size: 1em;">
            <i class="ti ti-list"></i> {{@$bandeau}}
        </span>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="modern-card-bons">
                <div class="modern-header-bons">
                    <div style="background: rgba(255,255,255,0.2); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="ti ti-trash-x" style="font-size: 1.8em;"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-weight: 700; color:#fff;">Bons Supprimés</h4>
                        <p style="margin: 0; opacity: 0.9; font-size: 0.9em;">Liste des bons supprimés pouvant être restaurés</p>
                    </div>
                </div>

                <div class="card-datatable table-responsive" style="padding: 1.5em;">
                    <table id="example" class="table" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Actions</th>
                                <th>Numéro Bon</th>
                                <th>Matricule</th>
                                <th>Montant Total</th>
                                <th>Part SOGEMAD</th>
                                <th>Taux</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $mois_courant = date('m');
                                $annee_courante = date('Y');
                            @endphp
                            @foreach ($bons as $bon)
                                @php
                                    $dateBon = $bon->Dateservi ? date_create($bon->Dateservi) : null;
                                @endphp
                                @if($dateBon && date_format($dateBon, 'm') == $mois_courant && date_format($dateBon, 'Y') == $annee_courante)
                                <tr>
                                    <td>
                                        <button type="button" onclick="restauration_bon_pharmacie('{{ $bon->numbon }}')" class="btn-modern-restore">
                                            <i class="ti ti-reload"></i>
                                            <span>Restaurer</span>
                                        </button>
                                    </td>
                                    <td>
                                        <span class="badge-bon-number">{{$bon->numbon}}</span>
                                    </td>
                                    <td style="color: #374151; font-weight: 500;">{{$bon->matricule}}</td>
                                    <td>
                                        <span class="amount-total">{{number_format($bon->mtbon, 0, ',', '.')}} F.CFA</span>
                                    </td>
                                    <td>
                                        <span class="amount-sogemad">{{number_format($bon->partsogemad, 0, ',', '.')}} F.CFA</span>
                                    </td>
                                    <td>
                                        <span class="badge-taux">{{$bon->taux}} %</span>
                                    </td>
                                    <td style="color: #6b7280; font-weight: 500;">
                                        <i class="ti ti-calendar" style="margin-right: 0.3em;"></i>
                                        {{date_fr($bon->Dateservi)}}
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="div_retour" class="col-12"></div>
<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/app-access-roles.js"></script>


<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>



