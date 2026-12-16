<?php
    use App\Models\All_model;
    $all_model = new All_model();

    $cheques_groupes = [];
    $total_general = 0;

    foreach($cheques_en_instance as $value) {
        $numcheq = $value->numcheq;
        if (!isset($cheques_groupes[$numcheq])) {
            $cheques_groupes[$numcheq] = [
                'banque' => $value->libbanq ?? '',
                'codbanq' => $value->codbanq ?? '',
                'datecheq' => $value->datecheq,
                'factures_json' => [],
                'montant_total' => 0
            ];
        }

        $cheques_groupes[$numcheq]['factures_json'][] = [
            'refact' => $value->refact,
            'datfact' => date_fr($value->datfact),
            'montpaye' => number_format($value->montpaye, 0, ',', '.')
        ];

        $cheques_groupes[$numcheq]['montant_total'] += $value->montpaye;
        $total_general += $value->montpaye;
    }
?>
<style>
    .cheque-container {
        border: 2px solid #5bccf6;
        border-top-width: 4px;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91, 204, 246, 0.15), 0 1.5px 6px rgba(0,0,0,0.08);
        background: #fafdff;
        margin: 24px 0;
        padding: 18px 12px 12px 12px;
        width: 100%;
        transition: box-shadow 0.2s;
    }
    .cheque-container:hover {
        box-shadow: 0 8px 32px rgba(91, 204, 246, 0.25), 0 3px 12px rgba(0,0,0,0.12);
    }
    .cheque-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(91, 204, 246, 0.08);
    }
    .cheque-table th, .cheque-table td {
        padding: 12px 10px;
        text-align: center;
        vertical-align: middle;
    }
    .cheque-table thead th {
        background: #e1f4fb;
        font-weight: bold;
        font-size: 1.08em;
        color: #1a3c4c;
        border-bottom: 2px solid #5bccf6;
    }
    .cheque-table tbody tr {
        background: #fbfbfc;
        border-bottom: 1.5px solid #e1f4fb;
        transition: background 0.15s;
    }
    .cheque-table tbody tr:hover {
        background: #e6f7fd;
    }
    .cheque-badge {
        background: #142f39;
        color: #fff;
        font-size: 1.1em;
        font-weight: bold;
        border-radius: 8px;
        padding: 6px 18px;
        display: inline-block;
        box-shadow: 0 1px 4px rgba(91, 204, 246, 0.12);
    }
    .cheque-total {
        color: #fff;
        font-size: 1.3em;
        font-weight: bold;
    }
    @media (max-width: 900px) {
        .cheque-table th, .cheque-table td {
            padding: 8px 4px;
            font-size: 0.98em;
        }
        .cheque-container {
            padding: 8px 2px 2px 2px;
        }
    }
</style>

<div class="cheque-container">
    <table class="cheque-table" id="tableau_cheque_instance_global">
        <thead>
            <tr>
                <th style="text-align:center;">Numero de cheque</th>
                <th style="text-align:center;">Banque</th>
                <th style="text-align:center;">Date de cheque</th>
                <th style="text-align:center;">Montant total</th>
                <th style="text-align:center;">Details</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cheques_groupes as $numcheq => $infos)
                <tr>
                    <td>{{$numcheq}}</td>
                    <td>{{$infos['banque']}}</td>
                    <td>{{date_fr($infos['datecheq'])}}</td>
                    <td><span class="cheque-badge">{{number_format($infos['montant_total'], 0, ',', '.')}} F.CFA</span></td>
                    <td>
                        <button class="btn btn-info btn-sm btn-details-cheque"
                            data-numcheq="{{$numcheq}}"
                            data-banq="{{$infos['banque']}}"
                            data-datecheq="{{date_fr($infos['datecheq'])}}"
                            data-factures='@json($infos["factures_json"])'
                        >Details</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top: 28px;">
    <div style="width: 100%; text-align: center; background: #fafdff; border: 2px solid #5bccf6; border-radius: 12px; box-shadow: 0 4px 24px rgba(91,204,246,0.10); padding: 18px 12px; display: flex; align-items: center; justify-content: flex-start; gap: 2rem; margin: 0 auto;">
        <div style="font-weight: bold; font-size: 1.15em; color: #222f3e;">
            <span style="margin-right: 10px;">Nombre total de cheques :</span>
            <span style="display:inline-block; min-width:32px; height:32px; background:#e74c3c; color:#fff; border-radius:50%; text-align:center; line-height:32px; font-weight:bold; font-size:1.1em; box-shadow:0 2px 8px rgba(231,76,60,0.15);">{{count($cheques_groupes)}}</span>
        </div>
        <div style="font-weight: bold; font-size: 1.15em; color: #222f3e;">
            <span style="margin-right: 10px;">Montant total des cheques :</span>
            <span class="cheque-badge cheque-total" style="font-size: 1.5em; color:#e74c3c; background:#fafdff;">{{number_format($total_general, 0, ',', '.')}} F.CFA</span>
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<div class="modal fade" id="modalDetailsCheque" tabindex="-1" aria-labelledby="modalDetailsChequeLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetailsChequeLabel">Details du cheque</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div id="modalChequeInfos"></div>
                <table class="table table-bordered" id="modalFacturesTable">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Date facture</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableau_cheque_instance_global').DataTable({
            "order": [[2, "desc"]],
            "paging": true,
            "info": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
            }
        });

        $('.btn-details-cheque').on('click', function(){
            var numcheq = $(this).data('numcheq');
            var banque = $(this).data('banq');
            var datecheq = $(this).data('datecheq');
            var factures = $(this).data('factures');

            if(typeof factures === 'string') {
                factures = JSON.parse(factures);
            }

            $('#modalChequeInfos').html('<b>Numero de cheque :</b> ' + numcheq + '<br><b>Banque :</b> ' + banque + '<br><b>Date de cheque :</b> ' + datecheq);

            var tbody = '';
            var total = 0;

            factures.forEach(function(fac){
                tbody += '<tr>' +
                    '<td>' + fac.refact + '</td>' +
                    '<td>' + fac.datfact + '</td>' +
                    '<td>' + fac.montpaye + ' F.CFA</td>' +
                '</tr>';

                total += parseInt(fac.montpaye.replace(/\D/g, ''), 10);
            });

            tbody += '<tr style="background:#e1f4fb;font-weight:bold;"><td colspan="2">Total</td><td>' + total.toLocaleString('fr-FR') + ' F.CFA</td></tr>';
            $('#modalFacturesTable tbody').html(tbody);

            var modal = new bootstrap.Modal(document.getElementById('modalDetailsCheque'));
            modal.show();
        });
    });
</script>
