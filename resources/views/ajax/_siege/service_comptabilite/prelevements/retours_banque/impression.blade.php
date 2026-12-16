<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encaissements — {{ $banque->libbanq }}</title>
    <style>
        @page {
            size: landscape;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #17223b;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
        }

        .entete {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #3457d5;
        }

        h1 {
            margin: 0 0 6px;
            color: #263d88;
            font-size: 20px;
        }

        .details,
        .resume {
            color: #526078;
            line-height: 1.6;
        }

        .resume {
            min-width: 175px;
            text-align: right;
        }

        .resume strong {
            color: #17223b;
        }

        table {
            width: 100%;
            margin-top: 16px;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        th,
        td {
            padding: 7px 8px;
            border: 1px solid #cfd6e3;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #3457d5;
            color: #fff;
            font-size: 10px;
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background: #f5f7fc;
        }

        td.montant,
        th.montant {
            text-align: right;
            white-space: nowrap;
        }

        .etat-paye {
            color: #176b3a;
            font-weight: 700;
        }

        .etat-impaye {
            color: #a12626;
            font-weight: 700;
        }

        tfoot {
            font-weight: 700;
        }

        tfoot td {
            border-top: 2px solid #263d88;
        }

        .vide {
            padding: 24px;
            color: #526078;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            tr {
                break-inside: avoid;
            }
        }

        @media screen {
            body {
                max-width: 1200px;
                margin: 24px auto;
                padding: 24px;
                background: #fff;
            }

            .entete {
                margin-bottom: 16px;
            }

            .no-print {
                margin-bottom: 16px;
                padding: 8px 14px;
                border: 0;
                border-radius: 6px;
                background: #3457d5;
                color: #fff;
                cursor: pointer;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <button type="button" class="no-print" onclick="window.print()">
        Imprimer cette liste
    </button>

    <header class="entete">
        <div>
            <h1>Liste des encaissements</h1>
            <div class="details">
                <strong>Banque :</strong> {{ $banque->libbanq }} ({{ $banque->codbanq }})<br>
                <strong>Période :</strong> du {{ date_fr($date_debut) }} au {{ date_fr($date_fin) }}<br>
                <strong>État :</strong>
                {{ $etat === 'paye' ? 'Payé' : ($etat === 'impaye' ? 'Impayé' : 'Tous les états') }}
                @if($recherche !== '')
                    <br><strong>Recherche :</strong> {{ $recherche }}
                @endif
            </div>
        </div>
        <div class="resume">
            <strong>{{ number_format($totalEncaissements, 0, ',', ' ') }}</strong> encaissement(s)<br>
            <strong>{{ number_format((float) $totalMontant, 0, ',', ' ') }} F.CFA</strong><br>
            Édité le {{ now()->format('d/m/Y à H:i') }}
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th>Date d'encaissement</th>
                <th>Police</th>
                <th>N° Famille</th>
                <th>Matricule</th>
                <th>Nom de l'assuré</th>
                <th class="montant">Montant (F.CFA)</th>
                <th>État</th>
            </tr>
        </thead>
        <tbody>
            @forelse($encaissements as $encaissement)
                <tr>
                    <td>{{ !empty($encaissement->datexe) ? date_fr($encaissement->datexe) : '—' }}</td>
                    <td>{{ $encaissement->polrempl ?? '—' }}</td>
                    <td>{{ $encaissement->numfam ?? '—' }}</td>
                    <td>{{ $encaissement->matricule ?? '—' }}</td>
                    <td>{{ $encaissement->nomassure ?? 'Assuré non trouvé' }}</td>
                    <td class="montant">{{ number_format((float) ($encaissement->mtpreleve ?? 0), 0, ',', ' ') }}</td>
                    <td class="{{ trim((string) ($encaissement->codetraite ?? '')) === '00' ? 'etat-paye' : 'etat-impaye' }}">
                        {{ trim((string) ($encaissement->codetraite ?? '')) === '00' ? 'Payé' : 'Impayé' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="vide">Aucun encaissement ne correspond aux critères sélectionnés.</td>
                </tr>
            @endforelse
        </tbody>
        @if($encaissements->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5">Total des {{ number_format($totalEncaissements, 0, ',', ' ') }} encaissement(s)</td>
                    <td class="montant">{{ number_format((float) $totalMontant, 0, ',', ' ') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
