@php
    $items_per_page = 20;
@endphp

<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-2">
                <a onclick="appelle_page('accueil')" style="cursor:pointer; color:#3586ff; font-weight:600; text-decoration:none;">
                    <i class="ti ti-home-2"></i> Accueil
                </a>
                <span class="text-muted">/</span>
                <i class='ti ti-credit-card' style="color:#5bccf6;"></i>
                <span style="font-weight:700; color:#3586ff;">{{ @$bandeau }}</span>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card mb-4 registre-card">
            <div class="card-body p-4">

                <!-- En-tête de la carte -->
                <div class="registre-header mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="registre-icon-box">
                            <i class="ti ti-credit-card"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="font-weight:700; color:#2d3748;">Registre de remise de cartes</h5>
                            <small class="text-muted">Suivi et historique des remises</small>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="filtres-box mb-4">
                    <div class="filtres-title mb-3">
                        <i class="ti ti-filter"></i> Filtres de recherche
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label filtre-label">
                                <i class='ti ti-search'></i> Recherche instantanée
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="ti ti-search"></i></span>
                                <input type="text" id="search_instant" class="form-control filtre-input"
                                    placeholder="Nom, matricule, famille..."
                                    value="{{ $search ?? '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label filtre-label">
                                <i class='ti ti-calendar'></i> Date de remise
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                <input type="date" id="filter_date" class="form-control filtre-input"
                                    value="{{ $date_filter ?? '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label filtre-label">
                                <i class='ti ti-users'></i> N° Famille
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="ti ti-users"></i></span>
                                <input type="text" id="filter_famille" class="form-control filtre-input"
                                    placeholder="N° famille..." value="{{ $famille_filter ?? '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button type="button" class="btn btn-primary btn-sm btn-filtre flex-fill" onclick="appliquer_filtres(1);">
                                <i class='ti ti-search'></i> Chercher
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm btn-filtre" onclick="reinitialiser_filtres();" title="Réinitialiser">
                                <i class='ti ti-refresh'></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Zone rechargée par AJAX -->
                <div id="zone_tableau">

                    <!-- Barre de stats -->
                    <div class="stats-bar mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="stats-badge">
                                    <i class="ti ti-list"></i>
                                    <strong>{{ $total ?? 0 }}</strong> remise(s) trouvée(s)
                                </span>
                                @if(!empty($search) || !empty($date_filter) || !empty($famille_filter))
                                <span class="badge bg-label-warning">
                                    <i class="ti ti-filter"></i> Filtre actif
                                </span>
                                @endif
                            </div>
                            <div class="text-muted" style="font-size:0.85rem;">
                                Page <strong>{{ $current_page ?? 1 }}</strong> sur <strong>{{ $total_pages ?? 1 }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau -->
                    @if(isset($remises) && count($remises) > 0)
                    <div class="table-responsive registre-table-wrapper">
                        <table class="table registre-table">
                            <thead>
                                <tr>
                                    <th style="color:#fff;"><i class="ti ti-calendar-event me-1"></i>Date remise</th>
                                    <th style="color:#fff;"><i class="ti ti-users me-1"></i>N° Famille</th>
                                    <th style="color:#fff;"><i class="ti ti-id-badge me-1"></i>Matricule</th>
                                    <th style="color:#fff;"><i class="ti ti-user me-1"></i>Nom assuré</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($remises as $remise)
                                <tr class="registre-row">
                                    <td>
                                        <span class="pill pill-date">
                                            <i class="ti ti-calendar me-1"></i>
                                            {{ $remise->dateremisecarte ? \Carbon\Carbon::createFromFormat('Y-m-d', $remise->dateremisecarte)->format('d/m/Y') : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="pill pill-famille">{{ $remise->numfam ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="matricule-text">{{ $remise->matricule ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-initiales">
                                                {{ strtoupper(substr($remise->nomassure ?? 'N', 0, 1)) }}
                                            </div>
                                            <span>{{ $remise->nomassure ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper mt-4">
                        <div class="text-muted small">
                            Affichage de <strong>{{ count($remises) }}</strong> résultat(s) sur <strong>{{ $total ?? 0 }}</strong>
                        </div>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item {{ ($current_page ?? 1) <= 1 ? 'disabled' : '' }}">
                                    <a class="page-link" href="javascript:;" onclick="aller_page({{ ($current_page ?? 1) - 1 }});">
                                        <i class='ti ti-chevron-left'></i>
                                    </a>
                                </li>

                                @php
                                    $cp         = $current_page ?? 1;
                                    $tp         = $total_pages ?? 1;
                                    $start_page = max(1, $cp - 2);
                                    $end_page   = min($tp, $start_page + 4);
                                    $start_page = max(1, $end_page - 4);
                                @endphp

                                @if($start_page > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:;" onclick="aller_page(1);">1</a>
                                    </li>
                                    @if($start_page > 2)
                                        <li class="page-item disabled"><span class="page-link">…</span></li>
                                    @endif
                                @endif

                                @for($p = $start_page; $p <= $end_page; $p++)
                                    <li class="page-item {{ $p == $cp ? 'active' : '' }}">
                                        <a class="page-link" href="javascript:;" onclick="aller_page({{ $p }});">{{ $p }}</a>
                                    </li>
                                @endfor

                                @if($end_page < $tp)
                                    @if($end_page < $tp - 1)
                                        <li class="page-item disabled"><span class="page-link">…</span></li>
                                    @endif
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:;" onclick="aller_page({{ $tp }});">{{ $tp }}</a>
                                    </li>
                                @endif

                                <li class="page-item {{ ($current_page ?? 1) >= ($total_pages ?? 1) ? 'disabled' : '' }}">
                                    <a class="page-link" href="javascript:;" onclick="aller_page({{ ($current_page ?? 1) + 1 }});">
                                        <i class='ti ti-chevron-right'></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    @else
                    <div class="empty-state">
                        <div class="empty-icon"><i class="ti ti-inbox"></i></div>
                        <div class="empty-title">Aucune remise trouvée</div>
                        <div class="empty-sub">Essayez de modifier vos filtres de recherche</div>
                        <button class="btn btn-sm btn-outline-primary mt-3" onclick="reinitialiser_filtres();">
                            <i class="ti ti-refresh me-1"></i> Réinitialiser les filtres
                        </button>
                    </div>
                    @endif

                </div>
                <!-- fin zone_tableau -->

                <!-- Bouton retour -->
                

            </div>
        </div>
    </div>
</div>

<script>
    var search_timer = null;
    var total_pages  = {{ $total_pages ?? 1 }};

    function appliquer_filtres(page) {
        page = page || 1;

        var data = {
            page:     'registre_remise_cartes',
            page_num: page,
            search:   document.getElementById('search_instant').value,
            date:     document.getElementById('filter_date').value,
            famille:  document.getElementById('filter_famille').value,
            numcart:  '',
            _token:   '{{ csrf_token() }}'
        };

        document.getElementById('zone_tableau').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status" style="width:2.5rem; height:2.5rem;"></div>
                <div class="mt-3 text-muted fw-500">Chargement en cours...</div>
            </div>
        `;

        $.ajax({
            url:    $("#action_appelle_page").val(),
            method: 'POST',
            data:   data,
            success: function(html) {
                var parser  = new DOMParser();
                var doc     = parser.parseFromString(html, 'text/html');
                var nouveau = doc.getElementById('zone_tableau');

                if (nouveau) {
                    $('#zone_tableau').html(nouveau.innerHTML);
                    var match = html.match(/var total_pages\s*=\s*(\d+)/);
                    if (match) total_pages = parseInt(match[1]);
                } else {
                    $('#zone_tableau').html('<div class="alert alert-danger"><i class="ti ti-alert-circle me-2"></i>Erreur lors du chargement.</div>');
                }

                document.getElementById('zone_tableau').scrollIntoView({ behavior: 'smooth' });
            },
            error: function() {
                $('#zone_tableau').html('<div class="alert alert-danger"><i class="ti ti-alert-circle me-2"></i><strong>Erreur lors du chargement. Veuillez réessayer.</strong></div>');
            }
        });
    }

    function aller_page(page) {
        if (page < 1 || page > total_pages) return;
        appliquer_filtres(page);
    }

    function reinitialiser_filtres() {
        document.getElementById('search_instant').value = '';
        document.getElementById('filter_date').value    = '';
        document.getElementById('filter_famille').value = '';
        appliquer_filtres(1);
    }

    ['search_instant', 'filter_famille'].forEach(function(id) {
        document.getElementById(id).addEventListener('input', function() {
            clearTimeout(search_timer);
            search_timer = setTimeout(function() { appliquer_filtres(1); }, 400);
        });
    });

    document.getElementById('filter_date').addEventListener('change', function() {
        appliquer_filtres(1);
    });
</script>

<style>
    /* ── Carte principale ── */
    .registre-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(53, 134, 255, 0.12), 0 1px 4px rgba(0,0,0,0.08);
        border-top: 4px solid #3586ff;
    }

    /* ── En-tête ── */
    .registre-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #3586ff, #5bccf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.4rem;
        box-shadow: 0 4px 12px rgba(53, 134, 255, 0.3);
    }

    /* ── Box filtres ── */
    .filtres-box {
        background: #f8faff;
        border: 1px solid #e3eaff;
        border-radius: 10px;
        padding: 1.2rem 1.5rem;
    }

    .filtres-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #3586ff;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .filtre-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.3rem;
    }

    .filtre-input {
        border-radius: 0 6px 6px 0 !important;
        border-color: #d0deff;
        font-size: 0.875rem;
    }

    .filtre-input:focus {
        border-color: #3586ff;
        box-shadow: 0 0 0 3px rgba(53, 134, 255, 0.1);
    }

    .input-group-text {
        background: #eef2ff;
        border-color: #d0deff;
        color: #3586ff;
        font-size: 0.85rem;
    }

    .btn-filtre {
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    /* ── Barre de stats ── */
    .stats-bar {
        background: linear-gradient(90deg, #f0f7ff, #f8fbff);
        border: 1px solid #ddeeff;
        border-radius: 8px;
        padding: 0.65rem 1rem;
    }

    .stats-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff;
        border: 1px solid #c8e0ff;
        border-radius: 20px;
        padding: 0.25rem 0.75rem;
        font-size: 0.85rem;
        color: #2d3748;
        box-shadow: 0 1px 3px rgba(53,134,255,0.08);
    }

    .stats-badge i {
        color: #3586ff;
    }

    /* ── Tableau ── */
    .registre-table-wrapper {
        border-radius: 10px;
        border: 1px solid #e8eeff;
        overflow: hidden;
    }

    .registre-table {
        margin-bottom: 0;
        font-size: 0.875rem;
    }

    .registre-table thead tr {
        background: #3586ff;
        color: #fff;
    }

    .registre-table thead th {
        color: #fff;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border: none;
        padding: 0.85rem 1rem;
        white-space: nowrap;
    }

    .registre-table tbody tr {
        transition: background 0.15s ease, transform 0.1s ease;
        border-bottom: 1px solid #f0f4ff;
    }

    .registre-table tbody tr:hover {
        background: #f0f7ff !important;
        transform: translateX(2px);
    }

    .registre-table tbody td {
        padding: 0.75rem 1rem;
        vertical-align: middle;
        border: none;
    }

    /* ── Pills ── */
    .pill {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.7rem;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .pill-date {
        background: #eef2ff;
        color: #3586ff;
        border: 1px solid #c8d8ff;
    }

    .pill-famille {
        background: #e0f7fa;
        color: #0097a7;
        border: 1px solid #b2ebf2;
    }

    .matricule-text {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        font-size: 0.85rem;
        color: #2d3748;
        background: #f7f8fa;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
    }

    /* ── Avatar initiales ── */
    .avatar-initiales {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3586ff, #5bccf6);
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(53,134,255,0.25);
    }

    /* ── Pagination ── */
    .pagination-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 0.75rem 0;
        border-top: 1px solid #eef2ff;
    }

    .pagination .page-link {
        border-radius: 6px !important;
        margin: 0 2px;
        border-color: #d0deff;
        color: #3586ff;
        font-size: 0.85rem;
        padding: 0.35rem 0.65rem;
        transition: all 0.15s ease;
    }

    .pagination .page-link:hover {
        background: #3586ff;
        color: #fff;
        border-color: #3586ff;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #3586ff, #5bccf6);
        border-color: #3586ff;
        box-shadow: 0 2px 8px rgba(53,134,255,0.35);
    }

    .pagination .page-item.disabled .page-link {
        color: #aaa;
        border-color: #eee;
    }

    /* ── État vide ── */
    .empty-state {
        text-align: center;
        padding: 3.5rem 1rem;
        color: #a0aec0;
    }

    .empty-icon {
        font-size: 3.5rem;
        color: #cbd5e0;
        margin-bottom: 0.75rem;
        line-height: 1;
    }

    .empty-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #4a5568;
        margin-bottom: 0.25rem;
    }

    .empty-sub {
        font-size: 0.875rem;
    }

    /* ── Retour ── */
    .retour-box {
        display: flex;
        justify-content: center;
        padding: 1.25rem;
        background: #f8faff;
        border-radius: 10px;
        border: 1px dashed #c8d8ff;
    }
</style>