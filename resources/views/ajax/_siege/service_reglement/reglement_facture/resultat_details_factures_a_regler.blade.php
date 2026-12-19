@php
    $nb_lignes = $groupes->sum(fn ($g) => $g->count());
    $f = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp

<div class="rg-card" id="bloc_paiement_reglement">
    <div class="rg-card-head">
        <div class="rg-icone"><i class="ti ti-wallet"></i></div>
        <div>
            <h2>3. Enregistrer le paiement</h2>
            <span>{{ count($numeros) }} règlement(s) · {{ $nb_lignes }} ligne(s) société · {{ $nompresta }}</span>
        </div>
        <div class="rg-head-fin">
            <span>Net à payer</span>
            <h2>{{ $f($total_paye) }} F CFA</h2>
        </div>
    </div>
    <div class="rg-card-body">
        <!-- Indicateurs -->
        <div class="rg-kpis">
            <div class="rg-kpi"><small>Règlements</small><strong>{{ count($numeros) }}</strong></div>
            <div class="rg-kpi"><small>Total déposé</small><strong>{{ $f($total_depose) }}</strong></div>
            <div class="rg-kpi rg-kpi--rejet"><small>Exclu / rejeté</small><strong>{{ $f($total_rejet) }}</strong></div>
            <div class="rg-kpi rg-kpi--net"><small>Net à payer (F CFA)</small><strong>{{ $f($total_paye) }}</strong></div>
        </div>

        <!-- Bénéficiaire -->
        <div class="rg-panel">
            <p class="rg-panel-titre"><i class="ti ti-user-check"></i> Bénéficiaire</p>
            <div class="rg-beneficiaire">
                <div><small>Prestataire</small><strong>{{ $codpresta }} - {{ $nompresta }}</strong></div>
                <div><small>Ordre (libellé du chèque)</small><strong>{{ $libelcheq ?: '—' }}</strong></div>
                <div><small>Adresse</small><strong>{{ $adresse ?: '—' }}</strong></div>
            </div>
        </div>

        <!-- Détail -->
        <div class="rg-panel">
            <p class="rg-panel-titre" style="cursor: pointer; margin-bottom: 0;" data-bs-toggle="collapse" data-bs-target="#detail_lignes_reglement" aria-expanded="false">
                <i class="ti ti-list-details"></i> Détail des factures
                <span class="rg-tag" style="margin-left: auto;">Afficher / masquer <i class="ti ti-chevron-down"></i></span>
            </p>
            <div class="collapse" id="detail_lignes_reglement">
                <div class="rg-table-zone" style="margin-top: 14px; max-height: 360px;">
                    <table class="rg-table">
                        <thead>
                            <tr>
                                <th>N° règlement</th>
                                <th>Société</th>
                                <th>N° facture</th>
                                <th>N° sinistre</th>
                                <th>Période</th>
                                <th class="rg-num">Déposé</th>
                                <th class="rg-num">Rejeté</th>
                                <th class="rg-num">Net à payer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($groupes as $numregle => $lignes)
                                @foreach($lignes as $l)
                                    <tr>
                                        <td><span class="rg-code">{{ $numregle }}</span></td>
                                        <td>{{ $l->nomcli }}</td>
                                        <td>{{ $l->refact }}</td>
                                        <td>{{ $l->numrecep }}</td>
                                        <td>{{ $l->periodconso }}</td>
                                        <td class="rg-num">{{ $f($l->montdepot) }}</td>
                                        <td class="rg-num rg-montant-rejet">{{ $l->montrejet > 0 ? $f($l->montrejet) : '—' }}</td>
                                        <td class="rg-num rg-montant-paye">{{ $f($l->montpaye) }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($remboursement_individuel)
            <!-- Remboursement individuel : circuit caisse historique -->
            <div class="rg-panel div_a_cacher_apres_validation">
                <p class="rg-panel-titre"><i class="ti ti-cash"></i> Remboursement individuel (caisse)</p>
                <div class="rg-grid">
                    <div class="rg-field rg-col-6">
                        <label for="banque" class="form-label">Banque <span class="required">*</span></label>
                        <select id="banque" class="select2 form-select">
                            <option value="0">Sélectionnez la banque</option>
                            @foreach($banques as $b)
                                <option value="{{ $b->codbanq }}">{{ $b->codbanq }} - {{ $b->libbanq }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-6">
                        <label for="date_remboursement" class="form-label">Date du remboursement</label>
                        <input class="form-control" type="date" id="date_remboursement" value="{{ date('Y-m-d') }}" readonly>
                    </div>
                </div>
                <input type="hidden" id="mandate" value="">
                <input type="hidden" id="numero_cheque" value="">
                <input type="hidden" id="nap" value="{{ $total_paye }}">
                <input type="hidden" id="libelcheq" value="{{ $libelcheq }}">
                <input type="hidden" id="codpresta_reglement" value="{{ $codpresta }}">
                <div id="div_valider_reglement" style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 16px;">
                    <button type="button" class="rg-btn rg-btn--clair" onclick="appelle_page('reglement_facture');"><i class="ti ti-x"></i> Annuler</button>
                    <button type="button" class="rg-btn rg-btn--vert" onclick="valider_reglement();"><i class="ti ti-check"></i> Valider le remboursement</button>
                </div>
            </div>
            <div id="div_lien_imprime_cheque" style="display: none;">
                <a id="lien_imprime_bordereau_reglement" target="_blank" href=""></a>
                <a id="lien_imprime_cheque" target="_blank" href=""></a>
            </div>
            <div id="retour_validation_reglement"></div>
        @else
            <!-- Mode de règlement -->
            <div class="rg-panel" id="panneau_mode_reglement">
                <p class="rg-panel-titre"><i class="ti ti-arrows-exchange"></i> Mode de règlement <span class="required" style="color: var(--rg-red);">*</span></p>

                <div class="rg-modes" role="radiogroup" aria-label="Mode de règlement">
                    <label class="rg-mode">
                        <input type="radio" name="mode_reglement" value="cheque" checked>
                        <span class="rg-mode-carte">
                            <i class="ti ti-writing-sign"></i>
                            <span><strong>Chèque</strong><span>Remis ensuite au prestataire</span></span>
                        </span>
                    </label>
                    <label class="rg-mode">
                        <input type="radio" name="mode_reglement" value="virement">
                        <span class="rg-mode-carte">
                            <i class="ti ti-building-bank"></i>
                            <span><strong>Virement</strong><span>Vers le compte du prestataire</span></span>
                        </span>
                    </label>
                    <label class="rg-mode">
                        <input type="radio" name="mode_reglement" value="mobile_money">
                        <span class="rg-mode-carte">
                            <i class="ti ti-device-mobile-dollar"></i>
                            <span><strong>Mobile money</strong><span>Orange, MTN, Moov, Wave</span></span>
                        </span>
                    </label>
                </div>

                <!-- Chèque -->
                <div class="rg-mode-champs rg-grid" data-mode="cheque">
                    <div class="rg-field rg-col-4">
                        <label for="cheque_banque" class="form-label">Banque émettrice <span class="required">*</span></label>
                        <select id="cheque_banque" class="select2 form-select">
                            <option value="">Sélectionnez la banque</option>
                            @foreach($banques as $b)
                                <option value="{{ $b->codbanq }}">{{ $b->libbanq }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-4">
                        <label for="cheque_reference" class="form-label">{{ $modes['cheque']['reference'] }} <span class="required">*</span></label>
                        <input id="cheque_reference" type="text" class="form-control rg-reference" maxlength="{{ $modes['cheque']['longueur'] }}" autocomplete="off" placeholder="Ex. : 0012345">
                    </div>
                    <div class="rg-field rg-col-4">
                        <label for="cheque_mandate" class="form-label">Mandaté (facultatif)</label>
                        <select id="cheque_mandate" class="select2 form-select" data-effacable="1">
                            <option value="">Aucun mandaté</option>
                            @foreach($procurations as $p)
                                <option value="{{ $p->cni }}">{{ $p->cni }} - {{ $p->nomproc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Virement -->
                <div class="rg-mode-champs rg-grid" data-mode="virement" hidden>
                    <div class="rg-field rg-col-6">
                        <label for="virement_banque" class="form-label">Banque émettrice <span class="required">*</span></label>
                        <select id="virement_banque" class="select2 form-select">
                            <option value="">Sélectionnez la banque</option>
                            @foreach($banques as $b)
                                <option value="{{ $b->codbanq }}">{{ $b->libbanq }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-6">
                        <label for="virement_reference" class="form-label">{{ $modes['virement']['reference'] }} <span class="required">*</span></label>
                        <input id="virement_reference" type="text" class="form-control rg-reference" maxlength="{{ $modes['virement']['longueur'] }}" autocomplete="off" placeholder="Référence portée sur l'avis de virement">
                    </div>
                </div>

                <!-- Mobile money -->
                <div class="rg-mode-champs rg-grid" data-mode="mobile_money" hidden>
                    <div class="rg-field rg-col-4">
                        <label for="mobile_operateur" class="form-label">Opérateur <span class="required">*</span></label>
                        <select id="mobile_operateur" class="select2 form-select">
                            <option value="">Sélectionnez l'opérateur</option>
                            @foreach($operateurs as $code => $libelle)
                                <option value="{{ $code }}">{{ $libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-4">
                        <label for="mobile_telephone" class="form-label">N° de téléphone du bénéficiaire <span class="required">*</span></label>
                        <input id="mobile_telephone" type="tel" class="form-control" maxlength="20" autocomplete="off" placeholder="Ex. : 0707000000">
                    </div>
                    <div class="rg-field rg-col-4">
                        <label for="mobile_reference" class="form-label">{{ $modes['mobile_money']['reference'] }} <span class="required">*</span></label>
                        <input id="mobile_reference" type="text" class="form-control rg-reference" maxlength="{{ $modes['mobile_money']['longueur'] }}" autocomplete="off" placeholder="ID reçu après le transfert">
                    </div>
                </div>

                <div class="rg-grid" style="margin-top: 14px;">
                    <div class="rg-field rg-col-4">
                        <label for="date_paiement" class="form-label">Date du règlement <span class="required">*</span></label>
                        <input id="date_paiement" type="date" class="form-control" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="rg-field rg-col-8">
                        <span class="rg-aide" id="aide_mode_reglement"></span>
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-end; margin-top: 18px;">
                    <button type="button" class="rg-btn rg-btn--clair" onclick="appelle_page('reglement_facture');"><i class="ti ti-x"></i> Annuler</button>
                    <button type="button" class="rg-btn rg-btn--vert" id="bouton_enregistrer_paiement" onclick="enregistrer_paiement_reglement();">
                        <i class="ti ti-check"></i> Enregistrer le règlement de {{ $f($total_paye) }} F CFA
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>if (window.rf_init_select2) { rf_init_select2('#div_affiche_details_reglement'); }</script>
@unless($remboursement_individuel)
<script>
    (function () {
        var numeros = @json($numeros);
        var total = {{ (int) $total_paye }};
        var aides = {
            cheque: 'Le chèque reste à remettre au prestataire : il apparaîtra dans « Remise de chèque ». Le chèque et le bordereau s\'impriment après l\'enregistrement.',
            virement: 'Le virement est considéré comme versé : les factures passent directement au statut « payé ». Le bordereau s\'imprime après l\'enregistrement.',
            mobile_money: 'Le transfert est considéré comme versé : les factures passent directement au statut « payé ». Vérifiez l\'ID de transaction sur le reçu de l\'opérateur.'
        };
        var format = function (n) { return Number(n).toLocaleString('fr-FR').replace(/ | /g, '.'); };
        var echapper = function (t) { return $('<div>').text(t).html(); };
        var mode_choisi = function () { return $('input[name="mode_reglement"]:checked').val(); };

        function afficher_champs_mode() {
            var mode = mode_choisi();
            $('.rg-mode-champs').each(function () { this.hidden = $(this).data('mode') !== mode; });
            $('#aide_mode_reglement').text(aides[mode]);
            $('.rg-mode-champs[data-mode="' + mode + '"] .rg-reference').trigger('focus');
        }
        $('input[name="mode_reglement"]').on('change', afficher_champs_mode);
        afficher_champs_mode();

        // Pas d'espace dans les références, en majuscules comme à l'enregistrement
        $('.rg-reference').on('input', function () {
            var pos = this.selectionStart;
            var v = this.value.replace(/\s+/g, '').toUpperCase();
            if (v !== this.value) { this.value = v; this.setSelectionRange(pos, pos); }
        });

        function erreur(champ, message) {
            Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">' + message + '</font>', showConfirmButton: true })
                .then(function () { $(champ).trigger('focus'); if ($(champ).hasClass('select2')) { $(champ).select2('open'); } });
            return null;
        }

        function collecter() {
            var mode = mode_choisi();
            var s = { mode: mode, numeros: numeros, date_paiement: $('#date_paiement').val() };
            var lignes = [['Mode', { cheque: 'Chèque', virement: 'Virement', mobile_money: 'Mobile money' }[mode]]];

            if (mode === 'cheque') {
                s.codbanq = $('#cheque_banque').val(); s.reference = $('#cheque_reference').val().trim(); s.mandate = $('#cheque_mandate').val();
                if (!s.codbanq) { return erreur('#cheque_banque', 'Sélectionnez la banque.'); }
                if (!s.reference) { return erreur('#cheque_reference', 'Saisissez le numéro du chèque.'); }
                lignes.push(['Banque', $('#cheque_banque option:selected').text()], ['N° du chèque', s.reference]);
                if (s.mandate) { lignes.push(['Mandaté', $('#cheque_mandate option:selected').text()]); }
            } else if (mode === 'virement') {
                s.codbanq = $('#virement_banque').val(); s.reference = $('#virement_reference').val().trim();
                if (!s.codbanq) { return erreur('#virement_banque', 'Sélectionnez la banque.'); }
                if (!s.reference) { return erreur('#virement_reference', 'Saisissez la référence du virement.'); }
                lignes.push(['Banque', $('#virement_banque option:selected').text()], ['Référence', s.reference]);
            } else {
                s.operateur = $('#mobile_operateur').val(); s.telephone = $('#mobile_telephone').val().trim(); s.reference = $('#mobile_reference').val().trim();
                if (!s.operateur) { return erreur('#mobile_operateur', 'Sélectionnez l\'opérateur.'); }
                if (s.telephone.replace(/[^0-9]/g, '').length < 8) { return erreur('#mobile_telephone', 'Saisissez le numéro de téléphone du bénéficiaire.'); }
                if (!s.reference) { return erreur('#mobile_reference', 'Saisissez l\'ID de la transaction.'); }
                lignes.push(['Opérateur', $('#mobile_operateur option:selected').text()], ['Téléphone', s.telephone], ['ID transaction', s.reference]);
            }

            if (!s.date_paiement) { return erreur('#date_paiement', 'Saisissez la date du règlement.'); }
            if (s.date_paiement > $('#date_paiement').attr('max')) { return erreur('#date_paiement', 'La date du règlement ne peut pas être dans le futur.'); }
            lignes.push(['Date', s.date_paiement.split('-').reverse().join('/')], ['Règlements', numeros.join(', ')]);

            s.recap = lignes;
            return s;
        }

        window.enregistrer_paiement_reglement = function () {
            var s = collecter();
            if (!s) { return; }

            var tableau = s.recap.map(function (l) {
                return '<tr><td style="padding:4px 10px;color:#707783;text-align:left;white-space:nowrap;">' + l[0] + '</td><td style="padding:4px 10px;text-align:left;font-weight:700;">' + echapper(l[1]) + '</td></tr>';
            }).join('');

            Swal.fire({
                icon: 'question',
                title: 'Confirmer le règlement ?',
                html: '<div style="font-size:1.6rem;font-weight:800;color:#12805c;margin-bottom:10px;">' + format(total) + ' F CFA</div>'
                    + '<table style="width:100%;font-size:.85rem;">' + tableau + '</table>'
                    + '<p style="margin-top:10px;font-size:.78rem;color:#707783;">Une fois enregistré, le règlement ne peut plus être modifié depuis cet écran.</p>',
                showCancelButton: true,
                confirmButtonText: 'Oui, enregistrer',
                cancelButtonText: 'Vérifier encore',
                confirmButtonColor: '#12805c',
                cancelButtonColor: '#707783',
                reverseButtons: true,
                focusCancel: true
            }).then(function (choix) {
                if (choix.isConfirmed) { envoyer(s); }
            });
        };

        function envoyer(s) {
            var bouton = $('#bouton_enregistrer_paiement');
            var libelle = bouton.html();
            bouton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Enregistrement…');

            var donnees = $.extend({}, s);
            delete donnees.recap;

            $.ajax({
                url: $('#action_enregistrer_paiement_reglement').val(),
                type: 'post',
                dataType: 'json',
                data: donnees,
                success: function (r) {
                    var liens = '<a class="rg-btn" target="_blank" href="' + r.bordereau_url + '"><i class="ti ti-printer"></i> Bordereau de règlement</a>';
                    if (r.cheque_url) {
                        liens += '<a class="rg-btn rg-btn--clair" target="_blank" href="' + r.cheque_url + '"><i class="ti ti-writing-sign"></i> Imprimer le chèque</a>';
                    }
                    liens += '<button type="button" class="rg-btn rg-btn--clair" onclick="recherche_factures_a_regler();"><i class="ti ti-refresh"></i> Autres règlements de ce prestataire</button>';

                    $('#bloc_liste_reglements').remove();
                    $('#bloc_paiement_reglement').replaceWith(
                        '<div class="rg-succes">'
                        + '<i class="ti ti-check"></i>'
                        + '<h3>Règlement enregistré : ' + format(r.montant) + ' F CFA par ' + echapper(r.libelle_mode.toLowerCase()) + '</h3>'
                        + '<p>Opération <strong>' + echapper(r.lot) + '</strong> · ' + r.numeros.length + ' règlement(s) : ' + echapper(r.numeros.join(', '))
                        + (r.mode === 'cheque' ? '<br>Le chèque est à remettre au prestataire (écran « Remise de chèque »).' : '<br>Les factures sont marquées payées.') + '</p>'
                        + '<div class="rg-succes-actions">' + liens + '</div>'
                        + '</div>'
                    );

                    window.open(r.bordereau_url, '_blank');
                    if (r.cheque_url) { window.open(r.cheque_url, '_blank'); }
                },
                error: function (x) {
                    bouton.prop('disabled', false).html(libelle);
                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">' + ((x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.') + '</font>',
                        showConfirmButton: true
                    });
                }
            });
        }
    })();
</script>
@endunless
