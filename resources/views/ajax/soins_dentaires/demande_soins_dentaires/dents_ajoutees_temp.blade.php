@php use App\Models\All_model; $all_model = new All_model(); @endphp
@if(count($donnees) > 0)
@php $total = 0; @endphp
<style>
    .dental-treatment-list {
        --dental-list-ink: #303844;
        --dental-list-muted: #727d89;
        --dental-list-line: #d7e5f6;
        --dental-list-accent: #2563eb;
        --dental-list-accent-dark: #1d4ed8;
        --dental-list-tint: #eff6ff;
        margin-top: 22px;
    }

    .dental-treatment-list__heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--dental-list-line);
    }

    .dental-treatment-list__title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        color: var(--dental-list-ink);
        font-size: 1rem;
        font-weight: 760;
    }

    .dental-treatment-list__description {
        margin: 5px 0 0 47px;
        color: var(--dental-list-muted);
        font-size: 0.77rem;
    }

    .dental-treatment-list__title-icon {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 10px;
        background: var(--dental-list-tint);
        color: var(--dental-list-accent);
        font-size: 1.05rem;
    }

    .dental-treatment-list__count {
        align-self: center;
        padding: 6px 10px;
        border: 1px solid var(--dental-list-line);
        border-radius: 999px;
        background: var(--dental-list-tint);
        color: var(--dental-list-accent-dark);
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .dental-treatment-list__panel {
        overflow: hidden;
        border: 1px solid var(--dental-list-line);
        border-top: 3px solid var(--dental-list-accent);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(37, 99, 235, 0.07);
    }

    .dental-treatment-list__rates {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        padding: 13px 16px;
        border-bottom: 1px solid var(--dental-list-line);
        background: #f7faff;
    }

    .dental-treatment-list__rate {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid var(--dental-list-line);
        border-radius: 8px;
        background: #fff;
        color: #59636f;
        font-size: 0.75rem;
        font-weight: 650;
    }

    .dental-treatment-list__rate strong {
        color: var(--dental-list-accent-dark);
        font-weight: 750;
    }

    .dental-treatment-list__table-wrap {
        overflow: visible;
        padding: 16px;
    }

    .dental-treatment-list__table {
        display: block;
        width: 100%;
        margin: 0;
    }

    .dental-treatment-list__table thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
    }

    .dental-treatment-list__table tbody {
        display: grid;
        gap: 10px;
    }

    .dental-treatment-list__table tbody tr {
        display: grid;
        grid-template-columns: minmax(0, 1fr) max-content max-content 40px;
        grid-template-areas:
            "dent cotation montant action"
            "acte cotation montant action";
        align-items: center;
        gap: 5px 14px;
        padding: 12px 14px;
        border: 1px solid var(--dental-list-line);
        border-radius: 12px;
        background: #fff;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease;
    }

    .dental-treatment-list__table tbody tr:hover {
        transform: translateY(-1px);
        border-color: #b7cef3;
        box-shadow: 0 7px 18px rgba(37, 99, 235, 0.08);
    }

    .dental-treatment-list__table tbody td {
        min-width: 0;
        padding: 0;
        border: 0;
        background: transparent;
        color: #48515d;
        font-size: 0.83rem;
        vertical-align: middle;
    }

    .dental-treatment-list__table tbody td:nth-child(1) {
        display: flex;
        align-items: center;
        grid-area: dent;
        min-width: 0;
    }

    .dental-treatment-list__table tbody td:nth-child(2) { grid-area: acte; }
    .dental-treatment-list__table tbody td:nth-child(3) { grid-area: cotation; }
    .dental-treatment-list__table tbody td:nth-child(4) { grid-area: montant; }
    .dental-treatment-list__table tbody td:nth-child(5) { grid-area: action; }

    .dental-treatment-list__table tbody td[data-label] {
        display: grid;
        gap: 3px;
    }

    .dental-treatment-list__table tbody td[data-label]::before {
        content: attr(data-label);
        color: var(--dental-list-muted);
        font-size: 0.62rem;
        font-weight: 750;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .dental-treatment-list__tooth {
        display: inline-flex;
        max-width: 100%;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border: 1px solid #d7e5f6;
        border-radius: 8px;
        background: var(--dental-list-tint);
        color: var(--dental-list-accent-dark);
        font-size: 0.78rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .dental-treatment-list__sequence {
        display: inline-grid;
        width: 26px;
        height: 26px;
        flex: 0 0 26px;
        place-items: center;
        margin-right: 8px;
        border-radius: 50%;
        background: #e8f0ff;
        color: var(--dental-list-accent-dark);
        font-size: 0.7rem;
        font-weight: 800;
    }

    .dental-treatment-list__procedure {
        color: var(--dental-list-ink);
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .dental-treatment-list__code {
        display: inline-flex;
        margin-left: 7px;
        padding: 4px 8px;
        border-radius: 6px;
        background: #f1f5f7;
        color: #69727e;
        font-size: 0.7rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .dental-treatment-list__amount {
        color: var(--dental-list-accent-dark);
        font-size: 0.88rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .dental-treatment-list__remove {
        display: inline-grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 1px solid #d7e5f6;
        border-radius: 8px;
        background: #fff;
        color: var(--dental-list-accent-dark);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .dental-treatment-list__remove:hover {
        border-color: var(--dental-list-accent);
        background: var(--dental-list-tint);
        color: var(--dental-list-accent-dark);
    }

    .dental-treatment-list__table tfoot {
        display: block;
        margin-top: 12px;
    }

    .dental-treatment-list__total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid #cbdcf5;
        border-radius: 12px;
        background: #eff6ff;
    }

    .dental-treatment-list__total td {
        padding: 0;
        border: 0;
        background: transparent;
    }

    .dental-treatment-list__total td:last-child { text-align: right; }

    .dental-treatment-list__total-label {
        color: #59636f;
        font-size: 0.75rem;
        font-weight: 750;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .dental-treatment-list__total-value {
        display: inline-flex;
        align-items: center;
        padding: 8px 12px;
        border-radius: 8px;
        background: var(--dental-list-accent-dark);
        color: #fff;
        font-size: 1.1rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .dental-treatment-list__submit-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: var(--dental-list-ink);
    }

    .dental-treatment-list__submit-note > i {
        margin-top: 2px;
        color: var(--dental-list-accent);
        font-size: 1.15rem;
    }

    .dental-treatment-list__submit-note strong,
    .dental-treatment-list__submit-note small {
        display: block;
    }

    .dental-treatment-list__submit-note strong {
        font-size: 0.83rem;
        font-weight: 750;
    }

    .dental-treatment-list__submit-note small {
        margin-top: 3px;
        color: var(--dental-list-muted);
        font-size: 0.74rem;
    }

    #boutons_envoi_demande_dentaire {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 14px;
        padding: 16px 18px;
        border: 1px solid var(--dental-list-line);
        border-radius: 14px;
        background: linear-gradient(110deg, #fff 0%, #f7faff 100%);
    }

    #boutons_envoi_demande_dentaire .dental-submit-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border: 1px solid var(--dental-list-accent-dark);
        border-radius: 9px;
        background: linear-gradient(110deg, var(--dental-list-accent), var(--dental-list-accent-dark));
        color: #fff;
        font-size: 0.83rem;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.16);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    #boutons_envoi_demande_dentaire .dental-submit-button:hover {
        transform: translateY(-1px);
        border-color: var(--dental-list-accent-dark);
        background: var(--dental-list-accent-dark);
        color: #fff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, 0.22);
    }

    @media (max-width: 767.98px) {
        .dental-treatment-list__table-wrap { padding: 12px; }
        .dental-treatment-list__table tbody tr {
            grid-template-columns: minmax(0, 1fr) max-content 36px;
            grid-template-areas:
                "dent montant action"
                "acte montant action"
                "cotation montant action";
            gap: 7px 10px;
            padding: 12px;
        }
        .dental-treatment-list__amount { font-size: 0.8rem; }
        .dental-treatment-list__total { align-items: flex-start; }
        #boutons_envoi_demande_dentaire { align-items: stretch; flex-direction: column; }
        #boutons_envoi_demande_dentaire .dental-submit-button { width: 100%; }
    }
</style>

<section class="dental-treatment-list" aria-labelledby="dental-treatment-list-title">
    <div class="dental-treatment-list__heading">
        <div>
            <h2 id="dental-treatment-list-title" class="dental-treatment-list__title">
                <span class="dental-treatment-list__title-icon"><i class="ti ti-list-check" aria-hidden="true"></i></span>
                Plan de soins en cours
            </h2>
            <p class="dental-treatment-list__description">Les actes sélectionnés, leur cotation et leur montant.</p>
        </div>
        <span class="dental-treatment-list__count">{{count($donnees)}} acte{{count($donnees) > 1 ? 's' : ''}}</span>
    </div>

    <div class="dental-treatment-list__panel">
        @if($valeur_d > 0 || $valeur_z > 0)
        <div class="dental-treatment-list__rates" aria-label="Valeurs de cotation appliquées">
            @if($valeur_d > 0)
            <span class="dental-treatment-list__rate"><i class="ti ti-chart-bar" aria-hidden="true"></i> Valeur de D <strong>{{$valeur_d}}</strong></span>
            @endif
            @if($valeur_z > 0)
            <span class="dental-treatment-list__rate"><i class="ti ti-chart-bar" aria-hidden="true"></i> Valeur de Z <strong>{{$valeur_z}}</strong></span>
            @endif
        </div>
        @endif

        <div class="dental-treatment-list__table-wrap">
            <table class="dental-treatment-list__table">
                <thead>
                    <tr>
                        <th scope="col">Dent</th>
                        <th scope="col">Traitement</th>
                        <th scope="col">Cotation</th>
                        <th scope="col">Tarif</th>
                        <th scope="col" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees as $value)
                    <tr>
                        <td>
                            <span class="dental-treatment-list__sequence">{{$loop->iteration}}</span>
                            <span class="dental-treatment-list__tooth">{{$value->nomdent}}</span>
                        </td>
                        <td data-label="Traitement" class="dental-treatment-list__procedure">{{$all_model->get_field_by_id('liste_soins_dentaire', 'traitement', 'id', $value->traitementdent)}}</td>
                        <td data-label="Cotation"><span class="dental-treatment-list__code">{{$value->cotation}}</span></td>
                        <td data-label="Montant" class="dental-treatment-list__amount">{{number_format($value->montant, 0, ',', '.')}} FCFA</td>
                        <td class="text-center">
                            <button onclick="supprime_la_ligne('denttemp', 'id', '{{$value->id}}');" type="button" class="dental-treatment-list__remove" title="Supprimer ce traitement" aria-label="Supprimer le traitement de la dent {{$value->nomdent}}">
                                <i class="ti ti-trash" aria-hidden="true"></i>
                            </button>
                        </td>
                    </tr>
                    @php $total = $total + $value->montant; @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr id="tr_total_soins_dentaires" class="dental-treatment-list__total">
                        <td colspan="3"><span class="dental-treatment-list__total-label">Montant total</span></td>
                        <td colspan="2"><strong class="dental-treatment-list__total-value badge-total">{{number_format($total, 0, ',', '.')}} FCFA</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div id="boutons_envoi_demande_dentaire">
        <div class="dental-treatment-list__submit-note">
            <i class="ti ti-shield-check" aria-hidden="true"></i>
            <span>
                <strong>Le plan est prêt</strong>
                <small>Vérifiez les actes et le montant total avant l’envoi.</small>
            </span>
        </div>
        <button onclick="envoyer_demande_dentaire();" type="button" class="dental-submit-button">
            Confirmer le plan de soins
            <i class="ti ti-send" aria-hidden="true"></i>
        </button>
    </div>
</section>
<input type="hidden" value="{{$total}}" id="total_ajout">
@endif
