@php
    $total_brut = 0;
    $total_part_sog = 0;
@endphp
<style>
    .page-hm-sd-op .card-shell {
        overflow: hidden;
        border: 1px solid #dfe7e5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 36px rgba(32, 58, 54, 0.08);
    }

    .hm-sd-op-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 24px;
        background: #203439;
        color: #fff;
    }

    .hm-sd-op-heading__title {
        display: flex;
        align-items: center;
        gap: 13px;
        margin: 0;
        color: #fff;
        font-size: 1.15rem;
        font-weight: 750;
    }

    .hm-sd-op-heading__icon {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        background: rgba(255,255,255,.1);
        color: #b7d7cd;
        font-size: 1.25rem;
    }

    .hm-sd-op-heading__subtitle {
        margin: 4px 0 0 55px;
        color: #c1d0cd;
        font-size: 0.82rem;
    }

    .hm-sd-op-heading__tag {
        padding: 8px 12px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        color: #e5eeeb;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .hm-sd-op-table-wrap {
        overflow-x: auto;
        padding: 8px 20px 0;
    }

    .page-hm-sd-op #tableau {
        min-width: 760px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .page-hm-sd-op #tableau thead th {
        padding: 15px 14px;
        border-bottom: 1px solid #dfe7e5;
        background: #f5f8f6;
        color: #647773;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .page-hm-sd-op #tableau tbody td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf1ef;
        color: #30413f;
        vertical-align: middle;
    }

    .page-hm-sd-op #tableau tbody tr:hover td {
        background: #f8fbf9;
    }

    .hm-sd-op-patient,
    .hm-sd-op-details {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .hm-sd-op-matricule {
        align-self: flex-start;
        padding: 4px 8px;
        border-radius: 6px;
        background: #e9f1ee;
        color: #3e7065;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .hm-sd-op-patient__name,
    .hm-sd-op-bon {
        color: #263b39;
        font-size: 0.9rem;
        font-weight: 750;
    }

    .hm-sd-op-date {
        color: #465b57;
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .hm-sd-op-amount {
        color: #6d7d79;
        font-size: 0.76rem;
    }

    .hm-sd-op-amount strong {
        color: #334844;
        font-weight: 700;
    }

    .hm-sd-op-amount--share strong {
        color: #3d806b;
    }

    .hm-sd-op-society {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #465b57;
        font-size: 0.84rem;
        font-weight: 650;
    }

    .hm-sd-op-society i {
        color: #879994;
        font-size: 1.1rem;
    }

    .hm-sd-op-totals {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 18px 20px;
        background: #f7f9f8;
    }

    .hm-sd-op-total {
        min-width: 210px;
        padding: 12px 16px;
        border: 1px solid #e0e8e4;
        border-radius: 11px;
        background: #fff;
    }

    .hm-sd-op-total__label {
        display: block;
        margin-bottom: 4px;
        color: #758580;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .hm-sd-op-total__value {
        color: #2a403b;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .hm-sd-op-total--share {
        border-color: #d7e8df;
        background: #f5faf7;
    }

    .hm-sd-op-total--share .hm-sd-op-total__value {
        color: #34745f;
    }

    .page-hm-sd-op .dataTables_wrapper,
    .page-hm-sd-op .dt-container {
        padding: 16px 20px;
    }

    .page-hm-sd-op .dataTables_filter input,
    .page-hm-sd-op .dt-search input,
    .page-hm-sd-op .dataTables_length select,
    .page-hm-sd-op .dt-length select {
        min-height: 38px;
        border: 1px solid #dce5e1 !important;
        border-radius: 8px !important;
        background: #fff;
        box-shadow: none !important;
    }

    @media (max-width: 600px) {
        .hm-sd-op-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .hm-sd-op-heading__subtitle {
            margin-left: 0;
        }

        .hm-sd-op-totals {
            flex-direction: column;
        }

        .hm-sd-op-total {
            width: 100%;
        }
    }
</style>
<div class="page-hm-sd-op">
    <div class="card-shell">
        <header class="hm-sd-op-heading">
            <div>
                <h2 class="hm-sd-op-heading__title">
                    <span class="hm-sd-op-heading__icon"><i class="ti ti-heartbeat"></i></span>
                    Hospitalisation, maternité et soins
                </h2>
                <p class="hm-sd-op-heading__subtitle">Bons de prise en charge et répartition des montants</p>
            </div>
            <span class="hm-sd-op-heading__tag"><i class="ti ti-report-medical me-1"></i> Suivi des prestations</span>
        </header>
        <div class="hm-sd-op-table-wrap">
            <table id="tableau" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Assuré</th>
                        <th>Numéro de bon</th>
                        <th>Date & montants (F.CFA)</th>
                        <th>Société</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees as $value)
                        <tr>
                            <td>
                                <div class="hm-sd-op-patient">
                                    <span class="hm-sd-op-matricule">{{$value->matricule}}</span>
                                    <span class="hm-sd-op-patient__name">{{$value->nomassure}}</span>
                                </div>
                            </td>
                            <td><span class="hm-sd-op-bon">N° {{$value->numbon}}</span></td>
                            <td>
                                <div class="hm-sd-op-details">
                                    <span class="hm-sd-op-date"><i class="ti ti-calendar-event me-1"></i>{{date_fr($value->datebon)}}</span>
                                    <span class="hm-sd-op-amount">Montant <strong>{{number_format($value->montant, 0, ',', '.')}} F.CFA</strong></span>
                                    <span class="hm-sd-op-amount hm-sd-op-amount--share">Part SOGEMAD <strong>{{number_format($value->partsog, 0, ',', '.')}} F.CFA</strong></span>
                                </div>
                            </td>
                            <td>
                                <div class="hm-sd-op-society">
                                    <i class="ti ti-building-community"></i>
                                    <span>{{$value->nomcli}}</span>
                                </div>
                            </td>
                        </tr>
                        @php
                            $total_brut = $total_brut + $value->montant;
                            $total_part_sog = $total_part_sog + $value->partsog;
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">
                            <div class="hm-sd-op-totals">
                                <div class="hm-sd-op-total">
                                    <span class="hm-sd-op-total__label">Total brut</span>
                                    <span class="hm-sd-op-total__value">{{number_format($total_brut, 0, ',', '.')}} F.CFA</span>
                                </div>
                                <div class="hm-sd-op-total hm-sd-op-total--share">
                                    <span class="hm-sd-op-total__label">Part SOGEMAD</span>
                                    <span class="hm-sd-op-total__value">{{number_format($total_part_sog, 0, ',', '.')}} F.CFA</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
