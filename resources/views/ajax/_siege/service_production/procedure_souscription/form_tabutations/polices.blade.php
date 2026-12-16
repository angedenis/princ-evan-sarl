@php
    use App\Models\All_model; $all_model = new All_model();
@endphp


<style>
    .policy-workspace {
        --policy-ink: #171a20;
        --policy-muted: #727985;
        --policy-red: #df1010;
        --policy-border: #e7e9ed;
        display: grid;
        gap: 20px;
        color: var(--policy-ink);
    }

    .policy-panel-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 19px;
        border-bottom: 1px solid var(--policy-border);
    }

    .policy-step-label {
        display: inline-flex;
        margin-bottom: 9px;
        padding: 6px 9px;
        border: 1px solid #ffd1d1;
        border-radius: 5px;
        background: #fff3f3;
        color: #b42323;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .policy-panel-heading h2 {
        margin: 0;
        color: var(--policy-ink);
        font-size: clamp(1.25rem, 2vw, 1.65rem);
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .policy-panel-heading p {
        margin: 6px 0 0;
        color: var(--policy-muted);
        font-size: 0.84rem;
    }

    .policy-step-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .policy-step-actions .modern-btn,
    .policy-workspace .modern-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        margin: 0;
        padding: 0.6rem 0.9rem;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
        box-shadow: none;
        color: #353b45;
        font-size: 0.8rem;
        font-weight: 700;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .policy-step-actions .modern-btn:hover {
        border-color: #bfc4cc;
        background: #f5f6f8;
        color: var(--policy-ink);
    }

    .policy-client-card,
    .policy-dates-card {
        padding: 21px;
        border: 1px solid var(--policy-border);
        border-radius: 12px;
        background: #fff;
    }

    .policy-card-heading {
        margin-bottom: 16px;
    }

    .policy-card-heading h3 {
        margin: 0;
        color: var(--policy-ink);
        font-size: 0.98rem;
        font-weight: 750;
    }

    .policy-card-heading p {
        margin: 4px 0 0;
        color: var(--policy-muted);
        font-size: 0.78rem;
    }

    .policy-client-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(240px, 1fr);
        align-items: end;
        gap: 14px;
    }

    .policy-client-select {
        min-width: 0;
    }

    .policy-client-facts {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .policy-fact {
        flex: 1 1 135px;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid var(--policy-border);
        border-radius: 8px;
        background: #f7f8fa;
        color: #555d68;
        font-size: 0.74rem;
    }

    .policy-fact strong {
        display: block;
        margin-top: 3px;
        color: var(--policy-ink);
        font-size: 0.82rem;
        overflow-wrap: anywhere;
    }

    .policy-other-client {
        flex: 1 1 100%;
        margin: 0;
        padding: 10px 12px;
        border: 1px dashed #dfe2e7;
        border-radius: 8px;
        background: #fff;
    }

    .policy-other-client .switch-label {
        color: #454b55;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
    }

    .policy-other-client .switch {
        margin: 0;
    }

    .policy-dates-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .policy-date-field label {
        display: block;
        margin-bottom: 7px;
        color: #373d46;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .policy-date-field input {
        min-height: 44px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        color: var(--policy-ink);
        font-size: 0.84rem;
        box-shadow: none;
    }

    .policy-date-field input:focus {
        border-color: #ed7373;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09);
    }

    .policy-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 15px;
        border: 1px solid var(--policy-border);
        border-radius: 10px;
        background: #f7f8fa;
    }

    .policy-workspace .modern-btn-success {
        border-color: var(--policy-red);
        background: var(--policy-red);
        color: #fff;
    }

    .policy-workspace .modern-btn-success:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    .policy-workspace .modern-btn-warning {
        border-color: #e8c77d;
        background: #fff;
        color: #72500b;
    }

    .policy-workspace .modern-btn-cancel:hover {
        border-color: #e4b7b7;
        background: #fff4f4;
        color: #a51616;
    }

    .policy-workspace .select2-container--default .select2-selection--single {
        height: 46px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
    }

    .policy-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--policy-ink);
        line-height: 44px;
    }

    .policy-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
        right: 7px;
    }

    @media (max-width: 991px) {
        .policy-panel-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .policy-client-grid {
            grid-template-columns: 1fr;
        }

        .policy-dates-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .policy-client-card,
        .policy-dates-card {
            padding: 16px;
        }

        .policy-step-actions {
            width: 100%;
        }

        .policy-step-actions .modern-btn {
            flex: 1 1 auto;
        }

        .policy-dates-grid {
            grid-template-columns: 1fr;
        }

        .policy-actions {
            flex-direction: column;
        }

        .policy-actions .modern-btn {
            width: 100%;
        }
    }
</style>

<div class="policy-workspace">
    <header class="policy-panel-heading">
        <div>
            <span class="policy-step-label">Étape 02 / 05</span>
            <h2>Configurer une police</h2>
            <p>Associez un client et définissez les dates de validité de sa couverture.</p>
        </div>
        <div class="policy-step-actions">
            <button onclick="$('#tab_client')[0].click();" type="button" class="modern-btn modern-btn-dark">
                <i class="ti ti-arrow-left" aria-hidden="true"></i> Clients
            </button>
            <button onclick="$('#tab_produits')[0].click();" type="button" class="modern-btn modern-btn-dark">
                Produits <i class="ti ti-arrow-right" aria-hidden="true"></i>
            </button>
        </div>
    </header>

    <section class="policy-client-card" aria-labelledby="policyClientTitle">
        <div class="policy-card-heading">
            <h3 id="policyClientTitle">Client concerné</h3>
            <p>Sélectionnez un client existant ou rattachez la police à un autre client.</p>
        </div>
        <div class="policy-client-grid">
            <div class="div_select_client policy-client-select">
                <label for="client_select" class="modern-label">Client *</label>
                <select id="client_select" class="select2 form-select form-select-lg">
                    <option value="0">Sélectionnez le client</option>
                    @foreach($clients as $value)
                    <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                    @endforeach
                </select>
            </div>
            <div class="policy-client-facts">
                <div class="div_nouveau_client policy-fact">
                    Compagnie
                    <strong>{{$nom_compagnie ?? ''}}</strong>
                </div>
                <div class="div_nouveau_client policy-fact">
                    Client
                    <strong>{{$nomcli_affiche ?? ''}}</strong>
                </div>
                @if($police_modif ?? '')
                <div class="div_nouveau_client policy-fact">
                    Police
                    <strong>{{$police_modif}}</strong>
                </div>
                @endif
                @if($police_interne_modif ?? '')
                <div class="div_nouveau_client policy-fact">
                    Police interne
                    <strong>{{$police_interne_modif}}</strong>
                </div>
                @endif
                <div class="div_select_autre_client policy-other-client">
                    <label class="switch switch-primary">
                        <input onclick="select_autre_client();" type="checkbox" class="switch-input" id="select_autre_client">
                        <span class="switch-toggle-slider">
                            <span class="switch-on"><i class="ti ti-check"></i></span>
                            <span class="switch-off"><i class="ti ti-x"></i></span>
                        </span>
                        <span class="switch-label">Autre client</span>
                    </label>
                </div>
            </div>
        </div>
    </section>

    <section class="policy-dates-card" aria-labelledby="policyDatesTitle">
        <div class="policy-card-heading">
            <h3 id="policyDatesTitle">Période de couverture</h3>
            <p>Indiquez les dates de saisie, d’adhésion et de validité de la police.</p>
        </div>
        <div class="policy-dates-grid">
            <div class="policy-date-field">
                <label for="date_saisie">Date de saisie *</label>
                <input autocomplete="off" class="form-control" type="date" id="date_saisie" value="{{$date_saisie_modif ?? ''}}" max="{{date('Y-m-d')}}">
            </div>
            <div class="policy-date-field">
                <label for="date_adhesion">Date d'adhésion *</label>
                <input autocomplete="off" class="form-control" type="date" id="date_adhesion" value="{{$datadh_modif ?? ''}}">
            </div>
            <div class="policy-date-field">
                <label for="date_effet">Date d'effet *</label>
                <input autocomplete="off" class="form-control" type="date" id="date_effet" value="{{$dateff_modif ?? ''}}">
            </div>
            <div class="policy-date-field">
                <label for="date_echeance">Date d'échéance *</label>
                <input autocomplete="off" class="form-control" type="date" id="date_echeance" value="{{$datech_modif ?? ''}}">
            </div>
        </div>
    </section>

    <div class="policy-actions">
        @if($numcli_modif ?? '')
        <div id="btn_modifie_police">
            <button onclick="modifier_police();" type="button" class="modern-btn modern-btn-warning">
                <i class='menu-icon tf-icons ti ti-edit'></i> Modifier la police
            </button>
            <button onclick="appelle_page('procedure_souscription');" type="button" class="modern-btn modern-btn-cancel">
                <i class='menu-icon tf-icons ti ti-x'></i> Annuler
            </button>
        </div>
        @else
        <div id="btn_enregistre_police">
            <button onclick="enregistrer_police();" type="button" class="modern-btn modern-btn-success">
                <i class='menu-icon tf-icons ti ti-check'></i> Enregistrer la police
            </button>
        </div>
        @endif
    </div>
</div>
<input type="hidden" id="numcli" value="{{$numcli ?? '0'}}">
<input type="hidden" id="numcli_modif" value="{{$numcli_modif ?? '0'}}">
<input type="hidden" id="police_modif" value="{{$police_modif ?? '0'}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
        if($('#numcli').val() != '0')
        {
                $(".div_select_client").hide(100);
                $(".div_nouveau_client").show(100);
                $(".div_select_autre_client").show(100);
        }else
        {
                $(".div_nouveau_client").hide(100);
                $(".div_select_client").show(100);
                $(".div_select_autre_client").hide(100);
        }
        function select_autre_client()
        {
                if($('#select_autre_client').is(':checked'))
                {
                        $(".div_nouveau_client").hide(100);
                        $(".div_select_client").show(100);
                }else
                {
                        $(".div_select_client").hide(100);
                        $(".div_nouveau_client").show(100);
                }
        }
</script>
