@php
    $societe = "PRINC'EVAN SARL";
    $f = fn ($n) => number_format((float) ($n ?? 0), 0, ',', '.');
    $lignes = collect($donnees_bordereau_paie_login ?? []);
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>BORDEREAU DE PAIE · {{ $titre_document }}</title>
</head>
<body>
@include('ajax._siege.service_sinistre.edition_bordereau_paie._charte_pdf', [
    'titre' => 'BORDEREAU DE PAIE',
    'periode' => $titre_document,
    'societe' => $societe,
])

<table class="detail">
    <thead>
        <tr>
            <th class="rang">#</th>
            <th>Prestataire</th>
            <th class="num">Règlements</th>
            <th class="num">Montant (F CFA)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lignes as $i => $value)
            <tr class="{{ $i % 2 ? 'pair' : '' }}">
                <td class="rang">{{ $i + 1 }}</td>
                <td>{{ $value->codpresta }} - {{ $value->nompresta }}</td>
                <td class="num">{{ $value->nb_reglements ?? '—' }}</td>
                <td class="num">{{ $f($value->montpaye) }}</td>
            </tr>
        @endforeach
        <tr class="espace"><td colspan="4"></td></tr>
        <tr class="total">
            <td colspan="3">TOTAL DU BORDEREAU DE PAIE</td>
            <td class="num">{{ $f($lignes->sum('montpaye')) }}</td>
        </tr>
    </tbody>
</table>
<div class="compte">Nombre de prestataire(s) : {{ $lignes->count() }}</div>
</body>
</html>
