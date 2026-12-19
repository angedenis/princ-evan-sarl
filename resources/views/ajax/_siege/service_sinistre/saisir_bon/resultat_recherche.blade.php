@php
    $f = fn ($m) => number_format((float) ($m ?? 0), 0, ',', '.');
    $pharmacie = ($coupee ?? '') == 'P';
    // Types de bon : [code envoyé, libellé, icône, aide sur le format du numéro]
    $types_bon = [
        ['CONS', 'Consultation', 'ti-stethoscope', 'Numéro du carnet : 7 chiffres.'],
        ['ANA', 'Analyse', 'ti-microscope', 'ANA suivi de 7 chiffres (3 chiffres + année).'],
        ['RADIO', 'Radio', 'ti-radioactive', 'RADIO suivi de 7 chiffres (3 chiffres + année).'],
        ['ARM/', 'Analyse - radio manuelle', 'ti-file-description', 'ARM/ suivi du numéro imprimé (12 caractères).'],
        ['HOS', 'Hospitalisation', 'ti-bed', 'HOS suivi de 7 chiffres (3 chiffres + année).'],
        ['CHIR', 'Chirurgie', 'ti-cut', 'CHIR suivi de 7 chiffres (3 chiffres + année).'],
        ['MEO', 'Mise en observation', 'ti-eye', 'MEO suivi de 7 chiffres (3 chiffres + année).'],
        ['MAT', 'Maternité', 'ti-baby-carriage', 'MAT suivi de 7 chiffres (3 chiffres + année).'],
        ['SOIN', 'Soin infirmier', 'ti-vaccine', 'SOIN suivi de 7 chiffres (3 chiffres + année).'],
        ['OPTIQ', 'Optique', 'ti-eyeglass', 'OPTIQ suivi de 7 chiffres (3 chiffres + année).'],
        ['DENT', 'Soin dentaire', 'ti-dental', 'DENT suivi de 7 chiffres (3 chiffres + année).'],
        ['REED', 'Rééducation', 'ti-walk', 'REED suivi de 7 chiffres (3 chiffres + année).'],
        ['FM/', 'Frais médicaux', 'ti-receipt', 'FM/ suivi du numéro.'],
    ];
    if ($pharmacie) {
        $types_bon = [$types_bon[0]];
    }
@endphp

<style>
    /* ---------- Saisie des bons manuels : liste des factures et espace de saisie ---------- */
    .saisie-bons .rg-col-5 { grid-column: span 5; }
    .saisie-bons .rg-col-7 { grid-column: span 7; }
    .saisie-bons .rg-col-8 { grid-column: span 8; }
    .saisie-bons .rg-col-9 { grid-column: span 9; }
    .saisie-bons .rg-card-head .rg-head-fin { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .saisie-bons .sb-outils { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 14px; }
    .saisie-bons .sb-outils .form-control { width: 220px; }
    .saisie-bons .sb-outils .sb-outils-fin { margin-left: auto; }

    /* Fiche de la facture : champs en lecture, modifiables sur demande */
    .saisie-bons .sb-fiche .form-control:disabled,
    .saisie-bons .sb-fiche .form-select:disabled { border-color: transparent !important; background: #f6f7f8; opacity: 1; }
    .saisie-bons .sb-fiche #montdepot { color: var(--rg-red-dark); font-size: .95rem; font-weight: 800; }
    .saisie-bons .sb-fiche.sb-en-modification { outline: 2px dashed #f0c5c7; outline-offset: 6px; border-radius: 6px; }
    .saisie-bons .sb-cases { display: flex; flex-wrap: wrap; gap: 18px; align-items: center; min-height: 44px; }
    .saisie-bons .sb-cases label { display: inline-flex; align-items: center; gap: 7px; margin: 0; font-size: .8rem; font-weight: 700; }

    /* Types de bon */
    .saisie-bons .sb-types { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 8px; }
    .saisie-bons .sb-type {
        display: flex; align-items: center; gap: 8px; min-height: 44px; padding: 8px 10px;
        border: 2px solid var(--rg-line); border-radius: 10px; background: #fff; color: var(--rg-ink);
        font-size: .76rem; font-weight: 750; text-align: left; cursor: pointer;
        transition: border-color .15s ease, background-color .15s ease;
    }
    .saisie-bons .sb-type i { color: var(--rg-muted); font-size: 1.1rem; }
    .saisie-bons .sb-type:hover { border-color: #e8a3a6; }
    .saisie-bons .sb-type.sb-type--actif { border-color: var(--rg-red); background: var(--rg-red-soft); }
    .saisie-bons .sb-type.sb-type--actif i { color: var(--rg-red); }

    /* Assuré */
    .saisie-bons .sb-assure {
        display: flex; align-items: center; gap: 8px; min-height: 44px; padding: 8px 12px;
        border-radius: 9px; background: var(--rg-green-soft); color: var(--rg-green); font-size: .84rem; font-weight: 800;
    }
    .saisie-bons .sb-assure:empty { display: none !important; }
    .saisie-bons .loader_recherche_assure .sk-wave { margin: 0; }

    /* Garanties (tableau chargé par le serveur) */
    .saisie-bons .sb-garanties { overflow: auto; height: 330px; border: 1px solid var(--rg-line); border-radius: 12px; background: #fff; }
    .saisie-bons #affiche_garanties table { width: 100%; margin: 0; font-size: .78rem; }
    .saisie-bons #affiche_garanties thead,
    .saisie-bons #affiche_garanties thead th { position: sticky; top: 0; z-index: 1; border: 0; background: var(--rg-ink) !important; color: #fff !important; font-size: .66rem; letter-spacing: .06em; text-transform: uppercase; }
    .saisie-bons #affiche_garanties td { padding: 8px 10px; border-top: 1px solid #eef0f2; vertical-align: middle; }
    .saisie-bons #affiche_garanties tbody tr { cursor: pointer; }
    .saisie-bons #affiche_garanties tbody tr:hover { background: #fff6f6; }
    .saisie-bons #affiche_garanties tbody tr.rg-choisi { background: #fff0f0; box-shadow: inset 3px 0 0 var(--rg-red); }
    .saisie-bons #affiche_garanties input[type=radio] { width: 1.05rem; height: 1.05rem; accent-color: var(--rg-red); }
    .saisie-bons #affiche_garanties label,
    .saisie-bons #affiche_garanties .badge {
        display: inline-block; padding: 0; background: none !important; box-shadow: none !important;
        color: var(--rg-muted) !important; font-size: .8rem !important; font-weight: 700; white-space: normal;
    }
    .saisie-bons #affiche_garanties td[colspan] { height: 260px; text-align: center; }

    /* Montants */
    .saisie-bons .sb-tarifs { display: flex; flex-wrap: wrap; gap: 8px; }
    .saisie-bons .sb-tarif { position: relative; margin: 0; cursor: pointer; }
    .saisie-bons .sb-tarif input { position: absolute; opacity: 0; }
    .saisie-bons .sb-tarif span {
        display: inline-flex; flex-direction: column; padding: 6px 12px; border: 2px solid var(--rg-line); border-radius: 9px;
        background: #fff; font-size: .72rem; font-weight: 750;
    }
    .saisie-bons .sb-tarif span small { color: var(--rg-muted); font-size: .68rem; font-weight: 700; }
    .saisie-bons .sb-tarif input:checked + span { border-color: var(--rg-red); background: var(--rg-red-soft); }
    .saisie-bons #mtremb { border-color: #bfe6d4 !important; background: var(--rg-green-soft); color: var(--rg-green); font-size: 1rem; font-weight: 800; }
    .saisie-bons #libgarans:disabled { border-color: transparent !important; background: #f6f7f8; opacity: 1; }

    /* Suivi des bons saisis */
    .saisie-bons .sb-progression { overflow: hidden; height: 9px; margin: -4px 0 6px; border-radius: 999px; background: #e7e8eb; }
    .saisie-bons .sb-progression span { display: block; height: 100%; border-radius: inherit; background: var(--rg-red); transition: width .3s ease; }
    .saisie-bons .sb-progression span.sb-progression--pleine { background: var(--rg-green); }
    .saisie-bons .sb-progression-texte { margin: 0 0 14px; color: var(--rg-muted); font-size: .76rem; font-weight: 650; }
    .saisie-bons .sb-icone-btn {
        display: inline-grid; width: 32px; height: 32px; place-items: center; border: 1px solid transparent; border-radius: 8px;
        background: var(--rg-red-soft); color: var(--rg-red-dark); cursor: pointer;
    }
    .saisie-bons .sb-icone-btn:hover { background: var(--rg-red); color: #fff; }
    .saisie-bons .rg-barre .sb-barre-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-left: auto; }
    .saisie-bons .rg-barre .sb-barre-actions .rg-btn { margin-left: 0; }
    .saisie-bons .rg-barre .rg-btn--clair { background: rgba(255, 255, 255, .1); color: #fff; }
    .saisie-bons .rg-barre .rg-btn--clair:hover:not(:disabled) { background: #fff; color: var(--rg-ink); }
    .saisie-bons #sb_barre_reste.sb-negatif { color: #ff8e93; }

    @media (max-width: 991.98px) {
        .saisie-bons .rg-col-5, .saisie-bons .rg-col-7, .saisie-bons .rg-col-8, .saisie-bons .rg-col-9 { grid-column: span 12; }
    }
</style>

@if(count($sinistres) > 0)
{{-- ============ Étape 2 : choix de la facture ============ --}}
<div id="recep_form" class="rg-card">
    <div class="rg-card-head">
        <div class="rg-icone"><i class="ti ti-files"></i></div>
        <div>
            <h2>2. Choisir la facture à saisir</h2>
            <span>{{ count($sinistres) }} facture(s) reçue(s) et pas encore saisie(s) pour ce prestataire.</span>
        </div>
    </div>
    <div class="rg-card-body">
        <div class="sb-outils">
            <input id="numero_sinistre_recherche" autocomplete="off" class="form-control rg-reference" type="text" placeholder="N° de sinistre"
                   onkeydown="if (event.key === 'Enter') { event.preventDefault(); offcanvas_universel('rechercher_sinistre', '{{ $codpresta }}'); }">
            <button onclick="offcanvas_universel('rechercher_sinistre', '{{ $codpresta }}');" type="button" class="rg-btn rg-btn--clair">
                <i class="ti ti-search"></i> Ouvrir ce sinistre
            </button>
            <a id="a_offcanvas_recherche_sinistre" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
            <button onclick="offcanvas_universel('ajouter_sinistre_prestataire', '{{ $codpresta }}');" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="rg-btn sb-outils-fin">
                <i class="ti ti-plus"></i> Nouvelle facture du prestataire
            </button>
        </div>
        <div class="rg-table-zone">
            <table id="tableau_sinistre" class="table rg-table">
                <thead>
                    <tr>
                        <th>N° sinistre</th>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Période</th>
                        <th class="rg-num">Montant déposé</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sinistres as $sinistre)
                        <tr>
                            <td><span class="rg-code">{{ $sinistre->numrecep }}</span></td>
                            <td>{{ $sinistre->refact }}<span class="rg-sous">{{ $sinistre->nomedecin ?? '' }}</span></td>
                            <td>{{ $sinistre->nomcli }}</td>
                            <td>{{ $sinistre->libfact }}</td>
                            <td>{{ libelle_periode($sinistre->periodconso) }}</td>
                            <td class="rg-num" data-order="{{ (float) ($sinistre->montdepot ?? 0) }}"><strong>{{ $f($sinistre->montdepot) }} F</strong></td>
                            <td class="text-end">
                                <button onclick="montrer_les_details_du_sinitre_a_saisir({{ json_encode((array) $sinistre) }});" type="button" class="rg-btn">
                                    <i class="ti ti-pencil"></i> Saisir les bons
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Ancienne étape « détails du sinistre » : fusionnée dans l'espace de saisie (conservée pour le JS global) --}}
<div id="form_detail" style="display: none;"></div>

{{-- ============ Étape 3 : espace de saisie ============ --}}
<div id="form_saisir" style="display: none;">
    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-file-invoice"></i></div>
            <div>
                <h2>3. Saisir les bons · <span id="sb_titre_numrecep" style="display: inline; color: var(--rg-red);"></span></h2>
                <span id="sb_titre_infos"></span>
            </div>
            <div class="rg-head-fin">
                <button type="button" class="rg-retour" onclick="retour_a_la_liste_des_sinistres();"><i class="ti ti-arrow-left"></i> Autre facture</button>
                <span class="affiche_par_defaut"><button type="button" class="rg-retour" onclick="active_modification_sinistre();"><i class="ti ti-edit"></i> Corriger la facture</button></span>
            </div>
        </div>
        <div class="rg-card-body">
            {{-- Fiche de la facture --}}
            <div class="rg-panel sb-fiche" id="sb_fiche">
                <p class="rg-panel-titre"><i class="ti ti-file-info"></i> Facture reçue</p>
                <div class="rg-grid">
                    <div class="rg-field rg-col-3">
                        <label class="form-label" for="numregle">N° de règlement</label>
                        <input id="numregle" class="form-control" type="text" disabled>
                    </div>
                    <div class="rg-field rg-col-5">
                        <label class="form-label" for="nomcli">Société / groupe</label>
                        <input id="nomcli" class="form-control affiche_par_defaut" type="text" disabled>
                        <span class="affiche_lors_des_modifs">
                            <select id="client_modif_sinistre" name="client_modif_sinistre" class="select2 form-select">
                                <option value="0">Sélectionnez le client</option>
                                @foreach($clients as $value)
                                    <option value="{{ $value->numcli }}">{{ $value->nomcli }}</option>
                                @endforeach
                            </select>
                        </span>
                    </div>
                    <div class="rg-field rg-col-4">
                        <label class="form-label" for="nomedecin">Médecin</label>
                        <input id="nomedecin" class="form-control affiche_par_defaut" type="text" disabled>
                        <span class="affiche_lors_des_modifs">
                            <select id="medecin_modif_sinistre" name="medecin_modif_sinistre" class="select2 form-select">
                                <option value="0">Sélectionnez le médecin</option>
                                @foreach($medecins as $value)
                                    <option value="{{ $value->codmed }}">{{ $value->nomedecin }}</option>
                                @endforeach
                            </select>
                        </span>
                    </div>
                    <div class="rg-field rg-col-3">
                        <label class="form-label" for="libfact">Type de facture</label>
                        <input id="libfact" class="form-control affiche_par_defaut" type="text" disabled>
                        <span class="affiche_lors_des_modifs">
                            <select id="typfact_modif_sinistre" name="typfact_modif_sinistre" class="select2 form-select">
                                <option value="0">Sélectionnez le type</option>
                                @foreach($typfact as $value)
                                    <option value="{{ $value->typfact }}">{{ $value->libfact }}</option>
                                @endforeach
                            </select>
                        </span>
                        <input type="hidden" id="idtypfact">
                    </div>
                    <div class="rg-field rg-col-3">
                        <label class="form-label" for="refact">Référence facture</label>
                        <input id="refact" class="form-control valeurs_modifiables" type="text" disabled>
                    </div>
                    <div class="rg-field rg-col-2">
                        <label class="form-label" for="datfact">Date facture</label>
                        <input id="datfact" class="form-control valeurs_modifiables" type="date" disabled>
                    </div>
                    <div class="rg-field rg-col-2">
                        <label class="form-label" for="datdep">Date dépôt</label>
                        <input id="datdep" class="form-control valeurs_modifiables" type="date" disabled>
                    </div>
                    <div class="rg-field rg-col-2">
                        <label class="form-label" for="datcrea">Date saisie</label>
                        <input id="datcrea" class="form-control" type="date" disabled>
                    </div>
                    <div class="rg-field rg-col-3">
                        <label class="form-label" for="montdepot">Montant déposé</label>
                        <input id="montdepot" class="form-control champ_positif valeurs_modifiables" type="text" disabled>
                    </div>
                    <div class="rg-field rg-col-3">
                        <label class="form-label" for="periodconso">Période de consommation</label>
                        <input id="periodconso" class="form-control affiche_par_defaut" type="text" disabled>
                        <span class="affiche_lors_des_modifs" style="display: flex; gap: 6px;">
                            <select id="mois" class="form-select">
                                <option value="0">Mois</option>
                                @foreach(['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'] as $i => $m)
                                    <option value="{{ sprintf('%02d', $i + 1) }}">{{ sprintf('%02d', $i + 1) }} - {{ $m }}</option>
                                @endforeach
                            </select>
                            <select id="annee" class="form-select">
                                <option value="0">Année</option>
                                @for($i = 0; $i <= 4; $i++)
                                    <option value="{{ date('Y') - $i }}">{{ date('Y') - $i }}</option>
                                @endfor
                            </select>
                        </span>
                    </div>
                    <div class="rg-field rg-col-6">
                        <span class="form-label">Options</span>
                        <div class="sb-cases">
                            <label><input id="complementaire" type="checkbox" class="form-check-input valeurs_modifiables" disabled> Complémentaire</label>
                            <label><input id="prefinancee" type="checkbox" class="form-check-input valeurs_modifiables" disabled> Préfinancée</label>
                            {{-- États renseignés par le JS global, non modifiables ici --}}
                            <input id="validee" type="checkbox" hidden disabled>
                            <input id="en_reglement" type="checkbox" hidden disabled>
                            <input id="reglee" type="checkbox" hidden disabled>
                            <input id="archivee" type="checkbox" hidden disabled>
                        </div>
                    </div>
                    <div class="rg-field rg-col-12 affiche_lors_des_modifs" id="div_btn_recherche">
                        <div style="display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px;">
                            <button onclick="annule_les_modifications();" type="button" class="rg-btn rg-btn--clair"><i class="ti ti-x"></i> Annuler</button>
                            <button onclick="applique_modifications();" type="button" class="rg-btn"><i class="ti ti-check"></i> Enregistrer les corrections</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Nouveau bon --}}
            <div class="rg-panel" id="sb_nouveau_bon">
                <p class="rg-panel-titre"><i class="ti ti-file-plus"></i> Nouveau bon</p>

                {{-- a. Assuré --}}
                <div class="rg-grid">
                    <div class="rg-field rg-col-3">
                        <label for="matricule" class="form-label">a. Matricule de l'assuré <span class="required">*</span></label>
                        <input id="matricule" placeholder="Saisir puis Entrée" autocomplete="off" class="form-control rg-reference vid" type="text"
                               onkeydown="if (event.key === 'Enter') { event.preventDefault(); recherche_assure_pour_saisir_de_bons_manuels(); }">
                    </div>
                    <div class="rg-field rg-col-2" id="buttondiv">
                        <button id="btn_recherche_assure" type="button" onclick="recherche_assure_pour_saisir_de_bons_manuels();" class="rg-btn rg-btn--clair rg-btn--bloc">
                            <i class="ti ti-search"></i> Vérifier
                        </button>
                        <div class="loader_recherche_assure"><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></div>
                        <div id="div_retour_assure" hidden></div>
                    </div>
                    <div class="rg-field rg-col-7">
                        <span id="nomassure" class="sb-assure vid"></span>
                    </div>
                </div>

                {{-- b. Type de bon --}}
                <div style="margin-top: 18px;">
                    <span class="form-label">b. Type de bon <span class="required">*</span></span>
                    <div class="sb-types" id="sb_types">
                        @foreach($types_bon as [$code, $libelle, $icone, $aide])
                            <button type="button" class="sb-type" data-type="{{ $code }}" data-aide="{{ $aide }}" onclick="sb_choisir_type(this);">
                                <i class="ti {{ $icone }}"></i> {{ $libelle }}
                            </button>
                        @endforeach
                    </div>
                    <select id="typebon" name="typebon" class="form-select" hidden onchange="afficher_liste_des_garanties_pour_le_type_de_bon();">
                        <option id="default" value="0">Type de bon</option>
                        @foreach($types_bon as [$code, $libelle])
                            <option value="{{ $code }}" @selected($pharmacie && $code == 'CONS')>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- c. Numéro et dates --}}
                <div class="rg-grid" style="margin-top: 18px;">
                    <div class="rg-field rg-col-3">
                        <label for="numbon" class="form-label">c. N° du bon <span class="required">*</span></label>
                        <input id="numbon" autocomplete="off" class="form-control rg-reference vid" type="text" readonly placeholder="Choisir d'abord le type">
                        <small class="rg-aide" id="sb_type_aide"></small>
                    </div>
                    @if($pharmacie)
                        <div class="rg-field rg-col-1">
                            <label for="lettre" class="form-label">Lettre</label>
                            <select id="lettre" class="form-select">
                                <option value="0">—</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                            </select>
                        </div>
                    @endif
                    <div class="rg-field rg-col-2">
                        <label for="datesoin" class="form-label">Date de soin <span class="required">*</span></label>
                        <input id="datesoin" class="form-control vid" type="date" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="rg-field rg-col-2">
                        <label for="datefinsoin" class="form-label">Date de fin de soin</label>
                        <input id="datefinsoin" class="form-control vid" type="date" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="rg-field rg-col-2">
                        <label for="datecrea" class="form-label">Date de création</label>
                        <input id="datecrea" class="form-control" type="date">
                    </div>
                    <div class="rg-field rg-col-2">
                        <label for="numsin" class="form-label">N° sinistre</label>
                        <input id="numsin" class="form-control" type="text" disabled>
                        <input id="ref" type="hidden">
                    </div>
                </div>

                {{-- d. Garantie et montants --}}
                <div class="rg-grid" style="margin-top: 18px; align-items: start;">
                    <div class="rg-field rg-col-5">
                        <span class="form-label">d. Garantie <span class="required">*</span> <small style="font-weight: 600;">(cliquez sur une ligne)</small></span>
                        <div class="sb-garanties">
                            <div id="affiche_garanties">
                                <table class="table" id="tablegif">
                                    <thead><tr><th></th><th>Codes</th><th>Garanties</th></tr></thead>
                                    <tbody><tr><td colspan="3"><label id="etapesGaranties">Vérifiez d'abord le matricule de l'assuré.</label></td></tr></tbody>
                                </table>
                            </div>
                            <div id="loader_garanties" style="text-align: center; display: none;"><br><img width="260" src="{{ config('app.url') }}public/thm/img/loader_garantie.gif" alt="Chargement"></div>
                        </div>
                    </div>
                    <div class="rg-field rg-col-7">
                        <span class="form-label">e. Montants</span>
                        <div class="rg-grid">
                            <div class="rg-field rg-col-9">
                                <input class="form-control vid" type="text" name="libgaran" id="libgarans" disabled placeholder="Aucune garantie choisie">
                                <input class="vid" type="hidden" name="codgaran" id="codgarans">
                            </div>
                            <div class="rg-field rg-col-3">
                                <div class="input-group">
                                    <input class="form-control champ_positif vid" type="number" name="taux" id="taux" placeholder="Taux" aria-label="Taux">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="rg-field rg-col-12">
                                <span class="form-label">Tarif conventionnel</span>
                                <div class="sb-tarifs">
                                    <label class="sb-tarif"><input class="vide" type="radio" name="choix" id="mtjour" value="0"><span>Jour <small id="sb_lib_mtjour">—</small></span></label>
                                    <label class="sb-tarif"><input class="vide" type="radio" name="choix" id="mtjnf" value="0"><span>Férié <small id="sb_lib_mtjnf">—</small></span></label>
                                    <label class="sb-tarif"><input class="vide" type="radio" name="choix" id="mtprof" value="0"><span>Professeur <small id="sb_lib_mtprof">—</small></span></label>
                                </div>
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="mtconv" class="form-label">Montant conventionnel</label>
                                <input class="form-control champ_positif vid" type="number" name="mtconv" id="mtconv" placeholder="0">
                                <span class="rg-aide" id="sb_aide_mtconv">Repris du tarif dès que la garantie est choisie.</span>
                                <input class="vid" type="hidden" name="convention" id="convention">
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="mtsoin" class="form-label">Montant des soins <span class="required">*</span></label>
                                <input class="form-control champ_positif vid" type="number" name="mtsoin" id="mtsoin" placeholder="0">
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="mtexclu" class="form-label">Montant exclu</label>
                                <input class="form-control champ_positif vid" type="number" name="mtexclu" id="mtexclu" placeholder="0">
                            </div>
                            <div class="rg-field rg-col-6">
                                <label for="mtremb" class="form-label">Montant remboursé</label>
                                <input class="form-control champ_positif vid" type="text" name="mtremb" id="mtremb" placeholder="Calculé automatiquement">
                            </div>
                            <div class="rg-field rg-col-12">
                                <label for="motif" class="form-label">Motif de rejet <small style="font-weight: 600;">(obligatoire s'il y a un montant exclu)</small></label>
                                <input type="text" class="form-control vid" id="motif" placeholder="Motif du rejet">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- f. Codes d'affection --}}
                <div style="margin-top: 18px;">
                    <span id="span_code_affection">
                        <label for="code_affection" class="form-label">f. Codes d'affection <small style="font-weight: 600;">(obligatoires pour une consultation)</small></label>
                        <div name="code_affection[]" id="code_affection" class="select2-primary">
                            <select placeholder="Sélectionnez les codes" id="liste_codes_affection_saisie_bon" class="select2 form-select vid" multiple>
                                @foreach($affections as $value)
                                    <option value="{{ $value->codeaff }}">{{ $value->codeaff }} - {{ $value->libaff }}</option>
                                @endforeach
                            </select>
                        </div>
                    </span>
                </div>

                @if($pharmacie)
                    <div style="margin-top: 14px;">
                        <button type="button" onclick="restreindre_produits_pharmacie();" class="rg-btn rg-btn--clair">
                            <i class="ti ti-ban"></i> Restreindre des produits en pharmacie
                        </button>
                    </div>
                @endif
            </div>

            {{-- Bons déjà saisis --}}
            <div class="rg-panel">
                <p class="rg-panel-titre"><i class="ti ti-list-check"></i> Bons saisis sur cette facture</p>
                <div id="sb_suivi_bons"><div class="rg-vide rg-chargement"><span>Chargement…</span></div></div>
            </div>

            {{-- Actions principales, toujours visibles --}}
            <div class="rg-barre">
                <div class="rg-barre-info"><small>Déposé</small><strong id="sb_barre_depose">0 F</strong></div>
                <div class="rg-barre-info"><small>Saisi</small><strong id="sb_barre_saisi">0 F</strong></div>
                <div class="rg-barre-info"><small>Reste</small><strong id="sb_barre_reste" class="rg-total">0 F</strong></div>
                <div class="sb-barre-actions">
                    <button type="button" onclick="sb_terminer_saisie();" class="rg-btn rg-btn--clair"><i class="ti ti-flag-check"></i> Terminer la saisie</button>
                    <button type="button" onclick="enregistrer_le_bon_dans_decompt();" class="rg-btn rg-btn--vert"><i class="ti ti-device-floppy"></i> Enregistrer le bon</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="retour_enregistre_decompt"></div>
@else
<div class="rg-vide">
    <i class="ti ti-files-off"></i>
    <strong>Aucune facture à saisir</strong>
    <span>Aucune facture non traitée n'a été trouvée pour ce prestataire.</span>
</div>
@endif

<div id="div_retour_modif_sinistre"></div>
<input type="hidden" id="numcli">
<input type="hidden" id="typfact">
<input type="hidden" id="numclisinistre">
<input type="hidden" id="typpresta" value="{{ $coupee }}">
<input type="hidden" id="numcliassure">
<input type="hidden" id="etat-saisie">
<input type="hidden" id="codgaransexiste" value="{{ $codgarans }}">
<input type="hidden" id="codtypets" value="">
<input type="hidden" id="codpresta" value="{{ $codpresta }}">
<input type="hidden" id="today" value="{{ trim(dateheure(3)) }}">
<input type="hidden" id="mode" value="INSERTION">
<input type="hidden" id="max_numbon">
<input type="hidden" id="codmed" value="">
<input type="hidden" id="numrecep" value="">
<input type="hidden" id="code_medicament" value="">
<input type="hidden" id="num_sinistre_modif" value="">
<input type="hidden" id="action_modification_sinistre" value="{{ ('modification_sinistre') }}">
<input type="hidden" id="action_vide_code_affection" value="{{ ('vide_code_affection') }}">
<input type="hidden" id="action_restreindre_produits_pharmacie" value="{{ ('restreindre_produits_pharmacie') }}">
<input type="hidden" id="sb_action_bons_saisis" value="{{ url('bons_saisis_sinistre') }}">
<input type="hidden" id="sb_action_retirer_bon" value="{{ url('retirer_bon_sinistre') }}">

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>

<script>
    // Propre à cette page : remplace la version du JS global de montrer_les_details_du_sinitre_a_saisir,
    // retour_a_la_liste_des_sinistres et saisie_des_bons_du_sinistre_selectionne (parcours simplifié :
    // la facture choisie ouvre directement l'espace de saisie, sans étape « détails » intermédiaire).
    var SB_PHARMACIE = {{ $pharmacie ? 'true' : 'false' }};
    var SB_MOIS = { '01': 'JANVIER', '02': 'FÉVRIER', '03': 'MARS', '04': 'AVRIL', '05': 'MAI', '06': 'JUIN',
                    '07': 'JUILLET', '08': 'AOÛT', '09': 'SEPTEMBRE', '10': 'OCTOBRE', '11': 'NOVEMBRE', '12': 'DÉCEMBRE' };

    function sb_toast(icone, message, duree) {
        Swal.mixin({ toast: true, position: 'center', showConfirmButton: false, timer: duree || 5000, timerProgressBar: true })
            .fire({ icon: icone, title: '<span style="font-size: 10pt;">' + message + '</span>' });
    }
    function sb_texte(v) { return $('<div>').text(v == null ? '' : String(v)).html(); }
    function sb_montant(v) { return (Math.round(Number(v) || 0)).toLocaleString('fr-FR').replace(/\u202f|\u00a0/g, '.') + ' F'; }
    function sb_date(v) { return v ? String(v).substring(0, 10) : ''; }
    function sb_aller_etape(n) { if (typeof sb_etape === 'function') { sb_etape(n); } }

    function montrer_les_details_du_sinitre_a_saisir(detail)
    {
        window.sb_sinistre_courant = detail;
        var champs = {
            numregle: 'numregle', nomcli: 'nomcli', nomedecin: 'nomedecin', libfact: 'libfact', typfact: 'typfact',
            idtypfact: 'typfact', refact: 'refact', montdepot: 'montdepot', numcli: 'numcli', numclisinistre: 'numcli',
            codtypets: 'codtypets', codmed: 'codmed', numrecep: 'numrecep', num_sinistre_modif: 'numrecep',
            numsin: 'numrecep', ref: 'refact'
        };
        $.each(champs, function (id, cle) { $('#' + id).val(detail[cle] == null ? '' : detail[cle]); });
        $.each({ datfact: 'datfact', datcrea: 'datcrea', datdep: 'datdep', datecrea: 'datcrea' }, function (id, cle) {
            $('#' + id).val(sb_date(detail[cle]));
        });
        $('#client_modif_sinistre').val(detail.numcli).trigger('change');
        $('#medecin_modif_sinistre').val(detail.codmed).trigger('change');
        $('#typfact_modif_sinistre').val(detail.typfact).trigger('change');

        var periode = String(detail.periodconso || '').split('-');
        $('#periodconso').val((SB_MOIS[periode[1]] || '') + ' ' + (periode[0] || ''));
        $('#mois').val(periode[1] || '0');
        $('#annee').val(periode[0] || '0');

        $('#complementaire').prop('checked', detail.complement == '1');
        $('#prefinancee').prop('checked', detail.prefinance == '1');
        $('#validee, #en_reglement').prop('checked', detail.valide == '1');
        $('#reglee').prop('checked', detail.regler == '1');
        $('#archivee').prop('checked', detail.archive == '1');

        $('#sb_titre_numrecep').text(detail.numrecep || '');
        $('#sb_titre_infos').text([detail.nomcli, detail.libfact, 'Réf. ' + (detail.refact || '—')].filter(Boolean).join(' · '));

        // Plafond de saisie contrôlé par le serveur : montant déposé de la facture
        $.post($('#action_mise_en_session_montant_depose').val(), { montant: detail.montdepot });

        sb_fin_modification();
        sb_vider_bon();
        saisie_des_bons_du_sinistre_selectionne();
        sb_charger_bons();
        $('html, body').animate({ scrollTop: $('#form_saisir').offset().top - 90 }, 250);
    }

    function saisie_des_bons_du_sinistre_selectionne()
    {
        $('#recep_form').hide();
        $('#form_detail').hide();
        $('#form_saisir').show();
        sb_aller_etape(3);
        $('#matricule').trigger('focus');
    }

    function retour_a_la_liste_des_sinistres()
    {
        sb_fin_modification();
        $('#form_saisir').hide();
        $('#form_detail').hide();
        $('#recep_form').show();
        sb_aller_etape(2);
    }

    // ---------- Correction de la facture (même enregistrement qu'avant : applique_modifications) ----------
    function active_modification_sinistre()
    {
        $('.valeurs_modifiables').prop('disabled', false);
        $('.affiche_par_defaut').hide();
        $('.affiche_lors_des_modifs').show();
        $('#sb_fiche').addClass('sb-en-modification');
        $('#refact').trigger('focus');
    }

    function sb_fin_modification()
    {
        $('.valeurs_modifiables').prop('disabled', true);
        $('.affiche_par_defaut').show();
        $('.affiche_lors_des_modifs').hide();
        $('#sb_fiche').removeClass('sb-en-modification');
    }

    function annule_les_modifications()
    {
        // Remet les valeurs d'origine de la facture
        if (window.sb_sinistre_courant) {
            montrer_les_details_du_sinitre_a_saisir(window.sb_sinistre_courant);
        } else {
            sb_fin_modification();
        }
    }

    // ---------- Nouveau bon ----------
    function sb_vider_bon()
    {
        $('.vid').val('');
        $('.vide').prop('checked', false);
        $('#nomassure').html('');
        $('#div_retour_assure').html('');
        $('#mtjour, #mtjnf, #mtprof').val('0');
        $('#sb_lib_mtjour, #sb_lib_mtjnf, #sb_lib_mtprof').text('—');
        $('#sb_aide_mtconv').text('Repris du tarif dès que la garantie est choisie.');
        $('#liste_codes_affection_saisie_bon').val(null).trigger('change');
        $('#numbon').attr('readonly', 'readonly').attr('type', 'text');
        $('#affiche_garanties').html('<table class="table" id="tablegif"><thead><tr><th></th><th>Codes</th><th>Garanties</th></tr></thead>'
            + '<tbody><tr><td colspan="3"><label id="etapesGaranties">Vérifiez d\'abord le matricule de l\'assuré.</label></td></tr></tbody></table>');
        $('#typebon').val(SB_PHARMACIE ? 'CONS' : '0');
        sb_synchroniser_types();
    }

    function sb_choisir_type(bouton)
    {
        $('#typebon').val($(bouton).data('type')).trigger('change');
        sb_synchroniser_types();
        $('#numbon').trigger('focus');
    }

    function sb_synchroniser_types()
    {
        var t = $('#typebon').val();
        var aide = '';
        $('#sb_types .sb-type').each(function () {
            var actif = $(this).data('type') == t;
            $(this).toggleClass('sb-type--actif', actif);
            if (actif) { aide = $(this).data('aide'); }
        });
        $('#sb_type_aide').text(aide);
    }

    // Montant conventionnel repris automatiquement du tarif de la garantie choisie :
    // tarif jour, sinon nuit / férié, sinon professeur ; l'agent peut choisir un autre tarif ou modifier le montant.
    function sb_tarif_par_defaut()
    {
        var choisi = null;
        $.each(['mtjour', 'mtjnf', 'mtprof'], function (i, id) {
            if (!choisi && ($('#' + id).val() * 1) > 0) { choisi = id; }
        });
        $('input[name=choix]').prop('checked', false);
        if (choisi) {
            $('#' + choisi).prop('checked', true);
            $('#mtconv').val($('#' + choisi).val() * 1);
            $('#sb_aide_mtconv').text('Repris du tarif ' + $('#' + choisi).next('span').contents().first().text().trim().toLowerCase() + ' du prestataire : modifiable.');
        } else {
            $('#mtconv').val('');
            $('#sb_aide_mtconv').text('Aucun tarif pour cette garantie chez ce prestataire.');
        }
    }

    // Calcul du montant remboursé (inchangé)
    function valeurCalcul()
    {
        var mtexclu = 0;
        var mtconv = $('#mtconv').val() * 1;
        var mtsoin = $('#mtsoin').val() * 1;
        var taux = $('#taux').val() * 1;
        var mtremb;
        if (mtconv == 0) {
            mtexclu = $('#mtexclu').val() * 1;
            mtremb = (mtsoin - mtexclu) * taux / 100;
            $('#mtremb').val(mtremb);
        } else {
            mtexclu = mtsoin - mtconv;
            mtremb = mtsoin * taux / 100;
            $('#mtremb').val(mtremb);
            if (mtexclu > 0) {
                mtremb = mtconv * taux / 100;
                $('#mtremb').val(mtremb);
                $('#mtexclu').val(mtexclu);
                $('#motif').val('NON RESPECT DE LA CONVENTION');
                $('#motif').attr('required', 'required');
            } else {
                $('#mtexclu').val(0);
                $('#motif').val('');
            }
        }
    }

    // ---------- Bons saisis et avancement ----------
    function sb_charger_bons()
    {
        var numrecep = $('#numrecep').val();
        if (!numrecep) { return; }
        $.ajax({
            url: $('#sb_action_bons_saisis').val(),
            type: 'post',
            data: { numrecep: numrecep, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (html) {
                $('#sb_suivi_bons').html(html);
                var s = $('#sb_suivi_bons .sb-suivi');
                var depose = Number(s.data('depose')) || 0, saisi = Number(s.data('saisi')) || 0;
                $('#sb_barre_depose').text(sb_montant(depose));
                $('#sb_barre_saisi').text(sb_montant(saisi));
                $('#sb_barre_reste').text(sb_montant(depose - saisi)).toggleClass('sb-negatif', depose - saisi < 0);
            },
            error: function () {
                $('#sb_suivi_bons').html('<div class="rg-vide"><strong>Impossible de charger les bons saisis.</strong></div>');
            }
        });
    }

    function sb_retirer_bon(id, numbon)
    {
        var numrecep = $('#numrecep').val();
        Swal.fire({
            title: 'Retirer ce bon ?',
            html: 'Le bon <b>' + sb_texte(numbon) + '</b> sera retiré de la facture <b>' + sb_texte(numrecep) + '</b>.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, retirer',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#d71920'
        }).then(function (choix) {
            if (!choix.isConfirmed) { return; }
            $.ajax({
                url: $('#sb_action_retirer_bon').val(),
                type: 'post',
                dataType: 'json',
                data: { id: id, numrecep: numrecep, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (r) { sb_toast('success', sb_texte(r.message), 6000); sb_charger_bons(); },
                error: function (x) {
                    sb_toast('error', sb_texte((x.responseJSON && x.responseJSON.message) || 'Erreur serveur, le bon n\'a pas été retiré.'), 8000);
                }
            });
        });
    }

    function sb_terminer_saisie()
    {
        sb_aller_etape(4);
        fin_de_saisie_des_bons_du_sinistre('fin_saisie', '', '');
    }

    // ---------- Événements ----------
    $(function () {
        $('#form_saisir').hide();
        $('#form_detail').hide();
        $('.loader_recherche_assure').hide();
        $('.affiche_lors_des_modifs').hide();
        sb_synchroniser_types();
        sb_aller_etape(2);

        $('#tableau_sinistre').DataTable({ order: [], pageLength: 10 });

        $('.champ_positif').on('input', function () {
            var nombre = parseFloat($(this).val());
            if (nombre < 0 || isNaN(nombre)) { $(this).val(''); }
        });

        $('#typebon').on('change', sb_synchroniser_types);
        $('#form_saisir').on('focusin', function () { sb_aller_etape(3); });
        $('#matricule').on('input', function () { $('#nomassure').html(''); });

        // Montants
        $('#mtconv').on('change', valeurCalcul);
        $('#taux, #mtsoin').on('change paste keyup', valeurCalcul);
        $('input[name=choix]').on('change', function () { $('#mtconv').val($(this).val()); $('#sb_aide_mtconv').text('Tarif choisi : modifiable.'); valeurCalcul(); });
        $('#mtconv').on('input', function () { $('input[name=choix]').prop('checked', false); $('#sb_aide_mtconv').text('Montant saisi à la main.'); });
        $('#mtexclu').on('focusout', function () {
            var mtexclu = $('#mtexclu').val() * 1, mtsoin = $('#mtsoin').val() * 1, taux = $('#taux').val() * 1;
            $('#mtremb').val((mtsoin - mtexclu) * taux / 100);
            $('#mtexclu').val(mtexclu * taux / 100);
            if (mtexclu > 0) { $('#motif').attr('required', 'required'); } else { $('#motif').removeAttr('required'); }
        });

        // Garantie : toute la ligne est cliquable, la ligne choisie est mise en évidence
        $('#form_saisir').on('click', '#affiche_garanties tbody tr', function (e) {
            var radio = $(this).find('input[type=radio]');
            if (!radio.length) { return; }
            if (!$(e.target).is('input[type=radio]')) { radio.trigger('click'); return; }
            $('#affiche_garanties tbody tr').removeClass('rg-choisi');
            $(this).addClass('rg-choisi');
            $('#sb_lib_mtjour').text(sb_montant($('#mtjour').val()));
            $('#sb_lib_mtjnf').text(sb_montant($('#mtjnf').val()));
            $('#sb_lib_mtprof').text(sb_montant($('#mtprof').val()));
            sb_tarif_par_defaut();
            valeurCalcul();
            $('#mtsoin').trigger('focus');
        });

        // Numéro de bon : préfixe imposé selon le type (inchangé)
        $('#numbon').on('change paste keyup', function () {
            var typebon = $('#typebon').val();
            var numbon = $('#numbon').val();
            var typfact = $('#typfact').val() * 1;
            var mode = $('#mode').val();
            var configuration = configurationNumerotationDemande(typebon);
            var max, min, contr;

            if (mode != 'MODIFICATION' && configuration) {
                var valeur = String(numbon || '').toUpperCase();
                var prefixeAttendu = configuration.prefixe;
                var prefixeAncien = configuration.ancien;
                var prefixeValide = prefixeAttendu.indexOf(valeur) === 0 || prefixeAncien.indexOf(valeur) === 0
                    || valeur.indexOf(prefixeAttendu) === 0 || valeur.indexOf(prefixeAncien) === 0;
                if (!prefixeValide) { valeur = prefixeAttendu; }
                var longueurMax = Math.max(prefixeAttendu.length + 7, prefixeAncien.length + 10);
                if (valeur.length > longueurMax) { valeur = valeur.substring(0, longueurMax); }
                $('#numbon').val(valeur);
                $('#max_numbon').val(valeur);
                return;
            }

            if (mode != 'MODIFICATION') {
                if ((typfact != 5) && (typfact != 2)) {
                    if (typebon == 'CONS') { max = 7; min = 0; }
                    else if (typebon == 'ARM/' || typebon == 'ANA/' || typebon == 'RAD/') { max = 12; min = 4; }
                    else { max = 11; min = 3; }
                } else {
                    if (typebon == 'CONS') { max = 10; min = 0; }
                    else if (typebon == 'ARM/') { max = 12; min = 4; }
                    else if (typebon == 'ANA/' || typebon == 'RAD/') { max = 14; min = 4; }
                    else { max = 13; min = 3; }
                }
                if (typebon != 'CONS') {
                    contr = numbon.substr(0, min);
                    if (typebon != contr) { $('#numbon').val(typebon); }
                }
                var long = numbon.length;
                if (long == max || long == min) { $('#max_numbon').val($('#numbon').val()); }
                if (long > max || long < min) { $('#numbon').val($('#max_numbon').val()); }
            }
        });

        // Après les appels du JS global : enchaîner sans clic supplémentaire
        $(document).off('ajaxSuccess.saisieBons').on('ajaxSuccess.saisieBons', function (e, xhr, reglages) {
            var url = String(reglages.url || '');
            if (!$('#form_saisir').length) { $(document).off('ajaxSuccess.saisieBons'); return; }

            if (url.indexOf('recherche_matricule_saisi_de_bon') !== -1) {
                if ($('#div_retour_assure #status').val() == 'erreur') { return; }
                $('#nomassure').prepend('<i class="ti ti-user-check"></i> ');
                if ($('#typebon').val() == '0') {
                    $('#sb_types .sb-type').first().trigger('focus');
                }
            }

            if (url.indexOf('enregistre_bon_manuel') !== -1) {
                if ($('#retour_enregistre_decompt #status_enreg_decompt').val() == 'erreur') { return; }
                // Bon enregistré : formulaire vidé par le JS global, on recharge le suivi et on repart sur l'assuré
                sb_vider_bon();
                sb_charger_bons();
                $('#matricule').trigger('focus');
            }
        });
    });
</script>

<script>
function applique_modifications()
{
    var complementaire = $("#complementaire").is(":checked") ? '1' : '0';
    var prefinancee = $("#prefinancee").is(":checked") ? '1' : '0';
    var client_modif_sinistre = $("#client_modif_sinistre").val();
    var medecin_modif_sinistre = $("#medecin_modif_sinistre").val();
    var typfact_modif_sinistre = $("#typfact_modif_sinistre").val();
    var refact = $("#refact").val();
    var datfact = $("#datfact").val();
    var datcrea = $("#datcrea").val();
    var montdepot = $("#montdepot").val();
    var datdep = $("#datdep").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();
    var num_sinistre_modif = $("#num_sinistre_modif").val();

    var controles = [
        [client_modif_sinistre == '0', '#client_modif_sinistre', 'Sélectionnez le client svp.'],
        [medecin_modif_sinistre == '0', '#medecin_modif_sinistre', 'Sélectionnez le médecin svp.'],
        [typfact_modif_sinistre == '0', '#typfact_modif_sinistre', 'Sélectionnez le type de facture svp.'],
        [$.trim(refact) == '', '#refact', 'Saisissez la référence de la facture svp.'],
        [$.trim(datfact) == '', '#datfact', 'Saisissez la date de la facture svp.'],
        [$.trim(datcrea) == '', '#datcrea', 'Saisissez la date de saisie svp.'],
        [$.trim(montdepot) == '' || $.trim(montdepot) == '0', '#montdepot', 'Saisissez le montant déposé svp.'],
        [$.trim(datdep) == '', '#datdep', 'Saisissez la date de dépôt svp.'],
        [mois == '0', '#mois', 'Sélectionnez le mois de consommation svp.'],
        [annee == '0', '#annee', 'Sélectionnez l\'année de consommation svp.']
    ];
    for (var i = 0; i < controles.length; i++) {
        if (controles[i][0]) {
            $(controles[i][1]).trigger('focus');
            sb_toast('error', controles[i][2], 6000);
            return;
        }
    }

    $('#div_btn_recherche button').prop('disabled', true);

    $.ajax({
        url: $("#action_modification_sinistre").val(),
        data: {
            'complementaire': complementaire,
            'prefinancee': prefinancee,
            'client_modif_sinistre': client_modif_sinistre,
            'medecin_modif_sinistre': medecin_modif_sinistre,
            'typfact_modif_sinistre': typfact_modif_sinistre,
            'refact': refact,
            'datfact': datfact,
            'datcrea': datcrea,
            'montdepot': montdepot,
            'datdep': datdep,
            'mois': mois,
            'annee': annee,
            'num_sinistre_modif': num_sinistre_modif
        },
        type: 'post',
        success: function () {
            sb_toast('success', 'La facture a été corrigée.', 4000);
            liste_des_sinistres_du_prestataire();
        },
        error: function () {
            $('#div_btn_recherche button').prop('disabled', false);
            sb_toast('error', 'Erreur serveur, actualisez la page svp.', 8000);
        }
    });
}

function restreindre_produits_pharmacie()
{
    var numbon = $("#numbon").val();

    if (($.trim(numbon) == '') || (numbon.length != 7)) {
        $("#numbon").trigger('focus');
        sb_toast('error', 'Saisissez le numéro de bon svp.<br>Le numéro de bon doit contenir 7 chiffres.', 6000);
        return;
    }

    $("#titre_modal_historique").html('<div style="border-radius: 5px; text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> RESTREINDRE DES PRODUITS EN PHARMACIE [ Bon n° <span style="color: red; font-weight: bold;">' + sb_texte(numbon) + '</span> ] </div>');
    $("#btn_declenche_modal_universel_historique")[0].click();
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_restreindre_produits_pharmacie").val(),
        data: { 'numbon': numbon },
        type: 'post',
        success: function (response) { $("#body_modal_historique").html(response); },
        error: function () { sb_toast('error', 'Erreur serveur, actualisez la page svp.', 8000); }
    });
}
</script>
