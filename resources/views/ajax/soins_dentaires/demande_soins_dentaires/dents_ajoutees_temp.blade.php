@php use App\Models\All_model; $all_model = new All_model(); @endphp
@if(count($donnees) > 0)
@php $total = 0; @endphp
<style>
    .dental-treatment-list {
        --dental-list-ink: #303844;
        --dental-list-muted: #727d89;
        --dental-list-line: #f0d7d8;
        --dental-list-accent: #d71920;
        --dental-list-accent-dark: #a90f16;
        --dental-list-tint: #fff1f1;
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
        box-shadow: 0 10px 28px rgba(106, 20, 26, 0.06);
    }

    .dental-treatment-list__rates {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        padding: 13px 16px;
        border-bottom: 1px solid var(--dental-list-line);
        background: #fffafa;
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
        overflow-x: auto;
    }

    .dental-treatment-list__table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dental-treatment-list__table thead th {
        padding: 12px 15px;
        border: 0;
        border-bottom: 1px solid var(--dental-list-line);
        background: #fff8f8;
        color: var(--dental-list-accent-dark);
        font-size: 0.67rem;
        font-weight: 750;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dental-treatment-list__table tbody td {
        padding: 14px 15px;
        border-bottom: 1px solid #f4eded;
        background: #fff;
        color: #48515d;
        font-size: 0.83rem;
        vertical-align: middle;
    }

    .dental-treatment-list__table tbody tr:last-child td {
        border-bottom: 0;
    }

    .dental-treatment-list__table tbody tr:hover td {
        background: #fffafa;
    }

    .dental-treatment-list__tooth {
        display: inline-flex;
        min-width: 46px;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border: 1px solid #f0d7d8;
        border-radius: 8px;
        background: var(--dental-list-tint);
        color: var(--dental-list-accent-dark);
        font-size: 0.78rem;
        font-weight: 750;
    }

    .dental-treatment-list__procedure {
        color: var(--dental-list-ink);
        font-weight: 650;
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
        border: 1px solid #f0d7d8;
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

    .dental-treatment-list__total td {
        padding: 16px 15px;
        border-top: 1px solid var(--dental-list-line);
        background: #fff6f6;
    }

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
        background: linear-gradient(110deg, #fff 0%, #fff8f8 100%);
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
        box-shadow: 0 8px 18px rgba(169, 15, 22, 0.18);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    #boutons_envoi_demande_dentaire .dental-submit-button:hover {
        transform: translateY(-1px);
        border-color: var(--dental-list-accent-dark);
        background: var(--dental-list-accent-dark);
        color: #fff;
        box-shadow: 0 10px 22px rgba(169, 15, 22, 0.24);
    }

    @media (max-width: 767.98px) {
        .dental-treatment-list__table { min-width: 640px; }
        #boutons_envoi_demande_dentaire { align-items: stretch; flex-direction: column; }
        #boutons_envoi_demande_dentaire .dental-submit-button { width: 100%; }
    }
</style>

<section class="dental-treatment-list" aria-labelledby="dental-treatment-list-title">
    <div class="dental-treatment-list__heading">
        <h2 id="dental-treatment-list-title" class="dental-treatment-list__title">
            <span class="dental-treatment-list__title-icon"><i class="ti ti-list-check" aria-hidden="true"></i></span>
            Dents et traitements ajoutés
        </h2>
        <span class="dental-treatment-list__count">{{count($donnees)}} acte(s)</span>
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
                        <td><span class="dental-treatment-list__tooth">{{$value->nomdent}}</span></td>
                        <td class="dental-treatment-list__procedure">{{$all_model->get_field_by_id('liste_soins_dentaire', 'traitement', 'id', $value->traitementdent)}}</td>
                        <td><span class="dental-treatment-list__code">{{$value->cotation}}</span></td>
                        <td class="dental-treatment-list__amount">{{number_format($value->montant, 0, ',', '.')}} FCFA</td>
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
                <strong>Demande prête à être envoyée</strong>
                <small>Vérifiez le montant total avant de confirmer.</small>
            </span>
        </div>
        <button onclick="envoyer_demande_dentaire();" type="button" class="dental-submit-button">
            Envoyer la demande
            <i class="ti ti-send" aria-hidden="true"></i>
        </button>
    </div>
</section>
<input type="hidden" value="{{$total}}" id="total_ajout">
@endif
