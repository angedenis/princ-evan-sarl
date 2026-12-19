<?php
    use App\Models\All_model;
    $all_model = new All_model();
    $mois_libelles = ['01' => 'JANVIER', '02' => 'FEVRIER', '03' => 'MARS', '04' => 'AVRIL', '05' => 'MAI', '06' => 'JUIN',
                      '07' => 'JUILLET', '08' => 'AOUT', '09' => 'SEPTEMBRE', '10' => 'OCTOBRE', '11' => 'NOVEMBRE', '12' => 'DECEMBRE'];
?>
<style>
    .sb-ajout { --sb-red: #d71920; --sb-ink: #20232a; --sb-muted: #707783; color: var(--sb-ink); }
    .sb-ajout .sb-ajout-tete {
        display: flex; align-items: flex-start; gap: 12px; padding: 18px 20px;
        background: radial-gradient(circle at 100% 0%, rgba(215, 25, 32, .24), transparent 42%), var(--sb-ink); color: #fff;
    }
    .sb-ajout .sb-ajout-tete small { display: block; color: #a7acb5; font-size: .66rem; font-weight: 800; letter-spacing: .12em; }
    .sb-ajout .sb-ajout-tete strong { display: block; margin-top: 2px; font-size: .95rem; }
    .sb-ajout .sb-ajout-tete .btn-close { margin-left: auto; filter: invert(1); opacity: .8; }
    .sb-ajout .offcanvas-body { padding: 18px 20px; }
    .sb-ajout .sb-grille { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 12px; }
    .sb-ajout .sb-plein { grid-column: 1 / -1; }
    .sb-ajout .form-label { display: block; margin-bottom: 6px; color: #666d78; font-size: .72rem; font-weight: 700; }
    .sb-ajout .form-label .required { color: var(--sb-red); }
    .sb-ajout .form-control, .sb-ajout .form-select { min-height: 42px; border-radius: 9px; font-size: .82rem; font-weight: 600; }
    .sb-ajout .form-control:focus, .sb-ajout .form-select:focus { border-color: var(--sb-red); box-shadow: 0 0 0 3px rgba(215, 25, 32, .11); }
    .sb-ajout .select2-container { width: 100% !important; }
    .sb-ajout #montant { color: #a90f16; font-size: .95rem; font-weight: 800; }
    .sb-ajout .sb-cases { display: flex; gap: 18px; }
    .sb-ajout .sb-cases label { display: inline-flex; align-items: center; gap: 7px; font-size: .8rem; font-weight: 700; cursor: pointer; }
    .sb-ajout .form-check-input:checked { border-color: var(--sb-red); background-color: var(--sb-red); }
    .sb-ajout .sb-btn {
        display: inline-flex; width: 100%; min-height: 46px; align-items: center; justify-content: center; gap: 8px; margin-top: 18px;
        border: 0; border-radius: 10px; background: var(--sb-red); color: #fff; font-size: .85rem; font-weight: 750;
    }
    .sb-ajout .sb-btn:hover { background: #a90f16; }
    .sb-ajout #div_message_erreur { margin: 14px 0 0; }
    .sb-ajout #conteneur_erreur { margin: 0; border-radius: 9px; font-size: .8rem; }
</style>

<div class="sb-ajout">
    <div class="sb-ajout-tete">
        <div>
            <small>NOUVELLE FACTURE</small>
            <strong>{{ $all_model->get_field_by_id('presta', 'nompresta', 'codpresta', $codpresta) }}</strong>
        </div>
        <button id="btn_ferme_offcanvas" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
    </div>
    <div id="div_body_offcanvas" class="offcanvas-body">
        <div class="sb-grille">
            <div class="sb-plein">
                <label for="numero_reglement" class="form-label">Numéro de règlement <span class="required">*</span></label>
                <select onchange="recupere_periode_facture();" id="numero_reglement" class="select2 form-select">
                    <option value="0">---</option>
                    @foreach ($numeros_reglement as $value)
                        @php
                            [$annee, $mois] = array_pad(explode('-', (string) $value->periodconso), 2, '');
                            $periodconso = ' ['.($mois_libelles[$mois] ?? $mois).' '.$annee.']';
                        @endphp
                        <option value="{{ $value->numregle }}|{{ $value->periodconso }}|{{ $periodconso }}">{{ $value->numregle }} {{ $periodconso }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sb-plein">
                <label for="libelle_periode_conso" class="form-label">Période de consommation</label>
                <input class="form-control" type="text" id="libelle_periode_conso" placeholder="Déduite du règlement" disabled>
                <span id="erreur_periode_cons"></span>
            </div>
            <div class="sb-plein">
                <label for="societe" class="form-label">Société <span class="required">*</span></label>
                <select id="societe" class="select2 form-select">
                    <option value="0">---</option>
                    @foreach ($clients as $value)
                        <option value="{{ $value->numcli }}">{{ $value->nomcli }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="montant" class="form-label">Montant déposé <span class="required">*</span></label>
                <input class="form-control" type="number" min="0" id="montant" placeholder="0">
            </div>
            <div>
                <label for="reference_facture" class="form-label">Référence <span class="required">*</span></label>
                <input class="form-control" type="text" id="reference_facture" placeholder="Référence de la facture">
            </div>
            <div class="sb-plein">
                <label for="type_facture" class="form-label">Type de facture <span class="required">*</span></label>
                <select id="type_facture" class="select2 form-select">
                    <option value="0">---</option>
                    @foreach ($typefacture as $value)
                        <option value="{{ $value->typfact }}">{{ $value->libfact }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="date_depot" class="form-label">Date de dépôt <span class="required">*</span></label>
                <input class="form-control" type="date" id="date_depot" value="{{ date('Y-m-d') }}">
            </div>
            <div>
                <label for="date_facture" class="form-label">Date de facture <span class="required">*</span></label>
                <input class="form-control" type="date" id="date_facture" value="{{ date('Y-m-d') }}">
            </div>
            <div class="sb-plein">
                <label for="medecin" class="form-label">Médecin <span class="required">*</span></label>
                <select id="medecin" class="select2 form-select">
                    <option value="0">---</option>
                    @foreach ($medecins as $value)
                        <option value="{{ $value->codmed }}">{{ $value->nomedecin }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sb-plein sb-cases">
                <label><input id="facture_complementaire" type="checkbox" class="form-check-input"> Complémentaire</label>
                <label><input id="facture_prefinancee" type="checkbox" class="form-check-input"> Préfinancée</label>
            </div>
        </div>

        <div id="div_message_erreur">
            <div id="conteneur_erreur" class="alert alert-danger" role="alert"></div>
        </div>
        <div id="div_btn_ajoute_sinistre">
            <button onclick="ajoute_sinistre('{{ $codpresta ?? '' }}');" type="button" class="sb-btn">
                <i class="ti ti-plus"></i> Ajouter la facture
            </button>
        </div>
    </div>
    <div id="div_loader_offcanvas"></div>
</div>
<input type="hidden" id="num_regle">
<input type="hidden" id="periode_conso">

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#div_message_erreur').hide();
    function recupere_periode_facture()
    {
        var parties = String($('#numero_reglement').val() || '').split('|');
        $('#num_regle').val(parties[0] || '');
        $('#periode_conso').val(parties[1] || '');
        $('#libelle_periode_conso').val(parties[2] || '');
    }
</script>
