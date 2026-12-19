@php
    $bons = collect($result ?? []);
    $n = $bons->count();
    $total = $bons->sum(fn ($b) => (float) ($b->montremb ?? 0));
    $total_soins = $bons->sum(fn ($b) => (float) ($b->montsoin ?? 0));
    $total_exclu = $bons->sum(fn ($b) => (float) ($b->montexcl ?? 0));
    $numrecep = (string) optional($bons->last())->numrecep;
    $codpresta = (string) optional($bons->last())->codpresta;
    $f = fn ($montant) => number_format((float) ($montant ?? 0), 0, ',', '.');

    $en_validation = ($action ?? '') == 'validation';
    $valide = $en_validation ? ($param ?? null) : null;
    $montant_facture = isset($montant_sinistre) ? (float) $montant_sinistre : null;
    $reste = $montant_facture !== null ? $montant_facture - $total : null;
    $acces = session()->get('userdata')['user_acces'] ?? null;
    $peut_valider = in_array($acces, [4, 1]);
    // Retrait d'un bon : seulement à la validation, sur un sinistre pas encore validé
    $peut_retirer = $en_validation && $peut_valider && ($param ?? null) != 1;

    // Domaine où sont publiés les documents de prise en charge
    $baseUrl = 'https://sogemad.com';

    if ($en_validation && $n > 0) {
        # SERIALISATION DES DONNEES DU TABLEAU ET MISE EN SESSION (inchangé : utilisé par la validation)
        Session::put('donnees_des_bons_saisis_sur_le_sinistre', serialize($result));
    }
@endphp

<style>
    .vbs {
        --vbs-red: #d71920;
        --vbs-red-dark: #a90f16;
        --vbs-ink: #20232a;
        --vbs-muted: #707783;
        --vbs-line: #e5e7eb;
        --vbs-green: #16834f;
        color: var(--vbs-ink);
    }

    /* ---------- En-tête ---------- */
    .vbs .vbs-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border: 1px solid var(--vbs-line);
        border-top: 4px solid var(--vbs-red);
        border-radius: 14px 14px 0 0;
        /* Fond blanc : le noir reste réservé à l'en-tête du tableau */
        background: #ffffff;
        color: var(--vbs-ink);
    }

    .vbs .vbs-head h2 {
        margin: 0;
        color: var(--vbs-ink);
        font-size: 0.92rem;
        font-weight: 800;
    }

    .vbs .vbs-head h2 strong { color: var(--vbs-red); }

    .vbs .vbs-head-sous {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
        color: var(--vbs-muted);
        font-size: 0.72rem;
    }

    .vbs .vbs-statut {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
    }

    .vbs .vbs-statut--ok   { background: #16834f; color: #ffffff; }
    .vbs .vbs-statut--wait { background: #fff2f2; color: var(--vbs-red); }

    .vbs .vbs-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .vbs .vbs-stat {
        display: flex;
        flex-direction: column;
        min-width: 105px;
        padding: 7px 12px;
        border: 1px solid var(--vbs-line);
        border-radius: 10px;
        background: #f7f8fa;
    }

    .vbs .vbs-stat small {
        color: var(--vbs-muted);
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.1em;
    }

    .vbs .vbs-stat strong {
        color: var(--vbs-ink);
        font-size: 0.9rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .vbs .vbs-stat--remb { border-color: var(--vbs-red); background: var(--vbs-red); }
    .vbs .vbs-stat--remb small { color: #ffe1e2; }
    .vbs .vbs-stat--remb strong { color: #ffffff; }
    .vbs .vbs-stat--reste strong { color: #b45309; }
    .vbs .vbs-stat--solde strong { color: var(--vbs-green); }

    /* ---------- Corps ---------- */
    .vbs .vbs-body {
        padding: 16px;
        border: 1px solid var(--vbs-line);
        border-top: 0;
        border-radius: 0 0 14px 14px;
        background: #f3f4f6;
    }

    .vbs .vbs-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--vbs-line);
        border-radius: 12px;
        background: #ffffff;
    }

    .vbs .table {
        width: 100% !important;
        margin: 0 !important;
        font-size: 0.8rem;
    }

    .vbs .table thead th {
        padding: 11px 12px;
        border-bottom: 0 !important;
        background: var(--vbs-ink);
        color: #ffffff !important;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .vbs .table tbody td {
        padding: 9px 12px;
        border-color: #eef0f2;
        color: #3a4049;
        vertical-align: middle;
        white-space: nowrap;
    }

    .vbs .table tbody tr:hover > * { background: #fff3f3; }

    .vbs .table tfoot td {
        padding: 10px 12px;
        border-top: 2px solid var(--vbs-red);
        background: #fff2f2;
        color: var(--vbs-red-dark);
        font-weight: 800;
        white-space: nowrap;
    }

    .vbs .text-end { text-align: right !important; }

    .vbs .vbs-numbon {
        display: inline-block;
        padding: 4px 9px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: var(--vbs-red-dark);
        font-size: 0.76rem;
        font-weight: 800;
    }

    .vbs .vbs-matricule { color: var(--vbs-ink); font-weight: 700; }
    .vbs .vbs-montant   { color: var(--vbs-ink); font-weight: 700; }
    .vbs .vbs-exclu     { color: var(--vbs-muted); font-weight: 700; }
    .vbs .vbs-exclu--actif { color: #b45309; }
    .vbs .vbs-remb      { color: var(--vbs-red); font-size: 0.86rem; font-weight: 800; }

    /* Boutons d'icône (modifier, voir, joindre) */
    .vbs .vbs-icon-btn {
        display: inline-flex;
        height: 34px;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 10px;
        border: 1px solid transparent;
        border-radius: 9px;
        background: #fdecec;
        color: var(--vbs-red);
        font-size: 0.74rem;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .vbs .vbs-icon-btn i { font-size: 1rem; }
    .vbs .vbs-icon-btn--carre { width: 34px; padding: 0; }

    .vbs .vbs-icon-btn:hover,
    .vbs .vbs-icon-btn:focus {
        border-color: var(--vbs-red);
        background: var(--vbs-red);
        box-shadow: 0 6px 14px rgba(215, 25, 32, 0.22);
        color: #ffffff;
        outline: none;
    }

    .vbs .vbs-row-actions { display: inline-flex; gap: 6px; }

    .vbs .vbs-icon-btn--retirer {
        border-color: transparent;
        background: #f1f2f4;
        color: #5b616c;
    }

    .vbs .vbs-icon-btn--retirer:hover,
    .vbs .vbs-icon-btn--retirer:focus {
        border-color: var(--vbs-ink);
        background: var(--vbs-ink);
        box-shadow: 0 6px 14px rgba(32, 35, 42, 0.22);
        color: #ffffff;
    }

    .vbs .vbs-icon-btn--voir {
        border-color: transparent;
        background: #e6f6ed;
        color: var(--vbs-green);
    }

    .vbs .vbs-icon-btn--voir:hover,
    .vbs .vbs-icon-btn--voir:focus {
        border-color: var(--vbs-green);
        background: var(--vbs-green);
        box-shadow: 0 6px 14px rgba(22, 131, 79, 0.22);
        color: #ffffff;
    }

    .vbs .vbs-doc { display: inline-flex; gap: 6px; }
    .vbs .vbs-sans-doc { color: #a7acb5; font-size: 0.72rem; }

    /* ---------- Barre d'actions ---------- */
    .vbs .vbs-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 14px;
        padding: 12px 14px;
        border: 1px solid var(--vbs-line);
        border-radius: 12px;
        background: #ffffff;
    }

    /* Validation : le bouton « Valider la facture » est centré */
    .vbs .vbs-actions--centre { justify-content: center; }

    .vbs .vbs-actions-info {
        margin-right: auto;
        color: var(--vbs-muted);
        font-size: 0.74rem;
        font-weight: 700;
    }

    .vbs .vbs-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .vbs .vbs-btn:hover,
    .vbs .vbs-btn:focus { color: #ffffff; transform: translateY(-1px); outline: none; }

    .vbs .vbs-btn--valider { min-height: 46px; padding: 11px 22px; background: var(--vbs-green); }
    .vbs .vbs-btn--valider:hover, .vbs .vbs-btn--valider:focus { background: #12663f; box-shadow: 0 8px 18px rgba(22, 131, 79, 0.22); }

    .vbs .vbs-btn--rouge { background: var(--vbs-red); }
    .vbs .vbs-btn--rouge:hover, .vbs .vbs-btn--rouge:focus { background: var(--vbs-red-dark); box-shadow: 0 8px 18px rgba(215, 25, 32, 0.22); }

    .vbs .vbs-btn--sombre {
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.55), transparent 65%),
            var(--vbs-ink);
    }
    .vbs .vbs-btn--sombre:hover, .vbs .vbs-btn--sombre:focus { background: var(--vbs-red); }

    .vbs .vbs-btn--clair {
        border-color: transparent;
        background: #f1f2f4;
        color: var(--vbs-ink);
    }
    .vbs .vbs-btn--clair:hover, .vbs .vbs-btn--clair:focus { border-color: transparent; background: #e4e6ea; color: var(--vbs-ink); }

    .vbs .vbs-deja-valide {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0 auto;
        padding: 10px 20px;
        border: 1px solid #bfe5d0;
        border-radius: 999px;
        background: #eefaf3;
        color: var(--vbs-green);
        font-size: 1rem;
        font-weight: 800;
    }
    .vbs .vbs-deja-valide .ti { font-size: 1.25rem; }

    /* ---------- DataTables ---------- */
    .vbs .dataTables_wrapper .row:first-child,
    .vbs .dataTables_wrapper .row:last-child { margin: 0; padding: 8px 4px; }

    .vbs .dataTables_wrapper .dataTables_filter input,
    .vbs .dataTables_wrapper .dataTables_length select { border: 1px solid #dfe1e5; border-radius: 8px; font-size: 0.78rem; }

    .vbs .dataTables_wrapper .dataTables_filter input:focus,
    .vbs .dataTables_wrapper .dataTables_length select:focus { border-color: var(--vbs-red); box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1); outline: none; }

    .vbs .page-item.active .page-link,
    .vbs .dataTables_paginate .paginate_button.current { border-color: var(--vbs-red) !important; background: var(--vbs-red) !important; color: #ffffff !important; }

    .vbs .vbs-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 34px 20px;
        border: 1px dashed #d6d8dd;
        border-radius: 14px;
        background: #ffffff;
        color: var(--vbs-muted);
        text-align: center;
    }

    .vbs .vbs-empty strong { color: var(--vbs-ink); font-size: 0.9rem; }

    @media (max-width: 767.98px) {
        .vbs .vbs-stats { width: 100%; }
        .vbs .vbs-stat { flex: 1 1 0; }
        .vbs .vbs-actions .vbs-btn { width: 100%; }
    }
</style>

<div class="vbs">
@if($n > 0)
    <div class="div_a_cacher_apres_validation">
        <!-- En-tête -->
        <div class="vbs-head">
            <div>
                <h2>Bons saisis sur le sinistre <strong>{{ $numrecep }}</strong></h2>
                <div class="vbs-head-sous">
                    <span>{{ $n }} bon{{ $n > 1 ? 's' : '' }}</span>
                    @if($en_validation)
                        @if($valide == 1)
                            <span class="vbs-statut vbs-statut--ok"><i class="ti ti-circle-check"></i> Validée</span>
                        @else
                            <span class="vbs-statut vbs-statut--wait"><i class="ti ti-clock"></i> À valider</span>
                        @endif
                    @endif
                </div>
            </div>
            <div class="vbs-stats">
                <div class="vbs-stat">
                    <small>SOINS</small>
                    <strong>{{ $f($total_soins) }} F.CFA</strong>
                </div>
                <div class="vbs-stat vbs-stat--remb">
                    <small>REMBOURSÉ</small>
                    <strong>{{ $f($total) }} F.CFA</strong>
                </div>
                @if($montant_facture !== null)
                    <div class="vbs-stat">
                        <small>FACTURE</small>
                        <strong>{{ $f($montant_facture) }} F.CFA</strong>
                    </div>
                    <div class="vbs-stat {{ abs($reste) < 1 ? 'vbs-stat--solde' : 'vbs-stat--reste' }}">
                        <small>{{ $reste >= 0 ? 'RESTE À SAISIR' : 'DÉPASSEMENT' }}</small>
                        <strong>{{ $f(abs($reste)) }} F.CFA</strong>
                    </div>
                @endif
            </div>
        </div>

        <div class="vbs-body">
            <div class="vbs-table-wrap">
                <table id="tableau_bons_saisis" class="table">
                    <thead>
                        <tr>
                            @if($en_validation) <th></th> @endif
                            <th>N° de bon</th>
                            <th>Matricule</th>
                            <th class="text-end" title="Montant conventionnel (tarif du prestataire)">Conventionnel</th>
                            <th class="text-end">Soins</th>
                            <th class="text-end">Exclu</th>
                            <th class="text-end">Remboursé</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bons as $value)
                       
                        <tr>
                            @if($en_validation)
                            <td>
                                <div class="vbs-row-actions">
                                    <button type="button" class="vbs-icon-btn vbs-icon-btn--carre"
                                            title="Modifier le bon {{ $value->numbon }}" aria-label="Modifier le bon {{ $value->numbon }}"
                                            onclick="modifier_le_bon_decompt({{ json_encode((array) $value) }});">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    @if($peut_retirer)
                                    <button type="button" class="vbs-icon-btn vbs-icon-btn--carre vbs-icon-btn--retirer"
                                            title="Retirer le bon {{ $value->numbon }} du sinistre" aria-label="Retirer le bon {{ $value->numbon }} du sinistre"
                                            onclick="retirer_bon_du_sinistre({{ (int) $value->id }}, @js((string) $value->numbon), @js((string) $value->numrecep));">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                            @endif
                            <td><span class="vbs-numbon">{{ $value->numbon }}</span></td>
                            <td><span class="vbs-matricule">{{ $value->matricule }}</span></td>
                            <td class="text-end" data-order="{{ (float) ($value->montbase ?? 0) }}">{{ (float) ($value->montbase ?? 0) > 0 ? $f($value->montbase).' F.CFA' : '—' }}</td>
                            <td class="text-end" data-order="{{ (float) ($value->montsoin ?? 0) }}"><span class="vbs-montant">{{ $f($value->montsoin) }} F.CFA</span></td>
                            <td class="text-end" data-order="{{ (float) ($value->montexcl ?? 0) }}">
                                <span class="vbs-exclu {{ (float) ($value->montexcl ?? 0) > 0 ? 'vbs-exclu--actif' : '' }}">{{ $f($value->montexcl) }} F.CFA</span>
                            </td>
                            <td class="text-end" data-order="{{ (float) ($value->montremb ?? 0) }}"><span class="vbs-remb">{{ $f($value->montremb) }} F.CFA</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="{{ $en_validation ? 3 : 2 }}">Total · {{ $n }} bon{{ $n > 1 ? 's' : '' }} saisi{{ $n > 1 ? 's' : '' }}</td>
                            <td></td>
                            <td class="text-end">{{ $f($total_soins) }} F.CFA</td>
                            <td class="text-end">{{ $f($total_exclu) }} F.CFA</td>
                            <td class="text-end">{{ $f($total) }} F.CFA</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Actions -->
            <div class="vbs-actions {{ $en_validation ? 'vbs-actions--centre' : '' }}">
                @if(($action ?? '') == 'fin_saisie')
                    <span class="vbs-actions-info">Vérifiez les bons, puis validez la saisie.</span>
                    <button onclick="valider_terminer_saisie('{{ $numrecep }}');" type="button" class="vbs-btn vbs-btn--rouge">
                        Valider la saisie de {{ $n }} bon{{ $n > 1 ? 's' : '' }} et terminer <i class="ti ti-check"></i>
                    </button>
                @endif

                @if($en_validation)
                    @if($valide == 1)
                        <span class="vbs-deja-valide"><i class="ti ti-circle-check"></i> Cette facture est déjà validée</span>
                    @elseif($peut_valider)
                        {{-- À la validation, seul le bouton « Valider la facture » est proposé --}}
                        <button onclick="valider_la_facture('{{ $numrecep }}');" type="button" class="vbs-btn vbs-btn--valider">
                            <i class="ti ti-check"></i> Valider la facture
                        </button>
                        <input id="numero_sinistre_recherche" value="{{ $numrecep }}" autocomplete="off" type="hidden">
                    @endif
                @endif
            </div>
        </div>
    </div>
@else
    <div class="vbs-empty">
        <strong>Aucun bon saisi</strong>
        <span>Aucun bon n'a encore été saisi sur ce sinistre.</span>
    </div>
@endif
</div>

<button style="display: none;" id="btn_ouvre_page_modification_facture" type="button" onclick="offcanvas_universel('rechercher_sinistre', '{{ $codpresta }}');"></button>
<a id="a_offcanvas_recherche_sinistre" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input id="prestataire" value="{{ $codpresta }}" autocomplete="off" type="hidden">
<input type="hidden" id="action_modifier_le_bon_decompt" value="{{ 'modifier_le_bon_decompt' }}">
<input type="hidden" id="action_retirer_bon_sinistre" value="{{ url('retirer_bon_sinistre') }}">
<input type="hidden" id="action_upload_document_prise_en_charge" value="{{ url('upload_document_prise_en_charge') }}">
<input type="hidden" id="option" value="numero_reglement">

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>
    // URL de base publique (fournie par Laravel)
    var SOGEMAD_PUBLIC_URL = '{{ rtrim(config("app.url"), "/") }}/';

    // Sinistre ouvert dans la modale : le bouton « Retour » de la page de modification d'un bon
    // s'en sert pour rouvrir cette même liste (avec ses boutons Fin de la saisie / Valider la facture).
    @if($numrecep !== '')
    window.contexte_bons_sinistre = {
        action: @json($action ?? ''),
        numrecep: @json($numrecep),
        param: @json($param ?? ''),
        montant: @json($montant_facture ?? '')
    };
    @endif

    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#tableau_bons_saisis')) {
            $('#tableau_bons_saisis').DataTable().destroy();
        }
        $('#tableau_bons_saisis').DataTable({
            order: [],
            columnDefs: [
                { targets: {{ $en_validation ? '[0]' : '[]' }}, orderable: false, searchable: false }
            ],
            language: {
                search: 'Rechercher :',
                lengthMenu: 'Afficher _MENU_ bons',
                info: '_START_ à _END_ sur _TOTAL_ bons',
                infoEmpty: 'Aucun bon',
                infoFiltered: '(filtré sur _MAX_ au total)',
                zeroRecords: 'Aucun bon ne correspond à la recherche',
                emptyTable: 'Aucun bon',
                paginate: { first: 'Premier', last: 'Dernier', next: 'Suivant', previous: 'Précédent' }
            }
        });
    });
</script>

@if($en_validation)
<script>
    // Retire un bon du sinistre (confirmation, puis la liste est rechargée)
    function retirer_bon_du_sinistre(id, numbon, numrecep)
    {
        Swal.fire({
            title: 'Retirer ce bon du sinistre ?',
            html: 'Le bon <b>' + vbs_texte(numbon) + '</b> sera retiré du sinistre <b>' + vbs_texte(numrecep) + '</b>.'
                + '<br><small>S\'il vient d\'une facture du portail, il est aussi retiré de cette facture et pourra être refacturé.</small>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, retirer',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#d71920'
        }).then(function (choix) {
            if (!choix.isConfirmed) return;

            $.ajax({
                url: $('#action_retirer_bon_sinistre').val(),
                type: 'post',
                dataType: 'json',
                data: { id: id, numrecep: numrecep, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (r) {
                    vbs_toast('success', vbs_texte(r.message), 6000);
                    var c = window.contexte_bons_sinistre || {};
                    fin_de_saisie_des_bons_du_sinistre('validation', numrecep, c.param || '', r.montdepot);
                },
                error: function (x) {
                    var msg = (x.responseJSON && x.responseJSON.message) || 'Erreur serveur, le bon n\'a pas été retiré.';
                    vbs_toast('error', vbs_texte(msg), 8000);
                }
            });
        });
    }

    function modifier_la_facture()
    {
        liste_des_sinistres_du_prestataire();
        $("#btn_ferme_modal_historique")[0].click();
    }
</script>
@endif

<script>
    function vbs_toast(icone, message, duree) {
        Swal.mixin({ toast: true, position: 'center', showConfirmButton: false, timer: duree || 5000, timerProgressBar: true })
            .fire({ icon: icone, title: '<span style="font-size: 10pt;">' + message + '</span>' });
    }

    function vbs_texte(valeur) {
        return $('<div>').text(String(valeur || '')).html();
    }

    function upload_document_prise_en_charge(input, numrecep, numbon)
    {
        if (input.files.length === 0) return;

        var fichier = input.files[0];
        if (fichier.name.split('.').pop().toLowerCase() !== 'pdf') {
            vbs_toast('error', 'Le fichier doit être au format PDF.');
            input.value = '';
            return;
        }

        var formData = new FormData();
        formData.append('fichier_document', fichier);
        formData.append('numrecep', numrecep);
        formData.append('numbon', numbon);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        var $cellule = $(input).closest('.vbs-doc');
        var $bouton = $cellule.find('.vbs-btn-joindre').prop('disabled', true);
        vbs_toast('info', 'Envoi du document en cours...', 30000);

        $.ajax({
            type: 'POST',
            url: $("#action_upload_document_prise_en_charge").val(),
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (typeof response === 'string' && response.trim().startsWith('ok')) {
                    var parts = response.split('|');
                    var filename = parts.length > 1 && parts[1] ? parts[1].split('/').pop() : (numrecep + '_' + numbon + '.PDF');
                    vbs_toast('success', 'Document enregistré avec succès (' + vbs_texte(filename) + ')');

                    // Lien « Voir » mis à jour vers l'adresse définitive du document.
                    // On ne reconstruit plus la cellule : le bouton « Joindre » et son champ fichier restent utilisables.
                    $.post($('#action_upload_document_prise_en_charge').val().replace('upload_document_prise_en_charge', 'check_document_prise_en_charge'), {
                        numrecep: numrecep,
                        numbon: numbon,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    }, function (res) {
                        if (res && res.exists && res.url) {
                            $cellule.find('.vbs-icon-btn--voir').attr('href', res.url);
                        }
                    }, 'json').fail(function (xhr) {
                        console.error('Erreur check_document_prise_en_charge', xhr.responseText);
                    });
                } else {
                    var msg = (typeof response === 'string') ? response : JSON.stringify(response);
                    vbs_toast('error', vbs_texte(msg).substring(0, 300), 8000);
                }
            },
            error: function (jqXHR) {
                console.error('Upload error:', jqXHR.status, jqXHR.responseText);
                vbs_toast('error', 'Erreur lors de l\'envoi du document' + (jqXHR.status ? ' (code ' + jqXHR.status + ')' : '') + '.', 10000);
            },
            complete: function () {
                $bouton.prop('disabled', false);
                input.value = '';
            }
        });
    }
</script>

@if($en_validation)
<script>
// Propre à cette page : remplace la version du JS global (dashboard_scripts_du_dashboard_3.min.js)
function valider_la_facture(numrecep) {
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
        // return;
    $.ajax({
        url: $("#action_valider_la_facture").val(),
        data: { 'numrecep': numrecep },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            $("#btn_ferme_modal_historique")[0].click();

            recherche_factures_a_valider();

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La facture N° ' + numrecep + ' a été validée avec succès, vous pouvez passer à une autre.</font>'
            })
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            // Facture du portail : contrôles avant validation (non réceptionnée, bons facturés absents du décompte...)
            if (x.responseJSON && x.responseJSON.message) {
                $("#body_modal_historique").html('');
                Swal.fire({ icon: 'error', title: 'Validation impossible', text: x.responseJSON.message });
                return;
            }
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}
</script>
@endif
