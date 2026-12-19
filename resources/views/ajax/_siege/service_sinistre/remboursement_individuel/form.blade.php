@include('ajax._siege.partials.style_reglement')
@include('ajax._siege.service_sinistre.remboursement_individuel._style')
@php $f_ = fn ($n) => number_format((int) $n, 0, ',', '.'); @endphp

<div class="container-xxl flex-grow-1 container-p-y reglement-factures" id="page_remboursement_individuel">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'remboursement_individuel',
        'titre' => $bandeau,
        'sous_titre' => 'Un dossier par famille et par mois de consommation : dépôt, contrôle, puis paiement par la caisse.',
        'icone' => 'user-dollar',
        'onglets' => false,
        'rubrique' => 'Remboursements',
    ])

    <div class="ri-onglets" role="tablist" aria-label="Remboursement individuel">
        <button type="button" class="ri-onglet {{ $onglet === 'depot' ? 'actif' : '' }}" id="ri_onglet_depot" data-onglet="depot" role="tab" aria-controls="ri_panneau_depot" aria-selected="{{ $onglet === 'depot' ? 'true' : 'false' }}" tabindex="{{ $onglet === 'depot' ? 0 : -1 }}"><i class="ti ti-file-plus" aria-hidden="true"></i> Nouveau dépôt</button>
        <button type="button" class="ri-onglet {{ $onglet === 'suivi' ? 'actif' : '' }}" id="ri_onglet_suivi" data-onglet="suivi" role="tab" aria-controls="ri_panneau_suivi" aria-selected="{{ $onglet === 'suivi' ? 'true' : 'false' }}" tabindex="{{ $onglet === 'suivi' ? 0 : -1 }}">
            <i class="ti ti-list-check" aria-hidden="true"></i> Suivi des dossiers
            <span class="rg-tag" id="compteur_a_payer" title="Dossiers validés à payer">{{ $f_($compteurs['valide']) }} à payer</span>
        </button>
    </div>

    <!-- ===== Nouveau dépôt ===== -->
    <div data-panneau="depot" id="ri_panneau_depot" role="tabpanel" aria-labelledby="ri_onglet_depot" @if($onglet !== 'depot') hidden @endif>
        <div class="rg-card">
            <div class="ri-bloc">
                <h2 class="ri-titre">Retrouver l'assuré</h2>
                <p class="ri-intro">La société et la famille sont reprises automatiquement.</p>
                <form class="ri-recherche" role="search" onsubmit="event.preventDefault(); ri_rechercher_assures();">
                    <div class="rg-field">
                        <label for="ri_texte" class="form-label">Matricule (même partiel) ou nom de l'assuré</label>
                        <input id="ri_texte" type="text" class="form-control rg-reference" autocomplete="off" placeholder="Ex. : S00061004642301 ou KOUASSI">
                    </div>
                    <button type="submit" class="rg-btn" id="ri_bouton_recherche"><i class="ti ti-search" aria-hidden="true"></i> Rechercher</button>
                </form>
                <button type="button" class="ri-lien" id="ri_autres" hidden></button>
                <div class="ri-resultats" id="ri_resultats" aria-live="polite" hidden></div>
            </div>
        </div>
        <div id="ri_zone_famille"></div>
    </div>

    <!-- ===== Suivi ===== -->
    <div data-panneau="suivi" id="ri_panneau_suivi" role="tabpanel" aria-labelledby="ri_onglet_suivi" @if($onglet !== 'suivi') hidden @endif>
        <div class="rg-card">
            <div class="ri-bloc">
                <input type="hidden" id="ri_f_statut" value="{{ $statut_defaut }}">
                <div class="ri-filtres" role="group" aria-label="Filtrer par statut">
                    <button type="button" class="ri-filtre" data-statut="" aria-pressed="{{ $statut_defaut === '' ? 'true' : 'false' }}"><span>Tous</span><strong data-compteur="">{{ $f_(array_sum($compteurs)) }}</strong></button>
                    @foreach($statuts as $code => $libelle)
                        <button type="button" class="ri-filtre" data-statut="{{ $code }}" aria-pressed="{{ $code === $statut_defaut ? 'true' : 'false' }}"><span>{{ $libelle }}</span><strong data-compteur="{{ $code }}">{{ $f_($compteurs[$code]) }}</strong></button>
                    @endforeach
                </div>
                <form onsubmit="event.preventDefault(); ri_charger_suivi(1);">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-3">
                            <label for="ri_f_periode" class="form-label">Mois de consommation</label>
                            <select id="ri_f_periode" class="form-select ri-s2" onchange="ri_charger_suivi(1);">
                                <option value="{{ \App\Services\RemboursementIndividuel::PERIODE_RECENTE }}" selected>Depuis {{ mb_strtolower(libelle_periode(min($periodes))) }}</option>
                                <option value="">Toutes les années</option>
                                @foreach($periodes as $p)
                                    <option value="{{ $p }}">{{ libelle_periode($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rg-field rg-col-7">
                            <label for="ri_f_texte" class="form-label">Assuré, matricule, n° de dossier ou de règlement</label>
                            <input id="ri_f_texte" type="search" class="form-control" autocomplete="off" placeholder="Rechercher…">
                        </div>
                        <div class="rg-field rg-col-2">
                            <button type="submit" class="rg-btn rg-btn--bloc"><i class="ti ti-search" aria-hidden="true"></i> Rechercher</button>
                        </div>
                    </div>
                </form>
                <div id="ri_zone_suivi" style="margin-top: 20px;" aria-live="polite"></div>
            </div>
        </div>
    </div>

    <!-- ===== Dossier ouvert : remplace la recherche ou le suivi le temps du travail ===== -->
    <div id="ri_vue_dossier" hidden>
        <button type="button" class="ri-lien" id="ri_retour" style="margin: -8px 0 8px;" onclick="ri_fermer_dossier();"><i class="ti ti-arrow-left" aria-hidden="true"></i> <span></span></button>
        <div id="ri_zone_dossier"></div>
    </div>
</div>

<input type="hidden" id="ri_url" value="{{ url('remboursement_individuel') }}">

<script>
    (function () {
        window.RI = {
            page_suivi: 1,
            url: function (chemin) { return $('#ri_url').val() + '/' + chemin; },
            format: function (n) { return String(Math.round(Number(n) || 0)).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); },
            echapper: function (t) { return $('<div>').text(t == null ? '' : t).html(); },
            chargement: '<div class="rg-chargement" role="status"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div><span class="visually-hidden">Chargement…</span></center></div>',
            erreur: function (x) {
                if (x && x.statusText === 'abort') { return; }
                var m = (x && x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.';
                Swal.fire({ icon: x && x.status && x.status < 500 ? 'warning' : 'error', title: '<font style="font-size: 12pt;">' + RI.echapper(m) + '</font>' });
            },
            succes: function (m) { Swal.fire({ toast: true, position: 'top-end', timer: 3500, showConfirmButton: false, icon: 'success', title: m }); },
            post: function (chemin, donnees, ok, fin) {
                return $.ajax({ url: RI.url(chemin), type: 'post', data: donnees })
                    .done(ok).fail(RI.erreur).always(fin || function () {});
            },
            // Select2 initialisé ici : pas de dépendance au fichier forms-selects.js, absent selon l'adresse du serveur
            select2: function (portee) {
                $(portee).find('select.ri-s2').each(function () {
                    var $s = $(this);
                    if ($s.data('select2')) { return; }
                    if (!$s.parent().hasClass('position-relative')) { $s.wrap('<div class="position-relative"></div>'); }
                    $s.select2({
                        width: '100%',
                        dropdownParent: $s.parent(),
                        placeholder: $s.data('placeholder'),
                        // Garanties : toujours avec recherche ; ailleurs seulement si la liste est longue
                        minimumResultsForSearch: $s.is('[data-recherche]') || $s.find('option').length > 13 ? 0 : Infinity,
                        language: { noResults: function () { return 'Aucun résultat'; }, searching: function () { return 'Recherche…'; } }
                    });
                });
            },
            viser: function (sel) {
                var $c = $(sel), $s2 = $c.data('select2') ? $c.next('.select2-container').find('.select2-selection') : $c;
                if ($s2.length) { $s2[0].focus({ preventScroll: true }); $s2[0].scrollIntoView({ block: 'nearest' }); }
            },
            // Message sous le champ concerné, retiré dès que le champ change
            signaler: function (sel, message) {
                var $c = $(sel), $champ = $c.closest('.rg-field'), id = $c.attr('id') + '_erreur';
                $champ.find('.ri-erreur').remove();
                $champ.addClass('ri-invalide').append('<span class="ri-erreur" role="alert" id="' + id + '">' + RI.echapper(message) + '</span>');
                $c.attr({ 'aria-invalid': 'true', 'aria-describedby': id }).one('input change', function () {
                    $c.removeAttr('aria-invalid aria-describedby'); $champ.removeClass('ri-invalide').find('.ri-erreur').remove();
                });
                RI.viser(sel);
            },
            onglet: function () { return $('.ri-onglet.actif').data('onglet'); },
            haut: function (sel) { var e = $(sel); if (e.length) { $('html, body').stop().animate({ scrollTop: Math.max(0, e.offset().top - 90) }, 200); } },
            // Un seul espace de travail à la fois : l'onglet en cours, ou le dossier ouvert depuis cet onglet
            afficher: function (dossier) {
                var o = RI.onglet();
                $('[data-panneau]').each(function () { this.hidden = dossier || $(this).data('panneau') !== o; });
                $('#ri_vue_dossier')[0].hidden = !dossier;
                $('#ri_retour span').text(o === 'suivi' ? 'Retour au suivi' : ($('#ri_matricule_famille').length ? 'Retour à la famille' : 'Retour à la recherche'));
            },
            activer: function (o) {
                $('.ri-onglet').each(function () {
                    var actif = $(this).data('onglet') === o;
                    $(this).toggleClass('actif', actif).attr({ 'aria-selected': actif, tabindex: actif ? 0 : -1 });
                });
                $('#ri_zone_dossier').html('');
                RI.afficher(false);
                if (o === 'suivi') { ri_charger_suivi(RI.page_suivi); }
            }
        };

        $('.ri-onglet').on('click', function () {
            RI.activer($(this).data('onglet'));
            if (RI.onglet() === 'depot' && !$('#ri_matricule_famille').length) { $('#ri_texte').trigger('focus'); }
        }).on('keydown', function (e) {
            if (['ArrowLeft', 'ArrowRight'].indexOf(e.key) === -1) { return; }
            e.preventDefault();
            var $autre = $('.ri-onglet').not(this).first();
            RI.activer($autre.data('onglet')); $autre.trigger('focus');
        });

        $('.ri-filtre').on('click', function () {
            $('.ri-filtre').attr('aria-pressed', 'false'); $(this).attr('aria-pressed', 'true');
            $('#ri_f_statut').val($(this).data('statut'));
            ri_charger_suivi(1);
        });

        $('#ri_autres').on('click', function () { this.hidden = true; $('#ri_resultats')[0].hidden = false; });

        RI.select2('#page_remboursement_individuel');
        if (RI.onglet() === 'suivi') { ri_charger_suivi(1); } else { $('#ri_texte').trigger('focus'); }
    })();

    // Arrivée depuis la caisse (« Terminer la saisie »)
    $(function () {
        if (!window.RI_DOSSIER) { return; }
        var numrecep = window.RI_DOSSIER;
        window.RI_DOSSIER = null;
        ri_ouvrir_dossier(numrecep);
    });

    function ri_rechercher_assures()
    {
        var texte = $('#ri_texte').val().trim();
        if (texte.length < 3) { RI.signaler('#ri_texte', 'Saisissez au moins 3 caractères.'); return; }
        $('#ri_bouton_recherche').prop('disabled', true);
        $('#ri_autres')[0].hidden = true;
        $('#ri_zone_famille').html('');
        $('#ri_resultats').html(RI.chargement)[0].hidden = false;
        RI.post('assures', { texte: texte }, function (r) {
            if (!r.assures.length) {
                $('#ri_resultats').html('<div class="rg-vide"><i class="ti ti-user-question" aria-hidden="true"></i><strong>Aucun assuré trouvé</strong><span>Vérifiez le matricule ou l\'orthographe du nom.</span></div>');
                return;
            }
            $('#ri_resultats').html(r.assures.map(function (a) {
                var retire = a.retire == 1, bloque = a.suspendu == 1 || retire;
                return '<button type="button" class="ri-assure" data-matricule="' + RI.echapper(a.matricule) + '">'
                    + '<span><strong>' + RI.echapper(a.nomassure) + '</strong><small>' + RI.echapper(a.matricule) + '</small></span>'
                    + '<span>' + RI.echapper(a.nomcli || '—') + (bloque ? ' <span class="ri-statut ri-statut--valide">' + (retire ? 'Retiré' : 'Suspendu') + '</span>' : '') + '</span>'
                    + '<i class="ti ti-chevron-right" aria-hidden="true"></i></button>';
            }).join('')).find('.ri-assure').on('click', function () { ri_ouvrir_famille($(this).attr('data-matricule')); });
            $('#ri_autres').html('<i class="ti ti-list" aria-hidden="true"></i> Revoir les ' + r.assures.length + ' résultats').data('n', r.assures.length);
            if (r.assures.length === 1) { ri_ouvrir_famille(r.assures[0].matricule); }
        }, function () { $('#ri_bouton_recherche').prop('disabled', false); }).fail(function () { $('#ri_resultats').html('')[0].hidden = true; });
    }

    function ri_ouvrir_famille(matricule)
    {
        $('#ri_resultats')[0].hidden = true;
        $('#ri_autres')[0].hidden = !($('#ri_autres').data('n') > 1);
        $('#ri_zone_famille').html(RI.chargement);
        return RI.post('famille', { matricule: matricule }, function (html) {
            $('#ri_zone_famille').html(html);
            if (RI.onglet() === 'depot' && $('#ri_vue_dossier')[0].hidden) { RI.haut('#ri_zone_famille'); }
        }).fail(function () {
            $('#ri_zone_famille').html('');
            $('#ri_resultats')[0].hidden = false; $('#ri_autres')[0].hidden = true;
        });
    }

    function ri_ouvrir_dossier(numrecep)
    {
        $('#ri_zone_dossier').html(RI.chargement);
        RI.afficher(true);
        RI.post('dossier', { numrecep: numrecep }, function (html) {
            $('#ri_zone_dossier').html(html);
            RI.haut('#ri_vue_dossier');
        }).fail(function () { $('#ri_zone_dossier').html(''); RI.afficher(false); });
    }

    // Retour à l'écran d'origine, rechargé : le dossier a pu changer de statut ou de montant
    function ri_fermer_dossier()
    {
        $('#ri_zone_dossier').html('');
        RI.afficher(false);
        if (RI.onglet() === 'suivi') { ri_charger_suivi(RI.page_suivi); }
        else if ($('#ri_matricule_famille').val()) { ri_ouvrir_famille($('#ri_matricule_famille').val()); }
        RI.haut('#page_remboursement_individuel');
    }

    function ri_charger_suivi(page)
    {
        RI.page_suivi = page || 1;
        if (RI.requete_suivi) { RI.requete_suivi.abort(); }
        $('#ri_zone_suivi').html(RI.chargement);
        var requete = RI.requete_suivi = RI.post('suivi', { statut: $('#ri_f_statut').val(), periode: $('#ri_f_periode').val(), texte: $('#ri_f_texte').val(), page: RI.page_suivi }, function (html) {
            $('#ri_zone_suivi').html(html);
        });
        requete.fail(function (x) { if (x.statusText !== 'abort') { $('#ri_zone_suivi').html(''); } });
    }
</script>
