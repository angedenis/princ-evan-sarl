<style>
    .coverage-workspace {
        --coverage-ink: #171a20;
        --coverage-muted: #727985;
        --coverage-red: #df1010;
        --coverage-border: #e7e9ed;
        display: grid;
        gap: 20px;
        color: var(--coverage-ink);
    }

    .coverage-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 27px;
        border-radius: 12px;
        background: var(--coverage-ink);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .coverage-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: var(--coverage-red);
        content: "";
    }

    .coverage-step-label {
        display: inline-flex;
        margin-bottom: 8px;
        color: #ffb6b6;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .coverage-header h2 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.3rem, 2.2vw, 1.8rem);
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .coverage-header p {
        margin: 6px 0 0;
        color: #c3c7ce;
        font-size: 0.84rem;
    }

    .coverage-navigation {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        position: relative;
        z-index: 1;
    }

    .coverage-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0.6rem 0.9rem;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
        color: #353b45;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: none;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .coverage-navigation .coverage-button {
        border-color: #444951;
        background: #242830;
        color: #fff;
    }

    .coverage-navigation .coverage-button:hover {
        border-color: #666b73;
        background: #30343c;
        color: #fff;
    }

    .coverage-product-card,
    .coverage-table-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--coverage-border);
        border-radius: 12px;
        background: #fff;
    }

    .coverage-product-card {
        display: grid;
        grid-template-columns: minmax(0, 0.8fr) minmax(0, 2fr) minmax(0, 0.7fr);
        gap: 12px;
        padding: 16px;
        background: #f8f9fb;
    }

    .coverage-product-detail {
        min-width: 0;
        padding: 5px 12px;
        border-left: 2px solid #e2e4e8;
    }

    .coverage-product-detail:first-child {
        border-left-color: var(--coverage-red);
    }

    .coverage-product-detail span {
        display: block;
        margin-bottom: 4px;
        color: var(--coverage-muted);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .coverage-product-detail strong {
        display: block;
        color: var(--coverage-ink);
        font-size: 0.9rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .coverage-table-card {
        padding: 20px;
    }

    .coverage-table-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .coverage-table-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 10px;
        background: #fff1f1;
        color: var(--coverage-red);
        font-size: 1.2rem;
    }

    .coverage-table-heading h3 {
        margin: 0;
        color: var(--coverage-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .coverage-table-heading p {
        margin: 4px 0 0;
        color: var(--coverage-muted);
        font-size: 0.77rem;
    }

    .coverage-table-scroll {
        overflow-x: auto;
        border: 1px solid var(--coverage-border);
        border-radius: 9px;
    }

    .coverage-table {
        width: 100%;
        min-width: 940px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .coverage-table thead th {
        padding: 12px 10px;
        border: 0;
        background: var(--coverage-ink);
        color: #fff;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-align: center;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .coverage-table tbody td {
        padding: 10px;
        border-top: 1px solid #eef0f3;
        background: #fff;
        vertical-align: middle;
        text-align: center;
    }

    .coverage-table tbody tr:nth-child(even) td {
        background: #fafbfc;
    }

    .coverage-table tbody tr:hover td {
        background: #fff5f5;
    }

    .coverage-guarantee-code {
        display: inline-block;
        margin-bottom: 4px;
        color: var(--coverage-muted);
        font-size: 0.65rem;
        font-weight: 750;
        letter-spacing: 0.05em;
    }

    .coverage-guarantee-name {
        display: block;
        max-width: 180px;
        color: var(--coverage-ink);
        font-size: 0.77rem;
        font-weight: 700;
        white-space: normal;
    }

    .coverage-table .input-large,
    .coverage-table .select-percent {
        width: 100%;
        min-width: 82px;
        height: 38px;
        padding: 0.25rem 0.45rem;
        border: 1px solid #dfe2e7;
        border-radius: 7px;
        background: #fff;
        color: var(--coverage-ink);
        font-size: 0.78rem;
        font-weight: 650;
        box-shadow: none;
    }

    .coverage-table .input-large:focus,
    .coverage-table .select-percent:focus {
        border-color: #ed7373;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09);
    }

    .coverage-workspace .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #dfe2e7;
        border-radius: 7px;
        text-align: left;
    }

    .coverage-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 9px;
        color: var(--coverage-ink);
        font-size: 0.75rem;
        line-height: 36px;
    }

    .coverage-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 4px;
    }

    .coverage-table-card .dataTables_wrapper {
        padding: 0 0 12px;
    }

    .coverage-table-card .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 12px;
    }

    .coverage-table-card .dataTables_filter input {
        width: 130px;
        max-width: 100%;
        margin: 0;
        box-sizing: border-box;
        border: 1px solid #dfe2e7;
        border-radius: 7px;
    }

    .coverage-table-card .dataTables_paginate .paginate_button.current,
    .coverage-table-card .dataTables_paginate .paginate_button.current:hover {
        border-color: var(--coverage-red) !important;
        background: var(--coverage-red) !important;
        color: #fff !important;
    }

    .coverage-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        padding-top: 16px;
        border-top: 1px solid var(--coverage-border);
    }

    .coverage-action-primary {
        border-color: var(--coverage-red);
        background: var(--coverage-red);
        color: #fff;
    }

    .coverage-action-primary:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    .coverage-action-edit {
        border-color: #e8c77d;
        color: #72500b;
    }

    .coverage-action-delete {
        border-color: #e4b7b7;
        color: #a51616;
    }

    .coverage-action-delete:hover {
        border-color: #d89090;
        background: #fff4f4;
        color: #a51616;
    }

    @media (max-width: 767px) {
        .coverage-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .coverage-product-card {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .coverage-product-detail {
            border-left-color: #e2e4e8;
        }

        .coverage-table-card {
            padding: 15px;
        }
    }

    @media (max-width: 575px) {
        .coverage-navigation,
        .coverage-navigation .coverage-button {
            width: 100%;
        }

        .coverage-actions,
        .coverage-actions .coverage-button {
            width: 100%;
        }
    }
</style>

<div class="coverage-workspace">
    <header class="coverage-header">
        <div>
            <span class="coverage-step-label">Étape 04 / 05</span>
            <h2>Garanties et paramètres</h2>
            <p>Définissez les taux, délais de carence et plafonds applicables.</p>
        </div>
        <nav class="coverage-navigation" aria-label="Navigation du produit">
            <button onclick="revenir_au_produit();" type="button" class="coverage-button">
                <i class="ti ti-arrow-left" aria-hidden="true"></i> Produits
            </button>
            <button onclick="gestion_avenant('{{$codprod}}', '{{$libprod}}', '{{$numniv}}');" type="button" class="coverage-button">
                Avenants <i class="ti ti-arrow-right" aria-hidden="true"></i>
            </button>
        </nav>
    </header>

    <section class="coverage-product-card" aria-label="Produit concerné">
        <div class="coverage-product-detail">
            <span>Code produit</span>
            <strong>{{$codprod ?? ''}}</strong>
        </div>
        <div class="coverage-product-detail">
            <span>Produit</span>
            <strong>{{$libprod ?? ''}}</strong>
        </div>
        <div class="coverage-product-detail">
            <span>Niveau</span>
            <strong>{{$numniv ?? ''}}</strong>
        </div>
    </section>

    <section class="coverage-table-card" aria-labelledby="coverageTableTitle">
        <div class="coverage-table-heading">
            <span class="coverage-table-icon"><i class="ti ti-adjustments" aria-hidden="true"></i></span>
            <div>
                <h3 id="coverageTableTitle">Paramétrage des garanties</h3>
                <p>Utilisez le pourcentage pour renseigner simultanément les trois taux.</p>
            </div>
        </div>

        <div class="coverage-table-scroll">
            <table id="tableau" class="table coverage-table">
                <thead>
                    <tr>
                        <th>Garantie</th>
                        <th>Appliquer %</th>
                        <th>Taux privé</th>
                        <th>Taux public</th>
                        <th>Taux complémentaire</th>
                        <th>Délai de carence</th>
                        <th>Plafond</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 0; @endphp
                    @foreach($garanties_du_produit as $value)
                    @php $i++; @endphp
                    <tr>
                        <td>
                            <span class="coverage-guarantee-code">{{$value->codtypgar}}</span>
                            <span class="coverage-guarantee-name">{{$value->libtypgar}}</span>
                            <input autocomplete="off" type="hidden" id="codtypgar_{{$i}}" value="{{$value->codtypgar}}">
                            <input autocomplete="off" type="hidden" id="libtypgar_{{$i}}" value="{{$value->libtypgar}}">
                        </td>
                        <td>
                            <select class="select2 select-percent form-select" id="apply_percent_{{$i}}" data-row="{{$i}}">
                                <option value="">%</option>
                                @for($p=10; $p<=100; $p+=10)
                                    <option value="{{$p}}">{{$p}} %</option>
                                @endfor
                            </select>
                        </td>
                        <td>
                            <input @if($affiche_valeurs == 'oui') value="{{$value->tauxpol}}" @endif autocomplete="off" class="form-control input-large" type="number" id="tauxpol_{{$i}}">
                        </td>
                        <td>
                            <input @if($affiche_valeurs == 'oui') value="{{$value->tauxpub}}" @endif autocomplete="off" class="form-control input-large" type="number" id="tauxpub_{{$i}}">
                        </td>
                        <td>
                            <input @if($affiche_valeurs == 'oui') value="{{$value->tauxcomp}}" @endif autocomplete="off" class="form-control input-large" type="number" id="tauxcomp_{{$i}}">
                        </td>
                        <td>
                            <input @if($affiche_valeurs == 'oui') value="{{$value->carence}}" @endif autocomplete="off" class="form-control input-large" type="number" id="carence_{{$i}}">
                        </td>
                        <td>
                            <input @if($affiche_valeurs == 'oui') value="{{$value->plafond}}" @endif autocomplete="off" class="form-control input-large" type="number" id="plafond_{{$i}}">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="boutons" class="coverage-actions">
            @if($affiche_valeurs == '')
            <button onclick="enregistrer_parametrage_garanties_produit();" type="button" class="coverage-button coverage-action-primary">
                Enregistrer les garanties <i class="ti ti-arrow-right" aria-hidden="true"></i>
            </button>
            @else
            <button onclick="enregistrer_parametrage_garanties_produit();" type="button" class="coverage-button coverage-action-edit">
                <i class="ti ti-edit" aria-hidden="true"></i> Modifier les garanties
            </button>
            <button onclick="supprime_la_ligne('garantieproduit', 'codprod', '{{$codprod ?? ''}}', 'creation_produit');" type="button" class="coverage-button coverage-action-delete">
                <i class="ti ti-trash" aria-hidden="true"></i> Supprimer les garanties
            </button>
            @endif
        </div>
    </section>
    <input type="hidden" id="nombre_lignes" value="{{$i ?? '0'}}">
    <input type="hidden" id="codprod" value="{{$codprod ?? ''}}">
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });

    $(document).on('change', 'select[id^="apply_percent_"]', function() {
        var selected = $(this).val();
        var row = $(this).data('row');

        if (selected === "") {
            return;
        }

        $('#tauxpol_' + row).val(selected).trigger('input');
        $('#tauxpub_' + row).val(selected).trigger('input');
        $('#tauxcomp_' + row).val(selected).trigger('input');
    });

    // if($('#numcli').val() != '0')
    // {
    //     $(".div_select_client").hide(100);
    //     $(".div_nouveau_client").show(100);
    //     $(".div_select_autre_client").show(100);
    // }else
    // {
    //     $(".div_nouveau_client").hide(100);
    //     $(".div_select_client").show(100);
    //     $(".div_select_autre_client").hide(100);
    // }

    // function select_autre_client()
    // {
    //     if($('#select_autre_client').is(':checked'))
    //     {
    //         $(".div_nouveau_client").hide(100);
    //         $(".div_tableau_porduits").hide(15);
    //         $(".div_select_client").show(100);
    //     }else
    //     {
    //         $(".div_select_client").hide(100);
    //         $(".div_tableau_porduits").show(15);
    //         $(".div_nouveau_client").show(100);
    //     }
    // }
</script>
