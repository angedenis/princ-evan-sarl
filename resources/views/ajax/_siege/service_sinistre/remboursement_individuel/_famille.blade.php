@php
    $f_ = fn ($n) => number_format((int) $n, 0, ',', '.');
    $actifs = $f->membres->where('bloque', false)->count();
    // Ce que l'ouverture va faire pour chaque mois : reprise du dossier non validé, ou dépôt complémentaire
    $mois = [];
    foreach ($f->dossiers as $d) {
        $mois[$d->periodconso] ??= ['ouvert' => null, 'statut' => null, 'valide' => false];
        if ((int) $d->valide !== 1) {
            $mois[$d->periodconso]['ouvert'] = $d->numrecep;
            $mois[$d->periodconso]['statut'] = mb_strtolower($d->libelle_statut);
        } else {
            $mois[$d->periodconso]['valide'] = true;
        }
    }
@endphp

<div class="rg-card">
    <div class="ri-bloc">
        <div class="ri-entete">
            <div>
                <h2>Famille de {{ $f->principal->nomassure ?? '—' }}</h2>
                <p>{{ $f->nomcli ?: 'Société introuvable' }} · famille n° {{ $f->numfam }}</p>
            </div>
        </div>
        @if(!$f->nomcli)
            <div class="ri-note" style="margin-top: 16px;"><p>Le produit de l'assuré n'est rattaché à aucune société : le dossier ne peut pas être ouvert. Corrigez le produit dans la production.</p></div>
        @elseif(!$actifs)
            <div class="ri-note" style="margin-top: 16px;"><p>Tous les membres de la famille sont suspendus ou retirés : aucun remboursement possible.</p></div>
        @endif
    </div>

    @if($f->nomcli && $actifs > 0)
        <div class="ri-bloc">
            <h3 class="ri-titre">Dépôt du mois</h3>
            <p class="ri-intro">Les soins de chaque mois se déposent dans le dossier de ce mois.</p>
            <form onsubmit="event.preventDefault(); ri_ouvrir_dossier_du_mois();">
                <div class="rg-grid">
                    <div class="rg-field rg-col-3">
                        <label for="ri_periode" class="form-label">Mois de consommation <span class="required">*</span></label>
                        <select id="ri_periode" class="form-select ri-s2">
                            @foreach($periodes as $p)
                                <option value="{{ $p }}">{{ libelle_periode($p) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-3">
                        <label for="ri_date_depot" class="form-label">Date de dépôt <span class="required">*</span></label>
                        <input id="ri_date_depot" type="date" class="form-control" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="rg-field rg-col-6">
                        <label for="ri_codmed" class="form-label">Médecin conseil <span class="required">*</span></label>
                        <select id="ri_codmed" class="form-select ri-s2">
                            <option value="">Sélectionnez</option>
                            @foreach($medecins as $m)
                                <option value="{{ $m->codmed }}" @selected((int) $m->codmed === (int) $medecin_defaut)>{{ $m->nomedecin }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="ri-info-mois" id="ri_info_mois" aria-live="polite" hidden><i class="ti ti-info-circle" aria-hidden="true"></i><div></div></div>
                <div class="form-check" id="ri_bloc_complementaire" style="margin: 14px 0 0;">
                    <input class="form-check-input" type="checkbox" id="ri_complementaire">
                    <label class="form-check-label" for="ri_complementaire" style="font-size: .84rem;">Dossier complémentaire (nouveau dépôt pour un mois déjà validé)</label>
                </div>
                <div class="ri-actions">
                    <button type="submit" class="rg-btn" id="ri_bouton_ouvrir"><i class="ti ti-folder-plus" aria-hidden="true"></i> <span>Ouvrir le dossier du mois</span></button>
                </div>
            </form>
        </div>
    @endif

    @if($f->dossiers->isNotEmpty())
        <div class="ri-bloc">
            <h3 class="ri-titre" style="margin-bottom: 14px;">Derniers dossiers de la famille</h3>
            <div class="rg-table-zone" style="max-height: 360px;">
                <table class="rg-table ri-table">
                    <thead><tr><th scope="col">Mois</th><th scope="col">Dossier</th><th scope="col">Dépôt</th><th scope="col">Statut</th><th scope="col" class="rg-num">Remboursé</th><th scope="col"><span class="visually-hidden">Action</span></th></tr></thead>
                    <tbody>
                        @foreach($f->dossiers as $d)
                            <tr class="ri-ligne-cliquable" onclick="ri_ouvrir_dossier('{{ $d->numrecep }}')">
                                <td data-label="Mois"><span><strong>{{ libelle_periode($d->periodconso) }}</strong>@if($d->complement)<span class="rg-sous">complémentaire</span>@endif</span></td>
                                <td data-label="Dossier"><span><span class="rg-code">{{ $d->numrecep }}</span><span class="rg-sous">Réf. {{ $d->refact }}</span></span></td>
                                <td data-label="Dépôt">{{ $d->datdep ? date('d/m/Y', strtotime($d->datdep)) : '—' }}</td>
                                <td data-label="Statut"><span class="ri-statut ri-statut--{{ $d->statut }}">{{ $d->libelle_statut }}</span></td>
                                <td class="rg-num rg-montant-paye" data-label="Remboursé">{{ $f_($d->montpaye) }}</td>
                                <td><button type="button" class="ri-ouvrir" aria-label="Ouvrir le dossier {{ $d->numrecep }}">Ouvrir <i class="ti ti-chevron-right" aria-hidden="true"></i></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<input type="hidden" id="ri_matricule_famille" value="{{ $f->principal->matricule ?? '' }}">

<script>
    (function () {
        var mois = @json((object) $mois), liste_complete = {{ $f->dossiers->count() < 12 ? 'true' : 'false' }};

        // Annonce ce que fera le bouton pour le mois choisi (le serveur reste seul juge)
        function annoncer() {
            var m = mois[$('#ri_periode').val()] || {}, texte = '';
            if (m.ouvert) { texte = 'Le dossier <strong>' + RI.echapper(m.ouvert) + '</strong> existe déjà pour ce mois (' + RI.echapper(m.statut) + ') : il sera repris.'; }
            else if (m.valide) { texte = 'Le dossier de ce mois est déjà validé. Pour un nouveau dépôt, cochez « Dossier complémentaire ».'; }
            $('#ri_info_mois').prop('hidden', !texte).find('div').html(texte);
            var utile = !m.ouvert && (!!m.valide || !liste_complete);
            $('#ri_bloc_complementaire').prop('hidden', !utile);
            if (!utile) { $('#ri_complementaire').prop('checked', false); }
            $('#ri_bouton_ouvrir span').text(m.ouvert ? 'Reprendre le dossier' : 'Ouvrir le dossier du mois');
        }

        RI.select2('#ri_zone_famille');
        $('#ri_periode').on('change', annoncer);
        if ($('#ri_periode').length) { annoncer(); }
    })();

    function ri_ouvrir_dossier_du_mois()
    {
        if (!$('#ri_date_depot').val()) { RI.signaler('#ri_date_depot', 'Saisissez la date de dépôt.'); return; }
        if (!$('#ri_codmed').val()) { RI.signaler('#ri_codmed', 'Sélectionnez le médecin conseil.'); return; }
        $('#ri_bouton_ouvrir').prop('disabled', true);
        RI.post('ouvrir', {
            matricule: $('#ri_matricule_famille').val(),
            periode: $('#ri_periode').val(),
            date_depot: $('#ri_date_depot').val(),
            codmed: $('#ri_codmed').val(),
            complementaire: $('#ri_complementaire').is(':checked') ? 1 : 0
        }, function (r) {
            RI.succes(r.message);
            ri_ouvrir_dossier(r.numrecep);
        }, function () { $('#ri_bouton_ouvrir').prop('disabled', false); });
    }
</script>
