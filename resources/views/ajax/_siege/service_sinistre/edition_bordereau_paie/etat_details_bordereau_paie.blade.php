@php
    $societe = "PRINC'EVAN SARL";
    $f = fn ($n) => number_format((float) ($n ?? 0), 0, ',', '.');
    $lignes = collect($donnees_details_bordereau_paie_login ?? []);
    $groupes = $lignes->groupBy('codpresta');
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>{{ $titre_document }}</title>
</head>
<body>
@include('ajax._siege.service_sinistre.edition_bordereau_paie._charte_pdf', [
    'titre' => 'DÉTAIL DU BORDEREAU DE PAIE',
    'periode' => $titre_document,
    'societe' => $societe,
])

<table class="detail">
    <thead>
        <tr>
            <th class="rang">#</th>
            <th>Numéro de règlement</th>
            <th>Validé le</th>
            <th class="num">Montant (F CFA)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($groupes as $codpresta => $reglements)
            @if(!$loop->first)<tr class="espace"><td colspan="4"></td></tr>@endif
            <tr class="groupe">
                <td colspan="4">{{ $codpresta }} - {{ $reglements->first()->nompresta }}</td>
            </tr>
            @foreach($reglements->values() as $i => $value)
                <tr class="{{ $i % 2 ? 'pair' : '' }}">
                    <td class="rang">{{ $i + 1 }}</td>
                    <td>{{ $value->numregle }}</td>
                    <td>{{ !empty($value->date_validation) ? date('d/m/Y', strtotime($value->date_validation)) : '—' }}</td>
                    <td class="num">{{ $f($value->montpaye) }}</td>
                </tr>
            @endforeach
            <tr class="sous-total">
                <td colspan="3">Total {{ $reglements->first()->nompresta }} ({{ $reglements->count() }} règlement(s))</td>
                <td class="num">{{ $f($reglements->sum('montpaye')) }}</td>
            </tr>
        @endforeach
        <tr class="espace"><td colspan="4"></td></tr>
        <tr class="total">
            <td colspan="3">MONTANT GLOBAL POUR {{ $lignes->count() }} RÈGLEMENT(S)</td>
            <td class="num">{{ $f($lignes->sum('montpaye')) }}</td>
        </tr>
    </tbody>
</table>
<div class="compte">{{ $groupes->count() }} prestataire(s) · {{ $lignes->count() }} règlement(s)</div>
</body>
</html>
