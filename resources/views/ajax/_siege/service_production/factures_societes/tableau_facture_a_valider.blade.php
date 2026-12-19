@php
    $libelles_periodes = [1 => 'mensuelle', 3 => 'trimestrielle', 6 => 'semestrielle', 12 => 'annuelle'];
    $libelle_periode = $libelles_periodes[(int) $periode] ?? '';
    $noms_mois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    $f = fn ($n) => number_format((float) $n, 0, ',', '.');

    $effectif_actif = 0;
    $effectif_retrait = 0;
    $cumul_cotisation = 0;
    $cumul_surcotisation = 0;
    $cumul_adhesion = 0;
    $lignes = [];

    // Frais supplémentaires déjà saisis puis assurés de la société ; un assuré retiré n'est pas facturé
    foreach ([$donnees_frais_supplementaires, $donnees_facture_societes] as $groupe) {
        foreach ($groupe as $value) {
            $actif = ($value->datret == '0000-00-00') || ($value->datret == '');
            $cotisation = $actif ? $value->primbase * $periode : 0;
            $surcotisation = $actif ? ($value->montmajautre + $value->montmaj + ($value->majoration_acpci ?? 0)) * $periode : 0;
            $adhesion = $actif ? $value->adhesion : 0;
            $cumul_cotisation += $cotisation;
            $cumul_surcotisation += $surcotisation;
            $cumul_adhesion += $adhesion;
            $actif ? $effectif_actif++ : $effectif_retrait++;
            $lignes[] = (object) [
                'actif' => $actif, 'retrait' => $actif ? '' : date_fr($value->datret),
                'nom' => $value->nomassure, 'produit' => $value->libprod,
                'cotisation' => $cotisation, 'surcotisation' => $surcotisation, 'adhesion' => $adhesion,
                'total' => $cotisation + $surcotisation + $adhesion,
            ];
        }
    }
    $montant_facture = $cumul_cotisation + $cumul_surcotisation + $cumul_adhesion;
@endphp

@if(count($lignes) === 0)
    <div class="rg-vide"><i class="ti ti-users"></i><strong>Aucun assuré à facturer</strong><span>Cette société n'a aucun assuré principal enregistré.</span></div>
@else
    {{-- Récapitulatif avant la liste : le montant et la création restent visibles sans défiler --}}
    <div class="fs-recap">
        <div class="fs-recap-total">
            <small>Montant de la facture {{ $libelle_periode }}</small>
            <strong>{{ $f($montant_facture) }} <span>F CFA</span></strong>
        </div>
        <dl class="fs-recap-detail">
            <div><dt>Cotisations</dt><dd>{{ $f($cumul_cotisation) }}</dd></div>
            <div><dt>Surcotisations</dt><dd>{{ $f($cumul_surcotisation) }}</dd></div>
            <div><dt>Droits d'adhésion</dt><dd>{{ $f($cumul_adhesion) }}</dd></div>
            <div><dt>Assurés facturés</dt><dd>{{ $f($effectif_actif) }}</dd></div>
        </dl>
    </div>

    @if($montant_facture != 0)
        <div class="fs-validation">
            <div class="rg-field">
                <label for="mois_facture" class="form-label">{{ $periode == 1 ? 'Mois de la facture' : 'Premier mois de la facture' }} <span class="required">*</span></label>
                <select id="mois_facture" class="select2 form-select">
                    <option value="0">Sélectionnez le mois</option>
                    @foreach($noms_mois as $i => $nom)
                        <option value="{{ $i + 1 }}">{{ $nom }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="rg-btn" onclick="fs_confirmer_facture();"><i class="ti ti-check" aria-hidden="true"></i> Créer la facture</button>
        </div>
    @else
        <div class="fs-note"><i class="ti ti-info-circle" aria-hidden="true"></i> Le montant est nul : la facture ne peut pas être créée. Vérifiez les tarifs de base.</div>
    @endif

    <div class="fs-outils">
        <div class="fs-filtres" role="group" aria-label="Filtrer les assurés">
            <button type="button" class="fs-filtre active" data-filtre="actif" aria-pressed="true">Facturés <b>{{ $f($effectif_actif) }}</b></button>
            <button type="button" class="fs-filtre" data-filtre="retire" aria-pressed="false">Retirés <b>{{ $f($effectif_retrait) }}</b></button>
            <button type="button" class="fs-filtre" data-filtre="" aria-pressed="false">Tous <b>{{ $f(count($lignes)) }}</b></button>
        </div>
        <input type="search" id="fs_recherche" class="form-control" placeholder="Nom ou produit" aria-label="Rechercher un assuré">
    </div>

    <div class="rg-table-zone">
        <table id="tableau_facture" class="rg-table">
            <thead>
                <tr>
                    <th>Assuré</th>
                    <th>Produit</th>
                    <th class="rg-num">Cotisation</th>
                    <th class="rg-num">Surcotisation</th>
                    <th class="rg-num">Adhésion</th>
                    <th class="rg-num">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lignes as $l)
                    <tr data-etat="{{ $l->actif ? 'actif' : 'retire' }}" @if(!$l->actif) class="fs-retire" hidden @endif>
                        <td><strong>{{ $l->nom }}</strong></td>
                        <td>{{ $l->produit }}</td>
                        @if($l->actif)
                            <td class="rg-num">{{ $f($l->cotisation) }}</td>
                            <td class="rg-num">{{ $f($l->surcotisation) }}</td>
                            <td class="rg-num">{{ $f($l->adhesion) }}</td>
                            <td class="rg-num"><strong>{{ $f($l->total) }}</strong></td>
                        @else
                            <td class="rg-num" colspan="4">Retiré le {{ $l->retrait }}, non facturé</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div id="fs_aucun" class="fs-aucun" hidden>Aucun assuré ne correspond.</div>
    </div>
@endif

@php
    # SERIALISATION DE L'OBJET POUR L'ENREGISTREMENT DE LA FACTURE VALIDEE
    Session::put('donnees_frais_supplementaires', serialize($donnees_frais_supplementaires));
    Session::put('donnees_facture_societes', serialize($donnees_facture_societes));
    Session::put('numcli', serialize($societe));
    Session::put('periode', serialize($periode));
    Session::put('assurecouvert', serialize($effectif_actif));
    Session::put('tmontbase', serialize($cumul_cotisation));
    Session::put('tmontmaj', serialize($cumul_surcotisation));
    Session::put('tadhesion', serialize($cumul_adhesion));
    Session::put('montfacture', serialize($montant_facture));
@endphp

<script>fs_init_select2();</script>
<script>
    (function () {
        var zone = $('#tab_validation_facture'), lignes = zone.find('#tableau_facture tbody tr');
        var textes = lignes.map(function () { return $(this).text().toLowerCase(); }).get();
        function filtrer() {
            var etat = zone.find('.fs-filtre.active').data('filtre') || '', mots = ($('#fs_recherche').val() || '').toLowerCase().trim(), visibles = 0;
            lignes.each(function (i) {
                var ok = (!etat || this.getAttribute('data-etat') === etat) && (!mots || textes[i].indexOf(mots) !== -1);
                this.hidden = !ok;
                if (ok) { visibles++; }
            });
            $('#fs_aucun').prop('hidden', visibles > 0);
        }
        zone.find('.fs-filtre').on('click', function () {
            zone.find('.fs-filtre').removeClass('active').attr('aria-pressed', 'false');
            $(this).addClass('active').attr('aria-pressed', 'true');
            filtrer();
        });
        $('#fs_recherche').on('input', filtrer);
        filtrer();
    })();

    // Confirmation avant l'enregistrement : rappelle la société, le mois et le montant
    function fs_confirmer_facture()
    {
        var mois = $('#mois_facture');
        if (mois.val() === '0') { valider_facture_societe_privee(); return; } // affiche « Sélectionnez le mois »
        var texte = function (t) { return $('<i>').text(t).html(); };
        Swal.fire({
            title: 'Créer cette facture ?',
            html: '<strong>' + texte($('#societe option:selected').text()) + '</strong><br>Facture {{ $libelle_periode }} · ' + texte(mois.find('option:selected').text()) + '<br><strong>{{ $f($montant_facture) }} F CFA</strong> pour {{ $f($effectif_actif) }} assuré(s)',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d71920',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Créer la facture',
            cancelButtonText: 'Annuler'
        }).then(function (r) { if (r.isConfirmed) { valider_facture_societe_privee(); } });
    }
</script>
