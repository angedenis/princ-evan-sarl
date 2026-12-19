<style>
    .centre-results__summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .85rem;
        margin-bottom: 1rem;
    }

    .centre-results__metric {
        padding: 1rem 1.15rem;
        border: 1px solid #dce5f1;
        border-radius: 14px;
        background: #fff;
    }

    .centre-results__metric span {
        display: block;
        color: #64748b;
        font-size: .82rem;
        font-weight: 700;
    }

    .centre-results__metric strong {
        display: block;
        margin-top: .2rem;
        color: #17243b;
        font-size: 1.55rem;
        line-height: 1.2;
    }

    .centre-results__metric--approved strong { color: #16834b; }
    .centre-results__metric--refused strong { color: #c23838; }
    .centre-results__metric--pending strong { color: #a76600; }

    .centre-results__panel {
        overflow: hidden;
        border: 1px solid #dce5f1;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(23, 36, 59, .05);
    }

    .centre-results__heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.2rem;
        border-bottom: 1px solid #e8eef6;
    }

    .centre-results__heading h3 {
        margin: 0;
        color: #17243b;
        font-size: 1rem;
        font-weight: 800;
    }

    .centre-results__heading p {
        margin: .2rem 0 0;
        color: #64748b;
        font-size: .85rem;
    }

    .centre-results__scroll {
        overflow-x: auto;
    }

    .centre-results__table {
        width: 100%;
        min-width: 760px;
        margin: 0;
        border-collapse: collapse;
    }

    .centre-results__table thead th {
        padding: .8rem 1rem;
        background: #f5f8fc;
        color: #52627a;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .centre-results__table tbody td {
        padding: .9rem 1rem;
        border-top: 1px solid #edf1f6;
        color: #27364d;
        font-size: .88rem;
        vertical-align: middle;
    }

    .centre-results__table tbody tr:hover {
        background: #f8fbff;
    }

    .centre-results__table small {
        display: block;
        margin-top: .2rem;
        color: #718096;
        font-size: .78rem;
    }

    .centre-results__number {
        color: #145acb;
        font-weight: 800;
        white-space: nowrap;
    }

    .centre-status {
        display: inline-flex;
        align-items: center;
        padding: .35rem .65rem;
        border-radius: 999px;
        font-size: .76rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .centre-status--accordee {
        background: #e8f7ef;
        color: #167347;
    }

    .centre-status--refusee {
        background: #fff0ef;
        color: #b83232;
    }

    .centre-status--en-attente {
        background: #fff5df;
        color: #986000;
    }

    .centre-results__empty {
        padding: 2rem 1rem;
        color: #64748b;
        text-align: center;
    }

    @media (max-width: 640px) {
        .centre-results__summary {
            grid-template-columns: 1fr;
            gap: .6rem;
        }

        .centre-results__metric {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .centre-results__metric strong {
            margin-top: 0;
        }
    }
</style>

<section class="centre-results">
    <div class="centre-results__summary" aria-label="Résumé des demandes">
        <div class="centre-results__metric centre-results__metric--approved">
            <span>Accordées</span>
            <strong>{{ $nombre_par_statut['accordee'] ?? 0 }}</strong>
        </div>
        <div class="centre-results__metric centre-results__metric--refused">
            <span>Refusées</span>
            <strong>{{ $nombre_par_statut['refusee'] ?? 0 }}</strong>
        </div>
        <div class="centre-results__metric centre-results__metric--pending">
            <span>En attente</span>
            <strong>{{ $nombre_par_statut['en_attente'] ?? 0 }}</strong>
        </div>
    </div>

    <div class="centre-results__panel">
        <div class="centre-results__heading">
            <div>
                <h3>Registre des demandes</h3>
                <p>Du {{ date_fr($date_debut) }} au {{ date_fr($date_fin) }}</p>
            </div>
            <strong>{{ count($donnees) }} demande(s)</strong>
        </div>

        <div class="centre-results__scroll">
            <table class="centre-results__table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Type de demande</th>
                        <th>Bénéficiaire</th>
                        <th>Prestataire</th>
                        <th>Date</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donnees as $demande)
                        <tr>
                            <td>
                                <span class="centre-results__number">{{ $demande->numbon ?: '—' }}</span>
                            </td>
                            <td>{{ $demande->categorie }}</td>
                            <td>
                                {{ $demande->nomassure ?: '—' }}
                                <small>Matricule : {{ $demande->matricule ?: '—' }}</small>
                            </td>
                            <td>
                                {{ $demande->nompresta ?: '—' }}
                                @if(!empty($demande->nomcli))
                                    <small>{{ $demande->nomcli }}</small>
                                @endif
                            </td>
                            <td>
                                {{ !empty($demande->datedemande) ? date_fr($demande->datedemande) : '—' }}
                                @if(!empty($demande->heuredemande))
                                    <small>{{ $demande->heuredemande }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="centre-status centre-status--{{ str_replace('_', '-', $demande->statut) }}">
                                    {{ $demande->statut_libelle }}
                                </span>
                                @if($demande->statut === 'refusee' && !empty($demande->motifrefus))
                                    <small>Motif : {{ $demande->motifrefus }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="centre-results__empty">
                                    Aucune demande trouvée pour cette période.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
