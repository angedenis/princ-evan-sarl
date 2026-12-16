<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Cartes SOGEMAD</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
@php
    $formatCarte = strtolower(request('format_carte', 'assurance'));

    $dimensions = [
        'bancaire' => ['width' => '85.6mm', 'height' => '50mm'],
        'assurance' => ['width' => '88mm', 'height' => '54mm'],
        'cni' => ['width' => '100mm', 'height' => '60mm'],
    ];

    $dim = $dimensions[$formatCarte] ?? $dimensions['assurance'];
@endphp
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --card-width: {{ $dim['width'] }};
        --card-height: {{ $dim['height'] }};
        --brand-blue: #0b2c6b;
        --brand-blue-soft: #1f4d9f;
        --brand-red: #e30613;
        --text-dark: #0f172a;
    }

    @page { margin: 0; }

    html, body {
        width: var(--card-width);
        font-family: Verdana, "Trebuchet MS", Tahoma, sans-serif;
        background: #fff;
    }

    /* ══════════════════════════════════════
       CARTE DE BASE (non complémentaire)
    ══════════════════════════════════════ */
    .carte {
        width: var(--card-width);
        height: var(--card-height);
        position: relative;
        overflow: hidden;
        page-break-after: always;
        break-after: page;
    }
    .carte::before {
        content: "";
        position: absolute;
        inset: 0.7mm;
        border-radius: 2.2mm;
        border: 0.25mm solid rgba(11, 44, 107, 0.16);
        pointer-events: none;
        z-index: 4;
    }
    .carte::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
    }
    .carte:last-child { page-break-after: avoid; break-after: avoid; }

    .pro-ruban {
        position: absolute;
        top: 0.9mm; left: 29mm; z-index: 3;
        padding: 0.55mm 1.8mm;
        border-radius: 999px;
        border: 0.2mm solid rgba(255,255,255,0.45);
        background: linear-gradient(135deg, rgba(11,44,107,0.95), rgba(31,77,159,0.94));
        color: #fff; font-size: 6.7pt; font-weight: 700;
        letter-spacing: 0.14mm; text-transform: uppercase;
        box-shadow: 0 0.8mm 2.2mm rgba(11,44,107,0.30);
    }

    /* Motifs partagés */
    .pat-tr {
        position: absolute; top: 0; right: 0;
        width: 30mm; height: 30mm; opacity: 0.08;
        background-image: radial-gradient(#0b2c6b 1px, transparent 1px);
        background-size: 3mm 3mm;
        z-index: 1;
    }
    .pat-bl {
        position: absolute; bottom: 0; left: 0;
        width: 30mm; height: 30mm; opacity: 0.08;
        background-image: radial-gradient(#0b2c6b 1px, transparent 1px);
        background-size: 3mm 3mm;
        z-index: 1;
    }
    .soft-orb { position: absolute; border-radius: 999px; pointer-events: none; z-index: 1; filter: blur(0.4mm); }
    .soft-orb-1 {
        width: 18mm; height: 18mm; right: 16mm; top: 10mm;
        background: radial-gradient(circle, rgba(11,44,107,0.12) 0%, rgba(11,44,107,0) 70%);
    }
    .soft-orb-2 {
        width: 16mm; height: 16mm; left: 26mm; top: 24mm;
        background: radial-gradient(circle, rgba(227,6,19,0.10) 0%, rgba(227,6,19,0) 72%);
    }

    .wave, .wave-red {
        position: absolute; bottom: 0; left: 0;
        width: 100%; height: 14mm; pointer-events: none;
    }
    .wave path { fill: rgba(11, 44, 107, 0.80); }
    .wave-red path { stroke: rgba(227, 6, 19, 0.64); stroke-width: 2.6; }

    .logo { position: absolute; top: 2.2mm; left: 2.2mm; z-index: 2; }
    .logo img { height: 9.2mm; width: auto; }

    .photo { position: absolute; top: 2.5mm; right: 2.2mm; z-index: 2; }
    .photo img {
        width: 20mm; height: 24mm; object-fit: cover;
        border-radius: 1.5mm; border: 0.6mm solid #fff;
        box-shadow: 0 1.5mm 4.2mm rgba(11,44,107,0.30);
    }

    .signature { position: absolute; right: -1mm; bottom: 13mm; z-index: 3; text-align: center; }
    .signature img { width: 20mm; height: auto; opacity: 0.85; transform: rotate(-4deg); mix-blend-mode: multiply; }

    .infos {
        position: absolute; top: 14.4mm; left: 1.2mm; right: 24mm;
        z-index: 2; display: flex; flex-direction: column; gap: 1.4mm;
    }
    .ligne {
        display: flex; align-items: center; gap: 0.8mm;
        padding: 0.5mm 0.8mm; font-size: 4.5pt; line-height: 1.2;
    }
    .ico {
        width: 3.2mm; height: 3.2mm; line-height: 3.2mm; border-radius: 50%;
        background: linear-gradient(135deg, #103a87, #0b2c6b);
        color: #fff; text-align: center; font-size: 2.4pt; flex-shrink: 0;
        box-shadow: 0 0.3mm 1mm rgba(11,44,107,0.30);
    }
    .ico.r { background: linear-gradient(135deg, #ff4b56, #e30613); box-shadow: 0 0.3mm 1mm rgba(227,6,19,0.30); }
    .lbl { color: #0b2c6b; font-weight: 700; white-space: nowrap; }
    .val { font-weight: bold; color: #111; }
    .val.r { color: #e30613; }
    .pill {
        margin-left: auto; flex-shrink: 0;
        display: inline-flex; align-items: center; gap: 0.3mm;
        padding: 0.35mm 1.25mm; border-radius: 999px;
        background: linear-gradient(135deg, #ff4b56, #e30613);
        color: #fff; font-size: 3.8pt; font-weight: 700; white-space: nowrap;
        box-shadow: 0 0.45mm 1.4mm rgba(227,6,19,0.28);
    }
    .ligne-full { margin-right: -22mm; z-index: 5; }
    .ligne-full .val { white-space: normal; word-break: break-word; flex: 1; }

    .footer {
        position: absolute; bottom: 0.2mm; left: 10mm; z-index: 3;
        display: flex; align-items: center; gap: 2.5mm;
        color: #fff; font-size: 4.7pt; line-height: 1.25;
        text-shadow: 0 0.25mm 0.45mm rgba(0,0,0,0.25); text-align: center;
    }
    .fi {
        display: inline-flex; align-items: center; justify-content: center;
        width: 2.8mm; height: 2.8mm; border-radius: 50%;
        background: rgba(255,255,255,0.18); margin-right: 0.4mm; font-size: 2.5pt;
    }

    /* ══════════════════════════════════════
       CARTE COMPLÉMENTAIRE
    ══════════════════════════════════════ */
    .carte-comp {
        width: var(--card-width);
        height: var(--card-height);
        position: relative;
        overflow: hidden;
        /* même fond dégradé que la carte de base */
        background: rgba(255,255,255,0.82);
        border-radius: 3mm;
        font-family: Arial, Verdana, sans-serif;
        page-break-after: always;
        break-after: page;
    }
    .carte-comp::before {
        content: "";
        position: absolute;
        inset: 0.7mm;
        border-radius: 2.2mm;
        pointer-events: none;
        z-index: 4;
    }
    .carte-comp::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
    }
    .carte-comp:last-child { page-break-after: avoid; break-after: avoid; }

    /* ── HEADER ── */
    .cc-header {
        position: absolute; top: 0; left: 0; right: 0; height: 16mm;
        background: rgba(255,255,255,0.82);
        backdrop-filter: blur(0.3mm);
        display: flex; align-items: center;
        padding: 0 0 0 3mm;
        border-bottom: 0.25mm solid rgba(11,44,107,0.12);
        z-index: 5;
    }
    .cc-logo img { height: 11.2mm; width: auto; }
    .cc-sep-v { width: 0.25mm; height: 9mm; background: #000; margin: 0 3mm; }
    .cc-header-soc { display: flex; flex-direction: column;margin-top: 2.8mm; margin-left:2.8mm;}
    .cc-h-lbl { font-size: 5pt; color: #000; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; }
    .cc-h-val { font-size: 18pt; font-weight: 900; color: #0b2c6b; line-height: 1.1; }
    .cc-sep-h-red { width: 7mm; height: 0.6mm; background: #e30613; margin-top: 0.8mm; }

    /* ── PHOTO ── */
    .cc-photo {
        position: absolute; top: 11mm; right: 6mm;
        width: 20mm; height: 24mm;
        border-radius: 1.5mm; overflow: hidden;
        border: 0.6mm solid #fff;
        box-shadow: 0 1.5mm 4.2mm rgba(11,44,107,0.30);
        z-index: 110;
    }
    .cc-photo img { width: 100%; height: 100%; object-fit: cover; }

    /* ── SIGNATURE ── */
    .cc-signature {
        position: absolute; right: 3mm; bottom: 6mm;
        z-index: 107; text-align: center;
    }
    .cc-signature img { width: 18mm; height: auto; opacity: 0.85; transform: rotate(-4deg); mix-blend-mode: multiply; }

    /* ── BODY ── */
    .cc-body {
        position: absolute; top: 20mm; left: 0; right: 28mm;
        padding: 2mm 0 0 3mm; z-index: 3;
    }
    .cc-field-row { display: flex; align-items: center; gap: 1.8mm; margin-bottom: 1.8mm; }
    .cc-ico {
        width: 5mm; height: 5mm; border-radius: 50%;
        background: linear-gradient(135deg, #103a87, #0b2c6b);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        box-shadow: 0 0.3mm 1mm rgba(11,44,107,0.30);
    }
    .cc-ico i { color: #fff; font-size: 6pt; }
    .cc-field-texts { display: flex; flex-direction: column; }
    .cc-f-lbl { font-size: 4pt; color: #0b2c6b; text-transform: uppercase; font-weight: 700; letter-spacing: 0.4px; }
    .cc-f-val {
        font-size: 9pt; font-weight: 700; color: #111; line-height: 1.1;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .cc-sep-line { height: 0.25mm; background: rgba(11,44,107,0.12); margin: 0.5mm 0 1.5mm 0; width: 100%; }

    /* ── FOOTER COMPLÉMENTAIRE ── */
    .cc-footer {
        position: absolute; bottom: 0; left: 0; right: 0; height: 09mm;
        display: flex; z-index: 6;
    }
    /* On réutilise la même vague bleue mais en bloc solide */
    .cc-f-blue {
        flex: 1;
        background: rgba(11,44,107,0.88);
        display: flex; align-items: center; justify-content: center;
        gap: 2mm;
        padding: 0 3mm;
    }
    .cc-f-blue .fb-icon { font-size: 9pt; color: #fff; }
    .cc-f-blue .fb-text {
        font-size: 9pt; font-weight: 900; color: #fff;
        text-transform: uppercase; letter-spacing: 0.3mm;
    }
    .cc-f-blue .fb-taux {
        font-size: 10pt; font-weight: 900; color: #e8c440;
        letter-spacing: 0.2mm;
    }

        /* Tagline */
    .cc-tagline {
        position: absolute; bottom: 1mm; left: 0; right: 0;
        text-align: center; font-size: 4pt; color: #fff;
        font-style: italic; font-weight: 700;

        padding-top: 0.8mm; z-index: 1000;
    }

    /* ── APERÇU ÉCRAN ── */
    @media screen {
        html, body {
            width: auto;
            background: radial-gradient(circle at 30% 30%, #dde3ef 0%, #c5cad6 100%);
            display: flex; flex-direction: column;
            align-items: center; padding: 10mm; gap: 8mm;
        }
        .page-sheet { width: auto; height: auto; }
        .carte, .carte-comp {
            box-shadow: 0 3mm 10mm rgba(0,0,0,0.30), 0 1mm 3mm rgba(0,0,0,0.15);
            border-radius: 3mm;
        }
    }
    @media print {
        html, body {
            width: 100vw; height: 100vh;
            margin: 0; padding: 0;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .page-sheet {
            width: 100vw; height: 100vh;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
            page-break-after: always; break-after: page;
        }
        .page-sheet:last-child { page-break-after: avoid; break-after: avoid; }
        .carte, .carte-comp {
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
    $isComp = (($choix_type_de_carte ?? 'base') === 'comp');
    $tauxCompTexte = '';
    if (isset($carte['taux_comp']) && $carte['taux_comp'] !== '' && $carte['taux_comp'] !== null) {
        $tauxCompTexte = rtrim(rtrim(number_format((float)$carte['taux_comp'], 2, '.', ''), '0'), '.') . '%';
    }
    $isCarteAlreadyPrinted = (int) ($carte['carte_already_printed'] ?? 0);
@endphp

<div class="page-sheet">

@if($isCarteAlreadyPrinted === 1)
{{-- ══════════════════════════════════════
     PAGE ÉDITION ANTÉRIEURE
══════════════════════════════════════ --}}
<div style="
    width: var(--card-width);
    height: var(--card-height);
    position: relative;
    overflow: hidden;
    page-break-after: always;
    break-after: page;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
    border-radius: 3mm;
">
    <div style="text-align: center; padding: 20px; z-index: 10;">
        <div style="
            font-size: 10pt;
            font-weight: 900;
            color: #e30613;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 2px;
        ">⚠ ÉDITION ANTÉRIEURE</div>
        
        <div style="
            font-size: 9pt;
            color: #0b2c6b;
            margin-bottom: 15px;
            font-weight: 700;
        ">Cette carte a déjà été imprimée</div>
        
        @if($carte['date_edition_anterieure'])
        <div style="
            font-size: 10pt;
            color: #555;
            font-style: italic;
            margin-bottom: 10px;
        ">Édition du: {{ $carte['date_edition_anterieure'] }}</div>
        @endif
        
        <div style="
            font-size: 11pt;
            color: #0f172a;
            margin-top: 20px;
            line-height: 1.6;
        ">
            <div style="margin: 10px 0;">Matricule: <strong>{{ $carte['matricule'] }}</strong></div>
            <div style="margin: 10px 0;">Bénéficiaire: <strong>{{ $carte['beneficiaire'] }}</strong></div>
        </div>
    </div>
</div>

@else
{{-- ══════════════════════════════════════
     CARTE NORMALE (Complémentaire ou Base)
══════════════════════════════════════ --}}

@if($isComp)
{{-- CARTE COMPLÉMENTAIRE --}}
<div class="carte-comp">

    <!--{{-- Motifs arrière-plan identiques à la carte de base --}}-->
    <!--<div class="pat-tr"></div>-->
    <!--<div class="pat-bl"></div>-->
    <!--<div class="soft-orb soft-orb-1"></div>-->
    <!--<div class="soft-orb soft-orb-2"></div>-->

    <!--{{-- Courbe décorative côté DROIT --}}-->
    <!--<svg style="position:absolute;top:0;right:0;height:100%;width:28mm;z-index:50;pointer-events:none;"-->
    <!--     viewBox="0 0 280 540" preserveAspectRatio="none">-->
        <!-- Remplissage bleu à droite de la courbe -->
    <!--    <path d="M140,0 C180,90 120,180 150,270 C180,360 120,450 140,540 L280,540 L280,0 Z"-->
    <!--          fill="#0b2c6b"/>-->
        <!-- Trait rouge sur la courbe -->
    <!--    <path d="M140,0 C180,90 120,180 150,270 C180,360 120,450 140,540"-->
    <!--          stroke="#e30613" stroke-width="4" fill="none"/>-->
    <!--</svg>-->

    {{-- HEADER --}}
    <div class="cc-header">
        <div class="cc-logo">
            <img src="{{ config('app.url') }}public/thm/img/logoweb.png" alt="SOGEMAD">
        </div>
        <div class="cc-sep-v"></div>
        <div class="cc-header-soc">
            <div class="cc-h-lbl">N° DE CARTE</div>
            <div class="cc-h-val">{{ $carte['num_carte'] }}</div>
            <div class="cc-sep-h-red"></div>
        </div>
    </div>

    {{-- PHOTO --}}
    <div class="cc-photo">
        <img src="{{ $carte['photo'] }}" alt="{{ $carte['matricule'] }}">
    </div>

    {{-- SIGNATURE / CACHET --}}
    <div class="cc-signature" style="z-index:1000;">
        <img src="{{ config('app.url') }}public/imagesogemad/TAMPSIGN.gif" alt="Cachet" >
    </div>

    {{-- BODY --}}
    <div class="cc-body">

        <div class="cc-field-row">
            <div class="cc-ico"><i class="fa-solid fa-user"></i></div>
            <div class="cc-field-texts">
                <div class="cc-f-lbl">Nom</div>
                <div class="cc-f-val">{{ $carte['nom'] ?? '' }}</div>
            </div>
        </div>

        <div class="cc-sep-line"></div>

        <div class="cc-field-row">
            <div class="cc-ico"><i class="fa-solid fa-id-badge"></i></div>
            <div class="cc-field-texts">
                <div class="cc-f-lbl">Prénoms</div>
                <div class="cc-f-val">{{ $carte['prenoms'] ?? '' }}</div>
            </div>
        </div>

    </div>
{{-- TAGLINE --}}
    <div class="cc-tagline">— &nbsp;TEL : 27 20 27 49 03 / 27 20 24 30 65 .&nbsp; CEL : 01 52 10 81 12 —</div>
    {{-- FOOTER --}}
    <div class="cc-footer">
        <div class="cc-f-blue">
            <span class="fb-icon"><i class="fa-solid fa-pills"></i></span>
            <span class="fb-text">PHARMACIE COMPLÉMENTAIRE</span>
            @if($tauxCompTexte !== '')
                <span class="fb-taux">{{ $tauxCompTexte }}</span>
            @endif
        </div>

    </div>


</div>

@else
{{-- ══════════════════════════════════════
     CARTE DE BASE
══════════════════════════════════════ --}}
<div class="carte">

    <div class="pro-ruban">
        <i class="fa-solid fa-crown"></i>&nbsp;{{ $carte['couverture_badge'] ?? '' }}
    </div>

    <!--<div class="pat-tr"><<div class="pat-tr"></div>
    <div class="pat-bl"></div>
    <div class="soft-orb soft-orb-1"></div>
    <div class="soft-orb soft-orb-2"></div>div>-->

    <svg class="wave" viewBox="0 0 880 150" preserveAspectRatio="none">
        <path d="M0,108 C220,126 520,86 880,112 L880,150 L0,150 Z" fill="#0b2c6b"/>
    </svg>
    <svg class="wave-red" viewBox="0 0 880 150" preserveAspectRatio="none">
        <path d="M0,108 C220,126 520,86 880,112" stroke="#e30613" stroke-width="5" fill="none"/>
    </svg>

    <div class="logo">
        <img src="{{ config('app.url') }}public/thm/img/logoweb.png" alt="SOGEMAD">
    </div>

    <div class="photo">
        <img src="{{ $carte['photo'] }}" alt="{{ $carte['matricule'] }}">
    </div>

    <div class="signature">
        <img src="{{ config('app.url') }}public/imagesogemad/TAMPSIGN.gif" alt="Cachet">
    </div>

    <div class="infos">
        <div class="ligne">
            <span class="ico" style="font-size:7px;"><i class="fa-solid fa-building"></i></span>
            <span class="lbl" style="font-size:8px;">SOCIETE :</span>
            <span class="val" style="font-size:10px;">{{ $carte['societe'] }}</span>
        </div>
        <div class="ligne">
            <span class="ico" style="font-size:7px;"><i class="fa-solid fa-hashtag"></i></span>
            <span class="lbl" style="font-size:8px;">MATRICULE :</span>
            <span class="val" style="font-size:12px;">{{ $carte['matricule'] }}</span>
        </div>
        <div class="ligne ligne-full">
            <span class="ico" style="font-size:7px;"><i class="fa-solid fa-person"></i></span>
            <span class="lbl" style="font-size:8px;">ADHERENT :</span>
            <span class="val" style="font-size:8px;">{{ $carte['adherent'] }}</span>
        </div>
        <div class="ligne ligne-full">
            <span class="ico r" style="font-size:7px;"><i class="fa-solid fa-users"></i></span>
            <span class="lbl" style="font-size:8px;">BENEFICIAIRE :</span>
            <span class="val r" style="font-size:8px;">{{ $carte['beneficiaire'] }}</span>
        </div>
        <div class="ligne ligne-full">
            <span class="ico" style="font-size:7px;"><i class="fa-solid fa-cake-candles"></i></span>
            <span class="lbl" style="font-size:8px;">DATE DE NAISSANCE :</span>
            <span class="val" style="font-size:9px;">{{ $carte['date_naissance'] }}</span>
        </div>
        <div class="ligne ligne-full">
            <span class="ico" style="font-size:7px;"><i class="fa-solid fa-id-card"></i></span>
            <span class="lbl" style="font-size:8px;">ADHESION :</span>
            <span class="val" style="font-size:7.5px;">{{ $carte['adhesion'] }}</span>
            <span class="pill" style="font-size:8px;">Validite: &nbsp;{{ $carte['validite_debut'] }} au {{ $carte['validite_fin'] }}</span>
        </div>
    </div>

    <div class="footer">
        <span>
            <span class="fi"><i class="fa-solid fa-phone"></i></span>TEL : 27 20 27 49 03 / 27 20 24 30 65
            &nbsp;|&nbsp;
            <span class="fi"><i class="fa-solid fa-fax"></i></span>CEL : 01 52 10 81 12
        </span>
    </div>

</div>
@endif
@endif

</div>
@endforeach

<script>
    function fitCardToPage() {
        var card = document.querySelector('.carte, .carte-comp');
        var sheet = document.querySelector('.page-sheet');
        if (!card) return;
        var cardWidth = card.offsetWidth;
        var cardHeight = card.offsetHeight;
        if (!cardWidth || !cardHeight) return;
        var availableWidth = sheet ? sheet.clientWidth : window.innerWidth;
        var availableHeight = sheet ? sheet.clientHeight : window.innerHeight;
        var scaleX = availableWidth / cardWidth;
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


