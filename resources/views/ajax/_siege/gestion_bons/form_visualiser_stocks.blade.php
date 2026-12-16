<?php
    use App\Models\All_model; $all_model = new All_model();
?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8 mx-auto" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-shopping-cart"></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                @if((session()->get('userdata')['user_profil'] != '18'))
                    <div class="mb-3 row">
                        <form class="form-horizontal" method="post">
                            <div class="row g-3 align-items-center mb-4">
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Veuillez choisir le site à visualiser</label>
                                    <select id="codsite" name="codsite" onchange="appelle_page('visualiser_stocks', $(this).val(), 'oui');" autocomplete="off" class="select2 form-select form-select-lg" data-allow-clear="true">
                                        <option value="">Choisir</option>
                                        <?php foreach($sites as $site) { ?>
                                            <option value="<?php echo trim($site->codsite) ?>" <?php if(trim($site->codsite) == $code_site) echo 'selected';?>><?php echo trim(strtoupper($site->libelle)) ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered align-middle text-center table-hover shadow-sm" id="stocks-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>N°</th>
                                            <th>Type de bon</th>
                                            @php
                                                // Détection du format des données
                                                $isStockGlobal = isset($mvt_stk_bons[0]) && (isset($mvt_stk_bons[0]->qte_appro) || isset($mvt_stk_bons[0]->qte_sortie) || isset($mvt_stk_bons[0]->qte_restante));
                                            @endphp
                                            @if($isStockGlobal)
                                                <th>Qté approvisionnée</th>
                                                <th>Qté sortie</th>
                                                <th>Qté restante</th>
                                            @else
                                                <th>Quantité de bons en stock</th>
                                            @endif
                                            <th>Dernière date approv.</th>
                                            @if((session()->get('userdata')['user_profil'] == '1') || (session()->get('userdata')['user_profil'] == '7'))
                                                <th>Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $i=1;
                                            foreach ($mvt_stk_bons as $value)
                                            {
                                                $infos_typebon = $all_model->get_table_where('typebon', 'CODTYPBON', $value->codetypebon);
                                                if($visu_date == 1) { $date_appro = date_fr($value->date_appro); }
                                                if($visu_date == 2) { $date_appro = date_fr($value->date_mvt); }
                                        ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $infos_typebon[0]->LIBTYPBON ?></td>
                                            @if($isStockGlobal)
                                                <td><?php echo isset($value->qte_appro) ? $value->qte_appro : 0; ?></td>
                                                <td><?php echo isset($value->qte_sortie) ? $value->qte_sortie : 0; ?></td>
                                                <td><?php echo isset($value->qte_restante) ? $value->qte_restante : 0; ?></td>
                                            @else
                                                <td><?php echo isset($value->qte) ? $value->qte : 0; ?></td>
                                            @endif
                                            <td><?php echo $date_appro ;  ?></td>
                                            @if((session()->get('userdata')['user_profil'] == '1') || (session()->get('userdata')['user_profil'] == '7'))
                                                <td>
                                                    <a onclick="appelle_page('commande_bons', '', 'oui');">
                                                        <button type="button" class="btn btn-outline-primary btn-sm px-3"><i class="ti ti-shopping-cart"></i> Commander</button>
                                                    </a>
                                                    @if($isStockGlobal)
                                                    <button type="button" class="btn btn-outline-danger btn-sm px-3" onclick="supprimerApprovisionnement('<?php
                                                        if(isset($value->code_appro)) {
                                                            echo $value->code_appro;
                                                        } elseif(isset($value->id_mvt)) {
                                                            echo $value->id_mvt;
                                                        } else {
                                                            echo '';
                                                        }
                                                    ?>')">
                                                        <i class="ti ti-trash"></i> Supprimer
                                                    </button>
                                                    @endif
                                                </td>
                                            @endif
                                        <script>
                                        function supprimerApprovisionnement(id) {
                                            if(confirm('Êtes-vous sûr de vouloir supprimer cet approvisionnement ?')) {
                                                // Appel AJAX ou redirection vers la page de suppression
                                                // Exemple : appelle_page('supprimer_approvisionnement', id, 'oui');
                                                // À adapter selon votre logique backend
                                                appelle_page('supprimer_approvisionnement', id, 'oui');
                                            }
                                        }
                                        </script>
                                        </tr>
                                        <?php $i++; } ?>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="mb-3 row">
                        <form class="form-horizontal" method="post">
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered align-middle text-center table-hover shadow-sm" id="stocks-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>N°</th>
                                            <th>Type de bon</th>
                                            <th>Quantité de bons en stock</th>
                                            <th>Dernière date approv.</th>
                                            @if((session()->get('userdata')['user_profil'] == '1') || (session()->get('userdata')['user_profil'] == '7'))
                                                <th>Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $i=1;
                                            foreach ($mvt_stk_bons as $value)
                                            {
                                                $infos_typebon = $all_model->get_table_where('typebon', 'CODTYPBON', $value->codetypebon);
                                                if($visu_date == 1) { $date_appro = date_fr($value->date_appro); }
                                                if($visu_date == 2) { $date_appro = date_fr($value->date_mvt); }
                                        ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $infos_typebon[0]->LIBTYPBON ?></td>
                                            <td><?php echo $value->qte ?></td>
                                            <td><?php echo $date_appro ;  ?></td>
                                            @if((session()->get('userdata')['user_profil'] == '1') || (session()->get('userdata')['user_profil'] == '7'))
                                                <td>
                                                    <a onclick="appelle_page('commande_bons', '', 'oui');">
                                                        <button type="button" class="btn btn-outline-primary btn-sm px-3"><i class="ti ti-shopping-cart"></i> Commander</button>
                                                    </a>
                                                </td>
                                            @endif
                                        </tr>
                                        <?php $i++; } ?>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<style>
    .breadcrumb {
        background: #f8f9fa;
        font-size: 1.1rem;
    }
    .card {
        border-radius: 10px;
    }
    .table thead th {
        background: #eaf6fb;
        color: #222;
        font-weight: 600;
        border-top: none;
        border-bottom: 2px solid #5bccf6;
    }
    .table-bordered th, .table-bordered td {
        border: 1px solid #5bccf6 !important;
        vertical-align: middle;
    }
    .table-hover tbody tr:hover {
        background: #f1f8ff;
    }
    .form-label {
        font-size: 1.05rem;
    }
    .btn-outline-primary {
        border-color: #5bccf6;
        color:#fff;
        background:#3bb3d6;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.2s, color 0.2s;
    }
    .btn-outline-primary:hover, .btn-outline-primary:focus {
        background: #5bccf6;
        color: #fff;
    }
    .form-control:disabled, .form-control[readonly] {
        background: #f8f9fa;
        color: #aaa;
    }
    @media (max-width: 991.98px) {
        .card { margin-bottom: 1.5rem; }
        .table-responsive { font-size: 0.97rem; }
    }
</style>
