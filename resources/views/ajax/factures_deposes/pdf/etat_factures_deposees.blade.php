<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 95px 30px 65px 30px; }

    body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #222; }

    .header { position: fixed; top: -75px; left: 0; right: 0; height: 70px; }
    .footer {
        position: fixed; bottom: -45px; left: 0; right: 0; height: 35px;
        font-size: 9px; color: #666; text-align: center;
        border-top: 1px solid #ccc; padding-top: 6px;
    }

    table.entete { width: 100%; border-collapse: collapse; }
    table.entete td { border: none; vertical-align: middle; }
    .logo-cell { width: 130px; }
    .titre { text-align: center; font-size: 16px; font-weight: bold; color: #1976d2; text-transform: uppercase; }
    .date-edition { width: 130px; text-align: right; font-size: 9px; color: #666; }

    table.infos { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    table.infos td { padding: 3px 6px; font-size: 11px; }
    table.infos .label { font-weight: bold; color: #1976d2; }

    table.donnees { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.donnees th, table.donnees td { border: 1px solid #1976d2; padding: 5px 6px; font-size: 10px; }
    table.donnees th { background: #e3f2fd; color: #1976d2; text-align: center; }
    table.donnees td.montant { text-align: right; }
    table.donnees tr:nth-child(even) td { background: #f5faff; }
    tr.total td { background: #e3f2fd; color: #1976d2; font-weight: bold; }
</style>
</head>
<body>

<div class="header">
    <table class="entete">
        <tr>
            <td class="logo-cell">
                @if(file_exists(public_path('thm/img/logoweb.png')))
                    <img src="{{ public_path('thm/img/logoweb.png') }}" style="height:50px;">
                @endif
            </td>
            <td class="titre">État des factures déposées par prestataire</td>
            <td class="date-edition">
                Édité le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}
            </td>
        </tr>
    </table>
</div>

<div class="footer">
    SOGEMAD — Document généré automatiquement
</div>

<table class="infos">
    <tr>
        <td class="label" style="width:110px;">Période :</td>
        <td>
            du {{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y') }}
            au {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y') }}
        </td>
        <td class="label" style="width:120px;">Type prestataire :</td>
        <td>{{ $typresta === 'pharmacie' ? 'Pharmacie' : 'Autres prestataires' }}</td>
    </tr>
    <tr>
        <td class="label">Édité par :</td>
        <td>{{ $nom_user }}</td>
        <td class="label">Nombre de lignes :</td>
        <td>{{ count($donnees) }}</td>
    </tr>
</table>

<table class="donnees">
    <thead>
        <tr>
            <th style="width:35%;">Prestataire</th>
            <th style="width:25%;">Réf. Facture</th>
            <th style="width:20%;">N° Règlement</th>
            <th style="width:20%;">Montant total</th>
        </tr>
    </thead>
    <tbody>
        @forelse($donnees as $ligne)
            <tr>
                <td>{{ $ligne->nompresta }}</td>
                <td>{{ $ligne->refact }}</td>
                <td>{{ $ligne->numregle }}</td>
                <td class="montant">{{ number_format((float) $ligne->MTOTAL, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center;">Aucune donnée pour cette période.</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr class="total">
            <td colspan="3" style="text-align:right;">Total général :</td>
            <td class="montant">{{ number_format($totalGeneral, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>

</body>
</html>