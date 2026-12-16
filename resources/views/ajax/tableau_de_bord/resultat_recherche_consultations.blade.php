@php
    $total_brut = 0;
    $total_part_sog = 0;
@endphp
<style>
    .page-consultations .card-shell {
        overflow: hidden;
        border: 1px solid #dfe7e5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 36px rgba(32, 58, 54, 0.08);
    }

    .consultations-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 24px;
        background: #203439;
        color: #fff;
    }

    .consultations-heading__title {
        display: flex;
        align-items: center;
        gap: 13px;
        margin: 0;
        color: #fff;
        font-size: 1.15rem;
        font-weight: 750;
    }

    .consultations-heading__icon {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        background: rgba(255,255,255,.1);
        color: #b7d7cd;
        font-size: 1.25rem;
    }

    .consultations-heading__subtitle {
        margin: 4px 0 0 55px;
        color: #c1d0cd;
        font-size: 0.82rem;
    }

    .consultations-heading__tag {
        padding: 8px 12px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        color: #e5eeeb;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .consultations-table-wrap {
        overflow-x: auto;
        padding: 8px 20px 0;
    }

    .page-consultations #tableau {
        min-width: 760px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .page-consultations #tableau thead th {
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

    .page-consultations #tableau tbody td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf1ef;
        color: #30413f;
        vertical-align: middle;
    }

    .page-consultations #tableau tbody tr:hover td {
        background: #f8fbf9;
    }

    .consultation-patient,
    .consultation-bon,
    .consultation-date,
    .consultation-society {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .consultation-matricule {
        align-self: flex-start;
        padding: 4px 8px;
        border-radius: 6px;
        background: #e9f1ee;
        color: #3e7065;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .consultation-patient__name {
        color: #263b39;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .consultation-care {
        color: #566a66;
        font-size: 0.82rem;
        font-weight: 650;
    }

    .consultation-bon__number {
        color: #284f4b;
        font-size: 0.9rem;
        font-weight: 800;
        letter-spacing: 0.03em;
    }

    .consultation-date__value {
        color: #465b57;
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .consultation-amount {
        color: #6d7d79;
        font-size: 0.76rem;
    }

    .consultation-amount strong {
        color: #334844;
        font-weight: 700;
    }

    .consultation-amount--share strong {
        color: #3d806b;
    }

    .consultation-society {
        flex-direction: row;
        align-items: center;
        color: #465b57;
        font-size: 0.84rem;
        font-weight: 650;
    }

    .consultation-society i {
        color: #879994;
        font-size: 1.1rem;
    }

    .consultations-totals {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 18px 20px;
        background: #f7f9f8;
    }

    .consultations-total {
        min-width: 210px;
        padding: 12px 16px;
        border: 1px solid #e0e8e4;
        border-radius: 11px;
        background: #fff;
    }

    .consultations-total__label {
        display: block;
        margin-bottom: 4px;
        color: #758580;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .consultations-total__value {
        color: #2a403b;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .consultations-total--share {
        border-color: #d7e8df;
        background: #f5faf7;
    }

    .consultations-total--share .consultations-total__value {
        color: #34745f;
    }

    .page-consultations .dataTables_wrapper,
    .page-consultations .dt-container {
        padding: 16px 20px;
    }

    .page-consultations .dataTables_filter input,
    .page-consultations .dt-search input,
    .page-consultations .dataTables_length select,
    .page-consultations .dt-length select {
        min-height: 38px;
        border: 1px solid #dce5e1 !important;
        border-radius: 8px !important;
        background: #fff;
        box-shadow: none !important;
    }

    .page-consultations .dataTables_paginate .paginate_button,
    .page-consultations .dt-paging-button {
        border-radius: 7px !important;
    }

    @media (max-width: 600px) {
        .consultations-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .consultations-heading__subtitle {
            margin-left: 0;
        }

        .consultations-totals {
            flex-direction: column;
        }

        .consultations-total {
            width: 100%;
        }
    }
</style>
<style>
    .clinical-results--consultations {
        --cr-accent: #32745f;
        --cr-soft: #eaf3ef;
        overflow: hidden;
        border: 1px solid #dce7e2;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(32,58,52,.07);
    }
    .clinical-results--consultations:hover { box-shadow: 0 12px 30px rgba(32,58,52,.09); }

    .clinical-results--consultations .consultations-heading {
        min-height: 104px;
        padding: 21px 24px;
        border-bottom: 1px solid #e4ece8;
        background: var(--cr-soft);
        color: #233a3b;
    }

    .clinical-results--consultations .consultations-heading__title {
        color: #233a3b;
        font-size: 1.08rem;
    }

    .clinical-results--consultations .consultations-heading__icon {
        border-radius: 10px;
        background: #d6e8df;
        color: var(--cr-accent);
    }

    .clinical-results--consultations .consultations-heading__subtitle {
        margin-left: 55px;
        color: #70817c;
        font-size: .79rem;
    }

    .clinical-results--consultations .consultations-heading__tag {
        border: 1px solid rgba(35,58,59,.12);
        border-radius: 8px;
        background: rgba(255,255,255,.72);
        color: var(--cr-accent);
    }

    .clinical-results--consultations .consultations-table-wrap {
        padding: 0 12px 12px;
    }

    .clinical-results--consultations #tableau {
        min-width: 820px;
        --bs-table-bg: transparent;
        --bs-table-striped-bg: #f8faf9;
        --bs-table-hover-bg: #f3f8f5;
    }

    .clinical-results--consultations #tableau thead th {
        padding: 13px 12px;
        border-bottom: 1px solid #dce7e2;
        background: #f4f7f6;
        color: #627570;
        font-size: .68rem;
        letter-spacing: .075em;
    }

    .clinical-results--consultations #tableau tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf1ef;
        color: #394d49;
        font-size: .82rem;
    }

    .clinical-results--consultations #tableau tbody tr:hover td {
        background: #f8fbf9;
    }

    .clinical-results--consultations .consultation-matricule {
        border-radius: 5px;
        background: #eaf2ee;
        color: #36705d;
    }

    .clinical-results--consultations .consultation-patient__name,
    .clinical-results--consultations .consultation-bon__number {
        color: #2f4541;
    }

    .clinical-results--consultations .consultation-care,
    .clinical-results--consultations .consultation-date__value {
        color: #627570;
    }

    .clinical-results--consultations .consultations-totals {
        padding: 14px;
        background: #f5f8f6;
    }

    .clinical-results--consultations .consultations-total {
        min-width: 200px;
        border-radius: 8px;
        box-shadow: none;
    }

    .clinical-results--consultations .dataTables_wrapper,
    .clinical-results--consultations .dt-container {
        padding: 14px 16px;
        color: #71817c;
        font-size: .78rem;
    }

    .clinical-results--consultations .dataTables_filter input,
    .clinical-results--consultations .dt-search input,
    .clinical-results--consultations .dataTables_length select,
    .clinical-results--consultations .dt-length select {
        min-height: 35px;
        border: 1px solid #dce6e1 !important;
        border-radius: 7px !important;
        background: #fff;
        box-shadow: none !important;
    }

    @media (max-width: 600px) {
        .clinical-results--consultations .consultations-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 17px;
        }

        .clinical-results--consultations .consultations-heading__subtitle {
            margin-left: 0;
        }

        .clinical-results--consultations .consultations-table-wrap {
            padding-right: 8px;
            padding-left: 8px;
        }
    }
</style>
<div class="page-consultations clinical-results clinical-results--consultations">
    <div class="card-shell">
        <header class="consultations-heading">
            <div>
                <h2 class="consultations-heading__title">
                    <span class="consultations-heading__icon"><i class="ti ti-stethoscope"></i></span>
                    Registre des consultations
                </h2>
                <p class="consultations-heading__subtitle">Dossiers médicaux, dates et répartition des montants</p>
            </div>
            <span class="consultations-heading__tag"><i class="ti ti-activity me-1"></i> {{count($donnees)}} consultation(s)</span>
        </header>
        <div class="consultations-table-wrap">
            <table id="tableau" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Assuré</th>
                        <th>Spécialité & numéro de bon</th>
                        <th>Date & montants (F.CFA)</th>
                        <th>Société</th>
                    </tr>
                </thead>
                <tbody style="font-size: 10pt;">
                    @foreach($donnees as $value)
                        @php $decoup_date = explode(' ', $value->datebon); @endphp
                        <tr>
                            <td>
                                <div class="consultation-patient">
                                    <span class="consultation-matricule">{{$value->matricule}}</span>
                                    <span class="consultation-patient__name">{{$value->nomassure}}</span>
                                </div>
                            </td>
                            <td>
                                <div class="consultation-bon">
                                    <span class="consultation-care">{{$value->libgaran}}</span>
                                    <span class="consultation-bon__number">N° {{$value->numbon}}</span>
                                </div>
                            </td>
                            <td>
                                <div class="consultation-date">
                                    <span class="consultation-date__value"><i class="ti ti-calendar-event me-1"></i>{{date_fr($decoup_date[0])}} à {{$decoup_date[1]}}</span>
                                    <span class="consultation-amount">Montant <strong>{{number_format($value->montant, 0, ',', '.')}} F.CFA</strong></span>
                                    <span class="consultation-amount consultation-amount--share">Part SOGEMAD <strong>{{number_format($value->partsog, 0, ',', '.')}} F.CFA</strong></span>
                                </div>
                            </td>
                            <td>
                                <div class="consultation-society">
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
                            <div class="consultations-totals">
                                <div class="consultations-total">
                                    <span class="consultations-total__label">Total brut</span>
                                    <span class="consultations-total__value">{{number_format($total_brut, 0, ',', '.')}} F.CFA</span>
                                </div>
                                <div class="consultations-total consultations-total--share">
                                    <span class="consultations-total__label">Part SOGEMAD</span>
                                    <span class="consultations-total__value">{{number_format($total_part_sog, 0, ',', '.')}} F.CFA</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<!--*** End Patch-->

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
