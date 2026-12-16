<style>
    .modern-card-produit {
        border-radius: 16px;
        background: #fff;
        border: 1px solid #e2ebf1;
        border-top: 4px solid #168ba4;
        box-shadow: 0 10px 28px rgba(34, 60, 80, 0.09);
        margin-bottom: 0.75rem;
        padding: 1.1rem;
        transition: box-shadow 0.18s ease, transform 0.18s ease;
    }
    .modern-card-produit:hover {
        box-shadow: 0 14px 34px rgba(34, 60, 80, 0.13);
    }
    .modern-table-produit {
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        min-width: 640px;
        margin-bottom: 0;
    }
    .modern-table-produit th:first-child,
    .modern-table-produit td:first-child {
        width: 8%;
    }
    .modern-table-produit th:nth-child(2),
    .modern-table-produit td:nth-child(2) {
        width: 19%;
        white-space: nowrap;
    }
    .modern-table-produit th:nth-child(3),
    .modern-table-produit td:nth-child(3) {
        width: 58%;
    }
    .modern-table-produit th:nth-child(4),
    .modern-table-produit td:nth-child(4) {
        width: 15%;
        white-space: nowrap;
    }
    .modern-table-produit thead {
        background: #eaf5f8;
        color: #28566a;
    }
    .modern-table-produit th, .modern-table-produit td {
        border-bottom: 1px solid #e8eef2;
        padding: 0.8rem 0.75rem;
        font-size: 0.9rem;
        text-align: center;
        vertical-align: middle;
    }
    .modern-table-produit th {
        border-bottom: 1px solid #d9e8ed;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.045em;
    }
    .modern-table-produit tbody tr {
        transition: background-color 0.15s ease;
    }
    .modern-table-produit tbody tr:nth-child(even) {
        background: #fafcfd;
    }
    .modern-table-produit tbody tr:hover {
        background: #f0f8fa;
    }
    .produit-selection-note {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.9rem;
        padding: 0.8rem 1rem;
        border: 1px solid #d9eaf0;
        border-radius: 10px;
        background: #f5fafb;
        color: #365769;
    }
    .produit-selection-note__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #e1f1f4;
        color: #168ba4;
        font-size: 1.1rem;
    }
    .produit-selection-note strong {
        display: block;
        color: #24485b;
        font-size: 0.9rem;
    }
    .produit-selection-note p {
        margin: 0.15rem 0 0;
        color: #718696;
        font-size: 0.82rem;
    }
    .modern-badge-produit {
        font-size: 0.9rem;
        width: 100%;
        text-align: left;
        border-radius: 8px;
        background: #f0f7fa;
        border: 1px solid #dcebf0;
        color: #31596b;
        padding: 0.5rem 0.7rem;
        font-weight: 600;
        margin-bottom: 0;
        display: inline-block;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    .modern-badge-niveau {
        font-size: 0.82rem;
        border: 1px solid #dce5fc;
        border-radius: 999px;
        background: #f0f3ff;
        color: #4a5ab0;
        padding: 0.35rem 0.7rem;
        font-weight: 700;
        display: inline-block;
    }
    .modern-switch {
        transform: scale(1.05);
        margin: 0 0.15em;
    }
    .modern-card-produit .dataTables_wrapper .dataTables_filter input,
    .modern-card-produit .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d8e3e9;
        border-radius: 8px;
        padding: 0.35rem 0.6rem;
        color: #344f60;
    }
    .modern-card-produit .dataTables_wrapper .dataTables_filter input:focus,
    .modern-card-produit .dataTables_wrapper .dataTables_length select:focus {
        border-color: #69b5c5;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(22, 139, 164, 0.12);
    }
    @media (max-width: 700px) {
        .modern-card-produit {
            padding: 0.7rem;
        }
        .modern-table-produit th,
        .modern-table-produit td {
            padding: 0.65rem 0.5rem;
        }
        .produit-selection-note {
            align-items: flex-start;
        }
    }
</style>
@php use App\Models\All_model; $all_model = new All_model(); @endphp

@if(count($donnees_produits) > 0)
    <div class="mb-3"></div>
    <div class="row">
        <div class="modern-card-produit">
            <div style="overflow:auto; width:100%; max-height:52vh; min-height:250px; border-radius:12px">
                <div class="card-datatable">
                    <div class="produit-selection-note" role="status">
                        <span class="produit-selection-note__icon" aria-hidden="true">
                            <i class="ti ti-list-check"></i>
                        </span>
                        <div>
                            <strong>Sélection des produits</strong>
                            <p>Cochez les produits concernés par cette tarification.</p>
                        </div>
                    </div>
                    <table id="tableau_produits" class="table modern-table-produit" style="width:100%;">
                        <thead>
                            <tr>
                                <th>
                                    <center>
                                        <label class="switch modern-switch">
                                            <input onclick="coche_tout();" type="checkbox" class="switch-input" id="tout_cocher" value="tout_cocher">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </center>
                                </th>
                                <th><strong><center>CODE PRODUIT</center></strong></th>
                                <th><strong><center>LIBELLE PRODUIT</center></strong></th>
                                <th><strong><center>NIVEAU</center></strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donnees_produits as $value)
                            <tr>
                                <td>
                                    <center>
                                        <label class="switch modern-switch">
                                            <input onclick="ajoute_le_produit_pour_tarification();" type="checkbox" class="switch-input coche_produit" value="{{$value->codprod}}">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </center>
                                </td>
                                <td>
                                    <strong><center>{{$value->codprod}}</center></strong>
                                </td>
                                <td>
                                    <span class="modern-badge-produit"><strong>{{$value->libprod}}</strong></span>
                                </td>
                                <td width="15%">
                                    <center><span class="modern-badge-niveau">{{$value->numniv}}</span></center>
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
<div class="alert alert-warning" role="alert">
    Aucun produit trouvé pour les critères renseignés.
</div>
<input type="hidden" id="autorisation_aux_garanties" value="non">
@endif
<input type="hidden" id="numregle" value="{{$numregle ?? ''}}">
<input type="hidden" id="typefact" value="{{$typefact ?? ''}}">
<input type="hidden" id="codpresta" value="{{$codpresta ?? ''}}">
<!--<input type="hidden" id="periode" value="{{$periode ?? ''}}">
-->
<input type="hidden" id="action_detachement_facture" value="{{('detachement_facture')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau_produits').DataTable({
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "Tout afficher"] ],
            "pageLength": -1
        });
    });

    function coche_tout()
    {
        if($('#tout_cocher').is(':checked'))
        {
            $(".coche_produit").prop("checked", true);
            ajoute_le_produit_pour_tarification();
        }else
        {
            $(".coche_produit").prop("checked", false);
            tous_les_produits_selectionnes = [];
        }
    }

    function ajoute_le_produit_pour_tarification()
    {
        tous_les_produits_selectionnes = [];
        var coche_produit = $('.coche_produit');

        coche_produit.each(function() {
            if ($(this).is(':checked'))
            {
                coche_produit_selectionne = $(this).val();
                tous_les_produits_selectionnes.push($(this).val());
            }
        });
    }
</script>

