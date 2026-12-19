{{--
    En-tête clair commun aux pages de gestion des factures (prestataires et sociétés) : fil d'Ariane, titre, étapes et onglets.

    Paramètres :
      $page        clé de la page affichée (celle d'appelle_page), sert à marquer l'onglet actif
      $titre       titre de la page (h1)
      $sous_titre  phrase d'explication (facultatif)
      $icone       icône Tabler sans le préfixe « ti- » (facultatif)
      $etapes      libellés des étapes, dans l'ordre (facultatif)
      $etapes_id   id de la liste des étapes, utilisé par le JS de la page (facultatif)
      $onglets     false pour ne pas afficher les onglets (page hors gestion des factures)
      $rubrique    libellé intermédiaire du fil d'Ariane (défaut : Factures prestataires)

    Factures prestataires : les onglets sont une barre latérale (au-dessus de 1200 px, sinon une ligne d'onglets).
    Factures des sociétés : ligne d'onglets dans l'en-tête.

    Les onglets ouvrent chaque page avec appelle_page() : une seule page est chargée à la fois,
    ce qui évite les conflits d'identifiants (#numregle, #div_retour...) entre les pages.
    Le JS d'une page fait avancer les étapes en posant les classes est-active / est-faite sur les <li>.
--}}
@php
    $onglets_factures = [
        'reception_factures_systeme'    => ['Factures imprimées', 'printer', 'Réceptionner les dossiers'],
        // 'saisie_des_factures_manuelles' => ['Factures saisies', 'file-import'],
        // 'saisie_des_bons'               => ['Saisie des bons', 'pencil'],
        'validation_factures'           => ['Valider les factures', 'shield-check', 'Contrôler les sinistres'],
        'annuler_validation_facture'    => ['Annuler un contrôle', 'circle-x', 'Corriger une validation'],
        'reglement_facture'             => ['Régler les factures', 'cash-banknote', 'Chèque, virement, mobile'],
        'edition_quittance'             => ['Créer une quittance', 'receipt', 'À signer par le prestataire'],
        
        'bordereau_de_paie'             => ['Bordereau de paie', 'file-dollar', 'Règlements payés'],
    ];
    $onglets_societes = [
        'facture_societe_privee'        => ['Créer une facture', 'file-plus'],
        'recherche_facture'             => ['Trouver une facture', 'file-search'],
        // Onglet masqué : 'liste_sous_societes' => ['Sous-sociétés', 'building-community'],
    ];
    $lateral = true;
    // Factures des sociétés : même en-tête, avec son propre groupe d'onglets
    if (isset($onglets_societes[$page ?? ''])) {
        $onglets_factures = $onglets_societes;
        $lateral = false;
        $rubrique = $rubrique ?? 'Factures société';
    }
    $avec_onglets = ($onglets ?? true) !== false;
    $etapes = $etapes ?? [];
    $rubrique = $rubrique ?? 'Factures prestataires';
    $libelle_court = $onglets_factures[$page ?? ''][0] ?? ($titre ?? '');
@endphp

<style>
    /* Fond et largeur des pages qui portent cet en-tête (ne s'applique que tant qu'une de ces pages est affichée) */
    #affiche_les_pages:has(.fx-entete) { background: #e8edf4; }
    #affiche_les_pages > .container-xxl:has(.fx-entete) {
        max-width: 1320px;
        padding-right: clamp(.75rem, 1.5vw, 1.25rem) !important;
        padding-left: clamp(.75rem, 1.5vw, 1.25rem) !important;
    }

    .fx-entete {
        --fx-red: #d71920;
        --fx-ink: #20232a;
        --fx-muted: #6b7280;
        --fx-line: #e5e7eb;
        position: relative;
        margin-bottom: 22px;
        overflow: hidden;
        border: 1px solid var(--fx-line);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(25, 28, 34, 0.05);
        color: var(--fx-ink);
    }

    /* Liseré rouge : la seule touche de couleur forte de l'en-tête */
    .fx-entete::before {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 5px;
        background: var(--fx-red);
        content: "";
    }

    .fx-entete-haut {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px 28px;
        padding: 20px 24px 18px 28px;
    }

    .fx-entete-texte { min-width: 0; }

    .fx-ariane {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin: 0 0 6px;
        padding: 0;
        list-style: none;
        color: var(--fx-muted);
        font-size: 0.78rem;
        font-weight: 600;
    }

    .fx-ariane li + li::before { margin-right: 6px; color: #b6bac2; content: "›"; }
    .fx-ariane a { color: var(--fx-muted); text-decoration: none; cursor: pointer; }
    .fx-ariane a:hover, .fx-ariane a:focus-visible { color: var(--fx-red); text-decoration: underline; }
    .fx-ariane [aria-current] { color: var(--fx-ink); }

    .fx-titre {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        color: var(--fx-ink);
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.25;
    }

    .fx-titre i {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 10px;
        background: #fff2f2;
        color: var(--fx-red);
        font-size: 1.2rem;
    }

    .fx-sous-titre { margin: 6px 0 0; color: var(--fx-muted); font-size: 0.85rem; line-height: 1.5; }

    /* Étapes */
    .fx-etapes { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin: 0; padding: 0; list-style: none; }
    .fx-etape { display: flex; align-items: center; gap: 8px; color: var(--fx-muted); font-size: 0.8rem; font-weight: 700; white-space: nowrap; }
    .fx-etape + .fx-etape::before { width: 24px; height: 2px; margin-right: 2px; border-radius: 2px; background: var(--fx-line); content: ""; }
    .fx-etape-num {
        display: grid;
        width: 28px;
        height: 28px;
        place-items: center;
        border: 2px solid #d6d9de;
        border-radius: 50%;
        background: #ffffff;
        color: var(--fx-muted);
        font-size: 0.8rem;
        font-weight: 800;
    }
    .fx-etape.est-active { color: var(--fx-ink); }
    .fx-etape.est-active .fx-etape-num { border-color: var(--fx-red); background: var(--fx-red); color: #ffffff; box-shadow: 0 0 0 4px rgba(215, 25, 32, 0.12); }
    .fx-etape.est-faite .fx-etape-num { border-color: #16834f; background: #e3f5ea; color: #16834f; }
    .fx-etape.est-faite + .fx-etape::before { background: #16834f; }

    /* Onglets de la gestion des factures */
    .fx-onglets {
        display: flex;
        gap: 4px;
        padding: 0 20px 0 24px;
        overflow-x: auto;
        border-top: 1px solid var(--fx-line);
        background: #fafafb;
        scrollbar-width: thin;
    }

    .fx-onglet {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 46px;
        padding: 0 14px;
        border: 0;
        background: transparent;
        color: #4a505b;
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
        transition: color 0.15s ease, background-color 0.15s ease;
    }

    .fx-onglet i { color: #8a909b; font-size: 1.05rem; transition: color 0.15s ease; }
    .fx-onglet:hover, .fx-onglet:focus-visible { background: #f1f2f4; color: var(--fx-ink); outline: none; }
    .fx-onglet:focus-visible { box-shadow: inset 0 0 0 2px rgba(215, 25, 32, 0.35); }

    .fx-onglet.est-actif { background: #ffffff; color: var(--fx-red); }
    .fx-onglet.est-actif i { color: var(--fx-red); }
    .fx-onglet.est-actif::after {
        position: absolute;
        right: 10px;
        bottom: 0;
        left: 10px;
        height: 3px;
        border-radius: 3px 3px 0 0;
        background: var(--fx-red);
        content: "";
    }

    /* Factures prestataires : onglets en barre latérale, sur le modèle de la page Paramétrage.
       L'en-tête garde toute la largeur ; la barre flotte dans la marge gauche, la page ne change pas de structure. */
    .fx-onglet-icone, .fx-onglet-texte { display: inline-flex; }
    .fx-onglet-texte small { display: none; }
    .fx-onglets--lateral { margin: -8px 0 22px; padding: 0 12px; border: 1px solid #e5e7eb; border-radius: 14px; background: #fff; --fx-red: #d71920; --fx-ink: #20232a; }
    @media (min-width: 1200px) {
        #affiche_les_pages > .container-xxl:has(> .fx-onglets--lateral) {
            --fx-marge: clamp(1.75rem, 3vw, 2.75rem);
            display: flow-root;
            max-width: 1628px;
            padding-top: 2.5rem !important;
            padding-right: var(--fx-marge) !important;
            padding-left: calc(var(--fx-marge) + 260px) !important;
        }
        .container-xxl:has(> .fx-onglets--lateral) > .fx-entete { margin-left: -260px; }
        .fx-onglets--lateral {
            position: sticky; top: 90px; z-index: 3; float: left;
            flex-direction: column; gap: 8px; width: 240px; margin: 0 20px 22px -260px; padding: 10px;
            overflow: visible; border-radius: 16px;
        }
        .fx-onglets--lateral .fx-onglet { gap: 11px; width: 100%; min-height: 64px; padding: 9px 10px 9px 14px; border-radius: 12px; white-space: normal; }
        .fx-onglets--lateral .fx-onglet-icone { display: grid; width: 40px; height: 40px; flex: 0 0 40px; place-items: center; border-radius: 10px; background: #f1f2f4; transition: background-color .15s ease; }
        .fx-onglets--lateral .fx-onglet-icone i { color: #4a505b; font-size: 1.25rem; }
        .fx-onglets--lateral .fx-onglet-texte { flex-direction: column; min-width: 0; font-size: .86rem; line-height: 1.3; }
        .fx-onglets--lateral .fx-onglet-texte small { display: block; margin-top: 2px; color: #5f6672; font-size: .75rem; font-weight: 500; }
        .fx-onglets--lateral .fx-onglet.est-actif { background: #fff2f2; }
        .fx-onglets--lateral .fx-onglet.est-actif .fx-onglet-icone { background: var(--fx-red); }
        .fx-onglets--lateral .fx-onglet.est-actif .fx-onglet-icone i { color: #fff; }
        .fx-onglets--lateral .fx-onglet.est-actif::after { top: 12px; right: auto; bottom: 12px; left: 0; width: 4px; height: auto; border-radius: 0 4px 4px 0; }
    }

    @media (max-width: 767.98px) {
        .fx-entete-haut { padding: 16px 16px 14px 20px; }
        .fx-titre { font-size: 1.1rem; }
        .fx-etape-texte { display: none; }
        .fx-etape.est-active .fx-etape-texte { display: inline; }
        .fx-onglets { padding: 0 8px 0 12px; }
    }
</style>

<header class="fx-entete">
    <div class="fx-entete-haut">
        <div class="fx-entete-texte">
            <ol class="fx-ariane" aria-label="Fil d'Ariane">
                <li><a onclick="appelle_page('accueil')">Accueil</a></li>
                <li>{{ $rubrique }}</li>
                <li aria-current="page">{{ $libelle_court }}</li>
            </ol>
            <h1 class="fx-titre">
                @if(!empty($icone))<i class="ti ti-{{ $icone }}" aria-hidden="true"></i>@endif
                {{ $titre ?? '' }}
            </h1>
            @if(!empty($sous_titre))
                <p class="fx-sous-titre">{{ $sous_titre }}</p>
            @endif
        </div>

        @if(count($etapes))
            <ol class="fx-etapes" @if(!empty($etapes_id)) id="{{ $etapes_id }}" @endif aria-label="Étapes">
                @foreach($etapes as $n => $libelle)
                    <li class="fx-etape {{ $n === 0 ? 'est-active' : '' }}" data-etape="{{ $n + 1 }}" @if($n === 0) aria-current="step" @endif>
                        <span class="fx-etape-num">{{ $n + 1 }}</span><span class="fx-etape-texte">{{ $libelle }}</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

@if($lateral)
</header>
@endif

    @if($avec_onglets)
        <nav class="fx-onglets {{ $lateral ? 'fx-onglets--lateral' : '' }}" aria-label="{{ $rubrique }}">
            @foreach($onglets_factures as $cle => $o)
                <a class="fx-onglet {{ ($page ?? '') === $cle ? 'est-actif' : '' }}"
                   @if(($page ?? '') === $cle) aria-current="page" @endif
                   href="javascript:void(0);" onclick="appelle_page('{{ $cle }}', '', 'oui')">
                    <span class="fx-onglet-icone"><i class="ti ti-{{ $o[1] }}" aria-hidden="true"></i></span>
                    <span class="fx-onglet-texte">{{ $o[0] }}@if($lateral && !empty($o[2]))<small>{{ $o[2] }}</small>@endif</span>
                </a>
            @endforeach
        </nav>
    @endif
@unless($lateral)
</header>
@endunless

<script>
    // Étape n active, les précédentes faites (id : $etapes_id de l'en-tête)
    function fx_etape(id, n) {
        $('#' + id + ' .fx-etape').each(function () {
            var e = +$(this).data('etape');
            $(this).toggleClass('est-active', e === +n).toggleClass('est-faite', e < +n);
            if (e === +n) { $(this).attr('aria-current', 'step'); } else { $(this).removeAttr('aria-current'); }
        });
    }
</script>
