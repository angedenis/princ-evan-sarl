<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Cartes SOGEMAD — Verso</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
@php
    $formatCarte = strtolower(request('format_carte', 'assurance'));
    $dimensions = [
        'bancaire'  => ['width' => '85.6mm', 'height' => '50mm'],
        'assurance' => ['width' => '88mm',   'height' => '54mm'],
        'cni'       => ['width' => '100mm',  'height' => '60mm'],
    ];
    $dim = $dimensions[$formatCarte] ?? $dimensions['assurance'];
@endphp
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --card-width:       {{ $dim['width'] }};
        --card-height:      {{ $dim['height'] }};
        --brand-blue:       #111111;
        --brand-blue-soft:  #2a2a2a;
        --brand-red:        #000000;
        --text-dark:        #111111;
    }

    @page { margin: 0; }

    html, body {
        width: var(--card-width);
        font-family: Verdana, "Trebuchet MS", Tahoma, sans-serif;
        background: #fff;
    }

    /* ══ CARTE ══ */
    .carte {
        width: var(--card-width);
        height: var(--card-height);
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #ffffff 0%, #f3f3f3 60%, #e8e8e8 100%);
        page-break-after: always;
        break-after: page;
    }
    .carte::before {
        content: "";
        position: absolute;
        inset: 0.7mm;
        border-radius: 2.2mm;
        border: 0.25mm solid rgba(11,44,107,0.16);
        pointer-events: none;
        z-index: 6;
    }
    .carte::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255,255,255,0.20) 0%, rgba(255,255,255,0) 40%);
        pointer-events: none;
        z-index: 1;
    }
    .carte:last-child { page-break-after: avoid; break-after: avoid; }

    /* ══ MOTIFS ══ */
    .pat-tr {
        position: absolute; top: 0; right: 0;
        width: 22mm; height: 22mm; opacity: 0.07;
        background-image: radial-gradient(#0b2c6b 1px, transparent 1px);
        background-size: 2.5mm 2.5mm;
    }
    .pat-bl {
        position: absolute; bottom: 10mm; left: 0;
        width: 22mm; height: 22mm; opacity: 0.07;
        background-image: radial-gradient(#0b2c6b 1px, transparent 1px);
        background-size: 2.5mm 2.5mm;
    }

    /* ══ EN-TÊTE ══ */
    .verso-header {
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 9.5mm;
        background: linear-gradient(135deg, #111111 0%, #2a2a2a 100%);
        display: flex;
        align-items: center;
        gap: 1.8mm;
        padding: 0 2.2mm;
        z-index: 3;
    }
    .verso-header .hd-logo img {
        height: 6.8mm;
        width: auto;
        filter: brightness(0) invert(1);
        opacity: 0.92;
    }
    .verso-header .hd-sep {
        width: 0.25mm;
        height: 5mm;
        background: rgba(255,255,255,0.35);
        flex-shrink: 0;
    }
    .verso-header .hd-title {
        flex: 1;
        color: #fff;
        font-size: 7pt;
        font-weight: 700;
        letter-spacing: 0.18mm;
        text-transform: uppercase;
        line-height: 1.2;
        text-align:center;
    }
    .verso-header .hd-badge {
        background: rgba(255,255,255,0.18);
        border: 0.2mm solid rgba(255,255,255,0.38);
        border-radius: 999px;
        color: #fff;
        font-size: 5.4pt;
        font-weight: 700;
        padding: 0.4mm 1.2mm;
        white-space: nowrap;
        letter-spacing: 0.1mm;
    }

    /* ══ TABLEAU DES GARANTIES ══ */
    .garanties-wrap {
        position: absolute;
        top: 2mm;
        left: 1.8mm;
        right: 1.8mm;
        z-index: 2;
    }

    .gtable {
        width: 100%;
        border-collapse: separate;
        border-spacing: 5;
        font-size: 6pt;
        line-height: 1.25;
    }

    /* en-tête colonnes */
    .gtable thead tr th {
        background: #1a1a1a;
        color: #fff;
        font-weight: 700;
        text-align: center;
        padding: 0.55mm 0.8mm;
        font-size: 5.4pt;
        letter-spacing: 0.08mm;
    }
    .gtable thead tr th:first-child {
        text-align: left;
        border-radius: 0.8mm 0 0 0;
    }
    .gtable thead tr th:last-child {
        border-radius: 0 0.8mm 0 0;
    }

    /* lignes corps */
    .gtable tbody tr td {
        padding: 0.90mm 0.8mm;
        text-align: center;
        color: var(--text-dark);
        font-weight: 600;
        border-bottom: 0.18mm solid rgba(11,44,107,0.09);
        /*background: rgba(255,255,255,0.75);*/
    }
    .gtable tbody tr:nth-child(even) td {
        /*background: rgba(236,242,251,0.80);*/
    }
    .gtable tbody tr td:first-child {
        text-align: left;
        /*color: var(--brand-blue);*/
        font-weight: 700;
        font-size: 6.5pt;
        white-space: nowrap;
    }

    /* colonnes taux */
    .gtable tbody tr td.taux-prive  { color: #111111; }
    .gtable tbody tr td.taux-pub    { color: #111111; }
    .gtable tbody tr td.taux-comp   { color: #111111; }

    /* accentuer HOSPITALISATION / CHIRURGIE */
    .gtable tbody tr.row-hosp td,
    .gtable tbody tr.row-chir td {
        /*background: rgba(0,0,0,0.06);*/
    }
    .gtable tbody tr.row-hosp td:nth-child(2),
    .gtable tbody tr.row-chir td:nth-child(2) { color: #111111; }

    /* badge "PLAFOND" pour optique */
    .badge-plafond {
        display: inline-block;
        background: linear-gradient(135deg, #000000, #3a3a3a);
        color: #fff;
        border-radius: 999px;
        padding: 0.2mm 1mm;
        font-size: 4.7pt;
        font-weight: 700;
        letter-spacing: 0.06mm;
    }

    /* ══ CARTE COMP : QR + TEXTE ══ */
    .carte.comp-verso {
    background: linear-gradient(145deg, #f8fbff 0%, #ecf2fb 56%, #e3ebf8 100%);
}

/* Bandeau header bleu (même topbar que le recto) */
.cv-topbar {
    position: absolute; top: 0; left: 0; right: 0; height: 4mm;
    background: rgba(11,44,107,0.90);
    display: flex; align-items: center; justify-content: center;
    z-index: 5;
    font-size: 3.8pt; color: rgba(255,255,255,0.92); font-weight: 700;
    letter-spacing: 0.1mm; gap: 2mm;
}

/* Header logo + titre */
.cv-header {
    position: absolute; top: 4mm; left: 18mm; right: 0; height: 12mm;
    background: rgba(255,255,255,0.82);
    
    display: flex; align-items: center; gap: 2mm;
    padding: 0 3mm;
    z-index: 5;
}
/*.cv-header img { height: 8mm; width: auto; }*/
/*.cv-header-sep { width: 0.25mm; height: 7mm; background: #c0c8d8; margin: 0 2mm; }*/
/*.cv-header-title {*/
/*    display: flex; flex-direction: column;*/
/*}*/
.cv-header-title .ht-top {
    font-size: 5pt; color: #000; text-transform: uppercase; font-weight: 700; letter-spacing: 0.4px;
}
.cv-header-title .ht-main {
    font-size: 8.5pt; font-weight: 900; color: #000; line-height: 1.1; 
}
.cv-header-title .ht-red { width: 7mm; height: 0.5mm; background: #e30613; margin-top: 0.8mm; }

/* Badge PHARMACIE haut droite */
.cv-badge {
    position: absolute; top: 4mm; right: 0;
    width: 20mm; height: 12mm;
    background: linear-gradient(160deg, #0f3580 0%, #0b2c6b 60%, #07204e 100%);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    z-index: 10;
    gap: 0.3mm;
}
.cv-badge .cb-icon { font-size: 8pt; color: #e8c440; }
.cv-badge .cb-lbl  { font-size: 4pt; color: rgba(255,255,255,0.85); font-weight: 700; text-transform: uppercase; }
.cv-badge .cb-val  { font-size: 6pt; font-weight: 900; color: #fff; }

/* Corps principal : QR + texte côte à côte */
.cv-body {
    position: absolute;
    top: 4mm; left: 2mm; right: 2mm; bottom: 14mm;
    z-index: 3;
    display: flex;
    align-items: center;
    gap: 9mm;
    
}

/* QR code */
.cv-qr-wrap {
    flex-shrink: 0;
    display: flex; flex-direction: column; align-items: center; gap: 1mm;
}
.cv-qr {
    width: 22mm; height: 22mm;
    border-radius: 1.5mm;
    overflow: hidden;
}
.cv-qr img { width: 100%; height: 100%; display: block; object-fit: cover; }
.cv-qr-lbl {
    font-size: 4pt; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.3px;
}

/* Séparateur vertical */
.cv-vsep {
    width: 0.25mm; align-self: stretch;
    background: linear-gradient(180deg, transparent, rgba(11,44,107,0.20), transparent);
}

/* Bloc texte */
.cv-text-bloc {
    flex: 1;
    display: flex; flex-direction: column; gap: 5mm;
}
.cv-info-row {
    display: flex; align-items: flex-start; gap: 1.5mm;
}
.cv-info-ico {
    width: 4.5mm; height: 4.5mm; border-radius: 50%;
    background: linear-gradient(135deg, #103a87, #0b2c6b);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    box-shadow: 0 0.3mm 1mm rgba(11,44,107,0.25);
}
.cv-info-ico i { color: #fff; font-size: 5.5pt; }
.cv-info-ico.red { background: linear-gradient(135deg, #ff4b56, #e30613); }
.cv-info-text {
    font-size: 7.5pt; color: #0f172a; font-weight: 600; line-height: 1.4;
}
.cv-info-text strong { color: #0b2c6b; }

/* Vague bleue en bas (identique au recto) */
.cv-wave {
    position: absolute; bottom: 0; left: 0; width: 100%; height: 13mm;
    pointer-events: none; z-index: 2;
}
.cv-wave-red {
    position: absolute; bottom: 0; left: 0; width: 100%; height: 13mm;
    pointer-events: none; z-index: 3;
}

/* Footer anti-fraude */
.cv-footer {
    position: absolute; bottom: 1mm; left: 2mm; right: 2mm;
    z-index: 4;
    display: flex; align-items: center; justify-content: center;
    gap: 1.2mm;
    color: #fff; font-size: 5pt; font-weight: 700;
    text-shadow: 0 0.2mm 0.4mm rgba(0,0,0,0.25);
}
.cv-footer .fi {
    width: 3mm; height: 3mm; border-radius: 50%;
    background: rgba(255,255,255,0.18);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 3pt; flex-shrink: 0;
}

/* Motifs points */
.cv-pat-tr {
    position: absolute; top: 0; right: 0;
    width: 28mm; height: 28mm; opacity: 0.07;
    background-image: radial-gradient(#0b2c6b 1px, transparent 1px);
    background-size: 2.8mm 2.8mm; z-index: 1;
}
.cv-pat-bl {
    position: absolute; bottom: 12mm; left: 0;
    width: 28mm; height: 28mm; opacity: 0.07;
    background-image: radial-gradient(#0b2c6b 1px, transparent 1px);
    background-size: 2.8mm 2.8mm; z-index: 1;
}


    .wave-verso {
        position: absolute;
        bottom: 0; left: 0; width: 100%;
        height: 14mm;
        pointer-events: none;
        z-index: 2;
    }
    .wave-verso path { fill: rgba(11,44,107,0.82); }

    .wave-verso-red {
        position: absolute;
        bottom: 0; left: 0; width: 100%;
        height: 14mm;
        pointer-events: none;
        z-index: 2;
    }

    .wave-verso path { fill: rgba(0,0,0,0.82); }

    /* ══ FOOTER VERSO ══ */
    .verso-footer {
        position: absolute; bottom: 0; left: 0; right: 0; height: 4mm;
    background: #3e3e3e;
    display: flex; align-items: center; justify-content: center;
    z-index: 5;
    font-size: 2pt; color: rgba(255,255,255,0.92); font-weight: 700;
    letter-spacing: 0.1mm; gap: 2mm;
    }
    .verso-footer .fi {
        display: inline-flex; align-items: center; justify-content: center;
        width: 2.6mm; height: 2.6mm; border-radius: 50%;
        background: rgba(255,255,255,0.18); margin-right: 0.5mm; font-size: 2.8pt;
    }
    .verso-footer .anti-fraude {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        font-size: 3.6pt;
        opacity: 0.92;
        text-align: center;
    }

    /* ══ APERÇU ÉCRAN ══ */
    @media screen {
        html, body {
            width: auto;
            background: radial-gradient(circle at 30% 30%, #dde3ef 0%, #c5cad6 100%);
            display: flex; flex-direction: column;
            align-items: center; padding: 10mm; gap: 8mm;
        }
        .page-sheet { width: auto; height: auto; }
        .carte {
            box-shadow: 0 3mm 10mm rgba(0,0,0,0.30), 0 1mm 3mm rgba(0,0,0,0.15);
            border-radius: 3mm;
        }
    }

    @media print {
        html, body {
            width: 100vw; height: 100vh;
            margin: 0; padding: 0;
            background: #fff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page-sheet {
            width: 100vw; height: 100vh;
            display: flex;
            align-items: center; justify-content: center;
            overflow: hidden;
            page-break-after: always; break-after: page;
        }
        .page-sheet:last-child { page-break-after: avoid; break-after: avoid; }
        .carte {
            transform-origin: center center;
            transform: scaleX(var(--print-scale-x, 1)) scaleY(var(--print-scale-y, 1));
            page-break-after: auto; break-after: auto;
        }
    }
</style>
</head>
<body>

@foreach($cartes as $carte)
@php
    $g = $carte['garanties'];
    $fmt = fn($v) => ($v == 0 || $v === null || $v === '') ? '—' : $v . '%';
    $fmtOptiq = function($v) {
        if ($v == 0 || $v === null || $v === '') return '—';
        if (is_numeric($v) && strlen((string)(int)$v) <= 2) return $v . '%';
        return $v;
    };
@endphp
<div class="page-sheet">
<div class="carte">

    <!--<div class="pat-tr"></div>-->
    <!--<div class="pat-bl"></div>-->

    {{-- EN-TÊTE commun aux deux types --}}
   <!-- <div class="verso-header">-->
    <!--<div class="hd-logo">-->
    <!--<img src="{{ config('app.url') }}public/thm/img/logoweb.png" alt="SOGEMAD">-->
    <!--</div>-->
   <!--<div class="hd-sep"></div>-->
   <!--<div class="hd-title">-->
   <!--  @if(($choix_type_de_carte ?? 'base') === 'comp')-->
   <!--     <i class="fa-solid fa-pills"></i>&nbsp;Carte Pharmacie Complémentaire-->
   <!-- @else-->
   <!-- <i class="fa-solid fa-shield-heart"></i>&nbsp;Tableau des Garanties-->
   <!-- @endif-->
   <!--</div>-->
   <!-- <div class="hd-badge">-->
   <!-- <i class="fa-solid fa-id-card"></i>&nbsp;{{ $carte['matricule'] }}-->
   <!--</div>-->
   <!-- </div>-->

    @if(($choix_type_de_carte ?? 'base') === 'comp')
    {{-- CONTENU CARTE COMPLÉMENTAIRE --}}
      {{-- Fond + motifs --}}
    <!--<div class="cv-pat-tr"></div>-->
    <!--<div class="cv-pat-bl"></div>-->

    <!--{{-- Topbar téléphone --}}-->
    <!--<div class="cv-topbar">-->
    <!--    <i class="fa-solid fa-phone" style="font-size:3pt;"></i>-->
    <!--    TEL : 27 20 27 49 03 &nbsp;|&nbsp;-->
    <!--    <i class="fa-solid fa-fax" style="font-size:3pt;"></i>-->
    <!--    Fax : 27 20 24 30 65-->
    <!--</div>-->

    <!--{{-- Header logo --}}-->
    <!--<div class="cv-header">-->
        <!--<img src="{{ config('app.url') }}public/thm/img/logoweb.png" alt="SOGEMAD">-->
    <!--    <div class="cv-header-title">-->
    <!--        <span class="ht-main" style="text-align:center;">Pharmacie Complémentaire</span>-->
    <!--        <div class="ht-red"></div>-->
    <!--    </div>-->
    <!--</div>-->

    <!--{{-- Badge haut droit --}}-->
    <!--<div class="cv-badge">-->
    <!--    <div class="cb-icon"><i class="fa-solid fa-pills"></i></div>-->
    <!--    <div class="cb-lbl">Pharmacie</div>-->
    <!--    <div class="cb-val">Complémentaire</div>-->
    <!--</div>-->

    {{-- Corps : QR + infos --}}
    <div class="cv-body">

        <!--<div class="cv-qr-wrap">-->
        <!--    <div class="cv-qr">-->
        <!--        <img src="{{ config('app.url') }}public/imagesogemad/QR_code.png" alt="QR Code">-->
        <!--    </div>-->
        <!--    <div class="cv-qr-lbl"><i class="fa-solid fa-qrcode"></i> Scanner</div>-->
        <!--</div>-->

        

        <div class="cv-text-bloc">
            <div class="cv-info-row">
                <div class="cv-info-ico"><i class="fa-solid fa-circle-info"></i></div>
                <div class="cv-info-text">
                    Valable <strong>uniquement en pharmacie</strong> pour vous et les membres de votre famille couverts par l'assurance.
                </div>
            </div>
            <div class="cv-info-row">
                <div class="cv-info-ico red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="cv-info-text">
                    Cette carte est <strong>strictement personnelle</strong>. Elle ne doit en aucun cas être prêtée ou cédée.
                </div>
            </div>
            <div class="cv-info-row">
                <div class="cv-info-ico"><i class="fa-solid fa-phone"></i></div>
                <div class="cv-info-text">
                    Pour toute information, appelez le <br><strong>+225 01 52 10 81 12</strong> ou le <strong>27 20 27 49 03</strong>.
                </div>
            </div>
        </div>

    </div>

    <!--{{-- Vague bleue + trait rouge --}}-->
    <!--<svg class="cv-wave" viewBox="0 0 880 130" preserveAspectRatio="none">-->
    <!--    <path d="M0,85 C220,105 520,65 880,90 L880,130 L0,130 Z" fill="#0b2c6b"/>-->
    <!--</svg>-->
    <!--<svg class="cv-wave-red" viewBox="0 0 880 130" preserveAspectRatio="none">-->
    <!--    <path d="M0,85 C220,105 520,65 880,90" stroke="#e30613" stroke-width="5" fill="none"/>-->
    <!--</svg>-->

    <!--{{-- Footer --}}-->
    <!--<div class="cv-footer">-->
    <!--    <span class="fi"><i class="fa-solid fa-shield-halved"></i></span>-->
    <!--    Toute utilisation frauduleuse de cette carte sera passible de sanction !-->
    <!--</div>-->

    @else
    {{-- TABLEAU DES GARANTIES (type base) --}}
    <div class="garanties-wrap">
        <table class="gtable">
            <thead>
                <tr>
                    <th style="width:33%">ACTES</th>
                    <th style="width:22%"><i class="fa-solid fa-building-columns"></i> PRIVÉ</th>
                    <th style="width:22%"><i class="fa-solid fa-hospital"></i> PUBLIC</th>
                    <th style="width:23%"><i class="fa-solid fa-file-medical"></i> COMPL.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><i class="fa-solid fa-stethoscope" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Consultation</td>
                    <td class="taux-prive">{{ $fmt($g['CONS']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['CONS']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['CONS']['comp'] ?? 0) }}</td>
                </tr>
                <tr>
                    <td><i class="fa-solid fa-pills" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Pharmacie</td>
                    <td class="taux-prive">{{ $fmt($g['PHA']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['PHA']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['PHA']['comp'] ?? 0) }}</td>
                </tr>
                <tr>
                    <td><i class="fa-solid fa-microscope" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Examen</td>
                    <td class="taux-prive">{{ $fmt($g['EXAM']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['EXAM']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['EXAM']['comp'] ?? 0) }}</td>
                </tr>
                <tr>
                    <td><i class="fa-solid fa-tooth" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Dentiste</td>
                    <td class="taux-prive">{{ $fmt($g['DENT']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['DENT']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['DENT']['comp'] ?? 0) }}</td>
                </tr>
                
                <tr class="row-hosp">
                    <td><i class="fa-solid fa-bed-pulse" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Hospitalisation</td>
                    <td class="taux-prive">{{ $fmt($g['HOS']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['HOS']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['HOS']['comp'] ?? 0) }}</td>
                </tr>
                <tr class="row-chir">
                    <td><i class="fa-solid fa-syringe" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Chirurgie</td>
                    <td class="taux-prive">{{ $fmt($g['CHIR']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['CHIR']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['CHIR']['comp'] ?? 0) }}</td>
                </tr>
                <tr>
                    <td><i class="fa-solid fa-baby" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Maternité</td>
                    <td class="taux-prive">{{ $fmt($g['MAT']['prive'] ?? 0) }}</td>
                    <td class="taux-pub">{{ $fmt($g['MAT']['pub'] ?? 0) }}</td>
                    <td class="taux-comp">{{ $fmt($g['MAT']['comp'] ?? 0) }}</td>
                </tr>
                <tr>
                    <td><i class="fa-solid fa-glasses" style="font-size:6.3pt;opacity:.7;margin-right:.4mm"></i>Optique</td>
                        <td class="taux-prive"><span class="badge-plafond">PLAFOND</span></td>
                        <td class="taux-pub"><span class="badge-plafond">PLAFOND</span></td>
                    <td class="taux-comp">{{ $fmtOptiq($g['OPTIQ']['comp'] ?? 0) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    @endif

    {{-- VAGUE BAS --}}
    <!--<svg class="wave-verso" viewBox="0 0 880 90" preserveAspectRatio="none">-->
    <!--    <path d="M0,60 C200,76 540,44 880,68 L880,90 L0,90 Z" fill="#0b2c6b"/>-->
    <!--</svg>-->
    <!--<svg class="wave-verso-red" viewBox="0 0 880 90" preserveAspectRatio="none">-->
    <!--    <path d="M0,60 C200,76 540,44 880,68" stroke="rgba(255,255,255,0.65)" stroke-width="3.5" fill="none"/>-->
    <!--</svg>-->

    {{-- FOOTER --}}
    <div class="verso-footer">
        <!--<span>-->
        <!--    <span class="fi"><i class="fa-solid fa-phone"></i></span>TEL : 27 20 22 09 71 / 48-->
        <!--    &nbsp;|&nbsp;-->
        <!--    <span class="fi"><i class="fa-solid fa-fax"></i></span>FAX : 27 20 22 09 56-->
        <!--</span>-->
        <span class="anti-fraude">
            <span class="fi" style="text-align:center;"><i class="fa-solid fa-shield-halved"></i></span>Toute utilisation frauduleuse de cette carte sera passible de sanction!
        </span>
    </div>

</div>
</div>
@endforeach

<script>
    function fitCardToPage() {
        var card = document.querySelector('.carte');
        var sheet = document.querySelector('.page-sheet');
        if (!card) return;
        var cardWidth = card.offsetWidth;
        var cardHeight = card.offsetHeight;
        if (!cardWidth || !cardHeight) return;
        var availableWidth  = sheet ? sheet.clientWidth  : window.innerWidth;
        var availableHeight = sheet ? sheet.clientHeight : window.innerHeight;
        var scaleX = availableWidth  / cardWidth;
        var scaleY = availableHeight / cardHeight;
        if (!isFinite(scaleX) || !isFinite(scaleY) || scaleX <= 0 || scaleY <= 0) return;
        document.documentElement.style.setProperty('--print-scale-x', scaleX.toFixed(4));
        document.documentElement.style.setProperty('--print-scale-y', scaleY.toFixed(4));
    }
    window.addEventListener('beforeprint', fitCardToPage);
    window.addEventListener('resize', fitCardToPage);
    window.addEventListener('load', function () {
        fitCardToPage();
        requestAnimationFrame(function () { window.print(); });
    });
</script>
</body>
</html>
