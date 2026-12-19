@php
    $f_ = fn ($n) => number_format((int) $n, 0, ',', '.');
    $debut = $d->periodconso.'-01';
    $fin_mois = date('Y-m-t', strtotime($debut));
    $max_soin = min($fin_mois, (string) $d->datdep);
    $ordre = array_keys(\App\Services\RemboursementIndividuel::STATUTS);
    $rang = array_search($d->statut, $ordre, true);
    $membres = $d->famille ? $d->famille->membres : collect();
    $principal = $d->famille->principal ?? null;
    $nom = $d->nom_principal ?: ($principal->nomassure ?? '—');
    $date_ = fn ($v) => $v ? date('d/m/Y', strtotime($v)) : '—';
@endphp

<div class="rg-card" id="ri_dossier" data-numrecep="{{ $d->numrecep }}">
    <div class="ri-bloc">
        <div class="ri-entete">
            <div>
                <h2>{{ $nom }}, {{ mb_strtolower(libelle_periode($d->periodconso)) }}@if($d->complement) (complémentaire)@endif</h2>
                <p>Dossier <strong>{{ $d->numrecep }}</strong> · règlement {{ $d->numregle }} · réf. {{ $d->refact }}<br>{{ $d->nomcli ?: 'Société introuvable' }}</p>
            </div>
            <div class="ri-montant">
                <small>{{ $d->statut === 'paye' ? 'Remboursé' : 'À rembourser' }}</small>
                <strong>{{ $f_($d->montpaye) }} <span>F CFA</span></strong>
            </div>
        </div>

        <ol class="ri-etapes" aria-label="Avancement du dossier">
            @foreach(\App\Services\RemboursementIndividuel::STATUTS as $code => $libelle)
                @php
                    $i = array_search($code, $ordre, true);
                    $fait = $i < $rang || $d->statut === 'paye';
                @endphp
                <li class="{{ $fait ? 'fait' : ($i === $rang ? 'encours' : '') }}" @if($i === $rang) aria-current="step" @endif>{{ $libelle }} @if($fait)<span class="visually-hidden">(fait)</span>@endif</li>
            @endforeach
        </ol>

        <dl class="ri-faits">
            <div><dt>Payé par l'assuré</dt><dd>{{ $f_($d->montantsin) }}</dd></div>
            <div><dt>Exclu</dt><dd class="{{ $d->montrejet > 0 ? 'rg-montant-rejet' : '' }}">{{ $f_($d->montrejet) }}</dd></div>
            <div><dt>Dépôt</dt><dd>{{ $date_($d->datdep) }}</dd></div>
            <div><dt>Médecin conseil</dt><dd>{{ $medecin ?: '—' }}</dd></div>
            <div><dt>Saisi par</dt><dd>{{ $d->saisi_par ?: '—' }}</dd></div>
            @if($d->user_valide)
                <div><dt>Validé par</dt><dd>{{ $d->user_valide }}</dd></div>
            @endif
        </dl>
    </div>

    <!-- Ce qu'il reste à faire, avant le détail -->
    @if($d->statut === 'saisi')
        <div class="ri-bloc">
            <div class="ri-note">
                <p><strong>Saisie terminée, en attente de validation.</strong> Le dossier se valide dans l'écran « Valider facture » avec le n° de règlement <strong>{{ $d->numregle }}</strong>.</p>
                <button type="button" class="rg-btn" onclick="window.VF_NUMREGLE = '{{ $d->numregle }}'; appelle_page('validation_factures', '', 'oui');"><i class="ti ti-shield-check" aria-hidden="true"></i> Aller le valider</button>
                <button type="button" class="rg-btn rg-btn--clair" onclick="ri_rouvrir()"><i class="ti ti-pencil" aria-hidden="true"></i> Remettre en saisie</button>
            </div>
        </div>
    @elseif($d->statut === 'paye')
        <div class="ri-bloc">
            <div class="ri-note ri-note--vert">
                <p><strong>Remboursement payé</strong> le {{ $date_($d->datecheq) }} ({{ $d->mode_paiement === 'mobile_money' ? 'mobile money' : 'caisse' }}, réf. {{ $d->numcheq ?: '—' }}).</p>
                <a class="rg-btn" target="_blank" rel="noopener" href="{{ url('imprime_quittance_reglement/'.$d->numregle) }}"><i class="ti ti-receipt" aria-hidden="true"></i> Quittance à faire signer</a>
            </div>
        </div>
    @elseif($d->statut === 'valide')
        <div class="ri-bloc">
            <div class="ri-note">
                <p><strong>Dossier validé le {{ $date_($d->datevalide) }}.</strong> Le remboursement de {{ $f_($d->montpaye) }} F CFA se paie à la caisse, règlement <strong>{{ $d->numregle }}</strong>.</p>
                @if($peut_payer && $d->matricule_principal)
                    <button type="button" class="rg-btn rg-btn--vert" onclick="ri_payer_a_la_caisse()"><i class="ti ti-cash" aria-hidden="true"></i> Payer à la caisse</button>
                @endif
            </div>
        </div>
    @endif

    @if($d->modifiable)
        <!-- Ajout d'un acte -->
        <div class="ri-bloc">
            <h3 class="ri-titre">Ajouter un acte</h3>
            <p class="ri-intro">Soins du {{ $date_($debut) }} au {{ $date_($max_soin) }} uniquement.</p>
            <form id="ri_form_acte" class="ri-saisie" novalidate onsubmit="event.preventDefault(); ri_ajouter_acte();">
                <div>
                    <fieldset>
                        <legend>Personne soignée</legend>
                        <div class="rg-grid">
                            <div class="rg-field rg-col-6">
                                <label for="ri_beneficiaire" class="form-label">Bénéficiaire des soins <span class="required">*</span></label>
                                <select id="ri_beneficiaire" class="form-select ri-s2">
                                    @foreach($membres as $m)
                                        <option value="{{ $m->matricule }}" data-codprod="{{ $m->codprod }}" @disabled($m->bloque)>{{ $m->nomassure }} ({{ (int) $m->numembr === 1 ? 'principal' : 'membre '.$m->numembr }}){{ $m->bloque ? ', '.mb_strtolower($m->motif_blocage) : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rg-field rg-col-3">
                                <label for="ri_datsoin" class="form-label">Date des soins <span class="required">*</span></label>
                                <input id="ri_datsoin" type="date" class="form-control" min="{{ $debut }}" max="{{ $max_soin }}">
                            </div>
                            <div class="rg-field rg-col-3">
                                <label for="ri_datfsoin" class="form-label">Fin (si plusieurs jours)</label>
                                <input id="ri_datfsoin" type="date" class="form-control" min="{{ $debut }}" max="{{ $max_soin }}">
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Soins</legend>
                        <div class="rg-grid">
                            <div class="rg-field rg-col-6">
                                <label for="ri_nature" class="form-label">Nature des soins <span class="required">*</span></label>
                                <select id="ri_nature" class="form-select ri-s2" data-recherche></select>
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="ri_garantie" class="form-label">Garantie <span class="required">*</span></label>
                                <select id="ri_garantie" class="form-select ri-s2" data-recherche></select>
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="ri_numbon" class="form-label">N° du bon <span class="required">*</span></label>
                                <input id="ri_numbon" type="text" class="form-control rg-reference" maxlength="30" autocomplete="off" placeholder="N° inscrit sur le bon">
                                <span class="rg-aide" id="ri_numbon_apercu">&nbsp;</span>
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="ri_affections" class="form-label">Affection(s), facultatif</label>
                                <select id="ri_affections" class="form-select ri-s2" data-recherche data-placeholder="Aucune" multiple>
                                    @foreach($affections as $a)
                                        <option value="{{ $a->codeaff }}">{{ $a->libaff }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Montants</legend>
                        <div class="rg-grid">
                            <div class="rg-field rg-col-4">
                                <label for="ri_montsoin" class="form-label">Montant payé (F CFA) <span class="required">*</span></label>
                                <input id="ri_montsoin" type="number" inputmode="numeric" min="1" step="1" class="form-control">
                            </div>
                            <div class="rg-field rg-col-4">
                                <label for="ri_montexcl" class="form-label">Montant exclu (F CFA)</label>
                                <input id="ri_montexcl" type="number" inputmode="numeric" min="0" step="1" class="form-control" value="0">
                            </div>
                            <div class="rg-field rg-col-4">
                                <label for="ri_taux" class="form-label">Taux (%)</label>
                                <input id="ri_taux" type="number" inputmode="numeric" min="0" max="100" step="1" class="form-control">
                                <span class="rg-aide">Taux de la garantie : <span id="ri_taux_produit">—</span></span>
                            </div>
                        </div>
                        <div class="rg-grid" id="ri_bloc_motif" style="margin-top: 12px;" hidden>
                            <div class="rg-field rg-col-6">
                                <label for="ri_code_motif" class="form-label">Motif de l'exclusion <span class="required">*</span></label>
                                <select id="ri_code_motif" class="form-select ri-s2" data-recherche>
                                    <option value="">Autre motif (à préciser)</option>
                                    @foreach($motifs as $mo)
                                        <option value="{{ $mo->code_motif }}">{{ $mo->libelle_motif }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="ri_motif" class="form-label">Précision du motif <span class="required">*</span></label>
                                <input id="ri_motif" type="text" class="form-control" maxlength="250">
                            </div>
                        </div>
                    </fieldset>
                </div>
                <aside class="ri-decompte" aria-label="Décompte de l'acte">
                    <dl>
                        <div><dt>Payé</dt><dd id="ri_apercu_paye">0</dd></div>
                        <div><dt>Exclu</dt><dd id="ri_apercu_excl">0</dd></div>
                        <div><dt>Base remboursable</dt><dd id="ri_base">0</dd></div>
                        <div><dt>Taux appliqué</dt><dd id="ri_apercu_taux">—</dd></div>
                        <div class="ri-decompte-total"><dt>Remboursé</dt><dd id="ri_apercu_remb">0 F CFA</dd></div>
                    </dl>
                    <button type="submit" class="rg-btn rg-btn--bloc" id="ri_bouton_acte"><i class="ti ti-plus" aria-hidden="true"></i> Ajouter l'acte</button>
                    <span class="rg-aide">Recalculé à l'enregistrement.</span>
                </aside>
            </form>
        </div>
    @endif

    <!-- Actes -->
    <div class="ri-bloc">
        <h3 class="ri-titre" style="margin-bottom: 14px;">{{ $d->bons->isEmpty() ? 'Actes' : $d->bons->count().' acte'.($d->bons->count() > 1 ? 's' : '') }}</h3>
        @if($d->bons->isEmpty())
            <div class="rg-vide"><i class="ti ti-receipt-off" aria-hidden="true"></i><strong>Aucun acte saisi</strong><span>Ajoutez les soins payés par l'assuré pendant {{ mb_strtolower(libelle_periode($d->periodconso)) }}.</span></div>
        @else
            <div class="rg-table-zone" style="max-height: 460px;">
                <table class="rg-table ri-table">
                    <thead>
                        <tr>
                            <th scope="col">Bénéficiaire</th><th scope="col">Soins</th><th scope="col">Garantie</th><th scope="col">N° bon</th>
                            <th scope="col" class="rg-num">Payé</th><th scope="col" class="rg-num">Exclu</th><th scope="col" class="rg-num">Taux</th><th scope="col" class="rg-num">Remboursé</th>
                            @if($d->modifiable)<th scope="col"><span class="visually-hidden">Action</span></th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($d->bons as $b)
                            <tr>
                                <td data-label="Bénéficiaire"><span><strong>{{ $b->nomassure ?: $b->matricule }}</strong><span class="rg-sous">{{ $b->matricule }}</span></span></td>
                                <td data-label="Soins"><span>{{ $date_($b->datsoin) }} @if($b->datfsoin && $b->datfsoin !== $b->datsoin)<span class="rg-sous">au {{ $date_($b->datfsoin) }}</span>@endif</span></td>
                                <td data-label="Garantie"><span>{{ $b->libgaran ?: $b->codgaran }}<span class="rg-sous">{{ $b->codgaran }}</span></span></td>
                                <td data-label="N° bon"><span class="rg-code">{{ $b->numbon }}</span></td>
                                <td class="rg-num" data-label="Payé">{{ $f_($b->montsoin) }}</td>
                                <td class="rg-num {{ $b->montexcl > 0 ? 'rg-montant-rejet' : '' }}" data-label="Exclu"><span>{{ $b->montexcl > 0 ? $f_($b->montexcl) : '—' }} @if($b->motif)<span class="rg-sous">{{ $b->motif }}</span>@endif</span></td>
                                <td class="rg-num" data-label="Taux">{{ (int) $b->tauxpol }} %</td>
                                <td class="rg-num rg-montant-paye" data-label="Remboursé">{{ $f_($b->montremb) }}</td>
                                @if($d->modifiable)
                                    <td><button type="button" class="ri-oter" title="Supprimer l'acte" aria-label="Supprimer l'acte {{ $b->numbon }}" onclick="ri_supprimer_acte({{ $b->id }}, '{{ $b->numbon }}')"><i class="ti ti-trash" aria-hidden="true"></i></button></td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">Total</td>
                            <td class="rg-num" data-label="Payé">{{ $f_($d->montantsin) }}</td>
                            <td class="rg-num {{ $d->montrejet > 0 ? 'rg-montant-rejet' : '' }}" data-label="Exclu">{{ $f_($d->montrejet) }}</td>
                            <td></td>
                            <td class="rg-num rg-montant-paye" data-label="Remboursé">{{ $f_($d->montpaye) }}</td>
                            @if($d->modifiable)<td></td>@endif
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif

        @if($d->modifiable)
            <div class="ri-actions">
                @if($d->bons->isEmpty())
                    <button type="button" class="rg-btn rg-btn--clair" onclick="ri_supprimer_dossier()"><i class="ti ti-trash" aria-hidden="true"></i> Supprimer ce dossier vide</button>
                @else
                    <button type="button" class="rg-btn rg-btn--vert" onclick="ri_cloturer()"><i class="ti ti-send" aria-hidden="true"></i> Terminer la saisie et envoyer à la validation</button>
                @endif
            </div>
        @endif
    </div>
</div>

<script>
    (function () {
        var numrecep = $('#ri_dossier').data('numrecep');
        var garanties = @json($garanties);

        function recharger(html) { $('#ri_zone_dossier').html(html); }
        RI.select2('#ri_dossier');

        window.ri_action = function (chemin, donnees, message) {
            return RI.post(chemin, $.extend({ numrecep: numrecep }, donnees || {}), function (html) {
                recharger(html);
                if (message) { RI.succes(message); }
            });
        };

        /* ---------- Formulaire d'acte ---------- */
        if ($('#ri_form_acte').length) {
            var $nature = $('#ri_nature'), $garantie = $('#ri_garantie');
            var liste = function () { return garanties[$('#ri_beneficiaire option:selected').data('codprod')] || []; };

            function remplir_natures() {
                var vues = {}, options = '<option value="">Sélectionnez</option>';
                liste().forEach(function (g) {
                    if (!vues[g.t]) { vues[g.t] = 1; options += '<option value="' + RI.echapper(g.t) + '">' + RI.echapper(g.n) + ' (' + g.x + ' %)</option>'; }
                });
                $nature.html(options).trigger('change.select2');
                remplir_garanties();
            }
            function remplir_garanties() {
                var t = $nature.val();
                var options = '<option value="">' + (t ? 'Sélectionnez la garantie' : 'Choisissez d\'abord la nature') + '</option>';
                liste().filter(function (g) { return g.t === t; }).forEach(function (g) {
                    options += '<option value="' + RI.echapper(g.c) + '" data-taux="' + g.x + '">' + RI.echapper(g.c + ' — ' + g.l) + '</option>';
                });
                $garantie.html(options).trigger('change.select2');
                // Une seule garantie dans la nature (ex. PRODPHAR) : présélectionnée
                var reelles = $garantie.find('option[value!=""]');
                if (reelles.length === 1) { $garantie.val(reelles.val()).trigger('change'); } else { appliquer_taux(); }
            }
            // Même format que l'ancienne saisie des bons : consultation = numéro + « C », 12 derniers caractères
            var TYPES_CONSULTATION = @json(\App\Services\RemboursementIndividuel::TYPES_BON_CONSULTATION);
            function numbon_enregistre() {
                var n = $('#ri_numbon').val().replace(/\s+/g, '').toUpperCase();
                if (!n) { return ''; }
                if (TYPES_CONSULTATION.indexOf(String($nature.val() || '').trim().toUpperCase()) !== -1) { return ('000000000000' + n + 'C').slice(-12); }
                if (/^(HOS|MAT|OPTIQ|CHIR|MEO|SOIN|REED|DENT|ANA|RADIO)\d{7}$/.test(n)) { return n; }
                return ('00000000000000' + n).slice(-14);
            }
            function apercu_numbon() {
                var n = numbon_enregistre();
                $('#ri_numbon_apercu').html(n ? 'Enregistré : <strong>' + RI.echapper(n) + '</strong>' : '&nbsp;');
            }
            $('#ri_numbon').on('input', apercu_numbon);
            $nature.on('change', apercu_numbon);

            function appliquer_taux() {
                var taux = $garantie.find('option:selected').data('taux');
                $('#ri_taux_produit').text(taux !== undefined ? taux + ' %' : '—');
                $('#ri_taux').val(taux !== undefined ? taux : '');
                apercu();
            }
            function apercu() {
                var soin = parseInt($('#ri_montsoin').val(), 10) || 0, excl = parseInt($('#ri_montexcl').val(), 10) || 0;
                var taux = parseInt($('#ri_taux').val(), 10) || 0, base = Math.max(0, soin - excl);
                $('#ri_apercu_paye').text(RI.format(soin));
                $('#ri_apercu_excl').text(excl > 0 ? '− ' + RI.format(excl) : '0');
                $('#ri_apercu_taux').text($('#ri_taux').val() === '' ? '—' : taux + ' %');
                $('#ri_base').text(RI.format(base));
                $('#ri_apercu_remb').text(RI.format(Math.round(base * taux / 100)) + ' F CFA');
                $('#ri_bloc_motif')[0].hidden = excl <= 0;
            }

            $('#ri_beneficiaire').on('change', remplir_natures);
            $nature.on('change', remplir_garanties);
            $garantie.on('change', appliquer_taux);
            $('#ri_montsoin, #ri_montexcl, #ri_taux').on('input', apercu);
            $('#ri_code_motif').on('change', function () { if ($(this).val()) { $('#ri_motif').val($(this).find('option:selected').text()).trigger('change'); } });
            $('#ri_datsoin').on('change', function () { $('#ri_datfsoin').attr('min', this.value || '{{ $debut }}'); });
            remplir_natures();
            RI.viser('#ri_datsoin');

            window.ri_ajouter_acte = function () {
                var excl = parseInt($('#ri_montexcl').val(), 10) || 0;
                var manque = !$('#ri_datsoin').val() ? ['#ri_datsoin', 'Saisissez la date des soins.']
                    : !$nature.val() ? ['#ri_nature', 'Choisissez la nature des soins.']
                    : !$garantie.val() ? ['#ri_garantie', 'Choisissez la garantie.']
                    : !$('#ri_numbon').val().trim() ? ['#ri_numbon', 'Saisissez le numéro du bon.']
                    : !(parseInt($('#ri_montsoin').val(), 10) > 0) ? ['#ri_montsoin', 'Saisissez le montant payé par l\'assuré.']
                    : (excl > 0 && !$('#ri_motif').val().trim()) ? ['#ri_motif', 'Indiquez le motif de l\'exclusion.'] : null;
                if (manque) { RI.signaler(manque[0], manque[1]); return; }
                var memo = { beneficiaire: $('#ri_beneficiaire').val(), datsoin: $('#ri_datsoin').val(), nature: $nature.val() };
                $('#ri_bouton_acte').prop('disabled', true);
                RI.post('acte/ajouter', {
                    numrecep: numrecep, matricule: memo.beneficiaire, datsoin: memo.datsoin, datfsoin: $('#ri_datfsoin').val(),
                    codgaran: $garantie.val(), numbon: $('#ri_numbon').val(), taux: $('#ri_taux').val(), montsoin: $('#ri_montsoin').val(), montexcl: excl,
                    motif: $('#ri_motif').val(), code_motif: $('#ri_code_motif').val(), affections: $('#ri_affections').val() || []
                }, function (html) {
                    recharger(html);
                    RI.succes('Acte ajouté.');
                    // Saisie en série : même bénéficiaire, même date et même nature pour l'acte suivant
                    $('#ri_beneficiaire').val(memo.beneficiaire).trigger('change');
                    $('#ri_datsoin').val(memo.datsoin).trigger('change');
                    $('#ri_nature').val(memo.nature).trigger('change');
                    RI.viser($('#ri_garantie').val() ? '#ri_numbon' : '#ri_garantie');
                }, function () { $('#ri_bouton_acte').prop('disabled', false); });
            };
        }

        window.ri_supprimer_acte = function (id, numbon) {
            Swal.fire({ icon: 'question', title: 'Supprimer l\'acte ' + numbon + ' ?', showCancelButton: true, confirmButtonText: 'Supprimer', cancelButtonText: 'Annuler', confirmButtonColor: '#d71920' })
                .then(function (c) { if (c.isConfirmed) { ri_action('acte/supprimer', { id: id }, 'Acte supprimé.'); } });
        };

        window.ri_cloturer = function () {
            Swal.fire({
                icon: 'question', title: 'Terminer la saisie ?',
                html: '{{ $d->bons->count() }} acte(s) · remboursement de <strong>{{ $f_($d->montpaye) }} F CFA</strong>.<br>Le dossier part à la validation.',
                showCancelButton: true, confirmButtonText: 'Oui, terminer', cancelButtonText: 'Continuer la saisie', confirmButtonColor: '#12805c', reverseButtons: true
            }).then(function (c) { if (c.isConfirmed) { ri_action('cloturer', {}, 'Saisie terminée : dossier envoyé à la validation.'); } });
        };

        window.ri_rouvrir = function () { ri_action('rouvrir', {}, 'Dossier remis en saisie.'); };

        window.ri_supprimer_dossier = function () {
            Swal.fire({ icon: 'warning', title: 'Supprimer ce dossier vide ?', showCancelButton: true, confirmButtonText: 'Supprimer', cancelButtonText: 'Annuler', confirmButtonColor: '#d71920' })
                .then(function (c) {
                    if (!c.isConfirmed) { return; }
                    RI.post('supprimer', { numrecep: numrecep }, function (r) { RI.succes(r.message); ri_fermer_dossier(); });
                });
        };

        /* ---------- Paiement : toujours par la caisse, ouverte sur ce règlement ---------- */
        window.ri_payer_a_la_caisse = function () {
            window.CS_REMBOURSEMENT = @json(['matricule' => $d->matricule_principal, 'nom' => $d->nom_principal, 'numregle' => $d->numregle]);
            appelle_page('encaissements', '', 'oui');
        };
    })();
</script>
