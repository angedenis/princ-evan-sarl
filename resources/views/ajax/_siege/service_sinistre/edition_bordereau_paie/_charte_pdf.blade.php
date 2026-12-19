{{--
    Charte PRINC'EVAN SARL des bordereaux de paie (PDF dompdf) : noir #20232a / rouge #d71920,
    comme la quittance de règlement. Mise en page en tableaux uniquement (dompdf ne gère pas flex/grid).
    Paramètres : $titre (grand titre), $periode (titre du document saisi), $societe.
--}}
@php
    $logo = is_file(public_path('logope.png')) ? str_replace('\\', '/', public_path('logope.png')) : '';
    $utilisateur = session()->get('userdata')['user_name'] ?? '';
@endphp
<style>
    @page { margin: 10mm 10mm 18mm 10mm; }
    body { margin: 0; color: #20232a; font-family: "DejaVu Sans", Arial, Helvetica, sans-serif; font-size: 8.5pt; }
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: top; }

    .entete td { padding: 0; vertical-align: middle; }
    .logo { width: 70px; height: 52px; }
    .titre { padding: 6px 10px; border-left: 3px solid #d71920; background: #20232a; color: #ffffff; text-align: right; }
    .titre strong { display: block; font-size: 10.5pt; letter-spacing: 0.03em; }
    .titre span { display: block; margin-top: 1px; color: #c2c6ce; font-size: 7pt; }
    .tampon { margin-top: 6px; padding: 3px; border: 1.5px solid #d71920; color: #d71920; font-size: 10pt; font-weight: bold; letter-spacing: 0.06em; text-align: center; }

    .detail { margin-top: 8px; }
    .detail th { padding: 4px 6px; background: #20232a; color: #ffffff; font-size: 7pt; text-align: left; text-transform: uppercase; }
    .detail td { padding: 3px 6px; border-bottom: 1px solid #eceef1; font-size: 8pt; }
    .detail .num { text-align: right; white-space: nowrap; }
    .detail .rang { width: 22px; color: #707783; }
    .detail tr.pair td { background: #fafafb; }
    .detail tr.groupe td { padding: 5px 6px; border-bottom: 1px solid #f0c5c7; background: #fff2f2; color: #a90f16; font-size: 8pt; font-weight: bold; }
    .detail tr.sous-total td { padding: 4px 6px; border-top: 1px solid #d71920; background: #fafafb; font-weight: bold; }
    .detail tr.espace td { height: 6px; padding: 0; border: none; background: #ffffff; }
    .detail tr.total td { padding: 6px; border: none; background: #d71920; color: #ffffff; font-size: 9.5pt; font-weight: bold; }

    .compte { margin-top: 4px; color: #707783; font-size: 7pt; font-style: italic; }

    .pied { position: fixed; bottom: -12mm; left: 0; right: 0; padding-top: 4px; border-top: 1.5px solid #d71920; color: #707783; font-size: 6.5pt; }
    .pied td { padding: 0; }
</style>

<div class="pied">
    <table><tr>
        <td><strong>{{ $societe }}</strong> · {{ $titre }}</td>
        <td style="text-align: right;">Édité le {{ date('d/m/Y à H:i') }}{{ $utilisateur ? ' par '.$utilisateur : '' }}</td>
    </tr></table>
</div>

<table class="entete">
    <tr>
        <td style="width: 85px;">@if($logo)<img class="logo" src="{{ $logo }}" alt="{{ $societe }}">@endif</td>
        <td>
            <div class="titre">
                <strong>{{ $titre }}</strong>
                <span>{{ $societe }} · Gestion des règlements prestataires</span>
            </div>
        </td>
    </tr>
</table>
<div class="tampon">{{ $periode }}</div>
