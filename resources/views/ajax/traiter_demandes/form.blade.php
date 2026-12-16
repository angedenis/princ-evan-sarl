@php
use App\Models\All_model;
$all_model = new All_model();
$pendingHospitalisations = (int) ($nombre_autres_prischar ?? 0);
$pendingAnalyses = (int) ($nombre_examens ?? 0);
$pendingDental = (int) ($nombre_soins_dentaires ?? 0);
$pendingTotal = $pendingHospitalisations + $pendingAnalyses + $pendingDental;
$hospitalisationPercent = $pendingTotal > 0 ? round(($pendingHospitalisations / $pendingTotal) * 100, 2) : 0;
$analysesPercent = $pendingTotal > 0 ? round(($pendingAnalyses / $pendingTotal) * 100, 2) : 0;
@endphp
<style>
    .request-processing-page {
        --request-red: #d71920;
        --request-red-dark: #a90f16;
        --request-ink: #20232a;
        --request-muted: #727985;
        --request-line: #e5e7eb;
        --request-surface: #ffffff;
        color: var(--request-ink);
    }

    .request-processing-page .request-page-header {
        display: flex;
        flex-direction: column;
        gap: 13px;
        margin-bottom: 22px;
    }

    .request-processing-page .request-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #87909c;
        font-size: 0.75rem;
        font-weight: 650;
    }

    .request-processing-page .request-breadcrumb a {
        color: #606976;
        text-decoration: none;
    }

    .request-processing-page .request-breadcrumb a:hover {
        color: var(--request-red);
    }

    .request-processing-page .request-page-titlebar {
        display: flex;
        min-height: 88px;
        align-items: center;
        gap: 15px;
        padding: 16px 20px;
        border: 1px solid var(--request-line);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(25, 28, 34, 0.045);
    }

    .request-processing-page .request-page-title-icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        place-items: center;
        border-radius: 15px;
        background: var(--request-ink);
        color: #ffffff;
        font-size: 1.35rem;
    }

    .request-processing-page .request-page-title-copy {
        min-width: 0;
        flex: 1 1 auto;
    }

    .request-processing-page .request-page-kicker {
        margin: 0 0 3px;
        color: var(--request-red);
        font-size: 0.64rem;
        font-weight: 850;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .request-processing-page .request-page-title {
        margin: 0;
        color: var(--request-ink);
        font-size: 1.18rem;
        font-weight: 850;
        line-height: 1.25;
    }

    .request-processing-page .request-page-status {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 8px;
        padding: 8px 11px;
        border: 1px solid #e6e8ec;
        border-radius: 999px;
        background: #f7f8fa;
        color: #59616d;
        font-size: 0.7rem;
        font-weight: 750;
    }

    .request-processing-page .request-page-status i {
        color: var(--request-red);
        font-size: 0.95rem;
    }

    .request-processing-page .request-processing-layout {
        display: grid;
        grid-template-columns: minmax(220px, 250px) minmax(0, 1fr);
        align-items: start;
        gap: 18px;
    }

    .request-processing-page .request-category-panel {
        position: sticky;
        top: 18px;
        min-width: 0;
        padding: 17px 13px 13px;
        border: 1px solid var(--request-line);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(25, 28, 34, 0.045);
    }

    .request-processing-page .request-category-heading {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 0 3px 14px;
        padding: 0 8px 14px;
        border-bottom: 1px solid #eceef1;
    }

    .request-processing-page .request-category-heading span {
        color: var(--request-red);
        font-size: 0.62rem;
        font-weight: 850;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .request-processing-page .request-category-heading strong {
        color: var(--request-ink);
        font-size: 0.95rem;
        font-weight: 850;
    }

    .request-processing-page .request-category-heading small {
        color: var(--request-muted);
        font-size: 0.72rem;
        line-height: 1.45;
    }

    .request-processing-page .request-category-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin: 0;
        padding: 0;
        border: 0;
        list-style: none;
    }

    .request-processing-page .request-category-list .nav-item {
        min-width: 0;
    }

    .request-processing-page .request-category-list .nav-link {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 60px;
        align-items: center;
        gap: 10px;
        padding: 10px 11px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: #f6f7f9;
        color: #555d68;
        font-size: 0.7rem;
        font-weight: 750;
        line-height: 1.3;
        text-align: left;
        transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
    }

    .request-processing-page .request-category-list .nav-link > i {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border-radius: 9px;
        background: #ffffff;
        color: #737c88;
        font-size: 1.05rem;
    }

    .request-processing-page .request-category-list .nav-link strong {
        min-width: 0;
        flex: 1 1 auto;
        font-weight: inherit;
        overflow-wrap: anywhere;
    }

    .request-processing-page .request-category-list .nav-link:hover {
        border-color: #e7c2c4;
        background: #fff7f7;
        color: var(--request-red-dark);
    }

    .request-processing-page .request-category-list .nav-link.active {
        border-color: var(--request-ink);
        background: var(--request-ink);
        color: #ffffff !important;
        box-shadow: 0 7px 16px rgba(32, 35, 42, 0.15);
    }

    .request-processing-page .request-category-list .nav-link.active > i {
        background: var(--request-red);
        color: #ffffff;
    }

    .request-processing-page .request-category-list .badge {
        display: inline-flex;
        min-width: 26px;
        height: 26px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        margin-left: auto !important;
        padding: 0 7px !important;
        border: 0;
        border-radius: 8px !important;
        font-size: 0.67rem;
        font-weight: 850;
    }

    .request-processing-page .request-results-panel {
        min-width: 0;
        border: 1px solid var(--request-line);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(25, 28, 34, 0.045);
    }

    .request-processing-page .request-results-heading {
        display: flex;
        min-height: 80px;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 15px 20px;
        border-bottom: 1px solid #eceef1;
        border-radius: 15px 15px 0 0;
        background: linear-gradient(110deg, #ffffff 0%, #fbfbfc 100%);
    }

    .request-processing-page .request-results-heading__copy {
        min-width: 0;
    }

    .request-processing-page .request-results-eyebrow {
        display: block;
        margin-bottom: 5px;
        color: var(--request-red);
        font-size: 0.61rem;
        font-weight: 850;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .request-processing-page .custom-legende-tabulation {
        display: flex;
        min-height: 0;
        align-items: center;
        gap: 8px;
        color: #414750;
        font-size: 0.8rem;
        font-weight: 750;
        line-height: 1.45;
    }

    .request-processing-page .custom-legende-icon {
        flex: 0 0 auto;
        margin: 0 2px 0 0;
        color: var(--request-red);
        font-size: 1.05rem !important;
        animation: none;
    }

    .request-processing-page .request-results-status {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid #f0c5c7;
        border-radius: 8px;
        background: #fff6f6;
        color: var(--request-red-dark);
        font-size: 0.66rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .request-processing-page .request-results-status i {
        font-size: 0.9rem;
    }

    .request-processing-page .request-category-panel {
        position: static;
        padding: 18px;
    }

    .request-processing-page .request-processing-layout {
        grid-template-columns: minmax(340px, 360px) minmax(0, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    .request-processing-page .request-priority-panel {
        margin-top: 20px;
        padding: 18px;
        border: 1px solid var(--request-line);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(25, 28, 34, 0.045);
    }

    .request-processing-page .request-priority-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 14px;
    }

    .request-processing-page .request-priority-heading__copy {
        min-width: 0;
    }

    .request-processing-page .request-priority-heading h2 {
        margin: 0;
        color: var(--request-ink);
        font-size: 0.95rem;
        font-weight: 850;
    }

    .request-processing-page .request-priority-heading p {
        margin: 4px 0 0;
        color: var(--request-muted);
        font-size: 0.72rem;
    }

    .request-processing-page .request-priority-count {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #f0c5c7;
        border-radius: 999px;
        background: #fff6f6;
        color: var(--request-red-dark);
        font-size: 0.68rem;
        font-weight: 800;
    }

    .request-processing-page .request-priority-list {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .request-processing-page .request-priority-item {
        display: flex;
        min-width: 0;
        min-height: 126px;
        flex-direction: column;
        justify-content: space-between;
        gap: 13px;
        padding: 14px;
        border: 1px solid #e8ebef;
        border-radius: 12px;
        background: linear-gradient(145deg, #ffffff, #fafbfc);
    }

    .request-processing-page .request-priority-item__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
    }

    .request-processing-page .request-priority-category {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #5d6878;
        font-size: 0.66rem;
        font-weight: 750;
    }

    .request-processing-page .request-priority-age {
        flex: 0 0 auto;
        color: var(--request-red-dark);
        font-size: 0.64rem;
        font-weight: 800;
    }

    .request-processing-page .request-priority-patient {
        display: block;
        overflow: hidden;
        color: var(--request-ink);
        font-size: 0.78rem;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .request-processing-page .request-priority-details {
        display: block;
        margin-top: 3px;
        color: var(--request-muted);
        font-size: 0.67rem;
    }

    .request-processing-page .request-priority-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .request-processing-page .request-priority-number {
        color: #465268;
        font-size: 0.68rem;
        font-weight: 800;
    }

    .request-processing-page .request-priority-action {
        display: inline-flex;
        min-height: 31px;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 5px 9px;
        border: 0;
        border-radius: 7px;
        background: var(--request-ink);
        color: #ffffff;
        font-size: 0.66rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .request-processing-page .request-priority-action:hover {
        background: var(--request-red-dark);
        color: #ffffff;
    }

    .request-processing-page .request-priority-state {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #6b7280;
        font-size: 0.65rem;
        font-weight: 750;
        text-align: right;
    }

    .request-processing-page .request-priority-empty {
        display: flex;
        min-height: 92px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px dashed #dfe4ea;
        border-radius: 11px;
        background: #fafbfc;
        color: var(--request-muted);
        font-size: 0.76rem;
        text-align: center;
    }

    .request-processing-page .request-priority-empty i {
        color: #159466;
        font-size: 1.15rem;
    }

    .request-processing-page .request-category-panel,
    .request-processing-page .request-results-panel {
        display: flex;
        height: 300px;
        flex-direction: column;
        overflow: hidden;
    }

    .request-processing-page .request-category-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin: 0 0 13px;
        padding: 0 0 11px;
    }

    .request-processing-page .request-category-heading-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 4px;
    }

    .request-processing-page .request-category-heading-copy strong {
        font-size: 0.95rem;
    }

    .request-processing-page .request-category-summary {
        display: grid;
        width: 100%;
        flex: 1 1 auto;
        grid-template-columns: 112px minmax(0, 1fr);
        align-items: center;
        gap: 12px;
    }

    .request-processing-page .request-category-donut {
        position: relative;
        display: grid;
        width: 108px;
        height: 108px;
        place-items: center;
        border-radius: 50%;
        background: conic-gradient(
            #1680f8 0 var(--hospitalisation-end),
            #12b981 var(--hospitalisation-end) var(--analyses-end),
            #7044f5 var(--analyses-end) 100%
        );
    }

    .request-processing-page .request-category-donut.is-empty {
        background: #e7ebf0;
    }

    .request-processing-page .request-category-donut__center {
        display: flex;
        width: 70px;
        height: 70px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(20, 38, 64, 0.08);
    }

    .request-processing-page .request-category-donut__center strong {
        color: #172f57;
        font-size: 1.35rem;
        font-weight: 850;
        line-height: 1.1;
    }

    .request-processing-page .request-category-donut__center span {
        margin-top: 3px;
        color: #738096;
        font-size: 0.61rem;
        font-weight: 700;
    }

    .request-processing-page .request-category-list {
        gap: 5px;
        overflow: visible;
    }

    .request-processing-page .request-category-list .nav-item {
        min-width: 0;
    }

    .request-processing-page .request-category-list .nav-link {
        min-height: 38px;
        gap: 8px;
        padding: 6px 8px;
        border-color: transparent;
        border-radius: 8px;
        background: transparent;
        color: #35445a;
        font-size: 0.72rem;
        white-space: nowrap;
    }

    .request-processing-page .request-category-list .nav-link strong {
        overflow: hidden;
        overflow-wrap: normal;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .request-processing-page .request-category-list .nav-link:hover,
    .request-processing-page .request-category-list .nav-link.active {
        transform: none;
        border-color: #e2eaf5;
        background: #f3f7fd;
        color: #172f57 !important;
        box-shadow: none;
    }

    .request-processing-page .request-category-dot {
        width: 9px;
        height: 9px;
        flex: 0 0 9px;
        border-radius: 50%;
        background: var(--category-color);
    }

    .request-processing-page .request-category-list .request-category-count {
        flex: 0 0 auto;
        color: #1d3154;
        font-size: 0.72rem;
        font-weight: 850;
    }

    .request-processing-page .request-results-heading {
        flex: 0 0 auto;
        min-height: 52px;
        padding: 11px 16px;
        border-bottom: 0;
        background: linear-gradient(110deg, #0b2448, #103d78);
    }

    .request-processing-page .request-results-heading__copy {
        display: flex;
        align-items: center;
        min-height: 28px;
    }

    .request-processing-page .request-results-eyebrow {
        margin: 0;
        color: #ffffff;
        font-size: 0.78rem;
        letter-spacing: 0.04em;
    }

    .request-processing-page .request-results-status,
    .request-processing-page .custom-legende-tabulation {
        display: none;
    }

    .request-processing-page .custom-table-container {
        display: flex;
        min-height: 0;
        flex: 1 1 auto;
        flex-direction: column;
        padding: 8px 10px;
        overflow: auto;
    }

    .request-processing-page .custom-table-container .tab-pane.active.show {
        min-height: 0;
        flex: 1 1 auto;
    }

    .request-processing-page .dataTables_length,
    .request-processing-page .dataTables_info,
    .request-processing-page .maternity-heading,
    .request-processing-page .analysis-radios-heading,
    .request-processing-page .dental-heading,
    .request-processing-page .maternity-table tfoot,
    .request-processing-page .analysis-radio-table tfoot,
    .request-processing-page .dental-table tfoot {
        display: none !important;
    }

    .request-processing-page .dataTables_wrapper {
        display: flex;
        min-height: 0;
        flex-direction: column;
    }

    .request-processing-page .dataTables_wrapper .dataTables_paginate {
        padding-top: 5px;
        text-align: right;
    }

    .request-processing-page .dataTables_filter {
        padding: 0 2px 8px;
        text-align: right;
    }

    .request-processing-page .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #647184;
        font-size: 0.7rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .request-processing-page .dataTables_filter input {
        width: min(230px, 42vw);
        min-height: 34px;
        margin: 0 !important;
        padding: 6px 10px;
        border: 1px solid #dfe5ec;
        border-radius: 8px;
        background: #ffffff;
        color: #20232a;
        font-size: 0.74rem;
        outline: none;
    }

    .request-processing-page .dataTables_filter input:focus {
        border-color: #5284c4;
        box-shadow: 0 0 0 3px rgba(37, 99, 178, 0.1);
    }

    .request-processing-page .dataTables_wrapper .dataTables_paginate:empty {
        display: none;
    }

    .request-processing-page .custom-table-container .maternity-view,
    .request-processing-page .custom-table-container .analysis-radios-view,
    .request-processing-page .custom-table-container .dental-view {
        min-height: 0;
    }

    .request-processing-page .custom-table-container .maternity-table-wrap,
    .request-processing-page .custom-table-container .analysis-radios-table-wrap,
    .request-processing-page .custom-table-container .dental-table-wrap {
        border: 0;
        overflow: visible;
    }

    .request-processing-page .custom-table-container .custom-table {
        min-width: 760px;
    }

    .request-processing-page .custom-table-container .custom-table th,
    .request-processing-page .custom-table-container .custom-table td {
        padding: 8px 9px;
    }

    .request-processing-page .custom-table-container .custom-btn {
        min-height: 30px;
        padding: 5px 8px;
        font-size: 0.66rem;
    }

    .request-processing-page .custom-table-container .custom-badge-matricule {
        margin-bottom: 2px;
        padding: 3px 6px;
        font-size: 0.63rem;
    }

    .request-processing-page .custom-legende-tabulation {
        color: #ffffff;
        font-size: 0.84rem;
    }

    .request-processing-page .custom-legende-icon {
        color: #d7e6ff;
    }

    .request-processing-page .request-results-status {
        border-color: rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.11);
        color: #ffffff;
    }

    .request-processing-page .custom-table-container {
        width: 100%;
        margin: 0;
        padding: 12px;
        overflow-x: auto;
        overflow-y: visible;
        background: var(--request-surface);
    }

    .request-processing-page .custom-table-container .tab-pane {
        min-width: 0;
    }

    .request-processing-page .request-tab-loader {
        min-height: 280px;
        padding: 18px 4px 8px;
    }

    .request-processing-page .request-tab-loader__heading {
        display: flex;
        align-items: center;
        gap: 14px;
        max-width: 620px;
        margin: 0 auto 18px;
        padding: 14px 18px;
        border-left: 3px solid var(--request-red);
        border-radius: 9px;
        background: #f5f6f8;
    }

    .request-processing-page .request-tab-loader__signal {
        display: flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        gap: 3px;
        border-radius: 10px;
        background: var(--request-ink);
    }

    .request-processing-page .request-tab-loader__signal span {
        width: 3px;
        height: 9px;
        border-radius: 3px;
        background: #ffffff;
        animation: request-tab-signal 0.75s ease-in-out infinite alternate;
    }

    .request-processing-page .request-tab-loader__signal span:nth-child(2) {
        height: 17px;
        animation-delay: 0.12s;
    }

    .request-processing-page .request-tab-loader__signal span:nth-child(3) {
        height: 25px;
        animation-delay: 0.24s;
    }

    .request-processing-page .request-tab-loader__signal span:nth-child(4) {
        height: 13px;
        animation-delay: 0.36s;
    }

    .request-processing-page .request-tab-loader__copy {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .request-processing-page .request-tab-loader__copy strong {
        color: var(--request-ink);
        font-size: 0.88rem;
        font-weight: 800;
    }

    .request-processing-page .request-tab-loader__copy span {
        color: var(--request-muted);
        font-size: 0.78rem;
    }

    .request-processing-page .request-tab-loader__eyebrow {
        color: var(--request-red);
        font-size: 0.62rem !important;
        font-weight: 850;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .request-processing-page .request-tab-loader__rows {
        display: grid;
        max-width: 980px;
        gap: 8px;
        margin: 0 auto;
    }

    .request-processing-page .request-tab-loader__row {
        display: grid;
        min-width: 720px;
        grid-template-columns: minmax(140px, 1.3fr) repeat(4, minmax(75px, 1fr));
        align-items: center;
        gap: 16px;
        padding: 13px 15px;
        border: 1px solid #eceef1;
        border-radius: 9px;
        background: #ffffff;
    }

    .request-processing-page .request-tab-loader__cell {
        position: relative;
        height: 9px;
        overflow: hidden;
        border-radius: 99px;
        background: #eef0f3;
    }

    .request-processing-page .request-tab-loader__cell:first-child {
        width: 78%;
    }

    .request-processing-page .request-tab-loader__cell::after {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.95), transparent);
        content: "";
        transform: translateX(-100%);
        animation: request-tab-shimmer 1.4s ease-in-out infinite;
    }

    .request-processing-page .request-tab-loader__row:nth-child(2) .request-tab-loader__cell::after {
        animation-delay: 0.15s;
    }

    .request-processing-page .request-tab-loader__row:nth-child(3) .request-tab-loader__cell::after {
        animation-delay: 0.3s;
    }

    .request-processing-page .request-tab-loader__row:nth-child(4) .request-tab-loader__cell::after {
        animation-delay: 0.45s;
    }

    @keyframes request-tab-signal {
        to { transform: scaleY(0.55); opacity: 0.6; }
    }

    @keyframes request-tab-shimmer {
        to { transform: translateX(100%); }
    }

    @media (prefers-reduced-motion: reduce) {
        .request-processing-page .request-tab-loader__signal span,
        .request-processing-page .request-tab-loader__cell::after {
            animation: none;
        }
    }

    .request-processing-page .custom-table {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 10px;
        background: #ffffff;
        font-size: 0.78rem;
        box-shadow: none;
    }

    .request-processing-page .custom-table thead tr {
        background: var(--request-ink);
        color: #ffffff;
        font-size: 0.7rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .request-processing-page .custom-table th,
    .request-processing-page .custom-table td {
        padding: 12px 11px;
        border-bottom: 1px solid #ececef;
        color: #454b55;
        font-size: 0.75rem;
        text-align: left;
        vertical-align: middle;
    }

    .request-processing-page .custom-table th {
        color: #ffffff;
        font-weight: 750;
        white-space: nowrap;
    }

    .request-processing-page .custom-table tbody tr {
        transition: background-color 0.14s ease;
    }

    .request-processing-page .custom-table tbody tr:hover {
        background: #fff7f7;
    }

    .request-processing-page .custom-table tfoot tr {
        background: #f4f5f7;
        font-weight: 750;
    }

    .request-processing-page .custom-table tfoot th {
        color: #4a505a;
        text-transform: none;
    }

    .request-processing-page .custom-btn {
        min-width: 112px;
        margin-bottom: 3px;
        padding: 7px 10px;
        border-radius: 8px !important;
        font-size: 0.69rem;
        font-weight: 700;
        line-height: 1.35;
        white-space: normal;
        box-shadow: none;
        animation: none;
        transition: transform 0.14s ease, box-shadow 0.14s ease;
    }

    .request-processing-page .custom-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(25, 28, 34, 0.12);
    }

    .request-processing-page .custom-badge-matricule {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        margin-bottom: 5px;
        padding: 5px 8px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: var(--request-red-dark) !important;
        font-size: 0.69rem;
        font-weight: 800;
        overflow-wrap: anywhere;
        box-shadow: none;
        animation: none;
    }

    .request-processing-page .dataTables_wrapper {
        color: var(--request-muted);
        font-size: 0.75rem;
    }

    .request-processing-page .dataTables_wrapper .dataTables_filter input,
    .request-processing-page .dataTables_wrapper .dataTables_length select {
        min-height: 36px;
        margin: 0 4px;
        padding: 6px 9px;
        border: 1px solid #dfe1e5;
        border-radius: 8px;
        background: #ffffff;
        color: var(--request-ink);
    }

    .request-processing-page .dataTables_wrapper .dataTables_filter input:focus,
    .request-processing-page .dataTables_wrapper .dataTables_length select:focus {
        border-color: var(--request-red);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .request-processing-page .dataTables_wrapper .dataTables_paginate .paginate_button {
        margin: 0 2px;
        padding: 5px 9px;
        border: 1px solid transparent !important;
        border-radius: 7px;
        color: #555c67 !important;
    }

    .request-processing-page .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .request-processing-page .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        border-color: var(--request-red) !important;
        background: var(--request-red) !important;
        color: #ffffff !important;
    }

    .request-processing-page .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: #f0c5c7 !important;
        background: #fff2f2 !important;
        color: var(--request-red-dark) !important;
    }

    @media (max-width: 991.98px) {
        .request-processing-page .request-processing-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .request-processing-page .request-priority-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .request-processing-page .request-category-panel {
            position: static;
            padding: 16px;
        }

        .request-processing-page .request-category-panel,
        .request-processing-page .request-results-panel {
            height: auto;
        }

        .request-processing-page .request-category-list {
            flex-direction: column;
            overflow: visible;
            padding-bottom: 0;
        }

        .request-processing-page .request-category-list .nav-item {
            flex: 0 1 auto;
        }
    }

    @media (max-width: 575.98px) {
        .request-processing-page .request-page-titlebar {
            flex-wrap: wrap;
            gap: 11px;
            padding: 14px;
        }

        .request-processing-page .request-page-title-icon {
            width: 44px;
            height: 44px;
            flex-basis: 44px;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .request-processing-page .request-page-title {
            font-size: 1rem;
        }

        .request-processing-page .request-page-status {
            margin-left: auto;
        }

        .request-processing-page .request-results-heading {
            display: flex;
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
            padding: 14px;
        }

        .request-processing-page .request-priority-panel {
            padding: 14px;
        }

        .request-processing-page .request-priority-heading {
            align-items: flex-start;
        }

        .request-processing-page .request-priority-list {
            grid-template-columns: minmax(0, 1fr);
        }

        .request-processing-page .dataTables_filter {
            text-align: left;
        }

        .request-processing-page .dataTables_filter label {
            width: 100%;
            align-items: flex-start;
            flex-direction: column;
        }

        .request-processing-page .dataTables_filter input {
            width: 100%;
        }

        .request-processing-page .custom-table-container {
            padding: 10px;
            overflow: auto;
        }

        .request-processing-page .custom-legende-tabulation {
            align-items: flex-start;
            font-size: 0.75rem;
        }
    }

    @media (max-width: 420px) {
        .request-processing-page .request-category-summary {
            grid-template-columns: minmax(0, 1fr);
            justify-items: center;
        }

        .request-processing-page .request-category-list {
            width: 100%;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y request-processing-page">
    <header class="request-page-header">
        {{-- <div class="request-breadcrumb">
            <a onclick="appelle_page('accueil')" style="cursor: pointer;">Accueil</a>
            <i class="ti ti-chevron-right" aria-hidden="true"></i>
            <span>Gestion des demandes</span>
        </div> --}}
        <div class="request-page-titlebar">
            <span class="request-page-title-icon" aria-hidden="true"><i class="ti ti-clipboard-check"></i></span>
            <div class="request-page-title-copy">
                <p class="request-page-kicker">Gestion des prises en charge</p>
                <h1 class="request-page-title">{{$bandeau}}</h1>
            </div>
            <span class="request-page-status"><i class="ti ti-clock-hour-4" aria-hidden="true"></i> À traiter</span>
        </div>
    </header>
    <div class="request-processing-layout">
        <aside class="request-category-panel" aria-label="Catégories de demandes">
            <div class="request-category-heading">
                <div class="request-category-heading-copy">
                    <strong>Catégories de demandes</strong>
                </div>
            </div>
            <div class="request-category-summary">
                <div class="request-category-donut @if($pendingTotal === 0) is-empty @endif" role="img" aria-label="{{ $pendingTotal }} demandes en attente au total" style="--hospitalisation-end: {{ $hospitalisationPercent }}%; --analyses-end: {{ $hospitalisationPercent + $analysesPercent }}%;">
                    <div class="request-category-donut__center">
                        <strong>{{ $pendingTotal }}</strong>
                        <span>Au total</span>
                    </div>
                </div>
                <ul class="nav nav-tabs request-category-list" role="tablist" aria-label="Filtrer les dernières demandes">
                    <li class="nav-item" role="presentation">
                        <button onclick="affiche_demandes_en_attente('hospit_maternite');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#hospit_maternite" aria-controls="hospit_maternite" aria-selected="true" style="--category-color:#1680f8;">
                            <span class="request-category-dot" aria-hidden="true"></span>
                            <strong>Hospitalisation</strong>
                            <span class="request-category-count">{{ $pendingHospitalisations }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button onclick="affiche_demandes_en_attente('analyses_radios');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#analyses_radios" aria-controls="analyses_radios" aria-selected="false" tabindex="-1" style="--category-color:#12b981;">
                            <span class="request-category-dot" aria-hidden="true"></span>
                            <strong>Analyses &amp; radios</strong>
                            <span class="request-category-count">{{ $pendingAnalyses }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button onclick="affiche_demandes_en_attente('soins_dentaires');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#soins_dentaires" aria-controls="soins_dentaires" aria-selected="false" tabindex="-1" style="--category-color:#7044f5;">
                            <span class="request-category-dot" aria-hidden="true"></span>
                            <strong>Soins dentaires</strong>
                            <span class="request-category-count">{{ $pendingDental }}</span>
                        </button>
                    </li>
                </ul>
            </div>
        </aside>
        <section class="request-results-panel" aria-label="Dernières demandes">
            <div class="request-results-heading">
                <div class="request-results-heading__copy">
                    <span class="request-results-eyebrow">Dernières demandes</span>
                </div>
            </div>
        <div class="custom-table-container tab-content">
        <div class="tab-pane fade active show" id="hospit_maternite" role="tabpanel"></div>
        <div class="tab-pane fade" id="analyses_radios" role="tabpanel">
          <div class="">
            <div class="">
                <table id="tableau_analyse_radio" class="custom-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Prestataire</th>
                            <th>Assuré</th>
                            <th>Société</th>
                            <th>Motif</th>
                            <th>Horodatage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donnees_ana_rad_attente as $value)
                            <tr>
                                <td>
                                    @if($value->login_traitement_en_cours)
                                        <div class="btn-group" id="dropdown-icon-demo">
                                            <button type="button" class="btn btn-dark dropdown-toggle custom-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-user-check ti-xs me-1"></i>
                                                <strong>{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_traitement_en_cours)}}</strong>
                                                <i style="color: orange;" class="ti ti-arrow-badge-right-filled"></i>
                                                <strong>{{$value->numbon}}</strong>
                                            </button>
                                            @if(session()->get('userdata')['user_profil'] == '7')
                                            <ul class="dropdown-menu">
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a onclick="liberer_demande('demandeprischar', 'numdemande', '{{$value->numbon}}');" href="javascript:void(0);" class="dropdown-item d-flex align-items-center">
                                                        <i style="color: red;" class="ti ti-lock-off"></i>
                                                        <strong>Libérer la demande de prise en charge</strong>
                                                    </a>
                                                </li>
                                            </ul>
                                            @endif
                                        </div>
                                    @else
                                        @if($value->login_marquage)
                                            @if(($value->verdict == 0)&&($value->surveillance_examen == 0))<button onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-outline-danger custom-btn"><i class="ti ti-phone-call ti-xs me-1"></i> {{$value->telphone_patient}} | {{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}} : {{$value->numbon}}</button>@endif
                                            @if(($value->verdict == 0)&&($value->surveillance_examen == 1))<button title="{{$value->login_marquage}} : {{$value->obs_marquage}}" onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn btn-warning custom-btn"><i class="ti ti-flag-filled"></i> {{$value->numbon}}</button>@endif
                                            @if($value->verdict != 0)<button title="{{$value->login_marquage}} : {{$value->obs_marquage}}" onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn btn-warning custom-btn"><i class="ti ti-flag-filled"></i> {{$value->numbon}}</button>@endif
                                        @else
                                            @if(($value->verdict == 0)&&($value->surveillance_examen == 0))<button onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-danger custom-btn"><i class="ti ti-phone-call ti-xs me-1"></i> {{$value->telphone_patient}} | {{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}} : {{$value->numbon}}</button>@endif
                                            @if(($value->verdict == 0)&&($value->surveillance_examen == 1))<button onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn btn-success custom-btn"><i class="ti ti-edit-circle ti-xs me-1"></i> {{$value->numbon}}</button>@endif
                                            @if($value->verdict != 0)<button onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn btn-success custom-btn"><i class="ti ti-edit-circle ti-xs me-1"></i> {{$value->numbon}}</button>@endif
                                        @endif
                                    @endif
                                </td>
                                <td>{{$value->nompresta}}</td>
                                <td><span class="custom-badge-matricule">{{$value->matricule}}</span><br> {{$value->nomassure}}</td>
                                <td>{{$value->nomcli}}</td>
                                <td>{{$value->motif}}</td>
                                <td>{{date_fr($value->date)}} {{$value->heure}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th>Prestataire</th>
                            <th>Assuré</th>
                            <th>Société</th>
                            <th>Motif</th>
                            <th>Horodatage</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="soins_dentaires" role="tabpanel"></div>
        <div class="tab-pane fade" id="optique" role="tabpanel"></div>
      </div>
        </section>
    </div>
    <section class="request-priority-panel" aria-labelledby="request-priority-title">
        <div class="request-priority-heading">
            <div class="request-priority-heading__copy">
                <h2 id="request-priority-title">À traiter en priorité</h2>
                <p>Les demandes en attente les plus anciennes parmi les 30 derniers jours.</p>
            </div>
            <span class="request-priority-count">
                <i class="ti ti-alert-circle" aria-hidden="true"></i>
                {{ count($priorityRequests) }} à prioriser
            </span>
        </div>
        @if(count($priorityRequests) > 0)
            <ul class="request-priority-list">
                @foreach($priorityRequests as $priorityRequest)
                    @php
                        $isAnalysisContactStep = $priorityRequest->request_type === 'analyses_radios'
                            && (int) $priorityRequest->verdict === 0
                            && (int) $priorityRequest->surveillance_examen === 0;
                        $isReservedByAnotherUser = !empty($priorityRequest->login_marquage)
                            && $priorityRequest->login_marquage !== (session()->get('userdata')['user_name'] ?? null);
                        $processType = $priorityRequest->request_type === 'analyses_radios'
                            ? 'analyse_radio'
                            : ($priorityRequest->request_type === 'soins_dentaires' ? 'dentaire' : 'hospit_maternite');
                    @endphp
                    <li class="request-priority-item">
                        <div>
                            <div class="request-priority-item__top">
                                <span class="request-priority-category">
                                    <i class="ti {{ $priorityRequest->request_type === 'analyses_radios' ? 'ti-microscope' : ($priorityRequest->request_type === 'soins_dentaires' ? 'ti-dental' : 'ti-building-hospital') }}" aria-hidden="true"></i>
                                    {{ $priorityRequest->category_label }}
                                </span>
                                <span class="request-priority-age">
                                    @if($priorityRequest->waiting_days === 0)
                                        Aujourd'hui
                                    @else
                                        {{ $priorityRequest->waiting_days }} jour{{ $priorityRequest->waiting_days > 1 ? 's' : '' }}
                                    @endif
                                </span>
                            </div>
                            <strong class="request-priority-patient" title="{{ $priorityRequest->nomassure }}">
                                {{ $priorityRequest->nomassure }}
                            </strong>
                            <span class="request-priority-details">
                                {{ $priorityRequest->matricule }} · {{ date_fr($priorityRequest->date) }} {{ $priorityRequest->heure }}
                            </span>
                        </div>
                        <div class="request-priority-footer">
                            <span class="request-priority-number">N° {{ $priorityRequest->numbon }}</span>
                            @if(!empty($priorityRequest->login_traitement_en_cours))
                                <span class="request-priority-state" title="Cette demande est déjà prise en charge">
                                    <i class="ti ti-lock" aria-hidden="true"></i> En cours
                                </span>
                            @elseif($isReservedByAnotherUser && !$isAnalysisContactStep)
                                <span class="request-priority-state" title="Cette demande est réservée par un autre utilisateur">
                                    <i class="ti ti-flag" aria-hidden="true"></i> Réservée
                                </span>
                            @elseif($isAnalysisContactStep)
                                <button
                                    type="button"
                                    class="request-priority-action"
                                    onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{ $priorityRequest->numbon }}', '{{ $priorityRequest->matricule }}', '{{ addslashes($priorityRequest->nomassure) }}');"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvas_universel"
                                    aria-controls="offcanvasEnd"
                                >
                                    <i class="ti ti-phone-call" aria-hidden="true"></i> Contacter
                                </button>
                            @else
                                <button
                                    type="button"
                                    class="request-priority-action"
                                    onclick="traiter_demande('{{ $processType }}', '{{ $priorityRequest->numbon }}');"
                                >
                                    <i class="ti ti-arrow-right" aria-hidden="true"></i> Traiter
                                </button>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="request-priority-empty">
                <i class="ti ti-circle-check" aria-hidden="true"></i>
                Aucune demande récente à prioriser.
            </div>
        @endif
    </section>
</div>
<div id="div_retour" class="col-12"></div>

<script>
    // Spinner Vue.js style pour les tabs
    // function showCustomSpinner() {
    //     document.getElementById('custom-spinner-overlay').style.display = 'flex';
    // }
    // function hideCustomSpinner() {
    //     document.getElementById('custom-spinner-overlay').style.display = 'none';
    // }

    $(document).ready(function() {
        // $('#matricule').focus();
        affiche_demandes_en_attente('hospit_maternite');

        // DataTable init
        $('#tableau_analyse_radio').DataTable({
            language: {
                search: 'Rechercher :',
                searchPlaceholder: 'N° demande, assuré ou prestataire',
                emptyTable: 'Aucune demande en attente',
                zeroRecords: 'Aucune prise en charge trouvée',
                paginate: {
                    previous: 'Précédent',
                    next: 'Suivant'
                }
            },
            pageLength: 3,
            lengthChange: false,
            searching: true,
            info: false,
            ordering: false,
            drawCallback: function() {
                var api = this.api();
                $(api.table().container()).find('.dataTables_paginate').toggle(api.page.info().pages > 1);
            }
        });

        // // Ajout spinner sur les tabs
        // $('.nav-tabs .nav-link').on('click', function(e) {
        //     showCustomSpinner();
        // });

        // // Simulation d'un chargement AJAX (remplacez ceci par votre callback AJAX réel)
        // // Si vous avez déjà un callback AJAX, appelez hideCustomSpinner() dans le success.
        // $(document).ajaxComplete(function() {
        //     hideCustomSpinner();
        // });
        // // Pour les contenus déjà présents, masquer le spinner au chargement initial
        // hideCustomSpinner();
    });
</script>
<div id="custom-spinner-overlay" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
    <div class="custom-spinner-content">
        <div class="custom-vue-spinner"></div>
        <div style="margin-top:18px; font-size: 1.2rem; color:#20232a; font-weight:600; text-align:center;">Chargement des données, veuillez patienter...</div>
    </div>
</div>

<style>
    .custom-vue-spinner {
        border: 6px solid #ececef;
        border-top: 6px solid #d71920;
        border-radius: 50%;
        width: 54px;
        height: 54px;
        animation: spinVue 1s linear infinite;
        margin: auto;
        /* box-shadow: 0 2px 12px rgba(102,16,242,0.10); */
    }
    @keyframes spinVue {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    #custom-spinner-overlay {
        display: flex;
    }
    .custom-spinner-content {
        margin: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.95);
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 28px 36px 24px;
        /* box-shadow: 0 4px 24px rgba(102,16,242,0.10); */
    }
</style>
