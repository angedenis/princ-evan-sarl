{{--
    Charte PRINC'EVAN SARL de la facture société et de la liste des assurés couverts (PDF dompdf).
    Tableaux uniquement (dompdf ne gère pas flex/grid), logo lu en chemin local.
    Paramètres : $titre, $numero, $paysage (facultatif).
--}}
@php
    $societe = config('app.societe_nom', "PRINC'EVAN SARL");
    // Adresse fictive, à remplacer par la vraie (ou à définir dans config/app.php : 'societe_adresse')
    $adresse = config('app.societe_adresse', "(Adresse à préciser : Rue 00, Quartier, Abidjan · 00 BP 000 Abidjan 00 · Tél. : (225) 00 00 00 00 00)");
    $logo = is_file(public_path('logope.png')) ? str_replace('\\', '/', public_path('logope.png')) : '';
@endphp
<style>
    @page { size: A4 {{ !empty($paysage) ? 'landscape' : 'portrait' }}; margin: 14mm 14mm 20mm 14mm; }
    body { margin: 0; color: #20232a; font-family: "DejaVu Sans", sans-serif; font-size: 9pt; line-height: 1.35; }
    table { width: 100%; border-collapse: collapse; }
    td, th { padding: 0; vertical-align: top; }
    .num { text-align: right; white-space: nowrap; }
    .discret { color: #666d78; font-size: 7.5pt; }

    .entete td { vertical-align: middle; }
    .entete img { width: 88px; height: 65px; }
    .entete .emetteur strong { font-size: 12pt; }
    .entete .emetteur span { display: block; margin-top: 2px; color: #666d78; font-size: 7pt; }
    .entete .document { text-align: right; }
    .entete .document strong { display: block; color: #d71920; font-size: 15pt; line-height: 1.15; }
    .entete .document span { display: block; margin-top: 2px; font-size: 9pt; }
    .filet { height: 2px; margin: 10px 0 14px; background: #d71920; font-size: 0; line-height: 0; }

    .pied { position: fixed; bottom: -12mm; left: 0; right: 0; padding-top: 5px; border-top: 1px solid #d9dce1; color: #666d78; font-size: 7pt; }
    .pied .page:before { content: "Page " counter(page); }
</style>
<div class="pied">
    <table><tr>
        <td><strong>{{ $societe }}</strong> · {{ $titre }} N° {{ $numero }}</td>
        <td class="num"><span class="page"></span></td>
    </tr></table>
</div>
<table class="entete">
    <tr>
        <td style="width: 104px;">@if($logo)<img src="{{ $logo }}" alt="">@endif</td>
        <td class="emetteur" style="width: 45%;"><strong>{{ $societe }}</strong><span>{{ $adresse }}</span></td>
        <td class="document"><strong>{{ $titre }}</strong><span>N° {{ $numero }}</span></td>
    </tr>
</table>
<div class="filet"></div>
