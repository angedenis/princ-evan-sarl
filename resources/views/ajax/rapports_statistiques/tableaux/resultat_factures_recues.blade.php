@php
    use App\Models\All_model; $all_model = new All_model();
    $groupedResult = [];
    foreach ($result as $value) {
        $groupedResult[(string) $value->codpresta][] = $value;
    }
    $totMontantsin = 0;
    $totMontpaye = 0;
    $totMontrejet = 0;
@endphp

@if(!empty($result))
<div class="factures-recues-report">
    <div class="report-heading">
        <span class="report-kicker">Rapport statistique</span>
        <h2>{{ $title }}</h2>
        <p>{{ count($result) }} facture(s) reçue(s) · {{ count($groupedResult) }} prestataire(s)</p>
    </div>

    @foreach($groupedResult as $codpres => $items)
        @php
            $groupMontantsin = 0;
            $groupMontpaye = 0;
            $groupMontrejet = 0;
            $nompres = $all_model->get_field_by_id('presta','nompresta','codpresta',$codpres);
        @endphp

        <section class="prestataire-section">
            <div class="prestataire-heading">
                <div>
                    <span class="prestataire-label">Prestataire</span>
                    <h3>{{ $nompres ?: 'Nom non renseigné' }}</h3>
                </div>
                <span class="prestataire-code">Code {{ $codpres }}</span>
                <span class="prestataire-count">{{ count($items) }} facture(s)</span>
            </div>

            <div class="table-responsive">
                <table class="table factures-recues-table">
                    <thead>
                    <tr>
                        <th scope="col">N°</th>
                        <th scope="col">Réception</th>
                        <th scope="col">Date dépôt</th>
                        <th scope="col">Client</th>
                        <th scope="col">Chèque</th>
                        <th scope="col">Banque</th>
                        <th scope="col">Date chèque</th>
                        <th scope="col">Date remise</th>
                        <th scope="col">Mandataire</th>
                        <th scope="col" class="amount-cell">Frais réels</th>
                        <th scope="col" class="amount-cell">Montant à régler</th>
                        <th scope="col" class="amount-cell">Montant rejet</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $index => $value)
                        @php
                            $numcheq = $value->numcheq ?? ' ';
                            if(empty($numcheq)) { $numcheq = ' '; }

                            $mandataire = '';
                            if(!empty($value->cni)) {
                                $mandataire = $all_model->get_field_by_id('procuration','nomproc','cni',$value->cni);
                            }

                            $banque = '';
                            if (!empty($value->codbanq)) {
                                $banque = $all_model->get_field_by_id('banque','libcourt','codbanq',$value->codbanq);
                            }

                            $nomcli = '';
                            if (!empty($value->numcli)) {
                                $nomcli = $all_model->get_field_by_id('client','nomcli','numcli',$value->numcli);
                            }

                            $montfrai = (float) $value->montantsin;
                            $montregle = (float) $value->montpaye;
                            $montrejet = (float) $value->montrejet;

                            $groupMontantsin += $montfrai;
                            $groupMontpaye += $montregle;
                            $groupMontrejet += $montrejet;

                            $totMontantsin += $montfrai;
                            $totMontpaye += $montregle;
                            $totMontrejet += $montrejet;
                        @endphp

                        <tr>
                            <td class="row-number">{{ $loop->iteration }}</td>
                            <td>{{ $value->numrecep }}</td>
                            <td>{{ date_fr($value->datdep) }}</td>
                            <td>{{ $nomcli }}</td>
                            <td>{{ $numcheq }}</td>
                            <td>{{ $banque }}</td>
                            <td>{{ date_fr($value->datecheq) }}</td>
                            <td>{{ date_fr($value->dateremise) }}</td>
                            <td>{{ $mandataire }}</td>
                            <td class="amount-cell">{{ number_format($montfrai,0,',',' ') }}</td>
                            <td class="amount-cell">{{ number_format($montregle,0,',',' ') }}</td>
                            <td class="amount-cell">{{ number_format($montrejet,0,',',' ') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr class="subtotal-row">
                        <th colspan="9" scope="row">Sous-total prestataire</th>
                        <td class="amount-cell">{{ number_format($groupMontantsin,0,',',' ') }}</td>
                        <td class="amount-cell">{{ number_format($groupMontpaye,0,',',' ') }}</td>
                        <td class="amount-cell">{{ number_format($groupMontrejet,0,',',' ') }}</td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    @endforeach

    <div class="report-total">
        <div>
            <span class="prestataire-label">Récapitulatif</span>
            <h3>Total général</h3>
        </div>
        <div class="report-total-amounts">
            <div><span>Frais réels</span><strong>{{ number_format($totMontantsin,0,',',' ') }}</strong></div>
            <div><span>Montant à régler</span><strong>{{ number_format($totMontpaye,0,',',' ') }}</strong></div>
            <div><span>Montant rejet</span><strong>{{ number_format($totMontrejet,0,',',' ') }}</strong></div>
        </div>
    </div>
</div>
@else
<div class="factures-recues-empty">Aucune facture reçue pour les critères sélectionnés.</div>
@endif
<style type="text/css">
    .factures-recues-report {
        color: #263445;
        font-family: inherit;
    }

    .report-heading {
        margin-bottom: 24px;
        padding: 22px 24px;
        border: 1px solid #e3eaf2;
        border-left: 4px solid #3977c3;
        border-radius: 10px;
        background: #f7faff;
    }

    .report-kicker, .prestataire-label {
        display: block;
        color: #718096;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .report-heading h2 {
        margin: 5px 0;
        color: #20334a;
        font-size: 22px;
        font-weight: 700;
    }

    .report-heading p {
        margin: 0;
        color: #718096;
        font-size: 13px;
    }

    .prestataire-section {
        margin-bottom: 22px;
        overflow: hidden;
        border: 1px solid #e3eaf2;
        border-radius: 10px;
        background: #fff;
    }

    .prestataire-heading {
        padding: 15px 18px;
        border-bottom: 1px solid #e7edf4;
        background: #f8fafd;
    }

    .prestataire-heading > div {
        display: inline-block;
        min-width: 0;
        width: 62%;
        vertical-align: middle;
    }

    .prestataire-heading h3, .report-total h3 {
        margin: 3px 0 0;
        color: #263f5c;
        font-size: 16px;
        font-weight: 700;
    }

    .prestataire-code, .prestataire-count {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eaf1fa;
        color: #476787;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .prestataire-count {
        background: #edf7f3;
        color: #398069;
    }

    .factures-recues-table {
        min-width: 1050px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }

    .factures-recues-table > thead > tr > th {
        padding: 11px 10px;
        border: 0;
        border-bottom: 1px solid #dfe7f0;
        background: #f2f6fb;
        color: #50647b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .035em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .factures-recues-table > tbody > tr > td {
        padding: 9px 10px;
        border: 0;
        border-bottom: 1px solid #edf1f5;
        color: #455468;
        vertical-align: middle;
    }

    .factures-recues-table > tbody > tr:nth-child(even) {
        background: #fafbfd;
    }

    .factures-recues-table > tbody > tr:hover {
        background: #f1f7ff;
    }

    .factures-recues-table .row-number {
        color: #8a9aab;
        text-align: center;
    }

    .factures-recues-table .amount-cell {
        text-align: right;
        white-space: nowrap;
    }

    .factures-recues-table > tfoot > tr > th,
    .factures-recues-table > tfoot > tr > td {
        padding: 11px 10px;
        border: 0;
        background: #f2f6fb;
        color: #334e68;
        font-weight: 700;
        border-top: 1px solid #dfe7f0;
    }

    .factures-recues-table > tfoot > tr > th {
        text-align: right;
    }

    .report-total {
        padding: 18px 22px;
        border-radius: 10px;
        background: #263f5c;
        color: #fff;
    }

    .report-total > div:first-child {
        display: inline-block;
        width: 24%;
        vertical-align: middle;
    }

    .report-total .prestataire-label {
        color: #b9c9da;
    }

    .report-total h3 {
        color: #fff;
        font-size: 18px;
    }

    .report-total-amounts {
        display: inline-block;
        width: 74%;
        vertical-align: middle;
    }

    .report-total-amounts div {
        display: inline-block;
        width: 32%;
        vertical-align: top;
    }

    .report-total-amounts span {
        color: #c4d2e0;
        font-size: 11px;
    }

    .report-total-amounts strong {
        font-size: 16px;
    }

    .factures-recues-empty {
        padding: 24px;
        border: 1px dashed #cbd5e0;
        border-radius: 10px;
        background: #f8fafc;
        color: #718096;
        text-align: center;
    }

</style>
