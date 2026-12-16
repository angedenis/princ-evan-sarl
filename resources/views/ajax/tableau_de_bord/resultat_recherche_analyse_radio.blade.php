@php
    $total_brut = 0;
    $total_part_sog = 0;
@endphp
<style>
    .page-analyse-radio .card-shell {
        overflow: hidden;
        border: 1px solid #dfe7e5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 36px rgba(32, 58, 54, 0.08);
    }

    .analyse-radio-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 24px;
        background: #203439;
        color: #fff;
    }

    .analyse-radio-heading__title {
        display: flex;
        align-items: center;
        gap: 13px;
        margin: 0;
        color: #fff;
        font-size: 1.15rem;
        font-weight: 750;
    }

    .analyse-radio-heading__icon {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        background: rgba(255,255,255,.1);
        color: #b7d7cd;
        font-size: 1.25rem;
    }

    .analyse-radio-heading__subtitle {
        margin: 4px 0 0 55px;
        color: #c1d0cd;
        font-size: 0.82rem;
    }

    .analyse-radio-heading__tag {
        padding: 8px 12px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        color: #e5eeeb;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .analyse-radio-table-wrap {
        overflow-x: auto;
        padding: 8px 20px 0;
    }

    .page-analyse-radio #tableau {
        min-width: 760px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .page-analyse-radio #tableau thead th {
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

    .page-analyse-radio #tableau tbody td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf1ef;
        color: #30413f;
        vertical-align: middle;
    }

    .page-analyse-radio #tableau tbody tr:hover td {
        background: #f8fbf9;
    }

    .analyse-radio-patient,
    .analyse-radio-bon,
    .analyse-radio-date {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .analyse-radio-matricule {
        align-self: flex-start;
        padding: 4px 8px;
        border-radius: 6px;
        background: #e9f1ee;
        color: #3e7065;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .analyse-radio-patient__name {
        color: #263b39;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .analyse-radio-bon__number {
        color: #284f4b;
        font-size: 0.9rem;
        font-weight: 800;
        letter-spacing: 0.03em;
    }

    .analyse-radio-date__value {
        color: #465b57;
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .analyse-radio-amount {
        color: #6d7d79;
        font-size: 0.76rem;
    }

    .analyse-radio-amount strong {
        color: #334844;
        font-weight: 700;
    }

    .analyse-radio-amount--share strong {
        color: #3d806b;
    }

    .analyse-radio-society {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #465b57;
        font-size: 0.84rem;
        font-weight: 650;
    }

    .analyse-radio-society i {
        color: #879994;
        font-size: 1.1rem;
    }

    .analyse-radio-totals {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 18px 20px;
        background: #f7f9f8;
    }

    .analyse-radio-total {
        min-width: 210px;
        padding: 12px 16px;
        border: 1px solid #e0e8e4;
        border-radius: 11px;
        background: #fff;
    }

    .analyse-radio-total__label {
        display: block;
        margin-bottom: 4px;
        color: #758580;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .analyse-radio-total__value {
        color: #2a403b;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .analyse-radio-total--share {
        border-color: #d7e8df;
        background: #f5faf7;
    }

    .analyse-radio-total--share .analyse-radio-total__value {
        color: #34745f;
    }

    .page-analyse-radio .dataTables_wrapper,
    .page-analyse-radio .dt-container {
        padding: 16px 20px;
    }

    .page-analyse-radio .dataTables_filter input,
    .page-analyse-radio .dt-search input,
    .page-analyse-radio .dataTables_length select,
    .page-analyse-radio .dt-length select {
        min-height: 38px;
        border: 1px solid #dce5e1 !important;
        border-radius: 8px !important;
        background: #fff;
        box-shadow: none !important;
    }

    .page-analyse-radio .dataTables_paginate .paginate_button,
    .page-analyse-radio .dt-paging-button {
        border-radius: 7px !important;
    }

    @media (max-width: 600px) {
        .analyse-radio-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .analyse-radio-heading__subtitle {
            margin-left: 0;
        }

        .analyse-radio-totals {
            flex-direction: column;
        }

        .analyse-radio-total {
            width: 100%;
        }
    }
</style>
<div class="page-analyse-radio">
    <div class="card-shell">
        <header class="analyse-radio-heading">
            <div>
                <h2 class="analyse-radio-heading__title">
                    <span class="analyse-radio-heading__icon"><i class="ti ti-microscope"></i></span>
                    Historique des analyses et imageries
                </h2>
                <p class="analyse-radio-heading__subtitle">Examens réalisés, dates et répartition des montants</p>
            </div>
            <span class="analyse-radio-heading__tag"><i class="ti ti-flask-2 me-1"></i> Suivi des examens</span>
        </header>
        <div class="analyse-radio-table-wrap">
            <table id="tableau" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Assuré</th>
                        <th>Numéro de bon</th>
                        <th>Date & montants (F.CFA)</th>
                        <th>Société</th>
                    </tr>
                </thead>
                <tbody style="font-size: 10pt;">
                    @foreach($donnees as $value)
                        <tr>
                            <td>
                                <div class="analyse-radio-patient">
                                    <span class="analyse-radio-matricule">{{$value->matricule}}</span>
                                    <span class="analyse-radio-patient__name">{{$value->nomassure}}</span>
                                </div>
                            </td>
                            <td>
                                <div class="analyse-radio-bon">
                                    <span class="analyse-radio-bon__number">N° {{$value->numbon}}</span>
                                </div>
                            </td>
                            <td>
                                <div class="analyse-radio-date">
                                    <span class="analyse-radio-date__value"><i class="ti ti-calendar-event me-1"></i>{{date_fr($value->datebon)}}</span>
                                    <span class="analyse-radio-amount">Montant <strong>{{number_format($value->montant, 0, ',', '.')}} F.CFA</strong></span>
                                    <span class="analyse-radio-amount analyse-radio-amount--share">Part SOGEMAD <strong>{{number_format($value->partsog, 0, ',', '.')}} F.CFA</strong></span>
                                </div>
                            </td>
                            <td>
                                <div class="analyse-radio-society">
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
                                <div class="analyse-radio-totals">
                                    <div class="analyse-radio-total">
                                        <span class="analyse-radio-total__label">Total brut</span>
                                        <span class="analyse-radio-total__value">{{number_format($total_brut, 0, ',', '.')}} F.CFA</span>
                                    </div>
                                    <div class="analyse-radio-total analyse-radio-total--share">
                                        <span class="analyse-radio-total__label">Part SOGEMAD</span>
                                        <span class="analyse-radio-total__value">{{number_format($total_part_sog, 0, ',', '.')}} F.CFA</span>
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
