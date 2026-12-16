@php
$user = session()->get('userdata');

$excludeLogout =
    ($user['user_profil'] ?? null) == 7
    || ($user['codpresta'] ?? null) == 'S784P'
    || in_array(($user['user_username'] ?? null), ['POUANGOLO', 'PMOUANGOLO']);
@endphp

@if(!$excludeLogout)
<script>
let logoutTimer;

function resetLogoutTimer() {
    clearTimeout(logoutTimer);

    logoutTimer = setTimeout(function () {
        window.location.href = 'deconnexion';
    }, 18000000); // 15 minute
}

['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(function(evt) {
    window.addEventListener(evt, resetLogoutTimer);
});

resetLogoutTimer();
</script>
@endif
<style>
    .dashboard-v2 {
        --dashboard-ink: #17243b;
        --dashboard-muted: #718096;
        --dashboard-blue: #2878f0;
        --dashboard-accent: #d71920;
        --dashboard-accent-soft: #fff1f1;
        --dashboard-border: #e8edf4;
        padding-top: 24px !important;
        background: #f5f7fb;
        color: var(--dashboard-ink);
    }

    .dashboard-v2 .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 190px;
        margin: 0 0 30px;
        padding: 34px 38px;
        overflow: hidden;
        border: 1px solid #f0e2e2;
        border-radius: 22px;
        background:
            radial-gradient(circle at 88% 12%, rgba(215, 25, 32, 0.045), transparent 25%),
            linear-gradient(120deg, #fff 0%, #fffafa 100%);
        box-shadow: 0 10px 28px rgba(35, 48, 65, 0.06);
        color: var(--dashboard-ink);
    }

    .dashboard-v2 .dashboard-welcome::after {
        position: absolute;
        top: -105px;
        right: 12%;
        width: 290px;
        height: 290px;
        border: 1px solid rgba(215, 25, 32, 0.08);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(215, 25, 32, 0.025), 0 0 0 62px rgba(215, 25, 32, 0.015);
        content: "";
        pointer-events: none;
    }

    .dashboard-v2 .dashboard-welcome-copy,
    .dashboard-v2 .dashboard-welcome-meta {
        position: relative;
        z-index: 1;
    }

    .dashboard-v2 .dashboard-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        color: #a90f16;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.13em;
        text-transform: uppercase;
    }

    .dashboard-v2 .dashboard-welcome h1 {
        margin: 0;
        color: #203d50;
        font-size: clamp(1.7rem, 3vw, 2.45rem);
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .dashboard-v2 .dashboard-welcome p {
        max-width: 560px;
        margin: 10px 0 0;
        color: #668093;
        font-size: 0.95rem;
    }

    .dashboard-v2 .dashboard-welcome-meta {
        flex: 0 0 auto;
        display: grid;
        gap: 10px;
    }

    .dashboard-v2 .dashboard-meta-chip {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 42px;
        padding: 0 14px;
        border: 1px solid #ece3e3;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.88);
        color: #405d70;
        font-size: 0.82rem;
        font-weight: 600;
        backdrop-filter: blur(8px);
    }

    .dashboard-v2 .dashboard-meta-chip i { color: #a90f16; }

    .dashboard-v2 .dashboard-requests {
        margin: 0 0 36px;
    }

    .dashboard-v2 .dashboard-requests-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin: 0 0 18px;
    }

    .dashboard-v2 .dashboard-requests-heading h2 {
        margin: 0;
        color: var(--dashboard-ink);
        font-size: 1.25rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .dashboard-v2 .dashboard-requests-heading p {
        margin: 5px 0 0;
        color: var(--dashboard-muted);
        font-size: 0.88rem;
    }

    .dashboard-v2 .dashboard-requests-period {
        color: var(--dashboard-muted);
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .dashboard-v2 .dashboard-request-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .dashboard-v2 .dashboard-request-tab {
        display: flex;
        align-items: center;
        gap: 13px;
        width: 100%;
        min-height: 88px;
        padding: 16px 18px;
        border: 1px solid var(--dashboard-border);
        border-radius: 14px;
        background: #fff;
        color: var(--dashboard-ink);
        text-align: left;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        cursor: pointer;
    }

    .dashboard-v2 .dashboard-request-tab:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(27, 39, 59, 0.07);
    }

    .dashboard-v2 .dashboard-request-tab[aria-selected="true"] {
        border-color: #9dc2ff;
        box-shadow: 0 0 0 3px rgba(40, 120, 240, 0.09);
    }

    .dashboard-v2 .dashboard-request-tab-icon {
        display: grid;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        font-size: 1.15rem;
    }

    .dashboard-v2 .dashboard-request-tab-icon svg {
        width: 21px;
        height: 21px;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
    }

    .dashboard-v2 .dashboard-request-tab[data-status="pending"] .dashboard-request-tab-icon {
        background: #fff4dc;
        color: #b77900;
    }

    .dashboard-v2 .dashboard-request-tab[data-status="approved"] .dashboard-request-tab-icon {
        background: #e8f8ee;
        color: #198754;
    }

    .dashboard-v2 .dashboard-request-tab[data-status="rejected"] .dashboard-request-tab-icon {
        background: #fff0ef;
        color: #d64545;
    }

    .dashboard-v2 .dashboard-request-tab-copy {
        display: grid;
        gap: 3px;
    }

    .dashboard-v2 .dashboard-request-tab-label {
        color: var(--dashboard-muted);
        font-size: 0.8rem;
        font-weight: 600;
    }

    .dashboard-v2 .dashboard-request-tab-count {
        font-size: 1.35rem;
        font-weight: 750;
        line-height: 1.1;
    }

    .dashboard-v2 .dashboard-request-panel {
        overflow: hidden;
        border: 1px solid var(--dashboard-border);
        border-radius: 14px;
        background: #fff;
    }

    .dashboard-v2 .dashboard-request-panel[hidden] { display: none; }

    .dashboard-v2 .dashboard-request-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid var(--dashboard-border);
    }

    .dashboard-v2 .dashboard-request-panel-heading h3 {
        margin: 0;
        color: var(--dashboard-ink);
        font-size: 0.98rem;
        font-weight: 700;
    }

    .dashboard-v2 .dashboard-request-panel-heading span {
        color: var(--dashboard-muted);
        font-size: 0.78rem;
    }

    .dashboard-v2 .dashboard-request-table-wrap { overflow-x: auto; }

    .dashboard-v2 .dashboard-request-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        text-align: left;
    }

    .dashboard-v2 .dashboard-request-table th {
        padding: 12px 20px;
        background: #f9fafc;
        color: #78859a;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.055em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dashboard-v2 .dashboard-request-table td {
        padding: 14px 20px;
        border-top: 1px solid #eef1f5;
        color: #354258;
        font-size: 0.86rem;
        white-space: nowrap;
    }

    .dashboard-v2 .dashboard-request-reference {
        color: var(--dashboard-ink);
        font-weight: 700;
    }

    .dashboard-v2 .dashboard-request-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 0.8rem;
        font-weight: 650;
    }

    .dashboard-v2 .dashboard-request-status::before {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .dashboard-v2 .dashboard-request-status[data-status="pending"] { color: #b77900; }
    .dashboard-v2 .dashboard-request-status[data-status="approved"] { color: #198754; }
    .dashboard-v2 .dashboard-request-status[data-status="rejected"] { color: #d64545; }

    .dashboard-v2 .dashboard-request-empty {
        padding: 30px 20px;
        color: var(--dashboard-muted);
        text-align: center;
        font-size: 0.88rem;
    }

    .dashboard-v2 .dashboard-overview {
        margin: 0 0 30px;
    }

    .dashboard-v2 .dashboard-overview-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .dashboard-v2 .dashboard-overview-heading h2,
    .dashboard-v2 .dashboard-overview-heading p {
        margin: 0;
    }

    .dashboard-v2 .dashboard-overview-heading h2 {
        color: var(--dashboard-ink);
        font-size: 1.15rem;
        font-weight: 750;
    }

    .dashboard-v2 .dashboard-overview-heading p {
        margin-top: 4px;
        color: var(--dashboard-muted);
        font-size: 0.84rem;
    }

    .dashboard-v2 .dashboard-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .dashboard-v2 .dashboard-metric {
        position: relative;
        min-width: 0;
        padding: 17px 18px;
        overflow: hidden;
        border: 1px solid var(--dashboard-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(27, 39, 59, 0.04);
    }

    .dashboard-v2 .dashboard-metric::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--metric-color, #2878f0);
        content: "";
    }

    .dashboard-v2 .dashboard-metric-label {
        display: block;
        color: var(--dashboard-muted);
        font-size: 0.78rem;
        font-weight: 600;
    }

    .dashboard-v2 .dashboard-metric-value {
        display: block;
        margin-top: 8px;
        color: var(--dashboard-ink);
        font-size: clamp(1.35rem, 2vw, 1.8rem);
        font-weight: 750;
        line-height: 1.1;
    }

    .dashboard-v2 .dashboard-activity-chart {
        padding: 20px 22px 16px;
        border: 1px solid var(--dashboard-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(27, 39, 59, 0.04);
    }

    .dashboard-v2 .dashboard-activity-chart-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 12px;
    }

    .dashboard-v2 .dashboard-activity-chart-header h3 {
        margin: 0;
        color: var(--dashboard-ink);
        font-size: 1rem;
        font-weight: 700;
    }

    .dashboard-v2 .dashboard-activity-chart-header p {
        margin: 4px 0 0;
        color: var(--dashboard-muted);
        font-size: 0.82rem;
    }

    .dashboard-v2 .dashboard-chart-period {
        flex: 0 0 auto;
        padding: 6px 10px;
        border: 1px solid #e6eefb;
        border-radius: 999px;
        background: #f4f8ff;
        color: #3768a8;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .dashboard-v2 .dashboard-activity-chart-area {
        position: relative;
        height: 280px;
    }

    .dashboard-v2 .dashboard-chart-error {
        margin: 0;
        padding: 12px;
        border-radius: 8px;
        background: #fff4f2;
        color: #a33a32;
        font-size: 0.84rem;
    }

    .dashboard-v2 .dashboard-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 16px;
    }

    .dashboard-v2 .dashboard-quick-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 14px;
        border: 1px solid #f0d7d8;
        border-radius: 10px;
        background: #fff;
        color: #39424f;
        font-size: 0.82rem;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: border-color 0.18s ease, background-color 0.18s ease, transform 0.18s ease;
    }

    .dashboard-v2 .dashboard-quick-action:hover {
        transform: translateY(-1px);
        border-color: #eaa1a4;
        background: var(--dashboard-accent-soft);
        color: var(--dashboard-accent);
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .dashboard-v2 .dashboard-request-summary,
        .dashboard-v2 .quick-access-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-v2 .dashboard-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-v2 { padding: 8px 12px !important; }
        .dashboard-v2 .dashboard-welcome {
            align-items: flex-start;
            flex-direction: column;
            gap: 18px;
            min-height: 0;
            padding: 26px 22px;
        }
        .dashboard-v2 .dashboard-welcome-meta {
            display: flex;
            flex-wrap: wrap;
        }
        .dashboard-v2 .dashboard-request-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
        .dashboard-v2 .dashboard-request-tab { min-height: 72px; }
        .dashboard-v2 .dashboard-requests-heading { align-items: flex-start; flex-direction: column; }
        .dashboard-v2 .dashboard-request-panel-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 14px 16px;
        }
        .dashboard-v2 .dashboard-activity-chart {
            padding: 16px 14px 12px;
        }
        .dashboard-v2 .dashboard-activity-chart-area {
            height: 240px;
        }
        .dashboard-v2 .dashboard-request-table-wrap { overflow: visible; }
        .dashboard-v2 .dashboard-request-table,
        .dashboard-v2 .dashboard-request-table tbody {
            display: block;
            width: 100%;
        }
        .dashboard-v2 .dashboard-request-table thead { display: none; }
        .dashboard-v2 .dashboard-request-table tr {
            display: block;
            margin: 10px 12px;
            overflow: hidden;
            border: 1px solid var(--dashboard-border);
            border-radius: 10px;
            background: #fff;
        }
        .dashboard-v2 .dashboard-request-table td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            border-top: 1px solid #eef1f5;
            text-align: right;
            white-space: normal;
            overflow-wrap: anywhere;
        }
        .dashboard-v2 .dashboard-request-table td:first-child { border-top: 0; }
        .dashboard-v2 .dashboard-request-table td::before {
            flex: 0 0 38%;
            color: var(--dashboard-muted);
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
        }
        .dashboard-v2 .quick-access-grid { grid-template-columns: 1fr; }
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2.2em;
        margin-top: 2em;
    }
    .dashboard-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(32, 72, 112, 0.13);
        padding: 2.1em 2.2em 1.7em 2.2em;
        transition: box-shadow 0.18s, transform 0.18s;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-height: 220px;
        position: relative;
        overflow: hidden;
    }
    .dashboard-card:hover {
        box-shadow: 0 16px 48px rgba(32, 72, 112, 0.18);
        transform: translateY(-2px) scale(1.01);
    }
    .dashboard-card-title {
        font-size: 1.25em;
        font-weight: 700;
        color: #204870;
        margin-bottom: 0.7em;
        display: flex;
        align-items: center;
        gap: 0.7em;
    }
    .dashboard-card-img {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        margin-right: 0.7em;
    }
    .dashboard-card-content {
        font-size: 1.08em;
        color: #222;
        margin-bottom: 0.5em;
    }
    @media (max-width: 900px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.2em;
        }
        .dashboard-card {
            padding: 1.2em 1.1em 1em 1.1em;
        }
    }
    @media (max-width: 600px) {
        .dashboard-v2 .dashboard-request-summary,
        .dashboard-v2 .dashboard-metrics,
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        .dashboard-v2 .dashboard-overview-heading,
        .dashboard-v2 .dashboard-activity-chart-header {
            align-items: flex-start;
            flex-direction: column;
        }
        .dashboard-v2 .dashboard-quick-action { flex: 1 1 100%; }
    }
</style>
<!-- CSRF Token pour requêtes AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Graphique camembert consultations vs pharmacies du jour -->
@php
    $couleurHO = 'blue';
    $couleurCH = 'blue';
    $couleurMA = 'blue';
    $couleurSI = 'blue';
    $couleurRE = 'blue';
    $couleurMO = 'blue';
    $couleurSD = 'blue';
    $couleurANA = 'blue';
    $couleur_en_att = 'blue';
    $couleurDiv = 'blue';

    $suite_class_HO = 'facebook';
    $suite_class_CH = 'facebook';
    $suite_class_MA = 'facebook';
    $suite_class_SI = 'facebook';
    $suite_class_RE = 'facebook';
    $suite_class_MO = 'facebook';
    $suite_class_SD = 'facebook';
    $suite_class_ANA = 'facebook';

    if($nombre_hospit > 0)
    {
        $couleurHO = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_HO = 'youtube';
    }
    if($nombre_chirurg > 0)
    {
        $couleurCH = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_CH = 'youtube';
    }
    if($nombre_matern > 0)
    {
        $couleurMA = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_MA = 'youtube';
    }
    if($nombre_soin_infir > 0)
    {
        $couleurSI = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_SI = 'youtube';
    }
    if($nombre_reeduc > 0)
    {
        $couleurRE = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_RE = 'youtube';
    }
    if($nombre_mise_obs > 0)
    {
        $couleurMO = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_MO = 'youtube';
    }
    if($nombre_soins_dentaires > 0)
    {
        $couleurSD = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_SD = 'youtube';
    }
    if($nombre_examens > 0)
    {
        $couleurANA = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_ANA = 'youtube';
    }

    if(($nombre_hospit == 0)&&($nombre_chirurg == 0)&&($nombre_matern == 0)&&($nombre_soin_infir == 0)&&($nombre_reeduc == 0)&&($nombre_mise_obs == 0)&&($nombre_soins_dentaires == 0)&&($nombre_examens == 0))
    {
        $couleurDiv = 'blue';
        $suite_class_defaut = 'facebook';
    }else
    {
        $couleurDiv = 'red';
        $suite_class_defaut = 'youtube';
    }

    if(session()->get('userdata')['sans_bon'] == '1')// sans_bon
    {
        $lien_consultation = "consultation_clinique_numerique";
    }else
    {
        $lien_consultation = "consultation_clinique";
    }
@endphp
<x-head />
<style>
    /* STYLE DE BASE DES RUBRIQUE */
    .rubriques_accueil {
        transition: transform 0.1s ease-in-out;
    }

    /* AJOUT D'UN EFFET ZOOM AU SURVOL DE LA SOURIS */
    .rubriques_accueil:hover
    {
        transform: scale(1.1);
    }

    #loader_logo {
        position: fixed;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(22, 27, 35, 0.48);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        z-index: 9999;
    }

    .global-loader-stage {
        display: grid;
        justify-items: center;
        gap: 14px;
    }

    .global-loader-spinner {
        position: relative;
        width: 66px;
        height: 66px;
    }

    .global-loader-spinner::before {
        position: absolute;
        inset: 7px;
        border: 3px solid rgba(255, 255, 255, 0.24);
        border-top-color: #e32a32;
        border-right-color: #f27b80;
        border-radius: 50%;
        content: "";
        animation: global-loader-spin 0.8s linear infinite;
    }

    .global-loader-spinner::after {
        position: absolute;
        top: 0;
        left: 50%;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(215, 25, 32, 0.28);
        content: "";
        transform: translateX(-50%);
    }

    #logo_img {
        display: block;
        width: 128px;
        max-height: 42px;
        object-fit: contain;
    }

    .global-loader-copy {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        text-align: center;
    }

    .global-loader-copy strong {
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .global-loader-copy span {
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.8rem;
    }

    @keyframes global-loader-spin {
        to { transform: rotate(360deg); }
    }

    @keyframes global-loader-appear {
        0% {
            transform: scale(0.94);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    #loader_logo.zoom-in .global-loader-stage {
        animation: global-loader-appear 0.24s ease-out forwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .global-loader-spinner::before {
            animation: none;
        }
    }

    /* STYLES PROFESSIONNELS POUR QUICK CARDS */
    .quick-access-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2em;
        margin-top: 1em;
        padding: 0.5em;
    }
    .quick-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 22px rgba(32, 72, 112, 0.08);
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        border: 1px solid rgba(32, 72, 112, 0.08);
    }
    .quick-card:hover {
        box-shadow: 0 14px 42px rgba(32, 72, 112, 0.16);
        transform: translateY(-6px) scale(1.02);
    }
    .quick-card-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        transition: transform 0.5s, filter 0.3s;
        filter: brightness(0.93) saturate(1.1);
    }
    .quick-card:hover .quick-card-img {
        transform: scale(1.12);
        filter: brightness(1) saturate(1.18);
    }
    .quick-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 160px;
        background: linear-gradient(to bottom, rgba(0,0,0,0.05) 0%, rgba(32, 72, 112, 0.12) 100%);
        opacity: 0.6;
        transition: opacity 0.3s;
    }
    .quick-card:hover .quick-card-overlay {
        opacity: 0.4;
    }
    .quick-card-body {
        padding: 1.5em 1.8em;
        background: linear-gradient(to bottom, #fff 0%, #f9fafb 100%);
    }
    .quick-card-title {
        font-size: 1.15em;
        font-weight: 700;
        color: #204870;
        margin-bottom: 0.4em;
    }
    .quick-card-desc {
        font-size: 0.92em;
        color: #5a6c7d;
        line-height: 1.5;
    }
    .quick-card-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(12px);
        padding: 0.4em 1em;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.9em;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        display: flex;
        align-items: center;
        gap: 0.4em;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>


<body id="body" style="background-image: url('{{ config('app.url') }}public/bg__.jpg'); background-repeat: no-repeat; background-size: cover; background-attachment: fixed;">


<body id="body" style="background-image: url('{{ config('app.url') }}public/bg__.jpg'); background-repeat: no-repeat; background-size: cover; background-attachment: fixed;">

    <div id="loader_logo" role="status" aria-live="polite" aria-busy="true">
        <div class="global-loader-stage">
            <span class="global-loader-spinner" aria-hidden="true"></span>
            <img id="logo_img" src="{{config('app.url')}}public/thm/img/logoweb_blanc.png" alt="PRINC'EVAN">
            <div class="global-loader-copy">
                <strong>Chargement en cours</strong>
                <span>Chargement des données, veuillez patienter.</span>
            </div>
        </div>
    </div>

    @if(session('login_success'))
    <div class="toast-container position-fixed center-0 end-0 p-3" style="z-index: 11000;">
        <div id="login-success-toast" class="toast login-welcome-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="15000" style="width: 390px; max-width: calc(100vw - 32px); border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 18px 45px rgba(117, 29, 35, 0.24);">
            <div class="toast-header border-0" style="min-height: 62px; padding: 12px 16px; background: linear-gradient(118deg, #242831 0%, #3b292d 58%, #751d23 100%); color: #fff;">
                <div style="display: grid; width: 38px; height: 38px; margin-right: 10px; place-items: center; border-radius: 11px; background: #fff;">
                    <img src="{{config('app.url')}}public/logope.png" alt="Princ'Evan SARL" style="width: 32px; height: 32px; object-fit: contain;">
                </div>
                <strong class="me-auto" style="font-size: 0.95rem; letter-spacing: 0.01em;">Connexion réussie</strong>
                <small style="margin-right: 8px; color: rgba(255, 255, 255, 0.72);">À l'instant</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
            <div class="toast-body" style="position: relative; display: flex; gap: 14px; align-items: flex-start; padding: 20px; background: #fff;">
                <div style="display: grid; width: 44px; height: 44px; flex: 0 0 44px; place-items: center; border-radius: 50%; background: #fff1f1; color: #d71920; font-size: 1.15rem;">
                    <i class="fa-solid fa-heart" aria-hidden="true"></i>
                </div>
                <div>
                    <p style="margin: 0 0 7px; color: #203d50; font-size: 1.05rem; font-weight: 800;">Nous sommes heureux de vous retrouver.</p>
                    <p style="margin: 0; color: #668093; font-size: 0.86rem; line-height: 1.55;">Vous êtes maintenant connecté à votre espace professionnel.</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastEl = document.getElementById('login-success-toast');
            if (!toastEl) return;
            if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 15000 });
                toast.show();
            } else {
                toastEl.classList.add('show');
            }
        });
        window.addEventListener('load', function () {
            var toastEl = document.getElementById('login-success-toast');
            if (!toastEl) return;
            if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 15000 });
                toast.show();
            } else {
                toastEl.classList.add('show');
            }
        });
    </script>
    @endif


    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">
            <div class="layout-page">
                <!-- Navbar -->
                <x-navbar />
                <!-- / Navbar -->
                <!-- Menu -->
                <x-menu />
                <!-- / Menu -->
                <!-- Content wrapper -->
                <!-- <div class="container-xxl container-p-y"> -->

                <!-- </div> -->

                <div class="content-wrapper" id="affiche_les_pages">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y dashboard-v2">


                    <br>


                    @if((session()->get('userdata')['user_profil'] == 7)||(session()->get('userdata')['user_profil'] == 12)||(session()->get('userdata')['user_profil'] == 13)||(session()->get('userdata')['user_profil'] == 14))
                    @endif

                    {{-- @if(session()->get('userdata')['user_profil'] == 16)
                    <span style="width: 100%;" class="badge bg-youtube bg-glow">
                        <span style="font-size: 16pt;">
                            NOTE RELATIVE AUX OPTICIENS
                        </span><hr>
                        <span style="font-size: 15pt;">
                            <marquee onmouseover="this.stop();" onmouseout="this.start();">
                                DESORMAIS LE MONTANT TOTAL MENSUEL DES PRISES EN CHARGE D'OPTIQUE EST PLAFONNE A 500.000 F.CFA POUR LES OPTICIENS.
                                POUR PLUS D'INFORMATIONS VEUILLEZ CONTACTER A SOGEMAD.
                            </marquee>
                        </span>
                    </span>
                <br><br>


                    @endif --}}




                    {{-- @if(session()->get('userdata')['codpresta_cheq_dispo'] == session()->get('userdata')['user_codpresta'])
                    <span style="width: 100%; background-color:#a01c1e; color: white; width: 100%; font-weight:bold; font-size: 16pt;" class="badge bg-glow">
                        <span style="font-size: 15pt;">
                            <marquee onmouseover="this.stop();" onmouseout="this.start();">
                                S'IL VOUS PLAIT, INFORMEZ LE RESPONSABLE QUE VOUS DEVEZ PASSER RECUPERER UN REGLEMENT A SOGEMAD, MERCI.
                            </marquee>
                        </span>
                    </span><br>
                    @endif --}}
                    <!-- Modern Dashboard Cards with Professional Images -->
                    @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '3')||(session()->get('userdata')['user_profil'] == '7'))
                    <style>
                        .dashboard-card-pro {
                            background: #fff;
                            border-radius: 20px;
                            box-shadow: 0 6px 30px rgba(32, 72, 112, 0.08);
                            overflow: hidden;
                            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
                            cursor: pointer;
                            position: relative;
                            border: 1px solid rgba(32, 72, 112, 0.06);
                        }
                        .dashboard-card-pro:hover {
                            box-shadow: 0 16px 50px rgba(32, 72, 112, 0.15);
                            transform: translateY(-6px) scale(1.01);
                            border-color: rgba(32, 72, 112, 0.12);
                        }
                        .dashboard-card-pro-img {
                            width: 100%;
                            height: 200px;
                            object-fit: cover;
                            transition: transform 0.5s, filter 0.3s;
                            filter: brightness(0.95) saturate(1.1);
                        }
                        .dashboard-card-pro:hover .dashboard-card-pro-img {
                            transform: scale(1.08);
                            filter: brightness(1) saturate(1.15);
                        }
                        .dashboard-card-pro-overlay {
                            position: absolute;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 200px;
                            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(32, 72, 112, 0.15) 100%);
                            opacity: 0.7;
                            transition: opacity 0.3s;
                        }
                        .dashboard-card-pro:hover .dashboard-card-pro-overlay {
                            opacity: 0.5;
                        }
                        .dashboard-card-pro-body {
                            padding: 1.8em 2em;
                            background: linear-gradient(to bottom, #fff 0%, #fafbfc 100%);
                        }
                        .dashboard-card-pro-title {
                            font-size: 1.35em;
                            font-weight: 700;
                            color: #204870;
                            margin-bottom: 0.6em;
                            letter-spacing: -0.02em;
                        }
                        .dashboard-card-pro-text {
                            font-size: 0.98em;
                            color: #5a6c7d;
                            line-height: 1.6;
                        }
                        .dashboard-card-pro-badge {
                            position: absolute;
                            top: 16px;
                            right: 16px;
                            background: rgba(255, 255, 255, 0.98);
                            backdrop-filter: blur(12px);
                            padding: 0.5em 1.1em;
                            border-radius: 999px;
                            font-weight: 700;
                            font-size: 0.95em;
                            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
                            border: 1px solid rgba(255, 255, 255, 0.3);
                        }
                    </style>


                    @endif

                        <!-- Hour chart  -->
                    <!-- Carte centrale Résumé du jour -->

    @php
        $dashboardUserName = trim(($user['user_first_name'] ?? '') . ' ' . ($user['user_last_name'] ?? ''));
        $dashboardProfile = (int)($user['user_profil'] ?? 0);
        $dashboardPendingCount = (int)($nombre_hospit ?? 0)
            + (int)($nombre_chirurg ?? 0)
            + (int)($nombre_matern ?? 0)
            + (int)($nombre_soin_infir ?? 0)
            + (int)($nombre_reeduc ?? 0)
            + (int)($nombre_mise_obs ?? 0)
            + (int)($nombre_soins_dentaires ?? 0)
            + (int)($nombre_examens ?? 0);
        $dashboardMetrics = [];

        if (in_array($dashboardProfile, [1, 3, 7, 10], true)) {
            $dashboardMetrics = [
                ['label' => 'Prises en charge', 'value' => (int)($nombre_bons_jour ?? 0), 'color' => '#2878f0'],
                ['label' => 'Analyses et radios', 'value' => (int)($nombre_analyses_jour ?? 0), 'color' => '#8b5cf6'],
                ['label' => 'Consultations', 'value' => (int)($nombre_consultations ?? 0), 'color' => '#198754'],
                ['label' => 'Services pharmacie', 'value' => (int)($nombre_pharmacies ?? 0), 'color' => '#e58a00'],
            ];
            $dashboardMetricsPeriod = 'Activité du jour';
        } elseif (in_array($dashboardProfile, [12, 13, 14], true)) {
            $dashboardMetrics = [
                ['label' => 'Demandes en attente', 'value' => (int)($dashboardRequests['pending']['count'] ?? 0), 'color' => '#e58a00'],
                ['label' => 'Demandes validées', 'value' => (int)($dashboardRequests['approved']['count'] ?? 0), 'color' => '#198754'],
                ['label' => 'Demandes refusées', 'value' => (int)($dashboardRequests['rejected']['count'] ?? 0), 'color' => '#d64545'],
                ['label' => 'Bons traités', 'value' => (int)($dashboardTreatedBons['count'] ?? 0), 'color' => '#2878f0'],
            ];
            $dashboardMetricsPeriod = 'Activité des 30 derniers jours';
        }

    @endphp
    {{-- <section class="dashboard-welcome" aria-labelledby="dashboardWelcomeTitle">
        <div class="dashboard-welcome-copy">
            <span class="dashboard-eyebrow"><i class="ti ti-layout-dashboard" aria-hidden="true"></i> Espace de travail</span>
            <h1 id="dashboardWelcomeTitle">Bonjour{{ $dashboardUserName !== '' ? ', ' . $dashboardUserName : '' }}</h1>
            <p>Retrouvez vos outils et vos activités essentielles depuis votre tableau de bord.</p>
        </div>
        <div class="dashboard-welcome-meta">
            <div class="dashboard-meta-chip">
                <i class="ti ti-calendar" aria-hidden="true"></i>
                <span>{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
            </div>
            @if(in_array((int)($user['user_profil'] ?? 0), [1, 3, 7, 10], true))
            <div class="dashboard-meta-chip">
                <i class="ti ti-inbox" aria-hidden="true"></i>
                <span>{{ number_format($dashboardPendingCount, 0, ',', ' ') }} demande(s) à traiter</span>
            </div>
            @endif
        </div>
    </section> --}}

    @if(count($dashboardMetrics) === 4)
    <section class="dashboard-overview" aria-labelledby="dashboardOverviewTitle">
        <div class="dashboard-overview-heading">
            <div>
                <h2 id="dashboardOverviewTitle">Vue d’ensemble</h2>
                <p>{{ $dashboardMetricsPeriod }}</p>
            </div>
        </div>

        <div class="dashboard-metrics">
            @foreach($dashboardMetrics as $metric)
            <article class="dashboard-metric" style="--metric-color: {{ $metric['color'] }};">
                <span class="dashboard-metric-label">{{ $metric['label'] }}</span>
                <strong class="dashboard-metric-value">{{ number_format($metric['value'], 0, ',', ' ') }}</strong>
            </article>
            @endforeach
        </div>

        @if(!empty($dashboardActivityHistory['datasets']))
        <div class="dashboard-activity-chart">
            <div class="dashboard-activity-chart-header">
                <div>
                    <h3>Évolution de l’activité</h3>
                    <p>Volumes quotidiens sur les cinq derniers jours</p>
                </div>
                <span class="dashboard-chart-period">5 derniers jours</span>
            </div>
            <div class="dashboard-activity-chart-area">
                <canvas id="dashboardActivityChart" role="img" aria-label="Évolution quotidienne des activités sur cinq jours"></canvas>
            </div>
            <p class="dashboard-chart-error" id="dashboardActivityChartError" role="alert" hidden>
                Le graphique n’a pas pu être chargé.
            </p>
        </div>
        <script>
            (function () {
                var canvas = document.getElementById('dashboardActivityChart');
                var errorMessage = document.getElementById('dashboardActivityChartError');

                if (!canvas) return;

                if (typeof Chart === 'undefined') {
                    errorMessage.hidden = false;
                    return;
                }

                var chartDatasets = @json($dashboardActivityHistory['datasets']);
                chartDatasets.forEach(function (dataset) {
                    dataset.fill = false;
                    dataset.lineTension = 0.35;
                    dataset.pointRadius = 3;
                    dataset.pointHoverRadius = 5;
                    dataset.borderWidth = 2;
                });

                new Chart(canvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: @json($dashboardActivityHistory['labels']),
                        datasets: chartDatasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            position: 'top',
                            align: 'start',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                fontColor: '#66758b',
                                padding: 18
                            }
                        },
                        tooltips: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function (tooltipItem, data) {
                                    var label = data.datasets[tooltipItem.datasetIndex].label || '';
                                    var value = Number(tooltipItem.yLabel || 0).toLocaleString('fr-FR');
                                    return label ? label + ' : ' + value : value;
                                }
                            }
                        },
                        hover: { mode: 'nearest', intersect: false },
                        scales: {
                            xAxes: [{
                                gridLines: { display: false, drawBorder: false },
                                ticks: { fontColor: '#7b8798', maxRotation: 0 }
                            }],
                            yAxes: [{
                                gridLines: { color: '#edf1f6', drawBorder: false },
                                ticks: {
                                    beginAtZero: true,
                                    precision: 0,
                                    fontColor: '#7b8798',
                                    callback: function (value) {
                                        return Number(value).toLocaleString('fr-FR');
                                    }
                                }
                            }]
                        }
                    }
                });
            })();
        </script>
        @endif
    </section>
    @endif

    @if(in_array((int)($user['user_profil'] ?? 0), [1, 3, 7, 10, 12, 13, 14], true))
    @php $dashboardIsProvider = in_array((int)($user['user_profil'] ?? 0), [12, 13, 14], true); @endphp
    @php
        $dashboardRequestStatuses = [
            'pending' => ['label' => 'En attente', 'heading' => 'Demandes en attente'],
            'approved' => ['label' => 'Validées', 'heading' => 'Demandes validées'],
            'rejected' => ['label' => 'Refusées', 'heading' => 'Demandes refusées'],
        ];
    @endphp
    <section class="dashboard-requests" aria-labelledby="dashboardRequestsTitle">
        <div class="dashboard-requests-heading">
            <div>
                <h2 id="dashboardRequestsTitle">{{ $dashboardIsProvider ? 'Activités récentes de votre établissement et actions rapides' : 'Activités récentes et actions rapides' }}</h2>
                <p>{{ $dashboardIsProvider ? 'Demandes reçues et bons traités récemment.' : 'Demandes récentes classées par statut.' }}</p>
            </div>
            <span class="dashboard-requests-period">30 derniers jours</span>
        </div>

        <div class="dashboard-request-summary" role="tablist" aria-label="Filtrer les demandes par statut">
            @foreach($dashboardRequestStatuses as $statusKey => $statusInfo)
            <button
                type="button"
                class="dashboard-request-tab"
                id="dashboard-request-tab-{{ $statusKey }}"
                role="tab"
                aria-controls="dashboard-request-panel-{{ $statusKey }}"
                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                data-status="{{ $statusKey }}"
            >
                <span class="dashboard-request-tab-icon" aria-hidden="true">
                    @if($statusKey === 'pending')
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"></circle><path d="M12 7v5l3 2"></path></svg>
                    @elseif($statusKey === 'approved')
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"></circle><path d="m8.5 12 2.3 2.3 4.8-5"></path></svg>
                    @else
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"></circle><path d="m9 9 6 6m0-6-6 6"></path></svg>
                    @endif
                </span>
                <span class="dashboard-request-tab-copy">
                    <span class="dashboard-request-tab-label">{{ $statusInfo['label'] }}</span>
                    <span class="dashboard-request-tab-count">{{ number_format($dashboardRequests[$statusKey]['count'] ?? 0, 0, ',', ' ') }}</span>
                </span>
            </button>
            @endforeach
        </div>

        @foreach($dashboardRequestStatuses as $statusKey => $statusInfo)
        <div
            class="dashboard-request-panel"
            id="dashboard-request-panel-{{ $statusKey }}"
            role="tabpanel"
            aria-labelledby="dashboard-request-tab-{{ $statusKey }}"
            data-status="{{ $statusKey }}"
            {{ $loop->first ? '' : 'hidden' }}
        >
            <div class="dashboard-request-panel-heading">
                <h3>{{ $statusInfo['heading'] }}</h3>
                <span>5 demandes maximum</span>
            </div>
            @if(!empty($dashboardRequests[$statusKey]['requests']) && count($dashboardRequests[$statusKey]['requests']) > 0)
            <div class="dashboard-request-table-wrap">
                <table class="dashboard-request-table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Type de demande</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dashboardRequests[$statusKey]['requests'] as $requestItem)
                        <tr>
                            <td class="dashboard-request-reference" data-label="Référence">{{ $requestItem->reference }}</td>
                            <td data-label="Type de demande">{{ ucfirst(str_replace('_', ' ', $requestItem->nature ?: 'Prise en charge')) }}</td>
                            <td data-label="Date">{{ !empty($requestItem->date_demande) ? \Carbon\Carbon::parse($requestItem->date_demande)->locale('fr')->isoFormat('D MMM YYYY') : '—' }}</td>
                            <td data-label="Statut"><span class="dashboard-request-status" data-status="{{ $statusKey }}">{{ $statusInfo['label'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="dashboard-request-empty">Aucune demande {{ strtolower($statusInfo['label']) }} sur cette période.</div>
            @endif
        </div>
        @endforeach

        @if($dashboardIsProvider)
        <div class="dashboard-request-panel" style="margin-top: 16px;">
            <div class="dashboard-request-panel-heading">
                <h3>Bons traités récemment</h3>
                <span>{{ $dashboardTreatedBons['count'] ?? 0 }} bon(s) · 30 derniers jours</span>
            </div>
            @if(!empty($dashboardTreatedBons['items']) && count($dashboardTreatedBons['items']) > 0)
            <div class="dashboard-request-table-wrap">
                <table class="dashboard-request-table">
                    <thead>
                        <tr>
                            <th>Numéro du bon</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dashboardTreatedBons['items'] as $treatedBon)
                        <tr>
                            <td class="dashboard-request-reference" data-label="Numéro du bon">{{ $treatedBon->reference }}</td>
                            <td data-label="Type">{{ $treatedBon->type_bon }}</td>
                            <td data-label="Date">{{ !empty($treatedBon->date_bon) ? \Carbon\Carbon::parse($treatedBon->date_bon)->locale('fr')->isoFormat('D MMM YYYY') : '—' }}</td>
                            <td data-label="Montant">{{ number_format((float)($treatedBon->montant ?? 0), 0, ',', ' ') }} F CFA</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="dashboard-request-empty">Aucun bon traité sur les 30 derniers jours.</div>
            @endif
        </div>
        @endif

        <div class="dashboard-quick-actions" aria-label="Actions rapides">
            <button type="button" class="dashboard-quick-action" onclick="document.getElementById('dashboard-request-tab-pending').click(); document.getElementById('dashboard-request-panel-pending').scrollIntoView({ behavior: 'smooth', block: 'center' });">
                <i class="ti ti-hourglass" aria-hidden="true"></i>
                <span>Demandes en attente</span>
            </button>
            @if(in_array($dashboardProfile, [1, 3, 7, 10], true))
            <button type="button" class="dashboard-quick-action" onclick="appelle_page('traiter_demandes');">
                <i class="ti ti-inbox" aria-hidden="true"></i>
                <span>Traiter les demandes</span>
            </button>
            <button type="button" class="dashboard-quick-action" onclick="graphes_et_stats();">
                <i class="ti ti-chart-bar" aria-hidden="true"></i>
                <span>Graphiques détaillés</span>
            </button>
            @endif
        </div>
    </section>
    <script>
        document.addEventListener('click', function (event) {
            const tab = event.target.closest('.dashboard-request-tab');
            if (!tab) return;

            const dashboard = tab.closest('.dashboard-requests');
            if (!dashboard) return;

            dashboard.querySelectorAll('.dashboard-request-tab').forEach(function (item) {
                item.setAttribute('aria-selected', item === tab ? 'true' : 'false');
            });
            dashboard.querySelectorAll('.dashboard-request-panel').forEach(function (panel) {
                panel.hidden = panel.dataset.status !== tab.dataset.status;
            });
        });
    </script>
    @endif




                    <!-- Hour chart End  -->
                </div>
                    <!-- / Content -->
                    <!-- Footer -->
                    <x-footer />
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>
        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->
    <div class="buy-now">
        <span class="badge rounded-pill bg-dark btn-buy-now" id="span_rafraichissement"></span>
    </div>
    <div id="div_retour" class="col-12"></div>
    <input type="hidden" id="action_form_parametre_archivage" value="{{('form_parametre_archivage')}}">

    <!-- Bouton flottant: Recherche assuré par matricule -->
    <!--<button id="btn_fab_infos_assure" type="button" class="btn btn-danger" style="position: fixed; bottom: 24px; right: 24px; z-index: 11000; border-radius:25px; width: 250px; height: 56px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <i class="ti ti-robot" style="font-size: 20px;"></i> <span style="font-size: 16px;">Assistant Sogemad</span>
    </button>-->



    @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '7'))
    <div id="zone-flottante" class="active" style="display:none;">
        <div id="toggle-zone" style="cursor: pointer; text-align: right;">
            <span id="toggle-btn" style="font-size: 18px;">⨉</span>
        </div>
        <div id="zone-contenu" style="margin-top: 10px;">
            <span style="font-weight: bold; font-size: 13pt;">Consommation mensuelle C.H.C</span><br>
            <button onclick="graphes_et_stats();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn btn-{{$class}} waves-effect waves-light">
                <span style="font-weight: bold; font-size: 16pt;">{{ number_format($conso_mensuelle, 0, '\\,', '\\.') }} FCFA</span>
            </button>
        </div>
    </div>
    @endif

    <style>
        /* Chat-style compact modal bottom-right */
        #modal_infos_assure .modal-dialog {
            position: fixed;
            bottom: 90px; /* above FAB */
            right: 24px;
            margin: 0;
            width: 360px;
            max-width: 90vw;
            transform: none !important; /* disable bootstrap centering */
            z-index: 12000; /* above page content */
        }
        #modal_infos_assure { z-index: 11990; }
        #modal_infos_assure .modal-content {
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        }
        /* Chat UI */
        .chat-shell { display: flex; flex-direction: column; height: 60vh; max-height: 70vh; }
        .chat-header { border-bottom: 1px solid #eee; }
        .chat-shell .modal-body { flex: 1 1 auto; overflow: hidden; }
        .chat-avatar { width: 28px; height: 28px; border-radius: 50%; background: #0d6efd; color: #fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; }
        .chat-title { font-weight: 700; }
        .chat-subtitle { font-size: 12px; color: #6c757d; }
        .chat-thread { padding: 12px; overflow: auto; height: 100%; background: #f8f9fa; -webkit-overflow-scrolling: touch; }
        .msg { max-width: 92%; padding: 8px 12px; margin: 8px 0; border-radius: 10px; line-height: 1.35; font-size: 13px; }
        .msg.user { background: #d1e7dd; color: #0f5132; margin-left: auto; border-bottom-right-radius: 4px; }
        .msg.assistant { background: #ffffff; color: #212529; border: 1px solid #dee2e6; margin-right: auto; border-bottom-left-radius: 4px; }
        .chat-composer { border-top: 1px solid #eee; position: sticky; bottom: 0; background: #fff; }
        #modal_infos_assure .card { margin-bottom: 8px; }
        #zone_resultat_infos_assure { max-height: 55vh; overflow: auto; }
        /* Ensure backdrop doesn't cover the chat modal */
        .modal-backdrop.show { display: none; }
        #zone-flottante {
            position: fixed;
            bottom: 25%;
            right: 20px;
            background-color: #5d6267;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(153, 153, 153, 0.5);
            z-index: 9999;
            font-family: Arial, sans-serif;
            width: 300px;
            max-height: auto;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        #zone-flottante.reduit {
            width: 100px;
            height: 60px;
            padding: 10px;
        }

        #zone-flottante.reduit #zone-contenu {
            display: none;
        }

        #toggle-zone span {
            color: #fff;
        }
    </style>

    <x-modal />
    <x-js />
    <!-- SOGEMAD Chat (dashboard only) -->
    <style>
        /* Floating button for dashboard */
        #sogemad-btn-dash {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg,#0d6efd,#6610f2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            z-index: 2000;
            cursor: pointer;
            border: none;
        }
        #sogemad-btn-dash:hover {
            transform: scale(1.1);
        }
        #sogemad-btn-dash.hidden {
            opacity: 0;
            visibility: hidden;
        }
        #sogemad-btn-dash .ti-robot { font-size: 20px; }

        /* Dashboard offcanvas styling */
        #sogemad-offcanvas-dash {
            width: 420px;
        }
        #sogemad-offcanvas-dash .offcanvas-header {
            background: #0d6efd;
            color: #fff;
            border: none;
        }
        #sogemad-offcanvas-dash .offcanvas-title {
            font-weight: 600;
            display: flex;
            align-items: center;
            color:#fff;
            gap: 8px;
        }
        #sogemad-offcanvas-dash .btn-close {
            filter: brightness(0) invert(1);
        }
        #sogemad-iframe-dash {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }
        @media (max-width: 576px) {
            #sogemad-offcanvas-dash {
                width: 100%;
            }
        }
    </style>
    <style>
.sogemad-robot-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: linear-gradient(135deg,#0d6efd,#6610f2);
  box-shadow: 0 6px 18px rgba(0,0,0,0.18);
  position: relative;
  animation: sogemad-robot-glow 1.8s infinite alternate;
}
.sogemad-robot-icon i {
  color: #fff;
  font-size: 2em;
}
@keyframes sogemad-robot-glow {
  0% { box-shadow: 0 6px 18px rgba(0,0,0,0.18), 0 0 0 0 #6610f2; }
  100% { box-shadow: 0 6px 18px rgba(0,0,0,0.18), 0 0 16px 8px #6610f2; }
}
</style>
    {{-- <button id="sogemad-btn-dash" class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sogemad-offcanvas-dash" aria-controls="sogemad-offcanvas-dash" title="Assistant SOGEMAD">
        <span class="sogemad-robot-icon"><i class="ti ti-robot"></i></span>

    </button> --}}

    <!-- Offcanvas SOGEMAD Chat -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="sogemad-offcanvas-dash" aria-labelledby="sogemad-offcanvas-label">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="sogemad-offcanvas-label">
                <i class="ti ti-robot"></i> SOGEMAD AI — Chat
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
        </div>
        <div class="offcanvas-body p-0">
            <iframe id="sogemad-iframe-dash" src="public/sogemad_chat.php" title="SOGEMAD Chat"></iframe>
        </div>
    </div>

    <script>
        // Gérer l'affichage/masquage du bouton SOGEMAD quand l'offcanvas s'ouvre/ferme
        document.addEventListener('DOMContentLoaded', function() {
            const sogemadOffcanvas = document.getElementById('sogemad-offcanvas-dash');
            const sogemadBtn = document.getElementById('sogemad-btn-dash');

            if (sogemadOffcanvas && sogemadBtn) {
                sogemadOffcanvas.addEventListener('show.bs.offcanvas', function() {
                    sogemadBtn.classList.add('hidden');
                });

                sogemadOffcanvas.addEventListener('hidden.bs.offcanvas', function() {
                    sogemadBtn.classList.remove('hidden');
                });
            }
        });
    </script>

@if(strcasecmp((string) (session()->get('userdata')['user_name'] ?? ''), (string) config('services.webpush.recipient_login', 'ML')) === 0)
<style>
    .web-push-activation {
        position: fixed;
        z-index: 12000;
        right: 16px;
        bottom: 16px;
        width: min(360px, calc(100vw - 32px));
        padding: 18px 48px 16px 18px;
        color: #263746;
        background: #ffffff;
        border: 1px solid #c7d9e5;
        border-left: 4px solid #2b7faa;
        border-radius: 8px;
        box-shadow: 0 8px 28px rgba(16, 24, 40, 0.2);
    }

    .web-push-activation p {
        margin: 6px 0 12px;
        font-size: 0.9rem;
    }

    .web-push-dismiss {
        position: absolute;
        top: 8px;
        right: 10px;
        padding: 0;
        color: #52616b;
        background: none;
        border: 0;
        font-size: 1.5rem;
        line-height: 1;
    }
</style>
<aside id="web-push-activation" class="web-push-activation"
    data-worker-url="{{ url('/public/push-worker.js') }}"
    data-public-key-url="{{ url('/push/vapid-public-key') }}"
    data-subscribe-url="{{ url('/push/subscribe') }}"
    data-csrf-token="{{ csrf_token() }}"
    role="status" aria-live="polite">
    <button type="button" id="web-push-dismiss" class="web-push-dismiss" aria-label="Fermer">&times;</button>
    <strong>Notifications de cartes</strong>
    <p id="web-push-message">Activez les notifications pour recevoir les demandes de cartes à éditer.</p>
    <button type="button" id="web-push-enable" class="btn btn-primary btn-sm">
        <i class="ti ti-bell me-1"></i> Activer les notifications
    </button>
</aside>
<script src="{{ url('/public/push-subscription.js') }}?v=20261001-2" defer></script>
@endif
</body>
<script>
    window.addEventListener('unload', function() {
        if (navigator.sendBeacon) {
            navigator.sendBeacon('/logout');
        } else {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/logout', false);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.send();
        }
    });
</script>
</html>
<script>
    document.title = "Princ'Evan - Accueil";
</script>


@if(session()->get('userdata')['user_firstime'] != 1)
<script>
    $("#btn_lance_modal_changement_mdp")[0].click();
</script>
@endif

@if(session()->get('userdata')['user_profil'] == 12)
<script>
    $("#btn_modal_push_courrier_pharmacie")[0].click();
</script>
@endif

@if(((session()->get('userdata')['user_profil'] == 13)||(session()->get('userdata')['user_profil'] == 14)||(session()->get('userdata')['user_profil'] == 17))&&(session()->get('userdata')['sans_bon'] == 0))
<script>
    $("#btn_modal_push_courrier_pharmacie")[0].click();
</script>
@endif

<input type="hidden" id="action_graphes_et_stats" value="{{('graphes_et_stats')}}">
<input type="hidden" id="action_form_parametre_archivage" value="{{('form_parametre_archivage')}}">

<script>
    function graphes_et_stats()
    {
        $("#btn_declenche_modal_universel_historique")[0].click();
        $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> GRAPHES & STATISTIQUES </div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_graphes_et_stats").val(),
            data: {},
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }

    function ouvrir_conso_chc()
    {
        $("#btn_declenche_modal_universel_historique")[0].click();
        $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-wallet ti-xs"></i> CONSOMMATION MENSUELLE C.H.C </div>');
        var contenu = ''+
            '<div style="margin-top: 10px;">'+
            '  <span style="font-weight: bold; font-size: 13pt;">Consommation mensuelle C.H.C</span><br>'+
            '  <button onclick="graphes_et_stats();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn btn-{{$class}} waves-effect waves-light">'+
            '    <span style="font-weight: bold; font-size: 16pt;">{{ number_format($conso_mensuelle, 0, '\\,', '\\.') }} FCFA</span>'+
            '  </button>'+
            '</div>';
        $("#body_modal_historique").html(contenu);
    }
</script>

<!-- SOGEMAD dashboard chat controls (open/close/minimize, state persistence) -->
<script>
    (function(){
        'use strict';
        var btn = document.getElementById('sogemad-btn-dash');
        var panel = document.getElementById('sogemad-panel-dash');
        var closeBtn = document.getElementById('sogemad-close-dash');
        var minBtn = document.getElementById('sogemad-minimize-dash');
        var iframe = document.getElementById('sogemad-iframe-dash');
        var storageKey = 'sogemad_panel_state'; // values: open|minimized|closed

        function applyState(state){
            if(!panel || !btn) return;
            if(state === 'open'){
                panel.style.display = 'block';
                btn.style.display = 'none';
            } else if(state === 'minimized'){
                panel.style.display = 'none';
                btn.style.display = 'flex';
            } else { // closed
                panel.style.display = 'none';
                btn.style.display = 'flex';
            }
            try { localStorage.setItem(storageKey, state); } catch(e){}
        }

        function getState(){
            try { return localStorage.getItem(storageKey) || 'closed'; } catch(e){ return 'closed'; }
        }

        // initialize
        document.addEventListener('DOMContentLoaded', function(){
            var st = getState();
            // default: closed
            applyState(st);
        });

        // open button
        if(btn){
            btn.addEventListener('click', function(e){
                e.stopPropagation();
                applyState('open');
                // focus inside iframe after load
                setTimeout(function(){
                    try { iframe && iframe.contentWindow && iframe.contentWindow.focus && iframe.contentWindow.focus(); } catch(e){}
                }, 250);
            });
        }

        // close
        if(closeBtn){
            closeBtn.addEventListener('click', function(e){
                e.stopPropagation();
                applyState('closed');
            });
        }

        // minimize (same as closed but keep button visible)
        if(minBtn){
            minBtn.addEventListener('click', function(e){
                e.stopPropagation();
                applyState('minimized');
            });
        }

        // Optional: click outside to close panel (only when open)
        document.addEventListener('click', function(e){
            if(!panel) return;
            var st = getState();
            if(st === 'open'){
                var target = e.target;
                if(!panel.contains(target) && !btn.contains(target)){
                    // don't auto close if click was on certain controls
                    // applyState('minimized'); // disabled by default
                }
            }
        });

        // ESC key closes
        document.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ applyState('closed'); } });

        // small accessibility: announce panel open/close via aria-hidden
        var observer = new MutationObserver(function(){
            if(!panel || !btn) return;
            var visible = panel.style.display === 'block';
            panel.setAttribute('aria-hidden', visible ? 'false' : 'true');
            btn.setAttribute('aria-expanded', visible ? 'true' : 'false');
        });
        if(panel) observer.observe(panel, { attributes: true, attributeFilter: ['style'] });

    })();
</script>
