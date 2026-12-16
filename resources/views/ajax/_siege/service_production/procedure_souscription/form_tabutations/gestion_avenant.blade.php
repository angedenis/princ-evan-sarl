
<style>
    .amendment-workspace {
        --amendment-ink: #171a20;
        --amendment-muted: #727985;
        --amendment-red: #df1010;
        --amendment-border: #e7e9ed;
        display: grid;
        gap: 20px;
        color: var(--amendment-ink);
    }

    .amendment-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 27px;
        border-radius: 12px;
        background: var(--amendment-ink);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .amendment-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: var(--amendment-red);
        content: "";
    }

    .amendment-step-label {
        display: inline-flex;
        margin-bottom: 8px;
        color: #ffb6b6;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .amendment-header h2 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.3rem, 2.2vw, 1.8rem);
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .amendment-header p {
        margin: 6px 0 0;
        color: #c3c7ce;
        font-size: 0.84rem;
    }

    .amendment-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0.6rem 0.9rem;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
        color: #353b45;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: none;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .amendment-header .amendment-button {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        border-color: #444951;
        background: #242830;
        color: #fff;
    }

    .amendment-header .amendment-button:hover {
        border-color: #666b73;
        background: #30343c;
        color: #fff;
    }

    .amendment-product-card,
    .amendment-form-card,
    .amendment-list-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--amendment-border);
        border-radius: 12px;
        background: #fff;
    }

    .amendment-product-card {
        display: grid;
        grid-template-columns: minmax(0, 0.8fr) minmax(0, 2fr);
        gap: 12px;
        padding: 16px;
        background: #f8f9fb;
    }

    .amendment-product-detail {
        min-width: 0;
        padding: 5px 12px;
        border-left: 2px solid #e2e4e8;
    }

    .amendment-product-detail:first-child {
        border-left-color: var(--amendment-red);
    }

    .amendment-product-detail span {
        display: block;
        margin-bottom: 4px;
        color: var(--amendment-muted);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .amendment-product-detail strong {
        display: block;
        color: var(--amendment-ink);
        font-size: 0.9rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .amendment-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
        align-items: start;
        gap: 20px;
    }

    .amendment-form-card {
        padding: 22px;
    }

    .amendment-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .amendment-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 10px;
        background: #fff1f1;
        color: var(--amendment-red);
        font-size: 1.2rem;
    }

    .amendment-section-heading h3 {
        margin: 0;
        color: var(--amendment-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .amendment-section-heading p {
        margin: 4px 0 0;
        color: var(--amendment-muted);
        font-size: 0.77rem;
    }

    .amendment-fields {
        display: grid;
        gap: 14px;
    }

    .amendment-field {
        min-width: 0;
    }

    .amendment-field label {
        display: block;
        margin-bottom: 6px;
        color: #373d46;
        font-size: 0.77rem;
        font-weight: 700;
    }

    .amendment-field input,
    .amendment-field select {
        min-height: 43px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        color: var(--amendment-ink);
        font-size: 0.83rem;
        box-shadow: none;
    }

    .amendment-field input:focus,
    .amendment-field select:focus {
        border-color: #ed7373;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09);
    }

    .amendment-workspace .select2-container--default .select2-selection--single {
        height: 43px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
    }

    .amendment-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--amendment-ink);
        line-height: 41px;
    }

    .amendment-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 41px;
        right: 7px;
    }

    .amendment-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--amendment-border);
    }

    .amendment-actions > div {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;
    }

    .amendment-button:hover {
        border-color: #bfc4cc;
        background: #f5f6f8;
        color: var(--amendment-ink);
    }

    .amendment-action-primary {
        border-color: var(--amendment-red);
        background: var(--amendment-red);
        color: #fff;
    }

    .amendment-action-primary:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    .amendment-action-edit {
        border-color: #e8c77d;
        color: #72500b;
    }

    .amendment-action-cancel,
    .amendment-action-delete {
        border-color: #e4b7b7;
        color: #a51616;
    }

    .amendment-list-card {
        padding: 20px;
    }

    .amendment-list-card .dataTables_wrapper {
        padding-top: 8px;
    }

    .amendment-table-scroll {
        overflow-x: auto;
        border: 1px solid var(--amendment-border);
        border-radius: 9px;
    }

    .amendment-table {
        width: 100%;
        min-width: 450px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .amendment-table thead th {
        padding: 12px 10px;
        border: 0;
        background: var(--amendment-ink);
        color: #fff;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .amendment-table tbody td {
        padding: 10px;
        border-top: 1px solid #eef0f3;
        background: #fff;
        color: #454b55;
        font-size: 0.78rem;
        vertical-align: middle;
        white-space: nowrap;
    }

    .amendment-table tbody tr:nth-child(even) td {
        background: #fafbfc;
    }

    .amendment-table tbody tr:hover td {
        background: #fff5f5;
    }

    .amendment-row-actions {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .amendment-icon-button {
        display: inline-grid;
        width: 32px;
        height: 32px;
        flex: 0 0 auto;
        place-items: center;
        padding: 0;
        border: 1px solid #dfe2e7;
        border-radius: 7px;
        background: #fff;
        color: #353b45;
        cursor: pointer;
    }

    .amendment-icon-button:hover {
        border-color: #f0aaaa;
        background: #fff1f1;
        color: #a51616;
    }

    .amendment-status-inactive {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #727985;
        font-size: 0.74rem;
        font-weight: 700;
    }

    .amendment-status-inactive::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #a5aab2;
        content: "";
    }

    .amendment-list-card .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 12px;
    }

    .amendment-list-card .dataTables_filter input {
        width: 130px;
        max-width: 100%;
        margin: 0;
        box-sizing: border-box;
        border: 1px solid #dfe2e7;
        border-radius: 7px;
    }

    .amendment-list-card .dataTables_paginate .paginate_button.current,
    .amendment-list-card .dataTables_paginate .paginate_button.current:hover {
        border-color: var(--amendment-red) !important;
        background: var(--amendment-red) !important;
        color: #fff !important;
    }

    @media (max-width: 991px) {
        .amendment-main-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .amendment-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .amendment-header .amendment-button {
            width: 100%;
        }

        .amendment-product-card {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .amendment-form-card,
        .amendment-list-card {
            padding: 16px;
        }

        .amendment-actions,
        .amendment-actions > div,
        .amendment-actions .amendment-button {
            width: 100%;
        }

        .amendment-actions > div {
            flex-direction: column;
        }
    }
</style>

<div class="amendment-workspace">
    <header class="amendment-header">
        <div>
            <span class="amendment-step-label">Étape 05 / 05</span>
            <h2>Gestion des avenants</h2>
            <p>Créez et suivez les périodes d’application de cet avenant.</p>
        </div>
        <button onclick="parametrage_carte('{{$codprod}}', '{{$libprod}}', '{{$numniv}}');" type="button" class="amendment-button">
            <i class="ti ti-arrow-left" aria-hidden="true"></i> Paramétrage des cartes
        </button>
    </header>

    <section class="amendment-product-card" aria-label="Produit concerné">
        <div class="amendment-product-detail">
            <span>Code produit</span>
            <strong>{{$codprod ?? ''}}</strong>
        </div>
        <div class="amendment-product-detail">
            <span>Produit</span>
            <strong>{{$libprod ?? ''}}</strong>
        </div>
    </section>

    <div class="amendment-main-grid">
        <section class="amendment-form-card" aria-labelledby="amendmentFormTitle">
            <div class="amendment-section-heading">
                <span class="amendment-icon"><i class="ti ti-calendar-plus" aria-hidden="true"></i></span>
                <div>
                    <h3 id="amendmentFormTitle">Nouvel avenant</h3>
                    <p>Choisissez son type, son statut et sa période.</p>
                </div>
            </div>

            <div class="amendment-fields">
                <div class="amendment-field">
                    <label for="type_avenant">Type d’avenant *</label>
                    <select id="type_avenant" class="select2 form-select form-select-lg">
                        <option value="0">Sélectionnez le type</option>
                        @foreach($type_avenant as $value)
                        <option value="{{$value->id}}">{{$value->libelle}} | {{$value->id}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="amendment-field">
                    <label for="actif">Statut</label>
                    <select id="actif" class="select2 form-select form-select-lg">
                        <option value="1">Actif</option>
                        <option value="0">Inactif</option>
                    </select>
                </div>
                <div class="amendment-field">
                    <label for="date_effet">Date d’effet *</label>
                    <input autocomplete="off" class="form-control" type="date" id="date_effet" value="">
                </div>
                <div class="amendment-field">
                    <label for="date_echeance">Date d’échéance *</label>
                    <input autocomplete="off" class="form-control" type="date" id="date_echeance" min="{{date('Y-m-d')}}">
                </div>
            </div>

            <div class="amendment-actions">
                <div id="boutons">
                    <button onclick="enregistrer_avenant();" type="button" class="amendment-button amendment-action-primary">
                        Enregistrer l’avenant <i class="ti ti-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div id="btn_modifier_avenant">
                    <button onclick="modifie_avenant();" type="button" class="amendment-button amendment-action-edit">
                        <i class="ti ti-edit" aria-hidden="true"></i> Modifier l’avenant
                    </button>
                    <button onclick="annule_modification_avenant();" type="button" class="amendment-button amendment-action-cancel">
                        <i class="ti ti-x" aria-hidden="true"></i> Annuler
                    </button>
                </div>
            </div>
        </section>

        <section class="amendment-list-card" aria-labelledby="amendmentListTitle">
            <div class="amendment-section-heading">
                <span class="amendment-icon"><i class="ti ti-history" aria-hidden="true"></i></span>
                <div>
                    <h3 id="amendmentListTitle">Historique des avenants</h3>
                    <p>Consultez et gérez les périodes enregistrées.</p>
                </div>
            </div>
            <div class="div_tableau_avenant" id="div_tableau_avenant">
                <div class="amendment-table-scroll">
                    <table id="div_tableau_affichage" class="table amendment-table">
                        <thead>
                            <tr>
                                <th>Actions</th>
                                <th>Date d’effet</th>
                                <th>Date d’échéance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($donnees_avenant as $value)
                            <tr>
                                <td>
                                    <div class="amendment-row-actions">
                                        <button onclick="supprime_la_ligne('avenant', 'idenreg', '{{$value->idenreg}}', 'gestion_avenant');" title="Supprimer l’avenant" aria-label="Supprimer l’avenant" type="button" class="amendment-icon-button"><i class="tf-icons ti ti-trash"></i></button>
                                        <button onclick="modifier_avenant('{{$value->numavt}}', '{{addslashes($value->actif)}}', '{{$value->dateff}}', '{{$value->datech}}', '{{$value->idenreg}}');" title="Modifier l’avenant" aria-label="Modifier l’avenant" type="button" class="amendment-icon-button"><i class="tf-icons ti ti-edit"></i></button>
                                        @if($value->actif == 1)
                                        <a href="{{config('app.url')}}imprimer_avenant/{{$value->numavt}}" target="_target" title="Imprimer l’avenant" aria-label="Imprimer l’avenant" class="amendment-icon-button">
                                            <i class="tf-icons ti ti-printer"></i>
                                        </a>
                                        @else
                                        <span class="amendment-status-inactive">Inactif</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{date_fr($value->dateff)}}</td>
                                <td>{{date_fr($value->datech)}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <a id="a_recharge_tab_avenant" style="display: none;" onclick="gestion_avenant('{{$codprod}}', '{{$libprod}}', '{{$numniv}}');"></a>
    <input type="hidden" id="codprod" value="{{$codprod ?? ''}}">
    <input type="hidden" id="id_avenant_modif" value="">
    <input type="hidden" id="action_modifie_avenant" value="{{('modifie_avenant')}}">
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
        $(document).ready(function() {
                $('#div_tableau_affichage').DataTable();
        });
        $('#btn_modifier_avenant').hide();
        function modifier_avenant(numavt, actif, dateff, datech, id_avenant_modif)
        {
                $('#type_avenant').val(numavt).trigger('change');
                $('#actif').val(actif).trigger('change');
                $('#date_effet').val(dateff);
                $('#date_echeance').val(datech);
                $('#id_avenant_modif').val(id_avenant_modif);
                $('#btn_modifier_avenant').show(150);
                $('#boutons').hide(150);
        }
        function annule_modification_avenant()
        {
                $('#type_avenant').val('0').trigger('change');
                $('#actif').val('1').trigger('change');
                $('#date_effet').val('');
                $('#date_echeance').val('');
                $('#id_avenant_modif').val('');
                $('#btn_modifier_avenant').hide(150);
                $('#boutons').show(150);
        }
</script>
